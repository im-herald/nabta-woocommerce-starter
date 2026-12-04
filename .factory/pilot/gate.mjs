import { canonicalPlanDigest } from "../plan-digest.mjs";

function evaluateGate(input) {
  const stage = input?.stage;
  const policy = input?.policy;
  const facts = input?.facts;
  const blockers = [];
  const need = (condition, reason) => {
    if (!condition) blockers.push(reason);
  };
  const result = () => ({ stage: stage ?? null, allowed: blockers.length === 0, blockers });
  const text = (value) => typeof value === "string" && value.trim().length > 0;
  const number = (value) => Number.isSafeInteger(value) && value > 0;
  const sha = (value) => typeof value === "string" && /^[0-9a-f]{40}$/.test(value);
  const digest = (value) => typeof value === "string" && /^[0-9a-f]{64}$/.test(value);
  const list = (value, check) => Array.isArray(value) && value.length > 0 && value.every(check);
  const credit = /^\s*(?:auth(?:ored)?[\s-]+by|co[\s-]*authored[\s-]+by|written[\s-]+by|created[\s-]+by|generated[\s-]+by)\s*(?::|$|\s)/im;
  const clean = (value) => text(value) && !/\p{Script=Arabic}/u.test(value) && !credit.test(value);
  const path = (value) => text(value) && !/[\\:\x00-\x1f]/.test(value) &&
    value.split("/").every((part) =>
      part.length > 0 && !/^\.\.?$|^\.git$|[. ]$/i.test(part));
  const protectedPath = (value) =>
    /^(?:\.github\/(?:workflows|actions)(?:\/|$)|\.(?:factory|agents)(?:\/|$))/i.test(value) ||
    /^\.github\/CODEOWNERS$/i.test(value);

  need(["start-implementation", "publish", "merge-ready"].includes(stage), "UNKNOWN_STAGE");
  need(text(policy?.repository), "REPOSITORY_POLICY_MISSING");
  need(text(policy?.primaryReviewer) && text(policy?.challenger) &&
    policy.primaryReviewer !== policy.challenger, "INDEPENDENT_REVIEW_POLICY_MISSING");
  need(text(policy?.approvalChannel) && number(policy?.ownerId), "OWNER_POLICY_MISSING");
  need(list(policy?.requiredJobs, text) &&
    new Set(policy.requiredJobs).size === policy.requiredJobs.length &&
    text(policy?.ciWorkflowSource), "CI_POLICY_MISSING");
  need(facts?.repository === policy?.repository && facts?.recordingAvailable === true,
    "GITHUB_RECORD_UNAVAILABLE");
  if (blockers.length) return result();

  const { task, plan, reviews, ownerApproval, workspace, publication, pullRequest, checks } = facts;
  const records = Array.isArray(reviews) ? reviews : [];
  const reviewClear = (reviewer, kind, matches) => {
    const relevant = records.filter((review) => review?.source === reviewer &&
      review.kind === kind && review.repository === policy.repository &&
      review.issue === task?.number && review.planDigest === plan?.digest && matches(review));
    // The adapter supplies the latest attested result for each reviewer and context.
    return relevant.length === 1 && relevant.every((review) =>
      review.verdict === "clear" && text(review.runId) && text(review.evidenceUrl) &&
      Array.isArray(review.openBlockers) && review.openBlockers.length === 0);
  };

  need(number(task?.number) && task?.state === "open" && clean(task?.title) &&
    list(task?.acceptanceCriteria, clean), "ISSUE_OR_ACCEPTANCE_CRITERIA_MISSING");
  const validPlan = number(task?.number) && digest(plan?.digest) &&
    plan?.issue === task.number && sha(plan?.baseSha) &&
    list(plan?.steps, clean) && list(plan?.verification, clean) &&
    list(plan?.allowedPaths, path) && ["routine", "critical"].includes(plan?.risk);
  need(validPlan, "PLAN_OR_TASK_BREAKDOWN_MISSING");
  if (validPlan) {
    need(canonicalPlanDigest(facts.repository, task, plan) === plan.digest,
      "PLAN_CONTENT_DIGEST_MISMATCH");
  }
  need(reviewClear(policy.primaryReviewer, "plan", () => true), "CODEX_PLAN_REVIEW_MISSING_OR_BLOCKING");

  if (plan?.risk === "critical") {
    need(reviewClear(policy.challenger, "plan", () => true), "CRITICAL_PLAN_CHALLENGE_MISSING_OR_BLOCKING");
    need(ownerApproval?.channel === policy.approvalChannel &&
      ownerApproval.actorId === policy.ownerId && ownerApproval.repository === policy.repository &&
      ownerApproval.issue === task?.number && ownerApproval.planDigest === plan.digest &&
      ownerApproval.verdict === "approve" && text(ownerApproval.receiptId), "OWNER_PLAN_APPROVAL_MISSING");
  }

  need(sha(workspace?.sourceSha) && workspace?.containsLocalGit === false, "WORKSPACE_REVISION_OR_NO_GIT_EVIDENCE_MISSING");
  if (stage === "start-implementation") {
    need(workspace?.sourceSha === plan?.baseSha, "WORKSPACE_PLAN_BASE_MISMATCH");
    return result();
  }
  if (blockers.length) return result();

  const validMetadata = (record) => clean(record?.title) && clean(record?.body) &&
    list(record?.commitMessages, clean);
  const validPaths = (paths) => list(paths, path) &&
    paths.every((item) => plan.allowedPaths.includes(item) && !protectedPath(item));

  if (stage === "publish") {
    need(validMetadata(publication), "ENGLISH_METADATA_OR_ATTRIBUTION_VIOLATION");
    need(validPaths(publication?.changedPaths), "UNAPPROVED_OR_PROTECTED_PATH");
    need(sha(publication?.expectedHeadSha) &&
      publication.expectedHeadSha === workspace.sourceSha &&
      publication.expectedHeadSha === publication.currentHeadSha, "BRANCH_HEAD_MOVED");
    return result();
  }

  need(number(pullRequest?.number) && pullRequest?.issue === task.number &&
    pullRequest.state === "open" && pullRequest.draft === false &&
    sha(pullRequest?.headSha) && sha(pullRequest?.baseSha) &&
    sha(pullRequest?.testMergeSha) && pullRequest.baseRef === "main",
  "CURRENT_PULL_REQUEST_REQUIRED");
  need(validMetadata(pullRequest) && list(pullRequest?.commitAuthors, text) &&
    text(policy.commitAuthor) && pullRequest.commitAuthors.length === pullRequest.commitMessages?.length &&
    pullRequest.commitAuthors.every((author) => author === policy.commitAuthor),
  "PUBLISHED_METADATA_OR_AUTHOR_VIOLATION");
  need(validPaths(pullRequest?.changedPaths), "UNAPPROVED_OR_PROTECTED_PATH");
  const sameRevision = (entry) => entry.pullRequest === pullRequest?.number &&
    entry.headSha === pullRequest?.headSha && entry.baseSha === pullRequest?.baseSha;
  need(reviewClear(policy.primaryReviewer, "code", sameRevision), "CODEX_CODE_REVIEW_STALE_MISSING_OR_BLOCKING");
  if (plan.risk === "critical") {
    need(reviewClear(policy.challenger, "code", sameRevision), "CRITICAL_CODE_CHALLENGE_STALE_MISSING_OR_BLOCKING");
  }
  const reports = Array.isArray(checks) ? checks : [];
  for (const job of policy.requiredJobs) {
    const current = reports.filter((report) => report?.job === job &&
      report.repository === policy.repository && report.workflowSource === policy.ciWorkflowSource &&
      sha(report.testedSha) && sameRevision(report) && report.testedSha === pullRequest?.testMergeSha);
    need(current.length === 1 && current.every((report) =>
      report.conclusion === "success" && number(report.runId) && text(report.evidenceUrl)),
    "CI_SUCCESS_REQUIRED:" + job);
  }
  return result();
}

function example(stage = "merge-ready") {
  const repository = "example-owner/factory-pilot";
  const issue = 1;
  const pullRequest = 2;
  const headSha = "a".repeat(40);
  const baseSha = "b".repeat(40);
  const testMergeSha = "d".repeat(40);
  const task = { number: issue, state: "open", title: "Update the sample output",
    acceptanceCriteria: ["The sample prints Ready."] };
  const plan = { issue, baseSha: headSha, risk: "routine", steps: ["Update the sample."],
    verification: ["Run the sample check."], allowedPaths: ["src/sample.js"] };
  const planDigest = canonicalPlanDigest(repository, task, plan);
  return {
    stage,
    policy: {
      repository, primaryReviewer: "review-runner/codex", challenger: "review-runner/independent",
      approvalChannel: "owner/browser", ownerId: 1, commitAuthor: "example-owner",
      requiredJobs: ["tests"], ciWorkflowSource: "trusted-ci/workflow"
    },
    facts: {
      repository, recordingAvailable: true,
      task,
      plan: { ...plan, digest: planDigest },
      workspace: { sourceSha: headSha, containsLocalGit: false },
      reviews: [
        { source: "review-runner/codex", kind: "plan", repository, issue, planDigest,
          verdict: "clear", runId: "plan-1", evidenceUrl: "https://example.invalid/review/1", openBlockers: [] },
        { source: "review-runner/codex", kind: "code", repository, issue, planDigest,
          verdict: "clear", runId: "code-1", evidenceUrl: "https://example.invalid/review/2", openBlockers: [],
          pullRequest, headSha, baseSha }
      ],
      publication: { title: "Update sample output", body: "The sample now prints Ready.",
        commitMessages: ["Update sample output"], changedPaths: ["src/sample.js"],
        currentHeadSha: headSha, expectedHeadSha: headSha },
      pullRequest: { number: pullRequest, issue, state: "open", draft: false, headSha, baseSha,
        testMergeSha, baseRef: "main", title: "Update sample output", body: "The sample now prints Ready.",
        commitMessages: ["Update sample output"], commitAuthors: ["example-owner"], changedPaths: ["src/sample.js"] },
      checks: [{ repository, workflowSource: "trusted-ci/workflow", job: "tests", pullRequest,
        headSha, baseSha, testedSha: testMergeSha, conclusion: "success", runId: 1,
        evidenceUrl: "https://example.invalid/checks/1" }]
    }
  };
}

function selfTest() {
  const results = [];
  const run = (name, stage, modify, expected) => {
    const value = example(stage);
    modify(value);
    const actual = evaluateGate(value);
    const passed = expected === null ? actual.allowed :
      !actual.allowed && actual.blockers.includes(expected);
    results.push({ name, passed, ...(passed ? {} : { expected, actual }) });
  };
  const unchanged = () => {};
  const reapproveFixturePlan = (value) => {
    const { repository, task, plan, reviews } = value.facts;
    plan.digest = canonicalPlanDigest(repository, task, plan);
    for (const review of reviews) review.planDigest = plan.digest;
  };
  run("approved plan starts implementation", "start-implementation", unchanged, null);
  run("permitted patch can be published", "publish", unchanged, null);
  run("current complete evidence allows merge-ready", "merge-ready", unchanged, null);
  run("unavailable GitHub freezes progress", "start-implementation",
    (v) => { v.facts.recordingAvailable = false; }, "GITHUB_RECORD_UNAVAILABLE");
  run("unexpected repository is rejected", "start-implementation",
    (v) => { v.facts.repository = "unrelated/repo"; }, "GITHUB_RECORD_UNAVAILABLE");
  run("missing acceptance criteria blocks implementation", "start-implementation",
    (v) => { v.facts.task.acceptanceCriteria = []; }, "ISSUE_OR_ACCEPTANCE_CRITERIA_MISSING");
  run("task breakdown is required", "start-implementation",
    (v) => { v.facts.plan.steps = []; }, "PLAN_OR_TASK_BREAKDOWN_MISSING");
  run("plan edits invalidate the old review", "start-implementation",
    (v) => { v.facts.plan.digest = "e".repeat(64); }, "CODEX_PLAN_REVIEW_MISSING_OR_BLOCKING");
  run("modified steps cannot reuse the original plan review", "start-implementation",
    (v) => { v.facts.plan.steps[0] = "Modify different behavior."; }, "PLAN_CONTENT_DIGEST_MISMATCH");
  run("modified allowed paths cannot reuse the original plan review", "publish",
    (v) => { v.facts.plan.allowedPaths.push("src/extra.js"); }, "PLAN_CONTENT_DIGEST_MISMATCH");
  run("changed task acceptance invalidates the plan review", "start-implementation",
    (v) => { v.facts.task.acceptanceCriteria[0] = "The sample prints Done."; }, "PLAN_CONTENT_DIGEST_MISMATCH");
  run("changed verification invalidates the plan review", "merge-ready",
    (v) => { v.facts.plan.verification[0] = "Skip the original check."; }, "PLAN_CONTENT_DIGEST_MISMATCH");
  run("a critical plan cannot be relabeled without a new digest and review", "start-implementation",
    (v) => {
      v.facts.plan.risk = "critical";
      reapproveFixturePlan(v);
      v.facts.plan.risk = "routine";
    }, "PLAN_CONTENT_DIGEST_MISMATCH");
  run("the initial source must match the reviewed plan base", "start-implementation",
    (v) => { v.facts.workspace.sourceSha = "f".repeat(40); }, "WORKSPACE_PLAN_BASE_MISMATCH");
  run("a local Git snapshot is refused", "start-implementation",
    (v) => { v.facts.workspace.containsLocalGit = true; }, "WORKSPACE_REVISION_OR_NO_GIT_EVIDENCE_MISSING");
  run("an unexpected branch update blocks publishing", "publish",
    (v) => { v.facts.publication.currentHeadSha = "f".repeat(40); }, "BRANCH_HEAD_MOVED");
  run("patch cannot change the gate workflow", "publish", (v) => {
    v.facts.plan.allowedPaths.push(".github/workflows/gate.yml");
    reapproveFixturePlan(v);
    v.facts.publication.changedPaths.push(".github/workflows/gate.yml");
  }, "UNAPPROVED_OR_PROTECTED_PATH");
  run("a task cannot publish changes to factory skills", "publish", (v) => {
    const path = ".agents/skills/factory-plan/SKILL.md";
    v.facts.plan.allowedPaths.push(path);
    reapproveFixturePlan(v);
    v.facts.publication.changedPaths.push(path);
  }, "UNAPPROVED_OR_PROTECTED_PATH");
  run("out-of-scope code cannot be published", "publish",
    (v) => { v.facts.publication.changedPaths.push("src/another.js"); }, "UNAPPROVED_OR_PROTECTED_PATH");
  run("AI attribution is refused", "publish",
    (v) => { v.facts.publication.commitMessages[0] += "\n\nCo-authored-by: Codex"; },
  "ENGLISH_METADATA_OR_ATTRIBUTION_VIOLATION");
  run("Arabic-script metadata triggers the writing guard", "publish",
    (v) => { v.facts.publication.title = "\u0645\u062b\u0627\u0644"; },
  "ENGLISH_METADATA_OR_ATTRIBUTION_VIOLATION");
  run("draft pull request stays blocked", "merge-ready",
    (v) => { v.facts.pullRequest.draft = true; }, "CURRENT_PULL_REQUEST_REQUIRED");
  run("a new head invalidates the code review", "merge-ready",
    (v) => { v.facts.pullRequest.headSha = "e".repeat(40); }, "CODEX_CODE_REVIEW_STALE_MISSING_OR_BLOCKING");
  run("a new base invalidates the integration run", "merge-ready",
    (v) => { v.facts.pullRequest.baseSha = "e".repeat(40); }, "CI_SUCCESS_REQUIRED:tests");
  run("head-only CI cannot prove the test merge", "merge-ready",
    (v) => { v.facts.checks[0].testedSha = v.facts.pullRequest.headSha; }, "CI_SUCCESS_REQUIRED:tests");
  run("skipped CI stays blocked", "merge-ready",
    (v) => { v.facts.checks[0].conclusion = "skipped"; }, "CI_SUCCESS_REQUIRED:tests");
  run("neutral CI stays blocked", "merge-ready",
    (v) => { v.facts.checks[0].conclusion = "neutral"; }, "CI_SUCCESS_REQUIRED:tests");
  run("a different workflow cannot supply CI", "merge-ready",
    (v) => { v.facts.checks[0].workflowSource = "untrusted-ci/workflow"; }, "CI_SUCCESS_REQUIRED:tests");
  run("an outstanding finding blocks merge-ready", "merge-ready",
    (v) => { v.facts.reviews[1].openBlockers.push("P1-1"); }, "CODEX_CODE_REVIEW_STALE_MISSING_OR_BLOCKING");
  run("wrong commit attribution blocks merge-ready", "merge-ready",
    (v) => { v.facts.pullRequest.commitAuthors[0] = "other-account"; }, "PUBLISHED_METADATA_OR_AUTHOR_VIOLATION");
  run("critical work needs a challenger", "start-implementation",
    (v) => { v.facts.plan.risk = "critical"; reapproveFixturePlan(v); }, "CRITICAL_PLAN_CHALLENGE_MISSING_OR_BLOCKING");
  run("a publisher cannot act as the approval channel", "start-implementation", (v) => {
    v.facts.plan.risk = "critical";
    reapproveFixturePlan(v);
    v.facts.ownerApproval = { actorId: v.policy.ownerId, channel: "branch-publisher", repository: v.policy.repository,
      issue: v.facts.task.number, planDigest: v.facts.plan.digest, verdict: "approve", receiptId: "receipt-1" };
  }, "OWNER_PLAN_APPROVAL_MISSING");
  run("critical merge-ready requires both independent reviews and owner approval", "merge-ready", (v) => {
    v.facts.plan.risk = "critical";
    reapproveFixturePlan(v);
    v.facts.reviews.push(...v.facts.reviews.map((r) => ({ ...r, source: v.policy.challenger, runId: r.runId + "-challenger" })));
    v.facts.ownerApproval = { actorId: v.policy.ownerId, channel: v.policy.approvalChannel,
      repository: v.policy.repository, issue: v.facts.task.number, planDigest: v.facts.plan.digest,
      verdict: "approve", receiptId: "receipt-2" };
  }, null);
  run("missing pull request is handled with a denial", "merge-ready",
    (v) => { delete v.facts.pullRequest; }, "CURRENT_PULL_REQUEST_REQUIRED");
  return { passed: results.filter((entry) => entry.passed).length, total: results.length,
    failures: results.filter((entry) => !entry.passed) };
}

async function main(args, readFile) {
  const [command, value, ...extra] = args;
  if (extra.length === 0 && command === "--self-test" && value === undefined) {
    const result = selfTest();
    return { result, exit: result.passed === result.total ? 0 : 1 };
  }
  if (extra.length === 0 && command === "--example" &&
      (value === undefined || ["start-implementation", "publish", "merge-ready"].includes(value))) {
    return { result: example(value), exit: 0 };
  }
  if (extra.length === 0 && command === "--audit" && value) {
    try {
      const result = evaluateGate(JSON.parse(await readFile(value, "utf8")));
      return { result, exit: result.allowed ? 0 : 1 };
    } catch (error) {
      return { result: { allowed: false, error: error.message }, exit: 2 };
    }
  }
  return { result: { usage: "node Software-Factory-Gate.mjs --self-test | --example [stage] | --audit <receipt.json>" }, exit: 2 };
}

import { readFile } from "node:fs/promises";

const { result, exit } = await main(process.argv.slice(2), readFile);
console.log(JSON.stringify(result, null, 2));
process.exitCode = exit;
