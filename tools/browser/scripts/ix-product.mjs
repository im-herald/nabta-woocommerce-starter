// Product page interactions: swatches (23), capacity chips (84), out-of-stock (83), gallery/lightbox, tabs keyboard, share.
import { makeTools } from './ix-lib.mjs';

const P23 = '/product/%D9%87%D8%A7%D8%AA%D9%81-%D9%86%D9%8E%D8%A8%D9%92%D8%B6%D8%A9-%D8%A8%D8%B1%D9%88/';

export default async function (ctx) {
  const { page } = ctx;
  const t = makeTools(ctx, 'review-r1/interactive');
  const state = async () => page.evaluate(() => {
    const tx = s => { const e = document.querySelector(s); return e ? e.textContent.trim().replace(/\s+/g, ' ').slice(0, 90) : null; };
    const add = document.querySelector('.single_add_to_cart_button');
    const img = document.querySelector('.woocommerce-product-gallery__image img');
    return {
      price: tx('[data-nabta-price]'), stock: tx('[data-nabta-stock]'), deal: tx('[data-nabta-deal]'),
      img: img ? (img.currentSrc || img.src).split('/').pop() : null,
      swatches: Array.from(document.querySelectorAll('.swatch')).map(b => ({ label: (b.getAttribute('aria-label') || b.textContent.trim()).slice(0, 24), checked: b.getAttribute('aria-checked') || b.getAttribute('aria-pressed'), disabled: b.disabled || b.getAttribute('aria-disabled'), tabindex: b.getAttribute('tabindex'), cls: b.className.replace('swatch', '').trim() })),
      selects: Array.from(document.querySelectorAll('.variations select')).map(s => ({ name: s.name, value: s.value, hidden: s.getAttribute('aria-hidden') })),
      echo: tx('.variations__value'),
      addDisabled: add ? add.disabled : null, addClass: add ? add.className : null, addText: add ? add.textContent.trim() : null,
      variationId: (document.querySelector('input[name="variation_id"]') || {}).value,
      qty: (document.querySelector('form.cart input.qty') || {}).value,
      stickyHidden: (document.querySelector('[data-nabta-sticky]') || {}).hidden,
      stickyPrice: tx('[data-nabta-sticky-price]'),
      facts: Array.from(document.querySelectorAll('.product__facts li, .product-facts li, .facts li')).map(l => l.textContent.trim().replace(/\s+/g, ' ').slice(0, 70)),
    };
  });

  await t.step('p23', async () => {
    await t.go(P23);
    t.rec('p23-initial', await state());
    await t.shot('p23-initial', { full: true });
    const sw = page.locator('.swatch');
    const n = await sw.count();
    for (let i = 0; i < Math.min(n, 2); i++) { await sw.nth(i).click(); await page.waitForTimeout(1000); t.rec('p23-swatch-' + i, await state()); await t.shot('p23-swatch-' + i); }
    await sw.first().focus(); await page.keyboard.press('ArrowLeft'); await page.waitForTimeout(500);
    t.rec('p23-swatch-arrowleft', { focus: await t.focusInfo(), ...(await state()) });
    await page.keyboard.press('ArrowRight'); await page.waitForTimeout(500);
    t.rec('p23-swatch-arrowright', { focus: await t.focusInfo(), variationId: (await state()).variationId });
    const inc = page.locator('form.cart [data-nabta-qty] [data-qty="plus"], form.cart [data-nabta-qty] [data-qty="inc"], form.cart [data-nabta-qty] [data-qty="up"]').first();
    t.rec('p23-qty-buttons', { n: await page.locator('form.cart [data-qty]').count(), attrs: await page.locator('form.cart [data-qty]').evaluateAll(b => b.map(x => x.getAttribute('data-qty'))) });
    if (await inc.count()) { await inc.click(); await page.waitForTimeout(300); }
    const countBefore = await t.text('.site-header .cart-count');
    await page.locator('.single_add_to_cart_button').click();
    await page.waitForTimeout(3500);
    t.rec('p23-add', { url: page.url(), open: await t.isOpen('mini-cart'), countBefore, count: await t.text('.site-header .cart-count'), notices: await t.notices(), items: await page.locator('#mini-cart li.mini_cart_item').count(), itemText: await t.text('#mini-cart li.mini_cart_item'), btnClass: await page.locator('.single_add_to_cart_button').getAttribute('class') });
    await t.shot('p23-added');
    await page.keyboard.press('Escape'); await page.waitForTimeout(300);
  });

  await t.step('p23-noselection', async () => {
    await t.go(P23, { scroll: false });
    const buyNow = page.locator('[data-nabta-buy-now]');
    t.rec('p23-buynow', { count: await buyNow.count(), disabled: await buyNow.first().isDisabled().catch(() => null), ariaDisabled: await buyNow.first().getAttribute('aria-disabled').catch(() => null), addDisabled: (await state()).addDisabled });
    await page.locator('.single_add_to_cart_button').click({ force: true }).catch(() => {}); await page.waitForTimeout(900);
    t.rec('p23-add-noselection', { notices: await t.notices(), toast: await t.text('.toast'), focus: await t.focusInfo() });
    await t.shot('p23-add-noselection');
    await buyNow.first().click({ force: true }).catch(() => {}); await page.waitForTimeout(900);
    t.rec('p23-buynow-noselection', { url: page.url(), toast: await t.text('.toast'), focus: await t.focusInfo() });
  });

  await t.step('p23-gallery', async () => {
    await t.go(P23, { scroll: false });
    const thumbs = page.locator('.flex-control-thumbs li img');
    t.rec('p23-gallery', { thumbs: await thumbs.count(), mainImg: (await state()).img, thumbTabbable: await page.locator('.flex-control-thumbs li img[tabindex], .flex-control-thumbs li button, .flex-control-thumbs li a').count() });
    if (await thumbs.count() > 1) { await thumbs.nth(1).click(); await page.waitForTimeout(900); t.rec('p23-thumb-2', { img: (await state()).img, active: await page.locator('.flex-control-thumbs li img.flex-active').count() }); await t.shot('p23-thumb-2'); }
    const trig = page.locator('.woocommerce-product-gallery__trigger').first();
    t.rec('p23-zoom-trigger', { present: await trig.count(), visible: await trig.isVisible().catch(() => null), label: await trig.getAttribute('aria-label').catch(() => null) });
    if (await trig.count()) {
      await trig.click({ force: true }); await page.waitForTimeout(1500);
      t.rec('p23-lightbox', { open: await page.locator('.pswp--open').count(), visible: await page.locator('.pswp').isVisible().catch(() => null), focus: await t.focusInfo() });
      await t.shot('p23-lightbox');
      await page.keyboard.press('ArrowRight'); await page.waitForTimeout(700); await t.shot('p23-lightbox-next');
      await page.keyboard.press('Escape'); await page.waitForTimeout(600);
      t.rec('p23-lightbox-closed', { open: await page.locator('.pswp--open').count(), focus: await t.focusInfo() });
    }
  });

  await t.step('p23-tabs', async () => {
    const tabs = page.locator('.wc-tabs [role="tab"]');
    t.rec('p23-tabs', { n: await tabs.count(), labels: await tabs.evaluateAll(a => a.map(x => x.textContent.trim())), selected: await tabs.evaluateAll(a => a.map(x => x.getAttribute('aria-selected'))) });
    await page.evaluate(() => document.querySelector('.wc-tabs') && document.querySelector('.wc-tabs').scrollIntoView({ block: 'start' })); await page.waitForTimeout(300);
    await t.shot('p23-tabs-initial');
    await tabs.first().focus(); await page.keyboard.press('ArrowLeft'); await page.waitForTimeout(500);
    t.rec('p23-tabs-arrowleft', { focus: await t.focusInfo(), visiblePanel: await page.evaluate(() => Array.from(document.querySelectorAll('.woocommerce-Tabs-panel')).filter(p => p.offsetParent !== null).map(p => p.id)), selected: await tabs.evaluateAll(a => a.map(x => x.getAttribute('aria-selected'))) });
    await t.shot('p23-tabs-arrowleft');
    await page.keyboard.press('ArrowLeft'); await page.waitForTimeout(500);
    t.rec('p23-tabs-arrowleft-2', { focus: await t.focusInfo(), visiblePanel: await page.evaluate(() => Array.from(document.querySelectorAll('.woocommerce-Tabs-panel')).filter(p => p.offsetParent !== null).map(p => p.id)) });
    await t.shot('p23-tabs-third');
    await page.keyboard.press('Home'); await page.waitForTimeout(300);
    t.rec('p23-tabs-home', { focus: await t.focusInfo() });
    await page.evaluate(() => { const r = document.querySelector('#tab-reviews, .woocommerce-Reviews'); if (r) r.scrollIntoView({ block: 'start' }); });
    await page.locator('.wc-tabs [role="tab"]').last().click(); await page.waitForTimeout(500);
    await t.shot('p23-reviews', { full: false });
    t.rec('p23-reviews', { reviews: await page.locator('.commentlist li').count(), form: await page.locator('#commentform, #review_form').count(), stars: await page.locator('.comment-form-rating').count() });
  });

  await t.step('p23-share', async () => {
    await page.evaluate(() => window.scrollTo(0, 0)); await page.waitForTimeout(200);
    const share = page.locator('[data-nabta-share], [data-nabta-copy]').first();
    t.rec('p23-share-btn', { count: await share.count(), label: await share.getAttribute('aria-label').catch(() => null), text: await share.textContent().catch(() => null) });
    if (await share.count()) { await share.click(); await page.waitForTimeout(700); t.rec('p23-share', { toast: await t.text('.toast'), clipboard: await page.evaluate(() => navigator.clipboard ? 'api' : 'none') }); await t.shot('p23-share'); }
  });

  await t.step('p84', async () => {
    await t.go('/product/nabta-max-demo/', { scroll: false });
    t.rec('p84-initial', await state());
    await t.shot('p84-initial', { full: true });
    const chips = page.locator('.swatch');
    const cn = await chips.count();
    for (let i = 0; i < cn; i++) {
      const c = chips.nth(i);
      const dis = await c.evaluate(b => b.disabled || b.getAttribute('aria-disabled') === 'true');
      await c.click({ force: true }).catch(() => {}); await page.waitForTimeout(1000);
      t.rec('p84-chip-' + i, { clickedDisabled: dis, ...(await state()) });
      await t.shot('p84-chip-' + i);
    }
  });

  await t.step('p83', async () => {
    await t.go('/product/nabta-air-demo/', { scroll: false });
    const oos = await page.evaluate(() => ({ oosBox: !!document.querySelector('.product__oos'), oosText: (document.querySelector('.product__oos') || {}).textContent?.trim().replace(/\s+/g, ' ').slice(0, 200), addBtn: !!document.querySelector('.single_add_to_cart_button'), qty: !!document.querySelector('form.cart input.qty'), forms: Array.from(document.querySelectorAll('form')).map(f => ((f.className || '') + ' #' + (f.id || '')).trim()).filter(s => !/search|login/.test(s)), emails: Array.from(document.querySelectorAll('input[type="email"]')).map(i => i.name || i.id), stockBadge: (document.querySelector('[data-nabta-stock]') || {}).textContent?.trim(), sticky: !!document.querySelector('[data-nabta-sticky]'), notifyText: (document.querySelector('.wc-customer-stock-notification, .wc-block-customer-stock-notification, [class*="stock-notification"]') || {}).textContent?.trim().replace(/\s+/g, ' ').slice(0, 200), wishlist: !!document.querySelector('.product__oos .tinvwl_add_to_wishlist_button') }));
    t.rec('p83-state', oos);
    await t.shot('p83-oos', { full: true });
    const emailIn = page.locator('[class*="stock-notification"] input[type="email"], form[class*="notification"] input[type="email"]').first();
    if (await emailIn.count()) {
      await emailIn.fill('verify-r1@example.test');
      const sb = page.locator('[class*="stock-notification"] button, [class*="stock-notification"] input[type="submit"]').first();
      await sb.click().catch(() => {}); await page.waitForTimeout(3000);
      t.rec('p83-notify-submit', { url: page.url(), notices: await t.notices(), text: (await t.text('[class*="stock-notification"]')) });
      await t.shot('p83-notify-submitted');
    }
  });

  // Simple product (19, on sale with gallery) add-to-cart from the page.
  await t.step('p19', async () => {
    await t.go('/product/%D8%B3%D9%85%D8%A7%D8%B9%D8%A7%D8%AA-%D9%86%D9%8E%D8%A8%D9%92%D8%B6%D8%A9-%D8%A7%D9%84%D9%84%D8%A7%D8%B3%D9%84%D9%83%D9%8A%D8%A9/', { scroll: false });
    t.rec('p19-initial', await state());
    t.rec('p19-sale', { saleEnds: await t.text('.sale-ends'), countdown: await page.locator('[data-nabta-countdown]').count(), chip: await t.text('.sale-chip'), rating: await t.text('.nabta-rating, .product__rating, .star-rating') });
    await page.locator('.single_add_to_cart_button').click(); await page.waitForTimeout(3000);
    t.rec('p19-add', { url: page.url(), open: await t.isOpen('mini-cart'), items: await page.locator('#mini-cart li.mini_cart_item').count(), count: await t.text('.site-header .cart-count') });
    await t.shot('p19-added');
  });

  return t.steps;
}
