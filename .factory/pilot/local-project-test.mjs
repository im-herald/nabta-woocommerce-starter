import assert from "node:assert/strict";
import { mkdtemp, mkdir, readFile, realpath, rm, writeFile } from "node:fs/promises";
import { tmpdir } from "node:os";
import { basename, dirname, join } from "node:path";
import { gitBlobId, safeTreePath, verifyProjectCandidate } from "../live/project-test.mjs";

assert.equal(safeTreePath("../outside.txt"), false);
assert.equal(safeTreePath("nested/.git/config"), false);
assert.equal(safeTreePath("docs/CON.txt"), false);
assert.equal(safeTreePath("src/app.js"), true);
const root = await realpath(tmpdir()), work = await mkdtemp(join(root, "factory-project-test-"));
if (dirname(work) !== root || !basename(work).startsWith("factory-project-test-")) throw Error("Unsafe test path.");
try {
  const workspace = join(work, "source");
  await mkdir(workspace);
  const filename = "sample.txt", original = "before\n", replacement = "after\n";
  await writeFile(join(workspace, filename), original);
  const baseSha = "a".repeat(40), treeSha = "b".repeat(40);
  const config = { workspace, commands: [{ program: "fixture", args: ["check"] }] };
  const context = { repository: "example/project", baseSha, candidateDigest: "c".repeat(64),
    changes: [{ path: filename, content: replacement }] };
  const get = async url => url.includes("/git/commits/") ? { sha: baseSha, tree: { sha: treeSha } } :
    { sha: treeSha, truncated: false, tree: [{ type: "blob", mode: "100644", path: filename,
      sha: gitBlobId(Buffer.from(original)) }] };
  for (const exitCode of [0, 1]) {
    const trial = join(work, "case-" + exitCode);
    await mkdir(trial);
    const result = await verifyProjectCandidate(config, context, trial, get, (program, args, opts) => {
      assert.equal(program, "fixture");
      assert.deepEqual(args, ["check"]);
      assert.equal(opts.shell, false);
      assert.equal(opts.cwd, join(trial, "project-test"));
      return { status: exitCode };
    });
    assert.equal(result.state, exitCode === 0 ? "passed" : "failed");
    assert.equal(result.candidateDigest, context.candidateDigest);
    assert.equal(await readFile(join(trial, "project-test", filename), "utf8"), replacement);
  }
  assert.equal(await readFile(join(workspace, filename), "utf8"), original);
  await writeFile(join(workspace, filename), "unexpected\n");
  const bad = join(work, "bad");
  await mkdir(bad);
  await assert.rejects(verifyProjectCandidate(config, context, bad, get, () => assert.fail("Tests started on stale bytes")),
    /Source differs/);
} finally {
  await rm(work, { recursive: true, force: true, maxRetries: 5, retryDelay: 200 });
}
console.log("Local candidate, test status and immutable project scope checks passed.");
