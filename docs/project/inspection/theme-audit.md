# Theme audit — `nabta-demo` (نَبْضة Arabic RTL WooCommerce demo)

Date: 2026-11-03. Inspector: theme auditor (one of several takeover inspectors).
Theme root: `D:\local-sites\store-demo-1\app\public\wp-content\themes\nabta-demo` (active theme, OBSERVED via `get_option('stylesheet')`).

Legend: **OBSERVED** = read in source or in rendered HTML fetched with `curl --noproxy '*'` from `http://store-demo.local` (no browser was used; no data was changed). **INFERRED** = derived from code reading / WordPress+WooCommerce core behaviour, not executed.

Method: every PHP/CSS/JS file in the theme was read completely (fonts/images skipped). Rendered HTML for `/`, `/shop/`, `/product-category/mobiles/`, all 9 product pages, `/cart/` (empty), `/wishlist/` (empty), `/?s=nabta&post_type=product`, a 404 URL was fetched; `/checkout/` returned a 302 (empty cart) so checkout/account/wishlist-with-items markup is NOT observed. WooCommerce 11.2.1 source and `wp-content/languages/plugins/woocommerce-ar.po` (11,331 entries) were grepped to validate translation claims. Read-only WP-CLI dump (`wp eval-file`) provided options/pages/terms/media facts.

File sizes (OBSERVED): `functions.php` 46 lines, `storefront.php` 14, `front-page.php` 11, `header.php` 8, `footer.php` 1, `index.php` 1, `woocommerce.php` 1, `storefront.js` 9, `product.js` 13; CSS: `style.css` 5,381 B (76 rules), `retail.css` 11,161 B (130), `home.css` 4,567 B (68), `product.css` 8,149 B (82), `cards.css` 4,839 B (23), `upgrade.css` 24,605 B (247) → 626 rules, ~58.7 KB unminified. Fonts: `fonts/Tajawal-Regular.ttf` 60,364 B, `fonts/Tajawal-Bold.ttf` 59,988 B, `fonts/NotoNaskhArabicUI-Regular.ttf` 146,548 B, OFL licences. Images: `accessory.png`, `headphones.png`, `laptop.png`, `phone.png` (~6–7 KB each), `promo-demo.webp` 64,908 B.

---

## 0. Headline findings (ranked)

1. **The frontend locale is faked, not set.** `functions.php:31` filters `locale` → `'ar'` and `:32` overrides `language_attributes`. `WPLANG` is empty (OBSERVED). Because WordPress runs `load_default_textdomain()` (`wp-settings.php:712`) and instantiates `WP_Locale` (`:728`) *before* including the theme's `functions.php` (`:746`), (a) core `default`-domain strings stay English on the frontend — OBSERVED: `<title>Page not found – نَبْضة</title>`, review form "Cancel reply", "Your email address will not be published.", "Required fields are marked", breadcrumb `aria-label="Breadcrumb"` — even though `wp-content/languages/ar.mo` (590,678 B) is installed; and (b) `is_rtl()` is false, so WooCommerce and TI-Wishlist load their **LTR** stylesheets (OBSERVED: `woocommerce.css`, `woocommerce-layout.css`, `public.min.css`; the `-rtl` variants exist on disk and are never used). The theme then hand-mirrors floats in `product.css`. Fix in the rewrite: set the site language to `ar` (`WPLANG=ar`) in the idempotent setup and delete both filters.
2. **Commerce rules live in the theme.** Coupons disabled (`functions.php:43`), allowed countries forced to Egypt (`:41`) while the WC option is still `all`, currency symbol (`:40`), Egyptian governorates (`:42`), checkout privacy text (`:28`), availability wording (`:26`), demo wording inside "Place order"/"Thank you" (`:38`). Switching themes silently changes checkout behaviour. All of this belongs in a `nabta-core` plugin.
3. **Three generations of CSS stacked without removal.** Six stylesheets, 89 selectors declared in 2+ files, 74 `!important`s, four token vocabularies (`--blue/--orange`, `--retail-*`, `--home-*`, `--store-*`), six breakpoints (600/700/767/850/900/1050). Only `upgrade.css` + `cards.css` express the current green/lime design; the blue/yellow layers underneath are mostly overridden. ~30 rules are provably dead (`.hero*`, `.eyebrow`, `.demo-label`, `.cat b`, `.nabta-menu`, the `Nabta Arabic` `@font-face`), see §3.
4. **Translation layer is 150+ gettext map entries across 8 filters, domain-agnostic, partly dead, partly redundant.** 49 mapped msgids already have an identical official Arabic translation; ~60 override the official wording; at least 7 target msgids that do not exist in WC 11.2.1 (`Showing all %d results` — WC uses `%1$d`; `Review (%d)` — WC uses `Reviews (%d)`; gettext `Category:`/`Categories:` — WC uses `_n()`). Only the TI-Wishlist map (`:16`) is strictly necessary (no `ti-woocommerce-wishlist-ar.mo` installed; plugin ships only a `.pot`). See §2.3.
5. **Demo content keyed to product IDs and category slugs** in 6 places (`functions.php:5,7,8,23,34`, `front-page.php:3`, `storefront.php:11,12`, page 26 shortcode attributes). Not rebrandable; must become product meta / term meta / settings.
6. **Shortcodes are registered by the theme** (`nabta_categories`, `nabta_products`, `nabta_image`, `nabta_feature_visual`), twice for two of them (`functions.php:34,35` vs `front-page.php:2,8` with different output). Page 26 breaks into raw shortcode text on theme switch.
7. **`woocommerce.php` wrapper bypasses `archive-product.php`/`single-product.php`**, so `woocommerce_before_main_content`, `woocommerce_after_main_content`, `woocommerce_sidebar` never fire (INFERRED from `woocommerce_content()` source, consistent with OBSERVED single `<main>`). Missing: `404.php`, `search.php`, `page.php`, `single.php`, `archive.php`, `comments.php`, `sidebar.php`, `searchform.php`, any `woocommerce/` overrides, `theme.json`, `screenshot.png`, `languages/`.
8. **Zero gettext calls in the theme** (OBSERVED: 0 matches for `__(`/`_e(`/`esc_html__`); all UI copy is literal Arabic in templates). Rebranding requires editing PHP.
9. **Performance:** 10–13 render-blocking stylesheets per page (theme 5–6 of them), Dashicons (59 KB CSS + 26 KB woff2) for 7 icons, TTF fonts declared late with no preload, an unused 146 KB Noto font, loop images requested at 768 px for a 218 px box, `wc-cart-fragments` XHR on every page, 11–20 scripts (jQuery+migrate, sourcebuster/order-attribution, TI 43 KB).
10. **Accessibility is actually a strength to preserve**: skip link, 44 px targets, `focus-visible` rings, `<details>` mobile nav with Escape, live-region cart toast, keyboard-enabled gallery thumbs, `aria-pressed` swatches, reduced-motion handling. Gaps: 404 without `<h1>`, English core strings, 9–11 px text, duplicated `<nav aria-label="التصنيفات">`, category images lack `width/height`.

---

## 1. Template inventory and how pages render

### 1.1 Files present

| File | Lines | Role (OBSERVED) |
|---|---|---|
| `functions.php` | 46 | `require_once storefront.php` (line 2); 44 one-line hook registrations (theme supports, enqueues, gettext maps, commerce filters, shortcodes). |
| `storefront.php` | 14 | "Shared storefront presentation": enqueues `upgrade.css`, `cards.css`, `storefront.js` at priority 60 (lines 4–8); `nabta_icon()` Dashicons helper (9); variable-product "من …" loop price (10); `[nabta_image]`/`[nabta_feature_visual]` shortcodes (11–12); TI wishlist button injected into loop cards (13); fixed cart-feedback toast printed in `wp_footer` (14). |
| `header.php` | 8 | Doctype → `wp_head()` → `<body>` → skip link → `.topbar` (two literal strings) → `<header.header>` with logo, product search form (`post_type=product` hidden field), account/wishlist/cart links with `span.nabta-cart-count`, `.desktop-nav` (`nabta_navigation()` + "اختيارات بأسعار أقل" → `/#offers`), `<details.mobile-nav>` (second copy of `nabta_navigation()`), then `<span id="nabta-main" tabindex="-1">` (skip-link target, outside `<main>`). |
| `footer.php` | 1 | `<footer.footer>`: brand "نَبْضة" + inline-styled dot (`style="color:#ffb647"`), two tagline `<p>`s, 3 links (shop/cart/account), `wp_footer()`. |
| `front-page.php` | 11 | Lines 2–10 register/override shortcodes and hooks *at template-load time*; line 11 renders page 26 `the_content()` inside `<main class="wrap home-main">`. |
| `index.php` | 1 | Generic loop: `<main class="wrap content">`, `<article><h1>title</h1>content</article>` else `<p>لا توجد نتائج.</p>`. |
| `woocommerce.php` | 1 | `get_header(); <main class="wrap content"> woocommerce_content(); get_footer();`. |
| `style.css` … `upgrade.css` | — | Six layered stylesheets, see §3. |
| `storefront.js`, `product.js` | 9 / 13 | See §4. |

`style.css` header (lines 1–6): `Theme Name: Nabta Demo`, `Description`, `Version: 1.0`, `Text Domain: nabta-demo` — no Author, Theme URI, License, `Requires at least`, `Requires PHP`, `WC requires at least`, no `screenshot.png`, no `readme.txt`.

### 1.2 How each page type renders (OBSERVED unless marked)

| URL / context | Template used | Notes |
|---|---|---|
| `/` (page 26 `home-demo`, `show_on_front=page`) | `front-page.php` | Body classes `home page page-id-26`; content is one `wp:html` block with sections `.retail-intro`, `.section-categories`, `.section-offers#offers`, `.section-featured`, `.section-new`, `.notice`. Shortcodes rendered: 4 category cards (product 300×300 crops), offers = 4 sale products, featured = 3 (incl. variable #23 with `.from-price`), new = 2. Each `[nabta_products]` is wrapped in `<div class="woocommerce">` by the `do_shortcode_tag` filter. |
| `/shop/` (page 5), `/product-category/*`, product search | `woocommerce.php` → `woocommerce_content()` | WC prints `<h1 class="page-title">`, `woocommerce_archive_description`, notices, result count (`عرض جميع النتائج (9)` — the theme's ngettext map, not the official `عرض ⁦9⁩ من كل النتائج`), ordering select, `<ul class="products columns-4">`. Theme adds `.catalog-nav` chips (`functions.php:23`) and `.retail-stock` under price (`:24`). No breadcrumb on archives. |
| `/product/<slug>/` | `woocommerce.php` → `content-single-product.php` | Breadcrumb injected at `woocommerce_before_single_product` 5 (`functions.php:14`); summary order: title(5) → `.nabta-photo-note`(6) → price(10) → excerpt(20) → cart form(30) → `.nabta-product-tools`(35) → meta(40). Gallery has `data-columns="4"`, zoom/lightbox/slider enabled. Tabs: الوصف / معلومات إضافية / `المراجعات (0)` (from `woocommerce_product_tabs` filter). Related: 2 items (`<h2>منتجات ذات صلة</h2>`). |
| `/cart/`, `/checkout/`, `/my-account/`, `/wishlist/` (pages 6/7/8/44), privacy page | `index.php` | `<article><h1>السلة</h1>[shortcode output]</article>`. Checkout redirected (302) with empty cart — not observed. |
| 404 | `index.php` (no `404.php`) | OBSERVED `<main class="wrap content"><p>لا توجد نتائج.</p></main>`; no `<h1>`; `<title>Page not found – نَبْضة</title>` (English, core string). |
| Non-product search (`/?s=`) | `index.php` (no `search.php`) | INFERRED: lists posts/pages with `<article>`; the header form always adds `post_type=product`, so this path is only reachable manually. |
| Blog post / generic page | `index.php` | No `single.php`/`page.php`; comments never rendered (no `comments_template()` call). |

INFERRED consequence of using `woocommerce_content()` (WC `wc-template-functions.php:1035`): WC's `archive-product.php`/`single-product.php` are not loaded, so `woocommerce_before_main_content` (10: wrapper start, 20: breadcrumb), `woocommerce_after_main_content`, `woocommerce_sidebar`, and `woocommerce_before/after_single_product` *template-level* wrappers from those files do not run. That is why the theme has to add its own breadcrumb and why no sidebar is possible. Third-party plugins hooking those actions will not work with this theme.

### 1.3 What is missing

- `404.php`, `search.php`, `page.php`, `single.php`, `archive.php`, `comments.php` (WP falls back to `wp-includes/theme-compat/comments.php` only when `comments_template()` is called — it never is), `sidebar.php` (no sidebars registered: OBSERVED `wp_registered_sidebars = []`), `searchform.php` (WC's `get_product_search_form()` would render its own form).
- `woocommerce/` template overrides: none (OBSERVED `glob(.../woocommerce/*) = []`). All WC markup is stock; the design is achieved purely with hooks + CSS.
- `theme.json` (so WP still prints `global-styles-inline-css`, `classic-theme-styles-inline-css`, `wp-block-library-inline-css` — OBSERVED on every page), `screenshot.png`, `languages/`, `readme.txt`, `editor-style.css`, block patterns.
- `wp_nav_menu` walker/menu assignment: location `nabta-primary` registered (`functions.php:4`) but `nav_menu_locations = []` (OBSERVED); the hard-coded fallback in `nabta_navigation()` is what renders.
- Favicon/site icon, `<meta name="theme-color">`, Open Graph — none.

---

## 2. Every hook, filter and shortcode (classified)

Classes: **P** = PRESENTATION (belongs in theme), **C** = COMMERCE/BUSINESS (belongs in `nabta-core` site-functionality plugin), **T** = TRANSLATION (gettext/ngettext/wording), **D** = DEMO-CONTENT (plugin, driven by meta/settings), **S** = SETUP/LOCALIZATION (plugin or WP-CLI setup), **X** = dead / no-op / drop.

### 2.1 `functions.php`

| Line | Hook (priority) | What it does | Class | Verdict for rewrite |
|---|---|---|---|---|
| 3 | `after_setup_theme` | `title-tag`, `post-thumbnails`, `woocommerce`, `wc-product-gallery-zoom`, `wc-product-gallery-slider` | P | Keep (theme `inc/setup.php`); add `html5`, `responsive-embeds`, `customize-selective-refresh-widgets` as needed. |
| 4 | `after_setup_theme` | `register_nav_menus(['nabta-primary'=>'القائمة الرئيسية للمتجر'])` | P | Keep; translate label; add footer location. |
| 5 | function `nabta_navigation()` | `<nav class="nav" aria-label="التصنيفات">`; menu if assigned else hard-coded links: home, `wc_get_page_permalink('shop')`, then slugs `mobiles/laptops/headphones/accessories` with labels الموبايلات/اللابتوبات/السماعات/الإكسسوارات | P (+D data) | Keep as template tag; fallback list must come from `product_cat` terms (ordered, `hide_empty`) or plugin setting, not literals. |
| 6 | `woocommerce_product_tabs` (99) | Reviews tab title → `sprintf('المراجعات (%d)', get_comments_number())` | T/P | Drop (official: `مراجعات (%d)`); if wording matters, use the plugin's curated override map. Uses `get_comments_number()` instead of `$product->get_review_count()`. |
| 7 | `woocommerce_before_shop_loop_item_title` (20) | For product IDs 15–23 prints `<span class="nabta-illustrative">صورة توضيحية</span>` (ID 23: `صورة توضيحية لا تعرض الألوان`) | D | Move to plugin; key on product meta `_nabta_illustrative` (`1`/`no-colors`), not IDs. |
| 8 | `woocommerce_single_product_summary` (6) | For IDs 15–23 prints `<p class="nabta-photo-note">` (`الصورة توضيحية، والمنتج والسعر للعرض التجريبي.` / for 23 `الصورة توضيحية ولا تعرض اللون المختار، والمنتج والسعر تجريبيان.`) | D | Same. |
| 9 | `wp_enqueue_scripts` (10) | `nabta-style` = `style.css` v1.0 | P | Replace by single built CSS. |
| 10 | `wp_enqueue_scripts` (10) | `home.css` on `is_front_page()` (dep `nabta-style`) | P | Fold into one system. NOTE: loads *before* `retail.css` (prio 30) so `retail.css` overrides `home.css` despite the file naming. |
| 11 | `wp_enqueue_scripts` (30) | `dashicons` + `retail.css` v2.3 | P | Drop Dashicons (SVG sprite). |
| 12 | `wp_enqueue_scripts` (40) | `product.css` on `is_product()` | P | Keep conditional loading idea. |
| 13 | `wp_enqueue_scripts` (40) | `product.js` deps `jquery`, `wc-add-to-cart-variation` on `is_product()` | P | Keep; INFERRED: dependency forces the variation script onto simple products too. |
| 14 | `woocommerce_before_single_product` (5) | `woocommerce_breadcrumb()` | P | Keep (or restore WC's default at `woocommerce_before_main_content` once the wrapper is fixed). |
| 15 | `after_setup_theme` | `wc-product-gallery-lightbox` | P | Merge with line 3. |
| 16 | `gettext` (30, 3 args) | Domain `ti-woocommerce-wishlist` only, frontend only: 16-entry map (`Product Name`→`المنتج`, `Unit Price`→`السعر`, `Date Added`, `Stock Status`, `Add to Cart`→`أضف إلى السلة`, `Actions`, `Remove`→`حذف`, `Apply Action`→`تطبيق`, `Add Selected to Cart`, `Add All to Cart`, `Share on`, `Your Wishlist is currently empty.`→`قائمة المفضلة فارغة حالياً.`, `Return To Shop`, `Close`, `View Wishlist`, `Wishlist`→`المفضلة`) | T | **Necessary** (no TI Arabic translation installed — OBSERVED only `ti-woocommerce-wishlist.pot` in the plugin, nothing in `languages/plugins/`). Ship as a real `ti-woocommerce-wishlist-ar.po/.mo` from the plugin instead of a runtime filter. OBSERVED working on `/wishlist/`. |
| 17 | `woocommerce_single_product_summary` (35) | `.nabta-product-tools`: `<button class="nabta-share">مشاركة / نسخ الرابط</button>`, link `عرض المفضلة` → `home_url('/wishlist/')`, `span.nabta-share-status[role=status]` | P | Keep; wishlist URL must come from TI (`tinv_url_wishlist_default()` / option `tinvwl-page.wishlist` = 44). |
| 18 | `wp_enqueue_scripts` | `wc-cart-fragments` on every page | P (perf) | Keep only if the header count must update without reload (WC 11 registers but never enqueues it itself — OBSERVED in `class-wc-frontend-scripts.php`). Consider updating the count from `added_to_cart` event data instead and dropping fragments. |
| 19 | `single_product_archive_thumbnail_size` | `medium_large` (768 px) for loop images | P | Change to `woocommerce_thumbnail` (300×300 crop) or a custom 440 px size; OBSERVED cards request 768 w with `sizes="(max-width: 768px) 100vw, 768px"` for a 218 px-high box. |
| 20 | `woocommerce_add_to_cart_fragments` | `span.nabta-cart-count` → count | P | Keep (markup contract with header). |
| 21 | `woocommerce_page_title` | On search: `نتائج البحث عن: <query>` | T/P | Keep in theme via `__()`. |
| 22 | `document_title_parts` | Same for `<title>` | T/P | Keep. |
| 23 | `woocommerce_before_shop_loop` (15) | `.catalog-nav` chips on shop/taxonomy/search with the same hard-coded 4 slugs | P (+D data) | Keep, source terms dynamically; mark current term `aria-current="page"`. |
| 24 | `woocommerce_after_shop_loop_item_title` (11) | Not on front page: `.retail-stock` = `متوفر في المخزون التجريبي` / `غير متوفر` | P (+demo wording) | Keep as `wc_get_stock_html`-like element; wording from plugin "demo mode". |
| 25 | `gettext` (30, 2 args) | All domains, frontend: 14-entry checkout/product map (`House number and street name`, `Apartment, suite, unit, etc. (optional)`, `Notes about your order, e.g. special notes for delivery.`→`ملاحظات خاصة بالطلب التجريبي`, `optional`, `Order received`, `Category:`, `Categories:`, `SKU:`, `N/A`, `Showing all %d results`, `%s in stock`→`%s متوفر في المخزون التجريبي`, privacy sentence, `privacy policy`) | T | See §2.3; 4 of these are dead, 5 identical to official. |
| 26 | `woocommerce_get_availability_text` (10) | In-stock + managed: `متوفر في المخزون التجريبي: %s` | C/D | Plugin, behind a `demo_mode` setting; OBSERVED `<p class="stock in-stock">متوفر في المخزون التجريبي: 10</p>`. |
| 27 | `ngettext` (30, 4 args) | `Showing all %1$d result`→`عرض جميع النتائج (%1$d)` (LIVE, OBSERVED), `Category:`→`التصنيف:` (live but returns singular for plural too — WC `meta.php` uses `_n('Category:','Categories:')`), `Review (%d)` (DEAD — WC uses `__('Reviews (%d)')`) | T | Replace with curated map; fix plural. |
| 28 | `woocommerce_get_privacy_policy_text` (10) | If type `checkout` and option text equals WC's English default (it does — OBSERVED option value) → `تُستخدم بياناتك لمعالجة طلبك ودعم تجربتك على هذا الموقع وللأغراض الأخرى الموضحة في [privacy_policy].` | C/T | Plugin: set the option itself during setup (`woocommerce_checkout_privacy_policy_text`) instead of filtering. |
| 29 | `gettext` (40, 2 args) | `%s is a required field.`→`حقل %s مطلوب.` (official: `%s حقل مطلوب.`) | T | Curated map or accept official. |
| 30 | `gettext_with_context` (10) | context `checkout-validation`: `Billing %s`→`%s` (drops "فوترة " prefix in validation messages) | T/UX | Keep in plugin's curated map (good UX choice). |
| 31 | `locale` | `is_admin() ? $locale : 'ar'` | S | **Drop.** Set `WPLANG=ar` via setup (`wp language core install ar; wp site switch-language ar`). See §0 item 1 for why the filter is insufficient. |
| 32 | `language_attributes` | returns literally `lang="ar" dir="rtl"` | S | Drop (automatic once site language is `ar`). |
| 33 | `woocommerce_checkout_fields` | returns `$fields` unchanged | X | Delete. |
| 34 | `add_shortcode('nabta_categories')` | Glyph version (`▣ ▤ ◉ ⌁` in `<b>`) with same 4 slugs | D/P | Dead on the homepage (overridden by `front-page.php:2` at template load); delete; plugin provides the single implementation. |
| 35 | `add_shortcode('nabta_products')` | `type=featured|sale`, `limit`, no de-duplication | D/C | Dead on homepage (overridden by `front-page.php:8`); delete. |
| 36 | `woocommerce_product_single_add_to_cart_text` | `أضف إلى السلة` (official `إضافة إلى السلة`) | T | Curated map or translation file. |
| 37 | `woocommerce_product_add_to_cart_text` | variable → `اختر الخيارات`, else `أضف إلى السلة` | T | Same. Note OBSERVED inconsistency: button text `أضف إلى السلة` but WC's own `aria-label="إضافة إلى عربة التسوق: …"` (official translation uses عربة التسوق). |
| 38 | `gettext` (10, 3 args) | All domains, frontend: 96-entry map (shop/sorting/cart/checkout/account/thank-you strings incl. `Sale!`→`عرض`, `Place order`→`تأكيد الطلب التجريبي`, `Thank you. Your order has been received.`→`شكراً لك. تم استلام طلبك التجريبي.`) | T | See §2.3. Domain-agnostic: also rewrites WP-core/plugin strings `Edit`, `Password`, `Home`, `Dashboard`, `Log out`, `Description`, `Clear`, `Required`… |
| 39 | `ngettext` (10, 5 args) | `Showing the single result`→`عرض منتج واحد` | T | Official has `عرض النتيجة الوحيدة`; keep only if wording preferred. |
| 40 | `woocommerce_currency_symbol` | `EGP`→`ج.م` (WC core symbol is the literal `EGP`) | C/S | Plugin (localization). Keep verbatim. |
| 41 | `woocommerce_countries_allowed_countries` | `['EG'=>'مصر']` only; WC option is `all` (OBSERVED) | C | Plugin; better: setup writes `woocommerce_allowed_countries=specific`, `woocommerce_specific_allowed_countries=['EG']`, `woocommerce_ship_to_countries=specific` so admins see the truth. |
| 42 | `woocommerce_states` | 27 Egyptian governorates, codes `EGALX…EGWAD` | C/S | **Keep verbatim** (brief). OBSERVED: the 27 codes and all 27 Arabic names are byte-identical to WC core `i18n/states.php` + official `woocommerce-ar.po`; the filter is therefore redundant today but harmless, and it also forces Arabic names in the (English) admin. Move to plugin `includes/localization-eg.php`. |
| 43 | `woocommerce_coupons_enabled` → `__return_false` | Hides coupon forms/logic although `woocommerce_enable_coupons=yes` | C | **Conflicts with the brief / admin truth.** Drop from theme; plugin setting `nabta_core[coupons]` or just the WC option. |
| 44 | `add_filter('woocommerce_checkout_privacy_policy_text', …)` | returns `تُستخدم بيانات الطلب في هذه التجربة المحلية لعرض خطوات إتمام الطلب فقط.` | X | **No-op**: OBSERVED there is no `apply_filters('woocommerce_checkout_privacy_policy_text')` in WC 11.2.1 — that string is an *option id* (`class-wc-settings-accounts.php:201`). Line 28 is what actually runs. Delete. |
| 45 | `gettext` (20, 2 args) | All domains: 14-entry cart/checkout map (`Remove item`, `Thumbnail image`, `Select a country / region…`→`اختر الدولة`, `Select an option…`→`اختر المحافظة` (risky: generic WC string), `Update country / region`, `Apartment, suite, unit, etc.`, `(optional)`, `Update totals`, no-JS notice, `%s has been added to your cart.`, `Showing all %d results` (dead), `Original price was: %s.`, `Current price is: %s.`, `%s quantity`) | T | See §2.3. |
| 46 | `ngettext` (20, 4 args) | `Showing all %d result(s)`→`عرض كل المنتجات (%d)` | X | Dead: WC 11.2.1 `loop/result-count.php:32` uses `%1$d`; line 27 handles the real msgid. |

### 2.2 `storefront.php` and `front-page.php`

| File:line | Hook | What | Class | Verdict |
|---|---|---|---|---|
| `storefront.php:4-8` | `wp_enqueue_scripts` (60) | `upgrade.css` (dep `nabta-retail`), `cards.css` (dep `nabta-upgrade`), `storefront.js` (deps `jquery`, `wc-add-to-cart`), `filemtime` versions | P | Replace by one built bundle with `filemtime`. |
| `storefront.php:9` | `nabta_icon($name)` | `<span class="dashicons dashicons-…" aria-hidden="true">` | P | Replace with inline SVG sprite helper. |
| `storefront.php:10` | `woocommerce_get_price_html` (40) | Variable products inside `woocommerce_after_shop_loop_item_title` → `<span class="from-price">من <min price></span>` | P/C | Keep (price presentation); OBSERVED on #23 card. |
| `storefront.php:11` | `[nabta_image id=19]` | `wp_get_attachment_image(product image,'large', loading=eager, class promo-product-image)` | D/P | Plugin shortcode; default id must not be hard-coded. |
| `storefront.php:12` | `[nabta_feature_visual id=19]` | `<a class="feature-visual">` with image (large, eager) + `.feature-caption` name + `<small>صورة وسعر توضيحيان</small>` + price html | D/P | Plugin shortcode; caption text from demo-mode setting. |
| `storefront.php:13` | `woocommerce_after_shop_loop_item` (15) | If TI active: `<div class="card-save">[ti_wishlists_addtowishlist loop=yes]</div>` | P | Keep (TI option `show_in_loop=false` OBSERVED, so the theme is the only source of the loop button). |
| `storefront.php:14` | `wp_footer` | `.nabta-cart-feedback[role=status][aria-live=polite]` toast with `عرض السلة` link + close button `aria-label="إغلاق إشعار السلة"` | P | Keep (template part). |
| `front-page.php:2-7` | `add_shortcode('nabta_categories')` (overrides) | 4 slugs → `<a class="cat"><img src=product-image-of-ID(16/17/19/22) 'woocommerce_thumbnail' alt="" loading=lazy><span>label</span></a>`; fallback to theme PNGs | D/P | Plugin; image from `product_cat` term meta `thumbnail_id` (OBSERVED: all 4 terms have no thumbnail — setup should set them). |
| `front-page.php:8` | `add_shortcode('nabta_products')` (overrides) | `type=featured|sale|new`, `limit`, static `$shown` de-dup across calls, `new` excludes featured; loops `wc_get_template_part('content','product')` | D/C/P | Plugin; keep de-dup logic verbatim. |
| `front-page.php:9` | `do_shortcode_tag` | Wraps `nabta_products` output in `<div class="woocommerce">` | X | Drop; emit the wrapper inside the shortcode. |
| `front-page.php:10` | `woocommerce_after_shop_loop_item_title` (11) | `.home-stock` = `متوفر`/`غير متوفر` | P | Merge with `.retail-stock` into one element. |

### 2.3 Translation maps vs the official WooCommerce Arabic translation

Method: every mapped msgid was looked up by exact msgid in `woocommerce-ar.po` (OBSERVED). Filter execution order matters: WP applies `.mo` first, then `gettext` filters by priority — so **every theme entry overrides the official string** whenever the msgid matches.

**A. Identical to the official translation (redundant; delete) — 49 entries:** `Date Added`, `Close`, `optional`, `Category:`, `SKU:`, `privacy policy`, `Shop`, `Home` (breadcrumb ctx), `Search results`, `Default sorting`, `Description`, `Additional information`, `Reviews`, `Related products`, `Quantity`, `Return to shop`, `Product`, `Price`, `Total`, `Update cart`, `Coupon code`, `First name`, `Town / City`, `Phone`, `Email address`, `Order notes`, `Your order`, `Payment`, `Login`, `Username or email address`, `Password`, `Remember me`, `Optional`, `View cart`, `Search results for &ldquo;%s&rdquo;`, `Order number:`, `Date:`, `Total:`, `Order details`, `Account details`, `Orders`, `Downloads`, `Addresses`, `Log out`, `Update totals`, `%s quantity`, `Actions` (official `إجراءات` vs theme `الإجراءات`, near-identical), `Wishlist`/`Remove` exist in WC domain but the TI map is domain-scoped (see C).

**B. Official exists with different wording (theme deliberately overrides) — ~60 entries.** Worth keeping as a *curated* override list only where the wording is a product decision: `Sale!`→`عرض` (official `تخفيض!`), `In stock`→`متوفر` (official `متوفر في المخزون`), `Out of stock`→`غير متوفر`, `Proceed to checkout`→`إتمام الطلب` (official `التقدم لإتمام الطلب`), `Billing details`→`بيانات الطلب` (official `تفاصيل الفاتورة`), `Country / Region`→`الدولة`, `State / County`→`المحافظة` (official `المنطقة` — the theme wording is better for Egypt), `Street address`→`العنوان`, `Postcode / ZIP`→`الرمز البريدي`, `Your cart is currently empty.`→`سلتك فارغة حالياً.`, `Cart totals`→`إجمالي السلة`, `Select options`→`اختر الخيارات`, `Choose an option`→`اختر أحد الخيارات`, `Read more`→`عرض التفاصيل`, `Dashboard`→`لوحة الحساب`, `Log in`→`دخول`, `Required`→`مطلوب`, sorting labels (5), `Search results for: %s`, `House number and street name`→`رقم المبنى واسم الشارع`, `Apartment, suite, unit, etc. (optional)`→`الشقة أو الطابق (اختياري)`, `Order received` (`تم` vs `تمّ`), `N/A`→`غير متاح`, `You may also like&hellip;` (drops ellipsis), `Clear`→`مسح`, `Subtotal`, `Apply coupon`, `Last name`→`اسم العائلة`, `Lost your password?`, `No products were found matching your selection.`→`لا توجد منتجات مطابقة.`, `Payment method:`, `Billing address`→`عنوان الفوترة`, `Edit`→`تعديل`, `Remove item`→`حذف المنتج`, `Thumbnail image`→`صورة المنتج`, `Select a country / region&hellip;`→`اختر الدولة`, `Select an option&hellip;`→`اختر المحافظة` (**bug risk**: this generic msgid is used for every select placeholder, not only the state), `Update country / region`, `Apartment, suite, unit, etc.`, `%s has been added to your cart.`, `Original price was: %s.`, `Current price is: %s.`, `%s is a required field.`, `Billing %s` (ctx), `Showing the single result`, `Showing all %1$d result`, `Available on backorder`, `Add to cart` (via WC filters 36/37; official `إضافة إلى السلة`). **Demo-wording overrides that must be behind a demo flag:** `Place order`→`تأكيد الطلب التجريبي` (official `تأكيد الطلب`; use `woocommerce_order_button_text`), `Thank you. Your order has been received.`→`شكراً لك. تم استلام طلبك التجريبي.`, `%s in stock`→`%s متوفر في المخزون التجريبي`, `Notes about your order…`→`ملاحظات خاصة بالطلب التجريبي`, privacy sentence.

**C. Not in the official translation (necessary if the string is shown):** the whole TI-Wishlist map at line 16 (domain `ti-woocommerce-wishlist` has no Arabic `.mo` at all — OBSERVED working on `/wishlist/`: `قائمة المفضلة فارغة حالياً.` / `العودة إلى المتجر`); `Categories:` (handled via `_n` — see D), `(optional)`, `Remove this item` (unverified whether WC 11 still uses this msgid), the long no-JS "Update Totals" sentence (msgid not found in the 11.2.1 PO — likely changed; treat as dead).

**D. Dead (msgid does not exist in WC 11.2.1 as used):** gettext `Showing all %d results` (lines 25 and 45 — note they even disagree: `عرض جميع النتائج (%d)` vs `عرض كل المنتجات (%d)`), ngettext `Showing all %d result` (46), ngettext `Review (%d)` (27; WC uses `__('Reviews (%d)')` at `wc-template-functions.php:2388`), gettext `Category:`/`Categories:` (25; WC calls `_n()` so only the `ngettext` filter sees it — and line 27 maps both plural forms to `التصنيف:`).

**Recommendation:** keep the official `woocommerce-ar` translation as the base; ship ≤ 30 intentional overrides in the plugin via the domain-specific `gettext_woocommerce` / `ngettext_woocommerce` / `gettext_with_context_woocommerce` filters (WP ≥ 5.5) loaded from a PHP array or a small `wc-overrides-ar.po`; generate `ti-woocommerce-wishlist-ar.mo` for TI; put demo wording behind `nabta_core_is_demo()`.

---

## 3. CSS layer analysis

### 3.1 Load order (OBSERVED in `<head>`)

- Home: `style.css` → `home.css` → `dashicons` → `retail.css` → `upgrade.css` → `cards.css` (+ WC `layout/smallscreen/general`, TI `webfont/public` before the theme).
- Archives/pages: `style` → `dashicons` → `retail` → `upgrade` → `cards`.
- Product: `style` → `dashicons` → `retail` → `product` → `upgrade` → `cards` (+ photoswipe ×2).

So the *effective* cascade is `style < home < retail < product < upgrade < cards`: `cards.css` is the final word for loop cards, `upgrade.css` for everything else; `product.css` loses conflicts to `upgrade.css` (e.g. `product.css:136` related grid 2 columns/`max-width:760px` vs `upgrade.css:135` 4 columns/`max-width:none`).

### 3.2 Design tokens (four vocabularies)

| File | `:root`/scope tokens | Palette |
|---|---|---|
| `style.css:7` | `--ink #122843, --muted #66758a, --blue #1253d6, --light #f3f6fb, --line #e4eaf2, --orange #ffb647` | blue/orange v1 |
| `retail.css:15` | `--retail-blue #153fbb, --retail-ink #142943, --retail-yellow #ffca42, --retail-bg #f4f6fa, --retail-border #dfe5ef` | blue/yellow v2 |
| `home.css:2` (on `body.home`) | `--home-blue #133fc4, --home-navy #112b50, --home-bg #f5f7fb, --home-ink #142747, --home-accent #ffcd44, --home-line #e2e9f2` | blue/yellow v2b |
| `upgrade.css:6` | `--store-font Tajawal…, --store-ink #182f28, --store-green #173f35, --store-green-hover #28584b, --store-muted #58675f, --store-bg #f6f7f3, --store-white #fff, --store-line #dce3dc, --store-lime #dced9d, --store-soft #eaf0e8, --store-red #9e3c24, --store-focus #ab6400, --ease-out`; **re-aliases** `--retail-blue/ink/bg/border` to the `--store-*` values | green/lime v3 (current) |

`product.css` and `cards.css` define no tokens and hard-code the green palette (`#123e32`, `#173f35`, `#cbd0cd`, `#dced9d`…): 28 and 12 distinct hex values. Across all files: 120 distinct hex literals, 187 uses. Typography: `Tahoma,Arial` (style) → `'Nabta Arabic'` Noto (retail:130) → `Tajawal` (upgrade:8). Only Tajawal is effectively used (INFERRED: `body` font-family last wins; the `Nabta Arabic` face is never matched, so `NotoNaskhArabicUI-Regular.ttf` is never downloaded).

### 3.3 Duplication / overrides (OBSERVED by selector comparison)

89 selector+media combinations are declared in two or more files: 26 shared by retail+upgrade, 25 by retail+style, 14 by home+upgrade, 10 by style+retail+upgrade (`:root`, `body`, form controls, `.logo span`, `.content h1`, `.footer p/a`…). Internal duplication inside `upgrade.css`: `.home .section-new` grid rules appear twice (lines 129–132 and 280–284; mobile 235–241 and 295–298); `.card-save a.tinvwl_add_to_wishlist_button` sized 40 px (123) then 44 px (285); `.home .section:has(...:nth-child(3):last-child)` exists in `retail.css:153-156` and `upgrade.css:128`. `retail.css` carries a `body.home` twin for most header selectors (`.topbar,body.home .topbar`…) to out-specify `home.css`; `cards.css` escalates to `html body …` + `!important`; `upgrade.css` to `body …`. `!important` count: style 14, retail 21, home 3, product 5, cards 5, upgrade 26 = **74**.

### 3.4 Selectors tied to WooCommerce / TI markup

- Loop: `.woocommerce ul.products li.product`, `.woocommerce-LoopProduct-link`, `.woocommerce-loop-product__title`, `.price`/`del`/`ins`/`bdi`/`.woocommerce-Price-currencySymbol`, `span.onsale`, `.button.add_to_cart_button`, `.added_to_cart`, `.button.loading/.added`, `ul.products.columns-4` (grid is forced by the theme, WC `columns-*` ignored).
- Single: `div.product div.images`, `.woocommerce-product-gallery__image img:not(.zoomImg)`, `.flex-control-thumbs li/img.flex-active`, `.product_title`, `p.price/span.price`, `.woocommerce-product-details__short-description`, `form.cart .variations th/td/select`, `.reset_variations`, `.single_variation_wrap .woocommerce-variation-price`, `.stock`, `div.quantity .qty`, `form.cart .button(.disabled)`, `.product_meta .sku_wrapper{display:none}` (product.css:142 hides SKU), `.woocommerce-tabs ul.tabs li(.active) a`, `.panel`, `.related.products`, `div.product>.onsale`.
- Cart/checkout/account (not rendered in this audit): `table.shop_table(_responsive)`, `form.checkout`, `#payment`, `div.payment_box(:before)`, `#place_order`, `.cart-collaterals .cart_totals`, `.woocommerce-MyAccount-navigation`, `form .form-row input.input-text/textarea`, `.woocommerce-ordering select`, `.woocommerce-message(:before)`, `.woocommerce-breadcrumb`, `.woocommerce-products-header__title`, `.catalog-nav`.
- TI-Wishlist: `.tinv-wishlist table/td/button`, `.tinvwl-table-manage-list`, `.product-thumbnail img`, `.product-remove button`, `.product-price ins`, `.social-buttons`, `.tinv-wraper`, `a.tinvwl_add_to_wishlist_button(:before)`, `.tinvwl_add_to_wishlist-text{display:none}`, `a.tinvwl-product-in-list`. The loop heart is made icon-only with `font-size:0!important` + `:before{font-size:22px}` (`upgrade.css:123-124`), relying on TI's icon font.

### 3.5 Breakpoints

`style.css` 700; `retail.css` 600/700/850 + `min-width:900`; `home.css` 700 (twice); `product.css` 767; `cards.css` 700; `upgrade.css` 700/1050 + `701–900` + `701–1050` + `min-width:701` + `min-width:1051`. **Six distinct widths; desktop nav hides at ≤700 (retail) and also 701–900 (upgrade:257), so the `<details>` nav is used up to 900 px while header links collapse to icons at ≤1050 (upgrade:157).** Container `.wrap`: `min(1200px, 100% - 32px)` (style) → `100% - 40px` (retail) → `min(1280px, 100% - 64px)` (upgrade:14) → `100% - 32px` ≤700 (upgrade:177) / `100% - 28px` ≤600 (retail:81).

### 3.6 RTL techniques

- Direction comes only from `language_attributes` override → `<html lang="ar" dir="rtl">` (OBSERVED). WC/TI RTL stylesheets are **not** loaded (see §0.1); the theme mirrors by hand: `product.css:30-32` `div.images{float:left}` / `div.summary{float:right}` (restating WC's LTR values so the gallery sits on the left), `div.quantity{float:right}`, `.variations th,td{text-align:right}`.
- Physical offsets used with RTL meaning: `.skip-link{right:20px}`, `.card-save{left:21px}` (wishlist heart on the visual left), `.nabta-cart-feedback{left:24px}`, `span.onsale{right:23px;left:auto}`, `.head-links{margin-right:auto}`, `.mobile-nav summary .dashicons:last-child{margin-right:auto}`, `.woocommerce-tabs ul.tabs li{margin:0 0 0 28px}`, `.feature-visual{margin:14px 0 14px 14px}`, `.intro-copy{padding:24px 18px 24px 12px}`. Count of physical direction properties: style 6, retail 6, product 5, cards 2, upgrade 23; logical properties only 8 uses (`padding-inline`, `margin-inline`, `padding-block`). A rewrite should use logical properties exclusively so the same CSS also works LTR for a resold English variant.
- Bidi isolation: `.price bdi{unicode-bidi:isolate;white-space:nowrap}` (upgrade:106), `.home … .price{direction:rtl;unicode-bidi:isolate}` (home:36), `.single-product .woocommerce-product-gallery{direction:ltr}` (product:4 — required by flexslider), `.nabta-share-link{direction:ltr}`. `font-variant-numeric:tabular-nums` on prices. Currency symbol scaled `.7em` (upgrade:107).

### 3.7 Dashicons usage

Enqueued globally (`functions.php:11`); 7 glyphs used: `search`, `admin-users`, `heart`, `cart`, `menu`, `arrow-down-alt2`, `no-alt` (OBSERVED in HTML). Cost: `dashicons.min.css` 59,004 B + `dashicons.woff2` 26,132 B. Styled by `.head-links .dashicons{font-size:22px;width:22px;height:22px}` (upgrade:38). Replace with an inline SVG sprite.

### 3.8 Dead / superseded rules (approximate)

Script result: 56 rules whose every selector references a class/id absent from all fetched HTML. Of those, ~25 target cart-with-items/checkout/account/wishlist-with-items markup (not rendered here; probably live). **Provably dead on the current site (~31 rules + 2 assets):**
- `.hero`, `.hero:after`, `.hero h1/p`, `.eyebrow` — `style.css:25-29,70-72`; `retail.css:63-66,85-87,138-139,141-142`; `home.css:17-22,52-55,73` (page 26 has no `.hero`; it uses `.retail-intro`). These also reference `promo-demo.webp` (retail:138,142) and `phone.png` (home:17) as backgrounds → both image files unused.
- `.cat b` (style:38) — only the dead `functions.php:34` shortcode outputs `<b>`.
- `.demo-label` (style:60), `.nav .nabta-menu` (retail:136), `.mobile-nav .nabta-menu` (upgrade:190), `.nav li`, `.nav li a` (retail:133-134) — no menu assigned.
- `@font-face 'Nabta Arabic'` + `body{font-family:'Nabta Arabic'…}` (retail:13,130) — overridden by `upgrade.css:8`.
- `.home .hero .btn` etc. Also every blue/yellow token-based header rule in `style.css`/`retail.css`/`home.css` is overridden by `upgrade.css` (`body .header`, `body .logo`, `body .search…`) — not dead by selector but dead by cascade (≈40 more rules).
- `retail.css:153-157` `:has()` home grid rules superseded by `upgrade.css:128-131`.
- `.woocommerce-message` (style:62-63) and `.woocommerce span.onsale` (style:46) are live only on notice/sale states but fully overridden by `upgrade.css:119`.

Net: a clean rewrite can target ~250 rules (one token set, one card system, one header) instead of 626.

---

## 4. JavaScript behaviours and dependencies

### `storefront.js` (all pages; deps `jquery`, `wc-add-to-cart`; footer)

| Line | Behaviour | Depends on |
|---|---|---|
| 3 | `adding_to_cart` → `button.attr('aria-busy','true')` | WC `add-to-cart.min.js` jQuery event on `document.body` (requires `woocommerce_enable_ajax_add_to_cart=yes` (OBSERVED yes) and `.ajax_add_to_cart` buttons; archive only — single product form posts normally). |
| 4 | `added_to_cart` → clears `aria-busy`, sets toast text `تمت إضافة المنتج إلى سلتك`, shows `.nabta-cart-feedback` for 6.5 s | Same event (args `fragments, hash, button`); header count is refreshed by WC's own fragment handling + `functions.php:20`. |
| 5–6 | Close button; `focusin` cancels auto-hide | Toast markup from `storefront.php:14`. |
| 7 | `Escape` closes `<details.mobile-nav>` and refocuses `<summary>` | `header.php:9`. |
| 8 | Adds `aria-label`/`title` `حفظ المنتج في المفضلة` to `.card-save a` | Redundant: TI already outputs `aria-label="حفظ في المفضلة"` (OBSERVED). |

Note: WC fires these as **jQuery** events, so any rewrite must keep `jQuery(document.body).on('added_to_cart', …)` (vanilla `addEventListener` will not receive them).

### `product.js` (single product; deps `jquery`, `wc-add-to-cart-variation`; footer)

| Line | Behaviour | Depends on |
|---|---|---|
| 3 | `galleryAccess()`: makes `.flex-control-thumbs img` focusable (`tabIndex=0`, `role=button`, `aria-label` `عرض الصورة الرئيسية`/`عرض تفصيل للصورة التوضيحية`, Enter/Space → click); under `prefers-reduced-motion` sets flexslider `animationSpeed=0` via `$(el).data('flexslider')` | WC `wc-product-gallery-slider` support (`functions.php:3`) → `single-product.min.js` + `jquery.flexslider.min.js` (OBSERVED loaded). Only products with ≥2 images get thumbs (OBSERVED: #19 and #23 have a gallery image). |
| 4 | Re-runs on `window.load` and on `found_variation`/`reset_data` of `.variations_form` (100 ms later) | `add-to-cart-variation.min.js` events (variation image swap re-renders thumbs). |
| 5 | Share button: `navigator.share({title,url})` → else `navigator.clipboard.writeText` **only if `window.isSecureContext`** → else hidden readonly `<input class="nabta-share-link" aria-label="رابط المنتج للنسخ">` + `document.execCommand('copy')`; status strings `تمت المشاركة`/`تم نسخ الرابط`/`انسخ الرابط المحدد`/`أُلغيت المشاركة`/`تعذرت المشاركة؛ انسخ رابط الصفحة` | INFERRED: on `http://store-demo.local` (not secure) the clipboard branch is skipped; `execCommand` is deprecated but still works. |
| 6–12 | Builds `.nabta-options[role=group][aria-label="اختيار اللون"]` button group from every `.variations select`; buttons carry `aria-pressed`, `--swatch` colour hard-coded by option **text** (`أزرق`→`#294f7e`, `أسود`→`#252525`); click → `$(select).val(v).trigger('change')`; `sync()` on `change`, `woocommerce_update_variation_values`, `reset_data` disables unavailable options; the native select is hidden by `product.css:122` `select:has(+ .nabta-options){display:none}` | WC variation form events. Select stays the submitted source of truth (good). Brittle: label and colours assume one attribute named "اللون" with those two values; must come from term meta (`pa_color` term → `color` meta) or a plugin-provided `data-swatch` attribute. |

Other runtime dependencies OBSERVED on product pages: `jquery.zoom`, `photoswipe` + `photoswipe-ui-default` (lightbox support), `wc-single-product`, `wc-add-to-cart-variation` (variable), `cart-fragments`, TI `public.min.js`, WC `sourcebuster` + `order-attribution`.

---

## 5. Hard-coded brand strings, IDs, slugs and promo content

**Brand / copy in templates (no `__()` anywhere):**
- `header.php:2` `تخطي إلى المحتوى`; `:3` topbar `نَبْضة — متجر إلكترونيات تجريبي` and `الأسعار بالجنيه المصري، للعرض فقط`; `:5` logo text `نَبْضة` + `<span>.</span>`, `aria-label="نَبْضة، الرئيسية"`; `:6` search placeholder `بتدور على إيه؟ موبايل، لابتوب، سماعة...` (Egyptian dialect), `aria-label` `البحث عن المنتجات`, button `بحث`; `:7` `حسابي`, `المفضلة`, `السلة`, `عرض السلة`; `:8` `اختيارات بأسعار أقل` → `home_url('/#offers')`; `:9` `تصفح الأقسام`.
- `footer.php:1` `نَبْضة` + inline `style="color:#ffb647"` (old orange, visually inconsistent with the lime/green theme), `تجربة تسوق إلكترونيات تجريبية للسوق المصري.`, `جميع المنتجات والأسعار والصور توضيحية.`, links `المتجر`/`السلة`/`حسابي`.
- `index.php:1` `لا توجد نتائج.`; `functions.php:4` `القائمة الرئيسية للمتجر`; `:5` nav `الرئيسية`/`كل المنتجات`; `:23` `تصفح التصنيفات`; `:24` `متوفر في المخزون التجريبي`/`غير متوفر`; `front-page.php:8` `لا توجد منتجات إضافية في هذا القسم حالياً.`; `functions.php:35` `لا توجد منتجات في هذا القسم حالياً.`; `storefront.php:12` `صورة وسعر توضيحيان`; `:14` `عرض السلة`, `إغلاق إشعار السلة`; JS strings listed in §4; `style.css:1-6` `Nabta Demo`.
- Site options (OBSERVED): `blogname=نَبْضة`, `blogdescription=''`.
- **No phone, e-mail, WhatsApp, address or social links exist anywhere in the theme** (OBSERVED). The footer has no contact/legal block.

**Category slugs + labels** (`mobiles`→`الموبايلات`, `laptops`→`اللابتوبات`, `headphones`→`السماعات`, `accessories`→`الإكسسوارات`) hard-coded in `functions.php:5`, `:23`, `:34`, `front-page.php:3`. OBSERVED terms: `mobiles`#16 (3), `laptops`#17 (2), `headphones`#18 (2), `accessories`#19 (2), `uncategorized`#15 (0); none has a thumbnail.

**Product IDs:** `functions.php:7,8` → `15..23` with `23` special-cased (variable, colour note); `front-page.php:3` → category images from products `16, 17, 19, 22`; `storefront.php:11,12` default `id=19`; page 26 → `[nabta_feature_visual id="19"]`, `[nabta_image id="17"]`. Swatch colours for variations 24 `أزرق` / 25 `أسود` in `product.js:8`.

**Page 26 (`home-demo`) content (OBSERVED, one `wp:html` block):** hero `<h1>تقنية على<br>إيقاع يومك.</h1>`, `<p>موبايلات، لابتوبات وسماعات.<br>اختيارات تبدأ من احتياجك.</p>`, CTA `اكتشف التشكيلة` → `/shop/`, secondary `شوف العروض التجريبية` → `#offers`; promo side `<h2>مساحة لأفكارك.</h2>`, `اكتشف تشكيلة اللابتوبات`, `تسوّق اللابتوبات` → `/product-category/laptops/`, `<small>صورة توضيحية</small>`; sections `ابدأ من هنا` / `أربع فئات، واختيار يناسبك` / `كل المنتجات`; `اختيارات بأسعار أقل` / `عروض من الكتالوج التجريبي، بالجنيه المصري` / `تسوّق حسب السعر` → `/shop/?orderby=price`; `تستحق نظرة أقرب` / `تعرّف على الخيارات وتفاصيل كل منتج` / `اكتشف المزيد`; `تفاصيل تكمّل يومك` / `أحدث الإضافات إلى التشكيلة` / `وصل حديثاً` → `/shop/?orderby=date`; notice `نَبْضة متجر تجريبي محلي. المنتجات والصور والأسعار للتوضيح فقط.` All links are root-relative literals (break on sub-directory installs or changed permalink bases). Shortcodes used: `nabta_feature_visual`, `nabta_image`, `nabta_categories`, `nabta_products` (×3).

**Wishlist URL** `home_url('/wishlist/')` literal in `header.php:7` and `functions.php:17` instead of TI's configured page (option `tinvwl-page.wishlist = 44`).

---

## 6. Commerce-affecting filters that conflict with the brief

| Filter (file:line) | Effect today | Conflict / recommendation |
|---|---|---|
| `woocommerce_coupons_enabled` → false (`functions.php:43`) | Coupon field hidden in cart/checkout; coupon logic off; admin still shows `Enable coupons = yes` (OBSERVED option `yes`) | Theme must not decide this. Remove; let the WC option (and an optional demo coupon created by setup) govern. |
| `woocommerce_countries_allowed_countries` (`:41`) | Only `EG` selectable (billing/shipping), admin option still `all` (OBSERVED) | Move to plugin **or** write the WC options during setup (`specific` + `['EG']`, also `woocommerce_ship_to_countries`). Hidden rule = confusing for resellers. |
| `woocommerce_states` EG (`:42`) | 27 governorates in Arabic | **Keep verbatim** (brief). Identical to core+official translation (verified 27/27). Lives in plugin `localization-eg.php`; also useful if a reseller runs the admin in English. |
| `woocommerce_currency_symbol` (`:40`) | `ج.م` instead of WC's literal `EGP`; position `left_space` (OBSERVED `ج.م 18,999.00`) | Keep verbatim in plugin. Decide digits (currently Western 0-9 via WC formatting) — keep. |
| `woocommerce_get_privacy_policy_text` (`:28`) + no-op `:44` | Checkout privacy text replaced only while the option equals WC's default; `[privacy_policy]` links to page 3 (draft "Privacy Policy", English title) | Setup should write Arabic text into `woocommerce_checkout_privacy_policy_text` and `woocommerce_registration_privacy_policy_text` and create/publish an Arabic privacy page; delete both filters. |
| `woocommerce_product_tabs` (`:6`) | Reviews tab `المراجعات (%d)` | Cosmetic; drop or curate. |
| `woocommerce_get_availability_text` (`:26`) | `متوفر في المخزون التجريبي: N` | Demo wording leaks into commerce output; plugin `demo_mode` toggle (default on for the demo, off when resold). |
| gettext `Place order` (`:38`) | Button `تأكيد الطلب التجريبي` | Use `woocommerce_order_button_text` with demo toggle; official is `تأكيد الطلب`. |
| gettext `Thank you…`, `%s in stock`, `Notes about your order…` (`:38`, `:25`) | Demo wording | Same toggle. |
| `woocommerce_product_(single_)add_to_cart_text` (`:36-37`) | `أضف إلى السلة` / `اختر الخيارات` | Fine, but wording policy belongs to the translation layer; ensure `aria-label` wording (official `عربة التسوق`) is aligned by overriding `Add to cart: &ldquo;%s&rdquo;` too. |
| `woocommerce_get_price_html` from-price (`storefront.php:10`) | `من ج.م 18,999.00` on variable cards | Keep (presentation). |
| `single_product_archive_thumbnail_size` (`:19`) | 768 px loop images | Perf; change size. |
| `woocommerce_checkout_fields` (`:33`) | none | Delete. |
| `locale` / `language_attributes` (`:31-32`) | See §0.1 | Delete after setting `WPLANG=ar`. Also enables WC/TI RTL CSS automatically, which will change cart/checkout column alignment (INFERRED) — re-check those pages after the switch. |

---

## 7. Accessibility and performance observations

### 7.1 Accessibility (OBSERVED unless marked)

Strengths to keep: skip link (`header.php:2`, styled `upgrade.css:15-16`); landmarks `<header>`, `<main>`, `<footer>`, `<nav aria-label>`, `role="search"`; icon-only controls have `aria-label` (search, account/wishlist/cart links, toast close); icons `aria-hidden="true"`; 44 px minimum targets applied to buttons, links, nav items, quantity, wishlist heart; `:focus-visible` 3 px outlines (`retail.css:17`, `home.css:4`, `upgrade.css:154` — three copies, `!important`); `.search:focus-within` ring compensates `.search input{outline:0}` (`style.css:20`); `<details>` nav with Escape handling; `prefers-reduced-motion` honoured in CSS (`retail.css:102`, `home.css:68`, `upgrade.css:253`) and JS; toast is `role="status" aria-live="polite"` and pauses on focus; gallery thumbs keyboard-operable; swatches expose `aria-pressed` and disabled state; `.nabta-share-status[role=status]`; `:focus-within` card border (`cards.css:10`); variation select kept in DOM for AT/submission.

Gaps:
- 404 page: no `<h1>`, English `<title>`; search page title `نتائج البحث عن: nabta` OK.
- Core strings in English inside the review form (`Cancel reply`, `Your email address will not be published.`, `Required fields are marked`) and `aria-label="Breadcrumb"` (§0.1).
- Skip-link target is an empty `<span id="nabta-main" tabindex="-1">` placed between header and `<main>` — works, but `id` should sit on `<main>`.
- Two identical `<nav aria-label="التصنيفات">` in the DOM (desktop + `<details>`); only CSS hides one — acceptable (display:none removes from AT) but duplicates DOM/weight.
- Cart link `aria-label="عرض السلة"` hides the count from the accessible name; the count span is not described (`عدد العناصر`).
- Tiny text: `.nabta-illustrative` 10–11 px (`cards.css:38`, `upgrade.css:110,229`), `.promo-side small` 9–10 px, `.feature-caption small` 10–11 px, topbar 12 px; `.feature-caption small` `#58675f` on lime `#dced9d` ≈ 4.0:1 (INFERRED calc; borderline for small text).
- `.single-product .product_meta .sku_wrapper{display:none}` hides SKU rather than not rendering it.
- Category tiles: `<img alt="" loading="lazy">` without `width/height` → layout shift (OBSERVED markup `front-page.php:5`).
- `woocommerce-result-count role="status"` + WC's `woocommerce-no-js` handling are stock.
- Heading order: home `h1` (hero) → section `h2`s; product `h1` title → `h2` related; shop `h1.page-title`. Fine.

### 7.2 Performance (OBSERVED)

- Render-blocking stylesheets (`media=all`): 10 on archives/pages, 11 on home and cart, 13 on product (6 theme files ≈ 58.7 KB raw, Dashicons 59 KB, WC 92.7 + 20.2 KB (+8.7 KB smallscreen, media-scoped), TI 32.8 + 3.4 KB, PhotoSwipe 3.3 + 8.0 KB on product). Plus 6 inline `<style>` blocks (WP globals/emoji/block-library/classic-theme/woocommerce-inline).
- Scripts: 11 on home/shop/archives (jQuery 87.6 KB + migrate 13.6 KB, blockUI, js-cookie, woocommerce, add-to-cart, cart-fragments 2.9 KB, TI 43 KB, sourcebuster 15 KB + order-attribution 2.5 KB, `storefront.js`), 15 on cart (adds country-select, address-i18n, cart, selectWoo), 20 on product (adds zoom, flexslider 21.6 KB, photoswipe 31.5 KB + ui, single-product, underscore, wp-util, add-to-cart-variation 16.6 KB, `product.js`). `wc-cart-fragments` issues a `wc-ajax=get_refreshed_fragments` request on every page (INFERRED from WC script; cached in sessionStorage).
- Fonts: TTF only (no WOFF2 ≈ 2× larger), declared in the 2nd (`retail.css:13`) and 5th (`upgrade.css:2-4`) stylesheet → late discovery; no `<link rel=preload>` for Tajawal (TI preloads its own icon font instead); `font-display:swap` present; Noto 146.5 KB unused; `unicode-range` only on the unused face. Local hosting (no third-party font requests) — good.
- Images: product sources 1200 px JPEG 16–91 KB (OBSERVED media list); loop images requested at 768 w (`medium_large`) with `sizes="(max-width: 768px) 100vw, 768px"` for a ~218 px box (desktop) / 155 px (mobile) → 3–5× oversize; homepage hero visuals `large` 1024 px, `loading=eager` + `fetchpriority=high` (correct for LCP); category tiles use `woocommerce_thumbnail` 300×300 for a 50–78 px box; `promo-demo.webp` (65 KB) and `phone.png` referenced only by dead CSS.
- `theme.json` absent → block-library and global-styles CSS still printed although page 26 is a single HTML block.
- TTFB/total (local, curl): 0.44–0.70 s per page.
- Versioning: `style.css` `1.0`, `retail.css` `2.3`, `upgrade/cards/storefront.js` `filemtime` (cache-busting works only for three of six files).

---

## 8. Recommended architecture for the rewrite

### 8.1 Split of responsibilities

- **Theme `nabta`** (rename from `nabta-demo`; text domain `nabta`): markup, CSS, JS, icons, template parts, presentation hooks. Must render a sane store with *any* brand values and with the plugin absent (fallbacks: site title, no topbar, nav from terms).
- **Plugin `nabta-core`** (text domain `nabta-core`): brand settings API, Egyptian localization, commerce rules, shortcodes (so page content survives theme switches), demo-content helpers, curated translation overrides, idempotent setup/WP-CLI, demo data.

### 8.2 Theme file structure

```
nabta/
├─ style.css                      header only (Theme Name, Text Domain nabta, Requires WP/PHP, WC tested-up-to, License)
├─ theme.json                     minimal: disable default palette/gradients/duotone, set content/wide sizes, typography presets → stops unneeded global-styles output
├─ functions.php                  requires inc/*.php (no logic)
├─ inc/
│  ├─ setup.php                   theme supports, nav menus (primary, footer), image sizes (nabta-card 440×440 crop, nabta-tile 160)
│  ├─ assets.php                  enqueue nabta.css (+ product.css / home.css / checkout.css conditionally), nabta.js, product.js; filemtime versions; preload Tajawal woff2; dequeue dashicons; wc-cart-fragments only if nabta_header_cart_live()
│  ├─ icons.php                   nabta_icon($name, $label='') → inline <svg><use href="#i-$name"> ; nabta_icon_sprite() printed once at wp_body_open; names: search, user, heart, cart, menu, chevron, close, share, check, warning
│  ├─ template-tags.php           nabta_brand_name(), nabta_brand_tagline(), nabta_topbar_items(), nabta_nav_fallback() (terms), nabta_demo_badge()
│  ├─ woocommerce.php             wrapper hooks (woocommerce_before/after_main_content), remove default breadcrumb/sidebar if unwanted, loop card hooks (illustrative badge via product meta, stock line, wishlist slot), single hooks (photo note, share tools), add-to-cart fragments (span.nabta-cart-count), thumbnail size
│  └─ compat-tinvwl.php           wishlist URL helper, loop button, icon-only mode
├─ header.php / footer.php         thin: get_template_part('template-parts/header/…')
├─ template-parts/
│  ├─ header/topbar.php, brand.php, search.php, actions.php, nav.php, mobile-nav.php
│  ├─ footer/brand.php, links.php, legal.php (contact/phone/WhatsApp from brand settings)
│  ├─ product/card-badge.php, photo-note.php, share-tools.php, swatches-data.php
│  ├─ home/… (optional PHP sections) or block patterns in patterns/
│  └─ feedback/cart-toast.php
├─ index.php, page.php, single.php, archive.php, search.php, 404.php (h1 + search form + category chips), comments.php (or none)
├─ front-page.php                 thin (page content), or delete and let page.php serve page 26
├─ woocommerce/
│  ├─ content-product.php          the only override: card with explicit slots (media, badges, save, body, price, actions) — stable markup for CSS
│  └─ (no other overrides; archive-product.php/single-product.php come from WC via the wrapper hooks)
├─ patterns/home-hero.php, home-promo.php, home-sections.php   (registered block patterns reproducing page 26 with shortcodes/brand placeholders)
├─ assets/
│  ├─ css/src/{tokens,base,layout,header,nav,footer,cards,catalog,product,cart-checkout,account,wishlist,home,utilities}.css → build to css/nabta.css (+ product.css, checkout.css) with lightningcss or a 20-line PHP concatenator; logical properties only; breakpoints 600 / 900 / 1200 only
│  ├─ js/src/{cart-toast,mobile-nav,gallery-a11y,swatches,share,header-count}.js → nabta.js (all pages) + product.js (single); ES modules bundled, jQuery used only to bind WC events
│  ├─ icons/sprite.svg
│  └─ fonts/tajawal-{400,700}.woff2 (+ OFL)
├─ languages/nabta.pot, nabta-ar.po/.mo
├─ screenshot.png, readme.txt
```

Design-token system (one `:root` in `tokens.css`): colour roles (`--n-ink`, `--n-muted`, `--n-surface`, `--n-surface-2`, `--n-line`, `--n-brand`, `--n-brand-hover`, `--n-accent`, `--n-accent-ink`, `--n-danger`, `--n-success`, `--n-focus`), spacing scale (4/8/12/16/24/32/48), radii (4/8/12/16), type scale (12–48 with `clamp`), `--n-font`, `--n-ease`, `--n-shadow`. The plugin can inject brand colours as CSS custom properties via `wp_add_inline_style` (brand settings → `--n-brand` etc.) so rebranding needs no CSS edits. Values to seed from the current look: brand `#173f35`, hover `#28584b`, accent `#dced9d`, ink `#182f28`, muted `#58675f`, surface `#f6f7f3`, line `#dce3dc`, focus `#ab6400`, danger `#9e3c24`, font Tajawal.

### 8.3 Plugin `nabta-core` structure

```
nabta-core/
├─ nabta-core.php               bootstrap, constants, requires, activation → Setup::run() (idempotent), WC dependency check
├─ includes/
│  ├─ class-brand.php           settings API: nabta_core_get('brand.name'|'brand.tagline'|'topbar.left'|'topbar.right'|'search.placeholder'|'footer.lines'|'contact.phone'|'contact.whatsapp'|'contact.email'|'colors.brand'…|'demo_mode'); option `nabta_core`; Settings page (Settings → المتجر) with Arabic labels; filters `nabta_core_brand`; defaults = current نَبْضة copy
│  ├─ class-localization-eg.php EGP symbol 'ج.م' (verbatim), EG states array (verbatim), default country, phone/postcode validation relaxations if needed
│  ├─ class-commerce.php        allowed countries (reads option or brand setting), coupons toggle, order button text, availability text, privacy texts, product tabs (all behind settings; demo wording only when demo_mode)
│  ├─ class-shortcodes.php      [nabta_categories] (terms + term thumbnail, order), [nabta_products type=sale|featured|new|ids limit] (verbatim de-dup logic), [nabta_image id], [nabta_feature_visual id] — markup documented as a contract the theme styles
│  ├─ class-demo-content.php    product meta `_nabta_illustrative` ('1' | 'no-colors') → badge/note strings; swatch colours per attribute term (`nabta_swatch` term meta); `nabta_core_is_demo()`
│  ├─ class-translations.php    curated gettext_woocommerce / ngettext_woocommerce / gettext_with_context_woocommerce overrides (≤30, from §2.3 B) ; loads languages/ti-woocommerce-wishlist-ar.mo for TI ; search title helpers
│  ├─ class-fragments.php       cart-count fragment (shared contract `span.nabta-cart-count`), optional
│  └─ cli/class-setup-command.php   `wp nabta setup [--brand=<json>] [--demo] [--reset-pages]` and `wp nabta brand set key=value`
├─ languages/nabta-core-ar.po/.mo, ti-woocommerce-wishlist-ar.po/.mo, wc-overrides-ar.po (source of the curated map)
├─ data/demo/{categories.json, products.json, page-home.html, brand-defaults.json}
└─ assets/admin.css
```

Idempotent setup steps (all check-before-write, logged to `project/PROGRESS.md` per CLAUDE.md): install/activate `ar` for core + WooCommerce + TI (`wp language core install ar`, `wp site switch-language ar`, `wp language plugin install woocommerce ar`), `woocommerce_currency=EGP`, `currency_pos=left_space`, `default_country=EG`, `allowed_countries=specific/['EG']`, `ship_to_countries=specific`, privacy texts, `enable_coupons` as configured, `woocommerce_thumbnail_image_width` 440 + crop 1:1 + regenerate, ensure pages by slug (shop/cart/checkout/my-account/wishlist/privacy published with Arabic titles) and WC page options, create and assign the primary menu (home, shop, 4 categories, offers anchor) and footer menu, set `product_cat` thumbnails from a product image if missing, set `_nabta_illustrative` meta on products 15–23, set swatch term meta for `أزرق`/`أسود`, create one shipping zone "مصر" with flat rate (brief), optional demo coupon, write page 26 content from `page-home.html` only if the page is missing or `--reset-pages`. Never delete products 15–23, variations 24/25, orders #34/#35, media, pages or users.

### 8.4 Keep verbatim

- Egyptian governorates array (`functions.php:42`), `ج.م` symbol (`:40`), `woocommerce_add_to_cart_fragments` count fragment (`:20`), `Billing %s`→`%s` validation override (`:30`), search-title filters (`:21-22`).
- Arabic UI copy as **defaults** of the brand settings: topbar lines, search placeholder, nav labels, footer taglines, toast text, share statuses, photo-note strings, 404 text, section headings of page 26, hero/promo copy, `صورة توضيحية` badges.
- `product.js` swatch sync logic (lines 6–12) and `galleryAccess()` (line 3), `storefront.js` toast/escape handling — port to modules, remove hard-coded colours/labels.
- `[nabta_products]` de-dup and `new`-excludes-featured logic (`front-page.php:8`); from-price filter (`storefront.php:10`); TI loop-button injection (`storefront.php:13`) and icon-only CSS; `:has()`-based grid adaptions for 1–3 item sections (`upgrade.css:128,268-273,309-321`) as a documented card-count behaviour.
- Image alt texts in media (already Arabic and descriptive, OBSERVED) and the `صورة توضيحية` labelling policy (CLAUDE.md preservation rule).
- Accessibility patterns listed in §7.1.

### 8.5 Drop

- `locale` and `language_attributes` filters (§0.1); `woocommerce_checkout_fields` no-op; `woocommerce_checkout_privacy_policy_text` pseudo-filter; `do_shortcode_tag` wrapper; duplicate shortcode registrations in `functions.php:34-35`; `woocommerce_coupons_enabled` from the theme; all dead gettext/ngettext entries (§2.3 D) and the 49 redundant ones (§2.3 A); the 96-entry domain-agnostic map in favour of domain-scoped overrides.
- `style.css` v1 rules, `retail.css`, `home.css` entirely (superseded), `.hero*` family, Dashicons, `Nabta Arabic` face and `NotoNaskhArabicUI-Regular.ttf`, theme PNG fallbacks and `promo-demo.webp` (if not reused by a pattern), TTF Tajawal in favour of subset WOFF2, inline `style="color:#ffb647"` in `footer.php`.
- `woocommerce.php` wrapper (use WC templates + `woocommerce_before/after_main_content` hooks) so sidebars/third-party hooks work; hard-coded product IDs/slugs; literal `/wishlist/`, `/shop/`, `/product-category/laptops/` URLs (use `wc_get_page_permalink`, `get_term_link`, TI helper, `add_query_arg('orderby', …)`).
- `single_product_archive_thumbnail_size=medium_large`; global `wc-cart-fragments` unless the live count is a requirement; the `aria-label` patch in `storefront.js:8`.

---

## Appendix A — Observed rendered facts used above

- Active theme `nabta-demo`; `WPLANG=''`, `get_locale()=ar` (filtered); `show_on_front=page`, `page_on_front=26`; `nav_menu_locations=[]`; no sidebars; no `woocommerce/` overrides.
- WC options: currency `EGP`, pos `left_space`, default country `EG`, allowed countries `all`, coupons `yes`, guest checkout `yes`, registration `no`, ajax add-to-cart `yes`, redirect after add `no`, placeholder image #4, single image 600, thumbnail 300 uncropped (`woocommerce_thumbnail_cropping=false` → but registered size reports crop=true 300×300), privacy page = 3 (draft, English).
- Pages: 2 sample (publish, English), 3 privacy (draft), 5 shop `المتجر`, 6 cart `السلة` `[woocommerce_cart]`, 7 checkout `إتمام الطلب` `[woocommerce_checkout]`, 8 my-account `حسابي` `[woocommerce_my_account]`, 9 refund policy (draft, English), 26 `home-demo` `الرئيسية`, 44 wishlist `المفضلة` `[ti_wishlistsview]`.
- Products 15–23 as in the brief; all simple ones `virtual=Y`, #23 variable `virtual=N`; sale items 15, 17, 19, 21; featured 15, 16, 17, 18, 23; gallery images on 19 (#45) and 23 (#46).
- TI options: loop button off (`show_in_loop=false`), texts `حفظ في المفضلة` / `أضف إلى المفضلة` / `حذف من المفضلة` / `عرض المفضلة`.
- Tooling note for the orchestrator: `tools/wpenv.sh`'s `wpx` failed in this Git Bash session with "Could not open input file" because it passes a POSIX path to `php.exe` while `MSYS_NO_PATHCONV=1` is exported; calling the same `wp-cli.phar` with a Windows-style path worked. Scratch scripts used for this audit live only in the session scratchpad (nothing written under the web root).
