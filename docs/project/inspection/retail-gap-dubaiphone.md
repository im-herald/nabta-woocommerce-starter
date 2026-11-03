# Reference retailer exploration — Dubai Phone (https://www.dubaiphone.net/)

Inspection date: 2026-11-03 (14:55–15:13 UTC). Inspector: Claude (functional-exploration subagent).
Purpose: observe how a real Egyptian Arabic-RTL electronics retailer structures its storefront, so the نَبْضة WooCommerce starter can borrow *reusable* patterns and consciously skip business-specific ones.

Evidence lives in `D:\local-sites\store-demo-1\tools\browser\out\` (screenshots `gap-dubaiphone-*.png`, extracted DOM data `gap-dubaiphone-*.json`, a saved homepage HTML `gap-dubaiphone-home.html`, and a step log `gap-dubaiphone-log.txt`). Scripts are in `D:\local-sites\store-demo-1\tools\browser\scripts\gap-dubaiphone-*.mjs` (`-lib.mjs` shared helpers, `-diag`, `-home`, `-category`, `-product`, `-product2`, `-support`).

Tagging convention: **OBSERVED** = read from the rendered DOM / screenshot; **INFERRED** = my interpretation. Arabic strings are quoted verbatim.

---

## 0. Method, limits and honesty notes

- Browser: the local harness (`tools/browser/run.mjs`, headed Chrome 156 with `--no-proxy-server`, locale `ar-EG`). Nothing was submitted: no account, no personal data, no payment data, no order. The only state-changing action was adding one item to the cart (allowed by the brief).
- **Headless Chrome is blocked**: the earlier smoke run (`out/smoke-dubai.json`, headless) got CORS failures for every `static.dubaiphone.net` CSS/JS chunk and `ERR_BLOCKED_BY_ORB` for `assets-dubaiphone.dubaiphone.net` images, so the page rendered unstyled (`smoke-dubai.png`). Headed Chrome loads everything (0 broken images, 2 external stylesheets with 20 + 301 rules — `gap-dubaiphone-diag-top-1440.png`). INFERRED: Cloudflare/Vercel bot rules reject the headless fingerprint.
- **iPhone 13 UA emulation is blocked**: the first mobile run hit a "Vercel Security Checkpoint" page — `فشل في التحقق من متصفحك` / `21 كود` / `نقطة تفتيش أمان Vercel` with HTTP 429 + 708 (the first `gap-dubaiphone-home-mobile.png`/`.json` were later overwritten by the 390 px rerun; the captured title, body text and status codes are preserved in `out/gap-dubaiphone-mobile-checkpoint-note.json`, and the run is at 14:59:01–14:59:07 in `gap-dubaiphone-log.txt`). All "mobile" captures below therefore use a **390×844 viewport with the desktop UA** (responsive layout, not true device emulation). The site's responsive CSS responds to width, so the layout is representative, but touch-only behaviours were not tested.
- The site is a Next.js app (RSC, `static.dubaiphone.net/_next/...`), Tailwind + Radix primitives (`data-slot="sheet-content"`, `accordion-trigger`), **not WooCommerce**. "Developed by Nerds Arena" (footer). Third-party scripts OBSERVED in the HTML: Google Tag Manager/gtag, Microsoft Clarity, Meta pixel (`fbq`), Yango ads (`mc.yango.com`, `mc.yads.tech`), `waffarad.com`, Sentry. Plenty of analytics beacons fail in the harness (`www.google.com ERR_ABORTED`), which is expected.
- Page loads: 13 full navigations logged in `gap-dubaiphone-log.txt` plus ~5 extra navigations (login redirects, back, checkout click, cart in the first product run) and one diagnostic load — about 19–20 in total, inside the 12–20 budget. Waits of 12–15 s were inserted between loads. One earlier attempt hung for 13 minutes before producing anything (first version of `gap-dubaiphone-home.mjs`, killed; cause not determined — INFERRED: `settle()`'s network-idle/animation waits on a page with perpetual badge animations) and was rewritten with per-step watchdogs.
- Things I could not capture: the sort dropdown options (click timed out twice — only the trigger labels were read), the header "كل الفئات" dropdown contents, the contents of the installment-plans sheet and of the checkout payment-method list (both rendered as loading skeletons during the capture window), the sign-up page (not loaded to save budget; its link and the English-only login page were captured), the sub-menus of the other top-level categories (only "موبايلات و تابلت" and "الماركات" were opened).

---

## 1. Global chrome (header, promo strip, footer, floating elements)

### 1.1 Header — desktop 1440 (`gap-dubaiphone-home-top-1440.png`, `gap-dubaiphone-category-top-1440.png`)
OBSERVED, top to bottom:
1. **Rotating promo strip (~60–70 px)**: full-width bank/BNPL banners that auto-rotate: `/aman` (أمان, "24 شهر · 0% فوائد · 0% مقدم · 0% مصاريف · العرض ساري من يوم 1 حتى 3 نوفمبر"), `/valu` (valu + Souhoola "18 شهر … 36 شهر"), `/nbe` (National Bank of Egypt "18 شهر"). Each slide is an `<a aria-label="Banner link">` wrapping an image. A second variant of the strip shows three USP tiles on a blue background: `بائع معتمد لمنتجات Apple`, `شحن سريع وامن مع ارامكس`, `سعر واحد للكاش و التقسيط` (visible on category/search/cart pages).
2. **Main bar (sticky, `position: sticky; top:0; z-index 9999`, 67 px)**: logo (right, RTL), search input `#default-search` (placeholder `بحث المنتجات ....`, `type=search`, `name=header-search`, `autocomplete=off`) with a **category scope button** `كل الفئات` (aria `الفئة`) and a magnifier button; then `أماكن الفروع` (→ `/store-locator`, pin icon), `السلة` (button, cart icon with count badge), `تسجيل الدخول` (→ `/login`, user icon), phone `15254` (`tel:15254`), language switch `العربية` with Egyptian flag (button; the other language is English).
3. **Category nav row** (wraps to two lines at 1440): `القطعة الأخيرة` (red link, flag icon, → `/category/last-piece`), then dropdown *buttons* (not links): `موبايلات و تابلت`, `لابتوبات و الطابعات`, `شاشات و أجهزة العرض`, `ألعاب الفيديو`, `الاكسسوارات`, `الأجهزة المنزلية`, and on the second line `الماركات`.
4. No wishlist icon or compare icon in the header. No account dropdown (login link only).

### 1.2 Mega menu (`gap-dubaiphone-category-megamenu-1440.png`, `gap-dubaiphone-category-brands-1440.png`)
- OBSERVED: hovering does not open it; clicking `موبايلات و تابلت` opens a full-width white panel (1440×457) with two text columns: `الموبايلات` (→ `/category/mobiles-all-2`, then brands ابل، سامسونج، هونر، اوبو، فيفو، ريلمي، شاومي، انفنكس، تكنو، هواوي، ناثينج، نوكيا، موتورولا each → `/category/<brand>`) and `التابلت` (ايباد، تابلت هواوي، تابلت سامسونج، تابلت هونر، تابلت لينوفو، تابلت انفنكس، تابلت شاومي). **No images, no promo tiles** — plain two-column link list, 22 links, with the triggering button's chevron flipping up.
- `الماركات` opens a panel with ~60 brand text links grouped under `العلامات التجارية`, `ماركات الإكسسوارات`, `ماركات الأ…` (truncated), e.g. ابل، سامسونج، … اسوس، لينوفو، اتش بي، انكر، كاردو، يوجرين، لوجيتك، جي بي ال، … بوش، بيكو، فيليبس، كينوود، هايسنس، ال جي، سوني، كينجستون، سانديسك، بيلكن.
- The homepage hover attempt (`gap-dubaiphone-home-megamenu-1440.png`) shows nothing opened — confirms click-to-open.

### 1.3 Search (`gap-dubaiphone-home-search-1440.png`, `gap-dubaiphone-home-menu-mobile.png`)
- OBSERVED: typing `ايفون` (no submit) opens an **inline suggestion overlay** (`.dp-search-overlay`, absolute, max-height 400 px, scrollable, 452 px wide) after ~1–3 s with a header row `130 نتيجة` + `عرض الكل` (button), then product rows: 60 px thumbnail, title, red price (`70,777 ج.م`), or the word `قريباً` instead of a price for coming-soon items. Rows link to `/shop/<slug>`. A clear "×" appears in the input.
- OBSERVED mobile: the magnifier button in the header opens a **full-screen search sheet** with the same input + `كل الفئات` scope and the hint `اكتب 3 أحرف على الأقل للبحث` (minimum 3 characters).
- Pressing Enter navigates to `/search-results?q=<encoded>` (see §3).

### 1.4 Footer (`gap-dubaiphone-home-1440.png` bottom, `gap-dubaiphone-cart-1440.png`)
OBSERVED: dark-blue footer with a decorative curved shape. Columns: logo + tagline `هل أنت مستعد لجعل حياتك الرقمية مميزة؟`; `روابط` (الرئيسية `/home`, فروعنا `/store-locator`, عربة التسوق `/cart`, الوظائف `/careers`, من نحن `/about-us`); `الخدمات` (قسائم الهدايا `/e-voucher`, الدردشة المباشرة → `https://wa.me/20215254`, شراء و استبدال `/trade-in`, حلول الشركات `/b2b`, التقسيط `/installment`); `مساعده` (تتبع الطلبات `/order-tracking`, سياسة الاسترداد والإرجاع `/returns-and-refunds`, الشروط وسياسة الخصوصية `/privacy-policy`, اتصل بنا `/contact-us`); `تحميل التطبيق` with App Store (`apps.apple.com/eg/app/dubai-phone/id6563144726`) and Google Play (`net.dubaiphone.app`) badges; `اتصل بنا 15254`; `تابعنا` icons for LinkedIn, WhatsApp, Instagram, Facebook; copyright line `Copyright © Dubai Phone 2026. All rights reserved. Developed by Nerds Arena`.
- **No newsletter form**: the whole homepage contains exactly one `<input>` (the header search). No TikTok/YouTube/X links.
- Checkout and login use a **reduced footer** (copyright + `سياسة الخصوصية` + `الشروط والأحكام` only) — `gap-dubaiphone-checkout-1440.png`.

### 1.5 Floating / fixed elements
- OBSERVED: a round green **WhatsApp button** fixed bottom-left (RTL "end"), `z-index 10001`, on every page including checkout (`https://wa.me/20215254`). No live-chat vendor widget (no Tawk/Crisp/Intercom/Zendesk/Tidio markers in the HTML); "الدردشة المباشرة" in the footer is the same WhatsApp link.
- Mobile (390): a **fixed bottom navigation bar** (`nav` with aria "Bottom navigation", 65 px): `الرئيسية` (→ `/`), `تسوق` (button → category sheet), `اسألنا` (WhatsApp, green icon), `السلة` (button), `المزيد` (button → account/support sheet). `gap-dubaiphone-home-top-mobile.png`, `gap-dubaiphone-home-shop-mobile.png`, `gap-dubaiphone-home-more-mobile.png`.
  - `تسوق` sheet: a two-pane "قائمة التسوق" — right rail with the top-level categories (القطعة الأخيرة, موبايلات و تابلت, …, الماركات) and a left pane listing the selected category's children.
  - `المزيد` sheet: `أهلاً بك في دبي فون! سجّل الدخول لتجربة تسوّق سلسة.` with `إنشاء حساب` (`/signup`) and `تسجيل الدخول` (`/login`) buttons, `قائمة الرغبات — عرض المنتجات المحفوظة` (`/account/wishlist`), `موقع المتجر`, `الدعم` (`/support`), `الدعم عبر الدردشة` (WhatsApp), `اتصل بنا: 15254`, `تغيير اللغة English`.
- Mobile header: only logo, magnifier button and language flag; **no hamburger** (the bottom bar replaces it). The category/brand chips scroll horizontally.

---

## 2. Homepage (`gap-dubaiphone-home-1440.png` full page 1440×8185; `gap-dubaiphone-home-mobile.png` 390×7499)

OBSERVED section order (desktop `top` px from the extracted DOM):
| top | section | what it contains |
|---|---|---|
| 238 | Hero carousel (396 px) | `aria-roledescription="slide"` carousel of 14 banner images, white round prev/next arrows, 2 dots. Slides link to categories (`/category/pre-fold`, `/category/nova`, `/category/ipad`, `/category/asus-rtx`), products (`/shop/tecno-camon-50-ultra…`, `/shop/vivo-v80…`, `/shop/honor-magic-v6…`), campaign pages (`/goal-offers`, `/aman-mag`, `/credit-agricole`). Banner copy is installment-led: "18 شهر 0% فوائد 0% مقدم 0% مصاريف", "30 يوم بلاك فرايداي … بخصومات تصل الى 25%". The h1 of the page is literally `شريحة ترويجية` (CMS block label leaked into an `<h1>`). |
| 634 | Trust strip (127 px) | three icon tiles: `بائع معتمد لمنتجات أبل`, `ضمان محلي وفاتورة ضريبية` (2-years shield icon), `أرامكس توصيل سريع وآمن` — links are `href="#"` placeholders. |
| 761 | `Shop by category` (English heading!) | horizontal carousel of 19 round-image tiles: ابل، الموبايلات، عروض التقسيط، الاستبدال، التلفزيونات، Goal offers، لابتوبات، مركز المساعدة، اكسسوارات المكتب، اجهزة منزلية صغيرة، منتجات المطبخ، استبدال النقاط، تابلت، ساعات ذكية، سماعات اير بودز، سماعات الرأس، سكوتر، الالعاب، ماكينة القهوة و السخانات. Note that service pages (installment, trade-in, help centre, points) are mixed into the category tiles. |
| 991 | Installment offers banner (350 px) | single wide image "عروض التقسيط بسعر الكاش" with four bank/BNPL cards (Banque Misr 18 شهر تريبل زيرو, QNB 24 شهر, valu 18 شهر, EIB 18 شهر) — Black Friday framing. |
| 1341 | `الأكثر مبيعاً` (480 px) | heading + `Show All` link (English) + chip tabs: `وصل حديثاً`, `موبايلات`, `لابتوبات`, `تابلت`, `شاشات`, `ساعات ذكية`, `سماعات`, `اجهزة منزلية`; 16-card product carousel. |
| 1821 | `بانر صوري` (258 px) | single image banner linking to `/goal-offers` (another CMS label leaked as heading). |
| 2079 | `cms-products` (364 px) | 12-card product carousel, heading literally `cms-products` (leaked label). |
| 2443 | `تسوق حسب العلامات التجارية` (136 px) | 14 brand logo tiles → `/brand/<slug>` (apple, samsung, xiaomi, oppo, realme, vivo, honor, huawei, asus, lenovo, anker, motorola, cardoo, infinix). |
| 2579 | `ابل` (480 px) | heading, `عرض الكل`, chips (ايفون، ماك بوك، ايباد، اكسسوارات، ساعات، سماعات ايربودز), 8 cards. |
| 3059 | `cms-products` (693 px) | wide dark banner "موسم الإطلاقات بدأ" + 5 larger pre-order cards (`حجز مسبق - …`, `الطلب المسبق`, `تريبل زيرو حتي 24 شهر`). |
| 3752 | `لابتوب وتابلت` | chips `وصل حديثا، لابتوب ألعاب، تابلت، شاشات، لابتوب مكتبي، لابتوب الاستخدام اليومي` + 5 cards. |
| 4232 | `الأجهزة المنزلية` | chips `تلفزيونات، قلاية هوائية، ماكينة قهوة، خلاطات، مكنسة كهربائية، غلاية مياه، تكييفات` + 10 cards. |
| 4712 | `الأكسسوارات` | chips `ساعات ذكية، سماعات، خاتم ذكي، شواحن وكابلات، باور بانك، مكبرات صوت، سماعات رأس` + 14 cards. |
| 5192 | `الهواتف الذكية` | chips by *use case/price*: `اقل من 9000 جنيه، للألعاب، تصوير، للترفيه، اختيار الخبراء` + 8 cards. |
| 5672 | Trade-in banner (582 px) | image "بدّل جهازك القديم واستلم بـ قيمة جهازك الحالي" + `معرفة المزيد` → `/trade-in`. |
| 6302 | `الأسئلة الشائعة` (512 px) | filter chips `الكل / الشحن / الضمان / التقسيط`, Radix accordion with 4 questions (`ما هي سياسات الإرجاع والاسترداد؟`, `كم تستغرق عملية الشحن؟`, `هل تأتي المنتجات مع ضمان؟`, `كيف يمكنني الدفع بالتقسيط من خلال شركة دبي فون بدون بطاقة ائتمان بنكية؟`) + a blue card `هل لديك أسئلة أخرى؟ … اتصل بنا`. |
| 6862 | `لماذا تختارنا؟` (694 px) | storefront photo + four USPs with icons: `نطابق اقل سعر` (price match), `0% فوائد — تقسيط من 6 شهور الي 36 شهر بدون فوائد`, `ضمان — إرجاع مجاني خلال 14 يوم … وفقًا لقانون حماية المستهلك`, `دعم — دعم فني من احد خبراء الماركة المتخصصين`. |

Other OBSERVED facts: `dir="rtl" lang="ar"`, no horizontal overflow at 1440 or 390, 348 images, section headings are 32 px semibold; every product block is a horizontal carousel (`data-slot="carousel-item"`), there is no "deals countdown", no "new arrivals" block as such (new arrivals are a chip inside best sellers and a `وصل حديثاً` badge on cards), and no app-download section other than the footer badges.
INFERRED: the homepage is CMS-driven ("cms-products", "بانر صوري", "شريحة ترويجية" are block type names) and the merchandising emphasis is installments/bank offers first, products second.

Mobile 390 (`gap-dubaiphone-home-top-mobile.png`): the same order; hero is a 236 px carousel; trust strip becomes a 3-icon boxed row; category tiles scroll in two rows; product carousels show ~2.2 cards per screen.

---

## 3. Category listing & search results

### 3.1 Category `/category/mobiles-all-2` — 1440 (`gap-dubaiphone-category-top-1440.png`, `gap-dubaiphone-category-filters-1440.png`, `gap-dubaiphone-category-bottom-1440.png`, `gap-dubaiphone-category-1440.png`)
- OBSERVED head: breadcrumb `الصفحة الرئيسية › الفئات › الموبايلات`; **no H1** on the page (title tag `أفضل الهواتف الذكية 2026 جميع الماركات العالمية | دبي فون مصر`); a horizontal **brand-logo chip carousel** (Apple, Infinix, OPPO, TECNO, realme, SAMSUNG, mi, vivo, NOTHING…); result count `121 عنصر`; sort trigger (combobox) labelled `ترتيب  السعر: من الأعلى للأقل` on the category and `ترتيب  الأحدث أولا` on search (options not captured — the click timed out twice).
- Layout: right **filter sidebar** (`تصفية حسب` + funnel icon, ~380 px) and a **4-column product grid** (cards 201×366). No grid/list toggle. No "applied filter" chips.
- **Filters** (Radix accordions, all open by default, with per-option counts, `عرض المزيد` to expand beyond 4 options): a standalone checkbox `شامل الهدية` (includes gift); `الفئة` (هونر 14, انفنكس 10, اوبو 9, ريلمي 9 …); `العلامة التجارية` (ابل 16, انفنكس 10, اوبو 9, تكنو 5 …); `السعر` (two inputs showing Arabic-Indic digits `٥٠٠ ج.م` / `١٧٦٬٠٠٠ ج.م` + a dual-handle slider, aria `Minimum`/`Maximum`, labels `أقل السعر` / `أعلي سعر`); `Internal` (storage: 256GB 60, 128MB, 1TB, 64GB …); `Ram` (3GB, 4GB, 16GB …). Facet names `Internal`, `Ram` are untranslated English. Search results additionally show `Display Type - Tablet` (Amoled 2). No colour, stock, rating or warranty facets. The checkboxes are Radix `button[role=checkbox]`.
- **Pagination = infinite scroll**: 40 cards on load, 60 after scrolling near the bottom, no page numbers, no "load more" button (`gap-dubaiphone-category.json → pagination.before/after`).
- **Product card** (`article.nf-product-card`, 201×366 on desktop, 168×269 at 390): white card, product image 125 px tall with `object-contain`, grey `#f7f7f7` lower block containing: title (`h3.dp-product-title`, 11 px, 2-line clamp, min-height 36 px), price (`font-manrope tabular-nums` bold `136,888` + `ج.م`), and a **"morph" status line** (`role=status aria-live=polite`) that *animates between two messages*: e.g. `سعر واحد للكاش و للتقسيط` ⇄ `دفع أمن مع Paymob` (default), or `خصم 20%` ⇄ `GOAL20` (coupon code), or `تريبل زيرو` ⇄ `حتي 24 شهر` with a valu logo, or `ضمان محلي و فاتورة ضريبية`. A **corner badge** `.dp-promo-badge` with an animated dot and sweep: `خصم 20%`, `وصل حديثاً`, `Exclusive`, `قريباً` (purple, replaces the price), `الطلب المسبق` (green pill). **No strikethrough old price anywhere** (prices are "one price for cash and installment"), no rating stars, no wishlist/compare/quick-add buttons on the card (hover reveals nothing — `gap-dubaiphone-category-cardhover-1440.png`), the whole card is one `<a>`. Card images are lazy-loaded `next/image`.
- OBSERVED oddities worth avoiding: header "كل الفئات" button, `Show All`, `Shop by category`, `Internal`, `Ram` untranslated; coming-soon cards have no price; the morph line hides the "one price" message half the time.

### 3.2 Category at 390 (`gap-dubaiphone-category-top-mobile.png`, `gap-dubaiphone-category-filter-mobile.png`, `gap-dubaiphone-category-mobile.png`)
- OBSERVED: breadcrumb, result line `121 نتيجة لـ الموبايلات`, a **sticky filter bar** (`sticky top-0 z-40`, 59 px) with chips `فلتر`, `الفئة`, `العلامة التجارية`, `Internal`, `Ram`, `السعر`, `ترتيب`; `تسوق بالماركة` logo row; **2-column grid**; the `فلتر` chip opens a bottom sheet `تصفية حسب` (×, scrollable facets with checkboxes, footer buttons `عرض 121` (blue) and `إعادة تعيين`). The morph line is clipped on narrow cards (`دفع أمن مع ymob…`).

### 3.3 Search results `/search-results?q=سامسونج` (`gap-dubaiphone-search-top-1440.png`, `gap-dubaiphone-search-1440.png`)
- OBSERVED: H1 `نتائج البحث عن "سامسونج"`, breadcrumb `الصفحة الرئيسية › نتائج البحث`, a smaller brand-logo row (SAMSUNG, Green Lion, belkin), `58 عنصر`, sort `ترتيب الأحدث أولا`, the same filter sidebar with counts (`الفئة`: حجز مسبق فولد 2, الكل 16, الموبايلات 25, تابلت 4; `العلامة التجارية`: بيلكن 1, جرين ليون 3, جينريك 4, سامسونج 50), 4-column grid of 16 cards then infinite scroll. The search term stays in the header input with a clear button. Title tag is English (`Search Results for "سامسونج" - Dubai Phone`).

---

## 4. Product page `/shop/samsung-galaxy-s26-ultra-dual-sim-256gb-12gb-ram-5g` (1440: `gap-dubaiphone-product-top-1440.png`, `gap-dubaiphone-product-1440.png` (4760 px tall), `gap-dubaiphone-product-color-1440.png`; 390: `gap-dubaiphone-product-top-mobile.png`, `gap-dubaiphone-product-scrolled-mobile.png`, `gap-dubaiphone-product-mobile.png`)

### 4.1 Gallery
- OBSERVED: breadcrumb `الرئيسية › المتجر › <full title>`. Main image 600×620 (a `<button aria-label="صور المنتج">` opening a lightbox — not opened), **thumbnail strip** of 10 items below it (80×80 buttons `View product image 1…10`, one of them `View product video 9` with a play dot), prev/next 40 px round arrows. On 390 the gallery is a swipeable carousel with dots and two toggle buttons `صور المنتج` / `فيديو`. No zoom-on-hover was observed (no magnifier element in the DOM); INFERRED: zoom only inside the lightbox.
- Switching colour **replaces the gallery** (black-3.jpg → blue-3.jpg, 10 → 9 thumbnails).

### 4.2 Buy box (right column on desktop, below the gallery on mobile)
OBSERVED, in order: discount tag `% خصم 10%` (top) + a floating `GOAL10` code pill; brand link `سامسونج`; H1 title; warranty line with Samsung logo `ضمان لمدة 12 شهرمن الوكيل المحلي` + `المزيد` (opens a dialog with the full warranty/exchange terms, service centre numbers and bit.ly links — `gap-dubaiphone-product-more-1440.png`); **price block**: `79,333 ج.م` big, next to it `أو 3,306 ج.م / شهرياً — قسط حتى 24 شهر`, and the link `تعرف على خطط الدفع` (opens a side sheet `خطط الدفع الشهرية — اختار خطة التقسيط المناسبة ليك` containing a table that was still a loading skeleton when captured — `gap-dubaiphone-product-plans-1440.png`); a bank card `ادفع 3,306 ج.م / الشهر مع Aman — 24 شهر, بدون مقدم, فوائد, مصاريف` with the أمان logo; a green coupon banner `في عروض الجول استخدم كود GOAL10 واحصل على خصم إضافي 10% — اعرف المزيد`; a loyalty line `إكسب ٧٬٩٣٣ نقاط و وفر أكتر — احسب` (opens the loyalty sheet, §4.5); **colour selector** `الألوان` as 56 px image swatches with aria `اختر لون Black / Sky Blue / Cobalt Violet` and `White, غير متوفر حالياً` (greyed, still clickable) — selection sets `?color=<id>` in the URL, the selected name (`Sky Blue`) appears in the sticky bar and cart; **no storage/RAM selector** — each storage/RAM combo is a separate product (the title carries "256 جيجا، 12 جيجا رام"); a stock-in-branch line `تحقق من توفر المنتج — احجز في أقرب فرع` (opens a sheet "الاستلام من المتجر — هذا المنتج متوفر في 28 متاجر" with governorate chips `الكل ٢٨ / القاهرة ١٤ / الجيزة ٧ / الاسكندرية ٤ / القليوبية ٢ / الغربية ١`, each branch card with address, available colours as chips, and an `احجز الآن` button — `gap-dubaiphone-product-branch-1440.png`); a **bundle box** `عرض خاص عند الشراء معًا` with a checkbox card `ضمان سنة إضافية – جلاكسي S26 الترا … ٣٬٦٥٠ ج.م` (extended warranty add-on "مدد ضمانك", powered by Raya); **availability box** `التوافر`: `التوصيل مع أرامكس — السبت، 7 نوفمبر — مجاني — القاهرة ▾` where the city is a combobox with a searchable popover (`ابحث عن مدينة…`) listing all 28 Egyptian governorates (`gap-dubaiphone-product-city-1440.png`); link `سياسة الإرجاع والاستبدال`; then `Qty` combobox (options `1`, `2` only — INFERRED: capped at 2 for phones) + `أضف إلى السلة` (blue) + `اشتري الآن` (outlined / green on mobile). A heart button `أضف إلى قائمة الأمنيات` sits at the top-left of the buy box (aria-pressed=false).
- The buy box uses a **sticky summary bar** once scrolled (`gap-dubaiphone-product-tab-1-1440.png` top: brand, title, selected colour, price and a compact `أضف إلى السلة`). On 390 the sticky element is a bottom bar with `أضف إلى السلة` + `اشتري الآن` (58 px) sitting above the bottom nav (`gap-dubaiphone-product-scrolled-mobile.png`).
- Not present: share buttons, Q&A, review stars/count, "compare", SKU, stock quantity, delivery cost table, old price. No visible stock-state text other than per-colour `غير متوفر حالياً` and card-level `قريباً`.

### 4.3 Cross-sell and content
- `قد يعجبك أيضاً` — 2 accessory cards (power bank 3,199, 45 W charger 1,899) using the same card component (`ضمان محلي و فاتورة ضريبية` morph line).
- **Tabs** (buttons, pill style, active = light blue): `الوصف`, `معلومات إضافية`, `محتويات العلبة`, `الاستبدال و الاسترجاع` (`gap-dubaiphone-product-tab-0…3-1440.png`). `الوصف` = marketing long-form: `نظرة عامة` summary (الكاميرا / الشاشة / المعالج / البطارية in bold) then four image+text blocks (`الكاميرا`, `الشاشة`, `المعالج`, `البطارية`) alternating sides on a light-blue background. `محتويات العلبة` = bulleted list (`Cable Tybe C`, `Metal Pin`, `User Manual`). **No specs table** was found in the DOM (0 `<table>` on the page; `معلومات إضافية` content was not distinguishable from the surrounding text in my extraction — INFERRED: a short key/value list or empty). No reviews tab.

### 4.4 Add to cart → mini cart (`gap-dubaiphone-product-addtocart-1440.png`)
- OBSERVED: clicking `أضف إلى السلة` does **not** navigate; a right-side sheet `سلة التسوق — لديك (1) عنصر في سلة التسوق الخاصة بك` slides in with the line item (thumbnail with a blue count badge, title, `Sky Blue`, `79,333 ج.م`, trash icon `إزالة المنتج`, qty combobox), `المجموع الفرعي 79,333 ج.م` and a full-width `المتابعة إلى الدفع الآمن` button; the header cart icon shows a red `1` badge. Clicking the header `السلة` button later timed out ("element is not visible") — INFERRED: the icon is hidden while the sheet overlay is open; not a real defect.

### 4.5 Login-gated actions
- OBSERVED: the wishlist heart redirects a guest to `/login?next=/shop/<slug>?color=…` (`gap-dubaiphone-product-wishlist-1440.png` = `gap-dubaiphone-product-variant-1440.png`). The loyalty sheet `نقاط الولاء` (`gap-dubaiphone-product-points-1440.png`) explains "تُضاف النقاط تلقائيًا بعد 14 يومًا من الشراء", has a phone field `تحقق من رصيد نقاطك`, partner logos (Galaxy, Abu Auf, NOLA …), a conversion table `100 ج.م = ١٬٠٠٠ نقاط / 200 = ٢٬٠٠٠ / 300 = ٣٬٠٠٠` and long terms (`الشروط و الأحكام`). Mixed English copy inside (`Check your loyalty points balance…`).

---

## 5. Cart `/cart` (`gap-dubaiphone-cart-top-1440.png`, `gap-dubaiphone-cart-1440.png`; empty state: first-run `gap-dubaiphone-cart.json` text and the English screenshot described below)

- OBSERVED with one item: breadcrumb, H1 `سلة التسوق`, subtitle `لديك عناصر في سلة التسوق الخاصة بك` (count missing in the sentence), line item (image with count badge, **English product name** `Samsung Galaxy S26 Ultra Dual SIM - 256GB, 12GB RAM 5G` although the PDP title was Arabic, colour `Sky Blue`, price, `الكمية 1 ▾` combobox, trash icon), `← مواصلة التسوق` (→ `/category/all`), and a right card `ملخص الطلب` (item row with `1x`, `المجموع 79,333 ج.م`, `الاجمالي (الضرائب مدفوعة) 79,333 ج.م`, `المتابعة إلى الدفع الآمن` → `/checkout`).
- **Not present on the cart page**: coupon field (it lives in checkout), shipping estimate, cross-sells/upsells, gift wrap, notes, save-for-later. Quantity uses a select, not +/- buttons (so my +/- probe found nothing).
- **Empty state** (seen after the login redirect switched the session to English): illustration + `Your Cart is Empty` / `You haven't added any products to your cart yet…` + `Browse Products` → `/en/category/all`. INFERRED: the Arabic equivalent exists; not captured because the empty cart was only reached in an English session.
- Language note (OBSERVED): visiting `/login` switched the whole session to English (`/en/...` links, English header `Authorized Reseller / Fast dilevery with Aramex / one price cash and installment`, typo "dilevery"), i.e. the login page is **English-only** and it sets the locale cookie.

---

## 6. Checkout `/checkout` (`gap-dubaiphone-checkout-top-1440.png`, `gap-dubaiphone-checkout-1440.png`)

- OBSERVED: reached by `المتابعة إلى الدفع الآمن`; **guest checkout is the default** (no login wall, no "guest" choice needed). Dedicated minimal header: language + phone on one side, logo centred, three trust icons on the other (`Local warranty and tax invoice`, `Delivery By aramex`, `Secure pay paymob` — in English even in the Arabic session). Title tag `التوصيل - دبي فون`, H1 `الدفع`.
- **Single page, three numbered steps** in one column plus an order-summary card: `1 اختر طريقة الشحن` (only `توصيل إلى المنزل` radio, pre-selected — no pickup option here despite the branch-reservation sheet on the PDP); `2 عنوان الشحن` with fields `الاسم الأول` (placeholder `أدخل اسمك الأول`), `الاسم الأخير`, `رقم الهاتف` (+2 flag prefix, `autocomplete=tel`), `البريد الإلكتروني` (`you@example.com`), `المحافظة` (combobox, showed `جاري تحميل المحافظات...` disabled for the whole capture window), `المدينة` (`اختر مدينتك`, disabled until governorate), `تفاصيل العنوان` (`رقم المبنى، رقم الطابق، رقم الشقة`), `ملاحظات (اختياري)` (`أضف تعليمات التوصيل أو طلبات خاصة`), checkbox `إنشاء حساب`; `3 طريقة الدفع` — rendered as a **loading skeleton** during the capture (two grey bars), so the actual gateway list (INFERRED from site-wide branding: Paymob card payments, valu/Souhoola/Aman/Contact/Halan BNPL, Fawry, possibly COD) could not be read; a final full-width `المتابعة للدفع` button.
- Order summary card: skeleton rows, a **coupon field** `كود الخصم` + `تطبيق` (disabled until text), totals skeleton. No order review step, no address book, no map picker, no delivery slot.
- Nothing was typed; I stopped here.

---

## 7. Account / login (`gap-dubaiphone-product-variant-1440.png` = login page; `/signup` not loaded)

- OBSERVED `/login?next=…`: **English-only** page with the minimal checkout-style header; H1 `Log in`, `Log into your account and enjoy a faster checkout.`; segmented toggle `Phone | Email`; `Phone number` with `+2` flag prefix and placeholder `01XXXXXXXXX`; `Password` with show/hide eye; `Forgot password?`; blue `Log In`; `Or`; **social login** `Continue with Google` and `Continue with Facebook`; `Don't have an account? Sign up` → `/signup`; right side a hero image. Registration is open (link present, page not visited). The mobile `المزيد` sheet also exposes `/account/wishlist`.
- INFERRED: the account area (`/account/...`) is OTP/phone-centric (phone first, Egyptian prefix) — consistent with the order-tracking page using only a phone number.

---

## 8. Support entry points

### 8.1 Branches `/store-locator` (`gap-dubaiphone-storelocator-top-1440.png`, `-1440.png`)
- OBSERVED: H1 `فروعنا | دبي فون` (title tag leaked into H1), heading `متاجرنا — اعثر على أقرب متاجر دبي فون`, governorate filter pills `الكل / القاهرة / الجيزة / الاسكندرية / الغربية / القليوبية`, a 3-column grid of ~30 branch cards each with a storefront photo, name (`ألف مسكن - شارع جسر السويس`), address, `اتصال` (`tel:15254` — the central number, not a branch number) and `الاتجاهات` (Google Maps short links or `maps.google.com/?q=lat,lng`). **No embedded map, no opening hours.**

### 8.2 Order tracking `/order-tracking` (`gap-dubaiphone-ordertracking-top-1440.png`, `-1440.png`)
- OBSERVED: breadcrumb `الصفحة الرئيسية › Order Tracking` (untranslated crumb), illustration showing Aramex + Bosta logos, H1 `تتبع طلبك — أدخل رقم الهاتف لمعرفة حالة الطلب.`, a single `رقم الهاتف *` field with `+2` prefix and a disabled `تتبع الطلب` button (enables on input — not tested). Below: a second form `إرسال طلب بخصوص شحنتك` (`الأسم*`, `الايميل*`, `رقم الموبايل*`, `رقم الطلب*`, `ملاحظات*` textarea `اشرح اكتر عن طلبك`, `ارسال`). Not submitted.

### 8.3 Help centre `/support` (`gap-dubaiphone-support-top-1440.png`, `-1440.png`, `gap-dubaiphone-support-faq-1440.png`)
- OBSERVED: hero `مركز المساعدة — الصيانة، والطلبات، والضمان، وكل ما تحتاجه بين ذلك.` with a photo of three support agents; `كيف يمكننا مساعدتك؟` 6 tiles: `تتبع الطلبات` (`/order-tracking`), `استبدال جهازك القديم` (`/trade-in`), `مطابقة السعر` (`/price-match`), `الاستبدال والاسترجاع` (`/returns-and-refunds`), `الصيانة` (`/maintenance-tracking`), `برنامج النقاط` (`/dubaiphone-membership-points`); a feedback form `شاركنا ملاحظاتك` (name, mobile with the note `we can't help you, if your mobile number is not the same with order`, email, order number, reason select — `السعر، العروض، المنتجات، سرعة الخدمة، تعامل الموظف، الأسترجاع، الفواتير، مشكلة في فرع، وضوح المعلومات، اخرى` — message, `Submit`); then `Frequently Asked Questions` (English heading) with 12 accordion questions (tracking, delivery stages, delays, return window, opened products, defects, maintenance, points, installment options, refunds). Mixed-language labels again (`Select...`, `Submit`, `Enter your message`).
- Live chat: **WhatsApp only** (`wa.me/20215254`) via the floating button, footer `الدردشة المباشرة`, mobile bottom-nav `اسألنا`, and `الدعم عبر الدردشة` in the `المزيد` sheet. Phone `15254` appears in header, footer, every branch card and the `المزيد` sheet. Email: none visible. Contact page `/contact-us` linked but not loaded.

---

## 9. Cross-cutting observations (OBSERVED unless noted)

- **Currency & numerals**: prices as Western digits with thousands separators + `ج.م` (`79,333 ج.م`), but the price-filter inputs, the bundle price and the loyalty sheet use Arabic-Indic digits (`٣٬٦٥٠ ج.م`, `٧٬٩٣٣ نقاط`) — inconsistent.
- **Bilingual leakage**: `Shop by category`, `Show All`, `Internal`, `Ram`, `Order Tracking`, `Frequently Asked Questions`, `Submit`, `Select...`, `Exclusive`, English product name in the cart, English-only login and English checkout trust icons. A reusable starter should be stricter than the reference.
- **Fonts**: Arabic body text uses a Tajawal/Almarai-like UI face (`font-almarai` class on badges), prices use Manrope (`font-manrope tabular-nums`).
- **Colour system**: primary blue `#2B7AB9` (buttons, links, chips), red `#E50046`-ish for `القطعة الأخيرة` and prices in suggestions, green for `الطلب المسبق`/`اشتري الآن` on mobile, purple for `قريباً`, light grey `#f7f7f7` card bodies, dark-blue footer with a curved white shape.
- **Performance/UX**: no horizontal overflow at either width; homepage 8185 px tall at 1440 with 78 cards in carousels; every card badge runs a perpetual CSS animation (`animate-state-tag-sweep`, `animate-state-tag-ping`) and the morph line swaps every few seconds — visually busy.
- **Accessibility**: good aria on gallery/colour buttons (`اختر لون Black`, `View product image 3`), `role=status aria-live=polite` on the morph line (INFERRED: this will spam screen readers), Radix dialogs with `إغلاق` buttons.
- **Stock / availability model**: no stock counts; colour-level availability text; per-branch availability sheet; `قريباً` and `حجز مسبق` states on cards; delivery date promise per governorate (`السبت، 7 نوفمبر — مجاني`).

---

## 10. Feature triage for the نَبْضة starter

### A. Plausible for a reusable Arabic electronics starter (generic, buildable with WooCommerce + theme code, no external contract)
1. Sticky single-row header: logo · search with category-scope select · branches/contact link · cart with count badge · login · phone · language switch. (Current theme can keep its header; add the phone/`tel:` link and a count badge.)
2. Click-to-open text mega menu per top-level category (two columns: sub-categories + brands) and a `الماركات` panel — plain links, no imagery. WooCommerce product categories + a "brand" taxonomy (or product attribute) are enough.
3. Search suggestions overlay (result count, `عرض الكل`, thumbnail + title + price rows, `قريباً` for unpurchasable items) and a dedicated results page with the same filters as categories; 3-character minimum on mobile.
4. Rotating top promo strip with linked image slides (generic "announcement bar" — content is business-specific but the mechanism is generic).
5. Trust strip with 3 USP tiles (`ضمان محلي وفاتورة ضريبية`, `شحن سريع`, `بائع معتمد …`) — editable text/icons; must stay honest (demo labels).
6. Homepage building blocks as reusable shortcodes/blocks: hero carousel, circular category tiles, "best sellers" with chip tabs, per-category product carousels with sub-category chips, brand logo row, image banner, FAQ accordion with filter chips, "why choose us" 4-USP block.
7. Product card: image area + grey info block, 2-line clamped title, bold tabular price with currency, corner state badge (`خصم 20%` / `وصل حديثاً` / `قريباً` / `حجز مسبق`), one short benefit line (static, not animated). Add wishlist/quick-add only if the starter wants them (reference has none).
8. Category page: breadcrumb, result count, sort select, right filter sidebar with accordions and counts (category, brand, price slider with min/max inputs, storage, RAM — i.e. attribute facets), `عرض المزيد` per facet, 4-column grid, infinite scroll or classic pagination; mobile sticky chip bar + bottom-sheet filters with `عرض N` / `إعادة تعيين`.
9. Product page skeleton: breadcrumb, gallery with thumbnail strip + lightbox + optional video thumb, brand link, warranty line with "more" dialog, big price, image colour swatches that change the gallery and the URL (variable product with colour attribute — نَبْضة product 23 already has أزرق/أسود), storage as separate products or as a second attribute, availability box with city selector and delivery estimate (generic shipping-zone based), qty + `أضف إلى السلة` + `اشتري الآن`, sticky mini buy bar on scroll (desktop top bar / mobile bottom bar), cross-sell carousel `قد يعجبك أيضاً`, tabs `الوصف / معلومات إضافية / محتويات العلبة / الاستبدال و الاسترجاع` (WooCommerce tabs map directly; "box contents" is a custom field).
10. Slide-in mini cart on add-to-cart (count badge, line item with colour, subtotal, checkout CTA) and a cart page with order-summary card, qty select/stepper, remove, `مواصلة التسوق`, empty state with illustration + CTA.
11. One-page checkout with numbered sections (shipping method → address → payment), phone with `+2` prefix, governorate → city dependent selects, address details + notes, `إنشاء حساب` checkbox, coupon in the summary card, minimal trust header and reduced footer, guest checkout by default. WooCommerce classic checkout can be styled to this; the COD "دفع تجريبي" gateway fills step 3.
12. Login/register page with phone-or-email toggle, password show/hide, forgot link, social-login *placeholders* (only if a real provider is configured — otherwise omit), sign-up link; **must be Arabic** (reference's English-only login is a gap).
13. Support pages: help centre with service tiles + FAQ accordion; branches page (filter pills + cards with address, phone, directions link — editable CPT/ACF or a simple page); order tracking by phone/order number (WooCommerce order lookup / my-account orders); WhatsApp floating button + `tel:` links (configurable numbers); footer with link columns, app badges (optional), social icons, copyright — all rebrandable.
14. Mobile bottom navigation bar (home / shop sheet / chat / cart / more sheet) instead of a hamburger — a strong, generic mobile pattern.
15. Hygiene lessons: keep every UI string Arabic (no `Show All`/`Internal`/`Ram`), use one numeral system, never leak CMS labels into `<h1>` (`شريحة ترويجية`, `cms-products`), show the actual item count in the cart subtitle.

### B. Business-specific / external-service features (document, do not fabricate)
1. **Installment & BNPL ecosystem**: valu, Souhoola, Aman, Contact, Halan, bank offers (NBE, QNB, Banque Misr, EIB, Crédit Agricole), "تريبل زيرو", monthly-price lines on cards and PDP, `تعرف على خطط الدفع` sheet, `/installment` page, campaign codes (`GOAL10/15/20`). Requires gateway contracts; the starter may at most include a *generic, clearly-labelled demo* "installment info" slot that is off by default.
2. **Payment gateway branding**: Paymob secure-pay badge, Fawry — requires real integration.
3. **Loyalty programme** (`نقاط الولاء`, points calculator, partner brands, conversion table, `/dubaiphone-membership-points`).
4. **Branch network features**: per-branch stock, `احجز في أقرب فرع` reservation sheet with colour availability, branch photos, 28-store locator — only meaningful for a multi-branch retailer; a generic "branches" page is fine, live stock is not.
5. **Trade-in / buy-back** (`/trade-in`, homepage banner, help-centre tile).
6. **Price-match guarantee** (`/price-match`, `نطابق اقل سعر`).
7. **Extended warranty add-on** (Raya-powered `مدد ضمانك` bundle checkbox) and manufacturer service-centre dialogs.
8. **Pre-order / coming-soon merchandising** (`حجز مسبق`, `قريباً`, "موسم الإطلاقات") — generic badges are fine, but the business process is not.
9. **Corporate/B2B solutions** (`/b2b`), gift vouchers (`/e-voucher`), careers, maintenance tracking (`/maintenance-tracking`), native apps (App Store / Google Play), Aramex/Bosta delivery promises with dates, governorate-specific free delivery, Authorised Apple Reseller claim.
10. **Analytics/marketing stack**: GTM, Clarity, Meta pixel, Yango ads, Sentry — site-owner decisions, not starter features.
11. **Phone/OTP-centric accounts and social login** (Google/Facebook) — need OAuth credentials; keep as optional, off by default.

### C. Gaps in the reference worth *not* copying
English-only login, mixed-language labels, English product name in the cart, no specs table, no reviews/ratings/Q&A, no old-price/strike-through (fine for their "one price" policy but WooCommerce sale prices are expected in a starter), heavy perpetual animations on every card, loading skeletons that never resolved for payment methods/governorates during a ~4 s window, `href="#"` trust icons, central phone number on every branch card, no newsletter.
