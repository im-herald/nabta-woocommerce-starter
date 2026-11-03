// WooChat guest scenario (run with --profile=guest-a): closed state, open, guest prompt, two messages, reload persistence.
import { makeTools } from './ix-lib.mjs';
import { attachRest, widgetState } from './chat-lib.mjs';

export default async function (ctx) {
  const { page, context } = ctx;
  const t = makeTools(ctx, 'review-r1/chat');
  const rest = [];
  attachRest(page, rest);
  const who = (ctx.args && ctx.args.who) || 'guest-a';

  await t.step('closed', async () => {
    await t.go('/', { scroll: false });
    await page.waitForTimeout(3000);
    t.rec('closed', await widgetState(page));
    await t.shot(who + '-closed');
  });

  await t.step('open', async () => {
    await page.locator('[data-woochat-toggle]').first().click();
    await page.waitForTimeout(2000);
    const s = await widgetState(page);
    t.rec('open', { ...s, focus: await t.focusInfo() });
    await t.shot(who + '-open');
    if (s.error) { await page.locator('.woochat-widget__error-retry').first().click().catch(() => {}); await page.waitForTimeout(2500); t.rec('after-retry', await widgetState(page)); await t.shot(who + '-after-retry'); }
  });

  await t.step('guest-prompt', async () => {
    const name = page.locator('#woochat-guest-name');
    if (await name.count() && await name.isVisible()) {
      await name.fill(ctx.args && ctx.args.name || 'زائر اختبار أ');
      await page.locator('#woochat-guest-email').fill(ctx.args && ctx.args.email || 'guest-a@example.test');
      await t.shot(who + '-guest-prompt-filled');
      await page.locator('#woochat-guest-prompt-continue').click();
      await page.waitForTimeout(2500);
      t.rec('after-prompt', await widgetState(page));
      await t.shot(who + '-after-prompt');
    } else { t.rec('guest-prompt', { visible: false }); }
  });

  await t.step('send', async () => {
    const input = page.locator('.woochat-widget__input').first();
    await input.fill((ctx.args && ctx.args.msg1) || 'مرحباً، هل الهاتف نَبْضة برو متوفر باللون الأسود؟ (رسالة اختبار)');
    await page.keyboard.press('Enter');
    await page.waitForTimeout(3500);
    t.rec('sent-1', await widgetState(page));
    await t.shot(who + '-sent-1');
    await input.fill((ctx.args && ctx.args.msg2) || 'وهل التوصيل متاح للإسكندرية؟');
    await page.locator('.woochat-widget__send-btn').first().click();
    await page.waitForTimeout(3500);
    t.rec('sent-2', await widgetState(page));
    await t.shot(who + '-sent-2');
    await page.locator('.woochat-widget__header-close').first().click().catch(() => {});
    await page.waitForTimeout(500);
    t.rec('closed-again', { panel: (await widgetState(page)).panel, focus: await t.focusInfo() });
  });

  await t.step('reload-persistence', async () => {
    for (const u of ['/shop/', '/cart/', '/']) { await t.go(u, { scroll: false }); await page.waitForTimeout(1500); }
    const cookies = (await context.cookies()).filter(c => /woochat/i.test(c.name)).map(c => ({ name: c.name, httpOnly: c.httpOnly, sameSite: c.sameSite, secure: c.secure, expires: c.expires }));
    t.rec('after-reloads-closed', { ...(await widgetState(page)), cookies });
    await page.locator('[data-woochat-toggle]').first().click();
    await page.waitForTimeout(3000);
    t.rec('after-reloads-open', await widgetState(page));
    await t.shot(who + '-after-reload');
    await page.locator('.woochat-widget__header-close').first().click().catch(() => {});
  });

  return { steps: t.steps, rest };
}
