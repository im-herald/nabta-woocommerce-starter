// Round 2 mobile checks (--mobile, fresh): M10 launcher vs sticky bar + sticky click, m6 gallery chip, M11/m3 sale cards,
// m18 search overlay, T-Q-07 launcher hidden on auth pages, M6 logged-in account pages overflow at 390.
import { makeTools } from './ix-lib.mjs';
const P23 = '/product/%D9%87%D8%A7%D8%AA%D9%81-%D9%86%D9%8E%D8%A8%D9%92%D8%B6%D8%A9-%D8%A8%D8%B1%D9%88/';

export default async function (ctx) {
  const { page, settle } = ctx;
  const t = makeTools(ctx, 'review-r2/interactive');
  const launcher = async () => page.evaluate(() => { const b = document.querySelector('[data-woochat-toggle]'); const nav = document.querySelector('.bottom-nav'); const s = document.querySelector('[data-nabta-sticky]'); if (!b) return { present: false }; const r = b.getBoundingClientRect(); const cs = getComputedStyle(b); const nr = nav ? nav.getBoundingClientRect() : null; const sr = s && !s.hidden ? s.getBoundingClientRect() : null; return { present: true, visible: cs.display !== 'none' && cs.visibility !== 'hidden' && r.width > 0 && cs.opacity !== '0', rect: { x: Math.round(r.x), y: Math.round(r.y), w: Math.round(r.width), h: Math.round(r.height), bottom: Math.round(r.bottom) }, navTop: nr ? Math.round(nr.top) : null, stickyTop: sr ? Math.round(sr.top) : null, stickyBottom: sr ? Math.round(sr.bottom) : null, stickyH: sr ? Math.round(sr.height) : null, gapToSticky: sr ? Math.round(sr.top - r.bottom) : null, overlapsSticky: sr ? r.bottom > sr.top + 1 : null, offsetVar: getComputedStyle(document.body).getPropertyValue('--woochat-offset-y').trim(), bodyCls: document.body.className.slice(0, 80), vh: innerHeight }; });
  const overflow = async () => page.evaluate(() => { const de = document.documentElement; const wide = Array.from(document.querySelectorAll('body *')).filter(e => e.getBoundingClientRect().right > de.clientWidth + 1 && getComputedStyle(e).position !== 'fixed').slice(0, 5).map(e => e.tagName + '.' + (e.className || '').toString().slice(0, 40) + ' right=' + Math.round(e.getBoundingClientRect().right)); return { scrollW: de.scrollWidth, clientW: de.clientWidth, overflowX: de.scrollWidth > de.clientWidth + 1, wide }; });

  await t.step('M10-sticky', async () => {
    await t.go(P23, { scroll: false });
    await page.waitForTimeout(1500);
    t.rec('launcher-top', await launcher());
    t.rec('m6-chip', await page.evaluate(() => { const chip = document.querySelector('.product__media .chip, .product__media-note, [data-nabta-gallery-note], .gallery-note'); const stage = document.querySelector('.woocommerce-product-gallery__wrapper, .product__media'); const h = document.querySelector('.site-header'); if (!chip) return { chip: null }; const r = chip.getBoundingClientRect(); const sr = stage.getBoundingClientRect(); const hr = h.getBoundingClientRect(); return { text: chip.textContent.trim().slice(0, 40), chip: { top: Math.round(r.top), bottom: Math.round(r.bottom), left: Math.round(r.left), right: Math.round(r.right) }, stage: { top: Math.round(sr.top), bottom: Math.round(sr.bottom), left: Math.round(sr.left), right: Math.round(sr.right) }, insideStage: r.top >= sr.top - 1 && r.bottom <= sr.bottom + 1 && r.left >= sr.left - 1 && r.right <= sr.right + 1, belowHeader: r.top >= hr.bottom, pos: getComputedStyle(chip).position }; }));
    await t.shot('m6-gallery-chip');
    await page.evaluate(() => window.scrollTo(0, 1800)); await page.waitForTimeout(1000);
    t.rec('M10-launcher-vs-sticky', await launcher());
    t.rec('m6-chip-scrolled', await page.evaluate(() => { const chip = document.querySelector('.product__media .chip, .product__media-note, [data-nabta-gallery-note], .gallery-note'); const h = document.querySelector('.site-header'); if (!chip) return null; const r = chip.getBoundingClientRect(); const hr = h.getBoundingClientRect(); const top = document.elementFromPoint(r.x + r.width / 2, r.y + r.height / 2); return { chipTop: Math.round(r.top), headerBottom: Math.round(hr.bottom), inViewport: r.bottom > 0 && r.top < innerHeight, topEl: top ? top.tagName + '.' + (top.className || '').toString().slice(0, 30) : null }; }));
    await t.shot('M10-product-sticky');
    const clickable = await page.evaluate(() => { const b = document.querySelector('[data-nabta-sticky-add]'); const r = b.getBoundingClientRect(); const pts = [[r.x + 8, r.y + r.height / 2], [r.x + r.width / 2, r.y + r.height / 2], [r.right - 8, r.y + r.height / 2]]; return pts.map(([x, y]) => { const e = document.elementFromPoint(x, y); return e === b || b.contains(e) ? 'button' : (e ? e.tagName + '.' + (e.className || '').toString().slice(0, 30) : null); }); });
    t.rec('M10-sticky-hit-test', { points: clickable });
    await page.locator('[data-nabta-sticky-add]').click({ timeout: 5000 });
    let toast = null; const t0 = Date.now();
    while (Date.now() - t0 < 3000) { toast = await t.text('.toast'); if (toast) break; await page.waitForTimeout(150); }
    t.rec('M10-sticky-click-toast', { toast, waitedMs: Date.now() - t0, toastRect: await page.locator('.toast').first().boundingBox().catch(() => null), stickyTop: (await launcher()).stickyTop });
    await t.shot('M10-sticky-toast');
  });

  await t.step('M11-sale-cards', async () => {
    await t.go('/shop/?on_sale=1', { scroll: false });
    t.rec('M11-pricerow', await page.evaluate(() => Array.from(document.querySelectorAll('ul.products .product-card')).slice(0, 4).map(c => { const row = c.querySelector('.product-card__pricerow'); const chips = c.querySelectorAll('.product-card__pricerow .chip, .product-card__pricerow .sale-chip'); const band = c.querySelector('.product-card__band, .sale-band, .product-card__sale'); const body = c.querySelector('.product-card__body'); return { name: c.querySelector('.product-card__title').textContent.trim().slice(0, 20), rowScrollW: row ? row.scrollWidth : null, rowW: row ? Math.round(row.getBoundingClientRect().width) : null, rowOverflow: row ? row.scrollWidth > row.clientWidth + 1 : null, pricerowChips: chips.length, band: band ? band.textContent.trim().replace(/\s+/g, ' ').slice(0, 40) : null, discountMentions: (c.textContent.match(/خصم/g) || []).length, cardOverflow: c.scrollWidth > c.clientWidth + 1 }; })));
    await page.evaluate(() => document.querySelector('ul.products').scrollIntoView()); await page.waitForTimeout(400);
    await t.shot('M11-sale-cards');
  });

  await t.step('m18-search', async () => {
    await t.go('/', { scroll: false });
    await page.locator('[data-nabta-search-open]').click(); await page.waitForTimeout(400);
    await page.locator('#site-search-input').type('نبضة', { delay: 50 });
    let items = 0; const t0 = Date.now();
    while (Date.now() - t0 < 5000) { items = await page.locator('#site-search-results a, #site-search-results [role="option"]').count(); if (items) break; await page.waitForTimeout(300); }
    t.rec('m18-search', await page.evaluate(() => { const form = document.querySelector('.site-search'); const header = document.querySelector('.site-header'); const row = document.querySelector('.site-header__row, .site-header__inner, .site-header > .container'); const input = document.getElementById('site-search-input'); const res = document.getElementById('site-search-results'); const logo = document.querySelector('.site-logo, .site-header .logo, .site-header a[rel="home"]'); const fr = form.getBoundingClientRect(); const hr = header.getBoundingClientRect(); const ir = input.getBoundingClientRect(); const rr = res.getBoundingClientRect(); const lr = logo ? logo.getBoundingClientRect() : null; const lc = lr ? document.elementFromPoint(lr.x + lr.width / 2, lr.y + lr.height / 2) : null; return { formCls: form.className, form: { top: Math.round(fr.top), bottom: Math.round(fr.bottom), left: Math.round(fr.left), right: Math.round(fr.right) }, header: { top: Math.round(hr.top), bottom: Math.round(hr.bottom) }, coversHeader: fr.top <= hr.top + 1 && fr.bottom >= hr.bottom - 1 && fr.left <= 1 && fr.right >= innerWidth - 1, input: { top: Math.round(ir.top), bottom: Math.round(ir.bottom) }, results: { top: Math.round(rr.top), hidden: res.hidden, items: res.querySelectorAll('a').length }, resultsBelowInput: rr.top >= ir.bottom - 1, logoCovered: lc ? !!lc.closest('.site-search') : null, logoTopEl: lc ? lc.tagName + '.' + (lc.className || '').toString().slice(0, 30) : null, zForm: getComputedStyle(form).zIndex, posForm: getComputedStyle(form).position }; }));
    await t.shot('m18-mobile-search');
    await page.keyboard.press('Escape'); await page.waitForTimeout(300);
  });

  await t.step('TQ07-auth-launcher', async () => {
    const out = {};
    for (const [k, u] of [['login', '/my-account/'], ['register', '/my-account/?action=register'], ['lost', '/my-account/lost-password/'], ['home', '/']]) { await t.go(u, { scroll: false }); await page.waitForTimeout(1500); out[k] = await launcher(); }
    t.rec('TQ07-launcher-auth-pages', out);
    await t.go('/my-account/', { scroll: false }); await page.waitForTimeout(1200); await t.shot('TQ07-login-mobile', { full: true });
  });

  await t.step('M6-account', async () => {
    await t.login('customer-a@example.test', 'CHANGE-ME');
    const out = {};
    for (const [k, u] of [['dashboard', null], ['orders', '/my-account/orders/'], ['addresses', '/my-account/edit-address/'], ['edit-billing', '/my-account/edit-address/billing/'], ['details', '/my-account/edit-account/'], ['view-order-90', '/my-account/view-order/90/'], ['view-order-96', '/my-account/view-order/96/'], ['wishlist', '/wishlist/']]) {
      if (u) await t.go(u, { scroll: false });
      out[k] = await overflow();
      await t.shot('M6-' + k, { full: true });
    }
    t.rec('M6-overflow', out);
    t.rec('M6-nav', await page.evaluate(() => { const n = document.querySelector('.account__nav, .woocommerce-MyAccount-navigation'); if (!n) return null; return { overflowX: getComputedStyle(n).overflowX, scrollW: n.scrollWidth, clientW: n.clientWidth, minWidth: getComputedStyle(n).minWidth }; }));
    await t.go('/my-account/customer-logout/', { scroll: false }).catch(() => {});
    const c3 = page.locator('main a[href*="_wpnonce"]').first(); if (await c3.count()) { await c3.click(); await page.waitForLoadState('domcontentloaded'); }
  });

  return t.steps;
}
