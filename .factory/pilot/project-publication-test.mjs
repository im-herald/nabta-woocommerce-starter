import assert from "node:assert/strict";
import { canonicalPlanRecord, canonicalPlanDigest } from "../plan-digest.mjs";
import { hashJson } from "../live/skill-bundle.mjs";
import { runProjectPublication } from "../live/project-publisher.mjs";
import { observeProjectGate } from "../live/project-shadow.mjs";

for (const target of [
  { id: 17, repository: "example/catalog-service", path: "src/catalog.ts" },
  { id: 31, organization: true, repository: "sample/storefront", path: "lib/search.php" }
]) {
  const { repository, path } = target;
  const baseSha = "a".repeat(40), candidate = "b".repeat(40), merge = "c".repeat(40);
  const baseBranch = "factory/integration", headBranch = "factory/task-approval";
  const repoId = target.id, ownerId = target.id + 10, issue = target.id + 20, approvalComment = target.id + 30;
  const verificationComment = target.id + 40, verificationRun = "123e4567-e89b-42d3-a456-426614174000";
  const brief = { repository, title: "Improve normalized output", issue, baseSha, risk: "routine",
    acceptance: ["Expected output is stable."], paths: [path] };
  const plan = { goal: brief.title, tasks: [{ work: "Normalize output.", paths: [path], verification: "Run the project checks." }] };
  const { task, planned } = canonicalPlanRecord(brief, plan);
  const planDigest = canonicalPlanDigest(repository, task, planned);
  const original = [{ path, content: "before\n" }];
  const changes = [{ path, content: "after\n" }];
  const proposalDigest = hashJson({ version: 1, repository, baseSha, issue, planDigest, original, changes });
  const verification = { state: "passed", candidateDigest: proposalDigest, sourceTree: "e".repeat(40),
    checks: [{ check: 1, exitCode: 0, success: true }] };
  const record = { brief, plan, gateTask: task, gatePlan: planned, planDigest, state: "reviewed-proposal",
    review: { verdict: "clear" }, proposal: { digest: proposalDigest, changes, verification, review: { verdict: "clear" } } };
  const repositoryOwnerId = target.organization ? ownerId + 1000 : ownerId;
  const policy = { repositoryOwnerId, project: { version: 1, repository, proposalPaths: [path] }, repositoryId: repoId,
    ownerId, issue, approvalComment, verificationComment, verificationRun, baseSha, baseBranch, headBranch };
  const approval = { factoryApproval: 1, repositoryId: repoId, issue, baseSha, baseBranch, headBranch, planDigest, proposalDigest };
  const root = "repos/" + repository;
  const journal = { id: verificationComment, user: { id: ownerId },
    issue_url: "https://api.github.com/" + root + "/issues/" + issue,
    body: "**Factory verification** · run " + verificationRun + "\n\n" +
      "Local project verification — passed (candidate SHA-256 " + proposalDigest + ").", updated_at: "initial" };
  let head = baseSha, pr, commitCount = 0, draftCount = 0, denyApproval = false, interrupted = true;
  let currentJournal = journal, changedJournal = false, journalReads = 0;
  const client = {
    get: async endpoint => {
      if (endpoint === "user") return { id: ownerId };
      assert(endpoint.startsWith(root), "The client must stay on the selected project");
      const suffix = endpoint.slice(root.length);
      if (!suffix) return { id: repoId, full_name: repository, owner: { id: repositoryOwnerId, login: repository.split("/")[0] }, default_branch: "main" };
      if (suffix === "/issues/comments/" + verificationComment) {
        journalReads++;
        return changedJournal && journalReads > 1 ? { ...currentJournal, updated_at: "changed" } : currentJournal;
      }
      if (suffix === "/issues/comments/" + approvalComment) return { id: approvalComment, user: { id: ownerId },
        issue_url: "https://api.github.com/" + root + "/issues/" + issue,
        body: JSON.stringify({ ...approval, proposalDigest: denyApproval ? "different" : proposalDigest }) };
      if (suffix === "/issues/" + issue) return { number: issue, state: "open" };
      if (suffix.startsWith("/contents/")) return { type: "file", encoding: "base64",
        content: Buffer.from(suffix.endsWith(baseSha) ? original[0].content : changes[0].content).toString("base64") };
      if (suffix.endsWith(baseBranch)) return { object: { sha: baseSha } };
      if (suffix.endsWith(headBranch)) return { object: { sha: head } };
      if (suffix === "/commits/" + candidate) return { sha: candidate, parents: [{ sha: baseSha }],
        author: { id: ownerId }, files: [{ status: "modified", filename: path }] };
      if (suffix === "/commits/" + merge) return { sha: merge, parents: [{ sha: baseSha }, { sha: candidate }] };
      if (suffix === "/pulls/5") return pr;
      if (suffix.startsWith("/pulls/5/files")) return [{ filename: path, status: "modified" }];
      if (suffix.startsWith("/pulls?")) return pr ? [pr] : [];
      assert.fail(endpoint);
    },
    commit: async body => {
      assert.equal(body.expectedHeadOid, baseSha);
      assert.equal(body.branch.repositoryNameWithOwner, repository);
      assert.deepEqual(body.fileChanges.additions.map(file => file.path), [path]);
      commitCount++;
      head = candidate;
    },
    open: async (_endpoint, body) => {
      assert.equal(body.draft, true);
      if (interrupted) { interrupted = false; throw Error("interrupted before draft creation"); }
      draftCount++;
      pr = { number: 5, state: "open", draft: true, user: { id: ownerId }, changed_files: 1, merge_commit_sha: merge,
        html_url: "https://github.com/" + repository + "/pull/5",
        head: { sha: head, ref: headBranch, repo: { id: repoId } },
        base: { sha: baseSha, ref: baseBranch, repo: { id: repoId } } };
    }
  };
  assert.equal((await runProjectPublication(client, record, policy)).state, "awaiting-publication");
  for (const invalid of [undefined, { ...verification, state: "failed" },
    { ...verification, candidateDigest: "f".repeat(64) }, { ...verification, checks: [] },
    { ...verification, checks: [{ check: 1, exitCode: 1, success: false }] }]) {
    await assert.rejects(runProjectPublication(client,
      { ...record, proposal: { ...record.proposal, verification: invalid } }, policy, { write: true }), /Local verification/);
  }
  await assert.rejects(runProjectPublication(client, record,
    { ...policy, verificationComment: undefined }, { write: true }), /Invalid trusted/);
  for (const invalid of [undefined, { ...journal, user: { id: ownerId + 1 } },
    { ...journal, issue_url: journal.issue_url + "0" },
    { ...journal, issue_url: journal.issue_url.replace(repository, "example/other") },
    { ...journal, body: journal.body.replace("passed", "failed") },
    { ...journal, body: journal.body.replace(proposalDigest, "f".repeat(64)) },
    { ...journal, body: journal.body.replace(verificationRun, "123e4567-e89b-42d3-a456-426614174001") }]) {
    currentJournal = invalid;
    await assert.rejects(runProjectPublication(client, record, policy, { write: true }), /verification journal entry/);
  }
  currentJournal = journal;
  journalReads = 0;
  changedJournal = true;
  await assert.rejects(runProjectPublication(client, record, policy, { write: true }), /journal entry changed/);
  changedJournal = false;
  assert.deepEqual([commitCount, draftCount], [0, 0]);
  denyApproval = true;
  await assert.rejects(runProjectPublication(client, record, policy, { write: true }), /Owner approval/);
  assert.equal(commitCount, 0);
  denyApproval = false;
  await assert.rejects(runProjectPublication(client, record, policy, { write: true }), /interrupted/);
  journalReads = 0;
  changedJournal = true;
  await assert.rejects(runProjectPublication(client, record, policy, { write: true }), /journal entry changed/);
  assert.deepEqual([commitCount, draftCount], [1, 0]);
  changedJournal = false;
  assert.equal((await runProjectPublication(client, record, policy, { write: true })).writes, 1);
  assert.equal((await runProjectPublication(client, record, policy, { write: true })).writes, 0);
  assert.deepEqual([commitCount, draftCount], [1, 1]);
  const observed = await observeProjectGate(client.get, { repository, repositoryId: repoId, pull: 5 },
    { task }, { repositoryId: repoId, baseRef: baseBranch });
  assert.equal(observed.head, candidate);
  assert.equal(observed.merge, merge);
  assert.equal(observed.verdict, "blocked");
  assert.equal(observed.checksPublished, 0);
}
console.log("Portable publication, interrupted-write recovery, and shadow enforcement passed for two project fixtures.");
