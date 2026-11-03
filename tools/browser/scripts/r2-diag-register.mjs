// Diagnose why the registration submit with an invalid phone produces neither a POST nor a visible error (M5 re-check).
import { makeTools } from './ix-lib.mjs';

export default async function (ctx) {
  const { page } = ctx;
  const t = makeTools(ctx, 'review-r2/interactive');
  await t.go('/my-account/?action=register', { scroll: false });
  await page.evaluate(() => {
    window.__diag = { submits: [], errors: [], clicks: [] };
    window.addEventListener('error', e => window.__diag.errors.push(String(e.message)));
    const form = document.querySelector('form.register');
    form.addEventListener('submit', e => { window.__diag.submits.push({ phase: 'capture', prevented: e.defaultPrevented }); }, true);
    form.addEventListener('submit', e => { window.__diag.submits.push({ phase: 'bubble', prevented: e.defaultPrevented }); });
    document.addEventListener('click', e => { window.__diag.clicks.push((e.target.tagName + '.' + (e.target.className || '')).slice(0, 60) + ' prevented=' + e.defaultPrevented); }, true);
  });
  t.rec('form', await page.evaluate(() => { const form = document.querySelector('form.register'); const btn = form.querySelector('button[type="submit"]'); const r = btn.getBoundingClientRect(); const top = document.elementFromPoint(r.x + r.width / 2, r.y + r.height / 2); return { novalidate: form.hasAttribute('novalidate'), dataAuthForm: form.hasAttribute('data-auth-form'), required: Array.from(form.querySelectorAll('input[required]')).map(i => i.name), inputs: Array.from(form.querySelectorAll('input')).map(i => i.name + ':' + i.type + (i.required ? '*' : '')), btnDisabled: btn.disabled, btnAria: btn.getAttribute('aria-disabled'), btnCls: btn.className, topEl: top ? top.tagName + '.' + (top.className || '').toString().slice(0, 50) : null, cfg: window.nabtaAccount || null, scripts: Array.from(document.scripts).map(s => (s.src || '').split('/').pop().split('?')[0]).filter(s => /account|app|password|strength|zxcvbn/.test(s)) }; }));
  await page.fill('#nabta_first_name', 'تحقق'); await page.fill('#nabta_last_name', 'الجولة الثانية'); await page.fill('#nabta_phone', '123'); await page.fill('#reg_email', 'verify-r2-diag@example.test'); await page.locator('#reg_password').type('Verify-R2-2026!', { delay: 40 });
  await page.waitForTimeout(2500); t.rec('btn-rect-before', await page.evaluate(() => { const r = document.querySelector('button[name=register]').getBoundingClientRect(); return { y: Math.round(r.y), h: Math.round(r.height), meter: !!document.querySelector('.woocommerce-password-strength') }; }));
  const reqs = [];
  page.on('request', r => { if (r.method() === 'POST') reqs.push(r.url()); });
  await page.locator('button[name="register"]').click(); await page.waitForTimeout(300); t.rec('btn-rect-after', await page.evaluate(() => { const r = document.querySelector('button[name=register]').getBoundingClientRect(); return { y: Math.round(r.y), focus: document.activeElement.tagName }; }));
  await page.waitForTimeout(2500);
  t.rec('after-click', { diag: await page.evaluate(() => window.__diag).catch(() => 'navigated'), posts: reqs, url: page.url(), notice: await t.text('#auth-register .woocommerce-error'), phoneInvalid: await page.locator('#nabta_phone').getAttribute('aria-invalid').catch(() => null), fieldErrors: await page.locator('.field-error').count().catch(() => null) });
  // Try the keyboard path too
  if (await page.locator('#nabta_phone').count()) {
    await page.focus('#nabta_phone'); await page.keyboard.press('Enter'); await page.waitForTimeout(2500);
    t.rec('after-enter', { diag: await page.evaluate(() => window.__diag).catch(() => 'navigated'), posts: reqs, url: page.url(), notice: await t.text('#auth-register .woocommerce-error'), phoneInvalid: await page.locator('#nabta_phone').getAttribute('aria-invalid').catch(() => null) });
  }
  await t.shot('M5-diag');
  return t.steps;
}
