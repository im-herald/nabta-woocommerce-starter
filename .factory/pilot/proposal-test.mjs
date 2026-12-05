import assert from "node:assert/strict";
import { canonicalPlanDigest, canonicalPlanRecord } from "../plan-digest.mjs";
import { loadStageSkills } from "../live/skill-bundle.mjs";
import { documentationPath, proposeDocumentation } from "../live/proposal.mjs";

const repository = "im-herald/nabta-woocommerce-starter";
const baseSha = "a".repeat(40);
const brief = { repository, baseSha, issue: 6, risk: "routine", title: "Document the pilot",
  acceptance: ["A short note describes the scope."] };
const plan = { goal: "Document the pilot.", tasks: [
  { work: "Add the note.", paths: ["README.md"], verification: "Inspect the difference." }
] };
const { task, planned } = canonicalPlanRecord(brief, plan);
const record = { brief, plan, gateTask: task, gatePlan: planned,
  planDigest: canonicalPlanDigest(repository, task, planned), state: "reviewed-plan", review: { verdict: "clear" } };
const calls = [];
const stub = {
  readSource: async (repo, sha, paths) => {
    calls.push("source");
    assert.equal(repo, repository);
    assert.equal(sha, baseSha);
    assert.deepEqual(paths, ["README.md"]);
    return [{ path: "README.md", content: "# Nabta\n" }];
  },
  generate: async (prompt) => {
    calls.push("implementation");
    assert.match(prompt, /factory-implementation/);
    return { changes: [{ path: "README.md", content: "# Nabta\n\nSee the pilot.\n" }] };
  },
  review: async (prompt) => {
    calls.push("review");
    assert.match(prompt, /candidateDigest/);
    assert.match(prompt, /factory-review/);
    return { verdict: "clear", summary: "The note stays within scope.", blockers: [] };
  }
};
const result = await proposeDocumentation(record, stub);
assert.equal(result.state, "reviewed-proposal");
assert.match(result.proposal.digest, /^[0-9a-f]{64}$/);
assert.deepEqual(calls, ["source", "implementation", "review"]);
assert.equal((await proposeDocumentation({ ...record, state: "plan-blocked" }, {})).state, "plan-blocked");
await assert.rejects(proposeDocumentation({ ...record, planDigest: "a".repeat(64) }, {}), /digest/);
const forbiddenSource = { readSource: () => assert.fail("Tampered inputs reached source retrieval.") };
await assert.rejects(proposeDocumentation({
  ...record, brief: { ...brief, baseSha: "f".repeat(40) }
}, forbiddenSource), /digest/);
await assert.rejects(proposeDocumentation({
  ...record, brief: { ...brief, acceptance: ["Use a different requirement."] }
}, forbiddenSource), /digest/);
await assert.rejects(proposeDocumentation({
  ...record, plan: { ...plan, goal: "Change the approved goal." }
}, forbiddenSource), /digest/);
await assert.rejects(proposeDocumentation({
  ...record, gatePlan: { ...planned, baseSha: "f".repeat(40) }
}, forbiddenSource), /digest/);
for (const path of ["../README.md", "docs/../README.md", ".github/workflows/example.yml", "wp-content/example.php"]) {
  assert.equal(documentationPath(path), false);
}
await assert.rejects(proposeDocumentation(record, {...stub, generate: async () =>
  ({ changes: [{path:"wp-content/example.php", content:"outside scope"}] })}), /out-of-scope/);
const denied = await proposeDocumentation(record, {...stub, review: async () =>
  ({verdict:"changes_requested", summary:"The note lacks scope.", blockers:["Explain the scope."]})});
assert.equal(denied.state, "proposal-blocked");
const skills = await Promise.all(["plan", "planReview", "proposal", "proposalReview", "learning"].map(loadStageSkills));
assert.equal(new Set(skills.flatMap(s => s.receipts.map(s => s.name))).size, 6);
console.log("Factory skill and proposal contract checks passed.");
