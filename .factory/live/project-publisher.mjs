import { canonicalPlanDigest, canonicalPlanRecord } from "../plan-digest.mjs";
import { hashJson } from "./skill-bundle.mjs";
import { parseProjectProfile } from "./project-profile.mjs";

const sha = value => typeof value === "string" && /^[0-9a-f]{40}$/.test(value);
const runId = value => typeof value === "string" && /^[a-f0-9]{8}-[a-f0-9]{4}-4[a-f0-9]{3}-[89ab][a-f0-9]{3}-[a-f0-9]{12}$/.test(value);
const id = value => Number.isSafeInteger(value) && value > 0;
const trialRef = value => typeof value === "string" && /^factory\/[a-z0-9][a-z0-9-]{0,79}$/.test(value);
const check = (condition, error) => { if (!condition) throw Error(error); };

export async function runProjectPublication(client, input, trustedPolicy, { write = false } = {}) {
  const profile = parseProjectProfile(trustedPolicy?.project);
  const { repository } = profile;
  const { repositoryId, ownerId, issue, approvalComment, baseSha, baseBranch, headBranch } = trustedPolicy;
  const repositoryOwnerId = trustedPolicy.repositoryOwnerId ?? ownerId;
  const { verificationComment, verificationRun } = trustedPolicy;
  check(!profile.documentationOnly && [repositoryId, repositoryOwnerId, ownerId, issue, approvalComment, verificationComment].every(id) && runId(verificationRun) &&
    sha(baseSha) && trialRef(baseBranch) && trialRef(headBranch) && baseBranch !== headBranch,
  "Invalid trusted project publication policy.");
  const { get } = client;
  const root = "repos/" + repository;
  const endpoint = name => root + "/" + name;
  const taskRecord = input?.receipt ?? input;
  const { brief, plan, gateTask, gatePlan, planDigest, proposal } = taskRecord ?? {};
  check(brief?.repository === repository && brief.issue === issue && brief.baseSha === baseSha &&
    brief.risk === "routine" && taskRecord.state === "reviewed-proposal" &&
    taskRecord.review?.verdict === "clear" && proposal?.review?.verdict === "clear",
  "The receipt does not match the authorized task.");
  const projected = canonicalPlanRecord(brief, plan);
  check(canonicalPlanDigest(repository, projected.task, projected.planned) === planDigest &&
    canonicalPlanDigest(repository, gateTask, gatePlan) === planDigest, "Plan digest mismatch.");
  const paths = projected.planned.allowedPaths;
  check(paths.length > 0 && paths.length <= 3 && paths.every(path => profile.proposalPaths.includes(path)),
    "The reviewed plan is outside project scope.");
  check(Array.isArray(proposal.changes) && proposal.changes.length && proposal.changes.length <= paths.length,
    "Invalid proposed file changes.");
  const changes = proposal.changes.map(({ path, content }) => ({ path, content }));
  check(new Set(changes.map(change => change.path)).size === changes.length &&
    changes.every(change => paths.includes(change.path) && typeof change.content === "string" &&
    change.content.trim() && change.content.length <= 14000 && !change.content.includes("\0") &&
    !/^\s*(?:auth(?:ored)?|co-authored|generated|written|created)[ -]+by\s*:/im.test(change.content)),
  "The proposal contains an invalid or unapproved file.");

  async function readFileAt(path, rev) {
    const file = await get(endpoint("contents/" + path.split("/").map(encodeURIComponent).join("/") + "?ref=" + rev));
    check(file?.type === "file" && file.encoding === "base64" && typeof file.content === "string",
      "GitHub did not provide a regular source file.");
    const bytes = Buffer.from(file.content, "base64");
    const content = bytes.toString("utf8");
    check(Buffer.from(content, "utf8").equals(bytes), "Source is not valid UTF-8.");
    return content;
  }

  const [repo, ticket, verificationEntry, original] = await Promise.all([
    get(root), get(endpoint("issues/" + issue)), get(endpoint("issues/comments/" + verificationComment)),
    Promise.all(paths.map(async path => ({ path, content: await readFileAt(path, baseSha) })))
  ]);
  check(repo.id === repositoryId && repo.owner?.id === repositoryOwnerId && repo.full_name === repository &&
    repo.default_branch !== baseBranch && repo.default_branch !== headBranch, "Repository identity or isolation mismatch.");
  check(ticket?.number === issue && ticket.state === "open" && !ticket.pull_request, "The approved issue is unavailable.");
  check(changes.every(change => original.find(file => file.path === change.path)?.content !== change.content),
    "An unchanged file was included in the proposal.");
  const proposalDigest = hashJson({ version: 1, repository, baseSha, issue, planDigest, original, changes });
  check(proposalDigest === proposal.digest, "Proposal digest mismatch.");
  const verification = proposal.verification;
  check(verification?.state === "passed" && verification.candidateDigest === proposalDigest &&
    sha(verification.sourceTree) && Array.isArray(verification.checks) &&
    verification.checks.length > 0 && verification.checks.length <= 8 &&
    verification.checks.every((result, index) => result?.check === index + 1 &&
      result.exitCode === 0 && result.success === true), "Local verification is missing, failed, or mismatched.");
  const issueUrl = "https://api.github.com/" + endpoint("issues/" + issue);
  const expectedJournal = "**Factory verification** · run " + verificationRun + "\n\n" +
    "Local project verification — passed (candidate SHA-256 " + proposalDigest + ").";
  const isVerifiedEntry = entry => entry?.id === verificationComment && entry.user?.id === ownerId &&
    entry.issue_url === issueUrl && entry.body?.replace(/\r\n/g, "\n") === expectedJournal;
  check(isVerifiedEntry(verificationEntry), "Confirmed local verification journal entry does not match the issue, run, or proposal.");
  const comment = await get(endpoint("issues/comments/" + approvalComment));
  check(comment.id === approvalComment && comment.user?.id === ownerId &&
    comment.issue_url === issueUrl, "Owner approval identity mismatch.");
  let approval;
  try { approval = JSON.parse(comment.body); } catch { throw Error("Owner approval must use the documented JSON record."); }
  const binding = { factoryApproval: 1, repositoryId, issue, baseSha, baseBranch, headBranch, planDigest, proposalDigest };
  check(Object.entries(binding).every(([key, value]) => approval?.[key] === value), "Owner approval does not bind this proposal.");
  if (write) check((await get("user"))?.id === ownerId, "The authenticated publisher is not the configured owner.");

  async function verifyEvidenceIsCurrent() {
    const [current, currentVerification] = await Promise.all([
      get(endpoint("issues/comments/" + approvalComment)), get(endpoint("issues/comments/" + verificationComment))
    ]);
    check(isVerifiedEntry(currentVerification) && currentVerification.updated_at === verificationEntry.updated_at,
      "Local verification journal entry changed.");
    check(current.user?.id === ownerId && current.issue_url === comment.issue_url &&
      current.body === comment.body && current.updated_at === comment.updated_at, "Owner approval changed.");
  }

  async function refs() {
    const [base, head] = await Promise.all([baseBranch, headBranch].map(branch => get(endpoint("git/ref/heads/" + branch))));
    check(base.object?.sha === baseSha && sha(head.object?.sha), "The isolated refs moved.");
    return head.object.sha;
  }

  async function draft(head) {
    const prs = await get(endpoint("pulls?state=all&per_page=100&head=" +
      encodeURIComponent(repo.owner.login + ":" + headBranch) + "&base=" + encodeURIComponent(baseBranch)));
    check(Array.isArray(prs) && prs.length <= 1, "Ambiguous draft publication.");
    const pr = prs[0];
    if (pr) check(pr.state === "open" && pr.draft === true && pr.user?.id === ownerId &&
      pr.head?.repo?.id === repositoryId && pr.base?.repo?.id === repositoryId &&
      pr.head?.sha === head && pr.base?.sha === baseSha &&
      pr.head?.ref === headBranch && pr.base?.ref === baseBranch, "Existing PR does not match the publication.");
    return pr;
  }

  let head = await refs();
  let writes = 0;
  if (head === baseSha) {
    check(!await draft(head), "A draft already exists at the unmodified base.");
    if (!write) return { state: "awaiting-publication", head, proposalDigest, writes };
    await verifyEvidenceIsCurrent();
    await client.commit({ branch: { repositoryNameWithOwner: repository, branchName: headBranch },
      expectedHeadOid: baseSha, message: { headline: "Publish the reviewed factory proposal", body: "Tracks #" + issue + "." },
      fileChanges: { additions: changes.map(({ path, content }) => ({
        path, contents: Buffer.from(content, "utf8").toString("base64")
      })) } });
    head = await refs();
    check(head !== baseSha, "GitHub did not advance the candidate branch.");
    writes++;
  }
  const existing = await get(endpoint("commits/" + head));
  check(existing.sha === head && existing.author?.id === ownerId && existing.parents?.length === 1 &&
    existing.parents[0].sha === baseSha && existing.files?.length === changes.length &&
    existing.files.every(file => file.status === "modified" && changes.some(change => change.path === file.filename)),
  "The candidate commit is outside the reviewed scope.");
  const matches = await Promise.all(changes.map(async change => (await readFileAt(change.path, head)) === change.content));
  check(matches.every(Boolean), "Published file bytes differ from the approved proposal.");
  let pr = await draft(head);
  if (!pr && write) {
    check(await refs() === head, "The branch moved before draft creation.");
    await verifyEvidenceIsCurrent();
    await client.open(endpoint("pulls"), { title: "Review factory proposal for issue #" + issue,
      body: "Tracks #" + issue + ". Proposal SHA-256: " + proposalDigest, draft: true,
      head: headBranch, base: baseBranch });
    pr = await draft(head);
    check(pr, "GitHub did not confirm the draft.");
    writes++;
  }
  check(await refs() === head, "The branch moved while recording the result.");
  return { state: pr ? "reconciled" : "awaiting-draft", head, proposalDigest, writes,
    pullRequest: pr?.html_url ?? null };
}
