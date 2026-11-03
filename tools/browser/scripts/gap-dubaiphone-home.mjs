// Homepage exploration of https://www.dubaiphone.net/ at 1440 and iPhone 13. Read-only; nothing submitted.
import { SITE, logger, step, load, shot, hostsOf, extract, save } from './gap-dubaiphone-lib.mjs';

export default async function ({ page, outPath, launch, log }) {
  const L = logger(outPath, 'home');
  const R = {};
  R.load = await step(L, 'load', () => load(page, L, SITE + '/', { scrollSteps: 40 }), 120000);
  R.desktop = await step(L, 'extract', () => extract(page), 60000);
  R.desktop.sections = await step(L, 'sections', () => page.evaluate(() => {
    const txt = (s) => (s || '').replace(/\s+/g, ' ').trim();
    const main = document.querySelector('main') || document.body;
    const kids = Array.from(main.querySelectorAll(':scope > *, :scope > div > *')).filter(el => el.getBoundingClientRect().height > 60);
    return kids.map(s => { const r = s.getBoundingClientRect(); return { tag: s.tagName, top: Math.round(r.top + scrollY), h: Math.round(r.height), heading: txt((s.querySelector('h1,h2,h3') || {}).innerText).slice(0, 80), links: s.querySelectorAll('a').length, imgs: s.querySelectorAll('img').length, cards: s.querySelectorAll('article').length, carousel: !!s.querySelector('[data-slot=carousel-item]'), text: txt(s.innerText).slice(0, 140) }; }).slice(0, 80);
  }), 30000);
  R.desktop.header = await step(L, 'header', () => page.evaluate(() => {
    const txt = (s) => (s || '').replace(/\s+/g, ' ').trim();
    const vis = (el) => { const r = el.getBoundingClientRect(); return r.width > 0 && r.height > 0; };
    // everything above 220px from top
    const els = Array.from(document.querySelectorAll('a,button,input,select,[role=combobox]')).filter(vis).filter(el => el.getBoundingClientRect().top < 230);
    return els.map(el => { const r = el.getBoundingClientRect(); return { tag: el.tagName, text: txt(el.innerText).slice(0, 50) || ('[img:' + ((el.querySelector('img') || {}).alt || '') + ']'), href: el.getAttribute('href'), aria: el.getAttribute('aria-label'), placeholder: el.placeholder, x: Math.round(r.left), y: Math.round(r.top), w: Math.round(r.width), h: Math.round(r.height) }; });
  }), 30000);
  R.shots = [await shot(page, outPath, 'gap-dubaiphone-home-1440.png', true), await shot(page, outPath, 'gap-dubaiphone-home-top-1440.png')];

  // Mega menu hover
  R.megaMenu = await step(L, 'megamenu', async () => {
    const trig = page.locator('button, a').filter({ hasText: 'موبايلات و تابلت' }).first();
    if (!(await trig.count())) return 'trigger not found';
    await trig.hover(); await page.waitForTimeout(1800);
    const data = await page.evaluate(() => {
      const txt = (s) => (s || '').replace(/\s+/g, ' ').trim();
      const vis = (el) => { const r = el.getBoundingClientRect(); const cs = getComputedStyle(el); return r.width > 200 && r.height > 120 && cs.visibility !== 'hidden' && cs.opacity !== '0' && cs.display !== 'none'; };
      const panels = Array.from(document.querySelectorAll('[data-state=open], [role=menu], [aria-expanded=true] ~ *, div')).filter(vis).filter(el => ['absolute', 'fixed'].includes(getComputedStyle(el).position) && el.querySelectorAll('a').length >= 6 && el.getBoundingClientRect().top < 500 && !el.closest('footer'));
      return panels.slice(0, 2).map(p => ({ cls: (p.className || '').toString().slice(0, 80), w: Math.round(p.getBoundingClientRect().width), h: Math.round(p.getBoundingClientRect().height), headings: Array.from(p.querySelectorAll('h2,h3,h4,strong,b,[class*=title]')).map(h => txt(h.innerText).slice(0, 50)).filter(Boolean).slice(0, 25), links: Array.from(p.querySelectorAll('a')).map(a => ({ t: txt(a.innerText).slice(0, 50), h: a.getAttribute('href') })).filter(x => x.t).slice(0, 90), imgs: p.querySelectorAll('img').length }));
    });
    await shot(page, outPath, 'gap-dubaiphone-home-megamenu-1440.png');
    await page.mouse.move(5, 500); await page.waitForTimeout(600);
    return data;
  }, 40000);

  // "كل الفئات" dropdown next to search
  R.allCats = await step(L, 'allcats', async () => {
    const b = page.locator('button, [role=combobox], div').filter({ hasText: /^كل الفئات$/ }).first();
    if (!(await b.count())) return 'not found';
    await b.click(); await page.waitForTimeout(1200);
    const d = await page.evaluate(() => { const txt = (s) => (s || '').replace(/\s+/g, ' ').trim(); const opts = Array.from(document.querySelectorAll('[role=option],[role=menuitem],[role=listbox] *,[data-state=open] [role=option]')).map(o => txt(o.innerText).slice(0, 40)).filter(Boolean); return Array.from(new Set(opts)).slice(0, 40); });
    await shot(page, outPath, 'gap-dubaiphone-home-allcats-1440.png');
    await page.keyboard.press('Escape'); await page.waitForTimeout(400);
    return d;
  }, 30000);

  // Search suggestions (type only, no submit)
  R.searchSuggest = await step(L, 'search', async () => {
    const box = page.locator('#default-search');
    if (!(await box.count())) return 'no #default-search';
    await box.click(); await box.type('ايفون', { delay: 110 }); await page.waitForTimeout(3500);
    const d = await page.evaluate(() => {
      const txt = (s) => (s || '').replace(/\s+/g, ' ').trim();
      const vis = (el) => { const r = el.getBoundingClientRect(); const cs = getComputedStyle(el); return r.width > 150 && r.height > 40 && cs.visibility !== 'hidden' && cs.display !== 'none'; };
      const box = document.getElementById('default-search'); const bb = box.getBoundingClientRect();
      const panels = Array.from(document.querySelectorAll('div,ul,section')).filter(vis).filter(el => { const cs = getComputedStyle(el); const r = el.getBoundingClientRect(); return ['absolute', 'fixed'].includes(cs.position) && r.top >= bb.bottom - 5 && r.top < bb.bottom + 120 && el.querySelectorAll('a,li,button').length >= 2; });
      return panels.slice(0, 3).map(p => ({ cls: (p.className || '').toString().slice(0, 100), role: p.getAttribute('role'), w: Math.round(p.getBoundingClientRect().width), h: Math.round(p.getBoundingClientRect().height), headings: Array.from(p.querySelectorAll('h2,h3,h4,strong,b,[class*=title],[class*=head]')).map(h => txt(h.innerText).slice(0, 50)).filter(Boolean).slice(0, 10), items: Array.from(p.querySelectorAll('a,li,button')).map(a => ({ t: txt(a.innerText).slice(0, 100), h: a.getAttribute('href') })).filter(x => x.t).slice(0, 25), imgs: p.querySelectorAll('img').length, text: txt(p.innerText).slice(0, 600) }));
    });
    await shot(page, outPath, 'gap-dubaiphone-home-search-1440.png');
    await page.keyboard.press('Escape'); await page.waitForTimeout(300);
    return d;
  }, 40000);
  R.desktopFailed = hostsOf(log);
  save(outPath, 'gap-dubaiphone-home-desktop.json', R);

  // Mobile
  const m = await launch({ mobile: true });
  const M = {};
  try {
    M.load = await step(L, 'm-load', () => load(m.page, L, SITE + '/', { scrollSteps: 40 }), 120000);
    M.extract = await step(L, 'm-extract', () => extract(m.page), 60000);
    M.header = await step(L, 'm-header', () => m.page.evaluate(() => {
      const txt = (s) => (s || '').replace(/\s+/g, ' ').trim();
      const vis = (el) => { const r = el.getBoundingClientRect(); return r.width > 0 && r.height > 0; };
      const els = Array.from(document.querySelectorAll('a,button,input')).filter(vis).filter(el => el.getBoundingClientRect().top < 200);
      return els.map(el => { const r = el.getBoundingClientRect(); return { tag: el.tagName, text: txt(el.innerText).slice(0, 40) || ('[img:' + ((el.querySelector('img') || {}).alt || '') + ']'), href: el.getAttribute('href'), aria: el.getAttribute('aria-label'), placeholder: el.placeholder, x: Math.round(r.left), y: Math.round(r.top), w: Math.round(r.width), h: Math.round(r.height) }; });
    }), 30000);
    M.shots = [await shot(m.page, outPath, 'gap-dubaiphone-home-mobile.png', true), await shot(m.page, outPath, 'gap-dubaiphone-home-top-mobile.png')];
    M.menu = await step(L, 'm-menu', async () => {
      const cands = m.page.locator('header button, button[aria-label], nav button');
      const n = await cands.count(); const info = [];
      for (let i = 0; i < Math.min(n, 12); i++) { const c = cands.nth(i); const bb = await c.boundingBox(); if (!bb || bb.y > 120) continue; info.push({ i, aria: await c.getAttribute('aria-label'), text: (await c.innerText()).trim().slice(0, 20), x: Math.round(bb.x), y: Math.round(bb.y) }); }
      const ham = info.find(x => /menu|قائمة|burger/i.test(x.aria || '')) || info[0];
      if (!ham) return { info, menu: 'no header button' };
      await cands.nth(ham.i).click(); await m.page.waitForTimeout(1500);
      const menu = await m.page.evaluate(() => { const txt = (s) => (s || '').replace(/\s+/g, ' ').trim(); const vis = (el) => { const r = el.getBoundingClientRect(); const cs = getComputedStyle(el); return r.width > 150 && r.height > 150 && cs.visibility !== 'hidden' && cs.display !== 'none'; }; const panels = Array.from(document.querySelectorAll('[role=dialog],[data-state=open],aside,nav')).filter(vis); return panels.slice(0, 2).map(p => ({ tag: p.tagName, role: p.getAttribute('role'), cls: (p.className || '').toString().slice(0, 80), items: Array.from(p.querySelectorAll('a,button')).map(a => txt(a.innerText).slice(0, 50)).filter(Boolean).slice(0, 60), text: txt(p.innerText).slice(0, 400) })); });
      await shot(m.page, outPath, 'gap-dubaiphone-home-menu-mobile.png');
      return { clicked: ham, info, menu };
    }, 40000);
    M.failed = hostsOf(m.log);
  } finally { await m.close(); }
  save(outPath, 'gap-dubaiphone-home-mobile.json', M);
  return { desktopH1: R.desktop.h1, desktopHeadings: (R.desktop.headings || []).length, sections: (R.desktop.sections || []).length, megaMenu: Array.isArray(R.megaMenu) ? R.megaMenu.map(p => p.links.length) : R.megaMenu, allCats: R.allCats, searchSuggest: Array.isArray(R.searchSuggest) ? R.searchSuggest.map(p => p.items.length) : R.searchSuggest, mobileMenu: M.menu && M.menu.menu ? M.menu.menu.map(p => p.items.length) : M.menu, desktopFailed: R.desktopFailed, mobileFailed: M.failed };
}
