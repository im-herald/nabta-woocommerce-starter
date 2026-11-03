// Computed-style probe for the product card corner badges and the header cart badge.
export default async function (ctx) {
  const { page, settle, BASE } = ctx;
  await page.goto(BASE + '/shop/', { waitUntil: 'load' });
  await settle(page);
  return page.evaluate(() => {
    const card = document.querySelectorAll('.product-card')[1];
    const info = s => { const e = card.querySelector(s); if (!e) return null; const r = e.getBoundingClientRect(); const cs = getComputedStyle(e); return { box: [Math.round(r.left), Math.round(r.top), Math.round(r.right), Math.round(r.bottom)], pos: cs.position, left: cs.left, right: cs.right, top: cs.top, bottom: cs.bottom, dir: cs.direction, cls: e.className }; };
    const media = card.querySelector('.product-card__media').getBoundingClientRect();
    const cartBadge = document.querySelector('.site-action--cart .cart-count');
    return { media: [Math.round(media.left), Math.round(media.top), Math.round(media.right), Math.round(media.bottom)], wish: info('.product-card__wish'), tinv: info('.tinv-wraper'), count: info('.product-card__count'), chip: info('.illustrative-chip'), cartBadge: cartBadge ? { text: cartBadge.textContent, cls: cartBadge.className } : document.querySelector('.site-action--cart') ? document.querySelector('.site-action--cart').outerHTML.slice(0, 400) : 'no cart action' };
  });
}
