// Product page exploration on rayashop.com (desktop 1440 then mobile) + add to cart + cart page + checkout entry (read-only; stops before any personal data).
// Usage: node run.mjs scripts/gap-raya-product.mjs '{"url":"/ar/<product-slug>","cart":true}'
import { SITE, logger, step, load, shot, hostsOf, extract, save } from './gap-raya-lib.mjs';

const PDP_JS = `(() => {
  const txt = (s) => (s || '').replace(/\\s+/g, ' ').trim();
  const vis = (el) => { const r = el.getBoundingClientRect(); return r.width > 0 && r.height > 0; };
  const q = (s) => Array.from(document.querySelectorAll(s)).filter(vis);
  const gallery = q('[class*=gallery] img, [class*=Gallery] img, [class*=swiper] img, [class*=Swiper] img, [class*=thumb] img, [class*=Thumb] img, [class*=zoom] img, picture img').map(i => ({ alt: (i.alt || '').slice(0, 60), w: Math.round(i.getBoundingClientRect().width), h: Math.round(i.getBoundingClientRect().height), top: Math.round(i.getBoundingClientRect().top + scrollY), src: (i.currentSrc || i.src || '').slice(-80) })).filter(i => i.w > 30).slice(0, 30);
  const galleryRoots = q('[class*=gallery],[class*=Gallery],[class*=zoom],[class*=Zoom],[class*=magnif]').map(el => ({ cls: (el.className || '').toString().slice(0, 80), imgs: el.querySelectorAll('img').length, w: Math.round(el.getBoundingClientRect().width), h: Math.round(el.getBoundingClientRect().height) })).slice(0, 10);
  const options = q('[class*=option],[class*=Option],[class*=variant],[class*=Variant],[class*=swatch],[class*=Swatch],[class*=attribute],[class*=Attribute],[class*=configurable],[class*=Configurable],[role=radiogroup]').filter(el => !el.closest('footer') && !el.closest('header')).map(el => ({ tag: el.tagName, cls: (el.className || '').toString().slice(0, 80), text: txt(el.innerText).slice(0, 300), items: Array.from(el.querySelectorAll('button,label,[role=radio],li,a,input')).map(i => ({ tag: i.tagName, t: txt(i.innerText).slice(0, 40), aria: i.getAttribute('aria-label'), title: i.getAttribute('title'), sel: i.getAttribute('aria-checked') || i.getAttribute('aria-pressed') || i.getAttribute('aria-selected') || (i.className || '').toString().includes('active') || (i.className || '').toString().includes('selected'), disabled: i.disabled || i.getAttribute('aria-disabled'), bg: getComputedStyle(i).backgroundColor, h: i.getAttribute('href') })).filter(i => i.t || i.aria || i.title || i.h).slice(0, 20) })).filter(o => o.items.length).slice(0, 15);
  const priceBox = q('[class*=price],[class*=Price]').filter(el => el.getBoundingClientRect().top + scrollY < 1600).map(el => ({ cls: (el.className || '').toString().slice(0, 70), text: txt(el.innerText).slice(0, 120) })).slice(0, 12);
  const stock = (txt(document.body.innerText).match(/(متوفر|غير متوفر|نفذت الكمية|متاح|كمية محدودة|آخر قطعة|اخر قطعة|in stock|out of stock)[^.]{0,40}/gi) || []).slice(0, 8);
  const delivery = (txt(document.body.innerText).match(/(التوصيل|توصيل|الشحن|شحن|يصل|الاستلام|استلام)[^.]{0,80}/g) || []).slice(0, 12);
  const warranty = (txt(document.body.innerText).match(/(ضمان|الضمان|warranty)[^.]{0,80}/gi) || []).slice(0, 8);
  const installment = (txt(document.body.innerText).match(/(تقسيط|قسط|أقساط|اقساط|شهر|valu|فاليو|سهولة|souhoola|كونتكت|contact|أمان|aman|بريميوم|premium|forsa|فورصة|halan|حالا|فوري|لاكي|lucky|mogo|موجو|بنك|بطاقة)[^.]{0,80}/gi) || []).filter((v, i, a) => a.indexOf(v) === i).slice(0, 25);
  const tabs = q('[role=tab],[role=tablist] *,[class*=tab],[class*=Tab],[class*=accordion],[class*=Accordion],summary,details').map(el => ({ tag: el.tagName, role: el.getAttribute('role'), cls: (el.className || '').toString().slice(0, 60), text: txt(el.innerText).slice(0, 60), state: el.getAttribute('aria-selected') || el.getAttribute('aria-expanded') || (el.open !== undefined ? String(el.open) : null) })).filter(t => t.text).slice(0, 40);
  const share = q('[class*=share],[class*=Share],a[href*="facebook.com/sharer"],a[href*="twitter.com/intent"],a[href*="wa.me"],a[href*="whatsapp"]').map(el => ({ tag: el.tagName, cls: (el.className || '').toString().slice(0, 60), text: txt(el.innerText).slice(0, 40), h: el.getAttribute('href') })).slice(0, 10);
  const reviews = q('[class*=review],[class*=Review],[class*=rating],[class*=Rating],[class*=stars]').map(el => ({ tag: el.tagName, cls: (el.className || '').toString().slice(0, 60), text: txt(el.innerText).slice(0, 120), top: Math.round(el.getBoundingClientRect().top + scrollY) })).filter(r => r.text).slice(0, 15);
  const qna = (txt(document.body.innerText).match(/(سؤال|أسئلة|اسئلة|الأسئلة|Q&A|اسأل)[^.]{0,80}/g) || []).slice(0, 6);
  const specTables = q('table').map(t => ({ rows: t.rows.length, cls: (t.className || '').toString().slice(0, 50), sample: Array.from(t.rows).slice(0, 12).map(r => Array.from(r.cells).map(c => txt(c.innerText).slice(0, 50)).join(' | ')) })).slice(0, 6);
  const specLists = q('dl, [class*=spec] ul, [class*=Spec] ul, [class*=attribute] ul, [class*=feature] ul, [class*=Feature] ul').map(el => ({ tag: el.tagName, cls: (el.className || '').toString().slice(0, 60), text: txt(el.innerText).slice(0, 500) })).slice(0, 6);
  const sections = Array.from(document.querySelectorAll('h2,h3,h4')).filter(vis).map(h => ({ tag: h.tagName, text: txt(h.innerText).slice(0, 80), top: Math.round(h.getBoundingClientRect().top + scrollY) })).slice(0, 60);
  const ctas = q('button,a[class*=btn],a[class*=Btn],[role=button]').map(b => ({ tag: b.tagName, text: txt(b.innerText).slice(0, 50), aria: b.getAttribute('aria-label'), cls: (b.className || '').toString().slice(0, 70), top: Math.round(b.getBoundingClientRect().top + scrollY), disabled: b.disabled })).filter(b => b.text || b.aria).filter(b => !/favorite|قارن المنتج|previous slide|next slide/.test(b.aria || '')).slice(0, 60);
  const qty = q('input[type=number], [class*=qty], [class*=Qty], [class*=quantity], [class*=Quantity]').map(el => ({ tag: el.tagName, cls: (el.className || '').toString().slice(0, 60), text: txt(el.innerText).slice(0, 40), value: el.value })).slice(0, 6);
  const seller = (txt(document.body.innerText).match(/(منتج من|البائع|يباع بواسطة|يتم البيع|sold by|متجر شريك)[^.]{0,60}/gi) || []).slice(0, 6);
  const sku = (txt(document.body.innerText).match(/(SKU|رقم المنتج|كود المنتج|الموديل)[^.]{0,40}/gi) || []).slice(0, 4);
  const related = Array.from(document.querySelectorAll('h2,h3')).filter(vis).map(h => ({ text: txt(h.innerText).slice(0, 60), cards: (h.parentElement && h.parentElement.querySelectorAll('.ProductCardPlpGrid, [class^=ProductCard]').length) || (h.closest('section') && h.closest('section').querySelectorAll('.ProductCardPlpGrid, [class^=ProductCard]').length) || 0 })).filter(x => x.cards > 0).slice(0, 10);
  const breadcrumb = q('[class*=breadcrumb],[class*=Breadcrumb],nav ol').map(b => txt(b.innerText).slice(0, 200)).slice(0, 2);
  const sticky = q('div,section,aside,nav').map(el => { const cs = getComputedStyle(el); return { pos: cs.position, cls: (el.className || '').toString().slice(0, 70), text: txt(el.innerText).slice(0, 120), top: Math.round(el.getBoundingClientRect().top), h: Math.round(el.getBoundingClientRect().height) }; }).filter(x => (x.pos === 'sticky' || x.pos === 'fixed') && x.h > 20 && x.h < 1000).slice(0, 12);
  const ld = Array.from(document.querySelectorAll('script[type="application/ld+json"]')).map(s => s.textContent.slice(0, 1500)).slice(0, 4);
  return { url: location.href, title: document.title, h1: txt((document.querySelector('h1') || {}).innerText), breadcrumb, gallery, galleryRoots, options, priceBox, stock, delivery, warranty, installment, tabs, share, reviews, qna, specTables, specLists, sections, ctas, qty, seller, sku, related, sticky, ld, bodyText: txt(document.body.innerText).slice(0, 9000) };
})()`;

async function dismissPopups(page) {
  try {
    const closed = await page.evaluate(() => {
      const vis = (el) => { const r = el.getBoundingClientRect(); return r.width > 0 && r.height > 0; };
      const btns = Array.from(document.querySelectorAll('button,[role=button],a')).filter(vis).filter(b => /close|إغلاق|اغلاق/i.test((b.getAttribute('aria-label') || '') + ' ' + (b.getAttribute('title') || '') + ' ' + (b.className || '')) && b.getBoundingClientRect().top > 300);
      btns.forEach(b => b.click());
      return btns.length;
    });
    await page.waitForTimeout(600);
    return closed;
  } catch (e) { return 'dismiss failed ' + e.message; }
}

const PANEL_JS = `(() => {
  const txt = (s) => (s || '').replace(/\\s+/g, ' ').trim();
  const vis = (el) => { const r = el.getBoundingClientRect(); const cs = getComputedStyle(el); return r.width > 150 && r.height > 60 && cs.visibility !== 'hidden' && cs.opacity !== '0' && cs.display !== 'none'; };
  const panels = Array.from(document.querySelectorAll('div,section,aside,[role=dialog]')).filter(vis).filter(el => ['fixed', 'absolute'].includes(getComputedStyle(el).position) && !el.closest('footer') && !el.closest('header.main-navigation') && parseInt(getComputedStyle(el).zIndex || '0') >= 10);
  const outer = panels.filter(p => !panels.some(q => q !== p && q.contains(p)));
  return outer.slice(0, 4).map(p => ({ tag: p.tagName, role: p.getAttribute('role'), cls: (p.className || '').toString().slice(0, 100), w: Math.round(p.getBoundingClientRect().width), h: Math.round(p.getBoundingClientRect().height), top: Math.round(p.getBoundingClientRect().top), left: Math.round(p.getBoundingClientRect().left), items: Array.from(p.querySelectorAll('a,button')).map(a => ({ t: txt(a.innerText).slice(0, 60), h: a.getAttribute('href'), aria: a.getAttribute('aria-label') })).filter(x => x.t || x.aria).slice(0, 30), text: txt(p.innerText).slice(0, 800) }));
})()`;

export default async function ({ page, outPath, launch, log, args }) {
  const L = logger(outPath, 'product');
  const url = args.url || '/ar/smartphones';
  const R = {};
  R.load = await step(L, 'load', () => load(page, L, SITE + url, { scrollSteps: 30 }), 150000);
  R.dismissed = await dismissPopups(page);
  R.extract = await step(L, 'extract', () => extract(page), 60000);
  R.pdp = await step(L, 'pdp', () => page.evaluate(PDP_JS), 60000);
  R.shots = [await shot(page, outPath, 'gap-raya-product-1440.png', true), await shot(page, outPath, 'gap-raya-product-top-1440.png')];

  // Click a second colour/storage option if present and read price/stock changes
  R.optionClick = await step(L, 'option', async () => {
    const info = await page.evaluate(() => {
      const txt = (s) => (s || '').replace(/\s+/g, ' ').trim();
      const vis = (el) => { const r = el.getBoundingClientRect(); return r.width > 0 && r.height > 0; };
      const els = Array.from(document.querySelectorAll('[class*=option] button, [class*=Option] button, [class*=swatch], [class*=Swatch], [class*=variant] a, [class*=Variant] a, [class*=configurable] a, [class*=configurable] button, [class*=Configurable] a, [class*=Configurable] button, [role=radio]')).filter(vis).filter(el => el.getBoundingClientRect().top + scrollY < 1500);
      return els.map(el => ({ tag: el.tagName, t: txt(el.innerText).slice(0, 30), aria: el.getAttribute('aria-label'), title: el.getAttribute('title'), cls: (el.className || '').toString().slice(0, 60), h: el.getAttribute('href'), x: Math.round(el.getBoundingClientRect().left + el.getBoundingClientRect().width / 2), y: Math.round(el.getBoundingClientRect().top + el.getBoundingClientRect().height / 2) })).slice(0, 30);
    });
    const before = await page.evaluate(() => { const txt = (s) => (s || '').replace(/\s+/g, ' ').trim(); return { url: location.href, h1: txt((document.querySelector('h1') || {}).innerText), price: txt((document.querySelector('[class*=price],[class*=Price]') || {}).innerText).slice(0, 80) }; });
    const pick = info.filter(i => !/active|selected/.test(i.cls))[0];
    if (!pick) return { info, before, result: 'no option element to click' };
    await page.mouse.click(pick.x, pick.y); await page.waitForTimeout(3500);
    const after = await page.evaluate(() => { const txt = (s) => (s || '').replace(/\s+/g, ' ').trim(); return { url: location.href, h1: txt((document.querySelector('h1') || {}).innerText), price: txt((document.querySelector('[class*=price],[class*=Price]') || {}).innerText).slice(0, 80) }; });
    await shot(page, outPath, 'gap-raya-product-option-1440.png');
    return { info, picked: pick, before, after };
  }, 60000);

  // Installment plans sheet / tab, if any
  R.installmentUI = await step(L, 'installment', async () => {
    const cand = page.locator('button, a, div[role=button]').filter({ hasText: /خطط التقسيط|التقسيط|تقسيطي|شاهد خطط|اعرف|تفاصيل التقسيط/ }).first();
    if (!(await cand.count())) return 'no installment trigger';
    const bb = await cand.boundingBox(); if (!bb) return 'trigger not visible';
    const text = await cand.innerText();
    await page.mouse.click(bb.x + bb.width / 2, bb.y + bb.height / 2); await page.waitForTimeout(2500);
    const panels = await page.evaluate(PANEL_JS);
    await shot(page, outPath, 'gap-raya-product-installments-1440.png');
    const urlNow = page.url();
    await page.keyboard.press('Escape'); await page.waitForTimeout(500);
    if (urlNow !== R.load) { try { await page.goBack({ waitUntil: 'domcontentloaded', timeout: 30000 }); await page.waitForTimeout(3000); } catch {} }
    return { trigger: text.trim().slice(0, 80), urlNow, panels };
  }, 60000);

  // Add to cart (allowed) then open cart
  if (args.cart !== false) {
    R.addToCart = await step(L, 'add-to-cart', async () => {
      const btn = page.locator('button').filter({ hasText: /أضف إلى السلة|اضف الى السلة|أضف للسلة|اشتري الآن/ }).first();
      if (!(await btn.count())) return 'no add-to-cart button';
      const bb = await btn.boundingBox(); if (!bb) return 'button not visible';
      const label = (await btn.innerText()).trim();
      await page.mouse.click(bb.x + bb.width / 2, bb.y + bb.height / 2); await page.waitForTimeout(4000);
      const panels = await page.evaluate(PANEL_JS);
      const toast = await page.evaluate(() => { const txt = (s) => (s || '').replace(/\s+/g, ' ').trim(); return Array.from(document.querySelectorAll('[class*=toast],[class*=Toast],[class*=notification],[class*=Notification],[role=alert],[role=status],[class*=minicart],[class*=MiniCart],[class*=mini-cart]')).map(el => ({ cls: (el.className || '').toString().slice(0, 60), text: txt(el.innerText).slice(0, 300) })).filter(x => x.text).slice(0, 6); });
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
        const items = q('[class*=CartItem],[class*=cart-item],[class*=cartItem],[class*=CartProduct]').map(el => ({ cls: (el.className || '').toString().slice(0, 60), text: txt(el.innerText).slice(0, 400), btns: Array.from(el.querySelectorAll('button')).map(b => txt(b.innerText).slice(0, 30) || b.getAttribute('aria-label')).filter(Boolean), inputs: Array.from(el.querySelectorAll('input')).map(i => ({ type: i.type, value: i.value })) })).slice(0, 5);
        const totals = q('[class*=total],[class*=Total],[class*=summary],[class*=Summary]').map(el => ({ cls: (el.className || '').toString().slice(0, 60), text: txt(el.innerText).slice(0, 500) })).slice(0, 6);
        const coupon = q('input').map(i => ({ type: i.type, placeholder: i.placeholder, name: i.name, aria: i.getAttribute('aria-label') }));
        const sections = Array.from(document.querySelectorAll('h1,h2,h3,h4')).filter(vis).map(h => txt(h.innerText).slice(0, 60));
        const crossSell = Array.from(document.querySelectorAll('h2,h3')).filter(vis).map(h => ({ text: txt(h.innerText).slice(0, 60), cards: (h.closest('section') || h.parentElement).querySelectorAll('.ProductCardPlpGrid, [class^=ProductCard]').length })).filter(x => x.cards > 0);
        const ctas = q('button,a[class*=btn],a[class*=Btn]').map(b => ({ tag: b.tagName, text: txt(b.innerText).slice(0, 50), aria: b.getAttribute('aria-label'), h: b.getAttribute('href'), cls: (b.className || '').toString().slice(0, 60) })).filter(b => b.text || b.aria).slice(0, 40);
        return { items, totals, coupon, sections, crossSell, ctas, bodyText: txt(document.body.innerText).slice(0, 3000) };
      });
      const shots = [await shot(page, outPath, 'gap-raya-cart-1440.png', true), await shot(page, outPath, 'gap-raya-cart-top-1440.png')];
      return { url: page.url(), title: ex.title, h1: ex.h1, cart, shots };
    }, 120000);
    await page.waitForTimeout(6000);
    R.checkout = await step(L, 'checkout', async () => {
      const btn = page.locator('a, button').filter({ hasText: /إتمام الشراء|اتمام الشراء|الدفع|إتمام الطلب|اتمام الطلب|متابعة الشراء|الذهاب للدفع|اطلب الآن|شراء الآن/ }).first();
      let how = 'button';
      if (await btn.count()) { const bb = await btn.boundingBox(); if (bb) { await page.mouse.click(bb.x + bb.width / 2, bb.y + bb.height / 2); } else how = 'direct'; } else how = 'direct';
      if (how === 'direct') { await page.goto(SITE + '/ar/checkout', { waitUntil: 'commit', timeout: 45000 }); }
      try { await page.waitForLoadState('load', { timeout: 30000 }); } catch {}
      await page.waitForTimeout(6000);
      await dismissPopups(page);
      const ex = await extract(page);
      const co = await page.evaluate(() => {
        const txt = (s) => (s || '').replace(/\s+/g, ' ').trim();
        const vis = (el) => { const r = el.getBoundingClientRect(); return r.width > 0 && r.height > 0; };
        const q = (s) => Array.from(document.querySelectorAll(s)).filter(vis);
        const steps = q('[class*=step],[class*=Step],[class*=progress],[class*=Progress],ol li').map(el => ({ cls: (el.className || '').toString().slice(0, 60), text: txt(el.innerText).slice(0, 120) })).filter(s => s.text).slice(0, 12);
        const fields = Array.from(document.querySelectorAll('input,select,textarea')).map(i => ({ tag: i.tagName, type: i.type, name: i.name, id: i.id, placeholder: i.placeholder, required: i.required, visible: vis(i), label: i.labels && i.labels[0] ? txt(i.labels[0].innerText).slice(0, 50) : (i.getAttribute('aria-label') || ''), autocomplete: i.autocomplete, options: i.tagName === 'SELECT' ? Array.from(i.options).map(o => txt(o.textContent).slice(0, 30)).slice(0, 12) : undefined })).slice(0, 60);
        const radios = q('[role=radio],input[type=radio],[class*=radio],[class*=Radio],[class*=payment],[class*=Payment],[class*=shipping],[class*=Shipping]').map(el => ({ tag: el.tagName, cls: (el.className || '').toString().slice(0, 60), text: txt(el.innerText).slice(0, 120), name: el.name, value: el.value })).filter(r => r.text || r.value).slice(0, 30);
        const sections = Array.from(document.querySelectorAll('h1,h2,h3,h4,legend')).filter(vis).map(h => txt(h.innerText).slice(0, 60));
        const ctas = q('button,a[class*=btn]').map(b => ({ text: txt(b.innerText).slice(0, 50), aria: b.getAttribute('aria-label'), disabled: b.disabled })).filter(b => b.text || b.aria).slice(0, 30);
        const logos = q('img').map(i => (i.alt || i.src.split('/').pop()).slice(0, 60)).slice(0, 40);
        return { steps, fields, radios, sections, ctas, logos, bodyText: txt(document.body.innerText).slice(0, 4000) };
      });
      const shots = [await shot(page, outPath, 'gap-raya-checkout-1440.png', true), await shot(page, outPath, 'gap-raya-checkout-top-1440.png')];
      return { how, url: page.url(), title: ex.title, h1: ex.h1, co, shots };
    }, 120000);
  }
  R.desktopFailed = hostsOf(log);
  save(outPath, 'gap-raya-product-desktop.json', R);

  await page.waitForTimeout(8000);
  const m = await launch({ mobile: true });
  const M = {};
  try {
    M.load = await step(L, 'm-load', () => load(m.page, L, SITE + url, { scrollSteps: 30 }), 150000);
    M.dismissed = await dismissPopups(m.page);
    M.pdp = await step(L, 'm-pdp', () => m.page.evaluate(PDP_JS), 60000);
    M.shots = [await shot(m.page, outPath, 'gap-raya-product-mobile.png', true), await shot(m.page, outPath, 'gap-raya-product-top-mobile.png')];
    M.failed = hostsOf(m.log);
  } finally { await m.close(); }
  save(outPath, 'gap-raya-product-mobile.json', M);
  return { url: R.load, h1: R.pdp && R.pdp.h1, options: R.pdp && R.pdp.options && R.pdp.options.map(o => ({ cls: o.cls, n: o.items.length, text: o.text.slice(0, 100) })), sections: R.pdp && R.pdp.sections && R.pdp.sections.map(s => s.text), optionClick: R.optionClick && { picked: R.optionClick.picked, before: R.optionClick.before, after: R.optionClick.after, n: R.optionClick.info && R.optionClick.info.length }, installment: R.installmentUI && (R.installmentUI.panels ? { trigger: R.installmentUI.trigger, url: R.installmentUI.urlNow, n: R.installmentUI.panels.length } : R.installmentUI), addToCart: R.addToCart && { label: R.addToCart.label, url: R.addToCart.urlAfter, toast: R.addToCart.toast, count: R.addToCart.cartCount, panels: R.addToCart.panels && R.addToCart.panels.length }, cart: R.cart && { url: R.cart.url, h1: R.cart.h1, sections: R.cart.cart && R.cart.cart.sections }, checkout: R.checkout && { how: R.checkout.how, url: R.checkout.url, h1: R.checkout.h1, sections: R.checkout.co && R.checkout.co.sections, fields: R.checkout.co && R.checkout.co.fields.length }, mobileSticky: M.pdp && M.pdp.sticky, desktopFailed: R.desktopFailed };
}
