import { createHash } from "node:crypto";
import { readFile } from "node:fs/promises";

const stages = {
  plan: ["factory-intake", "factory-plan"],
  planReview: ["factory-review"],
  proposal: ["factory-implementation", "factory-verification"],
  proposalReview: ["factory-review", "factory-verification"],
  learning: ["factory-learning"]
};

export function hashJson(value) {
  return createHash("sha256").update(JSON.stringify(value), "utf8").digest("hex");
}

export async function loadStageSkills(stage) {
  const names = Object.hasOwn(stages, stage) ? stages[stage] : undefined;
  if (!names) throw Error("Unknown factory skill stage.");
  const skills = await Promise.all(names.map(async (name) => {
    const url = new URL("../../.agents/skills/" + name + "/SKILL.md", import.meta.url);
    const text = (await readFile(url, "utf8")).replace(/\r\n/g, "\n");
    const match = text.match(/^---\nname: ([a-z-]+)\ndescription: ([^\n]+)\n---\n\n([\s\S]+)$/);
    if (!match || match[1] !== name || !match[3].trim() || text.length > 5000) {
      throw Error("Invalid project skill: " + name);
    }
    return { name, digest: createHash("sha256").update(text, "utf8").digest("hex"), instructions: match[3].trim() };
  }));
  return {
    instructions: skills.map(({ name, instructions }) => name + "\n" + instructions).join("\n\n"),
    receipts: skills.map(({ name, digest }) => ({ name, digest }))
  };
}
