// Login page + support entry points (contact, stores) on rayashop.com. Read-only: nothing typed or submitted.
import { SITE, logger, step, load, shot, hostsOf, extract, save } from './gap-raya-lib.mjs';

const FORM_JS = `(() => {
  const txt = (s) => (s || '').replace(/\\s+/g, ' ').trim();
  const vis = (el) => { const r = el.getBoundingClientRect(); return r.width > 0 && r.height > 0; };
  const main = document.querySelector('main') || document.body;
  const forms = Array.from(document.querySelectorAll('form')).map(f => ({ action: f.getAttribute('action'), method: f.method, fields: Array.from(f.querySelectorAll('input,select,textarea')).map(i => ({ tag: i.tagName, type: i.type, name: i.name, id: i.id, placeholder: i.placeholder, required: i.required, visible: vis(i), label: i.labels && i.labels[0] ? txt(i.labels[0].innerText).slice(0, 50) : (i.getAttribute('aria-label') || ''), autocomplete: i.autocomplete, inputmode: i.inputMode, maxlength: i.maxLength > 0 ? i.maxLength : undefined })), buttons: Array.from(f.querySelectorAll('button')).map(b => ({ t: txt(b.innerText).slice(0, 40), type: b.type, aria: b.getAttribute('aria-label') })) }));
  const looseInputs = Array.from(document.querySelectorAll('input,select,textarea')).filter(i => !i.form).map(i => ({ tag: i.tagName, type: i.type, name: i.name, id: i.id, placeholder: i.placeholder, visible: vis(i), label: i.labels && i.labels[0] ? txt(i.labels[0].innerText).slice(0, 50) : (i.getAttribute('aria-label') || '') }));
  const social = Array.from(document.querySelectorAll('a,button,iframe,div')).filter(vis).filter(el => /google|facebook|apple|فيسبوك|جوجل|آبل|ابل/i.test((el.innerText || '').slice(0, 80) + ' ' + (el.className || '') + ' ' + (el.getAttribute('aria-label') || '') + ' ' + (el.getAttribute('src') || ''))).map(el => ({ tag: el.tagName, text: txt(el.innerText).slice(0, 60), cls: (el.className || '').toString().slice(0, 60), src: (el.getAttribute('src') || '').slice(0, 100), h: el.getAttribute('href') })).filter(s => !s.h || !/^(\\/|https:\\/\\/www\\.rayashop)/.test(s.h)).slice(0, 10);
  const headings = Array.from(document.querySelectorAll('h1,h2,h3,h4,legend,label')).filter(vis).map(h => ({ tag: h.tagName, text: txt(h.innerText).slice(0, 80) })).slice(0, 40);
  const links = Array.from(main.querySelectorAll('a[href]')).filter(vis).map(a => ({ t: txt(a.innerText).slice(0, 60), h: a.getAttribute('href') })).filter(l => l.t).slice(0, 80);
  const buttons = Array.from(main.querySelectorAll('button')).filter(vis).map(b => ({ t: txt(b.innerText).slice(0, 40), aria: b.getAttribute('aria-label'), type: b.type, disabled: b.disabled })).filter(b => b.t || b.aria).slice(0, 30);
  const iframes = Array.from(document.querySelectorAll('iframe')).map(f => (f.src || '').slice(0, 120)).filter(Boolean);
  const maps = Array.from(document.querySelectorAll('iframe[src*=map], [class*=map], [class*=Map], #map')).map(el => ({ tag: el.tagName, cls: (el.className || '').toString().slice(0, 60), src: (el.getAttribute('src') || '').slice(0, 100) })).slice(0, 5);
  const phones = (txt(document.body.innerText).match(/\\b1\\d{4}\\b|\\+?20\\d{9,10}|0\\d{9,10}/g) || []).filter((v, i, a) => a.indexOf(v) === i).slice(0, 10);
  const tel = Array.from(document.querySelectorAll('a[href^="tel:"],a[href^="mailto:"],a[href*="wa.me"],a[href*="whatsapp"]')).map(a => ({ t: txt(a.innerText).slice(0, 40), h: a.getAttribute('href').slice(0, 100) })).filter((v, i, a) => a.findIndex(x => x.h === v.h) === i).slice(0, 10);
  return { url: location.href, title: document.title, h1: txt((document.querySelector('h1') || {}).innerText), forms, looseInputs, social, headings, links, buttons, iframes, maps, phones, tel, mainText: txt(main.innerText).slice(0, 4000) };
})()`;

async function dismissPopups(page) {
  try { const n = await page.evaluate(() => { const vis = (el) => { const r = el.getBoundingClientRect(); return r.width > 0 && r.height > 0; }; const btns = Array.from(document.querySelectorAll('button,[role=button],a')).filter(vis).filter(b => /close|إغلاق|اغلاق/i.test((b.getAttribute('aria-label') || '') + ' ' + (b.getAttribute('title') || '') + ' ' + (b.className || '')) && b.getBoundingClientRect().top > 300); btns.forEach(b => b.click()); return btns.length; }); await page.waitForTimeout(600); return n; } catch (e) { return 'dismiss failed'; }
}

export default async function ({ page, outPath, launch, log, args }) {
  const L = logger(outPath, 'support');
  const R = {};
  const pages = args.pages || [['login', '/ar/login'], ['contact', '/ar/contact'], ['stores', '/ar/stores']];
  for (const [name, path] of pages) {
    R[name] = await step(L, name, async () => {
      await load(page, L, SITE + path, { scrollSteps: 15 });
      await dismissPopups(page);
      const data = await page.evaluate(FORM_JS);
      const ex = await extract(page);
      const shots = [await shot(page, outPath, 'gap-raya-' + name + '-1440.png', true), await shot(page, outPath, 'gap-raya-' + name + '-top-1440.png')];
      let extra = null;
      if (name === 'login') {
        // find register / signup link and "create account" entry (no click to save budget unless cheap)
        extra = await page.evaluate(() => { const txt = (s) => (s || '').replace(/\s+/g, ' ').trim(); return Array.from(document.querySelectorAll('a,button')).map(a => ({ t: txt(a.innerText).slice(0, 60), h: a.getAttribute('href') })).filter(x => /حساب|تسجيل|سجل|انشاء|إنشاء|نسيت|كلمة|OTP|رمز|جديد/.test(x.t)).slice(0, 15); });
      }
      return { url: page.url(), title: data.title, h1: data.h1, data, extra, shots, vendors: ex.vendors, iframes: ex.iframes };
    }, 120000);
    await page.waitForTimeout(7000);
  }
  R.failed = hostsOf(log);
  save(outPath, 'gap-raya-support-desktop.json', R);

  // Mobile login only (one load)
  if (args.mobileLogin !== false) {
    const m = await launch({ mobile: true });
    const M = {};
    try {
      M.load = await step(L, 'm-login', () => load(m.page, L, SITE + '/ar/login', { scrollSteps: 10 }), 120000);
      M.data = await step(L, 'm-login-data', () => m.page.evaluate(FORM_JS), 30000);
      M.shots = [await shot(m.page, outPath, 'gap-raya-login-mobile.png', true), await shot(m.page, outPath, 'gap-raya-login-top-mobile.png')];
    } finally { await m.close(); }
    save(outPath, 'gap-raya-support-mobile.json', M);
  }
  return Object.fromEntries(Object.entries(R).filter(([k]) => k !== 'failed').map(([k, v]) => [k, v && v.data ? { url: v.url, h1: v.h1, forms: v.data.forms.map(f => f.fields.filter(x => x.visible).map(x => x.label || x.placeholder || x.name || x.type)), social: v.data.social.map(s => s.text || s.src || s.cls), headings: v.data.headings.map(h => h.text).slice(0, 20), tel: v.data.tel, maps: v.data.maps, extra: v.extra } : v]));
}
