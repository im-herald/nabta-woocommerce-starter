// Mini-cart drawer: open from the header after a non-AJAX add, change quantity, remove, header count; plus a direct AJAX add test.
import { makeTools } from './ix-lib.mjs';

export default async function (ctx) {
  const { page, settle } = ctx;
  const t = makeTools(ctx, 'review-r1/interactive');
  const drawerState = async () => page.evaluate(() => ({ open: document.getElementById('mini-cart').open, items: document.querySelectorAll('#mini-cart li.mini_cart_item').length, qty: Array.from(document.querySelectorAll('#mini-cart .qty__input, #mini-cart .qty__value')).map(e => e.value || e.textContent.trim()), total: (document.querySelector('#mini-cart .woocommerce-mini-cart__total') || {}).textContent?.trim().replace(/\s+/g, ' '), count: (document.querySelector('.site-header .cart-count') || {}).textContent?.trim(), busy: document.querySelectorAll('#mini-cart .is-busy').length, empty: (document.querySelector('#mini-cart .empty-state, #mini-cart .woocommerce-mini-cart__empty-message') || {}).textContent?.trim().replace(/\s+/g, ' ').slice(0, 120), note: (document.querySelector('#mini-cart .mini-cart__note') || {}).textContent?.trim().replace(/\s+/g, ' ').slice(0, 120) }));

  await t.step('open-after-add', async () => {
    await t.go('/shop/?add-to-cart=22', { scroll: false });
    t.rec('after-add-page', { notices: await t.notices(), drawer: await drawerState() });
    await page.locator('.site-header [data-nabta-drawer="mini-cart"]').click(); await page.waitForTimeout(500);
    t.rec('drawer-open', await drawerState());
    await t.shot('minicart-open');
    const inc = page.locator('#mini-cart [data-qty="inc"]').first();
    await inc.click(); await page.waitForTimeout(600);
    t.rec('drawer-inc-busy', await drawerState());
    await page.waitForTimeout(4000);
    t.rec('drawer-inc', await drawerState());
    await t.shot('minicart-qty-inc');
    await page.locator('#mini-cart [data-qty="dec"]').first().click(); await page.waitForTimeout(4500);
    t.rec('drawer-dec', await drawerState());
    await page.locator('#mini-cart .remove_from_cart_button').first().click(); await page.waitForTimeout(4500);
    t.rec('drawer-remove', { ...(await drawerState()), toast: await t.text('.toast'), focus: await t.focusInfo() });
    await t.shot('minicart-removed');
  });

  await t.step('ajax-add', async () => {
    // Prove whether WooCommerce AJAX add-to-cart would open the drawer: trigger the core JS handler programmatically
    // with the same classes the loop button should have.
    await t.go('/shop/', { scroll: false });
    const res = await page.evaluate(async () => {
      const a = document.querySelector('ul.products .product-card__btn');
      if (!a) return { noButton: true };
      a.classList.add('add_to_cart_button', 'ajax_add_to_cart', 'product_type_simple');
      a.setAttribute('data-product_id', '22'); a.setAttribute('data-quantity', '1'); a.setAttribute('data-product_sku', '');
      a.click();
      await new Promise(r => setTimeout(r, 4000));
      return { open: document.getElementById('mini-cart').open, items: document.querySelectorAll('#mini-cart li.mini_cart_item').length, count: (document.querySelector('.site-header .cart-count') || {}).textContent?.trim(), url: location.href, viewCart: !!document.querySelector('.added_to_cart') };
    });
    t.rec('ajax-add-simulated', res);
    await t.shot('minicart-ajax-simulated');
  });

  return t.steps;
}
