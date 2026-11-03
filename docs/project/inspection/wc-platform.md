# WooCommerce 11.2.1 + TI WooCommerce Wishlist 2.14.1 — platform inventory for a classic-template storefront redesign

Inspection date: 2026-11-03. Scope: read-only inspection of plugin source under
`D:\local-sites\store-demo-1\app\public\wp-content\plugins\woocommerce` (WC) and
`D:\local-sites\store-demo-1\app\public\wp-content\plugins\ti-woocommerce-wishlist` (TI), the Arabic
translation file `D:\local-sites\store-demo-1\app\public\wp-content\languages\plugins\woocommerce-ar.po`,
the current theme `D:\local-sites\store-demo-1\app\public\wp-content\themes\nabta-demo`, and a handful of
read-only `wp option get` calls through the project's `wpx` helper. Nothing was modified.

Conventions: **OBSERVED** = read directly from source/DB in this session; **INFERRED** = conclusion drawn from
observed facts; line numbers are from the files as installed. Paths below are relative to
`…\wp-content\plugins\woocommerce\` unless stated otherwise.

Versions (OBSERVED): `woocommerce.php` header `Version: 11.2.1`; `includes/class-woocommerce.php:63`
`public $version = '11.2.1'`; `readme.txt:7` `Stable tag: 11.2.0`, `readme.txt:173` changelog `= 11.2.1 2026-10-09 =`;
TI `ti-woocommerce-wishlist.php` header `Version: 2.14.1`, `readme.txt:165-177` changelog 2.14.1 (2 Nov 2026) and
`:202-214` 2.14.0 ("Compatibility with WordPress 7.1.3 and WooCommerce 11.2.1").

---

## (a) `templates/` inventory with `@version` headers

OBSERVED — extracted with `grep -m1 '@version'` per file. A theme override is only "stale" if its own
`@version` is lower than the number here; a redesign should start from these versions.

### Archive / loop / single wrappers
| Template | @version |
|---|---|
| `archive-product.php` | 8.6.0 |
| `content-product.php` | 9.4.0 |
| `content-single-product.php` | 3.6.0 |
| `content-product-cat.php` | 4.7.0 |
| `content-widget-product.php` | 3.5.5 |
| `taxonomy-product-cat.php` | 4.7.0 |
| `product-searchform.php` | 7.0.1 |
| `single-product.php` | 1.6.4 |

### `loop/`
`add-to-cart.php` 9.2.0 · `header.php` 8.6.0 · `loop-end.php` 2.0.0 · `loop-start.php` 3.3.0 ·
`no-products-found.php` 7.8.0 · `orderby.php` 9.7.0 · `pagination.php` 9.3.0 · `price.php` 1.6.4 ·
`rating.php` 3.6.0 · `result-count.php` 10.8.0 · `sale-flash.php` 1.6.4

### `single-product/`
`back-in-stock-form.php` 11.2.0 · `meta.php` 11.2.0 · `photoswipe.php` 10.2.0 · `price.php` 3.0.0 ·
`product-attributes.php` 9.3.0 · `product-image.php` 11.1.0 · `product-thumbnails.php` 11.1.0 · `rating.php` 3.6.0 ·
`related.php` 10.3.0 · `review-meta.php` 3.4.0 · `review-rating.php` 3.6.0 · `review.php` 2.6.0 · `sale-flash.php` 1.6.4 ·
`share.php` 3.5.0 · `short-description.php` 3.3.0 · `stock.php` 3.0.0 · `title.php` 1.6.4 · `up-sells.php` 9.6.0
`add-to-cart/`: `external.php` 7.0.1 · `grouped.php` 11.0.0 · `simple.php` 10.2.0 · `variable.php` 11.1.0 ·
`variation-add-to-cart-button.php` 10.5.2 · `variation.php` 9.3.0
`tabs/`: `additional-information.php` 3.0.0 · `description.php` 2.0.0 · `tabs.php` 9.8.0

### `cart/`
`cart-empty.php` 7.0.1 · `cart-item-data.php` 2.4.0 · `cart-shipping.php` 11.2.0 · `cart-totals.php` 2.3.6 ·
`cart.php` 11.2.0 · `cross-sells.php` 9.6.0 · `mini-cart.php` 11.2.0 · `proceed-to-checkout-button.php` 7.0.1 ·
`shipping-calculator.php` 9.7.0

### `checkout/`
`cart-errors.php` 3.5.0 · `form-billing.php` 3.6.0 · `form-checkout.php` 9.4.0 · `form-coupon.php` 9.8.0 ·
`form-login.php` 10.0.0 · `form-pay.php` 10.9.0 · `form-shipping.php` 11.2.0 · `form-verify-email.php` 7.9.0 ·
`order-receipt.php` 3.2.0 · `order-received.php` 8.8.0 · `payment-method.php` 3.5.0 · `payment.php` 10.9.0 ·
`review-order.php` 11.2.0 · `terms.php` 3.4.0 · `thankyou.php` 11.2.0

### `myaccount/`
`dashboard.php` 4.4.0 · `downloads.php` 7.8.0 · `form-add-payment-method.php` 10.9.0 · `form-edit-account.php` 11.0.0 ·
`form-edit-address.php` 9.3.0 · `form-login.php` 9.9.0 · `form-lost-password.php` 9.2.0 · `form-order-withdrawal.php` 11.1.0 ·
`form-reset-password.php` 9.2.0 · `lost-password-confirmation.php` 3.9.0 · `my-account.php` 3.5.0 · `my-address.php` 9.3.0 ·
`my-downloads.php` 2.0.0 · `my-orders.php` (no `@version` header — legacy/deprecated file) · `navigation.php` 9.3.0 ·
`orders.php` 9.5.0 · `payment-methods.php` 8.9.0 · `stock-notifications.php` 11.2.0 · `view-order.php` 10.6.0

### `order/`
`attribution-details.php` 11.2.0 · `customer-history.php` 10.8.0 · `customer-review-order-empty.php` 10.8.0 ·
`customer-review-order-row.php` 10.9.0 · `customer-review-order.php` **11.3.0** (OBSERVED: header says 11.3.0 inside a
11.2.1 build; it belongs to the `customer_review_request` beta feature — see (k)) · `form-tracking.php` 7.0.1 ·
`order-again.php` 7.8.0 · `order-details-customer.php` 8.7.0 · `order-details-fulfillment-item.php` 10.6.0 ·
`order-details-fulfillments.php` 10.7.0 · `order-details-item.php` 5.2.0 · `order-details.php` 10.9.0 ·
`order-downloads.php` 3.3.0 · `star-rating.php` 10.8.0 · `tracking.php` 10.6.0

### `global/`, `notices/`, `auth/`
`global/breadcrumb.php` 2.3.0 · `global/form-login.php` 9.2.0 · `global/quantity-input.php` 10.1.0 · `global/sidebar.php` 1.6.4 ·
`global/wrapper-end.php` 3.3.0 · `global/wrapper-start.php` 3.3.0
`notices/error.php` 8.6.0 (`<ul class="woocommerce-error" role="alert">`, line 28) · `notices/notice.php` 10.4.0
(`<div class="woocommerce-info" …>`, line 29) · `notices/success.php` 8.6.0 (`<div class="woocommerce-message" …>`, line 29)
`auth/footer.php` 2.4.0 · `auth/form-grant-access.php` 8.8.0 · `auth/form-login.php` 10.5.0 · `auth/header.php` 9.6.0
(INFERRED: `auth/*` is the REST-API app-authorization screen (`woocommerce_auth_page_header/footer` hooks,
`includes/wc-template-hooks.php:292-293`), not the customer login form — out of scope for the storefront.)

Template resolution (OBSERVED `includes/wc-core-functions.php:388-438`): `wc_locate_template()` looks in
`{theme}/{WC()->template_path()}/{template}` (default folder `woocommerce/`), then the plugin `templates/`; result is
filtered by `woocommerce_locate_template`. `wc_get_template_part()` (`:248-287`) is filtered by `wc_get_template_part`.

---

## (b) Action hooks fired inside the storefront templates (restructure via hooks first)

All OBSERVED via `grep do_action/apply_filters` on the template files. Default callbacks are from
`includes/wc-template-hooks.php` (line numbers given).

### Archive / loop
- `archive-product.php`: `woocommerce_before_main_content` (29), `woocommerce_shop_loop_header` (38),
  `woocommerce_before_shop_loop` (49), `woocommerce_shop_loop` (60, inside the loop), `woocommerce_after_shop_loop` (73),
  `woocommerce_no_products_found` (80), `woocommerce_after_main_content` (88), `woocommerce_sidebar` (95).
- `content-product.php`: `woocommerce_before_shop_loop_item` (34), `woocommerce_before_shop_loop_item_title` (42),
  `woocommerce_shop_loop_item_title` (49), `woocommerce_after_shop_loop_item_title` (57), `woocommerce_after_shop_loop_item` (65).
- `loop/header.php`: filter `woocommerce_show_page_title` (32), action `woocommerce_archive_description` (45).
- `loop/sale-flash.php`: filter `woocommerce_sale_flash` (27). `loop/add-to-cart.php`: filter
  `woocommerce_loop_add_to_cart_link` (35). `loop/pagination.php`: filter `woocommerce_pagination_args` (41-42).
- Defaults (`wc-template-hooks.php`): wrapper open/close 10 (30-31); breadcrumb on `before_main_content` 20 (47);
  `woocommerce_product_taxonomy_archive_header` on `shop_loop_header` (61); result count 20 + catalog ordering 30 on
  `before_shop_loop` (83-84); notices 10 (321); product link open 10 / close 5 / add-to-cart 10 (101-103); thumbnail 10
  and sale flash 10 on `before_shop_loop_item_title` (39,104); title 10 (105); rating 5 + price 10 on
  `after_shop_loop_item_title` (111-112); pagination on `after_shop_loop` 10 (195); subcategory hooks (107-109,119).

### Single product
- `single-product.php`: `woocommerce_before_main_content` (31), `woocommerce_after_main_content` (47), `woocommerce_sidebar` (56).
- `content-single-product.php`: `woocommerce_before_single_product` (27), `woocommerce_before_single_product_summary` (43),
  `woocommerce_single_product_summary` (60), `woocommerce_after_single_product_summary` (72), `woocommerce_after_single_product` (76).
- `single-product/add-to-cart/simple.php`: `woocommerce_before_add_to_cart_form` (30), filter
  `woocommerce_add_to_cart_form_action` (32), `woocommerce_before_add_to_cart_button` (33),
  `woocommerce_before_add_to_cart_quantity` (36), `woocommerce_after_add_to_cart_quantity` (46),
  `woocommerce_after_add_to_cart_button` (51), `woocommerce_after_add_to_cart_form` (54).
- `single-product/add-to-cart/variable.php`: `woocommerce_before_add_to_cart_form` (31), `woocommerce_before_variations_form` (40),
  filter `woocommerce_out_of_stock_message` (44), filter `woocommerce_reset_variations_link` (67),
  `woocommerce_after_variations_table` (79), `woocommerce_before_single_variation` (88), `woocommerce_single_variation` (97),
  `woocommerce_after_single_variation` (104), `woocommerce_after_variations_form` (115), `woocommerce_after_add_to_cart_form` (125).
  `variation-add-to-cart-button.php` repeats the before/after button + quantity hooks (15,18,28,33).
- `single-product/product-image.php`: filters `woocommerce_product_thumbnails_columns` (30),
  `woocommerce_single_product_image_gallery_classes` (38-39), `woocommerce_single_product_video_thumbnail_html` (78),
  `woocommerce_single_product_image_thumbnail_html` (88); action `woocommerce_product_thumbnails` (91).
- `single-product/tabs/tabs.php`: filters `woocommerce_product_tabs` (29), `woocommerce_product_{key}_tab_title` (38);
  action `woocommerce_product_after_tabs` (53).
- `single-product/meta.php`: `woocommerce_product_meta_start` (28), `woocommerce_product_meta_end` (59).
- `single-product/review.php`: `woocommerce_review_before`, `…before_comment_meta`, `…meta`, `…before_comment_text`,
  `…comment_text`, `…after_comment_text` (34-63). `related.php`: filter `woocommerce_product_related_products_heading` (40).
- Defaults: sale flash 10 + images 20 on `before_single_product_summary` (40,127); thumbnails 20 on
  `woocommerce_product_thumbnails` (128); summary: title 5, rating 10, price 10, excerpt 20, add-to-cart 30, meta 40,
  sharing 50 (151-156,182); after summary: tabs 10, upsells 15, related 20 (137-139); notices on
  `before_single_product` 10 (322); `woocommerce_single_variation`: variation 10, button 20 (187-188).
- Stock notifications (WC 11.2) hook the back-in-stock form at `woocommerce_simple_add_to_cart` 30 and
  `woocommerce_after_add_to_cart_form` 30 (`src/Internal/StockNotifications/Frontend/ProductPageIntegration.php:62-63`).

### Cart
- `cart/cart.php`: `woocommerce_before_cart` (20), `woocommerce_before_cart_table` (23), `woocommerce_before_cart_contents` (37),
  `woocommerce_after_cart_item_name` (125), `woocommerce_cart_contents` (181), `woocommerce_cart_coupon` (189),
  `woocommerce_cart_actions` (195), `woocommerce_after_cart_contents` (201), `woocommerce_after_cart_table` (204),
  `woocommerce_before_cart_collaterals` (207), `woocommerce_cart_collaterals` (217), `woocommerce_after_cart` (221).
  Per-row filters: `woocommerce_cart_item_product`, `…_product_id`, `…_visible`, `…_name`, `…_permalink`, `…_class`,
  `…_remove_link` (72), `…_thumbnail`, `…_backorder_notification`, `…_price`, `…_quantity`, `…_subtotal` (41-172).
- `cart/cart-totals.php`: `woocommerce_before_cart_totals` (23), `woocommerce_cart_totals_before_shipping` (43),
  `…_after_shipping` (47), `…_before_order_total` (95), `…_after_order_total` (102), `woocommerce_proceed_to_checkout` (107),
  `woocommerce_after_cart_totals` (110).
- `cart/cart-empty.php`: `woocommerce_cart_is_empty` (23); filters `woocommerce_return_to_shop_redirect` (27),
  `woocommerce_return_to_shop_text` (35).
- `cart/mini-cart.php`: `woocommerce_before_mini_cart` (22), `woocommerce_before_mini_cart_contents` (28),
  `woocommerce_mini_cart_contents` (88), `woocommerce_widget_shopping_cart_total` (99),
  `woocommerce_widget_shopping_cart_before_buttons` (103), `woocommerce_widget_shopping_cart_buttons` (105),
  `woocommerce_widget_shopping_cart_after_buttons` (107), `woocommerce_after_mini_cart` (115); filters
  `woocommerce_widget_cart_item_visible` (42), `woocommerce_mini_cart_item_class` (56), `woocommerce_widget_cart_item_quantity` (82).
- `cart/cart-shipping.php`: `woocommerce_after_shipping_rate` (41) + the "no shipping" message filters (54-67).
  `cart/shipping-calculator.php`: `woocommerce_before/after_shipping_calculator` (20,96) and
  `woocommerce_shipping_calculator_enable_{country,state,city,postcode}` filters.
- Defaults: notices 10 on `before_cart` (323); `cart_collaterals`: cross-sells (default prio 10) + totals 10 (245-246);
  `proceed_to_checkout`: `wc_get_pay_buttons` 10, button 20 (247-248); `cart_is_empty`: notices 5, message 10 (319,249);
  mini-cart buttons view-cart 10 / checkout 20, subtotal 10 (232-234).

### Checkout
- `checkout/form-checkout.php`: `woocommerce_before_checkout_form` (22), filter `woocommerce_checkout_must_be_logged_in_message` (26),
  `woocommerce_checkout_before_customer_details` (36), `woocommerce_checkout_billing` (40), `woocommerce_checkout_shipping` (44),
  `woocommerce_checkout_after_customer_details` (48), `woocommerce_checkout_before_order_review_heading` (52),
  `woocommerce_checkout_before_order_review` (56), `woocommerce_checkout_order_review` (59),
  `woocommerce_checkout_after_order_review` (62), `woocommerce_after_checkout_form` (66). Markup: `form.checkout.woocommerce-checkout`
  (32), `#customer_details.col2-set` with `.col-1/.col-2` (38-43), `#order_review_heading` (54), `#order_review.woocommerce-checkout-review-order` (58).
- `form-billing.php`: `woocommerce_before/after_checkout_billing_form` (32,44), `woocommerce_create_account_default_checked` (53),
  `woocommerce_before/after_checkout_registration_form` (59,72).
- `form-shipping.php`: filter `woocommerce_ship_to_different_address_checked` (26), `woocommerce_before/after_checkout_shipping_form`
  (32,44), `woocommerce_before/after_order_notes` (51,67).
- `review-order.php`: `woocommerce_review_order_before_cart_contents` (29), `…_after_cart_contents` (69), `…_before_shipping` (88),
  `…_after_shipping` (92), `…_before_order_total` (119), `…_after_order_total` (126); filters `woocommerce_checkout_cart_item_visible`
  (42), `woocommerce_checkout_cart_item_quantity` (58), `woocommerce_cart_item_subtotal` (62).
- `payment.php`: `woocommerce_review_order_before_payment` (21), `woocommerce_review_order_before_submit` (51),
  filter `woocommerce_order_button_html` (53, button `#place_order[name=woocommerce_checkout_place_order]`),
  `woocommerce_review_order_after_submit` (55), `woocommerce_review_order_after_payment` (62).
- `form-coupon.php`: filter `woocommerce_checkout_coupon_message` (35). `form-login.php`: filter `woocommerce_checkout_login_message` (31).
- `terms.php`: filter `woocommerce_checkout_show_terms` (11), actions `woocommerce_checkout_before_terms_and_conditions` (12),
  `woocommerce_checkout_terms_and_conditions` (24), `woocommerce_checkout_after_terms_and_conditions` (39), filter
  `woocommerce_terms_is_checked_default` (30).
- `thankyou.php`: `woocommerce_before_thankyou` (28), filter `woocommerce_thankyou_order_failed_text` (44),
  `woocommerce_thankyou_{payment_method}` (96), `woocommerce_thankyou` (97). `order-received.php`: filter
  `woocommerce_thankyou_order_received_text` (33).
- `form-pay.php` (order-pay): `woocommerce_pay_order_before_payment` (76), `…_before_submit` (100), filter
  `woocommerce_pay_order_button_html` (102), `…_after_submit` (104), item filters/actions (36-52).
- Defaults: `before_checkout_form`: login form 10, coupon form 10, notices 10 (221-222,325); `checkout_order_review`: order
  review 10, payment 20 (223-224); terms: privacy text 20, page content 30 (225-226); `checkout_before_customer_details`:
  `wc_get_pay_buttons` 30 (227); `woocommerce_thankyou`: order details table 10 (276).
- Order attribution stamps a hidden `<wc-order-attribution-inputs>` element on `woocommerce_checkout_billing`,
  `woocommerce_after_checkout_billing_form`, `woocommerce_checkout_shipping`, `woocommerce_after_order_notes`,
  `woocommerce_checkout_after_customer_details` (filterable via `wc_order_attribution_stamp_checkout_html_actions`) and on
  `woocommerce_register_form` (`src/Internal/Orders/OrderAttributionController.php:139-156`). INFERRED: a checkout
  override must keep at least one of those hooks for attribution to be recorded.
- Checkout fields are filterable through `woocommerce_checkout_fields` (`includes/class-wc-checkout.php:321`) and
  `woocommerce_default_address_fields` (`includes/class-wc-countries.php:1023`).

### My Account
- `myaccount/my-account.php`: `woocommerce_account_navigation` (25), `woocommerce_account_content` (34).
- `navigation.php`: `woocommerce_before/after_account_navigation` (22,37). `dashboard.php`: `woocommerce_account_dashboard` (65),
  `woocommerce_before_my_account` (72), `woocommerce_after_my_account` (79).
- `orders.php`: `woocommerce_before_account_orders` (22), `woocommerce_my_account_my_orders_column_{id}` (52),
  `woocommerce_before_account_orders_pagination` (105), `woocommerce_after_account_orders` (125).
- `view-order.php`: filter for the status sentence (34), action `woocommerce_view_order` (70).
- `form-login.php`: `woocommerce_before_customer_login_form` (22), `woocommerce_login_form_start` (36), `woocommerce_login_form` (47),
  `woocommerce_login_form_end` (60), `woocommerce_register_form_tag` (72), `woocommerce_register_form_start` (74),
  `woocommerce_register_form` (103), `woocommerce_register_form_end` (110), `woocommerce_after_customer_login_form` (119).
  Registration column renders only when `'yes' === get_option('woocommerce_enable_myaccount_registration')` (24,64); username
  field only when `woocommerce_registration_generate_username === 'no'` (76); password field only when
  `woocommerce_registration_generate_password === 'no'` (90).
- `form-lost-password.php`: `woocommerce_before_lost_password_form` (20), filter `woocommerce_lost_password_message` (25),
  `woocommerce_lostpassword_form` (34), `woocommerce_after_lost_password_form` (45). `form-reset-password.php` mirrors it
  (20,25,41,52). `global/form-login.php` (used on checkout) fires `woocommerce_login_form_start/woocommerce_login_form/_end` (29,43,59).
- `form-edit-account.php`: before/after form (25,100), `woocommerce_edit_account_form_tag` (29), `_start` (31),
  `woocommerce_edit_account_form_fields` (61), `woocommerce_edit_account_form` (88), `_end` (97).
- `form-edit-address.php`: `woocommerce_before/after_edit_account_address_form` (22,56), filter
  `woocommerce_my_account_edit_address_title` (30), `woocommerce_before/after_edit_address_form_{billing|shipping}` (33,43).
- `my-address.php`: filters `woocommerce_my_account_get_addresses` (23,32), `woocommerce_my_account_my_address_description` (46),
  action `woocommerce_my_account_after_my_address` (83).
- `downloads.php`, `stock-notifications.php` (11.2) have their own before/after hooks (27-47; 90-229).
- `order/order-details.php`: `woocommerce_order_details_before_order_table` (55), `…_before_order_table_items` (70),
  `…_after_order_table_items` (88), `…_after_order_table` (140), `woocommerce_after_order_details` (150).
  `order-details-item.php`: `woocommerce_order_item_meta_start/end` (46,50) + item filters. `order-details-customer.php`:
  `woocommerce_order_details_after_customer_address` (52,77), `…_after_customer_details` (86). `form-tracking.php` (31,46,58).
- Defaults: `woocommerce_account_navigation` → `woocommerce_account_navigation()`; `woocommerce_account_content` →
  notices 5 + `woocommerce_account_content()` 10 (305-306,326); endpoint renderers `woocommerce_account_{orders,view-order,
  downloads,edit-address,payment-methods,add-payment-method,edit-account}_endpoint` (307-313); `woocommerce_view_order` →
  order details table 10 (275); `woocommerce_order_details_after_order_table` → order-again button (277);
  `woocommerce_register_form` → privacy text 20 (314).

### Global
`global/quantity-input.php`: `woocommerce_before/after_quantity_input_field` (34,65). `wp_body_open` → `woocommerce_demo_store`
(258); `wp_footer` → `wc_print_js` 25 (257). `body_class` → `wc_body_class`, `post_class` → `wc_product_post_class` (13-14).

INFERRED recommendation: with this hook density, the new theme can restructure the loop card, single summary, cart
collaterals, checkout columns and account navigation by `remove_action`/`add_action` and CSS alone; the only templates
that generally need overriding for a drastic layout change are `content-product.php` (card wrapper markup), `cart/cart.php`
(table→list markup), `checkout/form-checkout.php` (column structure) and `myaccount/navigation.php`.

---

## (c) Frontend JavaScript (classic)

Registration table: `includes/class-wc-frontend-scripts.php` `get_scripts()` (215-400) and `load_scripts()` (475-585).
All WC scripts are registered with `array('strategy' => 'defer')` (`register_script()`, 152-155). Localized params are
produced in `get_script_data()` (610-795) and exposed as `{handle_with_underscores}_params`, filterable by
`woocommerce_get_script_data` (793).

### Handles, files, dependencies, versions (OBSERVED)
| Handle | File | Deps | Registered version / file header |
|---|---|---|---|
| `woocommerce` | `assets/js/frontend/woocommerce.js` | jquery, wc-jquery-blockui, wc-js-cookie | 11.2.1 — always enqueued (565) |
| `wc-add-to-cart` | `frontend/add-to-cart.js` | jquery, wc-jquery-blockui | enqueued only when `woocommerce_enable_ajax_add_to_cart === 'yes'` (485-487; site value OBSERVED `yes`) |
| `wc-add-to-cart-variation` | `frontend/add-to-cart-variation.js` | jquery, wp-util, wc-jquery-blockui | enqueued by `woocommerce_variable_add_to_cart()` (`includes/wc-template-functions.php:2235`); also prints `single-product/add-to-cart/variation.php` as a `wp.template` (754) |
| `wc-cart-fragments` | `frontend/cart-fragments.js` | jquery, wc-js-cookie | **not** enqueued by `load_scripts()`; only by `WC_Widget_Cart` (`includes/widgets/class-wc-widget-cart.php:40,59`) — the theme enqueues it itself (see (k)) |
| `wc-cart` | `frontend/cart.js` | jquery, woocommerce, wc-country-select, wc-address-i18n | `is_cart()` (488-490) |
| `wc-checkout` | `frontend/checkout.js` | jquery, woocommerce, wc-country-select, wc-address-i18n, wc-custom-place-order-button | `is_checkout()` (503-505) |
| `wc-single-product` | `frontend/single-product.js` | jquery | product pages in non-block themes (528-542) |
| `selectWoo` (+ style `select2`) | `assets/js/selectWoo/selectWoo.full.js` | jquery | registered as `1.0.9-wc.11.2.1` (221) — file header says **SelectWoo 1.0.10**; enqueued on cart/checkout/account (491-493) |
| `wc-select2` / legacy `select2` | `assets/js/select2/select2.full.js` | jquery | `4.0.3-wc.` (370-373) — registered, not enqueued by core |
| `wc-flexslider` / legacy `flexslider` | `assets/js/flexslider/jquery.flexslider.js` | jquery | `2.7.2-wc.` (293-298); file header `jQuery FlexSlider v2.7.2`; enqueued when theme supports `wc-product-gallery-slider` (532-534) |
| `wc-zoom` / legacy `zoom` | `assets/js/zoom/jquery.zoom.js` | jquery | `1.7.21-wc.` (380-384); file header `Zoom 1.7.21`; needs `wc-product-gallery-zoom` (529-531) |
| `wc-photoswipe`, `wc-photoswipe-ui-default` / legacy `photoswipe`, `photoswipe-ui-default` | `assets/js/photoswipe/*.js` | — / wc-photoswipe | registered `4.1.1-wc.` (344-355) — file header says **PhotoSwipe - v4.1.3**; needs `wc-product-gallery-lightbox` (535-539), which also enqueues style `photoswipe-default-skin` and adds `woocommerce_photoswipe` to `wp_footer` (prints `single-product/photoswipe.php`, `wc-template-functions.php:4247-4251`) |
| `wc-jquery-blockui` / legacy `jquery-blockui` | `assets/js/jquery-blockui/jquery.blockUI.js` | jquery | `2.7.0-wc.` (305-309); file header `Version 2.70.0-2014.11.23` |
| `wc-js-cookie` / legacy `js-cookie` | `assets/js/js-cookie/js.cookie.js` | — | registered `2.1.4-wc.` (329-333) — file header says **js-cookie v3.0.5** (API `Cookies.get/set` still used by cart-fragments.js) |
| `wc-country-select`, `wc-address-i18n`, `wc-account-i18n`, `wc-password-strength-meter`, `wc-lost-password`, `wc-geolocation`, `wc-back-in-stock-form`, `wc-dompurify`, `wc-custom-place-order-button` | `frontend/…` | see file | conditional (495-525, 548-556; back-in-stock via `ProductPageIntegration.php:112`) |
| `wc-prettyPhoto*` | `assets/js/prettyPhoto` | | marked `// deprecated.` in source (357-367) |
| `sourcebuster-js`, `wc-order-attribution` | `assets/js/sourcebuster/sourcebuster.js`, `frontend/order-attribution.js` | — / sourcebuster-js | enqueued on **every** frontend page by `OrderAttributionController::enqueue_scripts_and_styles()` (271-291) when the `order_attribution` feature is enabled (site value OBSERVED `yes`); sourcebuster.js is a browserify bundle with no version header in the first lines |

Legacy handles are registered as empty alias scripts depending on the `wc-` handle (`register_scripts()`, 407-410), so
`wp_enqueue_script('flexslider')` still works.

### `wc-add-to-cart` (`assets/js/frontend/add-to-cart.js`, OBSERVED)
- Delegated on `document.body`: click on `.add_to_cart_button:not(.wc-interactive)` (18); keyboard Space support (20-22);
  `.remove_from_cart_button` click (23) for mini-cart removal.
- Only buttons with class `.ajax_add_to_cart` and a `data-product_id` are AJAX-ed (69-72). Every `data-*` attribute of the
  button is posted (`product_id`, `quantity`, `product_sku`, …) (91-102), so a custom button can add `data-variation_id`
  only if it posts a variation ID as `product_id` — WC_AJAX resolves variations server-side when the posted ID is a variation
  (`includes/class-wc-ajax.php:557-563`).
- Events: `should_send_ajax_request.adding_to_cart` (triggerHandler, return false to cancel, 86),
  `ajax_request_not_sent.adding_to_cart` (87), `adding_to_cart` [$button, data] (105), `added_to_cart` [fragments, cart_hash, $button]
  (128), `removed_from_cart` [fragments, cart_hash, $button] (167), `wc_cart_button_updated` [$button] (214),
  `wc_fragments_loaded` (240). Requests are queued and run serially (33-61).
- Endpoint: `wc_add_to_cart_params.wc_ajax_url` with `%%endpoint%%` → `add_to_cart` / `remove_from_cart` (109,157), i.e.
  `?wc-ajax=add_to_cart`. Server: `WC_AJAX::add_to_cart()` (`class-wc-ajax.php:548-594`) fires
  `woocommerce_ajax_added_to_cart`, adds the success notice unless redirect-to-cart is on, then returns
  `get_refreshed_fragments()` (fragments + `cart_hash`); on failure returns `{error:true, product_url}` and the JS navigates to
  the product page (116-119). Redirect-after-add honours `wc_add_to_cart_params.cart_redirect_after_add` (122-125; site
  OBSERVED `no`).
- After success the button gets `.added` and an `a.added_to_cart.wc-forward` "View cart" link is injected unless on the cart
  page (197-212); fragments are swapped with `$(key).replaceWith(value)` (235-238); a live region
  `.widget_shopping_cart_live_region` announces `data-success_message` (247-267). The loop button markup
  (`includes/wc-template-functions.php:1461-1490`) carries `data-product_id`, `data-product_sku`, `data-success_message`,
  classes `add_to_cart_button` (purchasable + in stock) and `ajax_add_to_cart` (only when `$product->supports('ajax_add_to_cart')`).

### `wc-cart-fragments` (`assets/js/frontend/cart-fragments.js`, OBSERVED)
- Params: `wc_cart_fragments_params.{ajax_url, wc_ajax_url, cart_hash_key, fragment_name, request_timeout:5000}`; the keys
  are md5-salted with blog id + site url + template name (`class-wc-frontend-scripts.php:729-737`), filterable
  `woocommerce_cart_hash_key` / `woocommerce_cart_fragment_name`.
- Endpoint `get_refreshed_fragments` (39); server `WC_AJAX::get_refreshed_fragments()` applies the
  `woocommerce_add_to_cart_fragments` filter (`class-wc-ajax.php:265-274`) whose default fragment is
  `div.widget_shopping_cart_content` (the mini-cart template rendered by `woocommerce_mini_cart()`,
  `wc-template-functions.php:2812-2822`, `cart/mini-cart.php`).
- Caching: fragments in `sessionStorage[fragment_name]`, hash in `sessionStorage`+`localStorage[cart_hash_key]`, creation
  timestamp `wc_cart_created`; cache honoured only when `wc_fragments['div.widget_shopping_cart_content']` exists **and**
  the stored hash equals cookie `woocommerce_cart_hash` (144-153); refreshed after 24 h (77-98), on `storage` from other tabs
  (101-107), on `pageshow` after bfcache (110-115), on `wc_fragment_refresh` / `updated_wc_div` (80-82), and after
  `added_to_cart` / `removed_from_cart` (84-93). Events out: `wc_fragments_refreshed`, `wc_fragments_ajax_error`,
  `wc_fragments_loaded`. Cart widget visibility uses cookie `woocommerce_items_in_cart` (164-172).
- INFERRED for the mini-cart drawer: any element the theme registers through `woocommerce_add_to_cart_fragments` is
  refreshed automatically by both scripts; the selector must be unique and replaceable (`replaceWith`). The cache-key check at
  line 144 means a theme-only fragment set without the default `div.widget_shopping_cart_content` key is treated as "No
  fragment" and triggers a server refresh on every page load — keep (or emulate) that key if you rely on the session cache.

### Variation form (`assets/js/frontend/add-to-cart-variation.js`, OBSERVED event names)
Triggered on `form.variations_form`: `wc_variation_form`, `check_variations`, `update_variation_values`,
`woocommerce_update_variation_values`, `found_variation` [variation], `show_variation` [variation, purchasable],
`hide_variation`, `reset_data`, `reset_image`, `reset_focus`, `announce_reset`, `clear_reset_announcement`,
`woocommerce_variation_select_change`, `woocommerce_variation_has_changed`, `woocommerce_gallery_init_zoom`, plus `change`
and `resize`. Listeners the script itself binds: `show_variation`, `hide_variation`, `reset_image`. Localized params
(`class-wc-frontend-scripts.php:753-764`): `wc_ajax_url` (used for `get_variation` when the product exceeds the
`woocommerce_ajax_variation_threshold`), and the four i18n messages. Theme `product.js` already depends on this handle
(`themes/nabta-demo/functions.php:13`).

### `wc-checkout` (`assets/js/frontend/checkout.js`, OBSERVED)
- Params (`class-wc-frontend-scripts.php:669-684`): `wc_ajax_url`, `update_order_review_nonce`, `apply_coupon_nonce`,
  `remove_coupon_nonce`, `option_guest_checkout`, `checkout_url` (= `?wc-ajax=checkout`), `is_checkout`, `debug_mode`,
  `i18n_checkout_error`, `gateways_with_custom_place_order_button`.
- Triggers for `update_checkout`: `$(document.body).on('update_checkout', update_checkout)` (149); the form fires it on
  `change` of `select.shipping_method, input[name^="shipping_method"], #ship-to-different-address input,
  .update_totals_on_change select/input[type=radio|checkbox]` (193-197), on address-field selects (199-202), on
  address `input.input-text` change/keydown (204-213, debounced via `dirtyInput`), on `payment_method` click (153-157) and
  via the manual `$(form).trigger('update')` (190). `init_checkout` is fired once at init (237).
- `update_checkout()` debounces 5 ms (632-638) and `update_checkout_action()` aborts the previous XHR
  (`wc_checkout_form.xhr.abort()`, 641-643), POSTs `security=update_order_review_nonce, payment_method, country/state/postcode/
  city/address/address_2, s_* (shipping), has_full_address, post_data=form.serialize(), shipping_method{}` to
  `?wc-ajax=update_order_review` (694-741) while blocking `.woocommerce-checkout-payment, .woocommerce-checkout-review-order-table`
  with blockUI (727-736). Response may ask `reload`; fragments are replaced, selected payment inputs restored, and
  `updated_checkout` [data] is triggered (908).
- Duplicate-submit protection: `submit()` returns false if `$form.is('.processing')` (955-957); otherwise it fires
  `checkout_place_order` and `checkout_place_order_{gateway}` (gateways can return false to cancel, 960-968), adds
  `.processing`, blocks the form (`blockOnSubmit`, 935-947: blockUI with white 0.6 overlay, only if not already blocked), and
  attaches a `beforeunload` guard (`attachUnloadEventsOnSubmit`, 929-931). The AJAX POST goes to `wc_checkout_params.checkout_url`.
  On success it redirects to `result.redirect`; on `failure` it throws, then handles `result.reload`, `result.refresh`
  (re-fires `update_checkout` for a fresh nonce), injects `result.messages` with inline errors (1040-1095), and on network error
  shows `i18n_checkout_error` (1097-1118).
- `submit_error()` (1125-1148): removes `.woocommerce-NoticeGroup-checkout, .woocommerce-error, .woocommerce-message,
  .is-error, .is-success`, prepends `.woocommerce-NoticeGroup.woocommerce-NoticeGroup-checkout`, removes `.processing`,
  unblocks, re-validates fields, scrolls to notices, focuses the first `.woocommerce-error[tabindex="-1"]` and triggers
  `checkout_error` [error_message] on `document.body` (1147).
- Other events: `payment_method_selected` (331), `country_to_state_changed` (from country-select), coupon form handlers
  (1200-1420) call `?wc-ajax=apply_coupon` / `remove_coupon` and trigger `applied_coupon_in_checkout` /
  `removed_coupon_in_checkout` then `update_checkout` (1354-1366, 1410-1416). Coupons are disabled on this site by the theme
  (`woocommerce_coupons_enabled` → false, `functions.php:43`), so these paths are inert here.

### `wc-cart` (`assets/js/frontend/cart.js`, OBSERVED)
- Params (`class-wc-frontend-scripts.php:720-727`): `wc_ajax_url`, `update_shipping_method_nonce`, `apply_coupon_nonce`, `remove_coupon_nonce`.
- Quantity update: changing `input.qty` enables the `update_cart` button (465-480); submitting (Enter in qty or clicking
  Update) runs `quantity_update()` (729-755) which appends a hidden `update_cart` input and POSTs the whole
  `.woocommerce-cart-form` to its own `action` URL (not wc-ajax), parses the returned HTML and swaps
  `.woocommerce-cart-form` / `.cart_totals` (`update_wc_div`, 87-169). Events: `updated_wc_div`, `updated_cart_totals`,
  `wc_cart_emptied` (132), and `update_checkout` when the cart is emptied (136). Remove-item links (`item_remove_clicked`,
  762+) GET the link href and re-render the same way. `update_cart_totals()` uses `?wc-ajax=get_cart_totals` (510-523).
- Coupon apply/remove: `?wc-ajax=apply_coupon` with `security=apply_coupon_nonce, coupon_code` (609-662; events
  `applied_coupon`, `errored_coupon`, then `update_cart(true)`), `?wc-ajax=remove_coupon` with `security=remove_coupon_nonce,
  coupon` (669-712; event `removed_coupon`). Coupon errors render under the input (`.coupon-error-notice`).
- Shipping: method change POSTs `?wc-ajax=update_shipping_method` with `security=update_shipping_method_nonce,
  shipping_method{index: id}` (316-350; event `updated_shipping_method`); the calculator form
  (`form.woocommerce-shipping-calculator`) is slide-toggled by `.shipping-calculator-button` and submitted via AJAX with
  `calc_shipping` (293-386). All blocking adds `.processing` + blockUI (39-58).

### `wc-single-product` (`assets/js/frontend/single-product.js`, OBSERVED)
- Tabs: `.wc-tabs-wrapper, .woocommerce-tabs` get `init` and click/keyboard handling (11-110); `a.woocommerce-review-link`
  jumps to the reviews tab (113); star-rating widget for `#rating` (118-162).
- Gallery: `ProductGallery` on `.woocommerce-product-gallery` (206+). Feature flags come from
  `wc_single_product_params.{flexslider_enabled, zoom_enabled, photoswipe_enabled}` which are the theme supports passed
  through filters `woocommerce_single_product_flexslider_enabled`, `woocommerce_single_product_zoom_enabled`,
  `woocommerce_single_product_photoswipe_enabled`; options via `woocommerce_single_product_carousel_options` (default
  `rtl: is_rtl()`, `animation: slide`, `controlNav: thumbnails`, `animationLoop: false`), `woocommerce_single_product_zoom_options`,
  `woocommerce_single_product_photoswipe_options` (`class-wc-frontend-scripts.php:627-666`). Gallery events:
  `woocommerce_gallery_reset_slide_position`, `woocommerce_gallery_init_zoom` (253,261); PhotoSwipe opens from
  `.woocommerce-product-gallery__trigger` or image anchors (487-493). Image sizes are filterable via
  `woocommerce_gallery_thumbnail_size`, `woocommerce_gallery_image_size`, `woocommerce_gallery_full_size`
  (`wc-template-functions.php:1844-1846`).

### `woocommerce` core script
Params: `ajax_url`, `wc_ajax_url`, `i18n_password_show/hide` (610-616). The `wc-ajax` endpoint list registered in
`WC_AJAX::add_ajax_events()` includes the frontend ones used above: `get_refreshed_fragments, apply_coupon, remove_coupon,
update_shipping_method, get_cart_totals, update_order_review, add_to_cart, remove_from_cart, checkout, get_variation,
get_customer_location` (`class-wc-ajax.php`).

---

## (d) Store API as the basis for a custom mini-cart drawer

OBSERVED in `src/StoreApi/`:
- Namespace: routes are registered under both `wc/store` and `wc/store/v1` (`RoutesController.php:32,92-93`);
  `AbstractRoute::$namespace = 'wc/store/v1'` (`Routes/V1/AbstractRoute.php:27`).
- Cart routes (`Routes/V1/`): `GET /cart` (`Cart.php:30,41`), `POST /cart/add-item` with `id`, `quantity`, `variation[]`
  (`CartAddItem.php:32,43-62`), `POST /cart/update-item` with `key`, `quantity` (`CartUpdateItem.php:30,45-50`),
  `POST /cart/remove-item` with `key` (`CartRemoveItem.php:35,50`), `POST /cart/apply-coupon` with `code`
  (`CartApplyCoupon.php:32,47`), `POST /cart/remove-coupon` (`CartRemoveCoupon.php:32`), plus REST-style
  `GET|POST|DELETE /cart/items` and `GET|PUT|DELETE /cart/items/{key}` (`CartItems.php:39`, `CartItemsByKey.php:39`),
  `/cart/select-shipping-rate`, `/cart/update-customer`, `/cart/coupons`, `/cart/extensions`.
- Response (`Schemas/V1/CartSchema.php`): `coupons, shipping_rates, shipping_address, billing_address, items, items_count,
  items_weight, cross_sells, needs_payment, needs_shipping, has_calculated_shipping, fees, totals{total_items, …, total_price,
  total_tax, tax_lines}, errors, payment_methods, payment_requirements` — i.e. everything a drawer needs (line items with
  images/prices/quantity limits and formatted totals) without a server-side template.
- Headers / CSRF (`Routes/V1/AbstractCartRoute.php`): every cart response carries `Nonce` (= `wp_create_nonce('wc_store_api')`),
  `Nonce-Timestamp`, `User-ID`, `Cache-Control: no-store`, and, when session updates are enabled, `Cart-Token` (JWT bound to
  the session customer id, `CartTokenUtils::get_cart_token`) and `Cart-Hash` (180-200). A nonce is **required** for every
  POST/PUT/PATCH/DELETE unless a valid `Cart-Token` header is sent (`requires_nonce()` 279-281, `is_update_request()` 102-104);
  `check_nonce()` reads the `Nonce` request header and verifies it against action `wc_store_api`, returning
  `woocommerce_rest_missing_nonce` (401) or `woocommerce_rest_invalid_nonce` (403) (331-361); the check can be disabled with
  filter `woocommerce_store_api_disable_nonce_check` (testing only). `Authentication.php` whitelists `Cart-Token` and `Nonce`
  as allowed CORS headers (38-39), exposes `Cart-Token` (70), and treats a valid cart token as an authenticated cross-origin
  request (105). `Cart-Token` is read from `$_SERVER['HTTP_CART_TOKEN']` (`Utilities/CartTokenUtils.php:40-43`); when present
  the Store API swaps in its own session handler (`AbstractCartRoute.php:217-226`), which is how a token-holding client can
  act without cookies.
- Where to get the nonce in a classic theme: the blocks runtime prints `wcBlocksMiddlewareConfig.storeApiNonce` as an inline
  script attached to `wc-blocks-middleware` (`src/Blocks/AssetsController.php:112-120`), which is only enqueued when blocks
  load. INFERRED: for a classic drawer either (1) localize `wp_create_nonce('wc_store_api')` yourself (and refresh it from the
  `Nonce` response header after every call, since WC logs the `Nonce-Timestamp`), or (2) make an initial `GET /wc/store/v1/cart`
  with `credentials: 'same-origin'` and read `Nonce`/`Cart-Token` from the response headers before any POST. The session
  cookie for guests is set through the normal `woocommerce_set_cart_cookies` → `WC_Session_Handler::set_customer_session_cookie`
  path (`includes/class-wc-session-handler.php:91,340-346`), so same-origin `fetch` with credentials keeps the classic cart and
  the Store API on one session (`CartController::load_cart()` calls `wc_load_cart()` and reads the session, `Utilities/CartController.php:30-40`).
- INFERRED coupling with classic pages: the Store API updates the same `WC()->cart` session, so after a Store API mutation
  the theme should trigger `$(document.body).trigger('wc_fragment_refresh')` (or re-render from the JSON) so legacy fragments
  (header count) and the cart page stay in sync; conversely the `added_to_cart` jQuery event from `wc-add-to-cart` can be used
  to re-fetch `GET /cart` for the drawer.

---

## (e) Catalog ordering, filtering, pagination

OBSERVED in `includes/class-wc-query.php` unless noted.
- Ordering: `get_catalog_ordering_args()` (701-776) reads `$_GET['orderby']` (or `woocommerce_default_catalog_orderby` /
  option `woocommerce_default_catalog_orderby`, site value `menu_order`; search defaults to `relevance`), understands
  `menu_order, title, relevance, rand, date, id, price, price-desc, popularity, rating` (741-761) and is filtered by
  `woocommerce_get_catalog_ordering_args`. Price/popularity/rating ordering join `wc_product_meta_lookup` via
  `order_by_price_asc/desc_post_clauses`, `order_by_popularity_post_clauses`, `order_by_rating_post_clauses` (841-881).
  The dropdown options come from `woocommerce_catalog_orderby` (`wc-template-functions.php:1695-1710`) and the result-count
  labels from `woocommerce_catalog_orderedby` (1642-1651); `loop/orderby.php` renders `form.woocommerce-ordering` with
  `select.orderby` (25-31). `menu_order` is removed from the dropdown when it is not the default, and `rating` when reviews are off (1729-1737).
- Query entry points: `pre_get_posts()` (329-460) sets `wc_query = product_query`, then `product_query()` (566-610) applies
  ordering, `get_meta_query()` / `get_tax_query()` (902-976, filters `woocommerce_product_query_meta_query` and
  `woocommerce_product_query_tax_query`), and finally `do_action('woocommerce_product_query', $q, $this)` (605). Extra
  SQL comes through `product_query_post_clauses()` (617-620) = `price_filter_post_clauses()` (789-835; reads `min_price` /
  `max_price` from `$_GET`, uses `wc_product_meta_lookup`, tax class filter `woocommerce_price_filter_widget_tax_class`) +
  `Filterer::filter_by_attribute_post_clauses()` with the chosen attributes from `get_layered_nav_chosen_attributes()`
  (1061-1090: query vars `filter_{attribute}` with comma-separated term slugs and optional `query_type_{attribute}`
  `and|or`, default via `woocommerce_layered_nav_default_query_type`). Rating filter: `rating_filter` query var (946-963,
  `rated-N` product_visibility terms). Out-of-stock hiding: option `woocommerce_hide_out_of_stock_items` adds an `outofstock`
  NOT IN tax clause (940; site value `no`). Front-page query var passthrough recognises `orderby`, `page/paged`, `min_price`,
  `max_price`, `rating_filter` and `filter_*` (301-320).
- New filter engine (11.x, `src/Internal/ProductFilters/`): `MainQueryController::register()` adds
  `posts_clauses` → `QueryClauses::add_query_clauses_for_main_query()` and registers its query vars (`MainQueryController.php:49-63`);
  `Params.php:73-80` lists `min_price`, `max_price`, `filter_stock_status`, attribute and taxonomy params;
  `QueryClauses::add_query_clauses_for_main_query()` only acts when `is_main_query()` and `wc_query === 'product_query'`
  (`QueryClauses.php:94-101`) and adds **stock status** (`filter_stock_status=instock,onbackorder`) and taxonomy clauses, while
  price and attributes stay in `WC_Query` (comment at `MainQueryController.php:55-56`). INFERRED: on this classic shop the
  usable GET query vars are therefore `orderby`, `min_price`, `max_price`, `filter_{attr}` (+ `query_type_{attr}`),
  `rating_filter`, `filter_stock_status`, `paged`, `s`, `product_cat`, and a theme-built filter bar can simply link to them.
- Legacy widgets: still registered in WC 11.2.1 by `wc_register_widgets()` (`includes/wc-widget-functions.php:35-52`):
  `WC_Widget_Cart, WC_Widget_Layered_Nav_Filters, WC_Widget_Layered_Nav, WC_Widget_Price_Filter, WC_Widget_Product_Categories,
  WC_Widget_Product_Search, WC_Widget_Product_Tag_Cloud, WC_Widget_Products, WC_Widget_Recently_Viewed` (+ top-rated,
  recent-reviews and rating-filter when reviews are enabled). The brand widgets exist in `includes/widgets/` but are not in
  this list (registered by the Brands feature). Layered nav / price / rating / active-filters widgets render only on
  `is_shop() || is_product_taxonomy()` (`class-wc-widget-layered-nav.php:159`, `class-wc-widget-price-filter.php:79`,
  `class-wc-widget-rating-filter.php:90`, `class-wc-widget-layered-nav-filters.php:43`). The price widget enqueues
  `frontend/price-slider.js` (jQuery UI slider) — INFERRED: usable only if the theme registers a sidebar.
- Product Filters blocks: block types `ProductFilters, ProductFilterStatus, ProductFilterPrice, ProductFilterPriceSlider,
  ProductFilterAttribute, ProductFilterRating, ProductFilterActive, ProductFilterRemovableChips, ProductFilterClearButton,
  ProductFilterCheckboxList, ProductFilterChips, ProductFilterTaxonomy` (`src/Blocks/BlockTypesController.php:522-533`).
  `assets/client/blocks/product-filters/block.json` uses context `postId, query, queryId, forcePageReload`. OBSERVED
  classic-theme support in `src/Blocks/BlockTypes/ProductFilters.php`: `enqueue_data()` explicitly detects
  `!wp_is_block_theme() && (is_shop() || is_product_taxonomy() || product search)` and sets
  `wp_interactivity_config('core/router', ['clientNavigationDisabled' => true])` (59-64, comment "Classic themes do not support
  client-side navigation on product archive pages"); `render()` reads filter params from the request URL when there is no
  Product Collection `queryId` (178-179, `get_filter_params()` 360-390 — "For now we only get the global query params from the URL")
  and sets `forcePageReload` to `null` "when not a descendant of a Product Collection block, so the frontend can fall back to
  the global interactivity config" (212-218). INFERRED: the block can be rendered on a classic archive (e.g. via
  `do_blocks('<!-- wp:woocommerce/product-filters -->…')` in a sidebar or `woocommerce_before_shop_loop`), and it will apply
  filters by full page reload against the main query using the same `min_price/max_price/filter_*/filter_stock_status`
  vars; it requires the Interactivity API + `wc-settings` script (`render()` line 176) and block CSS. `readme.txt` and
  `changelog.txt` contain no sentence about Product Filters on classic themes (grep `-i "product filters|classic"` found only
  the 11.2.1 "classic checkout … coupon requests" fix at line 177), so the support claim rests on the source above, not on docs.
- Legacy "Filter by …" blocks (`PriceFilter, AttributeFilter, StockFilter, RatingFilter, ActiveFilters, FilterWrapper`) are
  still registered (`BlockTypesController.php:490-564`) but their `block.json` files all have `"inserter": false`
  (`assets/client/blocks/{price-filter,attribute-filter,stock-filter,rating-filter,active-filters,filter-wrapper}/block.json`).
- Pagination: `loop/pagination.php` uses `paginate_links()` with `wc_get_loop_prop('total_pages'|'current_page')` and the
  `woocommerce_pagination_args` filter (22-42), inside `nav.woocommerce-pagination`. Per-page/columns come from
  `wc_get_default_products_per_row()` / `wc_get_default_product_rows_per_page()` (`wc-template-functions.php:432-470`, legacy
  filters `loop_shop_columns`, `loop_shop_per_page`), and `add_theme_support('woocommerce', ['product_grid' => …])`.

---

## (f) HPOS-safe order access for customer context

OBSERVED:
- `wc_get_orders()` (`includes/wc-order-functions.php:37-110`) maps legacy args (`author → customer`, `email → billing_email`,
  `numberposts/posts_per_page → limit`, `paged → page`) and delegates to the data store, so the same call works on HPOS and
  CPT. The HPOS query (`src/Internal/DataStores/Orders/OrdersTableQuery.php`) accepts `customer_id`, `billing_email`, `status`,
  `date_created`, `limit`, `page`, `paginate`, `orderby`, `return` (`ids|objects`) (`:247-282, 1147-1152`), and the special
  `customer` arg, which may be an int (customer id), an email string, or an array (OR of ids/emails; nested arrays AND)
  (`generate_customer_query()`, 1210-1242). `woocommerce_account_orders()` itself calls `wc_get_orders(['customer' =>
  get_current_user_id(), 'page' => …, 'paginate' => true])` through the filter `woocommerce_my_account_my_orders_query`
  (`wc-template-functions.php:3865-3883`).
- INFERRED safe pattern for WooChat/support context: `wc_get_orders(['customer' => [$user_id, $email], 'status' =>
  ['wc-processing','wc-completed','wc-on-hold'], 'limit' => 5, 'orderby' => 'date', 'order' => 'DESC', 'return' => 'objects'])`,
  and never `get_posts('shop_order')` or `get_post_meta()` on an order id.
- `WC_Order` getters available (OBSERVED by grep over `includes/class-wc-order.php` + `abstracts/abstract-wc-order.php`):
  `get_id, get_order_number, get_status, get_date_created/modified/paid/completed, get_total, get_subtotal, get_total_tax,
  get_shipping_total, get_discount_total, get_currency, get_items, get_item_count, get_shipping_methods, get_shipping_method,
  get_payment_method, get_payment_method_title, get_customer_id, get_user, get_billing_{first_name,last_name,email,phone,city,
  state,country,address_1,address_2,postcode,company}, get_shipping_{…}, get_formatted_billing_address,
  get_formatted_shipping_address, get_formatted_order_total, get_customer_note, get_customer_order_notes, get_view_order_url,
  get_checkout_order_received_url, get_checkout_payment_url, get_cancel_order_url, get_order_key, get_transaction_id,
  get_created_via, get_customer_ip_address, get_meta`.
- `Automattic\WooCommerce\Utilities\OrderUtil` (`src/Utilities/OrderUtil.php`): `custom_orders_table_usage_is_enabled()` (39),
  `custom_orders_table_data_sync_is_enabled()` (81), `is_custom_order_tables_in_sync()` (66), `get_order_admin_screen()` (29),
  `get_post_or_order_id()` (118), `init_theorder_object()` (107), `is_order($id, $types)` (130), `get_order_type()` (141),
  `get_order_admin_edit_url()` (152), `is_order_list_table_screen()/is_order_edit_screen()/is_new_order_screen()` (172-194),
  `get_table_for_orders()/get_table_for_order_meta()` (203-212), `get_count_for_type()` (224), `remove_status_prefix()` (268).
  Also `get_post_or_object_meta()` (96) for admin-screen compatibility.

---

## (g) My Account endpoints, custom endpoints, auth forms, registration

OBSERVED:
- Query vars / endpoints (`includes/class-wc-query.php:93-106`, options allow renaming): `order-pay`, `order-received`,
  `orders`, `view-order`, `downloads`, `edit-account`, `edit-address`, `payment-methods`, `lost-password`, `customer-logout`,
  `add-payment-method`, `delete-payment-method`, `set-default-payment-method`; filtered by `woocommerce_get_query_vars` (236-238).
  `add_endpoints()` calls `add_rewrite_endpoint($var, $mask)` for each, mask `EP_PAGES` (or `EP_ROOT|EP_PAGES` when the
  account/checkout page is the front page) (191-216); `add_query_vars()` registers them as public query vars (224-229).
  Stock notifications (11.2) add `stock-notifications` the same way (`src/Internal/StockNotifications/Frontend/MyAccountEndpoint.php:161-165`).
- Menu: `wc_get_account_menu_items()` (`includes/wc-account-functions.php:96-138`) returns `dashboard, orders, downloads,
  edit-address (label "Address"/"Addresses" by `_n()` depending on shipping), payment-methods, edit-account, customer-logout`,
  drops `payment-methods` when no gateway supports tokenization (124-134), and applies `woocommerce_account_menu_items`
  ($items, $endpoints). Active class via `wc_get_account_menu_item_classes()` + filter `woocommerce_account_menu_item_classes`
  (170-180); URLs via `wc_get_account_endpoint_url()` (192-202, logout is nonced). Endpoint page titles via
  `woocommerce_endpoint_{endpoint}_title` (`class-wc-query.php:120-182`).
- Content dispatch: `woocommerce_account_content()` loops `$wp->query_vars` and fires `woocommerce_account_{key}_endpoint`
  when a handler exists, else renders `myaccount/dashboard.php` (`wc-template-functions.php:3821-3836`).
- Custom endpoint recipe (INFERRED from the above + the `MyAccountEndpoint.php` implementation, 161-165): (1)
  `add_filter('woocommerce_get_query_vars', fn($v) => $v + ['support' => 'support'])` (or `add_rewrite_endpoint('support',
  EP_PAGES)` on `init`); (2) `add_filter('woocommerce_account_menu_items', …)` to insert the item before `customer-logout`;
  (3) `add_action('woocommerce_account_support_endpoint', …)` to render; (4) `add_filter('woocommerce_endpoint_support_title', …)`;
  (5) flush rewrite rules once on activation.
- Orders table columns/actions: `wc_get_account_orders_columns()` (212) and `wc_get_account_orders_actions()` with filter
  `woocommerce_my_account_my_orders_actions` (296-352).
- Login / register / lost password: templates `myaccount/form-login.php` (hooks in (b)), `myaccount/form-lost-password.php`,
  `myaccount/form-reset-password.php`, `myaccount/lost-password-confirmation.php`, and `global/form-login.php` (checkout
  login, rendered by `woocommerce_login_form()`); `checkout/form-login.php` wraps it with the "Returning customer?" notice.
  Scripts: `wc-lost-password` on the lost-password page, `wc-password-strength-meter` on checkout/account when
  `woocommerce_registration_generate_password === 'no'` or on edit-account/lost-password (`class-wc-frontend-scripts.php:495-499, 523-525`).
- Registration settings (option ids from `includes/admin/settings/class-wc-settings-accounts.php`):
  `woocommerce_enable_guest_checkout`, `woocommerce_enable_checkout_login_reminder`,
  `woocommerce_enable_signup_and_login_from_checkout`, `woocommerce_enable_myaccount_registration`,
  `woocommerce_enable_delayed_account_creation`, `woocommerce_registration_generate_username`,
  `woocommerce_registration_generate_password`, `woocommerce_registration_privacy_policy_text`,
  `woocommerce_checkout_privacy_policy_text`, plus the data-retention/erasure keys. Site values OBSERVED via `wpx option get`:
  `enable_myaccount_registration=no`, `enable_guest_checkout=yes`, `enable_checkout_login_reminder=no`,
  `enable_signup_and_login_from_checkout=no`, `registration_generate_username=yes`, `registration_generate_password=yes`,
  `myaccount_page_id=8`.

---

## (h) Arabic translation coverage (`languages/plugins/woocommerce-ar.po`)

OBSERVED with the scratch script `po_wc_platform_check.py` (simple PO parser; counts entries with non-empty `msgid`;
plural entries count as translated only when all plural forms are filled):
- Header: `Project-Id-Version: Plugins - WooCommerce - Stable (latest release)`, `PO-Revision-Date: 2026-10-17 08:23:55+0000`,
  GlotPress 4.1.0. Companion files present: `woocommerce-ar.mo` (1,417,998 bytes), `woocommerce-ar.l10n.php`, and ~250
  `woocommerce-ar-{hash}.json` script translations (all dated Nov 2 17:01). No `ti-woocommerce-wishlist-ar.*` files exist in
  `wp-content/languages/plugins/` and the plugin ships only `languages/ti-woocommerce-wishlist.pot` (TI is untranslated at the
  file level; the theme patches a handful of TI strings via `gettext`, `functions.php:16`).
- Counts: **11,331 entries, 11,326 translated, 0 fuzzy, 5 untranslated**. The 5 empty entries are
  `The group "%s" does not exist.`, `Category`, `Coupon`, `Order`, `Download` (all without msgctxt).
- Requested strings — all translated (msgstr shown verbatim):
  - `Add to cart` → `إضافة إلى السلة`
  - `Select options` → `تحديد أحد الخيارات`
  - `Proceed to checkout` → `التقدم لإتمام الطلب`
  - `Place order` → `تأكيد الطلب`
  - `Your cart is currently empty.` → `سلة مشترياتك فارغة حاليًا.`
  - `Billing details` → `تفاصيل الفاتورة`
  - `Ship to a different address?` → `هل تودّ الشحن لعنوان مختلف؟`
  - `Order notes` → `ملاحظات الطلب`
  - `Apply coupon` → `استخدام القسيمة`
  - `Coupon code` → `رمز القسيمة`
  - `Shipping` → `الشحن` (both plain and `msgctxt "block title"`)
  - `Free shipping` → `شحن مجاني`
  - `Flat rate` → `سعر ثابت`
  - `Thank you. Your order has been received.` → `شكرًا لك. تم استلام طلبك.`
  - `Order number:` → `رقم الطلب:`
  - `Dashboard` → `لوحة التحكم`
  - `Orders` → `الطلبات` (plain and `msgctxt "Admin menu name"`)
  - `Addresses` → `العناوين`
  - `Account details` → `تفاصيل الحساب`
  - `Lost your password?` → `نسيت كلمة مرورك؟`
- INFERRED: the official translation already covers the storefront; the theme's `gettext` overrides in `functions.php`
  lines 25, 38, 45 (e.g. `'Your cart is currently empty.' => 'سلتك فارغة حالياً.'`, `'Add to cart'` via
  `woocommerce_product_add_to_cart_text`) are copy choices, not gap fillers, and can be reduced to wording preferences.
  Note the theme forces `locale` to `ar` on the frontend (`functions.php:31`), which is what loads this file.

---

## (i) Default frontend assets on a classic theme and how to dequeue/replace

OBSERVED (`includes/class-wc-frontend-scripts.php`):
- Styles (`get_styles()`, 67-111): `woocommerce-layout` (`assets/css/woocommerce-layout.css`, RTL variant), `woocommerce-smallscreen`
  (media `only screen and (max-width: 768px)`, breakpoint filter `woocommerce_style_smallscreen_breakpoint`),
  `woocommerce-general` (`assets/css/woocommerce.css`, RTL variant). All three pass through
  `apply_filters('woocommerce_enqueue_styles', …)` — returning `[]` (or unsetting keys) is the supported way to drop them;
  `woocommerce-inline` is an empty placeholder style carrying the `.required` visibility rule (569-578).
  `woocommerce-blocktheme` is only enqueued for block themes (`enqueue_block_assets()`, 117-131). Component styles registered
  on demand: `select2` (cart/checkout/account), `photoswipe` + `photoswipe-default-skin` (lightbox), `wc-address-autocomplete`
  (option off here), `woocommerce_prettyPhoto_css` (deprecated).
- Block styles on classic themes: `wc-blocks-style` is registered in `src/Blocks/AssetsController.php:74`; for classic themes
  `BlockTypesController::enqueue_block_style_for_classic_themes()` (657-699) hooks `register_block_type_args` and enqueues a
  WooCommerce block's style handles only when that block actually renders (`render_block_{name}` filter), and bails entirely
  when `wp_should_load_separate_core_block_assets()` / on-demand loading is on. INFERRED: on this site (classic pages built
  from shortcodes) `wc-blocks-style` loads only if a WooCommerce block appears in page content (e.g. the homepage Custom HTML
  block is not a WC block, so nothing is pulled) — verify in the browser harness; `wp_dequeue_style('wc-blocks-style')` at
  `wp_enqueue_scripts` prio ≥ 100 is the fallback.
- Scripts: see table in (c). Supported removal paths: `wp_dequeue_script()` at `wp_enqueue_scripts` prio > 10 (WC enqueues
  at default 10), `wp_deregister_script()` + re-register under the same handle to swap a library (legacy aliases keep
  working), `remove_theme_support('wc-product-gallery-zoom|slider|lightbox')` to stop zoom/flexslider/photoswipe,
  option `woocommerce_enable_ajax_add_to_cart = no` to stop `wc-add-to-cart`, and `woocommerce_get_script_data` to alter params.
- sourcebuster / order attribution: enqueued unconditionally on the frontend when the `order_attribution` feature is on
  (`OrderAttributionController::on_init()` 109-127, `enqueue_scripts_and_styles()` 271-291). Supported switches: disable the
  feature (WooCommerce → Settings → Advanced → Features, option `woocommerce_feature_order_attribution_enabled`, OBSERVED `yes`),
  or `add_filter('wc_order_attribution_allow_tracking', '__return_false')` (327) which keeps the scripts but sets
  `allowTracking=false`; cookie lifetime/session via `wc_order_attribution_cookie_lifetime_months`,
  `wc_order_attribution_session_length_minutes`, `wc_order_attribution_use_base64_cookies` (315-325).
- selectWoo/select2: enqueued on cart, checkout and account pages (491-493) together with style `select2`;
  `wc-country-select` initialises it on country/state selects. INFERRED: with only Egypt allowed
  (`woocommerce_countries_allowed_countries` filter in the theme) the country select is a single value; dequeuing `selectWoo`
  + `select2` and styling native selects is viable, but `wc-country-select` must still be loaded for the state field.
- jquery-blockui / js-cookie: hard dependencies of `woocommerce`, `wc-add-to-cart`, `wc-cart-fragments`,
  `wc-add-to-cart-variation` (258-262, 233-241, 395-399) — cannot be removed without replacing those scripts.

---

## (j) TI WooCommerce Wishlist 2.14.1

OBSERVED (paths relative to `…\plugins\ti-woocommerce-wishlist\`):
- Shortcodes (`tinv-wishlists-function.php`): `[ti_wishlists_addtowishlist]` (706; attributes `product_id`, `variation_id`,
  `loop` (`'yes'|'no'`), see `public/addtowishlist.class.php:1100-1110`), `[ti_wishlistsview]` (725, the wishlist page — used
  on page 44), `[ti_wishlist_products_counter]` (744, header counter). Helper functions `tinvwl_view_addto_html()`,
  `tinvwl_view_addto_htmlout()` (non-purchasable products), `tinvwl_view_addto_htmlloop()` (loop) (749-790).
- Button placement (`public/addtowishlist.class.php:116-157`): single product option `add_to_wishlist.position` =
  `thumbnails` (`woocommerce_single_product_summary` 29/31 and gallery hooks), `summary`, `shortcode`; catalog option
  `add_to_wishlist_catalog.position` = `before` (`woocommerce_after_shop_loop_item` 8), `after` (prio 20), `above_thumb`
  (`woocommerce_before_shop_loop_item` 9), `shortcode` (settings labels at `admin/settings/general.class.php:383-392, 539-546`).
  The theme already uses the `shortcode` route in the loop (`storefront.php:13`, `[ti_wishlists_addtowishlist loop=yes]` inside
  `.card-save` at `woocommerce_after_shop_loop_item` 15).
- Design-relevant settings (field names in `admin/settings/general.class.php`): section `add_to_wishlist` /
  `add_to_wishlist_catalog`: `position`, `icon` (`heart|heart_plus|custom`), `icon_upload`, `icon_style`, `show_preloader`,
  `show_text`, `text`, `text_remove`, `show_in_loop` (407-662); section `general`: `require_login`, `redirect_require_login`,
  `text_browse`, `redirect` (126-240), `guests_timeout` (207-214, default 30 days), `default_title`; section `topline`
  (857-946): `icon`, `icon_upload`, `icon_style`, `show_text`, `text`, `show_counter`, menu-item option; `style.customstyle`
  toggles the plugin's `theme.css`.
- Button markup (`addtowishlist.class.php:1064+`): `<a role="button" class="tinvwl_add_to_wishlist_button {icon classes}"
  data-tinv-wl-product="{id}" data-tinv-wl-productvariation="{vid}" data-tinv-wl-productvariations="[…]"
  data-tinv-wl-producttype="{type}" data-tinv-wl-action="add" data-tinv-wl-add-label data-tinv-wl-remove-label …>` with
  inner `span.tinvwl_add_to_wishlist-text` / `span.tinvwl_remove_from_wishlist-text` / `span.tinvwl_already_on_wishlist-text`
  and `span.tinvwl-tooltip`; wrapper classes `tinvwl-{position}-add-to-cart`, `tinvwl-loop-button-wrapper` (loop),
  `tinvwl-{current_action}` or `tinvwl-no-action` (979-982), state class `tinvwl-product-in-list` (and
  `tinvwl-product-make-remove`), icon classes `ftinvwl ftinvwl-key`, `tinvwl-position-{position}` (1046).
  Text filters: `tinvwl_add_to_wishlist_text_loop`, `tinvwl_added_to_wishlist_text(_loop)`, `tinvwl_already_in_wishlist_text`,
  `tinvwl_already_on_wishlist_text`, `tinvwl_remove_from_wishlist_text`, `tinvwl_removed_from_wishlist_text`,
  `tinvwl_view_wishlist_text`; markup filters `tinvwl_wishlist_button`, `tinvwl_wishlist_button_before/after`,
  `tinvwl_addtowishlist_dialog_box`, `tinvwl_addtowishlist_return_ajax`, `tinvwl_addtowishlist_redirect`,
  `tinvwl_allow_addtowishlist_shop_loop_item`, `tinvwl_allow_addtowishlist_single_product(_summary)`,
  `tinvwl_addtowishlist_not_allowed` (all in `addtowishlist.class.php`).
- Templates (`templates/`, override path `yourtheme/woocommerce/<file>` per the file headers, resolved by
  `tinv_wishlist_locate_template()` using `WC()->template_path()`, `tinv-wishlists-function.php:309-337`, filter
  `tinvwl_locate_template`): `ti-addtowishlist.php` (hooks `tinvwl_wishlist_addtowishlist_button`, `…_dialogbox`),
  `ti-addedtowishlist-dialogbox.php`, `ti-wishlist.php` (owner view) and `ti-wishlist-user.php` (shared view) with hooks
  `tinvwl_before_wishlist`, `tinvwl_before_wishlist_table`, `tinvwl_wishlist_contents_before/after`,
  `tinvwl_wishlist_row_before/after`, `tinvwl_after_wishlist_table`, `tinvwl_after_wishlist`, `tinvwl_pagenation_wishlist`,
  and per-item filters `tinvwl_wishlist_item`, `…_visible`, `…_url`, `…_class`, `…_cb`, `…_thumbnail`, `…_name`,
  `…_meta_data`, `…_price`, `…_date`, `…_status`, `…_action_add_to_cart`, `…_add_to_cart`, `…_action_default_loop_button`;
  `ti-wishlist-empty.php` (`tinvwl_wishlist_is_empty`, reuses `woocommerce_return_to_shop_redirect/text`),
  `ti-wishlist-null.php`, `ti-wishlist-header.php` (`tinvwl_in_title_wishlist`), `ti-wishlist-item-data.php`,
  `ti-wishlist-social.php`, `ti-wishlist-product-counter.php` (@version 2.13.0).
- CSS: `assets/css/public(.min).css` + RTL variant (`wp_style_add_data('tinvwl','rtl','replace')`, `public/tinvwl.class.php:496-498`),
  optional `theme.css`, and webfont `tinvwl-webfont` (`tinvwl_load_webfont` filter, 489-491). Dominant selectors:
  `.tinv-wishlist` (125 rules), `.tinv-wraper`, `.tinvwl_add_to_wishlist_button`, `.tinvwl-product-in-list`,
  `a.wishlist_products_counter`, `.wishlist-popup`, `.tinv-overlay`, `.tooltipped*`, `.tinv-table`, `.tinvwl-input-group`.
- JS (`assets/js/public.js`, handle `tinvwl`, deps include `js-cookie`; localized object `tinvwl_add_to_wishlist` with keys
  `text_create, text_already_in, simple_flow, hide_zero_counter, tinvwl_break_submit, tinvwl_clipboard, allow_parent_variable,
  data_cookies, block_ajax_wishlists_data, update_wishlists_data, hash_key, nonce, nonce_url, rest_root, plugin_url,
  wc_ajax_url (= ?wc-ajax=tinvwl), stats, popup_timer` (`public/tinvwl.class.php:585-640`)). Events triggered on `body`:
  `tinvwl_wishlist_ajax_response`, `tinvwl_wishlist_button_clicked`, `tinvwl_add_to_wishlist_button_click`,
  `tinvwl_wishlist_added_status` [button, status] (632), `tinvwl_wishlist_mark_products`, `tinvwl_wishlist_product_marked`,
  `tinvwl_wishlist_product_stats`, `tinvwl_modal_closed`, and it re-fires WooCommerce's `wc_fragment_refresh` after cart
  actions. It listens to WC's `show_variation`/`hide_variation` to pick the variation id. **`tinvwl_wishlist_button_added` does
  not exist in 2.14.1** — the closest is `tinvwl_wishlist_added_status`. AJAX goes to `wc_ajax_tinvwl` (`public/wishlist/ajax.class.php:61-67`,
  actions `remove, add_to_cart_single, remove_selected, add_to_cart_selected, add_to_cart_all, get_data`) and a nonce
  endpoint `wc_ajax_tinvwl_request_nonce` (`includes/tinvwl.class.php:82`); REST routes live under `wc/v3/wishlist/…`
  (`includes/api/wishlist.class.php:23,37-88`).
- Guest behaviour: guests are identified by cookie `tinv_wishlist_owner` (token, `includes/wishlist.class.php:131,179-187`) and a
  share-key cookie `tinv_wishlistkey` (1053; cleared on login/logout by `reset_cookie()`, `includes/tinvwl.class.php:160-191`,
  gated by filter `tinvwl_allow_data_cookies`). The counter is cached client-side in cookie `tinvwl_wishlists_data_counter`
  and invalidated via `tinvwl_update_data` (`public.js:76-77, 1507-1508, 1746-1748`); `$.tinvwlStorage` uses sessionStorage
  keyed by `hash_key` (1592). `guests_timeout` (days, default 30) drives the daily cron `tinvwl_remove_without_author_wishlist`
  → `remove_old_wishlists()` which deletes guest lists whose newest item is older than N days and empty default guest lists
  (`admin/tinvwl.class.php:440-470`).
- Header counter: `[ti_wishlist_products_counter]` or `TInvWL_Public_WishlistCounter::instance()->shortcode()`; the template
  renders `<a class="wishlist_products_counter {icon} {style} [no-txt] [wishlist-counter-with-products]" href="{wishlist url}">
  <span class="wishlist_products_counter_text">…</span><span class="wishlist_products_counter_number"></span></a>` and
  enqueues `tinvwl` (`templates/ti-wishlist-product-counter.php`). The JS fills every
  `.wishlist_products_counter_number, .theme-item-count.wishlist-item-count` and toggles `wishlist-counter-with-products`
  (`public.js:1529, 1768-1778`); the plugin can also inject the counter into a nav menu via `wp_get_nav_menu_items`
  (`public/wishlistcounter.class.php:86-134`, filters `tinvwl_wishlist_products_counter_text`,
  `tinvwl_wishlist_products_counter_menu_html`). INFERRED: for the new header, output the shortcode (or just an anchor with
  `span.wishlist_products_counter_number`) next to the cart icon; the wishlist URL helper is `tinv_url_wishlist_default()`
  (the theme currently hard-codes `home_url('/wishlist/')`, `header.php:7`).

---

## (k) WooCommerce 11.x features relevant to the project, and deprecations touching the theme

OBSERVED feature definitions (`src/Internal/Features/FeaturesController.php:269-660`) and site option values:
- `email_improvements` ("Enable modern email design for transactional emails", 491-510): site option
  `woocommerce_feature_email_improvements_enabled = yes`; `WC_Email::$email_improvements_enabled` (`includes/emails/class-wc-email.php:282,323`)
  switches the templates in `templates/emails/` (40 files) to the modern layout and enables CC/BCC (348). Related flags:
  `deferred_transactional_emails` (469-477, off by default), `block_email_editor` (532-550, alpha, off), `customer_review_request`
  (479-489, beta, off — owner of the `order/customer-review-order*.php` templates).
- Stock notifications ("back in stock"): not a FeaturesController flag; controlled by options
  `woocommerce_customer_stock_notifications_allow_signups` (site value **`yes`**), `…_require_double_opt_in`,
  `…_require_account` (`src/Internal/StockNotifications/Config.php:143-161`). Frontend form hooks listed in (b); form template
  `single-product/back-in-stock-form.php`, account endpoint `stock-notifications` (`myaccount/stock-notifications.php`),
  script `wc-back-in-stock-form`. INFERRED: since all demo products are in stock the form never renders, but the account menu
  item does appear once a user has signups; the new theme should style `.wc-back-in-stock-form` anyway for resellability.
- `fulfillments` (604-614): `enabled_by_default => false`, `disable_ui => true`; option `woocommerce_feature_fulfillments_enabled`
  does not exist in the DB (OBSERVED `wp option get` error) → disabled. Templates `order/order-details-fulfillments.php` /
  `-fulfillment-item.php` are inert.
- Product block editor: no `product_block_editor` entry exists in the 11.2.1 feature definitions (grep returned nothing) and
  option `woocommerce_feature_product_block_editor_enabled` is absent → nothing to disable; admin-only anyway.
- `order_attribution` (384-394): enabled by default and `yes` on this site; see (i) for the frontend footprint and
  `order/attribution-details.php` (11.2.0) for the admin/customer display. Checkout stamping hooks listed in (b).
- Other flags worth knowing: `cart_checkout_blocks` (339-345, `disable_ui`; option absent — the classic shortcode pages
  are unaffected), `rate_limit_checkout` (346-357), `order_withdrawal` (373-381, off; template `myaccount/form-order-withdrawal.php`),
  `hpos_datastore_caching` (421-432), `point_of_sale` (576-588), `mcp_integration` (615-621), `rest_api_caching` (649-659),
  variation gallery (553-558, on by default — `single-product/product-image.php` 11.1.0 handles per-variation galleries),
  color swatches (`woocommerce_feature_wc_visual_attribute_enabled`, 564-573, experimental off).
- Address autocomplete: option `woocommerce_address_autocomplete_enabled` = `no` (scripts `wc-address-autocomplete*` not loaded).
- 10.x/11.x deprecations found in source (grep `wc_deprecated_function/hook`): `wc_enqueue_js()` deprecated 10.4.0 in favour of
  `wp_add_inline_script` (`includes/wc-core-functions.php:876`); hooks `woocommerce_after_single_product_ordering` and
  `woocommerce_after_product_ordering` deprecated 11.2 (admin reordering, `class-wc-ajax.php:2741-2744`);
  `WC_Post_Data` helper deprecated 11.2.0 (`class-wc-post-data.php:697`); `WC_Brands::recount_*` 11.2.0; `prettyPhoto` scripts
  marked deprecated. **None of these is used by the theme** (OBSERVED: `themes/nabta-demo/*.php` contain no `wc_enqueue_js`,
  no prettyPhoto, no legacy script handles — `functions.php:13` depends on `wc-add-to-cart-variation`, `storefront.php:7` on
  `wc-add-to-cart`, `functions.php:18` enqueues `wc-cart-fragments` globally).
- Theme-side observations relevant to the redesign (OBSERVED in `themes/nabta-demo`): `add_theme_support('woocommerce')`
  without `product_grid`/image-size args (`functions.php:3`); gallery zoom + slider (`:3`) and lightbox (`:15`) enabled;
  `woocommerce_add_to_cart_fragments` adds `span.nabta-cart-count` (`:20`) and `header.php:7` prints that span server-side;
  `woocommerce_coupons_enabled` → false (`:43`); a no-op `woocommerce_checkout_fields` filter (`:33`); frontend locale forced to
  `ar` (`:31`) and `language_attributes` forced to `lang="ar" dir="rtl"` (`:32`); allowed countries limited to EG with a custom
  27-governorate `woocommerce_states` list (`:41-42`); `woocommerce_currency_symbol` → `ج.م` (`:40`); the `nabta_categories` /
  `nabta_products` shortcodes are defined twice (`functions.php:34-35` and `front-page.php:2-8`, the latter wins on the front
  page); `woocommerce.php` is a one-line `woocommerce_content()` wrapper. INFERRED: because every WC page currently flows
  through `woocommerce.php` → `woocommerce_content()`, the redesign can keep that single wrapper and do all structural work
  via the hooks catalogued in (b) plus a short list of overrides.

---

## Scratch artefacts
- `C:\Users\<user>\AppData\Local\Temp\claude\D--local-sites\1f3113b0-2339-4784-aa01-f14542600842\scratchpad\po_wc_platform_check.py`
  (PO parser used for section (h); run with `python -I -X utf8 … woocommerce-ar.po`).
