import { createHash } from "node:crypto";
import { canonicalPlanDigest } from "../plan-digest.mjs";
import { hashJson } from "./skill-bundle.mjs";

export const policy = Object.freeze({
  repository: "im-herald/nabta-woocommerce-starter", owner: "im-herald", ownerId: 153860845,
  base: "126e4f8dc8d0a706efac4a1c64ce867d3f21cdff",
  trialBase: "c98605bcf9ce069e7c1c47ed169ac72e167bc1c4", baseBranch: "factory/publish-trial",
  headBranch: "factory/publish-issue-6", workflowBlob: "81c78d66655d4a16d9bc182434a4567a75c75812",
  ticket: 9, issue: 6, acceptanceComment: 7408924040,
  pilotRevision: "9925e4387bd2b166a7a5a4e6c0134d9439c790fc",
  baseReadme: "a057b67cbf1f3177397ff8262b258b7c607bdc553587f9b71fe1bce4ea6cb00c",
  readme: "a49b0f8794e6ebc185bc377c1a2c32a75e98316767cf152c9bbe322f8e083dba",
  plan: "3055e96e2c506d146d503406db85a0596537441155531d1d1290b9b2d2786176",
  proposal: "122b00deeaa3a83645cd38221436115547fda4174cb3b87f955150bba0b2762c"
});
export const freshTrial = Object.freeze({ ...policy, ticket: 10,
  trialBase: "9c481af51cbf7e691de9f171be645ea0f0a686b9", baseBranch: "factory/publication-write",
  headBranch: "factory/publication-write-probe", workflowBlob: "45de1c12318aa59c0294cf1286b475e7af2d01bd"
});
const sha = /^[a-f0-9]{40}$/;
const hash = (text) => createHash("sha256").update(text, "utf8").digest("hex");
const endpoint = (path) => "repos/" + policy.repository + "/" + path;
const escaped = encodeURIComponent;

function requireFact(passed, explanation) {
  if (!passed) throw Error(explanation);
}

function verifyOwnerAcceptance(comment) {
  requireFact(comment?.user?.login === policy.owner && comment?.user?.id === policy.ownerId &&
    comment?.issue_url === "https://api.github.com/" + endpoint("issues/" + policy.issue) &&
    [policy.base, policy.pilotRevision, policy.plan, policy.proposal, policy.readme]
      .every(value => comment.body?.includes(value)), "Owner acceptance evidence is missing or does not match the pinned trial.");
}

async function readReadme(get, shaValue) {
  requireFact(sha.test(shaValue), "Invalid README source revision.");
  const file = await get(endpoint("contents/README.md?ref=" + shaValue));
  requireFact(file?.type === "file" && file.encoding === "base64" && typeof file.content === "string",
    "GitHub did not return the expected README bytes.");
  const bytes = Buffer.from(file.content, "base64");
  const content = bytes.toString("utf8");
  requireFact(Buffer.from(content, "utf8").equals(bytes), "README is not valid UTF-8.");
  return content;
}

function verifyReceipt(input, original) {
  const record = input?.receipt;
  const changes = record?.proposal?.changes;
  requireFact(input?.pilotRevision === policy.pilotRevision && input.verifiedBase === policy.base &&
    input.baseReadmeSha256 === policy.baseReadme && input.candidateReadmeSha256 === policy.readme &&
    record?.state === "reviewed-proposal" && record?.brief?.repository === policy.repository &&
    record.brief.issue === policy.issue && record.brief.baseSha === policy.base &&
    record.gatePlan?.baseSha === policy.base && record.gatePlan?.risk === "routine" &&
    record.gatePlan?.allowedPaths?.join(",") === "README.md" &&
    record.review?.verdict === "clear" && record.proposal?.review?.verdict === "clear" &&
    Array.isArray(changes) && changes.length === 1 && changes[0]?.path === "README.md" &&
    typeof changes[0]?.content === "string", "Receipt is outside the approved publication trial.");
  const planDigest = canonicalPlanDigest(policy.repository, record.gateTask, record.gatePlan);
  const replacement = { path: "README.md", content: changes[0].content };
  const proposalDigest = hashJson({ version: 1, repository: policy.repository, baseSha: policy.base,
    issue: policy.issue, planDigest, original: [{ path: "README.md", content: original }], changes: [replacement] });
  requireFact(hash(original) === policy.baseReadme && hash(replacement.content) === policy.readme &&
    planDigest === policy.plan && planDigest === record.planDigest &&
    proposalDigest === policy.proposal && proposalDigest === record.proposal.digest,
  "Receipt digest or exact README bytes do not match the approved trial.");
  return replacement.content;
}

async function readRefs(get, trial) {
  const [head, base] = await Promise.all([trial.headBranch, trial.baseBranch].map((branch) =>
    get(endpoint("git/ref/heads/" + branch))));
  requireFact(base?.object?.sha === trial.trialBase && sha.test(head?.object?.sha), "The trial refs changed.");
  return head.object.sha;
}

async function verifyPublishedCommit(get, head, trial) {
  const [commit, readme] = await Promise.all([get(endpoint("commits/" + head)), readReadme(get, head)]);
  requireFact(commit?.sha === head && commit.parents?.length === 1 &&
    commit.parents[0].sha === trial.trialBase && commit.author?.id === policy.ownerId &&
    (commit.committer?.id === policy.ownerId ||
      (commit.committer?.login === "web-flow" && commit.commit?.verification?.verified === true)) &&
    commit.files?.length === 1 &&
    commit.files[0]?.filename === "README.md" && commit.files[0]?.status === "modified" &&
    hash(readme) === policy.readme, "An unexpected commit or file change is on the isolated publishing branch.");
}

async function findDraft(get, head, trial) {
  const prs = await get(endpoint("pulls?state=all&per_page=100&head=" +
    escaped(policy.owner + ":" + trial.headBranch) + "&base=" + escaped(trial.baseBranch)));
  requireFact(Array.isArray(prs) && prs.length <= 1, "The trial already has ambiguous pull requests.");
  const pr = prs[0];
  if (!pr) return null;
  requireFact(pr.state === "open" && pr.draft === true && pr.head?.sha === head &&
    pr.head?.ref === trial.headBranch && pr.base?.ref === trial.baseBranch &&
    pr.base?.sha === trial.trialBase && pr.head?.repo?.full_name === policy.repository &&
    pr.base?.repo?.full_name === policy.repository && pr.user?.id === policy.ownerId,
  "The existing pull request differs from the verified trial.");
  return pr;
}

const checkName = "Factory publication receipt verification";
const workflowPath = ".github/workflows/factory-publication-trial.yml";
const workflowId = 440789261;

export async function readCheck(get, head, trial = policy) {
  const missing = { status: "unverified", url: null };
  const response = await get(endpoint("commits/" + head + "/check-runs"));
  const checks = response?.check_runs?.filter(check =>
    check.name === checkName && check.head_sha === head && check.app?.id === 15368 &&
    check.status === "completed" && check.conclusion === "success") ?? [];
  if (!checks.length) return missing;

  const refs = [head, trial.trialBase];
  const definitions = await Promise.all(refs.map(ref => get(endpoint("contents/" + workflowPath + "?ref=" + ref))));
  if (definitions.some(file => file?.type !== "file" || file.sha !== trial.workflowBlob)) return missing;

  for (const check of checks) {
    const prefix = "https://github.com/" + policy.repository + "/actions/runs/";
    if (!check.details_url?.startsWith(prefix)) continue;
    const path = check.details_url.slice(prefix.length).match(/^(\d+)\/job\/(\d+)$/);
    if (!path || Number(path[2]) !== check.id) continue;
    const runId = Number(path[1]);
    const run = await get(endpoint("actions/runs/" + runId));
    if (run?.id !== runId || run.workflow_id !== workflowId || run.path !== workflowPath ||
      run.head_sha !== head || run.head_branch !== trial.headBranch ||
      run.repository?.full_name !== policy.repository || run.head_repository?.full_name !== policy.repository ||
      run.check_suite_id !== check.check_suite?.id || !["push", "pull_request"].includes(run.event) ||
      run.status !== "completed" || run.conclusion !== "success") continue;
    const list = await get(endpoint("actions/runs/" + runId + "/jobs?per_page=100"));
    const job = list?.jobs?.find(item => item.id === check.id);
    if (job?.run_id === runId && job.head_sha === head && job.name === checkName &&
      job.status === "completed" && job.conclusion === "success" &&
      job.check_run_url === "https://api.github.com/" + endpoint("check-runs/" + check.id)) {
      return { status: "success", url: check.details_url };
    }
  }
  return missing;
}

export async function runPublication(client, { write = false, input, fresh = false } = {}) {
  const { get } = client;
  const trial = fresh ? freshTrial : policy;
  const [ownerEvidence, startingHead] = await Promise.all([
    get(endpoint("issues/comments/" + policy.acceptanceComment)), readRefs(get, trial)
  ]);
  verifyOwnerAcceptance(ownerEvidence);
  let content;
  if (input !== undefined) content = verifyReceipt(input, await readReadme(get, policy.base));
  if (write) {
    requireFact(typeof content === "string", "Publication requires the exact verified receipt.");
    const actor = await get("user");
    requireFact(actor?.login === policy.owner && actor?.id === policy.ownerId,
      "Only the authenticated repository owner can run this publication.");
  }

  let head = startingHead;
  let commitCreated = false;
  if (head === trial.trialBase) {
    if (!write) return { state: "awaiting-publication", head, writes: 0 };
    // Check for an existing PR before changing the branch.
    requireFact(await findDraft(get, head, trial) === null, "An unexpected draft already exists on the trial base.");
    await client.commit({
      branch: { repositoryNameWithOwner: policy.repository, branchName: trial.headBranch },
      expectedHeadOid: trial.trialBase,
      message: { headline: "Publish the verified factory README proposal",
        body: "Tracks #" + trial.ticket + " and the reviewed proposal in #6." },
      fileChanges: { additions: [{ path: "README.md", contents: Buffer.from(content, "utf8").toString("base64") }] }
    });
    head = await readRefs(get, trial);
    requireFact(head !== trial.trialBase, "The commit did not advance the isolated branch.");
    commitCreated = true;
  }
  await verifyPublishedCommit(get, head, trial);
  let pr = await findDraft(get, head, trial);
  let draftCreated = false;
  if (!pr && write) {
    requireFact(await readRefs(get, trial) === head, "The head moved before draft creation.");
    await client.open(endpoint("pulls"), { title: "Verify publication of the reviewed README proposal",
      body: "Tracks #" + trial.ticket + ". This isolated draft contains the exact authenticated README proposal from #6.",
      draft: true, base: trial.baseBranch, head: trial.headBranch });
    pr = await findDraft(get, head, trial);
    requireFact(pr !== null, "GitHub has not confirmed the draft yet.");
    draftCreated = true;
  }
  requireFact(await readRefs(get, trial) === head, "The head moved during reconciliation.");
  return { state: pr ? "reconciled" : "awaiting-draft", head,
    pullRequest: pr?.html_url ?? null, writes: Number(commitCreated) + Number(draftCreated),
    ci: pr ? await readCheck(get, head, trial) : { status: "unverified", url: null } };
}
