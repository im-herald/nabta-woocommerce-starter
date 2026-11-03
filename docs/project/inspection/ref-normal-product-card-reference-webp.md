# Reference map: `D:\local-sites\normal-product-card-reference.webp` (product card, regular state)

- Source file: `D:\local-sites\normal-product-card-reference.webp` (752 x 596, WebP)
- Owner classification (filename rule): **EXPLICIT TARGET — product card, regular state (three cards in a row)**
- Inspection method: image opened with the Read tool, plus 3x crops of card 1 (whole card, header strip, bottom info block) and pixel scans/colour sampling with a Pillow script (`npc_probe.py` in the session scratchpad; crops saved under `scratchpad/npc/`). All coordinates below are measured on the 752 x 596 image. The cards are rendered at roughly 199 px wide, so a 1:1 port to a ~280 px catalog column scales by about 1.4; I give both the measured value and the implied ratio where it matters.
- Legend: **OBSERVED** = visible/measured in the image; **INFERRED** = my reading of intent or behaviour, not visible.

---

## 1. Identification

| Item | Finding |
|---|---|
| Page type | **OBSERVED**: an isolated component sheet — three product cards in one row on a flat canvas. No page chrome at all (no header, nav, breadcrumbs, filters, pagination, footer). This is a *card* reference, not a *shop page* reference. |
| Device / viewport | **OBSERVED**: desktop proportions (three ~199 px cards side by side with a 15 px gutter, total 627 px, centred on a 752 px canvas with ~63 px side margins and ~140 px top / ~143 px bottom margins). **INFERRED**: a Dribbble/Behance-style presentation shot, cropped tight around the component. |
| UI state(s) shown | **OBSERVED**: all three cards in the same default/resting state: category label, "In Stock" status, product photo, price, "20% OFF" chip, product name, "Add to cart" primary button, empty (unfilled) heart wishlist button. No hover, focus, pressed, added-to-cart, out-of-stock, or wishlisted state is rendered. No quantity controls, no rating stars, no colour swatches. |
| Mockup vs real site | **INFERRED**: design mockup. Evidence: fictitious product line ("Oslo Relax / Lounge / Accent Chair"), identical "20% OFF" on all three with no struck-through original price, identical "Living Room" category and identical "In Stock" state, perfectly even spacing, flat canvas with no browser frame. |
| Brand shown | **OBSERVED**: no wordmark or logo anywhere. Product names use a generic "Oslo …" naming scheme and the photography shows designer-style lounge chairs (red, tan, dark green). **We do not copy the product names, imagery or furniture category labels**; only layout, hierarchy, surface treatment and interaction patterns are adapted. |
| Language / direction | **OBSERVED**: English, LTR, USD prices with `$` prefix, Title Case labels. |

---

## 2. Section-by-section map (top to bottom)

### 2.0 Canvas and row

- **OBSERVED** canvas colour `#ebebeb` (flat, no gradient).
- **OBSERVED** three cards of equal width: card 1 x 63–262, card 2 x 277–476, card 3 x 491–690 (each ≈ 199 px wide); gutter ≈ 15 px (≈ 7.5 % of a card width). Cards y ≈ 140–453 (≈ 313 px tall). Aspect ratio ≈ 0.64 (w:h), i.e. the card is roughly 1 : 1.57 portrait.
- **OBSERVED** all three cards have identical internal layout; nothing varies except photo, name and price. **INFERRED**: cards are a fixed-height grid item (equal height is natural here because every text slot is single-line).

### 2.1 Card shell

- **OBSERVED** outer surface: light grey `#f3f3f3`, corner radius ≈ 12–14 px (card-1 corner rounds between x 63–72 / y 140–150). No visible border line. A very soft, diffuse drop shadow: pixels just outside the card edge read `#e2e2e2`–`#e9e9e9` against the `#ebebeb` canvas, i.e. ≈ 3–4 % darkening fading out over ~4–6 px. **INFERRED**: `box-shadow: 0 2px 6px rgba(0,0,0,.06)` or similar.
- **OBSERVED** a white inner panel (`#ffffff`) starts at y ≈ 167 and runs to the card bottom, with rounded *top* corners (≈ 10 px) inset flush with the card's left/right edges. The grey outer surface is therefore only visible as a 26 px header strip. Bottom corners of the white panel coincide with the card's bottom corners.
- **OBSERVED** inner horizontal padding ≈ 11–12 px (content starts x 74 in a card that starts at 63; right-hand elements end x 251 in a card that ends at 262). Bottom padding ≈ 10 px (button bottom y 443, card bottom y 453).

### 2.2 Header strip (y 141–166, ≈ 26 px tall)

- **OBSERVED** left: category label "Living Room", grey (`#616161`), ≈ 11 px, regular weight, Title Case, baseline-centred in the strip, left-inset ≈ 14 px.
- **OBSERVED** right: availability "In Stock", green (≈ `#3f9a66`; anti-aliased samples `#7ab28d`/`#529875`), ≈ 11 px, medium weight, preceded by a small green dot (≈ 3 px) with ≈ 4 px gap. Right-aligned to the same inset as the content (ends x ≈ 248).
- **INFERRED**: two-item flex row, `justify-content: space-between`, `align-items: center`.

### 2.3 Image area (y 167–355, ≈ 188 px ≈ 60 % of card height)

- **OBSERVED** background pure white (`#ffffff`); no tinted image well, no gradient, no border.
- **OBSERVED** product photo is a cut-out (transparent-background render) centred in the area, ≈ 115 px wide (x ≈ 100–215, ≈ 58 % of the card width) and ≈ 120 px tall (y ≈ 215–335), with a soft grey contact shadow under the object (pixels `#b1b1b1`→`#d3d3d3` fading between y 314–341 under the red chair). Top padding above the object ≈ 48 px, bottom ≈ 20 px, so the photo sits slightly above the geometric centre.
- **OBSERVED** no overlay elements on the image: no badge, no quick-view, no wishlist icon, no colour swatches. The sale chip is in the info block, not on the photo.

### 2.4 Info block (y 356–404)

- **OBSERVED** row 1 (y ≈ 364–386): price "$229" left (x 74–112, cap height ≈ 15 px → ≈ 20 px font, regular/medium weight, pure black `#000000`, lining proportional numerals, currency symbol same size as digits); "20% OFF" chip right (x 203–251, ≈ 48 x 17 px). Chip: full pill radius, fill very light mint (≈ `#e8f7f0`), 1 px mint border (≈ `#ade5d0`), text green (≈ `#3f9a66`) ≈ 9–10 px, uppercase "OFF". Price and chip are vertically centred on each other.
- **OBSERVED** row 2 (y ≈ 389–404): product name "Oslo Relax Chair", ≈ 11–12 px, regular weight, black, Title Case, single line, left-aligned. Gap price→name ≈ 6 px.
- **OBSERVED** nothing else: no original (struck) price, no rating stars, no review count, no short description, no SKU, no swatches.

### 2.5 Action row (y 413–443, ≈ 30 px tall)

- **OBSERVED** primary button "Add to cart": x 74–218 (≈ 144 px, ≈ 72 % of card width), ≈ 30 px tall, fill near-black `#2c2c2c` (slightly lighter than pure black), radius ≈ 8 px, no border. Label ≈ 11 px, off-white `#ececec`, Sentence case, centred, with a 12 px outline "bag with plus" icon to the left of the label (≈ 6 px gap).
- **OBSERVED** secondary icon button (wishlist): x 220–250 (≈ 30 x 30 px, square), white `#fefefe` fill, 1 px light-grey border (`#dadada`–`#e3e3e3`), radius ≈ 8 px, outline heart icon ≈ 12 px in mid-grey. Gap from primary button ≈ 3–4 px.
- **OBSERVED** gap name→buttons ≈ 9–10 px.
- **INFERRED**: flex row, primary `flex:1`, icon button fixed square equal to the row height.

### 2.6 Order and hierarchy summary

1. Header strip: category (muted) · stock status (green)
2. Image area (dominant, ~60 % of height)
3. Price (largest text) · discount chip
4. Product name (smallest black text; subordinate to price)
5. Add-to-cart (dark, high contrast) · wishlist (ghost)

Visual weight ranks: photo > price > button > chip/stock (green accents) > name > category.

---

## 3. Visual language

### Typography
- **OBSERVED** a single geometric grotesque sans (Inter/Geist/SF-like; double-storey "a", round "O", open "C"); no serif, no display face.
- Size scale (measured at 199 px card width → implied scale at 1.4x): price ≈ 20 px (28), name ≈ 11–12 px (16), category/stock ≈ 11 px (15), button label ≈ 11 px (15), chip ≈ 9–10 px (13).
- Weights: everything regular to medium; nothing bold. Hierarchy is built with **size and colour**, not weight.
- Casing: Title Case for labels and names, Sentence case for the button, uppercase only inside the chip ("OFF").
- Numerals: lining, proportional, same colour and weight as the surrounding text; currency symbol inline, same size.

### Colour palette (approximate)
| Role | Hex | Where |
|---|---|---|
| Canvas | `#ebebeb` | page background |
| Card surface | `#f3f3f3` | header strip / card shell |
| Content panel | `#ffffff` | image + info + actions |
| Primary text | `#000000` | price, name |
| Muted text | `#616161` | category |
| Primary button | `#2c2c2c` | add to cart fill |
| Button label | `#ececec` | add to cart text/icon |
| Success/stock green | ≈ `#3f9a66` | "In Stock" text and dot, chip text |
| Chip fill / border | ≈ `#e8f7f0` / `#ade5d0` | "20% OFF" |
| Hairline | `#dadada`–`#e3e3e3` | heart button border |
| Object shadow | `#b1b1b1` → transparent | under product photo |

Only one accent hue (green) and it is used for exactly two semantic things: availability and discount. Everything else is neutral.

### Iconography
- **OBSERVED** two icons, both 1.5 px-ish outline style, ≈ 12 px: "bag + plus" inside the button, "heart" in the ghost button. No filled icons.

### Imagery
- **OBSERVED** studio cut-outs on white with a soft contact shadow; object fills ~58 % of the card width; consistent scale and three-quarter angle across cards. No cropping to the bleed, no tinted well, no rounded photo frame.

### Surfaces
- Card radius ≈ 12–14 px, inner panel radius ≈ 10 px, button radius ≈ 8 px, chip radius full.
- No visible borders on the card; a hairline only on the ghost icon button.
- One subtle ambient shadow on the card; no divider lines anywhere (the header/body separation is done by surface tone, not a rule).

### Density
- Compact: ~12 px padding, ~6–10 px vertical gaps, 26 px header strip, 30 px controls. Height budget ≈ 8 % header, 60 % image, 15 % info, 10 % actions, 7 % padding/gaps.

---

## 4. Interactions

### Visible or implied
- **OBSERVED** none rendered. Every card is in the identical resting state.
- **INFERRED** from affordances: "Add to cart" is a click action (bag + plus icon → AJAX add); heart is a toggle (empty outline → filled when saved); "In Stock" is a status indicator, not a control; "20% OFF" is a static chip; the photo and the name are presumably links.

### Hidden states we must design (not shown in the reference)
- Button hover / active / focus-visible (keyboard ring must be visible on the dark fill).
- Adding (loading spinner or label swap) and added (success: "تمت الإضافة" / "عرض السلة" link, which WooCommerce injects as `.added_to_cart`).
- Out of stock: header status in red/grey ("غير متوفر"), button disabled or replaced by "اقرأ المزيد".
- Variable product: button becomes "اختر الخيارات" (select options) and must not pretend to add.
- No discount: chip absent — the layout must not leave a hole (price row stays left-aligned, chip slot collapses).
- Discount present: must show struck original price next to/under the sale price (the mock omits it — see §5).
- Wishlisted: heart filled/tinted; wishlist loading; wishlist plugin absent (graceful no-op).
- Long product names: two-line clamp with ellipsis; the mock only shows single-line names.
- Missing image: placeholder tile.
- Card focus-within and link hover (the mock shows no card-level hover).
- Skeleton/loading for AJAX-filtered grids (optional).

---

## 5. Adaptation notes for an Arabic RTL WooCommerce electronics store

### Maps 1:1 to WooCommerce data
| Mock element | Woo source | Note |
|---|---|---|
| Category label | `$product->get_category_ids()` / `wc_get_product_category_list()` (first term) | Electronics categories, e.g. "هواتف", "لابتوبات", "سماعات" (must come from real terms) |
| "In Stock" | `$product->is_in_stock()` / `get_availability()` | Already emitted by the theme as `.retail-stock` ("متوفر في المخزون التجريبي" / "غير متوفر") in `functions.php:24` (not on the front page); `front-page.php:10` uses `.home-stock` |
| Price | `$product->get_price_html()` | Prints `<del>`/`<ins>` automatically when on sale; the theme styles `.price` and `.price del` in `cards.css:22-30` |
| "20% OFF" chip | `$product->is_on_sale()` + computed `round((regular - sale)/regular*100)` | Only when a real sale price exists; Woo's `.onsale` badge is already styled in `cards.css:45-46` (dark green, could be re-skinned as the mint chip) |
| "Add to cart" | `woocommerce_template_loop_add_to_cart()` → `a.button.ajax_add_to_cart` | Simple products 15–22 add via AJAX; variable product 23 renders "اختر الخيارات" and links to the product page |
| Heart | TI WooCommerce Wishlist shortcode, already wrapped in `.card-save` in `storefront.php:13` and styled in `cards.css:47-48` | Wishlist page 44 exists |
| Product photo | `woocommerce_template_loop_product_thumbnail()` | Current theme gives images a tinted well `#f5f6f2` (`cards.css:14`); the mock uses pure white — decide which (white matches the mock, tinted hides JPEG edges on non-cut-out photos) |

### Would be a fabricated claim if copied verbatim
- "20% OFF" on every card without a struck-through original price. In the mock the discount is decorative. Honest equivalent: chip only when `is_on_sale()`, percentage computed from real regular/sale prices, and `<del>` original price shown (WooCommerce requires it anyway via `get_price_html()`). Products 15–23 currently have no sale prices on record in the known facts, so by default **no card shows a chip** unless a real sale price is set.
- "In Stock" on every card as a fixed label: must reflect real stock status per product (all current demo products are in stock, which is fine, but the string must be data-driven).
- "Living Room" category: replaced by the product's real primary category term.
- Nothing else in this mock is a claim (no timers, financing, free shipping, reviews, Google login, eco badges) — this reference is low-risk.
- Existing theme honesty labels must survive: `nabta-illustrative` ("صورة توضيحية" / "صورة توضيحية لا تعرض الألوان" for product 23, `functions.php:7`) has no slot in the mock; place it as a tiny muted line under the image or inside the header strip's left slot beneath the category.

### RTL mirroring
- Header strip: category sits at the **right** (inline-start), stock status at the **left** (inline-end); the green dot goes to the *right* of the "متوفر" text when using `margin-inline-end`, i.e. still reads first in RTL.
- Info row: price right, chip left. Name right-aligned.
- Action row: primary button starts from the right, heart at the far **left**; inside the button the bag icon goes to the **right** of the label (use `gap` + logical order, not `margin-left`).
- Price numerals: Arabic store, keep Western digits or Arabic-Indic per the existing theme convention (the theme currently renders Woo prices with the site locale; do not hard-code a currency symbol as in "$229" — use `wc_price()` output).
- All offsets in CSS must be logical (`padding-inline`, `inset-inline-end`), as the current `cards.css` already does except `padding-left:44px` on lines 50–51, which is a physical offset reserved for the wishlist overlap and should be reviewed when restyling.

### Mobile adaptation
- The mock is desktop only. Below ~700 px the theme already drops to a denser card (`cards.css:53-59`: 9 px padding, 15 px title, 19 px price, 12 px button). Keep the mock's structure but: two columns, header strip can keep both items at 11 px; button label may shrink to icon-only ("bag +") with `aria-label` at < 360 px, heart stays 36 px min touch target (mock's 30 px is below the 44 px guideline; use ≥ 40 px on touch).
- Image area ratio: fix with `aspect-ratio: 1 / 1` or `4 / 5` instead of the mock's absolute 188 px so columns stay equal-height.

### Fit with the current theme (for the implementer)
- Current card (`cards.css:2-8`): white, 1 px `#dce3dc` border, 14 px radius, 12 px padding, no shadow, no header strip, bold 18 px title above a 23 px price, light-green bordered button that turns dark green on hover. The mock inverts two of these: name is *smaller and lighter than the price*, and the primary button is *dark by default*. Moving to the mock means: add a header strip (category + stock), demote the title (regular weight, 15–16 px, 2-line clamp), restyle the button to the brand dark (`#173f35`) with an icon, convert the stock text from a line under the title to the header slot, convert `.onsale` to a mint pill placed in the price row, and give the wishlist button the ghost-square treatment next to the CTA. Keep Woo's native markup and hooks (the file's own rule on `cards.css:1`).

---

## 6. Acceptance checklist (measurable)

Layout
- [ ] Shop grid shows 3 cards per row at ≥ 1024 px with a gutter of 6–8 % of card width (mock: 15 px / 199 px ≈ 7.5 %); 2 per row ≤ 700 px.
- [ ] Card aspect ratio between 1:1.5 and 1:1.6 (w:h) at desktop with single-line names; equal heights across a row.
- [ ] Card: radius 12–14 px, no visible border (or ≤ 1 px at ≤ 8 % contrast), one soft ambient shadow (≤ 8 % black, ≤ 8 px blur).
- [ ] Header strip 24–28 px tall on a tinted surface (≈ 3–5 % darker than the content panel); content panel white with ≈ 10 px top corners.
- [ ] Inner padding 12 px desktop / 9–10 px mobile; vertical gaps price→name ≈ 6 px, name→actions ≈ 10 px.
- [ ] Image area ≈ 55–60 % of card height, product centred, object ≈ 55–65 % of card width.

Content and data
- [ ] Header strip: real primary category term at inline-start; real stock status at inline-end with a 3–4 px status dot; stock string comes from `is_in_stock()`.
- [ ] Price row: `get_price_html()` output; sale price primary, `<del>` original visible when on sale; no hard-coded currency.
- [ ] Discount chip appears only when `is_on_sale()` is true and shows the real rounded percentage; chip absent otherwise with no empty slot.
- [ ] Product name: regular weight, 15–16 px, ≤ 2 lines with clamp; visually subordinate to the price (price ≥ 1.4x the name size).
- [ ] Honesty label (`nabta-illustrative`) still rendered for products 15–23.

Actions
- [ ] Primary "أضف إلى السلة" button: dark fill, ≥ 40 px tall on touch, ≈ 72 % of the row width, 8 px radius, outline cart/bag icon at inline-start of the label, Woo `ajax_add_to_cart` classes intact; shows added/ view-cart state after success.
- [ ] Variable product (ID 23) button reads "اختر الخيارات" (or equivalent) and links to the product page; never AJAX-adds.
- [ ] Wishlist ghost square button next to the CTA, equal to the button height, 1 px hairline, outline heart; filled/tinted when the product is in the wishlist; hidden gracefully if the wishlist plugin is inactive.
- [ ] Keyboard: visible focus ring on the dark button and the heart; card `:focus-within` state kept.

Visual language
- [ ] One accent hue only (store green) used for stock and discount; all other card text neutral.
- [ ] Hierarchy by size/colour, not weight (no bold titles).
- [ ] Icons outline style, 12–16 px, consistent stroke.

RTL
- [ ] Category at the right, stock at the left; price right, chip left; heart at the far left of the action row; all offsets logical (`inline-start/end`), verified in a `dir="rtl"` screenshot at 1280 px and 390 px.
