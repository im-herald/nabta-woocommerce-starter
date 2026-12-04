async function getLog(repository, jobId) {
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
    ? await observeProjectGate(client.get, policy.target, receipt, policy.enforcement, jobId => getLog(policy.target.repository, jobId))
    : await runProjectPublication(client, receipt, policy, { write });
  console.log(JSON.stringify(result, null, 2));
} catch (error) {
  console.error(error.message);
  process.exitCode = 2;
}
