// Shared helpers for the Dubai Phone reference exploration scripts (read-only browsing; no forms submitted).
import fs from 'node:fs';

export const SITE = 'https://www.dubaiphone.net';

export function logger(outPath, name) {
  const f = outPath('gap-dubaiphone-log.txt');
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
export async function load(page, L, url, { scrollSteps = 30 } = {}) {
  const t0 = Date.now();
  await page.goto(url, { waitUntil: 'commit', timeout: 45000 });
  try { await page.waitForLoadState('domcontentloaded', { timeout: 30000 }); } catch {}
  try { await page.waitForLoadState('load', { timeout: 30000 }); } catch {}
  await page.waitForTimeout(2500);
  // lazy-load scroll (bounded)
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
  const headings = Array.from(document.querySelectorAll('h1,h2,h3')).filter(vis).map(h => ({ tag: h.tagName, text: txt(h.innerText).slice(0, 120), top: Math.round(h.getBoundingClientRect().top + scrollY) })).slice(0, 150);
  const buttons = Array.from(document.querySelectorAll('button')).filter(vis).map(b => ({ text: txt(b.innerText).slice(0, 60), aria: b.getAttribute('aria-label'), type: b.type, disabled: b.disabled })).filter(b => b.text || b.aria).slice(0, 120);
  const inputs = Array.from(document.querySelectorAll('input,select,textarea')).map(i => ({ tag: i.tagName, type: i.type, placeholder: i.placeholder, name: i.name, id: i.id, required: i.required, visible: vis(i), label: (i.labels && i.labels[0]) ? txt(i.labels[0].innerText).slice(0, 60) : null, aria: i.getAttribute('aria-label'), autocomplete: i.autocomplete })).slice(0, 80);
  const links = Array.from(document.querySelectorAll('a[href]')).filter(vis).map(a => ({ t: txt(a.innerText).slice(0, 60) || ('[img:' + ((a.querySelector('img') || {}).alt || '') + ']'), h: a.getAttribute('href') }));
  const seen = new Set(); const uniqLinks = links.filter(l => { const k = l.t + '|' + l.h; if (seen.has(k)) return false; seen.add(k); return true; }).slice(0, 400);
  const radios = Array.from(document.querySelectorAll('[role=radio],[role=radiogroup],[role=tab],[role=tablist],[role=combobox],[role=listbox],[role=dialog],[role=option]')).filter(vis).map(r => ({ role: r.getAttribute('role'), text: txt(r.innerText).slice(0, 80), aria: r.getAttribute('aria-label'), state: r.getAttribute('data-state') || r.getAttribute('aria-checked') || r.getAttribute('aria-selected') })).slice(0, 120);
  const cards = Array.from(document.querySelectorAll('article.nf-product-card, article, [class*=product-card]')).filter(vis).slice(0, 40).map(c => ({ cls: (c.className || '').toString().slice(0, 60), text: txt(c.innerText).slice(0, 220), badges: Array.from(c.querySelectorAll('[class*=badge],[class*=tag],[class*=label]')).map(b => txt(b.innerText).slice(0, 40)).filter(Boolean), btns: Array.from(c.querySelectorAll('button')).map(b => txt(b.innerText).slice(0, 30) || b.getAttribute('aria-label')).filter(Boolean), imgs: c.querySelectorAll('img').length, stars: c.querySelectorAll('[class*=star],[class*=rating],svg[class*=star]').length }));
  const fixed = Array.from(document.querySelectorAll('header, footer, nav, [class*=sticky], [class*=fixed], [style*=fixed], [style*=sticky]')).filter(vis).map(el => { const cs = getComputedStyle(el); return { tag: el.tagName, pos: cs.position, cls: (el.className || '').toString().slice(0, 60), text: txt(el.innerText).slice(0, 120), top: Math.round(el.getBoundingClientRect().top), h: Math.round(el.getBoundingClientRect().height) }; }).filter(x => x.pos === 'fixed' || x.pos === 'sticky').slice(0, 20);
  const bodyText = txt(document.body.innerText);
  const prices = (bodyText.match(/[\\d,.]+\\s*ج\\.م/g) || []).slice(0, 12);
  const tables = Array.from(document.querySelectorAll('table')).filter(vis).map(t => ({ rows: t.rows.length, sample: Array.from(t.rows).slice(0, 6).map(r => Array.from(r.cells).map(c => txt(c.innerText).slice(0, 40)).join(' | ')) })).slice(0, 6);
  const iframes = Array.from(document.querySelectorAll('iframe')).map(f => f.src).slice(0, 10);
  const vendorHints = ['tawk', 'crisp', 'intercom', 'zendesk', 'tidio', 'freshchat', 'hubspot', 'drift', 'gorgias', 'smartsupp', 'livechat', 'messenger', 'm.me', 'wa.me', 'whatsapp', 'algolia', 'typesense', 'elastic', 'klaviyo', 'clarity', 'hotjar', 'gtm', 'gtag', 'fbq', 'valu', 'souhoola', 'سهولة', 'contact', 'كونتكت', 'aman', 'أمان', 'premium', 'بريميوم', 'halan', 'forsa', 'فورصة', 'paymob', 'fawry', 'فوري', 'kashier', 'geidea', 'paytabs', 'tabby', 'tamara', 'mylerz', 'bosta', 'aramex', 'أرامكس', 'yango', 'waffarad', 'nerdsarena', 'recaptcha', 'turnstile', 'hcaptcha'];
  const html = de.outerHTML.toLowerCase();
  const vendors = vendorHints.filter(v => html.includes(v.toLowerCase()));
  return { url: location.href, title: document.title, dir: de.dir, lang: de.lang, overflowX: de.scrollWidth > de.clientWidth + 1, scrollHeight: de.scrollHeight, h1: txt((document.querySelector('h1') || {}).innerText), headings, buttons, inputs, uniqLinks, radios, cards, fixed, prices, tables, iframes, vendors, bodyText: bodyText.slice(0, 6000), bodyLen: bodyText.length, imgs: document.images.length, broken: Array.from(document.images).filter(i => i.complete && i.naturalWidth === 0 && i.getAttribute('src')).length };
})()`;

export async function extract(page) { return page.evaluate(EXTRACT); }

export function save(outPath, name, data) { fs.writeFileSync(outPath(name), JSON.stringify(data, null, 1)); }
