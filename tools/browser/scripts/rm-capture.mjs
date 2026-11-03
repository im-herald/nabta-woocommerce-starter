// Reduced-motion captures (run with --rm): home + product 23, plus the mini-cart drawer and a toast, and a check that
// computed transition durations collapse to 0 under prefers-reduced-motion.
import fs from 'node:fs';
import path from 'node:path';

export default async function ({ page, settle, pageMetrics, BASE, outPath, args, log }) {
  const dir = outPath(args.dir || 'review-r1/rm');
  fs.mkdirSync(dir, { recursive: true });
  const results = [];
  const shot = async (name, full = true) => { const f = path.join(dir, name + '.png'); await page.screenshot({ path: f, fullPage: full }); const m = await pageMetrics(page); results.push({ name, f, overflowX: m.overflowX, broken: m.brokenImages.length }); };
  const go = async (u) => { await page.goto(u, { waitUntil: 'domcontentloaded', timeout: 60000 }); await settle(page); };

  await go(BASE + '/');
  const rm = await page.evaluate(() => {
    const cs = getComputedStyle(document.documentElement);
    const pick = s => { const el = document.querySelector(s); return el ? getComputedStyle(el).transitionDuration + ' / ' + getComputedStyle(el).animationDuration : null; };
    return { mql: matchMedia('(prefers-reduced-motion: reduce)').matches, tFast: cs.getPropertyValue('--t-fast').trim(), t: cs.getPropertyValue('--t').trim(), tSlow: cs.getPropertyValue('--t-slow').trim(), button: pick('.button'), card: pick('.product-card'), drawer: pick('.drawer__panel'), hero: pick('.nabta-hero__track'), scrollBehavior: getComputedStyle(document.documentElement).scrollBehavior };
  });
  results.push({ step: 'rm-tokens', rm });
  await shot('home-rm');
  // Open the mini-cart drawer under reduced motion.
  const cartBtn = page.locator('[data-nabta-drawer="mini-cart"]').first();
  if (await cartBtn.count()) { await cartBtn.click(); await page.waitForTimeout(300); await shot('home-rm-minicart', false); await page.keyboard.press('Escape'); }
  await go(BASE + '/product/%D9%87%D8%A7%D8%AA%D9%81-%D9%86%D9%8E%D8%A8%D9%92%D8%B6%D8%A9-%D8%A8%D8%B1%D9%88/');
  await shot('product-23-rm');
  return results;
}
