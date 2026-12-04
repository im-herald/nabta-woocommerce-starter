import assert from "node:assert/strict";
import { policy, freshTrial, readCheck, runPublication } from "../live/publisher.mjs";

const comment = { user: { login: policy.owner, id: policy.ownerId },
  issue_url: "https://api.github.com/repos/" + policy.repository + "/issues/" + policy.issue,
  body: [policy.base, policy.pilotRevision, policy.plan, policy.proposal, policy.readme].join(" ") };
function fake({ evidence = comment, target = policy, head = target.trialBase, base = target.trialBase } = {}) {
  return {
    get: async (path) => {
      if (path.includes("/issues/comments/")) return evidence;
      if (path.endsWith(target.headBranch)) return { object: { sha: head } };
      if (path.endsWith(target.baseBranch)) return { object: { sha: base } };
      assert.fail("Unexpected request: " + path);
    },
    commit: () => assert.fail("Unexpected commit"),
    open: () => assert.fail("Unexpected pull request")
  };
}
assert.deepEqual(await runPublication(fake()), { state: "awaiting-publication", head: policy.trialBase, writes: 0 });
await assert.rejects(runPublication(fake(), { write: true }), /requires the exact verified receipt/);
await assert.rejects(runPublication(fake({ evidence: { ...comment, user: { id: 1, login: "other" } } })),
  /Owner acceptance/);
await assert.rejects(runPublication(fake({ base: "d".repeat(40) })), /trial refs changed/);
await assert.rejects(runPublication(fake({ head: "not-a-commit" })), /trial refs changed/);
console.log("Publication guard contract checks passed.");

const checkHead = "b".repeat(40);
const name = "Factory publication receipt verification";
const workflow = ".github/workflows/factory-publication-trial.yml";
const url = "https://github.com/" + policy.repository + "/actions/runs/10/job/20";
function fakeCI({ workflowId = 440789261, workflowSha = "81c78d66655d4a16d9bc182434a4567a75c75812", jobSha = checkHead } = {}) {
  return async endpoint => {
    if (endpoint.endsWith("/check-runs")) return { check_runs: [{ id: 20, name, head_sha: checkHead,
      status: "completed", conclusion: "success", app: { id: 15368 }, details_url: url, check_suite: { id: 30 } }] };
    if (endpoint.includes("/contents/")) return { type: "file", sha: workflowSha };
    if (endpoint.endsWith("/actions/runs/10")) return { id: 10, workflow_id: workflowId, path: workflow,
      head_sha: checkHead, head_branch: policy.headBranch, repository: { full_name: policy.repository },
      head_repository: { full_name: policy.repository }, check_suite_id: 30, event: "push",
      status: "completed", conclusion: "success" };
    if (endpoint.includes("/actions/runs/10/jobs")) return { jobs: [{ id: 20, name,
      run_id: 10, head_sha: jobSha, status: "completed", conclusion: "success",
      check_run_url: "https://api.github.com/repos/" + policy.repository + "/check-runs/20" }] };
    assert.fail(endpoint);
  };
}
assert.deepEqual(await readCheck(fakeCI(), checkHead), { status: "success", url });
for (const mutation of [{ workflowId: 1 }, { workflowSha: "f".repeat(40) }, { jobSha: "f".repeat(40) }]) {
  assert.deepEqual(await readCheck(fakeCI(mutation), checkHead), { status: "unverified", url: null });
}
console.log("Publication CI provenance checks passed.");

assert.deepEqual(await runPublication(fake({ target: freshTrial }), { fresh: true }),
  { state: "awaiting-publication", head: freshTrial.trialBase, writes: 0 });
