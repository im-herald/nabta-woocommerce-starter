import { execFile } from "node:child_process";

const mutation = 'mutation($input: CreateCommitOnBranchInput!) { createCommitOnBranch(input: $input) { commit { oid } } }';

function gh(endpoint, body) {
  const args = ["api", "--hostname", "github.com", endpoint];
  if (body !== undefined) args.push("--method", "POST", "--input", "-");
  return new Promise((resolve, reject) => {
    const child = execFile("gh", args, { windowsHide: true, timeout: 45000, maxBuffer: 2 * 1024 * 1024 },
      (error, stdout) => {
        if (error) {
          reject(Error("GitHub CLI request failed (" + (error.killed ? "timeout" : error.code ?? "execution error") +
            "). Reconcile remote state before retrying any write."));
          return;
        }
        try { resolve(JSON.parse(stdout)); } catch { reject(Error("GitHub CLI returned invalid JSON.")); }
      });
    child.stdin?.on("error", () => {});
    child.stdin?.end(body === undefined ? undefined : JSON.stringify(body));
  });
}

async function readOnly(endpoint) {
  const headers = { Accept: "application/vnd.github+json", "X-GitHub-Api-Version": "2022-11-28" };
  if (process.env.GITHUB_TOKEN) headers.Authorization = "Bearer " + process.env.GITHUB_TOKEN;
  const response = await fetch("https://api.github.com/" + endpoint, {
    headers, redirect: "error", signal: AbortSignal.timeout(15000)
  });
  if (!response.ok) throw Error("GitHub read failed with HTTP " + response.status + ".");
  return response.json();
}

export function projectGitHubClient(write) {
  return { get: write ? gh : readOnly, open: gh, commit: async input => {
    const result = await gh("graphql", { query: mutation, variables: { input } });
    if (result.errors?.length || !result.data?.createCommitOnBranch?.commit?.oid) {
      throw Error("GitHub did not confirm the commit. Reconcile before retrying.");
    }
  } };
}
