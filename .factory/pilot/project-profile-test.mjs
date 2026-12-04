import assert from "node:assert/strict";
import { assertProjectRepository, assertProjectPaths, parseProjectProfile } from "../live/project-profile.mjs";
import { proposeDocumentation } from "../live/proposal.mjs";
import { canonicalPlanRecord, canonicalPlanDigest } from "../plan-digest.mjs";

const path = "src/catalog.ts";
const profile = parseProjectProfile({ version: 1, repository: "example/catalog-service", proposalPaths: [path] });
const brief = { repository: profile.repository, issue: 22, title: "Normalize catalog names", risk: "routine",
  baseSha: "b".repeat(40), acceptance: ["Normalize the display value."], paths: [path] };
assertProjectRepository(brief, profile);
assert.throws(() => assertProjectRepository({ ...brief, repository: "unrelated/repo" }, profile), /repository/);
assert.throws(() => parseProjectProfile({ version: 1, repository: "example/catalog-service",
  proposalPaths: [".github/workflows/replace.yml"] }), /Invalid/);
assert.throws(() => parseProjectProfile({ version: 1, repository: "../unsafe", proposalPaths: [path] }), /Invalid/);
const plan = { goal: brief.title, tasks: [{ work: "Trim names", paths: [path], verification: "Run catalog tests." }] };
const { task, planned } = canonicalPlanRecord(brief, plan);
const record = { brief, plan, gateTask: task, gatePlan: planned,
  planDigest: canonicalPlanDigest(profile.repository, task, planned), state: "reviewed-plan", review: { verdict: "clear" } };
const result = await proposeDocumentation(record, {
  allowPath: value => profile.proposalPaths.includes(value),
  readSource: async (repo, sha, paths) => {
    assert.equal(repo, profile.repository);
    assert.equal(sha, brief.baseSha);
    assert.deepEqual(paths, [path]);
    return [{ path, content: "export const title = name;\n" }];
  },
  generate: async () => ({ changes: [{ path, content: "export const title = name.trim();\n" }] }),
  review: async prompt => {
    assert.match(prompt, /candidateDigest/);
    return { verdict: "clear", summary: "The candidate matches the plan.", blockers: [] };
  }
});
assert.equal(result.state, "reviewed-proposal");
assert.deepEqual(result.proposal.changes.map(change => change.path), [path]);
await assert.rejects(proposeDocumentation(record, { allowPath: () => false }), /scope/);
console.log("Portable project profile and second-repository TypeScript proposal passed.");

const allowPath = file => profile.proposalPaths.includes(file);
assert.doesNotThrow(() => assertProjectPaths([path], allowPath));
assert.throws(() => assertProjectPaths(["src/outside-profile.ts"], allowPath), /outside the configured project scope/);
console.log("Project file scope applies before planning or proposing.");
