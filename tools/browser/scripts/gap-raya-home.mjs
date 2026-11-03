// Homepage exploration of https://www.rayashop.com/ar at 1440 and iPhone 13. Read-only; nothing submitted.
import fs from 'node:fs';
import { SITE, logger, step, load, shot, hostsOf, extract, save } from './gap-raya-lib.mjs';

const HEADER_JS = (limit) => `(() => {
  const txt = (s) => (s || '').replace(/\\s+/g, ' ').trim();
  const vis = (el) => { const r = el.getBoundingClientRect(); return r.width > 0 && r.height > 0; };
  const els = Array.from(document.querySelectorAll('a,button,input,select,[role=button],[role=combobox]')).filter(vis).filter(el => el.getBoundingClientRect().top < ${limit});
  return els.map(el => { const r = el.getBoundingClientRect(); return { tag: el.tagName, text: txt(el.innerText).slice(0, 50) || ('[img:' + ((el.querySelector('img') || {}).alt || '') + ']') + (el.querySelector('svg') ? '[svg]' : ''), href: el.getAttribute('href'), aria: el.getAttribute('aria-label'), title: el.getAttribute('title'), placeholder: el.placeholder, cls: (el.className || '').toString().slice(0, 50), x: Math.round(r.left), y: Math.round(r.top), w: Math.round(r.width), h: Math.round(r.height) }; });
})()`;

const SECTIONS_JS = `(() => {
  const txt = (s) => (s || '').replace(/\\s+/g, ' ').trim();
  const main = document.querySelector('main') || document.body;
  const kids = Array.from(main.querySelectorAll(':scope > *, :scope > div > *, :scope > div > div > *')).filter(el => el.getBoundingClientRect().height > 60 && el.getBoundingClientRect().width > 300);
  const seen = new Set();
  return kids.map(s => { const r = s.getBoundingClientRect(); const key = Math.round(r.top + scrollY) + ':' + Math.round(r.height); if (seen.has(key)) return null; seen.add(key); return { tag: s.tagName, cls: (s.className || '').toString().slice(0, 70), id: s.id, top: Math.round(r.top + scrollY), h: Math.round(r.height), heading: txt((s.querySelector('h1,h2,h3,h4,[class*=title],[class*=Title]') || {}).innerText).slice(0, 80), links: s.querySelectorAll('a').length, imgs: s.querySelectorAll('img').length, btns: s.querySelectorAll('button').length, text: txt(s.innerText).slice(0, 160) }; }).filter(Boolean).slice(0, 90);
})()`;

const PANEL_JS = (minW, minH) => `(() => {
  const txt = (s) => (s || '').replace(/\\s+/g, ' ').trim();
  const vis = (el) => { const r = el.getBoundingClientRect(); const cs = getComputedStyle(el); return r.width > ${minW} && r.height > ${minH} && cs.visibility !== 'hidden' && cs.opacity !== '0' && cs.display !== 'none'; };
  const panels = Array.from(document.querySelectorAll('div,ul,section,nav')).filter(vis).filter(el => ['absolute', 'fixed'].includes(getComputedStyle(el).position) && el.querySelectorAll('a,li,button').length >= 3 && el.getBoundingClientRect().top < 600 && !el.closest('footer'));
  // keep outermost ones
  const outer = panels.filter(p => !panels.some(q => q !== p && q.contains(p)));
  return outer.slice(0, 3).map(p => ({ tag: p.tagName, cls: (p.className || '').toString().slice(0, 100), id: p.id, w: Math.round(p.getBoundingClientRect().width), h: Math.round(p.getBoundingClientRect().height), top: Math.round(p.getBoundingClientRect().top), headings: Array.from(p.querySelectorAll('h2,h3,h4,h5,strong,b,[class*=title],[class*=Title],[class*=head]')).map(h => txt(h.innerText).slice(0, 50)).filter(Boolean).slice(0, 30), items: Array.from(p.querySelectorAll('a,li,button')).map(a => ({ t: txt(a.innerText).slice(0, 70), h: a.getAttribute('href') })).filter(x => x.t).slice(0, 120), imgs: p.querySelectorAll('img').length, text: txt(p.innerText).slice(0, 800) }));
})()`;

export default async function ({ page, outPath, launch, log }) {
  const L = logger(outPath, 'home');
  const R = {};
  R.load = await step(L, 'load', () => load(page, L, SITE + '/ar', { scrollSteps: 45 }), 150000);
  R.desktop = await step(L, 'extract', () => extract(page), 60000);
  try { fs.writeFileSync(outPath('gap-raya-home.html'), await page.content()); } catch (e) { L('html save failed ' + e.message); }
  R.desktop.sections = await step(L, 'sections', () => page.evaluate(SECTIONS_JS), 30000);
  R.desktop.header = await step(L, 'header', () => page.evaluate(HEADER_JS(260)), 30000);
  R.shots = [await shot(page, outPath, 'gap-raya-home-1440.png', true), await shot(page, outPath, 'gap-raya-home-top-1440.png')];

  // Mega menu: hover/click first nav candidates
  R.megaMenu = await step(L, 'megamenu', async () => {
    const cands = await page.evaluate(() => {
      const txt = (s) => (s || '').replace(/\s+/g, ' ').trim();
      const vis = (el) => { const r = el.getBoundingClientRect(); return r.width > 0 && r.height > 0; };
      return Array.from(document.querySelectorAll('header a, header button, header li, nav a, nav li, nav button, [class*=menu] a, [class*=Menu] a, [class*=nav] a')).filter(vis).filter(el => el.getBoundingClientRect().top < 260 && el.getBoundingClientRect().top > 40).map(el => ({ text: txt(el.innerText).slice(0, 40), tag: el.tagName, x: Math.round(el.getBoundingClientRect().left), y: Math.round(el.getBoundingClientRect().top), w: Math.round(el.getBoundingClientRect().width), h: Math.round(el.getBoundingClientRect().height) })).filter(c => c.text && c.text.length < 40);
    });
    const uniq = []; const seen = new Set();
    for (const c of cands) { if (!seen.has(c.text)) { seen.add(c.text); uniq.push(c); } }
    const pick = uniq.find(c => /موبايل|هواتف|الهواتف|تليفون|جوال/.test(c.text)) || uniq.find(c => /الفئات|الأقسام|تسوق|كل/.test(c.text)) || uniq[1] || uniq[0];
    if (!pick) return { cands: uniq, result: 'no nav candidates' };
    await page.mouse.move(pick.x + pick.w / 2, pick.y + pick.h / 2); await page.waitForTimeout(2000);
    let panels = await page.evaluate(PANEL_JS(200, 100));
    let how = 'hover';
    if (!panels.length) { await page.mouse.click(pick.x + pick.w / 2, pick.y + pick.h / 2); await page.waitForTimeout(2000); panels = await page.evaluate(PANEL_JS(200, 100)); how = 'click'; }
    await shot(page, outPath, 'gap-raya-home-megamenu-1440.png');
    const url = page.url();
    await page.keyboard.press('Escape'); await page.mouse.move(5, 600); await page.waitForTimeout(600);
    return { cands: uniq, picked: pick, how, urlAfter: url, panels };
  }, 60000);
  if (!page.url().includes('rayashop.com/ar') || page.url() !== R.load) { L('url drifted to ' + page.url() + ' - going back'); try { await page.goBack({ waitUntil: 'domcontentloaded', timeout: 30000 }); await page.waitForTimeout(2500); } catch {} }

  // Search suggestions (type only, no submit)
  R.searchSuggest = await step(L, 'search', async () => {
    const box = page.locator('input[type=search], input[name=q], input[placeholder*="بحث"], input[placeholder*="ابحث"], input[aria-label*="بحث"], input#search').first();
    if (!(await box.count())) return 'no search input found';
    const meta = await box.evaluate(i => ({ id: i.id, name: i.name, placeholder: i.placeholder, type: i.type, autocomplete: i.autocomplete, form: i.form ? i.form.getAttribute('action') : null }));
    await box.click(); await page.waitForTimeout(800);
    const afterFocus = await page.evaluate(PANEL_JS(150, 40));
    await box.type('ايفون', { delay: 120 }); await page.waitForTimeout(4000);
    const panels = await page.evaluate(PANEL_JS(150, 40));
    await shot(page, outPath, 'gap-raya-home-search-1440.png');
    await page.keyboard.press('Escape'); await page.waitForTimeout(300);
    return { meta, afterFocus, panels };
  }, 60000);
  R.desktopFailed = hostsOf(log);
  save(outPath, 'gap-raya-home-desktop.json', R);

  await page.waitForTimeout(8000);
  // Mobile
  const m = await launch({ mobile: true });
  const M = {};
  try {
    M.load = await step(L, 'm-load', () => load(m.page, L, SITE + '/ar', { scrollSteps: 45 }), 150000);
    M.extract = await step(L, 'm-extract', () => extract(m.page), 60000);
    M.header = await step(L, 'm-header', () => m.page.evaluate(HEADER_JS(220)), 30000);
    M.shots = [await shot(m.page, outPath, 'gap-raya-home-mobile.png', true), await shot(m.page, outPath, 'gap-raya-home-top-mobile.png')];
    M.menu = await step(L, 'm-menu', async () => {
      const info = await m.page.evaluate(() => {
        const txt = (s) => (s || '').replace(/\s+/g, ' ').trim();
        const vis = (el) => { const r = el.getBoundingClientRect(); return r.width > 0 && r.height > 0; };
        return Array.from(document.querySelectorAll('button, a, [role=button], [class*=burger], [class*=hamburger], [class*=menu-toggle], [class*=nav-toggle]')).filter(vis).filter(el => el.getBoundingClientRect().top < 130).map((el, i) => ({ i, tag: el.tagName, aria: el.getAttribute('aria-label'), title: el.getAttribute('title'), cls: (el.className || '').toString().slice(0, 60), text: txt(el.innerText).slice(0, 20), href: el.getAttribute('href'), x: Math.round(el.getBoundingClientRect().left), y: Math.round(el.getBoundingClientRect().top), w: Math.round(el.getBoundingClientRect().width), h: Math.round(el.getBoundingClientRect().height) }));
      });
      const ham = info.find(x => /menu|قائمة|burger|nav|toggle/i.test((x.aria || '') + ' ' + (x.cls || '') + ' ' + (x.title || ''))) || info.find(x => x.tag === 'BUTTON' && !x.text);
      if (!ham) return { info, menu: 'no hamburger candidate' };
      await m.page.mouse.click(ham.x + ham.w / 2, ham.y + ham.h / 2); await m.page.waitForTimeout(2000);
      const menu = await m.page.evaluate(() => { const txt = (s) => (s || '').replace(/\s+/g, ' ').trim(); const vis = (el) => { const r = el.getBoundingClientRect(); const cs = getComputedStyle(el); return r.width > 150 && r.height > 150 && cs.visibility !== 'hidden' && cs.display !== 'none'; }; const panels = Array.from(document.querySelectorAll('[role=dialog],[class*=drawer],[class*=Drawer],[class*=offcanvas],[class*=sidebar],[class*=Sidebar],[class*=mobile-menu],[class*=MobileMenu],aside,nav')).filter(vis).filter(el => ['fixed', 'absolute'].includes(getComputedStyle(el).position) || el.tagName === 'NAV'); const outer = panels.filter(p => !panels.some(q => q !== p && q.contains(p))); return outer.slice(0, 2).map(p => ({ tag: p.tagName, role: p.getAttribute('role'), cls: (p.className || '').toString().slice(0, 80), w: Math.round(p.getBoundingClientRect().width), items: Array.from(p.querySelectorAll('a,button,li')).map(a => txt(a.innerText).slice(0, 50)).filter(Boolean).filter((v, i, a) => a.indexOf(v) === i).slice(0, 80), text: txt(p.innerText).slice(0, 600) })); });
      await shot(m.page, outPath, 'gap-raya-home-menu-mobile.png');
      return { clicked: ham, info, menu };
    }, 50000);
    M.failed = hostsOf(m.log);
  } finally { await m.close(); }
  save(outPath, 'gap-raya-home-mobile.json', M);
  return { desktopUrl: R.load, title: R.desktop.title, h1: R.desktop.h1, dir: R.desktop.dir, vendors: R.desktop.vendors, scripts: R.desktop.scripts, headings: (R.desktop.headings || []).length, sections: (R.desktop.sections || []).length, bodyLen: R.desktop.bodyLen, megaMenu: R.megaMenu && R.megaMenu.panels ? { how: R.megaMenu.how, picked: R.megaMenu.picked, n: R.megaMenu.panels.map(p => p.items.length) } : R.megaMenu, searchSuggest: R.searchSuggest && R.searchSuggest.panels ? { meta: R.searchSuggest.meta, n: R.searchSuggest.panels.map(p => p.items.length) } : R.searchSuggest, mobileMenu: M.menu && M.menu.menu ? (Array.isArray(M.menu.menu) ? M.menu.menu.map(p => p.items.length) : M.menu.menu) : M.menu, desktopFailed: R.desktopFailed, mobileFailed: M.failed };
}
