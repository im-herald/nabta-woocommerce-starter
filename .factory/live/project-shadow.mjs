import { observeMergeCI } from "../shadow/merge-ci.mjs";
import { evaluateShadow, observedPaths } from "../shadow/evidence.mjs";
import { repositorySlug } from "./project-profile.mjs";

export async function observeProjectGate(get, target, evidence, trustedPolicy, getLog) {
  const { repository, repositoryId, pull } = target;
  const baseRef = trustedPolicy.baseRef;
  if (!repositorySlug(repository) || !Number.isSafeInteger(repositoryId) || repositoryId < 1 ||
    trustedPolicy.repositoryId !== repositoryId || !Number.isSafeInteger(pull) || pull < 1 ||
    typeof baseRef !== "string" || !/^[a-zA-Z0-9][a-zA-Z0-9/_-]*$/.test(baseRef) || baseRef.includes("//")) {
    throw Error("Invalid trusted shadow target.");
  }
  const api = endpoint => get("repos/" + repository + "/" + endpoint);
  async function snapshot() {
    const pr = await api("pulls/" + pull);
    if (pr.number !== pull || pr.base?.repo?.id !== repositoryId || pr.head?.repo?.id !== repositoryId ||
      pr.base?.ref !== baseRef || !/^[a-f0-9]{40}$/.test(pr.merge_commit_sha ?? "")) {
      throw Error("PR does not match the configured repository and target.");
    }
    const issueNumber = evidence?.task?.number;
    const [base, merge, files, issue] = await Promise.all([
      api("git/ref/heads/" + baseRef), api("commits/" + pr.merge_commit_sha),
      api("pulls/" + pull + "/files?per_page=100"),
      Number.isSafeInteger(issueNumber) && issueNumber > 0 ? api("issues/" + issueNumber) : null
    ]);
    if (merge.sha !== pr.merge_commit_sha || files.length !== pr.changed_files || files.length >= 100) {
      throw Error("The exact PR snapshot could not be verified.");
    }
    const github = { repository, repositoryId, pull, baseRef, currentBase: base.object.sha,
      head: pr.head.sha, base: pr.base.sha, merge: merge.sha, mergeParents: merge.parents.map(p => p.sha),
      sameRepository: true, open: pr.state === "open", draft: pr.draft, changedPaths: observedPaths(files) };
    const trackedIssue = issue ? { repositoryId, number: issue.number, open: issue.state === "open" && !issue.pull_request } : null;
    return { github, trackedIssue };
  }
  const first = await snapshot();
  const result = evaluateShadow({ github: first.github, evidence: { ...evidence, issue: first.trackedIssue },
    policy: trustedPolicy });
  let ci = null;
  if (result.verdict === "would-pass") {
    const signed = evidence.receipts.find(receipt => receipt.role === "ci");
    const source = trustedPolicy.ci;
    if (!source || !getLog || source.workflowId !== signed.workflowId || source.appId !== signed.appId) {
      result.verdict = "blocked";
      result.blockers.push("LIVE_CI_SOURCE_UNCONFIGURED");
    } else {
      try {
        ci = await observeMergeCI(first.github, api, getLog, { ...source, runId: signed.runId });
      } catch {
        result.verdict = "blocked";
        result.blockers.push("LIVE_CI_PROVENANCE_UNVERIFIED");
      }
    }
  }
  const readAgain = await snapshot();
  if (JSON.stringify(first) !== JSON.stringify(readAgain)) throw Error("The PR or its evidence changed during observation.");
  return { ...result, head: first.github.head, merge: first.github.merge, ci, checksPublished: 0 };
}
