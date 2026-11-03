// Support entry points (store locator, order tracking, help center) + homepage at 390px width. Read-only; no forms submitted.
import { SITE, logger, step, load, shot, hostsOf, extract, save } from './gap-dubaiphone-lib.mjs';

const PAGE = `(() => {
  const txt = (s) => (s || '').replace(/\\s+/g, ' ').trim();
  const vis = (el) => { const r = el.getBoundingClientRect(); return r.width > 0 && r.height > 0; };
  const main = document.querySelector('main') || document.body;
  return {
    title: document.title, h1: txt((main.querySelector('h1') || {}).innerText), lang: document.documentElement.lang,
    text: txt(main.innerText).slice(0, 5000),
    headings: Array.from(main.querySelectorAll('h1,h2,h3,h4')).filter(vis).map(h => ({ tag: h.tagName, t: txt(h.innerText).slice(0, 80) })).filter(x => x.t).slice(0, 80),
    inputs: Array.from(main.querySelectorAll('input,select,textarea')).map(i => ({ tag: i.tagName, type: i.type, name: i.name, id: i.id, placeholder: i.placeholder, required: i.required, visible: vis(i), label: (i.labels && i.labels[0]) ? txt(i.labels[0].innerText).slice(0, 60) : null, aria: i.getAttribute('aria-label') })).slice(0, 40),
    buttons: Array.from(main.querySelectorAll('button,[role=combobox],[role=tab]')).filter(vis).map(b => ({ t: txt(b.innerText).slice(0, 50) || b.getAttribute('aria-label') || '[icon]', role: b.getAttribute('role'), disabled: b.disabled })).slice(0, 60),
    links: Array.from(main.querySelectorAll('a[href]')).filter(vis).map(a => ({ t: txt(a.innerText).slice(0, 50) || ('[img:' + ((a.querySelector('img') || {}).alt || '') + ']'), h: a.getAttribute('href') })).slice(0, 120),
    iframes: Array.from(document.querySelectorAll('iframe')).map(f => (f.src || '').slice(0, 120)),
    maps: !!document.querySelector('[class*=map], [id*=map], iframe[src*="google.com/maps"], canvas'),
    imgs: Array.from(main.querySelectorAll('img')).filter(vis).length,
    accordions: Array.from(main.querySelectorAll('[data-slot=accordion-trigger],summary')).map(a => txt(a.innerText).slice(0, 100)).slice(0, 60)
  };
})()`;

export default async function ({ page, outPath, launch, log }) {
  const L = logger(outPath, 'support');
  const out = {};
  const pages = [
    ['storelocator', '/store-locator'],
    ['ordertracking', '/order-tracking'],
    ['support', '/support'],
  ];
  let first = true;
  for (const [name, path] of pages) {
    if (!first) await page.waitForTimeout(12000);
    first = false;
    const P = {};
    P.load = await step(L, name + '-load', () => load(page, L, SITE + path, { scrollSteps: 15 }), 120000);
    P.extract = await step(L, name + '-extract', () => extract(page), 60000);
    P.page = await step(L, name + '-page', () => page.evaluate(PAGE), 60000);
    P.shots = [await shot(page, outPath, 'gap-dubaiphone-' + name + '-1440.png', true), await shot(page, outPath, 'gap-dubaiphone-' + name + '-top-1440.png')];
    if (name === 'support') {
      P.firstAccordion = await step(L, 'support-acc', async () => { const t = page.locator('main [data-slot=accordion-trigger], main summary').first(); if (!(await t.count())) return 'none'; await t.scrollIntoViewIfNeeded(); await t.click({ timeout: 6000 }); await page.waitForTimeout(800); const d = await t.evaluate(el => { const id = el.getAttribute('aria-controls'); const c = id ? document.getElementById(id) : el.parentElement; return (c ? c.innerText : '').replace(/\s+/g, ' ').slice(0, 500); }); await shot(page, outPath, 'gap-dubaiphone-support-faq-1440.png'); return d; }, 30000);
    }
    if (name === 'storelocator') {
      P.filters = await step(L, 'store-filters', async () => { const b = page.locator('main button, main [role=combobox]').first(); if (!(await b.count())) return 'none'; const t = (await b.innerText()).trim(); await b.click({ timeout: 6000 }).catch(() => {}); await page.waitForTimeout(1000); const o = await page.evaluate(() => Array.from(document.querySelectorAll('[role=option],[role=menuitem]')).map(x => (x.innerText || '').trim()).filter(Boolean).slice(0, 40)); await page.keyboard.press('Escape'); return { trigger: t, options: o }; }, 20000);
    }
    P.failed = hostsOf(log);
    out[name] = P;
    save(outPath, 'gap-dubaiphone-' + name + '.json', P);
  }

  // Homepage at 390px width (desktop UA; iPhone UA emulation was blocked by Vercel's checkpoint)
  await page.waitForTimeout(12000);
  const m = await launch({ width: 390, height: 844 });
  const M = {};
  try {
    M.load = await step(L, 'm-home-load', () => load(m.page, L, SITE + '/', { scrollSteps: 40 }), 120000);
    M.extract = await step(L, 'm-home-extract', () => extract(m.page), 60000);
    M.sections = await step(L, 'm-home-sections', () => m.page.evaluate(() => { const txt = (s) => (s || '').replace(/\s+/g, ' ').trim(); const main = document.querySelector('main') || document.body; return Array.from(main.querySelectorAll(':scope > *, :scope > div > *')).filter(el => el.getBoundingClientRect().height > 60).map(s => { const r = s.getBoundingClientRect(); return { top: Math.round(r.top + scrollY), h: Math.round(r.height), heading: txt((s.querySelector('h1,h2,h3') || {}).innerText).slice(0, 60), cards: s.querySelectorAll('article').length, carousel: !!s.querySelector('[data-slot=carousel-item]'), text: txt(s.innerText).slice(0, 100) }; }).slice(0, 60); }), 30000);
    M.shots = [await shot(m.page, outPath, 'gap-dubaiphone-home-mobile.png', true), await shot(m.page, outPath, 'gap-dubaiphone-home-top-mobile.png')];
    M.more = await step(L, 'm-more', async () => { const b = m.page.locator('button').filter({ hasText: /المزيد/ }).first(); if (!(await b.count())) return 'none'; await b.click({ timeout: 6000 }); await m.page.waitForTimeout(1500); const d = await m.page.evaluate(() => { const txt = (s) => (s || '').replace(/\s+/g, ' ').trim(); const vis = (el) => { const r = el.getBoundingClientRect(); const cs = getComputedStyle(el); return r.width > 150 && r.height > 100 && cs.visibility !== 'hidden' && cs.display !== 'none'; }; return Array.from(document.querySelectorAll('[role=dialog],[data-state=open][data-slot*=sheet],[data-state=open][data-slot*=drawer]')).filter(vis).map(p => ({ role: p.getAttribute('role'), items: Array.from(p.querySelectorAll('a,button')).map(a => ({ t: txt(a.innerText).slice(0, 50), h: a.getAttribute('href') })).filter(x => x.t).slice(0, 60), text: txt(p.innerText).slice(0, 600) })); }); await shot(m.page, outPath, 'gap-dubaiphone-home-more-mobile.png'); await m.page.keyboard.press('Escape'); return d; }, 30000);
    M.shop = await step(L, 'm-shop', async () => { const b = m.page.locator('button').filter({ hasText: /تسوق/ }).first(); if (!(await b.count())) return 'none'; await b.click({ timeout: 6000 }); await m.page.waitForTimeout(1500); const d = await m.page.evaluate(() => { const txt = (s) => (s || '').replace(/\s+/g, ' ').trim(); const vis = (el) => { const r = el.getBoundingClientRect(); const cs = getComputedStyle(el); return r.width > 150 && r.height > 100 && cs.visibility !== 'hidden' && cs.display !== 'none'; }; return { url: location.href, dialogs: Array.from(document.querySelectorAll('[role=dialog],[data-state=open][data-slot*=sheet],[data-state=open][data-slot*=drawer]')).filter(vis).map(p => ({ role: p.getAttribute('role'), items: Array.from(p.querySelectorAll('a,button')).map(a => ({ t: txt(a.innerText).slice(0, 50), h: a.getAttribute('href') })).filter(x => x.t).slice(0, 80), text: txt(p.innerText).slice(0, 600) })) }; }); await shot(m.page, outPath, 'gap-dubaiphone-home-shop-mobile.png'); await m.page.keyboard.press('Escape'); return d; }, 30000);
    M.failed = hostsOf(m.log);
  } finally { await m.close(); }
  save(outPath, 'gap-dubaiphone-home-mobile.json', M);
  return { pages: Object.fromEntries(Object.entries(out).map(([k, v]) => [k, { url: v.load, title: v.page && v.page.title, h1: v.page && v.page.h1, inputs: v.page && v.page.inputs.length, iframes: v.page && v.page.iframes.length }])), mobileHome: { title: M.extract && M.extract.title, sections: (M.sections || []).length, more: Array.isArray(M.more) ? M.more.length : M.more, shop: M.shop && (M.shop.url || M.shop) , failed: M.failed } };
}
