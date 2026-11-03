// Header interactions (desktop): search typeahead, mega menu, add-to-cart → mini-cart drawer, keyboard navigation.
import { makeTools } from './ix-lib.mjs';

export default async function (ctx) {
  const { page, settle } = ctx;
  const t = makeTools(ctx, 'review-r1/interactive');

  await t.step('search', async () => {
    await t.go('/');
    await page.click('#site-search-input');
    await page.type('#site-search-input', 'نبضة', { delay: 40 });
    await page.waitForTimeout(1300);
    t.rec('search-results', { hidden: await page.locator('#site-search-results').evaluate(el => el.hidden), items: await page.locator('#site-search-results a, #site-search-results [role="option"]').count(), expanded: await page.getAttribute('#site-search-input', 'aria-expanded'), firstItems: await page.locator('#site-search-results a, #site-search-results [role="option"]').evaluateAll(a => a.slice(0, 6).map(x => x.textContent.trim().replace(/\s+/g, ' ').slice(0, 50))) });
    await t.shot('header-search-open');
    await page.keyboard.press('ArrowDown'); await page.waitForTimeout(150);
    await page.keyboard.press('ArrowDown'); await page.waitForTimeout(150);
    t.rec('search-arrow', await page.evaluate(() => { const i = document.getElementById('site-search-input'); const id = i.getAttribute('aria-activedescendant'); const el = id && document.getElementById(id); return { activedescendant: id, text: el && el.textContent.trim().replace(/\s+/g, ' ').slice(0, 60), selectedCount: document.querySelectorAll('#site-search-results [aria-selected="true"], #site-search-results .is-active').length }; }));
    await t.shot('header-search-arrow');
    await Promise.all([page.waitForNavigation({ waitUntil: 'domcontentloaded', timeout: 30000 }).catch(() => {}), page.keyboard.press('Enter')]);
    await settle(page, { scroll: false });
    t.rec('search-enter', { url: page.url(), title: await page.title() });
    await t.shot('header-search-enter');
  });

  await t.step('mega', async () => {
    await t.go('/', { scroll: false });
    const toggle = page.locator('.site-nav__toggle').first();
    const panelId = await toggle.getAttribute('aria-controls');
    await toggle.click(); await page.waitForTimeout(350);
    t.rec('mega-open', { expanded: await toggle.getAttribute('aria-expanded'), panelVisible: await page.locator('#' + panelId).isVisible(), links: await page.locator('#' + panelId + ' a').count(), sample: await page.locator('#' + panelId + ' a').evaluateAll(a => a.slice(0, 8).map(x => x.textContent.trim().replace(/\s+/g, ' ').slice(0, 30) + ' → ' + x.getAttribute('href').replace('http://store-demo.local', ''))) });
    await t.shot('mega-open');
    await toggle.click(); await page.waitForTimeout(300);
    t.rec('mega-close-click', { expanded: await toggle.getAttribute('aria-expanded'), panelVisible: await page.locator('#' + panelId).isVisible() });
    await toggle.click(); await page.waitForTimeout(300);
    await page.keyboard.press('Escape'); await page.waitForTimeout(300);
    t.rec('mega-escape', { expanded: await toggle.getAttribute('aria-expanded'), panelVisible: await page.locator('#' + panelId).isVisible(), focus: await t.focusInfo() });
    // click outside closes
    await toggle.click(); await page.waitForTimeout(300);
    await page.mouse.click(700, 700); await page.waitForTimeout(300);
    t.rec('mega-click-outside', { expanded: await toggle.getAttribute('aria-expanded') });
  });

  await t.step('minicart', async () => {
    await t.go('/shop/', { scroll: false });
    const card = page.locator('ul.products .product-card').first();
    const btn = card.locator('.product-card__btn, .add_to_cart_button').first();
    t.rec('card-btn', { text: await btn.textContent().catch(() => null), href: await btn.getAttribute('href'), classes: await btn.getAttribute('class'), ajax: await btn.evaluate(el => el.classList.contains('ajax_add_to_cart')) });
    const countBefore = await t.text('.site-header .cart-count');
    await btn.click();
    await page.waitForTimeout(3000);
    t.rec('minicart-after-add', { url: page.url(), open: await t.isOpen('mini-cart'), items: await page.locator('#mini-cart li.mini_cart_item, #mini-cart .mini-cart-item').count(), count: await t.text('.site-header .cart-count'), countBefore, notices: await t.notices(), focus: await t.focusInfo(), bodyClass: await page.evaluate(() => document.body.className) });
    await t.shot('minicart-open');
    t.rec('minicart-controls', { qtyInputs: await page.locator('#mini-cart input.qty').count(), qtyButtons: await page.locator('#mini-cart [data-qty]').count(), qtyAttrs: await page.locator('#mini-cart [data-qty]').evaluateAll(b => b.map(x => x.getAttribute('data-qty') + '|' + (x.getAttribute('aria-label') || ''))), removeLinks: await page.locator('#mini-cart a.remove, #mini-cart .remove_from_cart_button').count(), buttons: await page.locator('#mini-cart .button, #mini-cart a.button').evaluateAll(b => b.map(x => x.textContent.trim() + ' → ' + (x.getAttribute('href') || '').replace('http://store-demo.local', ''))) });
    const inc = page.locator('#mini-cart [data-qty="plus"], #mini-cart [data-qty="inc"], #mini-cart [data-qty="up"], #mini-cart [data-qty="+"]').first();
    if (await inc.count()) {
      await inc.click(); await page.waitForTimeout(3500);
      t.rec('minicart-qty-plus', { qty: await page.locator('#mini-cart input.qty').first().inputValue().catch(() => null), count: await t.text('.site-header .cart-count'), subtotal: await t.text('#mini-cart .woocommerce-mini-cart__total'), busy: await page.locator('#mini-cart .is-busy').count() });
      await t.shot('minicart-qty-plus');
    }
    const rm = page.locator('#mini-cart a.remove, #mini-cart .remove_from_cart_button').first();
    if (await rm.count()) {
      await rm.click(); await page.waitForTimeout(3500);
      t.rec('minicart-remove', { items: await page.locator('#mini-cart li.mini_cart_item').count(), count: await t.text('.site-header .cart-count'), emptyText: await t.text('#mini-cart .woocommerce-mini-cart__empty-message, #mini-cart .empty-state'), open: await t.isOpen('mini-cart'), toast: await t.text('.toast') });
      await t.shot('minicart-removed');
    }
    await page.keyboard.press('Escape'); await page.waitForTimeout(300);
    t.rec('minicart-escape', { open: await t.isOpen('mini-cart'), focus: await t.focusInfo() });
  });

  await t.step('keyboard', async () => {
    await t.go('/', { scroll: false });
    await page.keyboard.press('Tab');
    const seq = [];
    for (let i = 0; i < 16; i++) { seq.push(await t.focusInfo()); await page.keyboard.press('Tab'); }
    t.rec('tab-sequence', { seq: seq.map(s => s ? `${s.tag}#${s.id}.${s.cls.split(' ')[0]} "${s.aria || s.text}"` : null) });
    // skip link
    await page.keyboard.press('Home'); await page.evaluate(() => document.activeElement && document.activeElement.blur());
    await page.keyboard.press('Tab');
    const first = await t.focusInfo();
    await t.shot('keyboard-first-tab');
    t.rec('skip-link', { first });
    await page.focus('.site-header [data-nabta-drawer="mini-cart"]');
    const before = await t.focusInfo();
    await page.keyboard.press('Enter'); await page.waitForTimeout(450);
    const openInfo = { open: await t.isOpen('mini-cart'), focus: await t.focusInfo() };
    await t.shot('keyboard-drawer-open');
    await page.keyboard.press('Tab'); await page.waitForTimeout(100);
    const inDrawerFocus = await t.focusInfo();
    await page.keyboard.press('Escape'); await page.waitForTimeout(450);
    t.rec('keyboard-drawer', { before, openInfo, inDrawerFocus, afterEsc: { open: await t.isOpen('mini-cart'), focus: await t.focusInfo() } });
    await page.focus('.site-nav__toggle');
    t.rec('focus-ring', await page.evaluate(() => { const a = document.activeElement; const cs = getComputedStyle(a); return { el: a.className, outline: cs.outlineStyle + ' ' + cs.outlineWidth + ' ' + cs.outlineColor, boxShadow: cs.boxShadow.slice(0, 80), focusVisible: a.matches(':focus-visible') }; }));
    await t.shot('keyboard-focus-nav');
    await page.keyboard.press('Enter'); await page.waitForTimeout(350);
    await page.keyboard.press('Tab'); await page.waitForTimeout(100);
    t.rec('mega-keyboard', { expanded: await page.locator('.site-nav__toggle').first().getAttribute('aria-expanded'), focusAfterTab: await t.focusInfo() });
    await page.keyboard.press('Escape'); await page.waitForTimeout(300);
    t.rec('mega-keyboard-escape', { expanded: await page.locator('.site-nav__toggle').first().getAttribute('aria-expanded'), focus: await t.focusInfo() });
  });

  return t.steps;
}
