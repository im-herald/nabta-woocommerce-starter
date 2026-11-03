// Logs into wp-admin through /wp-login.php and captures the Nabta brand settings tabs and the WooChat admin screens.
// Usage: node run.mjs scripts/with-patch.mjs --profile=admin '{"script":"admin-capture.mjs","args":{"user":"nabta-tester","pass":"...","dir":"review-r1/admin"}}'
import fs from 'node:fs';
import path from 'node:path';

export default async function ({ page, settle, pageMetrics, BASE, outPath, args, log }) {
  const dir = outPath(args.dir || 'review-r1/admin');
  fs.mkdirSync(dir, { recursive: true });
  const results = [];
  const shot = async (name, full = true) => {
    const file = path.join(dir, name + '.png');
    await page.screenshot({ path: file, fullPage: full });
    const m = await pageMetrics(page);
    results.push({ name, file, url: page.url(), title: m.title, overflowX: m.overflowX, broken: m.brokenImages.length, errs: log.console.length, pageErrs: log.errors.length });
  };
  const go = async (u) => { await page.goto(u, { waitUntil: 'domcontentloaded', timeout: 60000 }); await settle(page, { scroll: false }); };

  await go(BASE + '/wp-login.php');
  const loggedIn = await page.locator('#wpadminbar').count();
  if (!loggedIn) {
    await page.fill('#user_login', args.user);
    await page.fill('#user_pass', args.pass);
    await Promise.all([page.waitForNavigation({ waitUntil: 'domcontentloaded', timeout: 60000 }).catch(() => {}), page.click('#wp-submit')]);
    await settle(page, { scroll: false });
  }
  results.push({ step: 'login', url: page.url(), adminbar: await page.locator('#wpadminbar').count() });

  // Nabta brand settings: every tab.
  await go(BASE + '/wp-admin/admin.php?page=nabta-brand');
  await shot('nabta-brand-default');
  const tabs = await page.locator('.nav-tab, [role="tab"], .nabta-tabs a, .nabta-admin__tabs a').evaluateAll(els => els.map(e => ({ text: e.textContent.trim(), href: e.getAttribute('href') || '', id: e.id || '' })));
  results.push({ step: 'brand-tabs', tabs });
  let i = 0;
  for (const t of tabs) {
    i++;
    if (t.href && t.href !== '#') { await go(t.href.startsWith('http') ? t.href : BASE + '/wp-admin/' + t.href.replace(/^\/wp-admin\//, '')); }
    else { await page.locator('.nav-tab, [role="tab"], .nabta-tabs a, .nabta-admin__tabs a').nth(i - 1).click(); await page.waitForTimeout(400); }
    await shot('nabta-brand-tab-' + i + '-' + t.text.replace(/[^\p{L}\p{N}]+/gu, '_').slice(0, 24));
  }

  // WooChat admin screens.
  for (const [name, u] of [['woochat-inbox', '/wp-admin/admin.php?page=woochat-inbox'], ['woochat-conversations', '/wp-admin/admin.php?page=woochat-conversations'], ['woochat-settings', '/wp-admin/admin.php?page=woochat-settings']]) {
    await go(BASE + u);
    await page.waitForTimeout(1500);
    await shot(name);
  }
  // WooChat settings tabs if any.
  const wTabs = await page.locator('.nav-tab').evaluateAll(els => els.map(e => ({ text: e.textContent.trim(), href: e.getAttribute('href') || '' })));
  results.push({ step: 'woochat-settings-tabs', wTabs });
  let j = 0;
  for (const t of wTabs) {
    j++;
    if (!t.href || t.href === '#') continue;
    await go(t.href.startsWith('http') ? t.href : BASE + '/wp-admin/' + t.href.replace(/^\/wp-admin\//, ''));
    await shot('woochat-settings-tab-' + j + '-' + t.text.replace(/[^\p{L}\p{N}]+/gu, '_').slice(0, 24));
  }
  return results;
}
