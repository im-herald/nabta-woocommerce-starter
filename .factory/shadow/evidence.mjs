import { createPublicKey, verify } from "node:crypto";
import { canonicalPlanDigest } from "../plan-digest.mjs";

const roles = ["plan", "review", "owner", "ci"];
const revision = value => typeof value === "string" && /^[0-9a-f]{40}$/.test(value);
const digest = value => typeof value === "string" && /^[0-9a-f]{64}$/.test(value);
const positive = value => Number.isSafeInteger(value) && value > 0;
const safePath = value => typeof value === "string" && /^[\w./-]+$/.test(value) &&
  value.split("/").every(part => part && !/^\.\.?$|^\.git$|[. ]$/i.test(part)) &&
  !/^\.(?:factory|github|agents)(?:\/|$)/i.test(value);

export function signingBytes(receipt) {
  return Buffer.from(JSON.stringify([
    "software-factory.evidence.v1", receipt.role, receipt.keyId, receipt.repositoryId, receipt.pull,
    receipt.issue, receipt.base, receipt.planDigest, receipt.head ?? null, receipt.merge ?? null,
    receipt.verdict, receipt.issuedAt, receipt.expiresAt, receipt.runId ?? null,
    receipt.workflowId ?? null, receipt.appId ?? null
  ]), "utf8");
}

function trustedKeys(policy) {
  const keys = {};
  try {
    for (const role of roles) {
      const entry = policy?.issuers?.[role];
      if (!entry?.keyId || typeof entry.publicKey !== "string") return null;
      const key = createPublicKey(entry.publicKey);
      if (key.asymmetricKeyType !== "ed25519") return null;
      keys[role] = { keyId: entry.keyId, key,
        fingerprint: key.export({ type: "spki", format: "der" }).toString("base64") };
    }
  } catch { return null; }
  if (new Set(roles.map(r => keys[r].fingerprint)).size !== roles.length ||
    new Set(roles.map(r => keys[r].keyId)).size !== roles.length) return null;
  return keys;
}

function validSignature(receipt, key) {
  if (!key || receipt.keyId !== key.keyId || typeof receipt.signature !== "string") return false;
  const bytes = Buffer.from(receipt.signature, "base64");
  if (bytes.length !== 64 || bytes.toString("base64") !== receipt.signature) return false;
  return verify(null, signingBytes(receipt), key.key, bytes);
}

export function evaluateShadow({ github, evidence, policy, now = Date.now() }) {
  const blockers = [];
  const keys = trustedKeys(policy);
  if (!keys || !positive(policy?.workflowId) || !positive(policy?.appId)) blockers.push("TRUST_POLICY_MISSING_OR_INVALID");
  if (!positive(github?.repositoryId) || !positive(github?.pull) ||
    github?.repositoryId !== policy?.repositoryId || github?.baseRef !== policy?.baseRef ||
    github.sameRepository !== true || !revision(github.head) || !revision(github.base) ||
    !revision(github.merge) || github.mergeParents?.length !== 2 || github.mergeParents?.[0] !== github.base ||
    github.mergeParents?.[1] !== github.head || github.currentBase !== github.base ||
    github.open !== true) blockers.push("PULL_REQUEST_REVISION_UNVERIFIED");
  if (github?.draft !== false) blockers.push("PULL_REQUEST_DRAFT");

  const plan = evidence?.plan;
  const task = evidence?.task;
  const issue = evidence?.issue;
  if (!positive(issue?.number) || issue.open !== true || issue.number !== task?.number ||
    issue.repositoryId !== github?.repositoryId || !digest(plan?.digest) || plan.issue !== issue.number ||
    plan.baseSha !== github?.base || !Array.isArray(plan.allowedPaths) || !plan.allowedPaths.length ||
    !plan.allowedPaths.every(safePath) || !Array.isArray(plan.steps) || !plan.steps.length ||
    !Array.isArray(plan.verification) || !plan.verification.length ||
    typeof task?.title !== "string" || !Array.isArray(task.acceptanceCriteria) || !task.acceptanceCriteria.length ||
    !github?.repository || canonicalPlanDigest(github.repository, task, plan) !== plan.digest) {
    blockers.push("PLAN_UNVERIFIED");
  }
  if (plan?.risk !== "routine") blockers.push("RISK_OUTSIDE_SHADOW_POLICY");
  if (!Array.isArray(github?.changedPaths) || !github.changedPaths.length ||
    !Array.isArray(plan?.allowedPaths) || !github.changedPaths.every(path => safePath(path) && plan.allowedPaths.includes(path))) {
    blockers.push("CHANGED_PATHS_UNVERIFIED");
  }

  const receipts = Array.isArray(evidence?.receipts) ? evidence.receipts : [];
  if (receipts.some(r => !roles.includes(r?.role))) blockers.push("UNEXPECTED_RECEIPT");
  for (const role of roles) {
    const entries = receipts.filter(r => r?.role === role);
    if (entries.length !== 1) {
      blockers.push((entries.length ? "DUPLICATE_RECEIPT:" : "MISSING_RECEIPT:") + role);
      continue;
    }
    const [r] = entries;
    const validTimes = Number.isSafeInteger(r.issuedAt) && Number.isSafeInteger(r.expiresAt) &&
      r.issuedAt <= now && now < r.expiresAt && r.expiresAt - r.issuedAt <= 86400000;
    const same = r.repositoryId === github?.repositoryId && (role === "plan" ? r.pull == null : r.pull === github?.pull) &&
      r.issue === issue?.number && r.base === github?.base && r.planDigest === plan?.digest;
    const revisionBound = role === "plan"
      ? r.head == null && r.merge == null
      : r.head === github?.head && r.merge === github?.merge;
    const ciBound = role !== "ci"
      ? r.runId == null && r.workflowId == null && r.appId == null
      : positive(r.runId) && r.workflowId === policy?.workflowId && r.appId === policy?.appId;
    const eligible = role === "ci" ? "success" : role === "owner" ? "approve" : "clear";
    if (!validTimes || !same || !revisionBound || !ciBound || r.verdict !== eligible ||
      !validSignature(r, keys?.[role])) blockers.push("UNVERIFIED_RECEIPT:" + role);
  }
  return { mode: "shadow", verdict: blockers.length ? "blocked" : "would-pass", blockers };
}

export function observedPaths(files) {
  const names = [];
  for (const file of files) {
    if (typeof file?.filename !== "string" || !file.filename ||
        ((file.status === "renamed" || file.status === "copied") &&
          (typeof file.previous_filename !== "string" || !file.previous_filename))) {
      throw Error("Incomplete changed-file evidence for the current PR.");
    }
    names.push(file.filename);
    if (file.previous_filename) names.push(file.previous_filename);
  }
  return [...new Set(names)].sort();
}
