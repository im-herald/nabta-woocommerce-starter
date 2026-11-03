# REFERENCE-MAP — نَبْضة storefront visual specification

Draft 1 — 2026-11-03. Drafted from the eleven per-image inspection reports in `D:\local-sites\store-demo-1\project\inspection\ref-*.md` (each report opened its image with the Read tool and measured it with Pillow; every pixel figure below is quoted from those reports, which remain the detailed source). Owner rules come from `MASTER-BRIEF.md` Part 2 §2 and decision D5.

How to read this file:
- **OBSERVED** = measured or visible in the reference image (quoted from the inspection report). **INFERRED** = the inspector's reading of intent. **Drafter's note** = a proposal made while merging the reports; it needs lead confirmation and is listed in §6.
- "Explicit target" = the filename contains `reference`. The page or component it names must match the image's layout, proportions, hierarchy, spacing, typography character, components and visual treatment as closely as practical; sections that WooCommerce does not provide by default must be implemented, not omitted. Real data and commerce behaviour are never faked to reproduce a pixel.
- "Inspiration" = the filename contains `designs i like`. Borrow qualities; do not copy; do not patchwork.
- An explicit page/component reference wins over inspiration inside its own scope. Old captures of our store (`app/public/review-screenshots/`, `app/public/home-*.png`) are **not** design references. Dubai Phone and Raya Shop are **functional** references only (see `inspection/retail-gap-dubaiphone.md`, `inspection/retail-gap-raya.md`); their colours, typography and layouts are not targets.

---

## 1. Inventory

All reference images live directly in `D:\local-sites\`. Dimensions and formats were re-verified with Pillow on 2026-11-03 and match the reports.

| # | Filename | Dimensions (px) | Format | Apparent page / component | Viewport shown | State shown | Authority class | Report |
|---|---|---|---|---|---|---|---|---|
| 1 | `cart-reference.webp` | 1024 × 768 | WebP | Cart page (list + summary) | Desktop; browser-less frame ≈ 920 px wide on a grey canvas (scale ≈ 1 : 1.4 to a 1280 px layout) | Filled cart, 4 visible rows (+1 cropped), rows 1–2 "selected", qty 01 everywhere, promo field empty, no hover/focus | **Explicit target — cart (desktop)** | `ref-cart-reference-webp.md` |
| 2 | `checkout-reference.webp` | 1024 × 768 | WebP | Checkout, step "information + shipping method" | Desktop; app frame ≈ 938 px (scale ≈ 1 : 1.35) | Form filled, "Economy Shipping" selected, 2 items, totals consistent, no error/loading | **Explicit target — checkout step 1** | `ref-checkout-reference-webp.md` |
| 3 | `checkout-reference-v2.webp` | 1024 × 737 | WebP | Checkout, step "payment" with 3-step progress stepper | Desktop; macOS browser mock ≈ 872 px (scale ≈ 1 : 1.45) | Step 1 done / 2 active / 3 upcoming; card method selected; card fields filled; promo code typed; totals **inconsistent** (mock maths) | **Explicit target — checkout step 2 / frame** | `ref-checkout-reference-v2-webp.md` |
| 4 | `normal-product-card-reference.webp` | 752 × 596 | WebP (RGBA) | Product card, regular state (3 cards in a row, no page chrome) | Desktop component sheet; cards ≈ 199 px wide (scale ≈ 1.4 to a 280 px column) | All cards resting; "In Stock"; "20% OFF" chip on all three with no struck price (mock inconsistency) | **Explicit target — product card, regular** | `ref-normal-product-card-reference-webp.md` |
| 5 | `discounted-product-card-reference.webp` | 1024 × 768 | WebP | Product card, on-sale state (single 360 × ≈572 px card) | Component sheet; ≈ 1 : 1 to a phone-width or desktop grid tile | Sale band with countdown `00 : 24 : 02`, heart unselected, gallery counter `1 / 10`, CTA resting; maths inconsistent ($300→$245 is 18 %, not 30 %) | **Explicit target — product card, on sale** | `ref-discounted-product-card-reference-webp.md` |
| 6 | `product-page-reference-v1.jpg` | 736 × 552 | JPEG | Single product page, above the fold only | Desktop; page frame ≈ 628 px (scale ≈ 2.0 to 1280 px); heavy JPEG compression | First colour swatch selected, qty 1, low-stock line, 5 stars "(121)"; nothing below the delivery card | **Explicit target — product page (desktop, above the fold)** | `ref-product-page-reference-v1-jpg.md` |
| 7 | `login-page-reference.jpg` | 735 × 551 | JPEG | Auth page — **registration** ("Join Us") variant | Desktop; card 638 × 433 ipx on a dark mat (scale ≈ 2×) | Step 1 of 3 active; form partly filled; username "valid" check; password masked with eye toggle | **Explicit target — registration page (and auth shell)** | `ref-login-page-reference-jpg.md` |
| 8 | `login-page-reference-v2.jpg` | 735 × 547 | JPEG | Auth page — **login** ("Welcome Back!") variant | Desktop; card 664 × 445 px (scale ≈ 1.7 to a 1140 px card); frame of a motion shot (designer chip + mute icon are artefacts) | Filled email, password unmasked with caret (focused), "Remember me" checked | **Explicit target — login page** | `ref-login-page-reference-v2-jpg.md` |
| 9 | `designs i like.jpg` | 736 × 1444 | JPEG | Editorial furniture **homepage**, desktop + mobile frames | Desktop ≈ 443 px frame (× ≈ 3.25) and phone ≈ 200 px (× ≈ 1.95); both cropped before the footer | Resting; one chip selected per row; one card in "added" stepper state; one hotspot hover | **Inspiration** | `ref-designs-i-like-jpg.md` |
| 10 | `designs i like (2).jpg` | 736 × 1104 | JPEG | Fashion **product page** (full page to the related row) | Desktop ≈ 684 px content (× ≈ 1.8); no footer | Colour + size selected, first thumbnail active, "Details" tab active, cart badge "2", sale price shown | **Inspiration** | `ref-designs-i-like-2-jpg.md` |
| 11 | `designs i like 3.jpg` | 736 × 552 | JPEG | Mobile app: **home, product, cart** (three phone mocks) | Mobile ≈ 185 px screens (× ≈ 2.1 to 393 CSS px) | Home slide 1/5, PDP colour 2 selected + "Description" tab, cart 3 items at qty 1 | **Inspiration** | `ref-designs-i-like-3-jpg.md` |

Not references (OBSERVED on disk, listed so nobody promotes them):

| Location | Contents | Class |
|---|---|---|
| `D:\local-sites\store-demo-1\app\public\review-screenshots\` | 46 captures of our own store dated 2026-11-02 (`final-*`, `catalog-*`, `features-*`, `contact*`, `account-*`, `cart-*`, `checkout-*`, `category-*`, `current-mobile.png`) | Old store screenshots — **not** design references; useful only as "before" evidence |
| `D:\local-sites\store-demo-1\app\public\home-desktop.png`, `home-mobile.png` | Two captures of our old homepage (2026-11-02) | Same — not references |
| https://www.dubaiphone.net/ , https://www.rayashop.com/ar | Live Egyptian electronics retailers | **Functional** references only (journeys, features, gap analysis); never visual targets |

Brand assets seen in the images (KIXY, Checkoutly, lumodesk.com, Oslo chairs, Gardener's Jacket, Shopcart, ninth, Kreative, bauchair, VELORA, the sneaker/earbud/headphone product photography, Google "G", flags) are **never copied**; every report records this and it applies globally.

---

## 2. Page / state → reference mapping

Legend for the "Governs" column: **E** = explicit target for that scope; **I** = inspiration only; **—** = no reference exists, design from the store design system (DESIGN.md) and the inspiration digest in §4, then verify functionally only.

### 2.1 Global shell

| Page / component | State | Governs | Reference(s) | Notes |
|---|---|---|---|---|
| Storefront header (shop, category, search, product, cart, wishlist, account, utility pages) | Default | — (derived) | No `header reference` file exists. Two explicit page references include a header: `cart-reference.webp` §2.1–2.3 (three bands: black announcement bar ≈ 25 px, main row ≈ 46 px with language chip + pill search / centred wordmark / wishlist + cart badge + account chip, breadcrumb row with a centred pill nav) and `product-page-reference-v1.jpg` §2.1 (one line ≈ 32 px mock / 64–72 real: logo, 4 nav items, grey pill search with trailing magnifier, account, cart). | **Drafter's note:** build one global header that satisfies both pages' acceptance items (logo at inline-start, ≤ 5 real nav items, pill search 36–40 px, outline account/wishlist/cart icons with a live count badge). The cart image's extra bands (announcement bar, breadcrumb/nav pill row) are optional and only with true content (no free-shipping promise; see §3.1). Inspiration: `designs i like (2).jpg` §2.2 for the icon cluster + badge; `designs i like.jpg` §2.1 for the quiet three-point bar. |
| Checkout header | Default | **E** | `checkout-reference.webp` §2.1, `checkout-reference-v2.webp` §2.1–2.2 | Minimal: back-to-cart link (chevron/arrow pointing **right** in RTL) at inline-start, brand centred (v1) or brand lockup + page title "إتمام الطلب" (v2); **no** nav/search/cart/account. |
| Auth header | Logged out | **E** | `login-page-reference-v2.jpg` §2.4, `login-page-reference.jpg` §2.0 | No site chrome at all (brand lockup lives inside the card). A minimal logo-only header is an allowed owner decision (`ref-login-page-reference-v2-jpg.md` §6). |
| Footer | All | — | **None** of the eleven images shows a footer (every frame is cropped above it). | Design from the system; content from the functional gap analysis (contact/support entry points, policy links, branch/phone only if real). |
| Primary navigation / mega-menu / mobile drawer | Open, closed | — | Cart ref shows "Collection ⊕ / Style ⊕" dropdown markers; product-page ref shows "Categories ⌄"; `designs i like.jpg` shows a single "menu ⌄" trigger; `designs i like 3.jpg` shows an app bottom bar (flat variant only, see §4.3). | No nav menus exist today → create one (log in PROGRESS.md). Functional patterns from Dubai Phone (click-to-open two-column list) and Raya (hover mega-menu with brand logos) are optional. |
| Announcement bar | Default | E (optional) | `cart-reference.webp` §2.1 | Only with a true statement (e.g. the real COD gateway or a configured free-shipping threshold); otherwise omit. |
| Breadcrumb | Default | **E** | `cart-reference.webp` §2.3 (uppercase mono "HOME / CARTS"), `product-page-reference-v1.jpg` §2.2 (ancestors light grey, current darker; mock shows a slug — we show the real title) | Single line, 12–13 px, direction-neutral separator, reads right-to-left. |
| Notices (error / info / success), validation messages, loading overlays | All | — | No reference renders one. Every explicit report lists them as hidden states to design (cart §4, checkout v1 §4, v2 §4.2, product page §4.2, login v2 §4.2). | Restyle `.woocommerce-error/-message/-info`, `.woocommerce-invalid`, `blockUI` to the card/hairline language; Arabic strings come from the official translation. |
| Support widget (WooChat launcher + panel) | Closed, open, offline, unread | — | None. | Must not cover the checkout CTA or mobile navigation (`MASTER-BRIEF.md` Part 1 §7). Material from §4 (white 40 px discs, pill buttons, dark dock idea from `designs i like 3.jpg`). Customer-facing states listed in MASTER-BRIEF Part 2 §3. |

### 2.2 Catalogue

| Page / component | State | Governs | Reference(s) | Notes |
|---|---|---|---|---|
| Homepage (page 26) | Default | **I** | `designs i like.jpg` (editorial long-scroll home, desktop + mobile), `designs i like 3.jpg` screen A (mobile home: search, promo card, category chips, 2-col cards) | No explicit homepage reference. Product cards inside the homepage **must** use the explicit card references (#4/#5). Promo copy only for real content ("Up to 50%" is fabricated without sale prices). |
| Shop / category / search results (page 5, `product_cat` archives, `?s=`) | Default grid | **E** (cards) / — (page) | Cards: `normal-product-card-reference.webp` (3-up at ≥ 1024 px, gutter ≈ 7.5 % of card width; 2-up ≤ 700 px). Page chrome (filters, sort, pagination, result count): no reference. | Chip filter row and "عرض الكل" idiom from `designs i like.jpg` §2.5–2.6 are inspiration. Functional requirements (facets, sort, "تحميل المزيد" vs pagination) from the gap reports. |
| Shop / search — no results, empty category | Empty | — | None. | Design an empty state with a reset-filters action and a link back to the shop. |
| Product card — regular | Resting | **E** | `normal-product-card-reference.webp` | §3.4. |
| Product card — on sale | Resting | **E** | `discounted-product-card-reference.webp` | §3.5. **Drafter's note:** the two card references differ in shell geometry (compact 12–14 px-radius grid tile vs a 360 px "hero" card with ≈ 38 px radius). Proposed rule: grid tiles keep the regular card's shell and add the sale header band + stacked struck/sale price from #5; the full hero proportions of #5 are used for a 1-per-row sale spotlight (homepage). Needs confirmation (§6 D-cards). |
| Product card — hover / focus / adding / added / wishlisted / out of stock / variable ("اختر الخيارات") / no image / long title | Hidden states | — | None rendered in either card reference. | Lists in `ref-normal-product-card-reference-webp.md` §4 and `ref-discounted-product-card-reference-webp.md` §4. |
| Mini-cart / add-to-cart feedback | Open, empty | — | None (cart badge in product-page/`designs i like (2)` headers only). | Keep the theme's existing feedback concept (`nabta-cart-feedback` per the sale-card report §4) but restyle to the system. |

### 2.3 Product page

| Page / component | State | Governs | Reference(s) | Notes |
|---|---|---|---|---|
| Product page, above the fold (gallery + buy box) | Simple product, variable product with a variation selected | **E** | `product-page-reference-v1.jpg` | §3.6. Variable product 23 (أزرق / أسود) is the only product with swatches; simple products 15–22 collapse the swatch block. |
| Product page, below the fold (tabs / description / specifications, reviews, related products, sticky bar) | Default | **I** | `designs i like (2).jpg` §2.4–2.5 (50/50 tabs + detail image; 4-up related row with "View All"), `designs i like 3.jpg` screen B (pill tabs, sticky bottom dock) | Not in the explicit reference ("must be designed from scratch", product-page report §2.5). Related-product cards use the explicit card references, not the minimal card in `designs i like (2)` (its report §8 says so). |
| Product page — no variation chosen, unavailable combination, out of stock, no gallery, no reviews, no excerpt, sale state | Hidden states | — | None. | `ref-product-page-reference-v1-jpg.md` §4.2. |
| Product page — mobile | Stacked | **I** | `designs i like 3.jpg` screen B (gallery backdrop → rounded info sheet → dark sticky dock with stepper + CTA) | Product-page report §5.4 gives the stacking order. |
| Product gallery / lightbox / share | Open | — | Zoom control idea in `designs i like (2)` §2.3.2 | Core WooCommerce gallery (zoom/lightbox/slider supports) restyled. |

### 2.4 Cart and checkout

| Page / component | State | Governs | Reference(s) | Notes |
|---|---|---|---|---|
| Cart (page 6), desktop | Filled | **E** | `cart-reference.webp` | §3.1. |
| Cart — empty | Empty | — | None ("Hidden states we must design", cart report §4). | Heading + message + "العودة للتسوق" CTA; summary hidden; the §3.1 header language continues. |
| Cart — updating, coupon error/success, stock error, remove + undo, "حذف الكل" confirmation | Hidden states | — | None. | Cart report §4. |
| Cart — mobile | Filled | **I** | `designs i like 3.jpg` screen C (white line-item cards, grey stepper pill, summary card, full-width checkout pill) | Desktop layout is governed by the explicit reference; the mobile stack borrows the app mock's card material only (its report §5.4). |
| Checkout (page 7) — address + shipping method | Filled, empty/placeholder | **E** | `checkout-reference.webp` | §3.2. |
| Checkout — payment, stepper, summary, CTA | Method selected | **E** | `checkout-reference-v2.webp` | §3.3. Conflicts between #2 and #3 are reconciled in §3.3 "Reconciliation". |
| Checkout — validation error (`.woocommerce-invalid`, top notice), recalculating (`blockUI`), no shipping method, virtual-only cart (shipping card hidden), disabled/processing CTA, coupon applied/invalid | Hidden states | — | None. | Checkout v1 §4 table and v2 §4.2. |
| Checkout — empty cart redirect | Empty | — | None. | Styled empty state with "العودة إلى المتجر" (theme already maps the string per checkout v1 §4). |
| Order received (`checkout/order-received/{id}`) | Success | **E** (frame) / — (content) | `checkout-reference-v2.webp` §2.5 (stepper step 3 "Completed" implies the page; the page itself is not pictured) | Stepper with all three steps complete, summary becomes the order table, same card language; heading already "شكراً لك. تم استلام طلبك التجريبي." |
| Checkout — mobile | Stacked | — | None (both checkout references are desktop). | Checkout v1 §5 "Mobile adaptation" and v2 §5.3: single column, collapsible summary with total, sticky bottom CTA, WooChat launcher offset. |

### 2.5 Account and auth

| Page / component | State | Governs | Reference(s) | Notes |
|---|---|---|---|---|
| Login (page 8, logged out) | Empty, filled, error | **E** | `login-page-reference-v2.jpg` | §3.8. |
| Registration | Empty, filled, validation, **registration disabled** | **E** | `login-page-reference.jpg` | §3.7. Registration is disabled on this install: the default rendered state is login-only; the registration variant exists behind the WooCommerce setting (owner decision §6). |
| Lost password, reset password, reset confirmation | Default, error, success | — | None; both login reports require the same card shell (`ref-login-page-reference-v2-jpg.md` §4.2, §6). | Same auth shell, same typography; no unstyled fallback. |
| My Account dashboard, orders list, order view, addresses (edit billing/shipping), account details, payment methods (if exposed), logout | Logged in; empty orders; empty addresses | — | None. Login v2 report §4.2 "Logged-in visit": design the two-column dashboard inside the same card shell. | Card/hairline language from the checkout references for tables and forms (order table ≈ checkout summary; address forms ≈ checkout fields). Customer data only visible to its owner. |
| Wishlist (page 44, `[ti_wishlistsview]`) | Filled, empty, guest vs logged-in | — | None. | Grid of explicit-reference cards or the cart reference's line-item row (thumbnail 80–96 px, dotted hairlines, stepper/remove at inline-end) — pick one and keep the heart treatment identical to the card. |

### 2.6 Utility pages and states

| Page / component | State | Governs | Reference(s) | Notes |
|---|---|---|---|---|
| 404, search no-results, empty wishlist, empty cart, empty category | Empty | — | None. | One empty-state component (icon in a 44 px circle, one line, one CTA) reused everywhere. |
| Contact / support entry, FAQ, about, privacy, refund/returns policy, terms | Default | — | None. | Demo content clearly labelled "تجريبي"; the English privacy/refund drafts must become Arabic (PROGRESS.md). Policy pages are prerequisites for any "returns" line on the product page (§3.6). |
| Pagination, sort dropdown, filter drawer, dialogs, tooltips, buttons, inputs, selects, checkboxes, radios, steppers, chips, tabs, accordions | All interactive states | — | Component idioms are specified inside the explicit references (pill controls in #1/#6/#8, bordered 6–8 px inputs in #2/#3, borderless filled inputs in #7, underline inputs in #8, radio cards in #2, selectable tiles in #3, chips in #9/#10, ring swatches in #6/#10/#11). | One token set and one radius scale must be chosen (§4.5, §6). |

---

## 3. Explicit references — requirements, acceptance, honesty rules

Each block merges the report's section-by-section map, its acceptance checklist and its adaptation tables. Measurements are the report's "real-scale" estimates (mock px × the scale factor in §1) unless marked "mock". RTL rules use logical properties: list column, radio, thumbnail, label = inline-start (right); price, stepper, remove, chevron, eye toggle = inline-end (left).

### 3.1 `cart-reference.webp` → Cart page, desktop

**Layout (OBSERVED, cart report §2.0–2.5)**
- Three stacked header bands separated by 1 px hairlines: announcement bar (black, ≈ 25 px mock), main header (≈ 46 px mock: language chip + pill search at one end, centred wordmark, "LOVED" wishlist link, "CART" with a pink count badge, account chip), breadcrumb + centred pill nav row (≈ 47 px mock).
- Body: two columns, list ≈ 64 % / summary ≈ 36 %, 1 px vertical hairline between them; list inner gutter ≈ 56 px, summary inset ≈ 25 px.
- List header: "CARTS" bold ≈ 17 px mock + raised mono count "04"; red "DELETE ALL" with trash icon at the inline-end.
- Rows: pitch ≈ 113 px mock, separated by 1 px **dotted** hairlines; 86 px flat `#f8f8f8` thumbnail (radius ≈ 4 px); outline chip above the title; title semibold ≈ 11.5 px mock with the unit price (mono) at the inline-end of the same line; attribute line ("Color : … ⌄", "Size : … ⌄") with trash + note icons and a ≈ 60 × 18 px mock circular stepper at the inline-end.
- Summary: "SUMMARY" heading on the same baseline as "CARTS"; one bordered card (1 px, radius ≈ 10 px, no shadow) with rows Total items / Sub total / Est. Delivery / dotted divider / Taxes (red) / Discount (green) / dotted divider / Final payment, then a promo pill input with a nested black "APPLY"; below the card a solid black pill "CHECKOUT" (≈ 277 × 36 px mock) and an outlined "MEMBER CHECKOUT".
- Hierarchy: the black CHECKOUT pill is the only solid element; everything else is quiet grey outline UI; red only on DELETE ALL and the tax number, green on the discount, pink only on the badge.

**Visual language (OBSERVED §3)**: two-family type system (geometric grotesk + **monospace for every numeral and system label**); palette black/white/greys + one neon accent + semantic red/green on numbers only; 1.5 px stroke outline icons; pill radius on every control, ≈ 10 px on the card, 4 px thumbnails; no shadows; dotted dividers.

**Acceptance checklist (merged from §6)**
- [ ] ≥ 1024 px: two-column grid, list 60–66 % / summary 34–40 %, 1 px hairline between; list on the **right** in RTL; summary `position: sticky` under the header.
- [ ] < 768 px: one column, list above summary; no horizontal scroll at 360 px; promo button (if any) ≥ 40 px tall.
- [ ] Header bands present with the same hairline separation (announcement bar optional); "السلة" and "ملخص الطلب" headings share the same top offset.
- [ ] Rows 110–130 px pitch, 1 px dotted hairlines, no cards/shadows; thumbnail 80–96 px, flat light tile, 4 px radius, `object-fit: contain`.
- [ ] Row order inline-start → inline-end: thumbnail, [data-driven chip], title (600), attribute text line; price in tabular numerals at the inline-end of the title line; remove icon + stepper at the inline-end of the attribute line.
- [ ] Stepper: circular − / + 28–32 px, zero-padded 2-digit qty ("01"), − disabled or removes at 1, + disabled at stock max; changes update totals without a visible page jump.
- [ ] "حذف الكل" (red, trash icon) at the inline-end of the list header with a confirmation step; per-item remove uses WooCommerce's nonce'd link/AJAX.
- [ ] Summary card: 1 px hairline, 10–12 px radius, no shadow; rows عدد المنتجات / المجموع الفرعي / [الشحن] / [الضريبة] / [الخصم] / الإجمالي, groups separated by dotted hairlines, labels grey inline-start, values tabular inline-end.
- [ ] Promo input inside the card with a nested "تطبيق" button **only if** coupons are enabled and at least one real coupon exists.
- [ ] Primary CTA "إتمام الطلب": full-width solid pill, 44–48 px tall, 16 px under the card, links to page 7; no second "member checkout" button (at most a quiet login link).
- [ ] Header cart badge count === cart page count at all times (fragments).
- [ ] Palette limited to ink / white / 2–3 greys + one accent (badge) + semantic red/green on numbers; prices via `wc_price()` in EGP with `tabular-nums`; icons one 1.5 px outline family 16–20 px; no drop shadows on the page.
- [ ] Empty-cart state, restyled WooCommerce notices, restyled loading state, visible focus rings.

**Honest-adaptation rules (§5)**

| Mock element | Status | Rule for نَبْضة |
|---|---|---|
| Line items, thumbnails, titles, unit price, qty, remove | 1:1 | `cart/cart.php` columns; product 23 shows "اللون: أزرق/أسود" as static text. |
| "Color : … ⌄ / Size : … ⌄" in-cart dropdowns | Fabricated (not core) | Static attribute text; link the title to the product page to change. |
| Selection checkboxes + "02 Items" partial summary | Fabricated (checkout always takes the whole cart) | Drop the checkboxes; summary reflects the whole cart; keep "حذف الكل" = `empty_cart()` with confirmation. |
| Tag chips "CLEAN / DAILY / STREET" | Marketing | Real primary category name or a real on-sale badge. |
| "Free shipping to EU, ID, UK, US & CAN" | Fabricated (no shipping zones) | Omit, or a true line derived from a configured method, or a clearly labelled demo line. |
| "Est. Delivery $5.00" | Conditional | Only when a real shipping zone/method exists (data change, logged) and physical products are un-flagged virtual; otherwise no row. |
| "Taxes +5.00" | Conditional | Only if `wc_tax_enabled()` with a real rate. |
| "Discount −0.00" + promo input | Conditional | Only after re-enabling coupons (theme filter) and creating a real demo coupon (logged); otherwise both absent — never a dead field. |
| "MEMBER CHECKOUT" | Fabricated (no membership) | Drop. |
| Per-item note/edit icon | No backing feature | Drop, or wire to TI Wishlist "نقل إلى المفضلة". |
| Badge "8" ≠ heading "04" | Mock inconsistency | Single source of truth via fragments. |
| "EN" language chip | Fabricated (single language) | Omit. |
| "DIMS" account chip | OK if real | Display name of the logged-in user; logged-out label "تسجيل الدخول" (registration disabled, so never "إنشاء حساب"). |
| Wordmark, product photos, "$" | Brand assets | نَبْضة wordmark, real media, EGP. |

**RTL decisions recorded in the report (§5)**: list right / summary left; stepper visual order to be decided once site-wide (keep − at inline-start, or force `direction: ltr` inside the control); Western digits by default (WooCommerce `ar` does not localise digits); uppercase mono micro-labels become smaller/lighter Arabic labels with tabular digits; arrow glyphs mirror.

### 3.2 `checkout-reference.webp` → Checkout, address + shipping-method step

**Layout (OBSERVED, checkout v1 report §2)**
- Page surface `#f3f5f7`; white cards radius ≈ 8 px, **no border**, no shadow, inner padding ≈ 13 px mock / 20–24 px real; each card has a title (≈ 13 px mock medium) and a 1 px `#ececec` hairline under it.
- Minimal header (≈ 37 px mock): "Back to Cart" chevron link at inline-start, logo mark + wordmark centred, nothing at the right; no stepper, no trust badge.
- Two **equal** columns (434 / 431 px mock, gap ≈ 19 px). Left stack: card 1 "Shipping Information" (Full Name full width; Email + Phone two-up with a "+1 ⌄" prefix; Address full width; "Save this address" checkbox) and card 2 "Shipping Method" (three bordered radio rows 43 px mock tall, name + description + price, selected = filled black radio only; footnote "Delivery time may vary…"). Right: card 3 "Order Summary" (items in a grey `#f3f5f7` well with 48 px white thumbnails, title, variant line, "+ 1 −" stepper, price; totals Subtotal / Shipping / Tax / **Total** bold at the same size; full-width near-black CTA "Continue to Payment - $310.85").
- Field anatomy: white, 1 px `#ececec`, radius ≈ 6 px, 26 px mock tall (too short for touch — scale to 44–48 px); label above with a red asterisk.

**Visual language (§3)**: one geometric grotesk (Plus Jakarta / Manrope character), weights 400/500 only, Title Case; palette strictly neutral grey + ink, red only for the required marker; 1.5 px outline icons (chevron, circled plus/minus); elevation by fill contrast, not shadows; radii 8 (cards, CTA) / 6 (inputs, options, thumbs) / full (radios).

**Acceptance checklist (merged from §6)**
- [ ] Minimal checkout header: back link at inline-start, brand centred, no nav/search/cart/account; 56–72 px tall, no bottom border.
- [ ] Two equal columns (50/50 ± 3 %), gap 24 px ± 8, container 1180–1280 px, page background `#f3f5f7`-class; form column (two stacked white cards "بيانات الشحن", "طريقة الشحن", gap 24 ± 8) on the **right** in RTL, summary card on the left.
- [ ] Summary card sticky (`top ≤ 24 px`), never taller than the viewport.
- [ ] Cards radius 8–12 px, no border, shadow ≤ 2 px blur; padding 20–24 px; title 17–18 px medium + 1 px hairline 12–16 px below.
- [ ] Field order: name (two-up first/last **or** single full name — decision), email + phone two-up, address full width, city + governorate two-up, country hidden/fixed EG; inputs 44–48 px, 1 px border, radius 6–8 px, 14–16 px text; focus changes the border to ink and keeps a visible outline.
- [ ] Email/phone inputs `dir="ltr"`; phone shows a static "+20" adornment (no fake dropdown).
- [ ] "Save address" checkbox only for logged-in customers, or omitted.
- [ ] Validation: red border + inline message; top WooCommerce notice rendered as a card, in Arabic.
- [ ] Shipping-method card in the form column as bordered radio cards 48–56 px tall, radio at inline-start, name 14–15 px medium + optional 12–13 px description, price at inline-end, whole row clickable; selected = filled ink radio (+ optional 1 px ink border); selection updates الشحن / الإجمالي / CTA amount via `update_checkout`.
- [ ] Real shipping zones/methods exist (logged) and physical products are un-flagged virtual (logged); the card is **hidden** for virtual-only carts; "no methods" shows as an info row.
- [ ] Disclaimer "قد تختلف مدة التوصيل حسب الموقع والتوفر." under the list; no delivery-day promises unless configured and labelled demo.
- [ ] Summary items in a grey well (radius 8–12, padding 16–24) with 48–56 px white thumbnails, title 14 px medium, variant line 12–13 px grey (collapses for simple products), line price at inline-end.
- [ ] Quantity: a working AJAX stepper (minus disabled at 1, stock-capped) **or** read-only "× n" + edit-cart link — never a non-functional stepper; same stepper order as cart/mini-cart.
- [ ] Totals rows المجموع الفرعي / الشحن / [الضريبة] / الإجمالي at 28–32 px pitch, labels grey, values ink, Total bold at the same size; tax row only if taxes are configured.
- [ ] Primary CTA full card width, 48–56 px, radius 8–12, ink or brand fill, label "تأكيد الطلب التجريبي – {total}" kept in sync after every recalculation; disabled/processing visible; double submit blocked.
- [ ] A fourth card "الدفع" (COD "دفع تجريبي" + privacy text) in the same card language.
- [ ] Mobile ≤ 600 px: one column, 16 px gutters, summary accordion with total **or** sticky CTA bar, inputs ≥ 44 px / 16 px text, option rows ≥ 48 px, WooChat launcher never overlaps the CTA.

**Honest-adaptation rules (§5)**

| Mock element | Status | Rule |
|---|---|---|
| Full Name / Email / Phone / Address | 1:1 (billing fields) | Country/city/governorate cannot be dropped: fix country to EG, add city + governorate two-up; verify the EG locale fields with `wpx eval` before deciding. |
| "Economy / Standard / Express $12 / $16 / $24" + "Delivered in N business days" | Fabricated tiers and delivery promises | Configure real demo methods (e.g. "توصيل داخل القاهرة الكبرى – 60 ج.م", "توصيل لباقي المحافظات – 90 ج.م", "استلام من المتجر – مجاني"), log them; description line only from configuration or marked "(مدة التوصيل توضيحية)". |
| "Tax $20.85" | Conditional | Enable taxes with a documented rate (Egypt VAT 14 %) or hide the row. |
| "Save this address for future purchases" | Fabricated for guests (registration disabled) | Logged-in only, or omit. |
| "+1 ⌄" country-code picker | Fabricated | Static "+20". |
| "Continue to Payment" multi-step | Not native (single-page classic checkout) | Single page with a payment card (recommended) or a client-side reveal that never fakes a server step. |
| Stepper order "+ 1 −" | Mock quirk | Conventional "− qty +". |
| Brand, product renders, "John Anderson", "742 Evergreen Terrace" | Brand / fake PII | نَبْضة brand, real products, demo Arabic data in tests ("عميل تجريبي"). |

### 3.3 `checkout-reference-v2.webp` → Checkout, payment step, stepper and summary frame

**Layout (OBSERVED, checkout v2 report §2)**
- Page `#f7f7f7`; the **form column is one large white panel** (radius ≈ 10 px mock, no border); the **summary column has no panel** — title lockup, back link, summary card and footer links sit directly on the grey page with a staggered indent.
- Region split ≈ 50/50; summary card 279 px mock wide; form content ≈ 285 px mock inside ≈ 65 px panel padding.
- Summary card ("Product Review"): white, radius ≈ 10 px, 16 px padding; line items as rounded grey boxes (`#f7f7f7`, 1 px `#e9e9e9`, radius 8, ≈ 55 px mock) with a 46 × 42 px photo, title 600, muted sub-line with a pin icon, bold price with "/day" under it; promo input with a nested "Apply"; three pale-green discount chips; hairline; bordered totals box (Subtotal, Discount, Credit, divider, GST + "Inclusive" chip, **Total** 700 at ≈ 14/15 px mock). No CTA in the summary.
- Form panel: 3-step stepper (done = tint circle + check, active = solid forest-green circle + number, upcoming = grey) over a full-width 1 px divider; heading "Enter Payment Details"; "Select method" with two selectable tiles (selected = 1.5 px dark border, no radio dot); card-number input 35 px mock with expiry + CVC beneath; cardholder; country select + attached address input; "Enter address manually" link; green-checked "save my information" box; full-width forest-green "Pay now" (≈ 32 px mock).
- Rhythm: label→input ≈ 12 px mock, field→next label ≈ 20 px, blocks ≈ 16 px, ≈ 24 px before the CTA.

**Visual language (§3)**: one geometric humanist sans at 400/500/600/700; 5-step scale ≈ 12/14/15/16/20 px CSS; palette near-monochrome with **one deep green `#142715`** as the only brand colour plus its tint `#e3ebe4`; red `#e0474c` for required/errors; radius scale 3 → 4 → 6 → 8 → 10; shadows effectively absent; depth by nesting (grey page → white panel → grey input).

**Acceptance checklist (merged from §6)**
- [ ] ≥ 1024 px: two columns in a ≤ 1200 px container, summary at the inline-end (left) and form at the inline-start (right), region split 50/50 ± 5 %; form column is a white panel (radius 12–16, border ≤ 1 px or none, no heavy shadow); summary column has **no** panel; summary card sticky `top ≤ 24 px`.
- [ ] Rhythm: label→input 8 px, input→next label 20 ± 4, block gap 24 ± 4, 32 ± 8 before the CTA.
- [ ] Header: logo (links home), page title "إتمام الطلب", back link "العودة إلى السلة" with an arrow pointing **right**; nothing else.
- [ ] 3-step stepper on cart, checkout and order-received with labels السلة / الدفع / تأكيد الطلب reading right-to-left; states completed / active / upcoming as above; connectors coloured by completion; sits above a full-width 1 px divider; all three complete on order-received.
- [ ] Summary card title "ملخص الطلب" (600), no fabricated badge; each item = rounded grey box with 44–56 px thumbnail at inline-start, name (600) + variation/qty sub-line (muted), line total (700) at inline-end; no quantity controls on this step.
- [ ] Coupon block absent (coupons disabled) **or** input with an embedded "تطبيق" at the inline-end, chips only for real coupons, applied coupon as a removable chip + discount row.
- [ ] Totals box: 1 px border, radius 8, 28 ± 4 px row pitch, hairline before the tax/total block, **الإجمالي** ≥ 1.15× body at 700; tax row only when taxes are enabled; never an "inclusive tax added on top".
- [ ] Footer under the summary: real legal links only (≤ 12 px muted) or omitted.
- [ ] Heading "بيانات الدفع" + label "اختر طريقة الدفع"; payment methods as a tile grid (2 columns ≥ 480 px) from the real gateways, selected = 1.5–2 px dark border, unselected = 1 px light; tile label = gateway title ("دفع تجريبي"), description below; works with 1–4 gateways; **no card fields unless a card gateway is enabled**.
- [ ] Billing inputs ≥ 40 px, fill `#f7f7f7` when filled / white when empty, 1 px `#ececec`, radius 6–8, labels 12–14 px with a red asterisk, restyled country select with the chevron at inline-end; no "Mobile"-style mislabels.
- [ ] No "save my information / 1-click / link" box; optional order-notes or terms box reusing the bordered-box pattern.
- [ ] Primary CTA full-width in the form column, 44–48 px, radius 8, fill = theme primary token, label = gateway `order_button_text` ("تأكيد الطلب"); hover darkens ≥ 8 %; processing state visible.
- [ ] Tokens as CSS custom properties (`--page`, `--surface`, `--line`, `--primary`, `--primary-tint`, `--text`, `--muted`, `--danger`); rebrand by changing `--primary` + `--primary-tint` only; one outline icon set 16 px / 1.5 px; radius scale {4, 6/8, 12/16}; shadows ≤ `0 1px 2px rgba(0,0,0,.04)`; one Arabic face at 400/500/600/700, body 14–15 px, line-height ≥ 1.5.
- [ ] Focus rings everywhere in RTL; notices, `woocommerce-invalid`, `blockUI` restyled; empty-cart state styled; totals update after `updated_checkout` with ≤ 4 px layout shift.
- [ ] No fabricated content: no countdown, financing, reviews, trust logos for absent gateways, saved-payment wallets or free-shipping promises; demo-only elements labelled in Arabic.

**Honest-adaptation rules (§5.1)**

| Mock element | Status | Rule |
|---|---|---|
| Card number / expiry / CVC / cardholder | Fabricated (only COD exists) | Tiles from `get_available_payment_gateways()`; one tile "دفع تجريبي" pre-selected with its description ("طريقة دفع تجريبية لأغراض العرض — لا يتم تحصيل أي مبلغ"); a real card gateway added by a reseller renders inside `.payment_box`. |
| Promo input + "5 % / 10 % / 15 % Off" chips | Conditional | Hidden while coupons are disabled; chips only from real published coupons. |
| "Discount (50%)", "Credit (1h)", "GST (10%) Inclusive" with wrong maths | Mock maths / no store credit | Rows only from WooCommerce totals; omit credit; inclusive-tax note styled as the chip pattern only when WooCommerce prints it. |
| "Premium" badge | Fabricated | Omit or data-driven only. |
| "Securely save my information… link" | Fabricated (no wallet, registration disabled) | Drop; reuse the box for order notes or the terms checkbox. |
| "Mobile" label over country + address | Mock error | Label fields by purpose (رقم الهاتف، البلد، العنوان). |
| "Enter address manually" | No autocomplete exists | Omit. |
| "/day" pricing, room photos, location sub-lines | Booking domain | Unit price × qty, variation attributes (اللون: أزرق), real product images. |
| "Pay now" | Only for an online gateway | COD label "تأكيد الطلب"; amount in the label optional but must be kept in sync (decision shared with v1). |
| Logo lockup "Checkout", `lumodesk.com`, footer "Privacy | Policy." | Brand / mock | نَبْضة logo + "إتمام الطلب"; real policy links only. |

**Reconciliation of #2 and #3 (Drafter's note — confirm in §6 D-checkout)**
- Both are desktop, both split ≈ 50/50, both are neutral-with-one-primary, both put the summary opposite the form and expect a sticky summary. They differ in: surface treatment (v1 three borderless cards on grey vs v2 one white panel + panel-less summary), where the CTA lives (v1 inside the summary with the amount; v2 in the form panel without the amount), item rows (v1 grey well + stepper; v2 bordered grey boxes, read-only), totals (v1 flat rows; v2 bordered box), and v2 adds the stepper, coupon block and payment tiles.
- Proposed rule: **v1 governs the content and field anatomy of the address + shipping-method sections; v2 governs the page frame** (stepper band, white form panel, panel-less sticky summary, bordered totals box, payment tiles, CTA position in the form column). Because classic checkout is single-page, the form panel stacks: stepper → "بيانات الشحن" (v1 card anatomy inside the panel) → "طريقة الشحن" (v1 radio cards; hidden for virtual-only carts) → "الدفع" (v2 tiles) → CTA. The v2 report's option (a) — a page-level stepper السلة → الدفع → تأكيد الطلب rendered on cart, checkout and order-received — is the recommended honest implementation of "multi-step".
- Shared decisions: amount in the CTA label (yes, synced from `updated_checkout`) and quantity editing at checkout (v1 stepper vs v2 read-only) must be the same on the single page; the drafter recommends read-only quantities at checkout with an "تعديل السلة" link unless the AJAX stepper is implemented and tested.

### 3.4 `normal-product-card-reference.webp` → Product card, regular

**Layout (OBSERVED, normal-card report §2)**: card ≈ 199 × 313 px mock (aspect ≈ 1 : 1.57), radius 12–14 px, surface `#f3f3f3` with a white inner panel from y ≈ 26 px (rounded top corners ≈ 10 px) — so the grey shows only as a 26 px header strip (category label at inline-start, green-dot "In Stock" at inline-end, ≈ 11 px). Image area ≈ 60 % of the height, pure white, cut-out product ≈ 58 % of the card width with a soft contact shadow, no overlays. Info block: price ≈ 20 px mock (largest text) with a mint "20% OFF" pill at the inline-end; product name ≈ 11–12 px regular beneath. Action row ≈ 30 px: dark `#2c2c2c` "Add to cart" button ≈ 72 % width with a bag-plus icon, radius 8, + a 30 px ghost square heart button (1 px hairline). Soft ambient shadow ≈ `0 2px 6px rgba(0,0,0,.06)`; no borders; no divider lines.

**Visual language (§3)**: one geometric grotesk; hierarchy by size and colour, **nothing bold**; one accent hue (green) used for exactly two semantic things (availability, discount); outline icons ≈ 12 px.

**Acceptance checklist (merged from §6)**
- [ ] Shop grid 3 cards per row at ≥ 1024 px with a gutter of 6–8 % of card width; 2 per row ≤ 700 px; equal heights.
- [ ] Card aspect 1 : 1.5–1.6 at desktop with single-line names; radius 12–14 px; no visible border (or ≤ 1 px at ≤ 8 % contrast); one ambient shadow ≤ 8 % black / ≤ 8 px blur.
- [ ] Header strip 24–28 px on a tinted surface 3–5 % darker than the panel; white panel with ≈ 10 px top corners; padding 12 px desktop / 9–10 px mobile; gaps price→name ≈ 6 px, name→actions ≈ 10 px.
- [ ] Image area 55–60 % of card height, fixed `aspect-ratio`, product centred at 55–65 % of card width, `object-fit: contain` (decide white vs the current tinted well).
- [ ] Header strip: real primary category at inline-start; real stock status at inline-end with a 3–4 px dot, string from `is_in_stock()`.
- [ ] Price row: `get_price_html()` output (sale `<ins>` + `<del>` visible when on sale); no hard-coded currency; discount chip only when `is_on_sale()` with the real rounded percentage; no empty slot otherwise.
- [ ] Name regular weight, 15–16 px, ≤ 2 lines clamp; price ≥ 1.4× the name size.
- [ ] Honesty label (`nabta-illustrative`, "صورة توضيحية") still rendered.
- [ ] Primary "أضف إلى السلة": dark fill, ≥ 40 px on touch, ≈ 72 % of the row, radius 8, outline bag icon at the inline-start of the label, Woo `ajax_add_to_cart` classes intact, added / "عرض السلة" state shown; product 23 reads "اختر الخيارات" and links to the product.
- [ ] Wishlist ghost square equal to the button height, 1 px hairline, outline heart; filled/tinted when in the wishlist; hidden gracefully if the plugin is inactive.
- [ ] Keyboard focus ring on the dark button and the heart; card `:focus-within`.
- [ ] One accent hue only (stock + discount); hierarchy by size/colour; outline icons 12–16 px.
- [ ] RTL: category right / stock left; price right / chip left; heart at the far left; logical offsets only (the report flags `padding-left:44px` in the current `cards.css` lines 50–51 as a physical offset to review); verified at 1280 px and 390 px.

**Honest-adaptation rules (§5)**: "20% OFF" only from a real sale price (products 15, 17, 19, 21 are on sale at 15 / 8 / 25 / 20 % per the sale-card report's `wpx` check; the chip must compute, not copy); "In Stock" data-driven; "Living Room" → real category; the mock contains no other claims (low-risk reference).

### 3.5 `discounted-product-card-reference.webp` → Product card, on sale

**Layout (OBSERVED, sale-card report §2)**: 360 × ≈ 572 px card, radius ≈ 36–40 px, borderless, one large green-tinted downward shadow (≈ `0 32px 64px -16px rgba(40,80,30,.30)`). Lime `#c5ffb3` "sleeve": a 56 px header band (filled scalloped percent seal + "**30%** sale off" at inline-start; three black 20 × 22 px timer boxes `00 : 24 : 02` at inline-end) continuing behind a full-bleed photo (radius ≈ 30 px, inset ≈ 4 px) with a white outline heart top-start and a "**1** / 10" gallery counter top-end. White body on a 20 px inset grid: feature chip (31 px pill, pale green, leaf icon, "Carbon Neutral") → title ≈ 26 px medium → 1 px **dashed** divider → price block at inline-start (struck regular ≈ 15 px grey over sale ≈ 30 px bold) with a black 155 × 52 px pill CTA (cart icon + "Add to cart") at the inline-end, top-aligned.

**Visual language (§3)**: one geometric grotesk; mixed weight inside a line as the emphasis device; palette lime + ink + white with one muted grey; outline icons for actions, filled icons for status; no borders; one shadow.

**Acceptance checklist (merged from §6)**
- [ ] Stack order: sale band → image → [chip] → title → dashed divider → price block + CTA row; nothing else between.
- [ ] No border; outer radius ≥ 24 px (32–40 at ≥ 1024 px); one soft downward accent-tinted shadow (blur ≥ 40, y ≥ 16, alpha ≤ .35).
- [ ] Sale band 48–60 px spanning the full width; image panel inside the sleeve with a 3–6 px side reveal and radius ≥ 24 px at desktop.
- [ ] Body inset 20 ± 2 px; rhythm image→chip 16, chip→title 12, title→divider 20–24, divider→price 20, CTA→bottom 16 (± 4).
- [ ] Price block at inline-start, CTA at inline-end, top-aligned; image aspect fixed (1:1 or 1.06:1) with `contain` for electronics.
- [ ] Band percentage = `floor((regular − sale) / regular × 100)` from real prices (product 19 → 25 %, 21 → 20 %); variable products show "تخفيض" / "حتى X%".
- [ ] Countdown only when `date_on_sale_to` is set (currently empty on every product): HH:MM:SS in an LTR-isolated span with an Arabic label/`aria-label`; otherwise no timer and no empty boxes.
- [ ] Gallery counter only with ≥ 2 images (product 19 → "1 / 2"); chip empty by default and only from real data when present.
- [ ] `get_price_html()` markup; sale price the largest text (≥ 1.1× title, ≥ 700); regular ≤ 0.55× sale, grey ≥ 4.5:1, struck.
- [ ] No stars while review count is 0; stock line never beyond `is_in_stock()`.
- [ ] RTL: seal + label right, timer left; heart top-right, counter top-left; CTA icon precedes its text on the right; title 500–600, single line at ≥ 1024 px or 2-line clamp with a fixed line box; tabular Western numerals.
- [ ] CTA pill ≥ 44 px mobile / 48–52 px desktop with hover, focus-visible (on white and on the accent), loading and added states; heart via TI Wishlist with a backplate/scrim (≥ 3:1) and ≥ 40 px target; card link does not wrap the CTA or heart.
- [ ] Out-of-stock: band hidden, CTA disabled "غير متوفر"; variable: "اختر الخيارات", price "من …".
- [ ] ≤ 480 px: 1-per-row at reference proportions or 2-per-row with the band reduced to label-only, CTA full-width or icon-only ≥ 44 px, radii 16–24 px, no overflow at 360 px; reduced-motion respected.

**Honest-adaptation rules (§5.2)**: countdown → only from a real `date_on_sale_to` (optionally schedule one real demo sale end and log it); "Carbon Neutral" → never; honest chip sources are the "صورة توضيحية" demo label, the category, or a real attribute (أزرق / أسود); "30 %" → computed; "1 / 10" → computed; no free shipping / installments / warranties on cards; electronics photos on light backgrounds need a backplate under white overlays and `contain` (no cropping of devices).

**Relation to #4 (Drafter's note)**: the sale-card report §5.4 option (c) — a single-column "hero" card for sale items on the homepage and a compact variant in grids — is the proposed way to honour both card references without patchwork; the compact variant keeps #4's shell and adopts #5's band, stacked price and computed percentage. Decision in §6.

### 3.6 `product-page-reference-v1.jpg` → Product page, desktop, above the fold

**Layout (OBSERVED, product-page report §2)**: content inset ≈ 83 % of the frame; one-line header (logo + 4 nav items + grey pill search with trailing magnifier + account + cart, hairline below spanning the content width only); breadcrumb ≈ 12 px real; two columns ≈ 56 / 44 with a ≈ 70 px real gutter — gallery (≈ 1:1 stage, flat tint `#f5f7f6`, radius ≈ 12 px, no border/shadow, cut-out product ≈ 80 % width; four ≈ 120 px thumbnails in a 4-up row aligned to the stage width) and an **unboxed** buy box whose sections are separated by hairlines: title ≈ 40–44 px bold → 2-line excerpt → 5 green stars "(121)" → hairline → price ≈ 26 px bold + "or 99.99/month" + financing line → hairline → "Choose a Color" + 5 two-tone ≈ 34 px swatches at ≈ 52 px pitch (selected = ring in its own colour with a 2 px white gap) → hairline → grey pill stepper ≈ 148 × 54 real beside an orange low-stock line → CTA row ≈ 50 px: filled deep-green "Buy Now" + outlined "Add to Cart" (≈ 48/48) → bordered info card (two rows: orange truck "Free Delivery…", orange box "Return Delivery…"). Frame ends there.

**Visual language (§3)**: one geometric/humanist sans, hierarchy by **weight** (bold/extra-bold title, price, section labels; medium nav; regular body); two-colour brand system (deep green `#003b26` for actions, warm orange `#e3923c` for attention/icons) on white with cool-grey tints; outline icons; **no shadows**; pills for every control; dividers confined to their column.

**Acceptance checklist (merged from §6)**
- [ ] ≥ 1024 px: gallery column 55–58 % / buy box 40–44 % / gutter 48–72 px; gallery on the **right** in RTL; container 1200–1280 px with ≈ 32 px gutters; header rule spans only the container.
- [ ] < 1024 px: single column in the order breadcrumb → gallery → title → price → rating → swatches → stock → qty + CTAs → info card → tabs; no horizontal scroll at 360 px; consider a sticky bottom bar with price + "أضف إلى السلة".
- [ ] Buy box plain (no card background); hairlines `#e9e9e9`–`#f0f0f0` with 24–32 px padding each side.
- [ ] Header 64–72 px: logo ≥ 24 px, ≤ 5 real nav items, pill search 36–40 px with the icon at the end, outline account/cart with a live count badge.
- [ ] Breadcrumb single line 12–13 px, current item = product title.
- [ ] Gallery stage ≈ 1:1, flat tint, radius ≈ 12 px, ≈ 10 % padding; thumbnails 96–120 px square tiles, same tint, radius 8–12, gap 16–24, aligned to the stage; active thumbnail 2 px brand outline; variation selection swaps the main image without reload.
- [ ] Title 36–44 px ≥ 700; excerpt 13–14 px grey only if it exists; rating row **only** when `get_review_count() > 0`; price 24–28 px bold from `get_price_html()` with `<del>`/`<ins>`; **no financing text**.
- [ ] Colour selector: label "اختر اللون" ≈ 16 px bold; 34–40 px circular swatches at ≈ 52 px pitch; selected = ring with a 2 px gap; unavailable = 40 % opacity + strike; swatches proxy to the WooCommerce variation `<select>`.
- [ ] Stepper pill ≈ 148 × 50 px, grey fill, −/+ ≥ 40 px hit areas bound to `input.qty` min/max, − dimmed at min.
- [ ] Stock line beside the stepper only at/below the real low-stock threshold (number in orange); otherwise standard WooCommerce stock text.
- [ ] CTA row: two pills ≈ 50 px filling the column (≈ 48/48 + 16 px): primary "اشترِ الآن" filled (add to cart + redirect to page 7), secondary "أضف إلى السلة" outlined; primary at the inline-start.
- [ ] Info card: 1 px `#ececec`, radius ≈ 8, rows with hairlines, orange outline icon ≈ 20 px at inline-start, bold ≈ 14 px title + ≈ 12 px grey subline; **every row backed by real configuration** or an explicit demo label.
- [ ] Palette limited to brand green, accent orange, rating green, white, grey tints, text greys; no drop shadows on the PDP; outline icons 16–20 px; Arabic webfont with regular/medium/bold weights so title and price are visibly heavier.
- [ ] Focus visible on swatches, stepper, CTAs, search, thumbnails; added-to-cart notice/mini-cart with "عرض السلة"; "Please select options" validation in Arabic near the swatches; out-of-stock hides the stepper and replaces the CTAs.
- [ ] No "(121)", no financing, no "Only N left" without real stock, no "Free Delivery" without a configured method, no "30-day returns" without a policy page; demo statements carry "تجريبي".

**Honest-adaptation rules (§5.2)**

| Mock element | Status | Rule |
|---|---|---|
| "or 99.99/month" + "6 months special financing" | Fabricated (CLAUDE.md forbids invented installments) | Omit; if the slot must exist, a true line such as the real COD gateway. |
| 5 stars "(121)" | Fabricated | Only real counts; seeded demo reviews must be labelled تجريبي. |
| "Only 12 Items Left! Don't miss it" | Urgency copy | Real low-stock output only. |
| "Free Delivery — Enter your Postal code…" | Fabricated (no zones, products virtual, no checker) | Real method name/cost after zones exist, or "يُحدَّد الشحن عند إتمام الطلب" / "استلام من المتجر (تجريبي)". |
| "Return Delivery — Free 30days…" | Fabricated | Only with a real (demo-labelled) policy page. |
| Thumbnails as four other colourways | Implies 5 variants | Product 23 has two (أزرق / أسود): two swatches, real gallery images. |
| "Buy Now" | Not core but honest | Second submit that adds then redirects to checkout. |
| Nav "Deals / What's New" | Need real backing | On-sale query / newest products, or omit. |
| Brand, imagery, copy | Third-party | نَبْضة assets and Arabic copy. |

### 3.7 `login-page-reference.jpg` → Registration page (and the auth card shell)

**Layout (OBSERVED, registration report §2)**: centred white card 638 × 433 ipx (radius ≈ 24–32 px real) with a **3 ipx white rim** around an inset blue gradient hero panel; split 57/43 hero/form. Hero: logo top-start (≈ 54 px real inset), > 40 % empty gradient space, bottom-anchored block — translucent white chip pill, ≈ 40–44 px headline, 80 %-opacity subtitle, three equal step cards (≈ 160 px tall, radius ≈ 16 px, ≈ 18 px gap; active = opaque white with a filled blue number badge and dark label; pending = translucent white 0.25 with outlined badges). Form (≈ 72 % of its column, centred): title "Join Us" ≈ 24–26 px semibold; phone field with flag + prefix; Full Name + Username two-up (username with a green check); password with eye toggle and a two-line rule hint; full-width blue "Continue" ≈ 52–56 px; "Already have an account? Log in"; "Or" divider; outlined "Sign up with Google"; legal line. Inputs are borderless `#f8f8f8` fills, radius 10–12 px, ≈ 46–48 px tall; rhythm label→input 8 px, groups ≈ 24 px.

**Visual language (§3)**: one geometric grotesk at 400/500/600; primary blue `#1a4ad2`, link blue, success green, greys; multi-stop blue gradient (indigo → sky glow → lavender); thin stroke icons; no shadows; airy density.

**Acceptance checklist (merged from §6)**
- [ ] Auth page = centred card on a neutral background, max-width ≈ 1120–1280 px, radius 24–32 px, hero panel **inset** 6–8 px with its own radius; no site chrome (or a minimal logo-only header); no breadcrumbs.
- [ ] ≥ 1024 px: ≈ 57/43 hero/form, hero at inline-start (right), form at inline-end (left); form stack ≈ 72 % of its column (380–420 px) centred.
- [ ] < 1024 px: single column with the hero as a top band; < 640 px: hero hidden or collapsed to logo + stepper.
- [ ] Hero: multi-stop gradient with a radial glow, no stock photo; logo top-inline-start ≈ 54 px inset; bottom-anchored headline block with ≥ 35 % empty space above; translucent chip (rgba 255,255,255,.18) above a ≈ 40 px headline and a 16 px 80 % subtitle; three step cards as described; **step copy describes real My Account steps only** (إنشاء الحساب / إضافة عنوان الشحن / تتبع الطلبات).
- [ ] Form: title centred 24–26 px semibold; labels 13–14 px semibold; inputs 46–48 px, radius 10–12, borderless `#f8f8f8`, placeholder `#c7c7c7`; two-up row with ≈ 12 px gap at ≥ 480 px; primary button full width 52–56 px, theme primary fill, radius 10–12, with hover/active/loading/disabled; "لديك حساب؟ / تسجيل الدخول" switch line centred and functional.
- [ ] Email is the required identity field; no username availability check unless implemented; phone optional with an LTR input; password show/hide at the inline-end using WooCommerce's strength meter (or a hint driven by it).
- [ ] No "Sign up with Google" and no "Or" divider unless a social-login integration is installed and working.
- [ ] Privacy text = WooCommerce registration privacy text with the store name from settings, linking to a real page.
- [ ] Notices render inside the form column styled to the card; focus ring 2 px ≥ 3:1 on every control; tab order matches the RTL visual order.
- [ ] **Registration-disabled case handled**: login form only + a message, never an orphaned register form.
- [ ] One sans family at 400/500/600; two accents only (primary, success) + greys; links without underline except hover/focus; stroke icons 16–18 px; contrast ≥ 4.5:1 for text, white-on-gradient headline ≥ 4.5:1 at its darkest, pending step labels ≥ 3:1.

**Honest-adaptation rules (§5)**: username + green availability check → email as identity, no fake check; phone-first with Armenian +374 → email first, phone optional; Google button → omit (feature-flagged slot for resellers at most); 3-step KYC narrative ("Verify identity through passport/ID") → real My Account steps; "Join Us to Build" chip/emoji → neutral rebrandable Arabic tagline, no emoji; "Ninth" in legal text → `bloginfo('name')`; registration currently disabled → owner decision (enable for the demo, logged, or ship login-only).

### 3.8 `login-page-reference-v2.jpg` → Login page

**Layout (OBSERVED, login report §2)**: flat grey canvas; one white card ≈ 664 × 445 px (radius ≈ 40 px mock / 48–64 real, no border, soft wide shadow ≈ `0 20px 60px rgba(0,0,0,.06)`); two columns with **no divider**: inset illustration panel (radius ≈ 20 px mock, ≈ 51 % of the card, 3D art bleeding to the panel edges, no text) and a narrow form column (≈ 34 % of the card width, centred in its half). Form, all centred: brand lockup → "Welcome Back!" ≈ 34 px bold → Title Case grey subtitle → **underline-only** email field (small grey label above the value, 1 px `#e1e1e1` rule) → underline password with an eye icon at the end → row "Remember me" checkbox (start) / "Forgot password?" (end, very light grey) → full-width near-black pill "Log in" (≈ 32 px mock / 50–56 real) → light-grey pill "Log in with Google" → "Don't have an account? **Sign Up**".

**Visual language (§3)**: one geometric humanist sans (bold headline, medium buttons/values, regular labels); **monochrome UI with all colour delegated to the illustration**; one stroke icon (eye) + a checkbox tick; no dividers anywhere else; very low density (field pitch ≈ 85 px real).

**Acceptance checklist (merged from §6)**
- [ ] `is_account_page() && !is_user_logged_in()` renders a single centred card with no store header/nav/footer (or a minimal header by owner decision) on a flat neutral canvas.
- [ ] Card max-width 1100–1200 px, aspect ≈ 1.5:1 at desktop, white, radius ≥ 32 px, no border, one soft shadow (blur ≥ 40, alpha ≤ .08), centred both axes.
- [ ] ≥ 1024 px: illustration panel ≈ 51 % / form area ≈ 49 %; form content ≈ 34 % of the card (330–360 px) centred with ≥ 80 px side gutters; panel inset ≈ 40 px sides / 60 top / 32 bottom, radius ≈ 28–32 px, image bleeds, no text overlay.
- [ ] RTL: illustration on the right, form on the left (or a documented exception), via logical properties.
- [ ] < 768 px: single column; illustration hidden or ≤ 140 px banner; card radius ≈ 24 px; 16 px gutters; no horizontal scroll.
- [ ] Form order: brand lockup → headline "أهلاً بعودتك!" (bold ≈ 34 px) → subtitle ≈ 13 px grey ≥ 4.5:1 → username/email → password → remember-me + forgot-password row → primary button → [optional real secondary action] → [optional footer line]; all centred except field internals.
- [ ] Inputs underline-only: no box, no fill, 1 px rule, label ≈ 12–13 px grey above, value ≈ 15–16 px ink; focus thickens the rule to 2 px ink plus a visible ring; field pitch ≈ 80–90 px; ≥ 44 px tap height.
- [ ] Password uses WooCommerce's native `.show-password-input` toggle restyled as a ≈ 20 px stroke eye at the **left** end, slashed when revealed.
- [ ] Remember-me row: 16 px checkbox with a 2 px radius and ink tick; "تذكرني" at inline-start, "نسيت كلمة المرور؟" at inline-end, both ≥ 4.5:1 (not the reference's `#c8c8c8`).
- [ ] Primary button full column width, pill, 50–56 px, solid ink or theme primary (palette decision), label "دخول" / "تسجيل الدخول" ≈ 15 px medium; hover and disabled/loading states.
- [ ] No "Log in with Google" and no Google logo; a secondary pill, if any, is a real action (e.g. "متابعة كزائر") in `#f3f3f3`, same size as the primary.
- [ ] No "Sign Up" link while registration is disabled; an optional footer line states the demo limitation in Arabic.
- [ ] No pre-filled credentials; WooCommerce `autocomplete`, nonce and `redirect` fields intact (CSS-only override preferred).
- [ ] Notices render inside the form column above the first field as rounded blocks; a failed login shows the Arabic error.
- [ ] Lost-password, reset-password and confirmation templates, and the logged-in dashboard, reuse the same card shell and typography.
- [ ] Icon count minimal (eye, tick), stroke ≈ 1.5 px, no emoji; verified with `node shot.mjs http://store-demo.local/my-account/ …` desktop and `--mobile`.

**Honest-adaptation rules (§5.2)**: Google login → omit (no plugin, trademark); "Sign Up" → hidden or "إنشاء الحساب غير متاح في هذا العرض التجريبي" while registration is disabled; pre-filled `hello.alex@gmail.com` / `41` → empty fields, any demo-credentials hint lives outside the form and never auto-fills a password; 3D character → store-owned imagery (theme PNGs `headphones.png`, `laptop.png`, `phone.png`, `accessory.png`, `promo-demo.webp` are cited by the report as candidates) or an abstract composition in the store palette; designer chip + mute icon → artefacts, ignore.

**Relation to #7 (Drafter's note — confirm in §6 D-auth)**: #7 and #8 are two states of one page (page 8) but come from two different design systems (boxed `#f8f8f8` inputs on a gradient-hero card vs underline inputs on an illustration card). Proposed rule: one auth shell = centred white card with an inset panel at inline-start and a centred form column at inline-end (both references agree on this skeleton); **one** input idiom for login, registration and lost-password; the hero panel carries the three real-step cards from #7 only on the registration variant and a quiet illustration otherwise. The input idiom and the panel content are the decisions.

---

## 4. Inspiration digest

The three "I like" images are three unrelated systems (editorial flat two-tone; monochrome fashion PDP; friendly orange mobile app). The explicit references are also drawn from at least six different systems (cart: mono + black/white + neon pink; checkout v1: neutral grey; checkout v2: forest green; cards: mint green / lime; product page: deep green + orange; registration: blue gradient; login: monochrome + 3D art). Several reports say this outright (`ref-login-page-reference-v2-jpg.md` §0: "the three references do not form one coherent system and we must pick one token set for the whole store"; `ref-designs-i-like-jpg.md` §8; `ref-designs-i-like-2-jpg.md` §8). The inspiration digest therefore ends with coherence rules that apply to the explicit targets as well.

### 4.1 `designs i like.jpg` — editorial homepage (qualities to borrow, report §7)
- **Composition**: one oversized single-line display headline with the product composed into it (only with one clean cut-out; prototype with Arabic tashkeel before committing); two-column section headers (heading ≈ 45 % | one-paragraph intro ≈ 50 %, top-aligned); alternation of a flush dark band and an inset dark rounded container (radius ≥ 48 px); cards whose action button hangs 50 % off the bottom edge; carousels that bleed past the gutter but are clipped by the page.
- **Type**: one neutral sans, few sizes with one giant jump; headings **medium (500), not bold**; numbered eyebrows ("01/ من نحن"); price set at the same size as the name so it reads as information.
- **Spacing**: wide section gaps (≈ 160–200 px real), tight eyebrow→heading (≤ 12 px), 8-px-multiple card gaps, copy capped at three lines.
- **Iconography / material**: one arrow glyph (↗ → ↖ under `[dir=rtl]`) as the universal "go" affordance, always inside a 44 px circle; flat surfaces, greige card tint instead of white-on-white, no shadows, 1 px hairlines only on outlined controls, large radii matching the circular buttons.
- **Interaction patterns**: split button (pill + circle) in filled and outlined variants; add-to-cart that morphs into a "− qty +" stepper in place (simple products only; product 23 links to its page); single-select chip filter that re-renders the row; one-card mobile carousel with overhanging ‹ › tabs; shoppable-image hotspots only with real photos.
- **Restraint**: no badges, countdowns, stars or promo bar.
- Honest limits: "1000 positions", "customers' favorite", the Bauhaus story and the hotspot portfolio are fabrications for our 9-product demo (report §5.2).

### 4.2 `designs i like (2).jpg` — fashion product page (qualities to borrow, report §7)
- The 58/42 PDP split with an outer vertical thumbnail rail (≈ 20 % of the gallery), the buy box as an unboxed text column with one hairline divider, the half-and-half "tabs + detail image" block, a terse 4-up recommendations row with "عرض الكل ←".
- Hierarchy by weight and size only; three sizes dominate (H1, price, body), three weights (400/500/600).
- **Monochrome discipline** so a single brand colour lands hard when used for one role.
- A selection language proportionate to each element: ring for swatches, solid fill for chips, 2 px border for thumbnails, underline for tabs.
- CTA row shape: wide primary + square secondary, equal heights and radii.
- Trust/facts row (icon + bold title + grey caption, no boxes) **only for true facts** (الدفع عند الاستلام, a configured return policy).
- Product imagery on a uniform light-grey seamless matching the UI grey ramp; floating circular controls (zoom, rail arrow) as the only shadowed elements.
- Honest limits: free shipping, 30-day returns, "100 % secure", "4.8 (128 reviews)", "33% OFF" without a sale price, the currency selector and the SALE/BLOG nav are fabrications here (report §5.2).

### 4.3 `designs i like 3.jpg` — mobile app home / product / cart (qualities to borrow, report §7)
- Off-white page + borderless white cards + one saturated accent; grouping by surface tone, not lines.
- The product page's "image backdrop → rounded sheet overlapping it" composition and the dark bottom dock (outlined stepper + primary pill) as a sticky mobile add-to-cart bar.
- Three weights only (bold headings/prices, semibold names, regular meta); prices always bold and ≥ the product name.
- 16 px gutter / 16 px grid gap / 12 px card padding rhythm; 20 px gaps between swatches and chips.
- 24 px thin-stroke icons in 40 px white discs when floating over imagery.
- Elongated active pagination pill; ring-offset swatch selection; coupon input inside the summary card with an inline text "تطبيق" (only when coupons exist); per-line trash at the top corner and stepper at the bottom corner.
- One promo, one chip row, one card row above the fold on mobile.
- Honest limits: "Super Sale / Up to 50%", "4.8 (320 Review)", "Seller: …", the notification bell and the discount field without coupons (report §5.2).

### 4.4 Qualities to avoid mixing (merged from the three §8 sections)
- Do not combine flat/shadowless two-tone surfaces with drop-shadowed white cards, blue CTAs and multi-colour badges in the same store; choose **one material system** and restyle every page to it.
- No lowercase-everything, letter-spaced all-caps nav or tracked wordmarks for Arabic (connected script); express quietness with medium weights and short headings; Arabic needs heading line-height ≈ 1.3–1.4 and body ≥ 1.6–1.8.
- Do not reuse the hero blend-mode knock-out with a busy electronics photo.
- No garment selectors (S/M/L, Size Guide), no fashion lifestyle crops; electronics attributes are colour and capacity.
- No native-app cradled FAB tab bar; at most a flat bottom bar < 768 px, hidden at ≥ 1024 px.
- Do not use the accent for destructive actions; delete is a neutral/dark stroke with red only on hover/confirm.
- Do not import under-sized controls (26 px "Shop Now", 24 px stepper, 12 px tab labels, 30 px heart); keep ≥ 40–44 px targets.
- Pick one wishlist affordance (ghost square beside the CTA on cards per #4; the same heart on the product page and wishlist page) and one badge radius.
- Do not reproduce the mocks' own inconsistencies (section numbering gaps, chip/paragraph order changes between breakpoints, mismatched counts, wrong maths).
- Keep UI colour black/white/greys plus one accent in one role; let real product photos supply the colour.

### 4.5 Coherence rules for the whole store (Drafter's note, derived from the reports)
1. **Structure from the explicit references, tokens from one system.** Each explicit target fixes layout, proportions, hierarchy, spacing, component anatomy, radius character and density for its page. Colour and typeface are not copied per page: one token set (`--page`, `--surface`, `--line`, `--text`, `--muted`, `--primary`, `--primary-tint`, `--danger`, `--success`) is applied everywhere; a reference's own hue (lime, forest green, blue, pink, orange) maps to the corresponding token. This is the only way to satisfy "match the visual treatment" and "no patchwork" at the same time; it needs the lead's sign-off (§6 D-palette).
2. **Typography character**: every image uses a geometric/humanist grotesk (Inter / Plus Jakarta Sans / Manrope class); the cart adds a monospace for numerals. The Arabic family must carry that character with ≥ 3 real weights and tabular Western digits for prices, timers and counts (candidates named across the reports: IBM Plex Sans Arabic, Tajawal (bundled), Cairo, Noto Sans Arabic, Rubik Arabic; final choice from `inspection/typography-research.md` and the rendering lab).
3. **One radius scale** that covers the references' three families — full pills for controls, 6–8 px inputs/buttons, 10–16 px cards, ≥ 24–40 px for the auth card and sale hero card — recorded as tokens, not per-page numbers.
4. **One icon family** (Lucide/Feather class, 1.5 px stroke, 16/20/24 px), directional glyphs mirrored under `[dir=rtl]`; no emoji, no mixed filled/outline sets except the filled star/badge exceptions the references show.
5. **One stepper, one swatch, one chip, one notice, one empty state, one wishlist heart** reused across cart, checkout, product page, cards and wishlist.
6. **Shadows**: the cart, checkout and product-page references have none; the card references have one ambient/tinted shadow; the auth cards have one wide soft shadow. Rule: no shadows on page-level surfaces; one defined shadow token for floating cards/controls only.
7. **Numerals**: Western digits site-wide (every report converges on this; WooCommerce `ar` keeps them), `font-variant-numeric: tabular-nums` on prices, counts and timers; EGP symbol position per WooCommerce (`left_space` today — the sale-card report notes the current `EGP 10,999.00` output and asks whether decimals should be 0; see §6).

---

## 5. Verification plan

Rules (`MASTER-BRIEF.md` Part 1 §10 and Part 2 §7): compare each explicit target at the corresponding viewport and state, side by side and with overlays where useful; fix the biggest discrepancies and repeat; report remaining differences honestly; **never** claim pixel identity or fabricate similarity scores. Inspiration images are judged on consistency and execution, not resemblance. Dubai Phone / Raya are checked only through the gap analysis. Visual and functional acceptance are separate columns in TEST-RESULTS.md: a matching section must work, a working section must still match.

Tooling: only the local harness `D:\local-sites\store-demo-1\tools\browser\shot.mjs` (`node shot.mjs <full-url> <out.png> [--mobile] [--full] [--w=1440] [--h=900] [--rm] [--profile=name] [--wait=ms] [--click=sel] [--hover=sel] [--focus=sel] [--metrics]`; default desktop 1440 × 900; `--mobile` uses the lib device preset — the gap reports used 390 × 844). Each capture writes a `.json` sidecar with overflow, broken images, console/page errors and failed requests — attach it. State-dependent captures use `run.mjs` scripts under `tools/browser/scripts/` with a named `--profile` so the cart/session persists. Composites: a Pillow script (to be added as `tools/browser/compare.py`, run with `python -I`) that scales the reference and the capture to equal width, places them side by side, and optionally writes a 50 % blend; outputs go to `tools/browser/out/compare-*.png`.

| # | Reference | Our URL | Viewport | State to prepare (test data) | Capture | Compare | Remaining differences to report |
|---|---|---|---|---|---|---|---|
| V1 | `cart-reference.webp` | `http://store-demo.local/cart/` | Desktop `--w=1280 --h=800` (mock ≈ 920 px wide; also 1440 default) | Cart with ≥ 4 lines incl. product 23 variation 25 (أسود) and one on-sale simple product (15/17/19/21); qty 1 each; coupon field only if coupons are enabled | `--full`; second capture `--focus` on the qty input; third with the empty cart | Side by side; overlay of the two-column grid lines (64/36) and row pitch | Column ratio; header bands present/absent; row pitch and thumbnail size; stepper geometry/order; chip source; summary rows present (and which were dropped as fabricated: delivery/tax/discount/member checkout/checkboxes); palette and mono-numeral substitution; empty-cart state (no reference — functional check only) |
| V2 | `checkout-reference.webp` | `http://store-demo.local/checkout/` | Desktop `--w=1280 --h=800` | Same cart with a **physical** product (requires un-flagging virtual + a shipping zone, both logged); billing form filled with demo Arabic data ("عميل تجريبي"); one shipping method selected | `--full`; `--click` on the second shipping radio to confirm totals + CTA amount update; `--focus` on an input; a submit with an empty required field for the error notice | Side by side; overlay of card edges (50/50) | Column ratio and gap; card radius/border/padding; field heights (mock 26 px → ours 44–48); which fields were added (city/governorate) and which dropped (+1 picker, save-address for guests); shipping-method card presence; summary well, stepper vs read-only qty; CTA label with amount; tax row absent; validation state (no reference) |
| V3 | `checkout-reference-v2.webp` | `http://store-demo.local/checkout/` (same page, payment section) and `…/checkout/order-received/{id}/` | Desktop `--w=1280 --h=800` | Same as V2; payment tile selected; then a completed COD test order (record ID, totals, method, stock effect in TEST-RESULTS; orders #34/#35 untouched) | `--full` checkout; `--full` order-received | Side by side; stepper strip crop at 3× | Stepper states/labels/direction; white form panel vs panel-less summary; summary item boxes; totals box; coupon block presence; payment tiles with 1 gateway (vs 2 in the mock) and no card fields; CTA position/label; footer links; order-received frame with all steps complete (no reference for the content) |
| V4 | `normal-product-card-reference.webp` | `http://store-demo.local/shop/` and a category archive | Desktop 1440 (3-up) and `--mobile` (2-up) | Products without a sale price in view (16, 18, 20, 22, 23) | Viewport capture + a 3-card crop scaled to 627 px to match the sheet | Side by side of the 3-card row; overlay of card bounds | Card aspect, radius, header strip height/tint, image share, price/name size ratio, button width share, heart square, chip absence when not on sale, variable-product button label, honesty label placement, RTL order |
| V5 | `discounted-product-card-reference.webp` | `http://store-demo.local/shop/` (grid variant) and the homepage spotlight (if adopted) | Desktop 1440 and `--mobile` | On-sale products 15/17/19/21; one product with a real `date_on_sale_to` only if the owner schedules it (logged) — otherwise document "no timer" as expected | Crop of one sale card scaled to 360 px | Side by side; band crop at 3× | Band height/content (computed %, timer present/absent), image reveal and radius, chip source, title weight, dashed divider, stacked price sizes, CTA pill geometry, heart/counter placement, shadow; grid-variant deviations from the hero geometry (documented as intentional) |
| V6 | `product-page-reference-v1.jpg` | `http://store-demo.local/product/<product-23-slug>/` and one simple product (19, has a gallery) | Desktop `--w=1280 --h=800` (mock ≈ 628 px → ×2) and `--mobile` | Product 23 with variation أزرق selected (`--click` on the swatch) ; simple product 19 for the no-swatch case | Above-the-fold capture at 1280; `--full` for the below-fold (inspiration only); `--click` swatch; `--focus` stepper | Side by side; overlay of column split (56/44) | Column split and gutter; gallery stage/thumbnail sizes and tint; buy-box section order and hairlines; title/price sizes; swatch size/pitch/ring; stepper pill; stock line rule; CTA pair; info-card rows and their real backing; rating row hidden (0 reviews); financing/returns lines absent; header/breadcrumb differences |
| V7 | `login-page-reference.jpg` | `http://store-demo.local/my-account/` with registration **enabled** (only if the owner decides; logged) | Desktop 1440 and `--mobile` | Logged out; register form visible; one field focused; one validation error (existing email) | `--full`; `--focus`; error state via a `run.mjs` script | Side by side; overlay of the card and the 57/43 split | Card radius/rim/inset; hero gradient and step cards (real steps); form stack width and rhythm; input idiom chosen; dropped Google/username/phone-first items; registration-disabled fallback (if not enabled, capture the fallback and state that #7 could not be compared) |
| V8 | `login-page-reference-v2.jpg` | `http://store-demo.local/my-account/` (logged out), `…/my-account/lost-password/` | Desktop 1440 (card ≈ 1140 px) and `--mobile` | Empty form; then a failed login for the notice; lost-password page | `--full`; `--focus` on the password field; failed-login capture via script | Side by side; overlay of the card and the 51/49 split | Card radius/shadow; illustration panel inset and content (store-owned art); form column width; underline inputs and focus; remember/forgot row contrast; pill button; absence of Google/Sign-Up; notice styling; lost-password shell parity (no reference — consistency check) |
| V9 | `designs i like.jpg` (I) | `http://store-demo.local/` | Desktop 1440 `--full`, `--mobile --full` | Real homepage content; chip filter selected state; one card in "added" state | Captures only | **No overlay.** Write a short "which qualities informed the design" note | Judge coherence: eyebrow + heading pattern, section cadence, split button, chip row, card action placement, restraint; list anything that reads as patchwork |
| V10 | `designs i like (2).jpg` (I) | product 23 page, below the fold | Desktop 1440 `--full`, `--mobile --full` | Tabs, related products row, sticky mobile CTA | Captures only | Qualities note | Tabs idiom, related row spacing and "عرض الكل", trust row truthfulness, selection language consistency with V6 |
| V11 | `designs i like 3.jpg` (I) | homepage, product 23, cart — all `--mobile` | Mobile | Same data as V1/V6 | `--mobile --full` ×3 | Qualities note | Mobile material (borderless cards, discs, dock), bottom bar if any, touch sizes ≥ 40 px, one accent in one role |
| V12 | Hidden states (no reference) | cart empty, checkout error/no-method/virtual-only, product no-selection error, out-of-stock, 404, search no-results, wishlist empty/filled, account endpoints, WooChat closed/open/offline, notices | Desktop + `--mobile`; `--rm` variant for motion | Scripts under `tools/browser/scripts/` | Captures with `.json` sidecars (0 console errors, no overflow at 360 px) | Functional + design-system consistency only | Any unstyled WordPress/WooCommerce/plugin output; launcher overlapping the checkout CTA or mobile nav; focus ring missing; horizontal overflow |

Report format for every V1–V8 row in TEST-RESULTS.md: reference file + our capture paths + composite path; viewport/state; a bullet list of **remaining differences** grouped as (a) layout/proportion, (b) hierarchy/spacing, (c) typography character, (d) components present/missing, (e) visual treatment, (f) honest substitutions (which mock elements were replaced and by what), (g) RTL mirror decisions; plus the functional result of the same section. No percentages, no "pixel-perfect".

---

## 6. Decisions needed from the lead (consolidated from the reports)

| ID | Decision | Raised by | Default proposed by the drafter |
|---|---|---|---|
| D-palette | One token set for the store: fully neutral ink/white/greys with one accent in one role (cart, checkout v1, login v2, `designs i like (2)` all point this way) vs keeping a saturated brand colour for CTAs/selected states (product page green + orange, checkout v2 green, registration blue). Also whether the current `retail.css` blue/yellow survives at all (MASTER-BRIEF Part 2 §3 says the current design is not approved). | checkout v1 §6 (1), login v2 §5.5, product page §3.2, designs-i-like §8 | Neutral system + one brand primary token used for primary CTAs, selected states and the cart badge; tint token for done/success; red only for required/errors. |
| D-type | Arabic family and weights (needs ≥ 3 real weights, tabular digits, geometric character); whether a Latin/mono companion is used for prices. | cart §3, checkout v1 §5, login v2 §5.3, designs-i-like §5.3 | From `inspection/typography-research.md` + rendering lab; keep Tajawal only if it wins the lab. |
| D-digits | Western vs Arabic-Indic digits; EGP decimals 2 → 0 and symbol position. | checkout v1 §6 (4), sale card §5.1, designs-i-like-3 §5.3 | Western digits site-wide; propose `woocommerce_price_num_decimals = 0` (data change, logged). |
| D-stepper | Visual order of − / qty / + in RTL, applied to cart, mini-cart, checkout and product page. | cart §5, checkout v1 §5, product page §5.3 | Force `direction: ltr` inside the control (− left, + right). |
| D-cards | Grid sale card = regular shell + sale band (compact) with the full hero geometry reserved for a 1-per-row spotlight, vs two independent card components. | sale card §5.4, normal card §5 | Compact variant in grids + hero spotlight on the homepage. |
| D-checkout | (1) Single-page checkout with a page-level stepper (cart → checkout → order-received) vs client-side two-step reveal; (2) v1 content inside v2 frame as proposed in §3.3; (3) full-name single field vs first/last two-up; (4) quantity editing at checkout (AJAX stepper vs read-only + edit link); (5) amount in the CTA label; (6) enable taxes (14 % VAT, documented) or no tax row. | checkout v1 §6 decisions 1–7, checkout v2 §5.1 | (1) single page + page-level stepper; (2) yes; (3) two-up first/last; (4) read-only + link unless the stepper is built and tested; (5) yes, synced; (6) no tax row. |
| D-shipping | Create real shipping zones/methods and un-flag virtual on physical products 15–22 (both logged in PROGRESS.md) so the shipping-method card, cart shipping row and product-page delivery row are honest. | cart §5, checkout v1 §5, product page §5.2 | Yes: a flat-rate zone for Egypt with 2–3 demo methods + local pickup; un-flag virtual; keep products' IDs/prices/stock. |
| D-coupons | Remove the theme's `woocommerce_coupons_enabled → false` filter and create one real demo coupon so the promo input and discount row (cart, checkout v2, `designs i like 3`) are real; or omit every coupon UI. | cart §5, checkout v2 §5.1, designs-i-like-3 §5.1 | Enable + one demo coupon (e.g. `DEMO10`, labelled تجريبي), logged. |
| D-registration | Enable `woocommerce_enable_myaccount_registration` for the demo (logged) so #7 can be built and compared, or ship login-only with the register variant behind the setting. | login v1 §5, login v2 §5.2 | Enable for the demo; both variants built; the disabled fallback also styled. |
| D-auth | One input idiom for login/registration/lost-password (boxed filled per #7 vs underline per #8) and what the inset panel shows (gradient + step cards vs illustration). | §3.8 relation note | Underline idiom from #8 for all auth forms; panel = gradient with the three real-step cards on registration, quiet brand art otherwise. |
| D-sale-timer | Schedule a real `date_on_sale_to` on one on-sale product so the countdown can be demonstrated (logged), or never render the timer. | sale card §5.1 | Schedule one real demo end date on product 19. |
| D-header | Minimal or no header on auth pages; announcement bar content (true statement or none); nav menu items (real pages/categories only). | login v2 §6, cart §5, product page §5.1 | No chrome on auth pages (card carries the brand); announcement bar only if a configured free-shipping/COD statement exists; menu created and logged. |

---

## 7. Sources

- `inspection/ref-cart-reference-webp.md`, `ref-checkout-reference-webp.md`, `ref-checkout-reference-v2-webp.md`, `ref-normal-product-card-reference-webp.md`, `ref-discounted-product-card-reference-webp.md`, `ref-product-page-reference-v1-jpg.md`, `ref-login-page-reference-jpg.md`, `ref-login-page-reference-v2-jpg.md`, `ref-designs-i-like-jpg.md`, `ref-designs-i-like-2-jpg.md`, `ref-designs-i-like-3-jpg.md` (all in `D:\local-sites\store-demo-1\project\inspection\`).
- `MASTER-BRIEF.md` Part 1 §3 and §10, Part 2 §2 and §7, decision D5.
- Functional references: `inspection/retail-gap-dubaiphone.md`, `inspection/retail-gap-raya.md` (not used for visuals).
- Not yet merged here (future revisions): `inspection/theme-audit.md` (current CSS line references quoted by the card reports), `inspection/typography-research.md`, `inspection/components-research.md`, `inspection/wc-platform.md`.
