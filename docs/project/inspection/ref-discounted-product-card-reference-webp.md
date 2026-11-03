# Reference map: `D:\local-sites\discounted-product-card-reference.webp` (product card, on-sale state)

- Source file: `D:\local-sites\discounted-product-card-reference.webp` (1024 x 768, WebP)
- Owner classification (filename rule): **EXPLICIT TARGET — product card, on-sale state**
- Inspection method: image opened with the Read tool, plus 3x crops of six regions and pixel sampling / bounding-box measurement with two Pillow scripts (`card_probe.py`, `card_probe2.py` in the session scratchpad). All pixel coordinates are measured on the 1024 x 768 image. The card itself is 360 px wide at that scale, which is close to a real phone-width card or a desktop grid tile, so px estimates can be read roughly 1:1.
- Legend: **OBSERVED** = visible/measured in the image; **INFERRED** = my reading of intent or behaviour, not visible.
- Related site facts checked for section 5 (read-only, via `wpx eval`): products 15, 17, 19, 21 are on sale (12,999→10,999; 24,999→22,999; 1,999→1,499; 499→399 EGP), none has a sale schedule (`date_on_sale_from/to` empty), all have 0 reviews, only products 19 and 23 have one gallery image besides the main image, currency EGP with `left_space` position and 2 decimals, reviews enabled globally.

---

## 1. Identification

| Item | Finding |
|---|---|
| Page type | **OBSERVED**: a single, isolated product card component (not a page). It shows a sale header band, a product photo with wishlist + gallery counter, a feature chip, title, struck-through regular price, sale price and an "Add to cart" button. |
| Device / viewport | **OBSERVED**: no device frame, no browser chrome, no cursor. The card (360 x ~572 px) floats on a white canvas with a faint decorative grid. **INFERRED**: a component presentation shot (Dribbble/Figma style). The 360 px width matches a mobile card or a 3–4 column desktop grid tile; nothing in the image fixes the viewport. |
| UI state(s) shown | **OBSERVED**: on-sale state ("30% sale off" band with a live-looking countdown `00 : 24 : 02`), wishlist heart in the **unselected** (outline) state, gallery counter at the first slide (`1 / 10`), default (non-hover) "Add to cart" button, product in stock (no out-of-stock treatment visible). No hover, focus, pressed, loading, added, or disabled state is rendered. |
| Mockup vs real site | **INFERRED**: a design mockup. Evidence: the maths are inconsistent — $300.00 → $245.00 is an 18.3 % discount, not 30 %; the counter says 10 images for a single-garment product; a timer with no label (hours? minutes?); decorative grid canvas and tinted drop shadow typical of portfolio shots. |
| Brand shown | **OBSERVED**: no logo or brand name. The product is a "Gardener's Jacket" (olive linen jacket photographed in a greenhouse) with a "Carbon Neutral" chip; the palette (lime green header) reads as an eco/fashion brand. **We copy no imagery, product name, claim text or the lime-on-black identity verbatim; only layout, hierarchy and interaction patterns are adapted.** |
| Language / direction | **OBSERVED**: English, LTR, USD, Western lining numerals with two decimals. |

---

## 2. Section-by-section map (top to bottom)

### 2.0 Canvas and card frame
- **OBSERVED** canvas: pure white `#ffffff` with a very faint grid of greenish-grey lines (`#ecf2e7`–`#f8f8f8`, 1–3 px wide, irregular pitch of roughly 120–135 px, fading towards the edges). Pure decoration for the shot; **not** a UI element.
- **OBSERVED** card bounds: x 332–692 (**360 px wide**), y ≈ 94–666 (**≈ 572 px tall**). Aspect ≈ 0.63 (portrait).
- **OBSERVED** outer corner radius: very large, ≈ 36–40 px (the green fill at x = 340 only begins at y = 108 although the top edge is at y = 94).
- **OBSERVED** card is a two-surface stack: a lime green "sleeve" (`#c5ffb3`) occupying the top ≈ 56 px plus the full width behind the photo, and a white body (`#ffffff`) from the photo bottom (y ≈ 482) to the card bottom. The white body appears to sit *on top of* the green sleeve with its own large radius, giving the impression of a green tab above a white card.
- **OBSERVED** shadow: a large, soft, **green-tinted** drop shadow below the card (sampled `#bed0b5` at 8 px below the bottom edge, fading to `#d2dfca` at ~70 px, and almost nothing at the sides `#f8f8f8`). **INFERRED** CSS equivalent: `box-shadow: 0 32px 64px -16px rgba(40, 80, 30, 0.30)` (y-offset heavy, large blur, colour derived from the green).
- Hierarchy: **sale band → photo (with 2 overlays) → chip → title → divider → price + CTA row**. There is no header, nav, breadcrumb, footer, form, select, stepper, progress or overlay in this reference.

### 2.1 Sale header band (y 94–150, ≈ 56 px tall, green `#c5ffb3`)
Left group (x 353–462, vertically centred at y ≈ 122):
- **OBSERVED** discount icon: a black, filled, scalloped "seal/badge" glyph with a percent sign cut out, ≈ 17 x 14 px, at x 353–370. Inset from the card edge ≈ 21 px.
- **OBSERVED** label "**30%** sale off": "30%" in bold (≈ 700), "sale off" in regular weight, same size (cap height ≈ 13 px → ≈ 17 px font), black `#000000`. Gap icon→text ≈ 6 px.
Right group (x 588–672, same centre line):
- **OBSERVED** countdown: three black (`#000000`) rounded squares, each ≈ 20 x 22 px (y 111–132), radius ≈ 5 px, containing two white (`#f8fef5`) bold digits ≈ 12 px: `00`, `24`, `02`. Separators are black colons at x ≈ 613 and ≈ 646, i.e. ≈ 13–15 px between boxes. Right edge of the last box = 672, i.e. 20 px from the card edge.
- **OBSERVED**: there is no unit label (no "h / m / s", no "ends in"). **INFERRED**: hours : minutes : seconds remaining on the sale.
- Band bottom: the photo panel starts at y ≈ 150, so the band's visual height is ≈ 56 px with content centred (≈ 17 px padding top/bottom around the 22 px timer boxes).

### 2.2 Product photo panel (x ≈ 335–688, y ≈ 150–482; ≈ 353 x 332 px, aspect ≈ 1.06:1)
- **OBSERVED**: the photo is inset ≈ 4 px from the green sleeve on the left/right (the sleeve shows as a thin lime hairline at the sides) and sits directly on the band above. Photo corner radius ≈ 28–32 px on all four corners (the top corners are visibly rounded against the green).
- **OBSERVED** imagery: full-bleed editorial photograph, object-fit cover, centred crop on the torso of a model; the background is a dark greenhouse (`#092a08`-ish greens), the subject is olive/khaki. No white studio background, no padding, no inner border. The photo is darkened/blurred towards the top so the white overlays stay legible (**INFERRED** as a gradient scrim; the top ≈ 60 px of the photo look softer than the middle).
- **OBSERVED** overlay top-left: outline **heart** icon (wishlist), white `#fbfff5`, ≈ 18 x 16 px, stroke ≈ 2 px, no circle or backing plate, at x 359–377 / y 175–191 (≈ 24 px from the photo's left edge and ≈ 25 px from its top).
- **OBSERVED** overlay top-right: gallery counter text "**1** / 10": "1" bold, "/ 10" regular, white, ≈ 14 px, right-aligned ending ≈ 20 px from the photo's right edge, on the same baseline as the heart (y ≈ 183). **INFERRED**: the photo is a swipeable carousel of 10 images; the counter would update on swipe/arrow. No arrows or dots are drawn.

### 2.3 White body (y ≈ 482–666; inner horizontal padding 20 px: content x 352–672)
Vertical rhythm measured on the image (top → bottom):

| y (px) | Element | Gap from previous |
|---|---|---|
| 482 | photo bottom edge | — |
| 498–529 | **feature chip** "Carbon Neutral" (31 px tall) | 16 px |
| 536–555 | **title** "Gardener's Jacket" cap/x-height box (font ≈ 26 px) | ≈ 7 px to glyph top (≈ 12 px line box gap) |
| 577 | **dashed divider** (1 px) | 22 px below title glyphs |
| 597–611 | **regular price** "$300.00" struck (font ≈ 15 px) | 20 px |
| 618–641 | **sale price** "$245.00" (font ≈ 30 px, bold) | 7 px |
| 599–651 | **CTA** "Add to cart" (right-aligned, 155 x 52 px) | top aligned with the price block |
| 666 | card bottom edge | 15 px below the CTA, 25 px below the price baseline |

Component detail:
- **Feature chip** — **OBSERVED**: pill, background `#ebf4e6` (very light green), no border, x 348–469 (≈ 121 px wide), 31 px tall, fully rounded. Leading leaf icon (filled, green `#21a305`/`#32ae0c`, ≈ 13 px), then "Carbon Neutral" in black regular ≈ 13 px. Inner padding ≈ 10 px.
- **Title** — **OBSERVED**: "Gardener's Jacket", one line, black `#000000`, ≈ 26 px, medium weight (≈ 500; strokes clearly lighter than the bold price), tight letter-spacing, sentence case with an apostrophe. Left-aligned at x 352.
- **Divider** — **OBSERVED**: 1 px dashed line at y 577, `#e5e5e5`, spanning the full inner width (x 352–672); roughly 1:2 dash/gap ratio (115 dark px over 320 px). A dashed, not solid, rule.
- **Price block** (left) — **OBSERVED**: regular price "$300.00" in grey `#727272`, ≈ 15 px, regular weight, with a line-through; directly below, sale price "$245.00" in black, ≈ 30 px, bold (≈ 700), lining tabular-looking numerals. The two lines are left-aligned to the chip and title; the sale price is the heaviest text on the card.
- **CTA** (right) — **OBSERVED**: black `#000000` pill button, 155 x 52 px (radius 26 px), white content: outline cart icon ≈ 20 px (2 px stroke, with wheels) then "Add to cart" in white `#fefefe`, ≈ 16 px, semibold (≈ 600). Icon→text gap ≈ 10 px; horizontal padding ≈ 22 px. No border, no shadow, no arrow. Right edge 20 px from the card edge.

Alignment summary — **OBSERVED**: everything in the white body sits on a 20 px inset grid (chip, title, divider, prices start at x 352; divider and CTA end at x 672). The band content also uses ≈ 20 px insets. The photo is the only element that bleeds to ≈ 3–4 px from the edge.

---

## 3. Visual language

### Typography
- **OBSERVED** one geometric grotesque family throughout (double-storey "a", round "G" with a spur, narrow "t", straight-sided "0" and "2", lining numerals). It resembles Manrope / Plus Jakarta Sans / Aeonik-class faces; the exact font cannot be identified from pixels and must not be claimed.
- Scale (image px): sale price 30 px bold → title 26 px medium → label 17 px (bold number + regular words) → CTA 16 px semibold → counter 14 px → chip 13 px → timer digits 12 px bold → regular price 15 px regular.
- Casing: sentence case everywhere ("Add to cart", "sale off"); no uppercase tracking anywhere. Mixed weight *inside* a line is the main emphasis device ("**30%** sale off", "**1** / 10").
- Numerals: Western, lining, two decimals with a leading currency symbol and no thousands separator needed.

### Colour palette (sampled)
| Role | Hex (approx.) | Where |
|---|---|---|
| Lime accent (sale sleeve) | `#c5ffb3` | header band / sleeve behind the photo |
| Chip tint | `#ebf4e6` | feature chip background |
| Leaf / icon green | `#21a305` – `#32ae0c` | chip icon |
| Ink | `#000000` | all primary text, timer boxes, CTA, discount icon |
| Muted text | `#727272` | struck regular price |
| Divider | `#e5e5e5` | dashed rule |
| Surface | `#ffffff` | card body |
| On-dark text | `#f8fef5` / `#fefefe` | timer digits, heart, counter, CTA label |
| Shadow tint | `#bed0b5` → `#d2dfca` | under the card |
| Photo greens | `#092a08` and olive mid-tones | imagery only |

Contrast: black on `#c5ffb3` ≈ 18:1; black on `#ebf4e6` ≈ 18:1; white on black 21:1; `#727272` on white ≈ 4.7:1 (passes AA for the small struck price, barely). White overlays on the photo rely on the dark crop/scrim and would fail on a light product photo (relevant: our electronics photos have light backgrounds, see section 5).

### Iconography
- **OBSERVED** mixed: outline icons for actions (heart 2 px stroke, cart 2 px stroke, ≈ 18–20 px), **filled** icons for status (scalloped percent seal, leaf). All monochrome (black on green, white on photo/black, green on tint). No icon backplates except that the timer digits sit in black boxes.

### Imagery treatment
- **OBSERVED** full-bleed editorial photo, cover crop, large radius, dark/moody background, overlays placed directly on the photo. No padding box, no product-on-white.

### Surfaces, radii, borders, shadows, dividers
- Radii family: card ≈ 36–40 px; photo ≈ 30 px; CTA and chip fully rounded (pill); timer boxes ≈ 5 px.
- No borders anywhere; separation is achieved by colour blocks (green vs white), the dashed divider and the shadow.
- One shadow only (the card's green-tinted, downward, very soft shadow). Overlays and buttons are flat.

### Density
- **OBSERVED** spacious: 20 px inset grid, 16–22 px vertical gaps, 52 px CTA, 56 px header band. Roughly 7 information items on a 360 x 572 card. One card ≈ 8 text tokens; it is a "hero" card, not a dense catalogue tile.

---

## 4. Interactions visible or implied

Visible / implied by the reference:
- **Countdown** (OBSERVED static digits; INFERRED live HH:MM:SS ticking, ending the sale state when it reaches zero).
- **Wishlist toggle** (OBSERVED outline = not saved; INFERRED filled heart = saved, with an optional count/toast).
- **Gallery carousel** (OBSERVED `1 / 10`; INFERRED swipe/arrow navigation updating the counter; possibly hover-to-advance on desktop).
- **Add to cart** (OBSERVED default state; INFERRED press → loading → "added" confirmation; the card has no quantity stepper, so quantity 1 is implied).
- **Card as link** (INFERRED: tapping the photo or title opens the product page; the reference draws no affordance for it).
- **Chip** is informational only (no interaction implied).

Hidden states we must design (none are in the image):
- **Hover** (desktop): card lift/shadow change, CTA inversion, heart fill preview, carousel arrows appearing.
- **Focus-visible**: ring on the card link, heart, carousel controls and CTA (black ink or lime on white; must be visible on the photo).
- **Loading**: skeleton for the photo/title/price; CTA spinner while the AJAX add-to-cart runs; timer before hydration (render server-side digits, avoid "00:00:00" flash).
- **Added / success**: CTA label swap ("تمت الإضافة") + the existing mini-cart feedback (`nabta-cart-feedback` in the theme) and "عرض السلة" link.
- **Error**: add-to-cart failure (stock changed), wishlist failure for guests if the plugin requires login.
- **Empty / degraded**: no sale (band hidden or neutral), no gallery (counter hidden), no image (placeholder), long title (2-line clamp), out of stock (CTA disabled, "غير متوفر"), variable product (CTA "اختر الخيارات", price "من …"), sale without end date (no timer), timer expired (sale band removed on next render).
- **Disabled**: out-of-stock CTA, wishlist while request in flight.
- **Pressed / active** on touch (scale 0.98 or colour darken).

---

## 5. Adaptation notes for an Arabic RTL WooCommerce electronics store

### 5.1 Maps 1:1 to WooCommerce data
| Reference element | WooCommerce source | Notes |
|---|---|---|
| Struck regular price + sale price | `$product->get_price_html()` → `<del>` / `<ins>` | Already styled in `cards.css` lines 22–30 (`.price` 23 px `#173f35`, `del` 12 px `#657068`). Format will be `EGP 10,999.00` (currency `left_space`, 2 decimals). Decision: whether to switch `woocommerce_price_num_decimals` to 0 for EGP (log in PROGRESS.md if changed). |
| "30% sale off" | computed from `get_regular_price()` / `get_sale_price()` for simple products; `woocommerce_sale_flash` filter replaces the default "تخفيض!" badge | Real values: #15 15 %, #17 8 %, #19 25 %, #21 20 %. For variable #23 (not on sale) and any variable on sale, show "تخفيض" or "حتى X%" from min/max variation prices, never a single invented figure. Round down, not up. |
| Countdown | `get_date_on_sale_to()` | **Currently empty on every product**, so a timer would be a fabricated claim today. Honest rule: render the timer only when `date_on_sale_to` is set and within e.g. 7 days; otherwise show the band without the timer. Optionally schedule a real demo sale end on one product (data change → log in PROGRESS.md). Add a unit label or `aria-label` ("ينتهي خلال"). |
| Heart / wishlist | TI WooCommerce Wishlist loop button, already injected in `.card-save` (`storefront.php` line 13; positioned top-left 40 px circle by `upgrade.css` line 37) | Keep the plugin markup; restyle to the overlay look. The plugin provides the saved state class `tinvwl-product-in-list` (styled `cards.css` line 48). |
| `1 / 10` counter | `1 + count($product->get_gallery_image_ids())` | Only #19 and #23 have a gallery (1 extra image each → "1 / 2"); others would show "1 / 1". Rule: render the counter/carousel only when ≥ 2 images. |
| Add to cart | `woocommerce_template_loop_add_to_cart` (AJAX for simple products; "اختر الخيارات" for variable per `functions.php` line 37) | Button label text already filtered to Arabic. |
| In-stock / out-of-stock | `is_in_stock()`, stock quantity (all products instock, qty 4–20) | The theme already prints `retail-stock` text (`functions.php` line 24); the reference has no stock line, so decide whether to keep it as a small line or drop it on cards. |
| Card link | `woocommerce_template_loop_product_link_open/close` | Native. |

### 5.2 Fabricated-claim risks if copied verbatim → honest equivalent
- **Countdown timer** with no real end date → show only from a real `date_on_sale_to`; otherwise omit (see above).
- **"Carbon Neutral" chip** → an environmental claim we cannot back. Honest equivalents that exist in data: the theme's demo label "صورة توضيحية" (`functions.php` line 7, class `nabta-illustrative`), the product category ("الموبايلات" etc.), or a real attribute such as the colour for #23 ("أزرق / أسود"). A rebrand setting could allow the client to supply their own true chip text per product (product tag or meta), default **empty**.
- **"30%"** that does not match the prices → always compute from the real prices.
- **"1 / 10"** gallery count → compute from the real gallery; never a placeholder.
- Not present in this reference but to keep in mind for the card family: review counts/stars (all products have 0 reviews — hide stars rather than show 0 or fake 4.8), "free shipping" (no shipping zones exist), installments, warranties.
- Product photography: our products are electronics on light backgrounds (`cards.css` line 14 uses `object-fit: contain` on `#f5f6f2`). The reference's white overlays on a dark cover-cropped photo will not work on a white phone render; use a tinted backplate (white circle, as the theme already does for the heart) or a subtle top scrim, and keep `contain` so devices are not cropped.

### 5.3 RTL mirroring
- Sale band: discount icon + label at the **right**, countdown at the **left**. The countdown digits must stay LTR (`direction:ltr; unicode-bidi:isolate`) so `00:24:02` reads as time, not reversed; Arabic label "خصم 30%" with the percent sign after the number (Arabic uses `٪` or `%`; keep `%` with Western digits for consistency with prices).
- Photo overlays: heart to the top-**right** (start), counter to the top-**left** (end). Today the theme puts `.card-save` at `left:21px` (end side) — this needs to flip if we follow the reference's start-side heart; the WooCommerce `.onsale` badge is at `right:23px` (`upgrade.css` line 36) and would collide with a start-side heart, so the sale badge must move into the header band.
- White body: chip, title and prices right-aligned; CTA at the **left** end of the price row; inside the CTA the cart icon precedes the text on the right (`flex-direction` follows direction automatically with logical properties).
- Use logical properties (`padding-inline`, `inset-inline-start`) everywhere so the same CSS serves an LTR client export.
- Strikethrough on Arabic-script prices: `del` renders fine; ensure `ins` has `text-decoration:none` (already done in `home.css`).
- Numerals: keep Western digits for prices and timer (matches the existing catalogue and Egyptian retail norms such as the Dubai Phone / Raya references); do not mix Eastern-Arabic digits.

### 5.4 Mobile adaptation
- The reference card is 360 px, i.e. one card per row on a phone. Our catalogue uses a 2-column grid under 700 px (`upgrade.css` line 46: `repeat(2, …)`, image height 155 px, padding 9 px). At ≈ 165 px per card the reference's band cannot hold label + timer side by side: options are (a) label only, timer hidden below 480 px; (b) stack label over timer; (c) single-column "hero" card for sale items on the homepage and a compact variant in grids.
- CTA becomes full-width below the price (or icon-only 44 x 44 pill at the left of the price row) — keep ≥ 44 px touch targets.
- Title: `-webkit-line-clamp: 2` with a fixed line box so prices align across the grid (current theme uses `min-height` for this).
- Reduce radii proportionally (card 20–24 px, photo 14–16 px) so the corners do not eat the small image.
- Photo aspect: fix 1:1 with `contain` for electronics so the grid stays even.

### 5.5 Where the existing theme already differs (OBSERVED in CSS, for the gap list)
- Card: 1 px border `#dce3dc`, radius 14 px, padding 12 px (`cards.css` lines 2–8) vs reference: borderless, radius ≈ 38 px, 20 px inset, green sleeve + shadow.
- Image: `contain` on `#f5f6f2`, radius 10 px, 12 px bottom margin (`cards.css` lines 11–15) vs full-bleed cover with overlays.
- Title 18 px bold, min-height 58 px (`cards.css` lines 16–21) vs 26 px medium single line.
- Price 23 px `#173f35`, del 12 px (`cards.css` lines 22–30) vs 30 px black bold + 15 px grey struck, stacked.
- Button: light `#f0f5ef` block with 8 px radius, 46 px tall, full width (`cards.css` lines 36–40) vs black pill 155 x 52 px beside the price.
- Sale badge: lime `.onsale` square at top-right over the image (`upgrade.css` line 36) vs header band with icon + computed percent + timer.
- Wishlist: 40 px white circle at top-left (`upgrade.css` line 37) vs bare outline heart at top-start.
- No chip, no gallery counter, no dashed divider in the current theme; it does print an extra "صورة توضيحية" and stock line the reference lacks.

---

## 6. Acceptance checklist (measurable, compare our on-sale card to this reference)

Layout and structure
1. Card is a single column stack in this order: sale band → image → chip (optional) → title → dashed divider → price block + CTA row. No other elements between them.
2. Card has no border; outer radius ≥ 24 px (desktop ≥ 1024 px: 32–40 px), with one soft downward shadow (blur ≥ 40 px, y-offset ≥ 16 px, colour tinted from the accent, alpha ≤ 0.35).
3. Sale band height 48–60 px with the accent background spanning the full card width; the image panel sits inside the accent sleeve with a 3–6 px reveal on the sides and radius ≥ 24 px at ≥ 1024 px.
4. Inner content inset is 20 px (±2) on both sides of the white body; the chip, title, divider, prices and CTA edges align to that inset.
5. Vertical rhythm in the body (desktop): image→chip 16 px, chip→title 12 px, title→divider 20–24 px, divider→price block 20 px, CTA bottom→card bottom 16 px (all ±4 px).
6. Price block (regular struck above sale) is at the inline-start side; CTA is at the inline-end side of the same row, top-aligned.
7. Image aspect ratio is fixed (1:1 or 1.06:1) and identical across all cards in a grid; electronics images use `object-fit: contain` (no cropping of devices).

Content and data truth
8. The percentage in the band equals `floor((regular − sale) / regular × 100)` from the real WooCommerce prices (e.g. product 19 shows 25 %, product 21 shows 20 %); a variable product shows "تخفيض" / "حتى X%" instead.
9. The countdown is rendered only when `date_on_sale_to` is set; it shows HH:MM:SS (or D:HH:MM beyond 24 h) in an LTR-isolated span with an Arabic unit label or `aria-label`; the band without a date shows no timer and no empty boxes.
10. The gallery counter appears only when the product has ≥ 2 images, and its "N" equals 1 + gallery image count (product 19 → "1 / 2").
11. The chip is empty by default; when present, its text comes from real product data (category/attribute/tag or the "صورة توضيحية" demo label), never a sustainability/financing/shipping claim.
12. Prices use `get_price_html()` markup (`del` + `ins`), EGP, Western digits, and the sale price is the largest text on the card (≥ 1.1× the title size, weight ≥ 700); the regular price is ≤ 0.55× the sale price size, grey (contrast ≥ 4.5:1 on white) and struck through.
13. No stars/ratings are rendered while review count is 0; no stock line claims more than `is_in_stock()`.

RTL and typography
14. In RTL, the discount icon + label sit at the right of the band and the timer at the left; the heart overlays the top-right of the image, the counter the top-left; the CTA's cart icon precedes its text on the right.
15. Title is sentence case, weight 500–600, single line at ≥ 1024 px with ellipsis or 2-line clamp at smaller widths; the line box height is fixed so prices align across a row of cards.
16. Timer digits and prices use lining tabular Western numerals (`font-variant-numeric: tabular-nums`) so the timer does not jitter.

Interaction and states
17. CTA is a pill (radius ≥ half its height), ≥ 44 px tall on mobile and 48–52 px on desktop, with icon + label, and has distinct hover (inverted or darkened), focus-visible (visible ring on both white and the accent), loading (spinner, disabled) and added ("تمت الإضافة" + mini-cart feedback) states.
18. Heart toggles via the TI Wishlist AJAX button and shows a filled saved state; the overlay stays ≥ 3:1 against the image via a backplate or scrim; target size ≥ 40 x 40 px.
19. Whole card (image + title) links to the product with a visible focus ring; the link does not wrap the CTA or heart (no nested interactive elements).
20. Out-of-stock variant: band hidden, CTA disabled and labelled "غير متوفر"; variable product variant: CTA "اختر الخيارات", price "من …".

Responsive
21. ≤ 480 px: cards are either 1-per-row at reference proportions or 2-per-row with the band reduced to label-only (timer hidden), CTA full-width or icon-only ≥ 44 px, radii reduced to 16–24 px; no horizontal overflow at 360 px viewport.
22. Prefers-reduced-motion: the countdown still updates text but no card lift/scale animation runs.

---

## Appendix: measurement table (image px)

| Element | x-range | y-range | size |
|---|---|---|---|
| Card | 332–692 | ≈ 94–666 | 360 x ≈ 572 |
| Sale band content line | — | centre y ≈ 122 | band ≈ 56 tall |
| Discount icon + label | 353–462 | 115–128 | text ≈ 17 px |
| Timer boxes | 588–606 / 621–639 / 654–672 | 111–132 | ≈ 20 x 22 each |
| Photo | ≈ 335–688 | ≈ 150–482 | ≈ 353 x 332 |
| Heart | 359–377 | 175–191 | 18 x 16 |
| Counter "1 / 10" | ≈ 632–668 | ≈ 176–190 | text ≈ 14 px |
| Chip | ≈ 348–469 | 498–529 | 121 x 31 |
| Title glyphs | 352–574 | 536–555 | font ≈ 26 px |
| Dashed divider | 352–672 | 577 | 1 px, `#e5e5e5` |
| Regular price glyphs | 352–413 | 597–611 | font ≈ 15 px |
| Sale price glyphs | 352–454 | 618–641 | font ≈ 30 px |
| CTA | 517–672 | 599–651 | 155 x 52 |
