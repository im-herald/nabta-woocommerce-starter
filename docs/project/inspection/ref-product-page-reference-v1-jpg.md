# Reference map: `D:\local-sites\product-page-reference-v1.jpg` (single product page, desktop)

- Source file: `D:\local-sites\product-page-reference-v1.jpg` (736 x 552, JPEG, RGB)
- Owner classification (filename rule): **EXPLICIT TARGET — single product page (desktop)**
- Inspection method: image opened with the Read tool, plus 3x enlarged crops of six regions (header, breadcrumb/title, buy-box top, buy-box bottom, gallery, thumbnails) and pixel colour/boundary sampling with Pillow (`python -I` one-liners run from the session scratchpad; crops saved as `header.png`, `breadcrumb_title.png`, `buybox_top.png`, `buybox_bottom.png`, `gallery.png`, `thumbs.png` there). All pixel coordinates below are measured on the 736 x 552 image. The mock's page frame is only ~628 px wide, so multiply "px" estimates by roughly **2.0** for a 1280 px desktop layout and **2.3** for 1440 px.
- JPEG compression is heavy (small text is blurry at 1x), so sub-8 px type sizes and 1 px hairline colours are approximate.
- Legend: **OBSERVED** = visible in the image; **INFERRED** = my reading of intent/behaviour, not visible.

---

## 1. Identification

| Item | Finding |
|---|---|
| Page type | **OBSERVED**: single product detail page (PDP): gallery + thumbnails on the left, buy box (title, short description, rating, price, colour swatches, quantity, two CTAs, delivery/returns info) on the right. |
| Device / viewport | **OBSERVED**: desktop. The mock is a browser-less white page frame (x 54–682, y 49–503, ~628 x 454 px) centred on a dark-green presentation canvas (`#003e29`). No browser chrome, no cursor, no scrollbar. The frame is cut off at y≈503: nothing below the delivery card is shown (no tabs, long description, specs, reviews list, related products or footer). |
| UI state(s) shown | **OBSERVED**: default/idle state of a product with 5 colour options; the **first (red/pink) swatch is selected** (ring highlight) and the main image shows the matching red/pink product; quantity stepper reads "1"; a low-stock message "Only 12 Items Left!"; rating 5 stars with "(121)". No hover, focus, loading, error or added-to-cart state is rendered. The search field is in placeholder state ("Search Product"). |
| Mockup vs real site | **INFERRED**: a Dribbble/Behance-style design mockup, not a screenshot of a live store. Evidence: fictitious store name, dark presentation canvas, perfectly even spacing, product named with a typo-like hyphen ("Airpods- Max"), breadcrumb's last item rendered as a URL slug ("airpods-max"), the thumbnails show four colour variants (green, black, blue, silver) while the selected colour (red/pink) is not among them. |
| Brand shown | **OBSERVED**: "Shopcart" wordmark (dark green bold sans) with an orange shopping-cart icon that has a green sprout/leaf growing out of it. The product is a well-known over-ear headphone from a major consumer-electronics brand, with the brand's own product photography and marketing copy ("a perfect balance of exhilarating high-fidelity audio and the effortless magic of ..."). **We do not copy the wordmark, icon, product imagery, product name, or copy.** Only layout, hierarchy and interaction patterns are adapted. |
| Language / direction | **OBSERVED**: English, LTR, USD price, Western numerals, sentence/title case. |

---

## 2. Section-by-section map (top to bottom)

### 2.0 Global frame and grid
- **OBSERVED** page surface: white (`#fefefe`/`#ffffff`), x 54–682, y 49–503. Content is inset ~34 px from the frame edges on both sides (content span x 88–612, ≈524 px wide ≈ 83% of the frame).
- **OBSERVED** vertical rhythm: header band y 55–87 (~32 px) → hairline at y≈86–87 → breadcrumb at y≈103 → body starts at y≈124. Header-to-body gap ≈ 37 px; breadcrumb-to-body gap ≈ 20 px.
- **OBSERVED** two-column body (from y 124):
  - Left (gallery) column: x 88–363 ≈ **275 px** (≈ 52% of content span, ≈ 44% of frame).
  - Gutter: x 363–398 ≈ **35 px** (≈ 7%).
  - Right (buy box) column: x 398–612 ≈ **214 px** (≈ 41% of content span, ≈ 34% of frame).
  - In 1280-desktop terms: roughly a **56 / 44 split with a ~70 px gutter**, i.e. the buy box is narrower than the gallery, not a 50/50 split.
- **OBSERVED** the buy-box column is left-aligned text, no card background around it; sections are separated by full-width hairlines inside the column.
- **OBSERVED** no page title bar, no sidebar, no sticky elements visible (static mock).

### 2.1 Header (y 55–87, ~32 px tall; hairline below at y≈86–87, spanning only the content width x 88–612, not full-bleed)
Left to right:
1. **OBSERVED** logo (x 88–162, ~74 x 24 px): orange cart icon with a green sprout (two-colour pictogram, ~24 px) + "Shopcart" wordmark in a bold geometric sans, very dark green (sampled text core `#00180d`; visually `#0b3b2a`-ish), ~13 px cap height at mock scale (≈ 24–26 px at 1280).
2. **OBSERVED** primary nav (x ≈ 190–380), four text items, ~7 px type (≈ 14 px real), medium weight, dark grey `#5f5f5f`: "Categories ⌄" (chevron = dropdown/mega-menu), "Deals", "What's New", "Delivery". Item spacing ≈ 20 px (≈ 40 px real). No active state visible.
3. **OBSERVED** search field (x 380–568, y 60–77; ~188 x 18 px ≈ 376 x 36 real): fully rounded pill, light grey fill `#f4f5f7`, **no border**, placeholder "Search Product" in mid grey (~6 px), **magnifier icon at the trailing (right) end** inside the pill, thin stroke, ~8 px. No visible submit button.
4. **OBSERVED** "Account" (x ≈ 567–605): outline user icon (~9 px, thin stroke) + label, ~6 px, dark grey.
5. **OBSERVED** "Cart" (x ≈ 620–648): outline cart icon + label. **No count badge** visible on the cart icon (cart is presumably empty or the mock omits it).
- Hierarchy: logo > nav > search > utility links. Everything is vertically centred on one line; the search pill is the visually heaviest element after the logo.

### 2.2 Breadcrumb (y ≈ 103, single line, x from 88)
- **OBSERVED** text: "Electronics / Audio / Headphones / Shop Headphones by type / airpods-max". ~6 px type (≈ 12 px real). Ancestor items light grey `#929292`; separators are plain slashes with ~6 px padding each side; current item `#383838`, slightly bolder, and rendered as the **URL slug** (lowercase, hyphenated) rather than the product title (mock inconsistency; we should show the real product name).
- Depth: 4 ancestor levels. **INFERRED**: category hierarchy (top category > sub-category > sub-sub-category > listing view) then product.

### 2.3 Left column: gallery (x 88–363, y 124–395) + thumbnails (y 408–468)
- **OBSERVED** main image stage: a single rounded rectangle (~275 x 271 px, i.e. nearly square, ≈ 1:1 ratio), fill very light grey-green `#f5f7f6`, corner radius ≈ 6 px (≈ 12 px real), **no border, no shadow**. The product (headphones + case, red/pink colourway) is a cut-out PNG on the flat tint, centred, occupying ~80% of the stage width. No zoom icon, no arrows, no dots, no badge, no wishlist heart, no "sale" tag on the image.
- **OBSERVED** thumbnail strip: 4 square tiles ~60 x 60 px each (≈ 120 real), at x ≈ 88–148, 159–219, 230–290, 302–362; gap ≈ 11 px (≈ 22 real); y 408–468. Same `#f2f6f5` light tint fill, radius ≈ 4–6 px, no border. Tiles exactly span the gallery width (4 tiles + 3 gaps = 275 px) — i.e. a 4-up grid aligned to the stage, not a scrolling carousel.
- **OBSERVED** thumbnail contents are the **four other colourways** (green, black, blue, silver/white), each showing headphones + case; none shows the selected red/pink one and none is marked as active. **INFERRED**: in this mock thumbnails double as colour previews (or the designer simply reused variant renders). For WooCommerce the sane interpretation is: main stage = featured image of the selected variation; thumbnails = the product gallery (additional angles) with the active one highlighted.
- Gap main stage → thumbnails ≈ 13 px (≈ 26 real).

### 2.4 Right column: buy box (x 398–612, from y 124)
Vertical stack, in order (y values are mock scale):

1. **Product title** — y 124–139. "Airpods- Max", bold (700–800) geometric sans, black `#000000`, cap height ≈ 15 px → font ≈ 20–22 px mock (≈ **40–44 px real**). Single line. Not uppercase.
2. **Short description** — y 148–158, two lines, ~6 px (≈ 12–13 real), grey `#686868`, regular weight, line-height ≈ 1.5. Marketing sentence, no bullet list.
3. **Rating row** — y ≈ 168: five **filled** green stars (`#148f1b`, ~6 px each, tightly spaced) followed by "(121)" in small grey text (~5 px). **INFERRED**: review count; probably a link to reviews. No "write a review" link.
4. **Hairline** — y ≈ 185, 1 px, very light grey (`#e9e9e9`–`#f0f0f0`), spans the column width.
5. **Price row** — y 200–207: "$549.00 or 99.99/month", bold, black, ~13 px (≈ **26 px real**). Price and monthly figure share the same size/weight; "or" and "/month" are the same weight (no de-emphasis). No strike-through regular price, no sale badge, no tax note.
6. **Financing subline** — y ≈ 218: "Suggested payments with 6 months special financing", ~5.5 px (≈ 11 real), grey, regular.
7. **Hairline** — y ≈ 234.
8. **Colour selector label** — y ≈ 251: "Choose a Color", bold, ~8 px (≈ 16 real), near-black.
9. **Colour swatches** — y ≈ 276 (centres), x centres ≈ 408, 434, 460, 486, 513 → **pitch 26 px, diameter ≈ 16–17 px** (≈ 34 real, 52 pitch). Each swatch is a circle split horizontally into a darker upper half and a lighter lower half (headband/cushion two-tone rendering): red `#c66459`/pink, dark grey `#3a3a3a`/`#959593`, sage `#8aa58e`/`#c3cfc1`, white `#e4e4e4`/lighter, navy `#334e68`/`#587388`. Approximate flat equivalents: `#e06b63`, `#2b2b2b`, `#a9bfa8`, `#e5e5e5`, `#3f5b74`. **Selected state** (first swatch): a 1 px ring in the swatch's own colour with a ~2 px white gap between ring and fill (ring diameter ≈ 22 px). Unselected: no ring. No text label next to the swatches and no selected-value echo ("Color: Red").
10. **Hairline** — y ≈ 300.
11. **Quantity + stock row** — y ≈ 313–340:
    - **OBSERVED** quantity stepper, x 398–472 (~74 x 27 px ≈ 148 x 54 real): fully rounded pill, light grey fill (`#eef0ef`, no border), "−" at left, value "1" centred (~8 px, regular), "+" at right; glyphs are thin, dark grey. No input border; looks like a segmented control.
    - **OBSERVED** stock notice at x ≈ 487, two lines, ~6 px: "Only **12 Items** Left!" with "12 Items" in **orange** (`#e3923c`-ish; antialiased samples `#fedfc2`) and medium weight, rest grey `#898989`; second line "Don't miss it" grey. Vertically centred against the stepper.
12. **CTA row** — y 351–376 (~25 px tall ≈ **50 px real**), two pills side by side, gap ≈ 10 px:
    - **OBSERVED** "Buy Now" — x 398–498 (~100 px ≈ 200 real), **filled** dark green `#003b26`, white text ~7 px (≈ 14–15 real), medium weight, fully rounded.
    - **OBSERVED** "Add to Cart" — x 508–611 (~103 px), **outlined** pill: 1 px dark green border `#003e28`, white fill, dark text `#303936`. Same height.
    - Hierarchy: Buy Now (primary, filled) comes first; Add to Cart is secondary (outline). Together they span the full buy-box width (≈ 48% / 48% + gap).
    - No wishlist/compare button and no payment-method logos in this row.
13. **Delivery / returns info card** — x 398–611, y 391–470 (~213 x 79 px ≈ 426 x 158 real), gap above ≈ 15 px:
    - **OBSERVED** rounded rectangle, radius ≈ 4 px, 1 px border very light grey (`#ececec`), white/off-white fill (`#fcfcfc`), no shadow. Two equal rows (~39 px each) separated by a 1 px hairline at y ≈ 430 spanning the inner width.
    - Row 1: orange **outline** delivery-truck icon (~10 px, stroke `#e3923c`-ish) at x ≈ 405; title "Free Delivery" bold ~6.5 px `#373737`; subline "Enter your Postal code for Delivery Availability" grey `#6b6b6b`, **underlined** (a link/trigger to a postcode checker).
    - Row 2: orange outline box/package icon; title "Return Delivery" bold; subline "Free 30days Delivery Returns. Details" with "Details" underlined (link).
    - Inner padding ≈ 8 px top/bottom, 7 px left; title-to-subline gap ≈ 4 px.
14. Below y 470: ~33 px of white, then the frame ends. **Nothing else observed.**

### 2.5 Not present in the mock (so must be designed from scratch)
- Product tabs / long description / specifications table.
- Reviews list and review form.
- Related / upsell products, recently viewed.
- Sticky add-to-cart bar.
- Wishlist control (our store has TI WooCommerce Wishlist; the mock has none).
- Share buttons, SKU, categories/tags meta line, brand line.
- Footer, announcement bar, trust badges, payment logos.
- Any mobile layout.

---

## 3. Visual language

### 3.1 Typography (OBSERVED unless stated)
- One geometric/humanist sans family throughout (Inter/Manrope/Plus Jakarta-like: round "a", open "e", straight-sided "p"). Weights used: **Bold/ExtraBold** for the title, price, section label, card row titles, CTA labels (medium), logo; **Medium** for nav items and the orange stock figure; **Regular** for description, breadcrumb, sublines, placeholder.
- Size scale (mock px → ≈1280 px real): title 21 → 42; price 13 → 26; section label 8 → 16; nav/CTA 7 → 14; body/subline 6 → 12–13; micro (review count, "Don't miss it") 5.5 → 11.
- Casing: Title Case for nav and headings, sentence case for descriptions; **no uppercase tracking anywhere**. Numerals are lining Western digits; price uses two decimals and a currency symbol prefix ("$549.00").
- Line-height ≈ 1.5 for body copy; tight (≈ 1.1) for the title.
- Colour of text: pure black for the title/price, `#373737`/`#383838` for secondary headings, `#5f5f5f`–`#686868` for body, `#8c8c8c`–`#929292` for tertiary (breadcrumb ancestors, review count, "Only … Left!" words).

### 3.2 Colour palette (sampled; hex approximate)
| Role | Hex (approx.) | Where |
|---|---|---|
| Primary / brand green | `#003b26` (sampled `#003b26`–`#003e28`) | Buy Now fill, Add to Cart border, logo wordmark, presentation canvas (`#003e29`) |
| Accent orange | `#e3923c` (icon stroke sampled lighter due to AA) | Logo cart icon, "12 Items", truck and return icons |
| Rating green | `#148f1b` | Stars |
| Page surface | `#ffffff` | Frame |
| Tint surface | `#f5f7f6` / `#f2f6f5` | Gallery stage, thumbnails |
| Control surface | `#f4f5f7` / `#eef0ef` | Search pill, quantity pill |
| Card surface | `#fcfcfc` with `#ececec` border | Delivery card |
| Hairline | `#e9e9e9`–`#f0f0f0` | Column dividers, header rule |
| Text black | `#000000` | Title, price |
| Text dark | `#303936` / `#373737` | CTA outline label, card titles |
| Text mid | `#5f5f5f` / `#686868` | Nav, description |
| Text light | `#8c8c8c` / `#929292` | Breadcrumb, meta |
| Swatches | `#e06b63`, `#2b2b2b`, `#a9bfa8`, `#e5e5e5`, `#3f5b74` | Colour options (two-tone in the mock) |

Overall: a **two-colour brand system (deep green + warm orange) on white with cool-grey tints**; green carries actions, orange carries attention/urgency and iconography.

### 3.3 Iconography
- **OBSERVED**: thin-stroke outline icons (~1.5 px stroke at real scale), ~16–20 px real: magnifier, user, cart, chevron-down, truck, package. The only filled icons are the rating stars and the two-colour logo mark. Delivery-card icons are tinted orange; header icons are dark grey.

### 3.4 Imagery treatment
- **OBSERVED**: cut-out product renders on a flat light tint (no white box inside the tint, no drop shadow, no reflection), generous padding (~10% of the stage) and centred. Thumbnails use the same treatment at small size. No lifestyle photography.

### 3.5 Surfaces, radii, borders, shadows
- **OBSERVED**: **no shadows anywhere**. Depth comes from tints and hairlines only.
- Radii (real scale): pills fully rounded (search, stepper, both CTAs, swatches); gallery stage ≈ 12 px; thumbnails ≈ 8–12 px; delivery card ≈ 8 px.
- Borders: only on the outline CTA (1 px brand green) and the delivery card (1 px `#ececec`). Inputs/pills are borderless with a grey fill.
- Dividers: 1 px, very light, confined to the column they belong to (not full-bleed).

### 3.6 Density and spacing rhythm
- Comfortable/medium density. Real-scale section gaps in the buy box ≈ 24–32 px around each hairline; inner element gaps ≈ 8–12 px; CTA row height 50 px; stepper 54 px; swatch pitch 52 px.
- The buy box is roughly 350 px tall at mock scale for the sections shown (y 124–470), i.e. it fits one desktop viewport without scrolling.

---

## 4. Interactions

### 4.1 Visible or implied (OBSERVED → INFERRED behaviour)
- **Colour swatch selected state** (OBSERVED ring) → clicking a swatch should: ring it, swap the main image to that variation's image, update the price and stock line. Unselected swatches have no ring. Out-of-stock swatches are not shown in the mock → we must design a disabled look (reduced opacity + diagonal strike).
- **Quantity stepper** (OBSERVED −/1/+) → decrement disabled at 1 (mock shows "−" at full strength even at 1; we should dim it), increment capped at available stock (12).
- **Stock urgency** ("Only 12 Items Left!") → implies the figure is dynamic and the whole line hides above a threshold.
- **Buy Now** → INFERRED: add to cart and go straight to checkout. **Add to Cart** → add and stay (mini-cart/notice). Neither state is shown.
- **Breadcrumb**, nav items, "Categories ⌄" (dropdown), "Account", "Cart", review count "(121)", "Enter your Postal code…", "Details" → links; underlined ones are explicit.
- **Search** → placeholder state; submit on Enter or magnifier click.
- **Thumbnails** → INFERRED: click swaps the main image; the active one should be outlined (mock shows none active).
- No hover styles are visible anywhere.

### 4.2 Hidden states we must design (not in the mock)
- **Focus**: visible focus ring on swatches (role=radio), stepper buttons, CTAs, search, links (keyboard users; WCAG 2.4.7).
- **Hover**: CTA darken/lighten, swatch ring preview, thumbnail border, nav underline.
- **Loading**: variation price/stock resolving; "Add to Cart" in progress (spinner, disabled, label "جارٍ الإضافة…"); main image fade on swap.
- **Success**: "added to cart" confirmation (WooCommerce notice or mini-cart flyout) with "عرض السلة" link; cart badge count increments.
- **Error / validation**: no variation chosen → inline message near the swatches (WooCommerce's "Please select some product options before adding this product to your cart." → Arabic translation from the installed .mo); quantity above stock; add-to-cart failure.
- **Disabled**: unavailable swatch combos, "−" at minimum, "+" at max, CTAs when no variation selected or out of stock.
- **Empty**: product with no gallery images (hide thumbnail row), no reviews (hide stars or show "لا توجد مراجعات بعد"), no short description (collapse the gap).
- **Out of stock**: replace CTAs with an out-of-stock label and, optionally, a "notify me" (only if a real mechanism exists).
- **Sale state**: regular price struck through + sale price + a "خصم" badge (the mock shows none, but WooCommerce products can be on sale).

---

## 5. Adaptation notes for an Arabic RTL WooCommerce electronics store (نَبْضة)

### 5.1 Maps 1:1 to WooCommerce data (honest to implement)
| Mock element | WooCommerce source | Notes for our store |
|---|---|---|
| Breadcrumb | `woocommerce_breadcrumb()` (home › product categories › product) | Use the product's real category path; show the product **title**, not the slug. Separator "/" → "‹" or "/" mirrored; in RTL the trail reads right-to-left. |
| Title | `the_title()` / `woocommerce_template_single_title` | Arabic product names from products 15–23. |
| Short description | `woocommerce_template_single_excerpt` (post_excerpt) | Only if products have excerpts; otherwise collapse. |
| Rating + count | `woocommerce_template_single_rating` (`get_average_rating()`, `get_review_count()`) | Shows **only if reviews exist and reviews are enabled**. Real count in this demo is almost certainly 0 → hide the row or show "لا توجد مراجعات بعد". **Never print "(121)".** |
| Price | `woocommerce_template_single_price` (`get_price_html()`) | EGP via the configured currency; sale price renders as `<del>`/`<ins>` automatically. |
| Colour swatches | Variable product 23's colour attribute (variations 24 أزرق 18999 / 25 أسود 19499) | Core WooCommerce renders a `<select>`; swatches need theme JS/CSS that proxies clicks to the hidden select (or a swatch plugin). Variation image swap, price and stock updates come free from `wc-add-to-cart-variation.js` (`found_variation` event). Only product 23 has variations; simple products 15–22 show no swatch block. |
| Quantity stepper | `woocommerce_quantity_input()` (`input.qty` with min/max/step) | Wrap with theme −/+ buttons; respect `max` from stock when `manage_stock` is on. |
| Stock line | `woocommerce_template_single_stock` / `get_stock_quantity()` with `woocommerce_stock_format` setting ("Always show quantity" / "Only show when low" using `woocommerce_notify_low_stock_amount`) | Honest version of "Only 12 Items Left!" = "متبقي 12 قطعة فقط" **only when stock management is enabled on the product and the real quantity is at/below the low-stock threshold**. "Don't miss it" is a sales nudge; drop it or keep a neutral phrasing. |
| Add to Cart | `woocommerce_template_single_add_to_cart` | Core. |
| Buy Now | Not core | Implementable honestly: second submit button that adds to cart then redirects to checkout (`woocommerce_add_to_cart_redirect` filter keyed on a hidden field, or `?add-to-cart=ID&quantity=N` + redirect). Checkout page 7 exists; COD gateway "دفع تجريبي" works. |
| Gallery + thumbnails | Featured image + `product_image_gallery` (`woocommerce_show_product_images`, flexslider/PhotoSwipe) | Our tint-stage look is CSS. Thumbnails = extra gallery images, not colour variants; the variation image swaps the main stage. Lightbox/zoom are core features we can keep or disable. |
| Header search | `get_product_search_form()` | Pill style via CSS. |
| Account / Cart links | My Account page 8, Cart page 6; `WC()->cart->get_cart_contents_count()` for a badge | Registration is disabled → "حسابي" leads to login only. |
| Nav | WordPress menu | **No nav menus exist** in the site (known fact) → create one (logged in PROGRESS.md) or render category links; "Deals"/"What's New" need real backing (on-sale query, newest products) or must be omitted. |

### 5.2 Fabricated claims if copied verbatim → honest equivalent
| Mock claim | Why it is a fabrication for us | Honest equivalent |
|---|---|---|
| "or 99.99/month" + "Suggested payments with 6 months special financing" | No installment/financing provider exists; CLAUDE.md forbids inventing installments. | Omit entirely. If the slot must be filled, use a true statement like "السعر شامل ضريبة القيمة المضافة" **only if tax settings make it true**, otherwise "الدفع عند الاستلام (تجريبي)" reflecting the real COD gateway. |
| 5 stars "(121)" | No reviews exist. | Hide, or show real count via `get_review_count()`; demo seed reviews must be labelled تجريبي. |
| "Only 12 Items Left! Don't miss it" | Urgency copy; the number is not from stock. | Real low-stock output only; otherwise "متوفر" / "غير متوفر". |
| "Free Delivery — Enter your Postal code for Delivery Availability" | **No shipping zones exist**, and all simple products are flagged **virtual** (no shipping at all); there is no postcode-availability service. | Either (a) create a real shipping zone + flat/free rate and un-flag virtual on physical products (allowed, must be logged), then show the actual method name/cost from `WC()->shipping()`; or (b) show "يُحدَّد الشحن عند إتمام الطلب" / "استلام من المتجر (تجريبي)". No postcode checker unless one is implemented. |
| "Return Delivery — Free 30days Delivery Returns. Details" | No returns policy page or process exists. | Link to a real policy page if one is created (and label it demo), otherwise drop the row. |
| "Shopcart" brand, logo, headphone imagery, marketing sentence | Third-party brand and copy. | نَبْضة wordmark, our own product photos/renders of products 15–23, our own Arabic copy. |
| Thumbnails as other colourways | Implies 5 colour variants with imagery. | Product 23 has exactly two colour variations (أزرق / أسود); show two swatches and whatever gallery images actually exist. |
| Coupons/promo | Not in the mock, but note the theme filter **disables coupons**, so no coupon field anywhere. | Nothing to add. |

### 5.3 RTL mirroring implications
- Mirror the two columns: **gallery on the right, buy box on the left** (reading order starts at the right). Text in the buy box is right-aligned; hairlines unchanged.
- Header: logo at the far right, then nav, search pill, then "حسابي" / "السلة" at the far left. Inside the search pill the magnifier moves to the **left** end (trailing side in RTL) — or keep it at the start as a leading icon; either way use `inset-inline-end`, never `right:`.
- Breadcrumb: order home ← … ← product reading right-to-left; use a direction-neutral separator ("/" works, chevrons must flip).
- Quantity stepper: logical order should stay "−  n  +" visually from right to left? Conventionally in Arabic UIs the "+" sits on the right... **decision needed**: keep "−" on the start side (right in RTL) and "+" on the end side (left), or pin "+" right. Pick one and apply site-wide (cart page uses the same stepper).
- CTA row: primary "اشترِ الآن" takes the start (right) slot; "أضف إلى السلة" the end (left) slot. Use `flex` with logical properties so it mirrors automatically.
- Delivery card: icon on the start (right) side, text block to its left; `margin-inline-start` for the gap.
- Swatch row starts at the right edge; the selected ring is direction-neutral.
- Numerals: WooCommerce prints Western digits in prices; keep Western digits for prices and stock to stay consistent with checkout and emails (or convert uniformly via a filter, not per component). The mock's two-decimal format: EGP settings decide (0 decimals is typical: "18,999 ج.م").
- Underlines and bold work the same; make sure the Arabic webfont has true bold/extra-bold weights so the title/price hierarchy survives (the mock relies on weight contrast more than size).
- Chevron on "الفئات" stays a down-chevron (no mirroring).

### 5.4 Mobile adaptation (not in the mock; must be designed)
- Stack: breadcrumb (truncated to last two levels) → gallery (full width, 1:1, swipeable, thumbnails as a horizontal strip or dots) → title → price → rating → swatches → stock → quantity + CTAs → delivery card → tabs.
- CTAs: full-width stacked or a 50/50 row at ≥360 px; consider a sticky bottom bar with price + "أضف إلى السلة" on mobile.
- Stepper and swatches must meet 44 px touch targets (mock swatches ≈ 34 px real → enlarge to ≥ 40 px on touch).
- Header collapses to logo + search icon + cart + hamburger; the search pill becomes a full-width row under the header or an overlay.
- Breakpoints: two-column at ≥ 1024 px; single column below; gallery max-width ≈ 560 px when stacked.

---

## 6. Acceptance checklist (measurable, for comparing our PDP to this reference)

Layout
- [ ] At ≥ 1024 px the product section is two columns: gallery column ≈ 55–58% of the content width, buy-box column ≈ 40–44%, gutter 48–72 px; gallery is on the **right** in RTL.
- [ ] Content container max-width ≈ 1200–1280 px with ≈ 32 px side gutters; header rule spans only the container width.
- [ ] Below 1024 px the layout is a single column in the order listed in 5.4; no horizontal scroll at 360 px.
- [ ] Buy box is plain (no card background); sections separated by 1 px hairlines `#e9e9e9`–`#f0f0f0` with ≈ 24–32 px vertical padding each side.

Header
- [ ] One-line header ≈ 64–72 px tall: logo (≥ 24 px wordmark height) at the start, nav of ≤ 5 items, a pill search (fully rounded, grey fill, no border, ≈ 36–40 px tall, icon at the end), then account and cart links with outline icons.
- [ ] Cart link shows a live count badge when the cart is non-empty (mock has none; we add it).

Breadcrumb
- [ ] Single line, ≈ 12–13 px, ancestors in light grey, current item darker/bolder and equal to the product title; separators direction-neutral.

Gallery
- [ ] Main stage ≈ 1:1 ratio, flat tint `#f5f7f6`, radius ≈ 12 px, no border, no shadow; product image centred with ≈ 10% padding.
- [ ] Thumbnails: square tiles (≈ 96–120 px), same tint, radius ≈ 8–12 px, gap ≈ 16–24 px, aligned to the stage width; active thumbnail has a visible 2 px brand-green outline.
- [ ] Selecting a variation swaps the main image (variation image) without a page reload.

Buy box content (top to bottom)
- [ ] Title ≈ 36–44 px, bold ≥ 700, near-black.
- [ ] Short description ≈ 13–14 px, grey, line-height ≈ 1.5 (rendered only if the excerpt exists).
- [ ] Rating row rendered **only** when `get_review_count() > 0`; stars filled green `#148f1b`; count in parentheses.
- [ ] Price ≈ 24–28 px bold black in EGP from `get_price_html()`; sale price shows `<del>` + `<ins>`; **no financing/monthly text**.
- [ ] Colour selector: label "اختر اللون" ≈ 16 px bold; circular swatches ≈ 34–40 px, pitch ≈ 52 px; selected = ring in the swatch colour with a 2 px white gap; disabled/unavailable = 40% opacity + diagonal strike; swatches proxy to the WooCommerce variation `<select>`; no selected-value echo required but allowed.
- [ ] Quantity stepper: pill ≈ 148 x 50 px, grey fill, "−"/"+" buttons ≥ 40 px hit area, bound to `input.qty` min/max; "−" dimmed at min.
- [ ] Stock line beside the stepper only when the real stock is at/below the low-stock threshold, with the number in orange `#e3923c`; otherwise standard WooCommerce stock text.
- [ ] CTA row: two pills ≈ 50 px tall filling the column (≈ 48/48 + 16 px gap): primary "اشترِ الآن" filled `#003b26` white text, secondary "أضف إلى السلة" 1 px `#003b26` outline; primary at the start side. Buy Now performs add-to-cart + redirect to checkout page 7.
- [ ] Info card below the CTAs: 1 px `#ececec` border, radius ≈ 8 px, rows separated by a hairline, orange outline icon ≈ 20 px at the start, bold ≈ 14 px title + ≈ 12 px grey subline; **every row's claim is backed by real configuration** (real shipping method or an explicit demo label; no postcode checker, no return promise unless a policy page exists).

Visual language
- [ ] Palette limited to brand green `#003b26`, accent orange `#e3923c`, rating green, white, grey tints `#f4f5f7`/`#f5f7f6`, text greys `#373737`/`#686868`/`#929292`; no drop shadows on the PDP.
- [ ] Icons are outline/stroke style, ≈ 1.5 px stroke, 16–20 px.
- [ ] Arabic webfont provides regular, medium and bold/extra-bold weights; title and price are visibly heavier than body text.

States
- [ ] Keyboard focus visible on swatches, stepper, CTAs, search, thumbnails.
- [ ] Added-to-cart success shows a notice/mini-cart with "عرض السلة"; cart badge updates.
- [ ] "Please select options" validation appears in Arabic near the swatches when no variation is chosen.
- [ ] Out-of-stock product hides the stepper and shows the Arabic out-of-stock label instead of the CTAs.

Content honesty
- [ ] No "(121)" style fake counts, no financing text, no "Only N left" without real stock, no "Free Delivery" without a configured free-shipping method, no "30-day returns" without a policy page; demo-only statements carry the word "تجريبي".
