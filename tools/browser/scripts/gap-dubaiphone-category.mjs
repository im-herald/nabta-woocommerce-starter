// Category listing + search results + mega menu on https://www.dubaiphone.net (read-only).
import { SITE, logger, step, load, shot, hostsOf, extract, save } from './gap-dubaiphone-lib.mjs';

const LISTING = `(() => {
  const txt = (s) => (s || '').replace(/\\s+/g, ' ').trim();
  const vis = (el) => { const r = el.getBoundingClientRect(); return r.width > 0 && r.height > 0; };
  const cards = Array.from(document.querySelectorAll('article.nf-product-card')).filter(vis);
  const cardInfo = cards.slice(0, 8).map(c => ({
    title: txt((c.querySelector('h3,h2,[class*=title]') || {}).innerText).slice(0, 90),
    badge: txt((c.querySelector('.dp-promo-badge') || {}).innerText),
    allText: txt(c.innerText).slice(0, 300),
    prices: Array.from(c.querySelectorAll('[class*=tabular-nums],[class*=line-through],del,s')).map(p => ({ cls: (p.className || '').toString().slice(0, 50), t: txt(p.innerText) })).filter(x => x.t).slice(0, 6),
    morph: Array.from(c.querySelectorAll('.morph-container .text')).map(t => txt(t.innerText)).filter(Boolean),
    buttons: Array.from(c.querySelectorAll('button')).map(b => txt(b.innerText).slice(0, 30) || b.getAttribute('aria-label') || b.className.toString().slice(0, 40)),
    imgs: c.querySelectorAll('img').length, w: Math.round(c.getBoundingClientRect().width), h: Math.round(c.getBoundingClientRect().height),
    icons: Array.from(c.querySelectorAll('svg')).map(s => s.getAttribute('aria-label') || (s.className.baseVal || '').slice(0, 30)).slice(0, 6)
  }));
  // Grid geometry
  const xs = Array.from(new Set(cards.slice(0, 12).map(c => Math.round(c.getBoundingClientRect().left)))).sort((a, b) => a - b);
  // Filters: look for checkboxes / radios / sliders / labels in an aside or filter container
  const aside = document.querySelector('aside') || Array.from(document.querySelectorAll('div')).find(d => /filter|facet/i.test(d.className || '')) || null;
  const checks = Array.from(document.querySelectorAll('input[type=checkbox],[role=checkbox],input[type=radio],[role=radio],input[type=range],[role=slider]')).filter(vis).map(i => ({ type: i.type || i.getAttribute('role'), name: i.name, label: (i.labels && i.labels[0]) ? txt(i.labels[0].innerText).slice(0, 50) : txt((i.closest('label') || i.parentElement || {}).innerText).slice(0, 50), aria: i.getAttribute('aria-label'), min: i.min, max: i.max, val: i.value || i.getAttribute('aria-valuenow') })).slice(0, 80);
  const accTriggers = Array.from(document.querySelectorAll('[data-slot=accordion-trigger],button[aria-expanded],summary')).filter(vis).map(b => ({ t: txt(b.innerText).slice(0, 50), state: b.getAttribute('data-state') || b.getAttribute('aria-expanded'), top: Math.round(b.getBoundingClientRect().top + scrollY), left: Math.round(b.getBoundingClientRect().left) })).slice(0, 60);
  const selects = Array.from(document.querySelectorAll('select,[role=combobox],button[aria-haspopup]')).filter(vis).map(s => ({ tag: s.tagName, text: txt(s.innerText).slice(0, 50), aria: s.getAttribute('aria-label'), opts: s.tagName === 'SELECT' ? Array.from(s.options).map(o => o.text) : null, top: Math.round(s.getBoundingClientRect().top + scrollY) })).slice(0, 20);
  const asideText = aside ? txt(aside.innerText).slice(0, 1500) : null;
  const pag = Array.from(document.querySelectorAll('nav[aria-label*=pag i],[class*=pagination],[class*=Pagination],a[rel=next],button')).filter(vis).map(p => ({ tag: p.tagName, cls: (p.className || '').toString().slice(0, 50), t: txt(p.innerText).slice(0, 40), top: Math.round(p.getBoundingClientRect().top + scrollY) })).filter(p => /صفح|التالي|السابق|المزيد|تحميل|عرض|load|more|next|page|\\d+$/i.test(p.t) || /pagin/i.test(p.cls)).slice(0, 20);
  const countText = (txt(document.body.innerText).match(/[\\d,]+\\s*(منتج|نتيجة|عنصر|items?|results?|products?)/) || [])[0];
  const breadcrumb = txt((document.querySelector('nav[aria-label*=bread i],[class*=breadcrumb],ol') || {}).innerText).slice(0, 200);
  const viewToggles = Array.from(document.querySelectorAll('button[aria-label*=grid i],button[aria-label*=list i],button[aria-label*=عرض],button[aria-label*=شبك],button[aria-label*=قائمة]')).map(b => b.getAttribute('aria-label'));
  const chips = Array.from(document.querySelectorAll('[class*=chip],[class*=tag],[class*=pill]')).filter(vis).map(c => txt(c.innerText).slice(0, 30)).filter(Boolean).slice(0, 30);
  return { cardCount: cards.length, cols: xs.length, cardInfo, checks, accTriggers, selects, asideText, pag, countText, breadcrumb, viewToggles, chips, h1: txt((document.querySelector('h1') || {}).innerText), hasAside: !!aside };
})()`;

export default async function ({ page, outPath, launch, log }) {
  const L = logger(outPath, 'category');
  const R = {};
  R.load = await step(L, 'load', () => load(page, L, SITE + '/category/mobiles-all-2', { scrollSteps: 25 }), 120000);
  R.extract = await step(L, 'extract', () => extract(page), 60000);
  R.listing = await step(L, 'listing', () => page.evaluate(LISTING), 60000);
  R.shots = [await shot(page, outPath, 'gap-dubaiphone-category-1440.png', true), await shot(page, outPath, 'gap-dubaiphone-category-top-1440.png')];

  // Sort dropdown: open and read options (no navigation)
  R.sort = await step(L, 'sort', async () => {
    const b = page.locator('button, [role=combobox]').filter({ hasText: /ترتيب|الأحدث|الأكثر|السعر|sort/i }).first();
    if (!(await b.count())) return 'no sort trigger';
    const t = (await b.innerText()).trim();
    await b.scrollIntoViewIfNeeded(); await b.click(); await page.waitForTimeout(1000);
    const opts = await page.evaluate(() => { const txt = (s) => (s || '').replace(/\s+/g, ' ').trim(); return Array.from(document.querySelectorAll('[role=option],[role=menuitem],[role=menuitemradio],[data-state=open] [role=option],select option')).map(o => txt(o.innerText || o.text)).filter(Boolean).slice(0, 20); });
    await shot(page, outPath, 'gap-dubaiphone-category-sort-1440.png');
    await page.keyboard.press('Escape'); await page.waitForTimeout(400);
    return { trigger: t, opts };
  }, 30000);

  // Card hover: reveal quick actions (wishlist / compare / quick add)
  R.cardHover = await step(L, 'cardhover', async () => {
    const c = page.locator('article.nf-product-card').first();
    if (!(await c.count())) return 'no card';
    await c.scrollIntoViewIfNeeded(); await c.hover(); await page.waitForTimeout(900);
    const d = await c.evaluate(el => { const txt = (s) => (s || '').replace(/\s+/g, ' ').trim(); const vis = (e) => { const r = e.getBoundingClientRect(); const cs = getComputedStyle(e); return r.width > 0 && r.height > 0 && cs.visibility !== 'hidden' && cs.opacity !== '0'; }; return { buttons: Array.from(el.querySelectorAll('button,a')).filter(vis).map(b => txt(b.innerText).slice(0, 30) || b.getAttribute('aria-label') || b.getAttribute('title') || '[icon]'), html: el.outerHTML.replace(/class="[^"]*"/g, '').slice(0, 2500) }; });
    await page.screenshot({ path: outPath('gap-dubaiphone-category-cardhover-1440.png'), clip: await c.boundingBox().then(b => ({ x: Math.max(0, b.x - 10), y: Math.max(0, b.y - 10), width: b.width + 20, height: b.height + 20 })), animations: 'disabled' }).catch(() => {});
    return d;
  }, 30000);

  // Mega menu via click on header category button
  R.megaMenu = await step(L, 'megamenu', async () => {
    await page.evaluate(() => scrollTo(0, 0)); await page.waitForTimeout(300);
    const trig = page.locator('button').filter({ hasText: 'موبايلات و تابلت' }).first();
    if (!(await trig.count())) return 'trigger not found';
    await trig.hover(); await page.waitForTimeout(700); await trig.click(); await page.waitForTimeout(1500);
    const d = await page.evaluate(() => {
      const txt = (s) => (s || '').replace(/\s+/g, ' ').trim();
      const vis = (el) => { const r = el.getBoundingClientRect(); const cs = getComputedStyle(el); return r.width > 200 && r.height > 100 && cs.visibility !== 'hidden' && cs.opacity !== '0' && cs.display !== 'none'; };
      const open = Array.from(document.querySelectorAll('[data-state=open],[aria-expanded=true]')).map(e => ({ tag: e.tagName, t: txt(e.innerText).slice(0, 60) })).slice(0, 10);
      const panels = Array.from(document.querySelectorAll('div,nav,ul')).filter(vis).filter(el => ['absolute', 'fixed'].includes(getComputedStyle(el).position) && el.querySelectorAll('a').length >= 6 && el.getBoundingClientRect().top > 100 && el.getBoundingClientRect().top < 600 && !el.closest('footer') && !el.querySelector('article'));
      return { open, panels: panels.slice(0, 2).map(p => ({ cls: (p.className || '').toString().slice(0, 80), w: Math.round(p.getBoundingClientRect().width), h: Math.round(p.getBoundingClientRect().height), headings: Array.from(p.querySelectorAll('h2,h3,h4,strong,b,[class*=title],[class*=head]')).map(h => txt(h.innerText).slice(0, 50)).filter(Boolean).slice(0, 25), links: Array.from(p.querySelectorAll('a')).map(a => ({ t: txt(a.innerText).slice(0, 50) || ('[img:' + ((a.querySelector('img') || {}).alt || '') + ']'), h: a.getAttribute('href') })).slice(0, 100), imgs: p.querySelectorAll('img').length, text: txt(p.innerText).slice(0, 800) })) };
    });
    await shot(page, outPath, 'gap-dubaiphone-category-megamenu-1440.png');
    await page.keyboard.press('Escape'); await page.mouse.move(5, 600); await page.waitForTimeout(500);
    // brands dropdown
    const br = page.locator('button').filter({ hasText: /^الماركات$/ }).first();
    let brands = null;
    if (await br.count()) { await br.hover(); await page.waitForTimeout(700); await br.click(); await page.waitForTimeout(1200); brands = await page.evaluate(() => { const txt = (s) => (s || '').replace(/\s+/g, ' ').trim(); const vis = (el) => { const r = el.getBoundingClientRect(); const cs = getComputedStyle(el); return r.width > 150 && r.height > 60 && cs.visibility !== 'hidden' && cs.display !== 'none'; }; const panels = Array.from(document.querySelectorAll('div,nav,ul')).filter(vis).filter(el => ['absolute', 'fixed'].includes(getComputedStyle(el).position) && el.querySelectorAll('a').length >= 4 && el.getBoundingClientRect().top > 100 && el.getBoundingClientRect().top < 600 && !el.querySelector('article')); return panels.slice(0, 1).map(p => ({ links: Array.from(p.querySelectorAll('a')).map(a => txt(a.innerText).slice(0, 30) || ('[img:' + ((a.querySelector('img') || {}).alt || '') + ']')).slice(0, 60), text: txt(p.innerText).slice(0, 300) })); }); await shot(page, outPath, 'gap-dubaiphone-category-brands-1440.png'); await page.keyboard.press('Escape'); await page.mouse.move(5, 600); }
    return { ...d, brands };
  }, 60000);

  // Filter accordion: open first closed filter group to see its controls (no navigation)
  R.filterPeek = await step(L, 'filterpeek', async () => {
    const trig = page.locator('[data-slot=accordion-trigger]').filter({ hasText: /ماركة|البراند|العلامة|السعر|اللون|الذاكرة|التخزين|الرام|brand|price|color|storage/i });
    const n = await trig.count(); const out = [];
    for (let i = 0; i < Math.min(n, 4); i++) { const t = trig.nth(i); const state = await t.getAttribute('data-state'); const name = (await t.innerText()).trim(); if (state === 'closed') { await t.scrollIntoViewIfNeeded(); await t.click(); await page.waitForTimeout(600); } const content = await t.evaluate(el => { const txt = (s) => (s || '').replace(/\s+/g, ' ').trim(); const id = el.getAttribute('aria-controls'); const c = id ? document.getElementById(id) : el.parentElement; return c ? { text: txt(c.innerText).slice(0, 500), inputs: Array.from(c.querySelectorAll('input,[role=checkbox],[role=slider],button')).map(i => ({ tag: i.tagName, type: i.type || i.getAttribute('role'), label: txt((i.closest('label') || i.parentElement || {}).innerText).slice(0, 40), min: i.min, max: i.max, val: i.value || i.getAttribute('aria-valuenow') })).slice(0, 25) } : null; }); out.push({ name, state, content }); }
    await page.evaluate(() => { const t = document.querySelector('[data-slot=accordion-trigger]'); if (t) t.scrollIntoView({ block: 'start' }); window.scrollBy(0, -150); });
    await page.waitForTimeout(400);
    await shot(page, outPath, 'gap-dubaiphone-category-filters-1440.png');
    return out;
  }, 45000);

  // Pagination: scroll to the bottom and inspect
  R.pagination = await step(L, 'pagination', async () => {
    const before = await page.locator('article.nf-product-card').count();
    await page.evaluate(() => scrollTo(0, document.documentElement.scrollHeight - innerHeight - 400)); await page.waitForTimeout(2500);
    const after = await page.locator('article.nf-product-card').count();
    const d = await page.evaluate(() => { const txt = (s) => (s || '').replace(/\s+/g, ' ').trim(); const vis = (el) => { const r = el.getBoundingClientRect(); return r.width > 0 && r.height > 0; }; const grid = document.querySelector('article.nf-product-card'); const gridBottom = grid ? Math.max(...Array.from(document.querySelectorAll('article.nf-product-card')).map(a => a.getBoundingClientRect().bottom + scrollY)) : 0; const els = Array.from(document.querySelectorAll('a,button,span,nav')).filter(vis).filter(e => { const t = e.getBoundingClientRect().top + scrollY; return t > gridBottom - 20 && t < gridBottom + 400; }).map(e => ({ tag: e.tagName, t: txt(e.innerText).slice(0, 40), href: e.getAttribute('href'), aria: e.getAttribute('aria-label') })).filter(e => e.t || e.aria); return { gridBottom, els: els.slice(0, 30) }; });
    await shot(page, outPath, 'gap-dubaiphone-category-bottom-1440.png');
    return { before, after, ...d };
  }, 45000);
  R.failed = hostsOf(log);
  save(outPath, 'gap-dubaiphone-category.json', R);

  // Search results page: type a query in the header search and press Enter (one navigation)
  await page.waitForTimeout(15000);
  const S = {};
  S.nav = await step(L, 'search-nav', async () => {
    await page.evaluate(() => scrollTo(0, 0));
    const box = page.locator('#default-search'); await box.click(); await box.fill(''); await box.type('سامسونج', { delay: 90 }); await page.waitForTimeout(1500);
    await box.press('Enter');
    try { await page.waitForURL(u => !/category\/mobiles-all-2$/.test(u.toString()), { timeout: 30000 }); } catch {}
    try { await page.waitForLoadState('load', { timeout: 30000 }); } catch {}
    await page.waitForTimeout(3000);
    await page.evaluate(async () => { for (let y = 0; y < 4000; y += 700) { scrollTo(0, y); await new Promise(r => setTimeout(r, 120)); } scrollTo(0, 0); });
    return page.url();
  }, 90000);
  S.extract = await step(L, 'search-extract', () => extract(page), 60000);
  S.listing = await step(L, 'search-listing', () => page.evaluate(LISTING), 60000);
  S.shots = [await shot(page, outPath, 'gap-dubaiphone-search-1440.png', true), await shot(page, outPath, 'gap-dubaiphone-search-top-1440.png')];
  S.failed = hostsOf(log);
  save(outPath, 'gap-dubaiphone-search.json', S);

  // Mobile-width category (desktop UA; the iPhone UA emulation was blocked by Vercel's checkpoint earlier)
  await page.waitForTimeout(15000);
  const m = await launch({ width: 390, height: 844 });
  const M = {};
  try {
    M.load = await step(L, 'm-load', () => load(m.page, L, SITE + '/category/mobiles-all-2', { scrollSteps: 20 }), 120000);
    M.extract = await step(L, 'm-extract', () => extract(m.page), 60000);
    M.listing = await step(L, 'm-listing', () => m.page.evaluate(LISTING), 60000);
    M.shots = [await shot(m.page, outPath, 'gap-dubaiphone-category-mobile.png', true), await shot(m.page, outPath, 'gap-dubaiphone-category-top-mobile.png')];
    M.filterSheet = await step(L, 'm-filter', async () => {
      const b = m.page.locator('button').filter({ hasText: /فلتر|تصفية|الفلاتر|filter/i }).first();
      if (!(await b.count())) return 'no filter button';
      await b.click(); await m.page.waitForTimeout(1200);
      const d = await m.page.evaluate(() => { const txt = (s) => (s || '').replace(/\s+/g, ' ').trim(); const dlg = document.querySelector('[role=dialog],[data-state=open][data-slot*=sheet],[data-state=open][data-slot*=drawer]'); return dlg ? { role: dlg.getAttribute('role'), text: txt(dlg.innerText).slice(0, 800), inputs: dlg.querySelectorAll('input,[role=checkbox],[role=slider]').length } : 'no dialog'; });
      await shot(m.page, outPath, 'gap-dubaiphone-category-filter-mobile.png');
      await m.page.keyboard.press('Escape');
      return d;
    }, 30000);
    M.header = await step(L, 'm-header', () => m.page.evaluate(() => { const txt = (s) => (s || '').replace(/\s+/g, ' ').trim(); const vis = (el) => { const r = el.getBoundingClientRect(); return r.width > 0 && r.height > 0; }; return Array.from(document.querySelectorAll('a,button,input')).filter(vis).filter(el => el.getBoundingClientRect().top < 220).map(el => { const r = el.getBoundingClientRect(); return { tag: el.tagName, text: txt(el.innerText).slice(0, 40) || ('[img:' + ((el.querySelector('img') || {}).alt || '') + ']'), href: el.getAttribute('href'), aria: el.getAttribute('aria-label'), placeholder: el.placeholder, x: Math.round(r.left), y: Math.round(r.top), w: Math.round(r.width), h: Math.round(r.height) }; }); }), 30000);
    M.menu = await step(L, 'm-menu', async () => {
      const cands = m.page.locator('button'); const n = await cands.count(); const info = [];
      for (let i = 0; i < Math.min(n, 15); i++) { const c = cands.nth(i); const bb = await c.boundingBox(); if (!bb || bb.y > 140) continue; info.push({ i, aria: await c.getAttribute('aria-label'), text: (await c.innerText()).trim().slice(0, 20), x: Math.round(bb.x), y: Math.round(bb.y), w: Math.round(bb.width) }); }
      const ham = info.find(x => /menu|قائمة|burger|فتح/i.test(x.aria || '')) || info.find(x => !x.text && x.w < 60);
      if (!ham) return { info, menu: 'no hamburger' };
      await cands.nth(ham.i).click(); await m.page.waitForTimeout(1500);
      const menu = await m.page.evaluate(() => { const txt = (s) => (s || '').replace(/\s+/g, ' ').trim(); const vis = (el) => { const r = el.getBoundingClientRect(); const cs = getComputedStyle(el); return r.width > 150 && r.height > 150 && cs.visibility !== 'hidden' && cs.display !== 'none'; }; const panels = Array.from(document.querySelectorAll('[role=dialog],[data-state=open],aside,nav')).filter(vis); return panels.slice(0, 2).map(p => ({ tag: p.tagName, role: p.getAttribute('role'), items: Array.from(p.querySelectorAll('a,button')).map(a => txt(a.innerText).slice(0, 50)).filter(Boolean).slice(0, 60), text: txt(p.innerText).slice(0, 500) })); });
      await shot(m.page, outPath, 'gap-dubaiphone-home-menu-mobile.png');
      return { clicked: ham, info, menu };
    }, 40000);
    M.failed = hostsOf(m.log);
  } finally { await m.close(); }
  save(outPath, 'gap-dubaiphone-category-mobile.json', M);
  return { cat: { url: R.load, h1: R.listing && R.listing.h1, cards: R.listing && R.listing.cardCount, cols: R.listing && R.listing.cols, sort: R.sort, pag: R.pagination && [R.pagination.before, R.pagination.after] }, mega: R.megaMenu && R.megaMenu.panels ? R.megaMenu.panels.map(p => p.links.length) : R.megaMenu, search: { url: S.nav, title: S.extract && S.extract.title, cards: S.listing && S.listing.cardCount }, mobile: { title: M.extract && M.extract.title, cards: M.listing && M.listing.cardCount, cols: M.listing && M.listing.cols, filter: typeof M.filterSheet === 'string' ? M.filterSheet : 'dialog', failed: M.failed }, failed: R.failed };
}
