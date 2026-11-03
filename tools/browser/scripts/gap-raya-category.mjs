// Category listing + search suggestions + search results on rayashop.com (desktop 1440, then mobile). Read-only; nothing submitted except the search query itself (Enter in the search box).
import { SITE, logger, step, load, shot, hostsOf, extract, save } from './gap-raya-lib.mjs';

const CAT = '/ar/smartphones';

const PLP_JS = `(() => {
  const txt = (s) => (s || '').replace(/\\s+/g, ' ').trim();
  const vis = (el) => { const r = el.getBoundingClientRect(); return r.width > 0 && r.height > 0; };
  const q = (s) => Array.from(document.querySelectorAll(s)).filter(vis);
  // sidebar / filter candidates: elements whose class mentions filter/facet/layered
  const filterRoots = q('[class*=Filter],[class*=filter],[class*=facet],[class*=Facet],[class*=layered],aside').filter(el => !el.closest('footer'));
  const outer = filterRoots.filter(p => !filterRoots.some(r => r !== p && r.contains(p)));
  const filters = outer.slice(0, 4).map(f => ({ tag: f.tagName, cls: (f.className || '').toString().slice(0, 80), w: Math.round(f.getBoundingClientRect().width), x: Math.round(f.getBoundingClientRect().left), headings: Array.from(f.querySelectorAll('h2,h3,h4,h5,summary,button,[class*=title],[class*=Title],[class*=head],legend')).map(h => txt(h.innerText).slice(0, 50)).filter(Boolean).filter((v, i, a) => a.indexOf(v) === i).slice(0, 40), inputs: Array.from(f.querySelectorAll('input')).map(i => ({ type: i.type, name: i.name, value: (i.value || '').slice(0, 30), label: i.labels && i.labels[0] ? txt(i.labels[0].innerText).slice(0, 50) : (i.getAttribute('aria-label') || '') })).slice(0, 80), text: txt(f.innerText).slice(0, 1500) }));
  const sortCands = q('select, [class*=sort], [class*=Sort], [aria-label*=sort], [aria-label*=ترتيب], button').map(el => ({ tag: el.tagName, cls: (el.className || '').toString().slice(0, 60), text: txt(el.innerText).slice(0, 60), aria: el.getAttribute('aria-label'), options: el.tagName === 'SELECT' ? Array.from(el.options).map(o => txt(o.textContent)) : undefined })).filter(x => /sort|Sort|ترتيب|رتب|الأحدث|الأقل|الأعلى|السعر/.test(x.cls + ' ' + x.text + ' ' + (x.aria || ''))).slice(0, 12);
  const viewToggles = q('button,[role=button],a').map(el => ({ text: txt(el.innerText).slice(0, 30), aria: el.getAttribute('aria-label'), title: el.getAttribute('title'), cls: (el.className || '').toString().slice(0, 60) })).filter(x => /grid|list|Grid|List|عرض|شبكة|قائمة/.test(x.cls + ' ' + (x.aria || '') + ' ' + (x.title || '') + ' ' + x.text)).slice(0, 12);
  const pagination = q('[class*=pagination],[class*=Pagination],[class*=pager],[class*=loadMore],[class*=LoadMore],[class*=load-more],nav[aria-label]').map(el => ({ tag: el.tagName, cls: (el.className || '').toString().slice(0, 80), text: txt(el.innerText).slice(0, 200), links: Array.from(el.querySelectorAll('a,button')).map(a => ({ t: txt(a.innerText).slice(0, 20), h: a.getAttribute('href'), aria: a.getAttribute('aria-label') })).slice(0, 20) })).slice(0, 6);
  const countText = (txt(document.body.innerText).match(/[\\d,]+\\s*(منتج|نتيجة|عنصر|items?|products?|results?)/gi) || []).slice(0, 5);
  const breadcrumb = q('[class*=breadcrumb],[class*=Breadcrumb],nav ol,[aria-label*=breadcrumb]').map(b => txt(b.innerText).slice(0, 200)).slice(0, 2);
  const cards = q('.ProductCardPlpGrid, .ProductCardPlpList, [class^=ProductCard]').filter(c => c.getBoundingClientRect().height > 250).slice(0, 12).map(c => ({ cls: (c.className || '').toString().slice(0, 60), w: Math.round(c.getBoundingClientRect().width), h: Math.round(c.getBoundingClientRect().height), html: c.outerHTML.replace(/\\s+/g, ' ').slice(0, 4000), text: txt(c.innerText).slice(0, 400) }));
  const sticky = q('div,section,aside').map(el => { const cs = getComputedStyle(el); return { pos: cs.position, cls: (el.className || '').toString().slice(0, 60), text: txt(el.innerText).slice(0, 80), top: Math.round(el.getBoundingClientRect().top), h: Math.round(el.getBoundingClientRect().height) }; }).filter(x => (x.pos === 'sticky' || x.pos === 'fixed') && x.h > 20 && x.h < 1000).slice(0, 12);
  const topBanner = q('main img, [class*=banner] img, [class*=Banner] img').slice(0, 6).map(i => ({ alt: i.alt, w: Math.round(i.getBoundingClientRect().width), h: Math.round(i.getBoundingClientRect().height), top: Math.round(i.getBoundingClientRect().top + scrollY) }));
  const subcats = q('[class*=subcat],[class*=SubCat],[class*=category-list],[class*=CategoryChips],[class*=chips],[class*=Chips]').map(el => ({ cls: (el.className || '').toString().slice(0, 60), items: Array.from(el.querySelectorAll('a,button')).map(a => txt(a.innerText).slice(0, 40)).filter(Boolean).slice(0, 30) })).slice(0, 4);
  const footer = document.querySelector('footer');
  const footerInfo = footer ? { text: txt(footer.innerText).slice(0, 3000), inputs: Array.from(footer.querySelectorAll('input,button')).map(i => ({ tag: i.tagName, type: i.type, placeholder: i.placeholder, text: txt(i.innerText).slice(0, 40), aria: i.getAttribute('aria-label') })).slice(0, 20), headings: Array.from(footer.querySelectorAll('h2,h3,h4,h5,strong,[class*=title],[class*=Title]')).map(h => txt(h.innerText).slice(0, 50)).filter(Boolean).slice(0, 20), links: Array.from(footer.querySelectorAll('a[href]')).map(a => ({ t: txt(a.innerText).slice(0, 50) || ('[img:' + ((a.querySelector('img') || {}).alt || '') + ']'), h: a.getAttribute('href') })).slice(0, 80), imgs: Array.from(footer.querySelectorAll('img')).map(i => (i.alt || i.src.split('/').pop()).slice(0, 50)).slice(0, 30) } : null;
  return { url: location.href, title: document.title, h1: txt((document.querySelector('h1') || {}).innerText), breadcrumb, countText, filters, sortCands, viewToggles, pagination, cards, sticky, topBanner, subcats, footerInfo };
})()`;

const PANEL_JS = (minW, minH) => `(() => {
  const txt = (s) => (s || '').replace(/\\s+/g, ' ').trim();
  const vis = (el) => { const r = el.getBoundingClientRect(); const cs = getComputedStyle(el); return r.width > ${minW} && r.height > ${minH} && cs.visibility !== 'hidden' && cs.opacity !== '0' && cs.display !== 'none'; };
  const panels = Array.from(document.querySelectorAll('div,ul,section,nav')).filter(vis).filter(el => ['absolute', 'fixed'].includes(getComputedStyle(el).position) && el.querySelectorAll('a,li,button').length >= 2 && el.getBoundingClientRect().top < 700 && !el.closest('footer') && !el.closest('header.main-navigation > div:first-child'));
  const outer = panels.filter(p => !panels.some(q => q !== p && q.contains(p)));
  return outer.slice(0, 4).map(p => ({ tag: p.tagName, cls: (p.className || '').toString().slice(0, 100), id: p.id, w: Math.round(p.getBoundingClientRect().width), h: Math.round(p.getBoundingClientRect().height), top: Math.round(p.getBoundingClientRect().top), left: Math.round(p.getBoundingClientRect().left), headings: Array.from(p.querySelectorAll('h2,h3,h4,h5,strong,b,[class*=title],[class*=Title],[class*=head]')).map(h => txt(h.innerText).slice(0, 50)).filter(Boolean).slice(0, 30), items: Array.from(p.querySelectorAll('a,li,button')).map(a => ({ t: txt(a.innerText).slice(0, 90), h: a.getAttribute('href') })).filter(x => x.t).slice(0, 60), imgs: p.querySelectorAll('img').length, text: txt(p.innerText).slice(0, 1000) }));
})()`;

async function dismissPopups(page) {
  try {
    // promo popup close (×) and push-notification prompt are browser-level; close any visible close buttons near bottom-right
    const closed = await page.evaluate(() => {
      const vis = (el) => { const r = el.getBoundingClientRect(); return r.width > 0 && r.height > 0; };
      const btns = Array.from(document.querySelectorAll('button,[role=button],a')).filter(vis).filter(b => /close|إغلاق|اغلاق/i.test((b.getAttribute('aria-label') || '') + ' ' + (b.getAttribute('title') || '') + ' ' + (b.className || '')) && b.getBoundingClientRect().top > 300);
      btns.forEach(b => b.click());
      return btns.map(b => (b.getAttribute('aria-label') || b.getAttribute('title') || b.className.toString().slice(0, 40)));
    });
    await page.waitForTimeout(600);
    return closed;
  } catch (e) { return 'dismiss failed ' + e.message; }
}

export default async function ({ page, outPath, launch, log }) {
  const L = logger(outPath, 'category');
  const R = {};
  R.load = await step(L, 'load', () => load(page, L, SITE + CAT, { scrollSteps: 30 }), 150000);
  R.dismissed = await dismissPopups(page);
  R.extract = await step(L, 'extract', () => extract(page), 60000);
  R.plp = await step(L, 'plp', () => page.evaluate(PLP_JS), 60000);
  R.shots = [await shot(page, outPath, 'gap-raya-category-1440.png', true), await shot(page, outPath, 'gap-raya-category-top-1440.png')];

  // Sort dropdown
  R.sort = await step(L, 'sort', async () => {
    const cand = page.locator('button, [role=button], div').filter({ hasText: /ترتيب|رتب حسب|الترتيب/ }).last();
    if (!(await cand.count())) return 'no sort trigger text';
    const bb = await cand.boundingBox(); if (!bb) return 'sort trigger not visible';
    await page.mouse.click(bb.x + bb.width / 2, bb.y + bb.height / 2); await page.waitForTimeout(1200);
    const panels = await page.evaluate(PANEL_JS(100, 40));
    const opts = await page.evaluate(() => { const txt = (s) => (s || '').replace(/\s+/g, ' ').trim(); return Array.from(document.querySelectorAll('[role=option],[role=menuitem],[role=listbox] li, [role=radio], select option')).map(o => txt(o.innerText || o.textContent).slice(0, 50)).filter(Boolean).slice(0, 30); });
    await shot(page, outPath, 'gap-raya-category-sort-1440.png');
    await page.keyboard.press('Escape'); await page.waitForTimeout(400);
    return { trigger: bb, panels, opts };
  }, 40000);

  // Filter interaction: click a brand/price filter header to expand, then capture
  R.filterOpen = await step(L, 'filter-open', async () => {
    const data = await page.evaluate(() => {
      const txt = (s) => (s || '').replace(/\s+/g, ' ').trim();
      const vis = (el) => { const r = el.getBoundingClientRect(); return r.width > 0 && r.height > 0; };
      const els = Array.from(document.querySelectorAll('aside button, aside summary, aside [class*=title], aside h3, aside h4, [class*=Filter] button, [class*=filter] button, [class*=Filter] h3, [class*=Filter] h4, [class*=Filter] summary')).filter(vis);
      return els.map(el => ({ text: txt(el.innerText).slice(0, 50), tag: el.tagName, x: Math.round(el.getBoundingClientRect().left + el.getBoundingClientRect().width / 2), y: Math.round(el.getBoundingClientRect().top + el.getBoundingClientRect().height / 2), expanded: el.getAttribute('aria-expanded') })).filter(x => x.text).slice(0, 40);
    });
    return data;
  }, 30000);

  // Search suggestions: type in header search (no submit yet)
  R.searchSuggest = await step(L, 'search', async () => {
    const box = page.locator('input[aria-label="Search Products"]').first();
    if (!(await box.count())) return 'no search input';
    const meta = await box.evaluate(i => ({ id: i.id, name: i.name, placeholder: i.placeholder, type: i.type, autocomplete: i.autocomplete, form: i.form ? i.form.getAttribute('action') : null, inputmode: i.inputMode }));
    await box.click(); await page.waitForTimeout(1000);
    const afterFocus = await page.evaluate(PANEL_JS(150, 40));
    await shot(page, outPath, 'gap-raya-search-focus-1440.png');
    await box.type('ايفون', { delay: 130 }); await page.waitForTimeout(4500);
    const panels = await page.evaluate(PANEL_JS(150, 40));
    await shot(page, outPath, 'gap-raya-search-suggest-1440.png');
    return { meta, afterFocus, panels };
  }, 60000);

  // Submit search via Enter -> results page
  R.searchResults = await step(L, 'search-results', async () => {
    const box = page.locator('input[aria-label="Search Products"]').first();
    await box.press('Enter');
    try { await page.waitForURL(u => /search|q=|query|catalogsearch/.test(u.toString()), { timeout: 30000 }); } catch {}
    try { await page.waitForLoadState('load', { timeout: 30000 }); } catch {}
    await page.waitForTimeout(4000);
    try { await page.evaluate(async () => { for (let y = 0; y < 3000; y += 600) { scrollTo(0, y); await new Promise(r => setTimeout(r, 150)); } scrollTo(0, 0); }); } catch {}
    await page.waitForTimeout(1000);
    await dismissPopups(page);
    const plp = await page.evaluate(PLP_JS);
    const ex = await extract(page);
    const shots = [await shot(page, outPath, 'gap-raya-search-1440.png', true), await shot(page, outPath, 'gap-raya-search-top-1440.png')];
    return { url: page.url(), title: ex.title, h1: ex.h1, headings: ex.headings.slice(0, 30), countText: plp.countText, filters: plp.filters.map(f => ({ headings: f.headings, text: f.text.slice(0, 600) })), sortCands: plp.sortCands, pagination: plp.pagination, cards: plp.cards.slice(0, 3).map(c => c.text), bodyText: ex.bodyText.slice(0, 2500), shots };
  }, 90000);
  R.desktopFailed = hostsOf(log);
  save(outPath, 'gap-raya-category-desktop.json', R);

  await page.waitForTimeout(8000);
  // Mobile
  const m = await launch({ mobile: true });
  const M = {};
  try {
    M.load = await step(L, 'm-load', () => load(m.page, L, SITE + CAT, { scrollSteps: 25 }), 150000);
    M.dismissed = await dismissPopups(m.page);
    M.plp = await step(L, 'm-plp', () => m.page.evaluate(PLP_JS), 60000);
    M.shots = [await shot(m.page, outPath, 'gap-raya-category-mobile.png', true), await shot(m.page, outPath, 'gap-raya-category-top-mobile.png')];
    M.filterSheet = await step(L, 'm-filter', async () => {
      const cands = await m.page.evaluate(() => {
        const txt = (s) => (s || '').replace(/\s+/g, ' ').trim();
        const vis = (el) => { const r = el.getBoundingClientRect(); return r.width > 0 && r.height > 0; };
        return Array.from(document.querySelectorAll('button,[role=button],a')).filter(vis).map(el => ({ text: txt(el.innerText).slice(0, 40), aria: el.getAttribute('aria-label'), cls: (el.className || '').toString().slice(0, 50), x: Math.round(el.getBoundingClientRect().left + el.getBoundingClientRect().width / 2), y: Math.round(el.getBoundingClientRect().top + el.getBoundingClientRect().height / 2) })).filter(x => /فلتر|تصفية|فلاتر|filter|Filter|ترتيب|sort/i.test(x.text + ' ' + (x.aria || '') + ' ' + x.cls));
      });
      const f = cands.find(c => /فلتر|تصفية|فلاتر|filter/i.test(c.text + ' ' + (c.aria || '') + ' ' + c.cls));
      if (!f) return { cands, result: 'no filter trigger' };
      await m.page.mouse.click(f.x, f.y); await m.page.waitForTimeout(1800);
      const sheet = await m.page.evaluate(() => { const txt = (s) => (s || '').replace(/\s+/g, ' ').trim(); const vis = (el) => { const r = el.getBoundingClientRect(); const cs = getComputedStyle(el); return r.width > 200 && r.height > 200 && cs.visibility !== 'hidden' && cs.display !== 'none'; }; const panels = Array.from(document.querySelectorAll('[role=dialog],[class*=drawer],[class*=Drawer],[class*=sheet],[class*=Sheet],[class*=modal],[class*=Modal],aside,div')).filter(vis).filter(el => ['fixed'].includes(getComputedStyle(el).position)); const outer = panels.filter(p => !panels.some(q => q !== p && q.contains(p))); return outer.slice(0, 2).map(p => ({ tag: p.tagName, cls: (p.className || '').toString().slice(0, 80), h: Math.round(p.getBoundingClientRect().height), headings: Array.from(p.querySelectorAll('h2,h3,h4,h5,summary,button,[class*=title],[class*=Title],legend')).map(h => txt(h.innerText).slice(0, 50)).filter(Boolean).filter((v, i, a) => a.indexOf(v) === i).slice(0, 40), text: txt(p.innerText).slice(0, 1200) })); });
      await shot(m.page, outPath, 'gap-raya-category-filters-mobile.png');
      return { cands, clicked: f, sheet };
    }, 50000);
    M.failed = hostsOf(m.log);
  } finally { await m.close(); }
  save(outPath, 'gap-raya-category-mobile.json', M);
  return { url: R.load, h1: R.plp && R.plp.h1, count: R.plp && R.plp.countText, filters: R.plp && R.plp.filters && R.plp.filters.map(f => f.headings), sort: R.sort && R.sort.opts, sortPanels: R.sort && R.sort.panels && R.sort.panels.map(p => p.items.map(i => i.t)), pagination: R.plp && R.plp.pagination && R.plp.pagination.map(p => p.text), suggest: R.searchSuggest && R.searchSuggest.panels ? R.searchSuggest.panels.map(p => ({ n: p.items.length, text: p.text.slice(0, 300) })) : R.searchSuggest, results: R.searchResults && { url: R.searchResults.url, h1: R.searchResults.h1, count: R.searchResults.countText }, mobileFilter: M.filterSheet && M.filterSheet.sheet ? M.filterSheet.sheet.map(s => s.headings) : M.filterSheet, desktopFailed: R.desktopFailed };
}
