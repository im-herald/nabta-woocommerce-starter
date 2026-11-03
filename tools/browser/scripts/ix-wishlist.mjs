// Wishlist (guest, persistent profile so the cookie survives): add from a card and from the product page, header counter,
// wishlist page grid, remove, persistence after reload.
import { makeTools } from './ix-lib.mjs';

export default async function (ctx) {
  const { page, settle } = ctx;
  const t = makeTools(ctx, 'review-r1/interactive');
  const counter = async () => page.evaluate(() => { const c = document.querySelector('.wishlist_products_counter_number'); const w = document.querySelector('.site-actions a[href*="wishlist"], .site-action--wishlist'); return { text: c ? c.textContent.trim() : null, cls: c ? c.className : null, hidden: c ? getComputedStyle(c).display === 'none' || getComputedStyle(c).visibility === 'hidden' : null, link: w ? w.getAttribute('href').replace('http://store-demo.local', '') : null }; });

  await t.step('card', async () => {
    await t.go('/shop/', { scroll: false });
    t.rec('counter-initial', await counter());
    const card = page.locator('ul.products .product-card').first();
    const name = await card.locator('.product-card__title').textContent();
    const heart = card.locator('.tinvwl_add_to_wishlist_button').first();
    t.rec('card-heart', { present: await heart.count(), label: await heart.getAttribute('aria-label'), size: await heart.boundingBox().catch(() => null), visibleWithoutHover: await heart.evaluate(el => { const cs = getComputedStyle(el); const p = el.closest('.product-card__wish'); const pcs = p ? getComputedStyle(p) : cs; return cs.opacity + '/' + pcs.opacity + ' ' + cs.visibility; }) });
    await card.hover(); await page.waitForTimeout(300);
    await t.shot('wishlist-card-hover');
    await heart.click(); await page.waitForTimeout(3000);
    t.rec('card-added', { name: name.trim(), counter: await counter(), modal: await page.locator('.tinv-modal.tinv-modal-open, .tinv-modal-open').count(), modalText: (await t.text('.tinv-modal-open .tinv-modal-inner, .tinv-modal-inner') || '').slice(0, 200), toast: await t.text('.toast'), heartClass: await heart.getAttribute('class'), heartLabel: await heart.getAttribute('aria-label') });
    await t.shot('wishlist-card-added');
    await page.keyboard.press('Escape'); await page.locator('.tinv-modal-open .tinv-close-modal, .tinv-modal-open button').first().click().catch(() => {}); await page.waitForTimeout(500);
  });

  await t.step('product-page', async () => {
    await t.go('/product/%D9%87%D8%A7%D8%AA%D9%81-%D9%86%D9%8E%D8%A8%D9%92%D8%B6%D8%A9-%D8%A8%D8%B1%D9%88/', { scroll: false });
    t.rec('counter-after-reload', await counter());
    const btn = page.locator('.product .tinvwl_add_to_wishlist_button, form.cart ~ .tinvwl_add_to_wishlist_button, .product__buy .tinvwl_add_to_wishlist_button').first();
    t.rec('product-heart', { present: await btn.count(), label: await btn.getAttribute('aria-label').catch(() => null), text: (await btn.textContent().catch(() => '') || '').trim(), box: await btn.boundingBox().catch(() => null) });
    if (await btn.count()) { await btn.click(); await page.waitForTimeout(3000); t.rec('product-added', { counter: await counter(), modal: await page.locator('.tinv-modal-open').count(), toast: await t.text('.toast'), label: await btn.getAttribute('aria-label'), cls: await btn.getAttribute('class') }); await t.shot('wishlist-product-added'); await page.locator('.tinv-modal-open .tinv-close-modal, .tinv-modal-open button').first().click().catch(() => {}); await page.keyboard.press('Escape'); await page.waitForTimeout(400); }
    // second click = remove / already in list?
    if (await btn.count()) { await btn.click(); await page.waitForTimeout(2500); t.rec('product-second-click', { counter: await counter(), modal: await page.locator('.tinv-modal-open').count(), modalText: (await t.text('.tinv-modal-open .tinv-modal-inner') || '').slice(0, 160), label: await btn.getAttribute('aria-label'), cls: await btn.getAttribute('class'), url: page.url().replace('http://store-demo.local', '') }); await t.shot('wishlist-product-second-click'); await page.locator('.tinv-modal-open .tinv-close-modal, .tinv-modal-open button').first().click().catch(() => {}); await page.keyboard.press('Escape'); }
  });

  await t.step('page', async () => {
    await t.go('/wishlist/');
    t.rec('wishlist-page', { h1: await t.text('h1'), items: await page.locator('.wishlist-grid .product-card, .wishlist_item').count(), names: await page.locator('.wishlist-grid .product-card__title').evaluateAll(a => a.map(x => x.textContent.trim())), removeBtns: await page.locator('.wishlist-card__remove').count(), addBtns: await page.locator('.wishlist-grid .product-card__btn').evaluateAll(a => a.map(x => x.textContent.trim())), share: await page.locator('.wishlist__foot, .tinv-wishlist .social-buttons').count(), counter: await counter() });
    await t.shot('wishlist-page', { full: true });
    const rm = page.locator('.wishlist-card__remove').first();
    if (await rm.count()) { await rm.click(); await page.waitForTimeout(3500); await settle(page, { scroll: false }); t.rec('wishlist-removed', { items: await page.locator('.wishlist-grid .product-card, .wishlist_item').count(), notices: await t.notices(), toast: await t.text('.toast'), counter: await counter(), url: page.url().replace('http://store-demo.local', '') }); await t.shot('wishlist-removed', { full: true }); }
    // add to cart from the wishlist card
    const add = page.locator('.wishlist-grid .product-card__btn').first();
    if (await add.count()) { await add.click(); await page.waitForTimeout(3500); await settle(page, { scroll: false }); t.rec('wishlist-add-to-cart', { url: page.url().replace('http://store-demo.local', ''), notices: await t.notices(), cartCount: await t.text('.site-header .cart-count'), minicart: await t.isOpen('mini-cart'), itemsLeft: await page.locator('.wishlist-grid .product-card').count() }); await t.shot('wishlist-add-to-cart'); }
  });

  await t.step('persistence', async () => {
    await t.go('/', { scroll: false });
    await t.go('/wishlist/', { scroll: false });
    t.rec('wishlist-after-reload', { items: await page.locator('.wishlist-grid .product-card, .wishlist_item').count(), counter: await counter(), cookies: (await ctx.context.cookies()).filter(c => /tinv|wishlist/i.test(c.name)).map(c => c.name) });
    // empty it for the empty state
    let guard = 0;
    while (await page.locator('.wishlist-card__remove').count() && guard++ < 5) { await page.locator('.wishlist-card__remove').first().click(); await page.waitForTimeout(3500); await settle(page, { scroll: false }); }
    t.rec('wishlist-empty', { empty: await t.text('.empty-state'), links: await page.locator('.empty-state a').evaluateAll(a => a.map(x => x.textContent.trim())), counter: await counter() });
    await t.shot('wishlist-empty', { full: true });
  });

  return t.steps;
}
