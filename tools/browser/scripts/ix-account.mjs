// Account flows (desktop, fresh context): wrong password, login, orders list/view, address edit with an invalid phone,
// account details, logout, registration (invalid phone then valid), lost password request.
import { makeTools } from './ix-lib.mjs';

export default async function (ctx) {
  const { page, settle } = ctx;
  const t = makeTools(ctx, 'review-r1/interactive');
  const email = (ctx.args && ctx.args.newEmail) || 'verify-r1@example.test';

  await t.step('wrong-password', async () => {
    await t.go('/my-account/', { scroll: false });
    await page.fill('#username', 'customer-a@example.test'); await page.fill('#password', 'wrong-password');
    await Promise.all([page.waitForNavigation({ waitUntil: 'domcontentloaded', timeout: 60000 }).catch(() => {}), page.click('button[name="login"]')]);
    await settle(page, { scroll: false });
    t.rec('login-wrong', { url: page.url(), notices: await t.notices(), noticePos: await page.evaluate(() => { const n = document.querySelector('.woocommerce-error'); if (!n) return null; const r = n.getBoundingClientRect(); return { y: Math.round(r.y + scrollY), insideCard: !!n.closest('.auth, .auth-card, .auth__card') }; }) });
    await t.shot('login-wrong-password', { full: true });
    await page.focus('#password'); await t.shot('login-focus-password');
    t.rec('password-eye', { eye: await page.locator('.password-input .show-password-input, [data-nabta-eye], .show-password-input').count() });
  });

  await t.step('login', async () => {
    await page.fill('#username', 'customer-a@example.test'); await page.fill('#password', 'CHANGE-ME');
    await Promise.all([page.waitForNavigation({ waitUntil: 'domcontentloaded', timeout: 60000 }).catch(() => {}), page.click('button[name="login"]')]);
    await settle(page, { scroll: false });
    t.rec('login-ok', { url: page.url(), greeting: await t.text('.woocommerce-MyAccount-content p, .account-dashboard__greeting, .dashboard__greeting'), nav: await page.locator('.woocommerce-MyAccount-navigation a').evaluateAll(a => a.map(x => x.textContent.trim().replace(/\s+/g, ' '))), quickLinks: await page.locator('.woocommerce-MyAccount-content a').count(), headerUser: await t.text('.site-action--account, .site-actions a[href*="my-account"]') });
    await t.shot('account-dashboard', { full: true });
  });

  await t.step('orders', async () => {
    await t.go('/my-account/orders/', { scroll: false });
    t.rec('orders-list', { rows: await page.locator('.woocommerce-orders-table tbody tr, .order-card, .orders-list__item').count(), headings: await page.locator('.woocommerce-orders-table th').evaluateAll(a => a.map(x => x.textContent.trim())), firstRow: await t.text('.woocommerce-orders-table tbody tr, .order-card') });
    await t.shot('account-orders', { full: true });
    const view = page.locator('.woocommerce-orders-table a.view, .woocommerce-orders-table__cell-order-number a, .order-card a').first();
    if (await view.count()) { await view.click(); await page.waitForLoadState('domcontentloaded'); await settle(page, { scroll: false }); t.rec('order-view', { url: page.url().replace('http://store-demo.local', ''), h1: await t.text('h1, .woocommerce-MyAccount-content h2'), text: (await t.text('.woocommerce-MyAccount-content')).slice(0, 300), tables: await page.locator('.woocommerce-MyAccount-content table').count(), status: await t.text('.order-status, mark.order-status') }); await t.shot('account-order-view', { full: true }); }
  });

  await t.step('addresses', async () => {
    await t.go('/my-account/edit-address/', { scroll: false });
    t.rec('addresses', { cards: await page.locator('.woocommerce-Address, .address-card').count(), editLinks: await page.locator('.woocommerce-Address a.edit, .address-card a').evaluateAll(a => a.map(x => x.textContent.trim() + ' → ' + x.getAttribute('href').replace('http://store-demo.local', ''))), text: (await t.text('.woocommerce-MyAccount-content')).slice(0, 300) });
    await t.shot('account-addresses', { full: true });
    await t.go('/my-account/edit-address/billing/', { scroll: false });
    t.rec('edit-billing-fields', { fields: await page.locator('.woocommerce-address-fields .form-row').evaluateAll(a => a.map(x => x.id + (x.classList.contains('validate-required') ? '*' : ''))), stateTag: await page.locator('#billing_state').evaluate(e => e.tagName).catch(() => null), phoneValue: await page.locator('#billing_phone').inputValue().catch(() => null) });
    await t.shot('account-edit-billing', { full: true });
    await page.fill('#billing_phone', '123');
    await Promise.all([page.waitForNavigation({ waitUntil: 'domcontentloaded', timeout: 60000 }).catch(() => {}), page.click('button[name="save_address"]')]);
    await settle(page, { scroll: false });
    t.rec('edit-billing-invalid-phone', { url: page.url().replace('http://store-demo.local', ''), notices: await t.notices(), phoneNow: await page.locator('#billing_phone').inputValue().catch(() => null), invalidRows: await page.locator('.form-row.woocommerce-invalid').evaluateAll(a => a.map(x => x.id)) });
    await t.shot('account-edit-billing-invalid', { full: true });
  });

  await t.step('details', async () => {
    await t.go('/my-account/edit-account/', { scroll: false });
    t.rec('details', { fields: await page.locator('.woocommerce-EditAccountForm .form-row').evaluateAll(a => a.map(x => x.id || x.className.split(' ')[0])), values: await page.evaluate(() => ({ first: (document.getElementById('account_first_name') || {}).value, last: (document.getElementById('account_last_name') || {}).value, display: (document.getElementById('account_display_name') || {}).value, email: (document.getElementById('account_email') || {}).value, phone: (document.querySelector('#account_phone, #nabta_phone, #billing_phone') || {}).value })), passwordEyes: await page.locator('.show-password-input').count() });
    await t.shot('account-details', { full: true });
    // save with an invalid phone if the field exists, else submit unchanged (no data change)
    const ph = page.locator('#account_phone, #nabta_phone').first();
    if (await ph.count()) { await ph.fill('123'); await Promise.all([page.waitForNavigation({ waitUntil: 'domcontentloaded', timeout: 60000 }).catch(() => {}), page.click('button[name="save_account_details"]')]); await settle(page, { scroll: false }); t.rec('details-invalid-phone', { notices: await t.notices() }); await t.shot('account-details-invalid', { full: true }); }
    await t.go('/my-account/payment-methods/', { scroll: false });
    t.rec('payment-methods', { url: page.url().replace('http://store-demo.local', ''), text: (await t.text('.woocommerce-MyAccount-content') || '').slice(0, 200), navHasPayment: await page.locator('.woocommerce-MyAccount-navigation a[href*="payment-methods"]').count() });
    await t.go('/wishlist/', { scroll: false });
    t.rec('wishlist-logged-in', { items: await page.locator('.wishlist-grid .product-card, .wishlist_item').count(), empty: await t.text('.empty-state') });
  });

  await t.step('logout', async () => {
    const lo = page.locator('.woocommerce-MyAccount-navigation a[href*="customer-logout"]').first();
    await t.go('/my-account/', { scroll: false });
    await lo.click(); await page.waitForLoadState('domcontentloaded'); await settle(page, { scroll: false });
    t.rec('logout', { url: page.url().replace('http://store-demo.local', ''), text: (await t.text('.woocommerce-MyAccount-content, main') || '').slice(0, 200), confirmLink: await page.locator('a[href*="customer-logout"]').count() });
    await t.shot('account-logout-confirm', { full: true });
    const confirm = page.locator('.woocommerce-MyAccount-content a[href*="customer-logout"], main a[href*="_wpnonce"]').first();
    if (await confirm.count()) { await confirm.click(); await page.waitForLoadState('domcontentloaded'); await settle(page, { scroll: false }); }
    t.rec('logged-out', { url: page.url().replace('http://store-demo.local', ''), loginForm: await page.locator('#username').count() });
  });

  await t.step('register', async () => {
    await t.go('/my-account/', { scroll: false });
    const tab = page.locator('[data-auth-tab="register"]').first();
    t.rec('auth-tabs', { tabs: await page.locator('.auth__tab').evaluateAll(a => a.map(x => x.textContent.trim() + ':' + x.getAttribute('aria-selected'))), brandPanel: await page.locator('.auth__brand, .auth__panel, .auth-brand').count(), steps: await page.locator('.auth__steps li, .auth__step').evaluateAll(a => a.map(x => x.textContent.trim().replace(/\s+/g, ' ').slice(0, 40))) });
    await tab.click(); await page.waitForLoadState('domcontentloaded').catch(() => {}); await page.waitForTimeout(500);
    t.rec('register-tab', { url: page.url().replace('http://store-demo.local', ''), visible: await page.locator('#reg_email').isVisible().catch(() => null) });
    await page.fill('#nabta_first_name', 'تحقق'); await page.fill('#nabta_last_name', 'الجولة الأولى'); await page.fill('#nabta_phone', '123'); await page.fill('#reg_email', email); await page.fill('#reg_password', 'Verify-R1-2026!');
    await page.waitForTimeout(800);
    t.rec('register-strength', { meter: await t.text('.woocommerce-password-strength'), hint: await t.text('.woocommerce-password-hint') });
    await t.shot('register-filled-invalid-phone', { full: true });
    await Promise.all([page.waitForNavigation({ waitUntil: 'domcontentloaded', timeout: 60000 }).catch(() => {}), page.click('button[name="register"]')]);
    await settle(page, { scroll: false });
    t.rec('register-invalid-phone', { url: page.url().replace('http://store-demo.local', ''), notices: await t.notices(), keptEmail: await page.locator('#reg_email').inputValue().catch(() => null), keptFirst: await page.locator('#nabta_first_name').inputValue().catch(() => null), registerVisible: await page.locator('#reg_email').isVisible().catch(() => null) });
    await t.shot('register-invalid-phone', { full: true });
    if (await page.locator('#reg_email').count()) {
      if (!(await page.locator('#reg_email').isVisible())) { await page.locator('[data-auth-tab="register"]').first().click().catch(() => {}); await page.waitForTimeout(400); }
      if (!(await page.locator('#nabta_first_name').inputValue())) { await page.fill('#nabta_first_name', 'تحقق'); await page.fill('#nabta_last_name', 'الجولة الأولى'); }
      await page.fill('#nabta_phone', '01098765432'); if (!(await page.locator('#reg_email').inputValue())) await page.fill('#reg_email', email); await page.fill('#reg_password', 'Verify-R1-2026!');
      await Promise.all([page.waitForNavigation({ waitUntil: 'domcontentloaded', timeout: 60000 }).catch(() => {}), page.click('button[name="register"]')]);
      await settle(page, { scroll: false });
      t.rec('register-valid', { url: page.url().replace('http://store-demo.local', ''), notices: await t.notices(), loggedIn: await page.locator('.woocommerce-MyAccount-navigation').count(), greeting: await t.text('.woocommerce-MyAccount-content p') });
      await t.shot('register-success', { full: true });
      await t.go('/my-account/customer-logout/', { scroll: false }).catch(() => {});
      const c2 = page.locator('main a[href*="_wpnonce"]').first(); if (await c2.count()) { await c2.click(); await page.waitForLoadState('domcontentloaded'); }
    }
  });

  await t.step('lost-password', async () => {
    await t.go('/my-account/lost-password/', { scroll: false });
    t.rec('lost-password-page', { h: await t.text('h1, h2'), text: (await t.text('form.lost_reset_password') || '').slice(0, 200), backLink: await page.locator('a[href*="my-account"]').count() });
    await t.shot('lost-password', { full: true });
    await page.fill('#user_login', 'customer-a@example.test');
    await Promise.all([page.waitForNavigation({ waitUntil: 'domcontentloaded', timeout: 60000 }).catch(() => {}), page.click('form.lost_reset_password button[type="submit"]')]);
    await settle(page, { scroll: false });
    t.rec('lost-password-sent', { url: page.url().replace('http://store-demo.local', ''), notices: await t.notices(), text: (await t.text('main') || '').slice(0, 300) });
    await t.shot('lost-password-sent', { full: true });
  });

  return t.steps;
}
