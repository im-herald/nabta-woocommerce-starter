// Round 2 product checks (desktop, fresh): p3 part 2 related head, m9 stock badge after a variation, p5 tab arrows activate,
// p4 range step, product tabs keyboard, sticky gallery boxes at 1440 (numeric overlap check is in scroll-product.mjs).
import { makeTools } from './ix-lib.mjs';
const P23 = '/product/%D9%87%D8%A7%D8%AA%D9%81-%D9%86%D9%8E%D8%A8%D9%92%D8%B6%D8%A9-%D8%A8%D8%B1%D9%88/';

export default async function (ctx) {
  const { page } = ctx;
  const t = makeTools(ctx, 'review-r2/interactive');

  const badges = async () => page.evaluate(() => { const g = s => { const e = document.querySelector(s); return e ? { text: e.textContent.trim(), cls: e.className, hidden: e.hidden || getComputedStyle(e).display === 'none' } : null; }; return { cart: g('.site-header .site-action--cart .cart-count, .site-header a[href*="cart"] .cart-count'), wishlist: g('.site-header a[href*="wishlist"] .cart-count, .site-header a[href*="wishlist"] .wishlist_products_counter_number'), allCartCount: Array.from(document.querySelectorAll('.site-header .cart-count')).map(e => (e.closest('a') || {}).getAttribute?.('href')?.replace('http://store-demo.local', '') + ':' + e.textContent.trim()) }; });

  await t.step('M2-shop-clean', async () => {
    await t.go('/shop/', { scroll: false });
    const url0 = page.url();
    t.rec('badges-before', await badges());
    const btn = page.locator('ul.products .product-card .product-card__btn').first();
    await btn.click(); await page.waitForTimeout(3500);
    t.rec('M2-shop-after-click', { navigated: page.url() !== url0, url: page.url().replace('http://store-demo.local', ''), open: await t.isOpen('mini-cart'), items: await page.locator('#mini-cart li.mini_cart_item').count(), focus: await t.focusInfo(), badges: await badges(), btnCls: await btn.getAttribute('class'), toast: await t.text('.toast') });
    await t.shot('M2-shop-drawer');
    await page.keyboard.press('Escape'); await page.waitForTimeout(400);
    t.rec('M2-shop-escape', { open: await t.isOpen('mini-cart'), focus: await t.focusInfo() });
    await t.go('/product-category/mobiles/', { scroll: false });
    t.rec('badges-after-reload', await badges());
    const btn2 = page.locator('ul.products .product-card .product-card__btn.ajax_add_to_cart').first();
    if (await btn2.count()) { await btn2.click(); await page.waitForTimeout(3500); t.rec('M2-category-after-click', { open: await t.isOpen('mini-cart'), items: await page.locator('#mini-cart li.mini_cart_item').count(), badges: await badges() }); await page.keyboard.press('Escape'); }
  });

  await t.step('related-p3', async () => {
    await t.go(P23, { scroll: true });
    t.rec('p3-related-head', { cards: await page.locator('.related .product-card').count(), heading: await t.text('.related .nabta-section__title, .related h2'), more: await t.text('.related .nabta-section__more'), moreHref: await page.locator('.related .nabta-section__more').getAttribute('href').catch(() => null), moreAria: await page.locator('.related .nabta-section__more').getAttribute('aria-label').catch(() => null), headInsideSection: await page.locator('section.related > header.nabta-section__head').count() });
    await page.locator('.related').scrollIntoViewIfNeeded(); await page.waitForTimeout(500);
    await t.shot('p3-related');
    t.rec('p3-cta-emphasis', await page.evaluate(() => { const add = document.querySelector('.single_add_to_cart_button'); const buy = document.querySelector('[data-nabta-buy-now], .product__buy-now, .buy-now'); const g = e => e ? { text: e.textContent.trim().slice(0, 30), bg: getComputedStyle(e).backgroundColor, cls: e.className.toString().slice(0, 80) } : null; return { add: g(add), buy: g(buy) }; }));
  });

  await t.step('m9-stock', async () => {
    await page.evaluate(() => scrollTo(0, 0));
    const badge = async () => page.evaluate(() => { const b = document.querySelector('.product__stock, .stock-badge, [data-nabta-stock], .stock'); return b ? { text: b.textContent.trim().replace(/\s+/g, ' '), cls: b.className.toString().slice(0, 60) } : null; });
    t.rec('m9-before', { badge: await badge(), cfg: await page.evaluate(() => (window.nabtaProduct || {}).stock || null) });
    await page.locator('.swatch').first().click(); await page.waitForTimeout(1200);
    t.rec('m9-after-swatch-0', { badge: await badge(), variation: await page.locator('input[name="variation_id"]').inputValue().catch(() => null), price: await t.text('.product__price, .summary .price'), wcStock: await t.text('.woocommerce-variation-availability') });
    await page.locator('.swatch').nth(1).click(); await page.waitForTimeout(1200);
    t.rec('m9-after-swatch-1', { badge: await badge(), variation: await page.locator('input[name="variation_id"]').inputValue().catch(() => null) });
    await t.shot('m9-stock-badge');
  });

  await t.step('p5-tabs', async () => {
    const tabs = page.locator('.wc-tabs a[role="tab"], .wc-tabs [role="tab"]');
    const state = async () => ({ focus: await t.focusInfo(), selected: await tabs.evaluateAll(a => a.map(x => x.getAttribute('aria-selected'))), tabindex: await tabs.evaluateAll(a => a.map(x => x.getAttribute('tabindex'))), visiblePanel: await page.evaluate(() => Array.from(document.querySelectorAll('.woocommerce-Tabs-panel')).filter(p => p.offsetParent !== null).map(p => p.id)) });
    await page.evaluate(() => document.querySelector('.wc-tabs').scrollIntoView({ block: 'start' })); await page.waitForTimeout(300);
    await tabs.first().focus();
    t.rec('p5-initial', await state());
    await page.keyboard.press('ArrowLeft'); await page.waitForTimeout(500);
    t.rec('p5-arrow-left', await state());
    await t.shot('p5-tabs-arrow-left');
    await page.keyboard.press('ArrowLeft'); await page.waitForTimeout(500);
    t.rec('p5-arrow-left-2', await state());
    await page.keyboard.press('ArrowRight'); await page.waitForTimeout(500);
    t.rec('p5-arrow-right', await state());
    await page.keyboard.press('End'); await page.waitForTimeout(500);
    t.rec('p5-end', await state());
    await page.keyboard.press('Home'); await page.waitForTimeout(500);
    t.rec('p5-home', await state());
  });

  await t.step('p84-chips', async () => {
    await t.go('/product/nabta-max-demo/', { scroll: false });
    t.rec('p84-chips', await page.locator('.swatch, .variation-chip, [data-nabta-chip]').evaluateAll(a => a.map(x => ({ text: x.textContent.trim().slice(0, 20), disabled: x.getAttribute('aria-disabled') || x.disabled, cls: x.className.toString().slice(0, 60) }))));
  });

  return t.steps;
}
