import { spawnSync } from "node:child_process";
import { createHash } from "node:crypto";
import { lstat, mkdir, readFile, realpath, writeFile } from "node:fs/promises";
import { dirname, isAbsolute, join, relative, resolve, sep } from "node:path";

const revision = value => typeof value === "string" && /^[0-9a-f]{40}$/.test(value);
const within = (root, target) => {
  const child = relative(root, target);
  return child && !isAbsolute(child) && child !== ".." && !child.startsWith(".." + sep);
};
export const safeTreePath = value => typeof value === "string" &&
  !/[\\:\x00-\x1f<>|"?*]/.test(value) &&
  value.split("/").every(part => part && !/^\.\.?$|^\.git$|[. ]$/i.test(part) &&
    !/^(?:con|prn|aux|nul|com[1-9]|lpt[1-9])(?:\.|$)/i.test(part));
export function gitBlobId(bytes) {
  return createHash("sha1").update("blob " + bytes.length + "\0").update(bytes).digest("hex");
}

export function validateTestConfig(config) {
  if (!isAbsolute(typeof config?.workspace === "string" ? config.workspace : "") ||
      !Array.isArray(config.commands) || !config.commands.length || config.commands.length > 8 ||
      !config.commands.every(command => typeof command?.program === "string" && command.program.trim() &&
        !/[\r\n\0]/.test(command.program) && Array.isArray(command.args) &&
        command.args.every(arg => typeof arg === "string" && !/[\r\n\0]/.test(arg)))) {
    throw Error("Supply an absolute source workspace and trusted test commands as program/args.");
  }
  return config;
}

export async function verifyProjectCandidate(config, context, cwd, get, run = spawnSync) {
  validateTestConfig(config);
  const { repository, baseSha, changes, candidateDigest } = context;
  const prefix = "repos/" + repository;
  const commit = await get(prefix + "/git/commits/" + baseSha);
  if (commit?.sha !== baseSha || !revision(commit.tree?.sha)) throw Error("Pinned source commit unavailable.");
  const tree = await get(prefix + "/git/trees/" + commit.tree.sha + "?recursive=1");
  if (tree?.sha !== commit.tree.sha || tree.truncated !== false || !Array.isArray(tree.tree)) {
    throw Error("The complete tracked source tree could not be verified.");
  }
  const entries = tree.tree.filter(entry => entry.type !== "tree");
  const names = new Set();
  for (const entry of entries) {
    const key = process.platform === "win32" ? entry.path?.toLowerCase() : entry.path;
    if (entry.type !== "blob" || !["100644", "100755"].includes(entry.mode) || !safeTreePath(entry.path) ||
      !revision(entry.sha) || names.has(key)) throw Error("The archive contains an unsupported or ambiguous tracked entry.");
    names.add(key);
  }
  const replacements = new Map(changes.map(({ path, content }) => [path, content]));
  if (!changes.length || replacements.size !== changes.length ||
      !changes.every(({ path }) => entries.some(entry => entry.path === path))) throw Error("Candidate is outside the tracked source.");
  const source = await realpath(config.workspace);
  const staging = join(cwd, "project-test");
  await mkdir(staging);
  for (const entry of entries) {
    const input = resolve(source, entry.path);
    const output = resolve(staging, entry.path);
    if (!within(source, input) || !within(staging, output) ||
        !(await lstat(input)).isFile() || await realpath(input) !== input) {
      throw Error("Source path is not a regular archived file: " + entry.path);
    }
    const bytes = await readFile(input);
    if (gitBlobId(bytes) !== entry.sha) throw Error("Source differs from the exact GitHub tree: " + entry.path);
    await mkdir(dirname(output), { recursive: true });
    await writeFile(output, replacements.get(entry.path) ?? bytes,
      { flag: "wx", mode: entry.mode === "100755" ? 0o755 : 0o644 });
  }

  const env = Object.fromEntries(Object.entries(process.env).filter(([key]) =>
    /^(?:PATH|PATHEXT|SYSTEMROOT|WINDIR|TEMP|TMP|TMPDIR|HOME|USERPROFILE|LANG|LC_ALL)$/i.test(key)));
  const results = [];
  for (const [index, command] of config.commands.entries()) {
    const result = run(command.program, command.args, { cwd: staging, env, shell: false,
      timeout: 120000, windowsHide: true, maxBuffer: 512 * 1024, encoding: "utf8" });
    results.push({ check: index + 1, exitCode: result.status, success: !result.error && result.status === 0 });
    if (!results.at(-1).success) {
      const output = [result.stdout, result.stderr].filter(Boolean).join("\n").slice(-6000);
      if (output) console.error(output);
      break;
    }
  }
  const unchanged = await Promise.all(changes.map(async change => {
    const file = resolve(staging, change.path);
    return within(staging, file) && (await lstat(file)).isFile() && await realpath(file) === file &&
      (await readFile(file)).equals(Buffer.from(change.content, "utf8"));
  }));
  return { state: results.every(item => item.success) && unchanged.every(Boolean) ? "passed" : "failed",
    candidateDigest, sourceTree: tree.sha, checks: results };
}
