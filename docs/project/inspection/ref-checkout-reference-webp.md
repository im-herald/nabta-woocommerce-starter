# Reference map: `D:\local-sites\checkout-reference.webp` (checkout page, desktop)

- Source file: `D:\local-sites\checkout-reference.webp` (1024 x 768, WebP)
- Owner classification (filename rule, MASTER-BRIEF D5): **EXPLICIT TARGET — checkout page (information + shipping method step)**
- Sibling reference: `D:\local-sites\checkout-reference-v2.webp` (not inspected here; a separate inspector covers it). Where the two conflict the project lead must reconcile them in `REFERENCE-MAP.md`.
- Inspection method: image opened with the Read tool; five 2x crops (header, shipping-information card, shipping-method card, summary items, summary totals) and pixel colour sampling / edge scans via a Pillow script (`co_crop.py` in the session scratchpad). Pixel coordinates are measured on the 1024 x 768 image. The mock frame is ~938 px wide, so px estimates translate roughly 1:1.35 to a 1280 px desktop layout.
- Legend: **OBSERVED** = visible in the image; **INFERRED** = my reading of intent/behaviour, not visible.

---

## 1. Identification

| Item | Finding |
|---|---|
| Page type | **OBSERVED**: checkout, step "shipping information + shipping method". Three cards: "Shipping Information" (form), "Shipping Method" (radio list), "Order Summary" (line items, totals, CTA). No payment fields are shown; the CTA reads "Continue to Payment", so payment is a later step. |
| Device / viewport | **OBSERVED**: desktop. A browser-less app frame (x 43–981, y 60–708, ~938 x 648 px, radius ~14 px, faint drop shadow at the bottom edge) sits centred on a cool grey canvas (`#d2d6db` top → `#c6cacf` bottom, a subtle vertical gradient). Dribbble-style presentation shot; no browser chrome, no cursor, no scrollbar. |
| UI state(s) shown | **OBSERVED**: form **filled** (name, email, phone, address all have values, not placeholders); "Save this address" checkbox **unchecked**; shipping method **"Economy Shipping" selected** (filled radio), other two unselected; order summary with **2 items, qty 1 each**; totals reflect the selected method ($12.00 shipping). No hover, focus, error, loading or disabled state is rendered. |
| Internal consistency | **OBSERVED**: the numbers add up — $249.00 + $29.00 = $278.00 subtotal; shipping $12.00 = Economy; tax $20.85 = exactly 7.5 % of $278.00; total $310.85 and the CTA repeats $310.85. (Unlike the cart reference, this mock is numerically consistent.) |
| Mockup vs real site | **INFERRED**: a design mockup, not a live store. Evidence: fictitious product brand "Checkoutly", generic "742 Evergreen Terrace" placeholder address, "+1" prefix with US-style number, perfectly even spacing, no scrollbar, canvas framing, only four address-related fields (no country/city/postcode, which any real checkout needs). |
| Brand shown | **OBSERVED**: "Checkoutly" — a dark rounded-square logo mark (~36 x 36 px, near-black `#2c2f3a`-ish gradient) containing a white "N"-like glyph with a diagonal cut, followed by the wordmark "Checkoutly" in a medium-weight geometric sans. Products are a black over-ear headphone and a black oval carry case (unbranded renders). **We do not copy the logo, the wordmark, the product imagery or product names.** Only layout, hierarchy, component patterns and visual treatment are adapted. |
| Language / direction | **OBSERVED**: English, LTR, USD, Western lining numerals. |

---

## 2. Section-by-section map (top to bottom)

### 2.0 Global frame and grid
- **OBSERVED** page surface: `#f3f5f7` (very light cool grey) filling the whole frame. Cards are pure white `#ffffff` on top of it. The order-summary items panel reuses the page grey `#f3f5f7` inside the white card (a "well").
- **OBSERVED** horizontal structure: one header row, then **two equal columns**:
  - Left column: x 69–503 → **434 px**
  - Right column: x 522–953 → **431 px**
  - Column gap: **~19 px**. Outer gutters: 26 px left (69 − 43), 28 px right (981 − 953).
  - Ratio is effectively **50 / 50** (not the 60/40 or 64/36 typical of cart pages). This is a deliberate choice: the form is kept narrow and the summary is given equal visual weight.
- **OBSERVED** vertical rhythm: header text baseline y≈103; both top cards start at **y 149**; left stack = card 1 (y 149–410) + 22 px gap + card 2 (y 432–682); right card y 149–571. The right card is shorter than the left stack and nothing fills the empty space below it (y 571–708), which **INFERRED** means the summary is intended to be `position: sticky` while the form column scrolls.
- **OBSERVED** card chrome: radius ~8 px, white, no visible border (edge scan at x=300 shows a direct `#f3f5f7` → `#ffffff` transition, no 1 px line), at most an extremely faint ambient shadow. Internal padding ≈ 13 px horizontal (content starts at x 82 in a card starting at x 69), ≈ 20 px top to title baseline.
- **OBSERVED** card header pattern (used by all three cards): title in ~13 px medium sans, dark `#1a1d21`-ish, at y≈169 / 453; then a **1 px hairline `#ececec`** at y 189 / 473 spanning the inner width (x 82–490; x 538–942). The hairline sits ~20 px below the title baseline and ~16 px above the first content.

### 2.1 Header row (y 85–122, ~37 px tall; no background, no bottom border)
- **OBSERVED** left: "Back to Cart" link at x 70–157: a thin-stroke chevron-left icon (~10 px, 1.5 px stroke) at x 73, 8 px gap, text ~12.5 px regular, dark grey/black. **INFERRED**: links to the cart page.
- **OBSERVED** centre: logo mark (rounded square ~36 x 36 px, radius ~9 px, x 444–480, y 85–121) + 10 px gap + wordmark "Checkoutly" (~17 px, medium weight, x 490–581). The pair is optically centred at x≈512 (frame centre). **INFERRED**: a **minimal checkout header** — no navigation, no search, no cart icon, no account menu, no announcement bar. This is the classic "distraction-free checkout" pattern.
- **OBSERVED** right: empty. No step indicator / progress stepper, no "secure checkout" badge, no help link.
- Hierarchy: the header is the lowest-contrast band on the page; the wordmark is the only element with any weight.

### 2.2 Left column, card 1 — "Shipping Information" (x 69–503, y 149–410, 434 x 261 px)
- **OBSERVED** title "Shipping Information" (x 87, y 169), then hairline (y 189).
- **OBSERVED** form grid, all inside x 82–490 (408 px content width):

| # | Row | Label (y) | Field box (x, y) | Value shown | Notes |
|---|---|---|---|---|---|
| 1 | Full Name * | y 212 | x 82–490, y 225–251 (**26 px tall**, full width) | "John Anderson" | single name field |
| 2a | Email Address * | y 269 | x 82–279, y 282–308 (197 px, **half width**) | "john.anderson@email.com" | two-up row |
| 2b | Phone Number * | y 269 | x 292–490, y 282–308 (198 px) | "+1 ⌄  202 555 0193" | **country-code prefix** "+1" in grey ~9 px with a tiny chevron-down (x 303–325), 1 px vertical breathing space, then number in dark text |
| 3 | Address * | y 327 | x 82–490, y 340–366 (full width) | "742 Evergreen Terrace" | single-line street address only |
| 4 | checkbox | — | box x 82–94, y 378–390 (**12 px**) | unchecked | label "Save this address for future purchases" ~8.5 px, dark grey, x 99 |

- **OBSERVED** field anatomy: white fill, **1 px border `#ececec`**, radius ~6 px, left padding ~12 px, value text ~10 px regular, dark `#2a2a2a`-ish. No icons inside fields (except the phone prefix). No placeholder visible (all filled).
- **OBSERVED** label anatomy: ~9.5 px regular, dark grey `#3a3d42`-ish, sentence/title case, followed by a **red asterisk `#e0393e`-ish** with ~3 px space ("Full Name *"). Label baseline sits 13 px above the field top; field bottom to next label baseline = 18 px; two-up column gap = 13 px.
- **OBSERVED** vertical rhythm: label → field → 18 px → label → field … (row pitch ≈ 57–58 px).
- **OBSERVED** there is **no** country, city, state/governorate, postcode, apartment, order-notes field, no "ship to a different address" toggle, no account/login prompt, no "contact" vs "shipping" split. The mock is a stripped-down address capture.
- **OBSERVED** card ends 20 px below the checkbox (y 410).

### 2.3 Left column, card 2 — "Shipping Method" (x 69–503, y 432–682, 434 x 250 px)
- **OBSERVED** title "Shipping Method" (x 87, y 453), hairline (y 473).
- **OBSERVED** three selectable option rows ("radio cards"), each x 82–490, **43 px tall**, 11 px apart:

| Row | y | Radio | Name (~10 px medium, x 121) | Description (~8.5 px grey, x 121) | Price (right-aligned, x≈478, ~10 px) |
|---|---|---|---|---|---|
| 1 | 489–532 | **selected** — filled black `#0b0d11` disc ~12 px with a thin white inner ring | Economy Shipping | Delivered in 5–7 business days | $12.00 |
| 2 | 543–586 | unselected — ~12 px circle, 1 px light-grey `#dcdcdc` outline, white fill | Standard Shipping | Delivered in 3–5 business days | $16.00 |
| 3 | 597–640 | unselected | Express Shipping | Delivered in 1–2 business days | $24.00 |

- **OBSERVED** row anatomy: white fill, **1 px border `#ececec`**, radius ~6 px, radio centred vertically at x 101 (19 px from the row's left edge), text block starts 20 px right of the radio, name baseline y row+15, description baseline y row+30. The **selected row has no extra highlight** (no border colour change, no tint); selection is communicated only by the radio glyph. **INFERRED**: the whole row is the click target.
- **OBSERVED** footnote below the list (y 657, x 82): "Delivery time may vary based on location and availability", ~8 px, grey `#4a4d52`-ish. Card bottom padding ~25 px.
- Nothing else in the card (no "calculate", no address-dependent message, no pickup option).

### 2.4 Right column — "Order Summary" card (x 522–953, y 149–571, 431 x 422 px)
- **OBSERVED** title "Order Summary" (x 538, y 169), hairline (y 189).
- **OBSERVED** **items well**: x 533–942, y 205–364 (409 x 159 px), fill `#f3f5f7`, radius ~8 px, inner padding ~24 px left / 24 px top. Two line items, row pitch **65 px**:

| Item | Thumb (x, y) | Title (~10 px medium, x 611) | Variant line (~8 px grey) | Stepper (y) | Price (right, x≈915) |
|---|---|---|---|---|---|
| 1 | x 557–605, y 228–276 (**48 x 48 px**) | Premium Wireless Headphones | Noise Cancelling Edition | ⊕ 1 ⊖ at y 266 | $249.00 |
| 2 | x 557–605, y 293–341 | Slim Protective Carry Case | Matte Black | ⊕ 1 ⊖ at y 331 | $29.00 |

- **OBSERVED** thumbnail: white tile `#ffffff` (contrasts with the grey well), radius ~6 px, no border, product render centred with ~15 % padding.
- **OBSERVED** quantity stepper: two **outline circled icons** (~10 px, 1.5 px stroke, dark grey `#2a2f2f`): a circled **plus at x 616**, the number "1" (~9 px) at x 630, a circled **minus at x 645**. Note the unusual order **"+ 1 −"** (plus first). **INFERRED**: a mock quirk, not a pattern to copy; we use the conventional "− qty +" (and in RTL, the visual order mirrors anyway — see §5).
- **OBSERVED** price column: right-aligned at the well's inner right edge, ~10 px regular, dark. Unit price = line price here because qty is 1 (**INFERRED** ambiguity, same as the cart reference).
- **OBSERVED** no remove (×) control, no "edit cart" link, no promo/coupon input, no gift-card field, no order-notes field in the summary.
- **OBSERVED** totals block (x 533–942, outside the well, on white), row pitch **29 px**, labels left in grey `#6b6f74`-ish ~10 px, values right-aligned at x 941 in dark ~10 px:
  1. Subtotal — $278.00 (y 393)
  2. Shipping — $12.00 (y 421)
  3. Tax — $20.85 (y 450)
  4. **Total — $310.85** (y 479) — label and value **bold**, dark `#111`; same size as the other rows (emphasis by weight only, no size jump, no divider line above it).
- **OBSERVED** primary CTA: x 533–942, y 513–551 → **409 x 38 px**, full width of the card content, fill near-black `#0b0e16`, radius ~8 px, no border, no shadow, no icon. Label centred, white, ~11 px medium: "Continue to Payment  -  $310.85" (a spaced hyphen separates action and amount). 34 px gap above it (from the Total row), 20 px card padding below.
- **OBSERVED** the card ends at y 571; nothing below it in the column (no trust badges, no payment logos, no policy links).

### 2.5 Footer
- **OBSERVED**: none. The frame ends at y 708 with page grey; no footer, no legal links, no copyright.

### 2.6 Hierarchy summary
1. Primary CTA (only solid-dark element, largest block of contrast).
2. Card titles (three equal peers; reading order left-top → left-bottom → right).
3. Total row (bold) and the selected radio (filled black) — the two "state" signals.
4. Field values / item titles / option names (dark, regular-medium).
5. Labels, descriptions, totals labels, footnote (grey, smaller).
6. Header (back link + brand) — intentionally quiet.

---

## 3. Visual language

### Typography (OBSERVED sizes; face names INFERRED)
- One family throughout: a modern geometric grotesk with a single-storey "a"? No — double-storey "a", rounded terminals on "y"/"t", slightly wide set, open apertures; strongly resembles **Plus Jakarta Sans** (or Manrope / DM Sans). **We will not try to identify it exactly; pick an Arabic family with the same character (see §5).**
- Weights: medium (~500) for card titles, option names, item titles, CTA label, "Total"; regular (~400) for everything else. No bold heavier than ~600 anywhere; no italics; no uppercase tracking. Casing is Title Case for headings/labels, sentence case for descriptions.
- Size scale at mock resolution (multiply ~1.35 for a 1280 px desktop, then round up for Arabic legibility): wordmark 17 → **22–24 px**; card titles 13 → **17–18 px**; back link 12.5 → **15–16 px**; CTA 11 → **15–16 px**; field values, option names, item titles, totals 10 → **14 px**; labels 9.5 → **13–14 px**; descriptions/variant/footnote/checkbox label 8–8.5 → **12–13 px** (never below 12 px for Arabic).
- Numerals: lining, proportional, Western digits, two decimals, "$" prefix with no space. Prices are not tabular-aligned by column width but right-aligned at a common edge.
- Line-height: tight (~1.3). Paragraphs are single lines; nothing wraps.

### Colour palette (sampled; hex values approximate because of WebP compression)
| Role | Hex | Where |
|---|---|---|
| Canvas (presentation only — not part of the UI) | `#d2d6db` → `#c6cacf` | outside the frame |
| Page background | `#f3f5f7` | frame fill, summary items well |
| Surface | `#ffffff` | cards, inputs, option rows, thumbnails |
| Hairline / input & option borders | `#ececec` (sampled 236,236,236) | card header dividers, field borders, option borders |
| Checkbox border | `#dcdcdc`-ish | unchecked box/radio outline |
| Ink (primary text, CTA fill, selected radio) | `#0b0e16` (CTA sampled 11,14,22), text ~`#1a1d21` | |
| Secondary text | `#5f6368`–`#6b6f74` | totals labels, option descriptions, variant lines, footnote |
| Label text | `#3a3d42` | field labels |
| Required asterisk | `#e0393e` (red) | after labels |
| Logo mark | `#2c2f3a` with slight top-light gradient | brand (not copied) |
| Accent | **none** | there is no brand colour anywhere: the palette is strictly neutral grey + black, with red used only for the required marker |

Implication for نَبْضة: the reference's visual identity is "monochrome, one red semantic colour". Our existing retail tokens (`--retail-blue:#153fbb`, `--retail-yellow:#ffca42`, `--retail-bg:#f4f6fa`, `--retail-border:#dfe5ef` in `nabta-demo/retail.css` line 4) are more saturated; the checkout should either (a) use the brand colour **only** for the CTA and selected radio while keeping everything else neutral, or (b) go fully neutral like the mock. Decision for the design lead (see §6 "decisions").

### Iconography (OBSERVED)
- Thin-stroke line icons, ~1.5 px stroke at mock scale, ~10–12 px glyph size, dark grey: chevron-left (back), chevron-down (phone prefix), circled plus / circled minus (stepper). Lucide/Feather character. No filled icons except the selected radio disc. No icons inside inputs, no icons on the CTA, no shipping-method icons (truck etc.).

### Imagery treatment (OBSERVED)
- Product thumbnails are small (48 px) cut-out renders on a white tile, centred, ~15 % padding, radius ~6 px, no shadow or border. Monochrome (black) products — chosen to match the neutral palette; our real product images (`headphones.png`, `phone.png`, `laptop.png`, `accessory.png` in the theme, plus the WooCommerce media library) will be colourful, which is fine as long as tiles stay white with consistent padding.

### Surfaces (OBSERVED)
- Three nesting levels: page grey → white card (radius 8, no border) → white input/option (radius 6, 1 px `#ececec`) or grey well (radius 8, no border) → white thumb tile (radius 6). Elevation is expressed by fill contrast, **not** by shadows. The only shadow is the presentation frame's.
- Dividers: solid 1 px hairlines under card titles only. No dividers between form rows, between option rows (they are separate bordered boxes), between summary items (spacing only) or above "Total".
- Radii: 14 (frame) / 8–9 (cards, well, CTA, logo) / 6 (inputs, options, thumbs) / full (radios) / 2–3 (checkbox).

### Density
- Medium-compact. Fields are only 26 px tall at mock scale (~35 px at 1280) — **too short for touch**; we must scale to ≥ 44 px on mobile and ~44–48 px on desktop (see §6). Whitespace is generous between cards (22 px) and inside cards (13–24 px) but tight within text stacks (label→field 13 px).

---

## 4. Interactions

### Visible or implied (OBSERVED unless noted)
- **Back to Cart** link — navigation (INFERRED: `wc_get_cart_url()`).
- **Required markers** — red asterisks on all four fields; INFERRED inline validation on blur/submit.
- **Phone prefix dropdown** — "+1 ⌄"; INFERRED a country-code select inside the phone field.
- **Save this address** checkbox — INFERRED: persist to the customer account.
- **Shipping method radio group** — single selection; selecting a row INFERRED updates the "Shipping" and "Total" rows and the amount in the CTA label. The selected row shows no border/tint change — only the radio changes.
- **Quantity stepper in summary** — ⊕ / ⊖ around the qty; INFERRED editable quantities at checkout (increment/decrement). At qty 1 the minus is **not** visibly disabled.
- **CTA with live total** — "Continue to Payment - $310.85"; INFERRED the amount re-renders on every change; INFERRED pressing it advances to a payment step (multi-step checkout).
- Nothing else: no coupon, no notes, no login, no address autocomplete, no map, no tooltips.

### Hidden states we must design (not in the reference)
| State | What must exist in our build |
|---|---|
| **Empty cart** | Checkout must redirect/notice to the cart ("سلتك فارغة حالياً." + "العودة إلى المتجر" already mapped in `functions.php` line 38). |
| **Placeholder / empty fields** | Placeholder text style (grey `#9a9ea3`), since the mock only shows filled values. |
| **Focus** | Field focus ring: the theme already defines a global `*:focus-visible{outline:3px solid #e79410}` in `retail.css` line 4; for checkout inputs design a quieter in-border focus (e.g., 1 px → 2 px ink border) **plus** the visible outline for keyboard users. |
| **Validation error** | WooCommerce classic checkout adds `.woocommerce-invalid` to `.form-row` and prints a notice list at the top (`.woocommerce-error`) after AJAX `checkout` fails. Design: red border `#e0393e`, inline message under the field, and the top notice styled as a card. The theme's `gettext_with_context` filter at `functions.php` line 30 already strips the "Billing " prefix from validation messages. |
| **Shipping recalculating / loading** | Classic checkout blocks `#order_review` and `.woocommerce-checkout-payment` with `blockUI` (semi-transparent overlay + spinner) on every `update_checkout`. Design a light overlay (`rgba(243,245,247,.6)`) and a small ink spinner; **do not** let the summary jump in height. |
| **No shipping method available** | WooCommerce prints "لا توجد طرق شحن متاحة…" inside the shipping row; design it as a grey info row inside the shipping card. |
| **Shipping not needed (virtual-only cart)** | The whole shipping-method card must be hidden, not shown empty. Relevant today because products 15–22 are flagged virtual. |
| **Disabled CTA** | While processing (`.processing` on the form) the button must look disabled (opacity .6, no pointer) and ignore repeated clicks (MASTER-BRIEF "prevent duplicated actions/orders"). |
| **Hover** | Option rows: border darkens to `#d0d0d0`; CTA: slightly lighter ink (`#1c2029`); back link: underline. |
| **Selected option (stronger)** | Consider a 1 px ink border on the selected row in addition to the radio so the state survives colour-blind/low-contrast viewing. |
| **Success** | Order-received page (`checkout/order-received/{id}`) must continue the same card language; the theme already renames the heading to "شكراً لك. تم استلام طلبك التجريبي." (`functions.php` line 38). |
| **Payment step** | The mock stops before payment; our COD "دفع تجريبي" gateway and the privacy text (`functions.php` lines 28, 44) need a fourth card design (see §5). |
| **Logged-in vs guest** | Registration is disabled; the "Save this address" checkbox only makes sense for logged-in customers (§5). |

---

## 5. Adaptation notes — نَبْضة (Arabic RTL, WooCommerce 11.2.1 classic checkout, electronics, EGP)

### What our checkout is today (OBSERVED in the site, for context)
- Page 7 renders `[woocommerce_checkout]` (classic `form-checkout.php`): `#customer_details` (billing col-1, shipping/notes col-2) followed by `#order_review_heading`, `#order_review` (`.woocommerce-checkout-review-order-table` containing line items, subtotal, **shipping method radios**, totals) and `#payment` (gateways + `#place_order`).
- Theme hooks that already touch checkout: `functions.php` line 28 (privacy text), 30 (validation label context), 33 (`woocommerce_checkout_fields` stub — currently returns `$fields` unchanged, the natural place to reshape fields), 38 (gettext map incl. "Place order" → "تأكيد الطلب التجريبي", "Your order" → "طلبك", "Billing details" → "بيانات الطلب"), 43 (coupons disabled), 44 (checkout privacy text). `retail.css` line 8 styles `#place_order` blue and the payment box.
- No shipping zones exist and simple products are virtual → the shipping-method block **never renders** today. Orders #34/#35 have no shipping lines.

### Maps 1:1 to WooCommerce data (safe to reproduce)
| Reference element | WooCommerce source | Notes |
|---|---|---|
| Back to Cart | `wc_get_cart_url()` | Label "العودة إلى السلة". |
| Full Name / Email / Phone / Address | `billing_first_name`, `billing_last_name`, `billing_email`, `billing_phone`, `billing_address_1` (+ `billing_country`, `billing_city`, `billing_state`, `billing_postcode` as required by the locale) | A single "Full Name" field is not native; either keep first/last as a two-up row (same visual as the email/phone row) or add a custom `billing_full_name` field and split it in `woocommerce_checkout_posted_data`. Recommend the two-up row — zero risk. Country/city/governorate **cannot be dropped**: hide country as a fixed `EG` (`woocommerce_default_country`, `woocommerce_allowed_countries`), show city + governorate as another two-up row. Verify the EG locale's required/optional fields with `wpx eval` before deciding (INFERRED that WooCommerce ships an Egyptian governorates list for `billing_state`). |
| Required asterisks | `abbr.required` from `woocommerce_form_field()` | Style red; keep the "مطلوب" screen-reader text. |
| Shipping Method radio cards | `ul#shipping_method li input[type=radio]` + labels from `wc_cart_totals_shipping_html()` | Requires real **shipping zones + methods** (flat rate / free shipping / local pickup) — a data change, allowed, must be logged in `PROGRESS.md`; and physical products must be un-flagged virtual (products 15–22) — also allowed and must be logged. Method **names and prices** then come from configuration, not from the mock. |
| Order Summary items | `woocommerce_review_order_before_cart_contents` / `review-order.php` loop: `$cart_item['data']` name, variation attributes (`wc_get_formatted_cart_item_data`), thumbnail (`get_image('woocommerce_gallery_thumbnail')` is not output by default in review-order — add via template override), line subtotal | The "Noise Cancelling Edition" / "Matte Black" variant line maps to variation attributes: for product 23 this is "اللون: أزرق" / "اللون: أسود" (variations 24/25, 18,999 / 19,499 EGP). Simple products have no variant line — design the row to collapse it. |
| Subtotal / Shipping / Tax / Total | `wc_cart_totals_subtotal_html()`, shipping row, `WC()->cart->get_taxes_total()`, `wc_cart_totals_order_total_html()` | **Tax row only if taxes are enabled** and a rate is configured (Egypt VAT 14 % is real but we must not pretend it is applied unless it is — either configure it properly or omit the row). Prices in EGP with `wc_price()` formatting ("ج.م" position per WooCommerce currency settings). |
| CTA with total | `#place_order` (`woocommerce_order_button_text` filter) | Label "تأكيد الطلب التجريبي – 19,499 ج.م"; the amount must be re-rendered from the `update_checkout` fragments (`.woocommerce-checkout-review-order-table`), e.g. a small JS that copies the total into the button on `updated_checkout`. |
| Quantity stepper in summary | **Not native** in classic checkout | Implementable via custom AJAX (`WC()->cart->set_quantity()`, then `$(document.body).trigger('update_checkout')`); must respect stock (product 23 variations stock 5 each) and remove the row at 0 or disable minus at 1. If time-boxed, the honest fallback is a read-only "× 1" quantity with an "تعديل السلة" link — never a fake stepper. |
| Validation, notices | WooCommerce AJAX checkout | Already Arabic via official WooCommerce translation + the theme's gettext map. |

### Would be a fabricated claim if copied (and the honest equivalent)
| Mock element | Why it is a claim | Honest equivalent for the demo |
|---|---|---|
| "Delivered in 5–7 / 3–5 / 1–2 business days" | Delivery promises with no fulfilment behind them | Show only what the store owner configures as the method **description** (WooCommerce flat-rate has no description field natively; store it as a method-instance option or a theme setting). In the demo, label clearly: "توصيل قياسي (مدة التوصيل توضيحية)" or omit the second line. |
| Economy / Standard / Express at $12 / $16 / $24 | Three paid tiers invented for the mock | Configure **real** demo methods and say they are demo: e.g. "توصيل داخل القاهرة الكبرى – 60 ج.م", "توصيل لباقي المحافظات – 90 ج.م", "استلام من المتجر – مجاني". Never show a "free shipping" promise unless a Free Shipping method with its condition is actually configured. |
| "Delivery time may vary based on location and availability" footnote | Fine as a generic disclaimer — not a promise | Keep: "قد تختلف مدة التوصيل حسب الموقع والتوفر." |
| "Tax $20.85" | Tax line without tax configuration | Enable WooCommerce taxes with a documented rate or hide the row. |
| "Save this address for future purchases" | Registration is disabled → a guest cannot save anything | Show the checkbox **only to logged-in customers** (and even then WooCommerce saves billing/shipping to the customer automatically; the box could instead control "ship to a different address"). For guests omit it, or re-enable registration (a setting change — owner decision, log it). |
| "+1 ⌄" country-code picker | Implies international phone support | Static "+20" adornment with `dir="ltr"` on the field, or a plain phone field; do not render a dropdown that does nothing. |
| "Continue to Payment" (multi-step) | Implies a separate payment page | Classic checkout is single-page. Options: (a) keep one page and make the fourth card "الدفع" with the COD "دفع تجريبي" gateway and the button "تأكيد الطلب التجريبي – {total}"; or (b) a client-side two-step reveal (cards 1–2 → validate → reveal payment card) **without** faking a server step. Either is honest; (a) is simpler and HPOS-safe. |
| Brand logo, "Checkoutly" wordmark, product names/renders | Third-party identity | Replace with نَبْضة wordmark/mark and real catalogue items (products 15–23). |
| "John Anderson", "742 Evergreen Terrace" | Fake PII in screenshots | Use clearly demo Arabic data in test runs ("عميل تجريبي", "شارع تجريبي 1، القاهرة") and do not store real customer data (CLAUDE.md preservation rules). |

### RTL mirroring implications
- **Column order**: in RTL the form column (cards 1–2) sits on the **right** and the summary on the **left**; the header "العودة إلى السلة" link moves to the **right** edge with a chevron-**right**; the brand stays centred. Use CSS logical properties (`margin-inline-start`, `padding-inline`, `inset-inline-end`) so a future LTR clone needs no overrides.
- **Form rows**: labels right-aligned; the required asterisk appears **after** the label text, i.e. visually to its left ("الاسم الكامل *" renders with the star on the left) — fine, keep it attached with a non-breaking space.
- **Inputs with LTR content**: email and phone values must be `dir="ltr"` with `text-align: start` so "+20 10 1234 5678" and "a@b.com" do not scramble; WooCommerce already marks `billing_email` as `type=email`; add `inputmode="tel"`/`"email"`.
- **Option rows**: radio on the **right**, text block to its left, price at the **far left** edge. The stepper reads "− qty +" visually left-to-right in LTR; in RTL the DOM order "minus, qty, plus" renders mirrored, so put **minus at the start (right)** only if the team decides digits + icons should follow reading direction; otherwise force `direction: ltr` on the stepper so plus is always on the right. Decide once and apply to cart, mini-cart and checkout.
- **Numerals**: pick Western digits (0-9) or Arabic-Indic (٠-٩) **globally**; WooCommerce `wc_price()` outputs Western digits; the cart reference report made no decision yet — flag for the design lead. Prices "19,499 ج.م" keep the currency symbol position from WooCommerce settings.
- **Typography**: Tahoma (current `retail.css` line 4) does not have the mock's geometric character. Candidates with the same "clean geometric, slightly wide" feel and an OFL licence: IBM Plex Sans Arabic, Noto Sans Arabic, Cairo, Tajawal, Rubik (Arabic). Record the licence in `ASSET-SOURCES.md`. Avoid any font that needs "Latin fallback" visibly different in weight for the digits.
- **Icons**: chevrons must flip (`transform: scaleX(-1)` or use logical icon names); circled plus/minus do not flip.

### Mobile adaptation (not shown in the reference; required by us)
- Single column at < 900 px: header (back link right, brand centre), **order summary collapsed** at the top as an accordion row "ملخص الطلب · 19,499 ج.م ⌄" (so the total is visible before the form), then card 1, card 2, payment card, and a **sticky bottom CTA** showing the total. Alternatively keep the summary after the form (WooCommerce DOM order) and only sticky the CTA — simpler, but the user loses the total until they scroll. Choose and record.
- Fields: full width, min height 44 px, 16 px font to avoid iOS zoom; two-up rows stack except email/phone which can remain two-up at ≥ 400 px.
- Option rows: min height 48 px, full-row tap target.
- Gutters 16 px; cards keep 8 px radius and 16 px padding; no horizontal scroll.
- The WooChat launcher must not cover the sticky CTA (MASTER-BRIEF line 140): offset the launcher above the CTA bar on checkout or hide it on this page.

---

## 6. Acceptance checklist (measurable)

Layout (desktop ≥ 1024 px)
- [ ] Minimal checkout header: back-to-cart link at the inline-start edge, brand centred, **no** nav/search/cart/account; header height 56–72 px, no bottom border.
- [ ] Two **equal** columns (50/50 ± 3 %), gap 24 px (±8), container max-width 1180–1280 px, on a `#f3f5f7`-class page background.
- [ ] Form column holds two stacked white cards ("بيانات الشحن", "طريقة الشحن") with a 24 px (±8) gap; summary column holds one white card ("ملخص الطلب").
- [ ] Summary card is `position: sticky; top: ≤ 24 px` and does not exceed the viewport height (scrolls internally or trims items beyond ~5).
- [ ] Cards: radius 8–12 px, no border, no or ≤ 2 px-blur shadow; inner padding 20–24 px; card title 17–18 px medium with a 1 px `#ececec`-class hairline 12–16 px below it.

Shipping-information card
- [ ] Field order and spans: name row (two-up first/last **or** single full name), email + phone two-up, address full width, city + governorate two-up, country hidden/fixed to EG; label above field, red asterisk on required fields.
- [ ] Inputs: height 44–48 px, 1 px `#ececec`-class border, radius 6–8 px, 12–14 px horizontal padding, 14–16 px text; focus state changes the border (ink) and keeps a visible outline for keyboard users.
- [ ] Email/phone inputs are `dir="ltr"`; phone shows a static "+20" adornment (no fake dropdown).
- [ ] "Save address" checkbox shown only to logged-in customers (or omitted).
- [ ] Validation: invalid fields get a red border + inline message; the WooCommerce error notice renders as a card at the top in Arabic.

Shipping-method card
- [ ] Renders **in the form column** (not inside the order table) as bordered radio cards, each 48–56 px tall, 8–12 px apart, radio at inline-start, name (14–15 px medium) + optional description (12–13 px grey), price at inline-end; whole row clickable.
- [ ] Selected row: filled ink radio (and, decision, a 1 px ink border); changing selection updates Shipping, Total and the CTA amount via `update_checkout` without a full reload.
- [ ] Real shipping zones/methods exist (logged in `PROGRESS.md`); physical products un-flagged virtual (logged); the card is **hidden** for virtual-only carts and shows the WooCommerce "no methods" message as an info row when none match.
- [ ] Disclaimer line "قد تختلف مدة التوصيل حسب الموقع والتوفر." under the list; no delivery-day promises unless configured by the owner and labelled as demo.

Order-summary card
- [ ] Items live in a grey `#f3f5f7`-class well (radius 8–12 px, 16–24 px padding) with 48–56 px white thumbnails (radius 6–8 px), title 14 px medium, variant line 12–13 px grey (collapses for simple products), line price at inline-end.
- [ ] Quantity: either a working stepper (AJAX `set_quantity` + `update_checkout`, minus disabled at 1, stock-capped) or a read-only "× n" with an edit-cart link — **never** a non-functional stepper. Stepper order consistent with cart/mini-cart.
- [ ] Totals rows (المجموع الفرعي / الشحن / [الضريبة] / الإجمالي) at 28–32 px pitch, labels grey, values ink; Total row bold at the same size; Tax row present only if taxes are configured.
- [ ] No coupon field (coupons disabled by theme filter) — or, if coupons are enabled later, the field goes inside the summary card above the totals.
- [ ] Primary CTA: full card width, 48–56 px tall, radius 8–12 px, ink or brand fill, label "تأكيد الطلب التجريبي – {total}" where `{total}` equals the Total row after every recalculation; disabled/processing state visible and double-submit blocked.

Payment (beyond the reference, required for a complete flow)
- [ ] A fourth card "الدفع" in the form column (or a revealed step) listing the COD gateway "دفع تجريبي" and the privacy text from `functions.php` line 44, styled with the same card/hairline language; the payment box tint should not be the current `#e3ebfb` unless the brand accent is kept.

Visual language
- [ ] Palette: neutral greys + ink for structure; brand accent used at most on CTA/selected states; red reserved for required markers and errors.
- [ ] One Arabic font family (licensed, recorded in `ASSET-SOURCES.md`) with ≥ 2 weights; body ≥ 14 px, secondary ≥ 12 px.
- [ ] Line icons 1.5 px stroke at 16–20 px: chevron (mirrored in RTL), circled plus/minus.

Mobile (≤ 600 px)
- [ ] Single column, 16 px gutters, no horizontal scroll; summary accessible above the form (accordion with total) **or** sticky CTA bar with total; inputs ≥ 44 px / 16 px text; option rows ≥ 48 px; WooChat launcher never overlaps the CTA.

Evidence required (MASTER-BRIEF verification rules)
- [ ] Side-by-side screenshot of `http://store-demo.local/checkout/` (desktop 1280 and `--mobile`) next to this reference, captured with `tools/browser/shot.mjs`, with remaining differences listed — no similarity scores.
- [ ] A completed local test order (COD) through the new layout with its order ID, totals, selected shipping method and stock effect recorded in `TEST-RESULTS.md`; orders #34/#35 untouched.

### Decisions needed from the lead (not resolvable from the image)
1. Palette: fully neutral like the mock vs. keep `--retail-blue` for CTA/selected states.
2. Single-page checkout with a payment card vs. client-side two-step reveal.
3. Full-name single field vs. first/last two-up row.
4. Numerals (Western vs Arabic-Indic) — must match the cart and product pages.
5. Enable taxes (14 % VAT, documented) or drop the Tax row.
6. Quantity editing at checkout: implement the stepper or use read-only quantity + edit-cart link.
7. Reconcile with `checkout-reference-v2.webp` once its report exists.
