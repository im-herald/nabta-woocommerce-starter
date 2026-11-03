// Usage: node shot.mjs <url-or-path> <out.png> [--mobile] [--full] [--w=1440] [--h=900] [--rm] [--dark]
//        [--profile=name] [--wait=ms] [--click=sel] [--hover=sel] [--focus=sel] [--metrics]
import { launch, settle, pageMetrics, BASE, outPath } from './lib.mjs';
import fs from 'node:fs';
const [,, target, out, ...rest] = process.argv;
if (!target || !out) { console.error('usage: node shot.mjs <url> <out.png> [flags]'); process.exit(2); }
const flag = n => rest.includes('--' + n);
const val = n => { const f = rest.find(a => a.startsWith('--' + n + '=')); return f ? f.slice(n.length + 3) : undefined; };
// Git Bash (MSYS) rewrites a leading "/path" argument into "C:/Program Files/Git/path"; undo that.
const unmangled = target.replace(/^[A-Za-z]:\/Program Files\/Git\//, '/');
const url = /^https?:|^file:/.test(unmangled) ? unmangled : BASE + unmangled;
const { page, log, close, locality, headless } = await launch({ mobile: flag('mobile'), width: +(val('w') || 1440), height: +(val('h') || 900), reducedMotion: flag('rm'), profile: val('profile'), dark: flag('dark') });
let code = 0;
try {
  await page.goto(url, { waitUntil: 'domcontentloaded', timeout: 60000 });
  await settle(page);
  if (val('click')) { await page.click(val('click')); await page.waitForTimeout(600); }
  if (val('hover')) { await page.hover(val('hover')); await page.waitForTimeout(400); }
  if (val('focus')) { await page.focus(val('focus')); await page.waitForTimeout(200); }
  if (val('wait')) await page.waitForTimeout(+val('wait'));
  const file = outPath(out);
  await page.screenshot({ path: file, fullPage: flag('full') });
  const m = await pageMetrics(page);
  const report = { locality, headless, url, file, metrics: m, consoleErrors: log.console, pageErrors: log.errors, failedRequests: log.failed };
  fs.writeFileSync(file.replace(/\.(png|jpg|jpeg)$/i, '') + '.json', JSON.stringify(report, null, 1));
  console.log(JSON.stringify(flag('metrics') ? report : { file, overflowX: m.overflowX, broken: m.brokenImages.length, consoleErrors: log.console.length, pageErrors: log.errors.length, failed: log.failed.length, title: m.title }));
} catch (e) { code = 1; console.log(JSON.stringify({ ok: false, error: String(e && e.message || e) })); }
finally { await close(); }
process.exit(code);
