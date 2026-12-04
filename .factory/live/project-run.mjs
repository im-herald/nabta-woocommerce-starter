import { readFile } from "node:fs/promises";
import { projectGitHubClient } from "./project-github.mjs";
import { runProjectPublication } from "./project-publisher.mjs";
import { observeProjectGate } from "./project-shadow.mjs";

try {
  const [mode, policyFile, receiptFile, ...extra] = process.argv.slice(2);
  if (extra.length || !["--inspect", "--publish", "--shadow"].includes(mode) || !policyFile || !receiptFile) {
    throw Error("Usage: node .factory/live/project-run.mjs --inspect|--publish|--shadow <trusted-policy.json> <receipt.json>");
  }
  const load = async file => JSON.parse((await readFile(file, "utf8")).replace(/^\uFEFF/, ""));
  const [policy, receipt] = await Promise.all([load(policyFile), load(receiptFile)]);
  const write = mode === "--publish";
  const client = projectGitHubClient(write);
  const result = mode === "--shadow"
    ? await observeProjectGate(client.get, policy.target, receipt, policy.enforcement)
    : await runProjectPublication(client, receipt, policy, { write });
  console.log(JSON.stringify(result, null, 2));
} catch (error) {
  console.error(error.message);
  process.exitCode = 2;
}
