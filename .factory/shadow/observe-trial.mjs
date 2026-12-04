import { evaluateShadow } from "./evidence.mjs";

const repository = "im-herald/nabta-woocommerce-starter";
const repositoryId = 1444934888;
const pull = 11;
const baseRef = "factory/publication-write";

async function get(path) {
  const headers = { Accept: "application/vnd.github+json" };
  if (process.env.GITHUB_TOKEN) headers.Authorization = "Bearer " + process.env.GITHUB_TOKEN;
  const response = await fetch("https://api.github.com/repos/" + repository + "/" + path,
    { headers, redirect: "error", signal: AbortSignal.timeout(15000) });
  if (!response.ok) throw Error("GitHub read failed: " + response.status);
  return response.json();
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
    changedPaths: files.map(({ filename }) => filename).sort() };
}

const before = await snapshot();
const result = evaluateShadow({ github: before, evidence: {}, policy: { repositoryId, baseRef } });
const after = await snapshot();
if (JSON.stringify(before) !== JSON.stringify(after)) throw Error("PR evidence changed during shadow verification.");
if (result.verdict !== "blocked" || !result.blockers.includes("TRUST_POLICY_MISSING_OR_INVALID") ||
    !result.blockers.includes("MISSING_RECEIPT:owner") ||
    result.blockers.includes("PULL_REQUEST_REVISION_UNVERIFIED")) throw Error("Unexpected shadow result.");
console.log(JSON.stringify({ ...result, pull: before.pull, head: before.head, base: before.base,
  merge: before.merge, checksPublished: 0 }, null, 2));
