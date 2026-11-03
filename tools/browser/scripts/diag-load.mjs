// Loads a list of paths and reports readyState/time per page. Usage: node run.mjs scripts/with-patch.mjs '{"script":"diag-load.mjs","args":{"urls":["/","/shop/"]}}'
export default async function ({ page, BASE, args }) {
  const out = [];
  for (const u of (args.urls || ['/'])) {
    const t0 = Date.now();
    try {
      await page.goto(BASE + u, { waitUntil: 'domcontentloaded', timeout: 25000 });
      await page.waitForLoadState('load', { timeout: 15000 }).catch(() => {});
      const s = await page.evaluate(() => ({ readyState: document.readyState, title: document.title.slice(0, 50), h: document.documentElement.scrollHeight, wishCounter: (document.querySelector('.wishlist_products_counter_number') || {}).textContent }));
      out.push({ u, ms: Date.now() - t0, ...s });
    } catch (e) { out.push({ u, ms: Date.now() - t0, err: String(e.message || e).split('\n')[0].slice(0, 100) }); }
  }
  return out;
}
