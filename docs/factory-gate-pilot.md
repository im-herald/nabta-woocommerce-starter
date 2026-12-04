# Software factory gate rehearsal

Tracking issue: [#1](https://github.com/im-herald/nabta-woocommerce-starter/issues/1).

## Scope

The rehearsal checks three decisions using synthetic receipts: starting implementation, publishing a patch, and determining technical merge readiness. It leaves the WordPress theme, plugins, and storefront behavior unchanged. The dedicated CI job runs the scripts from an archive of the precise branch commit without setting up a Git checkout.

## Run the self-tests

```sh
node .factory/pilot/gate.mjs --self-test
```

Use Node.js 20 or newer. To inspect or audit an example receipt:

```sh
node .factory/pilot/gate.mjs --example merge-ready > receipt.json
node .factory/pilot/gate.mjs --audit receipt.json
```

Audit returns `0` when the facts satisfy the tested stage, `1` when evidence blocks progress, and `2` for invalid input or usage. The example uses placeholders throughout. Keep scratch receipts out of project history.

| Decision | Evidence checked |
| --- | --- |
| Start implementation | Recorded issue, acceptance criteria, scope, plan digest, a clear plan review, and a revision-specific source snapshot. Critical work also requires an independent challenger and owner approval. |
| Publish | Allowed files, metadata checks, protected paths, and a matching branch head. |
| Merge readiness | An open pull request linked to the issue, current revisions, correctly bound review evidence, and explicit success from trusted CI. |

The metadata guard rejects common authorship trailers and flags Arabic script in the checked fields. The project convention is English for all records, no AI authorship credit, and actual discoverer attribution in `Found by` when relevant.

## Live implementation boundary

The rehearsal is a self-test. It accepts synthetic input intentionally and grants no authority to publish, merge, or release. Keep the rehearsal check separate from the eventual required `factory-gate`. A live collector must verify evidence from GitHub and the separate Codex runner, bind it to current revisions, and retrieve owner approvals from a channel the publisher cannot impersonate. Keep the trusted check and its configuration outside the pull request being evaluated.

Record the next milestones in the tracking issue: connect the local agents, verify a real blocked and passing case on an isolated branch rule, then decide whether to enable the required check on `main`. Mohannad Hamdy retains the merge and release decisions.

## Local planning handoff

Use an archive of the factory branch. The adapter starts Antigravity in planning mode in a temporary folder, validates the proposed paths, and sends the exact plan and its SHA-256 digest to Codex in read-only mode. It stops if Antigravity reports questions, either CLI fails, either response is invalid, or Codex reports blockers. The planning handoff produces an audit record on stdout. It does not publish or grant approval.

```powershell
node .factory/live/agent-pair.mjs --preflight
node .factory/live/agent-pair.mjs --plan brief.json
```

Use authenticated local CLIs. On Windows, the adapter launches native executables directly. If they are outside PATH, set `FACTORY_AGY_BIN` and `FACTORY_CODEX_BIN` to their absolute `.exe` paths. Preflight checks the versions. A successful plan run is the separate account and output-contract test.

The brief contains `repository`, `issue`, `title`, `baseSha`, `risk` (`routine` or `critical`), `goal`, `acceptance`, and `paths`. The gate recomputes the shared digest from the reviewed task identity, acceptance criteria, base, risk, steps, verification, and allowed paths. Use the actual GitHub issue number and base commit. Write the goal and acceptance criteria in English. Supply only the repository-relative files the task can change. The pilot rejects changes under `.github` and `.factory`. Factory infrastructure changes use the separate, owner-reviewed bootstrap path.

## Live GitHub evidence audit

The draft's branch runs a separate read-only job after the rehearsal. It follows the exact Actions run ID, checks the current pull request head and base on GitHub, validates the scope of the changed files and author, and confirms the preceding rehearsal job succeeded for that head. It re-reads the PR and base branch before logging the evidence. The audit deliberately reports pending merge readiness while authenticated review and actual rule enforcement remain outstanding.

Authentication, the operator's approval channel, and expected-source branch protection are independent requirements. A planning JSON file or a green rehearsal cannot replace those requirements.

## Project skills and documentation proposal

Project skills live under `.agents/skills`. Run `node .factory/live/agent-pair.mjs --skills` to validate the files and print SHA-256 records. The adapter explicitly loads the relevant instructions from the archive into each stage. It also loads the learning skill for inventory validation. Learning automation has no runtime trigger yet.

```powershell
node .factory/live/agent-pair.mjs --propose brief.json
```

Use a routine brief for up to three existing documentation files. The adapter requires a fresh clear plan, reads the approved files at the exact public base SHA, checks the structured change against the reviewed scope, then sends the exact candidate for read-only Codex review. The result includes plan, skill, and candidate digests. No candidate file is written to the repository. A clear proposal supplies evidence for later publication, candidate CI, and production enforcement. Record local authentication and proposal verification in issue #6.

## Isolated publishing and replay

The publication runner is limited to the pinned #6 receipt and the #7 trial refs. Use Node.js and the authenticated GitHub CLI to run a write. The wrapper calls GitHub's expected-head GraphQL operation and can open only a draft pull request.

```powershell
node .factory/live/publish-trial.mjs --reconcile
node .factory/live/publish-trial.mjs --dry-run path-to-receipt.json
node .factory/live/publish-trial.mjs --publish path-to-receipt.json
```

A dry run verifies the exact receipt and inspects GitHub using read access. Reconciliation verifies the existing commit, draft, and expected-source CI; the existing #8 should return `reconciled` with zero writes. If a write times out, reconcile before retrying. An unexpected branch head or changed evidence blocks progress. GitHub CLI authentication stays in this process and is not forwarded to the agents. The repository owner controls merge and release. The pinned trial provides no production publication authority. See issue #9 for hosted and Windows verification.

Issue #10 uses separate pre-created branches for the first authenticated write. Use `--inspect-fresh` for a read-only state probe, then `--publish-fresh path-to-receipt.json`. On the untouched trial, the first run should make two writes (one commit and one draft PR). After its exact workflow succeeds, the second run should make zero writes. Keep #8 and the original trial branches as independent replay evidence.

## Production evidence shadow verifier

The routine-only verifier reads the current PR head, base, test-merge parents and changed paths. A valid decision requires an unexpired Ed25519 attestation from each of four distinct trusted roles. Plan review is bound to the issue, exact base and plan digest. Source review, owner approval and CI attestations also bind the pull request and exact head and test-merge revision. The CI issuer must independently validate successful CI and sign the pinned workflow and app identity. A required job name or a claimed verdict alone cannot authenticate a result.

The hosted shadow observer reads isolated draft #11 twice and records the expected blocked decision with no production evidence. The positive path uses ephemeral test keys. Keep real issuer keys and the eventual check publisher outside the change-producing environment. The shadow verdict publishes no status and grants no merge authority. Production activation and critical approval qualification remain open in issue #12.

The additional `--merge-trial` observation verifies #16 against the pinned Actions workflow, run, job, workflow blob on base, head and test merge, and the test-merge SHA printed in the successful job log. The six PHP behavior cases must appear in that log. This is a read-only provenance check. It does not sign a CI receipt, publish GitHub checks, or reuse plan and approvals from the original #14 base.

See [factory onboarding](factory-onboarding.md) for the portable project interface. The publication and shadow commands above are pinned Nabta reference trials.

For current factory contract tests, use the [local verification command](factory-onboarding.md#local-workflow-verification-and-the-github-record). The hosted runs described above are historical rehearsal evidence. The factory draft no longer schedules the rehearsal workflow on GitHub.
