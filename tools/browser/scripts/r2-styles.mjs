// Round 2 targeted checks (desktop, fresh context): M1 button backgrounds, M2 card add-to-cart → drawer, M8 name fields,
// M9/M12 checkout + registration texts, m2 price input digits, p4 slider step, p6 coupon placement, m7/m8 cart notices + chip,
// p1 home mobiles row, p2 eager first row, m19 launcher open state, keyboard drawer.
import { makeTools } from './ix-lib.mjs';

export default async function (ctx) {
  const { page, settle } = ctx;
  const t = makeTools(ctx, 'review-r2/interactive');
  const probe = (sel) => page.evaluate((s) => { const el = document.querySelector(s); if (!el) return { sel: s, missing: true }; const cs = getComputedStyle(el); const root = getComputedStyle(document.documentElement); return { sel: s, text: el.textContent.trim().slice(0, 40), cls: el.className.toString().slice(0, 120), bg: cs.backgroundColor, color: cs.color, btnBg: cs.getPropertyValue('--btn-bg').trim(), primary: root.getPropertyValue('--primary').trim(), ink: root.getPropertyValue('--ink').trim(), surface: root.getPropertyValue('--surface').trim() }; }, sel);
  const tokens = async () => page.evaluate(() => { const r = getComputedStyle(document.documentElement); const el = document.createElement('div'); document.body.appendChild(el); const resolve = v => { el.style.color = v; return getComputedStyle(el).color; }; const o = { primary: resolve(r.getPropertyValue('--primary').trim()), ink: resolve(r.getPropertyValue('--ink').trim()), surface: resolve(r.getPropertyValue('--surface').trim()) }; el.remove(); return o; });

  await t.step('empty-cart-chip-m8', async () => {
    await t.go('/cart/', { scroll: false });
    t.rec('m8-empty-cart', { h1: await t.text('h1'), chip: await page.evaluate(() => { const c = document.querySelector('.cart-head__count'); return c ? { hidden: c.hidden, display: getComputedStyle(c).display, text: c.textContent.trim() } : null; }), notices: await t.notices(), empty: await t.text('.empty-state') });
    await t.shot('m8-cart-empty');
  });

  await t.step('cart-after-add-m7-m1-p6', async () => {
    await t.go('/cart/?add-to-cart=22', { scroll: false });
    t.rec('m7-cart-notices', { notices: await t.notices(), forwardButtons: await page.locator('.woocommerce-message .wc-forward, .woocommerce-message a.button').count(), messages: await page.locator('.woocommerce-message').count() });
    t.rec('tokens', await tokens());
    t.rec('M1-cart-proceed', await probe('.wc-proceed-to-checkout a.checkout-button'));
    t.rec('p6-coupon', await page.evaluate(() => { const c = document.querySelector('[data-nabta-coupon]'); if (!c) return { missing: true }; const box = c.closest('.cart-summary__box'); const totals = document.querySelector('.cart-summary__box table, .cart-summary__box .shop_table'); const cta = document.querySelector('.wc-proceed-to-checkout'); const r = c.getBoundingClientRect(); return { insideSummaryBox: !!box, belowTotals: totals ? r.top >= totals.getBoundingClientRect().bottom - 1 : null, aboveCta: cta ? r.bottom <= cta.getBoundingClientRect().top + 1 : null, ctaInsideBox: cta ? !!cta.closest('.cart-summary__box') : null }; }));
    t.rec('m8-cart-chip-filled', await page.evaluate(() => { const c = document.querySelector('.cart-head__count'); return c ? { hidden: c.hidden, text: c.textContent.trim() } : null; }));
    await t.shot('cart-one-line', { full: true });
    // undo notice position under the sticky header (m7 part 2)
    await page.locator('.cart-item .remove').first().click(); await page.waitForTimeout(3500); await settle(page, { scroll: false });
    t.rec('m7-undo-notice', await page.evaluate(() => { const n = document.querySelector('.woocommerce-message'); const h = document.querySelector('.site-header'); if (!n) return { notice: null }; const r = n.getBoundingClientRect(); const hr = h ? h.getBoundingClientRect() : null; return { text: n.textContent.trim().replace(/\s+/g, ' ').slice(0, 80), top: Math.round(r.top), headerBottom: hr ? Math.round(hr.bottom) : null, navBottom: (() => { const nav = document.querySelector('.site-nav'); return nav ? Math.round(nav.getBoundingClientRect().bottom) : null; })(), clearsHeader: hr ? r.top >= hr.bottom : null, scrollY: Math.round(scrollY), chipHidden: (document.querySelector('.cart-head__count') || {}).hidden }; }));
    await t.shot('m7-cart-undo-notice');
    const undo = page.locator('.restore-item').first(); if (await undo.count()) { await undo.click(); await page.waitForLoadState('domcontentloaded'); await page.waitForTimeout(2000); }
  });

  await t.step('checkout-M9-M12', async () => {
    await t.go('/checkout/', { scroll: false });
    await page.waitForTimeout(1500);
    t.rec('M9-checkout-privacy', { privacy: await t.text('.woocommerce-privacy-policy-text'), terms: await t.text('.woocommerce-terms-and-conditions-wrapper, .form-row.validate-required.validate-checkbox'), termsLabel: await t.text('label[for="terms"], .woocommerce-form__label-for-checkbox') });
    t.rec('M12-phone-label', { label: await t.text('label[for="billing_phone"]'), optional: await page.locator('label[for="billing_phone"] .optional').count(), required: await page.locator('label[for="billing_phone"] .required').count(), rowCls: await page.locator('#billing_phone_field').getAttribute('class') });
    t.rec('M1-place-order', await probe('#place_order'));
    await page.evaluate(() => { const e = document.querySelector('.woocommerce-privacy-policy-text'); e && e.scrollIntoView({ block: 'center' }); }); await page.waitForTimeout(300);
    await t.shot('M9-checkout-privacy');
    await page.evaluate(() => { const e = document.querySelector('#billing_phone_field'); e && e.scrollIntoView({ block: 'center' }); }); await page.waitForTimeout(300);
    await t.shot('M12-phone-label');
  });

  await t.step('auth-M1-M8-M9', async () => {
    await t.go('/my-account/', { scroll: false });
    t.rec('M1-login-btn', await probe('button[name="login"]'));
    t.rec('login-input', await page.evaluate(() => { const i = document.getElementById('username'); const cs = getComputedStyle(i); return { h: Math.round(i.getBoundingClientRect().height), bg: cs.backgroundColor, radius: cs.borderRadius }; }));
    await t.shot('M1-login');
    await t.go('/my-account/?action=register', { scroll: false });
    t.rec('M1-register-btn', await probe('button[name="register"]'));
    t.rec('M8-name-fields', await page.evaluate(() => { const f = document.getElementById('nabta_first_name'); const l = document.getElementById('nabta_last_name'); const row = f.closest('.nabta-field-row'); return { firstW: Math.round(f.getBoundingClientRect().width), lastW: Math.round(l.getBoundingClientRect().width), rowDisplay: row ? getComputedStyle(row).display : null, rowCols: row ? getComputedStyle(row).gridTemplateColumns : null, pW: Math.round(f.closest('.form-row').getBoundingClientRect().width), pWidthCss: getComputedStyle(f.closest('.form-row')).width, float: getComputedStyle(f.closest('.form-row')).float }; }));
    t.rec('M9-register-privacy', { privacy: await t.text('#auth-register .woocommerce-privacy-policy-text, .woocommerce-privacy-policy-text') });
    await t.shot('M8-register', { full: true });
    await t.go('/my-account/lost-password/', { scroll: false });
    t.rec('M1-lost-btn', await probe('form.lost_reset_password button[type="submit"]'));
    await t.shot('M1-lost-password');
  });

  await t.step('shop-M1-M2-m2-p4-p2', async () => {
    await t.go('/shop/', { scroll: false });
    t.rec('M1-card-cta', await probe('ul.products .product-card .product-card__btn'));
    t.rec('M2-card-btn-classes', await page.locator('ul.products .product-card .product-card__actions a, ul.products .product-card .product-card__actions button').evaluateAll(a => a.slice(0, 3).map(x => ({ tag: x.tagName, cls: x.className, href: (x.getAttribute('href') || '').replace('http://store-demo.local', ''), pid: x.getAttribute('data-product_id') }))));
    t.rec('m2-price-inputs', await page.evaluate(() => Array.from(document.querySelectorAll('input[name="min_price"], input[name="max_price"]')).map(i => ({ name: i.name, type: i.type, lang: i.getAttribute('lang'), dir: i.getAttribute('dir'), inputmode: i.inputMode, value: i.value, step: i.step }))));
    t.rec('p4-range', await page.evaluate(() => Array.from(document.querySelectorAll('input[type="range"]')).map(i => ({ name: i.name || i.id || i.className.slice(0, 30), min: i.min, max: i.max, step: i.step, value: i.value }))));
    const range = page.locator('input[type="range"]').first();
    if (await range.count()) {
      const before = await range.inputValue();
      await range.focus(); for (let i = 0; i < 5; i++) await page.keyboard.press('ArrowRight'); await page.waitForTimeout(300);
      const after = await range.inputValue();
      t.rec('p4-range-keyboard', { before, after, delta: Math.abs(+after - +before), minInput: await page.locator('input[name="min_price"]').inputValue(), maxInput: await page.locator('input[name="max_price"]').inputValue() });
      await t.shot('p4-rail-after-arrows');
    }
    t.rec('p2-first-row-images', await page.locator('ul.products .product-card img').evaluateAll(imgs => imgs.slice(0, 8).map(i => ({ loading: i.getAttribute('loading'), fetchpriority: i.getAttribute('fetchpriority'), complete: i.complete && i.naturalWidth > 0 }))));
    // M2: click the first card button and expect the drawer, no navigation
    const url0 = page.url();
    const btn = page.locator('ul.products .product-card .product-card__btn').first();
    t.rec('M2-btn', { text: await btn.textContent(), cls: await btn.getAttribute('class'), href: await btn.getAttribute('href') });
    await btn.click(); await page.waitForTimeout(3500);
    t.rec('M2-after-click', { navigated: page.url() !== url0, url: page.url().replace('http://store-demo.local', ''), open: await t.isOpen('mini-cart'), items: await page.locator('#mini-cart li.mini_cart_item').count(), count: await t.text('.site-header .cart-count'), focus: await t.focusInfo(), notices: await t.notices() });
    await t.shot('M2-minicart-after-card-add');
    await page.keyboard.press('Escape'); await page.waitForTimeout(400);
    t.rec('M2-escape', { open: await t.isOpen('mini-cart'), focus: await t.focusInfo() });
  });

  await t.step('home-p1-M2', async () => {
    await t.go('/', { scroll: true });
    t.rec('p1-home-sections', await page.evaluate(() => Array.from(document.querySelectorAll('.nabta-section')).map(s => ({ title: (s.querySelector('.nabta-section__title') || {}).textContent?.trim(), cards: s.querySelectorAll('.product-card').length, more: (s.querySelector('.nabta-section__more') || {}).textContent?.trim() }))));
    const sec = page.locator('.nabta-section:has(.nabta-section__title:has-text("الموبايلات"))').first();
    if (await sec.count()) { await sec.scrollIntoViewIfNeeded(); await page.waitForTimeout(600); await t.shot('p1-home-mobiles'); }
    await page.evaluate(() => scrollTo(0, 0));
    const url0 = page.url();
    const add = page.locator('.product-card .add_to_cart_button').first();
    await add.scrollIntoViewIfNeeded(); await add.click(); await page.waitForTimeout(3500);
    t.rec('M2-home-card-add', { navigated: page.url() !== url0, open: await t.isOpen('mini-cart'), items: await page.locator('#mini-cart li.mini_cart_item').count() });
    await page.keyboard.press('Escape'); await page.waitForTimeout(300);
  });

  await t.step('keyboard-drawer', async () => {
    await t.go('/', { scroll: false });
    await page.focus('.site-header [data-nabta-drawer="mini-cart"]');
    const before = await t.focusInfo();
    await page.keyboard.press('Enter'); await page.waitForTimeout(500);
    const openInfo = { open: await t.isOpen('mini-cart'), focus: await t.focusInfo() };
    await page.keyboard.press('Tab'); await page.waitForTimeout(100);
    const inDrawer = await t.focusInfo();
    await page.keyboard.press('Escape'); await page.waitForTimeout(500);
    t.rec('keyboard-drawer', { before, openInfo, inDrawer, afterEsc: { open: await t.isOpen('mini-cart'), focus: await t.focusInfo() } });
  });

  await t.step('m19-launcher', async () => {
    await page.waitForTimeout(2000);
    const st = async () => page.evaluate(() => { const b = document.querySelector('[data-woochat-toggle]'); if (!b) return null; const cs = getComputedStyle(b); const svg = b.querySelectorAll('svg'); const vis = Array.from(svg).map(s => { const r = s.getBoundingClientRect(); const c = getComputedStyle(s); return { w: Math.round(r.width), display: c.display, opacity: c.opacity, visibility: c.visibility, fill: c.fill, color: c.color }; }); return { cls: b.className, label: b.getAttribute('aria-label'), expanded: b.getAttribute('aria-expanded'), bg: cs.backgroundColor, color: cs.color, border: cs.borderColor, svgs: vis, rect: (() => { const r = b.getBoundingClientRect(); return { x: Math.round(r.x), y: Math.round(r.y), w: Math.round(r.width), h: Math.round(r.height) }; })() }; });
    t.rec('m19-closed', await st());
    const b = page.locator('[data-woochat-toggle]').first();
    const box = await b.boundingBox();
    if (box) await page.screenshot({ path: t.dir + '/m19-launcher-closed-desktop.png', clip: { x: Math.max(0, box.x - 20), y: Math.max(0, box.y - 20), width: box.width + 40, height: box.height + 40 } });
    await b.click(); await page.waitForTimeout(1500);
    t.rec('m19-open', await st());
    const box2 = await b.boundingBox();
    if (box2) await page.screenshot({ path: t.dir + '/m19-launcher-open-desktop.png', clip: { x: Math.max(0, box2.x - 20), y: Math.max(0, box2.y - 20), width: box2.width + 40, height: box2.height + 40 } });
    t.rec('m19-header', { status: await t.text('.woochat-widget__header-status-text'), title: await t.text('.woochat-widget__title'), greeting: await t.text('.woochat-widget__greeting'), continueBtn: await page.evaluate(() => { const b = document.querySelector('#woochat-guest-prompt-continue'); if (!b) return null; const c = getComputedStyle(b); return { bg: c.backgroundColor, color: c.color, text: b.textContent.trim() }; }) });
    await t.shot('m19-widget-open');
    await page.locator('.woochat-widget__header-close').first().click().catch(() => {});
  });

  return t.steps;
}
