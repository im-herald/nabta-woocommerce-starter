# Reference map: `D:\local-sites\designs i like 3.jpg` (mobile app: home, product, cart)

- Source file: `D:\local-sites\designs i like 3.jpg` (736 x 552, JPEG, visibly compressed — small text is soft)
- Owner classification (filename rule): **INSPIRATION ("I like")** — three mobile app screens (home, product detail, cart). Not an explicit target; borrow qualities, do not clone.
- Inspection method: image opened with the Read tool, plus six 3x crops and pixel colour sampling via a Pillow script (`crop3.py` in the session scratchpad). Coordinates below are on the 736 x 552 image. Each phone frame is ~195 px wide with a ~185 px screen; an iPhone 14 Pro-class screen is 393 CSS px wide, so **multiply image px by ~2.1 to get real CSS px**. Both numbers are given where it matters ("img px" / "≈CSS px").
- Legend: **OBSERVED** = visible in the image; **INFERRED** = my reading of intent/behaviour, not visible.

---

## 1. Identification

| Item | Finding |
|---|---|
| Page type | **OBSERVED**: three screens of one e-commerce mobile app, presented side by side: (A) Home / storefront, (B) Product detail, (C) Cart ("My Cart"). |
| Device / viewport | **OBSERVED**: three iPhone-style device mockups (Dynamic Island cutout, rounded corners, status bar "12:10", signal/Wi-Fi/battery glyphs) on a flat light-grey canvas (`#e2e2e2` sampled). Frames: A at x≈45–240, y≈42–455; B at x≈270–465, y≈72–480; C at x≈498–692, y≈100–505. The three phones are staggered vertically (A highest, C lowest) purely for presentation. Screen aspect ≈ 185 x 400 img px, i.e. a ~393 x 852 portrait phone. Phone B's bottom bar is cut off by the phone frame; A and C are complete. |
| UI state(s) shown | **OBSERVED**: A — home with hero carousel on slide 1 of 5, search empty (placeholder), six category chips (sixth cut off), "Special For You" row with two product cards (both with a filled wishlist badge), a second row partially visible behind the floating tab bar, Home tab active. B — product detail, gallery slide 1 of 5, colour variation 2 (black) selected, "Description" tab active, quantity stepper at 1, unscrolled. C — cart with 3 line items at qty 1, discount field empty, subtotal = total ($245.00 = 70 + 55 + 120, consistent). No hover/pressed/loading/error states rendered anywhere. |
| Mockup vs real site | **INFERRED**: Dribbble/Behance-style UI-kit mockup, not a real app. Evidence: Lorem ipsum description, "Woman Sweter" typo, same headphone priced $120.00 in the home card and cart but $520.00 on the product page, a fashion-plus-electronics catalogue with no coherent brand, seller named "Tariqul isalm" (a designer credit, typo included). |
| Brand shown | **OBSERVED**: no store wordmark or logo on any screen. The hero shows a recognisable high-top sneaker silhouette (a real sportswear brand's shoe) and the headphones resemble a real sport-earbud product. **We do not copy the product photography, the sneaker imagery, the seller name or any product names.** Only layout, hierarchy, material and interaction patterns are to be adapted. |
| Language / direction | **OBSERVED**: English, LTR, USD, Western (Latin) numerals. |

---

## 2. Section-by-section map (top to bottom)

### 2.0 Global frame shared by all three screens
- **OBSERVED** screen background is off-white (`#f9f9f9` on A, `#f4f4f4`/`#f5f5f5` on B and C). Elevated surfaces are pure white (`#ffffff`). Horizontal gutter ≈ 8 img px ≈ **16–18 CSS px** on every screen; content edge is consistent across all three.
- **OBSERVED** status bar: iOS style, time left, glyphs right; height ≈ 22 img px ≈ 47 CSS px (Dynamic Island).
- **OBSERVED** top app-bar row sits ~10 img px under the status bar; its circular icon buttons are ~17 img px ≈ **36–40 CSS px** white discs on the off-white background (very low-contrast "soft" buttons, no visible border).
- **OBSERVED** vertical rhythm between major blocks ≈ 8–10 img px ≈ **16–20 CSS px**; inside cards ≈ 4–6 img px ≈ **8–12 CSS px**.

### 2.A Screen A — Home (phone 1, x 45–240)

**A1. App bar (y≈75–95)**
- **OBSERVED** left: white circular button with a 2x2 "grid/apps" dots icon (menu/categories). Right: white circular button with an outline bell (notifications), no badge. Nothing in the centre — no logo, no title.
- Hierarchy: utility row only; the search below is the real "header".

**A2. Search bar (y≈105–128, full content width, height ≈ 23 img px ≈ 48 CSS px)**
- **OBSERVED** light-grey pill/rounded rectangle (`#ededef` sampled), corner radius ≈ 6 img px ≈ 12–14 CSS px. Leading outline magnifier icon (~12 CSS px stroke style), grey placeholder "Search...". Trailing: a thin vertical hairline divider, then a "sliders/filter" icon (two horizontal lines with knobs). **INFERRED**: trailing icon opens a filter sheet; the whole field is a tap target to a search screen.

**A3. Hero promo card (y≈138–222, full content width, height ≈ 84 img px ≈ 176 CSS px)**
- **OBSERVED** card with radius ≈ 6 img px (≈ 12–14 CSS px), photo fills the card (sneaker worn on feet, cropped at right half; background of the photo is a desaturated light grey, sampled `#61605e` on the dark trouser area). Text block sits on the left ~55% of the card: "Super Sale" / "Discount" (bold, dark `#1b1a18`-ish, ~11 img px ≈ 22–24 CSS px), "Up to **50%**" (mixed weight: "Up to" medium ~8 px, "50%" extra-bold ~13 px ≈ 28 CSS px). Below: orange pill button "Shop Now" (sampled `#ffa86c` at a soft edge; solid core is the brand orange `#fe670e`/`#fa640d`), ~44 x 12 img px ≈ 92 x 26 CSS px, white text ~6 img px (≈ 12 CSS px — small).
- **OBSERVED** pagination dots bottom-centre of the card: 5 dots, first one a short dark pill (active), others small light-grey dots.
- **INFERRED**: horizontally swipeable carousel of promo banners.

**A4. Category chip row (y≈235–275)**
- **OBSERVED** horizontal scroll row of circular photo thumbnails (~22 img px ≈ 46–48 CSS px diameter, photo-filled, no ring/border) with a one- or two-line label underneath (~5.5 img px ≈ 11–12 CSS px, regular weight, dark grey): "Shoes", "Beauty", "Women's Fashion", "Jewelry", "Men's Fashion", then a sixth cut by the screen edge ("B..."). Spacing between chips ≈ 10 img px ≈ 20 CSS px. The row bleeds off the right edge (no trailing gutter) signalling scrollability.
- **INFERRED**: no selected state shown; tapping goes to a category listing.

**A5. Section header "Special For You" (y≈290–300)**
- **OBSERVED** left: bold title (~8 img px ≈ 17–18 CSS px, semibold/bold). Right: "See all" link in light grey (~5.5 img px ≈ 12 CSS px, regular). Baseline-aligned, full content width.

**A6. Product card grid (y≈305–400, two columns)**
- **OBSERVED** two cards per row, gap ≈ 8 img px ≈ 16 CSS px, each card ≈ 78 img px ≈ 164–170 CSS px wide. White card, radius ≈ 6 img px (≈ 12–14 CSS px), very soft/no shadow (the card reads as white on `#f9f9f9`, almost borderless). Inner padding ≈ 5 img px ≈ 10–12 CSS px.
  - Image area: square-ish, ~60 img px tall, product on a white background (no inset panel), product cut-out style.
  - **Wishlist badge**: an orange square with a rounded outer corner, docked into the card's top-right corner (≈ 14 img px ≈ 28–30 CSS px), white outline heart. Both cards show it filled orange — **INFERRED** this is the "wishlisted" state, or the designer simply shows the default affordance in orange; ambiguous. An honest adaptation needs distinct default/active states.
  - Title: "Wireless Headphones", "Woman Sweter" — semibold ~6 img px ≈ 13 CSS px, single line, dark.
  - Price row: "$120.00" bold ~6.5 img px ≈ 14 CSS px left; right: 3 small colour swatch dots (~4 img px ≈ 8–9 CSS px; black/blue/orange and taupe/purple/orange) plus a light-grey "+" overflow dot. **INFERRED**: colour-variation preview, not interactive at card level.
  - No rating, no sale badge, no old price, no add-to-cart on the card.
- **OBSERVED** a second row of cards begins at y≈405 and is hidden behind the tab bar (orange wishlist badge of the right card peeks out).

**A7. Floating bottom tab bar (y≈405–445)**
- **OBSERVED** white bar with a large rounded top (radius ≈ 10 img px ≈ 20 CSS px), slight shadow, height ≈ 30 img px ≈ 64 CSS px plus home indicator. Five slots: grid/categories icon, outline heart (wishlist), **centre: raised orange FAB** (~24 img px ≈ 50–52 CSS px disc, `#fa640d` sampled, white outline house icon, with a white "notch"/ring cut-out separating it from the bar and a soft orange glow/shadow), outline cart icon, outline user icon. Inactive icons are mid-grey stroke (~11 img px ≈ 22–24 CSS px). No labels. No cart count badge on the cart icon.
- **INFERRED**: FAB = Home tab (active); the notch effect is a "bottom app bar with cradled FAB" pattern.

### 2.B Screen B — Product detail (phone 2, x 270–465)

**B1. App bar over the gallery (y≈103–122)**
- **OBSERVED** left: white circular back button (chevron). Right: two white circular buttons: share (three-node share glyph) and outline heart. All ~17 img px ≈ 36–40 CSS px, floating over the gallery area with no title.

**B2. Gallery (y≈95–245, full width, no card)**
- **OBSERVED** light-grey backdrop (`#f5f5f5`), product (earbuds in an open orange-lined case) centred as a cut-out, occupying ~70% of width. Pagination dots at the bottom (5 dots, first active as a dark pill), ~2 img px.
- **INFERRED**: swipeable gallery; tap → lightbox (not shown).

**B3. Info sheet (y≈245–455)** — **OBSERVED** white surface begins at y≈250 with a rounded top (radius ≈ 8 img px ≈ 16–20 CSS px) overlapping the grey gallery backdrop like a bottom sheet. Inner padding ≈ 8 img px ≈ 16–18 CSS px.
- **B3.1 Title** "Wireless Headphone" — bold, ~9 img px ≈ 19–20 CSS px, dark `#303030`-ish.
- **B3.2 Price** "$520.00" — bold, ~8 img px ≈ 17–18 CSS px, dark, directly under the title (no sale/strikethrough price). Right-aligned on the same baseline band: "Seller: Tariqul isalm" (semibold ~6 img px ≈ 12–13 CSS px).
- **B3.3 Rating pill** below the price: tiny pale-orange pill (`#ffecbc` sampled) with an orange star and "4.8", followed by "(320 Review)" in grey ~5 img px (≈ 11 CSS px).
- **B3.4 Colour selector**: label "Color" (semibold ~6.5 img px ≈ 14 CSS px), then a row of 5 circular swatches ≈ 14 img px ≈ 30 CSS px: maroon `#911c2c`, black `#1b1a18`, royal blue `#22448b`, brown (~`#8a4a2a`), light grey/white. Spacing ≈ 10 img px ≈ 20 CSS px. **Selected** = black swatch with a 1.5 px dark ring offset by a white gap (ring-offset pattern). No text label of the selected colour.
- **B3.5 Segmented tabs** (y≈360–372): three items "Description", "Specifications", "Reviews". Active = solid orange pill (`#fe670e`, radius full, ~40 x 12 img px ≈ 84 x 26 CSS px, white text ~5.5 img px ≈ 12 CSS px, medium weight). Inactive = plain dark text, no container. Items are spread across the width (space-between), not equal-width.
- **B3.6 Body text** (y≈380–430): Lorem ipsum, grey (`#9a9a9a`-ish), ~5 img px ≈ 11–12 CSS px, line-height ≈ 1.6, left-aligned, 5 lines visible then fades under the bottom bar.

**B4. Sticky bottom action bar (y≈430–470)**
- **OBSERVED** black (`#111`) rounded "dock" spanning the content width (radius ≈ 10 img px ≈ 22–24 CSS px, height ≈ 26 img px ≈ 56 CSS px) with ≈ 4 img px inner padding. Left: quantity stepper as an **outlined pill** on black (white 1 px border, "−  1  +" in white, ~62 x 15 img px ≈ 130 x 32 CSS px). Right: solid orange pill button "Add to Cart" (white text ~6.5 img px ≈ 14 CSS px, semibold), fills the remaining width (~110 img px ≈ 230 CSS px).
- **INFERRED**: fixed to the viewport bottom; the description scrolls beneath it (the fade at y≈430 suggests a gradient mask or just the dock's shadow).

### 2.C Screen C — Cart (phone 3, x 498–692)

**C1. App bar (y≈135–152)**
- **OBSERVED** left: white circular back button. Centre: title "My Cart" (semibold ~7.5 img px ≈ 16–17 CSS px). Right: nothing (no "clear cart", no edit).

**C2. Line-item cards (y≈165–345; three cards, each ≈ 60 img px ≈ 124–128 CSS px tall, gap ≈ 6 img px ≈ 12 CSS px)**
- **OBSERVED** white card, radius ≈ 6 img px (≈ 12–14 CSS px), no visible border; inner padding ≈ 5 img px.
  - Left: square image tile ≈ 46 img px ≈ 96 CSS px, light-grey (`#f4f4f4`) rounded tile with the product cut-out inside (sweater, smart watch, headphones).
  - Middle column: product name (semibold ~6.5 img px ≈ 14 CSS px, dark), category in light grey (~5 img px ≈ 11 CSS px: "Woman Fashion", "Electronics", "Electronics"), then price (bold ~6.5 img px ≈ 14 CSS px) at the bottom of the column.
  - Top-right: small **orange outline trash icon** (~8 img px ≈ 16–18 CSS px), orange stroke only (sampled `#fff4d1` at the glyph edge; the stroke is brand orange).
  - Bottom-right: compact quantity **stepper** on a light-grey rounded pill (`#eeeeee`-ish, ~34 x 11 img px ≈ 72 x 24 CSS px): "−", "1", "+" in dark text, no borders between.
  - Name/category stack is top-aligned with the image; price and stepper are bottom-aligned — a two-row layout inside the card.
- No "selected" checkboxes, no variation label (colour/size) under the name, no stock note, no per-line total.

**C3. Summary card (y≈365–455)**
- **OBSERVED** white card (radius ≈ 6–8 img px), full content width, padding ≈ 8 img px ≈ 16–18 CSS px.
  - **Discount code input inside the summary card**: light-grey pill field (`#f3f3f3`-ish, height ≈ 15 img px ≈ 32–36 CSS px), placeholder "Enter Discount Code" in light grey, trailing **"Apply"** text button in orange semibold (`#d98559` sampled on anti-aliased edge; brand orange in the source), no border/outline on the field.
  - Row "Subtotal" (grey label ~6 img px) / "$245.00" (bold dark, right-aligned).
  - 1 px light hairline divider.
  - Row "Total" (dark label, medium) / "$245.00" (bold, slightly larger ~7 img px ≈ 15–16 CSS px).
  - No shipping, tax or discount rows are present (the mock shows only two rows).
- **C4. Checkout button** (y≈470–495): full-width solid orange pill (`#fe670e`), height ≈ 20 img px ≈ 48–52 CSS px, "Checkout" white semibold ~7 img px ≈ 15 CSS px, placed **outside/below** the summary card as the screen's last element (likely sticky to the viewport bottom — **INFERRED**).

---

## 3. Visual language

### 3.1 Typography
- **OBSERVED** one geometric humanist sans throughout (round "o/e", single-storey-ish "a", open "C"; looks like Nunito/Quicksand-class rounded geometric rather than Inter). Weights used: Bold/ExtraBold for headings, prices and "50%"; SemiBold for product names, titles ("My Cart"), labels; Regular for body/placeholder/category text.
- **OBSERVED** scale (CSS px estimates): hero headline 22–24; "50%" 28; screen/section titles 16–18; product-page title 19–20; prices 14–18; card titles 13–14; labels 12; body/meta 11–12; button labels 12–15. Sentence case everywhere; no uppercase tracking anywhere.
- **OBSERVED** numerals: Latin lining figures, prices always with two decimals ("$120.00"); currency symbol prefixed, no thousands grouping visible (no price ≥ 1,000 shown).
- Character: friendly, rounded, "consumer app" — not editorial, not technical.

### 3.2 Colour palette (sampled; JPEG anti-aliasing shifts edges lighter, so solid cores are listed)
| Role | Approx hex | Where |
|---|---|---|
| Brand orange (primary) | `#fe670e` / `#fa640d` | Checkout, Add to Cart, FAB, active tab pill, Shop Now, wishlist badges, trash icon, "Apply", star |
| Orange tint | `#ffecbc` (rating pill), `#fff4d1` | Rating chip background |
| Ink / near-black | `#1b1a18`–`#303030` | Headings, prices, selected-swatch ring, bottom dock (`#111`) |
| Body grey | `#8d8d8d`–`#9a9a9a` | Description, placeholders, category labels, "See all" |
| Surface white | `#ffffff` | Cards, app-bar discs, tab bar, info sheet |
| Screen background | `#f4f4f4`–`#f9f9f9` | Page background, gallery backdrop |
| Field grey | `#ededef`–`#f3f3f3` | Search, discount field, cart stepper, image tiles |
| Swatches | `#911c2c`, `#1b1a18`, `#22448b`, ~`#8a4a2a`, `#e5e5e5` | Variation colours |
| Canvas (not UI) | `#e2e2e2` | Presentation background |

- Palette is effectively **two-tone**: one saturated orange on a white/off-white neutral system. There is no secondary hue, no green success, no red destructive colour (even delete is orange).

### 3.3 Iconography
- **OBSERVED** thin-stroke outline icons (~1.5 px stroke at CSS scale, round caps), 20–24 CSS px, monochrome: grid/apps, bell, magnifier, sliders, heart, share, back chevron, cart, user, house, trash, minus/plus, star (filled, tiny). Icons sit in 36–40 px white discs when they float over content, or bare in the tab bar.
- Only two filled icons: the star in the rating chip and the FAB house glyph's disc.

### 3.4 Imagery treatment
- **OBSERVED** products are cut-outs on white (cards) or on light grey (gallery, cart tiles); no drop shadow under products. Hero uses a full-bleed lifestyle photo with text overlaid on its lighter left half (no overlay scrim, no gradient; relies on the photo being light there). Category chips are circular photo crops.

### 3.5 Surfaces
- **OBSERVED** radii: cards 12–14 px; search/fields 12–14 px; buttons and tabs fully rounded pills; info sheet top corners 16–20 px; tab bar top 20 px; bottom dock 22–24 px; swatches/discs circles.
- **OBSERVED** borders: essentially none (no 1 px card borders). Separation is done by surface tone (white on `#f5f5f5`) plus very soft, low-offset shadows (tab bar, FAB glow, bottom dock). Only hairlines: inside the search bar (icon divider) and between Subtotal/Total.
- Density: medium-airy. One hero, one chip row and one card row fit above the fold on a 852 px tall screen.

---

## 4. Interactions

### 4.1 Visible or implied
- **OBSERVED** carousel pagination (hero and gallery: active = elongated dark pill, inactive = small grey dots) → swipe.
- **OBSERVED** segmented tab selection (active = orange pill, inactive = bare text).
- **OBSERVED** colour swatch selected state (ring-offset dark ring).
- **OBSERVED** quantity steppers in two materials: outlined-on-black (product dock) and filled-grey (cart lines). Both at "1"; no disabled state for "−" at minimum is shown.
- **OBSERVED** wishlist badge on cards (orange square) and heart in the product app bar (outline) — two different affordances for the same action; the "active" visual is not disambiguated.
- **OBSERVED** delete per line (trash), no confirmation shown.
- **OBSERVED** discount "Apply" as an inline text button inside the field.
- **INFERRED**: horizontal scroll on category chips (cut-off sixth item), vertical scroll on product grid under the tab bar, "See all" → listing.

### 4.2 Hidden states we must design (not in the mock)
- Loading: skeletons for hero, chip row, cards, cart lines; disabled "Add to Cart"/"Checkout" during AJAX.
- Empty: empty cart (illustration + "تسوّق الآن" CTA), empty search results, empty wishlist, no categories.
- Error: invalid coupon (WooCommerce notice), out-of-stock at add-to-cart, stepper above max stock, network failure.
- Success: added-to-cart confirmation (toast/mini-cart), coupon applied row in summary (with remove "×"), item removed with undo.
- Focus / keyboard: visible focus rings on search, discount field, steppers, tabs; the mock has none.
- Stepper min/max: "−" disabled at 1 (or becomes delete), "+" disabled at stock max.
- Variation selection: unselected state (price range), "sold out" swatch (strikethrough/dimmed), out-of-stock combination message.
- Cart badge count on the tab bar cart icon.
- Notification bell: no badge/count shown; if kept, needs a real source or should be dropped.

---

## 5. Adaptation notes for نَبْضة (Arabic RTL, WooCommerce 11.2, electronics, EGP)

### 5.1 Maps 1:1 to WooCommerce data
| Mock element | WooCommerce source | Note |
|---|---|---|
| Product card title/price | `WC_Product::get_name()`, `get_price_html()` | Real EGP prices for products 15–23 (variable 23 shows a range 18,999–19,499 unless a variation is selected). |
| Card colour dots | Variation attributes of product 23 (`pa_color` or custom attr: أزرق / أسود) | Only the variable product gets dots; simple products get none — do not invent dots. |
| Product gallery + dots | Featured image + gallery IDs (existing lightbox) | Dot count = real image count. |
| Colour swatches | Variation form (`variations_form`) for product 23: أزرق → 24 (18,999), أسود → 25 (19,499) | Needs swatch rendering of the `<select>`; the price must update on selection. |
| Stepper + Add to Cart | `woocommerce_quantity_input` + `single_add_to_cart_button`; bounded by stock / `sold_individually` | |
| Tabs Description / Specifications / Reviews | `woocommerce_product_tabs` (description, additional_information → "المواصفات", reviews) | Reviews tab only if comments are enabled and real reviews exist; otherwise hide the tab. |
| Cart line cards | `WC()->cart->get_cart()` items: thumbnail, name, variation data, `get_price_html`, quantity input, remove link | Variation (اللون: أسود) should appear where the mock shows "Electronics". |
| Trash per line | `wc_get_cart_remove_url()` | Keep AJAX removal + "تم الحذف / تراجع". |
| Discount code field | `[woocommerce_cart]` coupon form | **The theme filter currently disables coupons and there are no coupons** — either create a documented demo coupon (log in PROGRESS.md) or omit the field entirely; never show a dead field. |
| Subtotal / Total | `wc_cart_totals_subtotal_html()`, `wc_cart_totals_order_total_html()` | Add shipping row only when a shipping zone exists (currently none; all products virtual so no shipping row renders anyway). |
| Checkout button | `wc_get_checkout_url()` | COD gateway "دفع تجريبي" is the only method. |
| Wishlist heart/badge | TI WooCommerce Wishlist (`[ti_wishlists_addtowishlist]`, page 44) | Active/inactive states come from the plugin's `added` class. |
| Search bar | `get_product_search_form()` | Filter icon only if a real filter (category/price) exists; otherwise drop it. |
| Category chips | `get_terms('product_cat')` with term thumbnails | Only categories that actually contain products. |
| Bottom tab bar | Theme component (home, categories/shop 5, wishlist 44, cart 6, account 8) | Cart count via `WC()->cart->get_cart_contents_count()` fragment. |

### 5.2 Would be a fabricated claim if copied — and the honest equivalent
- **"Super Sale / Up to 50%"** hero: no sale products exist. Honest: a hero that says what the demo is ("متجر إلكترونيات تجريبي — عرض توضيحي"), or a real sale created on specific products with `sale_price` and documented in PROGRESS.md; the percentage must be computed from real regular/sale prices.
- **Rating "4.8 (320 Review)"**: no reviews exist. Honest: hide the rating pill until real approved reviews exist (`$product->get_review_count() > 0`); never hard-code a number.
- **"Seller: …"**: single-vendor store. Drop; or replace with the real brand attribute (e.g. "العلامة: …") only if the product has one.
- **Notification bell**: no notification system in WooCommerce. Drop or repurpose to "طلباتي" (orders) for logged-in users.
- **Discount code**: no coupons; coupons disabled by theme filter. Either enable coupons + create one documented demo coupon, or omit the field.
- **Product/card price inconsistency ($120 vs $520)**: irrelevant — prices come from one source.
- **"Specifications" tab**: must be populated from real product attributes (`additional_information`) — if a product has none, hide the tab rather than show an empty one.
- **Category photos (Shoes, Beauty, Fashion)**: our catalogue is electronics; chips must be our real `product_cat` terms with licensed thumbnails.
- Nothing in the mock promises free shipping, financing, carbon neutrality or social login — no further risk there.

### 5.3 RTL mirroring implications
- Mirror every horizontal arrangement: back chevron points right (‹ → ›) and sits at the **right**; share/heart move to the **left**; "See all"/"عرض الكل" moves to the left of the section title; card wishlist badge docks top-**left**; cart line layout becomes image right → text → trash top-left / stepper bottom-left; summary rows become label right / amount left; "Apply" (تطبيق) sits at the **left** end of the field with placeholder text right-aligned.
- Stepper order: keep "−" and "+" in a visually logical order; in RTL the plus should be on the right (reading start) for Arabic users — test with real users, but at minimum keep the number centred and both controls ≥ 40 px.
- Carousel: swipe direction and dot order reverse; "first slide" dot is the rightmost.
- Tab bar: order mirrors (home FAB stays centred; account/cart to the left side, categories/wishlist to the right), unless the owner wants cart adjacent to the thumb — decide and document.
- Icons: back chevron, share arrow and sliders are directional; mirror chevron only (share/sliders are symmetric enough).
- Typography: the rounded Latin geometric cannot be copied; the bundled Arabic font must carry the "friendly, rounded, bold-heading" character (e.g. heavier weight for headings/prices, regular for meta). Use Arabic-Indic or Latin digits consistently; EGP formatting from WooCommerce ("١٩٬٩٩٩ ج.م" or "19,999 ج.م") — pick one site-wide and keep the currency symbol position per WooCommerce settings.
- Numerals in the mock are two-decimal; EGP prices in the store are integers — do not force ".00".

### 5.4 Mobile adaptation (and desktop)
- The mock is mobile-first; our site is a responsive web theme. The floating tab bar with cradled FAB is a native-app idiom; on the web use a simpler fixed bottom bar (≤ 64 px, 4–5 items, no FAB notch) at < 768 px and hide it at ≥ 1024 px where the header carries the same links.
- Product page: the black bottom dock (stepper + add-to-cart) maps well to a sticky mobile add-to-cart bar; on desktop keep the stepper/button inline in the summary column.
- Cart: single-column card list + summary card + sticky checkout on mobile; on desktop the existing cart reference (`ref-cart-reference-webp.md`) governs the two-column layout — this mock only informs the mobile stack and the card material.
- Hero text over photo needs a scrim or a guaranteed light area for Arabic text legibility; test contrast ≥ 4.5:1.

---

## 6. Measurable acceptance criteria (for comparing our mobile implementation against this reference)

Checked at a 390–430 px viewport unless stated.
1. Page background is off-white (`#f4f4f4`–`#f9f9f9`); cards are pure white with 12–14 px radius and **no 1 px border**; elevation by tone, shadows ≤ 8 px blur, ≤ 6% opacity.
2. Horizontal gutter 16 px on every screen; the category chip row bleeds to the viewport edge and scrolls horizontally.
3. App-bar icon buttons are 40 x 40 px white discs with 24 px stroke icons; back button at the inline-start (right in RTL).
4. Search field: 48 px tall, 12–14 px radius, leading magnifier, placeholder in grey, no visible border.
5. Hero card: 16:9-ish (≈ 358 x 176 px at 390 vw), 12–14 px radius, headline ≥ 22 px bold, CTA pill ≥ 40 px tall (the mock's 26 px is below touch size — raise it), pagination dots with an elongated active pill; **only real promotions/content**.
6. Product grid: 2 columns, 16 px gap, card title 13–14 px semibold single line with ellipsis, price 14 px bold, variation dots only for variable products, wishlist control docked in the card's inline-end top corner (left in RTL) with distinct default vs active states.
7. Section header: title 17–18 px bold at inline-start, "عرض الكل" 12 px grey at inline-end, same baseline.
8. Product page: gallery on `#f5f5f5` backdrop full-bleed, info sheet with 16–20 px top radius overlapping the gallery by ≥ 12 px; title 19–20 px bold, price 17–18 px bold directly under title; colour swatches 30 px circles, 20 px gap, selected = 2 px dark ring with 2 px white offset; tabs as pills with one solid orange active pill.
9. Product page sticky bottom bar: 56 px tall dark dock with 22–24 px radius, outlined stepper (≥ 40 px tap targets) + orange primary pill filling the remainder; stays fixed while the description scrolls; respects `safe-area-inset-bottom`.
10. Cart: line cards 124–128 px tall, 12 px gap; image tile 96 px square on `#f4f4f4`; name 14 px semibold, variation/category line 11–12 px grey, price 14 px bold; trash icon top inline-end; stepper bottom inline-end as a 24–32 px grey pill (raise to ≥ 36 px for touch).
11. Cart summary card: coupon field **inside** the card (only if coupons are enabled and one demo coupon exists), Subtotal row grey label, hairline divider, Total row bold and 1–2 px larger; full-width orange Checkout pill 48–52 px tall below the card (sticky on mobile).
12. One primary hue only (orange family) for all CTAs, active states and wishlist; neutrals for everything else; destructive actions may remain brand-coloured but must have a confirmation or undo.
13. All interactive elements show a visible focus ring and have ≥ 40 px touch targets (the mock's "Shop Now", rating chip and cart stepper are smaller — do not copy those sizes).
14. No fabricated content: no rating pill without real reviews, no "seller", no sale percentage without real `sale_price`, no notification bell without a backing feature.

---

## 7. Qualities worth borrowing (inspiration)
- **Composition**: off-white page + borderless white cards + one saturated accent. Information is grouped by surface tone, not lines. The product page's "image backdrop → rounded sheet overlapping it" composition is a strong, cheap-to-build pattern.
- **Type**: tight hierarchy with only three weights (bold headings/prices, semibold names, regular meta) and sentence case; prices are always bold and at least as large as the product name.
- **Spacing**: a consistent 16 px gutter / 16 px grid gap / 12 px card padding rhythm; generous 20 px gaps between swatches and chips.
- **Iconography**: single thin-stroke family, 24 px, placed in 40 px white discs when floating over imagery.
- **Material**: pill buttons for every CTA, fully rounded; a dark "dock" for the product page's primary action gives it maximum contrast against a white sheet; grey stepper pills on cart lines keep the lines calm.
- **Interaction patterns**: elongated active pagination pill; ring-offset swatch selection; coupon input inside the summary card with an inline text "Apply"; per-line trash at the top corner and stepper at the bottom corner so the two never get confused.
- **Density**: one promo, one chip row and one card row above the fold — restrained for a mobile home.

## 8. Qualities to avoid mixing (coherence)
- **The cradled FAB tab bar**: a native-app idiom that clashes with the desktop web references (`cart-reference.webp`, `checkout-reference*.webp`, login reference) which use a conventional header. Use a flat bottom bar on mobile at most.
- **Orange for destructive actions** (trash) combined with orange for every CTA: in our system keep orange for primary actions and use a neutral/dark stroke (with red only on hover/confirm) for delete, otherwise delete reads as a promotion.
- **Fashion-style photo category chips and lifestyle hero**: our electronics catalogue uses cut-out product photography; mixing lifestyle photo heroes with cut-out cards creates two imagery languages. Prefer a product cut-out hero with a flat tinted backdrop.
- **Under-sized controls** (26 px "Shop Now", 24 px stepper, 12 px tab labels): do not import the mock's sizes; keep our 40 px minimum.
- **Two different wishlist affordances** (orange square badge on cards vs outline heart disc on the product page): pick one treatment and reuse it on cards, product page and wishlist page.
- **Rounded Latin geometric font character**: do not try to force an equivalent Arabic "bubbly" face; keep the bundled Arabic font and express friendliness via weight and radius, not letterform novelty.
- **Decorative meta rows** (seller, rating, review count) that WooCommerce cannot back with real data — leaving them out keeps the sheet calmer and honest.
- **Faded body text behind the dock** without a real gradient: implement a proper gradient mask or a solid dock shadow, not a cut-off paragraph.
