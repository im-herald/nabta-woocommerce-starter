// Round 2 WooChat checks in one process (two local contexts, one at a time per action):
//   --profile=guest-a  : customer side (session 4 from round 1)
//   args.agentProfile  : agent side (profile 'agent', logs in as agent_demo if needed)
// Checks: M3 header wording vs /agents/status; m1 typing indicator appears and clears within ~10 s; M4 order card for
// session 6 (customer-a, order #90) → 201 + renders in the admin thread; m12 card total without &nbsp;; m15 unread label plural;
// m19 open launcher glyph; agent presence makes the team online.
import { makeTools } from './ix-lib.mjs';
import { attachRest, widgetState } from './chat-lib.mjs';

export default async function (ctx) {
  const { page, context, launch, settle } = ctx;
  const t = makeTools(ctx, 'review-r2/chat');
  const rest = [];
  attachRest(page, rest);
  const a = ctx.args || {};

  // --- agent context ---
  const ag = await launch({ profile: a.agentProfile || 'agent' });
  const agRest = [];
  attachRest(ag.page, agRest);
  const agGo = async (u) => { await ag.page.goto(ctx.BASE + u, { waitUntil: 'domcontentloaded', timeout: 60000 }); await settle(ag.page, { scroll: false }); };
  const agShot = async (name, full = false) => { const f = t.dir + '/' + name + '-desktop.png'; await ag.page.screenshot({ path: f, fullPage: full }); return f; };
  const agInfo = async () => ag.page.evaluate(() => { const tx = s => { const e = document.querySelector(s); return e ? e.textContent.trim().replace(/\s+/g, ' ').slice(0, 200) : null; }; const typ = document.querySelector('.woochat-conversation__typing'); return { url: location.href.replace('http://store-demo.local', ''), header: tx('.woochat-conversation__header'), typingText: tx('.woochat-conversation__typing'), typingVisible: !!typ && getComputedStyle(typ).display !== 'none' && typ.offsetParent !== null && typ.textContent.trim() !== '', thread: Array.from(document.querySelectorAll('.woochat-conversation__thread [class*="message"]')).map(m => (m.className || '').toString().slice(0, 50) + ' | ' + m.textContent.trim().replace(/\s+/g, ' ').slice(0, 100)).slice(-8), orderSuggestion: tx('.woochat-conversation__order-suggestion'), orderSuggestionHtml: (document.querySelector('.woochat-conversation__order-suggestion') || {}).innerHTML?.replace(/\s+/g, ' ').slice(0, 300), sendCard: !!document.querySelector('.woochat-conversation__btn-send-card'), notice: tx('.woochat-conversation__notice, .notice'), card: tx('.woochat-conversation__order-card, .woochat-message--order_card, [class*="order-card"]'), cardHtml: (document.querySelector('.woochat-conversation__thread [class*="order-card"], .woochat-conversation__thread [class*="order_card"]') || {}).innerHTML?.replace(/\s+/g, ' ').slice(0, 400), wizardNotice: !!document.querySelector('.tinvwl-notice, [class*="tinvwl"][class*="notice"], .notice:has(a[href*="tinvwl"])') }; });

  await t.step('agent-login', async () => {
    await agGo('/wp-login.php');
    if (!(await ag.page.locator('#wpadminbar').count())) {
      await ag.page.fill('#user_login', 'agent_demo'); await ag.page.fill('#user_pass', 'CHANGE-ME');
      await Promise.all([ag.page.waitForNavigation({ waitUntil: 'domcontentloaded', timeout: 60000 }).catch(() => {}), ag.page.click('#wp-submit')]);
      await settle(ag.page, { scroll: false });
    }
    t.rec('agent-login', { url: ag.page.url().replace('http://store-demo.local', ''), adminbar: await ag.page.locator('#wpadminbar').count() });
  });

  await t.step('status-before-presence', async () => {
    await t.go('/', { scroll: false }); await page.waitForTimeout(2500);
    const st = await page.evaluate(async () => { const r = await fetch('/wp-json/woochat/v1/agents/status', { credentials: 'same-origin' }); return { status: r.status, body: await r.json() }; });
    t.rec('M3-agents-status-guest', { ...st, cairo: new Date().toLocaleString('en-GB', { timeZone: 'Africa/Cairo', weekday: 'long', hour: '2-digit', minute: '2-digit' }) });
    t.rec('M3-widget-closed', await widgetState(page));
  });

  await t.step('agent-open-session-4', async () => {
    await agGo('/wp-admin/admin.php?page=woochat-inbox');
    await ag.page.waitForTimeout(1500);
    t.rec('agent-inbox', { rows: await ag.page.locator('.woochat-inbox__row').evaluateAll(r => r.map(x => x.textContent.trim().replace(/\s+/g, ' ').slice(0, 120))), wizardNotice: (await agInfo()).wizardNotice, notices: await ag.page.locator('#wpbody-content .notice, #wpbody-content .updated, #wpbody-content .error').evaluateAll(n => n.map(x => x.textContent.trim().replace(/\s+/g, ' ').slice(0, 100))) });
    await agShot('r2-agent-inbox', true);
    await agGo('/wp-admin/admin.php?page=woochat-conversations&session=' + (a.session || 4));
    await ag.page.locator('.woochat-conversation__thread').first().waitFor({ timeout: 15000 }).catch(() => {});
    await ag.page.waitForTimeout(2500);
    t.rec('agent-conversation-4', await agInfo());
  });

  await t.step('guest-open-online', async () => {
    await t.go('/', { scroll: false }); await page.waitForTimeout(6000);
    const st = await page.evaluate(async () => { const r = await fetch('/wp-json/woochat/v1/agents/status', { credentials: 'same-origin' }); return { status: r.status, body: await r.json() }; });
    t.rec('M3-agents-status-with-presence', st);
    const launcherStyle = async () => page.evaluate(() => { const b = document.querySelector('[data-woochat-toggle]'); const cs = getComputedStyle(b); return { cls: b.className, label: b.getAttribute('aria-label'), bg: cs.backgroundColor, color: cs.color, svgs: Array.from(b.querySelectorAll('svg')).map(s => ({ display: getComputedStyle(s).display, w: Math.round(s.getBoundingClientRect().width), stroke: getComputedStyle(s).stroke, fill: getComputedStyle(s).fill, color: getComputedStyle(s).color })) }; });
    t.rec('m19-closed', await launcherStyle());
    await page.locator('[data-woochat-toggle]').first().click(); await page.waitForTimeout(3000);
    t.rec('m19-open', await launcherStyle());
    const s = await widgetState(page);
    t.rec('M3-widget-open', { title: s.title, status: s.status, chatStatus: s.chatStatus, greeting: s.greeting, statusBar: s.statusBar, inputDisabled: s.inputDisabled, messages: s.messages.length, sessionId: s.data.sessionId, sessionStatus: s.data.sessionStatus });
    await t.shot('r2-guest-open');
    const box = await page.locator('[data-woochat-toggle]').first().boundingBox();
    if (box) await page.screenshot({ path: t.dir + '/m19-open-launcher-desktop.png', clip: { x: box.x - 16, y: box.y - 16, width: box.width + 32, height: box.height + 32 } });
  });

  await t.step('m1-typing', async () => {
    const input = page.locator('.woochat-widget__input').first();
    const prompt = page.locator('#woochat-guest-name');
    if (await prompt.count() && await prompt.isVisible()) { await prompt.fill('زائر اختبار أ'); await page.locator('#woochat-guest-email').fill('guest-a@example.test'); await page.locator('#woochat-guest-prompt-continue').click(); await page.waitForTimeout(2500); }
    await input.click();
    await input.type('أكتب رسالة الآن لاختبار مؤشر الكتابة', { delay: 120 });
    // poll the agent view for the indicator
    let seen = false; const t0 = Date.now();
    while (Date.now() - t0 < 12000) { const i = await agInfo(); if (i.typingVisible) { seen = true; break; } await page.waitForTimeout(700); await input.type(' .', { delay: 100 }); }
    t.rec('m1-typing-appears', { seen, afterMs: Date.now() - t0, typingText: (await agInfo()).typingText });
    await agShot('r2-agent-typing');
    // stop typing; measure how long until the indicator clears
    const t1 = Date.now(); let cleared = null;
    while (Date.now() - t1 < 25000) { const i = await agInfo(); if (!i.typingVisible) { cleared = Date.now() - t1; break; } await page.waitForTimeout(500); }
    t.rec('m1-typing-clears', { clearedAfterMs: cleared, stillVisibleAfterMs: cleared === null ? Date.now() - t1 : null });
    await agShot('r2-agent-typing-cleared');
    await input.fill('');
  });

  await t.step('m15-unread-plural', async () => {
    // agent replies twice while the guest widget is closed → badge "2" and the plural aria-label
    await page.locator('.woochat-widget__header-close').first().click().catch(() => {}); await page.waitForTimeout(500);
    const agInput = ag.page.locator('.woochat-conversation__input').first();
    for (const m of ['رد تجريبي ١ من فريق الدعم (الجولة الثانية)', 'رد تجريبي ٢ — اختبار صيغة الجمع']) { await agInput.fill(m); await ag.page.locator('.woochat-conversation__send').first().click(); await ag.page.waitForTimeout(2500); }
    let s = null; const t0 = Date.now();
    while (Date.now() - t0 < 30000) { s = await widgetState(page); if (s.bubble && s.bubble.badge && s.bubble.badge.trim() === '2') break; await page.waitForTimeout(2000); }
    t.rec('m15-badge', { waitedMs: Date.now() - t0, badge: s && s.bubble && s.bubble.badge, label: s && s.bubble && s.bubble.label, strings: await page.evaluate(() => (window.woochatData || {}).strings && (window.woochatData.strings.unreadCount || null)) });
    await t.shot('m15-badge-2');
    await page.locator('[data-woochat-toggle]').first().click(); await page.waitForTimeout(3000);
    const s2 = await widgetState(page);
    t.rec('after-open-replies', { badge: s2.bubble && s2.bubble.badge, last: s2.messages.slice(-3) });
    await page.locator('.woochat-widget__header-close').first().click().catch(() => {});
  });

  await t.step('M4-order-card', async () => {
    await agGo('/wp-admin/admin.php?page=woochat-conversations&session=' + (a.cardSession || 6));
    await ag.page.locator('.woochat-conversation__thread').first().waitFor({ timeout: 15000 }).catch(() => {});
    await ag.page.waitForTimeout(2500);
    const before = await agInfo();
    t.rec('M4-before', { orderSuggestion: before.orderSuggestion, html: before.orderSuggestionHtml, sendCard: before.sendCard, header: before.header, nbspInBanner: /&nbsp;/.test(before.orderSuggestion || '') });
    const sc = ag.page.locator('.woochat-conversation__btn-send-card').first();
    if (await sc.count()) {
      const n0 = agRest.length;
      await sc.click(); await ag.page.waitForTimeout(3500);
      const posts = agRest.slice(n0).filter(r => r.m === 'POST');
      const after = await agInfo();
      t.rec('M4-after', { posts, notice: after.notice, card: after.card, cardHtml: after.cardHtml, nbspInCard: /&nbsp;/.test(after.card || ''), thread: after.thread });
      await agShot('r2-agent-card-sent', true);
    } else { t.rec('M4-no-send-card-button', before); }
  });

  await ag.close();
  return { steps: t.steps, rest: rest.slice(-30), agRest: agRest.filter(r => r.m !== 'GET').slice(-20) };
}
