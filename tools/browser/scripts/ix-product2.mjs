// Product follow-ups: back-in-stock form on 83, tabs Enter activation + reviews tab, stock badge thresholds.
import { makeTools } from './ix-lib.mjs';

const P23 = '/product/%D9%87%D8%A7%D8%AA%D9%81-%D9%86%D9%8E%D8%A8%D9%92%D8%B6%D8%A9-%D8%A8%D8%B1%D9%88/';

export default async function (ctx) {
  const { page, settle } = ctx;
  const t = makeTools(ctx, 'review-r1/interactive');

  await t.step('bis', async () => {
    await t.go('/product/nabta-air-demo/', { scroll: false });
    const inp = page.locator('input[name="wc_bis_email"]').first();
    const form = inp.locator('xpath=ancestor::form[1]');
    t.rec('bis-form', { input: await inp.count(), visible: await inp.isVisible().catch(() => null), form: await form.count(), html: await form.evaluate(f => f.outerHTML.replace(/\s+/g, ' ').slice(0, 700)).catch(() => null), box: await form.boundingBox().catch(() => null), heading: await form.evaluate(f => { const h = f.closest('section, div') && f.closest('section, div').querySelector('h2, h3, strong'); return h ? h.textContent.trim() : null; }).catch(() => null) });
    if (await inp.count()) {
      await inp.scrollIntoViewIfNeeded(); await t.shot('p83-bis-form');
      await inp.fill('verify-r1@example.test');
      const btn = form.locator('button, input[type="submit"]').first();
      await Promise.all([page.waitForNavigation({ waitUntil: 'domcontentloaded', timeout: 30000 }).catch(() => {}), btn.click()]);
      await page.waitForTimeout(2500); await settle(page, { scroll: false });
      t.rec('bis-submitted', { url: page.url().replace('http://store-demo.local', ''), notices: await t.notices(), formNow: await page.locator('input[name="wc_bis_email"]').count(), text: await page.evaluate(() => { const f = document.querySelector('input[name="wc_bis_email"]'); const box = f ? f.closest('form').parentElement : document.querySelector('.product__oos'); return box ? box.textContent.trim().replace(/\s+/g, ' ').slice(0, 300) : null; }) });
      await t.shot('p83-bis-submitted', { full: true });
    }
  });

  await t.step('tabs-enter', async () => {
    await t.go(P23, { scroll: false });
    const tabs = page.locator('.wc-tabs [role="tab"]');
    await tabs.first().focus(); await page.keyboard.press('ArrowLeft'); await page.waitForTimeout(300); await page.keyboard.press('Enter'); await page.waitForTimeout(600);
    t.rec('tabs-arrow-enter', { focus: await t.focusInfo(), visiblePanel: await page.evaluate(() => Array.from(document.querySelectorAll('.woocommerce-Tabs-panel')).filter(p => p.offsetParent !== null).map(p => p.id)), selected: await tabs.evaluateAll(a => a.map(x => x.getAttribute('aria-selected'))) });
    await page.evaluate(() => document.querySelector('.wc-tabs').scrollIntoView({ block: 'start' })); await page.waitForTimeout(300);
    await t.shot('p23-tabs-specs');
    await page.evaluate(() => { const a = document.querySelector('#tab-title-reviews a'); a && a.click(); }); await page.waitForTimeout(700);
    t.rec('tabs-reviews', { visiblePanel: await page.evaluate(() => Array.from(document.querySelectorAll('.woocommerce-Tabs-panel')).filter(p => p.offsetParent !== null).map(p => p.id)), reviews: await page.locator('.commentlist li').count(), form: await page.locator('#review_form').count(), stars: await page.locator('.comment-form-rating').count(), reviewText: (await t.text('.commentlist li') || '').slice(0, 160), overlay: await page.evaluate(() => { const a = document.querySelector('#tab-title-reviews a'); const r = a.getBoundingClientRect(); const top = document.elementFromPoint(r.x + r.width / 2, r.y + r.height / 2); return top ? top.tagName + '.' + (top.className || '').toString().slice(0, 50) : null; }) });
    await page.evaluate(() => document.querySelector('.wc-tabs').scrollIntoView({ block: 'start' })); await page.waitForTimeout(300);
    await t.shot('p23-tabs-reviews-panel');
    await t.shot('p23-full-after-tabs', { full: true });
  });

  await t.step('related-and-cards', async () => {
    await t.go(P23, { scroll: false });
    t.rec('related', { count: await page.locator('.related .product-card, .related ul.products li').count(), heading: await t.text('.related h2, .related .nabta-section__title'), more: await t.text('.related .nabta-section__more') });
    t.rec('stock-badges', await page.evaluate(async () => { const out = {}; for (const id of [15, 16, 17, 18, 19, 20, 21, 22]) { } return out; }));
  });

  return t.steps;
}
