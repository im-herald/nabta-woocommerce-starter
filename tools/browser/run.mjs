// Usage: node run.mjs <script.mjs> [--mobile] [--profile=name] [--rm] [--headed] [--w=1440] [--h=900] ['{"json":"args"}']
// The script must `export default async function (ctx) {}` where
// ctx = { page, context, browser, log, close, launch, settle, pageMetrics, BASE, outPath, args }
import { launch, settle, pageMetrics, BASE, outPath } from './lib.mjs';
import path from 'node:path';
import { pathToFileURL } from 'node:url';
const [,, script, ...rest] = process.argv;
if (!script) { console.error('usage: node run.mjs <script.mjs> [flags] [json]'); process.exit(2); }
const flag = n => rest.includes('--' + n);
const val = n => { const f = rest.find(a => a.startsWith('--' + n + '=')); return f ? f.slice(n.length + 3) : undefined; };
const jsonArg = rest.find(a => a.startsWith('{') || a.startsWith('['));
const args = jsonArg ? JSON.parse(jsonArg) : {};
const mod = await import(pathToFileURL(path.resolve(script)).href);
const session = await launch({ mobile: flag('mobile'), reducedMotion: flag('rm'), profile: val('profile'), headed: flag('headed'), width: +(val('w') || 1440), height: +(val('h') || 900), dark: flag('dark') });
let code = 0;
try {
  const result = await mod.default({ ...session, launch, settle, pageMetrics, BASE, outPath, args });
  console.log(JSON.stringify({ ok: true, locality: session.locality, result, consoleErrors: session.log.console, pageErrors: session.log.errors, failedRequests: session.log.failed }, null, 1));
} catch (e) {
  code = 1;
  console.log(JSON.stringify({ ok: false, error: String(e && e.stack || e), consoleErrors: session.log.console, pageErrors: session.log.errors, failedRequests: session.log.failed }, null, 1));
} finally { await session.close(); }
process.exit(code);
