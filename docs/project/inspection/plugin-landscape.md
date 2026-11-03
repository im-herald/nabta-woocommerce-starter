# Plugin landscape — free WordPress/WooCommerce plugins vs core vs custom

Inspector: plugin-landscape researcher (subagent). Date: 2026-11-03.
Scope: capabilities (1)–(12) from the task brief for the نَبْضة Arabic RTL electronics demo. No browser tool was used; sources are the wordpress.org plugin API (`api.wordpress.org/plugins/info/1.2`), wordpress.org plugin pages, woocommerce.com / developer.woocommerce.com, and the WooCommerce 11.2.1 / WordPress 7.1.4 source installed at `D:\local-sites\store-demo-1\app\public`.

Legend used throughout:
- **OBSERVED** = read directly from a readme/API field, a vendor doc page, or local source (file:line cited).
- **INFERRED** = my reading of observed facts; could be wrong.
- **NOT VERIFIED** = I could not find evidence either way.

Environment facts that gate the choices (OBSERVED unless noted):
- WordPress 7.1.4, WooCommerce 11.2.1 (`wp-content/plugins/woocommerce/woocommerce.php:6`, `Requires at least: 7.0`, `Requires PHP: 7.4` at :11-12).
- PHP is **8.2.29** (`tools/wpenv.sh:1` points at `lightning-services/php-8.2.29+0`). This blocks Contact Form 7 ≥ 6.2 (see §9).
- Theme `nabta-demo` is a classic (PHP-template) theme: `woocommerce.php` is one line calling `woocommerce_content()`; `functions.php` is 46 lines. `grep` found **no `register_sidebar`/`dynamic_sidebar`** in any theme PHP file, so there is no widget area yet. Any widget-based filter (core layered nav, core Product Filters as block widgets, BeRocket/YITH widgets) needs a small `register_sidebar()` addition plus a `dynamic_sidebar()` call in `woocommerce.php`.
- Header search: `header.php` contains a hand-written `<form class="search" role="search" action="<?php echo esc_url(home_url('/')); ?>…` (OBSERVED via grep); no `get_product_search_form()` call. Plugins that "replace the WooCommerce search form" will not hook into this form automatically (INFERRED).
- Coupons are disabled by `add_filter('woocommerce_coupons_enabled','__return_false')` (`functions.php:43`), so any side-cart "coupon field" feature is moot.
- Already installed third-party plugin: TI WooCommerce Wishlist 2.14.1 (`ti-woocommerce-wishlist.php:11-13`: `Requires Plugins: woocommerce`, `WC requires at least: 3.2`, `WC tested up to: 11.2.1`). Version is current on wp.org (2.14.1, updated 2026-11-02, 100,000+ installs, tested 7.1.4).
- Mailpit is the local mail sink (CLAUDE.md), so SMTP plugins are not needed locally.

Raw API JSON for every slug is saved in the session scratchpad (`…\scratchpad\api\<slug>.json`) and was scanned with `scan_readmes.py` for RTL / HPOS / telemetry / spam-protection keywords. Download-zip sizes were taken from `Content-Length` of `downloads.wordpress.org/plugin/<slug>.<ver>.zip` (compressed size, not installed size).

---

## 0. Summary table (all plugins fetched 2026-11-03)

| Slug | Name / author | Version | Last updated | Installs | Tested WP | Req. WP / PHP | Zip size | WC compat / HPOS evidence | RTL evidence | Telemetry / upsell |
|---|---|---|---|---|---|---|---|---|---|---|
| filter-everything | Filter Everything — stepasyuk (Andrii Stepasiuk) | 1.9.8 | 2026-11-02 | 50k+ | 7.1.4 | 6.0 / 7.4 | 3.17 MB | Changelog mentions a fix "after updating to WooCommerce 11.0"; no HPOS statement (n/a: no order code) | **none found** in readme | Optional daily "notifications" file, off by default; `FLRT_DISABLE_MESSAGES` constant |
| woo-product-filter | Product Filter for WooCommerce by WBW (WooBeWoo) | 3.4.8 | 2026-10-30 | 50k+ | 7.1.4 | 5.0 / not declared | 3.47 MB | Changelog "WC tested up to: 11.2"; HPOS not mentioned | **none found** | Readme: contact/subscription forms send admin data to woobewoo.com; Google Fonts loaded conditionally; PRO options referenced throughout |
| woocommerce-ajax-filters | Advanced AJAX Product Filters — BeRocket | 3.3 | 2026-09-07 | 50k+ | 7.1.4 | 6.3 / 7.4 | 2.02 MB | Changelog "Compatibility version: WooCommerce 10.7" (latest named); "HPOS support enable" in 1.6.4.4 | Changelog 3.1.9.5 "RTL language styles" | Changelog mentions "AI opt-in … catalog analysis" (3.3 line); BeRocket framework cross-promotes other BeRocket plugins (INFERRED from readme listing) |
| yith-woocommerce-ajax-navigation | YITH WooCommerce Ajax Product Filter — YITHEMES | 5.24.0 | 2026-10-01 | 70k+ | 7.1.4 | **6.9 / 8.0** | 2.13 MB | Changelog: "support for WooCommerce 11.2"; "declared HPOS compatibility" (4.22.0 era) | Changelog tweak "improved terms hierarchy appearance on RTL" | YITH plugin-fw promo panels (INFERRED, standard for YITH); readme: "free but offers additional paid commercial upgrades" |
| woo-variation-swatches | Variation Swatches for WooCommerce — Emran Ahmed / GetWooPlugins / StorePress | 2.6.2 | 2026-10-28 | 300k+ | 7.1.4 | 6.8 / 7.4 | **0.18 MB** | Readme: "HPOS Compatible"; changelog "WC 11.2+" | Readme: "supports right-to-left (RTL) languages, like Arabic or Hebrew, with layout and swatch alignment adjusted accordingly" | Optional "StorePress Colors API" (colors.storepress.com) off by default; Pro upsell in settings |
| woo-product-variation-swatches | Variation Swatches for WooCommerce — RadiusTheme | 2.5.3 | 2026-10-15 | 9k+ | 7.1.4 | 6.0 / 7.4 | 0.76 MB | WC compat not declared in readme; HPOS not mentioned | **none found** | Pro promoted; readme cross-promotes RadiusTheme plugins |
| ajax-search-for-woocommerce | FiboSearch — Damian Góra | 1.34.3 | 2026-10-08 | 100k+ | 7.1.4 | 6.5 / 7.4 | 1.63 MB | WC compat not declared in meta; HPOS not mentioned (n/a) | **none found** (readme, fibosearch.com FAQ, support thread checked) | **Freemius SDK bundled** (changelog: "Freemius SDK 1.34.2"); opt-in analytics; Pro upsell |
| advanced-woo-search | Advanced Woo Search — ILLID | 3.74 | 2026-11-02 | 60k+ | 7.1.4 | 4.0 / 7.0 | 0.48 MB | Readme requires "WooCommerce 3.0.0 or greater"; changelog "Tested with WC 10.8" | **none found** | Google Analytics event option; PRO upsell |
| woo-smart-compare | WPC Smart Compare — WPClever | 6.7.0 | 2026-09-28 | 70k+ | 7.1.4 | 5.9 / not declared | 0.26 MB | Changelog "Compatible with WP 7.0 & Woo 10.9" (latest named) | **none found** | Cross-promotes 5 other WPC plugins; Premium upsell |
| yith-woocommerce-compare | YITH WooCommerce Compare — YITHEMES | 3.15.1 | 2026-10-13 | 100k+ | 7.1.4 | **6.9 / 8.0** | 1.63 MB | Changelog "WooCommerce 11.2"; "support for WooCommerce HPOS feature" (2.26.0) | Changelog 1.1.3 "RTL Support" | YITH plugin-fw promo (INFERRED) |
| woo-fly-cart | WPC Fly Cart — WPClever | 6.3.1 | 2026-10-16 | 10k+ | 7.1.4 | 5.9 / not declared | 0.31 MB | Changelog "Compatible with WP 7.1 & Woo 11.2" | Readme: "RTL support for better displaying right-to-left languages" | Cross-promotes WPC plugins; Premium upsell |
| side-cart-woocommerce | Side Cart Woocommerce — xootix | 2.8.2 | 2026-10-31 | 70k+ | 7.1.4 | 3.0.1 / not declared | 1.75 MB | WC compat not declared; HPOS not mentioned | Changelog 2.4.6 "RTL Support" | Pro upsell panel; **quantity management is Pro-only** |
| contact-form-7 | Contact Form 7 — Rock Lobster Inc. | 6.2.4.1 | 2026-10-29 | 10M+ | 7.1.4 | **7.1 / 8.3** | 0.41 MB | n/a | Arabic translation among 68 locales | None; GPLv2 |
| wpforms-lite | WPForms Lite — Syed Balkhi / WPForms | 2.0.3.1 | 2026-10-29 | 5M+ | 7.1.4 | 5.5 / 7.2 | **13.8 MB** | n/a | Changelog fixes "On right-to-left sites…" (RTL handled) | Heavy upsell, AI features, usage tracking prompt (INFERRED from readme "Form Analytics", AI) |
| forminator | Forminator — WPMU DEV | 1.58.4 | 2026-11-02 | 600k+ | 7.1.4 | 6.4 / 7.4 | **11.4 MB** | n/a | Persian locale listed; RTL not explicitly stated | WPMU DEV Hub/dashboard promos; built-in honeypot |
| contact-form-7-honeypot | now "CF7 Apps — Addons for Contact Form 7" — Saad Iqbal (slug added 2011, ownership changed) | 3.9.0 | 2026-10-29 | 300k+ | 7.1.4 | 6.7 / 7.4 | **5.6 MB** | n/a | not stated | **Freemius** opt-in analytics; hCaptcha, mailtest.ai, AI form generator services |
| flamingo | Flamingo (CF7 message storage) — Rock Lobster | 2.6.4 | 2026-08-18 | 800k+ | 7.1.4 | 6.7 / 7.4 | 0.04 MB | n/a | — | none |
| customer-reviews-woocommerce | Customer Reviews for WooCommerce — CusRev | 5.127.0 | 2026-11-02 | 80k+ | 7.1.4 | 4.5 / 7.4 | 3.76 MB | HPOS not stated in readme (NOT VERIFIED) | Changelog: "RTL websites compatibility", RTL fixes for slider/forms | External CusRev service for verified reviews/reminders; Google Shopping feed; Pro plan |
| woo-smart-quick-view | WPC Smart Quick View — WPClever | 4.4.2 | 2026-10-05 | 80k+ | 7.1.4 | 5.9 / not declared | 0.44 MB | Changelog "Woo 11.1" | Readme: "RTL support" | WPC cross-promos |
| woocommerce-pdf-invoices-packing-slips | PDF Invoices & Packing Slips — WP Overnight | 5.16.6 | 2026-10-22 | 300k+ | 7.1.4 | 4.4 / 7.4 | 9.0 MB | HPOS in changelog; WC 3.3+ | Separate free "RTL & Arabic script" extension required | Premium extension promos |
| fluent-smtp | FluentSMTP — WPManageNinja | 2.4.1 | 2026-09-27 | 700k+ | 7.1.4 | 6.5 / 7.4 | 2.52 MB | n/a | — | "100% free … no pro version" |
| woo-advanced-shipment-tracking | Advanced Shipment Tracking (AST) — Zorem | 4.0.6 | 2026-10-29 | 70k+ | 7.1.4 | 5.3 / 7.2 | 1.76 MB | "Tested with WooCommerce 11.2.1 and WordPress 7.1.3"; "HPOS Compatible" | Hebrew translation listed; RTL not stated | PRO upsell (PayPal sync etc.) |
| ti-woocommerce-wishlist (installed) | TI WooCommerce Wishlist — templateinvaders | 2.14.1 | 2026-11-02 | 100k+ | 7.1.4 | 6.1 / 7.4 | — | `WC tested up to: 11.2.1` in plugin header | — | Premium upsell |

"License" column omitted: every wp.org listing above shows "open source software"; GPLv2-or-later is the directory requirement, but only Contact Form 7's readme header (`License: GPLv2 or later`) was read verbatim. Others: NOT VERIFIED individually.

---

## 1. Catalog filtering (attribute / price / stock / on-sale / brand, AJAX, RTL, classic archive)

### 1a. WooCommerce core — what is actually in 11.2.1 (OBSERVED in local source)

**Legacy layered-nav widgets (classic, PHP, page reload):**
- `includes/widgets/class-wc-widget-layered-nav.php` (attribute filter, AND/OR), `class-wc-widget-layered-nav-filters.php` (active filters), `class-wc-widget-price-filter.php`, `class-wc-widget-rating-filter.php`, `class-wc-widget-brand-nav.php` (brand layered nav), `class-wc-widget-product-categories.php`.
- Query handling lives in `includes/class-wc-query.php`: `filter_*` query vars (:320, :1068), `min_price`/`max_price` (:803-843), `rating_filter` (:946-961). These work with the classic `woocommerce_content()` archive the theme uses — no plugin needed for URL-driven filtering.
- There is **no core stock-status or on-sale widget** in `includes/widgets/`. Stock status is handled only by the block `ProductFilterStatus` (`filter_stock_status`, `src/Blocks/BlockTypes/ProductFilterStatus.php:21`). "On sale" has no core filter at all (only the `[sale_products]` shortcode / Product Collection "On Sale" collection).

**New Product Filters block family (Interactivity API):**
- Present in `assets/client/blocks/`: `product-filters`, `product-filter-active`, `product-filter-attribute`, `product-filter-price`, `product-filter-price-slider`, `product-filter-rating`, `product-filter-status`, `product-filter-taxonomy` (category/brand/tag), `product-filter-checkbox-list`, `product-filter-chips`, `product-filter-removable-chips`, `product-filter-clear-button`. Hook docblock in `ProductFilters.php:186` says `@since 9.7.0`; developer.woocommerce.com announced it as a headline feature of WooCommerce 9.9 ("powered by the Interactivity API … works seamlessly inside Product Collection blocks").
- Official doc (woocommerce.com "Product Filters block"): "Add the Product Filters block to a page or template that contains a Product Collection block"; "Filters update the product list without a full page reload by default", unless the Product Collection has "Reload full page" enabled.
- **Classic-theme behaviour (OBSERVED, `src/Blocks/BlockTypes/ProductFilters.php:59-64`):** "Classic themes do not support client-side navigation on product archive pages, so disable it globally for the Interactivity Router." → `clientNavigationDisabled = true` when `!wp_is_block_theme()` on shop/taxonomy/product-search pages. INFERRED consequence: on nabta-demo the filter blocks would render and update the URL, but every filter change becomes a **full page reload** feeding `WC_Query` (same net behaviour as the legacy widgets, nicer UI, no AJAX).
- To place these blocks in a classic theme you need either a block-widgets sidebar (none registered yet) or `echo do_blocks('<!-- wp:woocommerce/product-filters -->…')` in a theme template — custom code either way. `src/Blocks/Templates/ClassicTemplatesCompatibility.php:36` (`if ( ! wp_is_block_theme() )`) is the shim that feeds filter blocks data on classic templates.
- Attribute filter colour swatches: `ProductFilterCheckboxList.php` / `ProductFilterChips.php` reference "swatch" (OBSERVED); they rely on the experimental `wc-visual-attribute` feature which is **UI-disabled on classic themes** (`FeaturesController.php:882-883`). See §2.

### 1b. Free plugins

**Filter Everything (filter-everything) — stepasyuk.** 1.9.8 / 2026-11-02 / 50k+ / tested 7.1.4 / WP 6.0+, PHP 7.4+ / 3.17 MB zip. OBSERVED readme: "Turn on AJAX filtering with no page reloads", filter by "price, brand, category, attributes, color, size, weight, and any other"; On-Sale and stock filters listed as WooCommerce filters; "choose exactly which part of the page AJAX refreshes — enter a CSS selector manually or click «Select visually»" (works with arbitrary classic markup); Gutenberg/Elementor/etc. widgets plus shortcodes (`[fe_posts_found]` etc.); WPML/Polylang. Pro adds "∞ Unlimited Filter Sets", SEO rules, "Smart filtering for WooCommerce variable and out-of-stock products", import/export. INFERRED: the free tier is limited in the number of Filter Sets (exact count NOT VERIFIED). Telemetry: optional daily notifications file, "off by default in the free version", disable via `define('FLRT_DISABLE_MESSAGES', true)`. RTL: **no mention anywhere** in readme → NOT VERIFIED; CSS likely needs `html[dir=rtl]` overrides. Changelog notes a WooCommerce 11.0 shop-page regression fix (actively maintained against current WC).

**Product Filter for WooCommerce by WBW (woo-product-filter) — WooBeWoo.** 3.4.8 / 2026-10-30 / 50k+ / tested 7.1.4 / WP 5.0+, PHP undeclared / 3.47 MB. OBSERVED: filters "Price, Price range, Categories, Tags, On Sale, In Stock, Rating, Search by text, Attribute filters"; "AJAX live search … instant filtering results without the need to reload the page"; widget or shortcode placement; "WC tested up to: 11.2". Readme privacy section: contact/subscription forms send administrator data to woobewoo.com; Google Fonts loaded conditionally. Several "PRO" markers in the feature list (icons for attributes, some content options). Security-fix cadence is high (3.4.6–3.4.8 all security fixes: SQLi, nonce order, escaping) — INFERRED: OK that they fix, but a plugin with repeated SQLi findings in 2026 is a risk signal for a resellable starter. RTL: **not mentioned**.

**Advanced AJAX Product Filters (woocommerce-ajax-filters) — BeRocket.** 3.3 / 2026-09-07 / 50k+ / tested 7.1.4 / WP 6.3+, PHP 7.4+ / 2.02 MB. OBSERVED free features: "Ajax Filtering, Pagination and Sorting", checkbox/dropdown/radio/slider/"color/image swatches", categories/attributes/tags/price/ratings/product meta, stock & sale status, `[br_filters …]` shortcode, widgets, browser back-button support, "RTL language styles" (changelog 3.1.9.5), HPOS support enabled (1.6.4.4). Latest explicitly named compat is WooCommerce 10.7 (2 releases behind). Changelog 3.3 references an "AI opt-in … catalog analysis" feature. INFERRED: BeRocket's shared framework adds admin notices and cross-promotion (readme lists ~8 sibling plugins); dashboard noise is a known complaint but NOT VERIFIED here.

**YITH WooCommerce Ajax Product Filter (yith-woocommerce-ajax-navigation) — YITHEMES.** 5.24.0 / 2026-10-01 / 70k+ / tested 7.1.4 / **WP 6.9+, PHP 8.0+** / 2.13 MB / rating 3.5★ (98). OBSERVED free: categories, tags, attributes; checkbox/select/text/colour swatches; widget, shortcode, block; lazy load. **Free lacks: price slider/ranges, on-sale and in-stock filters, AJAX sorting, variation filtering, mobile modal** (readme "premium" list). HPOS declared; RTL tweak in changelog. For an electronics demo the missing price slider and stock/on-sale filters make the free tier inadequate.

### 1c. Recommendation — filtering

Preferred order:
1. **Core first (no plugin):** register one sidebar in `functions.php`, add `dynamic_sidebar()` to `woocommerce.php`, and drop in core **Layered Nav (attribute)**, **Price Filter**, **Brand Layered Nav**, **Rating**, **Active Filters** widgets. Add a ~20-line custom stock/on-sale toggle that appends `?filter_stock_status=instock` / `?on_sale=1` and a `woocommerce_product_query` handler (`filter_stock_status` is already read by core's block layer; `on_sale` needs `wc_get_product_ids_on_sale()` in `post__in`). Result: URL-driven, cacheable, RTL only needs theme CSS, zero telemetry. Page reload instead of AJAX — acceptable for a 9-product demo and is exactly what the core block would do on this classic theme anyway (§1a).
2. If AJAX is a hard requirement for the demo video: **Filter Everything** is the lightest-noise option (CSS-selector-based AJAX target fits the hand-written archive markup, notifications off by default, current with WC 11). Budget RTL CSS work because RTL is undocumented. Avoid running it alongside core widgets (duplicate filters).
3. Not recommended: YITH free (no price/stock/on-sale), WooBeWoo (admin data sharing + security history), BeRocket (framework noise, compat lags two WC releases).
4. Core **Product Filters blocks**: only worth it if the shop archive is rebuilt around a Product Collection block (a block template on a classic theme is possible but means abandoning `woocommerce_content()` and the theme's `woocommerce_before_shop_loop` nav at `functions.php:23`). Not recommended for this takeover.

---

## 2. Variation swatches

### 2a. Core (OBSERVED)
- WooCommerce 10.9 introduced the `wc-visual` ("Color / Image") attribute type; `src/Internal/ProductAttributes/VisualAttributeTermAdmin.php:20` is `@since 10.9.0`; `VisualAttributeTermMeta.php` stores `color` / `image` per term and has `get_swatch_style()` (:293).
- Feature flag `wc-visual-attribute` ("Color swatches for attributes") is `is_experimental => true`, `enabled_by_default => false` (`FeaturesController.php:563-575`), and **`disable_ui` is forced on for classic themes** (`:882-883`). developer.woocommerce.com (2026-06-03 "Introducing color swatches in WooCommerce core"): "available starting from WooCommerce 10.9 as an experimental feature in block themes"; swatches render in "Filter by Attribute" and the "Variation Selector in Add to Cart + Options" block only. `grep` found **no "visual"/"swatch" in `includes/wc-template-functions.php` or `templates/single-product/add-to-cart/variable.php`** → the classic `wc_dropdown_variation_attribute_options()` dropdown the theme uses (it enqueues `wc-add-to-cart-variation`, `functions.php:13`) gets **no core swatches**.
- Conclusion: core swatches are unusable on nabta-demo in 11.2.1.

### 2b. Plugins
**Variation Swatches for WooCommerce (woo-variation-swatches) — Emran Ahmed / GetWooPlugins / StorePress.** 2.6.2 / 2026-10-28 / 300k+ / tested 7.1.4 / WP 6.8+, PHP 7.4+ / **175 KB zip** / 4.8★ (926). OBSERVED: colour, image, button/label swatches on the single product page; tooltips; out-of-stock handling "up to 30 variations" free; **global attributes only** in free (product-level custom attributes, archive-page swatches, radio style, filter-widget swatches are Pro); "HPOS Compatible"; explicit **"supports right-to-left (RTL) languages, like Arabic or Hebrew"**; WPML; one optional external call (StorePress Colors API, off by default). Converts the standard `<select>` so it works with the classic `variable.php` template.

**Variation Swatches for WooCommerce (woo-product-variation-swatches) — RadiusTheme.** 2.5.3 / 2026-10-15 / 9k+ / tested 7.1.4 / WP 6.0+, PHP 7.4+ / 764 KB. Free: colour, image, label, **radio** types on product page, tooltips, out-of-stock blur/hide/cross. Pro: archive swatches, grouping, dual colour. RTL and WC/HPOS compatibility **not stated**; 30× smaller user base.

### 2c. Recommendation — swatches
Product 23 has exactly two colour variations (24 أزرق, 25 أسود). Two viable paths:
- **Custom (recommended for a resellable starter):** ~60 lines of theme PHP/JS: output `<button data-value>` chips next to the hidden `<select>` in `variable.php` via `woocommerce_dropdown_variation_attribute_options_html` filter, store hex per term with `add_term_meta` (or reuse core's `VisualAttributeTermMeta` if the feature flag is turned on, but that class is `@internal` — fragile). Already the pattern the theme's `product.js` is set up for.
- **Plugin:** GetWooPlugins swatches — tiny, RTL-documented, HPOS-declared, 300k installs. Free covers this store (global `pa_color` attribute). Prefer over RadiusTheme.

---

## 3. Search with suggestions

### 3a. Core (OBSERVED)
- Classic product search form template `templates/product-searchform.php`; widget `class-wc-widget-product-search.php`; WP core `search` block (`wp-includes/blocks/search`). Core has **no live suggestions**. The theme already renders its own `<form class="search" role="search" action="home_url('/')">` in `header.php`.
- The Store API (`src/StoreApi/Routes/V1/`) exposes `GET /wc/store/v1/products?search=…` — enough for a 30-line vanilla-JS typeahead (debounced fetch, render name/price/thumbnail, RTL via CSS logical properties). No nonce needed for read-only product listing.

### 3b. Plugins
**FiboSearch (ajax-search-for-woocommerce) — Damian Góra.** 1.34.3 / 2026-10-08 / 100k+ / tested 7.1.4 / WP 6.5+, PHP 7.4+ / 1.63 MB. OBSERVED free: search title, description, SKU; shows image/price/SKU; categories/tags terms; search history; mobile overlay. **Pro-only:** inverted-index engine ("10× faster"), fuzzy/typo tolerance, search in attributes/custom fields/ACF/brands, variation SKU, posts/pages, synonyms, exclusions; support thread: "FiboSearch Free cannot search within custom post types or WordPress users." Free uses native WP/WC query (INFERRED from "inverted index" being Pro). **Freemius SDK bundled** (changelog), opt-in analytics; Pro upsell throughout. fibosearch.com FAQ: "Both Free and Pro versions don't send any requests to external services when searching." RTL: **no documentation found** (readme, FAQ, searched support) → NOT VERIFIED. Arabic stemming/plural handling: NOT VERIFIED.

**Advanced Woo Search (advanced-woo-search) — ILLID.** 3.74 / 2026-11-02 / 60k+ / tested 7.1.4 / WP 4.0+, PHP 7.0+ / **480 KB**. OBSERVED free: AJAX live search, own index table with stemming/fuzzy/relevance, `[aws_search_form]` shortcode and widget, option to replace standard WC search, results page integration, Google-Analytics event option. Pro: attributes, custom fields, variations, filters. No Freemius mention in readme. RTL: **not mentioned**. Changelog shows "Tested with WC 10.8" as latest named.

### 3c. Recommendation — search
- **Custom Store-API typeahead** wired to the existing header form. Cheapest, no telemetry, Arabic text handled by MySQL `LIKE` the same way core search does, keeps the theme's markup. Limitation: no SKU search unless you pass `search` plus a second request on `sku` (Store API supports `?sku=`), no fuzziness.
- If a plugin is wanted: **Advanced Woo Search** (small, no Freemius, index with fuzzy matching) over FiboSearch free (Freemius SDK, engine is the Pro feature). Both need RTL CSS verification.

---

## 4. Product comparison

**WPC Smart Compare (woo-smart-compare) — WPClever.** 6.7.0 / 2026-09-28 / 70k+ / tested 7.1.4 / WP 5.9+ / **264 KB**. OBSERVED free: AJAX compare bar + table, sticky first column/row, drag reorder, hide/show fields, share link, shortcodes for buttons and `[woosc_list products=…]`; "Notification when reaching the limit of products" exists (limit value NOT VERIFIED). Premium: customising all attributes/custom fields in the table. RTL: not mentioned. WC compat named "Woo 10.9". Cross-promotes WPC Smart Wishlist / Quick View / Fly Cart.

**YITH WooCommerce Compare (yith-woocommerce-compare) — YITHEMES.** 3.15.1 / 2026-10-13 / 100k+ / tested 7.1.4 / **WP 6.9+, PHP 8.0+** / 1.63 MB. Free: compare table popup, button on loops/product page. HPOS declared, "RTL Support" (1.1.3), WC 11.2 in changelog. YITH plugin-fw admin promo (INFERRED).

**Recommendation:** Compare is a Dubai-Phone/Raya-style expectation for phones/laptops. Neither core nor WooChat covers it. Choose **WPC Smart Compare** (6× smaller, no PHP 8.0 gate, AJAX table). If YITH is already elsewhere in the owner's stack, YITH Compare is fine. Custom alternative: a 100-line "compare up to 3" using `localStorage` + a page that renders `[products ids=…]` and the attribute table — reasonable for a resellable starter since the theme already has a one-line PHP style, but only if the team wants to own it.

---

## 5. Mini-cart / side-cart drawer

### 5a. Core (OBSERVED)
- Blocks `mini-cart`, `mini-cart-contents`, `cart-link` exist in `assets/client/blocks/`. `src/Blocks/BlockTypes/MiniCart.php:181` only enables the "edit template part" link when `wp_is_block_theme() || current_theme_supports('block-template-parts')`; the drawer contents are loaded "from the DB, the theme or WooCommerce in that order" (:579). INFERRED: the Mini-Cart block renders in a classic theme if placed via `do_blocks()` or a block widget area, using WooCommerce's default drawer template part, but it cannot be visually edited without block-template-parts support.
- Store API cart routes exist (`src/StoreApi/Routes/V1/Cart.php`, `CartAddItem.php`, `CartItems.php`, `CartItemsByKey.php`, …) — all that a custom drawer needs (`GET /wc/store/v1/cart`, `POST …/cart/add-item`, `…/cart/update-item`, `…/cart/remove-item`, with `Nonce` header from `wp_create_nonce('wc_store_api')`).
- The theme already has an add-to-cart feedback toast (`storefront.php:14`, `.nabta-cart-feedback`) and enqueues `wc-add-to-cart` (`storefront.php:7`), i.e. it listens to the `added_to_cart` jQuery event. A drawer can hook the same event.

### 5b. Plugins
**WPC Fly Cart (woo-fly-cart).** 6.3.1 / 2026-10-16 / 10k+ / tested 7.1.4 / **311 KB** / "Compatible with WP 7.1 & Woo 11.2" / readme "RTL support". Free: floating cart, AJAX add/remove, quantity, skins; Premium: instant checkout, coupon, shipping calc. Recommends "WPC AJAX Add to Cart" (another plugin) for single-product AJAX.

**Side Cart Woocommerce (side-cart-woocommerce) — xootix.** 2.8.2 / 2026-10-31 / 70k+ / tested 7.1.4 / 1.75 MB / "RTL Support" (2.4.6). Free: AJAX side cart, floating basket icon, styling. **Pro-only: "Manage quantity and other totals"**, coupons, save-for-later, rewards, one-click pay. Quantity editing locked behind Pro is a dealbreaker for a demo drawer.

**Recommendation:** **Custom drawer via Store API** (≈150 lines JS + a PHP nonce localisation), reusing the existing `added_to_cart` listener and theme CSS tokens; RTL is trivial with logical properties, and it keeps the starter dependency-free. Fallback plugin: WPC Fly Cart (small, RTL stated, quantity free). Avoid Side Cart (quantity is Pro). Core Mini-Cart block: possible but visually unmanageable on this classic theme.

---

## 6. FAQ / accordion blocks

- **WordPress 7.0+ core Accordion block** (OBSERVED: `wp-includes/blocks/accordion`, `accordion-heading`, `accordion-item`, `accordion-panel` present in the local 7.1.4 install; make.wordpress.org/GoDaddy coverage says the Accordion blocks shipped in WordPress 7.0, May 2026). Also the older core **Details** block (`wp-includes/blocks/details`). WooCommerce additionally ships its own `accordion-group/header/item/panel` blocks for product templates (`assets/client/blocks/accordion-*`).
- The homepage (page 26) is a Custom HTML block with theme shortcodes; FAQ content can be a normal Accordion block on a page, or a tiny `[nabta_faq]` shortcode emitting `<details>` for consistency with the theme's shortcode style.
- **Recommendation: core Accordion (or `<details>`), no plugin.** FAQ schema (JSON-LD) is optional; if wanted, emit it from the same shortcode rather than installing Yoast/Rank Math. Plugins such as Easy Accordion / Accordion Blocks were not evaluated because core covers the need.

---

## 7. Order tracking page

- **Core shortcode `[woocommerce_order_tracking]`** (OBSERVED `includes/class-wc-shortcodes.php:39,107`; `includes/shortcodes/class-wc-shortcode-order-tracking.php:42-54`): form takes `orderid` + `order_email`, verifies nonce, matches billing email case-insensitively, then prints order status/details. Works for guests. Arabic strings come from the installed official WooCommerce translation.
- Order confirmation / status blocks exist (`order-confirmation-*`) but target the block checkout; irrelevant to the classic shortcode checkout.
- **Recommendation:** create a page "تتبع الطلب" with `[woocommerce_order_tracking]` (log in PROGRESS.md). Carrier tracking numbers (**Advanced Shipment Tracking, Zorem, 4.0.6, 70k+, HPOS, tested WC 11.2.1**) is optional/external — only if the demo needs shipped-parcel links; it adds order meta and emails and a Pro upsell. Not needed for a COD-only demo.

---

## 8. Brand taxonomy

- **Core.** OBSERVED: `includes/class-wc-brands.php` registers widgets `WC_Widget_Brand_Description`, `WC_Widget_Brand_Nav`, `WC_Widget_Brand_Thumbnails` (:343-345) and shortcodes `[product_brand]`, `[product_brand_thumbnails]`, `[product_brand_thumbnails_description]`, `[product_brand_list]`, `[brand_products]` (:492-496); taxonomy `product_brand`; brand archive URL base configurable in Settings > Permalinks ("Product brand base"). developer.woocommerce.com: "Starting with WooCommerce 9.6 … Brands will move out of beta and be automatically enabled for everyone" (release 2025-01-20).
- The theme's `nabta_categories` shortcode (`functions.php:34`) hard-codes category tiles; a brand strip for an electronics store (Apple/Samsung/Xiaomi…) would be `[product_brand_thumbnails]` or a sibling `nabta_brands` shortcode. Brand filtering: core `WC_Widget_Brand_Nav` (classic) or `product-filter-taxonomy` block.
- **Recommendation: core only.** Create brands for products 15–23 (data change → log in PROGRESS.md). No plugin.

---

## 9. Contact form + spam protection + SMTP

**Contact Form 7 (contact-form-7).** 6.2.4.1 / 2026-10-29 / 10M+ / tested 7.1.4 / **Requires WP 7.1, Requires PHP 8.3** (OBSERVED in trunk `readme.txt` header and API `requires_php: 8.3`) / 414 KB / GPLv2+. Arabic locale available. **This site runs PHP 8.2.29 → WordPress will refuse to install/activate the current CF7.** Older CF7 (6.1.x, PHP 7.4+) could be side-loaded but would be unmaintained — not acceptable for a resellable starter unless the Local site is bumped to PHP 8.3. Spam: CF7 core has no honeypot; relies on Akismet/reCAPTCHA/Turnstile (all external). The historic "Honeypot for Contact Form 7" slug (`contact-form-7-honeypot`, added 2011) is now **"CF7 Apps" by Saad Iqbal — 5.6 MB, Freemius analytics, hCaptcha/mailtest.ai/AI services** (OBSERVED from API); not a lightweight honeypot any more. A 15-line custom `wpcf7_spam` filter would be the clean alternative if CF7 were installable. Flamingo (36 KB) stores submissions in WP.

**WPForms Lite (wpforms-lite).** 2.0.3.1 / 2026-10-29 / 5M+ / tested 7.1.4 / WP 5.5+, PHP 7.2+ / **13.8 MB zip**. Built-in "Spam protection built in" (modern anti-spam token; changelog says older honeypot/token forms auto-upgraded) plus hCaptcha/reCAPTCHA/Turnstile. Lite stores entries? — readme implies entry storage is Pro (reviewer complaint about notifications; NOT VERIFIED precisely). AI features and upsell panels; RTL fixes present in changelog (handled). Heavy for one contact form.

**Forminator (forminator).** 1.58.4 / 2026-11-02 / 600k+ / tested 7.1.4 / WP 6.4+, PHP 7.4+ / 11.4 MB. OBSERVED free: honeypot field, email allow/deny filters, reCAPTCHA/hCaptcha/Turnstile, Akismet support, submissions stored in WP, Stripe/PayPal. WPMU DEV Hub/dashboard promos. RTL: Persian locale listed, RTL layout NOT VERIFIED.

**SMTP.** Not needed locally: Local's Mailpit captures `wp_mail()` (CLAUDE.md: Mailpit UI :10000, SMTP :10001). For production handover, **FluentSMTP** (2.4.1, 700k+, "100% free … no pro version", 2.5 MB) is the clean recommendation; document it, do not install now.

**Recommendation — contact form:** For a demo whose only contact need is "اتصل بنا" + WooChat support, the leanest path is a **custom contact form** (theme shortcode `[nabta_contact]`: nonce, server-side validation, time-based + honeypot field, `wp_mail()` to admin, optional CPT storage) — no external services, RTL by construction, ~80 lines. If a plugin is mandated: **Forminator** (built-in honeypot without external services, submissions stored) is the only one of the three that is both installable on PHP 8.2 and self-contained; accept its 11 MB and Hub promos. CF7 is blocked by PHP 8.3 unless the environment is upgraded; WPForms Lite is the heaviest and most upsell-driven.

---

## 10. Product reviews / ratings UX

- **Core (OBSERVED):** classic comments-based reviews via `comments_template()` in the product tabs; blocks `product-reviews`, `product-reviews-pagination*`, `product-reviews-title`, `reviews-by-product`, `reviews-by-category`, `all-reviews` (block-theme oriented but `all-reviews`/`reviews-by-product` can be rendered with `do_blocks()` on a page). Core feature flag **`customer_review_request` — "Customer review request (beta)"**: "Send customers a transactional email after order completion inviting them to review the products they bought, and host the per-order Review Order landing page" (`FeaturesController.php:479-491`, `is_experimental => false`, off by default). That replaces the main reason people install review-reminder plugins.
- **Customer Reviews for WooCommerce (customer-reviews-woocommerce) — CusRev.** 5.127.0 / 2026-11-02 / 80k+ / tested 7.1.4 / WP 4.5+, PHP 7.4+ / 3.76 MB / 4.8★ (1,539). Free: review reminders, photo & video reviews, Q&A, trust badges, review CAPTCHA (Turnstile/hCaptcha/reCAPTCHA — external), import/export, Google Shopping feed, "RTL websites compatibility" + RTL fixes in changelog. External CusRev service for "verified" aggregated review forms (optional, self-hosted forms exist). HPOS: NOT VERIFIED in readme.
- **Recommendation:** core reviews + enable `customer_review_request` (beta) if review-reminder emails are wanted in the demo; style the rating stars/form in theme CSS for RTL. CusRev only if photo/Q&A reviews are a selling point of the starter; it is the credible free option but adds external-service surface. Demo reviews must be labelled as demo content (project rule: no fabricated commercial claims).

---

## 11. Recently viewed / related products

- **Core (OBSERVED):** `WC_Widget_Recently_Viewed` (`includes/widgets/class-wc-widget-recently-viewed.php`) reads the `woocommerce_recently_viewed` cookie (:53) and queries via `woocommerce_recently_viewed_products_widget_query_args` (:84). The cookie is only written when the widget is active (core sets it in `wc_track_product_view`, which checks for the widget) — so either register the widget in a sidebar or call the tracking yourself (INFERRED from core behaviour; not re-read this session). No core shortcode for recently viewed; the theme's `nabta_products` shortcode (`functions.php:35`, `front-page.php:8`) already wraps `wc_get_products()` and can take a `type=recent_viewed` branch that reads the cookie — ~10 lines.
- Related: `[related_products limit=4 columns=4 orderby=rand]` (`class-wc-shortcodes.php:37, 720-745`) calls `woocommerce_related_products()`; upsells/cross-sells via product edit screen. Other core shortcodes: `[products]`, `[recent_products]`, `[sale_products]`, `[best_selling_products]`, `[top_rated_products]`, `[featured_products]`, `[product_attribute]`, `[product_category]`.
- **Recommendation: core only**, extend `nabta_products`. No plugin.

---

## 12. Other things an Egyptian/Gulf electronics store expects

| Need | Core / existing | Plugin option | Verdict |
|---|---|---|---|
| Wishlist | TI WooCommerce Wishlist 2.14.1 already installed and current. Core also has experimental `product_wishlist` ("Wishlists … Requires the Add to Cart + Options block on the single-product template", `FeaturesController.php:676-686`) → block-theme only, unusable here. | — | Keep TI; do not enable core wishlist. |
| Save for later | Core experimental `cart_save_for_later` (`:663-675`), targets the Cart **block**; the site uses the `[woocommerce_cart]` shortcode → no effect. | Side Cart Pro | Skip. |
| Back-in-stock notifications | Core `customer_stock_notifications` feature ("Back in Stock Notifications", `is_experimental => true`, `disable_ui => false`, `:698-709`); frontend hooks `woocommerce_simple_add_to_cart` / `woocommerce_after_add_to_cart_form` (`src/Internal/StockNotifications/Frontend/ProductPageIntegration.php:62-63`) and a My Account endpoint → **works with classic templates**. 10.9 beta post called it "early alpha gated by WOOCOMMERCE_BIS_ALPHA_ENABLED"; in 11.2.1 it is a Settings > Advanced > Features toggle (option `woocommerce_feature_customer_stock_notifications_enabled`, `StockNotifications.php:40`). | Stock Scout etc. | Use core (experimental) if the demo wants it; otherwise skip. |
| Quick view | — | WPC Smart Quick View 4.4.2, 80k+, 438 KB, "RTL support" | Optional; nice for electronics grids, small plugin. |
| Specs table | Core "Additional information" tab renders global attributes; theme can restyle. | — | Core. |
| Installment / BNPL calculator (valU, Souhoola, Sympl, Contact, Aman, Forsa) | Business-specific; Paymob's WooCommerce plugin lists these as payment methods but requires a merchant account and live integration IDs. | Paymob for WooCommerce (not on wp.org per search; vendor-distributed) | **Optional/external.** Any "قسّطها" widget in the demo must be clearly labelled demo content (project rule). |
| Payment gateways (cards, wallets) | COD "دفع تجريبي" only. | Paymob / Fawry / Amazon Payment Services plugins — external accounts | Out of scope for the demo. |
| PDF invoices | — | PDF Invoices & Packing Slips 5.16.6, 300k+, 9 MB; needs the separate free "RTL & Arabic script" add-on | Optional for the starter; not for the demo. |
| Live chat / WhatsApp | WooChat plugin copy in `wp-content/plugins/woochat` (source read-only). | — | Covered by WooChat. |
| Navigation menus / shipping zones | Core; none configured yet. | — | Configure (log in PROGRESS.md). |
| Fulfillments, POS, MCP integration | Core feature flags present (`fulfillments`, `point_of_sale`, `mcp_integration`). | — | Not needed. |

---

## 13. Decision matrix (core vs installed vs new plugin vs custom)

| # | Capability | Recommendation | Why |
|---|---|---|---|
| 1 | Filtering | **Core widgets + small custom stock/on-sale filter**; Filter Everything only if AJAX is mandated | Core already handles `filter_*`, price, rating, brand on classic archives; AJAX plugins are 2–3.5 MB with RTL undocumented |
| 2 | Swatches | **Custom (~60 lines)** or GetWooPlugins swatches (175 KB, RTL-documented) | Core swatches are block-theme-only and experimental |
| 3 | Search suggest | **Custom Store-API typeahead** on existing header form; Advanced Woo Search as fallback | FiboSearch free lacks the engine and bundles Freemius |
| 4 | Compare | **WPC Smart Compare** (or custom) | Core has nothing; WPC is 264 KB, no PHP 8.0 gate |
| 5 | Cart drawer | **Custom Store-API drawer** reusing theme toast; WPC Fly Cart fallback | Side Cart locks quantity behind Pro; core Mini-Cart not editable on classic |
| 6 | FAQ | **Core Accordion / Details block** | Shipped in WP 7.0; present locally |
| 7 | Order tracking | **Core `[woocommerce_order_tracking]` page** | Guest-friendly, translated |
| 8 | Brands | **Core Brands** (widgets + shortcodes) | In core since 9.6 |
| 9 | Contact + spam | **Custom shortcode form with honeypot**; Forminator if a builder is required; SMTP not needed (Mailpit) | CF7 needs PHP 8.3 (site is 8.2.29); WPForms 13.8 MB |
| 10 | Reviews | **Core reviews + `customer_review_request` beta** | CusRev only for photo/Q&A |
| 11 | Recently viewed / related | **Core** (`nabta_products` extension, `[related_products]`) | Nothing to install |
| 12 | Installments / gateways | **External, optional**, label as demo | Business-specific accounts |

Net new plugins recommended: **0–2** (WPC Smart Compare; optionally GetWooPlugins swatches or WPC Fly Cart). Everything else is core or short theme code, consistent with the "prefer core or small custom code" rule and avoids duplicates with TI Wishlist and WooChat.

---

## 14. What I could not verify

- RTL behaviour of Filter Everything, WooBeWoo, FiboSearch, Advanced Woo Search, WPC Smart Compare, RadiusTheme swatches, Forminator layout — no readme/doc evidence; needs a local install + screenshot (browser harness) before adoption.
- Exact free-tier limits: Filter Everything number of Filter Sets; WPC Compare max products; WPForms Lite entry storage.
- HPOS declarations for FiboSearch, Advanced Woo Search, WPC plugins, Side Cart, CusRev, Filter Everything, WooBeWoo (mostly irrelevant — they do not touch orders — but not declared in readmes).
- Licenses beyond "open source software" on wp.org (only CF7's `GPLv2 or later` header read verbatim).
- Installed (unzipped) sizes; only compressed zip sizes were measured.
- Whether the core `wc-visual-attribute` data could be reused by a custom swatch renderer without breakage — the classes are marked `@internal`.
- Behaviour of the core Recently Viewed cookie without the widget registered (stated from memory of core, not re-read this session).
- Paymob/valU plugin availability on wp.org — search found vendor docs only.
