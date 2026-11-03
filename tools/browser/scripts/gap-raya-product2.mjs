// Second product run on an IN-STOCK product: installment-plans sheet, colour swatch switch, add to cart, cart (qty / coupon), checkout entry (read-only; no personal data entered).
// Usage: node run.mjs scripts/gap-raya-product2.mjs '{"url":"/ar/<slug>"}'
import { SITE, logger, step, load, shot, hostsOf, extract, save } from './gap-raya-lib.mjs';

const PANEL_JS = `(() => {
  const txt = (s) => (s || '').replace(/\\s+/g, ' ').trim();
  const vis = (el) => { const r = el.getBoundingClientRect(); const cs = getComputedStyle(el); return r.width > 150 && r.height > 60 && cs.visibility !== 'hidden' && cs.opacity !== '0' && cs.display !== 'none'; };
  const panels = Array.from(document.querySelectorAll('div,section,aside,[role=dialog]')).filter(vis).filter(el => ['fixed', 'absolute'].includes(getComputedStyle(el).position) && !el.closest('footer') && !el.closest('header.main-navigation') && parseInt(getComputedStyle(el).zIndex || '0') >= 10);
  const outer = panels.filter(p => !panels.some(q => q !== p && q.contains(p)));
  return outer.slice(0, 4).map(p => ({ tag: p.tagName, role: p.getAttribute('role'), cls: (p.className || '').toString().slice(0, 100), w: Math.round(p.getBoundingClientRect().width), h: Math.round(p.getBoundingClientRect().height), top: Math.round(p.getBoundingClientRect().top), left: Math.round(p.getBoundingClientRect().left), headings: Array.from(p.querySelectorAll('h2,h3,h4,h5,strong,b')).map(h => txt(h.innerText).slice(0, 60)).filter(Boolean).slice(0, 30), items: Array.from(p.querySelectorAll('a,button')).map(a => ({ t: txt(a.innerText).slice(0, 60), h: a.getAttribute('href'), aria: a.getAttribute('aria-label') })).filter(x => x.t || x.aria).slice(0, 30), imgs: Array.from(p.querySelectorAll('img')).map(i => (i.alt || (i.src || '').split('/').pop()).slice(0, 50)).slice(0, 30), tables: Array.from(p.querySelectorAll('table')).map(t => Array.from(t.rows).slice(0, 10).map(r => Array.from(r.cells).map(c => txt(c.innerText).slice(0, 40)).join(' | '))).slice(0, 4), text: txt(p.innerText).slice(0, 2500) }));
})()`;

const BUYBOX_JS = `(() => {
  const txt = (s) => (s || '').replace(/\\s+/g, ' ').trim();
  const h1 = document.querySelector('h1');
  const main = h1 ? (h1.closest('section') || h1.closest('div[class*=container]') || h1.parentElement.parentElement.parentElement) : document.body;
  const vis = (el) => { const r = el.getBoundingClientRect(); return r.width > 0 && r.height > 0; };
  return { h1: txt(h1 && h1.innerText), url: location.href, text: txt(main.innerText).slice(0, 2500), buttons: Array.from(main.querySelectorAll('button')).filter(vis).map(b => ({ t: txt(b.innerText).slice(0, 40), aria: b.getAttribute('aria-label'), disabled: b.disabled, cls: (b.className || '').toString().slice(0, 50) })).filter(b => b.t || b.aria).slice(0, 30), swatches: Array.from(document.querySelectorAll('.ColorSwatch')).map(s => ({ t: txt(s.innerText).slice(0, 20), cls: (s.className || '').toString().slice(0, 80), img: !!s.querySelector('img') })), imgsNearTop: Array.from(document.querySelectorAll('img')).filter(vis).filter(i => i.getBoundingClientRect().top + scrollY < 1200).map(i => ({ alt: (i.alt || '').slice(0, 40), src: (i.currentSrc || i.src || '').split('/').pop().slice(0, 60), w: Math.round(i.getBoundingClientRect().width) })).slice(0, 40) };
})()`;

async function dismissPopups(page) {
  try { const n = await page.evaluate(() => { const vis = (el) => { const r = el.getBoundingClientRect(); return r.width > 0 && r.height > 0; }; const btns = Array.from(document.querySelectorAll('button,[role=button],a')).filter(vis).filter(b => /close|إغلاق|اغلاق/i.test((b.getAttribute('aria-label') || '') + ' ' + (b.getAttribute('title') || '') + ' ' + (b.className || '')) && b.getBoundingClientRect().top > 300); btns.forEach(b => b.click()); return btns.length; }); await page.waitForTimeout(600); return n; } catch (e) { return 'dismiss failed'; }
}

export default async function ({ page, outPath, log, args }) {
  const L = logger(outPath, 'product2');
  const url = args.url;
  const R = {};
  R.load = await step(L, 'load', () => load(page, L, SITE + url, { scrollSteps: 20 }), 150000);
  R.dismissed = await dismissPopups(page);
  R.buybox = await step(L, 'buybox', () => page.evaluate(BUYBOX_JS), 30000);
  R.shots = [await shot(page, outPath, 'gap-raya-product2-top-1440.png')];

  // Installment plans sheet: "استكشف كل خطط الدفع"
  R.plans = await step(L, 'plans', async () => {
    const btn = page.locator('button').filter({ hasText: /استكشف كل خطط الدفع|خطط الدفع/ }).first();
    if (!(await btn.count())) return 'no plans button';
    const bb = await btn.boundingBox(); if (!bb) return 'not visible';
    await page.mouse.click(bb.x + bb.width / 2, bb.y + bb.height / 2); await page.waitForTimeout(3000);
    const panels = await page.evaluate(PANEL_JS);
    await shot(page, outPath, 'gap-raya-product-plans-1440.png');
    // try clicking tabs inside the sheet (e.g. bank / provider tabs)
    const tabs = await page.evaluate(() => { const txt = (s) => (s || '').replace(/\s+/g, ' ').trim(); return Array.from(document.querySelectorAll('[role=tab], [role=dialog] button, [class*=Modal] button, [class*=modal] button, [class*=Sheet] button, [class*=Drawer] button')).map(t => txt(t.innerText).slice(0, 40)).filter(Boolean).slice(0, 30); });
    await page.keyboard.press('Escape'); await page.waitForTimeout(800);
    const closedByEsc = (await page.evaluate(PANEL_JS)).length;
    if (closedByEsc) { await dismissPopups(page); try { await page.evaluate(() => { const b = Array.from(document.querySelectorAll('button')).find(b => /close|إغلاق|اغلاق/i.test((b.getAttribute('aria-label') || '') + (b.getAttribute('title') || '') + b.className)); if (b) b.click(); }); } catch {} await page.waitForTimeout(800); }
    return { url: page.url(), panels, tabs };
  }, 60000);

  // Colour swatch switch
  R.swatch = await step(L, 'swatch', async () => {
    const sw = page.locator('.ColorSwatch').filter({ hasNot: page.locator('.selected') });
    const all = page.locator('.ColorSwatch');
    const n = await all.count();
    if (n < 2) return { n, result: 'fewer than 2 swatches' };
    const before = await page.evaluate(BUYBOX_JS);
    let clicked = null;
    for (let i = 0; i < n; i++) { const el = all.nth(i); const cls = await el.getAttribute('class'); if (!/selected|active/.test(cls || '')) { const bb = await el.boundingBox(); if (bb) { await page.mouse.click(bb.x + bb.width / 2, bb.y + bb.height / 2); clicked = { i, cls, text: (await el.innerText()).trim().slice(0, 30) }; break; } } }
    try { await page.waitForLoadState('networkidle', { timeout: 8000 }); } catch {}
    await page.waitForTimeout(2500);
    const after = await page.evaluate(BUYBOX_JS);
    await shot(page, outPath, 'gap-raya-product2-swatch-1440.png');
    return { n, clicked, before: { url: before.url, h1: before.h1, text: before.text.slice(0, 600) }, after: { url: after.url, h1: after.h1, text: after.text.slice(0, 600) } };
  }, 60000);

  // Add to cart
  R.addToCart = await step(L, 'add-to-cart', async () => {
    const btn = page.locator('button').filter({ hasText: /أضف إلى السلة|اضف الى السلة|أضف للسلة/ }).first();
    if (!(await btn.count())) return 'no add-to-cart button';
    const bb = await btn.boundingBox(); if (!bb) return 'button not visible';
    const label = (await btn.innerText()).trim();
    await page.mouse.click(bb.x + bb.width / 2, bb.y + bb.height / 2); await page.waitForTimeout(4500);
    const panels = await page.evaluate(PANEL_JS);
    const toast = await page.evaluate(() => { const txt = (s) => (s || '').replace(/\s+/g, ' ').trim(); return Array.from(document.querySelectorAll('[class*=toast],[class*=Toast],[class*=notification],[class*=Notification],[role=alert],[role=status],[class*=minicart],[class*=MiniCart],[class*=mini-cart],[class*=CartDrawer],[class*=cart-drawer]')).map(el => ({ cls: (el.className || '').toString().slice(0, 60), text: txt(el.innerText).slice(0, 400) })).filter(x => x.text).slice(0, 6); });
    const cartCount = await page.evaluate(() => { const a = document.querySelector('a[aria-label="سلة المشتريات"]'); return a ? a.innerText.trim() : null; });
    await shot(page, outPath, 'gap-raya-product-added-1440.png');
    return { label, urlAfter: page.url(), panels, toast, cartCount };
  }, 60000);
  await page.waitForTimeout(6000);

  R.cart = await step(L, 'cart', async () => {
    await load(page, L, SITE + '/ar/cart', { scrollSteps: 10 });
    await dismissPopups(page);
    const ex = await extract(page);
    const cart = await page.evaluate(() => {
      const txt = (s) => (s || '').replace(/\s+/g, ' ').trim();
      const vis = (el) => { const r = el.getBoundingClientRect(); return r.width > 0 && r.height > 0; };
      const q = (s) => Array.from(document.querySelectorAll(s)).filter(vis);
      const main = document.querySelector('main') || document.body;
      const items = q('[class*=CartItem],[class*=cart-item],[class*=cartItem],[class*=CartProduct],[class*=CartLine]').map(el => ({ cls: (el.className || '').toString().slice(0, 60), text: txt(el.innerText).slice(0, 400), btns: Array.from(el.querySelectorAll('button')).map(b => txt(b.innerText).slice(0, 30) || b.getAttribute('aria-label')).filter(Boolean), inputs: Array.from(el.querySelectorAll('input')).map(i => ({ type: i.type, value: i.value, aria: i.getAttribute('aria-label') })) })).slice(0, 5);
      const inputs = Array.from(main.querySelectorAll('input,select,textarea')).map(i => ({ tag: i.tagName, type: i.type, placeholder: i.placeholder, name: i.name, aria: i.getAttribute('aria-label'), value: (i.value || '').slice(0, 20), visible: vis(i) }));
      const sections = Array.from(document.querySelectorAll('h1,h2,h3,h4')).filter(vis).map(h => txt(h.innerText).slice(0, 60));
      const crossSell = Array.from(document.querySelectorAll('h2,h3')).filter(vis).map(h => ({ text: txt(h.innerText).slice(0, 60), cards: (h.closest('section') || h.parentElement).querySelectorAll('.ProductCardPlpGrid, [class^=ProductCard]').length })).filter(x => x.cards > 0);
      const buttons = Array.from(main.querySelectorAll('button,a[class*=btn],a[class*=Btn],a[class*=Button]')).filter(vis).map(b => ({ tag: b.tagName, text: txt(b.innerText).slice(0, 50), aria: b.getAttribute('aria-label'), h: b.getAttribute('href'), cls: (b.className || '').toString().slice(0, 60) })).filter(b => b.text || b.aria).slice(0, 40);
      return { items, inputs, sections, crossSell, buttons, mainText: txt(main.innerText).slice(0, 3500) };
    });
    const shots = [await shot(page, outPath, 'gap-raya-cart-1440.png', true), await shot(page, outPath, 'gap-raya-cart-top-1440.png')];
    return { url: page.url(), title: ex.title, h1: ex.h1, cart, shots };
  }, 120000);

  // Quantity +1 (allowed: cart manipulation only)
  R.qty = await step(L, 'qty', async () => {
    const plus = page.locator('button[aria-label*="زيادة"], button[aria-label*="increase"], button[aria-label*="Increase"], button[aria-label*="plus"], button:has-text("+")').first();
    if (!(await plus.count())) return 'no plus button';
    const bb = await plus.boundingBox(); if (!bb) return 'plus not visible';
    const before = await page.evaluate(() => (document.querySelector('main') || document.body).innerText.replace(/\s+/g, ' ').slice(0, 1500));
    await page.mouse.click(bb.x + bb.width / 2, bb.y + bb.height / 2); await page.waitForTimeout(3500);
    const after = await page.evaluate(() => (document.querySelector('main') || document.body).innerText.replace(/\s+/g, ' ').slice(0, 1500));
    await shot(page, outPath, 'gap-raya-cart-qty-1440.png');
    return { aria: await plus.getAttribute('aria-label'), before, after };
  }, 40000);

  // Coupon field focus only (no submit)
  R.coupon = await step(L, 'coupon', async () => {
    const c = page.locator('input[placeholder*="كوبون"], input[placeholder*="خصم"], input[placeholder*="كود"], input[name*=coupon], input[aria-label*="كوبون"], input[aria-label*="coupon"]').first();
    if (!(await c.count())) { const trig = page.locator('button, a, div').filter({ hasText: /كوبون|كود الخصم|كود خصم|لديك كود/ }).first(); if (await trig.count()) { const bb = await trig.boundingBox(); if (bb) { await page.mouse.click(bb.x + bb.width / 2, bb.y + bb.height / 2); await page.waitForTimeout(1200); } const c2 = page.locator('input[placeholder*="كوبون"], input[placeholder*="خصم"], input[placeholder*="كود"], input[name*=coupon]').first(); if (await c2.count()) return { trigger: (await trig.innerText()).trim().slice(0, 60), placeholder: await c2.getAttribute('placeholder') }; return { trigger: (await trig.innerText()).trim().slice(0, 60), input: 'none after click' }; } return 'no coupon input or trigger'; }
    return { placeholder: await c.getAttribute('placeholder'), name: await c.getAttribute('name') };
  }, 30000);
  await page.waitForTimeout(5000);

  R.checkout = await step(L, 'checkout', async () => {
    const btn = page.locator('main a, main button, a, button').filter({ hasText: /إتمام الشراء|اتمام الشراء|إتمام الطلب|اتمام الطلب|متابعة الشراء|الذهاب للدفع|اطلب الآن|شراء الآن|الدفع|متابعة/ }).first();
    let how = 'button', label = null;
    if (await btn.count()) { const bb = await btn.boundingBox(); if (bb) { label = (await btn.innerText()).trim(); await page.mouse.click(bb.x + bb.width / 2, bb.y + bb.height / 2); } else how = 'direct'; } else how = 'direct';
    if (how === 'direct') { await page.goto(SITE + '/ar/checkout', { waitUntil: 'commit', timeout: 45000 }); }
    try { await page.waitForLoadState('load', { timeout: 30000 }); } catch {}
    await page.waitForTimeout(7000);
    await dismissPopups(page);
    const ex = await extract(page);
    const co = await page.evaluate(() => {
      const txt = (s) => (s || '').replace(/\s+/g, ' ').trim();
      const vis = (el) => { const r = el.getBoundingClientRect(); return r.width > 0 && r.height > 0; };
      const q = (s) => Array.from(document.querySelectorAll(s)).filter(vis);
      const steps = q('[class*=step],[class*=Step],[class*=progress],[class*=Progress]').map(el => ({ cls: (el.className || '').toString().slice(0, 60), text: txt(el.innerText).slice(0, 160) })).filter(s => s.text).slice(0, 12);
      const fields = Array.from(document.querySelectorAll('input,select,textarea')).map(i => ({ tag: i.tagName, type: i.type, name: i.name, id: i.id, placeholder: i.placeholder, required: i.required, visible: vis(i), label: i.labels && i.labels[0] ? txt(i.labels[0].innerText).slice(0, 50) : (i.getAttribute('aria-label') || ''), autocomplete: i.autocomplete, options: i.tagName === 'SELECT' ? Array.from(i.options).map(o => txt(o.textContent).slice(0, 30)).slice(0, 12) : undefined })).slice(0, 60);
      const radios = q('[role=radio],input[type=radio],[class*=radio],[class*=Radio],[class*=payment],[class*=Payment],[class*=shipping],[class*=Shipping],[class*=delivery],[class*=Delivery]').map(el => ({ tag: el.tagName, cls: (el.className || '').toString().slice(0, 60), text: txt(el.innerText).slice(0, 160), name: el.name, value: el.value })).filter(r => r.text || r.value).slice(0, 30);
      const sections = Array.from(document.querySelectorAll('h1,h2,h3,h4,legend')).filter(vis).map(h => txt(h.innerText).slice(0, 60));
      const ctas = q('button,a[class*=btn]').map(b => ({ text: txt(b.innerText).slice(0, 50), aria: b.getAttribute('aria-label'), disabled: b.disabled })).filter(b => b.text || b.aria).slice(0, 30);
      const logos = q('img').map(i => (i.alt || i.src.split('/').pop()).slice(0, 60)).slice(0, 40);
      const main = document.querySelector('main') || document.body;
      return { steps, fields, radios, sections, ctas, logos, mainText: txt(main.innerText).slice(0, 5000) };
    });
    const shots = [await shot(page, outPath, 'gap-raya-checkout-1440.png', true), await shot(page, outPath, 'gap-raya-checkout-top-1440.png')];
    return { how, label, url: page.url(), title: ex.title, h1: ex.h1, co, shots };
  }, 120000);
  R.failed = hostsOf(log);
  save(outPath, 'gap-raya-product2-desktop.json', R);
  return { url: R.load, h1: R.buybox && R.buybox.h1, plans: R.plans && R.plans.panels ? { n: R.plans.panels.length, tabs: R.plans.tabs, text: R.plans.panels.map(p => p.text.slice(0, 300)) } : R.plans, swatch: R.swatch && { clicked: R.swatch.clicked, before: R.swatch.before && R.swatch.before.url, after: R.swatch.after && R.swatch.after.url, h1After: R.swatch.after && R.swatch.after.h1 }, addToCart: R.addToCart && (R.addToCart.label ? { label: R.addToCart.label, url: R.addToCart.urlAfter, toast: R.addToCart.toast, count: R.addToCart.cartCount, panels: R.addToCart.panels.map(p => p.text.slice(0, 200)) } : R.addToCart), cart: R.cart && { url: R.cart.url, h1: R.cart.h1, sections: R.cart.cart && R.cart.cart.sections, inputs: R.cart.cart && R.cart.cart.inputs, buttons: R.cart.cart && R.cart.cart.buttons.map(b => b.text || b.aria) }, qty: R.qty && (R.qty.aria !== undefined ? { aria: R.qty.aria } : R.qty), coupon: R.coupon, checkout: R.checkout && { how: R.checkout.how, label: R.checkout.label, url: R.checkout.url, h1: R.checkout.h1, sections: R.checkout.co && R.checkout.co.sections, fields: R.checkout.co && R.checkout.co.fields.filter(f => f.visible).map(f => f.label || f.placeholder || f.name), radios: R.checkout.co && R.checkout.co.radios.map(r => r.text).slice(0, 15), ctas: R.checkout.co && R.checkout.co.ctas.map(c => c.text || c.aria) }, failed: R.failed };
}
