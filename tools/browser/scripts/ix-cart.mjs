// Cart page interactions (desktop, guest): stepper AJAX, remove + undo, coupons, shipping calculator/methods, empty state.
import { makeTools } from './ix-lib.mjs';

export default async function (ctx) {
  const { page, settle } = ctx;
  const t = makeTools(ctx, 'review-r1/interactive');
  const totals = async () => page.evaluate(() => { const g = s => { const e = document.querySelector(s); return e ? e.textContent.trim().replace(/\s+/g, ' ').slice(0, 90) : null; }; return { itemsCount: g('.cart-items-count'), subtotal: g('.cart-subtotal'), shipping: g('.woocommerce-shipping-totals'), discount: g('.cart-discount'), total: g('.order-total'), items: document.querySelectorAll('.cart-item').length, qtys: Array.from(document.querySelectorAll('.cart-item input.qty')).map(i => i.value + '/' + i.max), shipMethods: Array.from(document.querySelectorAll('input.shipping_method')).map(i => i.value + (i.checked ? ' *' : '')), shipDest: g('.ship-dest'), lineTotals: Array.from(document.querySelectorAll('.cart-item__total')).map(e => e.textContent.trim().replace(/\s+/g, ' ')), h1: g('h1'), couponMsg: g('[data-nabta-coupon-msg]'), updateBtnVisible: (() => { const b = document.querySelector('button[name="update_cart"]'); return b ? getComputedStyle(b).display !== 'none' && b.offsetParent !== null : null; })() }; });

  await t.step('setup', async () => {
    await t.go('/?add-to-cart=22&quantity=1', { scroll: false });
    await t.go('/?add-to-cart=25&quantity=1', { scroll: false });
    await t.go('/?add-to-cart=19&quantity=1', { scroll: false });
    await t.go('/cart/');
    t.rec('cart-initial', await totals());
    await t.shot('cart-initial', { full: true });
    await t.shot('cart-initial-1280', { full: true });
  });

  await t.step('stepper', async () => {
    const btns = page.locator('.cart-item [data-nabta-qty] button[data-qty]');
    t.rec('cart-stepper', { buttons: await btns.count(), attrs: await btns.evaluateAll(b => b.slice(0, 4).map(x => x.getAttribute('data-qty') + '|' + (x.getAttribute('aria-label') || x.textContent.trim()))) });
    const inc = page.locator('.cart-item [data-nabta-qty] button[data-qty="plus"], .cart-item [data-nabta-qty] button[data-qty="inc"], .cart-item [data-nabta-qty] button[data-qty="up"]').first();
    if (await inc.count()) {
      await inc.click();
      await page.waitForTimeout(600);
      t.rec('cart-qty-busy', { busy: await page.locator('.processing, .blockUI, .is-busy, .is-updating').count() });
      await page.waitForTimeout(3500); await settle(page, { scroll: false });
      t.rec('cart-qty-plus', await totals());
      await t.shot('cart-qty-plus', { full: true });
      await page.locator('.cart-item input.qty').first().focus();
      await t.shot('cart-qty-focus');
      // type a quantity directly
      await page.locator('.cart-item input.qty').first().fill('3'); await page.locator('.cart-item input.qty').first().dispatchEvent('change');
      await page.waitForTimeout(4000); await settle(page, { scroll: false });
      t.rec('cart-qty-typed', await totals());
    }
  });

  await t.step('remove-undo', async () => {
    const removedName = await t.text('.cart-item__title');
    await page.locator('.cart-item .remove').first().click(); await page.waitForTimeout(3500); await settle(page, { scroll: false });
    t.rec('cart-removed', { removedName, notices: await t.notices(), toast: await t.text('.toast'), restore: await page.locator('.restore-item').count(), noticePos: await page.evaluate(() => { const n = document.querySelector('.woocommerce-message, .woocommerce-notices-wrapper .woocommerce-message'); if (!n) return null; const r = n.getBoundingClientRect(); return { y: Math.round(r.y + scrollY), parent: n.parentElement.className.slice(0, 60) }; }), ...(await totals()) });
    await t.shot('cart-removed', { full: true });
    const undo = page.locator('.restore-item').first();
    if (await undo.count()) { await undo.click(); await page.waitForLoadState('domcontentloaded'); await page.waitForTimeout(2500); await settle(page, { scroll: false }); t.rec('cart-undone', await totals()); await t.shot('cart-undone'); }
  });

  await t.step('coupons', async () => {
    const applyCoupon = async (code) => { const inp = page.locator('[data-nabta-coupon-code], #coupon_code').first(); await inp.fill(code); const b = page.locator('[data-nabta-coupon-apply], button[name="apply_coupon"]').first(); await b.click(); await page.waitForTimeout(4000); await settle(page, { scroll: false }); return { code, msg: await t.text('[data-nabta-coupon-msg]'), notices: await t.notices(), toast: await t.text('.toast'), ...(await totals()) }; };
    t.rec('coupon-OLDPROMO', await applyCoupon('OLDPROMO')); await t.shot('cart-coupon-oldpromo');
    t.rec('coupon-WELCOME100', await applyCoupon('WELCOME100')); await t.shot('cart-coupon-welcome100');
    t.rec('coupon-NABDA10', await applyCoupon('NABDA10')); await t.shot('cart-coupon-nabda10', { full: true });
    t.rec('coupon-NABDA10-again', await applyCoupon('NABDA10'));
    const rc = page.locator('.woocommerce-remove-coupon').first();
    t.rec('coupon-remove-link', { present: await rc.count(), text: await rc.textContent().catch(() => null) });
    if (await rc.count()) { await rc.click(); await page.waitForTimeout(3500); await settle(page, { scroll: false }); t.rec('coupon-removed', await totals()); }
    t.rec('coupon-empty', await applyCoupon(''));
  });

  await t.step('shipping', async () => {
    const calc = page.locator('.shipping-calculator-button').first();
    t.rec('ship-calc', { calcBtn: await calc.count(), calcText: await calc.textContent().catch(() => null), destText: await t.text('.ship-dest'), methodsNow: (await totals()).shipMethods });
    if (await calc.count()) { await calc.click(); await page.waitForTimeout(600); await t.shot('cart-shipping-calculator'); }
    const st = page.locator('#calc_shipping_state').first();
    const country = page.locator('#calc_shipping_country').first();
    t.rec('ship-calc-fields', { country: await country.count(), countryTag: await country.evaluate(e => e.tagName).catch(() => null), state: await st.count(), stateTag: await st.evaluate(e => e.tagName).catch(() => null), city: await page.locator('#calc_shipping_city').count(), postcode: await page.locator('#calc_shipping_postcode').count() });
    if (await st.count()) {
      const tag = await st.evaluate(e => e.tagName.toLowerCase());
      if (tag === 'select') { await st.selectOption('EGC'); } else { await st.fill('القاهرة'); }
      const upd = page.locator('button[name="calc_shipping"]').first();
      if (await upd.count()) { await upd.click(); await page.waitForLoadState('domcontentloaded'); }
      await page.waitForTimeout(3000); await settle(page, { scroll: false });
      t.rec('ship-calc-applied', await totals());
      await t.shot('cart-shipping-methods', { full: true });
    }
    const radios = page.locator('input.shipping_method');
    const n = await radios.count();
    for (let i = 1; i < n; i++) { await radios.nth(i).check({ force: true }); await page.waitForTimeout(3500); await settle(page, { scroll: false }); t.rec('ship-method-' + i, await totals()); await t.shot('cart-shipping-method-' + i); }
    t.rec('ship-card-geometry', await page.evaluate(() => Array.from(document.querySelectorAll('.ship-card')).map(c => { const r = c.getBoundingClientRect(); return { h: Math.round(r.height), selected: c.classList.contains('is-selected'), text: c.textContent.trim().replace(/\s+/g, ' ').slice(0, 60) }; })));
  });

  await t.step('empty', async () => {
    let guard = 0;
    while (await page.locator('.cart-item .remove').count() && guard++ < 6) { await page.locator('.cart-item .remove').first().click(); await page.waitForTimeout(3500); }
    await settle(page, { scroll: false });
    t.rec('cart-empty', { url: page.url(), empty: await t.text('.empty-state'), links: await page.locator('.empty-state a').evaluateAll(a => a.map(x => x.textContent.trim() + ' → ' + x.getAttribute('href').replace('http://store-demo.local', ''))), notices: await t.notices(), h1: await t.text('h1') });
    await t.shot('cart-empty', { full: true });
    await t.go('/checkout/', { scroll: false });
    t.rec('checkout-empty-cart', { url: page.url(), notices: await t.notices() });
    await t.shot('checkout-empty-cart', { full: true });
  });

  return t.steps;
}
