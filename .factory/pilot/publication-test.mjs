import assert from "node:assert/strict";
import { policy, runPublication } from "../live/publisher.mjs";

const comment = { user: { login: policy.owner, id: policy.ownerId },
  issue_url: "https://api.github.com/repos/" + policy.repository + "/issues/" + policy.issue,
  body: [policy.base, policy.pilotRevision, policy.plan, policy.proposal, policy.readme].join(" ") };
function fake({ evidence = comment, head = policy.trialBase, base = policy.trialBase } = {}) {
  return {
    get: async (path) => {
      if (path.includes("/issues/comments/")) return evidence;
      if (path.endsWith(policy.headBranch)) return { object: { sha: head } };
      if (path.endsWith(policy.baseBranch)) return { object: { sha: base } };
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
