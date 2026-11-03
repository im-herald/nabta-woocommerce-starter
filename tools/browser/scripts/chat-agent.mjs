// WooChat agent scenario (run with --profile=agent): log in as the shop manager, open the inbox, open a conversation,
// use a quick reply, send a custom reply, send the order card if suggested, optionally request close.
import { makeTools } from './ix-lib.mjs';
import { attachRest } from './chat-lib.mjs';

export default async function (ctx) {
  const { page, settle } = ctx;
  const t = makeTools(ctx, 'review-r1/chat');
  const rest = [];
  attachRest(page, rest);
  const a = ctx.args || {};
  const rowIndex = a.row || 0;
  const tag = a.tag || 'agent';

  await t.step('login', async () => {
    await t.go('/wp-login.php', { scroll: false });
    if (!(await page.locator('#wpadminbar').count())) {
      await page.fill('#user_login', a.user || 'agent_demo'); await page.fill('#user_pass', a.pass || 'CHANGE-ME');
      await Promise.all([page.waitForNavigation({ waitUntil: 'domcontentloaded', timeout: 60000 }).catch(() => {}), page.click('#wp-submit')]);
      await settle(page, { scroll: false });
    }
    t.rec('login', { url: page.url().replace('http://store-demo.local', ''), adminbar: await page.locator('#wpadminbar').count(), menu: await page.locator('#adminmenu a:has-text("Live Chat"), #toplevel_page_woochat-inbox').count() });
  });

  await t.step('inbox', async () => {
    await t.go('/wp-admin/admin.php?page=woochat-inbox', { scroll: false });
    await page.locator('.woochat-inbox__row').first().waitFor({ timeout: 15000 }).catch(() => {});
    await page.waitForTimeout(1000);
    t.rec('inbox', { rows: await page.locator('.woochat-inbox__row').evaluateAll(r => r.map(x => x.textContent.trim().replace(/\s+/g, ' ').slice(0, 160))), stats: await page.locator('.woochat-inbox__stat-card').evaluateAll(r => r.map(x => x.textContent.trim().replace(/\s+/g, ' ').slice(0, 60))), tabs: await page.locator('.woochat-inbox__tab').evaluateAll(r => r.map(x => x.textContent.trim())), empty: await t.text('.woochat-inbox__empty'), unread: await page.locator('.woochat-inbox__row [class*="unread"], .woochat-inbox__unread').evaluateAll(r => r.map(x => x.textContent.trim())) });
    await t.shot(tag + '-inbox', { full: true });
  });

  await t.step('conversation', async () => {
    if (a.session) {
      await t.go('/wp-admin/admin.php?page=woochat-conversations&session=' + a.session, { scroll: false });
    } else {
      const row = page.locator('.woochat-inbox__row').nth(rowIndex);
      if (!(await row.count())) { t.rec('conversation', { error: 'no row ' + rowIndex }); return; }
      const link = row.locator('a').first();
      if (await link.count()) { await link.click(); } else { await row.click(); }
      await page.waitForLoadState('domcontentloaded'); await settle(page, { scroll: false });
    }
    await page.locator('.woochat-conversation__thread').first().waitFor({ timeout: 15000 }).catch(() => {});
    await page.waitForTimeout(1500);
    const info = async () => page.evaluate(() => { const tx = s => { const e = document.querySelector(s); return e ? e.textContent.trim().replace(/\s+/g, ' ').slice(0, 200) : null; }; return { url: location.href.replace('http://store-demo.local', ''), header: tx('.woochat-conversation__header'), customer: tx('.woochat-conversation__customer'), meta: tx('.woochat-conversation__meta'), status: tx('.woochat-conversation__status'), notice: tx('.woochat-conversation__notice'), thread: Array.from(document.querySelectorAll('.woochat-conversation__thread .woochat-message, .woochat-conversation__thread [class*="message"]')).map(m => (m.className || '').toString().slice(0, 50) + ' | ' + m.textContent.trim().replace(/\s+/g, ' ').slice(0, 100)).slice(0, 16), quick: Array.from(document.querySelectorAll('.woochat-conversation__quick-reply')).map(q => q.textContent.trim().slice(0, 60)), orderSuggestion: tx('.woochat-conversation__order-suggestion'), sendCard: !!document.querySelector('.woochat-conversation__btn-send-card'), typing: tx('.woochat-conversation__typing'), sidebar: tx('.woochat-conversation__order, .woochat-conversation__sidebar'), controls: Array.from(document.querySelectorAll('.woochat-conversation__controls button')).map(b => b.textContent.trim()) }; });
    t.rec('conversation', await info());
    await t.shot(tag + '-conversation', { full: true });
    const input = page.locator('.woochat-conversation__input').first();
    // Quick replies are a "/" slash command in the composer: type "/" on an empty input, pick the first item.
    await input.click(); await input.fill(''); await page.keyboard.type('/'); await page.waitForTimeout(800);
    const qItems = page.locator('.woochat-conversation__quick-reply');
    t.rec('quick-reply-slash', { listVisible: await page.locator('.woochat-conversation__quick-replies').evaluate(e => getComputedStyle(e).display !== 'none').catch(() => null), items: await qItems.evaluateAll(a => a.map(x => x.textContent.trim().replace(/\s+/g, ' ').slice(0, 60))) });
    await t.shot(tag + '-quick-reply-list');
    if (await qItems.count()) { await qItems.first().click(); await page.waitForTimeout(500); t.rec('quick-reply-click', { inputValue: await input.inputValue().catch(() => null) }); await page.locator('.woochat-conversation__send').first().click(); await page.waitForTimeout(3000); t.rec('quick-reply-sent', await info()); await t.shot(tag + '-quick-reply-sent'); }
    else { await input.fill(''); }
    await input.fill(a.reply || 'أهلاً بك، نعم اللون الأسود متوفر حالياً. التوصيل للإسكندرية متاح ضمن منطقة مصر. (رد تجريبي من فريق الدعم)');
    await page.locator('.woochat-conversation__send').first().click();
    await page.waitForTimeout(3000);
    t.rec('reply-sent', await info());
    await t.shot(tag + '-reply-sent', { full: true });
    if (a.sendCard) {
      const sc = page.locator('.woochat-conversation__btn-send-card').first();
      t.rec('order-suggestion', { present: await page.locator('.woochat-conversation__order-suggestion').count(), text: await t.text('.woochat-conversation__order-suggestion'), sendCard: await sc.count() });
      if (await sc.count()) { await sc.click(); await page.waitForTimeout(3000); t.rec('card-sent', await info()); await t.shot(tag + '-card-sent', { full: true }); }
    }
    if (a.close) {
      const cb = page.locator('.woochat-conversation__btn-close').first();
      if (await cb.count()) { await cb.click(); await page.waitForTimeout(2500); t.rec('close-requested', await info()); await t.shot(tag + '-close-requested'); }
    }
    if (a.typingWait) { await page.waitForTimeout(a.typingWait); t.rec('typing-after-wait', await info()); }
  });

  return { steps: t.steps, rest };
}
