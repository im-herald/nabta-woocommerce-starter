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
