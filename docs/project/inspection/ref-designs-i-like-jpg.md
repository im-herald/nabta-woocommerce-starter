# Reference map: `D:\local-sites\designs i like.jpg` (editorial furniture site, desktop + mobile)

- Source file: `D:\local-sites\designs i like.jpg` (736 x 1444, JPEG, RGB; confirmed with Pillow).
- Owner classification (filename rule): **INSPIRATION ("I like")** — editorial furniture website, desktop + mobile frames. Not an explicit target; we borrow qualities, we do not clone.
- Inspection method: image opened with the Read tool, then eight 3x crops (five desktop regions, three mobile regions) and pixel/region colour sampling via two Pillow scripts in the session scratchpad (`crop_like.py`, `sample2.py`). Pixel coordinates below are measured on the 736 x 1444 image. Scale note: the desktop frame is ~443 px wide in the image and represents a ~1440 px desktop, so **desktop image px x ~3.25 = real px**; the phone screen is ~200 px wide and represents a ~390 px phone, so **mobile image px x ~1.95 = real px**. All "real px" figures are estimates derived from these factors. The JPEG is heavily compressed (small caption text is only partly legible), so very small labels are marked as best-effort readings.
- Legend: **OBSERVED** = visible in the image; **INFERRED** = my reading of intent/behaviour, not visible.

---

## 1. Identification

| Item | Finding |
|---|---|
| Page type | **OBSERVED**: a marketing/storefront **homepage** (hero, about band, "what's new" product cards, materials carousel, catalog grid with prices and add-to-cart, shoppable interior-photo portfolio). It is a long-scroll landing page that doubles as a mini-catalog, not a shop archive, cart or checkout. |
| Device / viewport | **OBSERVED**: two frames side by side on a pale canvas (`#f1f2ed`). Left: a browser-less desktop frame x 20–463, y 48–1391 (~443 x 1343 px in the image) with large rounded corners (~28 px in image). Right: a phone mock (iPhone-style bezel with Dynamic Island) x 492–716, screen x 504–703, bezel y ~72–520; **below the bezel the mobile column simply continues as a bare 200 px strip to y ~1372** (sections 02, materials and 04 of the mobile layout are drawn outside the phone shell). Both frames are cropped at the bottom; neither shows a footer. |
| UI state(s) shown | **OBSERVED**: default/resting state for everything, plus: (a) one filter chip selected per chip row ("textile" filled black in Materials; "chairs" filled white in Catalog); (b) one catalog card ("frame", desktop only) shows a **quantity stepper "– 1 +"** in place of the cart button, i.e. the *added-to-cart* state of a product card; (c) one portfolio photo shows the **hover state** of a shoppable hotspot: a small ring marker with a white tooltip pill reading (best-effort) "kjana". Materials carousel shows a 5th card cut off at the right edge (overflow scroller). No focus, loading, error or empty states are rendered. |
| Mockup vs real site | **INFERRED**: a Behance/Dribbble-style design mockup, not a live site. Evidence: canvas framing with no browser chrome; section numbering is inconsistent (desktop goes 01, 02, 03, 04, then **06** — 05 is missing; mobile labels Materials "02/" while desktop labels it "03/"); typo "furnitre" in the catalog outro; the mobile column leaks outside the phone bezel; tiny caption text is lorem-like and only partly legible. |
| Brand shown | **OBSERVED**: wordmark "b." (lowercase b + coloured dot: dark on desktop `#383735`, olive on mobile `#545641`), brand name "bauchair" / "bau chair", tagline "the furniture inspired by valter gropius" (sic). Products: lounge chairs, dining chairs, fabric swatches. **We never copy the wordmark, the name, the Bauhaus/Gropius positioning, the product names (lume, nest, arch, linea, heritage, frame, petal) or the photography.** Only composition, type behaviour, spacing, surfaces and interaction patterns are candidates for adaptation. |
| Language / direction | **OBSERVED**: English, LTR, USD prices with no decimals ("$420"), everything set in lowercase (one sentence-case caption at the bottom: "If you want to know what products are in the photo, just hover over it."). |

---

## 2. Section-by-section map (top to bottom)

### 2.0 Global frame (desktop)
- **OBSERVED** page surface: warm white `#fefefc` on a cool-grey canvas `#f1f2ed`. The frame has rounded corners (~28 px image, ~90 px real — the rounding belongs to the presentation, not necessarily the site).
- **OBSERVED** content gutter: text and cards begin at x ≈ 58–60 and end at x ≈ 425–428 → left/right gutter ≈ 38–40 px in the image (≈ 120–130 px real at 1440), i.e. a centred container of roughly 1180–1200 px.
- **OBSERVED** vertical rhythm (image px → approx real): header 56–100 (44 → ~140), hero 100–300 (200 → ~650), black band 303–384 (81 → ~260), section 02 405–650 (245 → ~800), section 03 660–840 (180 → ~585), black container 862–1133 (271 → ~880), portfolio 1142–1360 (218 → ~700). Section eyebrow-to-heading gap ≈ 4 px image (≈ 12 real); heading-to-content gap ≈ 20–30 px image (≈ 65–100 real). Sections alternate **white → black band → white → white → black rounded container → white**, giving a strong light/dark cadence.
- **OBSERVED** recurring section header pattern: a small grey numbered eyebrow (`01/ who we are`, `02/ fresh collection`, `03/ materials`, `04/ catalog`, `06/ portfolio`) directly above a medium-weight lowercase heading; on most sections a short paragraph sits in the right column, top-aligned with the heading (two-column header: heading left ~0–45 %, paragraph right ~52–95 % of the container).

### 2.1 Header (desktop, y 56–100)
- **OBSERVED** three-point bar: left wordmark "b." (x ≈ 60, ~12 px image ≈ 38 px real, bold, with a coloured dot); centre a text trigger "menu ⌄" (x ≈ 232–252, very small, regular weight, with a chevron-down) → a **single dropdown/mega-menu trigger instead of inline nav links**; right a **filled black circle with a white outlined cart icon** (x ≈ 412–426, ~14 px image ≈ 44 px real).
- **OBSERVED** absent: search field, account link, wishlist, language switch, promo bar, cart count badge.
- **INFERRED**: the "menu" trigger opens an overlay/drawer; the cart circle opens a mini-cart or links to the cart page.

### 2.2 Hero (desktop, y 100–300)
- **OBSERVED** oversized lowercase display headline "bau chair" spanning x ≈ 85–405 (≈ 320 px image ≈ 1040 px real; cap/x-height ≈ 60 px image ≈ 190 px real), tight negative tracking, black.
- **OBSERVED** a product photo (olive velvet lounge chair, `#817742` highlights, `#483e03` shadows) is composed **into** the headline: the chair backrest sits between/over "u" and "c" and the letters that overlap the chair are rendered white, the rest black. **INFERRED**: either `mix-blend-mode: difference` on the headline or a hand-masked composite; the chair is positioned slightly left of centre and its seat/legs extend below the text baseline into the white space.
- **OBSERVED** right of the headline, under "chair": a one-line small tagline "the furniture inspired by valter gropius" (right-aligned, x ≈ 300–395, y ≈ 190, ~5 px image ≈ 16 px real, grey).
- **OBSERVED** CTA at x ≈ 362–428, y ≈ 210–228: the site's signature **split button** — a black pill "to gallery" (white lowercase text) immediately followed by a separate black circle containing a white ↗ (arrow-up-right) icon; the two touch each other with a tiny notch between them. Pill ≈ 48 x 18 px image (≈ 155 x 58 real), circle ≈ 18 px image (≈ 58 real).
- **OBSERVED** no price, no product selector, no slider dots; the hero is a single composed image + headline, not a carousel.
- Mobile (y 108–338 in the phone): headline shrinks to ~34 px image (≈ 66 px real) still on one line; chair is smaller and centred-left; tagline wraps to two lines right-aligned; split button right-aligned under the chair. Hierarchy is preserved 1:1.

### 2.3 Black band 01 "what about us" (desktop, y 303–384, flush full-frame width)
- **OBSERVED** near-black `#100f0b` band with **square edges**, spanning the full frame width (x 22–462) — the only flush dark band on the page.
- **OBSERVED** left column: eyebrow "01/ who we are" (grey `#62615d`-ish, ~4 px image ≈ 13 px real) above heading "what about us" (white, ~13 px image ≈ 40 px real, medium weight), then an **outlined split button** "more about bauchair" (1 px white outline pill + outlined circle with ↗) at x ≈ 150–238, y ≈ 346–360. Note the pill sits *beside* the heading, not under it.
- **OBSERVED** right column (x ≈ 248–420): three-line white paragraph "furniture shaped by touch, not trends. soft forms, clear structure. designed for everyday rituals." (~5 px image ≈ 16 px real, regular weight, ~1.45 line-height).
- Mobile: band runs edge to edge; eyebrow + heading left; paragraph **indented to start ~40 % in** (x ≈ 558 of a 504–703 screen) so the text block hangs right; outlined split button on its own row, left-aligned. The right-hanging paragraph is a deliberate editorial device repeated in section 02.

### 2.4 Section 02 "what's new" (desktop, y 405–650)
- **OBSERVED** header: eyebrow "02/ fresh collection" + heading "what's new" at x 58; paragraph right (x ≈ 245–420): "softer forms. thoughtful comfort. our new collection focuses on balance,material, and quiet cosyness."
- **OBSERVED** three **feature cards** y ≈ 470–605, equal width ≈ 115 px image (≈ 375 real), gap ≈ 10 px (≈ 32 real), radius ≈ 14 px image (≈ 32–40 real). Each card has a warm greige vertical gradient background (`#cdc9bf` → `#d4cfc9` sampled at corners) instead of flat white; the chair photo fills the lower ~70 % and is cut by the bottom edge.
- **OBSERVED** card header row: product name bottom-left of the row in medium weight ("lume", "nest", "arch", ~7 px image ≈ 22 real) and, right of it, a two-level caption: a short subtitle ("soft lounge chair", "modular lounge chair", "wooden chair") and a two-line tiny description (illegible lorem-like).
- **OBSERVED** each card has a **black circular ↗ button hanging half outside the bottom edge, centred** (≈ 14 px image ≈ 44 real). No price, no cart button on these cards → **INFERRED** they are "story" cards linking to a product/collection page.
- **OBSERVED** section outro: right-aligned filled split button "full exhibition" at y ≈ 632–648.
- Mobile: paragraph hangs right (indent ~x 558); then a **one-card-per-view carousel**: a single large card (x 516–695, y ≈ 645–850, ≈ 180 x 205 px image ≈ 350 x 400 real), with **black half-pill prev/next tabs overhanging the left and right edges of the card** (‹ › chevrons, x ≈ 507 and x ≈ 697, y ≈ 740), the ↗ circle under the card centre, then "full exhibition" right-aligned.

### 2.5 Section 03 "what is it made of" — materials (desktop, y 660–840)
- **OBSERVED** header: eyebrow "03/ materials" + heading "what is it made of" (no paragraph on the right).
- **OBSERVED** chip row y ≈ 692–706: "textile" (**selected**: filled black, white text), "wood", "bracing" (outlined, 1 px black border, transparent fill); chips ≈ 14 px tall image (≈ 44 real), radius full, ≈ 8 px gap. Far right at x ≈ 390–430: two **black circular prev/next buttons** with ← → arrows, aligned with the chip row.
- **OBSERVED** horizontal carousel y ≈ 725–820: material cards ≈ 85 x 95 px image (≈ 275 x 310 real) with light greige surface `#e0ddd6`, radius ≈ 12 px image, containing a square swatch photo with its own ≈ 8 px radius inset by ≈ 6 px, and a small centred caption under it ("scotchguard", "chenille", "corduroy", "gunny" — best-effort readings). A fifth card is clipped at the frame edge → **overflow scroller, bleeding past the right gutter but clipped by the page**.
- Swatch colours (sampled centre regions, approximate): dusty brown/mauve `#6b4a45`, mustard `#b8832a`, camel `#a67c52`, sage `#aaa97d`, beige (cut off).
- Mobile: section labelled "02/ materials" (mock inconsistency); **no chips and no arrows visible**; a **two-column grid** of the same material cards (x 516–604 and 610–695, y ≈ 955–1055).

### 2.6 Section 04 "what we provide" — catalog (desktop, y 862–1133, inset black container)
- **OBSERVED** a near-black `#11100b` container **inset to the frame width (x 22–462) with large rounded corners (≈ 28 px image ≈ 60–90 real)** — unlike band 01, which is square. It behaves like a giant card.
- **OBSERVED** header: eyebrow "04/ catalog" + heading "what we provide" left; paragraph right (x ≈ 187–430): "check out our customers' favorite items. we are confident that you can choose your new friend here".
- **OBSERVED** category chip row y ≈ 925–940: "chairs" (**selected**: filled white, black text), "armchairs", "sofas", "dressers", "wardrobes", "shelves" (outlined, 1 px light border on black). Chips are smaller than in section 03 (≈ 12 px tall image).
- **OBSERVED** four **product cards** y ≈ 960–1080, ≈ 92 px wide image (≈ 300 real), gap ≈ 8 px (≈ 26 real), radius ≈ 12 px image: outer surface light grey `#e2e1df`; an inner lighter image panel with its own radius; chair photo with a soft drop shadow on a white/grey backdrop; a **black circular cart button overlapping the bottom edge of the image panel, centred**; below it a one-line row: product name left ("linea", "heritage", "frame", "petal", medium weight, ≈ 7 px image ≈ 22 real) and price right ("$420", "$560", "$450", "$920", **semibold, same size as the name**). No rating, no badge, no wishlist, no sale price, no stock text.
- **OBSERVED** state variant: card 3 ("frame") shows a **black pill stepper "– 1 +"** where the other cards show the cart circle → the add-to-cart button morphs into a quantity stepper after adding.
- **OBSERVED** outro row y ≈ 1095–1115: left two-line copy "want more bauhaus-inspired furnitre? we have prepared more than 1000 positions for you here"; right an outlined split button "view full catalog".
- Mobile: black container with rounded top corners; eyebrow + heading; **chips row comes before the paragraph** (order swapped vs desktop) and scrolls horizontally ("dressers" clipped); paragraph; **two-column grid** of product cards (x 516–604, 610–695; y ≈ 1200–1330) with the same name/price row.

### 2.7 Section 06 "what about real interiors" — portfolio (desktop, y 1142–1360)
- **OBSERVED** header: eyebrow "06/ portfolio" + heading "what about real interiors"; prev/next black circle buttons at the far right of the heading row (x ≈ 390–430, y ≈ 1172).
- **OBSERVED** three interior photographs y ≈ 1195–1325 (≈ 120 x 130 px image ≈ 390 x 420 real), radius ≈ 12 px image, no card chrome. The middle photo shows **hotspots**: small ring markers on a pendant lamp and two chairs, and a white tooltip pill with the product name (best-effort "kjana") above the lamp marker.
- **OBSERVED** caption under the row (sentence case, the only one on the page): "If you want to know what products are in the photo, just hover over it."
- **INFERRED**: a shoppable-image carousel; hotspots reveal names on hover and link to products.
- Mobile: not shown (cut off).

### 2.8 Not shown
- **OBSERVED** absent on both frames: footer, newsletter, trust badges, reviews/ratings, breadcrumbs, search, sale badges, countdown timers, "free shipping" promises, financing, social login. The page is unusually free of commerce persuasion devices.

---

## 3. Visual language

### 3.1 Typography
- **OBSERVED** one neo-grotesque sans family throughout (Inter / Helvetica Neue / Söhne character: open apertures, single-storey "a"? — no, double-storey "a", round dots, straight-sided "u"). **INFERRED** family: Inter or similar.
- **OBSERVED** casing: **all-lowercase** for the wordmark, hero, headings, chips, buttons, product names and eyebrows; one sentence-case caption. Prices use lining numerals ("$420") with the currency symbol attached.
- **OBSERVED** scale (image px → approx real): hero ≈ 90 → ~290; section heading ≈ 13 → ~40; card product name ≈ 7 → ~22; price ≈ 7 → ~22; body ≈ 5 → ~16; eyebrow/caption ≈ 4 → ~13; chip label ≈ 4–5 → ~14. Roughly a 1.4–1.6 ratio between steps with one huge jump to the hero.
- **OBSERVED** weights: hero medium/semibold (500–600) with tight tracking (≈ −0.03em); headings medium (500); body regular (400); price semibold (600); eyebrows regular grey.
- **OBSERVED** line-height: body ≈ 1.4–1.5; headings ≈ 1.1; hero ≈ 0.95.
- **OBSERVED** eyebrow convention: zero-padded number + slash + lowercase label ("01/ who we are").

### 3.2 Colour palette (sampled, approximate)
| Role | Hex | Where |
|---|---|---|
| Ink / dark surface | `#100f0b` – `#080805` | black bands, buttons, text |
| Page white | `#fefefc` | page background |
| Canvas | `#f1f2ed` | mock canvas (outside frames) |
| Card greige | `#e0ddd6` / `#e2e1df` | materials + catalog card surfaces |
| Feature-card tint | `#cdc9bf` → `#d4cfc9` | "what's new" card gradient |
| Mobile card edge | `#f5f4f0` | mobile feature card |
| Muted text | `#62615d` | eyebrows, taglines |
| Accent (brand dot) | `#545641` (olive) / `#383735` | wordmark dot |
| Product olive | `#817742` / `#483e03` | hero chair velvet |
| Swatches | `#6b4a45`, `#b8832a`, `#a67c52`, `#aaa97d` | material photos |
- **OBSERVED**: essentially a **two-tone black/warm-white system**; all colour comes from photography and one tiny brand dot. No semantic red/green, no blue links, no gradients except the faint greige card tint.

### 3.3 Iconography
- **OBSERVED** only six glyphs: ↗ arrow-up-right (primary affordance, on every CTA and card), cart (outline, ≈ 1.5–2 px stroke), hamburger (three equal lines), chevron-down (menu), ‹ › chevrons (mobile carousel tabs), ← → arrows (desktop carousel). All white on black circles or black on white outlines; circle size ≈ 44 px real; icon ≈ 18–20 px inside.
- **OBSERVED** no filled icons, no colour icons, no emoji-style badges.

### 3.4 Imagery treatment
- **OBSERVED** product cut-outs on neutral studio backdrops (white → greige), soft contact shadows, no hard drop shadows on the images themselves; photos are cropped by the card's bottom edge (feature cards) or sit inside an inset rounded panel (catalog cards). Interiors are full-bleed inside rounded masks. Hero photo is composited into the headline.
- **OBSERVED** muted, warm, low-saturation colour grading across all photos (olive, camel, cream, walnut) — consistency of the photography does more work than any UI colour.

### 3.5 Surfaces, radii, borders, shadows, dividers
- **OBSERVED** radius scale (real px estimates): chips/pills/circles = full; cards ≈ 32–40; inner image panels ≈ 20–24; dark container ≈ 60–90; page frame ≈ 90 (presentation).
- **OBSERVED** borders: 1 px hairline outline on secondary buttons and unselected chips; no borders on cards; no dividers anywhere — spacing and surface tint do the separation.
- **OBSERVED** shadows: none on cards or buttons (flat); only photographic contact shadows under products.
- **OBSERVED** nesting: surface-on-surface (greige card → lighter image panel → black button) gives depth without shadows.

### 3.6 Density
- **OBSERVED** low density, generous whitespace; ~3–4 cards per row at desktop, 1–2 per row on mobile; one idea per section; copy limited to 1–3 lines per block.

---

## 4. Interactions visible or implied, and hidden states to design

### 4.1 Visible / implied
- **OBSERVED** chip selection: one selected chip per row (filled), others outlined → single-select filter; **INFERRED** click re-filters the card row in place.
- **OBSERVED** add-to-cart morph: cart circle → "– 1 +" stepper on the same card (desktop card 3). **INFERRED** AJAX add; the stepper updates the quantity in the cart; **not shown**: what happens at 0 (revert to cart icon?).
- **OBSERVED** hover hotspot: tooltip pill with product name over an interior photo. **INFERRED** click → product page; on touch devices hover does not exist → needs tap-to-reveal.
- **OBSERVED** carousels: desktop uses ← → circles in the section header; mobile uses ‹ › tabs overhanging the card; materials row also scrolls/bleeds horizontally. **INFERRED** swipe on touch.
- **OBSERVED** split buttons (pill + circle) in filled and outlined variants. **INFERRED** hover: the two parts could join/slide, the arrow could translate up-right; nothing is rendered.
- **OBSERVED** "menu ⌄" trigger → **INFERRED** overlay menu; hamburger on mobile.
- **OBSERVED** the ↗ circle hanging off the card edge is the card's only link affordance; **INFERRED** the whole card is clickable.

### 4.2 Hidden states we must design (not in the reference)
- Hover/focus-visible for: split buttons (both variants), chips, card ↗ circles, cart circle, stepper +/−, carousel arrows, menu trigger. Needs a visible 2 px focus ring that works on both black and white surfaces.
- Disabled: carousel arrow at the start/end; stepper "−" at 1; cart button while a request is in flight.
- Loading: skeleton for card rows while a chip filter refetches; spinner-in-circle for add-to-cart; mini-cart opening.
- Empty: chip filter with zero products; "what's new" with fewer than 3 products; portfolio with no hotspots.
- Error: add-to-cart failure (out of stock, variable product needing a choice), network failure on filter.
- Success: added-to-cart confirmation beyond the stepper morph (toast or mini-cart flash, since the morph alone is subtle).
- Variable products: the cart circle cannot add product 23 directly; it must open the product or a variation chooser.
- Out of stock / backorder: no treatment exists; the card needs a muted state and a disabled cart button.
- Sale price: no treatment exists; needs strike-through regular + sale price inside the same name/price row without breaking its one-line rhythm.
- Cart count badge on the header cart circle: absent; needed for a real store.
- Reduced-motion variant for any card/arrow animation.

---

## 5. Adaptation notes for نَبْضة (Arabic RTL WooCommerce electronics)

### 5.1 What maps 1:1 to WooCommerce data
| Reference element | WooCommerce source | Notes |
|---|---|---|
| Catalog cards name + price | `get_the_title()`, `$product->get_price_html()` | Prices must come from `wc_price()` with the store currency; the reference's "$420" whole-number style maps well to our ر.س/ج.م-style integer prices (18999 / 19499 on variations 24/25). Keep Western or Arabic-Indic digits per `woocommerce_currency` locale decision, consistently. |
| Category chips ("chairs", "armchairs"…) | `product_cat` terms | Real categories only; selected chip = current filter; use `[products category=...]` or an AJAX query. |
| "what's new" feature cards | `wc_get_products(['orderby'=>'date'])` or `[products orderby="date"]` | Honest "جديد في المتجر"; no fabricated subtitles — use the short description. |
| Cart circle / stepper | `woocommerce_template_loop_add_to_cart()` + AJAX add-to-cart + `wc_get_cart_item_quantities` | Simple virtual products 15–22 add directly; variable product 23 must link to the product page (WooCommerce renders "اختيار الخيارات" for variables). |
| Header cart circle | `WC()->cart->get_cart_contents_count()` | Add a count badge; the reference has none. |
| Materials chips + swatches | Product attributes (`pa_*`) or categories | For electronics the honest analogue is **brand / category / spec chips** (e.g. "هواتف", "سماعات", "شواحن"), not fabric swatches; the swatch-card pattern can show real colour variations of product 23 (أزرق / أسود) with real variation images. |
| Interiors with hotspots | Would need a lookbook plugin or custom block mapping hotspots to product IDs | Only build it if real product photos in context exist; otherwise drop the section. |
| "what about us" band | Reseller's own copy (theme option / block) | Must be editable for rebranding; never ship the furniture copy. |

### 5.2 What would be a fabricated claim if copied, and the honest equivalent
- "we have prepared more than **1000 positions**" → the demo has 9 products. Honest: print the real count (`wp_count_posts('product')`) or say nothing.
- "**customers' favorite** items" → implies sales data. Honest: "الأكثر مبيعًا" only if backed by `orderby=popularity` (total_sales); otherwise "مختارات".
- "the furniture inspired by valter gropius" / Bauhaus positioning → brand story we cannot claim. Honest: a neutral rebrandable tagline placeholder in theme options.
- Hotspot portfolio ("real interiors") → implies real installations/customer photos. Honest: only with the reseller's own photos; else omit.
- "to gallery", "full exhibition" → map to real pages (shop page 5, category archives). Never link to dead anchors.
- Not present in this reference but to keep out when mixing with other references: countdown timers (no sale schedule exists), financing/installments, review counts, Google login (registration is disabled), "carbon neutral", "free shipping" (no shipping zones; all simple products are virtual).
- Chip "selected" state must reflect the real current filter, not a hard-coded first chip.

### 5.3 RTL mirroring implications
- Header: wordmark moves to the right, cart circle to the left; "menu ⌄" stays centred. Hamburger on mobile moves left.
- Section headers: eyebrow + heading on the right column, paragraph on the left column (mirror of the 45/50 split). The mobile "paragraph hangs right" device becomes "hangs left" — i.e. the paragraph is indented *from the right* and its block starts ~40 % in from the right edge. Test that this still reads as intentional in Arabic; if it looks like a bug, align the paragraph flush instead.
- Arrow glyph: ↗ (up-right) becomes **↖ (up-left)** in RTL, and the circle part of the split button sits on the **left** of the pill. Use a logical-direction SVG with `transform: scaleX(-1)` under `[dir=rtl]`, not two icons.
- Carousel arrows: ← → swap roles; "next" points left. Mobile overhanging tabs mirror.
- Card name/price row: name on the right, price on the left (`justify-content: space-between` with logical properties handles this automatically).
- Chips: row starts at the right and overflows to the left on mobile; ensure the scroll container starts scrolled to the logical start.
- Hero headline: the composite of letters + product image depends on Latin letter shapes; in Arabic, a huge connected word (e.g. the brand name "نَبْضة") with a product photo overlapping needs re-composition — the knock-out/blend trick still works but tashkeel marks and the baseline change the overlap zone. Prototype before committing.
- Numbered eyebrows "01/" → decide once between "01/" and "٠١/" and keep it consistent with price digits.
- Typography: replace the grotesque with an Arabic sans with comparable neutrality and a Latin companion for digits/SKUs (e.g. IBM Plex Sans Arabic, Tajawal, Cairo, Noto Sans Arabic). Lowercase-everything has no Arabic equivalent; the equivalent "quietness" comes from medium (not bold) weights and short headings.
- Body line-height for Arabic should be ≥ 1.6 (reference uses ~1.45 for Latin).

### 5.4 Mobile adaptation
- Reference mobile is a faithful single-column restack: hero → band → one-card carousel → 2-col grids → black container with 2-col grid. Our shop can mirror this: feature carousel of 1 card per view; catalog grid 2 columns at < 640 px; chips as a horizontal scroller.
- Keep the 44 px circle buttons; hotspots must become tap targets ≥ 44 px with the tooltip toggled on tap.
- The overhanging ‹ › tabs on the mobile carousel need `overflow: visible` on the card's parent — watch for clipping inside WooCommerce wrappers.
- Do not reproduce the reference's chips-before-paragraph order change unless intentional; pick one order for both breakpoints.

---

## 6. Measurable acceptance criteria (for comparing our implementation to this reference)

1. Page background warm white (≈ `#fefefc`) with near-black (≈ `#100f0b`) sections; no third UI colour except one brand accent used only in the wordmark/dot.
2. Centred container ≈ 1180–1200 px at ≥ 1280 px viewport; side gutters ≥ 120 px at 1440, 16–20 px on phones.
3. Header is a three-point bar: wordmark (logical start), single menu trigger (centre), cart circle 44 px (logical end) with a visible cart-count badge.
4. Hero: one display headline ≥ 160 px at ≥ 1280 px, ≥ 56 px on phones, on one line; a single product image composed with/over the headline; exactly one split-button CTA.
5. Every section header = numbered eyebrow (12–14 px, muted) + heading (36–44 px desktop, 26–30 px mobile) with ≤ 12 px between them.
6. Two-column section headers at ≥ 1024 px: heading column ~45 %, paragraph column ~45–50 %, top-aligned; single column below 1024 px.
7. Split button component exists in filled and outlined variants: pill height 48–56 px + separate 48–56 px circle with the arrow icon; icon mirrors (↗ ↔ ↖) under `[dir=rtl]`.
8. Chip row component: 40–44 px tall pills, full radius, one selected (filled) state, outlined rest, horizontal scroll on mobile with no visible scrollbar.
9. Section cadence alternates light and dark at least twice; at least one dark section is an inset rounded container (radius ≥ 48 px) and at most one is a flush full-width band.
10. Feature cards: 3-up at ≥ 1024 px, 1-up carousel below 640 px; radius 32–40 px; tinted (not pure white) surface; ↗ circle overlapping the bottom edge by 50 %.
11. Product cards: 4-up at ≥ 1280 px, 2-up on phones; surface ≈ `#e2e1df`; inner image panel with its own radius; cart circle overlapping the image-panel bottom edge; one-line row with name (start) and price (end), both 20–22 px, price weight ≥ name weight.
12. Add-to-cart on a simple product morphs into a "− qty +" stepper on the same card without a page reload; variable product (ID 23) links to its product page instead.
13. Real data only: categories from `product_cat`, prices from `wc_price`, counts computed, no hard-coded marketing numbers.
14. No card shadows; depth only through surface tint and nesting; 1 px hairlines only on outlined buttons/chips.
15. Carousel controls: 44 px circles with ← → (desktop, in the section header) or overhanging ‹ › tabs (mobile); disabled state at ends; swipe on touch.
16. Icons: single stroke family, 18–20 px glyph in a 44 px circle; no filled or multicolour icons.
17. Focus-visible ring (≥ 2 px, contrast ≥ 3:1) on every interactive element on both dark and light surfaces.
18. Arabic body text 16–17 px, line-height ≥ 1.6; headings in medium (500) weight, not bold.
19. No countdown, financing, review counts, social login, "free shipping" or "carbon neutral" claims on the homepage.
20. Lighthouse/visual check: no horizontal page scroll at 360 px width despite overhanging buttons and bleeding carousels.

---

## 7. Qualities worth borrowing

- **Composition**: oversized single-line headline with the product composed into it; two-column section headers (heading vs. one-paragraph intro); the alternation flush-dark-band / inset-dark-container; cards whose action button hangs off the edge; carousels that bleed past the gutter but are clipped by the page.
- **Type**: one neutral sans, few sizes with one giant jump, medium rather than bold headings, numbered eyebrows ("01/ من نحن"), price set at the same size as the name so it reads as information, not a shout.
- **Spacing**: wide section gaps (≈ 160–200 px real), tight eyebrow-to-heading, consistent 8-px-multiple card gaps; copy capped at three lines.
- **Iconography**: one arrow glyph as the universal "go" affordance; icons always inside a 44 px circle; outline cart.
- **Material**: flat surfaces, greige card tint instead of white-on-white, no shadows, 1 px hairlines only on outlined controls, large radii that match the circular buttons.
- **Interaction patterns**: split button; add-to-cart that morphs into a stepper in place; single-select chip filter that re-renders the row; one-card mobile carousel with overhanging controls; shoppable-image hotspots (only with real photos).
- **Restraint**: no badges, no countdowns, no stars, no promo bar — the store looks confident because it is quiet.

## 8. Qualities to avoid mixing

- Do **not** combine this flat, shadowless, two-tone system with the drop-shadowed white cards, blue CTAs or multi-colour badges seen in the explicit cart/checkout/product-card references; pick one material system for the whole store (flat + greige + black circles) and restyle those pages to it, or vice versa.
- Do not add rating stars, "sold out" ribbons, red sale flashes or countdown timers to these cards; if a sale exists, express it as a second price line in the same type, not a coloured badge.
- Do not use the lowercase-everything gimmick for Arabic; it has no equivalent and mixing lowercase Latin SKUs with Arabic headings will look accidental.
- Do not reuse the hero's blend-mode knock-out with a busy electronics photo (phones/earbuds have hard edges and reflections); use it only with one clean cut-out or skip it.
- Do not copy the mobile "paragraph hangs 40 % in" device unless it is applied consistently across all sections; applied once it reads as misalignment.
- Do not mix the overhanging mobile ‹ › tabs with WooCommerce's default Flexslider dots; one carousel idiom.
- Do not reproduce the reference's own inconsistencies: section numbering gaps (01-04 then 06), different chip-vs-paragraph order between breakpoints, and the "02/" label used twice on mobile.
- Do not import the furniture palette (olive, camel, mustard) as UI colours; keep UI black/white and let real product photos supply colour.
