// Diagnostic: which requests stay pending while the page loads. Usage: node run.mjs scripts/diag-pending.mjs '{"url":"/","wait":20000}'
export default async function ({ page, BASE, args }) {
  const pending = new Map();
  const done = [];
  page.on('request', r => pending.set(r, { url: r.url(), type: r.resourceType(), t: Date.now() }));
  page.on('requestfinished', r => { const p = pending.get(r); if (p) { done.push({ ...p, ms: Date.now() - p.t, status: r.response() ? 'ok' : '?' }); pending.delete(r); } });
  page.on('requestfailed', r => { const p = pending.get(r); if (p) { done.push({ ...p, ms: Date.now() - p.t, failed: r.failure() && r.failure().errorText }); pending.delete(r); } });
  const url = BASE + (args.url || '/');
  const t0 = Date.now();
  let gotoErr = null;
  try { await page.goto(url, { waitUntil: 'commit', timeout: 30000 }); } catch (e) { gotoErr = String(e.message || e); }
  const committed = Date.now() - t0;
  await page.waitForTimeout(args.wait || 20000);
  const state = await page.evaluate(() => ({ readyState: document.readyState, title: document.title, scripts: document.scripts.length, bodyLen: document.body ? document.body.innerHTML.length : 0 })).catch(e => ({ err: String(e) }));
  return {
    url, gotoErr, committedMs: committed, state,
    pending: Array.from(pending.values()).map(p => ({ url: p.url.slice(0, 160), type: p.type, ageMs: Date.now() - p.t })),
    slowest: done.sort((a, b) => b.ms - a.ms).slice(0, 8).map(d => ({ url: d.url.slice(0, 120), type: d.type, ms: d.ms, failed: d.failed })),
    counts: { done: done.length, pending: pending.size },
  };
}
