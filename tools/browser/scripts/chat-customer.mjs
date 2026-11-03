// Logged-in customer chat (run with --profile=customer-a): log in inside the profile (merges the guest session if one
// exists), open the widget (no guest prompt expected), send an order question, optionally confirm the order card.
import { makeTools } from './ix-lib.mjs';
import { attachRest, widgetState } from './chat-lib.mjs';

export default async function (ctx) {
  const { page, context } = ctx;
  const t = makeTools(ctx, 'review-r1/chat');
  const rest = [];
  attachRest(page, rest);
  const a = ctx.args || {};
  const who = a.who || 'customer-a';

  await t.step('login', async () => {
    const before = (await context.cookies()).filter(c => /woochat|wordpress_logged_in/i.test(c.name)).map(c => c.name);
    await t.go('/my-account/', { scroll: false });
    if (await page.locator('#username').count()) {
      await page.fill('#username', a.user || 'customer-a@example.test'); await page.fill('#password', a.pass || 'CHANGE-ME');
      await page.locator('#rememberme').check().catch(() => {});
      await Promise.all([page.waitForNavigation({ waitUntil: 'domcontentloaded', timeout: 60000 }).catch(() => {}), page.click('button[name="login"]')]);
      await ctx.settle(page, { scroll: false });
    }
    const after = (await context.cookies()).filter(c => /woochat|wordpress_logged_in/i.test(c.name)).map(c => c.name);
    t.rec('login', { url: page.url().replace('http://store-demo.local', ''), loggedIn: await page.locator('.woocommerce-MyAccount-navigation').count(), cookiesBefore: before, cookiesAfter: after });
  });

  await t.step('open', async () => {
    await t.go('/', { scroll: false });
    await page.waitForTimeout(2500);
    t.rec('closed', await widgetState(page));
    await page.locator('[data-woochat-toggle]').first().click();
    await page.waitForTimeout(3000);
    t.rec('open', { ...(await widgetState(page)), focus: await t.focusInfo() });
    await t.shot(who + '-open');
  });

  await t.step('send', async () => {
    if (!a.msg) return;
    const name = page.locator('#woochat-guest-name');
    if (await name.count() && await name.isVisible()) { t.rec('unexpected-guest-prompt', { visible: true }); await name.fill('سارة محمود'); await page.locator('#woochat-guest-email').fill('customer-a@example.test'); await page.locator('#woochat-guest-prompt-continue').click(); await page.waitForTimeout(2500); }
    await page.locator('.woochat-widget__input').first().fill(a.msg);
    await page.keyboard.press('Enter');
    await page.waitForTimeout(3500);
    t.rec('sent', await widgetState(page));
    await t.shot(who + '-sent');
  });

  await t.step('order-card', async () => {
    if (!a.confirmCard) return;
    let s = await widgetState(page);
    const t0 = Date.now();
    while (!s.orderCard && Date.now() - t0 < 15000) { await page.waitForTimeout(2000); s = await widgetState(page); }
    t.rec('order-card', s);
    await t.shot(who + '-order-card');
    const yes = page.locator('.woochat-widget__order-card-actions button').first();
    if (await yes.count()) { await yes.click(); await page.waitForTimeout(3500); t.rec('order-card-confirmed', await widgetState(page)); await t.shot(who + '-order-card-confirmed'); }
  });

  await t.step('history', async () => {
    if (!a.history) return;
    t.rec('history-view', { history: (await widgetState(page)).history, buttons: await page.locator('#woochat-widget-root button').evaluateAll(b => b.map(x => x.getAttribute('aria-label') || x.textContent.trim()).filter(Boolean).slice(0, 12)) });
  });

  await t.step('close', async () => { await page.locator('.woochat-widget__header-close').first().click().catch(() => {}); await page.waitForTimeout(500); });
  return { steps: t.steps, rest };
}
