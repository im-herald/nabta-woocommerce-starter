// Verification-only wrapper: serves a patched copy of the theme's app.js (out/review-r1/patch/app.js) through
// route interception so the round can proceed despite the renderer-crash bug reported in round-1.md. The theme file
// on disk is NOT modified. Usage: node run.mjs scripts/with-patch.mjs [flags] '{"script":"capture-all.mjs","args":{...}}'
import path from 'node:path';
import fs from 'node:fs';
import { pathToFileURL, fileURLToPath } from 'node:url';

const here = path.dirname(fileURLToPath(import.meta.url));

export async function applyPatch(context) {
  const patched = path.join(here, '..', 'out', 'review-r1', 'patch', 'app.js');
  if (!fs.existsSync(patched)) throw new Error('patched app.js missing: ' + patched);
  const body = fs.readFileSync(patched, 'utf8');
  await context.route(u => /\/themes\/nabta\/assets\/js\/app\.js(\?|$)/.test(u.href), route => route.fulfill({ status: 200, contentType: 'application/javascript; charset=utf-8', body }));
  return patched;
}

export default async function (ctx) {
  const patched = await applyPatch(ctx.context);
  const target = ctx.args && ctx.args.script;
  if (!target) return { patched, note: 'no script given' };
  const mod = await import(pathToFileURL(path.join(here, target)).href);
  const result = await mod.default({ ...ctx, args: (ctx.args && ctx.args.args) || {} });
  return { patched, result };
}
