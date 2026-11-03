// End-to-end commerce test: add products, apply coupons (valid / expired / minimum spend), choose shipping,
// place a cash-on-delivery order as a guest (or logged in with --profile + args.login), capture every step.
// Usage (from tools/browser):
//   node run.mjs scripts/checkout-flow.mjs '{"round":"r1","cart":[{"id":22,"qty":2},{"id":25,"qty":1}],"coupons":["OLDPROMO","WELCOME100","NABDA10"],"governorate":"EGC","shipping":"flat_rate","label":"طلب تجريبي T-CHK-01"}'
// Never run against a real store: it creates a labelled test order.
import fs from 'node:fs';
import path from 'node:path';

export default async function ({ page, settle, pageMetrics, BASE, outPath, args, log }) {
  const round = args.round || 'r1';
  const dir = outPath('review-' + round + '/checkout');
  fs.mkdirSync(dir, { recursive: true });
  const steps = [];
  const mode = (page.viewportSize() && page.viewportSize().width < 500) ? 'mobile' : 'desktop';
  const shot = async (name) => { const f = path.join(dir, `${name}-${mode}.png`); await page.screenshot({ path: f, fullPage: true }); steps.push({ name, file: f, url: page.url() }); };
  const go = async (u) => { await page.goto(u, { waitUntil: 'domcontentloaded', timeout: 60000 }); await settle(page, { scroll: false }); };
  const notices = async () => page.evaluate(() => Array.from(document.querySelectorAll('.woocommerce-error li, .woocommerce-message, .woocommerce-info, .notice-box')).map(n => n.textContent.trim().replace(/\s+/g, ' ')).slice(0, 8));

  if (args.login) {
    await go(BASE + '/my-account/');
    await page.fill('#username', args.login.user);
    await page.fill('#password', args.login.pass);
    await Promise.all([page.waitForNavigation({ waitUntil: 'domcontentloaded' }).catch(() => {}), page.click('button[name="login"]')]);
  }

  // 1. Add items (product/variation ids).
  for (const it of (args.cart || [{ id: 22, qty: 1 }])) {
    await go(BASE + '/?add-to-cart=' + it.id + '&quantity=' + (it.qty || 1));
  }
  await go(BASE + '/cart/');
  await shot('01-cart');
  const cartNotices = await notices();

  // 2. Coupons: each applied in turn, outcome recorded.
  const couponResults = [];
  for (const code of (args.coupons || [])) {
    try {
      const input = page.locator('#coupon_code, input[name="coupon_code"]').first();
      await input.fill(code);
      const btn = page.locator('button[name="apply_coupon"], input[name="apply_coupon"]').first();
      await Promise.all([page.waitForResponse(r => r.url().includes('wc-ajax') || r.url().includes('/cart/'), { timeout: 15000 }).catch(() => {}), btn.click()]);
      await page.waitForTimeout(1500);
      await settle(page, { scroll: false });
      couponResults.push({ code, notices: await notices() });
      await shot('02-coupon-' + code);
      // remove the coupon so the next one is tested in isolation
      const rm = page.locator('.woocommerce-remove-coupon').first();
      if (await rm.count()) { await rm.click(); await page.waitForTimeout(1500); }
    } catch (e) { couponResults.push({ code, error: String(e.message || e) }); }
  }
  // Leave the last valid coupon applied if requested.
  if (args.keepCoupon) {
    await page.locator('#coupon_code, input[name="coupon_code"]').first().fill(args.keepCoupon);
    await page.locator('button[name="apply_coupon"], input[name="apply_coupon"]').first().click();
    await page.waitForTimeout(1500);
  }

  // 3. Checkout form.
  await go(BASE + '/checkout/');
  await shot('03-checkout-empty');
  const f = async (sel, val) => { const l = page.locator(sel).first(); if (await l.count()) { await l.fill(val); } };
  await f('#billing_first_name', 'اختبار');
  await f('#billing_last_name', 'تجريبي');
  await f('#billing_phone', '01012345678');
  await f('#billing_email', 'checkout-test@example.test');
  await f('#billing_address_1', 'شارع الاختبار 5، الدور 2');
  await f('#billing_city', 'مدينة نصر');
  const state = page.locator('#billing_state').first();
  if (await state.count()) {
    const tag = await state.evaluate(el => el.tagName.toLowerCase());
    if (tag === 'select') { await state.selectOption(args.governorate || 'EGC'); } else { await state.fill(args.governorate || 'القاهرة'); }
  }
  await page.waitForTimeout(2500); // update_checkout
  await settle(page, { scroll: false });
  // 4. Shipping method.
  if (args.shipping) {
    const radio = page.locator(`input[name^="shipping_method"][value^="${args.shipping}"]`).first();
    if (await radio.count()) { await radio.check({ force: true }); await page.waitForTimeout(2500); }
  }
  // 5. Validation failure first: submit with a bad phone to prove inline errors.
  if (args.testValidation !== false) {
    await f('#billing_phone', '123');
    await page.locator('#place_order').first().click();
    await page.waitForTimeout(2500);
    await shot('04-checkout-validation');
    steps.push({ name: 'validation-notices', notices: await notices() });
    await f('#billing_phone', '01012345678');
  }
  await f('#order_comments', args.label || 'طلب تجريبي من اختبار إتمام الطلب');
  const terms = page.locator('#terms').first();
  if (await terms.count()) { await terms.check({ force: true }); }
  const cod = page.locator('#payment_method_cod').first();
  if (await cod.count()) { await cod.check({ force: true }); }
  await page.waitForTimeout(1500);
  await shot('05-checkout-filled');
  const totalsBefore = await page.evaluate(() => Array.from(document.querySelectorAll('.order-total, .cart-subtotal, .woocommerce-shipping-totals, .cart-discount')).map(r => r.textContent.trim().replace(/\s+/g, ' ')));

  // 6. Place the order (double click to prove the duplicate-submit guard).
  const place = page.locator('#place_order').first();
  await place.click();
  await place.click({ force: true }).catch(() => {});
  await page.waitForURL(/order-received|order-pay|checkout/, { timeout: 60000 }).catch(() => {});
  await page.waitForLoadState('domcontentloaded');
  await settle(page, { scroll: false });
  await shot('06-order-received');
  const received = await page.evaluate(() => ({
    url: location.href,
    orderNumber: (document.querySelector('.woocommerce-order-overview__order strong, .order-number, [data-order-number]') || {}).textContent || '',
    text: (document.querySelector('.woocommerce-order, .order-received') || document.body).innerText.slice(0, 600),
  }));
  return { round, mode, cartNotices, couponResults, totalsBefore, received, steps };
}
