// Mobile interactions (--mobile): menu drawer, search, launcher position, sticky buy bar, filter sheet, bottom nav, checkout CTA.
import { makeTools } from './ix-lib.mjs';

export default async function (ctx) {
  const { page, settle } = ctx;
  const t = makeTools(ctx, 'review-r1/interactive');
  const launcher = async () => page.evaluate(() => { const b = document.querySelector('[data-woochat-toggle]') || document.querySelector('#woochat-widget-root button'); const nav = document.querySelector('.bottom-nav'); if (!b) return { present: false }; const r = b.getBoundingClientRect(); const nr = nav ? nav.getBoundingClientRect() : null; const cs = getComputedStyle(b); return { present: true, visible: cs.display !== 'none' && cs.visibility !== 'hidden' && r.width > 0, rect: { x: Math.round(r.x), y: Math.round(r.y), w: Math.round(r.width), h: Math.round(r.height), right: Math.round(r.right), bottom: Math.round(r.bottom) }, navTop: nr ? Math.round(nr.top) : null, overlapsNav: nr ? r.bottom > nr.top + 1 : null, vw: innerWidth, vh: innerHeight, cls: b.className }; });

  await t.step('menu', async () => {
    await t.go('/', { scroll: false });
    await page.locator('.site-header [data-nabta-drawer="mobile-menu"]').first().click(); await page.waitForTimeout(450);
    t.rec('mobile-menu', { open: await t.isOpen('mobile-menu'), focus: await t.focusInfo(), links: await page.locator('#mobile-menu a').count(), groups: await page.locator('#mobile-menu details, #mobile-menu button[aria-expanded]').count(), bodyClass: await page.evaluate(() => document.body.className) });
    await t.shot('mobile-menu-open');
    const sub = page.locator('#mobile-menu details summary, #mobile-menu button[aria-expanded]').first();
    if (await sub.count()) { await sub.click(); await page.waitForTimeout(300); await t.shot('mobile-menu-sub'); }
    await page.keyboard.press('Escape'); await page.waitForTimeout(450);
    t.rec('mobile-menu-escape', { open: await t.isOpen('mobile-menu'), focus: await t.focusInfo() });
    await page.locator('.bottom-nav [data-nabta-drawer="mobile-menu"]').click(); await page.waitForTimeout(450);
    t.rec('bottomnav-shop', { open: await t.isOpen('mobile-menu') });
    await page.locator('#mobile-menu [data-nabta-close]').first().click(); await page.waitForTimeout(400);
    t.rec('mobile-menu-closebtn', { open: await t.isOpen('mobile-menu'), focus: await t.focusInfo() });
  });

  await t.step('search', async () => {
    await page.locator('[data-nabta-search-open]').click(); await page.waitForTimeout(350);
    t.rec('mobile-search-open', { formOpen: await page.locator('.site-search.is-open').count(), focus: await t.focusInfo() });
    await page.fill('#site-search-input', 'نبضة'); await page.waitForTimeout(1300);
    t.rec('mobile-search', { items: await page.locator('#site-search-results a, #site-search-results [role="option"]').count() });
    await t.shot('mobile-search');
    await page.locator('[data-nabta-search-close]').click().catch(() => {}); await page.waitForTimeout(300);
    t.rec('mobile-search-closed', { formOpen: await page.locator('.site-search.is-open').count(), focus: await t.focusInfo() });
  });

  await t.step('launcher-home', async () => { t.rec('launcher-home', await launcher()); await t.shot('mobile-home-launcher'); });

  await t.step('sticky', async () => {
    await t.go('/product/%D9%87%D8%A7%D8%AA%D9%81-%D9%86%D9%8E%D8%A8%D9%92%D8%B6%D8%A9-%D8%A8%D8%B1%D9%88/', { scroll: false });
    t.rec('sticky-before', await page.evaluate(() => ({ hidden: (document.querySelector('[data-nabta-sticky]') || {}).hidden })));
    await page.evaluate(() => window.scrollTo(0, 1800)); await page.waitForTimeout(900);
    t.rec('sticky-after', await page.evaluate(() => { const s = document.querySelector('[data-nabta-sticky]'); const nav = document.querySelector('.bottom-nav'); if (!s) return { present: false }; const r = s.getBoundingClientRect(); const nr = nav.getBoundingClientRect(); return { hidden: s.hidden, top: Math.round(r.top), bottom: Math.round(r.bottom), navTop: Math.round(nr.top), gap: Math.round(nr.top - r.bottom), h: Math.round(r.height), overlapsNav: r.bottom > nr.top + 1, btnH: Math.round(document.querySelector('[data-nabta-sticky-add]').getBoundingClientRect().height) }; }));
    t.rec('launcher-product-scrolled', await launcher());
    await t.shot('mobile-product-sticky');
    await page.locator('[data-nabta-sticky-add]').click().catch(() => {}); await page.waitForTimeout(800);
    t.rec('sticky-add-noselect', { toast: await t.text('.toast'), focus: await t.focusInfo(), scrollY: await page.evaluate(() => Math.round(scrollY)) });
    await t.shot('mobile-sticky-noselect');
    // choose a swatch then sticky add
    await page.locator('.swatch').first().click({ force: true }).catch(() => {}); await page.waitForTimeout(900);
    await page.evaluate(() => window.scrollTo(0, 1800)); await page.waitForTimeout(700);
    await page.locator('[data-nabta-sticky-add]').click().catch(() => {}); await page.waitForTimeout(3500);
    t.rec('sticky-add-selected', { open: await t.isOpen('mini-cart'), items: await page.locator('#mini-cart li.mini_cart_item').count(), count: await t.text('.bottom-nav .cart-count') });
    await t.shot('mobile-sticky-added');
    await page.keyboard.press('Escape'); await page.waitForTimeout(300);
    // gallery swipe
    await page.evaluate(() => window.scrollTo(0, 0)); await page.waitForTimeout(300);
    const g = page.locator('.woocommerce-product-gallery__wrapper');
    const box = await g.boundingBox().catch(() => null);
    if (box) { await page.touchscreen.tap(box.x + box.width * 0.8, box.y + box.height / 2).catch(() => {}); await page.mouse.move(box.x + box.width * 0.8, box.y + box.height / 2); await page.mouse.down(); await page.mouse.move(box.x + box.width * 0.2, box.y + box.height / 2, { steps: 8 }); await page.mouse.up(); await page.waitForTimeout(900); t.rec('gallery-swipe', { img: await page.evaluate(() => (document.querySelector('.woocommerce-product-gallery__image img') || {}).currentSrc?.split('/').pop()), active: await page.locator('.flex-control-thumbs img.flex-active').evaluateAll(i => i.map(x => x.getAttribute('src').split('/').pop())) }); await t.shot('mobile-gallery-swipe'); }
  });

  await t.step('filter-sheet', async () => {
    await t.go('/shop/', { scroll: false });
    await page.locator('.shop-toolbar__filters').click(); await page.waitForTimeout(450);
    t.rec('filter-sheet', { open: await t.isOpen('shop-sheet'), focus: await t.focusInfo(), applyBtn: await page.locator('#shop-sheet button[type="submit"]').count(), applyText: await t.text('#shop-sheet button[type="submit"]'), inputs: await page.locator('#shop-sheet input').count(), resetLink: await page.locator('#shop-sheet a:has-text("إعادة"), #shop-sheet button:has-text("إعادة")').count() });
    await t.shot('mobile-filter-sheet');
    await page.locator('#shop-sheet input[name="on_sale"]').check().catch(() => {}); await page.waitForTimeout(900);
    t.rec('filter-sheet-live-count', { applyText: await t.text('#shop-sheet button[type="submit"]') });
    await page.evaluate(() => { const b = document.querySelector('#shop-sheet .drawer__body'); if (b) b.scrollTop = b.scrollHeight; }); await page.waitForTimeout(300);
    await t.shot('mobile-filter-sheet-bottom');
    const ap = page.locator('#shop-sheet button[type="submit"]').first();
    if (await ap.count()) { await ap.click(); await page.waitForLoadState('domcontentloaded'); await settle(page, { scroll: false }); t.rec('filter-sheet-applied', { url: page.url().replace('http://store-demo.local', ''), cards: await page.locator('ul.products .product-card').count(), chips: await page.locator('.shop-chip').count() }); await t.shot('mobile-shop-filtered'); }
  });

  await t.step('bottomnav-cart', async () => {
    await page.locator('.bottom-nav [data-nabta-drawer="mini-cart"]').click(); await page.waitForTimeout(450);
    t.rec('bottomnav-cart', { open: await t.isOpen('mini-cart'), items: await page.locator('#mini-cart li.mini_cart_item').count() });
    await t.shot('mobile-minicart');
    await page.keyboard.press('Escape'); await page.waitForTimeout(300);
  });

  await t.step('checkout', async () => {
    await t.go('/?add-to-cart=22', { scroll: false });
    await t.go('/checkout/', { scroll: false });
    t.rec('launcher-checkout', await launcher());
    await page.evaluate(() => document.getElementById('place_order') && document.getElementById('place_order').scrollIntoView({ block: 'center' })); await page.waitForTimeout(600);
    t.rec('checkout-place-order', await page.evaluate(() => { const b = document.getElementById('place_order'); if (!b) return null; const r = b.getBoundingClientRect(); const cx = r.x + r.width / 2, cy = r.y + r.height / 2; const top = document.elementFromPoint(cx, cy); const nav = document.querySelector('.bottom-nav'); return { topIsButton: !!top && (top === b || b.contains(top)), topEl: top && (top.tagName + '.' + (top.className || '').toString().slice(0, 40)), rect: { y: Math.round(r.y), b: Math.round(r.bottom), h: Math.round(r.height), w: Math.round(r.width) }, navTop: nav ? Math.round(nav.getBoundingClientRect().top) : null, bottomNavVisible: nav ? getComputedStyle(nav).display !== 'none' : null, stickyCTA: !!document.querySelector('.nabta-place-order--sticky, .checkout-sticky') }; }));
    await t.shot('mobile-checkout-cta');
    await t.shot('mobile-checkout-full', { full: true });
    // bottom nav chat opens the chat sheet on checkout
    const chatBtn = page.locator('.bottom-nav [data-nabta-chat]');
    if (await chatBtn.count()) { await chatBtn.click(); await page.waitForTimeout(1200); t.rec('bottomnav-chat-checkout', { panelOpen: await page.locator('.woochat-widget__panel--open').count(), panelRect: await page.locator('.woochat-widget__panel').first().boundingBox().catch(() => null), ariaExpanded: await chatBtn.getAttribute('aria-expanded') }); await t.shot('mobile-checkout-chat-sheet'); await page.locator('.woochat-widget__header-close').first().click().catch(() => {}); await page.waitForTimeout(500); }
  });

  await t.step('cart', async () => {
    await t.go('/cart/', { scroll: false });
    t.rec('launcher-cart', await launcher());
    await t.shot('mobile-cart');
    await page.evaluate(() => { const b = document.querySelector('.wc-proceed-to-checkout'); if (b) b.scrollIntoView({ block: 'center' }); }); await page.waitForTimeout(400);
    await t.shot('mobile-cart-cta');
  });

  await t.step('account-nav', async () => {
    await t.login('customer-a@example.test', 'CHANGE-ME');
    t.rec('account-nav-mobile', await page.evaluate(() => { const n = document.querySelector('.woocommerce-MyAccount-navigation'); if (!n) return null; const cs = getComputedStyle(n); return { overflowX: cs.overflowX, scrollW: n.scrollWidth, clientW: n.clientWidth, display: getComputedStyle(n.querySelector('ul')).display }; }));
    await t.shot('mobile-account-nav');
    await t.go('/my-account/orders/', { scroll: false });
    await t.shot('mobile-account-orders', { full: true });
    await t.go('/my-account/customer-logout/', { scroll: false }).catch(() => {});
  });

  return t.steps;
}
