---
name: نَبْضة storefront
description: Egyptian marketplace storefront played straight; white cards on cool grey, one rebrandable primary, one sale accent, Alexandria and Mada with Western tabular digits, RTL-first.
colors:
  brand-primary: "#1446a0"
  brand-primary-ink: "#ffffff"
  brand-accent: "#d81e3c"
  brand-accent-ink: "#ffffff"
  primary-hover: "color-mix(in oklab, #1446a0 84%, black)"
  primary-soft: "color-mix(in oklab, #1446a0 9%, white)"
  primary-soft-2: "color-mix(in oklab, #1446a0 16%, white)"
  primary-line: "color-mix(in oklab, #1446a0 35%, white)"
  accent-soft: "color-mix(in oklab, #d81e3c 10%, white)"
  ink: "#14181f"
  ink-2: "#333b46"
  ink-3: "#5b6672"
  ink-4: "#8a95a1"
  line: "#e3e7ec"
  line-strong: "#cbd2da"
  page: "#f4f6f8"
  surface: "#ffffff"
  well: "#f7f8fa"
  well-2: "#eef1f4"
  ok: "#1b7a46"
  ok-soft: "#e4f4ea"
  warn: "#8a5300"
  warn-soft: "#fff2d6"
  danger: "#b3261e"
  danger-soft: "#fdeceb"
  info: "#1c5fa8"
  info-soft: "#e8f1fb"
typography:
  display:
    fontFamily: "Alexandria, Noto Kufi Arabic, Segoe UI, system-ui, sans-serif"
    fontSize: "clamp(2rem, 1.4rem + 2.4vw, 3rem)"
    fontWeight: 700
    lineHeight: 1.2
    letterSpacing: "0"
  headline:
    fontFamily: "Alexandria, Noto Kufi Arabic, Segoe UI, system-ui, sans-serif"
    fontSize: "2.375rem"
    fontWeight: 700
    lineHeight: 1.35
    letterSpacing: "0"
  title:
    fontFamily: "Alexandria, Noto Kufi Arabic, Segoe UI, system-ui, sans-serif"
    fontSize: "1.5rem"
    fontWeight: 700
    lineHeight: 1.35
    letterSpacing: "0"
  body:
    fontFamily: "Mada, Noto Kufi Arabic, Segoe UI, system-ui, sans-serif"
    fontSize: "1rem"
    fontWeight: 400
    lineHeight: 1.7
    fontFeature: "tabular-nums"
  label:
    fontFamily: "Alexandria, Noto Kufi Arabic, Segoe UI, system-ui, sans-serif"
    fontSize: "0.875rem"
    fontWeight: 600
    lineHeight: 1.2
    letterSpacing: "0"
  price:
    fontFamily: "Alexandria, Noto Kufi Arabic, Segoe UI, system-ui, sans-serif"
    fontSize: "1.25rem"
    fontWeight: 700
    lineHeight: 1.2
    fontFeature: "tabular-nums lining-nums"
  caption:
    fontFamily: "Mada, Noto Kufi Arabic, Segoe UI, system-ui, sans-serif"
    fontSize: "0.8125rem"
    fontWeight: 500
    lineHeight: 1.4
rounded:
  xs: "4px"
  sm: "6px"
  md: "8px"
  lg: "12px"
  xl: "16px"
  2xl: "24px"
  pill: "999px"
spacing:
  s1: "4px"
  s2: "8px"
  s3: "12px"
  s4: "16px"
  s5: "24px"
  s6: "32px"
  s7: "48px"
  s8: "64px"
  s9: "96px"
  gutter: "clamp(16px, 4vw, 32px)"
  section-gap: "clamp(40px, 6vw, 72px)"
components:
  button-primary:
    backgroundColor: "{colors.brand-primary}"
    textColor: "{colors.brand-primary-ink}"
    typography: "{typography.label}"
    rounded: "{rounded.md}"
    padding: "0 24px"
    height: "44px"
  button-primary-hover:
    backgroundColor: "{colors.primary-hover}"
    textColor: "{colors.brand-primary-ink}"
  button-secondary:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.ink}"
    typography: "{typography.label}"
    rounded: "{rounded.md}"
    padding: "0 24px"
    height: "44px"
  button-secondary-hover:
    backgroundColor: "{colors.well-2}"
    textColor: "{colors.ink}"
  button-soft:
    backgroundColor: "{colors.primary-soft}"
    textColor: "{colors.brand-primary}"
    rounded: "{rounded.md}"
    height: "44px"
  button-dark:
    backgroundColor: "{colors.ink}"
    textColor: "{colors.surface}"
    rounded: "{rounded.md}"
    height: "40px"
  button-dark-hover:
    backgroundColor: "{colors.brand-primary}"
    textColor: "{colors.brand-primary-ink}"
  icon-button:
    backgroundColor: "transparent"
    textColor: "{colors.ink}"
    rounded: "{rounded.pill}"
    size: "44px"
  input:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.ink}"
    typography: "{typography.body}"
    rounded: "{rounded.md}"
    padding: "8px 16px"
    height: "44px"
  search-pill:
    backgroundColor: "{colors.well}"
    textColor: "{colors.ink}"
    rounded: "{rounded.pill}"
    height: "48px"
  chip:
    backgroundColor: "{colors.well-2}"
    textColor: "{colors.ink-2}"
    typography: "{typography.caption}"
    rounded: "{rounded.pill}"
    padding: "0 12px"
    height: "28px"
  chip-link:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.ink}"
    rounded: "{rounded.pill}"
    padding: "0 16px"
    height: "36px"
  chip-link-active:
    backgroundColor: "{colors.ink}"
    textColor: "{colors.surface}"
  sale-badge:
    backgroundColor: "{colors.brand-accent}"
    textColor: "{colors.brand-accent-ink}"
    rounded: "{rounded.pill}"
    padding: "0 12px"
    height: "26px"
  sale-band:
    backgroundColor: "{colors.accent-soft}"
    textColor: "{colors.brand-accent}"
    padding: "8px 12px"
  product-card:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.ink}"
    rounded: "{rounded.lg}"
    padding: "12px 12px 16px"
  panel:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.ink}"
    rounded: "{rounded.xl}"
    padding: "24px"
  notice:
    backgroundColor: "{colors.info-soft}"
    textColor: "{colors.ink}"
    rounded: "{rounded.lg}"
    padding: "12px 16px"
  cart-count:
    backgroundColor: "{colors.brand-accent}"
    textColor: "{colors.brand-accent-ink}"
    rounded: "{rounded.pill}"
    height: "18px"
---

# Design System: نَبْضة storefront

## Overview

**Creative North Star: "The Honest Shop Window"**

نَبْضة is the Egyptian marketplace storefront done properly: the arrangement every shopper already knows (announcement strip, search-first header, category row with a text mega menu, promotional hero, round category tiles, product grids, one-page checkout under a three-step indicator), executed with real data and a clean finish instead of novelty. The material is plain and trustworthy: white cards and panels on a cool grey page, near-black ink, 1 px hairlines, and a single brand primary that only speaks on primary actions and active states. One sale accent is reserved for discounts and the cart count; green means stock or success, amber means warning, red-brown means error. Nothing else is coloured.

Density is marketplace-normal: a 1320 px container, 16 px card gaps, 44 px controls, four cards per row on desktop and two on phones. Type is an Egyptian-designed pairing (Alexandria for display, navigation, prices and buttons; Mada for text, forms and tables) set with Western lining tabular digits everywhere, so prices and counts line up and no Arabic-Indic conversion ever happens. Icons are Lucide at one 1.75 px stroke, mirrored for direction by the PHP helper. The whole system is written RTL-first in logical properties (`inset-inline-*`, `padding-inline-*`, `margin-inline-*`, `text-align: start`), with a `.nabta-ltr` class carrying the handful of physical overrides a Latin-script resale would need.

The system is a rebrandable starter. Only two hues are owned by a brand (`--brand-primary`, `--brand-accent`, each with its ink), injected by the nabta-core plugin as inline `:root` custom properties before `tokens.css`; every tint, hover, soft fill and line is derived from them with `color-mix(in oklab, …)`. No visual decision depends on the demo blue or red being present.

**Key Characteristics:**
- White surfaces on cool grey (`page` / `surface` / `well` / `well-2`), near-black ink in four steps, hairline borders.
- One primary for actions and active states; one accent for sale and count badges only; semantic green / amber / red / blue for state.
- Alexandria display + Mada text; Western `tabular-nums lining-nums` digits; 13 px caption floor, 16 px body.
- Radii: 8 px controls, 12 px cards, 16 px panels, 24 px hero and auth frames, pills for chips, search and badges; circles for icon buttons and category tiles.
- Soft offset shadows only on floating or sticky surfaces; cards lift on hover; flat at rest.
- Motion 120 / 200 / 320 ms with exponential ease-out; every duration collapses to 0 ms under reduced motion.
- RTL-first logical properties; stepper, countdown, cart count and price range are intentionally LTR inside.
- Lucide SVG sprite icons at 20 px, 1.75 px stroke; no icon fonts, no emoji.

## Colors

Cool, quiet neutrals carry the page; the two brand hues are the only chroma on chrome, and the semantic set is used strictly for state.

### Primary
- **Pulse Blue** (`brand-primary`, demo default): primary buttons, active navigation underline and bottom-nav item, links, focus rings, caret and selection, the auth brand panel, the full-bleed promotional banner, the slider's current dot, the "why us" icon tiles. Arrives from the plugin option; the hex here is only the demo default.
- **Pulse Blue Deep** (`primary-hover`): hover state of every primary-filled control; the only darker variant.
- **Pulse Blue Tints** (`primary-soft`, `primary-soft-2`, `primary-line`): hero slide background, soft button fill, highlighted suggestion rows, done-step discs, focus halo (3 px of `primary-soft-2`), focus-within card border, the giant 404 numeral.

### Secondary
- **Pulse Red** (`brand-accent`): the sale accent. Hero and loop sale badges, the cart count disc, the sale price in `ins`, the sale-end date line, the "العروض" nav item, the wishlist heart when filled, the logo dot, the bottom-nav unread dot. Never on buttons, never as a page tint.
- **Pulse Red Wash** (`accent-soft`): the sale band on discounted cards and the spotlight band; the sale chip background.

### Neutral
- **Ink** (`ink`): headings, prices, body text, dark buttons on cards, the announcement strip, the toast, active chips and pagination, selected swatches and selected shipping / payment tiles.
- **Ink 2 / 3 / 4** (`ink-2`, `ink-3`, `ink-4`): secondary text and labels; meta, counts, captions and breadcrumbs; placeholders, struck prices, disabled glyphs and out-of-stock text, in that order.
- **Page** (`page`): the body background. Auth pages sit on `well-2` instead.
- **Surface** (`surface`): header, nav, footer, cards, panels, drawers, search results, mega menu.
- **Well / Well 2** (`well`, `well-2`): search field at rest, image stages (gallery, thumbnails, mini-cart thumbs), card category strips, hover fills, read-only boxes, the skeleton shimmer.
- **Line / Line Strong** (`line`, `line-strong`): hairline dividers and card borders; control borders, step connectors, scrollbar thumb.

### Tertiary
- **Stock Green / Warn Amber / Error Red / Info Blue** (`ok`, `warn`, `danger`, `info`, each with a `-soft` fill): in-stock badge and added-to-cart button, low-stock and demo notices, invalid fields and errors, backorder and default notices. Each is paired text-on-soft; none ever appears as a button fill except `ok` on the momentary "added" state.

### Named Rules
**The Two-Hue Rule.** A surface may own exactly two brand colours, primary and accent, and everything brand-tinted must be derived from them with `color-mix(in oklab, …)`. Never hard-code a tint of the demo blue or red; a client's colours must replace the whole look from one option.

**The Accent Is Sale Rule.** `brand-accent` appears only where a discount, a count or a wishlist state is being reported. Primary actions are primary or ink; the accent never fills a button.

**The State Colour Rule.** Green, amber, red and blue are semantic. A green element is in stock or succeeded, an amber one is a warning or a demo notice, a red-brown one is an error. They are never decorative.

## Typography

**Display Font:** Alexandria (variable 100–900, self-hosted WOFF2; fallback Noto Kufi Arabic, Segoe UI, system-ui)
**Body Font:** Mada (variable 200–900, self-hosted WOFF2; same fallbacks)
**Label/Mono Font:** none distinct; `ui-monospace, Consolas` only inside `code`

**Character:** Two Egyptian-designed Arabic families with matched Latin: Alexandria is wide, bold and confident for headings, navigation, prices and buttons; Mada is soft and economical for reading, forms and tables. The pair reads as a serious retailer, not a brochure.

### Hierarchy
- **Display** (700, `clamp(2rem, 1.4rem + 2.4vw, 3rem)`, 1.2): hero slide title only, capped at 16ch; drops to 24 px on phones.
- **Headline** (700, 38 px, 1.35): `h1`; the spotlight price uses the same size. Page titles are 30 px, product titles 30 px at 1.35.
- **Title** (700, 24 px, 1.35): section heads ("عروض اليوم"), `h2`, banner titles, the footer wordmark. `h3` 20 px, `h4` 17 px.
- **Body** (Mada 400, 16 px, 1.7): paragraphs, fields, short descriptions. Long-form prose is 17 px at 72ch; `.lead` is 20 px.
- **Label** (Alexandria 600, 14 px, 1.2): buttons, nav links, facet heads, swatches, pagination, step labels. Small buttons and card buttons drop to 13 px.
- **Price** (Alexandria 700, tabular lining digits): 20 px on cards, 30 px in the buy box and hero, 38 px on the spotlight; currency symbol at 0.72em in `ink-3`; struck price at 0.78em in `ink-4` with a 1 px line-through.
- **Caption** (Mada 500–600, 13 px): chips, badges, breadcrumbs, meta, field errors, table heads, announcement strip.

### Named Rules
**The Western Digit Rule.** `font-variant-numeric: tabular-nums` is set on `body` and `lining-nums` on prices; digits are Western and never converted to Arabic-Indic. Counters, countdowns, cart counts, steppers and the price range are `direction: ltr` so the digits read as numbers.

**The Alexandria Owns Actions Rule.** Anything the shopper acts on or compares (button, nav link, price, swatch, step number, chip label on sale) is Alexandria; anything they read (card title, description, form label, table body) is Mada. Card titles are deliberately Mada 500 so the Alexandria price leads.

**The Thirteen Floor Rule.** Running text never drops below 13 px (`--fs-xs`), which is reserved for captions and badges; body is 16 px.

## Layout

A single centred container (max 1320 px, `clamp(16px, 4vw, 32px)` gutters) under a sticky 72 px header (60 px on phones) with a 48 px category nav bar beneath it. Section rhythm is `clamp(40px, 6vw, 72px)` between homepage sections, 32 px on phones. The spacing scale is 4 / 8 / 12 / 16 / 24 / 32 / 48 / 64 / 96; cards and panels use 12–24 px internal padding, grids use 16 px gaps (12 px on phones).

Product grids are `repeat(var(--cols), 1fr)`: 4 columns on the homepage and 3 in the shop's main column on desktop, 3 at ≤1023 px, 2 at ≤767 px; loops with one to three real items narrow themselves instead of stretching. The shop page is a 280 px sticky filter rail plus the grid; below 1024 px the rail becomes a drawer sheet opened from the toolbar. The product page is a 56 / 44 split (sticky gallery, buy box) with tabs and related rows spanning both columns. Checkout is a form panel plus a sticky summary; auth pages are a 57 / 43 brand panel plus form inside one 24 px-radius frame (max 1120 px). Long-form pages cap at 880 px with 72ch prose.

Breakpoints: 1023 px (two-column shells collapse, mega menu loses its product column, action labels hide) and 767 px (header compacts to menu / logo / search icon / cart, search becomes a full-width overlay, nav row hides, category tiles become a horizontal snap scroller, a fixed 60 px bottom navigation appears and the body gains matching bottom padding plus safe-area inset, toast moves above the bottom nav). A 479 px step un-floats two-up form rows; 399 px tightens the step connectors.

Direction: every rule is written with logical properties and `text-align: start`; the theme adds `.nabta-ltr` on Latin sites to flip the few physical values (select arrow, drawer slide, breadcrumb chevron). Fields for email, phone, URL and numbers are `direction: ltr`.

## Elevation & Depth

Depth is mostly tonal: cards and panels are white on the grey page with a hairline, image stages sit on `well`, and nothing floats at rest. Shadows are soft, offset downward and never a halo; they belong to things that actually float (dropdowns, mega menu, drawers, toast, hero arrows, sticky bottom nav) or to a card responding to hover. Primary buttons carry a short brand-tinted shadow so the one coloured control reads as pressable.

### Shadow Vocabulary
- **Rest** (`box-shadow: 0 1px 2px rgb(16 24 40 / 0.06), 0 1px 3px rgb(16 24 40 / 0.08)`): wishlist heart, illustrative and count chips over images, spotlight frame, hovered brand / category tiles, mega product tiles.
- **Hover / float** (`box-shadow: 0 6px 16px -6px rgb(16 24 40 / 0.16), 0 2px 4px rgb(16 24 40 / 0.06)`): product card and round category tile on hover (with a 2 px lift), hero arrows, select2 dropdown, the auth frame, the skip link.
- **Overlay** (`box-shadow: 0 18px 40px -12px rgb(16 24 40 / 0.26), 0 4px 10px -4px rgb(16 24 40 / 0.1)`): drawers, search results, mega menu, toast, banner image.
- **Primary** (`box-shadow: 0 8px 18px -8px color-mix(in oklab, var(--brand-primary) 70%, transparent)`): primary buttons only.
- **Bottom nav** (`box-shadow: 0 -4px 16px -8px rgb(16 24 40 / 0.12)`): the one upward shadow, on the fixed mobile bar.
- **Focus ring** (`box-shadow: 0 0 0 3px var(--primary-soft-2)` with a primary border): fields, search, select2, range thumbs; everything else uses a 2 px primary outline offset 2 px.

### Named Rules
**The Floating-Only Rule.** Shadows appear on surfaces that float above the page (drawer, dropdown, mega, toast, sticky bar) or on a card while hovered. A card, panel or tile at rest has a hairline, not a shadow.

**The Hairline Rule.** Separation inside white is a 1 px `line`; stronger separation (controls, step connectors) is `line-strong`. Never a 2 px border except a selected swatch or focus outline; never an inset border except the selected shipping / payment tile.

## Shapes

Rounded, not pillowy. Controls (buttons, fields, steppers, swatches, pagination, thumbnails, select) are 8 px; cards, notices, accordions, mega product tiles and mobile menu rows are 12 px; panels (checkout, summary, order boxes, trust and why-us tiles, mega menu bottom) are 16 px; the hero, spotlight, banner and auth frame are 24 px (16 px on phones). Chips, badges, the search pill, the cart count and the slider's dot pill are full pills; icon buttons, wishlist hearts, hero arrows, social links, step numbers, round category tiles, colour swatches and avatar-like thumbnails are circles. Image stages are 1:1 squares on `well`; the hero side media is 4:3. Illustrative labels and count badges are small translucent white pills laid over the image corners. The brand's own mark is the wordmark with a small accent-coloured dot set on the baseline.

## Components

### Buttons
Confident and quiet: Alexandria 600 at 14 px, 44 px tall, 24 px horizontal padding, 8 px corners, 1 px border, no letterspacing, no uppercase.
- **Shape:** gently rounded (8 px); `--pill` variant full pill (spotlight and hero CTAs).
- **Primary:** `brand-primary` fill with its ink, border same colour, short brand shadow; hovers to `primary-hover`. The hero "تسوق الآن" and the checkout "تأكيد الطلب" are primary at 50–52 px.
- **Card primary:** inside a product card the primary button is ink-filled, no shadow, 40 px, and hovers to brand primary; the momentary "added" state turns `ok` green.
- **Secondary (default):** white fill, ink text, `line-strong` border; hovers to `well-2`.
- **Ghost:** transparent with `line-strong` border; **Soft:** `primary-soft` fill with primary text; **Light:** white on white (over tinted banners); **Danger:** `danger-soft` with danger text; **Dark:** ink fill.
- **Sizes:** `--sm` 36 px / 13 px text; `--lg` 52 px / 16 px text; `--block` full width.
- **Hover / Focus / Active:** 200 ms colour transitions, 1 px press (`translateY(1px)`), 2 px primary outline on focus-visible; disabled at 55 % opacity with no shadow; loading replaces the label with an 18 px spinner.
- **Icon button:** 44 px circle, transparent, hovers to `well-2`; `--surface` variant is white with the rest shadow. Link buttons are primary 600 text with an inline icon.

### Chips (if used)
- **Style:** 28 px pill, 13 px 600 text, `well-2` fill with `ink-2` text; `--primary` variant on `primary-soft`.
- **Chip link (filters, categories):** 36 px pill, white, `line-strong` border, 14 px 500; hovers to an `ink-4` border; active / current is ink fill with white text. Applied-filter chips carry an inline remove glyph.
- **Sale badge:** 26 px pill, Alexandria 700 13 px, `brand-accent` on its ink (`.onsale`, hero badge at 28 px). Sale chip: same text on `accent-soft`.
- **Stock badge:** 13 px 600 text with an 8 px dot in the current colour: `ok` in stock, `warn` low, `ink-4` out, `info` backorder.

### Cards / Containers
- **Corner Style:** 12 px product card; 16 px panels; 24 px hero / spotlight / banner / auth.
- **Background:** white; image stages white (or `well` for gallery, mini-cart, mega tiles) with `object-fit: contain` and 8 % padding for product shots.
- **Shadow Strategy:** none at rest; hover lifts 2 px with the hover shadow and a `line-strong` border; focus-within shows a `primary-line` border.
- **Border:** 1 px `line`.
- **Internal Padding:** card body 12 / 12 / 16 px (8 / 12 / 12 on phones); panels 24 px (16 on phones).
- **Product card anatomy (price-first):** optional accent sale band on top (label + sale-end date, date hidden on phones), `well` category strip, 1:1 media with the wishlist heart top-inline-start and illustrative chip bottom-inline-start, then price row (20 px Alexandria, struck price on its own line), two-line clamped Mada title, full-width ink button. Out-of-stock cards desaturate the image and swap the button for a ghost.

### Inputs / Fields
- **Style:** 44 px, white, 1 px `line-strong`, 8 px corners, 16 px body text, 8 / 16 px padding; selects use a Lucide chevron at the inline end; textareas 120 px minimum. Labels are 14 px 600 `ink-2` above the field; required asterisks in `danger`, optional hints in `ink-4`.
- **Focus:** border to primary plus a 3 px `primary-soft-2` ring; hover border `ink-4`.
- **Error / Disabled:** invalid fields take a `danger` border and 3 px `danger-soft` ring with a 13 px error line beneath; validated fields take an `ok` border. Password strength is a small tinted box (danger / warn / ok).
- **Search pill:** 48 px full pill on `well` with a 40 px circular submit at the inline start; focus turns it white with the primary ring; suggestions drop 8 px below in a 12 px white panel with the overlay shadow.
- **Quantity stepper:** 44 px, 40 / 1fr / 40 grid, LTR inside; input is Alexandria 700, centred, no border. Small variant 36 px.
- **Choice tiles (shipping, payment):** 52 px rows with a custom 18 px radio; selected is an ink border plus 1 px inset ink line.
- **Swatches:** text swatches are 44 px buttons that invert to ink when checked; colour swatches are 44 px circles with a 34 px dot and a 2 px ink ring when checked; unavailable ones are dashed or struck.

### Navigation
- **Announcement:** ink strip, 34 px, 13 px 500 white text, one true fact per line.
- **Header:** sticky white with a hairline underneath; wordmark at the inline start (Alexandria 800, 30 px, accent dot), search pill filling the centre to 640 px, three 60 × 56 px icon-over-label actions at the inline end; the cart count is an 18 px accent pill that scales 1.25× on bump with the spring ease.
- **Category nav:** 48 px row, Alexandria 600 14 px `ink-2` links with a 2 px transparent bottom border; hover and open turn primary; current page gets a primary underline; the offers item is accent-coloured. Mega panels drop from the row in white with the overlay shadow and 16 px bottom corners, a text column plus three product tiles.
- **Mobile:** menu button, logo, search icon that opens a full-width overlay field, cart; a fixed 60 px white bottom bar (home, shop, chat, cart, account) with 11 px 600 labels, active item in primary, count and unread dot in accent. The mobile menu is a start drawer with 56 px category rows (44 px thumb) and an account group under a hairline.
- **Footer:** white on a hairline, 1.5 / 1 / 1 / 1 grid, 14 px `ink-2` links, 38 px circular social buttons on `well-2`, a 13 px bottom row with the demo note in `warn`.
- **Breadcrumb / Pagination / Steps:** 13 px `ink-3` crumbs with a chevron glyph; 44 px pagination squares, current in ink; the three-step indicator uses 26 px numbered discs (`well-2` pending, primary current, `primary-soft-2` done) joined by 2 px connectors that turn primary once passed.

### Drawers, mini-cart and toast
Drawers are native `dialog`s: a `min(420px, 92vw)` white panel sliding 320 ms from the inline end (cart, filters) or start (menu) with the overlay shadow over a 45 % ink backdrop; heading row and scrolling body with hairlines. The mini-cart lists 72 px thumbs on `well`, a small stepper, a 36 px circular remove that turns `danger-soft`, and a sticky white footer with the total at 20 px and stacked block buttons. Toasts are ink pills (12 px corners, overlay shadow, 14 px white text, green or red icon, underlined action) centred under the header on desktop and above the bottom nav on phones.

### Hero and spotlight
The hero is a 24 px-radius panel on `primary-soft` holding a scroll-snap track of slides (two-column, 440 px min on desktop; media then body on phones), a white 16 px-radius product shot with a large drop shadow, an accent badge, display title, 30 px price, accent sale-end line and a 50 px primary CTA; dots are 10 px ink-at-25 % pills with the current one stretched to 26 px in primary, arrows are 40 px white circles. The side panel is a white 24 px card with a 4:3 `well` media stage. The spotlight (one per page, only with a real sale end date) is a 1040 px frame with an `accent-soft` band carrying an LTR ink-tile countdown, a `well` media stage, a 38 px price with the sale amount in accent, and an ink pill CTA.

## Do's and Don'ts

### Do:
- **Do** derive every brand tint with `color-mix(in oklab, var(--brand-primary|--brand-accent) N%, white|black)` and consume it through `--primary*` / `--accent*`; the two `--brand-*` pairs come from the plugin and are the only hues a brand owns.
- **Do** write every new rule in logical properties (`inset-inline-*`, `margin-inline-*`, `padding-inline-*`, `text-align: start`) and add the physical exception under `.nabta-ltr` only when a glyph or slide must flip.
- **Do** keep digits Western and tabular, and set `direction: ltr` on any purely numeric cluster (stepper, countdown, counter badge, price range, email / phone fields).
- **Do** use the 44 px control height (36 px small, 50–52 px hero and checkout CTAs) and 8 / 12 / 16 / 24 px radii by tier: control, card, panel, frame.
- **Do** place new styles in the right cascade layer (`woochat < tokens < base < components < layout < pages`) and use `:where()` around WooCommerce compat selectors so theme modifiers win without `!important`.
- **Do** transition only colour, border, transform, opacity and box-shadow at `--t-fast` 120 ms / `--t` 200 ms / `--t-slow` 320 ms with `--ease-out`, use `@starting-style` for entrances, and rely on the root reduced-motion override (all durations 0 ms) plus `scroll-behavior: auto`.
- **Do** use the Lucide sprite through the PHP icon helper at 20 px (22 px in header actions, 16 px in footer contact), stroke 1.75, `currentColor`; directional icons use start / end names.
- **Do** label every illustrative image and demo claim with the small translucent white pill or the amber demo notice.

### Don't:
- **Don't** hard-code the demo blue (`#1446a0`) or red (`#d81e3c`) anywhere outside `tokens.css` defaults; a rebrand must change them from one option.
- **Don't** fill a button with the accent, tint a page with it, or use it for anything other than sale, count and wishlist states.
- **Don't** use green, amber or red decoratively; they report stock, warnings and errors only.
- **Don't** put a shadow on a card, panel or tile at rest, use halo / glow shadows for elevation, or add gradients (the only gradient in the system is the skeleton shimmer).
- **Don't** use Tajawal, Almarai, IBM Plex Sans Arabic, Beiruti, Dashicons, icon fonts, emoji or system display faces; Alexandria + Mada and the Lucide sprite are the whole vocabulary.
- **Don't** uppercase, letterspace or add kickers / eyebrows above headings; the hero badge and card sale band are the only small lines that precede a title, and they are sale facts.
- **Don't** set running text under 13 px or body under 16 px; physical `left` / `right` / `margin-left` values are reserved for the few LTR-locked numeric elements.
- **Don't** animate layout (width, height, grid) or run timed carousels; slides move only on user action.
