# Demo asset sources

The original product illustrations (phone, laptop, headphones, accessory) were created locally for this demo with Pillow and are explicitly marked “DEMO IMAGE”; their files remain available as fallbacks. Stock photos below are illustrative, not photographs of verified catalog models. Product descriptions have been changed to remove unverified specifications and identify the imagery and prices as demo-only.

## Imported product images

All eight distinct imported images are used under the [Pexels license](https://www.pexels.com/license/): commercial use and modification are allowed and attribution is not required, but endorsement by depicted brands or people must not be implied. No endorsement is claimed. Credits are supplied voluntarily.

- Product 15, media 36: [Black Android Smartphone on White Table](https://www.pexels.com/photo/black-android-smartphone-on-white-table-5961044/), Oscar Helgstrand. The base shown is illustrative and is not represented as included.
- Product 16, media 37: [Close-Up Shot of a Smartphone on White Surface](https://www.pexels.com/photo/close-up-shot-of-a-smartphone-on-white-surface-8533741/), Hanna Pad.
- Product 17, media 40: [Close-up of Laptop Keyboard](https://www.pexels.com/photo/close-up-of-laptop-keyboard-331684/), Maddy Jaya. The picture is a close-up, not a verified representation of the fictional demo product.
- Product 18, media 41: [Photo of Laptop on White Surface](https://www.pexels.com/photo/photo-of-laptop-on-white-surface-6968093/), Mikhail Nilov. A third-party laptop is shown for illustration only.
- Product 19, media 38: [White Headset On White Background](https://www.pexels.com/photo/white-headset-on-white-background-3394648/), Sound On.
- Product 20, media 42: [Black Wired Headphones Close-Up](https://www.pexels.com/photo/black-wired-headphones-close-up-photo-12266870/), Paul Seling. Third-party headphones are shown for illustration only.
- Product 21, media 43: [Hand of a Person Holding an Adaptor](https://www.pexels.com/photo/hand-of-a-person-holding-an-adaptor-12965167/), Alfin Auzikri. The image includes a third-party mark; no affiliation or endorsement is implied.
- Product 22, media 39: [Close-Up Shot of a Clear Phone Case](https://www.pexels.com/photo/close-up-shot-of-a-clear-phone-case-7360460/), Eduardo Barbosa.
- Product 23 reuses media 37 as a generic front-view phone image. Its on-page label states that the picture does not show the selected color; both color variations remain unchanged.

The downloads were verified as JPEG images and visually inspected before import. Some later images show third-party marks; descriptions explicitly state that the pictures are illustrative and do not imply affiliation. Specific models and technical specifications have not been verified.

The previous Arabic typeface was Noto Naskh Arabic UI Regular, Copyright 2013 Google Inc., obtained from the locally installed Epic Games Launcher (`Engine/Content/Slate/Fonts/NotoNaskhArabicUI-Regular.ttf`). It remains as a legacy asset; the storefront now uses Tajawal, documented below. The Noto metadata identifies the SIL Open Font License 1.1. Its full license remains at `wp-content/themes/nabta-demo/fonts/OFL.txt`; the accompanying local Noto notice additionally identifies the Noto Project Authors. Upstream project: https://github.com/notofonts/arabic. Tahoma and Arial are system fallbacks and are not bundled.

Pexels was researched as a possible source: https://www.pexels.com/license/ permits free commercial use and does not require attribution, subject to its restrictions on endorsement, identifiable people, and redistribution. The photo https://www.pexels.com/photo/headphones-smartphone-and-laptop-17726845/ by Imthiyaz Syed was considered for a generic banner but is not used.

Rejected candidates included https://www.pexels.com/photo/black-studio-headphones-on-white-background-30428610/ by Vladislav Anchuk and https://www.pexels.com/photo/a-close-up-shot-of-a-laptop-on-a-white-background-10655906/ by Adrian Regeci because their branding was visible. A Lightning cable candidate did not match the demo USB-C charger. These are not installed.

Further source research included [Unsplash](https://unsplash.com/license), whose license permits commercial use without mandatory attribution, subject to its terms. WordPress retrieved actual JPEGs for [a laptop desk scene by Jakub Żerdzicki](https://unsplash.com/photos/a-laptop-computer-sitting-on-top-of-a-white-desk-c7YfMinbjYU) and [corded headphones by Zyanya BMO](https://unsplash.com/photos/black-corded-headphones-on-white-surface-D7yHnQD0SLs). They were rejected: the laptop is incidental to a desk scene and the headphones visibly show a Sony logo. A second headset image did not clearly establish a wired connection. No Unsplash photo was imported.

`wp-content/themes/nabta-demo/promo-demo.webp` is an original OpenAI-generated, fictional illustrative promotional image created for this demo; it is not a photo of the catalog products. It is labeled as digitally generated on the storefront. No third-party photographer attribution applies.
## Storefront typography upgrade — 2026-11-02

Locally hosted Tajawal Regular and Bold, copyright 2018 Boutros International. Downloaded through WordPress HTTP from the official Google Fonts repository: https://github.com/google/fonts/tree/main/ofl/tajawal . Actual files `Tajawal-Regular.ttf` (60,364 bytes) and `Tajawal-Bold.ttf` (59,988 bytes), stored in the theme's `fonts/` directory. SIL Open Font License 1.1, retained as `fonts/Tajawal-OFL.txt`; permits use and redistribution with the license/copyright retained. TrueType signature checked, browser font loading verified. No external font requests needed. Existing Noto font remains as an unused legacy asset.

No new product photographs were downloaded in this upgrade. Promotions use existing licensed media for products 19 and 17. Core WordPress Dashicons are used for header/search controls; existing TI Wishlist supplies its heart icon. No retailer logos or promotional assets copied into the storefront. Captured retailer screenshots are review evidence only.

## Product-gallery detail crops

Media 45 (product 19) and media 46 (product 23) are locally generated center detail crops of those products' existing Pexels-licensed photos. Their creators, source URLs and Pexels license remain as recorded above for the original images. Modification is permitted by that license, with no mandatory attribution. These crops are labeled in Arabic alt text as details of the same illustrative photo; they do not represent different angles or color-specific photographs. Original image files and product IDs remain intact.


## Nabta theme rebuild — 2026-11-03

Typography: Alexandria (variable, Copyright 2022 The Alexandria Project Authors, https://github.com/Gue3bara/Alexandria) and Mada (variable, The Mada Project Authors, https://github.com/noondigital/mada) downloaded from the google/fonts repository through WordPress HTTP (`download_url()`), converted to WOFF2 with fontTools, and stored as `wp-content/themes/nabta/assets/fonts/Alexandria-wght.woff2` and `Mada-wght.woff2` with their `OFL.txt` files beside them (SIL Open Font License 1.1). Both are self-hosted; no external font requests. Rendered specimens of all 22 evaluated families are in `tools/fonts-lab/out/`. Tajawal and Noto Naskh Arabic UI remain only inside the inactive `nabta-demo` theme.

Icons: outline icons from Lucide 1.67.0 (ISC License) and brand glyphs from Simple Icons 16.36.0 (CC0 1.0), compiled by `tools/icons/build-sprite.mjs` into the inline sprite `wp-content/themes/nabta/assets/icons/sprite.svg`; licence texts in `assets/icons/LICENSE.txt`. Dashicons is no longer loaded on the storefront.

Images: no new photographs were added. Category thumbnails reuse media 37, 41, 38 and 39 (Pexels, illustrative, see above). The two test products created by `wp nabta setup --demo` reuse media 38 and 36 and are labelled «(تجريبي)» with «صورة توضيحية». `promo-demo.webp` (AI-generated) is not used by the new theme.
