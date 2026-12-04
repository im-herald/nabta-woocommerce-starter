import { verifyMergeLog } from "../shadow/merge-ci.mjs";
import assert from "node:assert/strict";
import { generateKeyPairSync, sign } from "node:crypto";
import { canonicalPlanDigest } from "../plan-digest.mjs";
import { evaluateShadow, observedPaths, signingBytes } from "../shadow/evidence.mjs";

const repository = "example/project";
const repositoryId = 100;
const pull = 3;
const issue = 4;
const head = "a".repeat(40), base = "b".repeat(40), merge = "c".repeat(40);
const task = { number: issue, title: "Make a scoped change", acceptanceCriteria: ["A check passes."] };
const plan = { issue, baseSha: base, risk: "routine", steps: ["Make the scoped change."],
  verification: ["Run the check."], allowedPaths: ["src/sample.js"] };
plan.digest = canonicalPlanDigest(repository, task, plan);
const roles = ["plan", "review", "owner", "ci"];
const pairs = Object.fromEntries(roles.map(role => [role, generateKeyPairSync("ed25519")]));
const policy = { repositoryId, baseRef: "factory/trial", workflowId: 42, appId: 43,
  issuers: Object.fromEntries(roles.map(role => [role, {
    keyId: role + "-1", publicKey: pairs[role].publicKey.export({ type: "spki", format: "pem" })
  }])) };
const now = Date.UTC(2026, 11, 4);
function signed(role, overrides = {}, signAs = role) {
  const r = { role, keyId: role + "-1", repositoryId, pull: role === "plan" ? null : pull, issue, base,
    planDigest: plan.digest, head: role === "plan" ? null : head, merge: role === "plan" ? null : merge,
    verdict: role === "ci" ? "success" : role === "owner" ? "approve" : "clear",
    issuedAt: now - 1000, expiresAt: now + 1000,
    ...(role === "ci" ? { runId: 33, workflowId: 42, appId: 43 } : {}), ...overrides };
  r.signature = sign(null, signingBytes(r), pairs[signAs].privateKey).toString("base64");
  return r;
}
const evidence = { task, plan, issue: { number: issue, repositoryId, open: true }, receipts: roles.map(role => signed(role)) };
const github = { repository, repositoryId, pull, baseRef: "factory/trial", currentBase: base, head, base,
  merge, mergeParents: [base, head], sameRepository: true, open: true, draft: false,
  changedPaths: ["src/sample.js"] };
const input = { now, evidence, github, policy };
assert.deepEqual(evaluateShadow(input), { mode: "shadow", verdict: "would-pass", blockers: [] });
function reject(value, expected) {
  const result = evaluateShadow(value);
  assert.equal(result.verdict, "blocked");
  assert(result.blockers.includes(expected), result.blockers.join(", "));
}
function replace(role, receipt) {
  return { ...input, evidence: { ...evidence, receipts: evidence.receipts.map(r => r.role === role ? receipt : r) } };
}
reject({ ...input, evidence: {} }, "MISSING_RECEIPT:ci");
reject({ ...input, github: { ...github, draft: true } }, "PULL_REQUEST_DRAFT");
reject({ ...input, github: { ...github, currentBase: "f".repeat(40) } }, "PULL_REQUEST_REVISION_UNVERIFIED");
reject({ ...input, github: { ...github, mergeParents: [head, base] } }, "PULL_REQUEST_REVISION_UNVERIFIED");
reject({ ...input, github: { ...github, changedPaths: [".factory/shadow/evidence.mjs"] } }, "CHANGED_PATHS_UNVERIFIED");
reject({ ...input, evidence: { ...evidence, plan: { ...plan, steps: ["Change the reviewed steps."] } } }, "PLAN_UNVERIFIED");
reject({ ...input, evidence: { ...evidence, plan: { ...plan, allowedPaths: {} } } }, "CHANGED_PATHS_UNVERIFIED");
reject({ ...input, evidence: { ...evidence, plan: { ...plan, risk: "critical" } } }, "RISK_OUTSIDE_SHADOW_POLICY");
reject({ ...input, evidence: { ...evidence, receipts: [...evidence.receipts, signed("owner")] } }, "DUPLICATE_RECEIPT:owner");
reject(replace("owner", signed("owner", { expiresAt: now })), "UNVERIFIED_RECEIPT:owner");
reject(replace("owner", signed("owner", {}, "review")), "UNVERIFIED_RECEIPT:owner");
reject(replace("review", signed("review", { merge: "f".repeat(40) })), "UNVERIFIED_RECEIPT:review");
reject(replace("review", { ...signed("review", { head: "f".repeat(40) }), head }), "UNVERIFIED_RECEIPT:review");
reject(replace("ci", signed("ci", { workflowId: 71 })), "UNVERIFIED_RECEIPT:ci");
reject(replace("ci", signed("ci", { verdict: "skipped" })), "UNVERIFIED_RECEIPT:ci");
reject({ ...input, policy: { ...policy, issuers: { ...policy.issuers, owner: policy.issuers.review } } }, "TRUST_POLICY_MISSING_OR_INVALID");
console.log("Production shadow decision and 16 fail-closed cases passed.");

const renamePaths = observedPaths([{ filename: "src/sample.js", status: "renamed",
  previous_filename: ".github/workflows/required.yml" }]);
assert.deepEqual(renamePaths, [".github/workflows/required.yml", "src/sample.js"]);
reject({ ...input, github: { ...github, changedPaths: renamePaths } }, "CHANGED_PATHS_UNVERIFIED");
assert.throws(() => observedPaths([{ filename: "src/sample.js", status: "renamed" }]), /Incomplete changed-file evidence/);
console.log("Rename source scope checks passed.");

const verifiedLog = [
  "FACTORY_TESTED_MERGE=" + merge, "FACTORY_PR_HEAD=" + head, "FACTORY_PR_BASE=" + base,
  ...["product image", "post image", "category image", "valid logo", "missing logo", "deleted logo"].map(label => "PASS: " + label)
].map(line => "2026-12-04T00:00:00.0000000Z " + line).join("\n");
assert.equal(verifyMergeLog(verifiedLog, github), true);
assert.equal(verifyMergeLog(verifiedLog.replace(merge, head), github), false);
assert.equal(verifyMergeLog(verifiedLog.replace("PASS: deleted logo", "FAIL: deleted logo"), github, ["PASS: deleted logo"]), false);
console.log("Exact-merge log binding checks passed.");

const portableLog = [
  "FACTORY_TESTED_MERGE=" + merge, "FACTORY_PR_HEAD=" + head, "FACTORY_PR_BASE=" + base,
  "PASS: TypeScript compile"
].join("\n");
assert.equal(verifyMergeLog(portableLog, github, ["PASS: TypeScript compile"]), true);
assert.equal(verifyMergeLog(portableLog, github, ["PASS: PHP lint"]), false);
console.log("Project-specific test output is configurable without changing the CI verifier.");
