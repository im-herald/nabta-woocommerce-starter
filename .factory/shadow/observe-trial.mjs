import { evaluateShadow, observedPaths } from "./evidence.mjs";
import { observeMergeCI } from "./merge-ci.mjs";

const repository = "im-herald/nabta-woocommerce-starter";
const repositoryId = 1444934888;
const args = process.argv.slice(2);
const mergeTrial = args.length === 1 && args[0] === "--merge-trial";
if (args.length && !mergeTrial) throw Error("Unknown shadow trial.");
const pull = mergeTrial ? 16 : 11;
const baseRef = mergeTrial ? "factory/merge-evidence" : "factory/publication-write";

async function get(path) {
  const headers = { Accept: "application/vnd.github+json" };
  if (process.env.GITHUB_TOKEN) headers.Authorization = "Bearer " + process.env.GITHUB_TOKEN;
  const response = await fetch("https://api.github.com/repos/" + repository + "/" + path,
    { headers, redirect: "error", signal: AbortSignal.timeout(15000) });
  if (!response.ok) throw Error("GitHub read failed: " + response.status);
  return response.json();
}

async function getLog(jobId) {
  const headers = { Accept: "application/vnd.github+json" };
  if (process.env.GITHUB_TOKEN) headers.Authorization = "Bearer " + process.env.GITHUB_TOKEN;
  const raw = await fetch("https://api.github.com/repos/" + repository + "/actions/jobs/" + jobId + "/logs",
    { headers, redirect: "manual", signal: AbortSignal.timeout(15000) });
  let response = raw;
  if (raw.status === 302) {
    const target = new URL(raw.headers.get("location"));
    const trustedStorage = [".blob.core.windows.net", ".actions.githubusercontent.com", ".githubusercontent.com"]
      .some(suffix => target.hostname.endsWith(suffix));
    if (target.protocol !== "https:" || target.username || target.password || !trustedStorage) {
      throw Error("Unexpected GitHub job-log download host.");
    }
    response = await fetch(target, { redirect: "error", signal: AbortSignal.timeout(15000) });
  }
  if (!response.ok || Number(response.headers.get("content-length")) > 1024 * 1024) {
    throw Error("The expected GitHub job log could not be read.");
  }
  const text = await response.text();
  if (text.length > 1024 * 1024) throw Error("The GitHub job log is too large for this trial.");
  return text;
}

async function snapshot() {
  const pr = await get("pulls/" + pull);
  if (!/^[0-9a-f]{40}$/.test(pr.merge_commit_sha ?? "") || pr.base?.ref !== baseRef ||
    pr.base?.repo?.id !== repositoryId || pr.head?.repo?.id !== repositoryId || pr.number !== pull) {
    throw Error("The configured isolated PR snapshot is unavailable.");
  }
  const [base, merge, files] = await Promise.all([
    get("git/ref/heads/" + baseRef), get("commits/" + pr.merge_commit_sha),
    get("pulls/" + pull + "/files?per_page=100")
  ]);
  if (merge.sha !== pr.merge_commit_sha || files.length !== pr.changed_files || files.length >= 100) {
    throw Error("Incomplete or mismatched GitHub snapshot.");
  }
  return { repository, repositoryId, pull, baseRef, head: pr.head.sha, base: pr.base.sha,
    currentBase: base.object.sha, merge: merge.sha, mergeParents: merge.parents.map(({ sha }) => sha),
    sameRepository: true, open: pr.state === "open", draft: pr.draft,
    changedPaths: observedPaths(files) };
}

const before = await snapshot();
const result = evaluateShadow({ github: before, evidence: {}, policy: { repositoryId, baseRef } });
const ciObservation = mergeTrial ? await observeMergeCI(before, get, getLog, {
  workflow: ".github/workflows/factory-code-trial.yml", expectedBlob: "b820fc7bafe9efc470579b76466953bd7f5e8d19",
  workflowId: 440852011, runId: 47364995220, jobId: 145152260737, appId: 15368,
  name: "Factory exact-merge PHP evidence",
  requiredLines: ["product image", "post image", "category image", "valid logo", "missing logo", "deleted logo"]
    .map(label => "PASS: " + label)
}) : null;
const after = await snapshot();
if (JSON.stringify(before) !== JSON.stringify(after)) throw Error("PR evidence changed during shadow verification.");
if (result.verdict !== "blocked" || !result.blockers.includes("TRUST_POLICY_MISSING_OR_INVALID") ||
    !result.blockers.includes("MISSING_RECEIPT:owner") ||
    result.blockers.includes("PULL_REQUEST_REVISION_UNVERIFIED")) throw Error("Unexpected shadow result.");
console.log(JSON.stringify({ ...result, pull: before.pull, head: before.head, base: before.base,
  merge: before.merge, ciObservation, checksPublished: 0 }, null, 2));
