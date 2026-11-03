// Guest checkout entry: add product -> /ar/login?referral=checkout -> "استمرار بدون حساب" -> read the checkout form (steps, address fields, shipping, payment). NOTHING is typed or submitted.
// Usage: node run.mjs scripts/gap-raya-guest.mjs --profile=raya-guest '{"url":"/ar/<slug>"}'
import { SITE, logger, step, load, shot, hostsOf, extract, save } from './gap-raya-lib.mjs';

const CHECKOUT_JS = `(() => {
  const txt = (s) => (s || '').replace(/\\s+/g, ' ').trim();
  const vis = (el) => { const r = el.getBoundingClientRect(); return r.width > 0 && r.height > 0; };
  const q = (s) => Array.from(document.querySelectorAll(s)).filter(vis);
  const main = document.querySelector('main') || document.body;
  const steps = q('[class*=step],[class*=Step],[class*=progress],[class*=Progress],[class*=stepper],[class*=Stepper],ol').map(el => ({ cls: (el.className || '').toString().slice(0, 60), text: txt(el.innerText).slice(0, 200) })).filter(s => s.text).slice(0, 12);
  const fields = Array.from(document.querySelectorAll('input,select,textarea')).map(i => ({ tag: i.tagName, type: i.type, name: i.name, id: i.id, placeholder: i.placeholder, required: i.required, visible: vis(i), label: i.labels && i.labels[0] ? txt(i.labels[0].innerText).slice(0, 50) : (i.getAttribute('aria-label') || ''), autocomplete: i.autocomplete, inputmode: i.inputMode, maxlength: i.maxLength > 0 ? i.maxLength : undefined, value: i.type === 'radio' || i.type === 'checkbox' ? i.value : undefined, checked: i.checked, options: i.tagName === 'SELECT' ? Array.from(i.options).map(o => txt(o.textContent).slice(0, 30)).slice(0, 15) : undefined })).slice(0, 80);
  const radios = q('[role=radio],[role=radiogroup],label:has(input[type=radio]),[class*=radio],[class*=Radio],[class*=payment],[class*=Payment],[class*=shipping],[class*=Shipping],[class*=delivery],[class*=Delivery],[class*=Method],[class*=method]').map(el => ({ tag: el.tagName, cls: (el.className || '').toString().slice(0, 60), text: txt(el.innerText).slice(0, 200) })).filter(r => r.text).slice(0, 40);
  const sections = Array.from(document.querySelectorAll('h1,h2,h3,h4,h5,legend,label')).filter(vis).map(h => ({ tag: h.tagName, text: txt(h.innerText).slice(0, 80) })).filter(h => h.text).slice(0, 80);
  const ctas = q('button,a[class*=btn],a[class*=Button]').map(b => ({ text: txt(b.innerText).slice(0, 50), aria: b.getAttribute('aria-label'), disabled: b.disabled, h: b.getAttribute('href') })).filter(b => b.text || b.aria).slice(0, 40);
  const logos = q('img').map(i => (i.alt || i.src.split('/').pop()).slice(0, 60)).slice(0, 40);
  const links = Array.from(main.querySelectorAll('a[href]')).filter(vis).map(a => ({ t: txt(a.innerText).slice(0, 50), h: a.getAttribute('href') })).filter(l => l.t).slice(0, 40);
  const headerText = txt((document.querySelector('header') || {}).innerText).slice(0, 300);
  const footerText = txt((document.querySelector('footer') || {}).innerText).slice(0, 300);
  const sticky = q('div,section,aside').map(el => { const cs = getComputedStyle(el); return { pos: cs.position, cls: (el.className || '').toString().slice(0, 60), text: txt(el.innerText).slice(0, 100), h: Math.round(el.getBoundingClientRect().height) }; }).filter(x => (x.pos === 'sticky' || x.pos === 'fixed') && x.h > 20 && x.h < 1000).slice(0, 10);
  return { url: location.href, title: document.title, h1: txt((document.querySelector('h1') || {}).innerText), steps, fields, radios, sections, ctas, logos, links, headerText, footerText, sticky, mainText: txt(main.innerText).slice(0, 7000) };
})()`;

export default async function ({ page, outPath, log, args }) {
  const L = logger(outPath, 'guest');
  const R = {};
  R.load = await step(L, 'load', () => load(page, L, SITE + args.url, { scrollSteps: 8 }), 150000);
  R.addToCart = await step(L, 'add-to-cart', async () => {
    const btn = page.locator('button').filter({ hasText: /أضف للعربة|أضف إلى السلة/ }).first();
    if (!(await btn.count())) return 'no add-to-cart button (already in cart?)';
    const bb = await btn.boundingBox(); if (!bb) return 'button not visible';
    await page.mouse.click(bb.x + bb.width / 2, bb.y + bb.height / 2); await page.waitForTimeout(4000);
    return { badge: await page.evaluate(() => (document.querySelector('a[aria-label="سلة المشتريات"]') || {}).innerText) };
  }, 40000);
  await page.waitForTimeout(5000);
  R.login = await step(L, 'login', async () => {
    await load(page, L, SITE + '/ar/login?referral=checkout', { scrollSteps: 5, wait: 5000 });
    const co = await page.evaluate(CHECKOUT_JS);
    const ex = await extract(page);
    const shots = [await shot(page, outPath, 'gap-raya-login-1440.png', true)];
    return { co, vendors: ex.vendors, iframes: ex.iframes, scripts: ex.scripts, shots };
  }, 120000);
  await page.waitForTimeout(4000);
  R.guest = await step(L, 'guest', async () => {
    const g = page.locator('button, a').filter({ hasText: 'استمرار بدون حساب' }).first();
    if (!(await g.count())) return 'no guest button';
    const gb = await g.boundingBox(); if (!gb) return 'guest button not visible';
    await page.mouse.click(gb.x + gb.width / 2, gb.y + gb.height / 2);
    try { await page.waitForURL(u => !/\/login/.test(u.toString()), { timeout: 30000 }); } catch {}
    try { await page.waitForLoadState('load', { timeout: 30000 }); } catch {}
    await page.waitForTimeout(8000);
    try { await page.evaluate(async () => { for (let y = 0; y < 4000; y += 600) { scrollTo(0, y); await new Promise(r => setTimeout(r, 150)); } scrollTo(0, 0); }); } catch {}
    await page.waitForTimeout(1500);
    const co = await page.evaluate(CHECKOUT_JS);
    const ex = await extract(page);
    const shots = [await shot(page, outPath, 'gap-raya-checkout-guest-1440.png', true), await shot(page, outPath, 'gap-raya-checkout-guest-top-1440.png')];
    // Reveal payment/shipping options if they are behind an accordion: click headers containing 'طريقة الدفع' / 'الشحن' (read-only)
    const extra = await page.evaluate(() => { const txt = (s) => (s || '').replace(/\s+/g, ' ').trim(); return Array.from(document.querySelectorAll('h2,h3,h4,summary,button,[role=tab]')).map(el => txt(el.innerText).slice(0, 60)).filter(t => /الدفع|الشحن|التوصيل|الاستلام|العنوان|الطلب/.test(t)).slice(0, 20); });
    return { co, vendors: ex.vendors, iframes: ex.iframes, shots, extra };
  }, 150000);
  R.failed = hostsOf(log);
  save(outPath, 'gap-raya-guest-desktop.json', R);
  const g = R.guest && R.guest.co;
  return { add: R.addToCart, loginUrl: R.login && R.login.co && R.login.co.url, loginSocial: R.login && R.login.co && R.login.co.ctas, guest: g ? { url: g.url, title: g.title, h1: g.h1, steps: g.steps, sections: g.sections.map(s => s.text), fields: g.fields.filter(f => f.visible).map(f => (f.label || f.placeholder || f.name || f.type) + ':' + f.type + (f.options ? '[' + f.options.slice(0, 5).join('/') + ']' : '')), radios: g.radios.map(r => r.text).slice(0, 20), ctas: g.ctas.map(c => c.text || c.aria), logos: g.logos, header: g.headerText, sticky: g.sticky, extra: R.guest.extra, text: g.mainText.slice(0, 1500) } : R.guest, failed: R.failed };
}
