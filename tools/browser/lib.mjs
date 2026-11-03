// Local-only browser harness. Launches a dedicated Chrome process ON THIS MACHINE
// (C:\Program Files\Google\Chrome\Application\chrome.exe) with an isolated automation profile.
// It never connects to remote browsers, cloud browsers or browser extensions.
import { chromium, devices } from 'playwright-core';
import os from 'node:os';
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
export const CHROME = process.env.NABTA_CHROME || 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe';
export const BASE = process.env.NABTA_BASE || 'http://store-demo.local';
export const PROFILES = path.join(__dirname, 'profiles');
export const OUT = process.env.NABTA_OUT || path.join(__dirname, 'out');
fs.mkdirSync(PROFILES, { recursive: true });
fs.mkdirSync(OUT, { recursive: true });

export function locality() {
  if (!fs.existsSync(CHROME)) throw new Error('Local Chrome not found at ' + CHROME);
  return { host: os.hostname(), platform: os.platform(), pid: process.pid, chrome: CHROME, cwd: process.cwd() };
}

const MOBILE = devices['iPhone 13'];

/**
 * launch({ profile?, mobile?, width?, height?, reducedMotion?, headed?, locale?, dark? })
 * - profile: name of a persistent isolated profile dir (keeps cookies/login between runs)
 * - without profile: fresh context inside a dedicated local Chrome with a temporary user-data-dir
 */
export async function launch(opts = {}) {
  const loc = locality();
  const headless = process.env.HEADLESS === '1' ? true : !(opts.headed || process.env.HEADED === '1' || true); // visible by default so the owner can watch; set HEADLESS=1 to hide
  const args = ['--no-first-run', '--no-default-browser-check', '--disable-extensions', '--disable-background-networking', '--lang=ar', '--font-render-hinting=none', '--no-proxy-server', '--proxy-bypass-list=<-loopback>'];
  const ctxOpts = {
    locale: opts.locale || 'ar-EG',
    timezoneId: 'Africa/Cairo',
    reducedMotion: opts.reducedMotion ? 'reduce' : 'no-preference',
    colorScheme: opts.dark ? 'dark' : 'light',
    viewport: opts.mobile ? MOBILE.viewport : { width: opts.width || 1440, height: opts.height || 900 },
    deviceScaleFactor: opts.mobile ? 2 : (opts.dpr || 1),
    isMobile: !!opts.mobile,
    hasTouch: !!opts.mobile,
    userAgent: opts.mobile ? MOBILE.userAgent : undefined,
    ignoreHTTPSErrors: true,
  };
  const proxy = undefined;
  let browser, context;
  if (opts.profile) {
    const dir = path.join(PROFILES, String(opts.profile).replace(/[^a-z0-9_-]/gi, '_'));
    context = await chromium.launchPersistentContext(dir, { executablePath: CHROME, headless, args, proxy, ...ctxOpts });
    browser = context.browser();
  } else {
    browser = await chromium.launch({ executablePath: CHROME, headless, args, proxy });
    context = await browser.newContext(ctxOpts);
  }
  const page = context.pages()[0] || await context.newPage();
  const log = { console: [], errors: [], failed: [] };
  attachLog(page, log);
  context.on('page', p => attachLog(p, log));
  const close = async () => { try { await context.close(); } catch {} try { if (browser) await browser.close(); } catch {} };
  return { browser, context, page, log, close, locality: loc, headless };
}

export function attachLog(page, log) {
  page.on('console', m => { const t = m.type(); if (t === 'error' || t === 'warning') log.console.push({ type: t, text: m.text().slice(0, 500), url: page.url() }); });
  page.on('pageerror', e => log.errors.push({ text: String(e).slice(0, 500), url: page.url() }));
  page.on('requestfailed', r => { const f = r.failure(); log.failed.push({ url: r.url().slice(0, 300), error: f && f.errorText, page: page.url() }); });
  page.on('response', r => { if (r.status() >= 400) log.failed.push({ url: r.url().slice(0, 300), status: r.status(), page: page.url() }); });
}

/** Scrolls through the page to trigger lazy images, waits for fonts and image decoding. */
export async function settle(page, { scroll = true, timeout = 15000 } = {}) {
  await page.waitForLoadState('domcontentloaded');
  try { await page.waitForLoadState('networkidle', { timeout }); } catch {}
  if (scroll) {
    await page.evaluate(async () => {
      const h = document.documentElement.scrollHeight; const step = Math.max(400, window.innerHeight * 0.8);
      for (let y = 0; y < h; y += step) { window.scrollTo(0, y); await new Promise(r => setTimeout(r, 60)); }
      window.scrollTo(0, 0);
    });
  }
  // Every wait below is bounded: lazy images outside the viewport may never load, and decode() would wait forever.
  await page.evaluate(async () => {
    const within = (p, ms) => Promise.race([p, new Promise(r => setTimeout(r, ms))]);
    if (document.fonts && document.fonts.ready) { try { await within(document.fonts.ready, 4000); } catch {} }
    const inView = i => { const r = i.getBoundingClientRect(); return r.bottom > -200 && r.top < window.innerHeight + 200; };
    const imgs = Array.from(document.images).filter(i => inView(i) && (!i.complete || i.naturalWidth === 0));
    await Promise.all(imgs.map(i => new Promise(r => { const d = () => r(); i.addEventListener('load', d, { once: true }); i.addEventListener('error', d, { once: true }); setTimeout(d, 4000); })));
    await within(Promise.all(Array.from(document.images).filter(i => i.complete && i.naturalWidth > 0).slice(0, 60).map(i => i.decode ? i.decode().catch(() => {}) : Promise.resolve())), 4000);
  }).catch(() => {});
  await page.mouse.move(0, 0);
  await page.waitForTimeout(250);
}

export async function pageMetrics(page) {
  return page.evaluate(() => {
    const de = document.documentElement;
    const broken = Array.from(document.images).filter(i => i.complete && i.naturalWidth === 0 && i.getAttribute('src')).map(i => i.currentSrc || i.src).slice(0, 20);
    const nav = performance.getEntriesByType('navigation')[0];
    const res = performance.getEntriesByType('resource');
    const bytes = res.reduce((a, r) => a + (r.transferSize || 0), 0);
    return {
      url: location.href, title: document.title, dir: de.dir, lang: de.lang,
      scrollWidth: de.scrollWidth, clientWidth: de.clientWidth, overflowX: de.scrollWidth > de.clientWidth + 1,
      scrollHeight: de.scrollHeight, images: document.images.length, brokenImages: broken,
      domContentLoaded: nav ? Math.round(nav.domContentLoadedEventEnd) : null, load: nav ? Math.round(nav.loadEventEnd) : null,
      ttfb: nav ? Math.round(nav.responseStart) : null, requests: res.length + 1, transferKB: Math.round(bytes / 1024),
      fonts: Array.from(document.fonts || []).filter(f => f.status === 'loaded').map(f => f.family + ' ' + f.weight).filter((v, i, a) => a.indexOf(v) === i),
    };
  });
}

export function outPath(name) { return path.isAbsolute(name) ? name : path.join(OUT, name); }
