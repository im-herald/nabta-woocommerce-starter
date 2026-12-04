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
