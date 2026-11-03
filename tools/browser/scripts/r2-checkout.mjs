// Robust checkout flow with the theme's selectors: coupon block in the summary (WELCOME100 minimum-spend error on a small
// cart, OLDPROMO expired, NABDA10 ok), validation errors (bad phone, missing fields, terms), shipping radio cards, payment
// tile, duplicate-submit guard, place order → order-received. Optional login (args.login) for the logged-in mobile case.
import { makeTools } from './ix-lib.mjs';

export default async function (ctx) {
  const { page, settle } = ctx;
  const t = makeTools(ctx, 'review-r2/checkout');
  const a = ctx.args || {};
  const label = a.label || 'طلب تجريبي — تحقق الجولة الثانية (verification round 2)';
  const waitIdle = async () => { await page.waitForFunction(() => !document.querySelector('.blockUI.blockOverlay') && !document.querySelector('form.checkout.processing'), null, { timeout: 20000 }).catch(() => {}); await page.waitForTimeout(600); };
  const totals = async () => page.evaluate(() => { const g = s => { const e = document.querySelector(s); return e ? e.textContent.trim().replace(/\s+/g, ' ').slice(0, 90) : null; }; return { subtotal: g('.cart-subtotal'), shipping: g('.woocommerce-shipping-totals, .shipping'), discount: g('.cart-discount'), total: g('.order-total'), btn: g('#place_order'), shipMethods: Array.from(document.querySelectorAll('input[name^="shipping_method"]')).map(i => i.value + (i.checked ? ' *' : '')), payment: Array.from(document.querySelectorAll('input[name="payment_method"]')).map(i => i.value + (i.checked ? ' *' : '')), couponMsg: g('[data-nabta-coupon-msg]') }; });
  const errors = async () => page.evaluate(() => Array.from(document.querySelectorAll('.woocommerce-error li, .woocommerce-NoticeGroup-checkout .woocommerce-error li, .checkout-inline-error-message')).map(n => n.textContent.trim().replace(/\s+/g, ' ').slice(0, 160)).filter((v, i, arr) => arr.indexOf(v) === i));

  if (a.login) { await t.login(a.login.user, a.login.pass); t.rec('login', { url: page.url().replace('http://store-demo.local', '') }); }

  await t.step('cart', async () => {
    for (const it of (a.cart || [{ id: 22, qty: 2 }])) { await t.go('/?add-to-cart=' + it.id + '&quantity=' + (it.qty || 1), { scroll: false }); }
    await t.go('/checkout/', { scroll: false });
    await waitIdle();
    t.rec('checkout-initial', { phoneLabel: await t.text('label[for="billing_phone"]'), privacy: await t.text('.woocommerce-privacy-policy-text'), ...(await totals()), loginPeek: await t.text('.checkout-login__summary, [data-nabta-login] summary'), fields: await page.locator('#customer_details .form-row').evaluateAll(a => a.map(x => x.id + (x.classList.contains('validate-required') ? '*' : ''))), stateTag: await page.locator('#billing_state').evaluate(e => e.tagName).catch(() => null), createAccount: await page.locator('#createaccount').count(), passwordField: await page.locator('#account_password').count() });
    await t.shot('c1-initial', { full: true });
  });

  await t.step('coupons', async () => {
    const applyCoupon = async (code) => { const inp = page.locator('[data-nabta-coupon-code]').first(); await inp.fill(code); await page.locator('[data-nabta-coupon-apply]').first().click(); await page.waitForTimeout(3500); await waitIdle(); return { code, ...(await totals()), notices: await errors() }; };
    t.rec('coupon-WELCOME100', await applyCoupon('WELCOME100')); await t.shot('c2-coupon-welcome100');
    t.rec('coupon-OLDPROMO', await applyCoupon('OLDPROMO')); await t.shot('c2-coupon-oldpromo');
    t.rec('coupon-NABDA10', await applyCoupon('NABDA10')); await t.shot('c2-coupon-nabda10');
  });

  await t.step('validation-empty', async () => {
    await page.locator('#place_order').click(); await page.waitForTimeout(3000); await waitIdle();
    t.rec('validation-empty', { errors: await errors(), invalidRows: await page.locator('.form-row.woocommerce-invalid').evaluateAll(a => a.map(x => x.id)), scrollY: await page.evaluate(() => Math.round(scrollY)), focus: await t.focusInfo(), btnState: await page.locator('#place_order').evaluate(b => ({ disabled: b.disabled, cls: b.className })) });
    await t.shot('c3-validation-empty');
    await t.shot('c3-validation-empty-full', { full: true });
  });

  await t.step('fill', async () => {
    const f = async (sel, val) => { const l = page.locator(sel).first(); if (await l.count()) { await l.fill(val); } };
    if (!a.login) {
      await f('#billing_first_name', 'عميل'); await f('#billing_last_name', 'تجريبي'); await f('#billing_email', a.email || 'checkout-r1@example.test');
    }
    await f('#billing_phone', '123');
    const state = page.locator('#billing_state').first();
    if ((await state.evaluate(e => e.tagName.toLowerCase())) === 'select') { await state.selectOption(a.governorate || 'EGC'); } else { await state.fill('القاهرة'); }
    await page.waitForTimeout(2500); await waitIdle();
    await f('#billing_city', 'مدينة نصر'); await f('#billing_address_1', 'شارع الاختبار 5، الدور 2');
    await page.locator('#place_order').click(); await page.waitForTimeout(3000); await waitIdle();
    t.rec('validation-bad-phone', { errors: await errors(), invalidRows: await page.locator('.form-row.woocommerce-invalid').evaluateAll(a => a.map(x => x.id)), phoneValue: await page.locator('#billing_phone').inputValue() });
    await t.shot('c4-validation-bad-phone', { full: true });
    await f('#billing_phone', '01012345678');
    await f('#order_comments', label);
    await page.waitForTimeout(1000); await waitIdle();
  });

  await t.step('shipping-payment', async () => {
    const radios = page.locator('input[name^="shipping_method"]');
    t.rec('shipping-cards', { n: await radios.count(), cards: await page.locator('.ship-card, .nabta-shipping-methods label').evaluateAll(a => a.map(x => x.textContent.trim().replace(/\s+/g, ' ').slice(0, 60) + (x.classList.contains('is-selected') ? ' [selected]' : ''))), ...(await totals()) });
    if (await radios.count() > 2) { await radios.nth(2).check({ force: true }); await page.waitForTimeout(3000); await waitIdle(); t.rec('shipping-pickup', await totals()); await t.shot('c5-shipping-pickup'); await radios.nth(0).check({ force: true }); await page.waitForTimeout(3000); await waitIdle(); t.rec('shipping-flat', await totals()); }
    t.rec('payment-tiles', { tiles: await page.locator('.pay-tile, .wc_payment_method').evaluateAll(a => a.map(x => x.textContent.trim().replace(/\s+/g, ' ').slice(0, 100))), checked: await page.locator('#payment_method_cod').isChecked().catch(() => null) });
    const terms = page.locator('#terms').first();
    t.rec('terms', { present: await terms.count(), visible: await terms.isVisible().catch(() => null), checked: await terms.isChecked().catch(() => null) });
    await terms.check({ force: true }).catch(() => {});
    t.rec('terms-after-check', { checked: await terms.isChecked().catch(() => null) });
    await t.shot('c6-filled', { full: true });
  });

  await t.step('place-order', async () => {
    const place = page.locator('#place_order').first();
    const before = await place.evaluate(b => ({ disabled: b.disabled, cls: b.className, text: b.textContent.trim() }));
    await place.click();
    await page.waitForTimeout(150);
    const during = await place.evaluate(b => ({ disabled: b.disabled, cls: b.className, text: b.textContent.trim(), processing: !!document.querySelector('form.checkout.processing') })).catch(() => null);
    await place.click({ force: true, timeout: 2000 }).catch(() => {});
    await t.shot('c7-submitting');
    await page.waitForURL(/order-received/, { timeout: 60000 }).catch(() => {});
    await page.waitForLoadState('domcontentloaded'); await settle(page, { scroll: false });
    const received = await page.evaluate(() => ({ url: location.href, text: (document.querySelector('.woocommerce-order') || document.body).innerText.replace(/\s+/g, ' ').slice(0, 700), orderNumber: (document.querySelector('.woocommerce-order-overview__order strong, .thankyou__number, [data-order-number]') || {}).textContent, steps: Array.from(document.querySelectorAll('.steps li, .steps__item')).map(s => s.textContent.trim().replace(/\s+/g, ' ') + (s.classList.contains('is-done') ? ' [done]' : '') + (s.classList.contains('is-current') ? ' [current]' : '')), buttons: Array.from(document.querySelectorAll('.woocommerce-order a.button, .thankyou a.button')).map(b => b.textContent.trim() + ' → ' + b.getAttribute('href').replace('http://store-demo.local', '')), errors: Array.from(document.querySelectorAll('.woocommerce-error li')).map(n => n.textContent.trim().slice(0, 160)) }));
    t.rec('place-order', { before, during, received, overflow: await page.evaluate(() => { const de = document.documentElement; const wide = Array.from(document.querySelectorAll('body *')).filter(e => e.getBoundingClientRect().right > de.clientWidth + 1 && getComputedStyle(e).position !== 'fixed').slice(0, 5).map(e => e.tagName + '.' + (e.className || '').toString().slice(0, 40) + ' right=' + Math.round(e.getBoundingClientRect().right)); return { scrollW: de.scrollWidth, clientW: de.clientWidth, overflowX: de.scrollWidth > de.clientWidth + 1, wide }; }), note: await page.evaluate(() => { const tf = document.querySelector('.woocommerce-table--order-details tfoot'); return tf ? tf.textContent.trim().replace(/\s+/g, ' ').slice(0, 300) : null; }) });
    await t.shot('c8-order-received', { full: true });
    await t.shot('c8-order-received-top');
  });

  return t.steps;
}
