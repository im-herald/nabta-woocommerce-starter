// Lead re-check after round 2: N1 (badges), N4 (qty digits), N3 (heart vs count badge). Guest profile.
export default async function (ctx) {
  const { page, settle, outPath, BASE } = ctx;
  const out = {};
  await page.goto(BASE + '/shop/', { waitUntil: 'load' });
  await settle(page);
  const badges = () => page.evaluate(() => ({
    wish: (document.querySelector('.wishlist_products_counter_number') || {}).textContent,
    wishClass: (document.querySelector('.wishlist_products_counter_number') || {}).className,
    cart: (document.querySelector('.site-action--cart .cart-count') || {}).textContent,
  }));
  out.before = await badges();
  const btn = page.locator('.product-card .ajax_add_to_cart').first();
  await btn.click();
  await page.waitForTimeout(2500);
  out.afterAjax = await badges();
  await page.screenshot({ path: outPath('r3-after-add.png') });
  await page.goto(BASE + '/', { waitUntil: 'load' });
  await settle(page);
  out.afterReload = await badges();
  // qty digits
  await page.goto(BASE + '/product/nabta-max-demo/', { waitUntil: 'load' });
  await settle(page);
  out.qty = await page.evaluate(() => { const i = document.querySelector('input[name="quantity"]'); return i ? { type: i.type, inputmode: i.inputMode, value: i.value, dir: i.dir } : null; });
  const q = page.locator('.qty').first();
  await q.screenshot({ path: outPath('r3-qty.png') });
  // card corner: heart vs count
  await page.goto(BASE + '/shop/', { waitUntil: 'load' });
  await settle(page);
  const card = page.locator('.product-card').nth(1);
  await card.screenshot({ path: outPath('r3-card.png') });
  out.cardBoxes = await card.evaluate(c => { const g = s => { const e = c.querySelector(s); if (!e) return null; const r = e.getBoundingClientRect(); return [Math.round(r.left), Math.round(r.top), Math.round(r.right), Math.round(r.bottom)]; }; return { wish: g('.product-card__wish'), count: g('.product-card__count'), chip: g('.illustrative-chip') }; });
  return out;
}
