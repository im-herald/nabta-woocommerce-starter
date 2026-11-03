// Final mobile mop-up (--mobile, --profile=merge-r2): guest chat session (prompt + one message) then login as customer-b to
// trigger the WooChat session merge (m17, checked afterwards with WP-CLI); account nav chip row scroller at 390 (M6 note).
import { makeTools } from './ix-lib.mjs';
import { attachRest, widgetState } from './chat-lib.mjs';

export default async function (ctx) {
  const { page, context } = ctx;
  const t = makeTools(ctx, 'review-r2/chat');
  const rest = [];
  attachRest(page, rest);

  await t.step('guest-session', async () => {
    await t.go('/', { scroll: false }); await page.waitForTimeout(2500);
    await page.locator('[data-woochat-toggle]').first().click(); await page.waitForTimeout(2500);
    const name = page.locator('#woochat-guest-name');
    if (await name.count() && await name.isVisible()) { await name.fill('زائر الدمج ر٢'); await page.locator('#woochat-guest-email').fill('merge-r2@example.test'); await page.locator('#woochat-guest-prompt-continue').click(); await page.waitForTimeout(2500); }
    await page.locator('.woochat-widget__input').first().fill('رسالة زائر قبل تسجيل الدخول (اختبار الدمج، الجولة الثانية)');
    await page.keyboard.press('Enter'); await page.waitForTimeout(3500);
    const s = await widgetState(page);
    t.rec('guest-sent', { messages: s.messages.length, last: s.messages.slice(-1), sessionId: s.data.sessionId, cookies: (await context.cookies()).filter(c => /woochat/i.test(c.name)).map(c => c.name) });
    await t.shot('merge-guest-sent-mobile');
    await page.locator('.woochat-widget__header-close').first().click().catch(() => {});
  });

  await t.step('login-merge', async () => {
    await t.login('customer-b@example.test', 'CHANGE-ME');
    await page.waitForTimeout(2500);
    t.rec('after-login', { url: page.url().replace('http://store-demo.local', ''), cookies: (await context.cookies()).filter(c => /woochat|logged_in/i.test(c.name)).map(c => c.name) });
    t.rec('M6-nav-scroller', await page.evaluate(() => { const n = document.querySelector('.account__nav'); if (!n) return null; const ul = n.querySelector('ul'); const cand = [n, ul].map(e => ({ tag: e.tagName, cls: e.className.toString().slice(0, 40), overflowX: getComputedStyle(e).overflowX, scrollW: e.scrollWidth, clientW: e.clientWidth, scrollable: e.scrollWidth > e.clientWidth + 1 && /auto|scroll/.test(getComputedStyle(e).overflowX) })); const items = Array.from(n.querySelectorAll('li')).map(li => { const r = li.getBoundingClientRect(); return [Math.round(r.left), Math.round(r.right)]; }); return { cand, items, vw: innerWidth, docW: document.documentElement.scrollWidth }; }));
    const ul = page.locator('.account__nav ul').first();
    await ul.evaluate(e => { e.scrollLeft = -600; }); await page.waitForTimeout(400);
    t.rec('M6-nav-after-scroll', await page.evaluate(() => { const ul = document.querySelector('.account__nav ul'); return { scrollLeft: ul.scrollLeft, firstItemLeft: Math.round(ul.querySelector('li').getBoundingClientRect().left), lastItemRight: Math.round(ul.querySelector('li:last-child').getBoundingClientRect().right) }; }));
    await t.shot('M6-nav-scrolled-ul-mobile');
    await t.go('/', { scroll: false }); await page.waitForTimeout(2500);
    await page.locator('[data-woochat-toggle]').first().click(); await page.waitForTimeout(3000);
    const s = await widgetState(page);
    t.rec('merged-widget', { guestPromptVisible: s.guestPromptVisible, messages: s.messages.length, texts: s.messages.map(m => m.text.slice(0, 50)), sessionId: s.data.sessionId });
    await t.shot('merge-after-login-mobile');
    await page.locator('.woochat-widget__header-close').first().click().catch(() => {});
    await t.go('/my-account/customer-logout/', { scroll: false }).catch(() => {});
    const c3 = page.locator('main a[href*="_wpnonce"]').first(); if (await c3.count()) { await c3.click(); await page.waitForLoadState('domcontentloaded'); }
  });

  return { steps: t.steps, rest: rest.filter(r => r.m !== 'GET').slice(0, 12) };
}
