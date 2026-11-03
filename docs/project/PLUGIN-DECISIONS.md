# PLUGIN-DECISIONS — what runs on the starter and why

Decided 2026-11-03 by the lead after `inspection/plugin-landscape.md`, `inspection/components-research.md`, `inspection/wc-platform.md` and `GAP-ANALYSIS.md` §13. Evidence (versions, dates, licences, size, PHP/WP/WC requirements) is quoted from those reports; nothing below was re-verified by installing a plugin on the demo. Every row names its compatibility basis so a reseller can re-check before shipping.

Environment the decisions are made for: WordPress 7.1.4, WooCommerce 11.2.1 (HPOS enabled, classic shortcode cart/checkout/my-account, blocks not used on storefront pages), PHP 8.2.29, MySQL 8.4, nginx (Local), Arabic RTL storefront.

## 1. Principle

Core first, then the two plugins already installed, then short custom code inside `nabta-core` or the theme, and only then a new plugin. A new plugin earns its place only when it is maintained (release within 12 months), declares WooCommerce HPOS compatibility, has a licence a reseller can redistribute, does not bundle an analytics/upsell SDK that phones home, and renders correctly in RTL in the local browser harness. **Result: zero new plugins in the first release.** Named fallbacks exist for each custom component in case custom work proves unreliable.

## 2. Decisions by capability

| Capability | Decision | Owner | Basis / evidence | Fallback (not installed) |
|---|---|---|---|---|
| Catalogue filters (price, attributes, stock, on-sale, brand) | Core query vars (`min_price`, `max_price`, `filter_{attr}`, `rating_filter`, `filter_stock_status`, `orderby`) rendered by a theme filter panel (desktop rail + mobile sheet + applied chips), page reload on apply; `nabta-core` adds an on-sale filter handler | theme + nabta-core + WC core | `class-wc-query.php` handles these vars on classic archives (wc-platform §query vars); Product Filters block forces full reload on classic themes anyway (`ProductFilters.php:59-64`) so a block instance buys nothing | Filter Everything 1.9.8 (3.17 MB, AJAX, RTL undocumented) |
| Brands | Core WooCommerce Brands taxonomy (`product_brand`, core since 9.6) with term logos; brand row shortcode styled by the theme | WC core + nabta-core | `class-wc-brands.php` widgets/shortcodes present in 11.2.1 | none needed |
| Search suggestions | Custom typeahead on the header form calling Store API `GET /wc/store/v1/products?search=` (public, read-only), debounced, keyboard-navigable, 3-character minimum | theme | Store API routes verified in source (wc-platform §Store API) | Advanced Woo Search 3.74 (480 KB, no Freemius); FiboSearch free rejected (Freemius SDK, index engine Pro-only, RTL undocumented) |
| Mini-cart drawer | Custom drawer fed by WooCommerce cart fragments (`woocommerce_add_to_cart_fragments`, keeps the default `div.widget_shopping_cart_content` key so `cart-fragments.js` trusts its cache), quantity/removal via `wc-ajax` endpoints already used by `cart.js`; opens on `added_to_cart` | theme + nabta-core | fragments contract documented in wc-platform; avoids Store API nonce lifecycle risk on a classic theme | WPC Fly Cart 6.3.1 (311 KB, RTL stated, WC 11.2) |
| Variation swatches (colour on product 23, capacity on new test product) | Custom: `nabta-core` term meta (`nabta_swatch_color`) + theme JS that proxies to the core variation `<select>`, keeping core price/stock/image updates intact | nabta-core + theme | core `wc-visual` swatches are experimental, block-theme-only and UI-disabled on classic themes (`FeaturesController.php:882-883`) | Variation Swatches for WooCommerce (GetWooPlugins) 2.6.2, 175 KB, RTL + HPOS stated |
| Wishlist | Keep TI WooCommerce Wishlist 2.14.1 (installed, tested up to WC 11.2.1); theme restyles its button/table; `nabta-core` ships `ti-woocommerce-wishlist-ar.po/.mo` so the gettext patches leave the theme | TI Wishlist + nabta-core + theme | installed and current (wc-platform §TI) | none |
| Product compare | **Skip for the first release.** Neither reference store needs it for the pitch (Dubai Phone has none); the only free candidate adds an unverified-RTL plugin | docs (optional add-on) | WPC Smart Compare 6.7.0 (264 KB, 70k+ installs) is the named option if a buyer asks | WPC Smart Compare |
| Quick view | Skip (product page is one click away; cards already carry price, stock, add-to-cart) | — | — | WPC Smart Quick View |
| Contact form | Custom `[nabta_contact]` form in `nabta-core`: nonce, honeypot, minimum-time check, server validation, `wp_mail` to the brand contact address (captured by Mailpit locally), success/error notices in Arabic | nabta-core + theme | Contact Form 7 6.2.4.1 requires PHP 8.3 (site runs 8.2.29) so it cannot be installed; the historic honeypot add-on is now a 5.6 MB Freemius bundle | Forminator (11.4 MB) if a drag-and-drop builder is demanded |
| FAQ | Native `<details name="faq">` accordion (exclusive accordion is Baseline since Sept 2024) authored in page content, styled by the theme; no block CSS needed | theme | components-research §accordion | core Accordion block (WP 7.0+) |
| Order tracking | Core `[woocommerce_order_tracking]` shortcode on a new page | WC core + theme | `class-wc-shortcode-order-tracking.php` | none |
| Reviews | Core reviews with rating; review row hidden when count is 0; labelled demo reviews only | WC core + theme | — | — |
| Back in stock | Core "Customer stock notifications" (experimental, enabled) used for the out-of-stock CTA "أعلمني عند توفره"; documented as experimental in the handoff | WC core + theme | `woocommerce_customer_stock_notifications_allow_signups=yes` observed | none |
| Live chat / support | WooChat copy in `wp-content/plugins/woochat` (standalone, see WOOCHAT-INTEGRATION.md); WhatsApp deep link is a settings-driven optional footer/launcher secondary link | WooChat + nabta-core | brief requirement | none |
| Email | Local Mailpit captures `wp_mail`; no SMTP plugin | — | verified earlier (M0) | WP Mail SMTP only on a real host |
| Carousel / slider | CSS scroll-snap rails with buttons (hero, product rails); no JS carousel library | theme | components-research §carousels | Embla 8.6.0 (MIT, needs hand-written ARIA) |
| Gallery / lightbox | Keep WooCommerce flexslider + PhotoSwipe 4.1.3 (bundled, already RTL-aware), restyled and translated | WC core + theme | wc-platform §gallery | PhotoSwipe 5 later swap |
| Icons | Lucide 1.67.0 (ISC) subset compiled into an inline SVG sprite printed at `wp_body_open`; directional icons mirrored by a PHP helper in RTL | theme | 33-icon subset measured at 5,951 B (1,755 B gzip) vs 85 KB Dashicons today; Remix rejected for its custom licence file | Tabler 3.50.0 (MIT, same grammar) |
| Dialogs / drawers / popovers | Native `<dialog>` + `popover` with `@starting-style` transitions and a JS backdrop-click fallback; no library | theme | Baseline status in components-research | — |
| Motion | CSS only; duration/easing token scale; `prefers-reduced-motion` honoured; `jQuery.fx.off` set under reduced motion for WooCommerce scrolls | theme | components-research §motion | Motion mini (MIT, 3.2 kB) |
| Fonts | Self-hosted Alexandria (display, prices) + Mada (text), SIL OFL 1.1, WOFF2 variable files with OFL.txt beside them | theme | `inspection/typography-research.md` + rendered lab `tools/fonts-lab/out/` | IBM Plex Sans Arabic (OFL, RFN "Plex") |
| Payments / installments / BNPL | Cash on delivery only (gateway already enabled as demo). No installment, bank-offer or wallet UI; documented as external integrations a buyer must contract (Paymob, Fawry, valU, Souhoola) | docs | brief: no fabricated commercial claims | — |
| Analytics / order attribution | Keep WooCommerce order attribution enabled (default) but note in the handoff that it loads `sourcebuster` on every page; a reseller may disable it under WooCommerce → Settings → Advanced → Features | WC core | wc-platform §assets | — |

## 3. Installed plugin inventory after this project

| Plugin | Version | Role | Licence | Notes |
|---|---|---|---|---|
| WooCommerce | 11.2.1 | commerce | GPLv3 | HPOS on; classic templates |
| TI WooCommerce Wishlist | 2.14.1 | wishlist | GPLv3 | Arabic `.mo` supplied by nabta-core |
| nabta-core (new, custom) | 1.0.0 | brand settings, Egyptian localisation, commerce rules, shortcodes, translations, setup CLI, export | GPLv2+ (ours) | presentation-free; survives theme switch |
| WooChat (copy, custom) | see WOOCHAT-INTEGRATION.md | live support | per source project | fixed and branded in M6 |

No other plugin is installed. Plugins rejected in research, with the blocking reason, are listed in `inspection/plugin-landscape.md` §0.

## 4. Licence notes for resale

- WooCommerce and TI Wishlist are GPL; redistributing them with the starter is permitted but they are better installed fresh by the setup command (`wp nabta setup` records required versions).
- Lucide icons: ISC licence, attribution kept in `wp-content/themes/nabta/assets/icons/LICENSE`.
- Alexandria and Mada: SIL OFL 1.1, `OFL.txt` shipped beside each font file; the fonts are not renamed or sold alone.
- Product photography: Pexels licence (see `ASSET-SOURCES.md`); a buyer replaces them with their own catalogue photos.
- WooChat: licence of the source project applies to the copy; its own licence scaffold (settings "License" section) is non-functional and documented as such.
