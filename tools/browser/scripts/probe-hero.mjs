export default async function (ctx) {
  const { page, settle, BASE } = ctx;
  await page.goto(BASE + '/', { waitUntil: 'load' });
  await settle(page);
  return page.evaluate(() => {
    const g = s => { const e = document.querySelector(s); if (!e) return null; const r = e.getBoundingClientRect(); const cs = getComputedStyle(e); return { box: [Math.round(r.top), Math.round(r.bottom), Math.round(r.height)], maxH: cs.maxHeight, h: cs.height, fs: cs.fontSize, pad: cs.padding, fit: cs.objectFit }; };
    return { vw: innerWidth, notice: g('.home > .nabta-demo-notice'), img: g('.nabta-hero__img'), price: g('.nabta-hero__price'), cta: g('.nabta-hero__cta'), css: [...document.styleSheets].map(x => (x.href || '').split('/').pop()).filter(Boolean) };
  });
}
