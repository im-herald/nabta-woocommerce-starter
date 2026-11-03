// Add an in-stock product to the cart ("أضف للعربة"), inspect the add-to-cart feedback, the cart, then press "الشراء مباشرة" to reach the checkout entry.
// READ-ONLY beyond cart manipulation: no personal data typed, nothing submitted, no payment data.
// Usage: node run.mjs scripts/gap-raya-checkout.mjs '{"url":"/ar/<slug>"}'
import { SITE, logger, step, load, shot, hostsOf, extract, save } from './gap-raya-lib.mjs';

const PANEL_JS = `(() => {
  const txt = (s) => (s || '').replace(/\\s+/g, ' ').trim();
  const vis = (el) => { const r = el.getBoundingClientRect(); const cs = getComputedStyle(el); return r.width > 150 && r.height > 60 && cs.visibility !== 'hidden' && cs.opacity !== '0' && cs.display !== 'none'; };
  const panels = Array.from(document.querySelectorAll('div,section,aside,[role=dialog]')).filter(vis).filter(el => ['fixed', 'absolute'].includes(getComputedStyle(el).position) && !el.closest('footer') && !el.closest('header.main-navigation') && parseInt(getComputedStyle(el).zIndex || '0') >= 10 && !(el.className || '').toString().includes('mz-zoom'));
  const outer = panels.filter(p => !panels.some(q => q !== p && q.contains(p)));
  return outer.slice(0, 4).map(p => ({ tag: p.tagName, role: p.getAttribute('role'), cls: (p.className || '').toString().slice(0, 100), w: Math.round(p.getBoundingClientRect().width), h: Math.round(p.getBoundingClientRect().height), top: Math.round(p.getBoundingClientRect().top), left: Math.round(p.getBoundingClientRect().left), headings: Array.from(p.querySelectorAll('h2,h3,h4,h5,strong,b')).map(h => txt(h.innerText).slice(0, 60)).filter(Boolean).slice(0, 30), items: Array.from(p.querySelectorAll('a,button')).map(a => ({ t: txt(a.innerText).slice(0, 60), h: a.getAttribute('href'), aria: a.getAttribute('aria-label') })).filter(x => x.t || x.aria).slice(0, 30), imgs: Array.from(p.querySelectorAll('img')).map(i => (i.alt || (i.src || '').split('/').pop()).slice(0, 50)).slice(0, 20), text: txt(p.innerText).slice(0, 2500) }));
})()`;

const CART_JS = `(() => {
  const txt = (s) => (s || '').replace(/\\s+/g, ' ').trim();
  const vis = (el) => { const r = el.getBoundingClientRect(); return r.width > 0 && r.height > 0; };
  const main = document.querySelector('main') || document.body;
  return { url: location.href, h1: txt((document.querySelector('h1') || {}).innerText), mainText: txt(main.innerText).slice(0, 3500), inputs: Array.from(main.querySelectorAll('input,select,textarea')).filter(vis).map(i => ({ type: i.type, placeholder: i.placeholder, name: i.name, aria: i.getAttribute('aria-label'), value: (i.value || '').slice(0, 20), min: i.min, max: i.max })), buttons: Array.from(main.querySelectorAll('button,a[class*=Button],a[class*=btn]')).filter(vis).map(b => ({ tag: b.tagName, text: txt(b.innerText).slice(0, 50), aria: b.getAttribute('aria-label'), h: b.getAttribute('href'), disabled: b.disabled, cls: (b.className || '').toString().slice(0, 50) })).filter(b => b.text || b.aria).slice(0, 40), imgs: Array.from(main.querySelectorAll('img')).filter(vis).map(i => (i.alt || (i.src || '').split('/').pop()).slice(0, 60)).slice(0, 20), cartBadge: (document.querySelector('a[aria-label="سلة المشتريات"]') || {}).innerText };
})()`;

const CHECKOUT_JS = `(() => {
  const txt = (s) => (s || '').replace(/\\s+/g, ' ').trim();
  const vis = (el) => { const r = el.getBoundingClientRect(); return r.width > 0 && r.height > 0; };
  const q = (s) => Array.from(document.querySelectorAll(s)).filter(vis);
  const main = document.querySelector('main') || document.body;
  const steps = q('[class*=step],[class*=Step],[class*=progress],[class*=Progress],[class*=stepper],[class*=Stepper],ol').map(el => ({ cls: (el.className || '').toString().slice(0, 60), text: txt(el.innerText).slice(0, 200) })).filter(s => s.text).slice(0, 12);
  const fields = Array.from(document.querySelectorAll('input,select,textarea')).map(i => ({ tag: i.tagName, type: i.type, name: i.name, id: i.id, placeholder: i.placeholder, required: i.required, visible: vis(i), label: i.labels && i.labels[0] ? txt(i.labels[0].innerText).slice(0, 50) : (i.getAttribute('aria-label') || ''), autocomplete: i.autocomplete, inputmode: i.inputMode, maxlength: i.maxLength > 0 ? i.maxLength : undefined, options: i.tagName === 'SELECT' ? Array.from(i.options).map(o => txt(o.textContent).slice(0, 30)).slice(0, 15) : undefined })).slice(0, 80);
  const radios = q('[role=radio],input[type=radio],input[type=checkbox],[class*=radio],[class*=Radio],[class*=payment],[class*=Payment],[class*=shipping],[class*=Shipping],[class*=delivery],[class*=Delivery],[class*=Method],[class*=method]').map(el => ({ tag: el.tagName, cls: (el.className || '').toString().slice(0, 60), text: txt(el.innerText).slice(0, 200), name: el.name, value: el.value, checked: el.checked })).filter(r => r.text || r.value).slice(0, 40);
  const sections = Array.from(document.querySelectorAll('h1,h2,h3,h4,h5,legend,label')).filter(vis).map(h => ({ tag: h.tagName, text: txt(h.innerText).slice(0, 80) })).filter(h => h.text).slice(0, 60);
  const ctas = q('button,a[class*=btn],a[class*=Button]').map(b => ({ text: txt(b.innerText).slice(0, 50), aria: b.getAttribute('aria-label'), disabled: b.disabled, h: b.getAttribute('href') })).filter(b => b.text || b.aria).slice(0, 40);
  const logos = q('img').map(i => (i.alt || i.src.split('/').pop()).slice(0, 60)).slice(0, 40);
  const links = Array.from(main.querySelectorAll('a[href]')).filter(vis).map(a => ({ t: txt(a.innerText).slice(0, 50), h: a.getAttribute('href') })).filter(l => l.t).slice(0, 40);
  const headerText = txt((document.querySelector('header') || {}).innerText).slice(0, 300);
  const footerText = txt((document.querySelector('footer') || {}).innerText).slice(0, 300);
  return { url: location.href, title: document.title, h1: txt((document.querySelector('h1') || {}).innerText), steps, fields, radios, sections, ctas, logos, links, headerText, footerText, mainText: txt(main.innerText).slice(0, 6000) };
})()`;

async function dismissPopups(page) {
  try { const n = await page.evaluate(() => { const vis = (el) => { const r = el.getBoundingClientRect(); return r.width > 0 && r.height > 0; }; const btns = Array.from(document.querySelectorAll('button,[role=button],a')).filter(vis).filter(b => /close|إغلاق|اغلاق/i.test((b.getAttribute('aria-label') || '') + ' ' + (b.getAttribute('title') || '') + ' ' + (b.className || '')) && b.getBoundingClientRect().top > 300 && !/modal/i.test(b.getAttribute('aria-label') || '')); btns.forEach(b => b.click()); return btns.length; }); await page.waitForTimeout(600); return n; } catch (e) { return 'dismiss failed'; }
}

export default async function ({ page, outPath, log, args }) {
  const L = logger(outPath, 'checkout');
  const url = args.url;
  const R = {};
  R.load = await step(L, 'load', () => load(page, L, SITE + url, { scrollSteps: 12 }), 150000);
  R.cartBadgeOnLoad = await page.evaluate(() => (document.querySelector('a[aria-label="سلة المشتريات"]') || {}).innerText);
  R.dismissed = await dismissPopups(page);
  R.addToCart = await step(L, 'add-to-cart', async () => {
    const btn = page.locator('button').filter({ hasText: /أضف للعربة|أضف إلى السلة|اضف للعربة/ }).first();
    if (!(await btn.count())) return 'no add-to-cart button';
    const bb = await btn.boundingBox(); if (!bb) return 'button not visible';
    const label = (await btn.innerText()).trim();
    await page.mouse.click(bb.x + bb.width / 2, bb.y + bb.height / 2);
    await page.waitForTimeout(1500);
    const early = await page.evaluate(PANEL_JS);
    await shot(page, outPath, 'gap-raya-product-added-1440.png');
    await page.waitForTimeout(3500);
    const panels = await page.evaluate(PANEL_JS);
    const toast = await page.evaluate(() => { const txt = (s) => (s || '').replace(/\s+/g, ' ').trim(); return Array.from(document.querySelectorAll('[class*=toast],[class*=Toast],[class*=notification],[class*=Notification],[role=alert],[role=status],[class*=minicart],[class*=MiniCart],[class*=AsideCart],[class*=CartDrawer]')).map(el => ({ cls: (el.className || '').toString().slice(0, 60), text: txt(el.innerText).slice(0, 500) })).filter(x => x.text).slice(0, 6); });
    const cartBadge = await page.evaluate(() => (document.querySelector('a[aria-label="سلة المشتريات"]') || {}).innerText);
    const btnAfter = await btn.innerText().catch(() => null);
    await shot(page, outPath, 'gap-raya-product-added2-1440.png');
    return { label, urlAfter: page.url(), early, panels, toast, cartBadge, btnAfter };
  }, 60000);
  await page.waitForTimeout(5000);

  // Optional: try the direct /ar/checkout URL first (with a non-empty cart) to save a page load; fall back to cart + button on a server error.
  R.directCheckout = args.direct ? await step(L, 'direct-checkout', async () => {
    await load(page, L, SITE + '/ar/checkout', { scrollSteps: 5, wait: 7000 });
    const co = await page.evaluate(CHECKOUT_JS);
    if (/Server error|خطأ/i.test(co.title) || !co.mainText) return { failed: true, title: co.title, url: co.url };
    await dismissPopups(page);
    const co2 = await page.evaluate(CHECKOUT_JS);
    const ex = await extract(page);
    const shots = [await shot(page, outPath, 'gap-raya-checkout-1440.png', true), await shot(page, outPath, 'gap-raya-checkout-top-1440.png')];
    return { co: co2, vendors: ex.vendors, iframes: ex.iframes, shots };
  }, 150000) : null;
  const directOk = R.directCheckout && R.directCheckout.co;
  if (!directOk) R.cart = await step(L, 'cart', async () => {
    await load(page, L, SITE + '/ar/cart', { scrollSteps: 8 });
    await dismissPopups(page);
    const cart = await page.evaluate(CART_JS);
    const shots = [await shot(page, outPath, 'gap-raya-cart-1440.png', true), await shot(page, outPath, 'gap-raya-cart-top-1440.png')];
    return { cart, shots };
  }, 120000);

  if (!directOk && !args.skipQty) R.qty = await step(L, 'qty', async () => {
    const plus = page.locator('button[aria-label="increase quantity by one"]').first();
    if (!(await plus.count())) return 'no plus button';
    const bb = await plus.boundingBox(); if (!bb) return 'plus not visible';
    await page.mouse.click(bb.x + bb.width / 2, bb.y + bb.height / 2);
    try { await page.waitForLoadState('networkidle', { timeout: 10000 }); } catch {}
    await page.waitForTimeout(3000);
    const after = await page.evaluate(CART_JS);
    await shot(page, outPath, 'gap-raya-cart-qty-1440.png');
    // back to 1
    const minus = page.locator('button[aria-label="decrease quantity by one"]').first();
    const mb = await minus.boundingBox(); if (mb) { await page.mouse.click(mb.x + mb.width / 2, mb.y + mb.height / 2); await page.waitForTimeout(3000); }
    const restored = await page.evaluate(CART_JS);
    return { after: { text: after.mainText.slice(0, 900), inputs: after.inputs, badge: after.cartBadge }, restored: { inputs: restored.inputs, badge: restored.cartBadge } };
  }, 60000);
  await page.waitForTimeout(4000);

  if (!directOk) R.checkout = await step(L, 'checkout', async () => {
    const btn = page.locator('button.AppButton').filter({ hasText: 'الشراء مباشرة' }).first();
    if (!(await btn.count())) return 'no الشراء مباشرة button';
    const bb = await btn.boundingBox(); if (!bb) return 'not visible';
    await page.mouse.click(bb.x + bb.width / 2, bb.y + bb.height / 2);
    try { await page.waitForURL(u => !/\/cart/.test(u.toString()), { timeout: 30000 }); } catch {}
    try { await page.waitForLoadState('load', { timeout: 30000 }); } catch {}
    await page.waitForTimeout(8000);
    await dismissPopups(page);
    const co = await page.evaluate(CHECKOUT_JS);
    const ex = await extract(page);
    const shots = [await shot(page, outPath, 'gap-raya-checkout-1440.png', true), await shot(page, outPath, 'gap-raya-checkout-top-1440.png')];
    // If a guest/login choice is shown, try to read it without submitting; if there's a "guest" button, click it to reveal the address form (no data typed)
    let guest = null;
    const g = page.locator('button, a').filter({ hasText: /كضيف|بدون تسجيل|متابعة كزائر|الاستمرار كضيف|زائر/ }).first();
    if (await g.count()) { const gb = await g.boundingBox(); if (gb) { const label = (await g.innerText()).trim(); await page.mouse.click(gb.x + gb.width / 2, gb.y + gb.height / 2); await page.waitForTimeout(6000); guest = { label, url: page.url(), co: await page.evaluate(CHECKOUT_JS) }; await shot(page, outPath, 'gap-raya-checkout-guest-1440.png', true); } }
    // Try scrolling the whole page and re-extract (lazy sections)
    return { co, vendors: ex.vendors, iframes: ex.iframes, shots, guest };
  }, 150000);
  if (directOk) R.checkout = R.directCheckout;
  R.failed = hostsOf(log);
  save(outPath, 'gap-raya-checkout-desktop.json', R);
  return { url: R.load, badgeOnLoad: R.cartBadgeOnLoad, add: R.addToCart && (R.addToCart.label ? { label: R.addToCart.label, btnAfter: R.addToCart.btnAfter, badge: R.addToCart.cartBadge, toast: R.addToCart.toast, early: R.addToCart.early.map(p => p.text.slice(0, 300)), panels: R.addToCart.panels.map(p => p.text.slice(0, 300)) } : R.addToCart), cart: R.cart && R.cart.cart && { h1: R.cart.cart.h1, text: R.cart.cart.mainText.slice(0, 700), inputs: R.cart.cart.inputs, buttons: R.cart.cart.buttons.map(b => b.text || b.aria) }, qty: R.qty && (R.qty.after ? { after: R.qty.after.inputs, badge: R.qty.after.badge, restored: R.qty.restored } : R.qty), checkout: R.checkout && (R.checkout.co ? { url: R.checkout.co.url, title: R.checkout.co.title, h1: R.checkout.co.h1, steps: R.checkout.co.steps, sections: R.checkout.co.sections.map(s => s.text), fields: R.checkout.co.fields.filter(f => f.visible).map(f => (f.label || f.placeholder || f.name || f.type) + ':' + f.type), radios: R.checkout.co.radios.map(r => r.text).slice(0, 20), ctas: R.checkout.co.ctas.map(c => c.text || c.aria), header: R.checkout.co.headerText, footer: R.checkout.co.footerText, guest: R.checkout.guest && { label: R.checkout.guest.label, url: R.checkout.guest.url, sections: R.checkout.guest.co.sections.map(s => s.text), fields: R.checkout.guest.co.fields.filter(f => f.visible).map(f => (f.label || f.placeholder || f.name || f.type) + ':' + f.type) } } : R.checkout), failed: R.failed };
}
