// Shared helpers for the Raya Shop reference exploration scripts (read-only browsing; no forms submitted).
import fs from 'node:fs';

export const SITE = 'https://www.rayashop.com';

export function logger(outPath, name) {
  const f = outPath('gap-raya-log.txt');
  return (m) => fs.appendFileSync(f, new Date().toISOString() + ' [' + name + '] ' + m + '\n');
}

/** Run fn with a watchdog; never throws, returns value or {error}. */
export async function step(L, name, fn, ms = 45000) {
  L('step ' + name);
  let t;
  try {
    const r = await Promise.race([fn(), new Promise((_, rej) => { t = setTimeout(() => rej(new Error('watchdog ' + ms + 'ms')), ms); })]);
    L('done ' + name);
    return r;
  } catch (e) { L('ERR ' + name + ': ' + (e && e.message)); return { error: String(e && e.message || e) }; }
  finally { clearTimeout(t); }
}

/** Polite load: commit + dcl + load (bounded) + lazy scroll. */
export async function load(page, L, url, { scrollSteps = 30, wait = 2500 } = {}) {
  const t0 = Date.now();
  await page.goto(url, { waitUntil: 'commit', timeout: 45000 });
  try { await page.waitForLoadState('domcontentloaded', { timeout: 30000 }); } catch {}
  try { await page.waitForLoadState('load', { timeout: 30000 }); } catch {}
  await page.waitForTimeout(wait);
  try {
    await page.evaluate(async (steps) => {
      const step = Math.max(500, innerHeight * 0.9);
      for (let i = 0, y = 0; i < steps && y < document.documentElement.scrollHeight; i++, y += step) { scrollTo(0, y); await new Promise(r => setTimeout(r, 120)); }
      scrollTo(0, 0);
    }, scrollSteps);
  } catch {}
  await page.waitForTimeout(1500);
  L('loaded ' + url + ' -> ' + page.url() + ' in ' + (Date.now() - t0) + 'ms');
  return page.url();
}

export async function shot(page, outPath, name, full = false) {
  try { await page.screenshot({ path: outPath(name), fullPage: full, animations: 'disabled', timeout: 60000 }); return name; } catch (e) { return 'shot failed ' + e.message; }
}

export function hostsOf(log) {
  return log.failed.reduce((a, f) => { const h = (f.url.match(/https?:\/\/([^\/]+)/) || [])[1]; const k = h + ':' + (f.status || f.error); a[k] = (a[k] || 0) + 1; return a; }, {});
}

/** Generic page-structure extraction executed in the browser. */
export const EXTRACT = `(() => {
  const txt = (s) => (s || '').replace(/\\s+/g, ' ').trim();
  const vis = (el) => { const r = el.getBoundingClientRect(); return r.width > 0 && r.height > 0; };
  const de = document.documentElement;
  const headings = Array.from(document.querySelectorAll('h1,h2,h3,h4')).filter(vis).map(h => ({ tag: h.tagName, text: txt(h.innerText).slice(0, 120), top: Math.round(h.getBoundingClientRect().top + scrollY) })).slice(0, 200);
  const buttons = Array.from(document.querySelectorAll('button,[role=button]')).filter(vis).map(b => ({ text: txt(b.innerText).slice(0, 60), aria: b.getAttribute('aria-label'), title: b.getAttribute('title'), cls: (b.className || '').toString().slice(0, 60), disabled: b.disabled })).filter(b => b.text || b.aria || b.title).slice(0, 150);
  const inputs = Array.from(document.querySelectorAll('input,select,textarea')).map(i => ({ tag: i.tagName, type: i.type, placeholder: i.placeholder, name: i.name, id: i.id, required: i.required, visible: vis(i), label: (i.labels && i.labels[0]) ? txt(i.labels[0].innerText).slice(0, 60) : null, aria: i.getAttribute('aria-label'), autocomplete: i.autocomplete, options: i.tagName === 'SELECT' ? Array.from(i.options).map(o => txt(o.textContent).slice(0, 40)).slice(0, 20) : undefined })).slice(0, 100);
  const links = Array.from(document.querySelectorAll('a[href]')).filter(vis).map(a => ({ t: txt(a.innerText).slice(0, 60) || ('[img:' + ((a.querySelector('img') || {}).alt || '') + ']'), h: a.getAttribute('href') }));
  const seen = new Set(); const uniqLinks = links.filter(l => { const k = l.t + '|' + l.h; if (seen.has(k)) return false; seen.add(k); return true; }).slice(0, 500);
  const radios = Array.from(document.querySelectorAll('[role=radio],[role=radiogroup],[role=tab],[role=tablist],[role=combobox],[role=listbox],[role=dialog],[role=option],[role=menuitem]')).filter(vis).map(r => ({ role: r.getAttribute('role'), text: txt(r.innerText).slice(0, 80), aria: r.getAttribute('aria-label'), state: r.getAttribute('data-state') || r.getAttribute('aria-checked') || r.getAttribute('aria-selected') })).slice(0, 120);
  const cardSel = '.product-item, li.product, [class*=product-item], [class*=ProductCard], [class*=product-card], [class*=productCard], article';
  const cards = Array.from(document.querySelectorAll(cardSel)).filter(vis).filter(c => c.querySelector('img') && c.getBoundingClientRect().height > 150).slice(0, 40).map(c => ({ cls: (c.className || '').toString().slice(0, 80), w: Math.round(c.getBoundingClientRect().width), h: Math.round(c.getBoundingClientRect().height), text: txt(c.innerText).slice(0, 300), badges: Array.from(c.querySelectorAll('[class*=badge],[class*=tag],[class*=label],[class*=Badge],[class*=Label],[class*=sticker],[class*=discount]')).map(b => txt(b.innerText).slice(0, 40)).filter(Boolean).slice(0, 8), btns: Array.from(c.querySelectorAll('button,[role=button]')).map(b => txt(b.innerText).slice(0, 30) || b.getAttribute('aria-label') || b.getAttribute('title')).filter(Boolean).slice(0, 8), imgs: c.querySelectorAll('img').length, stars: c.querySelectorAll('[class*=star],[class*=rating],[class*=Rating],svg[class*=star]').length, links: Array.from(c.querySelectorAll('a[href]')).map(a => a.getAttribute('href')).slice(0, 3) }));
  const fixed = Array.from(document.querySelectorAll('header, footer, nav, div, aside, section')).filter(vis).map(el => { const cs = getComputedStyle(el); return { tag: el.tagName, pos: cs.position, z: cs.zIndex, cls: (el.className || '').toString().slice(0, 60), id: el.id, text: txt(el.innerText).slice(0, 120), top: Math.round(el.getBoundingClientRect().top), h: Math.round(el.getBoundingClientRect().height), w: Math.round(el.getBoundingClientRect().width) }; }).filter(x => (x.pos === 'fixed' || x.pos === 'sticky') && x.h > 20).slice(0, 25);
  const bodyText = txt(document.body.innerText);
  const prices = (bodyText.match(/[\\d,.]+\\s*(ج\\.م|جنيه|EGP|ج\\.م\\.)/g) || []).slice(0, 15);
  const tables = Array.from(document.querySelectorAll('table')).filter(vis).map(t => ({ rows: t.rows.length, sample: Array.from(t.rows).slice(0, 8).map(r => Array.from(r.cells).map(c => txt(c.innerText).slice(0, 50)).join(' | ')) })).slice(0, 8);
  const iframes = Array.from(document.querySelectorAll('iframe')).map(f => (f.src || '').slice(0, 160)).slice(0, 12);
  const vendorHints = ['tawk', 'crisp', 'intercom', 'zendesk', 'tidio', 'freshchat', 'freshdesk', 'hubspot', 'drift', 'gorgias', 'smartsupp', 'livechat', 'messenger', 'm.me', 'wa.me', 'whatsapp', 'algolia', 'typesense', 'elastic', 'klevu', 'searchspring', 'klaviyo', 'clarity', 'hotjar', 'gtm', 'gtag', 'fbq', 'snaptr', 'ttq', 'valu', 'souhoola', 'سهولة', 'contact', 'كونتكت', 'aman', 'أمان', 'premium', 'بريميوم', 'halan', 'forsa', 'فورصة', 'paymob', 'fawry', 'فوري', 'kashier', 'geidea', 'paytabs', 'tabby', 'tamara', 'mylerz', 'bosta', 'aramex', 'أرامكس', 'yango', 'recaptcha', 'turnstile', 'hcaptcha', 'magento', 'mage/', 'require.js', 'knockout', 'shopify', 'woocommerce', 'wp-content', 'vue', 'react', '__next', 'nuxt', 'salla', 'zid', 'moengage', 'onesignal', 'firebase', 'webengage', 'braze', 'insider', 'useinsider', 'sentry', 'newrelic', 'cloudflare', 'imgix', 'cloudinary', 'yotpo', 'judge.me', 'trustpilot', 'reviews.io', 'sympl', 'contactcars', 'blnk', 'lucky', 'mogo', 'raya'];
  const html = de.outerHTML.toLowerCase();
  const vendors = vendorHints.filter(v => html.includes(v.toLowerCase()));
  const scripts = Array.from(document.scripts).map(s => s.src).filter(Boolean).map(s => (s.match(/https?:\\/\\/([^\\/]+)/) || [])[1]).filter((v, i, a) => v && a.indexOf(v) === i).slice(0, 40);
  const metas = Array.from(document.querySelectorAll('meta[name=generator],meta[name=viewport],meta[property="og:site_name"],meta[name=description]')).map(m => (m.getAttribute('name') || m.getAttribute('property')) + '=' + (m.getAttribute('content') || '').slice(0, 120));
  return { url: location.href, title: document.title, dir: de.dir, lang: de.lang, bodyDir: getComputedStyle(document.body).direction, overflowX: de.scrollWidth > de.clientWidth + 1, scrollHeight: de.scrollHeight, h1: txt((document.querySelector('h1') || {}).innerText), headings, buttons, inputs, uniqLinks, radios, cards, fixed, prices, tables, iframes, vendors, scripts, metas, bodyText: bodyText.slice(0, 8000), bodyLen: bodyText.length, imgs: document.images.length, broken: Array.from(document.images).filter(i => i.complete && i.naturalWidth === 0 && i.getAttribute('src')).length, fonts: Array.from(document.fonts || []).filter(f => f.status === 'loaded').map(f => f.family).filter((v, i, a) => a.indexOf(v) === i).slice(0, 10) };
})()`;

export async function extract(page) { return page.evaluate(EXTRACT); }

export function save(outPath, name, data) { fs.writeFileSync(outPath(name), JSON.stringify(data, null, 1)); }
