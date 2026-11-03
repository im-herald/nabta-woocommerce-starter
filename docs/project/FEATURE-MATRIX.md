# FEATURE-MATRIX — required features, owners, status, acceptance

Initial draft — 2026-11-03 (synthesis inspector). Every row starts at **not started**; update the Status column at milestones (`PROGRESS.md` M2–M8). Rows are atomic on purpose: one row = one thing that can be built and tested independently.

Sources: `MASTER-BRIEF.md` Part 1 §5–§8, §10 and Part 2 §3 (required scope); `GAP-ANALYSIS.md` (decisions per journey; the "Gap ref" column points at its section); `inspection/theme-audit.md`, `inspection/wc-platform.md`, `inspection/plugin-landscape.md` (what exists today). Visual references per decision D5 in `MASTER-BRIEF.md`.

## Legend

- **Owner** = where the implementation lives: `theme` (new theme, presentation only), `nabta-core` (site-functionality plugin: settings, shortcodes, commerce rules, localisation, WP-CLI setup), `WC core` (WooCommerce/WordPress built-in, configured not coded), `TI Wishlist` (installed plugin), `WooChat` (standalone support plugin copy), `plugin: <name>` (new free plugin — only after `PLUGIN-DECISIONS.md` confirms it), `docs` (a procedure whose deliverable is a document in this pack). Two owners separated by `+` mean data/behaviour from the first, presentation from the second.
- **Status** values to use later: `not started` → `in progress` → `built` → `tested` (needs a `TEST-RESULTS.md` entry) → `blocked (reason)` / `deferred (reason)`.
- **Visual acceptance**: `Ref: <name>` = explicit target screenshot (closest practical match at the matching viewport/state; report remaining differences honestly); `DS` = design system (`DESIGN.md` rewrite) + the "designs I like" inspiration qualities; `n/a` = not a visual deliverable. Reference inspection reports: `inspection/ref-cart-reference-webp.md`, `ref-checkout-reference-webp.md`, `ref-checkout-reference-v2-webp.md`, `ref-normal-product-card-reference-webp.md`, `ref-discounted-product-card-reference-webp.md`, `ref-login-page-reference-jpg.md`, `ref-login-page-reference-v2-jpg.md`, `ref-product-page-reference-v1-jpg.md`, `ref-designs-i-like-jpg.md` (+ `-2`, `-3`).
- **Functional test id**: placeholder `T-<AREA>-<nn>`; the test itself (steps, expected result, evidence) is written in `TEST-RESULTS.md` when the row reaches `built`. Tests run only through the local browser harness (`tools/browser/`) and WP-CLI (`wpx`), never a remote browser (D1).
- **Decision needed** in Notes = must be confirmed in the `MASTER-BRIEF.md` decisions log before work starts (see `GAP-ANALYSIS.md` §13). Data changes are logged in `PROGRESS.md`.

---

## 1. Homepage (`F-HOME`)

| ID | Feature | Owner | Status | Visual acceptance | Test id | Gap ref / notes |
|---|---|---|---|---|---|---|
| F-HOME-01 | Homepage rebuilt from page 26 content with patterns/shortcodes; no raw shortcode text on theme switch | nabta-core + theme | built | DS | T-HOME-01 | GA §10, §12 (shortcodes move to the plugin) |
| F-HOME-02 | Hero carousel (2–4 slides from settings; arrows, dots, keyboard, swipe; no autoplay under reduced motion; real `<h1>`) | nabta-core + theme | built (no autoplay at all) | DS | T-HOME-02 | GA §10 hero |
| F-HOME-03 | Hero/LCP image eager with `fetchpriority=high`, sized correctly | theme | built | DS | T-HOME-03 | TA §7.2 |
| F-HOME-04 | Promo/announcement strip from settings (rotation optional, dismissible, hidden when empty) | nabta-core + theme | built (no rotation/dismiss; hidden when empty) | DS | T-HOME-04 | GA §1 promo strip |
| F-HOME-05 | Trust/USP strip (3 editable tiles, honest demo defaults, no `#` links) | nabta-core + theme | built | DS | T-HOME-05 | GA §10 trust strip |
| F-HOME-06 | Category tiles from `product_cat` terms with term thumbnails (no hard-coded slugs/IDs) | nabta-core + theme | built | DS | T-HOME-06 | GA §1 category tiles; term thumbnails = data change |
| F-HOME-07 | Deals / best-sellers section with chip tabs (`role=tablist`), real products per tab, de-dup across sections | nabta-core + theme | built (variant: deals / new / category sections, no chip tabs) | DS | T-HOME-07 | GA §10 best sellers |
| F-HOME-08 | Sale / featured / new-arrivals sections right-sized for 9 products (`:has()` 1–3 item behaviour kept) | nabta-core + theme | built | DS | T-HOME-08 | GA §10 new arrivals; TA §8.4 |
| F-HOME-09 | Brand logo row (core Brands shortcode styled) | WC core + theme | built (text wordmarks until brand logos are uploaded) | DS | T-HOME-09 | GA §1 brands; brands = data change |
| F-HOME-10 | Promo image banner(s) editable from settings/blocks, with dimensions, no broken images | nabta-core + theme | built | DS | T-HOME-10 | GA §10 banners |
| F-HOME-11 | FAQ accordion on the homepage (reuses F-PAGE-05 component) | nabta-core + theme | built | DS | T-HOME-11 | GA §10 FAQ |
| F-HOME-12 | "Why choose us" 4-USP block, editable, honest defaults | nabta-core + theme | built | DS | T-HOME-12 | GA §10 why-us |
| F-HOME-13 | Demo notice controlled by the demo-mode flag | nabta-core + theme | built | DS | T-HOME-13 | GA §10 demo notice |
| F-HOME-14 | Quick-links row to real pages (tracking, contact, FAQ, returns) | theme | built | DS | T-HOME-14 | GA §1 quick links |
| F-HOME-15 | No perpetual animations; reduced-motion respected across homepage motion | theme | built | DS | T-HOME-15 | GA §12 anti-patterns |
| F-HOME-16 | Homepage 1440 and 390 px screenshots with no horizontal overflow | theme | tested | DS | T-HOME-16 | brief §10 Quality |

## 2. Shop, category and search (`F-SHOP`)

| ID | Feature | Owner | Status | Visual acceptance | Test id | Gap ref / notes |
|---|---|---|---|---|---|---|
| F-SHOP-01 | Archive rendered through WC `archive-product.php` flow with `woocommerce_before/after_main_content` (wrapper dropped) | theme | built (hooks only: WC archive-product.php flow, wrapper replaced by the .site-content container; r1 shop captures clean) | DS | T-SHOP-01 | GA §12 wrapper |
| F-SHOP-02 | Breadcrumb on shop, category and search pages (Arabic, RTL) | WC core + theme | tested (r1 shop/category/search captures show the breadcrumb; no defect) | DS | T-SHOP-02 | GA §1 breadcrumb |
| F-SHOP-03 | Category archive page title/description; term descriptions optional | WC core + theme | tested (r1 category-mobiles capture: H1 + description; no defect) | DS | T-SHOP-03 | GA §3 SEO text |
| F-SHOP-04 | Search results page: query echoed and escaped, count, relevance sort, same filter bar | WC core + theme | built (r1 search capture clean: H1 echoes the query, count, filter bar; relevance sort not verified) | DS | T-SHOP-04 | GA §2 results page |
| F-SHOP-05 | Search term pre-filled in the header input with a clear control | theme | built (header input prefilled via get_search_query; no clear control) | DS | T-SHOP-05 | GA §2 |
| F-SHOP-06 | Live search suggestions (Store API typeahead: debounce, min chars, count, "view all", keyboard, no-results row) | theme | tested (r1 T-SHOP-05) | DS | T-SHOP-06 | GA §2 suggestions; fallback plugin: Advanced Woo Search |
| F-SHOP-07 | Mobile full-screen search sheet with min-characters hint | theme | tested (r1 T-SHOP-05 mobile overlay; m18 overlay overlaps the header row; min-chars hint unconfirmed) | DS | T-SHOP-07 | GA §2 |
| F-SHOP-08 | Result count line (official or curated Arabic wording, singular form) | WC core + nabta-core | built (curl: «11 منتجاً» / «منتج واحد» / «منتجان»; r1 captures) | DS | T-SHOP-08 | GA §3 count |
| F-SHOP-09 | Sort control styled; every `orderby` option reorders; keyboard operable | WC core + theme | tested (r1 T-SHOP-03) | DS | T-SHOP-09 | GA §3 sort |
| F-SHOP-10 | Filter panel: category + brand facets (URL-driven, counts) | theme | tested (r1 T-SHOP-01) | DS | T-SHOP-10 | GA §3 filters |
| F-SHOP-11 | Filter panel: price range (min/max inputs ± slider → `min_price`/`max_price`) | theme | tested (r1 T-SHOP-01; m2 Arabic-Indic digits in price inputs, p4 slider step) | DS | T-SHOP-11 | GA §3 filters |
| F-SHOP-12 | Filter panel: attribute facets (storage, RAM, colour → `filter_pa_*`) | theme | tested (r1 T-SHOP-01: storage/RAM facets) | DS | T-SHOP-12 | attributes on products = data change |
| F-SHOP-13 | Filter panel: in-stock and on-sale toggles (`filter_stock_status`, custom `on_sale` handler) | nabta-core + theme | tested (r1 T-SHOP-01: in-stock + on-sale) | DS | T-SHOP-13 | GA §3; PL §1c |
| F-SHOP-14 | Combined filters, back button restores state, shareable URLs | theme | tested (r1 T-SHOP-01 multi-filter, T-SHOP-04 URLs keep filters; back-button restore not exercised) | n/a | T-SHOP-14 | GA §3 |
| F-SHOP-15 | Applied-filter chips with per-chip removal and clear-all | theme | tested (r1 T-SHOP-02) | DS | T-SHOP-15 | GA §3 chips |
| F-SHOP-16 | Mobile filter sheet (sticky chip bar, focus trap, live `عرض N` count, sort inside) | theme | tested (r1 T-SHOP-08; m2 digits; focus trap not explicitly checked) | DS | T-SHOP-16 | GA §3 mobile |
| F-SHOP-17 | Sub-category / sibling chips row with `aria-current`, dynamic from terms | theme | built (variant: sub-category tiles via [nabta_categories], not sibling chips; demo categories have no children) | DS | T-SHOP-17 | GA §3 chips row |
| F-SHOP-18 | Numbered pagination styled (RTL arrows, `rel` links, filters persist) | WC core + theme | tested (r1 T-SHOP-04: 8/page, page 2 keeps filters) | DS | T-SHOP-18 | decision needed: products-per-page for a 2-page test |
| F-SHOP-19 | Product card (regular): slots markup, clamped title, tabular price, correct image size | theme | tested (round 2: fixed and re-verified, project/verification/round-2.md) | Ref: normal product card | T-SHOP-19 | GA §3 card; `content-product.php` override |
| F-SHOP-20 | Product card (sale): old price, sale price, "you save" chip, sale badge % | theme | tested (round 2: fixed and re-verified, project/verification/round-2.md) | Ref: discounted product card | T-SHOP-20 | GA §3 you-save |
| F-SHOP-21 | Card badges: new arrival, limited quantity, out of stock, illustrative-demo (meta-driven) | nabta-core + theme | built (stock/low/out-of-stock badge, sale band, illustrative chip; no new-arrival badge; r1 V4/V5) | DS | T-SHOP-21 | GA §3 badges; out-of-stock test product = data change |
| F-SHOP-22 | Rating pill on cards with reviews only | WC core + theme | tested (r1 V5 rating row on the product 19 card; hidden without reviews) | DS | T-SHOP-22 | decision needed: labelled demo reviews |
| F-SHOP-23 | Card wishlist heart (TI shortcode slot, SVG icon, toggled state) | TI Wishlist + theme | tested (r1 T-WISH-01) | Ref: product cards | T-SHOP-23 | GA §8 |
| F-SHOP-24 | Card compare button + compare bar/table | plugin: WPC Smart Compare + theme | deferred (compare skipped for v1, PLUGIN-DECISIONS §2 / D11) | DS | T-SHOP-24 | decision needed; RTL to verify in harness |
| F-SHOP-25 | Card AJAX add-to-cart with `aria-busy`, toast, count, drawer | WC core + theme | tested (round 2: fixed and re-verified, project/verification/round-2.md) | DS | T-SHOP-25 | GA §3 actions |
| F-SHOP-26 | Card "select options" CTA for variable products → PDP | WC core + theme | tested (r1 T-SHOP-10/V4 «اختر الخيارات» on variable cards) | DS | T-SHOP-26 | |
| F-SHOP-27 | Card out-of-stock CTA (`أعلمني عند توفره` via core back-in-stock, or disabled state) | WC core + theme | tested (r1 V4: disabled «غير متوفر» state on out-of-stock cards; no card-level notify CTA) | DS | T-SHOP-27 | decision needed (experimental feature) |
| F-SHOP-28 | Inline colour dots on variable-product cards from swatch term meta | nabta-core + theme | not started | DS | T-SHOP-28 | GA §3 dots |
| F-SHOP-29 | No-results state (message, clear filters, popular categories) | theme | tested (r1 T-SHOP-06) | DS | T-SHOP-29 | GA §3 no results |
| F-SHOP-30 | Brand archive page (`product_brand` taxonomy) styled like a category | WC core + theme | built (curl: brand archive H1 + 7 cards, brand facet hidden; not captured in r1) | DS | T-SHOP-30 | brands = data change |
| F-SHOP-31 | Shop/category/search 390 px layout (2-column grid, no overflow) | theme | tested (round 2: fixed and re-verified, project/verification/round-2.md) | DS | T-SHOP-31 | |

## 3. Product page (`F-PROD`)

| ID | Feature | Owner | Status | Visual acceptance | Test id | Gap ref / notes |
|---|---|---|---|---|---|---|
| F-PROD-01 | Layout per the product-page reference (gallery / buy box / content order) | theme | tested (r1 T-PROD-12/V6; p3 CTA emphasis inverted) | Ref: product page v1 | T-PROD-01 | GA §4 |
| F-PROD-02 | Breadcrumb on PDP | WC core + theme | tested (r1 V6 breadcrumb) | Ref: product page v1 | T-PROD-02 | |
| F-PROD-03 | Gallery: thumbnails (keyboard), lightbox, zoom off on touch, RTL via WC RTL CSS | WC core + theme | tested (r1 T-PROD-04) | Ref: product page v1 | T-PROD-03 | GA §4 gallery; depends on F-GLOB-20 |
| F-PROD-04 | Mobile gallery swipe with dots | WC core + theme | tested (r1 T-PROD-04 mobile swipe; dots not confirmed) | DS | T-PROD-04 | |
| F-PROD-05 | Variation image swap on swatch change and restore on reset | WC core + theme | built (core variation image swap kept, thumbnails re-wired after swap; swap not checked in r1; m6 chip at 390) | n/a | T-PROD-05 | product 23 (24 أزرق / 25 أسود) |
| F-PROD-06 | Brand link above the title | WC core + theme | built (variant: brand link in the meta line, not above the title) | Ref: product page v1 | T-PROD-06 | brands = data change |
| F-PROD-07 | Title, price, sale price, "you save" chip | theme | tested (r1 T-PROD-11 sale chip + V6 title/price) | Ref: product page v1 | T-PROD-07 | |
| F-PROD-08 | Rating summary + review-count link near the title (reviews only) | WC core + theme | tested (r1 T-PROD-11 rating row; link only with real reviews) | DS | T-PROD-08 | |
| F-PROD-09 | Colour swatches from term meta (`aria-pressed`, keyboard, native select kept as source of truth) | nabta-core + theme | tested (r1 T-PROD-01) | Ref: product page v1 | T-PROD-09 | decision needed: custom vs GetWooPlugins swatches |
| F-PROD-10 | Variation-dependent price/stock/availability update; reset link | WC core + theme | tested (r1 T-PROD-01; m9 stock wording differs after selection) | n/a | T-PROD-10 | 18,999 / 19,499 |
| F-PROD-11 | Unavailable variation handling (disabled/struck option, message) | WC core + theme | tested (r1 T-PROD-02) | DS | T-PROD-11 | needs a test variable product with one out-of-stock variation (data change) |
| F-PROD-12 | Pre-selection from `attribute_pa_*` query params (shareable variation URL) | WC core + theme | built (WC core behaviour, not verified) | n/a | T-PROD-12 | INFERRED core behaviour — verify |
| F-PROD-13 | Availability text with demo-mode wording toggle (no `تجريبي` when off) | nabta-core | built (nabta-core availability_text never says تجريبي, so no toggle is needed) | DS | T-PROD-13 | GA §4 availability |
| F-PROD-14 | Back-in-stock form on out-of-stock products (core experimental) styled | WC core + theme | tested (r1 T-PROD-03; feature enabled 20:45) | DS | T-PROD-14 | decision needed |
| F-PROD-15 | Quantity stepper (±, min/max/step, keyboard) | theme | tested (r1 V6/T-PROD-11; min/max/keyboard not exercised) | Ref: product page v1 | T-PROD-15 | |
| F-PROD-16 | Add to cart — simple product (qty respected, feedback) | WC core + theme | tested (r1 T-PROD-11) | Ref: product page v1 | T-PROD-16 | |
| F-PROD-17 | Add to cart — variable product (selected variation added) | WC core + theme | tested (r1 T-PROD-01) | Ref: product page v1 | T-PROD-17 | |
| F-PROD-18 | "Buy now" (add + go to checkout) — optional | theme | tested (r1 T-PROD-10; p3 ghost emphasis; buy-now redirect curl-verified) | DS | T-PROD-18 | GA §4 optional |
| F-PROD-19 | Sticky buy bar — desktop (appears after the CTA scrolls out) | theme | not started | DS | T-PROD-19 | |
| F-PROD-20 | Sticky buy bar — mobile, stacked above the bottom nav, not under the WooChat launcher | theme | tested (round 2: fixed and re-verified, project/verification/round-2.md) | DS | T-PROD-20 | coordination with F-GLOB-12, F-CHAT-03 |
| F-PROD-21 | Wishlist button on PDP (TI, stable slot, toggled state) | TI Wishlist + theme | tested (r1 T-WISH-02; TI disables the heart until a variation is chosen) | Ref: product page v1 | T-PROD-21 | |
| F-PROD-22 | Share / copy link with status text (Web Share → clipboard → fallback) | theme | tested (r1 T-PROD-09) | DS | T-PROD-22 | keep existing logic |
| F-PROD-23 | Compare button on PDP | plugin: WPC Smart Compare + theme | deferred (compare skipped for v1, PLUGIN-DECISIONS §2 / D11) | DS | T-PROD-23 | decision needed |
| F-PROD-24 | Service rows (delivery/warranty/returns/COD) from settings, off by default, demo-labelled | nabta-core + theme | built (variant: facts box from the live zone, gateways and returns page; no settings-driven service rows) | DS | T-PROD-24 | no fabricated claims |
| F-PROD-25 | Shipping-info line showing configured methods/costs (no dates) | WC core + theme | tested (r1 V6 facts box backed by zone «مصر») | DS | T-PROD-25 | zone `مصر` = data change |
| F-PROD-26 | Description tab/panel | WC core + theme | tested (r1 T-PROD-05) | Ref: product page v1 | T-PROD-26 | |
| F-PROD-27 | Specifications tab from product attributes (Arabic labels) | WC core + theme | tested (r1 T-PROD-05 specs panel; products without pa_* show weight/dimensions only) | Ref: product page v1 | T-PROD-27 | attributes = data change |
| F-PROD-28 | Box-contents tab from product meta (hidden when empty) | nabta-core + theme | not started | DS | T-PROD-28 | optional |
| F-PROD-29 | Returns tab linking to the published returns policy | nabta-core + theme | built (variant: returns link row in the facts box, not a tab) | DS | T-PROD-29 | depends on F-PAGE-03 |
| F-PROD-30 | Reviews tab: list, summary with histogram, form in Arabic | WC core + theme | tested (r1 T-PROD-06) | DS | T-PROD-30 | locale fix F-GLOB-20 |
| F-PROD-31 | Tabs become accordions ≤ 900 px; keyboard operable | theme | built (variant: scrollable tab row below 900 px, no accordion; keyboard per p5) | DS | T-PROD-31 | |
| F-PROD-32 | Related products (4) + upsells; never an empty skeleton | WC core + theme | tested (r1 T-PROD-07: 3 related, no «عرض الكل» (p3); no upsells configured) | DS | T-PROD-32 | upsells = data change |
| F-PROD-33 | SKU not rendered (not merely hidden); categories/brand meta kept | theme | built (curl: meta line without SKU «غير محدد») | DS | T-PROD-33 | |
| F-PROD-34 | Illustrative-photo note driven by product meta, not IDs | nabta-core + theme | tested (round 2: fixed and re-verified, project/verification/round-2.md) | DS | T-PROD-34 | preservation rule: `صورة توضيحية` labels |
| F-PROD-35 | PDP 390 px layout screenshot (no overflow, bars stacked correctly) | theme | tested (round 2: fixed and re-verified, project/verification/round-2.md) | DS | T-PROD-35 | |

## 4. Cart and mini-cart (`F-CART`)

| ID | Feature | Owner | Status | Visual acceptance | Test id | Gap ref / notes |
|---|---|---|---|---|---|---|
| F-CART-01 | Mini-cart drawer markup/styling (desktop side sheet, mobile full-height) | theme | tested (r1 T-CART-06) | DS | T-CART-01 | GA §5 drawer |
| F-CART-02 | Drawer opens after archive AJAX add-to-cart | theme | tested (round 2: fixed and re-verified, project/verification/round-2.md) | DS | T-CART-02 | |
| F-CART-03 | Drawer opens after PDP add-to-cart (AJAX-ified form or post-redirect notice) | theme | tested (r1 T-PROD-01/11: PDP add opens the drawer via wc-ajax) | DS | T-CART-03 | decision needed |
| F-CART-04 | Drawer quantity ± and remove via Store API (nonce header, server totals) | theme | tested (r1 T-CART-06; uses wc-ajax fragments, not the Store API) | n/a | T-CART-04 | WP §(d) |
| F-CART-05 | Drawer stays in sync with header count and cart page (`wc_fragment_refresh`) | theme | tested (r1 T-CART-01/06 header count sync) | n/a | T-CART-05 | |
| F-CART-06 | Drawer focus management (Escape, focus return), loading state, no duplicate requests | theme | tested (r1 T-CART-06, T-Q-02 keyboard-drawer) | DS | T-CART-06 | |
| F-CART-07 | Header cart count badge with the count in the accessible name | theme | tested (r1 T-CART-01 count sync; accessible name not checked) | DS | T-CART-07 | |
| F-CART-08 | Add-to-cart toast kept as the no-JS/fallback feedback | theme | built (app.js toast on added_to_cart; r1 saw toasts) | DS | T-CART-08 | existing `.nabta-cart-feedback` |
| F-CART-09 | Cart page line items (image, name, variation, price, line total) | WC core + theme | tested (r1 T-CART-07/V1) | Ref: cart reference | T-CART-09 | |
| F-CART-10 | Cart quantity stepper with automatic update (no manual "update cart" step) | WC core + theme | tested (r1 T-CART-01) | Ref: cart reference | T-CART-10 | |
| F-CART-11 | Remove line + undo notice | WC core + theme | tested (r1 T-CART-02; m7 notice placement) | Ref: cart reference | T-CART-11 | |
| F-CART-12 | Totals card (subtotal, shipping, total) with primary CTA | WC core + theme | tested (round 2: fixed and re-verified, project/verification/round-2.md) | Ref: cart reference | T-CART-12 | |
| F-CART-13 | Shipping row/methods in cart for non-virtual items (product 23) | WC core | tested (r1 T-CART-04) | Ref: cart reference | T-CART-13 | zone = data change |
| F-CART-14 | Coupon field: apply valid, reject invalid, reject expired, remove | WC core + nabta-core | tested (r1 T-CART-03) | Ref: cart reference | T-CART-14 | decision needed: re-enable coupons; demo coupons = data change |
| F-CART-15 | Continue-shopping link | theme | tested (r1 V1 «متابعة التسوق») | Ref: cart reference | T-CART-15 | |
| F-CART-16 | Cross-sells below the cart for configured products | WC core + theme | built (woocommerce_after_cart hook wired; no cross-sells configured, data change pending) | DS | T-CART-16 | cross-sells = data change |
| F-CART-17 | Empty-cart state (illustration, copy, CTA) | WC core + theme | tested (r1 T-CART-05; m8 «لا عناصر» chip) | DS | T-CART-17 | |
| F-CART-18 | Empty-cart checkout guard (redirect + notice) | WC core | tested (r1 T-CART-05) | n/a | T-CART-18 | already core; verify |
| F-CART-19 | Guest cart isolation between two browser profiles | WC core | built (WC core sessions; not verified in r1) | n/a | T-CART-19 | |
| F-CART-20 | Cart page 390 px layout | theme | tested (r1 cart-mobile capture, no overflow) | DS | T-CART-20 | |

## 5. Checkout and confirmation (`F-CHK`)

| ID | Feature | Owner | Status | Visual acceptance | Test id | Gap ref / notes |
|---|---|---|---|---|---|---|
| F-CHK-01 | Reduced secure-checkout header (logo, honest trust items, phone, privacy) | theme | deferred (D16/F-GLOB-17: checkout keeps the full header; only auth pages get the minimal shell) | Ref: checkout v1/v2 | T-CHK-01 | |
| F-CHK-02 | One-line checkout footer | theme | deferred (checkout keeps the full footer with the full header, see F-CHK-01) | Ref: checkout v1/v2 | T-CHK-02 | |
| F-CHK-03 | Visual step/stepper presentation around the single-page form | theme | tested (r1 T-CHK-08/V3 stepper) | Ref: checkout v1/v2 | T-CHK-03 | |
| F-CHK-04 | Guest checkout works end to end | WC core | tested (r1 T-CHK-01 order #95) | n/a | T-CHK-04 | |
| F-CHK-05 | Returning-customer login prompt at checkout | WC core + theme | built (login reminder on, rendered as <details>; login from checkout not exercised in r1) | Ref: checkout v1/v2 | T-CHK-05 | decision needed: enable login reminder |
| F-CHK-06 | Create-account checkbox at checkout | WC core + theme | built (signup at checkout on, #createaccount rendered; not exercised in r1) | Ref: checkout v1/v2 | T-CHK-06 | decision needed (with registration) |
| F-CHK-07 | Address fields: order, Egyptian labels/placeholders, `type=tel` phone with pattern | nabta-core | tested (round 2: fixed and re-verified, project/verification/round-2.md) | Ref: checkout v1/v2 | T-CHK-07 | GA §6 address |
| F-CHK-08 | Governorate select (27 states, verbatim array moved to nabta-core) | nabta-core | tested (r1 V2 governorate select) | Ref: checkout v1/v2 | T-CHK-08 | TA §8.4 keep verbatim |
| F-CHK-09 | Country locked to Egypt via real WC options (not a hidden filter) | nabta-core (setup) | built (variant: nabta-core filters allowed/shipping countries; woocommerce_allowed_countries is still «all») | n/a | T-CHK-09 | data change |
| F-CHK-10 | Required-field and format validation messages in Arabic (no `فوترة` prefix) | nabta-core + theme | tested (r1 T-CHK-03) | Ref: checkout v1/v2 | T-CHK-10 | |
| F-CHK-11 | Ship-to-different-address toggle styled and working | WC core + theme | built (toggle rendered; not exercised in r1) | DS | T-CHK-11 | |
| F-CHK-12 | Order notes field (demo wording behind demo mode) | nabta-core + theme | tested (r1 T-CHK-07 customer note stored) | Ref: checkout v1/v2 | T-CHK-12 | |
| F-CHK-13 | Shipping method radio cards (flat rate ± local pickup); switching updates totals | WC core + theme | tested (r1 T-CHK-05) | Ref: checkout v1/v2 | T-CHK-13 | decision needed: pickup |
| F-CHK-14 | Shipping cost included in order review totals; virtual-only cart has no shipping section | WC core | tested (r1 T-CHK-05 totals; virtual-only cart not exercised) | n/a | T-CHK-14 | |
| F-CHK-15 | Order-review rail (items, qty, totals), sticky on desktop | WC core + theme | tested (r1 V2 sticky summary) | Ref: checkout v1/v2 | T-CHK-15 | |
| F-CHK-16 | Coupon entry at checkout | WC core + theme | tested (r1 T-CART-03 checkout coupon states) | Ref: checkout v1/v2 | T-CHK-16 | depends on F-CART-14 |
| F-CHK-17 | Payment box (COD `دفع تجريبي`) styled; description editable | WC core + theme | tested (r1 T-CHK-05 COD tile) | Ref: checkout v1/v2 | T-CHK-17 | other gateways = client setup |
| F-CHK-18 | Privacy/terms text in Arabic linking to published pages (options set by setup) | nabta-core (setup) + theme | tested (round 2: fixed and re-verified, project/verification/round-2.md) | Ref: checkout v1/v2 | T-CHK-18 | decision: terms checkbox on/off |
| F-CHK-19 | Place-order button text (demo mode) + duplicate-submission protection verified | WC core + nabta-core | tested (r1 T-CHK-04; m10 button never disabled) | Ref: checkout v1/v2 | T-CHK-19 | |
| F-CHK-20 | Checkout error state (inline field errors, notice group scrolled into view) | WC core + theme | tested (r1 T-CHK-03) | DS | T-CHK-20 | |
| F-CHK-21 | Thank-you page (number, status, totals, items, addresses, method) | WC core + theme | tested (round 2: fixed and re-verified, project/verification/round-2.md) | DS | T-CHK-21 | demo wording toggle |
| F-CHK-22 | Test order created and labelled; stock effect verified (e.g. variation 24 5→4); order in HPOS admin | WC core | tested (r1 T-CHK-07 stock 22: 19→15, 19: 10→9) | n/a | T-CHK-22 | never delete #34/#35 |
| F-CHK-23 | Order emails captured in Mailpit (customer + admin), modern email template in Arabic | WC core | tested (r1 T-CHK-07 Mailpit; email_improvements on; template look not assessed) | DS | T-CHK-23 | `email_improvements` on |
| F-CHK-24 | Checkout 390 px layout; launcher/bottom nav never cover `#place_order` | theme | tested (r1 T-CHK-02 mobile, T-CHAT-09 place-order never covered) | Ref: checkout v1/v2 | T-CHK-24 | coordination with F-CHAT-03 |

## 6. Account (`F-ACC`)

| ID | Feature | Owner | Status | Visual acceptance | Test id | Gap ref / notes |
|---|---|---|---|---|---|---|
| F-ACC-01 | Login page layout per references (Arabic, two-column) | theme | tested (round 2: fixed and re-verified, project/verification/round-2.md) | Ref: login page v1/v2 | T-ACC-01 | |
| F-ACC-02 | Login with email and with username; redirect back to the intended page | WC core | tested (r1 T-ACC-01 e-mail login; username login and redirect not exercised) | n/a | T-ACC-02 | |
| F-ACC-03 | Login error state in Arabic | WC core + theme | tested (r1 T-ACC-01) | Ref: login page v1/v2 | T-ACC-03 | |
| F-ACC-04 | Password show/hide toggle | WC core + theme | tested (r1 T-ACC-01) | Ref: login page v1/v2 | T-ACC-04 | |
| F-ACC-05 | Remember-me and logout (nonced link) | WC core | tested (r1 T-ACC-06 logout; remember-me not exercised) | n/a | T-ACC-05 | |
| F-ACC-06 | Registration form (enabled by decision), validation, welcome email | WC core + theme | tested (round 2: fixed and re-verified, project/verification/round-2.md) | Ref: login page v1/v2 | T-ACC-06 | decision needed: enable registration, password policy |
| F-ACC-07 | Lost-password request form + email in Mailpit | WC core + theme | tested (r1 T-ACC-03) | DS | T-ACC-07 | |
| F-ACC-08 | Reset-password form via the emailed link; invalid-key error | WC core + theme | built (form rendered via WP-CLI; e-mail link flow and invalid-key error not run) | DS | T-ACC-08 | |
| F-ACC-09 | Account dashboard styled | WC core + theme | tested (r1 auth/account-desktop capture; m5 list bullets) | DS | T-ACC-09 | |
| F-ACC-10 | Account navigation styled (active state) with a wishlist item | WC core + nabta-core + theme | tested (r1 auth capture: icon nav incl. wishlist + stock-notifications; m5 bullets; M6 at 390 → F-ACC-19) | DS | T-ACC-10 | |
| F-ACC-11 | Orders list (cards on mobile, status badges, pagination) | WC core + theme | tested (r1 T-ACC-04; M6 at 390 → F-ACC-19) | DS | T-ACC-11 | |
| F-ACC-12 | Order detail page + order-again | WC core + theme | tested (r1 T-ACC-04 order view; order-again not checked) | DS | T-ACC-12 | |
| F-ACC-13 | Customer isolation: customer A cannot open customer B's order | WC core | built (WC core ownership check; not verified in r1) | n/a | T-ACC-13 | two test customers |
| F-ACC-14 | Addresses overview + edit billing/shipping (governorate select) | WC core + theme | tested (r1 T-ACC-05) | DS | T-ACC-14 | |
| F-ACC-15 | Account details: name/email change | WC core + theme | tested (r1 T-ACC-05 page captured; change not submitted) | DS | T-ACC-15 | |
| F-ACC-16 | Password change with wrong-current-password rejection; strength meter Arabic | WC core + theme | built (WC core form styled; wrong-current-password not exercised) | DS | T-ACC-16 | |
| F-ACC-17 | Public order tracking page (`[woocommerce_order_tracking]`) | WC core + theme | built (curl POST lookup verified; r1 tracking capture clean; lookup not run in the browser) | DS | T-ACC-17 | page = data change |
| F-ACC-18 | Back-in-stock notifications endpoint styled (only if F-PROD-14 adopted) | WC core + theme | built (endpoint listed in the nav with a bell icon; page not captured in r1) | DS | T-ACC-18 | optional |
| F-ACC-19 | Account pages 390 px layout | theme | tested (round 2: fixed and re-verified, project/verification/round-2.md) | DS | T-ACC-19 | |

## 7. Wishlist (`F-WISH`)

| ID | Feature | Owner | Status | Visual acceptance | Test id | Gap ref / notes |
|---|---|---|---|---|---|---|
| F-WISH-01 | TI Wishlist preserved, settings documented (positions, texts, guest timeout) | TI Wishlist | built (TI kept at 2.14.1; settings recorded in inspection/wc-platform.md; r1 T-WISH-01..06) | n/a | T-WISH-01 | brief §6 "preserve and test TI" |
| F-WISH-02 | Guest wishlist persists across reload (cookie) | TI Wishlist | tested (r1 T-WISH-05) | n/a | T-WISH-02 | |
| F-WISH-03 | Logged-in wishlist persists across sessions/browsers | TI Wishlist | built (TI core; logged-in persistence not verified in r1) | n/a | T-WISH-03 | |
| F-WISH-04 | Wishlist page list styled (price, stock, add-to-cart, remove, bulk actions; cards on mobile) | TI Wishlist + theme | tested (r1 T-WISH-04; no bulk actions; mobile card layout not checked) | DS | T-WISH-04 | |
| F-WISH-05 | Add-to-cart from the wishlist (single and all) | TI Wishlist | built (add-to-cart buttons rendered; add not exercised in r1) | n/a | T-WISH-05 | |
| F-WISH-06 | Empty wishlist state styled | TI Wishlist + theme | tested (r1 T-WISH-06) | DS | T-WISH-06 | |
| F-WISH-07 | Header wishlist counter (`[ti_wishlist_products_counter]`) using the configured page URL | TI Wishlist + theme | tested (lead re-check 2026-11-04 after the cart-fragment fix; recheck-wish.mjs) | DS | T-WISH-07 | |
| F-WISH-08 | Arabic translation shipped as `ti-woocommerce-wishlist-ar.mo` (runtime gettext patch removed) | nabta-core | built (nabta-core/languages/ti-woocommerce-wishlist-ar.mo via load_textdomain_mofile; T-GLOB-04) | n/a | T-WISH-08 | TA §2.3 C |
| F-WISH-09 | Wishlist entry in the account menu | nabta-core | built (TI adds the item; nabta-core only removes «downloads»; r1 auth capture shows it) | DS | T-WISH-09 | |
| F-WISH-10 | Wishlist share buttons styled (if enabled) | TI Wishlist + theme | built (ti-wishlist-social.php; hidden for private lists, so invisible in the demo) | DS | T-WISH-10 | |

## 8. Contact and support entry points (`F-SUP`)

| ID | Feature | Owner | Status | Visual acceptance | Test id | Gap ref / notes |
|---|---|---|---|---|---|---|
| F-SUP-01 | Contact page with `[nabta_contact]` form (nonce, server validation, Arabic errors) | nabta-core + theme | built (r1 contact capture clean; submission not exercised) | DS | T-SUP-01 | CF7 blocked by PHP 8.3 (PL §9) |
| F-SUP-02 | Contact-form spam protection (honeypot + time check + rate limit), no external services | nabta-core | built (nonce + honeypot + minimum fill time + 5/hour per-IP transient; class-nabta-contact.php) | n/a | T-SUP-02 | |
| F-SUP-03 | Contact-form mail delivered to Mailpit; optional local storage of submissions | nabta-core | built (wp_mail to the brand contact, Reply-To set; delivery not verified; no local storage of submissions) | n/a | T-SUP-03 | |
| F-SUP-04 | Phone / WhatsApp / email links from brand settings in header, footer, mobile nav | nabta-core + theme | built (header phone/WhatsApp + mobile nav + footer contact block; r1 captures) | DS | T-SUP-04 | hidden when empty |
| F-SUP-05 | Help-centre hub page with tiles to real pages (tracking, returns, FAQ, contact, chat) | theme | not started | DS | T-SUP-05 | no trade-in/points/maintenance tiles |
| F-SUP-06 | Branches list page from settings — optional, low priority | nabta-core + theme | not started | DS | T-SUP-06 | decision needed |
| F-SUP-07 | Support entry points reachable from the footer and the account area | theme | built (footer-help menu: tracking/FAQ/contact; no dedicated support link inside the account area) | DS | T-SUP-07 | |

## 9. FAQ, about and policy pages (`F-PAGE`)

| ID | Feature | Owner | Status | Visual acceptance | Test id | Gap ref / notes |
|---|---|---|---|---|---|---|
| F-PAGE-01 | `page.php` / generic content template styled (headings, lists, tables, blocks) | theme | built (page.php + content.css; r1 privacy/returns/terms captures clean) | DS | T-PAGE-01 | TA §1.3 missing templates |
| F-PAGE-02 | Privacy policy page in Arabic, published, set as the WC privacy page, demo-labelled | nabta-core (setup) | built (page #3 published in Arabic, wp_page_for_privacy_policy=3; r1 capture) | DS | T-PAGE-02 | data change |
| F-PAGE-03 | Returns/exchange policy page in Arabic, published, linked from footer + PDP | nabta-core (setup) | built (page #9 published; footer-help menu + PDP facts link; r1 capture) | DS | T-PAGE-03 | data change |
| F-PAGE-04 | Terms and conditions page in Arabic, published (WC terms page option by decision) | nabta-core (setup) | tested (r1 T-CHK-03 terms checkbox; page #54 = woocommerce_terms_page_id) | DS | T-PAGE-04 | data change |
| F-PAGE-05 | FAQ page with accordion component (core Accordion or `[nabta_faq]`), topic chips, demo Q&A | nabta-core + theme | built (native <details name> accordion from the FAQ page; no topic chips or JSON-LD; r1 capture) | DS | T-PAGE-05 | optional FAQ JSON-LD |
| F-PAGE-06 | About page with demo content | nabta-core (setup) + theme | built (page #49; r1 about capture clean) | DS | T-PAGE-06 | data change |
| F-PAGE-07 | English "Sample Page" unpublished (never deleted) and English drafts replaced, logged | nabta-core (setup) | built (sample-page #2 is a draft; logged PROGRESS 19:30 / D15) | n/a | T-PAGE-07 | preservation rule |
| F-PAGE-08 | All policy/about/FAQ pages reachable from footer menus | theme | built (footer-help menu lists all 7 pages; r1 captures) | DS | T-PAGE-08 | |

## 10. 404, no-results and empty states (`F-STATE`)

| ID | Feature | Owner | Status | Visual acceptance | Test id | Gap ref / notes |
|---|---|---|---|---|---|---|
| F-STATE-01 | 404 page with `<h1>`, Arabic `<title>`, search form, category links | theme | tested (r1 404 capture: h1 + search form; no category links) | DS | T-STATE-01 | TA §7.1 |
| F-STATE-02 | Product search no-results state | theme | tested (r1 T-SHOP-06) | DS | T-STATE-02 | = F-SHOP-29 |
| F-STATE-03 | Over-filtered category empty state with clear-filters link | theme | tested (r1 T-SHOP-06 reset link; curl ?min_price=50000 empty state) | DS | T-STATE-03 | |
| F-STATE-04 | Empty cart state | WC core + theme | tested (r1 T-CART-05) | DS | T-STATE-04 | = F-CART-17 |
| F-STATE-05 | Empty wishlist state | TI Wishlist + theme | tested (r1 T-WISH-06) | DS | T-STATE-05 | = F-WISH-06 |
| F-STATE-06 | Empty orders list / no addresses states in the account | WC core + theme | built (templates have empty states; not captured in r1, customer-a has orders) | DS | T-STATE-06 | |
| F-STATE-07 | Checkout validation error state | WC core + theme | tested (r1 T-CHK-03) | DS | T-STATE-07 | = F-CHK-20 |
| F-STATE-08 | Unavailable variation / out-of-stock product states | WC core + theme | tested (r1 T-PROD-02/03) | DS | T-STATE-08 | = F-PROD-11/14 |
| F-STATE-09 | Loading states: drawer, typeahead, filter apply, checkout update (skeletons must resolve) | theme | built (busy states seen in r1 T-CART-01/T-SHOP-08; no dedicated test) | DS | T-STATE-09 | RY anti-pattern |
| F-STATE-10 | WC notices (error / info / success) styled consistently | theme | tested (r1 captures; m7 notices stack on the cart page) | DS | T-STATE-10 | WP §(a) notices |
| F-STATE-11 | Success feedback: added to cart, coupon applied, wishlist saved, form sent | theme | tested (r1 T-PROD-09, T-CART-03, T-WISH-01 feedback) | DS | T-STATE-11 | |
| F-STATE-12 | Keyboard focus visible on every interactive element; focus order sensible | theme | tested (r1 T-Q-02) | DS | T-STATE-12 | TA §7.1 strengths kept |
| F-STATE-13 | Reduced-motion behaviour for every animated component | theme | tested (r1 T-Q-03) | n/a | T-STATE-13 | |
| F-STATE-14 | Non-product search (`/?s=` without `post_type`) and blog templates render sanely | theme | built (single.php/archive.php/comments.php; /?s= without post_type falls to index.php) | DS | T-STATE-14 | `search.php`, `single.php` missing today |

## 11. Global header, footer, menus and foundations (`F-GLOB`)

| ID | Feature | Owner | Status | Visual acceptance | Test id | Gap ref / notes |
|---|---|---|---|---|---|---|
| F-GLOB-01 | One design-token system (`:root` tokens, logical properties only, 3 breakpoints), single built CSS | theme | built | DS | T-GLOB-01 | TA §8.2 |
| F-GLOB-02 | Typography system chosen from the typography lab, licensed, WOFF2 self-hosted, preloaded | theme | built | DS | T-GLOB-02 | `inspection/typography-research.md` |
| F-GLOB-03 | One icon family as an inline SVG sprite (Dashicons removed) | theme | built | DS | T-GLOB-03 | |
| F-GLOB-04 | Header: logo (text or image from settings), search, actions, cart count, wishlist count | nabta-core + theme | tested (round 2: fixed and re-verified, project/verification/round-2.md) | DS | T-GLOB-04 | |
| F-GLOB-05 | Sticky header behaviour (desktop and mobile) without layout jump | theme | built | DS | T-GLOB-05 | |
| F-GLOB-06 | Primary menu location created, menu assigned (data change), walker + term fallback | WC core + theme | built | DS | T-GLOB-06 | |
| F-GLOB-07 | Mega menu for categories with children/brands; graceful plain dropdown otherwise; keyboard/Escape | theme | built | DS | T-GLOB-07 | |
| F-GLOB-08 | Header product search form (placeholder from settings) | theme | built (placeholder is a translated string, not a setting) | DS | T-GLOB-08 | |
| F-GLOB-09 | Phone / support link in the header from settings | nabta-core + theme | built | DS | T-GLOB-09 | |
| F-GLOB-10 | Promo/announcement strip (shared with F-HOME-04) on all pages or home only (setting) | nabta-core + theme | built (all pages; on/off setting only) | DS | T-GLOB-10 | |
| F-GLOB-11 | Mobile category/navigation sheet (focus trap, Escape, no-JS fallback) | theme | built (native <dialog>; needs JS) | DS | T-GLOB-11 | |
| F-GLOB-12 | Mobile bottom navigation bar (home / categories / support / cart / account) with safe-area insets | theme | built | DS | T-GLOB-12 | decision needed: bottom bar vs hamburger-only |
| F-GLOB-13 | Footer link columns from 2–3 footer menu locations (data change) | WC core + theme | built | DS | T-GLOB-13 | |
| F-GLOB-14 | Footer contact block + social icons from settings (hidden when empty) | nabta-core + theme | built | DS | T-GLOB-14 | |
| F-GLOB-15 | Footer payment-method list from enabled gateways only | theme | built | DS | T-GLOB-15 | honest: COD only today |
| F-GLOB-16 | Footer brand block, tagline and copyright from settings | nabta-core + theme | built | DS | T-GLOB-16 | |
| F-GLOB-17 | Reduced header/footer on checkout (and optionally login) | theme | built (auth pages minimal; checkout keeps the full header per D16) | Ref: checkout v1/v2 | T-GLOB-17 | = F-CHK-01/02 |
| F-GLOB-18 | Skip link targets `<main>`; landmarks; 44 px targets; focus rings — preserved from the current theme | theme | built | n/a | T-GLOB-18 | TA §7.1 |
| F-GLOB-19 | Favicon/site icon, `theme-color`, basic Open Graph from brand settings | nabta-core + theme | built (inc/seo.php OG tags + favicon fallback; site icon media #91; theme-color) | n/a | T-GLOB-19 | TA §1.3 none today |
| F-GLOB-20 | Site language set to `ar` (`WPLANG`), `locale`/`language_attributes` filters removed; WC + TI RTL stylesheets load | nabta-core (setup) | built | n/a | T-GLOB-20 | TA §0.1; re-check cart/checkout/account after switch |
| F-GLOB-21 | Curated translation overrides (≤30, domain-scoped) replace the 150+ runtime map; demo wording behind demo mode | nabta-core | built | n/a | T-GLOB-21 | TA §2.3 |
| F-GLOB-22 | Arabic-strings QA: no English UI strings on any rendered page (grep + visual), one currency form `ج.م`, one numeral system | theme + nabta-core | tested (round 2: fixed and re-verified, project/verification/round-2.md) | n/a | T-GLOB-22 | GA §10 hygiene |
| F-GLOB-23 | Commerce rules moved out of the theme (coupons, countries, currency symbol, states, privacy text, availability wording) | nabta-core | built | n/a | T-GLOB-23 | TA §6; theme switch does not change checkout behaviour |
| F-GLOB-24 | Theme works with the plugin deactivated (fallback brand values, nav from terms, no fatal) | theme | built (fallbacks written; deactivation never tested) | DS | T-GLOB-24 | TA §8.1 |
| F-GLOB-25 | Performance: ≤ 3 theme stylesheets, correct image sizes, no unused fonts, fragments only where needed; repeatable measurement recorded | theme | tested (r1 T-Q-05: 236–242 KB CSS over 13–16 links, m16 cart/checkout scripts 523 KB) | n/a | T-GLOB-25 | TA §7.2; no invented scores |
| F-GLOB-26 | Zero console errors / PHP notices on main pages (harness + debug log) | theme + nabta-core | tested (round 2: fixed and re-verified, project/verification/round-2.md) | n/a | T-GLOB-26 | |
| F-GLOB-27 | Responsive screenshots (1440 / 390) of home, shop, category, search, product, cart, checkout, account, wishlist, contact, FAQ, 404 | theme | built (fail round 1: M6, M7 at 390; r1 captured 30 pages at 1440/390) | DS | T-GLOB-27 | evidence in `TEST-RESULTS.md` |
| F-GLOB-28 | Theme metadata: `style.css` header (license, requires), `screenshot.png`, `readme.txt`, `theme.json` minimal | theme | built (style.css header, screenshot.png, readme.txt, theme.json present) | n/a | T-GLOB-28 | TA §1.1 |
| F-GLOB-29 | Motion system: consistent timing/easing tokens for menus, drawers, gallery, feedback; no scroll-reveal spam | theme | built | DS | T-GLOB-29 | brief Part 2 §6 |

## 12. WooChat support (`F-CHAT`)

Rows restate the brief's minimum integration (Part 1 §7, Part 3) and the recovered intent; the detailed capability-by-capability requirements matrix (planned / existing / integration work / verification) lives in `WOOCHAT-INTEGRATION.md`, which is built from `inspection/woochat-*.md`. Nothing below asserts what the current WooChat code already does.

| ID | Feature | Owner | Status | Visual acceptance | Test id | Gap ref / notes |
|---|---|---|---|---|---|---|
| F-CHAT-01 | WooChat copy under `wp-content/plugins/woochat` (source at `F:\Dev\projects\WooCHAT-plugin` read-only), activated, version recorded | WooChat | built (copy activated 20:40; version 1.0.1 recorded in WOOCHAT-INTEGRATION §0.2) | n/a | T-CHAT-01 | D2 |
| F-CHAT-02 | Requirements matrix: planned capability / existing implementation / integration work / verification status | docs (`WOOCHAT-INTEGRATION.md`) | built (WOOCHAT-INTEGRATION §2 matrix with FIXED/IMPL/DEFERRED/OPEN statuses) | n/a | T-CHAT-02 | Part 3 |
| F-CHAT-03 | Floating launcher: polished, design-system styled, configurable position; never covers checkout controls or the mobile bottom nav | WooChat + theme | tested (round 2: fixed and re-verified, project/verification/round-2.md) | DS | T-CHAT-03 | coordination with F-GLOB-12, F-PROD-20, F-CHK-24 |
| F-CHAT-04 | Conditional display rules (pages, logged-in state, business hours) | WooChat | built (show_on all/products/categories + exclude_page_ids; no logged-in or hours rule; no form field for excludes) | DS | T-CHAT-04 | |
| F-CHAT-05 | Support panel responsive and accessible (focus trap, Escape, labels, RTL) | WooChat + theme | tested (r1 T-CHAT-01 focus, T-CHAT-09 mobile sheet) | DS | T-CHAT-05 | |
| F-CHAT-06 | Guest conversation: start, send text, persists across reload | WooChat | tested (r1 T-CHAT-01) | n/a | T-CHAT-06 | |
| F-CHAT-07 | Logged-in conversation with ownership checks; guest → login continuity | WooChat | tested (r1 T-CHAT-07; m17 merged row keeps the guest name) | n/a | T-CHAT-07 | |
| F-CHAT-08 | Optional name/email capture for guests | WooChat | tested (r1 T-CHAT-01 guest prompt) | DS | T-CHAT-08 | |
| F-CHAT-09 | Active conversation / history / new-conversation behaviour | WooChat | built (REST-verified; history/new-conversation UI not captured in r1) | DS | T-CHAT-09 | |
| F-CHAT-10 | Agent inbox: list, status filters, search, sorting | WooChat | tested (r1 T-CHAT-03; search matches the last message only) | DS (admin) | T-CHAT-10 | |
| F-CHAT-11 | Agent reply from a separate authenticated session; customer sees it without reload | WooChat | tested (r1 T-CHAT-04) | n/a | T-CHAT-11 | |
| F-CHAT-12 | Unread indicators (customer and agent sides) | WooChat | tested (r1 T-CHAT-04; m15 plural aria-label; theme bottom-nav dot not wired) | DS | T-CHAT-12 | |
| F-CHAT-13 | Typing / read receipts | WooChat | tested (typing TTL 20 s; round 2 partial, lead extended the flag beyond the 15 s heartbeat) | DS | T-CHAT-13 | recovered intent; verify existing |
| F-CHAT-14 | Online / offline / business-hours state with an honest offline message | WooChat | tested (round 2: fixed and re-verified, project/verification/round-2.md) | DS | T-CHAT-14 | |
| F-CHAT-15 | Conversation states Open / Pending Close / Waiting for Customer / Closed | WooChat | tested (r1 T-CHAT-05; m20 agent close skips pending_close) | DS | T-CHAT-15 | |
| F-CHAT-16 | Customer close request, reopen and rating | WooChat | tested (r1 T-CHAT-05 close/rating/reopen; m20) | DS | T-CHAT-16 | |
| F-CHAT-17 | Assignment, first-response indicator, private notes, quick replies in the inbox | WooChat | tested (r1 T-CHAT-03 quick replies; assignment/notes/first-response REST-verified only) | DS (admin) | T-CHAT-17 | |
| F-CHAT-18 | Product/page context attached to conversations | WooChat | tested (r1 T-CHAT-03 thread context) | DS | T-CHAT-18 | |
| F-CHAT-19 | Authorized order context (HPOS-safe `wc_get_orders`, only the customer's own orders) | WooChat | tested (round 2: fixed and re-verified, project/verification/round-2.md) | DS | T-CHAT-19 | WP §(f) |
| F-CHAT-20 | Private notes never reach customer-facing APIs | WooChat | built (REST suite: notes hidden from customer GET and totals; not re-checked in r1) | n/a | T-CHAT-20 | |
| F-CHAT-21 | Images/files: type/size validation and authorization (if uploads enabled) | WooChat | built (REST-verified MIME/size/extension checks; upload not exercised in r1) | n/a | T-CHAT-21 | |
| F-CHAT-22 | Guest token security, rate limits, input sanitization, output escaping on custom endpoints | WooChat | built (REST suite + r1 T-CHAT-02 403s; T-Q-06 code review not run) | n/a | T-CHAT-22 | security review |
| F-CHAT-23 | Shop-manager/agent permissions; customers cannot reach agent endpoints | WooChat | built (REST-verified: sessions/list 401 for guests, capability filter; not re-checked in r1) | n/a | T-CHAT-23 | |
| F-CHAT-24 | Bounded polling/Heartbeat with backoff and reduced work when tab/widget inactive | WooChat | built (4 s/20 s/10 min bounds in woochatData; r1 T-CHAT-12 not run) | n/a | T-CHAT-24 | |
| F-CHAT-25 | Browser notification permission requested only via an intentional user action; no Web Push claims without tests | WooChat | built (push off and inert; delivery deferred, WOOCHAT-INTEGRATION §6) | n/a | T-CHAT-25 | |
| F-CHAT-26 | AI optional and disabled by default; no provider keys in browser code; human takeover respected | WooChat | built (ai_enabled 0, key never sent to JS, human replies only) | n/a | T-CHAT-26 | |
| F-CHAT-27 | Rebrandable settings: appearance, greeting, hours, contact, position | WooChat | built (settings seeded + nabta_brand filters; r1 admin capture; m14 colour field narrow) | DS | T-CHAT-27 | brief §8 |
| F-CHAT-28 | Arabic/English strings and full RTL in widget and inbox | WooChat | built (316/316 .mo, logical-property RTL; r1 chat captures; m15 plural) | DS | T-CHAT-28 | |
| F-CHAT-29 | Isolation: two different customers cannot see each other's conversations | WooChat | tested (r1 T-CHAT-02) | n/a | T-CHAT-29 | |
| F-CHAT-30 | Theme switch does not destroy conversations (data stored by the plugin) | WooChat | built (plugin-owned tables; r1 T-CHAT-11 not run) | n/a | T-CHAT-30 | |
| F-CHAT-31 | Retention / export / deletion controls appropriate to the implementation | WooChat | deferred (lifecycle cron, exporter/eraser, CSV export; WOOCHAT-INTEGRATION §6) | n/a | T-CHAT-31 | |
| F-CHAT-32 | Error states (network failure, closed conversation) handled visibly | WooChat + theme | tested (r1 T-CHAT-05 closed notice; network-failure retry not exercised) | DS | T-CHAT-32 | |
| F-CHAT-33 | Every planned capability documented as implemented / deferred / blocked | docs (`WOOCHAT-INTEGRATION.md`) | built (WOOCHAT-INTEGRATION §2 + §6) | n/a | T-CHAT-33 | |

## 13. Rebranding configuration (`F-BRAND`)

| ID | Feature | Owner | Status | Visual acceptance | Test id | Gap ref / notes |
|---|---|---|---|---|---|---|
| F-BRAND-01 | Settings page (Arabic labels) under `nabta-core` with defaults equal to the current نَبْضة copy | nabta-core | built (admin labels in English) | DS (admin) | T-BRAND-01 | TA §8.3 |
| F-BRAND-02 | Store name and tagline | nabta-core | built | n/a | T-BRAND-02 | |
| F-BRAND-03 | Logo image (with text fallback) and site icon/favicon | nabta-core + theme | built (site icon media #91 + theme favicon fallback) | DS | T-BRAND-03 | |
| F-BRAND-04 | Palette: brand colours injected as CSS custom properties (no CSS edits to rebrand) | nabta-core + theme | built | DS | T-BRAND-04 | |
| F-BRAND-05 | Arabic font choice from the bundled, licensed set | nabta-core + theme | built (fixed Alexandria + Mada) | DS | T-BRAND-05 | |
| F-BRAND-06 | Contact details (phone, WhatsApp, email, address) | nabta-core | built | n/a | T-BRAND-06 | |
| F-BRAND-07 | Social links | nabta-core | built | n/a | T-BRAND-07 | |
| F-BRAND-08 | Header/topbar items and search placeholder | nabta-core | built | n/a | T-BRAND-08 | |
| F-BRAND-09 | Footer lines; footer/primary menus are WP menus | nabta-core + WC core | built | n/a | T-BRAND-09 | |
| F-BRAND-10 | Homepage banners (hero slides, promo banners) | nabta-core | built | n/a | T-BRAND-10 | |
| F-BRAND-11 | Homepage product collections (which categories/types feed each section) | nabta-core | built (shortcode attributes on the homepage) | n/a | T-BRAND-11 | |
| F-BRAND-12 | Service rows / trust tiles / why-us copy | nabta-core | built | n/a | T-BRAND-12 | honest defaults |
| F-BRAND-13 | Support widget appearance, greeting, hours, contact (WooChat settings, linked from the brand page) | WooChat | built (setup woochat step seeds Arabic texts/hours/quick replies; brand colour and title flow through the WooChat bridge filters; Nabta → Tools links to the WooChat settings and inbox) | n/a | T-BRAND-13 | = F-CHAT-27 |
| F-BRAND-14 | Demo-mode toggle controlling all `تجريبي` wording and the demo notice | nabta-core | built | n/a | T-BRAND-14 | |
| F-BRAND-15 | No brand strings, phone numbers or product IDs in templates (automated grep of theme + plugin) | theme + nabta-core | tested (grep over theme + plugin: only colour defaults, comments and the --demo catalogue text; REBRANDING-AND-HANDOFF §7) | n/a | T-BRAND-15 | brief §8 |
| F-BRAND-16 | Second-brand configuration on a disposable clone proves rebranding needs no template edits | docs + nabta-core | tested (clone «تك هاوس» on 127.0.0.1:8090 rebranded without template edits; REBRANDING-AND-HANDOFF §7; screenshots after the browser round) | DS | T-BRAND-16 | brief §8 "if feasible" |

## 14. Setup, export and handoff procedures (`F-SETUP`)

| ID | Feature | Owner | Status | Visual acceptance | Test id | Gap ref / notes |
|---|---|---|---|---|---|---|
| F-SETUP-01 | Recoverable checkpoint before each risky edit (outside the web root) | docs | built | n/a | T-SETUP-01 | D3 baseline exists |
| F-SETUP-02 | Idempotent `wp nabta setup`: languages (`ar` core/WC/TI), WC options (currency, country, countries, privacy texts, coupons) | nabta-core (WP-CLI) | built | n/a | T-SETUP-02 | TA §8.3 |
| F-SETUP-03 | Idempotent pages by slug (shop/cart/checkout/account/wishlist/policies/about/FAQ/contact/tracking) with WC page options | nabta-core (WP-CLI) | built | n/a | T-SETUP-03 | never duplicates |
| F-SETUP-04 | Idempotent menus (primary + footer) created and assigned | nabta-core (WP-CLI) | built | n/a | T-SETUP-04 | |
| F-SETUP-05 | Idempotent shipping zone `مصر` (+ methods) and demo coupons | nabta-core (WP-CLI) | built | n/a | T-SETUP-05 | decisions needed |
| F-SETUP-06 | Idempotent catalog enrichment: term thumbnails, brands, attributes, `_nabta_illustrative` meta, swatch term meta, upsells/cross-sells; products 15–23 never deleted | nabta-core (WP-CLI) | built (swatches via settings map; no upsells/cross-sells) | n/a | T-SETUP-06 | |
| F-SETUP-07 | Re-running setup twice produces no duplicate pages/menus/terms/coupons (verified by dump-state diff) | nabta-core (WP-CLI) | tested (setup rerun on the demo and on the clone: every step reports present; pages protected by `_nabta_setup_hash`, D21) | n/a | T-SETUP-07 | |
| F-SETUP-08 | Every data change logged in `PROGRESS.md` with reversal | docs | built | n/a | T-SETUP-08 | CLAUDE.md rule |
| F-SETUP-09 | Client export procedure: files + DB from a separate clone; excludes credentials, local URLs where appropriate, customer/order data, support transcripts, logs, test artifacts | docs (`REBRANDING-AND-HANDOFF.md`) | tested (pack grep clean of users/customers/orders/keys; import on the clone; REBRANDING-AND-HANDOFF §4/§7) | n/a | T-SETUP-09 | never sanitize the dev site itself |
| F-SETUP-10 | Domain replacement, permalinks, media paths and environment setup documented | docs | built (REBRANDING-AND-HANDOFF §4 and §7: different URL, media re-imported by filename, permalinks flushed by setup) | n/a | T-SETUP-10 | |
| F-SETUP-11 | "Disable demo payment before launch" and production prerequisites (gateways, DNS, SMTP, shipping accounts, legal review) documented | docs | built (REBRANDING-AND-HANDOFF §6) | n/a | T-SETUP-11 | brief §11 |
| F-SETUP-12 | Licensing/notices for fonts, images, plugins, adopted components recorded; third-party notices preserved | docs (`ASSET-SOURCES.md`, `PLUGIN-DECISIONS.md`) | built | n/a | T-SETUP-12 | |
| F-SETUP-13 | `PLUGIN-DECISIONS.md` rows for every evaluated/installed plugin (source, version, purpose, licence, limits, compatibility test) | docs | built | n/a | T-SETUP-13 | PL §0 |
| F-SETUP-14 | `TEST-RESULTS.md` with evidence per test id, test order ids and expected stock effects | docs | built (A foundations + round-1 rows merged; round-2 re-verification pending) | n/a | T-SETUP-14 | |
| F-SETUP-15 | `CLAUDE.md` pointer and `DESIGN.md` rewrite kept current | docs | built (CLAUDE.md pointer current; DESIGN.md still the 2026-11-02 old-theme version, rewrite pending) | n/a | T-SETUP-15 | |

---

## Row counts (initial)

HOME 16 · SHOP 31 · PROD 35 · CART 20 · CHK 24 · ACC 19 · WISH 10 · SUP 7 · PAGE 8 · STATE 14 · GLOB 29 · CHAT 33 · BRAND 16 · SETUP 15 = **277 rows, all `not started`**.

Open decisions blocking specific rows (confirm in `MASTER-BRIEF.md` decisions log): registration + checkout signup (F-ACC-06, F-CHK-05/06); coupons (F-CART-14, F-CHK-16); shipping zone + pickup (F-CART-13, F-CHK-13, F-PROD-25); brands/attributes/thumbnails/test products (F-SHOP-10/12/21/30, F-PROD-06/11/27); compare plugin (F-SHOP-24, F-PROD-23); drawer approach + PDP AJAX (F-CART-03); swatches approach (F-PROD-09); back-in-stock (F-PROD-14, F-SHOP-27, F-ACC-18); pagination test setting (F-SHOP-18); demo reviews (F-SHOP-22, F-PROD-08); bottom nav (F-GLOB-12); locale switch timing (F-GLOB-20); branches page (F-SUP-06).
