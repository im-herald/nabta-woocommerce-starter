import assert from "node:assert/strict";
import { openGitHubJournal } from "../live/github-journal.mjs";

const repository = "example/project";
const issue = 11;
const issueResponse = { number: issue, state: "open", repository_url: "https://api.github.com/repos/" + repository };
let stepExecuted = false;
const recorded = [];
const client = { get: async () => issueResponse, open: async (_endpoint, body) => {
  recorded.push(body.body);
  return { id: recorded.length };
} };
const journal = await openGitHubJournal(repository, issue, client);
await journal.step("Planning", async () => {
  assert.match(recorded[0], /Planning — started/);
  stepExecuted = true;
}, () => "needs answers");
assert.equal(stepExecuted, true);
assert.match(recorded[1], /Planning — needs answers/);
await assert.rejects(openGitHubJournal(repository, issue, {
  ...client, get: async () => ({ ...issueResponse, state: "closed" })
}), /not open/);
const blocked = await openGitHubJournal(repository, issue, { ...client, open: async () => ({}) });
await assert.rejects(blocked.step("Implementation", () => assert.fail("Ran without GitHub record")), /did not confirm/);
let attempts = 0;
const interrupted = await openGitHubJournal(repository, issue, { ...client, open: async () =>
  ++attempts === 1 ? { id: 2 } : {} });
await assert.rejects(interrupted.step("Verification", () => "completed"), /reconcile run/);
console.log("Mandatory GitHub journal contract checks passed.");
