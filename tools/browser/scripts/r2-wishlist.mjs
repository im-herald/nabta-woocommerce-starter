// Round 2 wishlist check (guest, --profile=wishlist-r2): add two items from product pages, navigate, read the header count (M13).
import { makeTools } from './ix-lib.mjs';

export default async function (ctx) {
  const { page } = ctx;
  const t = makeTools(ctx, 'review-r2/interactive');
  const log = (m) => console.error(new Date().toISOString().slice(11,19) + ' ' + m);
  page.on('crash', () => log('PAGE CRASHED'));
  page.on('load', () => log('load ' + page.url()));
  const counter = async () => page.evaluate(() => { const link = document.querySelector('.site-actions a[href*="wishlist"], .site-header a[href*="wishlist"]'); const c = link && (link.querySelector('.wishlist_products_counter_number') || link.querySelector('.cart-count')); return { linkHtml: link ? link.innerHTML.replace(/\s+/g, ' ').slice(0, 260) : null, counterText: c ? c.textContent.trim() : null, counterCls: c ? c.className : null, counterVisible: c ? getComputedStyle(c).display !== 'none' && getComputedStyle(c).visibility !== 'hidden' : null, tiCounter: !!document.querySelector('.wishlist_products_counter_number'), tiText: (document.querySelector('.wishlist_products_counter_number') || {}).textContent?.trim() }; });

  log('start'); await t.step('initial', async () => { await t.go('/', { scroll: false }); t.rec('counter-initial', await counter()); });

  log('initial done'); await t.step('add-19', async () => {
    await t.go('/product/%D8%B3%D9%85%D8%A7%D8%B9%D8%A7%D8%AA-%D9%86%D9%8E%D8%A8%D9%92%D8%B6%D8%A9-%D8%A7%D9%84%D9%84%D8%A7%D8%B3%D9%84%D9%83%D9%8A%D8%A9/', { scroll: false });
    const btn = page.locator('.tinvwl_add_to_wishlist_button').first();
    await btn.click(); await page.waitForTimeout(3500);
    t.rec('after-add-19', { cls: await page.locator('.tinvwl_add_to_wishlist_button').first().getAttribute('class'), counter: await counter(), toast: await t.text('.toast') });
    await page.keyboard.press('Escape');
  });

  log('add-19 done'); await t.step('add-22', async () => {
    await t.go('/?p=22', { scroll: false });
    t.rec('p22-url', { url: page.url().replace('http://store-demo.local', '') });
    const btn = page.locator('.tinvwl_add_to_wishlist_button').first();
    await btn.click(); await page.waitForTimeout(3500);
    t.rec('after-add-22', { cls: await page.locator('.tinvwl_add_to_wishlist_button').first().getAttribute('class'), counter: await counter(), toast: await t.text('.toast') });
    await page.keyboard.press('Escape');
  });

  log('add-22 done'); await t.step('navigate', async () => {
    const out = {};
    for (const u of ['/shop/', '/', '/cart/']) { await t.go(u, { scroll: false }); out[u] = await counter(); }
    t.rec('M13-counter-after-navigation', out);
    await t.shot('M13-header-count');
    const box = await page.locator('.site-actions a[href*="wishlist"]').first().boundingBox().catch(() => null);
    if (box) await page.screenshot({ path: t.dir + '/M13-header-count-crop-' + t.mode + '.png', clip: { x: box.x - 30, y: Math.max(0, box.y - 10), width: box.width + 60, height: box.height + 20 } });
    await t.go('/wishlist/', { scroll: false });
    t.rec('wishlist-page', { items: await page.locator('.wishlist-grid .product-card, .wishlist_item').count(), names: await page.locator('.wishlist-grid .product-card__title').evaluateAll(a => a.map(x => x.textContent.trim())), counter: await counter() });
    await t.shot('M13-wishlist-page', { full: true });
  });

  return t.steps;
}
