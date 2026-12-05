import { randomUUID } from "node:crypto";
import { projectGitHubClient } from "./project-github.mjs";
import { repositorySlug } from "./project-profile.mjs";

export async function openGitHubJournal(repository, issue, client = projectGitHubClient(true)) {
  if (!repositorySlug(repository) || !Number.isSafeInteger(issue) || issue < 1) {
    throw Error("A GitHub repository and an open tracking issue are required.");
  }
  const endpoint = "repos/" + repository + "/issues/" + issue;
  const target = await client.get(endpoint);
  if (target.number !== issue || target.state !== "open" || target.pull_request ||
      target.repository_url?.toLowerCase() !== ("https://api.github.com/repos/" + repository).toLowerCase()) {
    throw Error("The configured GitHub tracking issue is not open in the expected repository.");
  }
  const run = randomUUID();
  async function record(name, state) {
    const result = await client.open(endpoint + "/comments", {
      body: "**Factory verification** · run " + run + "\n\n" + name + " — " + state + "."
    });
    if (!Number.isSafeInteger(result.id) || result.id < 1) throw Error("GitHub did not confirm the verification record.");
  }
  return {
    run,
    async step(name, execute, outcome = () => "passed") {
      await record(name, "started");
      let result;
      try {
        result = await execute();
      } catch (error) {
        await record(name, "failed");
        throw error;
      }
      try {
        await record(name, outcome(result));
      } catch {
        throw Error("Local step completed, but GitHub did not confirm its result. Stop and reconcile run " + run + ".");
      }
      return result;
    }
  };
}
