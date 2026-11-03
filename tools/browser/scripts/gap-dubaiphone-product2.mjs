// Second pass on the product page: color switch, payment-plans dialog, tabs, add to cart, mini cart, cart with item, checkout entry.
// Read-only: no personal data entered; nothing submitted beyond adding an item to the cart.
import { SITE, logger, step, load, shot, hostsOf, extract, save } from './gap-dubaiphone-lib.mjs';
const PRODUCT = SITE + '/shop/samsung-galaxy-s26-ultra-dual-sim-256gb-12gb-ram-5g';

const DIALOGS = `(() => { const txt = (s) => (s || '').replace(/\\s+/g, ' ').trim(); const vis = (el) => { const r = el.getBoundingClientRect(); const cs = getComputedStyle(el); return r.width > 120 && r.height > 60 && cs.visibility !== 'hidden' && cs.display !== 'none'; }; return Array.from(document.querySelectorAll('[role=dialog],[role=alertdialog],[data-state=open][data-slot*=sheet],[data-state=open][data-slot*=drawer],[data-state=open][data-slot*=popover],[data-state=open][data-slot*=collapsible],[data-state=open][data-slot*=accordion-content],[data-sonner-toast],[role=status]')).filter(vis).map(d => ({ role: d.getAttribute('role'), slot: d.getAttribute('data-slot'), text: txt(d.innerText).slice(0, 1200), buttons: Array.from(d.querySelectorAll('button,a')).map(b => txt(b.innerText).slice(0, 40) || b.getAttribute('aria-label')).filter(Boolean).slice(0, 25), inputs: Array.from(d.querySelectorAll('input,select')).map(i => i.type + ':' + (i.placeholder || i.name || '')).slice(0, 10), imgs: Array.from(d.querySelectorAll('img')).map(i => (i.alt || i.src.split('/').pop()).slice(0, 40)).slice(0, 12), tables: d.querySelectorAll('table').length })); })()`;

const CART = `(() => {
  const txt = (s) => (s || '').replace(/\\s+/g, ' ').trim();
  const vis = (el) => { const r = el.getBoundingClientRect(); return r.width > 0 && r.height > 0; };
  const main = document.querySelector('main') || document.body;
  return {
    h1: txt((main.querySelector('h1') || {}).innerText), title: document.title, lang: document.documentElement.lang, dir: document.documentElement.dir,
    text: txt(main.innerText).slice(0, 6000),
    inputs: Array.from(main.querySelectorAll('input,select,textarea')).map(i => ({ tag: i.tagName, type: i.type, name: i.name, id: i.id, placeholder: i.placeholder, value: (i.value || '').slice(0, 30), required: i.required, visible: vis(i), label: (i.labels && i.labels[0]) ? txt(i.labels[0].innerText).slice(0, 60) : null, aria: i.getAttribute('aria-label'), autocomplete: i.autocomplete, opts: i.tagName === 'SELECT' ? Array.from(i.options).slice(0, 12).map(o => o.text.slice(0, 30)) : undefined })).slice(0, 80),
    buttons: Array.from(main.querySelectorAll('button,a[role=button],[role=combobox]')).filter(vis).map(b => ({ t: txt(b.innerText).slice(0, 50) || b.getAttribute('aria-label') || '[icon]', disabled: b.disabled, role: b.getAttribute('role'), state: b.getAttribute('data-state') || b.getAttribute('aria-checked'), top: Math.round(b.getBoundingClientRect().top + scrollY) })).slice(0, 80),
    links: Array.from(main.querySelectorAll('a[href]')).filter(vis).map(a => ({ t: txt(a.innerText).slice(0, 50), h: a.getAttribute('href') })).filter(a => a.t).slice(0, 80),
    radios: Array.from(main.querySelectorAll('[role=radio],input[type=radio],[role=checkbox],input[type=checkbox]')).map(r => ({ role: r.getAttribute('role') || r.type, t: txt((r.closest('label') || r.parentElement || {}).innerText).slice(0, 120), state: r.getAttribute('aria-checked') || r.checked, aria: r.getAttribute('aria-label'), visible: vis(r) })).slice(0, 40),
    headings: Array.from(main.querySelectorAll('h1,h2,h3,h4,legend,label')).filter(vis).map(h => ({ tag: h.tagName, t: txt(h.innerText).slice(0, 80), top: Math.round(h.getBoundingClientRect().top + scrollY) })).filter(x => x.t).slice(0, 100),
    articles: main.querySelectorAll('article').length,
    imgs: Array.from(main.querySelectorAll('img')).filter(vis).map(i => (i.alt || i.src.split('/').pop()).slice(0, 50)).slice(0, 40),
    steps: Array.from(main.querySelectorAll('ol li, [class*=step], [class*=Step], [aria-current]')).filter(vis).map(s => txt(s.innerText).slice(0, 50)).filter(Boolean).slice(0, 20),
    header: txt((document.querySelector('header') || document.body.firstElementChild || {}).innerText).slice(0, 300)
  };
})()`;

export default async function ({ page, outPath, log }) {
  const L = logger(outPath, 'product2');
  const R = {};
  R.load = await step(L, 'load', () => load(page, L, PRODUCT, { scrollSteps: 20 }), 120000);
  const esc = async () => { await page.keyboard.press('Escape'); await page.waitForTimeout(500); };
  const peek = async (name, sel, shotName) => step(L, name, async () => {
    const b = page.locator(sel).first(); if (!(await b.count())) return 'not found';
    await b.scrollIntoViewIfNeeded(); await page.waitForTimeout(200);
    const url0 = page.url();
    await b.click({ timeout: 8000 }); await page.waitForTimeout(1800);
    const d = await page.evaluate(DIALOGS);
    await shot(page, outPath, shotName);
    const r = { url: page.url(), navigated: page.url() !== url0, dialogs: d };
    await esc();
    return r;
  }, 30000);

  R.color = await step(L, 'color', async () => {
    const before = await page.evaluate(() => ({ url: location.href, img: (document.querySelector('main img') || {}).currentSrc, price: ((document.querySelector('main').innerText.match(/[\d,]+\s*ج\.م/) || [])[0]), gal: document.querySelectorAll('main button[aria-label^="View product"]').length }));
    const b = page.locator('main button[aria-label^="اختر لون"]').nth(1);
    if (!(await b.count())) return 'no color buttons';
    const aria = await b.getAttribute('aria-label');
    await b.scrollIntoViewIfNeeded(); await b.click({ timeout: 8000 }); await page.waitForTimeout(3000);
    const after = await page.evaluate(() => ({ url: location.href, img: (document.querySelector('main img') || {}).currentSrc, price: ((document.querySelector('main').innerText.match(/[\d,]+\s*ج\.م/) || [])[0]), gal: document.querySelectorAll('main button[aria-label^="View product"]').length, selected: Array.from(document.querySelectorAll('main button[aria-label^="اختر لون"], main button[aria-label*="غير متوفر"]')).map(x => ({ a: x.getAttribute('aria-label'), state: x.getAttribute('data-state') || x.getAttribute('aria-pressed') || x.getAttribute('aria-checked'), cls: x.className.toString().slice(0, 80) })) }));
    await page.evaluate(() => scrollTo(0, 500)); await page.waitForTimeout(400);
    await shot(page, outPath, 'gap-dubaiphone-product-color-1440.png');
    return { aria, before, after };
  }, 40000);
  R.plans = await peek('plans', 'main button:has-text("تعرف على خطط الدفع")', 'gap-dubaiphone-product-plans-1440.png');
  R.more = await peek('more', 'main button:has-text("المزيد")', 'gap-dubaiphone-product-more-1440.png');
  R.points = await peek('points', 'main button:has-text("احسب")', 'gap-dubaiphone-product-points-1440.png');
  R.branch = await peek('branch', 'main button:has-text("احجز في أقرب فرع")', 'gap-dubaiphone-product-branch-1440.png');
  R.city = await peek('city', 'main [role=combobox]:has-text("القاهرة")', 'gap-dubaiphone-product-city-1440.png');
  R.cityOpts = await step(L, 'cityopts', async () => { const b = page.locator('main [role=combobox]:has-text("القاهرة")').first(); if (!(await b.count())) return 'nf'; await b.click({ timeout: 8000 }); await page.waitForTimeout(1000); const o = await page.evaluate(() => Array.from(document.querySelectorAll('[role=option],[role=listbox] *')).map(x => (x.innerText || '').trim()).filter(Boolean).slice(0, 40)); await esc(); return o; }, 20000);
  R.qtyOpts = await step(L, 'qtyopts', async () => { const b = page.locator('main [role=combobox]').filter({ hasText: /^1$/ }).first(); if (!(await b.count())) return 'nf'; await b.scrollIntoViewIfNeeded(); await b.click({ timeout: 8000 }); await page.waitForTimeout(1000); const o = await page.evaluate(() => Array.from(document.querySelectorAll('[role=option]')).map(x => (x.innerText || '').trim()).filter(Boolean).slice(0, 20)); await esc(); return o; }, 20000);
  R.bundle = await step(L, 'bundle', () => page.evaluate(() => { const txt = (s) => (s || '').replace(/\s+/g, ' ').trim(); const h = Array.from(document.querySelectorAll('main h3')).find(x => /عرض خاص/.test(x.innerText)); if (!h) return 'nf'; const box = h.parentElement; return { text: txt(box.innerText).slice(0, 600), inputs: Array.from(box.querySelectorAll('input,[role=checkbox]')).map(i => ({ type: i.type || i.getAttribute('role'), checked: i.checked || i.getAttribute('aria-checked'), label: txt((i.closest('label') || {}).innerText).slice(0, 100) })) }; }), 15000);
  R.tabs = await step(L, 'tabs', async () => {
    const out = [];
    for (const name of ['معلومات إضافية', 'محتويات العلبة', 'الاستبدال و الاسترجاع', 'الوصف']) {
      const t = page.locator('main button, main [role=tab], main a').filter({ hasText: name }).first();
      if (!(await t.count())) { out.push({ name, missing: true }); continue; }
      try { await t.scrollIntoViewIfNeeded(); await t.click({ timeout: 6000 }); await page.waitForTimeout(1200); } catch (e) { out.push({ name, err: e.message.slice(0, 80) }); continue; }
      const d = await page.evaluate((name) => { const txt = (s) => (s || '').replace(/\s+/g, ' ').trim(); const t = Array.from(document.querySelectorAll('main button, main [role=tab], main a')).find(b => txt(b.innerText) === name); const bar = t && (t.closest('[role=tablist]') || t.parentElement); const panel = bar && (bar.nextElementSibling || bar.parentElement.nextElementSibling); const sec = panel || document.querySelector('main'); return { url: location.href, state: t && (t.getAttribute('data-state') || t.getAttribute('aria-selected') || t.className.toString().slice(0, 60)), panelText: txt((sec || {}).innerText).slice(0, 900), tables: sec ? sec.querySelectorAll('table').length : 0, rows: sec ? sec.querySelectorAll('tr').length : 0, rowsSample: sec ? Array.from(sec.querySelectorAll('tr')).slice(0, 10).map(r => Array.from(r.cells).map(c => txt(c.innerText).slice(0, 40)).join(' | ')) : [] }; }, name);
      await shot(page, outPath, 'gap-dubaiphone-product-tab-' + out.length + '-1440.png');
      out.push({ name, ...d });
    }
    return out;
  }, 90000);
  R.wishlist = await peek('wishlist', 'main button[aria-label="أضف إلى قائمة الأمنيات"]', 'gap-dubaiphone-product-wishlist-1440.png');
  if (R.wishlist && R.wishlist.navigated) { L('wishlist navigated to ' + page.url() + ', going back'); await page.goBack({ waitUntil: 'load', timeout: 45000 }).catch(() => {}); await page.waitForTimeout(3000); if (!/\/shop\//.test(page.url())) { await load(page, L, PRODUCT, { scrollSteps: 5 }); } }
  R.addToCart = await step(L, 'addtocart', async () => {
    const btn = page.locator('main button').filter({ hasText: 'أضف إلى السلة' }).first();
    if (!(await btn.count())) return { note: 'no add-to-cart button' };
    await btn.scrollIntoViewIfNeeded(); await btn.click({ timeout: 8000 }); await page.waitForTimeout(3500);
    const d = await page.evaluate(DIALOGS);
    const badge = await page.evaluate(() => (document.querySelector('button[aria-label="السلة"]') || {}).innerText);
    await shot(page, outPath, 'gap-dubaiphone-product-addtocart-1440.png');
    return { url: page.url(), dialogs: d, cartBadge: badge };
  }, 45000);
  R.miniCart = await step(L, 'minicart', async () => {
    await esc(); await page.evaluate(() => scrollTo(0, 0)); await page.waitForTimeout(400);
    const b = page.locator('button[aria-label="السلة"]').first();
    if (!(await b.count())) return 'no header cart button';
    await b.click({ timeout: 8000 }); await page.waitForTimeout(2000);
    const d = await page.evaluate(DIALOGS);
    await shot(page, outPath, 'gap-dubaiphone-product-minicart-1440.png');
    const r = { url: page.url(), dialogs: d }; await esc(); return r;
  }, 30000);
  R.failed = hostsOf(log);
  save(outPath, 'gap-dubaiphone-product2.json', R);

  await page.waitForTimeout(12000);
  const C = {};
  C.load = await step(L, 'cart-load', () => load(page, L, SITE + '/cart', { scrollSteps: 8 }), 120000);
  C.cart = await step(L, 'cart-data', () => page.evaluate(CART), 60000);
  C.shots = [await shot(page, outPath, 'gap-dubaiphone-cart-1440.png', true), await shot(page, outPath, 'gap-dubaiphone-cart-top-1440.png')];
  C.qty = await step(L, 'cart-qty', async () => {
    const plus = page.locator('main button[aria-label*="زيادة"], main button[aria-label*="increase" i], main button[aria-label*="plus" i], main button:has-text("+")').first();
    const before = await page.evaluate(() => (document.querySelector('main') || document.body).innerText.replace(/\s+/g, ' ').slice(0, 1500));
    if (!(await plus.count())) return { note: 'no + button', before };
    await plus.click({ timeout: 8000 }); await page.waitForTimeout(3000);
    const after = await page.evaluate(() => (document.querySelector('main') || document.body).innerText.replace(/\s+/g, ' ').slice(0, 1500));
    await shot(page, outPath, 'gap-dubaiphone-cart-qty2-1440.png');
    const minus = page.locator('main button[aria-label*="تقليل"], main button[aria-label*="decrease" i], main button[aria-label*="minus" i], main button:has-text("-")').first();
    if (await minus.count()) { await minus.click({ timeout: 8000 }).catch(() => {}); await page.waitForTimeout(2000); }
    return { before, after };
  }, 40000);
  C.coupon = await step(L, 'cart-coupon', () => page.evaluate(() => { const txt = (s) => (s || '').replace(/\s+/g, ' ').trim(); const i = Array.from(document.querySelectorAll('main input')).find(x => /كود|كوبون|خصم|coupon|promo|voucher/i.test((x.placeholder || '') + (x.name || '') + (x.getAttribute('aria-label') || ''))); return i ? { placeholder: i.placeholder, name: i.name, btn: txt((i.parentElement.querySelector('button') || i.parentElement.parentElement.querySelector('button') || {}).innerText) } : 'no coupon input'; }), 15000);
  C.failed = hostsOf(log);
  save(outPath, 'gap-dubaiphone-cart.json', C);

  await page.waitForTimeout(12000);
  const K = {};
  K.nav = await step(L, 'checkout-nav', async () => {
    const b = page.locator('main a, main button').filter({ hasText: /إتمام|اتمام|الدفع|checkout|متابعة|اكمال|إكمال|الشراء/ }).first();
    let via = 'direct';
    if (await b.count()) { via = (await b.innerText()).trim(); await b.click({ timeout: 8000 }); try { await page.waitForURL(u => !/\/cart\/?$/.test(u.toString()), { timeout: 20000 }); } catch {} }
    else await page.goto(SITE + '/checkout', { waitUntil: 'commit', timeout: 45000 });
    try { await page.waitForLoadState('load', { timeout: 30000 }); } catch {}
    await page.waitForTimeout(4000);
    await page.evaluate(async () => { for (let y = 0; y < 3000; y += 600) { scrollTo(0, y); await new Promise(r => setTimeout(r, 100)); } scrollTo(0, 0); });
    return { via, url: page.url() };
  }, 90000);
  K.checkout = await step(L, 'checkout-data', () => page.evaluate(CART), 60000);
  K.shots = [await shot(page, outPath, 'gap-dubaiphone-checkout-1440.png', true), await shot(page, outPath, 'gap-dubaiphone-checkout-top-1440.png')];
  K.guest = await step(L, 'checkout-guest', async () => {
    // If a guest/continue option exists, click it (no data entered) to reveal the address step
    const g = page.locator('main button, main a').filter({ hasText: /ضيف|بدون تسجيل|guest|متابعة كضيف|Continue as guest/i }).first();
    if (!(await g.count())) return 'no guest option';
    const t = (await g.innerText()).trim(); await g.click({ timeout: 8000 }); await page.waitForTimeout(3000);
    const d = await page.evaluate(CART); await shot(page, outPath, 'gap-dubaiphone-checkout-guest-1440.png');
    return { clicked: t, url: page.url(), data: d };
  }, 40000);
  K.failed = hostsOf(log);
  save(outPath, 'gap-dubaiphone-checkout.json', K);
  return { color: R.color && R.color.after && R.color.after.url, plans: R.plans && R.plans.dialogs && R.plans.dialogs.length, tabs: Array.isArray(R.tabs) ? R.tabs.map(t => t.name + ':' + (t.missing ? 'missing' : t.err ? 'err' : 'ok')) : R.tabs, wishlistNav: R.wishlist && R.wishlist.url, add: R.addToCart && { dialogs: (R.addToCart.dialogs || []).length, badge: R.addToCart.cartBadge }, mini: R.miniCart && R.miniCart.dialogs && R.miniCart.dialogs.length, cart: { url: C.load, title: C.cart && C.cart.title, lang: C.cart && C.cart.lang, inputs: C.cart && C.cart.inputs.length, coupon: C.coupon }, checkout: { nav: K.nav, title: K.checkout && K.checkout.title, inputs: K.checkout && K.checkout.inputs.length, guest: typeof K.guest === 'string' ? K.guest : K.guest && K.guest.clicked }, failed: K.failed };
}
