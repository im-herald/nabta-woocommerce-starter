# Reference retailer exploration — Raya Shop (https://www.rayashop.com/ar)

Inspection date: 2026-11-03 (≈17:20–17:40 local, Africa/Cairo). Inspector: Claude (functional-exploration subagent).
Purpose: observe how a large Egyptian Arabic-RTL electronics/appliance retailer structures its storefront so the نَبْضة WooCommerce starter can borrow *reusable* patterns and consciously skip business-specific ones.

Evidence lives in `D:\local-sites\store-demo-1\tools\browser\out\` (screenshots `gap-raya-*.png`, extracted DOM data `gap-raya-*.json`, saved homepage HTML `gap-raya-home.html`, step log `gap-raya-log.txt`). Scripts are in `D:\local-sites\store-demo-1\tools\browser\scripts\`: `gap-raya-lib.mjs` (shared helpers), `gap-raya-home.mjs`, `gap-raya-category.mjs`, `gap-raya-product.mjs`, `gap-raya-product2.mjs`, `gap-raya-checkout.mjs`, `gap-raya-guest.mjs`, `gap-raya-support.mjs` (written, **not run** — see §0).

Tagging convention: **OBSERVED** = read from the rendered DOM / screenshot / JSON; **INFERRED** = my interpretation. Arabic strings are quoted verbatim (including the site's own spelling slips such as `الحاله`, `اتقييمات`, `المتابعه`).

---

## 0. Method, limits and honesty notes

- Browser: the local harness (`tools/browser/run.mjs`, headed Chrome 156 with `--no-proxy-server`, locale `ar-EG`, 1440×900 and iPhone 13 emulation 390×844 @2x). The site did **not** block automation or the iPhone UA; everything rendered styled. Third-party beacons fail as expected (`www.google.com ERR_ABORTED`, `bat.bing.com` COEP block, `7s-…ecs.us-west-1.on.aws`, `ps.eyeota.net` timeout) — none affect the page.
- Nothing was submitted: no account, no personal data, no payment data, no order. State-changing actions were limited to: adding one in-stock item to the cart (three times, in three separate throw-away browser contexts), changing its quantity 1→2→1, and pressing the cart's `الشراء مباشرة` / login page's `استمرار بدون حساب` buttons to reach the **guest address form**, where I stopped (no field was typed into). The search box was used once (typed `ايفون`, pressed Enter).
- **Page loads: 22** (16 full `load()` navigations in `gap-raya-log.txt` + search submit, one accidental navigation to `/ar/zero-interest-zero-down-payment` and its `goBack`, the direct `/ar/checkout` attempt in the first product run, the `الشراء مباشرة` click → login, the guest click → `/checkout/shipping`). This is slightly above the 12–20 target because (a) the first product chosen (`samsung-galaxy-a17`) turned out to be out of stock, so a second in-stock product run was needed, (b) my first add-to-cart regex missed the real label `أضف للعربة`, and (c) a cart is cookie-bound, so each new context had to re-add the item. Waits of 4–8 s were inserted between loads. To stay near budget I **skipped** the standalone `/ar/login`, `/ar/contact`, `/ar/stores`, `/ar/faqs` pages and a mobile login capture; support entry points are documented from the footer/PDP/schema.org data instead.
- Things I could not capture: checkout **step 2 (`معلومات الدفع`, payment methods)** — it requires a filled address/OTP first; related/recommended products on the PDP (a skeleton loader at the bottom of the page never resolved during the capture window — see §4.9); the contents of the filter accordions (all collapsed by default, not expanded); the hover state of the `الماركات` column; the installment calculator's `تقسيط البنوك` and `اشتر الآن وادفع لاحقاً` tabs (only the default `تقسيطي` tab was read). Two earlier screenshots were overwritten by later runs (the **empty-cart** state and the **`Server error`** page); their text is preserved in `gap-raya-product-desktop.json` (`cart.cart.bodyText`, `checkout.title`).
- **Cart anomaly (OBSERVED, not explained):** in the second product run (`gap-raya-product2-desktop.json` → `cart.cart.mainText`) a brand-new browser context (temporary profile, no cookies) that had *not* added anything opened `/ar/cart` and found `لديك منتج واحد في عربة التسوق — عربة جولف ويند زد ستاندرد ، 4 مقاعد، ازرق — 651,700 ج م` (a golf cart). The first and third runs with the same procedure got an empty cart / only the item I added. INFERRED: a server-side guest-cart identifier collision or a stale cart being re-attached; worth noting only as a reminder that guest-cart tokens must be unguessable and per-session (WooCommerce's `wp_woocommerce_session_*` cookie already is).
- Platform (INFERRED from DOM/URLs): a **Nuxt 2 / Vue 2** storefront (`data-v-*` attributes, `/_nuxt/*.js`, the 500 page footer says `Nuxt`, Tailwind utility classes) on a **Magento 2** backend (`prod-fastly.rayashop.com/media/catalog/product/cache/<hash>/...` image URLs, hidden checkout radios named `shippingMethod_tablerate` and `shippingMethod_amstorepickup` = Magento table-rate shipping + Amasty Store Pickup). Images served by Fastly with `?format=webp&width=`. Fonts loaded: `GE_SS_Two` (Arabic), `Inter`. Marketing/analytics scripts OBSERVED: Google Tag Manager (`GTM-P294NP`), Meta Pixel, TikTok Pixel, Microsoft Clarity, Bing UET, AdRoll, Criteo, WebEngage (push notifications: the browser's "wants to start sending you push notifications" prompt appears on every page), Cloudflare Insights, `content.24ttl.stream` widget (rich product content syndication; logs `Error: Manifest not found` on PDPs), Google Identity Services (login). Console warnings on every page: `[Meta Pixel] Invalid parameter format for currency`, several `[TikTok Pixel] Invalid Event Name Format`. No Tawk/Crisp/Intercom/Zendesk widget iframe was observed (the word "intercom" appears in the HTML, but no Intercom launcher/iframe exists).
- Desktop homepage metrics (OBSERVED in `gap-raya-home-desktop.json`): 129 images, **5 broken images**, `overflowX: true` (document scrollWidth > clientWidth at 1440 — INFERRED: the hidden-scrollbar brand strip `overflow-x-auto hide-scrollbar` or the fixed promo popup), full-page height 5862 px. Mobile: 130 images, 2 broken, no horizontal overflow, 5865 px tall.

---

## 1. Global chrome (header, promo strip, popups, footer)

### 1.1 Header — desktop 1440 (`gap-raya-home-top-1440.png`, `gap-raya-category-top-1440.png`)
OBSERVED (`header.main-navigation`, `position: fixed; top:0; z-index:30`, 120 px tall, solid brand-blue background):
1. **Top bar (y≈22–60):** logo `RAYA` (right, `aria-label="الرئيسية"` → `/ar`); a centred **search bar** 537 px wide, white pill, `input[aria-label="Search Products"]` (`type=text`, no `name`, no `form`, no autocomplete attribute) with a **rotating placeholder** (`ابحث عن حبوب قهوة`, `ابحث عن سخان كهرباء`, `ابحث عن مبر…`, `ابحث عن تكييف شارب 1.5 حصا`) and a round **yellow** magnifier button (`aria-label="بحث"`); then `English` with a globe icon (→ `/en`), `تسجيل الدخول` (→ `/ar/login`, user text only, no icon), and the **cart icon** (`aria-label="سلة المشتريات"`, → `/ar/cart`) which grows a small yellow **count badge** (`1`, `2`) after adding.
2. **Category row (y≈88):** plain text links, one line at 1440: `عروض البلاك فرايداي` (yellow, with a % badge icon, → `/ar/black-friday`), `موبايل وتابلت` (`/ar/mobiles-and-tablets`), `تلفزيونات` (`/ar/televisions-and-receivers`), `أجهزة كبيرة` (`/ar/large-appliances`), `أجهزة صغيرة` (`/ar/small-appliances`), `أجهزة المطبخ` (`/ar/kitchen-appliances`), `كمبيوتر` (`/ar/laptops-pcs`), `الصحة والجمال` (`/ar/health-and-beauty`), `إلكترونيات` (`/ar/electronics`), `ادوات المنزل` (`/ar/home`), `عروض تقسيطي` (yellow, → `/ar/zero-interest-zero-down-payment`). The active section gets a yellow underline (`gap-raya-product-installments-1440.png` shows `عروض تقسيطي` underlined).
3. **No** wishlist icon, **no** compare icon, **no** account dropdown, **no** phone number and **no** branch locator in the header (those live in the footer / homepage quick links).
4. Checkout and login pages switch to a **reduced header**: `عملية الدفع الآمنة` + lock icon (right), centred logo, `English`, `خدمة العملاء ١٩٩٠٠` with phone icon (left) — `gap-raya-checkout-top-1440.png`, `gap-raya-checkout-guest-top-1440.png`.

### 1.2 Mega menu (`gap-raya-home-megamenu-1440.png`, `gap-raya-home-desktop.json → megaMenu`)
- OBSERVED: **hover** on `موبايل وتابلت` opens a full-width white panel (1425×390, `absolute … bg-primary-300 … z-10 pb-8`, rounded bottom corners) directly under the header. Columns, right-to-left: `موبايلات` (→ `/ar/smartphones`; children `موبايل سامسونج` `/ar/mobile-samsung`, `موبايل ايفون` `/ar/mobile-apple`, `موبايل أوبو`, `هونر`, `موبايل انفينكس`, `موبايل فيفو`, `موبايل شاومي`, `موبايل ريلمي`, `موبايل هواوي`), `إكسسوارات موبايل` (`سماعات الرأس و الأيربودز`, `الساعات الذكية`, `شواحن ومحولات`, `باور بانك`, `جرابات وحافظات`), `تابلت` (`ايباد`, `هواوي ميت باد`, `تابلت لينوفو`, `تابلت سامسونج`, `تابلت شاومي`), `موبايلات مجددة` (`/ar/refurbished-phones`), `الماركات` (four **brand logos**: Apple, Xiaomi, Samsung, OPPO), a **promo image tile** on the far left (iPad photo), and a bottom link `تسوق جميع موبايل وتابلت` with a chevron. 43 links, 5 images.
- Each child label is rendered twice in the DOM (a `<li>` text and the nested `<a>`), harmless. Link URLs are flat slugs (`/ar/mobile-samsung`), not nested paths.

### 1.3 Search (`gap-raya-search-focus-1440.png`, `gap-raya-search-suggest-1440.png`, `gap-raya-search-top-1440.png`, `gap-raya-search-1440.png`)
- OBSERVED: focusing the box only moves the yellow button text to `بحث` (no recent-searches panel: `afterFocus: []`). Typing `ايفون` opens a white **suggestion dropdown** attached to the search bar (≈600×540 px, rounded) listing **5 product rows** (60 px thumbnail + full product name, no price, no category, no "view all", no result count). The input shows a clear `×`. Results came back ≈1–4 s after typing.
- Enter navigates to `/ar/search/ايفون?search=ايفون&sid=<timestamp>`. Results page: H1 `نتائج البحث`, the query echoed below it as `"ل ايفون"` (OBSERVED verbatim — INFERRED: the template is `نتائج البحث لـ "…"` with the lam detached), `245 منتج`, sidebar facets `تسوق حسب`: `السعر`, `نوع المنتج`, `البراند`, `تسوق حسب البائع`, `عروض التقسيط`, `الحاله`, `الفئة`; sort defaults to `ترتيب الصلة` (relevance) instead of `Position`; same grid/list toggle and `تحميل المزيد` pager (`40 من 245` after one load). **Relevance is weak**: rows 2–4 and the whole second row are screen protectors (`شاشة حماية …`) from `منتج من متجر شريك`, ranked above iPhones themselves (`gap-raya-search-1440.png`).

### 1.4 Promo overlays and floating elements
- OBSERVED on every desktop/mobile page: a **fixed promo popup** bottom-right (valu × Black Friday creative, ≈330×200 at 1440; ≈700×400 device px on mobile where it covers most of the viewport) with a round `×` close button; a **browser push-notification permission prompt** (WebEngage) bottom-left; a fixed **`جرب حظك`** ("try your luck") gamification dock (`GameHomeButtonsDock vue-portal-target`, `position: fixed; z-index 20`, 154×48, bottom-left) on home/category/product pages. INFERRED: the promo popup + push prompt + lucky-draw dock together occupy a large share of the first mobile viewport (`gap-raya-home-top-mobile.png`).
- A round **chat-bubble button** sits just above the footer (`<a class="-top-8 right-10 lg:right-8 absolute z-10 …">`, i.e. **absolutely** positioned at the footer top edge, not fixed) and links to WhatsApp `https://api.whatsapp.com/send?phone=201110119900&text=أهلاً راية` (visible bottom-left in `gap-raya-category-1440.png`, `gap-raya-cart-top-1440.png`).
- Mobile (`gap-raya-home-top-mobile.png`): the fixed header is **206 px** tall because it includes a dismissible **app-install banner** (`حمل الأبلكيشن واحصل علي 10% خصم اضافي بحد اقصي 100 جنية`, blue `تحميل` button → `https://rayashopapp.page.link/appstore`, `×` `aria-label="close banner"`), then logo / cart icon / hamburger (`title="Open Menu"`), then the full-width search pill. **No bottom navigation bar.**
- Mobile hamburger (`gap-raya-home-menu-mobile.png`): a full-screen white sheet (`nav.bg-primary-300 … z-40`): logo + boxed `×`, a centred `تسجيل الدخول` link, then the category list as rows with a **product thumbnail on the right**, label, and a chevron on the left (`عروض البلاك فرايداي` with a red % icon, `موبايل وتابلت`, `تلفزيونات`, `أجهزة كبيرة`, `أجهزة صغيرة`, `أجهزة المطبخ`, `كمبيوتر`, `الصحة والجمال`, `إلكترونيات`, `ادوات المنزل`, `عروض تقسيطي`), and `تغيير اللغة English` at the bottom. Sub-levels were not opened.

### 1.5 Footer (`gap-raya-home-1440.png` bottom, `gap-raya-cart-top-1440.png`, `gap-raya-category-desktop.json → plp.footerInfo`)
OBSERVED: brand-blue footer with rounded top corners. Four link columns + newsletter:
- `عن الشركة`: `من نحن؟` (`/ar/about`), `بيع على راية` (`/ar/sell-on-raya` — marketplace seller onboarding), `الفروع` (`/ar/stores`).
- `خدمة العملاء`: `طلب/تتبع الصيانة` (`/ar/request-maintenance`), `الأسئلة الشائعة` (`/ar/faqs`), `لايف شات` (→ the WhatsApp link above), `تواصل معنا` (`/ar/contact`), `اتصل بـ 19900` (`tel:19900`).
- `المزيد`: `عروض تقسيطي`, `الشروط و الأحكام` (`/ar/terms`), `شروط و أحكام تقسيطي` (`/ar/installments`), `سياسة الخصوصية` (`/ar/privacy`), `سياسة الاستبدال والاسترجاع` (`/ar/cms/return-exchange-policy`).
- `سجل للنشرة` / `اشترك لمعرفة أخر العروض`: an **email newsletter form** (`input#newsletter_email[type=email]`, placeholder `E-mail (ex@gmail.com)`, `aria-label="Email Address"`, round submit button `aria-label="Send Email"`).
- Bottom row: app badges `App Store` (`apps.apple.com/us/app/rayashop/id1436139499`), `Google Play` (`com.rayashop.store`), `App Gallery` (Huawei `C101273911`); social icons Instagram (`rayashop.official`), Facebook (`RayaShopOfficial`), LinkedIn, WhatsApp; payment logos **valu, Mastercard, Visa**; copyright `© 2026 - راية شوب | جميع الحقوق محفوظة`. No TikTok/YouTube/X links.
- Checkout/login pages use a **one-line footer**: `سيتم تعامل مع المعلومات الشخصية التي تعطيناها بواسطة سياسة الخصوصية الخاصة بنا` (privacy link only).
- Schema.org `Organization` JSON-LD (OBSERVED in `gap-raya-product-desktop.json → pdp.ld`): `contactPoint.telephone "19900"`, `areaServed EG`, `availableLanguage ["ar","en"]`, opening hours, and a description mentioning `"Takseety," Raya's direct installment program … approval within 30 minutes … credit limits of up to 500,000 EGP … in-store pickup within 30 minutes … more than 60 branches`.

---

## 2. Homepage (`gap-raya-home-1440.png` 1436×5862; `gap-raya-home-mobile.png` 780×11730)

OBSERVED section order (desktop `top` px from `gap-raya-home-desktop.json → sections/headings`), H1 = `راية شوب | سوق الأجهزة المنزلية والإلكترونيات والموبايلات في مصر` (visually hidden / small, top 119):

| top | section | what it contains |
|---|---|---|
| 152 | **Quick-link tiles** (3) | light-blue pills with icons: `اقساط` (with the `تقسيطي by RAYA` logo, → `/ar/guest-installments`), `الاستلام من الفرع` (shop icon, → `/ar/pickup-from-store`), `الصيانة` (wrench, → `/ar/request-maintenance`). Mobile: same three as a 3-up row. |
| 232 | **Free-shipping strip** | full-width blue image banner `شحن … مجاني` with truck illustration, link `aria-label="navigate to /free-shipping"` → `/ar/free-shipping`. |
| ~310 | **Hero slider** | 1206×300 image carousel, 10 dots, round prev/next arrows outside the frame (`SliderNavArrows__btn`), slides are BNPL/bank offers (Souhoola `0% مقدم 0% فوائد 0% مصاريف حتى 36 شهر`, a `24 شهر` washer slide, Samsung Galaxy Z Fold8 on mobile) with an `اشتري الآن` underlined link. |
| ~640 | **Category icon carousel** | 8 visible round-ish product-image tiles with labels (`تابلت`, `تلفزيونات`, `أجهزة كبيرة`, `أجهزة صغيرة`, `أجهزة المطبخ`, `كمبيوتر`, `الصحة والجمال`, `الكترونيات`…), Swiper with arrows (`categories-swiper-button-prev/next`). |
| 805 | **`الأكثر مبيعاً`** | centred H2, a carousel of ~15 product cards (4 visible, arrows), then an outlined pill button `استكشف الأكثر مبيعاً` → `/ar/best-seller`. |
| 1423 | **Brand "best seller" tiles** | 6 dark rounded tiles `الأكثر مبيعاً من TORNADO / LG / TOSHIBA / FRESH / SOKANY / SAMSUNG` → `/ar/<brand>-best-seller`. |
| 1671 | **`خصم 30% علي الفائدة`** | product carousel (installment-interest promo) + button `خصم 30% مع تقسيطي`. |
| 2289 | **`متاح الآن في راية`** | 7 yellow/blue "new category" tiles with product cut-outs: `Renewed` (`/ar/refurbished-laptops`), `Security Cameras`, `Dental Care`, `sewing machine`, `sports`, `Power Tools`, `Food Steamers` (alt texts are English). |
| 2601 | **`أفضل العروض`** with tabs | a `role=tablist` (`aria-label="فئات أفضل العروض"`): `سخانات` (selected) · `غسالات ملابس` · `ثلاجات` · `محضرات الطعام` · `إكسسوارات موبايل`; a product carousel per tab; button `استكشف العروض`. |
| 3295 | **`ركن القهوة`** (brand/theme corner) | wide `COFFEE CORNER — لكل اللي بيحبوا القهوة` banner, then 9 icon chips (`أقوى العروض` `/ar/hot-deals`, `ماكينات القهوة`, `كبسولات القهوة`, `بن مطحون`, `قهوة فورية`, `قهوة تركي`, `منظمات القهوة`, `أكواب القهوة`, `عروض مجمعة` `/ar/bundle-save`) and `استكشف ركن القهوة` → `/ar/coffee-corner`. |
| 3905 | **`شحن مجاني ✨`** | product carousel of free-shipping items + `اشتري الآن`. |
| 4523 | **Single brand banner** | one image → `/ar/brands/samsung` (rendered as a grey placeholder in the screenshot — INFERRED lazy image not loaded / one of the 5 broken images). |
| 4853 | **`مجلة راية`** ("Raya magazine") | product carousel whose cards use the `اغتنم أقوى العروض` line, + `استكشف المجلة`. |
| 5400+ | Footer (§1.5). |

- OBSERVED: no "new arrivals", no customer reviews/testimonials, no installment-bank logo wall on the homepage itself (bank logos appear in the hero slides and the installment sheet), no blog posts, no store locator map. All product carousels reuse the **same card component** as the category grid (§3.4), including `أضف إلى السلة` / `عرض الخيارات` / `أعلمني عند توفره` / `مشاهدة 1 عروض أخرى` buttons.
- Mobile order is identical; carousels become horizontal scrollers showing ~1.6 cards; the app banner and promo popup overlap the hero.

---

## 3. Category listing — `/ar/smartphones` (`gap-raya-category-1440.png` 1425×4001, `gap-raya-category-top-1440.png`, `gap-raya-category-sort-1440.png`, mobile `gap-raya-category-mobile.png`, `gap-raya-category-top-mobile.png`, `gap-raya-category-filters-mobile.png`)

### 3.1 Page frame
- OBSERVED: `<title>` `موبايلات ذكية في مصر أفضل الأسعار والتقسيط | راية شوب`; breadcrumb `موبايل وتابلت › موبايلات` (centred, small blue links); centred H1 `موبايلات`.
- **`أفضل الاختيارات لك`** ("top picks for you") strip under the H1: 3 compact horizontal cards (85×70 thumbnail, 2-line name, blue price + grey strikethrough old price), with round prev/next arrows. Mobile: 1 card visible, swipeable.
- **Sub-category chips** row (`جميع` selected = filled blue pill; `موبايل سامسونج`, `موبايل ايفون`, `موبايل أوبو`, `هونر`, `موبايل انفينكس`, `موبايل فيفو`, `موبايل…`) with arrow buttons — a horizontal scroller.
- Toolbar: result count `301 منتج` (right), **grid/list toggle** (two icon buttons, grid active), **sort** dropdown `ترتيب Position` (`button.SortProducts__toggle`, `aria-label="تغيير ترتيب"`) opening an inline white panel with **radio options** `الاسم`, `السعر (من الأقل إلى الأعلي)`, `السعر (من الأعلى إلى الأقل)` (`gap-raya-category-sort-1440.png`). The default label `Position` is untranslated English (OBSERVED).
- A long SEO text block (≈8 paragraphs, `اشتر الموبايلات بأفضل الأسعار في مصر من راية شوب …`) sits under the grid, above the footer.

### 3.2 Filters (desktop sidebar `aside.CategoryPage__filters`, 213 px wide, right side)
OBSERVED heading `تسوق حسب` then accordion rows (`button.FacetDropdown__toggle`, all **collapsed** by default, `+` icon on the left, hairline dividers): `السعر`, `سعة الذاكرة الداخلية`, `سعة ذاكرة الرام`, `البراند`, `تسوق حسب البائع`, `أقوى العروض`, `عروض التقسيط`, `شبكة الموبايل`, `الحاله`, `حجم شاشة الموبيل`, `اللون`. No `في المخزون` (stock) facet; stock state is only shown on cards. Facet contents (checkbox lists / price slider) were not expanded — INFERRED from `FacetDropdown` naming that each opens a list. On the search page the set is different (`نوع المنتج`, `الفئة` appear; memory/RAM/network vanish) → INFERRED attribute-driven facets per category.

### 3.3 Mobile filter sheet
OBSERVED: the toolbar shows a `تصفية المنتجات` text link with a funnel icon (`aria-label="تصفية المنتجات"`) next to the grid/list toggle and `301 منتج`. Tapping it opens a **full-screen sheet** (`fixed inset-0 … bg-secondary-200 z-40` over a 50 % black backdrop): title `تصفية`, boxed `×`, `مسح التصفية` link, then an accordion `ترتيب المنتجات` (sort folded into the sheet) followed by the same facets, and a **sticky blue `تطبيق التصفية` button** at the bottom (`gap-raya-category-filters-mobile.png`). Grid is **2 columns** on mobile (card 191×422).

### 3.4 Product card anatomy (`article.ProductCardPlpGrid`, 228×439 at 1440; HTML in `gap-raya-category-desktop.json → plp.cards[].html`)
OBSERVED, top to bottom:
- Image area 228×228 (`<picture>` webp + jpg, `object-contain`), link to `/ar/<slug>`.
- **Badges** top-left (`absolute top-2 left-1.5`, stacked): `الأكثر مبيعًا` (navy `bg-primary-700` pill), `نفذت الكمية` (red), `كمية محدودة` (yellow). Up to 4 slots in the DOM (`<!---->` placeholders).
- **Icon buttons** top-right: wishlist heart (`button.ProductCard__favorite`, `aria-label="favorite"`, `title="Add to wishlist"`) and **compare** (`aria-label="قارن المنتج"`). On list-only variable products a `+1` chip and **inline colour swatch dots** (`ColorOptions--inline`, e.g. black/green/lilac) appear.
- **Rating pill** bottom-right of the image: yellow star + `5.0` / `4.6` on a translucent white blur background (`backdrop-blur-sm bg-white bg-opacity-60 rounded-l-full`). Only present when the product has reviews.
- Name: 2–3 lines, 14 px medium (`ProductCardPlpGrid__Name`), full SKU-style Arabic name (`سامسونج جالكسي S26 الترا بشريحة اتصال واحدة & شريحة الكترونية، 256 جيجابايت، 12 جيجا رام، شبكة الجيل الخامس - اسود`).
- **Price block**: current price bold blue 18 px (`78,999 ج م`, currency `ج م` as a smaller span), old price strikethrough grey 12 px under it, and a **red discount chip** showing the saved *amount* (`-19,750 ج م`, `bg-red-50 text-red-700`, `hidden lg:inline-flex` → hidden on mobile), not a percentage.
- **Seller badge**: `منتج من راية` with the RAYA logo (navy pill) or `منتج من متجر شريك` (light pill) — marketplace vs first-party.
- **Installment line** with a calendar icon: `تقسيطي 5925 ج.م/ 24 ش` (monthly amount / months) **or** `اغتنم أقوى العروض` (red, % icon) when no fixed plan.
- Perk lines: `شحن مجاني`, `خصم يصل إلى 30% علي الفائدة` or `0% 0% 0%` (rendered as text, each appears twice in the DOM — desktop + mobile variant).
- **CTA** (full-width pill): `أضف إلى السلة` (filled blue, cart icon) for simple in-stock items; `عرض الخيارات` (outlined) for configurable products; `أعلمني عند توفره` (outlined, bell) for out-of-stock; `مشاهدة 1 عروض أخرى` for items with other marketplace offers.
- No quick-view, no hover image swap, no "new" badge observed.

### 3.5 Pagination
OBSERVED: 20 cards per page, a centred `20 من 301` progress line, and a `تحميل المزيد` **load-more** button with a down-arrow icon (`gap-raya-category-1440.png` bottom). No numbered pages, no infinite scroll.

---

## 4. Product page — variable product
Two PDPs were inspected: `/ar/samsung-galaxy-a17-dual-sim-4g-lte` (auto-redirects to the variant URL `…/var/samsung-galaxy-a17-dual-sim-128gb-6gb-ram-4g-lte-black`, **out of stock**; `gap-raya-product-1440.png` 1425×3729, `gap-raya-product-top-1440.png`, mobile `gap-raya-product-mobile.png`, `gap-raya-product-top-mobile.png`) and `/ar/oppo-a6-dual-sim-4g-lte` (→ `…/var/oppo-a6-dual-sim-128gb-4gb-ram-4g-lte-sapphire-blue-2`, in stock; `gap-raya-product2-top-1440.png`, `gap-raya-product-plans-1440.png`, `gap-raya-product-added-1440.png`).

### 4.1 Layout
OBSERVED: breadcrumb (4 levels: `موبايل وتابلت › موبايلات › موبايل سامسونج › سامسونج جالكسي A17 بشريحتين اتصال - شبكه الجيل الرابع`), then a two-column hero: **gallery on the right** (RTL start), buy box in the middle, and a narrow left rail with two square icon buttons (**wishlist heart**, **share**). Below: `معلومات الشحن`, `معلومات البائع`, `تفاصيل المنتج`, `التقيمات والمراجعات`, a never-resolving skeleton block, footer.

### 4.2 Gallery
- OBSERVED: `ProductGalleryWrapper lg:sticky` (sticky on desktop), main image 300×300 inside a white rounded card (463×400), **MagicZoom** hover zoom (`mz-hover-zoom mz-no-expand`, zoom window 300×300 appears beside the image on hover; no click-to-lightbox), **thumbnails below** (5–7 square tiles, selected one has a blue border; a second thumbnail row wraps), `نفذت الكمية` red badge on the image when out of stock. 14 `<img>` nodes for 7 images (each duplicated for zoom). Mobile: single large image card with heart overlay, swipeable; thumbnails below.

### 4.3 Buy box
OBSERVED order: brand link (`سامسونج` / `اوبو`, underlined) → H1 (full variant name) → star row + `6 تقييمات` / `تقييم واحد` link → price row: `14,499 ج م` (bold blue), `18,124 ج م` strikethrough, red chip `توفر 3,625 ج م` (you save …) → `تقسيطي 1087 ج.م/ 24 ش` line with icon → **variations** (`div.VariantsContainer`):
- `اللون: اسود` — **image swatches** (`div.ColorSwatch`, 64×64, product photo thumbnail, selected = blue border, tooltip `ColorSwatch__ToolTip` with the colour name on hover: `اسود`, `رمادي`, `ازرق فاتح`).
- `سعة الذاكرة الداخلية: 128 جيجابايت` — **text buttons** (`128 جيجابايت`, `256 جيجابايت`); unavailable combos are rendered **disabled with a diagonal strike** (`disabled-option`).
- `سعة ذاكرة الرام: 6 جيجا رام` — same button style (`4 / 6 / 8 جيجا رام`).
- Selecting a variant changes the **URL** to `…/var/<variant-slug>` and the H1/price (INFERRED from the redirect pattern; clicking the already-selected swatch produced no change — `gap-raya-product2-swatch-1440.png`).
- **Installment box** (light-blue rounded): calendar icon, `خطط تقسيط متعددة تبدء من 1,087 ج م / 24 شهر`, underlined link-button `استكشف كل خطط الدفع` (opens the sheet in §4.4).
- **CTA row**: primary pill `أضف للعربة` (cart icon, white arrow circle) + outlined `أضف للمقارنة` (hidden on mobile). Out of stock: primary becomes `أعلمني عند توفره` (bell). After adding, the primary CTA turns into a **quantity stepper** `− 1 +` in the same blue pill (`gap-raya-product-added-1440.png`) and a white **`AddToCartAlert`** card drops from the header cart icon: thumbnail, name, `13,999 ج م`, `×`, and a `عربة التسوق` button; the header badge shows `1`. No mini-cart drawer.
- No quantity input before adding; no SKU shown; no stock quantity ("only N left") text; no delivery-date estimator by city; no "ask a question".

### 4.4 Installment plans sheet (`gap-raya-product-plans-1440.png`, `gap-raya-product2-desktop.json → plans.panels[1]`)
OBSERVED: a **right-anchored side sheet** (`AsideCart … fixed inset-0`, 720 px wide, 30 % backdrop) titled `خطط الدفع` with boxed `×` (`aria-label="close current open modal"`). Three **tabs**: `تقسيطي` (selected, filled blue), `تقسيط البنوك`, `اشتر الآن وادفع لاحقاً`. Under `تقسيطي`: note `متاح أثناء الشراء`, a **down-payment input** (`المقدم *`, `0 ج م`, hint `أقل مقدم 0%`), `اختر خطتك` radio list `10 شهور 1,820 ج م /شهر`, `12 شهر 1,587`, `15 شهر 1,400`, `18 شهر 1,244`, `24 شهر 1,050`, then `كيف يعمل تقسيطي؟` with a 3-step timeline (`أضف طلبك` / `ملء نموذج الدفع — سيتم التواصل معك بمعلومات أكثر` / `الموافقة — سيتم تأكيد الطلب بعد الموافقة`), `الشروط والأحكام` (→ `/ar/terms`), and logos `nbe`, `cib`, `bank masr`, `valu`, `suhoola` (image alts) for the other tabs.

### 4.5 Shipping / trust block (`معلومات الشحن`)
OBSERVED: a light row `الاستلام من الفرع` with an underlined `تحقق من التوفر` (check branch availability — button, not clicked), then icon rows: `موعد التسليم داخل القاهرة والجيزة — 3 - 5 أيام عمل`, `موعد التسليم خارج القاهرة والجيزة — 5 - 7 أيام عمل`, `الضمان — 1 سنة`, `إرجاع — خلال 14 يوم`, `الدفع الآمن — الدفع عند التوصيل`. Then `معلومات البائع`: `بيع بواسطة Rayashop Mobile` (underlined seller link).

### 4.6 Details (`تفاصيل المنتج`)
OBSERVED: three `<details class="AppAccordion">` rows: `وصف المنتج` (**open** by default; contents are a key/value list rendered as text lines, e.g. `البراند: سامسونج`, `السعة: 128 جيجابايت`, `نوع الشاشة: Super AMOLED`, `الدقة بالبكسل: 1080x2340`, `المعالج: Mediatek Helio G99 (6 nm)`, `سعة البطارية: 5000 مللي امبير`, `الوزن: 190 جرام` …), `خصائص المنتج` (closed), `سياسة الارجاع` (closed). **No `<table>`** anywhere on the PDP (`specTables: []`), no rich HTML description, no video.

### 4.7 Reviews (`التقيمات والمراجعات`)
OBSERVED: left card with a big `4.5 / 5` bubble, `متوسط التقيمات من اصل 6 مراجعه`, a 5-row histogram (`5/5 4`, `4/5 1`, `3/5 1`, `2/5 0`, `1/5 0`) and an outlined `قيم هذا المنتج` button; right list of reviews: stars, `by <name> • <Arabic-numeral date>`, short text (clamped), and `عرض المزيد من اتقييمات`. Reviewer names are full real names (`عبدالفتاح محمد عبدالفتاح رجب`). No photos, no verified-purchase badge, no helpful votes.

### 4.8 Share / Q&A / related
- Share: one icon button in the left rail (not opened); no social share links in the DOM besides WhatsApp support links.
- **No Q&A**, **no bundles**, **no "frequently bought together"**, **no related/upsell carousel rendered** — the page ends with a large grey **skeleton placeholder** (two tab-like bars and a product-card-shaped box) that stayed a skeleton for the whole capture on both PDPs (`gap-raya-product-1440.png` bottom). INFERRED: a lazy "related/recently viewed" widget whose API call failed or never fired without scroll-intersection.

### 4.9 Mobile PDP
OBSERVED: breadcrumb overflows horizontally (scrollable), share button floats on the left, a **fixed bottom CTA bar** (`lg:hidden fixed bottom…`, 82 px) holds the primary button (`أعلمني عند توفره` / add-to-cart), the `أضف للمقارنة` button moves below the shipping info, accordions and reviews stack. Rating summary is a card above the list.

---

## 5. Cart (`gap-raya-cart-top-1440.png`, `gap-raya-cart-1440.png`, `gap-raya-cart-oppo-top-1440.png`, `gap-raya-cart-qty-1440.png`; data in `gap-raya-checkout-desktop.json → cart`)
- OBSERVED: centred H1 `عربة التسوق` + `لديك منتج واحد في عربة التسوق`. Two columns: **items on the right** (thumbnail 125 px, name, `اختر الكمية` stepper `−  1  +` (`input[type=number] min=1 max=10000`, buttons `aria-label="decrease quantity by one"` / `"increase quantity by one"`, minus is dimmed at 1), old price strikethrough + blue price, and two square icons on the left: **trash** (remove) and **heart** (move to wishlist)). Pressing `+` updated the header badge to `2` within ~3 s (AJAX, no reload) and `−` restored `1`.
- Under the items: light-blue **installment banner** `أو دفع باستخدام تقسيطي بدء من مجانا / شهر` (OBSERVED literally `مجانا` = "free" for the Oppo — INFERRED a 0 → "free" formatting bug) with `استكشف كل خطط الدفع`, and a `متابعه التسوق` link.
- **Summary card on the left** `تفاصيل الدفع`: `الاجمالى 13,999 ج م`, `الخصومات — يتم احتسابها لاحقًا`, `تكاليف التوصيل — يتم احتسابها لاحقًا`, divider, `الاجمالي شامل الضريبة 13,999 ج م`, primary pill **`الشراء مباشرة`**, `أو`, outlined **`دفع باستخدام تقسيطي`**, Visa + Mastercard logos.
- **No coupon/voucher field** on the cart (`coupon: "no coupon input or trigger"`), no shipping estimator, no cross-sell/upsell, no "save for later", no gift options.
- **Empty state** (text preserved in `gap-raya-product-desktop.json → cart.cart.bodyText`): illustration (cart with red ×), `لا توجد منتجات في عربة التسوق حاليا، تسوق الآن واضف منتجات الى عربة التسوق واكمل عملية الشراء بخطوات بسيطة`, outlined `استعراض المنتجات` button.
- Visiting `/ar/checkout` directly with an **empty cart** returned a bare Nuxt **`Server error`** page (HTTP 500, `An error occurred in the application and your page could not be served…`) — OBSERVED twice (`gap-raya-product-desktop.json → checkout`, `gap-raya-checkout-desktop.json → directCheckout`). INFERRED: no guard/redirect for an empty-cart checkout URL.
- Console on the cart page in one run: `HierarchyRequestError … appendChild` and `TypeError: Cannot read properties of undefined (reading '$scopedSlots')` (Vue patch errors) — OBSERVED once, cart still rendered.

---

## 6. Checkout entry (read-only)

### 6.1 Login gate — `/ar/login?referral=checkout` (`gap-raya-checkout-top-1440.png`, `gap-raya-login-1440.png`, `gap-raya-checkout-desktop.json → checkout.co`)
- OBSERVED: `الشراء مباشرة` on the cart leads to a **login-or-guest gate** with the reduced header and `العودة إلى السلة` link. Left column `تسجيل الدخول` / `سجل الدخول إلى حسابك لعملية شراء اسرع`, a **Google sign-in button** (official GSI iframe `accounts.google.com/gsi/button?theme=outline&size=large…`, label `تسجيل الدخول باستخدام Google`; console warns `Provided button width is invalid: undefinedpx`), divider `او استخدم البريد الاليكتروني / رقم الهاتف`, field `البريد الإلكتروني أو رقم الهاتف *` (`input#identifierId`, `type=text`, placeholder `010 000 000 00`, `autocomplete=username`, phone icon), `كلمة السر *` (`type=password`, placeholder `أضف كلمة السر`, `autocomplete=current-password`), `هل نسيت كلمة المرور؟` (→ `/ar/auth/recover`), primary `تسجيل الدخول إلى حسابي`. **No Facebook/Apple login.**
- Right column: blue card `لا تملك حساب؟` → `شراء بدون حساب:` white pill **`استمرار بدون حساب`** (guest checkout), then `أو، أنشئ حسابك واستمتع؛ // عملية شراء سريعة وسهلة // تتبع طلباتك // تتبع الأقساط` and outlined `إنشاء حساب الآن` → `/ar/checkout/account?new&checkout=true`. Registration is therefore **open** (not inspected further).

### 6.2 Guest checkout step 1 — `/ar/checkout/shipping?guest=true` (`gap-raya-checkout-guest-1440.png` 1425×1572, `gap-raya-checkout-guest-top-1440.png`; data `gap-raya-guest-desktop.json → guest.co`)
- OBSERVED: `<title>` `Shipping Information` (untranslated), H1 `إتمام شراء آمن`, a **2-step stepper** with icons: `معلومات الشحن` (active, bold) — line — `معلومات الدفع` (grey). `العودة إلى السلة` top-right.
- **`معلومات التواصل`**: `البريد الإليكتروني *` (`input[name=email][type=email]`, placeholder `ex@gmail.com`, `autocomplete=email`, hint `سوف نرسل إيصال الطلب إلى هذا البريد الإلكتروني`).
- **`اختر طريقة الاستلام`**: two large radio cards (`button.RadioInput`): `توصيل للمنزل` (house icon, selected) and `استلام من الفرع` (shop icon). Hidden inputs behind them: `shippingMethod_tablerate` and `shippingMethod_amstorepickup`. No rates/prices shown at this step (`تكاليف التوصيل — يتم احتسابها لاحقًا`).
- **`اضافه عنوان الشحن`**: `الاسم *` (`address_fullname`, `autocomplete=given-name`), `رقم الهاتف *` (`name=phone`, **`type=number`**, placeholder `010 000 000 00`, `autocomplete=tel`, hint `سنرسل لك كود التحقق للتأكد من رقمك` → **OTP verification**), `المحافظة *` (`select[name=region]`, `اختر المحافظة` + 27 Egyptian governorates: `أسوان`, `أسيوط`, `الأقصر`, `الإسكندرية`, `الإسماعيلية`, `البحر الاحمر`, `البحيرة`, `الجيزة`, `الدقهلية`, `السويس`, `الشرقية`, `الغربية`, `الفيوم`, `القاهرة`, `القليوبية`, `المنوفية`, `المنيا`, `الوادي الجديد`, `بني سويف`, `بورسعيد`, `جنوب سيناء`, `دمياط`, `سوهاج`, `شمال سيناء`, `قنا`, `كفر الشيخ`, `مطروح`), `المنطقة *` (dependent select `اختر المنطقة`, hidden `city` input), `الشارع *` (`autocomplete=street-address`), a 3-up row `رقم المبنى *` (`type=number`, placeholder `مثال: 22`), `الدور *` (`type=number`, `مثال: 0`), `الشقة` (`type=text`, `مثال: 1`), **`نوع العنوان`** chips `منزل` (selected) / `عمل` / `أخرى` with icons. Every input has a trailing icon and a floating label with a blue `*`. None carries the HTML `required` attribute (validation is JS-side — INFERRED).
- Primary pill `المتابعه للدفع`. Left rail: `تفاصيل الدفع` (totals) and `ملخص المنتجات` (`لديك منتج واحد في الطلب`, thumbnail, name, `الكمية: 1`, old/new price).
- **Payment methods are on step 2 and were not reached.** Payment options OBSERVED elsewhere: `الدفع عند التوصيل` (PDP trust row), Visa/Mastercard (cart), `دفع باستخدام تقسيطي`, bank installments (NBE/CIB/Banque Misr logos), BNPL (valu, Souhoola). No coupon field was visible on step 1 either.

---

## 7. Account / login / registration
- OBSERVED (from the checkout-referral login page, §6.1): identifier = email **or** phone, password, forgot-password, Google one-tap/GSI button. Registration link exists (`إنشاء حساب الآن`) and is promoted with three benefits (`عملية شراء سريعة وسهلة`, `تتبع طلباتك`, `تتبع الأقساط` = track installments). The header's `تسجيل الدخول` link goes to `/ar/login` (standalone page not loaded). Mobile menu has a plain `تسجيل الدخول` row. No wishlist entry point in the header or menu — the heart icons on cards/PDP/cart exist, but where the list lives (likely behind login) was not observed.

---

## 8. Support entry points (OBSERVED, from footer / PDP / JSON-LD; dedicated pages not loaded)
- **Phone** `19900` (`tel:19900`) — footer `اتصل بـ 19900`, checkout header `خدمة العملاء ١٩٩٠٠`, schema.org `contactPoint` with opening hours.
- **WhatsApp** `+20 111 011 9900` — `لايف شات` footer link, the footer WhatsApp icon and the round chat-bubble button above the footer, all → `https://api.whatsapp.com/send?phone=201110119900&text=أهلاً راية`. **No third-party live-chat widget** (no Tawk/Crisp/Intercom/Zendesk/Tidio iframe).
- `الأسئلة الشائعة` → `/ar/faqs`; `تواصل معنا` → `/ar/contact`; `الفروع` → `/ar/stores` (store locator; `الاستلام من الفرع` landing `/ar/pickup-from-store`); `طلب/تتبع الصيانة` → `/ar/request-maintenance` (repair request + tracking); order tracking is only mentioned as an account benefit (`تتبع طلباتك`), no public order-tracking link in the footer.
- `بيع على راية` → `/ar/sell-on-raya` (marketplace seller recruitment).

---

## 9. RTL / Arabic craft notes (OBSERVED)
- `html dir="rtl" lang="ar"`; everything mirrors correctly (breadcrumb chevrons, carousel arrows, badge corners `top-2 left-1.5` for badges and `right-1` for icon buttons are deliberately asymmetric). Numbers are Western digits everywhere except review dates (`١٢ أكتوبر ٢٠٢٦`) and the checkout header phone (`١٩٩٠٠`).
- Currency written as `ج م` (space, no dots) in prices and `ج.م` inside the installment line — two styles on the same card.
- Untranslated leftovers: sort default `Position`, aria labels (`favorite`, `Add to wishlist`, `Search Products`, `previous slide`, `increase quantity by one`), checkout `<title>` `Shipping Information`, newsletter placeholder `E-mail (ex@gmail.com)`, "new category" tile alts in English.
- Typos kept by the site: `الحاله`, `اتقييمات`, `المتابعه للدفع`, `اضافه عنوان الشحن`, `متابعه التسوق`, `الاجمالى`, `تبدء من`.

---

## 10. What is reusable for the نَبْضة starter vs. what is business-specific

### 10.1 Plausible for a reusable Arabic electronics WooCommerce starter (theme/plugin territory)
1. **Header pattern**: centred wide search pill with a rotating placeholder, cart icon with count badge, single-line category nav with one highlighted "offers" item; reduced header + one-line footer on checkout/login (WooCommerce `is_checkout()` conditional).
2. **Hover mega menu** per top-level category: 3–4 text columns + brand-logo column + one promo image tile + "shop all" link (WP nav menu with a walker, or a theme shortcode fed by product categories/brands).
3. **Search suggestions dropdown** (thumbnail + name rows) — cheap to do with the WC Store API / admin-ajax; add a result count and a "view all" row, which Raya lacks.
4. **Homepage sections** as shortcodes/blocks: quick-link tiles (3 icons), full-width USP strip (free shipping), hero slider with dots/arrows, category icon carousel, `الأكثر مبيعاً` / `شحن مجاني` / offers carousels built from the same card, brand tiles (`الأكثر مبيعاً من <brand>`), "new in" category tiles, **tabbed deals section** (`أفضل العروض` with category tabs), a themed "corner" (banner + sub-category chips + CTA), newsletter form in the footer, app badges + social + payment logos row.
5. **Category page**: centred H1 + breadcrumb, "top picks" compact-card strip, sub-category chip scroller, collapsed accordion filter sidebar (price, brand, attributes, colour, seller/condition), result count, grid/list toggle, radio-style sort popover, **load-more pager with `20 من 301`**, SEO text block under the grid, and the **mobile full-screen filter sheet** (sort inside, sticky apply, clear link).
6. **Product card**: badges stack top-start (`الأكثر مبيعًا`, `نفذت الكمية`, `كمية محدودة`), wishlist + compare icons top-end, rating pill over the image corner, 2–3-line name, bold price + strikethrough old price + **saved-amount chip** (`توفر …`), perk lines, inline colour dots for variables, CTA that changes by state (`أضف إلى السلة` / `عرض الخيارات` / `أعلمني عند توفره`). Our demo already has most of this; the saved-amount chip, rating pill and state-dependent CTA are the gaps.
7. **PDP**: sticky gallery with hover zoom + thumbnail strip, brand link above H1, review count link, "you save" chip, **image swatches for colour + text buttons for storage/RAM with struck-out unavailable combos** (maps to WooCommerce variation attributes; WC variation swatches plugin territory), trust rows (delivery windows by region, warranty, return window, COD), seller row, accordion details (description / features / return policy), review summary with histogram + "rate this product", and the **CTA turning into a quantity stepper after add** plus an add-to-cart alert anchored to the header cart.
8. **Cart**: item row with stepper + remove + move-to-wishlist, summary card with "calculated later" lines, primary/secondary CTA pair, empty state with illustration + CTA. (Keep WooCommerce's coupon field — Raya hides it; our theme filter currently disables coupons, which matches Raya but should be a toggle.)
9. **Checkout entry**: login-or-guest gate with Google sign-in + email/phone identifier, 2-step stepper, delivery-method radio cards (`توصيل للمنزل` / `استلام من الفرع` → WC shipping methods incl. Local Pickup), Egyptian **governorate → area dependent selects**, building/floor/apartment fields, address-type chips (`منزل/عمل/أخرى`), phone field with OTP hint, order summary rail. The governorate list and the building/floor/apartment split are directly reusable as WooCommerce checkout-field customisations.
10. **Support entry points**: phone + WhatsApp deep link in footer and a floating WhatsApp/chat bubble (this is exactly where the **WooChat** widget should sit; Raya has no vendor widget, so a native WooChat launcher is a differentiator), FAQ, contact, branches, repair-request pages as plain WP pages.
11. **Mobile chrome**: dismissible app/promo banner, hamburger → full-screen category list with thumbnails, fixed bottom CTA bar on PDP, 2-column grid.

### 10.2 Business-specific / external-service features (document, do not build into the starter)
- **`تقسيطي` (Takseety) in-house installment program**: per-product monthly amount on every card and PDP, the plans sheet with down-payment input and 10–24-month radio list, `دفع باستخدام تقسيطي` as a second checkout CTA, `شروط و أحكام تقسيطي`, `تتبع الأقساط` account benefit, interest-discount promos (`خصم 30% علي الفائدة`, `0% 0% 0%`). Requires a credit-approval back office.
- **Bank installments and BNPL** (NBE, CIB, Banque Misr, valu, Souhoola) and the homepage bank/BNPL hero creatives — payment-gateway integrations and co-marketing deals.
- **Branch pickup with availability check** (`الاستلام من الفرع`, `تحقق من التوفر`, Amasty store pickup, 60+ branches) — needs branch inventory; a starter can only offer plain Local Pickup.
- **Marketplace**: `منتج من راية` vs `منتج من متجر شريك`, `مشاهدة 1 عروض أخرى`, `بيع على راية`, per-seller facet — multi-vendor plugin territory.
- **Repair / maintenance request & tracking** (`طلب/تتبع الصيانة`), **refurbished** programs, **trade-in**-style landing pages.
- **Gamification** (`جرب حظك` lucky-draw dock), **app-install incentives** (`10% خصم … 100 جنية`), **push notifications** (WebEngage), promo popup overlays, and the heavy ad/analytics stack (GTM, Meta, TikTok, Clarity, AdRoll, Criteo, Bing).
- **Google sign-in** and **phone OTP** at checkout — external identity/SMS providers.
- **Back-office content**: `مجلة راية`, `ركن القهوة`, brand corners, Black Friday hubs — content strategy, not theme features (the section *components* are reusable, the campaigns are not).

### 10.3 Gaps/bugs OBSERVED on Raya that the starter should explicitly avoid
- Empty-cart `/ar/checkout` → raw `Server error` page; PDP related-products skeleton that never resolves; `بدء من مجانا / شهر` zero formatting; weak search relevance (accessories before the phone); untranslated `Position`/`Shipping Information`/aria labels; `type=number` for phone/building fields (strips leading zeros, spinner UI); three overlapping overlays on the first mobile viewport; `overflow-x` on the desktop homepage; broken images on the homepage; the guest-cart anomaly (§0).
