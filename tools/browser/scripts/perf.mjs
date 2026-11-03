// Page metrics (requests, transfer KB, DOMContentLoaded, load, TTFB, fonts) for the key pages, fresh context, cold then warm.
export default async function ({ page, context, settle, pageMetrics, BASE, args }) {
  const pages = (args && args.pages) || [['home', '/'], ['shop', '/shop/'], ['product', '/product/%D9%87%D8%A7%D8%AA%D9%81-%D9%86%D9%8E%D8%A8%D9%92%D8%B6%D8%A9-%D8%A8%D8%B1%D9%88/'], ['cart', '/cart/'], ['checkout', '/checkout/']];
  const out = [];
  await page.goto(BASE + '/?add-to-cart=22', { waitUntil: 'domcontentloaded' }).catch(() => {});
  await page.waitForTimeout(800);
  for (const [name, u] of pages) {
    for (const pass of ['cold', 'warm']) {
      if (pass === 'cold') { await context.clearCookies().catch(() => {}); await page.goto(BASE + '/?add-to-cart=22', { waitUntil: 'domcontentloaded' }).catch(() => {}); await page.waitForTimeout(500); }
      await page.goto(BASE + u, { waitUntil: 'load', timeout: 60000 });
      await page.waitForTimeout(1500);
      const m = await pageMetrics(page);
      const lcp = await page.evaluate(() => new Promise(r => { let v = null; try { const po = new PerformanceObserver(l => { const e = l.getEntries(); if (e.length) v = Math.round(e[e.length - 1].startTime); }); po.observe({ type: 'largest-contentful-paint', buffered: true }); } catch {} setTimeout(() => r(v), 300); }));
      const cls = await page.evaluate(() => new Promise(r => { let v = 0; try { const po = new PerformanceObserver(l => { for (const e of l.getEntries()) if (!e.hadRecentInput) v += e.value; }); po.observe({ type: 'layout-shift', buffered: true }); } catch {} setTimeout(() => r(Math.round(v * 1000) / 1000), 300); }));
      const byType = await page.evaluate(() => { const o = {}; for (const r of performance.getEntriesByType('resource')) { const t = r.initiatorType || 'other'; o[t] = o[t] || { n: 0, kb: 0 }; o[t].n++; o[t].kb += Math.round((r.transferSize || 0) / 1024); } return o; });
      out.push({ name, pass, url: u, requests: m.requests, transferKB: m.transferKB, ttfb: m.ttfb, domContentLoaded: m.domContentLoaded, load: m.load, lcp, cls, images: m.images, fonts: m.fonts.length, byType });
    }
  }
  return out;
}
