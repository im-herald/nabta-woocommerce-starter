const status = (value, expected) => value?.status === "completed" && value.conclusion === expected;

export function verifyMergeLog(log, snapshot, requiredLines = []) {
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
  }) && requiredLines.every(line => lines.includes(line));
}

export async function observeMergeCI(snapshot, get, getLog, config) {
  const { workflow, expectedBlob, workflowId, runId, jobId, name, appId, requiredLines } = config ?? {};
  if (![workflowId, runId, jobId, appId].every(value => Number.isSafeInteger(value) && value > 0) ||
    typeof workflow !== "string" || !/^\.github\/workflows\/[\w.-]+\.ya?ml$/.test(workflow) ||
    typeof expectedBlob !== "string" || !/^[a-f0-9]{40}$/.test(expectedBlob) ||
    typeof name !== "string" || !name.trim() || !Array.isArray(requiredLines) || !requiredLines.length ||
    !requiredLines.every(line => typeof line === "string" && line.trim() && !/[\r\n]/.test(line))) {
    throw Error("Invalid trusted CI source policy.");
  }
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
    check?.name !== name || check.app?.id !== appId || check.check_suite?.id !== run.check_suite_id ||
    check.head_sha !== snapshot.head || job?.name !== name || job.run_id !== runId ||
    job.head_sha !== snapshot.head || job.check_run_url !== expectedUrl ||
    blobs.some(blob => blob?.type !== "file" || blob.sha !== expectedBlob) ||
    !verifyMergeLog(await getLog(jobId), snapshot, requiredLines)) {
    throw Error("Exact-merge CI provenance did not match the trial.");
  }
  return { runId, jobId, workflowId, testedSha: snapshot.merge, result: "verified" };
}
