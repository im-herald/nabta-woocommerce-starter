# TEST-RESULTS — evidence log

All tests run only through the local Chrome harness (`tools/browser/`, host DESKTOP-4DGACAA) and WP-CLI (`wpx`). Screenshots and JSON sidecars live in `tools/browser/out/`. No similarity scores are reported for visual comparisons: composites made with `tools/browser/compare.py` are read and the remaining differences are listed by category (layout, proportion, component, colour/type (expected, D8/D9), content honesty, state coverage, RTL).

Status vocabulary: **pass**, **pass with notes**, **fail**, **blocked**, **not run**.

## A. Foundations (M2) — 2026-11-03

| Id | Test | Result | Evidence |
|---|---|---|---|
| T-GLOB-01 | Theme + plugin activate without PHP errors; key routes return 200 (home, shop, category, cart, my-account, faq, contact), checkout 302 on empty cart, unknown URL 404 | pass | curl loop 2026-11-03 19:33; `wp-content/debug.log` shows only the third-party TI Wishlist textdomain notice (now suppressed) |
| T-GLOB-02 | Homepage renders at 1440 px with no horizontal overflow, no broken images, no console errors, fonts Alexandria/Mada loaded | pass | `tools/browser/out/home-desktop.json` (overflowX false, brokenImages [], consoleErrors [], fonts Alexandria 100 900 + Mada 200 900, 33 requests, 408 KB) |
| T-GLOB-03 | Homepage renders at 390 px (iPhone 13 emulation) with bottom navigation, no overflow | pass | `tools/browser/out/home-mobile.png/.json` |
| T-GLOB-04 | Arabic catalogues load (theme `ar.mo`, plugin `nabta-core-ar.mo`, wishlist `ti-woocommerce-wishlist-ar.mo`) | pass | header placeholder renders «ابحث عن موبايل، لابتوب، سماعة…»; screenshot `home-desktop.png` after 19:46 |
| T-SETUP-01 | `wp nabta setup --demo` idempotent: second run reports "present" and creates nothing | pass | `wpx nabta setup --only=menus` second run: "present (5 items), left unchanged"; customers step rerun created nothing new after the fix |
| T-SETUP-02 | Dry run prints all planned changes without writing | pass | `backups/2026-11-03-setup-demo.log` vs dry-run output 19:20 |

## B–E. Storefront, commerce, account/wishlist, support and quality — round 2 (2026-11-04, verifier lane)

Round 1 (`project/verification/round-1.md`, evidence `tools/browser/out/review-r1/`) found 1 blocker, 13 majors, 20 minors and 6 polish items; all were fixed in code except p3 part 1 (CTA emphasis, by decision) and m16 (checkout keeps the password meter by decision). Round 2 (`project/verification/round-2.md`, evidence `tools/browser/out/review-r2/`) re-checked all 42 ids against the real files: 36 fixed, 3 partial, 2 still failing at the time of the run (M13/N1 wishlist badge and m2/N4 Arabic-Indic digits), both fixed by the lead afterwards and re-checked with `tools/browser/scripts/recheck-r3.mjs` (cart badge 0→1 after an AJAX add and after reload, wishlist badge untouched, quantity input type=text inputmode=numeric dir=ltr, count badge clear of the heart and chip). Rows below are the round-2 results; rows marked **fail** for T-WISH-03 are superseded by the lead re-check noted above.

| Id | Test | Result | Evidence |
|---|---|---|---|
| T-SHOP-01 | Filter rail: category, price range, in-stock, on-sale, brand, storage (GET, counts) | pass | `shop-filtered-desktop.png`, `logs/r2-styles.json` (`p4-range`) |
| T-SHOP-02 | Applied chips remove one filter; reset clears all | pass | `interactive/M2-minicart-after-card-add-desktop.png` (chip "السعر: من 1,200 ج.م" + "إعادة تعيين الكل" after the slider change) |
| T-SHOP-03 | Sort select auto-submits, keeps filters | pass (unchanged since round 1) | `shop-desktop.png` toolbar |
| T-SHOP-04 | Pagination keeps filters | pass (unchanged) | `shop-page2-desktop.png` |
| T-SHOP-05 | Header typeahead; mobile overlay covers the header, results below | pass | `state-search-desktop.png`, `state-search-mobile.png`, `logs/r2-mobile.json` (`m18-search`) |
| T-SHOP-06 | No-results empty state | pass | `search-empty-desktop.png`, `search-empty-mobile.png` |
| T-SHOP-07 | Mega menu open/close/keyboard | pass | `state-mega-desktop.png` |
| T-SHOP-08 | Mobile filter sheet with live count | pass with notes | `shop-filtered-mobile.png`; price inputs still Arabic-Indic (m2) |
| T-SHOP-09 | Card add-to-cart opens the mini-cart without reload | **pass** (was fail) | `logs/r2-product.json` (`M2-shop-after-click`), `interactive/M2-shop-drawer-desktop.png` |
| T-SHOP-10 | Card visuals vs V4/V5; states | pass with notes | `compare/V4-card-normal.png`, `compare/V5-card-sale.png`; heart overlaps the image icon (N3) |
| T-PROD-01 | Colour swatches on 23 update price/stock/variation; add → mini-cart | pass | `logs/r2-product.json` (`m9-after-swatch-*`), `logs/r2-mobile2.json` (`M10-sticky-add-selected`) |
| T-PROD-02 | Capacity chips on 84, 256GB disabled | pass | `logs/r2-product.json` (`p84-chips`) |
| T-PROD-03 | Out-of-stock 83 page | pass (unchanged) | `product-outofstock-desktop.png`, `product-outofstock-mobile.png` |
| T-PROD-04 | Gallery / lightbox | pass (unchanged) | `product-variable-desktop.png` |
| T-PROD-05 | Tabs keyboard (arrows activate) | **pass** (was pass with notes) | `logs/r2-product.json` (`p5-*`) |
| T-PROD-06 | Reviews list + form | pass (unchanged) | `crops/guest/product-sale-desktop-p2.png` |
| T-PROD-07 | Related products row with "عرض الكل" | **pass** (was pass with notes) | `interactive/p3-related-desktop.png` |
| T-PROD-08 | Sticky mobile buy bar; launcher clear; no-selection toast; add with selection | **pass** (was pass with notes) | `logs/r2-mobile.json`, `logs/r2-mobile2.json`, `interactive/M10-*` |
| T-PROD-09 | Share/copy toast | pass (unchanged) | round 1 |
| T-PROD-10 | Buy-now disabled until a variation is chosen | pass | `logs/r2-product.json` (`p3-cta-emphasis` ghost buy-now), `product-variable-desktop.png` |
| T-PROD-11 | Simple product add → mini-cart; sale chip + countdown | pass | `state-minicart-desktop.png` |
| T-PROD-12 | Product page vs V6 | pass with notes | round-1 composite; CTA emphasis by decision (p3) |
| T-PROD-13 | Sticky gallery never slides over tabs/related while scrolling (1440/1024/768) | pass | `logs/scroll-product.json` (0 overlapping steps of 14), `scroll/p23-*.png` |
| T-CART-01 | Quantity stepper AJAX | pass with notes | `auth/cart-desktop.png`; stepper digits Arabic-Indic (N4) |
| T-CART-02 | Remove + undo notice (clears the sticky header) | pass | `interactive/m7-cart-undo-notice-desktop.png` |
| T-CART-03 | Coupons OLDPROMO / WELCOME100 / NABDA10 | pass | `logs/r2-checkout-customer-b.json` (`coupon-*`), `checkout/c2-coupon-*-mobile.png` |
| T-CART-04 | Shipping cards change totals | pass | `auth/cart-desktop.png` (three cards, selected 75) |
| T-CART-05 | Empty cart state, hidden count chip; checkout redirects | pass | `interactive/m8-cart-empty-desktop.png` |
| T-CART-06 | Mini-cart drawer open/qty/remove/Escape/focus | pass | `logs/r2-styles.json` (`keyboard-drawer`), `state-minicart-*.png` |
| T-CART-07 | Cart vs V1 | pass with notes | `compare/V1-cart.png` (§4) |
| T-CHK-01 | Guest COD checkout | pass (round 1 #95; not repeated) | round 1 |
| T-CHK-02 | Logged-in checkout (customer-b, mobile) → #97, prefilled address, order-received without overflow | **pass** (was pass with notes) | `logs/r2-checkout-customer-b.json`, `checkout/c8-order-received-top-mobile.png` |
| T-CHK-03 | Validation: terms, bad phone; list + inline + focus | pass | `crops/checkout/c4-validation-bad-phone-mobile-p1.png`, `c6-filled-mobile-p1.png` |
| T-CHK-04 | Duplicate-submit guard (button disabled) | **pass** (was pass with notes) | `logs/r2-checkout-customer-b.json` (`place-order.during.disabled:true`) |
| T-CHK-05 | Shipping cards + payment tile | pass | `crops/auth/checkout-desktop-p1.png` |
| T-CHK-06 | Order-received page | pass | `checkout/c8-order-received-*-mobile.png` |
| T-CHK-07 | Stock decrement + note + e-mails | pass | `logs/state-after.json` (22 → 14), Mailpit "لديك طلبًا جديدًا: رقم97" |
| T-CHK-08 | Checkout vs V2/V3 | pass with notes | round-1 composites; Arabic privacy text now (M9) |
| T-CHK-09 | Privacy/terms texts in Arabic | **pass** (was fail) | `interactive/M9-checkout-privacy-desktop.png` |
| T-ACC-01 | Login; wrong password; eye toggle | pass (unchanged) | `account-desktop.png` |
| T-ACC-02 | Registration: invalid phone error visible; valid account created | **pass** (was fail) | `interactive/M5-diag-desktop.png`, `interactive/M5-register-success-desktop.png` |
| T-ACC-03 | Lost password | pass (unchanged) | `lost-password-desktop.png` |
| T-ACC-04 | Orders list and order view | pass | `interactive/account-orders-desktop.png`, `account-order-view-desktop.png` |
| T-ACC-05 | Address edit validation; details; payment methods hidden | pass (unchanged) | `auth/account-addresses-desktop.png`, `auth/account-details-desktop.png` |
| T-ACC-06 | Logout | pass | `logs/r2-account.json` (`logged-out`) |
| T-ACC-07 | Logged-in account on mobile (nav chips scroll, no overflow) | **pass** (was fail) | `logs/r2-mobile.json` (`M6-overflow`), `interactive/M6-dashboard-top-mobile.png` |
| T-ACC-08 | Auth pages vs V7/V8 | pass with notes | `compare/V7-register.png`, `compare/V8-login.png` |
| T-WISH-01 | Add from a card | pass (unchanged) | round 1 |
| T-WISH-02 | Add from the product page (simple; variable after selection) | pass with notes | `logs/r2-wishlist.json` (19 and 22 added) |
| T-WISH-03 | Header counter updates (guest) | pass (lead re-check after N1 fix) | `tools/browser/scripts/recheck-wish.mjs` 2026-11-04 00:20: two card adds → badge «2» on the next page, class without `cart-count--empty`, wishlist page 2 items; round-2 fail was caused by the cart fragment overwriting the badge (fixed in `inc/woocommerce.php`) |
| T-WISH-04 | Wishlist page grid | pass | `interactive/M13-wishlist-page-desktop.png` |
| T-WISH-05 | Guest persistence | pass | `logs/r2-wishlist.json` (`wishlist-page` 2 items across pages) |
| T-WISH-06 | Empty state | pass | `auth/wishlist-desktop.png`, `wishlist-desktop.png` |
| T-CHAT-01 | Guest session, persistence, cookie | pass | `logs/r2-final.json` (`guest-sent`, cookie `woochat_guest_token`) |
| T-CHAT-02 | Isolation | pass (unchanged) | round 1 |
| T-CHAT-03 | Agent inbox, thread, reply | pass | `chat/r2-agent-inbox-desktop.png`, `logs/r2-chat.json` (`agRest` 201s) |
| T-CHAT-04 | Unread badge + plural label, read receipt | pass | `chat/m15-badge-2-desktop.png`, `logs/r2-chat.json` (`m15-badge`, `after-open-replies`) |
| T-CHAT-05 | Close → rating → reopen | pass with notes (round 1; m20 documented) | round 1 |
| T-CHAT-06 | Schedule/presence states + wording | **pass** (was pass with notes) | `logs/M3-fixed-times.txt`, `logs/r2-chat.json` (`M3-*`) |
| T-CHAT-07 | Logged-in merge (guest fields cleared) | pass | `logs/m17-sessions.json` (session 13) |
| T-CHAT-08 | Order suggestion + confirmation card | **pass** (was fail) with notes | `logs/r2-chat.json` (`M4-after` 201); card text invisible in the admin thread (N2) |
| T-CHAT-09 | Mobile launcher/bottom nav/product sticky | **pass** (was pass with notes) | `logs/r2-mobile.json` (`M10-*`, `TQ07-*`) |
| T-CHAT-10 | Typing indicator | partial | m1 — `logs/r2-chat.json` (`m1-typing-*`) |
| T-CHAT-11 | Theme switch | not run | would change a live option during the owner's session |
| T-CHAT-12 | Idle polling | not run | time-bound |
| T-Q-01 | Console/PHP errors on every page | pass | §5.1; `debug.log` 0 bytes |
| T-Q-02 | Keyboard navigation | pass | `logs/r2-styles.json` (`keyboard-drawer`), `logs/r2-product.json` (`p5-*`), M5 focus |
| T-Q-03 | Reduced motion | pass | `logs/rm-capture.json`, `rm/*.png` |
| T-Q-04 | Responsive 390/1440 without overflow | **pass** (was fail) | §5.1 — 93 captures + logged-in account pages + order-received #97 all overflow-free |
| T-Q-05 | Performance budget | pass with notes | §5.2; cart 92 KB scripts, checkout 516 KB by decision (m16) |
| T-Q-06 | Security review | not run (code review out of this lane) | observed: nonces on REST writes, 403 isolation, httpOnly guest token |
| T-Q-07 | WooChat launcher hidden on auth pages on phones | pass | `logs/r2-mobile.json` (`TQ07-launcher-auth-pages`), `interactive/TQ07-login-mobile-mobile.png` |

## F. Rebranding and clone (M7) — 2026-11-03

| Id | Test | Result | Evidence |
|---|---|---|---|
| T-SETUP-03 | Client pack export contains no users, customers, orders, sessions, API keys or passwords | pass | `clone/pack` grep for customer e-mails, demo passwords, tester/agent user names, consumer keys: only the WooCommerce option name `woocommerce_registration_generate_password` matched; README lists the exclusions (`backups/clone-02.log`) |
| T-SETUP-04 | Fresh WordPress + WooCommerce + TI Wishlist + theme/plugins installed by `tools/clone/01-create-clone.sh`, pack imported and setup run by `03-import-brand-b.sh` | pass with notes | `backups/clone-01.log`, `clone-03.log`; notes: WordPress 7.1 has no Arabic core build (en_US + language pack), Local's `sys_temp_dir` is unwritable (overridden per command), `woocommerce_task_list_hidden` update error is harmless |
| T-SETUP-05 | Setup rerun on the clone and on the demo changes nothing (every page/menu/zone/method «present») | pass | `wpx nabta setup --only=pages` on the demo 21:05: 8 × «present»; clone `wp nabta setup --dry-run` after import: no planned writes |
| T-SETUP-06 | Setup does not overwrite a page edited after setup; `--force` does | pass | clone about page edited via WP-CLI → rerun reports «customised since setup, left unchanged (use --force to overwrite)» and keeps the edit; `--dry-run --force` prints «(forced)»; `--force` restores the template (clone log 21:12) |
| T-BRAND-01 | Second brand (`tools/clone/brand-b.json`: «تك هاوس», #0f5e4f/#c2410c, different contact) applied without any template or CSS edit | pass | clone homepage HTML: title «تك هاوس», `#0f5e4f` ×3, `#1446a0` ×0, demo e-mail/phone ×0, `store-demo.local` ×0, `[nabta_` ×0; about page lead paragraph carries «تك هاوس» (REBRANDING-AND-HANDOFF §7) |
| T-BRAND-02 | No demo brand value survives in theme/plugin code | pass with notes | grep over `themes/nabta` + `plugins/nabta-core` (php/js/css/html): colour defaults in tokens/brand fallbacks, comments, and the demo catalogue text inside the `--demo` setup step only; brand name/tagline fallback changed to the site title/tagline. Notes: the demo catalogue (product names, brand term «نَبْضة») is data the reseller replaces (§4 step 3) |
| T-BRAND-03 | Clone screenshots (home, shop, product, cart, my-account, contact, FAQ at 1425 and 390) | pass with notes | `tools/browser/out/clone-*.png` + `.json` (0 console errors, 0 failed requests, overflowX false everywhere); first capture showed WooCommerce's «coming soon» placeholder on shop/product/cart/account → setup now sets `woocommerce_coming_soon=no`, recaptured 23:20 |
| T-Q-07 | Clone PHP log after import, setup, status, dry-run and the HTTP smoke | pass | `clone/public/wp-content/debug.log`: two notices from WordPress/WooCommerce activation (HTTP_HOST during `core install`, WooCommerce textdomain during plugin activation), nothing from nabta-core/theme; demo `wp-content/debug.log` empty after the pages step |
