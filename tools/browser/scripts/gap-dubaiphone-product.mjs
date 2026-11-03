// Product page -> add to cart -> cart -> checkout entry (read-only; no personal data entered, nothing submitted).
import { SITE, logger, step, load, shot, hostsOf, extract, save } from './gap-dubaiphone-lib.mjs';
const PRODUCT = SITE + '/shop/samsung-galaxy-s26-ultra-dual-sim-256gb-12gb-ram-5g';

const PDP = `(() => {
  const txt = (s) => (s || '').replace(/\\s+/g, ' ').trim();
  const vis = (el) => { const r = el.getBoundingClientRect(); return r.width > 0 && r.height > 0; };
  const main = document.querySelector('main') || document.body;
  const imgs = Array.from(main.querySelectorAll('img')).filter(vis).map(i => { const r = i.getBoundingClientRect(); return { alt: (i.alt || '').slice(0, 50), src: (i.currentSrc || i.src).split('/').pop().slice(0, 60), w: Math.round(r.width), h: Math.round(r.height), top: Math.round(r.top + scrollY) }; });
  const gallery = imgs.filter(i => i.top < 1200 && i.w > 40);
  const btns = Array.from(main.querySelectorAll('button,a[role=button],[role=radio],[role=tab],[role=option]')).filter(vis).map(b => { const r = b.getBoundingClientRect(); const cs = getComputedStyle(b); return { tag: b.tagName, role: b.getAttribute('role'), t: txt(b.innerText).slice(0, 50) || b.getAttribute('aria-label') || b.getAttribute('title') || '[icon]', state: b.getAttribute('data-state') || b.getAttribute('aria-checked') || b.getAttribute('aria-selected') || b.getAttribute('aria-pressed'), bg: cs.backgroundColor, disabled: b.disabled, top: Math.round(r.top + scrollY), left: Math.round(r.left), w: Math.round(r.width), h: Math.round(r.height), hasSwatch: !!b.querySelector('[style*=background]') }; }).slice(0, 150);
  const swatches = Array.from(main.querySelectorAll('[style*="background"]')).filter(vis).filter(e => e.getBoundingClientRect().width < 60 && e.getBoundingClientRect().height < 60).map(e => ({ style: e.getAttribute('style').slice(0, 60), aria: e.getAttribute('aria-label') || (e.closest('button,[role=radio]') || {}).getAttribute?.('aria-label'), title: e.title, top: Math.round(e.getBoundingClientRect().top + scrollY) })).slice(0, 30);
  const labels = Array.from(main.querySelectorAll('h1,h2,h3,h4,label,legend,dt,th,strong')).filter(vis).map(h => ({ tag: h.tagName, t: txt(h.innerText).slice(0, 80), top: Math.round(h.getBoundingClientRect().top + scrollY) })).filter(x => x.t).slice(0, 150);
  const priceArea = Array.from(main.querySelectorAll('*')).filter(vis).filter(e => e.children.length === 0 && /ج\\.م|%/.test(e.innerText || '') && e.getBoundingClientRect().top + scrollY < 1500).map(e => ({ t: txt(e.innerText).slice(0, 60), cls: (e.className || '').toString().slice(0, 60), top: Math.round(e.getBoundingClientRect().top + scrollY), left: Math.round(e.getBoundingClientRect().left), del: !!e.closest('del,s,[class*=line-through]') })).slice(0, 40);
  const tables = Array.from(main.querySelectorAll('table')).filter(vis).map(t => ({ rows: t.rows.length, top: Math.round(t.getBoundingClientRect().top + scrollY), sample: Array.from(t.rows).slice(0, 12).map(r => Array.from(r.cells).map(c => txt(c.innerText).slice(0, 50)).join(' | ')) })).slice(0, 8);
  const dl = Array.from(main.querySelectorAll('dl,ul')).filter(vis).filter(l => l.children.length >= 4 && l.getBoundingClientRect().top + scrollY > 600).map(l => ({ tag: l.tagName, top: Math.round(l.getBoundingClientRect().top + scrollY), items: Array.from(l.children).slice(0, 14).map(c => txt(c.innerText).slice(0, 70)) })).slice(0, 8);
  const sections = Array.from(main.querySelectorAll('section, main > div > div, main > div')).filter(vis).filter(s => s.getBoundingClientRect().height > 80).map(s => ({ top: Math.round(s.getBoundingClientRect().top + scrollY), h: Math.round(s.getBoundingClientRect().height), heading: txt((s.querySelector('h1,h2,h3,h4') || {}).innerText).slice(0, 60), cards: s.querySelectorAll('article').length, text: txt(s.innerText).slice(0, 120) })).slice(0, 40);
  const bodyText = txt(main.innerText);
  const kw = {};
  ['المخزون', 'متوفر', 'غير متوفر', 'نفذ', 'قريباً', 'التوصيل', 'الشحن', 'يصل', 'ضمان', 'سنة', 'قسط', 'تقسيط', 'شهر', 'مقارنة', 'المفضلة', 'مشاركة', 'شارك', 'تقييم', 'مراجعة', 'سؤال', 'أسئلة', 'المواصفات', 'الوصف', 'اشتري معه', 'منتجات مشابهة', 'منتجات ذات صلة', 'كمية', 'الكمية', 'استبدال', 'الاستبدال', 'فاتورة', 'سعر واحد', 'Paymob', 'valu', 'سهولة', 'أمان', 'كونتكت', 'حلا', 'بنك', 'QNB', 'CIB', 'NBE', 'الأهلي', 'مصر', 'باندل', 'هدية', 'عرض', 'SKU', 'كود المنتج', 'الماركة', 'العلامة'].forEach(k => { const i = bodyText.indexOf(k); if (i >= 0) kw[k] = bodyText.slice(Math.max(0, i - 40), i + 60); });
  return { h1: txt((main.querySelector('h1') || {}).innerText), gallery, btns, swatches, labels, priceArea, tables, dl, sections, kw, bodyText: bodyText.slice(0, 9000), imgCount: imgs.length };
})()`;

const CART = `(() => {
  const txt = (s) => (s || '').replace(/\\s+/g, ' ').trim();
  const vis = (el) => { const r = el.getBoundingClientRect(); return r.width > 0 && r.height > 0; };
  const main = document.querySelector('main') || document.body;
  return {
    h1: txt((main.querySelector('h1') || {}).innerText),
    text: txt(main.innerText).slice(0, 5000),
    inputs: Array.from(main.querySelectorAll('input,select,textarea')).map(i => ({ tag: i.tagName, type: i.type, name: i.name, id: i.id, placeholder: i.placeholder, value: (i.value || '').slice(0, 30), required: i.required, visible: vis(i), label: (i.labels && i.labels[0]) ? txt(i.labels[0].innerText).slice(0, 60) : null, aria: i.getAttribute('aria-label'), autocomplete: i.autocomplete, opts: i.tagName === 'SELECT' ? Array.from(i.options).slice(0, 12).map(o => o.text.slice(0, 30)) : undefined })).slice(0, 80),
    buttons: Array.from(main.querySelectorAll('button,a[role=button]')).filter(vis).map(b => ({ t: txt(b.innerText).slice(0, 50) || b.getAttribute('aria-label') || '[icon]', disabled: b.disabled, type: b.type, top: Math.round(b.getBoundingClientRect().top + scrollY) })).slice(0, 80),
    links: Array.from(main.querySelectorAll('a[href]')).filter(vis).map(a => ({ t: txt(a.innerText).slice(0, 50), h: a.getAttribute('href') })).filter(a => a.t).slice(0, 80),
    radios: Array.from(main.querySelectorAll('[role=radio],input[type=radio],[role=radiogroup],[role=checkbox],input[type=checkbox]')).map(r => ({ role: r.getAttribute('role') || r.type, t: txt((r.closest('label') || r.parentElement || {}).innerText).slice(0, 100), state: r.getAttribute('aria-checked') || r.checked, visible: vis(r) })).slice(0, 40),
    headings: Array.from(main.querySelectorAll('h1,h2,h3,h4,legend,label')).filter(vis).map(h => ({ tag: h.tagName, t: txt(h.innerText).slice(0, 80), top: Math.round(h.getBoundingClientRect().top + scrollY) })).filter(x => x.t).slice(0, 100),
    articles: main.querySelectorAll('article').length,
    imgs: Array.from(main.querySelectorAll('img')).filter(vis).map(i => (i.alt || i.src.split('/').pop()).slice(0, 50)).slice(0, 40),
    steps: Array.from(main.querySelectorAll('ol li, [class*=step], [class*=Step], [aria-current]')).filter(vis).map(s => txt(s.innerText).slice(0, 50)).filter(Boolean).slice(0, 20)
  };
})()`;

export default async function ({ page, outPath, launch, log }) {
  const L = logger(outPath, 'product');
  const R = {};
  R.load = await step(L, 'load', () => load(page, L, PRODUCT, { scrollSteps: 30 }), 120000);
  R.extract = await step(L, 'extract', () => extract(page), 60000);
  R.pdp = await step(L, 'pdp', () => page.evaluate(PDP), 60000);
  R.shots = [await shot(page, outPath, 'gap-dubaiphone-product-1440.png', true), await shot(page, outPath, 'gap-dubaiphone-product-top-1440.png')];

  // Variation switch: click a second color option (client-side) and record what changed
  R.variation = await step(L, 'variation', async () => {
    const before = await page.evaluate(() => ({ url: location.href, h1: (document.querySelector('h1') || {}).innerText, img: (document.querySelector('main img') || {}).currentSrc }));
    const opts = page.locator('main [role=radio], main button[aria-pressed], main [role=radiogroup] button, main [aria-label*="لون"], main [aria-label*="color" i]');
    const n = await opts.count();
    const infos = [];
    for (let i = 0; i < Math.min(n, 12); i++) { const o = opts.nth(i); infos.push({ i, t: (await o.innerText()).trim().slice(0, 30), aria: await o.getAttribute('aria-label'), state: await o.getAttribute('data-state') || await o.getAttribute('aria-checked'), bb: await o.boundingBox() }); }
    const target = infos.find(x => x.bb && x.state !== 'checked' && x.state !== 'true' && x.state !== 'on');
    if (!target) return { n, infos, note: 'no unselected option found' };
    await opts.nth(target.i).scrollIntoViewIfNeeded(); await opts.nth(target.i).click({ timeout: 8000 }).catch(e => infos.push({ clickErr: e.message })); await page.waitForTimeout(2500);
    const after = await page.evaluate(() => ({ url: location.href, h1: (document.querySelector('h1') || {}).innerText, img: (document.querySelector('main img') || {}).currentSrc, price: ((document.body.innerText.match(/[\d,]+\s*ج\.م/) || [])[0]) }));
    await page.evaluate(() => scrollTo(0, 0)); await page.waitForTimeout(300);
    await shot(page, outPath, 'gap-dubaiphone-product-variant-1440.png');
    return { n, infos, clicked: target, before, after };
  }, 45000);

  // Open installment / specs / reviews tabs if present (client-side)
  R.tabs = await step(L, 'tabs', async () => {
    const out = [];
    const tabs = page.locator('main [role=tab], main [data-slot=accordion-trigger], main button').filter({ hasText: /المواصفات|الوصف|التقييم|المراجعات|التقسيط|الأسئلة|الضمان|الشحن|مواصفات/ });
    const n = await tabs.count();
    for (let i = 0; i < Math.min(n, 8); i++) {
      const t = tabs.nth(i); const name = (await t.innerText()).trim().slice(0, 40);
      try { await t.scrollIntoViewIfNeeded(); await t.click({ timeout: 6000 }); await page.waitForTimeout(900); } catch (e) { out.push({ name, err: e.message.slice(0, 80) }); continue; }
      const d = await t.evaluate(el => { const txt = (s) => (s || '').replace(/\s+/g, ' ').trim(); const id = el.getAttribute('aria-controls'); const c = id ? document.getElementById(id) : (el.closest('[role=tablist]') ? el.closest('[role=tablist]').nextElementSibling : el.nextElementSibling); return c ? { text: txt(c.innerText).slice(0, 700), tables: c.querySelectorAll('table').length, rows: c.querySelectorAll('tr').length, imgs: c.querySelectorAll('img').length } : null; });
      out.push({ name, state: await t.getAttribute('data-state') || await t.getAttribute('aria-selected'), content: d });
      await shot(page, outPath, 'gap-dubaiphone-product-tab' + i + '-1440.png');
    }
    return out;
  }, 90000);

  // Installment plans block: find bank/installment area and screenshot it
  R.installments = await step(L, 'installments', async () => {
    const el = page.locator('main').locator('text=/تقسيط|قسط|شهر/').first();
    if (!(await el.count())) return 'none';
    const d = await page.evaluate(() => { const txt = (s) => (s || '').replace(/\s+/g, ' ').trim(); const hits = Array.from(document.querySelectorAll('main *')).filter(e => e.children.length <= 3 && /شهر|تقسيط|قسط/.test(e.innerText || '') && e.innerText.length < 200).map(e => ({ t: txt(e.innerText).slice(0, 120), top: Math.round(e.getBoundingClientRect().top + scrollY) })); const seen = new Set(); return hits.filter(h => { if (seen.has(h.t)) return false; seen.add(h.t); return true; }).slice(0, 25); });
    return d;
  }, 30000);

  // Add to cart (allowed) and inspect what happens (drawer / toast / redirect)
  R.addToCart = await step(L, 'addtocart', async () => {
    await page.evaluate(() => scrollTo(0, 0)); await page.waitForTimeout(300);
    const btn = page.locator('main button').filter({ hasText: /أضف|اضف|إضافة|اضافة|السلة|اشتري/ }).first();
    if (!(await btn.count())) return { note: 'no add-to-cart button found', buttons: await page.locator('main button').allInnerTexts().then(a => a.map(t => t.trim()).filter(Boolean).slice(0, 30)) };
    const label = (await btn.innerText()).trim();
    const urlBefore = page.url();
    await btn.scrollIntoViewIfNeeded(); await btn.click({ timeout: 8000 }); await page.waitForTimeout(3500);
    const d = await page.evaluate(() => { const txt = (s) => (s || '').replace(/\s+/g, ' ').trim(); const vis = (el) => { const r = el.getBoundingClientRect(); const cs = getComputedStyle(el); return r.width > 100 && r.height > 60 && cs.visibility !== 'hidden' && cs.display !== 'none'; }; const dlg = Array.from(document.querySelectorAll('[role=dialog],[role=alertdialog],[data-state=open][data-slot*=sheet],[data-state=open][data-slot*=drawer],[role=status],[class*=toast],[class*=Toast],[data-sonner-toast]')).filter(vis).map(d => ({ role: d.getAttribute('role'), cls: (d.className || '').toString().slice(0, 60), text: txt(d.innerText).slice(0, 600), buttons: Array.from(d.querySelectorAll('button,a')).map(b => txt(b.innerText).slice(0, 30) || b.getAttribute('aria-label')).filter(Boolean).slice(0, 15) })); const cartBadge = txt((document.querySelector('button[aria-label="السلة"]') || {}).innerText); return { dlg, cartBadge, url: location.href }; });
    await shot(page, outPath, 'gap-dubaiphone-product-addtocart-1440.png');
    return { label, urlBefore, ...d };
  }, 45000);

  // Header cart button (mini cart)
  R.miniCart = await step(L, 'minicart', async () => {
    await page.keyboard.press('Escape'); await page.waitForTimeout(500);
    const b = page.locator('button[aria-label="السلة"]').first();
    if (!(await b.count())) return 'no header cart button';
    await b.click({ timeout: 8000 }); await page.waitForTimeout(2000);
    const d = await page.evaluate(() => { const txt = (s) => (s || '').replace(/\s+/g, ' ').trim(); const vis = (el) => { const r = el.getBoundingClientRect(); const cs = getComputedStyle(el); return r.width > 150 && r.height > 100 && cs.visibility !== 'hidden' && cs.display !== 'none'; }; return { url: location.href, dlg: Array.from(document.querySelectorAll('[role=dialog],[data-state=open]')).filter(vis).map(d => ({ role: d.getAttribute('role'), text: txt(d.innerText).slice(0, 800), buttons: Array.from(d.querySelectorAll('button,a')).map(b => txt(b.innerText).slice(0, 30) || b.getAttribute('aria-label')).filter(Boolean).slice(0, 20), inputs: Array.from(d.querySelectorAll('input')).map(i => i.type + ':' + (i.value || i.placeholder || '')).slice(0, 8) })) }; });
    await shot(page, outPath, 'gap-dubaiphone-product-minicart-1440.png');
    await page.keyboard.press('Escape'); await page.waitForTimeout(500);
    return d;
  }, 30000);
  R.failed = hostsOf(log);
  save(outPath, 'gap-dubaiphone-product.json', R);

  // Cart page
  await page.waitForTimeout(12000);
  const C = {};
  C.load = await step(L, 'cart-load', () => load(page, L, SITE + '/cart', { scrollSteps: 10 }), 120000);
  C.extract = await step(L, 'cart-extract', () => extract(page), 60000);
  C.cart = await step(L, 'cart-data', () => page.evaluate(CART), 60000);
  C.shots = [await shot(page, outPath, 'gap-dubaiphone-cart-1440.png', true), await shot(page, outPath, 'gap-dubaiphone-cart-top-1440.png')];
  C.qty = await step(L, 'cart-qty', async () => {
    const plus = page.locator('main button[aria-label*="زيادة"], main button[aria-label*="increase" i], main button[aria-label*="plus" i], main button:has-text("+")').first();
    if (!(await plus.count())) return 'no + button';
    const before = await page.evaluate(() => (document.querySelector('main') || document.body).innerText.replace(/\s+/g, ' ').slice(0, 1500));
    await plus.click({ timeout: 8000 }); await page.waitForTimeout(2500);
    const after = await page.evaluate(() => (document.querySelector('main') || document.body).innerText.replace(/\s+/g, ' ').slice(0, 1500));
    await shot(page, outPath, 'gap-dubaiphone-cart-qty2-1440.png');
    // restore qty
    const minus = page.locator('main button[aria-label*="تقليل"], main button[aria-label*="decrease" i], main button[aria-label*="minus" i], main button:has-text("-")').first();
    if (await minus.count()) { await minus.click({ timeout: 8000 }).catch(() => {}); await page.waitForTimeout(1500); }
    return { before, after };
  }, 40000);
  C.failed = hostsOf(log);
  save(outPath, 'gap-dubaiphone-cart.json', C);

  // Checkout entry (read-only)
  await page.waitForTimeout(12000);
  const K = {};
  K.nav = await step(L, 'checkout-nav', async () => {
    const b = page.locator('main a, main button').filter({ hasText: /إتمام|اتمام|الدفع|checkout|متابعة|اكمال|إكمال/ }).first();
    if (await b.count()) { await b.click({ timeout: 8000 }); try { await page.waitForURL(u => !/\/cart\/?$/.test(u.toString()), { timeout: 20000 }); } catch {} }
    else await page.goto(SITE + '/checkout', { waitUntil: 'commit', timeout: 45000 });
    try { await page.waitForLoadState('load', { timeout: 30000 }); } catch {}
    await page.waitForTimeout(3500);
    await page.evaluate(async () => { for (let y = 0; y < 3000; y += 600) { scrollTo(0, y); await new Promise(r => setTimeout(r, 100)); } scrollTo(0, 0); });
    return page.url();
  }, 90000);
  K.extract = await step(L, 'checkout-extract', () => extract(page), 60000);
  K.checkout = await step(L, 'checkout-data', () => page.evaluate(CART), 60000);
  K.shots = [await shot(page, outPath, 'gap-dubaiphone-checkout-1440.png', true), await shot(page, outPath, 'gap-dubaiphone-checkout-top-1440.png')];
  K.failed = hostsOf(log);
  save(outPath, 'gap-dubaiphone-checkout.json', K);

  // Mobile-width product page (desktop UA, 390px)
  await page.waitForTimeout(12000);
  const m = await launch({ width: 390, height: 844 });
  const M = {};
  try {
    M.load = await step(L, 'm-load', () => load(m.page, L, PRODUCT, { scrollSteps: 25 }), 120000);
    M.extract = await step(L, 'm-extract', () => extract(m.page), 60000);
    M.pdp = await step(L, 'm-pdp', () => m.page.evaluate(PDP), 60000);
    M.shots = [await shot(m.page, outPath, 'gap-dubaiphone-product-mobile.png', true), await shot(m.page, outPath, 'gap-dubaiphone-product-top-mobile.png')];
    M.sticky = await step(L, 'm-sticky', async () => { await m.page.evaluate(() => scrollTo(0, 1400)); await m.page.waitForTimeout(800); const d = await m.page.evaluate(() => { const txt = (s) => (s || '').replace(/\s+/g, ' ').trim(); return Array.from(document.querySelectorAll('*')).filter(el => { const cs = getComputedStyle(el); const r = el.getBoundingClientRect(); return (cs.position === 'fixed' || cs.position === 'sticky') && r.height > 30 && r.width > 100 && cs.visibility !== 'hidden'; }).map(el => ({ tag: el.tagName, text: txt(el.innerText).slice(0, 120), top: Math.round(el.getBoundingClientRect().top), h: Math.round(el.getBoundingClientRect().height) })).slice(0, 10); }); await shot(m.page, outPath, 'gap-dubaiphone-product-scrolled-mobile.png'); return d; }, 30000);
    M.failed = hostsOf(m.log);
  } finally { await m.close(); }
  save(outPath, 'gap-dubaiphone-product-mobile.json', M);
  return { product: { url: R.load, h1: R.pdp && R.pdp.h1, variation: R.variation && (R.variation.after || R.variation.note), tabs: Array.isArray(R.tabs) ? R.tabs.map(t => t.name) : R.tabs, addToCart: R.addToCart && (R.addToCart.label || R.addToCart.note), dlg: R.addToCart && R.addToCart.dlg && R.addToCart.dlg.length }, cart: { url: C.load, h1: C.cart && C.cart.h1, buttons: C.cart && C.cart.buttons.length }, checkout: { url: K.nav, h1: K.checkout && K.checkout.h1, inputs: K.checkout && K.checkout.inputs.length }, mobile: { title: M.extract && M.extract.title, failed: M.failed }, failed: K.failed };
}
