// Round 2 account checks (desktop, fresh): M5 registration error visible (phone 123) + valid registration, m5 nav bullets,
// M8 name field widths at 1440, logged-in dashboard screenshot.
import { makeTools } from './ix-lib.mjs';

export default async function (ctx) {
  const { page, settle } = ctx;
  const t = makeTools(ctx, 'review-r2/interactive');
  const email = (ctx.args && ctx.args.newEmail) || 'verify-r2@example.test';

  await t.step('M5-register-invalid', async () => {
    await t.go('/my-account/', { scroll: false });
    await page.locator('[data-auth-tab="register"]').first().click(); await page.waitForTimeout(500);
    t.rec('register-tab', { visible: await page.locator('#reg_email').isVisible(), novalidate: await page.locator('#auth-register form').getAttribute('novalidate').catch(() => null), formCount: await page.locator('#auth-register form').count() });
    await page.fill('#nabta_first_name', 'تحقق'); await page.fill('#nabta_last_name', 'الجولة الثانية'); await page.fill('#nabta_phone', '123'); await page.fill('#reg_email', email); await page.fill('#reg_password', 'Verify-R2-2026!');
    await page.waitForTimeout(600);
    const posted = page.waitForRequest(r => r.method() === 'POST' && r.url().includes('/my-account/'), { timeout: 5000 }).then(() => true).catch(() => false);
    await page.click('button[name="register"]');
    await page.waitForTimeout(1500);
    const sent = await posted;
    await settle(page, { scroll: false });
    t.rec('M5-after-submit', { postSent: sent, url: page.url().replace('http://store-demo.local', ''), notices: await t.notices(), panelNotice: await t.text('[data-auth-notices] .woocommerce-error, #auth-register .woocommerce-error'), noticeInRegisterPanel: await page.locator('#auth-register .woocommerce-error').count(), noticeVisible: await page.locator('#auth-register .woocommerce-error').first().isVisible().catch(() => false), role: await page.locator('#auth-register .woocommerce-error').first().getAttribute('role').catch(() => null), phoneInvalid: await page.locator('#nabta_phone').getAttribute('aria-invalid'), phoneDescribedBy: await page.locator('#nabta_phone').getAttribute('aria-describedby'), phoneRowCls: await page.locator('#nabta_phone').evaluate(i => i.closest('.form-row').className), fieldError: await t.text('#nabta_phone_field .field-error, .field-error'), registerTabSelected: await page.locator('[data-auth-tab="register"]').first().getAttribute('aria-selected'), registerVisible: await page.locator('#reg_email').isVisible(), keptEmail: await page.locator('#reg_email').inputValue(), keptFirst: await page.locator('#nabta_first_name').inputValue(), focus: await t.focusInfo() });
    await t.shot('M5-register-invalid-phone', { full: true });
    await page.evaluate(() => { const n = document.querySelector('#auth-register .woocommerce-error'); n && n.scrollIntoView({ block: 'center' }); }); await page.waitForTimeout(300);
    await t.shot('M5-register-invalid-phone-notice');
  });

  await t.step('M5-register-valid', async () => {
    if (!(await page.locator('#reg_email').isVisible())) { await page.locator('[data-auth-tab="register"]').first().click(); await page.waitForTimeout(400); }
    if (!(await page.locator('#nabta_first_name').inputValue())) { await page.fill('#nabta_first_name', 'تحقق'); await page.fill('#nabta_last_name', 'الجولة الثانية'); }
    await page.fill('#nabta_phone', '01098765433'); if (!(await page.locator('#reg_email').inputValue())) await page.fill('#reg_email', email); await page.fill('#reg_password', 'Verify-R2-2026!');
    await Promise.all([page.waitForNavigation({ waitUntil: 'domcontentloaded', timeout: 60000 }).catch(() => {}), page.click('button[name="register"]')]);
    await settle(page, { scroll: false });
    t.rec('M5-register-valid', { url: page.url().replace('http://store-demo.local', ''), notices: await t.notices(), loggedIn: await page.locator('.woocommerce-MyAccount-navigation').count(), greeting: await t.text('.woocommerce-MyAccount-content p, .dash__hello') });
    await t.shot('M5-register-success', { full: true });
    await t.go('/my-account/customer-logout/', { scroll: false }).catch(() => {});
    const c2 = page.locator('main a[href*="_wpnonce"]').first(); if (await c2.count()) { await c2.click(); await page.waitForLoadState('domcontentloaded'); }
  });

  await t.step('m5-account-nav', async () => {
    await t.login('customer-a@example.test', 'CHANGE-ME');
    t.rec('m5-nav-list', await page.evaluate(() => { const ul = document.querySelector('.account__nav ul, .woocommerce-MyAccount-navigation ul'); const li = ul && ul.querySelector('li'); return { ulListStyle: ul ? getComputedStyle(ul).listStyleType : null, liListStyle: li ? getComputedStyle(li).listStyleType : null, ulMargin: ul ? getComputedStyle(ul).marginInlineStart : null, markers: li ? getComputedStyle(li, '::marker').content : null }; }));
    await t.shot('m5-account-dashboard', { full: true });
    await t.go('/my-account/orders/', { scroll: false }); await t.shot('account-orders', { full: true });
    await t.go('/my-account/view-order/90/', { scroll: false }); await t.shot('account-order-view', { full: true });
    await t.go('/my-account/customer-logout/', { scroll: false }).catch(() => {});
    const c3 = page.locator('main a[href*="_wpnonce"]').first(); if (await c3.count()) { await c3.click(); await page.waitForLoadState('domcontentloaded'); }
    t.rec('logged-out', { loginForm: await page.locator('#username').count() });
  });

  return t.steps;
}
