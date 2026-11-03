# Reference map: `D:\local-sites\designs i like (2).jpg` (INSPIRATION — fashion product page)

- Source file: `D:\local-sites\designs i like (2).jpg` (736 x 1104, JPEG, 95,840 bytes)
- Owner classification (filename rule): **INSPIRATION ("I like")** — a fashion (hoodie) single-product page. Not an explicit target; we borrow qualities, not the page.
- Inspection method: image opened with the Read tool, then a Pillow probe (`dil2_probe.py` in the session scratchpad, run with `python -I`) sampling pixel colours at ~40 named points and scanning dark-pixel runs along 13 rows and 7 columns to measure element bounds. All coordinates are on the 736 x 1104 image. The mockup is rendered at roughly 0.55-0.6x of a real 1280-1440 px desktop layout, so multiply px by ~1.8 for a 1:1 port; I give measured values and the implied ratio where it matters.
- Legend: **OBSERVED** = visible/measured in the image; **INFERRED** = my reading of intent or behaviour, not visible in the image.
- Project rule reminder: the brand "VELORA", the "ESSENTIALS" garment branding, the model photography and the product names are **never copied**. Only composition, hierarchy, surface treatment, iconography style and interaction patterns are adapted into the نَبْضة electronics store.

---

## 1. Identification

| Item | Finding |
|---|---|
| Page type | **OBSERVED**: a full single-product page (PDP) for a hoodie: announcement bar, header, gallery + buy box, tabbed details + lifestyle image, "You May Also Like" 4-card recommendations row. The image ends after the recommendations row; **no footer is visible** (cropped or omitted). |
| Device / viewport | **OBSERVED**: desktop composition (horizontal 6-item nav, 4 cards in a row, two-column PDP). Content spans x 25-709 (684 px) on a 736 px canvas, i.e. ~26 px side gutters (3.5 %). **INFERRED**: a Dribbble/Behance-style presentation shot scaled down from a ~1200-1320 px desktop frame. |
| UI state(s) shown | **OBSERVED**: resting state with one selection made: colour "Charcoal Gray" selected (ring swatch), size "M" selected (solid black chip), first thumbnail selected (dark 2 px border), first tab "Details" active (dark underline). Cart badge shows "2". Sale state is shown (current price, struck old price, "33% OFF" badge). Wishlist heart is unfilled (not wishlisted). No hover, focus, loading, error, out-of-stock or added-to-cart states are rendered. |
| Mockup vs real site | **INFERRED**: design mockup. Evidence: fictitious wordmark "VELORA" with no favicon/browser chrome, unrealistically perfect spacing, the "ESSENTIALS" garment branding borrowed from a real streetwear label (the product is not that label's), identical model photography style across all five products, rating text "4.8 (128 reviews)" with no review block on the page, no footer. |
| Brand shown | **OBSERVED**: wordmark "VELORA" (wide, geometric sans, all caps, letter-spaced) at top-left; product graphics read "ESSENTIALS / COLLECTION". **Do not copy** either. |
| Language / direction | **OBSERVED**: English, LTR, prices with `$` prefix and two decimals, "USD $" currency selector, Title Case nav and labels, all-caps nav. |

---

## 2. Section-by-section map (top to bottom)

Measured vertical rhythm (y ranges, image px): announcement bar 0-30; header 30-84 (logo/nav baseline ~56); PDP block 92-572; feature-trust row ~552-572; tabs/details block 615-836; recommendations title ~862-878; cards 890-1092; bottom margin ~12 px. Section gaps are ~40-45 px (PDP -> tabs: 572 -> 615 = 43 px; tabs -> "You May Also Like": 836 -> 862 = 26 px plus a 12 px title-to-cards gap). Scaled x1.8 this is a 72-80 px section rhythm with 24 px intra-section gaps.

### 2.1 Announcement bar (y 0-30, full width)

- **OBSERVED**: 30 px tall, light grey background (sampled `#fafafa`-ish; a faint 1 px bottom rule separates it from the header). Centred message with a small truck outline icon: "Free Shipping on orders over $99" (icon at x ~280, text ~295-435, 11-12 px). Right-aligned "USD $ ⌄" currency selector (x ~668-706) with a chevron.
- **INFERRED**: a dismissible/static promo strip; the currency selector is a dropdown.

### 2.2 Header (y 30-84, 54 px tall, white)

Left-to-right order (**OBSERVED**):
1. Hamburger icon (three 16 px lines, x 26-42) — on desktop, so it opens a mega-menu/side drawer rather than being a mobile fallback.
2. Wordmark "VELORA" (x 76-162, cap height ~16 px, letter-spaced geometric caps, weight ~500-600).
3. Primary nav, all caps, ~10-11 px, tracking ~+5 %: HOME · SHOP ⌄ · NEW ARRIVALS · COLLECTIONS · SALE · BLOG (x 219-571, ~24-30 px between items; "SHOP" has a chevron = dropdown).
4. Right icon cluster at x 630-710: search (magnifier), account (person), cart (bag) with a **black circular badge "2"** (~14 px, white digit) overlapping the top-right of the bag.
- All icons are 1.5 px stroke outlines, ~18-20 px, black.
- No breadcrumbs anywhere on the page (**OBSERVED**).

### 2.3 PDP block (y 92-572): three columns

Measured x bounds: thumbnail rail 25-96 (72 px); main image 110-413 (303 px); buy box 439-709 (270 px). Gaps: 14 px rail -> image, 26 px image -> buy box. Share of the 684 px content width: gallery (rail + main) 388 px = **57 %**, buy box 270 px = **39 %**, gutter 4 %. **INFERRED** target ratio: ~ **58/42 two-column** with the gallery itself split ~ **20/80** (rail/main).

#### 2.3.1 Thumbnail rail (left column, x 25-96)
- **OBSERVED**: four square-ish thumbnails stacked, each ~72 x ~90 px (y 105-195, 209-299, 313-403, 411-504), ~12-14 px vertical gap, radius ~8 px, light grey photo background `#f0f0f0`-`#f9f9f9`.
- **OBSERVED**: thumbnail 1 is selected: **2 px dark border `#29292b`** (sampled at (25,150)) with a white inner gap. Others have no border.
- **OBSERVED**: below the stack a circular "scroll down" control (x 44-78, y 520-556, ~36 px, white fill, 1 px grey border, chevron-down icon) — a "more thumbnails" pager.
- **INFERRED**: vertical thumbnail carousel; clicking swaps the main image; the arrow scrolls the rail.

#### 2.3.2 Main image (x 110-413, y 92-572, 303 x 480 px, ratio ~0.63 = portrait ~5:8)
- **OBSERVED**: radius ~12 px, light grey studio background `#e8e8ea`, the subject (model in charcoal hoodie) fills ~85 % of the height; no drop shadow; no border.
- **OBSERVED**: a circular zoom control bottom-right (centre ~ (380,538), ~32 px, white fill, subtle 1 px border/shadow, magnifier-plus icon).
- **INFERRED**: click opens a lightbox/zoom; no slider arrows are shown on the main image (navigation lives in the rail).

#### 2.3.3 Buy box (right column, x 439-709, 270 px wide; everything left-aligned)
Top-to-bottom with measured y:
1. **Chip "New Arrival"** (y 104-120, x 439-499, ~60 x 17 px): light grey pill `#f0f0f0`, ~10 px dark text, full radius.
2. **H1 "Essential Oversized Hoodie"** (y 132-192, two lines, cap height ~22 px -> ~30-32 px font at this scale, weight ~600, tight line-height ~1.15, black).
3. **Rating row** (y ~204-216): five filled black stars (~11 px each, x 441-505) + "4.8 (128 reviews)" ~11 px regular, dark grey.
4. **Price row** (y 232-254): **"$59.99"** ~22 px, weight 600, black; **"$89.99"** struck-through, ~12 px, grey `#8a8a8a`; **"33% OFF"** solid black pill (x 568-617, ~49 x 18 px, white 9-10 px bold text, radius ~4 px — note: squarer than the "New Arrival" chip).
5. **Short description** (y 266-312, three lines, ~11.5 px, line-height ~1.45, grey `#646464`): "Premium heavyweight cotton hoodie with an oversized fit for ultimate comfort and modern style."
6. **Divider** (y ~325, 1 px, `#ebebeb`, full buy-box width).
7. **Colour selector**: label "Color:" (bold, ~11 px) + value "Charcoal Gray" (regular) on one line (y ~349); then four **24 px circular swatches** (y 369-391, x 441-464 / 478-501 / 514-537 / 551-575, ~13 px gap): charcoal `#454449` (**selected**: 2 px dark ring with 2 px white gap, i.e. ~30 px outer), light grey `#bfbdbe`, cream `#efdece`, black `#0b0b0b`. Unselected swatches have a hairline border only.
8. **Size selector**: row with label "Size:" + value "M" left, and a right-aligned **"Size Guide" text link with a ruler icon**, underlined (x ~640-701, y ~417). Below, five **chips** S · M · L · XL · XXL (y 433-463, ~30 px tall, widths 38-42 px, ~8 px gap, radius ~6 px, 1 px border `#dcdcdc`, 11 px label). **"M" selected = solid black fill, white text.**
9. **CTA row** (y 482-527, **46 px tall**): **"Add to Cart"** primary button x 439-651 (**213 px = 79 % of column**), solid black `#0d0d0d`, white 13 px weight-600 label with a bag outline icon to its left, radius ~8 px. To its right a **square wishlist button** x 663-709 (46 x 46 px), white fill, 1 px border `#dfdfdf`, radius ~8 px, outline heart icon. Gap ~12 px.
10. **Trust row** (y 552-572): three mini features, each = 16 px outline icon + two-line text (bold 8-9 px title / 7-8 px grey caption): "Free Shipping / On orders over $99" · "Easy Returns / 30-day return policy" · "Secure Payment / 100% secure checkout". Evenly distributed across the column (x ~441, ~538, ~628). No borders, no background.

### 2.4 Details block (y 615-836): tabs + lifestyle image, ~50/50

- Left column x 26-355 (**OBSERVED** tab rule spans 26-355 = 329 px); right image x 379-709 (330 px, y 619-836 = 217 px, radius ~12 px, no border) — a close-up macro of the fabric/embroidery. Gap 24 px. Share: **48/48 with a 4 % gutter**.
- **Tabs** (y ~618-636): "Details" (active: weight 600, black, **2 px black underline** x 43-75), "Materials", "Size & Fit", "Shipping & Returns" (inactive: grey `#4f4f4f`, regular). Tab labels ~11 px, ~35 px apart; a **1 px light rule** runs the full column width under all tabs, the active underline sits on top of it.
- **Body paragraph** (y 654-712, four lines, ~11 px, line-height ~1.5, dark grey).
- **Feature list** (y 726-822, five rows, ~21 px pitch): 14 px outline icon + 11 px label: "Oversized fit", "Soft & heavyweight fabric", "Adjustable drawstring hood", "Ribbed cuffs and hem", "Unisex style". Icons are thin line glyphs (shirt, layers, hood, cuff, people) — all the same ~1.5 px stroke.
- **INFERRED**: tabs switch the left column content only; the image stays.

### 2.5 "You May Also Like" (y 862-1092)

- **OBSERVED**: section title ~15 px weight 600 at x 26 (y 862-878); right-aligned "View All →" text link (~10 px, x 657-706, arrow icon).
- **OBSERVED**: **four cards**, x 26-185, 200-360, 375-535, 550-709 (**~160 px wide, 15 px gutter**, 9 % of card width), y 890-1092 (~202 px tall). Card = 1 px border `#e7e7e7`, radius ~10 px, white body. Image area y 890-1046 (~156 px, ratio ~1.0 square-ish), light grey backdrop; the image is flush with the card edge (no inner padding) and clipped by the card radius.
- **OBSERVED** card footer (y 1050-1090, ~12 px padding): product name 10 px weight 500 (y ~1062), price 10 px weight 600 (y ~1076), and an **outline heart** (16 px) bottom-right (x ~165, 340, 515, 690). No "Add to cart" button, no rating, no badge, no category on the cards.
- Card names/prices shown: "Minimal Hoodie $54.99", "Classic Sweatshirt $49.99", "Zip Up Hoodie $64.99", "Essential Hoodie $59.99" (not to be copied; listed only to document the two-line footer pattern).
- **INFERRED**: a static 4-up grid at desktop (no carousel arrows visible).

### 2.6 Footer

- **NOT OBSERVED** — the image ends ~12 px below the cards. Nothing can be said about the footer.

---

## 3. Visual language

### 3.1 Typography (OBSERVED character; exact family INFERRED)
- A single neutral grotesque sans throughout (**INFERRED**: Inter / Helvetica Now class — straight-sided "a", single-storey-free "g", round dots). Three weights in use: regular (~400) for body/captions, medium (~500) for card names/labels, semibold (~600) for H1, price, section titles, active tab and buttons. Nothing heavier than ~600; no italics.
- Scale (image px -> implied real px at ~1.8x): H1 30-32 -> ~52-56 (two-line, line-height 1.1-1.15); price 22 -> ~38; section title 15 -> ~26; body 11-11.5 -> ~18-20 (line-height 1.45-1.5); labels/chips 10-11 -> ~16-18; captions 7-9 -> ~12-14; nav 10-11 all caps -> ~14-16 with +4-6 % tracking.
- Casing: nav ALL CAPS; everything else sentence/Title Case. Numerals are lining, tabular-looking, in the same family as the text (prices are not a display face).
- Hierarchy is carried by weight and size only; colour stays black/grey (no coloured text at all).

### 3.2 Colour palette (sampled)
| Role | Hex (sampled) | Where |
|---|---|---|
| Page background | `#fefefe` / `#ffffff` | whole page |
| Announcement bar | ~`#f7f7f7` with 1 px rule | top strip |
| Ink / primary action | `#0d0d0d`-`#000000` | H1, price, Add to Cart, selected chip, cart badge, "33% OFF", stars |
| Body grey | `#646464` | descriptions |
| Secondary grey | `#4f4f4f` (inactive tabs), `#8a8a8a` (struck price), `#7b7b7b` (captions) | text |
| Hairline / border | `#dcdcdc`-`#e7e7e7` | chips, cards, wishlist button, dividers (`#ebebeb`) |
| Chip fill | `#f0f0f0` | "New Arrival", thumbnail backdrops |
| Image studio backdrop | `#e8e8ea` (main), `#f0f0f0`-`#f9f9f9` (thumbs/cards) | photography |
| Product swatches (data, not UI) | `#454449`, `#bfbdbe`, `#efdece`, `#0b0b0b` | colour options |

**OBSERVED**: there is **no accent hue** anywhere. The page is a strict monochrome: black ink, four greys, white. Even the sale badge and the star rating are black. Warmth comes only from the photography (cream hoodie, skin tones).

### 3.3 Iconography
- **OBSERVED**: all icons are **outline/stroke** (~1.5 px at this scale -> 1.5-2 px at 24 px real size), rounded joins, Lucide/Feather character: hamburger, search, user, shopping bag, truck, rotate/returns, shield-check, ruler, heart, bag (inside CTA), magnifier-plus, chevrons, arrow-right, five thin pictograms in the feature list. Only the stars and the cart badge are filled. Sizes: header 18-20 px; CTA 16 px; trust row 16 px; feature list 14 px; card heart 16 px.

### 3.4 Imagery treatment
- **OBSERVED**: studio photography on a uniform light-grey seamless backdrop; subject centred, generous headroom; the backdrop tone is the same family as the UI greys, so images sit inside rounded containers without a visible edge. No drop shadows under images. Main image and macro image are corner-rounded (~12 px); thumbnails ~8 px; card images clipped by the card's 10 px radius.
- Cards use a near-square image (ratio ~1.0); the main gallery uses a tall ~5:8 portrait.

### 3.5 Surfaces
- Radii: pills (chips, badge-"New Arrival", swatches, round buttons) = full; CTA/wishlist/size chips = 6-8 px; cards = 10 px; images = 8-12 px; "33% OFF" = ~4 px.
- Borders: 1 px hairlines in `#dcdcdc`-`#e7e7e7`; selection = 2 px black (thumbnail, swatch ring) or solid black fill (size chip).
- Shadows: effectively none. Only the two floating circular controls (zoom, rail arrow) carry a very soft 1-2 px shadow/border to lift off the image.
- Dividers: a single 1 px rule inside the buy box; a 1 px rule under the tab row; the announcement-bar bottom rule. No boxed/card wrapper around the buy box.

### 3.6 Density
- Medium-airy. Buy-box line pitch 12-20 px between rows at this scale (~22-36 px real), section gaps 43 px (~72-80 px real). Text measures are short (buy box 270 px ~ 45-55 characters), which keeps the description to three lines.

---

## 4. Interactions

### 4.1 Visible or implied
| Element | Visible state | Implied behaviour (INFERRED) |
|---|---|---|
| Thumbnail rail | one selected (2 px border) | click swaps main image; arrow button scrolls more thumbnails; keyboard arrows should move selection |
| Zoom button | resting | opens lightbox/zoom overlay |
| Colour swatches | one selected (ring); others hairline | click selects; label "Color: Charcoal Gray" updates live; swatch tooltip on hover |
| Size chips | one selected (solid black) | click selects; label "Size: M" updates; chips are single-select |
| Size Guide link | underlined text + icon | opens modal/drawer |
| Add to Cart | solid black, 46 px | hover darkens/lifts; press -> loading -> success toast + cart badge increments |
| Wishlist square | outline heart | toggles to filled heart; aria-pressed |
| Cart badge | "2" | updates after add-to-cart |
| Tabs | "Details" active (underline) | click switches body; underline moves |
| Nav "SHOP ⌄" | chevron | dropdown/mega-menu |
| Currency "USD $ ⌄" | chevron | dropdown |
| Card heart | outline | toggle wishlist from the recommendations |
| "View All →" | text link | goes to category/shop |

### 4.2 Hidden states we must design (not shown in the reference)
- **Hover**: chips (border darkens), swatches (ring preview), cards (image zoom or shadow lift), CTA (slightly lighter black / translate -1 px), nav items (underline).
- **Focus-visible**: a 2 px offset ring on every chip, swatch, thumbnail, tab and button — mandatory for keyboard users; the reference's "selected = black fill" must not be confused with focus.
- **Disabled / unavailable variation**: a size or colour that is out of stock (strike-through chip or dotted ring) — WooCommerce variable products need this.
- **Loading**: variation price/stock refresh, add-to-cart spinner inside the button (keep 46 px height), skeleton for gallery image swap.
- **Error / validation**: "اختر لونًا أولًا" when Add to Cart is clicked with no variation chosen (WooCommerce's default notice "يرجى اختيار خيارات المنتج قبل إضافته إلى السلة" / `Please select some product options before adding this product to your cart.`).
- **Success**: "تمت إضافة المنتج إلى السلة" notice with a "عرض السلة" link; the badge increments; mini-cart or toast.
- **Empty**: no related products -> hide the section entirely; no gallery images -> single placeholder.
- **Out of stock**: CTA replaced by a disabled grey button "غير متوفر" plus optional "أعلمني".
- **Sticky**: on long pages the buy box or a compact bottom bar (price + Add to Cart) should stick — the reference's buy box is short enough not to need it at this height, but ours (with WooCommerce notices, meta, share) will be longer.

---

## 5. Adaptation notes for نَبْضة (Arabic RTL, WooCommerce electronics)

### 5.1 Maps 1:1 to WooCommerce data (safe to implement)
| Reference element | WooCommerce source |
|---|---|
| H1 title | `the_title()` / `woocommerce_template_single_title` |
| "$59.99" + struck "$89.99" | `$product->get_price_html()` already renders `<del>` regular + `<ins>` sale with the store currency; for product 23 the variation prices 18999 / 19499 are the live range. Percent badge computed from `get_regular_price()` / `get_sale_price()` only when a sale price exists |
| Short description | `woocommerce_template_single_excerpt` |
| Colour swatches / size chips | `pa_color`-style attributes on the variable product 23 (variations 24 أزرق 18999 / 25 أسود 19499). Native WooCommerce renders a `<select>`; the chip/swatch UI is a progressive enhancement over `form.variations_form` that keeps the hidden select in sync (the project `components-research.md` lists swatch plugin options). Size chips map to a second attribute only if one exists — electronics would use "السعة" (128GB/256GB) rather than S/M/L |
| "Color: Charcoal Gray" live label | `found_variation` event -> write the selected attribute label |
| Thumbnail rail + zoom | `woocommerce_show_product_images` with gallery, zoom and lightbox theme supports (`wc-product-gallery-zoom`, `-lightbox`, `-slider`); vertical rail = CSS on `.flex-control-thumbs` |
| "New Arrival" chip | real condition: `get_date_created()` within N days, or the product's `featured` flag ("جديد") |
| Add to Cart + wishlist square | `woocommerce_template_single_add_to_cart` + the installed TI WooCommerce Wishlist button (`[ti_wishlists_addtowishlist]` / `tinvwl` button placed after the cart button) — this is real, the wishlist page 44 exists |
| Tabs "Details / Materials / Size & Fit / Shipping & Returns" | `woocommerce_output_product_data_tabs`: الوصف / معلومات إضافية (attributes table) / المراجعات. Materials -> "المواصفات" attributes table; Size & Fit -> dropped or "ما في العلبة" |
| Feature list with icons | product attributes or a short custom-field list; keep to real specs (المعالج, الذاكرة, الشاشة, البطارية) |
| "You May Also Like" 4-up | `woocommerce_output_related_products` (`posts_per_page` 4, `columns` 4) using products 15-23; card footer = name + price + wishlist heart; our card reference (`ref-normal-product-card-reference-webp.md`) is the explicit target for the card itself and wins over this reference's minimal card |
| Cart badge "2" | `WC()->cart->get_cart_contents_count()` with the `woocommerce_add_to_cart_fragments` filter |
| Currency selector "USD $" | **drop** — single-currency store; show the real currency symbol from WooCommerce settings instead |
| Header search / account / cart icons | real: `get_search_form()` (product search), My Account page 8, Cart page 6 |
| Stock | `woocommerce_template_single_meta` / `get_availability()` — show "متوفر" / "غير متوفر" honestly; note all simple products are flagged **virtual**, which hides shipping lines at checkout, so any shipping promise would be doubly false |

### 5.2 Fabricated claims if copied verbatim -> honest equivalent
| Reference claim | Why it is a fabrication here | Honest equivalent |
|---|---|---|
| "Free Shipping on orders over $99" (announcement bar + trust row) | **No shipping zones exist** and products are virtual; no free-shipping method is configured | Announcement bar shows a true store fact: "دفع عند الاستلام" (COD is the one enabled gateway, titled "دفع تجريبي") or "متجر تجريبي — الطلبات لا تُشحن". If a reseller configures a free-shipping method, the bar can read `WC_Shipping_Zones` and print the real threshold |
| "4.8 (128 reviews)" | No reviews exist; the rating would be invented | Show stars only when `get_review_count() > 0`; otherwise show "لا توجد مراجعات بعد" or hide the row |
| "33% OFF" | Only valid when a sale price is set; hard-coding it lies | Compute from real regular/sale price; hide otherwise |
| "Easy Returns / 30-day return policy" | No returns policy page or configured policy | Link to a real policy page the reseller writes, or omit; a demo may show "سياسة الاسترجاع" linking to a placeholder page clearly labelled as such |
| "Secure Payment / 100% secure checkout" | COD only; "100 %" is unverifiable marketing | "الدفع عند الاستلام" with the real gateway title, or "اتصال مشفّر" only if HTTPS is actually on |
| "New Arrival" on an old product | Needs a real date rule | Condition on `date_created` or the featured flag |
| "Size Guide" | Not meaningful for electronics | Replace with "جدول المواصفات" anchor to the attributes tab, or "مقارنة الطرازات" if that exists |
| Cart badge "2" | Must be live | Fragment-driven count; 0 hides the badge |
| Currency selector | No multi-currency | Omit |
| "BLOG", "COLLECTIONS", "SALE" nav | No nav menus exist; a "SALE" link with no on-sale products is an empty promise | Build a real primary menu: الرئيسية / المتجر / categories / قائمة الرغبات / حسابي; add "العروض" only if it lists products that actually have sale prices |
| "Unisex style", fabric claims | Garment copy | Electronics specs from real attributes |

### 5.3 RTL mirroring implications
- Whole PDP mirrors: **buy box on the LEFT, gallery on the RIGHT**, thumbnail rail on the far right (outermost edge), text right-aligned. Use CSS logical properties (`margin-inline-start`, `padding-inline`, `inset-inline-end`) so the same stylesheet works LTR for a reseller who switches language.
- Header mirrors: wordmark and hamburger at the top-right, icon cluster (search/account/cart) at the top-left; the cart badge sits at the top-**left** of the bag icon (`inset-inline-end: -4px` resolves correctly). The "SHOP ⌄" chevron stays after the label (logical order).
- Price row order in Arabic: sale price first (right-most), then struck regular price, then badge, reading right-to-left; WooCommerce `get_price_html()` already orders `<del>` before `<ins>` in DOM order, which is fine visually in RTL because the row is a flex container with `direction: rtl`.
- Numerals: WooCommerce outputs Western Arabic digits (0-9) by default even with the Arabic locale; keep them for prices (the reference's lining tabular numerals translate well) but choose one digit style site-wide and do not mix ٠-٩ with 0-9.
- Icons with direction: "View All →" arrow must flip to "عرض الكل ←"; the returns icon and truck icon are directional in spirit (truck should face the reading direction) — use `transform: scaleX(-1)` under `[dir=rtl]` or pick symmetric glyphs. The chevron-down, heart, bag, search and zoom icons are symmetric and need no flip.
- Tabs: the active underline and the first tab start at the right edge; the "Size Guide"-equivalent link sits at the **left** end of its row.
- Trust row stays a three-up row; its items read right-to-left.
- Arabic typography: the reference's tight H1 line-height (1.1-1.15) is too tight for Arabic ascenders/diacritics (نَبْضة has them); use 1.3-1.4 for headings and 1.7-1.8 for body. All-caps nav tracking has no Arabic equivalent — use weight (500-600) and size instead of tracking to give nav items presence. The letter-spaced wordmark effect does not apply to a connected script; the نَبْضة wordmark should rely on weight/colour, not tracking.
- Font: choose one Arabic grotesque with the same neutral character (IBM Plex Sans Arabic, Cairo, Tajawal or Noto Sans Arabic at 400/500/600 only) so the "three weights, one family" discipline survives; pair with the same family's Latin for the digits.

### 5.4 Mobile adaptation (not shown; INFERRED)
- < 768 px: gallery becomes a horizontal swipe carousel with dots or a horizontal thumbnail strip below (the vertical rail cannot fit); buy box stacks under the gallery at full width; CTA row stays "wide black button + square heart" (46-52 px tall); make the CTA row **sticky to the bottom** on scroll with price.
- Size/colour chips wrap; 44 x 44 px minimum touch targets (the reference's 30 px chips and 24 px swatches must grow).
- Tabs become an accordion or a horizontally scrollable tab bar; the macro image stacks above or is dropped.
- Related products: a 2-up grid or a horizontal scroller with `scroll-snap`.
- Announcement bar: single short line, ellipsis; currency selector removed anyway.
- Header: hamburger + wordmark + cart badge only; search becomes an icon opening an overlay.

---

## 6. Acceptance checklist (measurable comparisons)

Layout
- [ ] At >= 1024 px the PDP is two columns, gallery ~58 % / buy box ~42 % (tolerance +-4 %), 24-32 px gutter; at >= 1280 px the content max-width is 1200-1320 px with 24-32 px page gutters.
- [ ] In RTL the buy box is on the left, the gallery on the right, the thumbnail rail outermost (far right).
- [ ] Thumbnail rail is vertical, ~20 % of the gallery width, square-ish 8 px-radius tiles with 12 px gaps; the selected tile has a 2 px ink border; an overflow control appears when > 4 tiles.
- [ ] Main image container ratio between 4:5 and 5:8, radius 12 px, no border/shadow, zoom control bottom-corner (bottom-left in RTL), 32-40 px circle.
- [ ] Buy box order: chip -> H1 -> rating (only if reviews exist) -> price row -> short description -> 1 px divider -> attribute selectors -> CTA row -> trust/facts row.
- [ ] CTA row: primary button 76-80 % of the column width, 46-52 px tall, with a 46-52 px square wishlist button beside it, 12 px gap, both radius 8 px.
- [ ] Details block is 50/50 (tabs | image) at >= 1024 px with a 24 px gutter; the image is 12 px radius and 16:10 +-10 %.
- [ ] Related products: 4 cards at >= 1024 px with gutter ~9 % of card width; card border 1 px `#e7e7e7`, radius 10 px; image flush to card edges; footer = name (500) + price (600) + heart.
- [ ] Section rhythm: 64-80 px between major sections, 24 px between a section title and its content.
- [ ] No footer requirements derive from this reference.

Type and colour
- [ ] One Arabic font family, three weights (400/500/600), no heavier.
- [ ] H1 48-56 px / line-height 1.3; price 32-40 px semibold; body 16-18 px / 1.7; chips 14-16 px.
- [ ] Monochrome UI: ink `#0d0d0d`, greys `#4f4f4f` / `#646464` / `#8a8a8a`, hairlines `#dcdcdc`-`#e7e7e7`, chip fill `#f0f0f0`, white page. A single brand accent may be introduced by the نَبْضة palette **only for one role** (e.g. the cart badge or the sale badge), never for text.
- [ ] Sale badge and "new" chip are real-data conditional; neither renders without a sale price / date rule.

Components and states
- [ ] Colour swatches are 24-32 px circles (44 px touch area), selected = 2 px ring with 2 px gap; unavailable = dotted ring / strike.
- [ ] Size/capacity chips are 1 px hairline pills/rounded-6 px, selected = solid ink fill with white text; unavailable = strike-through, `aria-disabled`.
- [ ] Attribute label updates live ("اللون: أزرق") on selection; the WooCommerce variation `<select>` stays in the DOM and in sync.
- [ ] Tabs: active = weight 600 + 2 px ink underline over a 1 px hairline rule; inactive = grey 400.
- [ ] Trust row: 3 items, 16 px outline icon + bold 13-14 px title + 12 px grey caption; every line is a true configured fact.
- [ ] Icons: single outline set (Lucide-class), 1.5-2 px stroke, sizes 16/20/24; only stars and badge are filled; directional glyphs flip under `[dir=rtl]`.
- [ ] Visible focus ring on every interactive element, distinct from the selected style.
- [ ] Loading state keeps the CTA's height; error/success WooCommerce notices are styled in the same monochrome language.
- [ ] Mobile (< 768 px): gallery carousel, stacked buy box, sticky bottom CTA, 44 px targets, related products 2-up or scroller.

---

## 7. Qualities worth borrowing

- **Composition**: the 58/42 PDP split with an outer vertical thumbnail rail; the buy box as an unboxed, left/right-aligned text column with one hairline divider rather than a card; the half-and-half "tabs + macro image" details block; a terse 4-up recommendations row.
- **Hierarchy**: weight and size do all the work; only three type sizes dominate (H1, price, body) and only three weights exist.
- **Monochrome discipline**: black primary action, grey everything else, no competing accents. This makes a single brand colour (if the نَبْضة palette adds one) land hard when used for one role.
- **Selection language**: ring for swatches, solid fill for chips, 2 px border for thumbnails, underline for tabs — four distinct but related "selected" idioms, each proportionate to the element.
- **CTA row shape**: wide primary + square secondary, equal heights, equal radii.
- **Trust/facts row** as icon + bold title + grey caption, no boxes — useful for true facts (الدفع عند الاستلام, ضمان الوكيل, الاسترجاع if configured).
- **Chip + title + rating + price + excerpt** vertical rhythm with ~20-24 px steps.
- **Imagery on a uniform light-grey seamless** that matches the UI grey ramp, so product images sit in rounded containers edge-free (electronics product shots on `#e8e8ea`/`#f0f0f0` reproduce this well).
- **Outline icon set with filled stars/badge only.**
- **Floating circular controls** (zoom, rail arrow) as the only shadowed elements.

## 8. Qualities to avoid mixing

- **Garment selectors** (S/M/L sizes, fabric swatches, Size Guide) — electronics attributes are colour and capacity/variant; do not ship empty "size" chips to look like the reference.
- **Fashion photography** (model on seamless) — our products are objects; keep the backdrop idea, not the lifestyle crop. Do not reuse the macro "fabric" image slot for a stock photo; use a real detail/secondary product image or drop the image half (then the tabs become full-width).
- **All-caps letter-spaced nav and wordmark** — no Arabic equivalent; forcing tracking on Arabic breaks letter joining.
- **Tight 1.1 heading leading** — clips Arabic ascenders/diacritics.
- **Marketing trust claims** (free shipping, 30-day returns, 100 % secure) — fabrications in this store configuration.
- **Review count and rating row** without real reviews.
- **Currency selector and hamburger-on-desktop** — extra chrome with no function here; the hamburger would mix a drawer-nav idiom with the horizontal nav we build.
- **Minimal related-product card** (no CTA, no badge) conflicts with the explicit card target in `ref-normal-product-card-reference-webp.md` (category label, stock, price + "OFF" chip, Add-to-cart + heart). Use the explicit target card everywhere, including under the PDP; borrow only this reference's 4-up spacing and the `View All` link.
- **Two different pill radii** for badges ("New Arrival" fully round vs "33% OFF" 4 px) — pick one radius for all badges.
- **Mixing this monochrome scheme with the coloured accents** of the other references (cart/checkout/login references in this folder) — decide one accent hue and one role for it before applying any of them; otherwise the PDP will read black-and-white while the checkout reads coloured.
