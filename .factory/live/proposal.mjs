import { repositorySlug } from "./project-profile.mjs";
import { canonicalPlanDigest, canonicalPlanRecord } from "../plan-digest.mjs";
import { hashJson, loadStageSkills } from "./skill-bundle.mjs";

export const documentationPath = (path) => path === "README.md" ||
  (/^docs\/(?:[a-z0-9_-]+\/)*[a-z0-9_.-]+\.md$/i.test(path) &&
    path.split("/").every((part) => !/^\.\.?$/.test(part)));

const patchSchema = {
  type: "object", additionalProperties: false, required: ["changes"],
  properties: { changes: { type: "array", items: {
    type: "object", additionalProperties: false, required: ["path", "content"],
    properties: { path: { type: "string" }, content: { type: "string" } }
  } } }
};

export async function readBaseFiles(repository, baseSha, paths, allowPath = documentationPath) {
  if (!repositorySlug(repository) || !/^[0-9a-f]{40}$/.test(baseSha) ||
    !Array.isArray(paths) || paths.length < 1 || paths.length > 3 || !paths.every(allowPath)) {
    throw Error("Invalid source scope for the project proposal.");
  }
  const baseUrl = "https://raw.githubusercontent.com/" + repository + "/" + baseSha + "/";
  return Promise.all(paths.map(async (path) => {
    const response = await fetch(baseUrl + path.split("/").map(encodeURIComponent).join("/"), {
      redirect: "error", signal: AbortSignal.timeout(15000)
    });
    if (!response.ok) throw Error("Could not read the exact source revision for " + path + ".");
    const content = await response.text();
    if (content.length > 10000 || content.includes("\0")) throw Error("Unsupported source file: " + path);
    return { path, content };
  }));
}

export async function proposeDocumentation(record, { readSource, generate, verify, review, allowPath = documentationPath }) {
  if (record.state !== "reviewed-plan" || record.brief.risk !== "routine" || record.review?.verdict !== "clear") {
    return record;
  }
  const { repository } = record.brief;
  const { task, planned } = canonicalPlanRecord(record.brief, record.plan);
  const { baseSha, issue, allowedPaths: paths } = planned;
  if (paths.length < 1 || paths.length > 3 || !paths.every(allowPath) ||
    canonicalPlanDigest(repository, task, planned) !== record.planDigest ||
    canonicalPlanDigest(repository, record.gateTask, record.gatePlan) !== record.planDigest) {
    throw Error("The documentation scope or reviewed plan digest did not match.");
  }
  const original = await readSource(repository, baseSha, paths);
  if (original.length !== paths.length || original.some(({ path }, i) => path !== paths[i])) {
    throw Error("Source files did not match the reviewed plan.");
  }
  const base = { repository, baseSha, issue, planDigest: record.planDigest, original };
  const scope = { ...base, plan: planned, acceptance: task.acceptanceCriteria };
  const generationSkill = await loadStageSkills("proposal");
  const candidate = await generate(generationSkill.instructions + "\n\n" +
    "Use the JSON below as task and source data. Return full replacement text only for files that need to change. " +
    "Do not call tools, edit files, execute code, or publish.\n" + JSON.stringify(scope), patchSchema);

  const changes = candidate?.changes;
  if (!Array.isArray(changes) || !changes.length || changes.length > paths.length) {
    throw Error("The candidate contains no valid file changes.");
  }
  const changedPaths = new Set();
  for (const item of changes) {
    const previous = original.find(({path}) => path === item?.path);
    if (!previous || changedPaths.has(item.path) || typeof item.content !== "string" ||
      !item.content.trim() || item.content.length > 14000 || item.content === previous.content ||
      item.content.includes("\0") || /(?:^|\n)\s*(?:authored|auth|co-authored|written|created|generated)[ -]+by\s*:/i.test(item.content)) {
      throw Error("The candidate contains an invalid, out-of-scope, duplicate, or unchanged file.");
    }
    changedPaths.add(item.path);
  }
  const normalized = changes.map(({ path, content }) => ({ path, content }));
  const candidateDigest = hashJson({ version: 1, ...base, changes: normalized });
  const verification = verify ? await verify({ repository, baseSha, changes: normalized, candidateDigest }) : null;
  if (verify && (verification?.state !== "passed" || verification.candidateDigest !== candidateDigest)) {
    return { ...record, state: "project-test-blocked",
      proposal: { digest: candidateDigest, changes: normalized, verification } };
  }
  const reviewSkill = await loadStageSkills("proposalReview");
  const assessment = await review(reviewSkill.instructions + "\n\n" +
    "Review the following source and candidate data. Check the candidate against the plan and acceptance criteria. " +
    "Report only the supplied evidence. Local results, when present, came from the runner.\n" +
    JSON.stringify({ ...scope, changes: normalized, candidateDigest, verification }));
  return { ...record, state: assessment.verdict === "clear" ? "reviewed-proposal" : "proposal-blocked",
    proposal: { digest: candidateDigest, changes: normalized, review: assessment, verification,
      skillReceipts: { implementation: generationSkill.receipts, review: reviewSkill.receipts } } };
}
