# Components research: icons, carousels, lightbox, dialogs, motion, notices, accordions/tabs, form validation, component collections, Arabic/RTL concerns

Inspector: components-research subagent. Date: 2026-11-03.
Scope: desk research for the نَبْضة Arabic RTL WooCommerce classic theme (WP 7.1.4 / WooCommerce 11.2.1, theme `nabta-demo`, test browser Chrome 156). No browser tool was used. Facts are tagged **OBSERVED** (read from a local file, an npm tarball extracted in the scratchpad, a registry/API response, or a fetched official page) or **INFERRED** (my judgement, or widely documented behaviour I could not re-verify in this session). Sizes are bytes unless stated. npm "unpacked" sizes are the whole package on disk, not the delivered payload; bundlephobia figures are the minified ESM entry (+gzip).

Local paths referenced:
- Theme: `D:\local-sites\store-demo-1\app\public\wp-content\themes\nabta-demo\`
- WooCommerce: `D:\local-sites\store-demo-1\app\public\wp-content\plugins\woocommerce\`
- Icon packages extracted for measurement (scratchpad, untrusted downloads, not part of the project): `C:\Users\<user>\AppData\Local\Temp\claude\D--local-sites\1f3113b0-2339-4784-aa01-f14542600842\scratchpad\pkgs\`
- Measuring script: `...\scratchpad\scripts\measure-icons.mjs`

---

## 0. Executive summary and recommendations

| Area | Recommendation | Why |
|---|---|---|
| Icons | **Lucide** (ISC) delivered as an **inline SVG sprite printed once at `wp_body_open`** plus a PHP helper `nabta_icon()` that outputs `<svg><use href="#nb-…"></svg>`; Tabler as the equal runner-up | Full 33-icon subset measured at **5,951 B (1,755 B gzip)** vs the **85,136 B** Dashicons CSS+woff2 the theme loads today (`functions.php:11`). Lucide and Tabler share the same 24px/2px/round grammar, so swapping between them later is a build-script change |
| Carousel | **No library on the storefront.** Use CSS scroll-snap rows for product rails (home page) and keep WooCommerce's own Flexslider product gallery (already `rtl => is_rtl()`). If a JS carousel is ever required: **Embla** (6.9 kB gz, `direction: 'rtl'`) with hand-written ARIA, or **Splide** if built-in a11y matters more than size | Keen Slider (last release 2023-07) and Splide (2022-09) are stale; Swiper is 20.5 kB gz core and brings its own CSS |
| Lightbox | **Keep core gallery + bundled PhotoSwipe 4.1.3 for now**; restyle/translate it through the existing WooCommerce template and filters. Replacing with PhotoSwipe 5 is a contained follow-up (remove `wc-product-gallery-lightbox`, enqueue PS5 ESM, init on `.woocommerce-product-gallery__wrapper a`) | PS4 is 2019 code but is wired, localized and HPOS-irrelevant; PS5 has `trapFocus`/`returnFocus` but no RTL option either, so the win is moderate |
| Dialogs/drawers | Native `<dialog>` + `showModal()` for mini-cart drawer / filters / WooChat panel; `popover` for menus and tooltips; `@starting-style` + `transition-behavior: allow-discrete` for enter/exit | All Baseline (popover Jan 2025, `@starting-style` Aug 2024). `closedby` is Chrome/Firefox only (no Safari) → ship a JS backdrop-click fallback. Invoker commands (`commandfor`) are Baseline only since Dec 2025 → treat as enhancement |
| Motion | **CSS only** (transitions, keyframes, `@starting-style`, scroll-snap, `linear()` springs where available). No GSAP/anime/Motion for the theme; if a JS animation primitive is ever needed, **Motion "mini" `animate()` (3.2 kB)** | Timing scale and reduced-motion rules below; the theme already has a reduced-motion kill switch (`retail.css:7`) that should be refined |
| Notices/toasts | Keep the existing `role="status" aria-live="polite"` region (`storefront.php:14`) and make it the single toast channel; never auto-dismiss faster than ~8 s, pause on hover/focus, never move focus | WAI-ARIA APG alert pattern + Roselli's toast guidance; WooCommerce's own notices already use `role="alert"` (errors/success) and `role="status"` (info) |
| Accordion/tabs | `<details name="…">` exclusive accordions (Baseline Sept 2024) for filters/FAQ/mobile nav; keep WooCommerce's product tabs (already `role="tablist"/"tab"/"tabpanel"` + `aria-selected`) and only add arrow-key handling if Woo's JS lacks it | Zero-JS accordion; `::details-content` animation is Baseline Sept 2025 |
| Checkout validation | Style WooCommerce's own hooks: `.form-row.woocommerce-invalid`, `aria-invalid`, `.checkout-inline-error-message`, `.woocommerce-NoticeGroup-checkout`; add `scroll-margin-top` for the sticky header; don't re-implement validation | WooCommerce 11.2.1's `checkout.js` already validates on blur, adds `aria-describedby`, prepends an error group, scrolls to it and focuses it |
| Component collections | **None.** Hand-written CSS with design tokens. Optionally copy a few Open Props token values (easings/shadows) by value | Flowbite/daisyUI need Tailwind 4; Pico restyles every element and will fight WooCommerce's form/table CSS; Web Awesome/Shoelace are shadow-DOM web components (ar translation exists, but wrong tool for PHP templates) |
| Arabic/RTL | Logical properties everywhere, `<bdi>`/`dir="auto"` for model names/SKUs (prices already come wrapped in `<bdi>` by `wc_price()`), ASCII digits, no `letter-spacing` on Arabic, no `text-rendering: optimizeLegibility` on body, mirror only directional icons via `:dir(rtl)` | Details in §10 |

---

## 1. Icon families

### 1.1 What I measured (OBSERVED)

I `npm pack`ed each package into an isolated scratchpad directory and ran a Node script that (a) checks every needed icon name exists, (b) sums the raw SVG bytes, (c) builds a `<symbol>` sprite from the subset and gzips it. The subset: search, cart, heart, user, menu, close, chevron ×4, filter, star, share, phone, mail, map-pin, truck, shield(-check), refresh, check, alert, minus, plus, trash, eye, lock, message-circle, send, paperclip, image, arrow-left, arrow-right (32 icons; Lucide run included both `funnel` and the `filter` alias = 33).

| Set | Version / release date | License (OBSERVED from package LICENSE) | Icons in set | Grammar (OBSERVED from SVG roots) | Subset found | Subset sprite bytes / gzip |
|---|---|---|---|---|---|---|
| **Lucide** `lucide-static` | **1.67.0, 2026-11-03** (GitHub release) | ISC, © 2026 Lucide Icons and Contributors | 2,296 | 24×24, `fill="none" stroke="currentColor" stroke-width="2"`, round caps/joins, attributes on the **root `<svg>`** | 33/33 | **5,951 / 1,755** |
| **Tabler** `@tabler/icons` | **3.50.0, 2026-10-27** | MIT, © 2020-2026 Paweł Kuna | 5,203 outline (+ filled set) | 24×24, same root-level stroke attributes as Lucide, each file starts with an invisible `<path stroke="none" d="M0 0h24v24H0z" fill="none"/>` bounding path | 32/32 | **7,029 / 1,457** |
| **Phosphor** `@phosphor-icons/core` | **2.1.1, npm 2024-03-29** (GitHub release v2.0.8, 2024-02-01) | MIT, © 2023 Phosphor Icons | 1,512 × 6 weights (thin/light/regular/bold/fill/duotone) | **256×256, `fill="currentColor"` filled outlines** (weights are baked in; stroke-width cannot be changed with CSS) | 32/32 | 11,296 / 3,912 |
| **Heroicons** `heroicons` | **2.2.0, 2024-11-18** | MIT, © Tailwind Labs | 324 per style (24/outline, 24/solid, 20/solid, 16/solid) | 24×24, root `stroke-width="1.5" stroke="currentColor" fill="none"`, caps/joins on each `<path>`, root carries `aria-hidden="true" data-slot="icon"` | 32/32 | 8,971 / 2,624 |
| **Remix Icon** `remixicon` | **4.9.1, 2026-01-29** | **See §1.3: NOT Apache-2.0 any more** | 3,229 (line + fill pairs, nested category folders) | 24×24, `fill="currentColor"` filled paths (no strokes) | 32/32 | 12,991 / 4,759 |
| **Iconoir** `iconoir` | **7.12.1, 2026-08-12** | MIT, © 2021 Luca Burgio | 1,383 regular (+ solid) | 24×24, root `stroke-width="1.5" fill="none"`, `stroke="currentColor"` on **each path** | 32/32 | 12,909 / 3,267 |

Source URLs: https://github.com/lucide-icons/lucide · https://github.com/tabler/tabler-icons · https://github.com/phosphor-icons/core · https://github.com/tailwindlabs/heroicons · https://github.com/Remix-Design/RemixIcon · https://github.com/iconoir-icons/iconoir (release data from `api.github.com/repos/*/releases/latest` and `registry.npmjs.org`).

Stroke-consistency notes (OBSERVED roots + published design guides found via search: Lucide "24px canvas, 2px stroke, round joins/caps"; Tabler "24×24 canvas, 2px centered stroke, round joins/caps"; Heroicons "24px outline at 1.5px"):
- Lucide and Tabler are interchangeable in weight (2 px on 24). Tabler has ~2.3× more icons (useful for e-commerce specifics: `truck-delivery`, `credit-card`, `barcode`, `building-store`), Lucide has the cleaner, more consistent shapes and ships `icon-nodes.json` (a JSON map `name → [[tag, attrs], …]`), which is the easiest input for a PHP-side sprite generator. Tabler ships the equivalent `tabler-nodes-outline.json`.
- Heroicons/Iconoir are 1.5 px: lighter, reads well at 20–24 px on white but thinner at 16 px over the brand blue header. Heroicons' subset is small (324) and the last release is two years old (Nov 2024).
- Phosphor and Remix are **filled-path** families: no CSS stroke control, larger path data (3–4.7 kB gz for the subset vs 1.5–1.8 kB), but Phosphor's six weights let you pair `regular` for UI with `fill` for active states (e.g. wishlist heart) without a second family. Phosphor's last release was March 2024.
- Remix is stylistically closest to the "retail marketplace" look in the reference screenshots (dense, neutral, line/fill pairs), but see the license finding.

### 1.2 Licensing and attribution (OBSERVED from the LICENSE files in the tarballs)
- **ISC (Lucide)** and **MIT (Tabler, Phosphor, Heroicons, Iconoir)**: permissive; the only obligation is to keep the copyright + permission notice with copies of the software. For a resellable theme: ship the notice in `nabta-demo/licenses/` (or a `readme.txt` "Third-party assets" section). No visible attribution on the storefront is required. Lucide's ISC file also states the Feather heritage implicitly by the "fork" wording in the README; include the full LICENSE text as-is.
- **Remix Icon 4.9.1**: `package.json` still says `"license": "Apache-2.0"` (line 21), **but the shipped `License` file is "Remix Icon License v1.0 – January 2026"** (custom, 7,198 B; identical SHA in the GitHub repo). Key terms: commercial use allowed, attribution optional, **prohibits selling the icons as a standalone pack or a competing icon library, and prohibits using an icon as a logo/brand mark**; explicitly permits "Website or app templates that include Icons as UI elements". A resellable WooCommerce theme is in the permitted class, but the mismatch between `package.json` and the license file is a due-diligence flag for a product you resell → not recommended as the primary set.

### 1.3 Recommended delivery: inline sprite + PHP helper (INFERRED design, OBSERVED inputs)

Why inline, not an external `sprite.svg` + `<use href="file.svg#id">`: an inline sprite of ~33 symbols is **~6 kB raw / ~1.7 kB gz**, avoids a second request, is cache-independent and makes `currentColor`, hover transitions and `:dir(rtl)` mirroring trivial. (Tabler's full `tabler-sprite.svg` is 2,209,041 B and Lucide's `sprite.svg` 556,394 B — never ship a full sprite; the Lucide README itself warns the static package "is not recommended … for svg sprites … for web pages" unless you subset.)

Build-time step (scratch Node script, run once per icon change, output committed to the theme): read `icon-nodes.json` (Lucide) or `tabler-nodes-outline.json`, pick the subset, write `nabta-demo/inc/icons.php` returning an array `['search' => '<path d="…"/><path …/>', …]`. No npm at runtime.

Runtime (compact one-line PHP in the theme's style):

```php
function nabta_icon($name,$a=[]){ $logical=['chevron-start'=>is_rtl()?'chevron-right':'chevron-left','chevron-end'=>is_rtl()?'chevron-left':'chevron-right','arrow-start'=>is_rtl()?'arrow-right':'arrow-left','arrow-end'=>is_rtl()?'arrow-left':'arrow-right']; $id=$logical[$name]??$name; $label=isset($a['label'])?' role="img" aria-label="'.esc_attr($a['label']).'"':' aria-hidden="true"'; $size=(int)($a['size']??24); return '<svg class="nb-icon nb-icon-'.esc_attr($id).(empty($a['class'])?'':' '.esc_attr($a['class'])).'" width="'.$size.'" height="'.$size.'" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" focusable="false"'.$label.'><use href="#nb-'.esc_attr($id).'"/></svg>'; }
add_action('wp_body_open',function(){ $icons=include get_theme_file_path('inc/icons.php'); echo '<svg xmlns="http://www.w3.org/2000/svg" hidden aria-hidden="true">'; foreach($icons as $k=>$body) echo '<symbol id="nb-'.esc_attr($k).'" viewBox="0 0 24 24">'.$body.'</symbol>'; echo '</svg>'; });
```

Important mechanical details:
- For Lucide/Tabler the stroke attributes live on the **root** `<svg>`, so the `<use>` host must carry `fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"` (this is exactly why Tabler publishes a separate `tabler-sprite-nostroke.svg`, 2,120,590 B, for `<use>`). For Heroicons/Iconoir the caps/joins are on the paths, the host needs `stroke-width="1.5"`.
- `hidden` on the sprite `<svg>` keeps it out of layout; `<symbol>` content still renders through `<use>` (Chrome, Firefox, Safari all fine for same-document references).
- Decorative icons: `aria-hidden="true" focusable="false"` and the visible/`aria-label` text on the button (the header already does this with Dashicons: `header.php:6-9`). Meaningful stand-alone icons: `role="img" aria-label="…"`.
- `focusable="false"` is for legacy IE; harmless.
- Stroke width can be tuned per context with CSS (`.nb-icon{stroke-width:1.75}`) because the attribute is on the host — a real advantage of stroke families over Phosphor/Remix.
- `wp_body_open` is required for `<use href="#id">` to resolve before the header renders; `header.php` must call `wp_body_open()` (check during implementation).

RTL mirroring rules (INFERRED, consistent with Material/Apple HIG guidance, not re-fetched):
- **Mirror**: arrow-left/right, chevron-left/right, "back"/"forward", send/paper-plane, reply/undo/redo, list-indent, text-align left/right, log-in/log-out, external-link, progress/"next step" arrows, `message-circle` tail (optional).
- **Do not mirror**: search (handle direction is conventional), check, close/x, menu, filter/funnel, star, heart, cart, user, phone, mail, map-pin, truck, shield, refresh/rotate (clockwise is universal), clock, media playback, trash, eye, lock, paperclip, image, plus/minus, share, social logos, and anything containing Latin letters or numbers.
- Implement with logical names in the helper (`chevron-start`/`chevron-end`) so templates never mention left/right; as a CSS safety net: `.nb-icon.is-dir:dir(rtl){transform:scaleX(-1)}` (`:dir()` is Baseline widely available since 2026-06-07; OBSERVED on web-features explorer: Chrome 120, Firefox 49, Safari 16.4).

Recommendation: **Lucide**; Tabler if the team wants the wider catalogue. Either way, remove `wp_enqueue_style('dashicons')` from `functions.php:11` once no `dashicons-*` class remains (`nabta_icon()` in `storefront.php:9` and the mobile nav `arrow-down-alt2` in `header.php:9` are the current users).

---

## 2. Lightweight carousels with RTL

| Library | Version / date | License | Size (bundlephobia min / gz) | RTL | a11y | Notes |
|---|---|---|---|---|---|---|
| **Embla** https://www.embla-carousel.com · https://github.com/davidjerleke/embla-carousel | 8.6.0, 2025-04-04 | MIT | **16,868 / 6,914** | `direction: 'rtl'` option (added v4.1.0; the HTML must also carry `dir="rtl"`) | **None built in**: no roles, no keyboard, no live region — maintainers' position in issue #53 is that a11y is user-land. You write `role="region" aria-roledescription="carousel"`, button labels, arrow-key handler | Plugin model (autoplay, class-names, fade, auto-height, auto-scroll). The official docs pages for `/api/options/` and `/plugins/` returned 404 to WebFetch today; the option facts come from search snippets of the docs — treat the exact option wording as unverified |
| **Swiper** https://swiperjs.com · https://github.com/nolimits4web/swiper | 14.4.0, 2026-10-30 | MIT | 67,089 / 20,499 (core ESM; bundle with all modules + CSS is larger) | OBSERVED in `shared/swiper-core.mjs`: `rtl: el.dir.toLowerCase() === 'rtl' \|\| elementStyle(el, 'direction') === 'rtl'`, then `classList.add('swiper-rtl')` — so `dir="rtl"` on `<html>` is enough | A11y module **enabled by default** (`a11y.enabled: true`, prev/next messages configurable in Arabic); Keyboard module is opt-in (`keyboard.enabled`) | Heaviest, most "batteries included"; needs its CSS; Swiper Element (web component) exists |
| **Keen Slider** https://keen-slider.io · https://github.com/rcbyr/keen-slider | 6.8.6, **2023-07-05** | MIT | 14,232 / 5,878 | `rtl: true` option ("Changes the direction in which the slides are positioned… Default is false") | None documented | Stale (3+ years without a release); skip |
| **Splide** https://splidejs.com · https://github.com/Splidejs/splide | 4.1.4 (npm) / v4.1.3 GitHub, **2022-09-24** | MIT | 39,270 / 15,808 (README claims 29 kB / 12 kB gz) | `direction: 'ltr' \| 'rtl' \| 'ttb'` option | Best built-in: `role`, `label`/`labelledby`, `live` region, `slideFocus`, `paginationKeyboard`, `i18n` strings (translate to Arabic), "no Lighthouse errors" | Mature and complete but unmaintained since 2022; still works |

Recommendation (INFERRED): the storefront doesn't need a JS carousel. Home-page product rails and category chips are better as **CSS scroll-snap rows** (`overflow-inline: auto; scroll-snap-type: inline mandatory; scroll-padding-inline` — all logical, so RTL is automatic; Chrome 156 shipped `scroll-snap-type: pair` and the `overflow` single-axis extension, OBSERVED on chromestatus release notes 156, but you don't need them). Add two `<button>`s that call `scrollBy({left: ±width})` with the sign flipped under `:dir(rtl)` (or use `scrollIntoView` on the next card so direction is handled by the browser). The product gallery stays on WooCommerce's Flexslider (see §3). If a hero slider is demanded: Embla + hand-written ARIA (smallest, maintained) or Splide (ARIA ready, i18n, but stale).

---

## 3. Lightbox: PhotoSwipe 5 vs WooCommerce's bundled PhotoSwipe 4

OBSERVED (WooCommerce 11.2.1):
- `assets/js/photoswipe/photoswipe.min.js` header: `PhotoSwipe - v4.1.3 - 2019-01-08` (MIT, © Dmitry Semenov).
- `includes/class-wc-frontend-scripts.php:345-357, 432-441` register `wc-photoswipe`, `wc-photoswipe-ui-default`, `photoswipe` + `photoswipe-default-skin` CSS; `:536-538` enqueue them and hook `woocommerce_photoswipe` to `wp_footer` **only when `get_theme_support('wc-product-gallery-lightbox')`** is true.
- `:639-651` Flexslider options already include `'rtl' => is_rtl()`, `animationLoop => false` ("Breaks photoswipe pagination if true"), filterable via `woocommerce_single_product_carousel_options`; `:655-664` PhotoSwipe options (`shareEl: false`, `history: false`, animations 0) filterable via `woocommerce_single_product_photoswipe_options`; `:653-654` zoom via `woocommerce_single_product_zoom_enabled/options`.
- `templates/single-product/photoswipe.php:23-50`: `role="dialog" aria-modal="true"`, all buttons have translatable `aria-label`s (Close (Esc), Zoom in/out, Toggle fullscreen, Share, Previous (arrow left), Next (arrow right)) — these are covered by the installed official Arabic `.po`.
- Theme `functions.php:3` adds `wc-product-gallery-zoom` and `wc-product-gallery-slider`; `:15` adds `wc-product-gallery-lightbox`. `product.js:3` already patches thumbnail keyboard access and zeroes Flexslider `animationSpeed` under reduced motion.

PhotoSwipe 5 (OBSERVED from registry/docs): 5.4.4, 2024-05-24, MIT, 59,126 / 16,958 gz (bundlephobia), **ESM-only** (UMD only in the repo's `dist/umd/`), requires image dimensions (`data-pswp-width/height`), options `trapFocus: true`, `returnFocus: true`, `arrowKeys: true`, `escKey: true`, `closeOnVerticalDrag`, `pinchToClose`, i18n `closeTitle/zoomTitle/arrowPrevTitle/arrowNextTitle/errorMsg/indexIndicatorSep`. **No RTL/direction option** in the documented options; arrow keys are physical (Left = prev) in both v4 and v5 (search results confirm the long-standing complaint; v5 didn't add a direction switch). Since physical arrow keys map to physical screen direction, this is acceptable UX in RTL as long as the on-screen arrow buttons are also placed physically (they are).

Recommendation (INFERRED):
1. **Keep the core gallery** (Flexslider + zoom + PhotoSwipe 4). It's RTL-aware, localized, keyboard-patched by `product.js`, and swapping it would mean re-implementing variation-image switching (`wc_variation_form` swaps the main image through the gallery).
2. Restyle PS4 in the theme CSS (`.pswp__button` icons via the new sprite, Arabic captions, hide `--fs`/`--share` buttons) and set `woocommerce_single_product_photoswipe_options` → `closeOnScroll:false, bgOpacity:.92, loop:false`.
3. If PS5 is wanted later: `remove_theme_support('wc-product-gallery-lightbox')` in an `after_setup_theme` hook at priority > 10, enqueue `photoswipe-lightbox.esm.js` with `type="module"` (WP 6.5+ script modules API: `wp_register_script_module`), init with `gallery: '.woocommerce-product-gallery__wrapper', children: 'a', trapFocus: true, returnFocus: true` and Arabic titles. Images must expose width/height (WooCommerce's `wc_get_gallery_image_html()` already outputs `data-large_image_width/height`; map them to `data-pswp-width/height` via the `woocommerce_single_product_image_thumbnail_html` filter). Cost: ~17 kB gz extra and two more files to maintain for a modest a11y gain.

---

## 4. Dialogs and drawers: native `<dialog>` and `popover`

Baseline facts (OBSERVED on MDN + web-features explorer, versions as published there):

| Feature | Baseline status | Chrome | Firefox | Safari / iOS |
|---|---|---|---|---|
| `<dialog>` + `showModal()` | Widely available (since March 2022) | — | — | — |
| `popover` attribute / `:popover-open` / `::backdrop` | Newly available since 2025-01-27 | 116 | 125 | 17 / **iOS 18.3** |
| `@starting-style` (+ `transition-behavior: allow-discrete`, `overlay`) | Newly available since 2024-08-06 | 117 | 129 | 17.5 |
| `<dialog closedby="any\|closerequest\|none">` + `requestClose()` | **Limited** (blocked by Safari) | 134 | 141 | **not supported** |
| Invoker commands (`<button command="show-modal" commandfor="id">`) | Newly available since **2025-12-12** | 135 | 144 | 26.2 |
| CSS anchor positioning | **Limited**: web-features lists Chrome/Edge/Firefox as *not supported* (open bugs; Chrome's shipped implementation is partial) and Safari 27 (2026-09-14) as the only full one | — | — | 27 |
| `scrollbar-gutter` | Newly available since 2024-12-11 | 94 | 97 | 18.2 |
| `:dir()` | Widely available since 2026-06-07 | 120 | 49 | 16.4 |

Chrome 156 (the test browser) went stable on 2026-10-20 (OBSERVED via search) and ships everything above except full anchor positioning; its new CSS items (`random()`, `:navigation-source`, `scroll-snap-type: pair`, single-axis `overflow … clip`) are irrelevant here.

Recommended pattern (INFERRED, built only from the Baseline rows above):
- **Modal things** (mini-cart drawer, mobile filters drawer, WooChat panel on mobile, "added to cart" confirmation if ever modal): `<dialog class="drawer" aria-labelledby="…">` opened with `dialog.showModal()`. You get for free: top layer, `::backdrop`, background `inert`, Esc closes (fires `cancel`), focus moves to the first focusable (or the element with `autofocus` — MDN recommends putting `autofocus` on the close button or the element the user will interact with first; never `tabindex` on the dialog itself), and focus returns to the invoker on close. Tab stays inside because everything else is inert — no custom focus trap needed.
- **Backdrop click to close**: progressive: add `closedby="any"` (Chrome/Firefox honour it; Safari ignores it) **and** a 4-line fallback `dialog.addEventListener('click', e => { if (e.target === dialog) dialog.close(); })` with `.drawer{padding:0}` + an inner wrapper so the dialog box itself never equals `e.target` for content clicks.
- **Non-modal things** (account menu, "sort by" menu, tooltips, cart peek): `popover` (`auto` = light dismiss on outside click/Esc; `hint` for hover tooltips). Position with CSS logical insets relative to a `position: relative` parent; **don't** depend on anchor positioning yet.
- **Enter/exit animation**: `.drawer{transition:translate .3s var(--ease-out), overlay .3s allow-discrete, display .3s allow-discrete} .drawer:not([open]){translate:var(--drawer-off) 0} @starting-style{.drawer[open]{translate:var(--drawer-off) 0}}` with `--drawer-off: 100%` and `.drawer:dir(rtl){--drawer-off:-100%}` — so a drawer anchored to `inset-inline-start` slides in from the start edge in both directions. Fade `::backdrop` the same way. `@starting-style` must come after the base rule (same specificity).
- **Scroll locking**: `body:has(dialog:modal){overflow:hidden}` (`:has()` is Baseline 2023), plus `html{scrollbar-gutter:stable}` so locking doesn't shift the layout; add `overscroll-behavior:contain` on the drawer's scrolling panel so wheel/touch doesn't chain to the page.
- **Invoker commands**: nice-to-have `<button commandfor="cart-drawer" command="show-modal">` (works in Chrome 156), but keep the `click` listener for Safari < 26.2 / Firefox < 144 for now; revisit in 12 months.
- WooChat (the support widget): same rules; its launcher is a `<button aria-expanded>`, the panel is a non-modal `popover="manual"` on desktop (so the page stays usable) and a `<dialog>` modal on narrow screens.

Reference: WAI-ARIA APG modal dialog pattern (fetched): Tab wraps inside, Esc closes, focus to an appropriate element on open, "focus returns to the element that invoked the dialog" on close; use `aria-modal="true"` only when interaction outside is truly prevented — exactly what `showModal()` provides.

---

## 5. Motion: CSS vs Motion vs GSAP vs anime.js

| Candidate | Version / date | License (verified) | Size | Fit |
|---|---|---|---|---|
| **CSS only** (transitions, keyframes, `@starting-style`, `linear()` easing, scroll-snap, `animation-timeline` where supported) | — | — | 0 | Everything this theme needs: hover/press states, drawer slide, toast slide, skeletons, accordion open, badge pulse |
| **Motion** https://motion.dev · npm `motion` | 14.9.0 (registry); GitHub releases endpoint 404 | **MIT** for the library; "Motion+" (visual editor, extras) is a paid tier (OBSERVED on motion.dev) | docs: **`animate()` mini 3.2 kB, hybrid 22 kB**; whole `motion` package entry 175,572 / 59,212 gz on bundlephobia (that entry includes React bindings — don't judge it by that). CDN ESM available | The only JS option worth considering: `import { animate } from "motion/mini"` wraps WAAPI with springs; use for sequenced add-to-cart fly or count-up if ever needed |
| **GSAP** https://gsap.com · npm `gsap` | 3.15.0, 2026-04-13 | **"Standard 'no charge' license"** since Webflow acquired GSAP: free for commercial use ("Can I really use GSAP in commercial projects without paying anything? Yes, really!"), all plugins included; restriction: not for building tools that compete with Webflow's no-code animation builders; "AI-generated code is not a Prohibited Use". **Not OSI open source** (proprietary grant) | 70,605 / 27,350 gz core | Overkill; also a licence a theme buyer would have to read — skip |
| **anime.js** https://animejs.com · npm `animejs` | 4.5.0, 2026-06-22 | MIT (README) | 117,314 / 40,512 gz (v4 is tree-shakeable; real cost lower) | No reason to prefer it over Motion mini |

Recommendation (INFERRED): **no animation library**. Keep all motion in CSS with a token scale; if a JS primitive becomes necessary, Motion mini (MIT, ~3 kB) via a local copy in the theme (not a CDN — the CLAUDE.md harness runs offline-ish and resellers shouldn't depend on jsDelivr).

Timing/easing scale (tokens for `style.css` `:root`; INFERRED, aligned with common design-system values):

```css
--dur-1:100ms; /* hover colour, focus ring */
--dur-2:160ms; /* press, toggle, chip select */
--dur-3:240ms; /* dropdown/popover, toast in, accordion */
--dur-4:320ms; /* drawer/dialog, page-level reveal */
--dur-5:500ms; /* skeleton shimmer cycle base, hero image fade */
--ease-out:cubic-bezier(.2,.8,.2,1);   /* entrances: fast start, soft landing */
--ease-in:cubic-bezier(.4,0,1,1);      /* exits, shorter duration than entrance */
--ease-standard:cubic-bezier(.4,0,.2,1); /* movement that both starts and ends on screen */
--ease-spring:linear(0,.6 10%,.9 25%,1.05 45%,.98 65%,1); /* add-to-cart badge bump; `linear()` is Baseline 2023 (not re-verified today) — provide --ease-out as fallback */
```
Rules: exits are ~70 % of the entrance duration; nothing user-blocking over 320 ms; transform/opacity only (no `height`/`top` animations); `will-change` only on the drawer during open.

`prefers-reduced-motion` (OBSERVED today): `retail.css:7` applies a global `*{transition-duration:.01ms!important;animation-duration:.01ms!important;…}`, `home.css:5` and `upgrade.css:49` add local overrides, `product.js:3` zeroes Flexslider speed. Recommendation: keep one global rule, but make it *reduce* rather than *remove*: keep opacity fades at `--dur-2`, kill transforms/parallax/auto-scroll/shimmer, set `scroll-behavior:auto`. Note jQuery `animate()` used by WooCommerce for scroll-to-notice (`woocommerce.js:102-110`, 1000 ms) ignores CSS — add `if (matchMedia('(prefers-reduced-motion: reduce)').matches) jQuery.fx.off = true;` in the theme's storefront script.

---

## 6. Toast / notice patterns with `aria-live`

OBSERVED:
- Theme already prints a persistent region: `storefront.php:14` → `<div class="nabta-cart-feedback" role="status" aria-live="polite"><span class="feedback-text"></span><a>عرض السلة</a><button aria-label="إغلاق إشعار السلة">…` — this is the right shape (region exists at render time).
- WooCommerce notice templates: `templates/notices/error.php:28` `<ul class="woocommerce-error" role="alert">`, `success.php:29` `role="alert"`, `notice.php:29` `role="status"`. Checkout errors are focused after injection (`checkout.js:1142-1146` focuses `.woocommerce-error[tabindex="-1"]`).

Guidance (fetched): APG alert pattern — `role="alert"` is implicitly assertive, "alerts do not affect keyboard focus", auto-disappearing alerts risk WCAG 2.2.3/2.2.4 violations; Roselli — prefer `role="status"` (polite + atomic) for generic updates, the live region "must exist on the page at render", and consider a persistent notification area rather than ephemeral toasts.

Recommendation (INFERRED):
- One toast channel = the existing `.nabta-cart-feedback` region. Fill `.feedback-text` with text (not just a class change) so it is announced; clear it ~100 ms before re-announcing the same message.
- Trigger from WooCommerce's jQuery events: `added_to_cart`, `removed_from_cart`, `wc_fragments_refreshed`, `updated_wc_div`, `checkout_error`. The Arabic copy stays in the theme (e.g. "تمت إضافة المنتج إلى السلة").
- Timing: visible ≥ 8 s, pause the timer on `mouseenter`/`focusin`, always dismissible by the close button and Esc (when focused). Never move focus into the toast. Position `inset-inline-end`/`inset-block-end` with logical properties so it sits bottom-start in RTL as expected.
- Keep WooCommerce's inline `role="alert"` lists for form/checkout errors (they are the persistent record); don't duplicate them as toasts.

---

## 7. Accessible accordion / tabs

Accordion (OBSERVED baselines): `<details name="group">` exclusive accordion — Newly available since 2024-09-03 (Chrome 120, Firefox 130, Safari 17.2); `::details-content` — Newly available since 2025-09-16 (Chrome 131, Firefox 143, Safari 18.4); `interpolate-size`/`calc-size()` for height:auto animation — Chrome 129 only. MDN: `<details>` has implicit `role=group`, the contents become the accessible description of `<summary>`; no custom `role` allowed.
- Use native `<details>`/`<summary>` for: mobile category nav (already `header.php:9`), shop filters, FAQ/returns info on the product page, order details on My Account. Style `summary{list-style:none}` + a chevron icon from the sprite rotated with `details[open] > summary .nb-icon{rotate:180deg}` (rotation, not mirroring, so it is RTL-neutral).
- Animate open with `::details-content{transition:block-size var(--dur-3) var(--ease-out), content-visibility var(--dur-3) allow-discrete; block-size:0; overflow:hidden} details[open]::details-content{block-size:auto}` and `interpolate-size:allow-keywords` on `:root` — works in Chrome 156, degrades to instant elsewhere.
- If an APG-style accordion with headings is needed (SEO/landmark reasons), the APG pattern is: heading → `<button aria-expanded aria-controls>`, panel optionally `role="region" aria-labelledby`, Enter/Space toggles. Not needed if `<details>` is acceptable.

Tabs (OBSERVED): WooCommerce's `templates/single-product/tabs/tabs.php:34-44` already outputs `role="tablist"`, `li role="presentation"`, `a role="tab" aria-controls`, panels `role="tabpanel" aria-labelledby`; `assets/js/frontend/single-product.js:36-64` toggles `aria-selected`. APG requires in addition: only the active tab in the Tab sequence (`tabindex="-1"` on inactive tabs) and Left/Right/Home/End arrow handling with wrap-around (automatic activation acceptable when panels render instantly). I did not see arrow-key code in the grep of `single-product.js` (lines 36-64 only touch `aria-selected`) — INFERRED gap; verify in the browser harness and, if missing, add a ~15-line keydown handler on `.wc-tabs` in the theme script (in RTL, ArrowRight should move to the *previous* tab in DOM order, i.e. follow visual direction: compute `const dir = getComputedStyle(list).direction === 'rtl' ? -1 : 1`).

---

## 8. Form validation UX for WooCommerce checkout

OBSERVED in `assets/js/frontend/checkout.js` (11.2.1, 44,929 B):
- Per-field validation on blur/change via `validate_field` (`:536-630`): toggles `.woocommerce-invalid`, `.woocommerce-invalid-required-field`, `-email`, `-phone`, `.woocommerce-validated` on the `.form-row`, and sets/removes `aria-invalid="true"` + `aria-describedby` on the input.
- `validate()` (`:47-115`): triggers field validation, checks `.validate-required:visible`, terms checkbox, then **scrolls to the first invalid field** (`offset().top - 100`, 500 ms jQuery animate).
- `submit_error()` (`:1125-1148`): removes old notices, prepends `<div class="woocommerce-NoticeGroup woocommerce-NoticeGroup-checkout">…` to the form, re-validates, `scroll_to_notices()` (`:1189-1197` → `$.scroll_to_notices` in `woocommerce.js:102-110`, `top - 100`, 1000 ms), then **focuses** `.woocommerce-error[tabindex="-1"]` and triggers `checkout_error`.
- `wrapMessagesInsideLink()` (`:1149-1162`) turns each `li[data-id]` error into an `<a href="#field_id">`; `show_inline_errors()` (`:1163-1187`) appends `<p id="{field}_description" class="checkout-inline-error-message">` to the `.form-row` and sets `aria-describedby`/`aria-invalid`.
- Markup (`includes/wc-template-functions.php:3404-3413`): required fields get `aria-required="true"`, label class `required_field`, row class `validate-required`, and a visual `<span class="required" aria-hidden="true">*</span>`.
- Theme today styles inputs (`retail.css:4` `.woocommerce form .form-row input.input-text …{border:1px solid #b9c7d8;…}`) but I found no rules for `.woocommerce-invalid`, `.checkout-inline-error-message` or `.woocommerce-NoticeGroup-checkout` in the six CSS files (grep for `woocommerce-invalid` returned nothing).

Recommendation (INFERRED; style only, no re-implementation):
1. `.form-row.woocommerce-invalid .input-text, .form-row.woocommerce-invalid select{border-color:var(--danger);box-shadow:0 0 0 3px color-mix(in srgb,var(--danger) 20%,transparent)}` and `.form-row.woocommerce-validated .input-text{border-color:var(--success)}`; put a sprite `alert`/`check` icon at `inset-inline-end:12px` inside the row (logical, so it sits on the left in RTL).
2. `.checkout-inline-error-message{color:var(--danger);font-size:13px;margin-block-start:4px}` with an inline `alert` icon; this is the "inline errors" requirement and it is already generated by core.
3. `.woocommerce-NoticeGroup-checkout .woocommerce-error{scroll-margin-top:calc(var(--header-h) + 16px)}` and the same on `.form-row` so the sticky header never covers the first error; `html{scroll-behavior:smooth}` only under `prefers-reduced-motion: no-preference` (WooCommerce's jQuery scroll ignores it — see §5 `jQuery.fx.off`).
4. Arabic copy: the error strings come from WooCommerce's Arabic `.po` ("%s حقل مطلوب" etc.); theme-added fields must pass through `__()` with the theme text domain.
5. Native `:user-invalid` (Baseline 2023) can style HTML5-invalid inputs (email/tel) before WooCommerce's JS runs, but keep `.woocommerce-invalid` as the source of truth since server-side validation is what actually blocks the order.
6. Do not add `novalidate`-style custom validators; WooCommerce explicitly validates server-side and mirrors results client-side.

---

## 9. Ready-made open-source component collections — worth adopting?

| Collection | Version / license | Delivered size (OBSERVED via jsDelivr file listing / registry) | Requires | RTL | Verdict |
|---|---|---|---|---|---|
| Flowbite https://flowbite.com | 4.0.2, MIT | `flowbite.min.js` 134,185 B; `flowbite.min.css` 190,981 B | **Tailwind CSS ^4.1.12 is a dependency** (`package.json`), plus `@popperjs/core` | via Tailwind `rtl:` variants | No — Tailwind toolchain + 325 kB |
| daisyUI https://daisyui.com | 5.7.50, MIT | 2.8 MB unpacked (Tailwind plugin) | Tailwind 4 (the install page only documents npm + Tailwind; a CDN build exists) | logical-property based | No — same reason |
| Open Props https://open-props.style | 1.7.23, MIT | `open-props.min.css` 29,566 B (per-file imports exist: `normalize.min.css` 9,041, `buttons.min.css` 9,181) | nothing | n/a (tokens) | Not as a dependency; **copy 5–10 token values** (easings `--ease-3/--ease-out-4`, shadow and radius scales) into the theme's `:root` by value |
| Pico CSS https://picocss.com | 2.1.1, MIT | `pico.min.css` 83,319 B; classless 71,040 B | nothing | OBSERVED docs: set `dir="rtl"` on `<html>` | No — element-level global styles will fight WooCommerce's form/table/button CSS (`.woocommerce form .form-row…`) and the theme's layered CSS |
| Shoelace https://shoelace.style | 2.20.1, MIT | 8.35 MB unpacked, per-component ESM chunks | nothing (web components) | `dir`/`lang` on the component | No; superseded by Web Awesome |
| Web Awesome (Shoelace 3) https://webawesome.com | 3.14.0, **MIT core** (Pro tier paid) | 17.5 MB unpacked; largest chunk 48 kB; `custom-elements.json` 2.2 MB | nothing (web components, loader) | OBSERVED: localization via `lang`/`dir` on `<html>` (must be on the component itself when overriding); **`ar.ts` translation exists** in the repo (37 locales) | No for the theme — shadow DOM parts can't be styled by WooCommerce's selectors and PHP templates can't easily emit `<wa-*>` where Woo prints `<select>`/`<button>`. A possible exception is the standalone WooChat plugin's panel, but the hand-written `<dialog>`/`popover` pattern in §4 is simpler and lighter |
| Tailwind UI / Tailwind Plus | paid | — | — | — | Excluded per task |

Verdict (INFERRED): **hand-written CSS with tokens** wins for a resellable classic WooCommerce theme: Woo prints its own markup, buyers expect to edit plain CSS, and the entire needed component surface (buttons, inputs, cards, badges, drawer, popover, toast, tabs, accordion, table, pagination, skeleton) is ~400 lines when built on the native primitives in §4/§7. The remaining value of the collections is as *reference* for state coverage (hover/active/disabled/loading/invalid) when writing those 400 lines.

---

## 10. Arabic-specific concerns

OBSERVED in the theme today: logical properties are already used in places (`padding-inline` `cards.css:32`, `product.css:40`, `margin-inline` in `upgrade.css:44-45`); `.price bdi{unicode-bidi:isolate;white-space:nowrap}` (`upgrade.css:32`) and `.home … .price{direction:rtl;unicode-bidi:isolate}` (`home.css:3`); `font-variant-numeric:tabular-nums` on prices (`product.css:25`, `retail.css:4`, `upgrade.css:31`); fonts shipped: `fonts/NotoNaskhArabicUI-Regular.ttf`, `Tajawal-Regular/Bold.ttf` (OFL, licence files present); body font stack `Tahoma, Arial, sans-serif` in `retail.css:4`. WooCommerce wraps every amount in `<bdi>` (`includes/wc-formatting-functions.php:651`).

Guidance (fetched: W3C "Inline markup and bidirectional text in HTML", MDN `unicode-bidi`, MDN `text-rendering`, MDN logical properties) and recommendations (INFERRED where marked):

1. **Logical properties everywhere** (Baseline): `margin/padding/border/inset-inline-*`, `inline-size`, `text-align:start/end`, `float:inline-start`, `border-start-end-radius`, `scroll-padding-inline`, `overflow-inline`, `overscroll-behavior-inline`. Grep the six CSS files for `left|right|margin-left|padding-right|text-align:left` during the takeover; every physical value is a latent LTR bug when the theme is rebranded for an LTR buyer. Keep physical values only for things that are genuinely physical (e.g. the PhotoSwipe arrow buttons, a map).
2. **Bidi isolation**: prices are already `<bdi>` (default `unicode-bidi: isolate`; the explicit CSS in `upgrade.css:32` is harmless but redundant). Add isolation where Latin runs appear inside Arabic text: product titles containing model names ("iPhone 15 Pro Max 256GB", "RTX 4070"), SKUs, order numbers, e-mail addresses, phone numbers: wrap in `<bdi>` or `<span dir="auto">` in theme templates, and in CSS for markup you don't control: `.sku, .woocommerce-order-overview__order strong, .product_meta span{unicode-bidi:isolate}`; `dir="auto"` on `<input type="search">`/`<textarea>` (so a Latin query or WooChat message doesn't flip). Use `unicode-bidi: plaintext` only for user-generated paragraphs (reviews, chat messages) whose base direction is unknown. MDN's note: prefer `<bdi>`/`dir="auto"` markup over CSS where you own the markup.
3. **Numerals**: keep ASCII (Western) digits — WooCommerce formats numbers with ASCII digits and the Arabic `.po` does not transliterate them; mixing Arabic-Indic digits would break `tabular-nums` alignment and price parsing in JS. Egyptian e-commerce sites commonly show ASCII digits (INFERRED). If a client insists on ٠١٢ digits, do it only at render time with `Intl.NumberFormat('ar-EG')` on display spans, never in form values.
4. **`font-variant-numeric: tabular-nums`** only works if the font has a `tnum` feature. Whether Tajawal/Noto Naskh Arabic UI carry `tnum` was **not verified** in this session (check with `fontTools` `ttx -t GSUB` during implementation); if absent, align price columns with `inline-size`/grid instead.
5. **`font-feature-settings`**: never disable `calt`, `rlig`, `init/medi/fina` (Arabic shaping) — e.g. the common Latin trick `font-feature-settings:"liga" 0` is safe, but `"calt" 0` is not. Prefer high-level properties (`font-kerning:normal`, `font-variant-ligatures`, `font-variant-numeric`) over raw feature tags; MDN explicitly recommends them over `text-rendering`.
6. **`text-rendering: optimizeLegibility`**: MDN warns of performance impact on body text; it only toggles kerning/optional ligatures, which Arabic shaping does not need. Don't set it globally; `font-kerning:normal` is the default anyway.
7. **`letter-spacing`**: must be 0 on Arabic text (it breaks cursive joins in Chrome); the usual "uppercase tracked label" pattern cannot be used for Arabic badges — use weight/size/colour instead (INFERRED).
8. **Line-height and icon alignment**: Naskh faces have tall ascenders/deep descenders; keep `line-height ≥ 1.6` for body (`retail.css` already uses 1.6–1.9 on cards/summary) and vertically centre sprite icons with `vertical-align: -.2em` or flex `align-items:center` rather than baseline.
9. **Fonts**: `@font-face` with `font-display: swap`, `unicode-range` to split Arabic and Latin faces (Latin digits/model names rendered by a matching Latin face look better than Tajawal's Latin), and ship `.woff2`, not `.ttf` (the theme currently ships `.ttf` — INFERRED size win of ~40–60 %). Both OFL licences are present and must stay with the files.
10. **Direction-aware JS**: use `getComputedStyle(el).direction` or `matches(':dir(rtl)')`, never assume; `scrollLeft` semantics in RTL differ per engine — prefer `scrollIntoView`/`scrollBy` with sign from direction.
11. **Mirroring**: see §1.3; only arrows/chevrons/send/back/reply. `transform:scaleX(-1)` on the `<svg>` host, under `:dir(rtl)`.
12. **Forms**: `text-align:start` on inputs; `type="tel"`/`type="email"` inputs set `dir="ltr"` with `text-align:end`? No — keep `dir="ltr"` for e-mail/URL/phone inputs (so caret and punctuation behave) and let the field align to the inline-end edge via the form layout.

---

## Appendix A. Raw measurement output (OBSERVED, `measure-icons.mjs` run on 2026-11-03)

```
lucide:    2296 icons; found 33/33; raw 13705; sprite 5951; gzip 1755
tabler:    5203 icons (outline); found 32/32; raw 14194; sprite 7029; gzip 1457
phosphor:  1512 icons (regular); found 32/32; raw 12288; sprite 11296; gzip 3912
heroicons:  324 icons (24/outline); found 32/32; raw 12301; sprite 8971; gzip 2624
remix:     3229 icons; found 32/32; raw 13847; sprite 12991; gzip 4759
iconoir:   1383 icons (regular); found 32/32; raw 15097; sprite 12909; gzip 3267
Dashicons currently loaded by the theme: dashicons.min.css 59,004 + dashicons.woff2 26,132 = 85,136 B (before gzip)
```
Icon names used per set (for the build script): Lucide `search shopping-cart heart user menu x chevron-down/left/right/up funnel(=filter alias) star share-2 phone mail map-pin truck shield-check refresh-cw check triangle-alert minus plus trash-2 eye lock message-circle send paperclip image arrow-left arrow-right`; Tabler `search shopping-cart heart user menu-2 x chevron-* filter star share phone mail map-pin truck shield-check refresh check alert-triangle minus plus trash eye lock message-circle send paperclip photo arrow-left arrow-right`.

## Appendix B. Sources consulted
- GitHub releases API for lucide-icons/lucide, tabler/tabler-icons, phosphor-icons/core, tailwindlabs/heroicons, Remix-Design/RemixIcon, iconoir-icons/iconoir, davidjerleke/embla-carousel, nolimits4web/swiper, rcbyr/keen-slider, Splidejs/splide, dimsemenov/PhotoSwipe, juliangarnier/anime (motiondivision/motion and greensock/GSAP returned 404 for `releases/latest`).
- registry.npmjs.org `latest` documents for all packages above plus flowbite, daisyui, open-props, @picocss/pico, @shoelace-style/shoelace, @awesome.me/webawesome, gsap, motion, animejs; bundlephobia API for embla-carousel, swiper, keen-slider, @splidejs/splide, photoswipe, motion, animejs, gsap; data.jsdelivr.com file listings for pico, open-props, flowbite, webawesome.
- https://gsap.com/licensing/ · https://motion.dev/docs/quick-start · https://motion.dev/docs/animate · https://photoswipe.com/getting-started/ · https://photoswipe.com/options/ · https://splidejs.com/guides/options/ · https://keen-slider.io/docs · https://swiperjs.com/swiper-api · https://cdn.jsdelivr.net/npm/swiper@14.4.0/shared/swiper-core.mjs · https://picocss.com/docs/rtl · https://webawesome.com/docs/localization/ · GitHub contents API for webawesome translations.
- MDN: popover attribute, `<dialog>`, Invoker Commands API, `@starting-style`, `<details>`, `unicode-bidi`, `text-rendering`, CSS logical properties. web-features explorer pages: dialog-closedby, invoker-commands, popover, details-name, details-content, interpolate-size, anchor-positioning, starting-style, scrollbar-gutter, dir-pseudo. chromestatus.com/release-notes/156 and developer.chrome.com/blog/chrome-156-beta.
- WAI-ARIA APG: alert, tabs, accordion, modal dialog patterns. Adrian Roselli, "Defining 'Toast' Messages". W3C i18n, "Inline markup and bidirectional text in HTML".
- Web search snippets (lower confidence): Embla RTL `direction` option history and issue #53 on a11y; PhotoSwipe RTL arrow-key behaviour; Chrome 156 stable date; GSAP 3.15.0 npm date; icon design-guide stroke rules.
