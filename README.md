# Nabta WooCommerce starter

An Arabic, right-to-left WooCommerce storefront for an Egyptian electronics shop, built as a rebrandable starter. It ships as a classic theme plus two plugins and runs on a local WordPress install. This is a demo and starter, not a production store: payments, shipping rates, e-mail delivery and legal texts still have to be configured (see "Before going live").

Demo brand name: نَبْضة ("Nabta"). The brand name, colours, contact details and homepage sections are settings, so the same code can run a second brand without template edits.

## What is in the repository

| Path | What it is |
|---|---|
| `wp-content/themes/nabta` | The storefront theme: templates, CSS (cascade layers, design tokens), vanilla JS, self-hosted Alexandria and Mada fonts, Lucide icon sprite, Arabic translation. Presentation only. |
| `wp-content/plugins/nabta-core` | Site functionality: brand settings screen ("Nabta" in wp-admin), Egyptian localisation (governorates, phone format, EGP), shop rules, homepage shortcodes, contact form, registration fields, Arabic search normalisation, and the `wp nabta` CLI (`setup`, `status`, `export`, `import`, `brand`). |
| `wp-content/plugins/woochat` | WooCHAT live-support plugin (customer widget, agent inbox, REST API), GPLv2+, integrated with the theme. The agent dashboard in wp-admin (Inbox and Conversation screens) uses a card-based layout with logical CSS properties, so it renders in both LTR and RTL admin locales. |
| `demo-content/` | A sanitised export of the demo store: brand, settings, pages, menus, categories, attributes, 11 demo products and their photos. No users, orders or customers. |
| `tools/` | Developer tooling: WP-CLI helper, Arabic catalogue builder, icon sprite builder, font lab, local browser screenshot/test harness, second-brand clone scripts, matrix status updater. |
| `docs/` | Design system (`DESIGN.md`), product context, asset sources and licences, and the project pack (`docs/project/`: brief, build contract, feature matrix, plugin decisions, WooChat integration notes, test results, rebranding and handoff guide). |

## Requirements

- PHP 8.2, MySQL 8 (developed on Local by Flywheel)
- WordPress 7.1, WooCommerce 11.2, TI WooCommerce Wishlist 2.14 (installed from wordpress.org, not included here)
- WP-CLI
- Node 20+ for the optional tools (`tools/browser`, `tools/icons`, `tools/fonts-lab`)
- Python 3.11+ with Pillow for the optional image and matrix scripts

## Install

1. Create a WordPress site and install WooCommerce and TI WooCommerce Wishlist from wordpress.org.
2. Copy `wp-content/themes/nabta` and `wp-content/plugins/nabta-core` (and `wp-content/plugins/woochat` if you want live chat) into the site's `wp-content`.
3. Activate the plugins, then run:

   ```
   wp plugin activate woocommerce ti-woocommerce-wishlist nabta-core woochat
   wp nabta import --from=/path/to/demo-content
   wp nabta setup --demo --activate
   ```

   `setup` is idempotent. It installs the Arabic language packs, store settings (EGP, Egypt-only selling, cash on delivery), a shipping zone for Egypt, the utility pages, menus, and with `--demo` the demo coupons, two test customers (random password printed once) and the brand's hero slides. `--activate` switches to the theme. Rerunning it never duplicates or deletes anything; pages you edited afterwards are left alone unless you pass `--force`.

4. Open wp-admin → Nabta to change the name, logo, colours, contact details and homepage sections.

To clone the store for a client, export a pack on the source site (`wp nabta export --out=<dir outside the web root> --with-media`), then import it on the new site and run `setup --activate` there. `docs/project/REBRANDING-AND-HANDOFF.md` walks through this and the second-brand test.

## Tools

- `tools/wpenv.example.sh`: copy to `tools/wpenv.sh` and set the paths for your PHP, MySQL and WP-CLI; the other scripts source it.
- `tools/i18n/build-ar.py`: regenerates the Arabic `.po` files from the English source strings; compile with `wp i18n make-mo <languages dir>`.
- `tools/icons/build-sprite.mjs`: rebuilds the theme's SVG sprite. It expects the npm packages `lucide-static@1.67.0` and `simple-icons@16.36.0` unpacked into `tools/icons/vendor/lucide` and `tools/icons/vendor/simple-icons` (not committed; download them from npm).
- `tools/browser`: Playwright-core harness that drives a locally installed Chrome with an isolated profile. `npm install` in that folder, set `NABTA_CHROME` if Chrome is not in the default location, then `node shot.mjs <url> <file.png>` or `node run.mjs scripts/<script>.mjs`. The scripts under `scripts/` are the verification runs used during the build; passwords in them are placeholders (`CHANGE-ME`).
- `tools/clone`: creates a second WordPress install, imports the pack and applies `brand-b.json` to prove rebranding. Set the admin password in `01-create-clone.sh` before running.
- `tools/fonts-lab`: renders Arabic font specimens for comparison. The font files are downloaded by `fetch-fonts.php` from Google Fonts and are not committed.

The factory rehearsal uses synthetic receipts to check readiness to start implementation, publish a patch, and consider technical merge readiness. These checks inform readiness only and do not imply or grant publication or merge authority.

## Rebranding

Everything brand-specific lives in one option (`nabta_brand`) edited from wp-admin → Nabta or by `wp nabta brand import brand.json`. The theme reads it with safe fallbacks (site title, default colours). Two colours drive the whole palette through CSS custom properties; greys, radii and type are fixed by the design system (`docs/DESIGN.md`).

## Before going live

The starter does not configure a payment gateway (only cash on delivery), real shipping rates, SMTP delivery, HTTPS, caching rules, or legal review of the policy pages, and the demo coupons, customers, reviews and products marked «تجريبي» must be removed. `docs/project/REBRANDING-AND-HANDOFF.md` sections 6 and 8 list these and the known limitations.

## Status

Snapshot of a working local demo (v0.1.0). The storefront, cart, checkout, account, wishlist and chat flows were tested in a local browser; the test log is in `docs/project/TEST-RESULTS.md`. Not run: a dedicated security code review and two time-bound WooChat tests.

## Licences

- Theme `nabta`, plugin `nabta-core`, plugin `woochat`: GPL-2.0-or-later (`LICENSE`).
- Fonts Alexandria and Mada: SIL Open Font License 1.1 (`wp-content/themes/nabta/assets/fonts/*-OFL.txt`).
- Icons: Lucide (ISC) and Simple Icons brand glyphs (CC0 1.0), see `wp-content/themes/nabta/assets/icons/LICENSE.txt`.
- Demo product photos: Pexels licence, credited in `docs/ASSET-SOURCES.md`; illustrative only, replace them with your own catalogue photos.

## Not included

- WordPress core, WooCommerce and TI WooCommerce Wishlist (install from wordpress.org).
- `node_modules`, the icon vendor packages, downloaded font families, browser profiles and screenshots.
- The local site, its database, test orders, chat sessions, wishlists and the verification screenshot sets.
- The reference screenshots of other stores that guided the layout (third-party material).
- Local configuration (`tools/wpenv.sh`) and any passwords; demo-account passwords in the docs are redacted.
