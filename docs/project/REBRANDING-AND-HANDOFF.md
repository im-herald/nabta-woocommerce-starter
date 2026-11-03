# REBRANDING-AND-HANDOFF — how to turn this starter into a client's store

Draft 2026-11-03 (lead). Sections marked *(to confirm in M7/M8)* are completed after the clone test and the verification round.

## 1. What you are handing over

| Part | Location | Role |
|---|---|---|
| Theme `nabta` | `wp-content/themes/nabta` | Presentation only: templates, CSS layers (`assets/css/*.css`), JS (`assets/js/*.js`), fonts (Alexandria + Mada, OFL), Lucide icon sprite, Arabic catalogue `languages/ar.mo`. |
| Plugin `nabta-core` | `wp-content/plugins/nabta-core` | Brand settings (`nabta_brand` option + admin screen **Nabta**), Egyptian localisation, shop rules, homepage sections (shortcodes), contact form, registration fields, curated translations, `wp nabta` commands, client pack export/import. |
| Plugin `woochat` | `wp-content/plugins/woochat` | Live support widget + agent inbox (see `WOOCHAT-INTEGRATION.md`). |
| Content | pages (about, contact, faq, privacy-policy, refund_returns, terms, order-tracking, home), menus, product categories/brands/attributes | Created idempotently by `wp nabta setup`; editable in wp-admin. |
| Tools (not deployed) | `D:\local-sites\store-demo-1\tools\` | WP-CLI helper, browser harness, font lab, icon sprite builder, i18n builder, checkpoint script. |

Theme ↔ plugin boundary: the theme never stores brand data (it reads `nabta_brand()` with safe fallbacks), and the plugin never prints CSS beyond the brand colour variables. Switching to another theme keeps the shop rules, pages, shortcode output (unstyled) and WooChat working.

## 2. Rebranding in one screen (wp-admin → Nabta)

| Tab | Fields | Where it shows |
|---|---|---|
| Identity | Store name, tagline, logo (SVG/PNG), primary colour + text-on-primary, sale accent + text-on-accent, announcement bar (on/off + text), footer description, copyright line, demo mode + demo notice | Header wordmark/logo, buttons, links, badges, announcement, footer, demo notices, theme-color meta, WooChat launcher colour |
| Contact & social | Phone, WhatsApp, contact e-mail, address, working hours, Facebook/Instagram/X/TikTok/YouTube | Announcement bar phone, footer contact block, contact page details, mobile menu, social icons (only filled ones) |
| Homepage sections | 3 hero slides (product slug or custom title/text/link/image), 3 shopping facts, 4 "why us" reasons | `[nabta_hero]`, `[nabta_trust]`, `[nabta_whyus]` on the homepage |
| Shop rules | Egypt-only selling + phone validation, coupons on/off, products per page, colour-swatch map | Checkout countries/validation, coupon fields, catalogue pagination, variation swatches |
| Tools | Download/upload `brand.json`, run setup (with/without demo data), reset | — |

Colour guidance: keep ≥ 4.5:1 contrast between the primary colour and its text colour (the demo uses #1446a0 / white and #d81e3c / white). Everything else (greys, radii, type) is fixed by the design system so a colour change never breaks the look.

Homepage section order and the remaining sections (categories, deals, new arrivals, banner, brands, FAQ, quick links) are shortcodes in the homepage page content: `[nabta_demo_notice] [nabta_hero] [nabta_trust] [nabta_categories title="…"] [nabta_spotlight title="…"] [nabta_products type="sale|new|best|category|ids" limit="4" title="…" cat="slug"] [nabta_banner title="…" text="…" label="…" cat="laptops" image_file="file.jpg" note="…"] [nabta_brands] [nabta_whyus] [nabta_faq limit="4"] [nabta_quicklinks]`.

## 3. Command-line setup (idempotent)

```
wp nabta status                       # what is configured
wp nabta setup --dry-run              # print the changes without writing
wp nabta setup                        # language packs, store settings, shipping zone مصر, pages, menus
wp nabta setup --demo                 # + demo catalogue data, coupons, test customers (random password printed once in the log), demo brand slides
wp nabta setup --brand=brand.json --activate   # import a brand first, then activate the theme
wp nabta setup --only=pages,menus     # rerun selected steps
wp nabta setup --force                # also rewrite setup pages that were edited since setup wrote them
wp nabta brand export brand.json / import brand.json / reset
```
Every step checks before it writes: rerunning never duplicates pages, menus, zones, coupons, terms or products, and never deletes anything. The setup pages (about, policies, FAQ, tracking, homepage) are rewritten only while they are untouched since setup last wrote them (setup stores a hash in `_nabta_setup_hash`), so a brand change still rebrands the template pages; a page the client edited is reported as «customised since setup, left unchanged» and kept unless `--force` is passed.

## 4. Client pack (clone to another install) *(confirmed in M7, see §7)*

1. On the starter: `wp nabta export --out=D:\path\outside\webroot\pack --with-media` → `brand.json`, `settings.json`, `pages.json`, `menus.json`, `terms.json`, `products.json`, `media.json`, `media/`, `README.md`. No users, customers, orders, sessions, logs, API keys or e-mail addresses other than the brand contact are included (verified by grep on the exported pack). `pages.json` carries each page's `setup_hash` so the clone knows which pages are still untouched templates; WordPress' draft sample page is exported too (harmless, stays a draft).
2. On the client install (fresh WordPress + WooCommerce + TI Wishlist + `nabta-core` + `nabta` + optionally `woochat`): `wp nabta import --from=<pack>`, then `wp nabta brand import <client-brand.json>` (or edit the brand in wp-admin), then `wp nabta setup --activate`. Running setup after the brand import rebrands the untouched template pages (about, policies, FAQ) to the new name.
3. Replace demo content: upload the client's logo and product photos (Media), edit products/prices, update the three policy pages (they are templates and say so), set real contact details, turn **Demo mode** off, remove the demo coupons/customers/reviews if they were imported (the pack does not include customers or reviews).
4. Verify prerequisites in §6 before calling the store production-ready.

## 5. Licensing

- Theme and plugins written for this project: GPL-2.0-or-later (reseller may redistribute; keep the headers).
- WooCommerce, TI WooCommerce Wishlist: GPL (install fresh on the client site; do not ship modified copies).
- Fonts Alexandria and Mada: SIL OFL 1.1 (`assets/fonts/*-OFL.txt`; never rename or sell the fonts alone).
- Icons: Lucide (ISC) and Simple Icons brand glyphs (CC0) — `assets/icons/LICENSE.txt`; brand marks only link to the store's own accounts.
- Photos: Pexels licence, illustrative only (`ASSET-SOURCES.md`); the client must replace them with their own catalogue photos.
- WooChat: licence of its source project applies to the copy; its "License" settings section is a non-functional scaffold.

## 6. Production prerequisites (the demo does NOT configure these)

- Real payment gateway(s) (Paymob/Fawry/…): the demo enables cash on delivery only.
- Real shipping rates per governorate, carrier integration and delivery promises: the demo zone «مصر» has three demo methods.
- Transactional e-mail delivery (SMTP provider): locally Mailpit captures mail; nothing is sent to real recipients.
- Legal review of the privacy, returns and terms pages (templates).
- WooChat: push notifications, AI replies, GDPR cleanup are disabled/deferred (see `WOOCHAT-INTEGRATION.md`); agents need accounts with the shop manager role.
- HTTPS, caching/CDN (WooChat guest tokens and nonces must not be cached: see its integration notes), backups, WP_DEBUG off.
- Store visibility: `wp nabta setup` switches WooCommerce out of «coming soon» mode (`woocommerce_coming_soon=no`). If the client wants to stay hidden while loading products, set it back to `yes` in WooCommerce › Settings › Site visibility and run setup again only after launch (setup would switch it to live again).
- Remove demo data: coupons NABDA10/WELCOME100/OLDPROMO, customers customer-a/b@example.test, demo reviews, test products «(تجريبي)», hero slide copy.

## 7. Second-brand clone test (M7, run 2026-11-03)

Procedure (scripts in `tools/clone/`, run from Git Bash; logs in `backups/clone-01.log`, `clone-02.log`, `clone-03.log`):

1. `01-create-clone.sh`: fresh WordPress 7.1.4 in `clone/public` (outside the web root) with database `nabta_clone`, site title «تك هاوس», WooCommerce 11.2.1 and TI WooCommerce Wishlist 2.14.1 from wordpress.org, copies of `nabta-core`, `nabta` and `woochat`, Arabic core and WooCommerce packs. Environment quirks handled by the script: WordPress 7.1 has no Arabic core build on wordpress.org yet (en_US download, Arabic pack added afterwards), and Local's php.ini pins `sys_temp_dir` to an unwritable Windows folder (overridden per command).
2. `02-export-pack.sh`: `wp nabta export --with-media` on the demo → `clone/pack`: brand, settings, 14 pages, 4 menus, categories/brands/attributes, 11 products, 10 media files, README. A grep for customer e-mails, passwords, API keys and user names found nothing; the only demo contact values are inside `brand.json`, which the client's brand file replaces.
3. `03-import-brand-b.sh`: `wp nabta import`, `wp nabta brand import tools/clone/brand-b.json` (name «تك هاوس», colours #0f5e4f / #c2410c, Mansoura demo address, phone 01111111111, e-mail hello@techhouse.example), `wp nabta setup --activate`, title update, rewrite flush, `wp nabta status`.
4. `serve.sh` (`php -S 127.0.0.1:8090` with `router.php`), HTTP smoke with curl, then screenshots with the local browser harness.

Results:

- Routes: home, shop, cart, my-account, contact, FAQ and a product page return 200; checkout and wp-admin redirect as expected; an unknown URL returns 404. The clone's PHP log holds two notices from WordPress/WooCommerce activation only; `wp nabta status`, `setup --dry-run`, import and setup add nothing to it.
- Brand B appears everywhere the theme reads the brand option: `<title>`, header wordmark, announcement bar, footer, contact details, `theme-color` meta and the CSS variables (homepage HTML: `#0f5e4f` ×3, `#1446a0` ×0, demo e-mail/phone ×0, `store-demo.local` ×0, raw `[nabta_` shortcodes ×0).
- The demo name «نَبْضة» still occurs 37 times on the clone homepage; every occurrence is catalogue data (product names such as «هاتف نَبْضة One», the product_brand term «نَبْضة», hero slides generated from those products). The pack ships the demo catalogue on purpose (layout needs products); §4 step 3 tells the reseller to replace it.
- Code grep (theme + plugin, all PHP/JS/CSS/HTML) for the demo name, colours, e-mail, phone and host: only the design-system colour defaults, the demo catalogue text inside the `--demo` setup step, and comments. The brand-name/tagline fallback now reads the site title and tagline (changed during this test; previously the demo name).
- Found and fixed during the test: setup rewrote any page whose content differed from its template, which would have clobbered a client's edited policy pages on every rerun. Setup now stores `_nabta_setup_hash` on the pages it writes, rewrites only untouched pages (so the brand change above still rebranded the template pages on the clone), reports «customised since setup, left unchanged (use --force to overwrite)» otherwise, and `--force` overrides. Verified on the clone: a simulated client edit of the about page survived `wp nabta setup --only=pages` and was replaced only with `--force`.
- Found and fixed during the test: a fresh WooCommerce starts in «coming soon» mode, so the clone's shop, product, cart and account pages showed WooCommerce's placeholder («أشياء رائعة تلوح في الأفق») while the homepage worked. `wp nabta setup` now sets `woocommerce_coming_soon` to `no` (store step); rerun on the clone: «yes → no», shop renders 11 products.
- Screenshots (local harness, `tools/browser/out/clone-*.png`, desktop 1425 px and phone 390 px @2x, sidecar JSON with 0 console errors, 0 failed requests, no horizontal overflow on every page): `clone-home-*`, `clone-shop-*`, `clone-productnabta-max-demo-*`, `clone-cart-*`, `clone-my-account-*`, `clone-contact-*`, `clone-faq-*`. They show the second brand in the wordmark (orange dot = accent), announcement bar, buttons (green primary), footer and contact details, with the demo catalogue photos and names as data.

## 8. Known limitations (updated after fix round 1, 2026-11-03)

- Checkout and My Account load WooCommerce's password-strength meter (zxcvbn, ~400 KB gzip, lazy) because passwords are user-chosen; the cart page no longer loads it nor selectWoo. Keep it unless the client switches to generated passwords.
- A variable product cannot be added to the wishlist until a variation is chosen (TI Wishlist behaviour, consistent with the add-to-cart rule).
- WooChat: an agent «Close» ends the conversation immediately (the customer gets a closed notice, rating and reopen); the REST-only agent-initiated «pending close» path has no inbox button. Push notifications, AI replies and lifecycle/GDPR cleanup remain disabled (WOOCHAT-INTEGRATION.md).
- Product page: «أضف إلى السلة» is the primary action and «اشترِ الآن» secondary by decision (the reference inverts them).

- Product photos are illustrative Pexels photos, not the demo products; labelled as such.
- Only Arabic storefront strings are translated for the theme/plugin; wp-admin strings of `nabta-core` are English.
- Installments/BNPL, bank offers, branch stock, OTP login, social login, loyalty: documented as external integrations, not built (`PLUGIN-DECISIONS.md`).
