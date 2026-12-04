import { createHash } from "node:crypto";

export function canonicalPlanDigest(repository, task, plan) {
  const reviewed = {
    version: 1,
    repository,
    task: {
      number: task.number,
      title: task.title,
      acceptanceCriteria: task.acceptanceCriteria
    },
    plan: {
      issue: plan.issue,
      baseSha: plan.baseSha,
      risk: plan.risk,
      steps: plan.steps,
      verification: plan.verification,
      allowedPaths: plan.allowedPaths
    }
  };
  return createHash("sha256").update(JSON.stringify(reviewed), "utf8").digest("hex");
}
