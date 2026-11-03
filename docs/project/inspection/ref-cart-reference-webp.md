# Reference map: `D:\local-sites\cart-reference.webp` (cart page, desktop)

- Source file: `D:\local-sites\cart-reference.webp` (1024 x 768, WebP)
- Owner classification (filename rule): **EXPLICIT TARGET — cart page (desktop)**
- Inspection method: image opened with the Read tool, plus 2x crops of four regions and pixel colour sampling via a Pillow script (`crop.py` in the session scratchpad). Pixel coordinates below are measured on the 1024 x 768 image; "px" estimates are at that scale (the mock frame is ~920 px wide, so they translate roughly 1:1.4 to a 1280 px desktop layout).
- Legend: **OBSERVED** = visible in the image; **INFERRED** = my reading of intent/behaviour, not visible.

---

## 1. Identification

| Item | Finding |
|---|---|
| Page type | **OBSERVED**: shopping cart page ("CARTS" heading with item count, line items, order summary, checkout CTA). |
| Device / viewport | **OBSERVED**: desktop. The mock is a browser-less frame (x 52–972, y 57–712) centred on a light grey canvas (`#e3e3e3`), i.e. a Dribbble/Behance-style presentation shot, ~920 px frame width. No browser chrome, no cursor. |
| UI state(s) shown | **OBSERVED**: cart with 4 items (header counter "04"; a fifth row is cut off at the bottom, badge "CLEAN" visible at y≈704, so the real list is ≥5 and the count badge is not literal — or the mock is simply inconsistent). Items 1 and 2 are **selected** (filled black circular checkbox with white check); items 3 and 4 are unselected (hollow grey circle). The summary reflects only the selected items ("02 Items", subtotal $96.50 = $48.50 + $48.00). Every stepper shows quantity "01". Promo field is empty (placeholder state). No hover/focus state is rendered. |
| Mockup vs real site | **INFERRED**: a design mockup, not a screenshot of a live store. Evidence: fictitious brand, identical size "US MEW5" on all rows, 4-vs-5 item count mismatch, fully even spacing, no scrollbar, canvas framing. |
| Brand shown | **OBSERVED**: "KIXY" (bubble-letter wordmark centred in the header; product names prefixed "KIXY ..."). Products are foam clogs/slides, strongly resembling a real footwear brand's silhouettes. **We do not copy the wordmark, product imagery, product names, or the brand's tone.** Only layout, hierarchy and interaction patterns are to be adapted. |
| Language / direction | **OBSERVED**: English, LTR, USD prices, "EN" language switch with a UK flag. |

---

## 2. Section-by-section map (top to bottom)

### 2.0 Global frame
- **OBSERVED** frame: white page surface (`#ffffff`) from x 52 to 972 (~920 px), y 57 to 712 (cropped at the bottom — the page continues).
- **OBSERVED** three stacked header bands, then a two-column body.
- **OBSERVED** body split: left column x 52–645 (~593 px ≈ **64%**), right column x 645–972 (~327 px ≈ **36%**), separated by a 1 px vertical hairline at x≈645 running the full height. Left column inner content starts at x≈108 (≈56 px gutter from the frame edge; ≈40 px from the checkbox column at x≈91). Right column inner content starts at x≈670 (≈25 px inset from the divider) and ends at x≈947 (≈25 px from the frame edge).

### 2.1 Announcement bar (y 57–82, ~25 px tall)
- **OBSERVED**: full-width black bar (`#000000`). Centred content: a small globe emoji/icon, grey text "Free shipping to EU, ID, UK, US & CAN" (~9 px, `#787878`-ish mid grey on black), followed by a small north-east arrow glyph (↗) suggesting a link.
- Hierarchy: lowest-emphasis band, purely promotional.

### 2.2 Main header row (y 82–128, ~46 px tall; bottom hairline at y≈128)
Left group (x 64–302):
- **OBSERVED** language chip: pill, 1 px light-grey border, UK flag + "EN" in a monospace-looking uppercase face (~9 px). Approx 44 x 24 px.
- **OBSERVED** search field: pill, 1 px light-grey border, ~184 x 26 px, leading magnifier icon (thin stroke), placeholder "Search name, category, etc..." in light grey ~9 px. No submit button.

Centre:
- **OBSERVED** logo wordmark "KIXY" (bubble/graffiti lettering, black, ~26 px tall), optically centred at x≈512.

Right group (x 776–962):
- **OBSERVED** "LOVED" text link with outline heart icon (wishlist), uppercase, monospace, ~9 px.
- **OBSERVED** "CART" text link with outline cart icon and a count badge: filled pink/magenta circle (`#da76c8` sampled; probably `#e04ad0`–`#f0f` in the source) ~11 px with white "8". Note the badge count (8) does not match the cart heading (04) — a mock inconsistency.
- **OBSERVED** account chip: pill with light-grey border, outline user icon + "DIMS" (user name), ~58 x 24 px. **INFERRED**: logged-in state indicator; for logged-out it would say "Login"/"Account".
- Spacing rhythm: ~24 px between the right-group items; icons ~12 px, stroke style.

### 2.3 Secondary row: breadcrumbs + category nav (y 128–175, ~47 px tall; bottom hairline at y≈175)
- **OBSERVED** breadcrumb at left (x 108): "HOME / CARTS", uppercase, monospace, ~8.5 px; "HOME" lighter grey, "CARTS" black (current). Separator is a plain slash.
- **OBSERVED** centred nav pill (x 390–633, ~243 x 30 px): white, 1 px light-grey border, fully rounded. Items: "Collection ⊕", "Style ⊕", "Shop", "Story", "Sale". The two "⊕" glyphs are tiny circled plus icons marking dropdown/mega-menu items. Font is the sans body face, ~10 px, sentence case. Item spacing ~18 px.
- Nothing at the right of this row.

### 2.4 Left column: cart list (x 52–645, from y 175)

**Column header (y≈214)**
- **OBSERVED** at x 84: an empty circular checkbox (hollow grey circle, ~13 px) — **INFERRED** "select all" control (it is unchecked because only 2 of 4 are selected).
- **OBSERVED** "CARTS" heading, bold geometric sans, ~17 px, uppercase, black, followed by a superscript-style count "04" in a small monospace face (~9 px), raised and placed ~8 px to the right.
- **OBSERVED** right-aligned "DELETE ALL" with an outline trash icon, red (`#e57279` sampled, likely `#ef4444`/`#e5484d`), uppercase monospace ~9 px. Destructive bulk action.

**Line items (4 visible + 1 cropped)**
Row pitch is very regular: row centres at y≈284, 397, 509, 622 → **~113 px per row**, each separated by a 1 px **dotted/dashed** hairline (y≈340, 453, 566, 678) spanning x 108–610. Each row has this horizontal structure (left → right):

1. **Checkbox** (x≈91, vertically centred): 15 px circle. Selected = filled black with white check; unselected = 1 px grey outline, empty.
2. **Thumbnail** (x 108–194, y −43..+43 → **~86 x 86 px**), light-grey square (`#f8f8f8`), radius ~4 px, product cut-out centred with generous padding (product occupies ~65% of the tile). No shadow, no border.
3. **Content block** (x 205–610):
   - **Badge/chip** at top-left (y row-30): outline pill, 1 px light-grey border, uppercase monospace ~7.5 px, grey text: "CLEAN", "DAILY", "STREET", "PLAYFUL", "CLEAN". **INFERRED**: a collection/tag label, not a status.
   - **Title line** (y row+4): product name in semibold sans ~11.5 px, black ("KIXY Mono Florist", "KIXY Ease Slide", "KIXY Urban Chunk", "KIXY Pop Rainbow"). Same baseline, right-aligned **unit price** in monospace ~11.5 px: "$48.50", "$48.00", "$62.25", "$42.30".
   - **Attribute line** (y row+29): two inline attribute selectors, each "Label : Value ⌄" — label in grey sans ("Color :", "Size :"), value in black monospace ("Sage/Lemon", "Black", "Green/White", "Purple/Rainbow"; "US MEW5"), followed by a small chevron-down. **INFERRED**: in-cart variation switching (dropdown).
   - Same line, right side: an **icon group** (x≈508 and 528): small outline trash icon and a small outline "note/edit" icon, separated by a thin vertical hairline; both ~10 px, grey. Then a **quantity stepper** (x 549–609, ~60 x 18 px): circular "−" button (light-grey fill, ~16 px), value "01" in monospace, circular "+" button. The minus in rows 1–4 is the same light grey as the plus (not visibly disabled even at qty 1).
4. No line-total column: price shown is per unit (and quantity is 1 everywhere, so the mock does not disambiguate unit vs line price — **INFERRED**).

**Cropped fifth row** (y≈690+): thumbnail top edge and a "CLEAN" badge are visible, confirming the list continues and the page scrolls.

### 2.5 Right column: summary (x 645–972)
- **OBSERVED** "SUMMARY" heading at (670, 214): bold sans ~17 px, uppercase, aligned on the same baseline as "CARTS".
- **OBSERVED** summary card (x 670–947, y 238–456 → **~277 x 218 px**): white, 1 px light-grey border (`#efefef`-ish), radius ~10 px, no shadow. Inner padding ~10 px horizontally, ~12 px vertically. Rows (label left in grey sans ~9.5 px, value right in black monospace ~9.5 px, row pitch ~20 px):
  1. "Total items" — "02 Items"
  2. "Sub total" — "$96.50"
  3. "Est. Delivery" — "$5.00"
  - dotted hairline divider (y≈314)
  4. "Taxes" — "+5.00" in **red** (`#da7a81` sampled)
  5. "Discount" — "-0.00" in **green** (`#70b078` sampled)
  - dotted hairline divider (y≈365)
  6. "Final payment" — "$106.50" (same size as the other rows, label slightly darker; not visually heavier). Note: 96.50 + 5.00 + 5.00 − 0 = 106.50, arithmetic is consistent.
  - **Promo row** inside the card (y 410–445): pill input (~267 x 35 px, 1 px light-grey border, white) with placeholder "Enter promo code" (grey sans ~10 px) and a black pill "APPLY" button (~52 x 26 px, white uppercase monospace ~9 px) nested inside the input at the right edge.
- **OBSERVED** primary CTA (x 670–947, y 472–508 → ~277 x 36 px): solid black pill, white uppercase monospace "CHECKOUT" ~9.5 px, centred. 16 px gap below the card.
- **OBSERVED** secondary CTA (y 516–551, same size): white pill, 1 px light-grey border, black uppercase monospace "MEMBER CHECKOUT". 8 px gap from the primary.
- Below: empty white space to the frame bottom. **INFERRED**: the summary column is intended to be sticky while the list scrolls (typical for this pattern; cannot be confirmed from a still).

### 2.6 Footer
- **OBSERVED**: none visible (frame is cropped at y 712). No footer can be mapped from this reference.

### 2.7 Hierarchy summary
1. Black "CHECKOUT" pill (only solid black element in the body) → primary.
2. "CARTS 04" / "SUMMARY" headings and product titles → structural.
3. Prices (monospace) → scannable column at the right edges.
4. Red "DELETE ALL" and red "+5.00" tax → the only warm accents; pink cart badge → the only saturated accent.
5. Everything else (badges, attribute selectors, icon group, stepper, breadcrumb, nav) is quiet grey outline UI.

---

## 3. Visual language

### Typography (OBSERVED, face names INFERRED)
- **Two-family system**: a geometric grotesk sans (Inter/Helvetica-Neue-like) for headings, product titles, labels, nav, placeholders; and a **monospace** (Space Mono / JetBrains-Mono-like) for *all numerals and "system" strings*: prices, quantities, counts ("04", "02 Items", "8"), attribute values, uppercase micro-labels (EN, LOVED, CART, DIMS, HOME / CARTS, DELETE ALL, CHECKOUT, APPLY, badge text).
- Weights: headings bold (~700); product titles semibold (~600); body/labels regular (400); mono regular.
- Relative sizes (at the 920 px frame): headings ~17 px; product title / price ~11.5 px; nav ~10 px; summary rows ~9.5 px; micro-labels ~8–9 px; badge ~7.5 px. Scale is compact: roughly 1.0 / 1.2 / 1.8x.
- Casing: micro-labels and CTAs UPPERCASE; nav, product titles, summary labels sentence case.
- Numerals: lining, tabular (monospace), two-digit zero-padded quantities ("01", "02", "04"). Prices with two decimals and a leading "$".
- Letter-spacing: uppercase mono labels have slight positive tracking.

### Colour palette (sampled; hex values approximate because of WebP compression)
| Role | Approx. hex | Where |
|---|---|---|
| Page surface | `#ffffff` | body, cards, pills |
| Presentation canvas | `#e3e3e3` | outside the frame (not part of the page) |
| Ink / primary | `#000000` (near) | top bar, CHECKOUT, APPLY, checked checkbox, headings, logo |
| Body text grey | `#6b6b6b`–`#787878` | labels ("Color :", "Sub total"), breadcrumb HOME, top-bar text |
| Hairline / borders | `#e8e8e8`–`#efefef` | pills, card border, dividers (dotted) |
| Thumbnail tile | `#f8f8f8` | product image background |
| Stepper button fill | `#eeeeee` | − / + circles |
| Danger red | `#e5484d` (sampled `#e57279`, `#da7a81`) | DELETE ALL, "+5.00" taxes |
| Success green | `#3fa34d` (sampled `#70b078`) | "-0.00" discount |
| Accent pink/magenta | `#e04ad0` (sampled `#da76c8`) | cart count badge only |
| Product imagery | sage green, black, forest green/white, pastel rainbow | thumbnails (brand assets — not reused) |

Palette character: monochrome black/white/grey with one neon accent (pink) and semantic red/green used only on numbers. No brand colour in buttons.

### Iconography (OBSERVED)
- Thin **stroke** (outline) icons, ~1.5 px stroke, 10–14 px: magnifier, heart, cart, user, trash (x2 contexts), note/edit, chevron-down, circled-plus in nav, arrow-NE in top bar. The globe in the top bar is an emoji-style colour glyph (exception).
- Feather/Lucide-like style. No filled icons except the selected checkbox check.

### Imagery treatment (OBSERVED)
- Product cut-outs (transparent PNG style) on a flat `#f8f8f8` square tile; product centred, ~15–18% padding; no drop shadow, no border, radius ~4 px. All thumbnails show the same angle (3/4 side view), consistent scale.

### Surfaces (OBSERVED)
- Radii: fully rounded pills for every control (search, chips, nav bar, CTAs, promo input, stepper buttons, checkboxes); ~10 px on the summary card; ~4 px on thumbnails; ~6 px on badges.
- Borders: 1 px light grey everywhere, no 2 px strokes.
- Shadows: **none**. Depth comes solely from borders and fill contrast.
- Dividers: 1 px **dotted/dashed** hairlines between line items and between summary groups; solid 1 px hairlines for header rows and the column split.

### Density
- Medium-dense: 113 px row pitch with 86 px thumbnails, 20 px summary row pitch, 8–16 px gaps between stacked controls, ~25–56 px column gutters. Whitespace is generous horizontally, tight vertically.

---

## 4. Interactions

### Visible or implied (OBSERVED unless noted)
- **Per-item selection checkbox** (selected/unselected), **select-all** circle in the list header, and **summary driven by selection** ("02 Items" while 4 items are in the cart). INFERRED: partial checkout of selected items.
- **Quantity stepper** (− / value / +). No disabled styling at qty 1 (minus looks identical to plus). INFERRED: minus at 1 should either remove the item or be disabled.
- **Per-item delete** (trash icon) and a second icon (note/edit — INFERRED: "save for later" or "edit note").
- **DELETE ALL** bulk destructive action (red, with trash icon). INFERRED: should require confirmation.
- **In-cart attribute dropdowns** ("Color : … ⌄", "Size : … ⌄"). INFERRED: change variation without leaving the cart.
- **Promo code input + APPLY** inside the summary card.
- **CHECKOUT** (primary) and **MEMBER CHECKOUT** (secondary) — two checkout paths. INFERRED: guest vs logged-in flow.
- **Nav dropdowns** ("Collection ⊕", "Style ⊕").
- **Cart count badge** in the header (pink "8").
- Breadcrumb links; wishlist ("LOVED") link; account chip; language switch.
- No hover, focus, pressed, loading, toast, or validation state is rendered anywhere.

### Hidden states we must design (not in the reference)
- **Empty cart**: heading "CARTS 00", empty-state illustration/text, "continue shopping" CTA, summary card hidden or zeroed; CHECKOUT disabled.
- **Loading / updating**: WooCommerce cart updates via AJAX (`wc-cart-fragments`, `update_cart` form). Need a per-row and summary-card busy state (opacity + spinner/skeleton) replacing WooCommerce's default `.blockUI` overlay styling.
- **Error**: coupon invalid/expired, out-of-stock or insufficient stock on quantity increase, variation unavailable; WooCommerce notices (`.woocommerce-error`, `.woocommerce-message`, `.woocommerce-info`) must be restyled to match (quiet grey/red hairline boxes, not default colours).
- **Success**: coupon applied (discount row turns negative green with the coupon name + remove "x"), item removed ("Undo?" notice from WooCommerce), quantity updated.
- **Focus**: visible focus ring on search, promo input, stepper buttons, checkboxes, APPLY/CHECKOUT (black 2 px ring offset 2 px is consistent with the palette).
- **Disabled**: stepper minus at qty 1 / plus at max stock; CHECKOUT when nothing selected or cart empty; APPLY while empty input.
- **Hover**: CTAs (black → dark grey or inverse), outline pills (border darkens), trash icon (turns red), stepper buttons (fill darkens).
- **Confirmation**: for DELETE ALL (and optionally per-item remove).
- **Quantity bounds**: respect `max` from stock; show WooCommerce stock notice.
- **Sold-out / backorder row state**: greyed thumbnail + label; not present in the mock.
- **Keyboard**: stepper buttons must be real `<button>`s; checkboxes real `<input type=checkbox>`.

---

## 5. Adaptation notes — نَبْضة (Arabic RTL, WooCommerce, electronics, EGP)

### Maps 1:1 to WooCommerce data (safe to reproduce)
| Reference element | WooCommerce source |
|---|---|
| Line items with thumbnail, name, unit price, quantity stepper, remove | `WC()->cart->get_cart()` via the classic `[woocommerce_cart]` template (`cart/cart.php`): `product-thumbnail`, `product-name`, `product-price`, `product-quantity`, `product-remove`. Products 15–23 exist; 23 is variable. |
| Attribute line "Color : Black" | `wc_get_formatted_cart_item_data()` (variation attributes of product 23: اللون = أزرق / أسود). Display as static text; in-cart variation switching is NOT core WooCommerce — see "fabricated" below. |
| Badge/chip above the title | Can map to the product's primary category name (electronics categories) or a sale badge from `$product->is_on_sale()`. Must come from real taxonomy data. |
| "CARTS 04" count | `WC()->cart->get_cart_contents_count()` (the mock uses the number of lines; decide: lines vs units). |
| Header cart badge "8" | Same count via `woocommerce_add_to_cart_fragments`. Must equal the page count (the mock's 8 ≠ 04 mismatch must not be reproduced). |
| Sub total | `WC()->cart->get_cart_subtotal()` → "Sub total" row (`cart/cart-totals.php`). |
| Est. Delivery | `woocommerce_cart_totals_shipping_html()` — **only if a shipping zone/method exists**. Currently there are **no shipping zones** and all simple products are **virtual**, so WooCommerce will show no shipping row at all. Honest options: (a) create a real "توصيل داخل مصر" flat-rate zone and un-flag virtual on physical products (allowed, must be logged in PROGRESS.md); (b) omit the row. |
| Taxes | `wc_tax_enabled()` rows — taxes are not mentioned in the known facts; show only if enabled. Do not render a red "+5.00" styled line unless a real tax rate exists. |
| Discount | `WC()->cart->get_coupons()` rows — only when a coupon is applied. The theme currently **disables coupons via filter** and there are **no coupons**, so the "Discount −0.00" row and the promo input would be dead UI. Either (a) remove the filter and create a real demo coupon (log it) or (b) omit the promo input and discount row entirely. Never show a promo field that cannot work. |
| Final payment | `WC()->cart->get_total()` → "الإجمالي". |
| CHECKOUT | `wc_get_checkout_url()` → page 7. |
| Remove item | `cart/cart.php` remove link (`?remove_item=`, nonce). |
| Quantity stepper | Wrap `woocommerce_quantity_input()` with − / + buttons that submit "تحديث السلة" via JS (classic cart needs the update button or an auto-update script). |
| Wishlist link "LOVED" | TI WooCommerce Wishlist page 44 → "المفضلة". |
| Account chip | `wc_get_page_permalink('myaccount')` (page 8). Registration is disabled, so logged-out label must be "تسجيل الدخول", not "إنشاء حساب". |
| Breadcrumb | `woocommerce_breadcrumb()` → "الرئيسية / السلة". |
| Search | `get_product_search_form()`. |
| Nav pill | Requires a real WP nav menu — **none exist** today; creating one (logged) is in scope. |
| Language chip "EN" | Single-language store; omit, or show "ع" purely decoratively — better omit (would imply a switcher that does not exist). |

### Would be a fabricated claim if copied (and the honest equivalent)
| Reference | Problem | Honest equivalent |
|---|---|---|
| Top bar "Free shipping to EU, ID, UK, US & CAN" | No shipping zones; promise of free international shipping is false. | Omit, or show a true statement derived from a configured free-shipping method (e.g. "شحن مجاني للطلبات فوق X ج.م" only if that method exists), or a clearly-labelled demo line "متجر تجريبي — الدفع عند الاستلام (تجريبي)". |
| "Est. Delivery $5.00" | No shipping method exists. | Real flat-rate method or no row. |
| "Taxes +5.00" | No tax configured. | Hide unless `wc_tax_enabled()`. |
| "Discount −0.00" + promo input | Coupons disabled by theme filter; no coupons. | Create a real demo coupon (e.g. `DEMO10`, labelled تجريبي) and re-enable coupons, or drop both. |
| "MEMBER CHECKOUT" | Implies a membership/loyalty programme. | Drop. One "إتمام الطلب" CTA; optionally a quiet "لديك حساب؟ تسجيل الدخول" link (registration is disabled, so no "sign up" promise). |
| Per-item "note/edit" icon | No backing feature. | Drop, or wire to TI Wishlist "نقل إلى المفضلة" (real). |
| In-cart Color/Size dropdowns | Not core WooCommerce; building it is custom work with stock/price edge cases. | Show variation attributes as static text ("اللون: أسود"); link title to the product page for changes. |
| Selection checkboxes + partial checkout | Not a WooCommerce concept; checkout always takes the whole cart. | Drop checkboxes; summary always reflects the whole cart. (Reproducing them with no effect would be misleading.) Keep "حذف الكل" as bulk empty-cart (`WC()->cart->empty_cart()`), with confirmation. |
| Cart badge "8" vs "04" | Inconsistent counts. | Single source of truth via fragments. |
| Tag chips "CLEAN/DAILY/STREET" | Lifestyle marketing tags. | Real category name (e.g. "سماعات", "شواحن") or on-sale badge from real sale price. |
| "DIMS" logged-in user chip | Fine if it reads the real display name of the logged-in user; otherwise "حسابي". |
| Brand wordmark, product photos, product names, "$" | Brand assets / wrong currency. | Replace with نَبْضة wordmark, real media, EGP via `wc_price()` ("ج.م"). |

### RTL mirroring implications
- Whole layout mirrors: list column on the **right** (64%), summary column on the **left** (36%); vertical divider stays between them.
- Row anatomy in RTL: checkbox (if kept) → thumbnail → content on the **right**; price and stepper at the **left** edge of the row. Use CSS logical properties (`margin-inline-start`, `inset-inline-end`, `text-align: start`) so the same CSS works LTR for resale.
- Stepper order visually becomes **+ / qty / −** in RTL if the DOM is `−, input, +` with `direction: rtl`. Decide explicitly: keep minus on the inline-start side (consistent with the mock's "subtract first" reading) or force LTR inside the stepper (`direction: ltr` on the control group) so "−" stays left and "+" right, which is what most Arabic stores do.
- Numerals: WooCommerce Arabic translation uses Western (0-9) digits for prices by default; the monospace-numerals idea maps well to a tabular-figures font. If an Arabic UI font (e.g. IBM Plex Sans Arabic / Cairo / Tajawal) is used for text, pair it with a mono or `font-variant-numeric: tabular-nums` for prices so columns align. Avoid forcing Arabic-Indic digits unless the whole store does.
- Uppercase micro-labels have no Arabic equivalent; achieve the same "system label" feel with a smaller size, letter-spacing 0, slightly lighter weight, and the mono/tabular digits.
- Chevron-down icons are direction-neutral; the breadcrumb slash and the ↗ arrow should mirror (↖) or be replaced with a neutral glyph.
- The nav pill's "⊕" markers stay, but the mega-menu alignment must open inline-start.
- Search field: magnifier icon at the inline-start (right in RTL), placeholder right-aligned.
- Header: logo centred (direction-neutral), search/language on the **right**, wishlist/cart/account on the **left**.
- Card border radii, dotted dividers, pill shapes are symmetric — no change.

### Mobile adaptation (not shown in the reference; required by us)
- < 768 px: single column; list first, summary card below it (or a sticky bottom bar with total + "إتمام الطلب").
- Line item collapses to: thumbnail 72 px on the inline-start, title + attribute text, price under the title; stepper and remove icon on a second line, inline-end.
- Promo input: full width, APPLY button stays nested (min touch target 40 px tall — the mock's 26 px button is too small for touch).
- Nav pill becomes a hamburger/drawer; breadcrumb stays.
- Announcement bar (if kept) single line, truncate.

---

## 6. Acceptance checklist (measurable)

Layout
- [ ] At ≥ 1024 px the cart body is a two-column grid, list ≈ 64% / summary ≈ 36% (acceptable range 60–66 / 34–40), with a 1 px vertical hairline between them. In RTL the list is on the right.
- [ ] Below 768 px the grid collapses to one column, list above summary; no horizontal scroll at 360 px.
- [ ] Summary column is `position: sticky` (top offset = header height) on desktop.
- [ ] Three stacked header bands: announcement bar (optional; ~24–28 px, black), main header (~56–64 px at 1280), breadcrumb/nav row (~48 px), each separated by a 1 px hairline.
- [ ] "السلة" heading and "ملخص الطلب" heading share the same baseline/top offset (~40 px below the nav row).

Line items
- [ ] Row pitch 110–130 px at desktop; rows separated by 1 px dotted/dashed hairlines, no cards/shadows.
- [ ] Thumbnail 80–96 px square, flat `#f6f6f8`-range background, 4 px radius, product image `object-fit: contain` with padding.
- [ ] Row contains, in order (inline-start → inline-end): thumbnail, [chip above title], title (600 weight), attribute text line; then price (tabular numerals) at the inline-end of the title line; remove icon + stepper at the inline-end of the attribute line.
- [ ] Stepper: circular − and + buttons 28–32 px, qty centred, zero-padded 2-digit display ("01"); − disabled or acts as remove at qty 1; + disabled at stock max.
- [ ] Chip above the title is driven by real data (category or sale badge), outline pill, ≤ 11 px text.
- [ ] "حذف الكل" (red, trash icon) at the inline-end of the list header, with a confirmation step.
- [ ] Per-item remove uses WooCommerce's nonce'd remove link / AJAX; quantity changes update totals without a visible full page jump (auto-update or restyled "تحديث السلة").

Summary card
- [ ] One bordered card (1 px hairline, 10–12 px radius, no shadow) containing rows: عدد المنتجات, المجموع الفرعي, [الشحن — only if a method exists], [الضريبة — only if enabled], [الخصم — only if coupon applied], الإجمالي; label inline-start in grey, value inline-end in tabular numerals.
- [ ] Groups inside the card are separated by dotted hairlines; the total row is the last.
- [ ] Promo code input is **inside** the summary card as a pill with the "تطبيق" button nested at the inline-end — present ONLY if coupons are enabled and at least one real coupon exists; otherwise absent.
- [ ] Primary CTA "إتمام الطلب": full-width solid black pill, 44–48 px tall, directly under the card (16 px gap), links to page 7.
- [ ] No second "member checkout" button; at most a quiet login link.
- [ ] Header cart badge count === cart page count at all times (fragments).

Visual language
- [ ] Palette limited to black / white / 2–3 greys + one accent for the badge + semantic red/green on numbers only; no coloured buttons.
- [ ] All controls (search, chips, inputs, buttons, stepper) use full pill radius; cards 10–12 px; thumbnails 4 px.
- [ ] Prices use `font-variant-numeric: tabular-nums` or a mono face; currency rendered by `wc_price()` in EGP.
- [ ] Icons are 1.5 px stroke outline set (consistent family), 16–20 px.
- [ ] No drop shadows anywhere on the cart page.

States
- [ ] Empty cart state designed (message + "العودة للتسوق" CTA, summary hidden).
- [ ] WooCommerce notices (error/info/success) restyled to the hairline/pill language; coupon error and stock error are legible in Arabic.
- [ ] Loading state during cart update (no default blue blockUI); focus rings visible on every interactive element.
- [ ] No fabricated strings: no free-shipping promise, no fake tax/discount rows, no membership checkout, no size/colour dropdowns without a working backend.
- [ ] Demo content labelled "تجريبي" where it is placeholder (e.g. COD gateway title "دفع تجريبي" shown at checkout, not on the cart).
