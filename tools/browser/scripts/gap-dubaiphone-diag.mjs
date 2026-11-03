// Diagnostic: can the headed local Chrome load dubaiphone.net with its static CDN? Logs every step to out/gap-dubaiphone-log.txt
import fs from 'node:fs';
const SITE = 'https://www.dubaiphone.net/';
export default async function ({ page, outPath, log }) {
  const L = (m) => fs.appendFileSync(outPath('gap-dubaiphone-log.txt'), new Date().toISOString() + ' ' + m + '\n');
  L('start');
  const t0 = Date.now();
  try { await page.goto(SITE, { waitUntil: 'commit', timeout: 45000 }); L('commit ' + (Date.now() - t0)); } catch (e) { L('goto err ' + e.message); }
  try { await page.waitForLoadState('domcontentloaded', { timeout: 30000 }); L('dcl ' + (Date.now() - t0)); } catch (e) { L('dcl err ' + e.message); }
  try { await page.waitForLoadState('load', { timeout: 30000 }); L('load ' + (Date.now() - t0)); } catch (e) { L('load err ' + e.message); }
  await page.waitForTimeout(3000);
  const info = await page.evaluate(() => ({ title: document.title, url: location.href, styles: Array.from(document.styleSheets).map(s => { try { return (s.href || 'inline') + ':' + s.cssRules.length; } catch (e) { return (s.href || 'inline') + ':ERR'; } }), next: !!document.getElementById('__NEXT_DATA__'), bodyLen: document.body.innerText.length, imgs: document.images.length, brokenImgs: Array.from(document.images).filter(i => i.complete && i.naturalWidth === 0 && i.getAttribute('src')).length }));
  L('info ' + JSON.stringify(info));
  const hosts = log.failed.reduce((a, f) => { const h = (f.url.match(/https?:\/\/([^\/]+)/) || [])[1]; a[h + (f.status ? ':' + f.status : ':' + f.error)] = (a[h + (f.status ? ':' + f.status : ':' + f.error)] || 0) + 1; return a; }, {});
  L('failed ' + JSON.stringify(hosts));
  fs.writeFileSync(outPath('gap-dubaiphone-home.html'), await page.content());
  L('html saved');
  await page.screenshot({ path: outPath('gap-dubaiphone-diag-top-1440.png') });
  L('shot');
  return { info, hosts };
}
