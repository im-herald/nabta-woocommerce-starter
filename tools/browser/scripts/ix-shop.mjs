// Shop interactions (desktop): filter rail, applied chips, reset, sort, pagination, price range, empty search.
import { makeTools } from './ix-lib.mjs';

export default async function (ctx) {
  const { page, settle } = ctx;
  const t = makeTools(ctx, 'review-r1/interactive');
  const info = async () => page.evaluate(() => ({ url: location.href.replace('http://store-demo.local', ''), count: (document.querySelector('.woocommerce-result-count') || {}).textContent?.trim().replace(/\s+/g, ' '), cards: document.querySelectorAll('ul.products .product-card').length, names: Array.from(document.querySelectorAll('ul.products .product-card__title')).map(e => e.textContent.trim()).slice(0, 12), chips: Array.from(document.querySelectorAll('.shop-chip')).map(c => c.textContent.trim().replace(/\s+/g, ' ').slice(0, 40)), sort: (document.querySelector('select.orderby') || {}).value, pages: Array.from(document.querySelectorAll('.page-numbers')).map(a => a.textContent.trim()), h1: (document.querySelector('h1') || {}).textContent?.trim(), rail: !!document.querySelector('#shop-rail'), railPos: document.querySelector('#shop-rail') ? getComputedStyle(document.querySelector('#shop-rail')).position : null, cols: document.querySelector('ul.products') ? getComputedStyle(document.querySelector('ul.products')).getPropertyValue('--cols').trim() : null, checked: Array.from(document.querySelectorAll('#shop-filters input:checked')).map(i => i.name + '=' + i.value), tiles: document.querySelectorAll('.nabta-categories a, .cat-tile').length }));

  await t.step('initial', async () => { await t.go('/shop/'); t.rec('shop-initial', await info()); });

  await t.step('category', async () => {
    const links = page.locator('#shop-rail a[href*="product-category"]');
    t.rec('rail-category-links', { n: await links.count(), labels: await links.evaluateAll(a => a.slice(0, 8).map(x => x.textContent.trim().replace(/\s+/g, ' '))) });
    if (await links.count()) { await links.first().click(); await page.waitForLoadState('domcontentloaded'); await settle(page); t.rec('shop-category', await info()); await t.shot('shop-category', { full: true }); }
  });

  await t.step('onsale-autosubmit', async () => {
    await t.go('/shop/', { scroll: false });
    await page.check('input[name="on_sale"]');
    const navigated = await page.waitForURL(/on_sale=1/, { timeout: 6000 }).then(() => true).catch(() => false);
    if (!navigated) { const apply = page.locator('#shop-filters button[type="submit"]').first(); t.rec('apply-button', { present: await apply.count(), text: await apply.textContent().catch(() => null) }); if (await apply.count()) { await apply.click(); await page.waitForURL(/on_sale=1/, { timeout: 10000 }).catch(() => {}); } }
    await settle(page);
    t.rec('shop-onsale', { autoSubmitted: navigated, ...(await info()) });
    await t.shot('shop-onsale', { full: true });
  });

  await t.step('multi-filter', async () => {
    await page.check('input[name="filter_stock_status"]'); await page.waitForTimeout(1500); await page.waitForLoadState('domcontentloaded').catch(() => {});
    await page.check('input[name="product_brand"][value="nabta"]'); await page.waitForTimeout(1500); await page.waitForLoadState('domcontentloaded').catch(() => {});
    const storage = page.locator('input[name="filter_storage"][value="256gb"]');
    if (await storage.count()) { await storage.check(); await page.waitForTimeout(1500); await page.waitForLoadState('domcontentloaded').catch(() => {}); }
    await page.fill('input[name="min_price"]', '1000'); await page.fill('input[name="max_price"]', '25000');
    await page.locator('input[name="max_price"]').press('Enter');
    await page.waitForTimeout(1500); await page.waitForLoadState('domcontentloaded').catch(() => {});
    await settle(page);
    t.rec('shop-multi', await info());
    await t.shot('shop-multi', { full: true });
  });

  await t.step('chip-remove', async () => {
    const chip = page.locator('.shop-chip').first();
    if (await chip.count()) { const label = (await chip.textContent()).trim(); await chip.click(); await page.waitForLoadState('domcontentloaded'); await settle(page); t.rec('shop-chip-removed', { removed: label, ...(await info()) }); await t.shot('shop-chip-removed'); }
    const reset = page.locator('#shop-rail a:has-text("إعادة"), #shop-filters a:has-text("إعادة"), .shop-toolbar a:has-text("إعادة"), a:has-text("مسح الكل")').first();
    t.rec('reset-link', { present: await reset.count(), text: await reset.textContent().catch(() => null), href: await reset.getAttribute('href').catch(() => null) });
    if (await reset.count()) { await reset.click(); await page.waitForLoadState('domcontentloaded'); await settle(page); t.rec('shop-reset', await info()); }
  });

  await t.step('sort', async () => {
    await t.go('/shop/', { scroll: false });
    const sel = page.locator('select.orderby').first();
    t.rec('sort-select', { present: await sel.count(), options: await sel.evaluate(s => Array.from(s.options).map(o => o.value + ':' + o.text)).catch(() => null), height: await sel.evaluate(s => s.getBoundingClientRect().height).catch(() => null) });
    if (await sel.count()) {
      await sel.selectOption('price-desc');
      await page.waitForURL(/orderby=price-desc/, { timeout: 10000 }).catch(() => {});
      await settle(page);
      const prices = await page.evaluate(() => Array.from(document.querySelectorAll('ul.products .product-card .price')).map(p => (p.querySelector('ins .amount') || p.querySelector('.amount') || {}).textContent?.trim()).slice(0, 8));
      t.rec('sort-price-desc', { ...(await info()), prices });
      await t.shot('shop-sort-price-desc');
      // sort keeps filters?
      await t.go('/shop/?on_sale=1', { scroll: false });
      await page.locator('select.orderby').first().selectOption('price');
      await page.waitForURL(/orderby=price/, { timeout: 10000 }).catch(() => {});
      t.rec('sort-keeps-filters', { url: page.url().replace('http://store-demo.local', '') });
    }
  });

  await t.step('pagination', async () => {
    await t.go('/shop/', { scroll: false });
    const next = page.locator('a.next.page-numbers').first();
    t.rec('pagination', { next: await next.count(), numbers: await page.locator('.page-numbers').evaluateAll(a => a.map(x => x.textContent.trim() + (x.classList.contains('current') ? '*' : ''))) });
    if (await next.count()) { await next.click(); await page.waitForLoadState('domcontentloaded'); await settle(page); t.rec('shop-page2', await info()); await t.shot('shop-page2'); }
    // pagination keeps filters
    await t.go('/shop/?filter_stock_status=instock&orderby=price', { scroll: false });
    const n2 = page.locator('a.next.page-numbers').first();
    t.rec('pagination-keeps-filters', { nextHref: await n2.getAttribute('href').catch(() => null) });
  });

  await t.step('price-range', async () => {
    await t.go('/shop/', { scroll: false });
    t.rec('price-range', await page.evaluate(() => { const r = document.querySelector('[data-shop-range]'); return { present: !!r, hidden: r ? r.hidden : null, inputs: document.querySelectorAll('[data-shop-range] input[type="range"]').length, lo: r && r.style.getPropertyValue('--lo'), hi: r && r.style.getPropertyValue('--hi') }; }));
    const rMax = page.locator('[data-shop-range] [data-range="max"]');
    if (await rMax.count()) { await rMax.focus(); for (let i = 0; i < 5; i++) await page.keyboard.press('ArrowLeft'); await page.waitForTimeout(300); t.rec('price-range-keyboard', { max: await page.locator('input[name="max_price"]').inputValue(), min: await page.locator('input[name="min_price"]').inputValue() }); }
    await t.shot('shop-rail');
    t.rec('show-more', { buttons: await page.locator('#shop-rail button:has-text("المزيد"), #shop-rail [data-nabta-more]').count() });
  });

  await t.step('search-empty', async () => {
    await t.go('/?s=zzzzqq&post_type=product', { scroll: false });
    t.rec('search-empty', { empty: await t.text('.empty-state'), links: await page.locator('.empty-state a').evaluateAll(a => a.map(x => x.textContent.trim())), h1: await t.text('h1') });
    await t.go('/?s=%D9%86%D8%A8%D8%B6%D8%A9&post_type=product', { scroll: false });
    t.rec('search-results', await info());
  });

  return t.steps;
}
