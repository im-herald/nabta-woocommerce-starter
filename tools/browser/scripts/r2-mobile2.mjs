// Mobile follow-ups (--mobile): sticky add click via raw pointer coordinates (toast), gallery note chip geometry (m6),
// account nav chip row (M6), toast region vs sticky bar.
import { makeTools } from './ix-lib.mjs';
const P23 = '/product/%D9%87%D8%A7%D8%AA%D9%81-%D9%86%D9%8E%D8%A8%D9%92%D8%B6%D8%A9-%D8%A8%D8%B1%D9%88/';

export default async function (ctx) {
  const { page } = ctx;
  const t = makeTools(ctx, 'review-r2/interactive');
  const chip = async () => page.evaluate(() => { const c = document.querySelector('.product__media > .illustrative-chip'); const stage = document.querySelector('.product__media'); const img = document.querySelector('.woocommerce-product-gallery__image'); const h = document.querySelector('.site-header'); if (!c) return { chip: null }; const r = c.getBoundingClientRect(); const sr = stage.getBoundingClientRect(); const ir = img ? img.getBoundingClientRect() : sr; const hr = h.getBoundingClientRect(); const top = document.elementFromPoint(r.x + r.width / 2, r.y + r.height / 2); return { text: c.textContent.trim().slice(0, 40), chip: { top: Math.round(r.top), bottom: Math.round(r.bottom), left: Math.round(r.left), right: Math.round(r.right) }, stage: { top: Math.round(sr.top), bottom: Math.round(sr.bottom) }, image: { top: Math.round(ir.top), bottom: Math.round(ir.bottom) }, insideImage: r.top >= ir.top - 1 && r.bottom <= ir.bottom + 1, belowHeader: r.top >= hr.bottom, headerBottom: Math.round(hr.bottom), topEl: top ? top.tagName + '.' + (top.className || '').toString().slice(0, 30) : null, pos: getComputedStyle(c).position, z: getComputedStyle(c).zIndex }; });

  await t.step('m6', async () => {
    await t.go(P23, { scroll: false }); await page.waitForTimeout(1200);
    t.rec('m6-chip-top', await chip());
    await page.evaluate(() => window.scrollTo(0, 200)); await page.waitForTimeout(600);
    t.rec('m6-chip-scrolled-200', await chip());
    await t.shot('m6-chip-scrolled');
    await page.evaluate(() => window.scrollTo(0, 0));
  });

  await t.step('M10-click', async () => {
    await page.evaluate(() => window.scrollTo(0, 1800)); await page.waitForTimeout(1000);
    const r = await page.evaluate(() => { const b = document.querySelector('[data-nabta-sticky-add]'); const x = b.getBoundingClientRect(); return { x: x.x + x.width / 2, y: x.y + x.height / 2, lx: x.x + 10, aria: b.getAttribute('aria-disabled'), hidden: b.closest('[data-nabta-sticky]').hidden }; });
    t.rec('M10-sticky-btn', r);
    await page.touchscreen.tap(r.lx, r.y).catch(async () => { await page.mouse.click(r.lx, r.y); });
    let toast = null; const t0 = Date.now();
    while (Date.now() - t0 < 3000) { toast = await t.text('.toast'); if (toast) break; await page.waitForTimeout(150); }
    t.rec('M10-sticky-tap-toast', { toast, waitedMs: Date.now() - t0, toastRect: await page.locator('.toast').first().boundingBox().catch(() => null), stickyTop: await page.evaluate(() => Math.round(document.querySelector('[data-nabta-sticky]').getBoundingClientRect().top)), toastBelowSticky: await page.evaluate(() => { const tt = document.querySelector('.toast'); const s = document.querySelector('[data-nabta-sticky]'); return tt && s ? tt.getBoundingClientRect().bottom <= s.getBoundingClientRect().top : null; }), scrollY: await page.evaluate(() => Math.round(scrollY)), focus: await t.focusInfo() });
    await t.shot('M10-sticky-tap-toast');
    // pick a swatch then tap sticky add → drawer
    await page.evaluate(() => window.scrollTo(0, 0)); await page.waitForTimeout(400);
    await page.locator('.swatch').first().click({ force: true }); await page.waitForTimeout(900);
    await page.evaluate(() => window.scrollTo(0, 1800)); await page.waitForTimeout(900);
    const r2 = await page.evaluate(() => { const b = document.querySelector('[data-nabta-sticky-add]'); const x = b.getBoundingClientRect(); return { x: x.x + x.width / 2, y: x.y + x.height / 2 }; });
    await page.touchscreen.tap(r2.x, r2.y).catch(async () => { await page.mouse.click(r2.x, r2.y); }); await page.waitForTimeout(3500);
    t.rec('M10-sticky-add-selected', { open: await t.isOpen('mini-cart'), items: await page.locator('#mini-cart li.mini_cart_item').count(), count: await t.text('.bottom-nav .cart-count') });
    await t.shot('M10-sticky-added');
    await page.keyboard.press('Escape');
  });

  await t.step('M6-nav', async () => {
    await t.login('customer-a@example.test', 'CHANGE-ME');
    t.rec('M6-nav', await page.evaluate(() => { const n = document.querySelector('.account__nav'); if (!n) return null; const ul = n.querySelector('ul'); return { overflowX: getComputedStyle(n).overflowX, scrollW: n.scrollWidth, clientW: n.clientWidth, minWidth: getComputedStyle(n).minWidth, items: n.querySelectorAll('li').length, gridCols: getComputedStyle(document.querySelector('.account')).gridTemplateColumns, docW: document.documentElement.scrollWidth, ulListStyle: ul ? getComputedStyle(ul).listStyleType : null }; }));
    await t.shot('M6-dashboard-top');
    await page.evaluate(() => { const n = document.querySelector('.account__nav'); if (n) n.scrollLeft = -400; }); await page.waitForTimeout(300);
    await t.shot('M6-nav-scrolled');
    await t.go('/my-account/customer-logout/', { scroll: false }).catch(() => {});
    const c3 = page.locator('main a[href*="_wpnonce"]').first(); if (await c3.count()) { await c3.click(); await page.waitForLoadState('domcontentloaded'); }
  });
  return t.steps;
}
