import { spawnSync } from "node:child_process";
import { fileURLToPath } from "node:url";
import { openGitHubJournal } from "./github-journal.mjs";

const [target, ...extra] = process.argv.slice(2);
const match = target?.match(/^([^#]+)#([1-9]\d*)$/);
if (!match || extra.length) {
  console.error('Usage: node .factory/live/verify-local.mjs "owner/repository#issue"');
  process.exitCode = 2;
} else {
  const root = fileURLToPath(new URL("../../", import.meta.url));
  const steps = [
    ["Mandatory GitHub journal contract", [".factory/pilot/github-journal-test.mjs"]],
    ["Gate acceptance fixtures", [".factory/pilot/gate.mjs", "--self-test"]],
    ["Factory skill inventory", [".factory/live/agent-pair.mjs", "--skills"]],
    ["Proposal contract", [".factory/pilot/proposal-test.mjs"]],
    ["Local project candidate verification", [".factory/pilot/local-project-test.mjs"]],
    ["Project profiles and planning scope", [".factory/pilot/project-profile-test.mjs"]],
    ["Portable publication, recovery and shadow gate", [".factory/pilot/project-publication-test.mjs"]],
    ["Reference publication contract", [".factory/pilot/publication-test.mjs"]],
    ["Signed evidence and scope contracts", [".factory/pilot/shadow-test.mjs"]],
    ...["agent-pair", "proposal", "project-run", "publish-trial", "github-audit"].map(name =>
      ["Syntax check for " + name, ["--check", ".factory/live/" + name + ".mjs"]])
  ];
  const env = Object.fromEntries(Object.entries(process.env).filter(([key]) =>
    /^(?:PATH|PATHEXT|SYSTEMROOT|WINDIR|TEMP|TMP|TMPDIR|HOME|USERPROFILE|LANG|LC_ALL)$/i.test(key)));
  try {
    const journal = await openGitHubJournal(match[1], Number(match[2]));
    console.log("Factory verification run " + journal.run);
    for (const [name, args] of steps) {
      await journal.step(name, () => {
        const child = spawnSync(process.execPath, args, { cwd: root, env, stdio: "inherit",
          windowsHide: true, timeout: 120000 });
        if (child.error || child.status !== 0) {
          throw Error(name + " did not pass locally (" + (child.error?.code ?? child.status ?? child.signal) + ").");
        }
      });
    }
    console.log("All local verification steps passed and were recorded on GitHub.");
  } catch (error) {
    console.error(error.message);
    process.exitCode = 1;
  }
}
