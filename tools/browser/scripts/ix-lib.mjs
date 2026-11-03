// Shared helpers for the round-1 interactive scripts.
import fs from 'node:fs';
import path from 'node:path';

export function makeTools({ page, settle, pageMetrics, BASE, outPath, log }, subdir) {
  const dir = outPath(subdir);
  fs.mkdirSync(dir, { recursive: true });
  const steps = [];
  const mode = (page.viewportSize() && page.viewportSize().width < 500) ? 'mobile' : 'desktop';
  const shot = async (name, opts = {}) => {
    const file = path.join(dir, `${name}-${mode}.png`);
    try { await page.screenshot({ path: file, fullPage: !!opts.full, timeout: 20000 }); } catch (e) { steps.push({ name, shotError: String(e.message || e).slice(0, 120) }); return file; }
    const m = await pageMetrics(page).catch(() => ({}));
    steps.push({ name, file, url: page.url(), overflowX: m.overflowX, broken: (m.brokenImages || []).length, errs: log.console.length, pageErrs: log.errors.length, ...(opts.note ? { note: opts.note } : {}) });
    return file;
  };
  const go = async (u, o = {}) => { await page.goto(u.startsWith('http') ? u : BASE + u, { waitUntil: 'domcontentloaded', timeout: 60000 }); await settle(page, { scroll: o.scroll !== false }); };
  const notices = async () => page.evaluate(() => Array.from(document.querySelectorAll('.woocommerce-error li, .woocommerce-error, .woocommerce-message, .woocommerce-info, .nabta-notice, .toast, [role="alert"], .woocommerce-NoticeGroup')).map(n => n.textContent.trim().replace(/\s+/g, ' ').slice(0, 200)).filter((v, i, a) => v && a.indexOf(v) === i).slice(0, 10)).catch(() => []);
  const text = async (sel) => page.locator(sel).first().evaluate(el => el.textContent.trim().replace(/\s+/g, ' ')).catch(() => null);
  const count = async (sel) => page.locator(sel).count();
  const rec = (name, data) => steps.push({ name, ...data });
  const step = async (name, fn) => { try { await fn(); } catch (e) { steps.push({ name, error: String(e.message || e).split('\n')[0].slice(0, 200) }); } };
  const login = async (user, pass) => {
    await go('/my-account/', { scroll: false });
    if (await page.locator('#username').count()) {
      await page.fill('#username', user); await page.fill('#password', pass);
      await Promise.all([page.waitForNavigation({ waitUntil: 'domcontentloaded', timeout: 60000 }).catch(() => {}), page.click('button[name="login"]')]);
      await settle(page, { scroll: false });
    }
    return page.url();
  };
  const focusInfo = async () => page.evaluate(() => { const a = document.activeElement; if (!a) return null; return { tag: a.tagName, id: a.id, cls: (a.className || '').toString().slice(0, 60), text: (a.textContent || '').trim().slice(0, 40), aria: a.getAttribute('aria-label') }; }).catch(() => null);
  const isOpen = async (id) => page.locator('#' + id).evaluate(d => d.open).catch(() => null);
  return { dir, mode, steps, shot, go, notices, text, count, rec, step, login, focusInfo, isOpen };
}
