# Software Factory instructions

Apply this workflow to factory work in this repository and to projects you operate from this factory archive. Record the work in the target GitHub issue under the authenticated owner account. Keep records and deliverables in English. Run tests locally. Use the approved remote publisher for commits and draft pull requests. Keep local Git out of this workflow.

## Select the entry point

- Start a new project, an unformed idea, or a foundational product change with a discovery conversation. Open a GitHub issue with the raw idea and record each decision as it is made. Read [factory-intake](.agents/skills/factory-intake/SKILL.md) before you start.
- For a raw idea, use the grill-me questioning approach. For work with existing specifications, decisions, or documentation, use the grill-with-docs approach: read the relevant material first, resolve contradictions, then ask about what remains undecided. Use a dedicated skill if available. Otherwise apply the instructions here and in factory-intake.
- Ask focused questions in order of consequence. Establish the problem, intended users, expected outcome, in-scope and out-of-scope work, constraints, and acceptance criteria. Record consequential decisions and unanswered questions in the issue. Obtain the owner's acceptance of the recorded discovery summary before invoking planning or implementation.
- A routine task with a complete, accepted brief can start at planning. Verify that the issue records the goal, acceptance criteria, exact base revision, allowed files, and risk. Return to intake when a material decision remains open.

## Load and apply the right instructions

| Phase | Required instructions | Stop or handoff |
| --- | --- | --- |
| Discovery and clarification | [factory-intake](.agents/skills/factory-intake/SKILL.md) and the discovery rules above | Record the owner's acceptance before planning a new or foundational project. |
| Planning and task breakdown | [factory-intake](.agents/skills/factory-intake/SKILL.md) and [factory-plan](.agents/skills/factory-plan/SKILL.md) | Give Antigravity the accepted brief and require verifiable tasks. Record the plan and open questions in the issue. |
| Independent plan review | [factory-review](.agents/skills/factory-review/SKILL.md) | Use a separate read-only Codex invocation. Resolve blockers before implementation. Follow the owner and challenger requirements for critical work. |
| Implementation | [factory-implementation](.agents/skills/factory-implementation/SKILL.md) and [factory-verification](.agents/skills/factory-verification/SKILL.md) | Give Antigravity the reviewed plan and exact source revision. Keep edits within the approved scope. |
| Local verification | [factory-verification](.agents/skills/factory-verification/SKILL.md) | Run the project's trusted commands locally. Record the result and exact candidate digest before candidate review. A failed or missing result blocks publication. |
| Independent candidate and fix review | [factory-review](.agents/skills/factory-review/SKILL.md) and [factory-verification](.agents/skills/factory-verification/SKILL.md) | Use a separate read-only Codex invocation. When a fix changes the candidate, repeat local verification and review for the new digest. |
| Publication and handoff | Follow the [onboarding and publication instructions](docs/factory-onboarding.md) | Require the owner's approval of the tested and reviewed digest, publish an isolated draft, and record the commit and PR in the issue. The owner controls merging and release. |
| Learning at handoff | [factory-learning](.agents/skills/factory-learning/SKILL.md) | Check the issue history for repeated work. Record the decision, even if there is nothing to automate. Route any new skill or script through review and approval. |

Use the normal factory runner for planning, proposal preparation, testing, and their reviews. It loads the named project skill files directly into model handoffs and reports the file digests. The table also governs manual sessions. Read the linked instructions before acting in a manual phase, and stop and record the blocker if a required project skill is missing. Discovery acceptance and the learning checkpoint in this file are agent instructions. They currently require the agent to follow and record them.
