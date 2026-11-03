// Captures every storefront surface (and key interactive states) for a review round.
// Usage (from tools/browser):
//   node run.mjs scripts/capture-all.mjs [--mobile] [--profile=name] '{"round":"r1","login":{"user":"customer-a@example.test","pass":"CHANGE-ME"},"cart":[22,19],"only":["home","shop"]}'
// Output: out/review-<round>/<name>-<desktop|mobile>.png + summary JSON printed by run.mjs.
import fs from 'node:fs';
import path from 'node:path';

export default async function ({ page, context, settle, pageMetrics, BASE, outPath, args, log }) {
  const round = args.round || 'r1';
  const mode = (page.viewportSize() && page.viewportSize().width < 500) ? 'mobile' : 'desktop';
  const dir = outPath('review-' + round);
  fs.mkdirSync(dir, { recursive: true });
  const results = [];
  const only = Array.isArray(args.only) && args.only.length ? new Set(args.only) : null;

  const shot = async (name, opts = {}) => {
    const file = path.join(dir, `${name}-${mode}.png`);
    await page.screenshot({ path: file, fullPage: opts.full !== false });
    const m = await pageMetrics(page);
    results.push({ name, file, url: page.url(), overflowX: m.overflowX, broken: m.brokenImages.length, height: m.scrollHeight, consoleErrors: log.console.length, pageErrors: log.errors.length });
    return file;
  };
  const go = async (url) => { await page.goto(url, { waitUntil: 'domcontentloaded', timeout: 60000 }); await settle(page); };

  if (args.login) {
    await go(BASE + '/my-account/');
    await page.fill('#username', args.login.user);
    await page.fill('#password', args.login.pass);
    await Promise.all([page.waitForNavigation({ waitUntil: 'domcontentloaded' }).catch(() => {}), page.click('button[name="login"]')]);
    await settle(page, { scroll: false });
  }
  if (Array.isArray(args.cart)) {
    for (const id of args.cart) { await go(BASE + '/?add-to-cart=' + id + '&quantity=1'); }
  }

  const pages = [
    ['home', '/'],
    ['shop', '/shop/'],
    ['shop-filtered', '/shop/?on_sale=1&min_price=300&max_price=20000&filter_pa_storage=128gb,256gb&query_type_pa_storage=or'],
    ['shop-page2', '/shop/page/2/'],
    ['category-mobiles', '/product-category/mobiles/'],
    ['search', '/?s=%D9%86%D8%A8%D8%B6%D8%A9&post_type=product'],
    ['search-empty', '/?s=zzzzqq&post_type=product'],
    ['product-variable', '/product/%D9%87%D8%A7%D8%AA%D9%81-%D9%86%D9%8E%D8%A8%D9%92%D8%B6%D8%A9-%D8%A8%D8%B1%D9%88/'],
    ['product-sale', '/product/%D8%B3%D9%85%D8%A7%D8%B9%D8%A7%D8%AA-%D9%86%D9%8E%D8%A8%D9%92%D8%B6%D8%A9-%D8%A7%D9%84%D9%84%D8%A7%D8%B3%D9%84%D9%83%D9%8A%D8%A9/'],
    ['product-outofstock', '/product/nabta-air-demo/'],
    ['product-max', '/product/nabta-max-demo/'],
    ['cart', '/cart/'],
    ['checkout', '/checkout/'],
    ['account', '/my-account/'],
    ['account-register', '/my-account/?action=register'],
    ['account-orders', '/my-account/orders/'],
    ['account-addresses', '/my-account/edit-address/'],
    ['account-details', '/my-account/edit-account/'],
    ['lost-password', '/my-account/lost-password/'],
    ['wishlist', '/wishlist/'],
    ['about', '/about/'],
    ['contact', '/contact/'],
    ['faq', '/faq/'],
    ['tracking', '/order-tracking/'],
    ['privacy', '/privacy-policy/'],
    ['returns', '/refund_returns/'],
    ['terms', '/terms/'],
    ['404', '/this-page-does-not-exist/'],
  ];
  for (const [name, url] of pages) {
    if (only && !only.has(name)) continue;
    try { await go(BASE + url); await shot(name); }
    catch (e) { results.push({ name, url, error: String(e.message || e) }); }
  }

  // Interactive states on the home page.
  if (!only || only.has('states')) {
    try {
      await go(BASE + '/');
      if (mode === 'desktop') {
        const toggle = page.locator('.site-nav__toggle').first();
        if (await toggle.count()) { await toggle.click(); await page.waitForTimeout(300); await shot('state-mega', { full: false }); await page.keyboard.press('Escape'); }
        await page.fill('#site-search-input', 'نبضة');
        await page.waitForTimeout(900);
        await shot('state-search', { full: false });
        await page.keyboard.press('Escape');
      } else {
        const menu = page.locator('[data-nabta-drawer="mobile-menu"]').first();
        if (await menu.count()) { await menu.click(); await page.waitForTimeout(400); await shot('state-mobile-menu', { full: false }); await page.keyboard.press('Escape'); await page.waitForTimeout(300); }
        const s = page.locator('[data-nabta-search-open]').first();
        if (await s.count()) { await s.click(); await page.fill('#site-search-input', 'نبضة'); await page.waitForTimeout(900); await shot('state-search', { full: false }); await page.keyboard.press('Escape'); }
      }
      const add = page.locator('.product-card .add_to_cart_button').first();
      if (await add.count()) { await add.click(); await page.waitForTimeout(1500); await shot('state-minicart', { full: false }); }
    } catch (e) { results.push({ name: 'states', error: String(e.message || e) }); }
  }
  return { round, mode, dir, results };
}
