// M13 re-check: guest adds two products to the wishlist from cards, then the header badge is read after navigation.
export default async function (ctx) {
  const { page, settle, BASE } = ctx;
  const out = {};
  await page.goto(BASE + '/shop/', { waitUntil: 'load' });
  await settle(page);
  const hearts = page.locator('.product-card__wish a.tinvwl_add_to_wishlist_button');
  out.hearts = await hearts.count();
  for (const i of [0, 1]) {
    await hearts.nth(i).click({ force: true });
    await page.waitForTimeout(6000);
    await page.waitForLoadState('load').catch(() => {});
    out['url' + i] = page.url();
    if (!page.url().endsWith('/shop/')) { await page.goto(BASE + '/shop/', { waitUntil: 'load' }); await settle(page); }
  }
  out.afterClicks = await page.evaluate(() => (document.querySelector('.wishlist_products_counter_number') || {}).textContent);
  await page.goto(BASE + '/', { waitUntil: 'load' });
  await page.waitForTimeout(6000);
  await page.waitForLoadState('load').catch(() => {});
  out.afterNav = await page.evaluate(() => ({ text: (document.querySelector('.wishlist_products_counter_number') || {}).textContent, cls: (document.querySelector('.wishlist_products_counter_number') || {}).className }));
  await page.goto(BASE + '/wishlist/', { waitUntil: 'load' });
  await settle(page);
  out.wishlistItems = await page.locator('.tinv-wishlist .product-card, .tinv-wishlist tr.wishlist_item, .nabta-wishlist__item').count();
  return out;
}
