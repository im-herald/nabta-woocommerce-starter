# MASTER-BRIEF — نَبْضة reusable electronics-store starter

Owner brief received 2026-11-03 in three parts (verbatim below), followed by the accepted product decisions log. Respond to the owner in English; storefront is Arabic RTL.

Related records: `REFERENCE-MAP.md`, `FEATURE-MATRIX.md`, `PLUGIN-DECISIONS.md`, `WOOCHAT-INTEGRATION.md`, `PROGRESS.md`, `TEST-RESULTS.md`, `REBRANDING-AND-HANDOFF.md`, `GAP-ANALYSIS.md`, `inspection/*.md`. Earlier site records preserved under the web root: `PRODUCT.md`, `DESIGN.md` (to be rewritten), `ASSET-SOURCES.md`, `PRODUCT-PAGE-REVIEW.md`, `STOREFRONT-UPGRADE-REVIEW.md`, `review-screenshots/`.

---

## Part 1 — Original assignment (verbatim)

You are taking over an existing local WordPress/WooCommerce project.
Respond in English. The storefront must be Arabic and RTL.

MISSION

Turn the existing نَبْضة demo into a polished, functional, reusable
electronics-store starter that its owner can rebrand and resell to clients.

This is an implementation assignment, not a planning-only exercise.
Inspect, implement, visually compare, test, fix, and document the result.
Work autonomously on routine decisions and continue independent tasks
when another task is blocked.

Do not claim completion because pages return HTTP 200 or have no overflow.
The deliverable must look polished and its visible controls must work.

1. SCOPE AND EXISTING STATE

Local URL: http://store-demo.local/
WordPress root: D:\local-sites\store-demo-1\app\public
Current custom theme: wp-content/themes/nabta-demo
Reference screenshots will be placed in: D:\local-sites
Visual reference websites: https://www.dubaiphone.net/ and https://www.rayashop.com/ar

Reported existing features, which you must verify rather than assume:
- Arabic RTL storefront and EGP.
- Nine demo products with licensed illustrative photography.
- Variable phone with blue and black variations.
- TI WooCommerce Wishlist installed.
- Product gallery/lightbox, sharing/copy-link, variation selection.
- Cart, checkout and account pages.
- Official WooCommerce Arabic translations.
- A bundled Arabic font.
- Editable homepage content and a registered navigation menu location.
- Existing test orders, including #34 and #35.
- Source records and previous review reports inside the site directory.

Inspect installed versions, plugins, template architecture, existing code, database settings, and current functionality. Preserve existing products, IDs, prices, variations, stock and orders unless a specific change is required and explicitly documented.

Work only on the local demo. Do not publish or connect live payment gateways. Do not edit WordPress/WooCommerce core.

2. PERSISTENT PROJECT DOCUMENTATION

Read existing AGENTS.md, CLAUDE.md, PRODUCT.md, DESIGN.md, ASSET-SOURCES.md and review documents where present.

Preserve existing instructions and useful records. Create a compact implementation pack under a site-local project directory containing: MASTER-BRIEF.md (this assignment and accepted product decisions), REFERENCE-MAP.md (screenshots, page/state mapping, UI requirements), FEATURE-MATRIX.md (required features, implementation owner, status), PLUGIN-DECISIONS.md (evaluated/selected plugins and rationale), WOOCHAT-INTEGRATION.md (recovered requirements and implementation plan), PROGRESS.md (completed work, current task, blockers, next actions), TEST-RESULTS.md (evidence, screenshots, actual test results), REBRANDING-AND-HANDOFF.md (customization, cloning and client setup).

Add a short pointer in the site's CLAUDE.md if appropriate, preserving any existing content. Update these records at meaningful milestones so another session can resume without repeating work.

Do not put secrets, customer data, backups or private support transcripts in publicly accessible documentation. Keep sensitive artifacts outside the web root in an authorized location.

3. SCREENSHOTS ARE THE VISUAL SPECIFICATION

Find and inspect all supplied design-reference images directly within D:\local-sites. Do not scan unrelated personal directories.

Record each image's filename, dimensions, apparent page type, viewport, and state. Distinguish references from screenshots of our existing store.

For each reference, map every visible section and interaction: layout, columns, widths, spacing and alignment; header, menus, search, breadcrumbs and footer; typography, colors, icons, borders and imagery; cards, forms, options, badges, buttons and overlays; cart/checkout summaries and any nonstandard sections.

Aim for the closest practical visual match at the corresponding viewport. Do not substitute a generic interpretation because the default WordPress template lacks a section.

For every missing section: a. identify its user-facing purpose and data requirements; b. check existing WooCommerce/WordPress functionality; c. research a maintained compatible plugin/component if useful; d. otherwise implement a maintainable custom extension; e. wire the section to real data and behavior; f. compare the rendered result against the reference again.

Apply this rule to ALL pages, including cart, checkout and account.

Do not fabricate business claims, reviews, installment eligibility, warranties, delivery dates or payment options to match screenshot text. Preserve the visual structure using clearly identified demo content or actual configured functionality.

Screenshots define appearance, but hidden states must also work: loading, empty, validation error, unavailable variation, out-of-stock, success, keyboard focus and mobile interactions.

4. DESIGN AND IMPLEMENTATION FREEDOM

Use any suitable frontend technology, library, components or free plugins. Keep WordPress and WooCommerce as the working commerce backend.

Inspect existing dependencies first. Research official documentation and maintained libraries before recreating common components. Verify licensing, RTL support, accessibility, performance and actual compatibility.

Do not migrate to a separate/headless frontend merely for visual effects. Do not add a large framework for one small component.

Use available design skills: Impeccable for design planning and refinement; Hallmark for a separate visual critique where helpful; animation/design-engineering skills if actually available. Verify their availability in THIS Claude session; previous installation in Codex does not prove availability here. Do not let skill setup questions block work already specified by this brief.

Use purposeful motion: menus, drawers, gallery transitions, feedback and state changes. Respect reduced-motion preferences and keep frequent shopping actions immediate.

5. COMPLETE STOREFRONT SCOPE

Homepage: professional retail header, navigation and prominent search; strong promotional visuals and clear category discovery; product sections appropriate to the actual catalog size; consistent, polished cards and useful shopping actions.

Shop, categories and search: real product results, sorting and appropriate filters; working combinations of filters and reset behavior; accessible mobile filters and useful empty states; pagination or another deliberate, tested browsing approach.

Product: reference-matched layout; real gallery, prices, sale pricing, stock and specifications; real color/model/storage choices only where configured; variation-dependent values and unavailable-option handling; quantity, add-to-cart, wishlist and share; related products and genuinely useful supplementary sections.

Cart and checkout: quantity edits, removal, totals, coupon behavior and empty cart; shipping calculations using actual configured methods; clear checkout form, validation, order review and confirmation; required reference sections implemented with real behavior; preserve server-side WooCommerce price and order calculations; prevent duplicated actions/orders during repeated clicks.

Account: login, logout and password-reset UI; registration if enabled and appropriate for the demo; orders, order details, addresses and account details; customer data must only be accessible to its owner.

Also complete: wishlist; contact/support entry points; appropriate demo FAQ/about/policy pages; useful 404, no-results and empty states; consistent global header, footer, navigation and Arabic strings.

6. PLUGIN RESEARCH AND SELECTION

Do not install a long plugin list simply to claim completeness. For each required capability, decide: existing core functionality; existing installed plugin; new maintained plugin; custom site-functionality plugin.

Evaluate actual current compatibility with the installed WordPress, WooCommerce, PHP version, theme architecture and HPOS configuration. Identify whether checkout uses Blocks or classic templates and ensure extensions support that implementation.

Preserve and test TI Wishlist before considering replacement. Consider a dedicated search plugin only if existing search is inadequate. Consider variation swatches or filters only if the installed core/theme does not meet the required functionality and reference design.

Document plugin name, official source, version, purpose, licensing, free/paid limits, dependencies and compatibility test results. Avoid duplicate solutions, abandoned plugins and unnecessary trackers.

Free plugins and libraries may be installed and configured locally. Do not purchase licenses or enable paid external services. Record optional paid improvements and continue with a workable free solution.

7. WOOCHAT CUSTOMER SUPPORT: STANDALONE PLUGIN

Implement support as a separate reusable plugin rather than coupling its business logic and stored conversations to the theme.

First inspect the existing WooChat project, if available at D:\Dev\projects\WooCHAT-plugin or F:\Dev\projects\WooCHAT-plugin. These are historical candidate paths, not proof of current location. Read its existing instructions, specifications and implementation before deciding what needs building. Treat the source project as read-only unless separately authorized to modify it. Integrate a local copy/build into this demo when appropriate; do not reinvent working features.

The recovered prior project intent is: reusable commercial WooCommerce live-support plugin; Arabic/English support and full RTL; store-isolated data; compatible with shared hosting; no mandatory SaaS or WebSocket server; floating customer-support launcher, configurable appearance/position and conditional display; guest and logged-in conversations, optional name/email; active conversation/history/new-conversation behavior; text, images/files, typing/read receipts and unread indicators; online/offline/business hours; conversation states Open, Pending Close, Waiting for Customer, Closed; customer close request, reopen and rating; agent inbox with status filters, search, sorting, assignment, first-response indicator, private notes, quick replies and order context; appropriate shop-manager/agent permissions; a central message pipeline for customer, agent, system and optional AI; widget channel first, WhatsApp/Telegram/external-channel expansion deferred; AI optional, not required for functioning human customer support.

Reconcile these recovered requirements with the actual local project files. Do not present this summary as a complete recovered specification.

The minimum complete integration must include: a polished support launcher and responsive accessible panel; real persistent customer messaging; a working agent inbox and reply workflow; guest identity continuity and logged-in ownership checks; unread state, offline state and conversation status; product/page context and authorized order context; rebrandable settings; reload persistence and verified isolation between customers.

Complete additional recovered features where supported by the existing project and document every implemented, deferred or blocked feature.

Do not deliver a decorative chat panel or canned replies as live support. A human conversation flow must work without an AI key.

Keep optional AI disabled unless configured. Never embed provider keys in browser code. Do not invent order actions, shipment status or answers. AI must yield to human takeover and respect conversation permissions.

Use efficient bounded polling/Heartbeat where appropriate, with backoff and reduced work when the tab/widget is inactive.

Protect: customer/agent permissions and conversation ownership; private notes from customer-facing APIs; file uploads through type/size validation and authorization; guest tokens, rate limits, input sanitization and output escaping; retention/export/deletion controls appropriate to the actual implementation; notifications — ask for browser permission only through an intentional user action; do not claim Web Push works without implementing and testing it.

The launcher must not cover checkout controls or mobile navigation.

8. REBRANDING AND RESALE

Build for independent client stores, not a shared multi-tenant SaaS.

Centralize editable brand configuration: store name, logos and favicon; palette, Arabic font and typography; contact details and social links; header/footer/menu content; homepage banners and product collections; support widget appearance, greeting, hours and contact settings.

Keep presentation in the theme and persistent business functionality in plugins. Do not scatter brand strings and phone numbers across templates.

Document licensing and redistribution requirements for dependencies, fonts and images. Do not remove required third-party notices. Do not imply ownership of third-party software.

Provide an idempotent setup/rebranding procedure that avoids duplicate pages, menus, settings and demo products.

Prepare a clean client starter/export procedure: export both necessary files and database content; exclude credentials, local URLs where appropriate, customer/order data, support transcripts, logs and test artifacts from the client package; preserve the current development site's existing records; perform any sanitization on a separate export/clone, not by deleting the development site's records; explain domain replacement, permalinks, media paths and environment setup; disable demo payment methods before any real client launch.

Test a second brand configuration on a disposable clone if feasible, demonstrating that rebranding does not require editing templates.

9. VISUAL ASSETS AND NETWORK LESSONS

Existing ASSET-SOURCES.md contains prior photo sources and licenses. Reuse suitable assets and improve them where necessary.

Command-line downloads previously failed because a local proxy refused connections. WordPress's supported HTTP transport successfully downloaded images and translations. Use permitted working methods; do not bypass network restrictions or alter proxy settings without authorization.

Verify individual image/font licenses and visual suitability. Do not assume every publicly accessible photo is reusable. Keep demo product descriptions consistent with actual illustrative images.

10. VERIFICATION

Create a feature-to-test matrix and perform the tests through the visible interface where relevant.

Visual: compare each reference against matching rendered viewport/state; use side-by-side screenshots and overlays/difference images where useful; scroll/load/decode images before full-page capture; fix the biggest discrepancies and repeat; inspect text clipping, spacing, imagery, RTL and mobile behavior; record remaining differences; never claim exact pixel identity without evidence or fabricate visual similarity scores.

Commerce: simple and variable products, unavailable combinations and stock; search/filter/sort and navigation; wishlist guest persistence and logged-in behavior where enabled; sharing, gallery, quantity and cart totals; coupons including invalid/expired conditions where configured; physical-product shipping, not only virtual products; required-field validation and a complete on-screen local test checkout; verify the created order, totals and expected stock effects; label test orders and do not delete existing records; account flows and customer isolation.

Support: guest and logged-in conversations; agent reply from a separate authenticated session; reload persistence, unread state and status changes; access control between two different customers; private-note isolation and upload validation if uploads are enabled; offline and error states; confirm that changing the theme does not destroy conversations.

Quality: browser console/network errors and relevant PHP errors; keyboard navigation, focus, form labels and reduced motion; responsive screenshots for main pages; performance observations with repeatable conditions, not invented scores; basic security review of custom endpoints and plugin changes.

Do not send external email/SMS/push messages to real recipients. Use local mail capture or controlled test facilities.

11. COMPLETION AND HANDOFF

Before risky edits, create an appropriate recoverable checkpoint of the local theme/plugin files and database, stored outside the public web root. Do not overwrite existing work or expose secrets.

Work in milestones, updating PROGRESS.md. Continue until the requested local implementation and verification are complete, or an actual blocker requires user input. Do not stop merely after a plan or one visual pass.

Final handoff must include: completed features and remaining limitations; reference comparison screenshots; installed plugins and configuration decisions; rebranding instructions and client setup steps; WooChat architecture and actual tested capabilities; test results, test order IDs and expected stock changes; asset/font licenses and sources; local-demo readiness versus real-production prerequisites.

Real payment credentials, domain/DNS, transactional email provider, shipping-provider accounts, legal policy approval and hosting-specific configuration may remain client setup tasks. Clearly identify them. Do not describe the store as production-ready if these are unconfigured.

---

## Part 2 — Brief update: reference rules and complete visual redesign (verbatim)

IMPORTANT BRIEF UPDATE — REFERENCE RULES AND COMPLETE VISUAL REDESIGN

This update overrides conflicting reference/design instructions in the previous brief. All other scope, functionality, WooChat, rebranding, testing, and preservation requirements remain in force.

Update MASTER-BRIEF.md, REFERENCE-MAP.md, DESIGN.md, FEATURE-MATRIX.md and the relevant project instructions to reflect these decisions.

1. THE TWO RETAIL WEBSITES ARE FUNCTIONAL REFERENCES

Dubai Phone and Raya Shop are primarily references for how an electronics store operates, not mandatory visual templates: https://www.dubaiphone.net/ and https://www.rayashop.com/ar

Explore their customer journeys and features: navigation, category organization and product discovery; search, filters, sorting and product comparison where present; product information, variations and purchase controls; wishlist, cart, checkout and account flows; support, service information and supplementary sections.

Create a gap analysis: what is present on each reference and actually observed; what our store already has; what is missing or weaker; whether the feature is useful for our reusable store; the implementation decision and test required.

Do not invent features you could not inspect. Do not install every feature blindly: implement useful additions that fit the brief and document business-specific or external-service features as optional integrations.

Do not copy the sites' colors, typography, layouts or branding merely because they are functional references.

2. SCREENSHOT LABELS DEFINE THEIR AUTHORITY

I will provide screenshots under D:\local-sites. Their filenames or explicit annotations identify how each should be used.

A. Explicit target references — examples: "checkout reference", "cart reference", "product page reference", "header reference", "product card reference". These define the visual target for the named page or component. Match the layout, proportions, hierarchy, spacing, typography character, components, and visual treatment as closely as practical. If a section or interaction is not provided by default in WordPress or WooCommerce, research and implement it through a compatible plugin or maintainable custom functionality. Do not omit it merely because it is not part of the default template. Preserve real data and commerce behavior; do not fake a working control or fabricate commercial claims to reproduce a screenshot.

B. Inspiration references — screenshots labeled "I like" are inspiration, not mandatory copies. Identify what makes them compelling: composition, typography, spacing, iconography, material, interaction patterns or visual character. Use the relevant qualities to inform an original, coherent design. Do not combine unrelated visual styles into a patchwork.

C. Unlabeled or ambiguous images — inspect and classify them in REFERENCE-MAP.md. Use a reasonable interpretation when clear. If a genuine conflict materially changes the design, ask one focused question and continue independent work.

An explicit page/component reference takes precedence for its named scope over general inspiration. Do not treat old screenshots of our store as approved design references.

3. REPLACE THE ENTIRE DEFAULT STOREFRONT APPEARANCE

The current visual design is not approved and must not be preserved by default. You may replace its palette, fonts, layouts and component styling. Keep the demo brand name نَبْضة unless another supplied brief changes it.

No customer-facing area should be left looking like an unstyled WordPress, default theme, WooCommerce or third-party plugin screen.

Apply one intentional design system across: header, navigation, search and footer; homepage, shop, category and search pages; product cards, product pages and galleries; cart, mini-cart, checkout and order confirmation; wishlist, sharing controls and plugin-generated elements; login, registration, password reset and account endpoints; customer orders, addresses and account forms; support widget and customer-facing WooChat states; contact, FAQ, policy, 404 and other storefront utility pages; notices, errors, validation messages, loading/empty states, pagination, dropdowns, dialogs, tooltips, buttons and form controls.

Keep the underlying WordPress and WooCommerce functionality where useful. This is a complete visual redesign, not permission to rewrite commerce internals, remove license notices, or edit WordPress/WooCommerce core.

Check the full customer journey, not only the homepage. Include plugin output and interactive states in the visual review.

4. TYPOGRAPHY MUST BE A DELIBERATE DESIGN CHOICE

Research and compare attractive, clean Arabic typefaces suitable for a modern electronics store. Do not retain the current font just because it is already bundled. Evaluate actual rendered samples for headings, body copy, navigation and product names; prices, numerals, English brand/model names and mixed-direction text; weight choices, line height, readability and mobile sizes. Choose a restrained, cohesive font system with a clear hierarchy. Verify licensing, include required license files, and host fonts locally where practical. Avoid unnecessary font families and excessive downloads.

5. ICONS AND COMPONENTS: RESEARCH BEFORE REINVENTING

Inspect existing dependencies, then research suitable maintained UI libraries, component collections and individual implementations online or on GitHub. You may reuse and adapt components when their licenses permit the intended commercial use and redistribution. Public availability alone is not a license. For each adopted resource: record its source, license and any required notices; check framework compatibility, dependencies and maintainability; adapt it to Arabic, RTL, our design system and real WooCommerce data; verify accessibility, mobile behavior and loading impact. Use one coherent icon family where practical, with consistent stroke weight, size and alignment. Avoid emoji as interface icons and avoid mixing unrelated icon styles. Do not add a large framework for one small interaction. Use the technology that best fits the existing WordPress/WooCommerce implementation.

6. MOTION AND INTERACTION QUALITY

Research good interaction patterns and reusable animation implementations where helpful. Use compatible licensed libraries or lightweight CSS/JS according to the actual need. Create purposeful, polished interactions for appropriate elements such as menus and drawers; wishlist and add-to-cart feedback; gallery transitions; filter panels and accordions; loading and state transitions. Define timing and easing consistently. Avoid excessive scroll reveals, perpetual motion, delayed shopping actions, or animation applied everywhere. Support keyboard interaction, touch devices, reduced motion, and graceful fallbacks. Static screenshots do not specify animation: infer restrained behavior that supports the component's purpose.

7. VERIFY AGAINST THE CORRECT TYPE OF REFERENCE

For explicit screenshot targets: capture the corresponding viewport and UI state; compare side by side and use overlays when useful; fix significant differences and repeat; report remaining differences honestly. For "I like" inspiration: explain which visual qualities informed the design; judge consistency and execution rather than pixel similarity. For Dubai Phone and Raya: verify the useful functional gaps identified in the gap analysis; do not judge our visual success by resemblance to those websites.

Maintain separate visual and functional acceptance checks. A visually matching section must also work, and a working section must still meet the visual brief.

Continue implementation autonomously. Preserve the earlier requirements for real WooCommerce behavior, standalone WooChat, reusable branding, licensed assets, local-only work and thorough testing.

---

## Part 3 — Mandatory local-browser restriction and WooChat requirements (verbatim)

MANDATORY LOCAL-BROWSER RESTRICTION

Use ONLY a browser process running on this exact local Windows machine where D:\local-sites\store-demo-1\app\public exists and Local is running. A previous connected-browser session opened a website on another person's computer. Prevent any recurrence.

Before opening any URL or controlling any tab: 1. Inspect the browser tool/MCP configuration and verify that its browser runs on this local machine. 2. Prefer a dedicated locally launched Chrome/Edge/Chromium instance with an isolated automation profile. 3. Do not use cloud browsers, remote browser services, or browser-extension connections that may route to another device. 4. Do not assume that an existing signed-in browser or an available tab is local. Do not probe an unverified browser by opening a page. 5. If the execution location cannot be verified, do not use that browser. Continue file-based work and report the browser blocker.

Apply this rule to EVERY agent, delegated CLI, workflow and browser task. Do not allow automatic fallback to a cloud or remotely connected browser. Give one agent exclusive control of the local browser during UI testing. This restriction applies to references as well as store-demo.local.

WOOCHAT REQUIREMENTS

The previous brief contains a recovered summary of earlier WooChat planning, not a complete inspection of the current project. Locate and read the actual WooChat specifications and implementation at the historical candidate paths already provided. Treat the source as read-only. Build a requirements matrix showing: previously planned capability; existing implementation; integration work needed; verification status. Do not silently omit planned capabilities or claim the full original specification was recovered. If source files are missing, continue independent store work and identify exactly what WooChat material is needed.

---

## Accepted product decisions (log)

| # | Date | Decision | Rationale / evidence |
|---|---|---|---|
| D1 | 2026-11-03 | Browser automation uses only the dedicated local Chrome harness in `tools/browser/` (playwright-core + `C:\Program Files\Google\Chrome\Application\chrome.exe`, isolated profile, `--no-proxy-server`). The Claude-in-Chrome extension is not used: it listed two "Windows" browsers with no on-this-computer proof. | Part 3 restriction; verified launch on host DESKTOP-4DGACAA. |
| D2 | 2026-11-03 | WooChat source at `F:\Dev\projects\WooCHAT-plugin` is read-only; the demo gets a copy under `wp-content/plugins/woochat` that we may modify. | Part 1 §7 and Part 3. |
| D3 | 2026-11-03 | Baseline checkpoint created before any edit: `backups/2026-11-03-baseline/` (DB dump, theme, plugins, uploads, docs, wp-config). | Part 1 §11. |
| D4 | 2026-11-03 | Implementation pack lives outside the web root at `D:\local-sites\store-demo-1\project\`; Claude Code rules in `D:\local-sites\CLAUDE.md`. | Part 1 §2. |
| D5 | 2026-11-03 | Reference authority (filenames): `*-reference*` = explicit targets (cart, checkout ×2, product card regular/sale, login/registration ×2, product page); `designs i like*` = inspiration only; `review-screenshots/` and `home-*.png` are old captures of our store, not references. | Part 2 §2. |
| D6 | 2026-11-03 | Architecture: new classic theme `nabta` (presentation only: templates, token CSS in cascade layers, inline Lucide sprite, ES-module JS, self-hosted fonts) + site-functionality plugin `nabta-core` (single `nabta_brand` option with admin screen and `brand.json` import/export, Egyptian localisation, commerce rules, shortcodes, curated translations + TI Wishlist `.mo`, demo-content meta, idempotent `wp nabta setup`, sanitized `wp nabta export`) + WooChat copy in `wp-content/plugins/woochat`. The old `nabta-demo` theme stays on disk, inactive, as evidence. | `inspection/theme-audit.md` §rewrite; GAP-ANALYSIS §12–13; brief Part 1 §8 (presentation in theme, business in plugins). |
| D7 | 2026-11-03 | Visual direction: owner chose the **standing exit** of the Impeccable direction round (category standard played straight) over the dealt "catalogue sheet", the "price-card shop window" pick and the "high-density mosaic" challenger. Craft bar assumed: Noon Egypt, Raya Shop, Dubai Phone (finish level only, never their look). Seed reference `seed:c2628b4092d65559`; contract in `.impeccable/surfaces/wp-content-themes-nabta-front-page-php.md`. | AskUserQuestion answer 2026-11-03 (structured tool used instead of the browser decision page to honour D1). |
| D8 | 2026-11-03 | One token set store-wide: white surfaces on cool grey page, near-black ink, brand primary (demo: deep pulse blue) for primary actions/active states, sale accent (demo: pulse red) only for discounts/badges, green only for stock/success, amber for warnings; reference hues (checkout green, registration blue, product-page green/orange, card mint) are NOT kept. Structure, proportions and components per reference; colour and type from the token set. | REFERENCE-MAP §4 coherence rule; brief Part 2 §3 "one design system". |
| D9 | 2026-11-03 | Typography: Alexandria (display, nav, prices, buttons) + Mada (text, forms, tables), both SIL OFL 1.1, Egyptian-designed, variable WOFF2 self-hosted with OFL.txt. Western digits with `tabular-nums` everywhere; no Arabic-Indic conversion. Tajawal/Almarai rejected (no tabular digits, clipping metrics), IBM Plex Sans Arabic rejected (Arabic 26 % smaller than Latin in mixed lines), Beiruti rejected (word spaces collapse at 14 px), Cairo/Noto Kufi kept as fallbacks. | `inspection/typography-research.md`; rendered specimens `tools/fonts-lab/out/lab-*.png` (22 families, 0 render errors). |
| D10 | 2026-11-03 | Icons: Lucide (ISC) subset compiled to an inline SVG sprite, one 1.75 px stroke; directional glyphs mirrored in RTL by the PHP helper; Dashicons dropped from the storefront; no emoji/unicode icons. | `inspection/components-research.md`. |
| D11 | 2026-11-03 | Zero new plugins. Custom: Store API search typeahead, fragments-fed mini-cart drawer, swatches over the core variation select, contact form, `<details>` FAQ; core: Brands, filters via query vars, order-tracking shortcode, reviews, back-in-stock (experimental). Compare/quick view skipped; fallbacks named in PLUGIN-DECISIONS.md. | `PLUGIN-DECISIONS.md`. |
| D12 | 2026-11-03 | Locale: site `WPLANG=ar` (storefront strings and RTL from core/WooCommerce/TI stylesheets), admin user locale `en_US` so wp-admin stays English; timezone `Africa/Cairo`. The theme's fake `locale`/`language_attributes` filters are not carried over. | theme-audit §locale; WOOCHAT-INTEGRATION sequencing note (WooChat admin hook names fixed before any Arabic admin). |
| D13 | 2026-11-03 | Commerce data for an honest demo (all via `wp nabta setup --demo`, logged in PROGRESS.md, reversible from `backups/2026-11-03-1848-pre-build/db.sql`): products 15–22 un-flagged virtual with weights; units kg/cm; EGP with 0 decimals, symbol `ج.م` after the amount; shipping zone «مصر» with flat rate «توصيل للمنزل» 75 ج.م, free shipping over 10,000 ج.م, local pickup «استلام من الفرع (تجريبي)»; coupons `NABDA10` (10 %), `WELCOME100` (100 ج.م off, min 2,000), `OLDPROMO` (expired 2026-10-01), all described as تجريبي; a real `date_on_sale_to` (2026-11-17) on product 19 so the sale countdown is honest; registration on (My Account + checkout, user-chosen password); products per page 8; store address/email name set; terms page set. | GAP-ANALYSIS §13; REFERENCE-MAP D-shipping/D-coupons/D-registration/D-sale-timer/D-digits. |
| D14 | 2026-11-03 | Catalogue data: category thumbnails from existing media (37/41/38/39) with Arabic descriptions; global attributes «السعة» (`pa_storage`) and «الرامات» (`pa_ram`) on mobiles/laptops for filters; product 23 keeps its custom colour attribute (swatch colours mapped by option text in nabta-core settings, no destructive conversion); fictional demo brands (`product_brand`) «نَبْضة», «تيك ديمو», «أوديو ديمو», «باور ديمو»; two NEW labelled test products (a simple out-of-stock headset, a variable phone with one out-of-stock capacity); three labelled demo reviews («مراجعة تجريبية» by «عميل تجريبي»); two local test customers. Existing products 15–23, variations 24/25, orders #34/#35, media, pages and users are never deleted. | GAP-ANALYSIS §13; CLAUDE.md preservation rules. |
| D15 | 2026-11-03 | Pages and menus: Arabic content for privacy (page 3) and returns (page 9) policies, published; new pages «عن نَبْضة», «اتصل بنا», «الأسئلة الشائعة», «الشروط والأحكام», «تتبع الطلب»; Sample Page set to draft (not deleted); primary menu + three footer menus created and assigned. Homepage page 26 content replaced by `nabta-core` shortcodes. | brief Part 1 §5 utility pages. |
| D16 | 2026-11-03 | Checkout: single page (classic shortcode) with a page-level 3-step indicator (السلة → الدفع → تأكيد الطلب) shown on cart, checkout and order-received; v1 reference governs the form/shipping-method cards, v2 governs the frame, panel and payment tiles; first/last name two-up; read-only quantities with an «تعديل السلة» link; CTA «تأكيد الطلب» with the live total in the sticky summary; no tax row (prices VAT-inclusive, taxes off); duplicate-submit protection on top of WooCommerce's `.processing` guard. | REFERENCE-MAP D-checkout; ref-checkout reports. |
| D17 | 2026-11-03 | Cards: one compact grid card (normal reference) with a sale-band variant (discounted reference) in the same shell; the 360 px hero geometry only as a one-per-row homepage sale spotlight when a product has a real sale end date. Stepper controls render LTR inside (−, qty, +) everywhere. Heart (wishlist) top-inline-start on the image, badge in the band. | REFERENCE-MAP D-cards/D-stepper. |
| D18 | 2026-11-03 | Auth: My Account logged-out page uses the split layout (brand panel + form) with boxed filled inputs; registration form from reference #7 (email, name, phone, password with strength meter), login from #8 (monochrome form, no social buttons, no pre-filled credentials); minimal header (logo only) + footer on auth pages. Lost-password/reset styled in the same idiom. | REFERENCE-MAP D-auth/D-header. |
| D19 | 2026-11-03 | Mobile: fixed bottom navigation (home, shop, chat, cart, account); WooChat launcher docks above it on mobile and bottom-inline-end on desktop; cart toast moves to the top under the header so nothing covers checkout controls. | brief Part 1 §7 launcher rule; retail-gap-dubaiphone. |
| D20 | 2026-11-03 | Build order: foundations by the lead (plugin core + setup, theme tokens/shell/components), then page areas in parallel by file-isolated agents without browser access, then one browser-driving verification agent per round (D1), then Impeccable detect → finish review → documenter. | CLAUDE.md "only one agent drives the browser". |
| D21 | 2026-11-03 | Setup never overwrites a page the client edited: pages written by `wp nabta setup` carry `_nabta_setup_hash`; untouched pages are rebranded or refreshed on rerun, edited pages are reported and kept unless `--force`. The client pack carries the hash. The brand name/tagline fallback is the site title/tagline, never the demo name. | M7 clone test (REBRANDING-AND-HANDOFF §7): the first import rewrote four pages; a client's edited policy pages would have been clobbered. |
