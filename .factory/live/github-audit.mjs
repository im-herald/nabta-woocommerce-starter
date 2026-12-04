const repo = "im-herald/nabta-woocommerce-starter";
const prNumber = 2;
const requiredFiles = [
  ".factory/pilot/gate.mjs", ".factory/live/agent-pair.mjs", ".factory/live/github-audit.mjs",
  ".factory/plan-digest.mjs",
  ".github/workflows/factory-pilot.yml", "docs/factory-gate-pilot.md",
  ".agents/skills/factory-intake/SKILL.md",
  ".agents/skills/factory-plan/SKILL.md",
  ".agents/skills/factory-review/SKILL.md",
  ".agents/skills/factory-implementation/SKILL.md",
  ".agents/skills/factory-verification/SKILL.md",
  ".agents/skills/factory-learning/SKILL.md",
  ".factory/live/skill-bundle.mjs",
  ".factory/live/proposal.mjs",
  ".factory/pilot/proposal-test.mjs",
];
requiredFiles.push(".factory/live/publisher.mjs", ".factory/live/publish-trial.mjs", ".factory/pilot/publication-test.mjs");
requiredFiles.push(".factory/shadow/evidence.mjs", ".factory/shadow/observe-trial.mjs", ".factory/pilot/shadow-test.mjs");
requiredFiles.push(".factory/shadow/merge-ci.mjs");
requiredFiles.push(".factory/live/project-profile.mjs", ".factory/projects/nabta-pilot.json", ".factory/pilot/project-profile-test.mjs", "docs/factory-onboarding.md");
requiredFiles.push(".factory/live/project-publisher.mjs", ".factory/live/project-shadow.mjs", ".factory/live/project-github.mjs", ".factory/live/project-run.mjs", ".factory/pilot/project-publication-test.mjs");
const sha = process.env.GITHUB_SHA;
const runId = Number(process.env.GITHUB_RUN_ID);

async function get(endpoint) {
  const result = await fetch("https://api.github.com/repos/" + repo + "/" + endpoint, {
    headers: { Accept: "application/vnd.github+json",
      Authorization: "Bearer " + process.env.GITHUB_TOKEN,
      "X-GitHub-Api-Version": "2022-11-28" },
    redirect: "error", signal: AbortSignal.timeout(15000)
  });
  if (!result.ok) throw Error("GitHub read failed with HTTP " + result.status + ".");
  return result.json();
}

async function audit() {
  if (process.env.GITHUB_REPOSITORY !== repo || !/^[a-f0-9]{40}$/.test(sha ?? "") ||
    !Number.isSafeInteger(runId) || runId < 1 || !process.env.GITHUB_TOKEN) {
    throw Error("The hosted audit requires the configured repository, revision and a read token.");
  }
  const urls = ["issues/1", "pulls/" + prNumber, "pulls/" + prNumber + "/files?per_page=100",
    "actions/runs/" + runId + "/jobs?per_page=100", "actions/runs/" + runId];
  const [issue, pr, files, jobList, action] = await Promise.all(urls.map(get));
  if (issue.number !== 1 || issue.state !== "open" || pr.number !== prNumber ||
    pr.head.sha !== sha || pr.head.repo.full_name !== repo || pr.head.ref !== "factory/pilot-1" ||
    pr.base.repo.full_name !== repo || pr.base.ref !== "main" || pr.state !== "open" ||
    !pr.draft || pr.user.login !== "im-herald") throw Error("The issue, owner, draft or current PR revision did not match.");
  const actualFiles = files.map((file) => file.filename).sort();
  if (pr.changed_files !== actualFiles.length || actualFiles.join("\n") !== requiredFiles.sort().join("\n")) {
    throw Error("The pilot PR touched paths outside its recorded scope.");
  }
  if (action.id !== runId || action.event !== "push" || action.head_sha !== sha ||
    action.path !== ".github/workflows/factory-pilot.yml") throw Error("This run is not the expected workflow revision.");
  const evidence = jobList.jobs.filter((job) => job.name === "Factory pilot rehearsal");
  if (evidence.length !== 1 || evidence[0].head_sha !== sha ||
    evidence[0].status !== "completed" || evidence[0].conclusion !== "success") {
    throw Error("The required rehearsal job has no successful evidence for this revision.");
  }
  const latest = await get("pulls/" + prNumber);
  if (latest.head.sha !== sha || latest.base.sha !== pr.base.sha || !latest.draft) {
    throw Error("The pull request changed during evidence collection.");
  }
  const target = await get("branches/main");
  if (target.commit.sha !== pr.base.sha) throw Error("The base branch moved during evidence collection.");
  console.log(JSON.stringify({ issue: issue.html_url, pullRequest: pr.html_url, headSha: sha,
    baseSha: pr.base.sha, testedJob: evidence[0].html_url,
    audit: "current", mergeReady: false,
    pending: ["Authenticated review evidence", "Required-check enforcement trial"] }, null, 2));
}

audit().catch((error) => {
  console.error(error.message);
  process.exitCode = 1;
});
