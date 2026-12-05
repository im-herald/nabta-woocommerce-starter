# Onboard a project to the software factory

Keep the shared intake, planning, review, proposal, and evidence code together. Place project policy in a versioned project profile. Nabta's trial refs, CI jobs, publication receipt, and database identifiers belong to its reference integration.

A minimal profile for another GitHub project is:

```json
{"version":1,"repository":"example/catalog-service","proposalPaths":["src/catalog.ts"]}
```

Run the adapter from the factory archive. A task brief must name the same repository and an exact base SHA.

```sh
node .factory/live/agent-pair.mjs --plan brief.json --project project.json
node .factory/live/agent-pair.mjs --propose brief.json --project project.json
```

The shared proposal path reads existing public GitHub source files at the reviewed revision. The profile names the exact allowed files. Antigravity generates a candidate and separate Codex invocations review the plan and the candidate. Project tests, evidence issuers, authenticated publication, and an independent required check need their own qualified integration. Register those bindings for each project before enabling publication. Private source ingestion is outside this initial transport. Keep the existing Nabta trial commands for reference verification.

## Start a new project

Read the [factory instructions](../AGENTS.md) before starting. A new project starts with discovery and documented owner acceptance of the resulting brief. The commands below begin after that handoff. The same instructions define the learning checkpoint at delivery.

Use the routine workflow for the first change. It needs access to the GitHub repository, a recorded issue and base commit, and a small explicit file list. Install and sign into the two agent CLIs once on the runner. Existing UTF-8 files in public GitHub repositories are supported by the current proposal reader.

Copy the project profile below and change the repository and allowed files. A new repository needs an initial commit before the factory can plan against a real base. For the first job, record the goal and the test or verification you expect. The plan and its review can run without project CI. A missing test is an unverified result and cannot authorize a release.

First-use path: record the issue, prepare and independently review the plan, prepare the scoped candidate, and review it. The owner can publish a tested candidate as a draft. Automated publication, required production checks, multiple agents for critical work, auto-learning triggers, private source ingestion, and non-GitHub providers are deferred from first-use qualification. The following integration references are available for later rollout.

## Advanced reference: publication and shadow evidence

Use a policy controlled by the operator, separate from the proposal. For an isolated GitHub test, set `project` to an explicit project profile and supply numeric `repositoryId`, `ownerId`, `issue`, and `approvalComment`, the immutable `baseSha`, the numeric `verificationComment` and UUID `verificationRun` from the successful local project verification journal, and distinct, pre-created `baseBranch` and `headBranch` under `factory/`. The default branch is ineligible.

The configured owner records a standalone JSON comment on the issue with `factoryApproval` of 1 and the exact `repositoryId`, `issue`, `baseSha`, `baseBranch`, `headBranch`, `planDigest`, and `proposalDigest`. Use the owner credential only in the publication process. The CLI verifies exact source bytes, both digests, the approval, and expected branch head before writing. It requires a passed local verification receipt and the matching owner-authenticated local project verification comment on the same issue, with the same run and proposal digest. The CLI rechecks both comments before each write. Reinspect before retrying an uncertain write.

```sh
node .factory/live/project-run.mjs --inspect trusted-policy.json receipt.json
node .factory/live/project-run.mjs --publish trusted-policy.json receipt.json
node .factory/live/project-run.mjs --shadow trusted-shadow-policy.json signed-evidence.json
```

The shadow policy has `target` with repository slug, numeric repository ID and PR number, and `enforcement` with the independent issuer public keys, expected CI workflow and app identity, repository ID and base ref. The observer reads the exact GitHub PR, issue and merge parents, then checks signed evidence in read-only mode. CI attestation issuance and a trusted required-check publisher are independently deployed services. The existing Nabta publisher and its workflow remain reference evidence. CI exercises the new portable code with TypeScript and PHP project fixtures rather than granting access to either example repository.

A passing shadow decision also requires live CI provenance. Configure `enforcement.ci` with `workflow` (workflow file path), `expectedBlob` (its Git object ID), `workflowId`, `appId`, `jobId`, `name`, and exact `requiredLines` from the project verification output. The CI receipt supplies the signed run ID. The workflow logs the exact tested merge, head and base as `FACTORY_TESTED_MERGE`, `FACTORY_PR_HEAD`, and `FACTORY_PR_BASE`. The verifier rejects a job tied only to the PR head and a workflow from another source. Different projects supply their own lint, test and build lines.

## Local workflow verification and the GitHub record

Run the factory's contract checks on the operator's machine with Node.js and an authenticated GitHub CLI.

```powershell
node .factory/live/verify-local.mjs "owner/repository#issue"
```

Each check records its start and outcome on the tracking issue. A missing tracking issue or failed start record blocks execution. A failure stops the run. If GitHub cannot confirm a completed result, the runner stops and prints the run ID for reconciliation. Child checks receive selected runtime environment variables and do not receive GitHub credential variables. Detailed process output stays local.

The first-use workflow uses local project tests as well. GitHub hosts the issue and evidence trail. Older Nabta Actions runs are pilot evidence. The planning and proposal commands require a tracked issue and journal the agent handoffs. Other entry points must adopt the same journal before unattended operation.

## Run the project's own tests before reviewing a proposal

Extract the exact GitHub source archive for the task's base SHA into a separate local folder. Supply a trusted local test config describing that folder and the commands you use. For example:

```json
{"workspace":"C:/work/exact-base-archive","commands":[{"program":"node","args":["test/smoke.mjs"]}]}
```

```powershell
node .factory/live/agent-pair.mjs --propose brief.json --project project.json --test-config local-test.json
```

The runner verifies every tracked file against the pinned GitHub tree, copies only tracked files, applies the proposal in the temporary copy, runs the named commands and checks the candidate bytes again. Use an executable that works without a shell. Set up dependencies through trusted commands where required. The source folder stays untouched. This is a supervised workspace copy, with normal user process privileges rather than OS-level containment. The initial format accepts regular tracked files; symlinks, submodules and truncated GitHub trees fail closed.

A failed test returns `project-test-blocked` before candidate review. Passed evidence and the exact candidate digest are recorded on the issue and supplied to Codex. Raw test diagnostics stay local. Omitting `--test-config` retains planning and proposal compatibility, with no project test evidence and no claim of tested readiness. Tests run on the operator machine.
