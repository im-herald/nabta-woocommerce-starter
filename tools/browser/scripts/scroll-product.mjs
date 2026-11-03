// Scrolls a page in steps at several widths and screenshots each viewport (overlap diagnosis).
// node run.mjs scripts/scroll-product.mjs '{"url":"http://store-demo.local/product/…/","widths":[1440,1024],"step":650,"tag":"p23"}'
export default async function (ctx) {
  const { page, settle, outPath, args } = ctx;
  const url = args.url || ctx.BASE + '/shop/';
  const widths = args.widths || [1440, 1024];
  const step = args.step || 650;
  const tag = args.tag || 'scroll';
  const out = [];
  for (const w of widths) {
    await page.setViewportSize({ width: w, height: 900 });
    await page.goto(url, { waitUntil: 'load' });
    await settle(page);
    const h = await page.evaluate(() => document.documentElement.scrollHeight);
    let i = 0;
    for (let y = 0; y < h; y += step) {
      await page.evaluate((yy) => window.scrollTo(0, yy), y);
      await page.waitForTimeout(450);
      const file = outPath(`${tag}-${w}-${String(i).padStart(2, '0')}.png`);
      await page.screenshot({ path: file });
      // Record the boxes of the main product blocks to detect overlaps numerically.
      const boxes = await page.evaluate(() => {
        const sel = ['.product__media', '.product__summary', '.product__tabs', '.woocommerce-tabs', '.product__related', '.related', '.site-footer', '.product-sticky'];
        const o = {};
        for (const s of sel) { const el = document.querySelector(s); if (el) { const r = el.getBoundingClientRect(); o[s] = { top: Math.round(r.top), bottom: Math.round(r.bottom), h: Math.round(r.height), pos: getComputedStyle(el).position }; } }
        return o;
      });
      out.push({ w, y, file, boxes });
      i++;
    }
    console.error(`${w}px: ${i} steps, page height ${h}`);
  }
  return out;
}
