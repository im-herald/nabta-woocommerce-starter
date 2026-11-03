# Reference map: `D:\local-sites\checkout-reference-v2.webp` (checkout page, payment step, desktop)

- Source file: `D:\local-sites\checkout-reference-v2.webp` (1024 x 737, WebP)
- Owner classification (filename rule): **EXPLICIT TARGET — checkout page, payment step with progress stepper**. Together with `D:\local-sites\checkout-reference.webp` (information + shipping-method step, mapped separately in `D:\local-sites\store-demo-1\project\inspection\ref-checkout-reference-webp.md`) it defines the checkout.
- Inspection method: image opened with the Read tool; seven 3x crops (header, summary items, coupon + totals, stepper, payment-method tiles + card fields, name/mobile/address fields, save-box + CTA) and pixel colour sampling / edge scans with a Pillow script (`v2_crop.py`, `v2_sample2.py` in the session scratchpad). All pixel coordinates below are measured on the 1024 x 737 image. The mock browser frame is ~872 px wide, so px estimates scale by ~1.45 to a 1280 px desktop layout and ~1.0–1.1 to a typical 960 px content container.
- Legend: **OBSERVED** = visible in the image / measured; **INFERRED** = my reading of intent or behaviour, not visible.

---

## 1. Identification

| Item | Finding |
|---|---|
| Page type | **OBSERVED**: checkout, **step 2 "Payment"** of a 3-step flow (Information → Payment → Completed). Left column: order summary ("Product Review" card with 2 line items, promo code + discount chips, totals). Right panel: progress stepper, "Enter Payment Details" heading, payment-method tiles, card fields, cardholder name, country/phone select, address field, "save my information" opt-in, "Pay now" CTA. |
| Device / viewport | **OBSERVED**: desktop. A **macOS-style browser window mock** (traffic-light dots, back/forward/reload arrows, URL pill with padlock reading `lumodesk.com`, share icon, kebab menu) at x 78–950, y 46–691 (~872 x 645 px, radius ~10 px, faint shadow) centred on a flat cool-grey canvas `#d3d8df`. Browser chrome bar y 46–80 (`#ffffff`/`#f2f2f2`). No scrollbar, no cursor. Presentation shot (Dribbble/Behance style). |
| UI state(s) shown | **OBSERVED**: stepper with step 1 **completed** (check), step 2 **active** (dark filled "2"), step 3 **upcoming** (grey "3"). Payment method **"Debit / Credit Card" selected** (dark border), "Virtual Account" unselected. Card fields **filled** (masked number `**** **** 1234 1234`, expiry `09/28`, CVC `123`), cardholder **filled** (`Duran Clayton`), country select **filled** (`Australia` with flag), address field **empty with placeholder** `Address`. "Securely save my information for 1-click checkout" checkbox **checked** (green). Promo code **entered** (`4ABBS451515`) but the Apply button is in its resting state (no "applied" confirmation). No hover, focus ring, error, loading or disabled state is rendered. |
| Internal consistency | **OBSERVED — the numbers do NOT add up**: items $120 + $180 = $300 subtotal (OK); "Discount (50%)" shows −$60.00 (50 % of 300 would be −$150); "Credit (1h)" −$20.00; "GST (10%) Inclusive" $22.00 is then **added** (300 − 60 − 20 = 220; 220 + 22 = 242 = Total), which contradicts the "Inclusive" chip (an inclusive tax is already inside the total, not added). Also the label "Mobile" sits above a *country select + address field*, and the sub-line contains the typo "Skill World, INc". **INFERRED**: a visual mockup with placeholder maths, not a working checkout; copy the layout, never the arithmetic. |
| Mockup vs real site | **INFERRED**: design mockup. Evidence: fictional domain `lumodesk.com`, inconsistent totals, "Mobile" label mismatch, the product is a *coworking room booking* ("The Loft Room", "2nd Floor, WorkSpace", `$120/day`) while the flow is a generic card checkout, "Premium" badge with no function, no scrollbar, pixel-perfect spacing, placeholder flag/country. |
| Brand shown | **OBSERVED**: logo mark = two black offset parallelogram/half-block glyphs (~19 x 15 px, x 99–118, y 107–122) followed by the word **"Checkout"** (not a brand name) in ~13 px bold; browser URL `lumodesk.com`; sub-line mentions "Skill World, INc" and "link". Product photos are interior shots of office rooms. **We do not copy the logo, domain, product names, photos or the "link"/1-click saved-payment claim.** Only layout, hierarchy, component patterns and visual treatment are adapted. |
| Domain of the mock | **OBSERVED**: room/desk *booking* (per-day pricing, floor/location sub-lines, "Credit (1h)"), not retail. Adaptation to an electronics store must replace per-day pricing with unit price x quantity and drop the location sub-line in favour of variation attributes (e.g. اللون: أزرق). |
| Language / direction | **OBSERVED**: English, LTR, USD with two decimals, Western lining numerals, sentence-case labels, Title Case headings. |

---

## 2. Section-by-section map (top to bottom)

### 2.0 Global frame and grid
- **OBSERVED** page surface inside the browser mock: `#f7f7f7` (very light neutral grey). The right-hand form **panel is a large white card** (`#ffffff`, x ≈520–935, y ≈90–675, radius ~10 px, no visible border, at most a very faint ambient shadow). The left column has **no panel**: the header, back link, summary card and footer links sit directly on the grey page.
- **OBSERVED** horizontal structure (frame inner width x 78–950 = 872 px):
  - Left column region: x 78–520 → **~442 px** (51 %); its *content* is narrower: the summary card spans x 156–435 → **279 px** and is **right-aligned toward the gutter**, leaving ~78 px of empty grey to its left (the header "Checkout" starts further left at x 100, the "Back to cart" link at x 132 — a staggered, indented left edge).
  - Right panel: x 520–935 → **~415 px** (48 %); the form *content* inside it spans x 586–870 → **~285 px**, i.e. ~65 px inner padding on both sides. Stepper and its divider use a wider inner width (x 554–903, ~350 px).
  - Net effect: **region split ≈ 50/50, content split ≈ 50/50 (279 vs 285 px)**, with the form panel visually heavier because it is a white surface. Gap between summary card and panel ≈ 85 px (mostly the panel's own padding).
- **OBSERVED** vertical rhythm: header baseline y≈113; back link y≈159; summary card y 180–569 (389 px tall); footer links y≈588. Right panel: stepper centre y 121; divider y 148–149; heading y 186; "Select method" y 221; tiles y 243–293; card label y 313; inputs y 324–359 / 354–380; name label y 401; name input y 413–438; mobile label y 459; select y 472–496; address y 497–521; helper link y 531; save box y 552–609; CTA y 620–652; panel bottom ≈675. **INFERRED**: a consistent **~12 px label-to-input** and **~20 px field-to-next-label** rhythm, **~16 px** between blocks, **~24 px** before the CTA.
- **OBSERVED** the panel is taller than the summary card (panel ends y≈675, card ends y 569). **INFERRED**: on a real page the summary column should be `position: sticky` and the form column should scroll (same conclusion as the v1 reference).

### 2.1 Left column header (y 100–125)
- **OBSERVED** logo mark (black, two offset half-block glyphs, ~19 x 15 px) at x 99–118 + ~5 px gap + the word **"Checkout"** (~13 px, bold 700, pure black `#000000`) at x 122–172. **INFERRED**: this is the page title styled like a logo lockup; a real store would put its own logo here linking to home. **No navigation, search, cart icon, account menu, announcement bar** — distraction-free checkout header.

### 2.2 "Back to cart" link (y 152–166)
- **OBSERVED** thin-stroke left arrow icon `←` (~11 x 8 px, ~1.5 px stroke, dark grey) at x 132–143, ~9 px gap, text "Back to cart" (~11.5 px, regular 400, near-black) at x 152–207. Indented ~32 px relative to the title. **INFERRED**: links to the cart page; this is the only way back (no breadcrumbs).

### 2.3 Order summary card "Product Review" (x 156–435, y 180–569)
- **OBSERVED** surface: white `#ffffff`, radius ~10 px, no visible border (direct `#f7f7f7` → `#ffffff` transition), inner padding **16 px** (content x 172–420).
- **OBSERVED** card header row (y 200–213): title **"Product Review"** (~12 px, semibold 600, `#000000`) at left; at right a **"Premium" badge** (x 372–418, ~46 x 13 px, radius ~3 px, fill pale yellow `#fefbe5`/`#fffae3`, text + ticket icon in amber `#b97506`, ~9 px medium). **INFERRED**: decorative tier label; no function.
- **OBSERVED** **line-item rows** (2): each is a rounded box x 172–420 (248 px) with fill `#f7f7f7`, 1 px border `#e9e9e9`, radius ~8 px, height ~54–56 px, 13 px gap between rows.
  - Row 1 y 227–281: thumbnail x 180–226, y 234–276 (~46 x 42 px, radius ~4 px, photo crop, no border); title **"The Loft Room"** (~11.5 px, semibold 600, black) at x 232; sub-line with a tiny **map-pin outline icon** (~9 px, grey) + "2nd Floor, WorkSpace" (~10 px, regular, grey `#8d8c8f`); price column right-aligned: **"$120"** (~11.5 px, bold 700, black) with **"/day"** (~8 px, grey) beneath it.
  - Row 2 y 294–350: "Executive Suite", "5th Floor, HighTower Plaza", "$180" "/day".
  - **No quantity control, no remove control, no variation line** are visible (unlike the v1 reference which had ± steppers). **INFERRED**: items are read-only on the payment step.
- **OBSERVED** **promo code input** (x 172–420, y 373–397, ~25 px tall): white fill, 1 px border `#ececec`, radius ~6 px, value `4ABBS451515` (~11 px, regular, black, left-padded ~8 px); **"Apply" button nested inside the input at the right** (x 372–418, ~46 x 20 px, fill `#f7f7f7`, radius ~4 px, text ~10 px medium dark grey). **INFERRED**: an "input with embedded secondary button" pattern.
- **OBSERVED** **discount chips** row (y 404–417): three chips "5% Off", "10% Off", "15% Off" (x 175–205, 214–248, 256–290; ~13 px tall; radius ~3 px; fill pale green `#e3ebe4`; text ~9 px medium dark green ≈`#2f4a35`; 6–8 px gaps). **INFERRED**: quick-pick coupon suggestions; clicking fills the input. This is a fabricated promotional element unless real coupons exist (see §5).
- **OBSERVED** 1 px hairline divider across the card inner width at y≈427 (`#e9e9e9`).
- **OBSERVED** **totals box** (x 172–420, y 436–555, ~119 px): white fill, 1 px border `#ececec`, radius ~8 px, inner padding ~11 px. Rows ~20 px apart:
  - "Subtotal" / "$300.00" (y 450) — label ~10.5 px grey `#6b6b6b`, value ~10.5 px dark.
  - "Discount (50%)" / "-$60.00" (y 470)
  - "Credit (1h)" / "-$20.00" (y 490)
  - 1 px divider `#f0f0f0` at y≈505 spanning inner width
  - "GST (10%)" + an **"Inclusive" outlined chip** (x 236–278, ~42 x 13 px, white fill, 1 px `#e0e0e0` border, radius ~3 px, ~9 px grey text) / "$22.00" (y 519)
  - **"Total"** (~14 px, bold 700, `#000000`) / **"$242.00"** (~15 px, bold 700, `#000000`) at y 537 — no divider between GST and Total; weight contrast does the work.
- **OBSERVED** nothing below the totals inside the card (no CTA in the summary — the CTA lives in the form panel).

### 2.4 Footer links (y 584–592)
- **OBSERVED** "Privacy  |  Policy." (~9 px, grey `#8d8c8f`, 1 px vertical hairline separator) at x 162–228, left-aligned under the summary card. **INFERRED**: legal links; the trailing period is a mock artefact.

### 2.5 Right panel: progress stepper (y 112–131) + divider (y 148–149)
- **OBSERVED** three steps laid out horizontally across x 556–900, centred on y 121, each = 20 px circle + ~6 px gap + label; **connector lines** (~45 px long, 1 px) between label and next circle:
  - Step 1 **completed**: circle x 556–575, fill pale sage `#e6ebe5`, dark check-mark glyph (~1.5 px stroke); label "Information" (~11.5 px, regular, dark `#333`).
  - Connector 1 (x 640–685): **dark** `#7e7e7e`-ish (done).
  - Step 2 **active**: circle x 690–709, fill dark forest green `#152516`, white bold "2" (~10 px); label "Payment" (~11.5 px, **medium/semibold**, black).
  - Connector 2 (x 770–815): **light** `#e8e8e8` (not done).
  - Step 3 **upcoming**: circle x 824–843, fill light grey `#f0eff2`, grey "3"; label "Completed" (~11.5 px, regular, muted grey `#9a9a9a`).
- **OBSERVED** 1 px divider `#f0f0f0` at y 148–149 from x 554 to x 903 — wider than the form content column; separates the stepper band from the form.
- **INFERRED** semantics: step 1 = the v1 reference (information + shipping), step 2 = this image, step 3 = the order-received page.

### 2.6 Heading + method selector (y 180–293)
- **OBSERVED** heading **"Enter Payment Details"** (~15 px, semibold 600, `#000000`) at x 586, y 186.
- **OBSERVED** label **"Select method"** (~11.5 px, semibold 600, black) at y 221.
- **OBSERVED** two **selectable tiles** side by side (each ~134 x 50 px, radius ~8 px, white fill, gap ~15 px):
  - Tile 1 x 586–720, y 243–293: **selected** — ~1.5 px dark border (`#333`-ish; sampled anti-aliased `#8e8e8e`/`#adadad`), small outline **credit-card icon** (~12 x 10 px, 1.5 px stroke, dark) top-left at y 255–265, label "Debit / Credit Card" (~11.5 px, medium 500, black) at y 275.
  - Tile 2 x 735–869: **unselected** — 1 px light border `#ececec`, same icon, label "Virtual Account".
  - No radio dot; selection is conveyed only by the border weight/colour. **INFERRED**: the tiles are radio buttons; content below swaps per method.

### 2.7 Card fields (y 308–380)
- **OBSERVED** label "Card information" + red asterisk `*` (~11 px, regular, dark; asterisk `#e0474c`-ish) at y 313.
- **OBSERVED** card-number input x 586–869, y 324–359 (**35 px tall** — the tallest input), fill `#f7f7f7`, 1 px border `#ececec`, radius ~6 px; a **filled dark credit-card icon** (~12 x 9 px) at left padding ~8 px, value `**** **** 1234 1234` (~11.5 px, regular, black).
- **OBSERVED** second row: two half-width inputs with ~7 px gap: expiry `09/28` (x 586–724) and CVC `123` (x 731–869), y ≈354–380 (~26 px tall), same fill/border/radius. **INFERRED**: a Stripe-style "card element" group (number on top, expiry + CVC beneath, visually fused by the tight 0–2 px vertical gap).

### 2.8 Cardholder name (y 396–438)
- **OBSERVED** label "Cardholder Name *" (y 401); input x 586–869, y 413–438 (**25 px tall**), fill `#f7f7f7`, 1 px `#ececec`, radius ~6 px, value `Duran Clayton` (~11.5 px, black).

### 2.9 "Mobile" group: country select + address (y 454–535)
- **OBSERVED** label "Mobile *" (y 459). Beneath it a **select** x 586–869, y 472–496 (fill `#f7f7f7`, 1 px `#ececec`, radius ~6 px top corners) with an **Australian flag** (~14 x 10 px) + "Australia" (~11.5 px) and a **chevron-down** (~10 px, 1.5 px stroke) at the far right (x 853).
- **OBSERVED** directly attached beneath (shared border, no gap): a text input y 497–521 with **white fill** `#fdfdfd` and placeholder **"Address"** (~12 px, light grey `#b5b5b5`). The grey-vs-white fill difference distinguishes "filled select" from "empty input". **INFERRED**: a stacked "address group" (country on top, street under) as in Stripe's Address Element; the "Mobile" label is a mock error (no phone field exists).
- **OBSERVED** helper link "Enter address manually" (~10 px, regular, dark) at y 531. **INFERRED**: toggles from autocomplete to a full manual address form.

### 2.10 Save-information opt-in box (x 585–869, y 552–609)
- **OBSERVED** rounded box (~284 x 57 px, radius ~8 px, white fill, 1 px very light border `#f0f0f0`), inner padding ~10 px. A **green checked checkbox** (x 593–604, ~11 px, radius ~2 px, green outline `#8eab9d` / check `#3f8f68`-ish) + "Securely save my information for 1-click checkout" (~11 px, regular, black); second line indented to the text start: "Pay faster on Skill World, INc and everywhere link is accepted" (~10 px, grey `#8d8c8f`). **INFERRED**: a saved-payment ("Link") opt-in. This is a third-party-wallet claim and must not be reproduced as-is (§5).

### 2.11 Primary CTA "Pay now" (x 583–871, y 620–652)
- **OBSERVED** full-content-width button (~288 x 32 px, radius ~6 px), fill **dark forest green `#142715`**, label "Pay now" (~12.5 px, medium 500, white), centred. No icon, no amount in the label (v1's CTA repeated the total; this one does not). ~11 px gap above (from the save box) and ~23 px to the panel bottom.

### 2.12 Elements NOT present (worth noting for the spec)
- **OBSERVED absent**: site navigation, search, breadcrumbs, cart icon, trust badges / payment logos row, order notes field, terms checkbox, shipping summary/"edit" links for step 1 data, item quantity controls, product variation lines, "estimated delivery", countdown timers, review counts, financing. The only promotional elements are the "Premium" badge and the three discount chips.

---

## 3. Visual language

### 3.1 Typography
- **OBSERVED** a single geometric humanist sans (character like *Plus Jakarta Sans* / *Manrope*: round "o/e", single-storey "a", flat terminals). **INFERRED** weights: 400 for body/values, 500 for button and tile labels, 600 for card titles and section labels, 700 for the page title, item prices and the Total row.
- **OBSERVED** size scale (image px; multiply ~1.3–1.45 for a real 1280 px page): page title 13 → heading 15 → section label 11.5–12 → body/input 11–11.5 → sub-line 10 → helper/footer/chips 9. Total row 14/15. So a **5-step scale ≈ 12 / 14 / 15 / 16 / 20 px** in CSS terms (`.75/.875/.9375/1/1.25 rem`), with line-height ~1.3.
- **OBSERVED** casing: Title Case for headings and tile labels, sentence case for helper copy; no uppercase tracking anywhere. Lining proportional numerals; prices always 2 decimals in totals, 0 decimals on item cards (`$120` vs `$300.00`) — inconsistent, do not copy; WooCommerce formats all prices identically.
- **OBSERVED** colour of text: pure black `#000000` for titles/totals, `#333`-ish for body, `#6b6b6b` for totals labels, `#8d8c8f` for sub-lines/footer, `#9a9a9a` for the upcoming stepper step, `#b5b5b5` placeholder.

### 3.2 Colour palette (approximate hex, sampled)
| Role | Value |
|---|---|
| Presentation canvas (outside the browser mock; not part of the page) | `#d3d8df` |
| Page background | `#f7f7f7` |
| Panel / card surface | `#ffffff` |
| Input fill (filled state) | `#f7f7f7` |
| Input fill (empty state) / nested boxes | `#fdfdfd`–`#ffffff` |
| Borders: inputs, totals box | `#ececec` |
| Borders: item rows | `#e9e9e9` |
| Hairline dividers | `#f0f0f0`–`#f5f5f5` |
| Primary (CTA, active stepper circle) | **`#142715`** (near-black forest green) |
| Primary tint (done stepper circle, discount chips) | `#e3ebe4` / `#e6ebe5` |
| Success check / checkbox | `#3f8f68`-ish with `#8eab9d` outline |
| Accent badge (Premium) | fill `#fefbe5`, text `#b97506` |
| Required asterisk | `#e0474c` (red) |
| Text primary / secondary / muted / placeholder | `#000000` / `#333333` / `#8d8c8f` / `#b5b5b5` |
| Selected tile border | `#333333` (~1.5 px) |
- **INFERRED** character: near-monochrome neutral UI with one deep green as the single brand colour; green tints reused for success/completed semantics; amber reserved for a single badge. Easy to rebrand by swapping one primary token plus its tint.

### 3.3 Iconography
- **OBSERVED** thin **outline** icons at ~1.5 px stroke, 10–12 px: back arrow, map pin, credit card (tile), chevron-down, check-mark. One **filled** icon: the credit card inside the number input. Ticket icon in the Premium badge is filled amber. A raster flag in the country select. **INFERRED**: a Lucide/Feather-class icon set at 16 px CSS size.

### 3.4 Imagery
- **OBSERVED** product thumbnails are square-ish photo crops (~46 x 42 px, radius ~4 px) with no border or shadow, placed inside the light-grey row box. No hero imagery, no illustrations.

### 3.5 Surfaces, radii, borders, shadows, dividers
- **OBSERVED** radius scale: 3 px chips/badges → 4 px thumbnails & nested Apply button → 6 px inputs & CTA → 8 px tiles, item rows, totals box, save box → 10 px summary card & main panel.
- **OBSERVED** borders are 1 px and very light (`#e9e9e9`–`#f0f0f0`); the selected tile is the only dark border. **Shadows are effectively absent** (at most a faint ambient on the main panel). Depth is created by **nesting**: grey page → white panel → grey input; white card → grey row; white card → white bordered totals box.
- **OBSERVED** dividers: 1 px, full inner width, used three times (stepper band, above totals box, inside totals box).

### 3.6 Density
- **OBSERVED** compact: 25 px inputs, 20 px totals row pitch, 13 px row gaps, 16 px card padding. Scaled to a real page this is roughly 36–40 px inputs, 28 px row pitch, 24 px padding — "comfortable-compact". Everything fits in one 645 px-tall viewport without scrolling.

---

## 4. Interactions

### 4.1 Visible or implied in the image
- **OBSERVED** stepper states: completed (tint + check), active (solid primary + number), upcoming (grey + number); connector colour follows completion. **INFERRED**: completed step label is clickable to go back; upcoming is not.
- **OBSERVED** payment-method tiles: selected = dark border; unselected = light border. **INFERRED** hover = border darkens to mid grey; keyboard = radio semantics (arrow keys), focus ring outside the border.
- **OBSERVED** promo code: value typed, Apply at rest. **INFERRED**: Apply triggers validation; chips pre-fill the input. Needs "applied" (code shown as removable chip + discount row appears) and "invalid" states (red border + message).
- **OBSERVED** checkbox checked (green). **INFERRED**: unchecked = grey outline.
- **OBSERVED** select with chevron (country list). **OBSERVED** empty input placeholder vs filled grey fill (two input states shown).
- **OBSERVED** required asterisks on all form labels.
- **OBSERVED** "Enter address manually" text link (toggle).
- **OBSERVED** "Back to cart" link.
- **OBSERVED** no quantity/remove controls on items → summary is read-only here.

### 4.2 Hidden states we must design
- **Focus**: inputs, tiles, checkbox, chips, Apply, CTA — a 2 px outline in the primary green (or a `#142715` border + 3 px tint ring), visible in RTL on both sides.
- **Validation / error**: field-level red border `#e0474c` + 12 px message under the field; WooCommerce's `.woocommerce-error` notice list at the top of the form must be restyled into the same language (left border accent, light red fill), and inline `woocommerce-invalid` classes must map to the red border.
- **Loading**: WooCommerce `update_checkout` blocks the form with `blockUI` — restyle the overlay (white 60 % + spinner) on the summary card and totals; the CTA gets a disabled/"جارٍ المعالجة…" state during `checkout_place_order`.
- **Disabled**: CTA disabled when terms unchecked (if terms page set) or while processing; tiles disabled if a gateway becomes unavailable.
- **Empty**: cart empty → WooCommerce redirects/renders "سلة التسوق فارغة" — needs a styled empty state with a "العودة إلى المتجر" button, not the bare notice.
- **Success**: step 3 "اكتمل" is the order-received page; the stepper must render with all three steps complete there, the summary becomes the order table, and the CTA disappears.
- **Coupon applied / removed**: discount row appears/disappears in totals; applied code rendered as a chip with an "إزالة" control (WooCommerce `.woocommerce-remove-coupon`).
- **Hover**: CTA darkens (`#0e1b0f`), tile border darkens, chips tint deepens, links underline.
- **Sticky summary** on scroll at ≥1024 px; collapsed summary accordion on mobile.

---

## 5. Adaptation notes for نَبْضة (Arabic RTL WooCommerce electronics store)

### 5.1 Reality check against the WooCommerce install
- **FACT (given)**: classic shortcode checkout (page 7, `[woocommerce_checkout]`) is a **single page**: billing fields + order review + payment on one form. It has no native multi-step. The stepper therefore must be either (a) **a page-level progress indicator** — السلة (page 6, done) → الدفع (page 7, active) → تأكيد الطلب (order-received endpoint, done on thank-you) — rendered by the theme on all three pages, or (b) a JS-driven two-panel split of the single form (billing on step 1, payment on step 2) that never submits between steps. Option (a) is honest, cheap and robust; (b) matches the two references more literally but must keep every WooCommerce field in the DOM and must not break `update_checkout`. Recommendation: (a) with the v1 reference's billing block and this reference's payment block stacked in the **same right column** (billing first, payment second), summary at the side.
- **FACT (given)**: the only enabled gateway is **COD titled "دفع تجريبي"**. There is no card gateway, so **the card number / expiry / CVC / cardholder fields are a fabricated claim if copied**. Honest equivalent: render the method tiles from `WC()->payment_gateways()->get_available_payment_gateways()` (one tile: "دفع تجريبي" with a wallet/cash icon, pre-selected, and the gateway description underneath, e.g. "طريقة دفع تجريبية لأغراض العرض — لا يتم تحصيل أي مبلغ"). The tile grid must handle 1–4 gateways so a reseller who adds a real card gateway gets the two-tile look automatically; a Stripe/Paymob element then renders inside the selected tile's expanded area (`.payment_box`).
- **FACT (given)**: all simple products are **virtual** → WooCommerce shows **no shipping section**, matching this image (which has no shipping rows). If the owner later un-flags virtual, the shipping block from the v1 reference re-appears; the layout must tolerate both.
- **FACT (given)**: **coupons are disabled by a theme filter** and no coupons exist → the promo input and the "5% / 10% / 15% Off" chips are **fabricated** unless the project (logged in PROGRESS.md) re-enables coupons and creates real demo coupons. Two honest options: (1) hide the whole coupon block (`woocommerce_checkout_coupon_form` not rendered); (2) enable coupons, create e.g. one real demo coupon, and render chips **only from real published coupons** (`wc_get_coupon_*`) with Arabic labels like "خصم 10%". Never show chips for codes that do not exist.
- **Tax rows**: "GST (10%) Inclusive" maps to WooCommerce tax settings (`woocommerce_calc_taxes`, prices entered inc./exc. tax). Whether taxes are enabled is **not among the given facts** — the implementer must check `wpx option get woocommerce_calc_taxes`. If taxes are off, omit the row; if on with inclusive pricing, WooCommerce prints "(يشمل ضريبة القيمة المضافة X ج.م)" under the total — style that as the "Inclusive" chip pattern; never add an inclusive tax on top.
- **"Credit (1h)"** has no WooCommerce equivalent (no store credit) → omit. "/day" → omit; use "× الكمية" (qty) and the line total from `$cart_item['line_subtotal']`.
- **"Premium" badge** → fabricated; omit or replace with a real, data-driven badge such as "منتج افتراضي" / "تخفيض" only when `is_on_sale()`.
- **"Securely save my information for 1-click checkout / link"** → fabricated (third-party wallet, no saved payment methods, **registration is disabled**). Honest equivalent: drop the box; optionally reuse the box pattern for the **order notes** textarea ("ملاحظات الطلب (اختياري)") or for the terms checkbox if a terms page is configured.
- **Country select + address**: maps 1:1 to `billing_country` (select2 → restyle), `billing_address_1`, `billing_city`, `billing_phone`, `billing_email`, `billing_first_name/last_name`. Default country should be Egypt (مصر) with the flag optional (flags are a CDN/asset decision; an emoji flag is acceptable). The "Mobile" label error must not be reproduced — label fields by their real purpose (`رقم الهاتف`, `البلد`, `العنوان`).
- **"Enter address manually"** → not applicable (no address autocomplete); omit.
- **Order summary items** map 1:1: thumbnail (`get_image`), name, variation attributes (e.g. "اللون: أزرق" for product 23 / variation 24 at 18,999 ج.م), qty, line total via `wc_price()`. Real prices: items 15–23 at their actual regular/sale prices; sale items may show the strikethrough regular price (`get_price_html()`), stock status is not shown on checkout in the reference and need not be.
- **Totals** map to `woocommerce_checkout_order_review` rows: المجموع الفرعي, الخصم (per applied coupon), الشحن (absent for virtual), الضريبة (if enabled), **الإجمالي** bold.
- **Brand**: logo lockup becomes the نَبْضة logo (rebrandable via customizer/theme option); the word "Checkout" becomes "إتمام الطلب". Footer links map to real pages (سياسة الخصوصية، الشروط) only if they exist; otherwise omit.
- **"Pay now"** → with COD the honest label is WooCommerce's `order_button_text` for the gateway ("تأكيد الطلب"); "ادفع الآن" is acceptable only for a real online gateway. The CTA stays inside the form column (not inside the summary) as in this reference; the v1 reference puts the amount in the CTA — choose one and apply on all steps (recommend "تأكيد الطلب · 19,499 ج.م" style only if the total is kept in sync by `updated_checkout`).

### 5.2 RTL mirroring implications
- Column order flips: **summary on the right, form panel on the left** (the mock's left column becomes the right column). The staggered indent of the summary column (title at x 100, back link at x 132, card at x 156) mirrors to a right-edge stagger.
- Stepper reads **right-to-left**: step 1 at the far right, step 3 at the far left; connector lines still fill in completion order (right → left). Use logical properties (`margin-inline-start`) so the icon-before-label order mirrors automatically.
- Back link arrow becomes `→` (pointing right, i.e. "back" in RTL) placed to the right of the text.
- Item rows: thumbnail on the right, text block to its left, price column at the far **left**; "/day"-style secondary text under the price stays aligned to the price edge (`text-align: start` on the price cell).
- Promo input: Apply button nested at the **left** end; chips flow right-to-left.
- Totals: labels at the right, values at the left; keep numerals as Western lining digits (WooCommerce ar locale does not localise digits) and place the currency symbol per `woocommerce_currency_pos` (recommend `right_space`: "19,499 ج.م"). Negative discounts render as "-60.00 ج.م" — wrap the amount in `<bdi>` (WooCommerce already does) so the minus sign does not jump.
- Select chevron at the **left** end; flag + country name start from the right. Required asterisk stays *after* the label text in reading order (i.e. to the left of the label).
- Card icons inside inputs sit at the inline-start (right) edge with `padding-inline-start`.
- Checkbox before text → checkbox on the right.
- Letterforms: pick the theme's existing Arabic UI face (if none, IBM Plex Sans Arabic or Tajawal pair well with this geometric Latin look); Arabic needs ~10 % larger line-height (1.5–1.6) than the mock's 1.3, so vertical rhythm grows ~15 %.

### 5.3 Mobile adaptation (≤768 px)
- Single column: header (logo + "إتمام الطلب"), back link, **stepper compressed** (circles + current label only, or labels at 11 px), **collapsible order summary** ("ملخص الطلب — 19,499 ج.م" accordion header, collapsed by default), then the form panel full-width with 16 px gutters, then a **sticky bottom CTA bar** containing the total and "تأكيد الطلب".
- Tiles: keep 2-up down to 360 px (each ≥ 150 px) else stack.
- Expiry/CVC-style half-width pairs stay 2-up; all other inputs full-width, min 44 px tall.
- Item rows: thumbnail 56 px, price under the title if width < 360 px.
- Remove the white panel on mobile (form sits directly on `#f7f7f7`) to save padding, or keep it with 16 px padding.

---

## 6. Acceptance checklist (measurable criteria vs. this reference)

Layout
1. At ≥1024 px the checkout renders two columns inside a ≤1200 px container: **summary column (right in RTL) and form column (left)**, region split 50/50 ±5 %, content widths within 10 % of each other.
2. The form column is a white panel (`#fff`, radius 12–16 px, border ≤1 px `#ececec` or none, no heavy shadow); the summary column has **no panel** (card sits directly on the `#f7f7f7`-class page background).
3. The summary card is `position: sticky; top: ≤24px` at ≥1024 px; the form column scrolls.
4. Vertical rhythm: label→input gap 8 px, input→next label 20 px ±4, block gap 24 px ±4, 32 px ±8 before the CTA.
5. Mobile (≤768 px): single column, 16 px gutters, no horizontal scroll at 360 px, summary collapsible, CTA sticky at the bottom.

Header / navigation
6. Checkout header contains only: logo (links to home), page title "إتمام الطلب", and a back link "العودة إلى السلة" with an arrow pointing **right**; no nav, search, cart icon or account menu.

Stepper
7. A 3-step stepper is present on cart, checkout and order-received pages with labels السلة / الدفع / تأكيد الطلب, reading right-to-left; states: completed = tint circle + check, active = solid primary circle + number, upcoming = grey circle + number; connectors coloured by completion; sits above a full-width 1 px divider in the form panel.
8. On the order-received page all three steps are completed.

Order summary (right column)
9. Card title "ملخص الطلب" (600 weight) with no fabricated badge (or only a data-driven one).
10. Each line item = rounded box (radius 8 px, fill `#f7f7f7`, 1 px `#e9e9e9`) with thumbnail (44–56 px, radius 4 px) at inline-start, name (600) + variation/qty sub-line (muted), line total (700) at inline-end; prices from `wc_price()`; no quantity controls.
11. Coupon block: either absent (coupons disabled) **or** an input with an embedded "تطبيق" button at the inline-end, chips only for real coupons, applied coupon shown as a removable chip and a discount row.
12. Totals box: 1 px border, radius 8 px, rows at 28 px ±4 pitch, muted labels / dark values, a hairline before the tax/total block, **الإجمالي** at ≥1.15x body size, 700 weight; tax row only when WooCommerce taxes are enabled; no "inclusive tax added on top".
13. Footer under the summary: real legal links only, ≤12 px muted, or omitted.

Payment form (left column)
14. Heading "بيانات الدفع" (≈1.25 rem, 600) followed by the label "اختر طريقة الدفع".
15. Payment methods render as a **tile grid** (2 columns at ≥480 px) from the real gateways; selected tile has a 1.5–2 px dark border, unselected 1 px light border; tile label = gateway title ("دفع تجريبي"); gateway description renders below the grid; works with 1, 2, 3 or 4 gateways; no card fields unless a card gateway is enabled.
16. Billing fields (from the v1 reference) use inputs ≥40 px tall, fill `#f7f7f7` when filled / white when empty, 1 px `#ececec` border, radius 6–8 px, labels 12–14 px with a red required asterisk, country select restyled with chevron at inline-end; "Mobile"-style mislabels absent.
17. No "save my information / 1-click / link" box; optional order-notes or terms box reusing the bordered-box pattern.
18. Primary CTA full-width in the form column, 44–48 px tall, radius 8 px, fill = theme primary token (reference: `#142715`), white 500-weight label = gateway `order_button_text` ("تأكيد الطلب"); hover darkens ≥8 %; disabled/processing state visible during `place_order`.

Visual tokens
19. Palette implemented as CSS custom properties: `--page #f7f7f7`, `--surface #fff`, `--line #ececec`, `--primary` (default `#142715`), `--primary-tint`, `--text`, `--muted #8d8c8f`, `--danger #e0474c`; rebrand by changing `--primary` and `--primary-tint` only.
20. Icons: single outline set, 16 px, 1.5 px stroke; no mixed icon families.
21. Radius scale limited to {4, 6/8, 12/16} px; shadows ≤ `0 1px 2px rgba(0,0,0,.04)`.
22. Typography: one Arabic UI face, weights 400/500/600/700 only, body 14–15 px, line-height ≥1.5.

States
23. Focus ring visible on every control in RTL; WooCommerce error notices and `woocommerce-invalid` fields restyled (red border + message); `blockUI` overlay restyled; empty-cart state styled with a return-to-shop button.
24. Totals and summary update after `updated_checkout` without layout shift > 4 px.
25. No fabricated content anywhere on the page: no countdown, financing, reviews, trust logos for gateways not enabled, saved-payment wallets, or free-shipping promises; demo-only elements labelled in Arabic (e.g. gateway description "طريقة دفع تجريبية").
