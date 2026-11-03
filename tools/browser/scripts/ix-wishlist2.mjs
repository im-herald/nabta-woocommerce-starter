// Wishlist follow-up (guest profile): header counter presence per page, product-page heart after selecting a variation,
// simple product heart, counter after add.
import { makeTools } from './ix-lib.mjs';

export default async function (ctx) {
  const { page } = ctx;
  const t = makeTools(ctx, 'review-r1/interactive');
  const counter = async () => page.evaluate(() => { const c = document.querySelector('.wishlist_products_counter_number'); const link = document.querySelector('.site-actions a[href*="wishlist"]'); return { present: !!c, text: c ? c.textContent.trim() : null, cls: c ? c.className : null, display: c ? getComputedStyle(c).display : null, linkHtml: link ? link.innerHTML.replace(/\s+/g, ' ').slice(0, 200) : null }; });

  await t.step('counter-presence', async () => {
    const out = {};
    for (const u of ['/', '/shop/', '/product/nabta-air-demo/', '/cart/']) { await t.go(u, { scroll: false }); out[u] = await counter(); }
    t.rec('counter-per-page', out);
  });

  await t.step('variable-heart', async () => {
    await t.go('/product/%D9%87%D8%A7%D8%AA%D9%81-%D9%86%D9%8E%D8%A8%D9%92%D8%B6%D8%A9-%D8%A8%D8%B1%D9%88/', { scroll: false });
    await page.locator('.swatch').first().click(); await page.waitForTimeout(900);
    const btn = page.locator('.tinvwl_add_to_wishlist_button').first();
    t.rec('variable-heart-before', { cls: await btn.getAttribute('class'), label: await btn.getAttribute('aria-label') });
    await btn.click(); await page.waitForTimeout(3500);
    const after = page.locator('.tinvwl_add_to_wishlist_button').first();
    t.rec('variable-heart-after', { cls: await after.getAttribute('class').catch(() => null), label: await after.getAttribute('aria-label').catch(() => null), counter: await counter(), modal: await page.locator('.tinv-modal-open').count(), toast: await t.text('.toast') });
    await t.shot('wishlist-variable-added');
    await page.locator('.tinv-modal-open .tinv-close-modal, .tinv-modal-open button').first().click().catch(() => {}); await page.keyboard.press('Escape');
  });

  await t.step('simple-heart', async () => {
    await t.go('/product/%D8%B3%D9%85%D8%A7%D8%B9%D8%A7%D8%AA-%D9%86%D9%8E%D8%A8%D9%92%D8%B6%D8%A9-%D8%A7%D9%84%D9%84%D8%A7%D8%B3%D9%84%D9%83%D9%8A%D8%A9/', { scroll: false });
    const btn = page.locator('.tinvwl_add_to_wishlist_button').first();
    t.rec('simple-heart-before', { cls: await btn.getAttribute('class'), label: await btn.getAttribute('aria-label'), counter: await counter() });
    await btn.click(); await page.waitForTimeout(3500);
    const after = page.locator('.tinvwl_add_to_wishlist_button').first();
    t.rec('simple-heart-after', { cls: await after.getAttribute('class').catch(() => null), label: await after.getAttribute('aria-label').catch(() => null), text: (await after.textContent().catch(() => '') || '').trim(), counter: await counter(), modal: await page.locator('.tinv-modal-open').count(), toast: await t.text('.toast') });
    await t.shot('wishlist-simple-added');
    await t.go('/wishlist/', { scroll: false });
    t.rec('wishlist-page-2', { items: await page.locator('.wishlist-grid .product-card').count(), names: await page.locator('.wishlist-grid .product-card__title').evaluateAll(a => a.map(x => x.textContent.trim())), counter: await counter() });
    await t.shot('wishlist-page-2', { full: true });
  });

  return t.steps;
}
