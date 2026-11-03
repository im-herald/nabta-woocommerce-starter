// Round 2 admin checks (--profile=admin): m11 TI wizard notice gone, m13 readable product slugs on the Homepage sections tab,
// m14 WooChat brand colour field, m4 settings page without PHP warnings (debug.log size recorded by the caller).
import fs from 'node:fs';
import path from 'node:path';

export default async function ({ page, settle, pageMetrics, BASE, outPath, args, log }) {
  const dir = outPath('review-r2/admin');
  fs.mkdirSync(dir, { recursive: true });
  const results = [];
  const shot = async (name, full = true) => { const file = path.join(dir, name + '.png'); await page.screenshot({ path: file, fullPage: full }); const m = await pageMetrics(page); results.push({ name, file, url: page.url().replace(BASE, ''), overflowX: m.overflowX, errs: log.console.length }); };
  const go = async (u) => { await page.goto(BASE + u, { waitUntil: 'domcontentloaded', timeout: 60000 }); await settle(page, { scroll: false }); };
  const notices = async () => page.locator('#wpbody-content .notice, #wpbody-content .updated, #wpbody-content .error, .tinvwl-notice, [class*="tinvwl"]').evaluateAll(n => n.filter(x => x.offsetParent !== null).map(x => ({ cls: x.className.toString().slice(0, 60), text: x.textContent.trim().replace(/\s+/g, ' ').slice(0, 120) })));

  await go('/wp-login.php');
  if (!(await page.locator('#wpadminbar').count())) {
    await page.fill('#user_login', args.user || 'nabta-tester'); await page.fill('#user_pass', args.pass || 'CHANGE-ME');
    await Promise.all([page.waitForNavigation({ waitUntil: 'domcontentloaded', timeout: 60000 }).catch(() => {}), page.click('#wp-submit')]);
    await settle(page, { scroll: false });
  }
  results.push({ step: 'login', adminbar: await page.locator('#wpadminbar').count() });

  await go('/wp-admin/index.php');
  results.push({ step: 'm11-dashboard-notices', notices: await notices() });
  await go('/wp-admin/admin.php?page=woochat-inbox'); await page.waitForTimeout(1500);
  results.push({ step: 'm11-inbox-notices', notices: await notices() });
  await shot('woochat-inbox');

  await go('/wp-admin/admin.php?page=nabta-brand');
  const tabs = await page.locator('.nav-tab').evaluateAll(els => els.map(e => ({ text: e.textContent.trim(), href: e.getAttribute('href') || '' })));
  results.push({ step: 'brand-tabs', tabs });
  const home = tabs.find(x => /Homepage|الرئيسية|sections/i.test(x.text)) || tabs[2];
  if (home) {
    await go(home.href.startsWith('http') ? home.href.replace(BASE, '') : '/wp-admin/' + home.href.replace(/^\/wp-admin\//, ''));
    results.push({ step: 'm13-slug-fields', fields: await page.locator('#wpbody-content input[type="text"], #wpbody-content textarea').evaluateAll(a => a.filter(x => /slug|product|section|ids?/i.test(x.name || x.id || '')).slice(0, 12).map(x => ({ name: x.name, value: (x.value || '').slice(0, 120), encoded: /%[0-9A-F]{2}/i.test(x.value || '') }))), allEncoded: await page.locator('#wpbody-content input, #wpbody-content textarea').evaluateAll(a => a.filter(x => /%[0-9A-F]{2}/i.test(x.value || '')).map(x => (x.name || x.id) + '=' + x.value.slice(0, 60))) });
    await shot('nabta-brand-homepage-sections');
  }

  await go('/wp-admin/admin.php?page=woochat-settings'); await page.waitForTimeout(1200);
  results.push({ step: 'm14-brand-color', field: await page.evaluate(() => { const i = document.querySelector('input[name*="brand_color"], input[id*="brand_color"], input[name*="color"]'); if (!i) return null; const r = i.getBoundingClientRect(); const c = document.querySelector('input[type="color"]'); return { name: i.name, type: i.type, value: i.value, w: Math.round(r.width), maxlength: i.maxLength, dir: getComputedStyle(i).direction, swatch: c ? { value: c.value, w: Math.round(c.getBoundingClientRect().width), label: c.getAttribute('aria-label') } : null, visibleChars: Math.floor(r.width / 9) }; }), multiSelects: await page.locator('#wpbody-content select[multiple]').evaluateAll(s => s.map(x => ({ name: x.name, options: x.options.length, selected: Array.from(x.selectedOptions).map(o => o.textContent.trim()).slice(0, 5) }))), phpWarnings: await page.evaluate(() => (document.body.innerText.match(/Warning:|Notice:|Deprecated:/g) || []).length) });
  await shot('woochat-settings');
  const el = page.locator('input[name*="brand_color"], input[id*="brand_color"]').first();
  const b = await el.boundingBox().catch(() => null);
  if (b) await page.screenshot({ path: path.join(dir, 'm14-brand-color-crop.png'), clip: { x: b.x - 200, y: b.y - 20, width: b.width + 400, height: b.height + 40 } });
  return results;
}
