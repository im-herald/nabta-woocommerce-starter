const workflow = ".github/workflows/factory-code-trial.yml";
const expectedBlob = "b820fc7bafe9efc470579b76466953bd7f5e8d19";
const workflowId = 440852011;
const runId = 47364995220;
const jobId = 145152260737;
const name = "Factory exact-merge PHP evidence";
const status = (value, expected) => value?.status === "completed" && value.conclusion === expected;

export function verifyMergeLog(log, snapshot) {
  const lines = log.split(/\r?\n/).map(line => line.replace(
    /^\d{4}-\d\d-\d\dT\d\d:\d\d:\d\d(?:\.\d+)?Z /, ""));
  const values = {
    FACTORY_TESTED_MERGE: snapshot.merge,
    FACTORY_PR_HEAD: snapshot.head,
    FACTORY_PR_BASE: snapshot.base
  };
  return Object.entries(values).every(([key, value]) => {
    const matching = lines.filter(line => line.startsWith(key + "="));
    return matching.length === 1 && matching[0] === key + "=" + value;
  }) && ["product image", "post image", "category image", "valid logo", "missing logo", "deleted logo"]
    .every(label => lines.includes("PASS: " + label));
}

export async function observeMergeCI(snapshot, get, getLog) {
  const [run, jobs, checks, ...blobs] = await Promise.all([
    get("actions/runs/" + runId), get("actions/runs/" + runId + "/jobs"),
    get("commits/" + snapshot.head + "/check-runs"),
    ...[snapshot.base, snapshot.head, snapshot.merge].map(ref =>
      get("contents/" + workflow + "?ref=" + ref))
  ]);
  const check = checks?.check_runs?.find(item => item.id === jobId);
  const job = jobs?.jobs?.find(item => item.id === jobId);
  const expectedUrl = "https://api.github.com/repos/" + snapshot.repository + "/check-runs/" + jobId;
  if (run?.id !== runId || run.workflow_id !== workflowId || run.path !== workflow ||
    run.head_sha !== snapshot.head || run.event !== "pull_request" ||
    run.repository?.id !== snapshot.repositoryId || run.head_repository?.id !== snapshot.repositoryId ||
    !run.pull_requests?.some(pr => pr.number === snapshot.pull &&
      pr.head?.sha === snapshot.head && pr.base?.sha === snapshot.base) ||
    !status(run, "success") || !status(check, "success") || !status(job, "success") ||
    check?.name !== name || check.app?.id !== 15368 || check.check_suite?.id !== run.check_suite_id ||
    check.head_sha !== snapshot.head || job?.name !== name || job.run_id !== runId ||
    job.head_sha !== snapshot.head || job.check_run_url !== expectedUrl ||
    blobs.some(blob => blob?.type !== "file" || blob.sha !== expectedBlob) ||
    !verifyMergeLog(await getLog(jobId), snapshot)) {
    throw Error("Exact-merge CI provenance did not match the trial.");
  }
  return { runId, jobId, workflowId, testedSha: snapshot.merge, result: "verified" };
}
