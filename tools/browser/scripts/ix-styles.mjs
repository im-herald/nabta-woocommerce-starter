// Computed-style probe: why some primary buttons render white (cart proceed, login/register, lost password), image load
// completeness on the home page after a slow scroll, and body/wrapper classes.
import { makeTools } from './ix-lib.mjs';

export default async function (ctx) {
  const { page } = ctx;
  const t = makeTools(ctx, 'review-r1/interactive');
  const probe = (sel) => page.evaluate((s) => { const el = document.querySelector(s); if (!el) return { sel: s, missing: true }; const cs = getComputedStyle(el); const rules = []; try { for (const sheet of document.styleSheets) { let list; try { list = sheet.cssRules; } catch { continue; } const walk = (rs) => { for (const r of rs) { if (r.cssRules && r.type !== 1) { walk(r.cssRules); continue; } if (r.selectorText && r.style && (r.style.background || r.style.backgroundColor || r.style.getPropertyValue('--btn-bg')) && (() => { try { return el.matches(r.selectorText); } catch { return false; } })()) rules.push({ src: (sheet.href || 'inline').split('/').pop().slice(0, 30), sel: r.selectorText.slice(0, 90), bg: r.style.backgroundColor || r.style.background || '', btnBg: r.style.getPropertyValue('--btn-bg') }); } }; walk(list); } } catch (e) { rules.push({ err: String(e) }); } return { sel: s, cls: el.className.slice(0, 120), bg: cs.backgroundColor, color: cs.color, btnBg: cs.getPropertyValue('--btn-bg').trim(), inWoo: !!el.closest('.woocommerce'), rules: rules.slice(-8) }; }, sel);

  await t.step('cart-proceed', async () => {
    await t.go('/?add-to-cart=22', { scroll: false });
    await t.go('/cart/', { scroll: false });
    t.rec('cart-proceed-btn', await probe('.wc-proceed-to-checkout a.checkout-button'));
    t.rec('cart-continue-btn', await probe('.wc-proceed-to-checkout a:not(.checkout-button), .cart-continue, .nabta-cart__aside a.button--ghost'));
    t.rec('cart-body', { body: await page.evaluate(() => document.body.className), wrappers: await page.evaluate(() => Array.from(document.querySelectorAll('main > div, main > section')).map(e => e.className).slice(0, 5)) });
  });

  await t.step('auth-buttons', async () => {
    await t.go('/my-account/', { scroll: false });
    t.rec('login-btn', await probe('button[name="login"]'));
    t.rec('login-input', await page.evaluate(() => { const i = document.getElementById('username'); const cs = getComputedStyle(i); return { h: i.getBoundingClientRect().height, border: cs.borderBottomWidth + ' ' + cs.borderBottomColor, radius: cs.borderRadius, bg: cs.backgroundColor }; }));
    await t.go('/my-account/?action=register', { scroll: false });
    t.rec('register-btn', await probe('button[name="register"]'));
    t.rec('name-fields', await page.evaluate(() => { const f = document.getElementById('nabta_first_name'); const row = f.closest('.nabta-field-row'); const p = f.closest('.form-row'); return { inputW: Math.round(f.getBoundingClientRect().width), rowDisplay: row ? getComputedStyle(row).display : null, rowCols: row ? getComputedStyle(row).gridTemplateColumns : null, pW: Math.round(p.getBoundingClientRect().width), pClass: p.className, size: f.getAttribute('size'), inputDisplay: getComputedStyle(f).display, inputWidth: getComputedStyle(f).width }; }));
    t.rec('register-notices-container', await page.evaluate(() => ({ noticeWrappers: document.querySelectorAll('.woocommerce-notices-wrapper').length, inCard: !!document.querySelector('.auth .woocommerce-notices-wrapper, .auth__form .woocommerce-notices-wrapper') })));
    await t.go('/my-account/lost-password/', { scroll: false });
    t.rec('lost-btn', await probe('form.lost_reset_password button[type="submit"]'));
  });

  await t.step('home-images', async () => {
    await t.go('/', { scroll: false });
    await page.evaluate(async () => { const h = document.documentElement.scrollHeight; for (let y = 0; y < h; y += 300) { window.scrollTo(0, y); await new Promise(r => setTimeout(r, 120)); } window.scrollTo(0, 0); });
    await page.waitForTimeout(2500);
    t.rec('home-images', await page.evaluate(() => { const imgs = Array.from(document.images); return { total: imgs.length, notLoaded: imgs.filter(i => !(i.complete && i.naturalWidth > 0)).map(i => ({ src: (i.currentSrc || i.src).split('/').pop().slice(0, 50), loading: i.getAttribute('loading'), complete: i.complete, nw: i.naturalWidth, alt: (i.alt || '').slice(0, 30) })).slice(0, 12) }; }));
    await t.shot('home-after-slow-scroll', { full: true });
  });

  await t.step('card-classes', async () => {
    await t.go('/shop/', { scroll: false });
    t.rec('card-button-classes', await page.locator('ul.products .product-card .product-card__actions a, ul.products .product-card .product-card__actions button').evaluateAll(a => a.slice(0, 4).map(x => ({ tag: x.tagName, cls: x.className, href: (x.getAttribute('href') || '').replace('http://store-demo.local', ''), data: Object.keys(x.dataset).join(',') }))));
    t.rec('price-input-digits', await page.evaluate(() => { const i = document.querySelector('input[name="min_price"]'); return { type: i.type, lang: i.getAttribute('lang') || i.closest('[lang]')?.getAttribute('lang'), inputmode: i.inputMode, value: i.value }; }));
  });

  return t.steps;
}
