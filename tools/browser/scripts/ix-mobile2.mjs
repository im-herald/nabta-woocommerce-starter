// Mobile follow-ups: filter sheet apply (visible button), bottom-nav cart drawer, search typeahead timing, sticky-add toast,
// account page overflow measurement, 2-up card price row overflow.
import { makeTools } from './ix-lib.mjs';

export default async function (ctx) {
  const { page, settle } = ctx;
  const t = makeTools(ctx, 'review-r1/interactive');

  await t.step('filter-sheet-apply', async () => {
    await t.go('/shop/', { scroll: false });
    await page.locator('.shop-toolbar__filters').click(); await page.waitForTimeout(450);
    const btns = page.locator('#shop-sheet button[type="submit"]');
    t.rec('sheet-buttons', await btns.evaluateAll(b => b.map(x => ({ text: x.textContent.trim(), visible: x.offsetParent !== null, cls: x.className.slice(0, 60) }))));
    await page.locator('#shop-sheet input[name="on_sale"]').check(); await page.waitForTimeout(1200);
    const vis = page.locator('#shop-sheet button[type="submit"]:visible').first();
    t.rec('sheet-live-count', { text: await vis.textContent().catch(() => null) });
    await vis.click(); await page.waitForLoadState('domcontentloaded'); await settle(page, { scroll: false });
    t.rec('sheet-applied', { url: page.url().replace('http://store-demo.local', ''), cards: await page.locator('ul.products .product-card').count(), chips: await page.locator('.shop-chip').evaluateAll(a => a.map(x => x.textContent.trim())), sheetOpen: await t.isOpen('shop-sheet') });
    await t.shot('mobile-shop-filtered');
    // reset inside the sheet
    await page.locator('.shop-toolbar__filters').click(); await page.waitForTimeout(450);
    const reset = page.locator('#shop-sheet a:visible:has-text("إعادة"), #shop-sheet button:visible:has-text("إعادة")').first();
    t.rec('sheet-reset', { present: await reset.count(), href: await reset.getAttribute('href').catch(() => null) });
    if (await reset.count()) { await reset.click(); await page.waitForLoadState('domcontentloaded'); await settle(page, { scroll: false }); t.rec('sheet-reset-applied', { url: page.url().replace('http://store-demo.local', ''), cards: await page.locator('ul.products .product-card').count() }); }
  });

  await t.step('bottomnav-cart', async () => {
    await page.locator('.bottom-nav [data-nabta-drawer="mini-cart"]').click(); await page.waitForTimeout(450);
    t.rec('bottomnav-cart', { open: await t.isOpen('mini-cart'), focus: await t.focusInfo() });
    await t.shot('mobile-minicart-empty');
    await page.keyboard.press('Escape'); await page.waitForTimeout(300);
  });

  await t.step('search', async () => {
    await t.go('/', { scroll: false });
    await page.locator('[data-nabta-search-open]').click(); await page.waitForTimeout(400);
    await page.locator('#site-search-input').type('نبضة', { delay: 60 });
    let items = 0; const t0 = Date.now();
    while (Date.now() - t0 < 5000) { items = await page.locator('#site-search-results a, #site-search-results [role="option"]').count(); if (items) break; await page.waitForTimeout(300); }
    t.rec('mobile-search-items', { items, waitedMs: Date.now() - t0, hidden: await page.locator('#site-search-results').evaluate(e => e.hidden), html: await page.locator('#site-search-results').evaluate(e => e.innerHTML.length), rect: await page.locator('#site-search-results').boundingBox().catch(() => null), inputRect: await page.locator('#site-search-input').boundingBox().catch(() => null), formCls: await page.locator('.site-search').getAttribute('class') });
    await t.shot('mobile-search-results');
    await page.keyboard.press('Escape');
  });

  await t.step('sticky-toast', async () => {
    await t.go('/product/%D9%87%D8%A7%D8%AA%D9%81-%D9%86%D9%8E%D8%A8%D9%92%D8%B6%D8%A9-%D8%A8%D8%B1%D9%88/', { scroll: false });
    await page.evaluate(() => window.scrollTo(0, 1800)); await page.waitForTimeout(900);
    await page.locator('[data-nabta-sticky-add]').click();
    let toast = null; const t0 = Date.now();
    while (Date.now() - t0 < 3000) { toast = await t.text('.toast'); if (toast) break; await page.waitForTimeout(150); }
    t.rec('sticky-toast', { toast, waitedMs: Date.now() - t0, stickyAria: await page.locator('[data-nabta-sticky-add]').getAttribute('aria-disabled'), scrollY: await page.evaluate(() => Math.round(scrollY)), focus: await t.focusInfo() });
    await t.shot('mobile-sticky-toast');
  });

  await t.step('card-pricerow', async () => {
    await t.go('/shop/?on_sale=1', { scroll: false });
    t.rec('pricerow-overflow', await page.evaluate(() => Array.from(document.querySelectorAll('ul.products .product-card')).slice(0, 4).map(c => { const row = c.querySelector('.product-card__pricerow'); const chip = c.querySelector('.product-card__pricerow .sale-chip, .product-card__pricerow .chip'); const rr = row.getBoundingClientRect(); const cr = chip ? chip.getBoundingClientRect() : null; const body = c.querySelector('.product-card__body').getBoundingClientRect(); return { name: c.querySelector('.product-card__title').textContent.trim().slice(0, 20), rowScrollW: row.scrollWidth, rowW: Math.round(rr.width), chipLeft: cr && Math.round(cr.left), bodyLeft: Math.round(body.left), chipClipped: cr ? cr.left < body.left : null, chipText: chip && chip.textContent.trim() }; })));
    await page.evaluate(() => document.querySelector('ul.products').scrollIntoView()); await page.waitForTimeout(300);
    await t.shot('mobile-sale-cards');
  });

  await t.step('account-overflow', async () => {
    await t.login('customer-a@example.test', 'CHANGE-ME');
    t.rec('account-overflow', await page.evaluate(() => { const de = document.documentElement; const wide = Array.from(document.querySelectorAll('body *')).filter(e => e.getBoundingClientRect().right > de.clientWidth + 1).slice(0, 6).map(e => e.tagName + '.' + (e.className || '').toString().slice(0, 40) + ' right=' + Math.round(e.getBoundingClientRect().right)); return { scrollW: de.scrollWidth, clientW: de.clientWidth, wide }; }));
    await t.shot('mobile-account-dashboard', { full: true });
    await t.go('/my-account/orders/', { scroll: false });
    await t.shot('mobile-account-orders', { full: true });
    await t.go('/my-account/edit-address/', { scroll: false });
    await t.shot('mobile-account-addresses', { full: true });
    await t.go('/my-account/view-order/90/', { scroll: false });
    t.rec('order-view-overflow', await page.evaluate(() => ({ scrollW: document.documentElement.scrollWidth, clientW: document.documentElement.clientWidth })));
    await t.shot('mobile-account-order-view', { full: true });
  });

  return t.steps;
}
