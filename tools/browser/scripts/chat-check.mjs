// WooChat follow-up for an existing profile: unread badge while closed, open → reply visible, read receipt, badge cleared;
// optional close-confirmation + rating; optional message send; optional isolation fetch of another session.
import { makeTools } from './ix-lib.mjs';
import { attachRest, widgetState } from './chat-lib.mjs';

export default async function (ctx) {
  const { page, context } = ctx;
  const t = makeTools(ctx, 'review-r1/chat');
  const rest = [];
  attachRest(page, rest);
  const a = ctx.args || {};
  const who = a.who || 'guest-a';

  await t.step('badge', async () => {
    await t.go(a.url || '/', { scroll: false });
    let s = null;
    const t0 = Date.now();
    while (Date.now() - t0 < (a.badgeWait || 26000)) { s = await widgetState(page); if (s.bubble && s.bubble.badge) break; await page.waitForTimeout(2000); }
    t.rec('closed-badge', { waitedMs: Date.now() - t0, ...s });
    await t.shot(who + '-badge');
  });

  await t.step('open', async () => {
    await page.locator('[data-woochat-toggle]').first().click();
    await page.waitForTimeout(3500);
    t.rec('open', { ...(await widgetState(page)), focus: await t.focusInfo() });
    await t.shot(who + '-open-reply');
  });

  await t.step('isolation', async () => {
    if (!a.otherSession) return;
    const r = await page.evaluate(async (id) => { const D = window.woochatData || {}; const h = { 'X-WP-Nonce': D.nonce || D.restNonce || '' }; const out = {}; for (const p of ['/sessions/' + id + '/messages', '/sessions/' + id + '/status']) { try { const res = await fetch((D.restUrl || '/wp-json/woochat/v1/') .replace(/\/$/, '') + p, { credentials: 'same-origin', headers: h }); out[p] = { status: res.status, body: (await res.text()).slice(0, 160) }; } catch (e) { out[p] = { error: String(e) }; } } out.nonceKeys = Object.keys(D).filter(k => /nonce|rest/i.test(k)); return out; }, a.otherSession);
    t.rec('isolation-fetch', r);
  });

  await t.step('send', async () => {
    if (!a.msg) return;
    const name = page.locator('#woochat-guest-name');
    if (await name.count() && await name.isVisible()) { await name.fill(a.name || 'زائر اختبار ب'); await page.locator('#woochat-guest-email').fill(a.email || 'guest-b@example.test'); await page.locator('#woochat-guest-prompt-continue').click(); await page.waitForTimeout(2500); }
    await page.locator('.woochat-widget__input').first().fill(a.msg);
    await page.keyboard.press('Enter');
    await page.waitForTimeout(3500);
    t.rec('sent', await widgetState(page));
    await t.shot(who + '-sent');
  });

  await t.step('order-card', async () => {
    if (!a.confirmCard) return;
    const yes = page.locator('.woochat-widget__order-card-actions button').first();
    t.rec('order-card', { ...(await widgetState(page)) });
    if (await yes.count()) { await yes.click(); await page.waitForTimeout(3000); t.rec('order-card-confirmed', await widgetState(page)); await t.shot(who + '-order-card-confirmed'); }
  });

  await t.step('close-rate', async () => {
    if (!a.rate) return;
    t.rec('close-prompt', await widgetState(page));
    await t.shot(who + '-closed-session');
    // Rate first (thumbs up), then exercise the status action (confirm close / reopen).
    const up = page.locator('.woochat-widget__rating-btn').first();
    t.rec('rating-buttons', { n: await page.locator('.woochat-widget__rating-btn').count(), labels: await page.locator('.woochat-widget__rating-btn').evaluateAll(b => b.map(x => x.getAttribute('aria-label') || x.textContent.trim())) });
    if (await up.count()) { await up.click(); await page.waitForTimeout(3000); t.rec('rated', await widgetState(page)); await t.shot(who + '-rated'); }
    const act = page.locator('.woochat-widget__status-action').first();
    if (a.reopen && await act.count()) { await act.click(); await page.waitForTimeout(3000); t.rec('status-action-clicked', await widgetState(page)); await t.shot(who + '-after-status-action'); }
    t.rec('after-close', { statusAction: await act.textContent().catch(() => null), state: await widgetState(page) });
  });

  await t.step('close-widget', async () => {
    await page.locator('.woochat-widget__header-close').first().click().catch(() => {});
    await page.waitForTimeout(800);
    t.rec('closed-after', { bubble: (await widgetState(page)).bubble, focus: await t.focusInfo() });
    await t.shot(who + '-closed-after');
  });

  return { steps: t.steps, rest, cookies: (await context.cookies()).filter(c => /woochat/i.test(c.name)).map(c => ({ name: c.name, httpOnly: c.httpOnly, sameSite: c.sameSite })) };
}
