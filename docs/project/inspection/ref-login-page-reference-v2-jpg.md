# Reference map: `D:\local-sites\login-page-reference-v2.jpg` (login page, desktop)

- Source file: `D:\local-sites\login-page-reference-v2.jpg` (735 x 547, JPEG)
- Owner classification (filename rule): **EXPLICIT TARGET — login page**; this variant shows the login ("Welcome Back") form.
- Inspection method: image opened with the Read tool, plus 3x crops of the form column (top and bottom) and the overlay chip, and pixel colour sampling / edge scans with a Pillow script (`crop_login.py` in the session scratchpad). All pixel coordinates below are measured on the 735 x 547 image. The mock card is ~664 px wide at this scale, so dimensions translate roughly **1:1.7** to a 1140 px desktop card (see section 6 for scaled targets).
- Legend: **OBSERVED** = visible in the image; **INFERRED** = my reading of intent/behaviour, not visible.
- Related maps: `ref-cart-reference-webp.md`, `ref-checkout-reference-webp.md` (same folder). Those references use a different visual language (KIXY, monospace + black/white). This login reference is a third, unrelated design system (soft grey canvas, pill buttons, 3D art), so **the three references do not form one coherent system** and we must pick one token set for the whole store.

---

## 1. Identification

| Item | Finding |
|---|---|
| Page type | **OBSERVED**: standalone sign-in page: brand mark, "Welcome Back!" headline, email + password fields, remember-me, primary "Log in" button, secondary "Log in with Google" button, "Don't have an account? Sign Up" footer. No store chrome (no header, nav, search, breadcrumbs, footer, cart). |
| Device / viewport | **OBSERVED**: desktop proportions. A large rounded white card (x 36–700, y 60–505, ~664 x 445 px, aspect ~1.49:1) floats on a flat light-grey canvas (`#e2e2e2`–`#e5e5e5`). The card is cut by the canvas edge on neither side, but the canvas is itself a cropped presentation frame. |
| UI state(s) shown | **OBSERVED**: filled-in state. Email field contains `hello.alex@gmail.com`; password field shows the literal characters `41` followed by a text caret `|` (i.e. the password is **unmasked** and the field is **focused**: the caret is visible, but no focus ring or underline colour change is rendered). "Remember me" is **checked**. No error, loading, or hover state. The eye icon is in its default (not struck-through) state. |
| Mockup vs real site | **INFERRED, high confidence**: a frame from a motion/video design shot, not a live site. Evidence: (a) a pill-shaped overlay chip at the top (x≈300–432, y≈15–50) with a circular avatar and the text `alexkyr.com` in blue-grey, which is a designer watermark/attribution, not a page element; (b) a circular **mute/speaker icon** at bottom-right (x≈670–710, y≈485–520) typical of a Dribbble video player; (c) the password shown in clear text with a caret mid-animation; (d) the 3D render is a hero illustration, not product photography. |
| Brand shown | **OBSERVED**: "Kreative" wordmark with a small black rounded-rectangle icon containing a face (the same face as the purple 3D flower character). Designer attribution "alexkyr.com". **We do not copy the wordmark, the icon, the 3D character, or the attribution.** Only layout, hierarchy, spacing and interaction patterns are adapted. The Google "G" logo is a third-party trademark and the Google button must not be copied either (see section 5). |
| Language / direction | **OBSERVED**: English, LTR, sentence case except the title. No currency or numerals apart from the `41` password text. |

---

## 2. Section-by-section map (top to bottom, then left to right)

### 2.0 Presentation layer (not part of the page)
- **OBSERVED** canvas: flat `#e2e2e2`–`#e5e5e5` grey, no gradient, no texture, no noise. Fills the whole 735 x 547 frame.
- **OBSERVED** attribution chip (x≈300–432, y≈15–50, ~132 x 35 px): pill, slightly lighter than the canvas (`#eeedf2`), inner avatar circle (blue background, illustrated person, ~26 px) at the left, text `alexkyr.com` (~11 px, blue-grey `#6b7a99`-ish). **Not a UI element; ignore.**
- **OBSERVED** mute icon (bottom-right, ~40 px circle, dark glass with white speaker-crossed glyph). **Not a UI element; ignore.**
- **INFERRED**: the real page would be a full-viewport grey background with the card centred both axes (card top 60 px, bottom 42 px; left 36 px, right 35 px in this frame).

### 2.1 Card (page surface)
- **OBSERVED** bounds x 36–700, y 60–505 (~**664 x 445 px**), white `#ffffff`.
- **OBSERVED** corner radius very large: **~40 px** at this scale (the curve at the top-left starts around x 36+40). Scales to ~56–64 px on a real desktop; a 32–40 px radius would read the same.
- **OBSERVED** no border. A very soft shadow is present beneath the card (canvas directly under the bottom edge samples `#dfdfdf` vs `#e5e5e5` elsewhere), i.e. a large-blur, low-opacity drop shadow (**INFERRED** roughly `0 20px 60px rgba(0,0,0,.06)`).
- **OBSERVED** inner layout: **two columns**, no divider line.
  - Left: illustration panel x 61–398 (~**337 px**), y 96–486 (~**390 px**).
  - Right: form column, content x 450–646 (~**196 px** wide), centred on x≈548.
- **OBSERVED** padding: 25 px from card edge to illustration (left), 36 px top, 19 px bottom. Gap from illustration to form content: 52 px. Form content to card right edge: 54 px.
- Proportions of the card interior (x 61–646 = 585 px of content): illustration **~58%**, form content **~34%**, gap ~8%. Counting the full right half (398→700 = 302 px) the split of the card is **~51% / 49%** illustration vs form area, with the form itself occupying only ~65% of its half (generous side margins).

### 2.2 Left column: illustration panel
- **OBSERVED** a rounded rectangle (radius ~**20 px**), light grey background (`#dddddb` at the bottom, warmer `#f1e5cd`-ish behind the yellow sphere at the top because of the render's reflected light), containing a 3D render: a large lilac/periwinkle "flower" character with a cute black face (centre ~x 230, y 270), a yellow-and-white striped sphere (top-left), a blue sphere (top-right), glass bubbles, a purple blob, a yellow blob, and a blue cube (bottom-right, `#616cfc`). Objects are cropped by the panel edges on all sides (bleed).
- **OBSERVED** no text, no overlay, no caption, no carousel dots, no logo inside the panel.
- **INFERRED**: purely decorative brand art, probably animated in the video (floating objects). Its role is to fill the left half with warmth and colour so the form can stay minimal.
- **INFERRED**: the panel sits inside the card padding (not full-bleed to the card edge), creating a double-rounded "card within a card" effect.

### 2.3 Right column: form (all elements centred on x≈548 unless noted; widths are the 196 px column)

Vertical rhythm (y positions of element centres / edges, measured):

| # | Element | y (px) | Height | Gap above |
|---|---|---|---|---|
| 1 | Brand lockup "Kreative" | 117 | ~10 | 57 from card top |
| 2 | Headline "Welcome Back!" | 161–171 (cap height) | ~20 font | ~44 |
| 3 | Subtitle "Enter Your Details Below" | 185–188 | ~8 font | ~14 |
| 4 | Label "Email" | 236 | ~7 font | ~48 |
| 5 | Value `hello.alex@gmail.com` | 247 | ~9 font | 11 |
| 6 | Underline (1 px, `#e1e1e1`) | 260 | 1–2 | 13 |
| 7 | Label "Password" | 286 | ~7 | 26 |
| 8 | Value `41\|` + eye icon (right end, x≈640) | 298 | ~9 | 12 |
| 9 | Underline | 311 | 1–2 | 13 |
| 10 | Row: [checkbox] "Remember me" (left) / "Forgot password?" (right) | 325 | ~9 | 14 |
| 11 | Primary button "Log in" | 346–378 | **32** | 21 |
| 12 | Secondary button "Log in with Google" | ~389–419 | **~30** | ~11 |
| 13 | Footer "Don't have an account? **Sign Up**" | 464 | ~7 | ~45 |

Component details:

1. **Brand lockup** (OBSERVED): small filled black rounded square (~11 x 9 px) with a tiny white face, then "Kreative" in medium-weight sans, ~11 px, black. Centred. It is the only element above the headline; there is no "back to store" link.
2. **Headline** (OBSERVED): "Welcome Back!" bold geometric sans, ~20 px at this scale (≈34 px real), tight letter-spacing, black `#1c1d21`. Centred.
3. **Subtitle** (OBSERVED): "Enter Your Details Below" in Title Case, ~8 px (≈13 px real), mid grey (`#a0a0a0`-ish), regular weight. Centred.
4. **Email field** (OBSERVED): **underline-only input** (no box, no background, no radius). Small grey label above the value (label ~7 px, `#9a9a9a`), value in black ~9 px, 1 px light-grey rule below spanning the full 196 px column. Label and value are left-aligned to the column edge. No placeholder visible (field is filled). No required asterisk, no helper text, no icon.
5. **Password field** (OBSERVED): same underline pattern. Value `41|` rendered in clear text (not dots), with a thin-stroke **eye icon** (~11 px, grey) flush right at x≈640. **INFERRED**: a show/hide password toggle; the open eye + visible characters suggests it is in the "shown" state, or the mock simply typed into a text input.
6. **Remember me** (OBSERVED): small square checkbox (~9 px, 1 px dark border, radius ~2 px) with a black check mark, label "Remember me" ~8 px, dark grey. Left-aligned. Checkbox is **checked** (black tick, white fill; not a filled black box).
7. **Forgot password?** (OBSERVED): right-aligned on the same line, ~7 px, very light grey (`#c8c8c8`-ish), no underline. Lowest-emphasis text on the page; arguably below accessible contrast.
8. **Primary button** (OBSERVED): full column width (x 450–645 = **196 px**), **32 px** tall, **fully rounded pill** (radius ≥ 16 px), solid near-black `#1c1d21`, white label "Log in" ~8 px medium weight, centred. No icon, no shadow, no border.
9. **Secondary button** (OBSERVED): same width, ~30 px tall, pill, light-grey fill `#f3f3f3`, no border, black label "Log in with Google" ~8 px medium weight with the multicolour Google "G" (~9 px) to its left; icon + label group is centred as a unit.
10. **Footer line** (OBSERVED): centred, "Don't have an account?" in light grey ~7 px followed by "Sign Up" in bold black ~7 px (a link). ~45 px below the Google button and ~41 px above the card bottom.

Hierarchy (OBSERVED, strongest to weakest): headline → primary button → email/password values → Google button → brand mark → subtitle / labels / remember me → Sign Up → Forgot password.

### 2.4 What is NOT present
- No site header, nav, search, breadcrumb, cart, footer, language switch.
- No registration form side-by-side (WooCommerce's two-column login/register layout is not shown; the mock pushes registration to a "Sign Up" link).
- No social buttons other than Google; no Apple/Facebook.
- No notices, validation messages, captcha, terms text, or privacy link.
- No "back to shop" / close affordance.

---

## 3. Visual language

### 3.1 Typography (OBSERVED, measured at mock scale; real-scale ≈ x1.7)
- One geometric humanist sans family throughout (rounded, wide "a", single-storey "g" in `gmail` reading as a Jost/Outfit/Plus-Jakarta-style face). **INFERRED** font family; not identifiable with certainty.
- Weights: bold (headline, "Sign Up"), medium (buttons, brand name, field values), regular (labels, subtitle, footer prompt).
- Sizes: headline ~20 px (≈34 real) → values ~9 px (≈15) → labels/subtitle ~7–8 px (≈12–13). Ratio headline : body ≈ 2.3 : 1.
- Casing: headline sentence case with exclamation; subtitle Title Case; buttons sentence case ("Log in"); labels Title Case single words.
- Numerals: proportional lining figures (`41`). No tabular numerals needed on this page.
- Letter-spacing: tight on the headline (negative tracking), normal elsewhere.
- Line-height is irrelevant (all single-line).

### 3.2 Colour palette (sampled; hex approximate)
| Role | Sample | Note |
|---|---|---|
| Canvas | `#e2e2e2` – `#e5e5e5` | flat, cool-neutral grey |
| Card surface | `#ffffff` | |
| Illustration panel bg | `#dddddb` (neutral) / `#f1e5cd` (warm reflection) | |
| Ink / primary button | `#1c1d21` | near-black with a hint of blue |
| Secondary button fill | `#f3f3f3` | |
| Field underline | `#e1e1e1` | |
| Label grey | `#9a9a9a` – `#a0a0a0` | subtitle, labels |
| Tertiary grey | `#c8c8c8` | "Forgot password?", footer prompt (very low contrast) |
| Accent (art only) | blue `#616cfc`, yellow `#cf9b14` / `#f2c330`, lilac `#8f87f3`, purple `#5a4bd1` | colour lives only in the illustration; the UI itself is monochrome |
| Google G | brand colours | third-party; do not reproduce |

Takeaway: a **monochrome UI with all colour delegated to imagery**. For نَبْضة this is the opposite of the current `retail.css` palette (`--retail-blue:#153fbb` header, `--retail-yellow:#ffca42` accents), so a decision is needed (section 5).

### 3.3 Iconography
- **OBSERVED**: thin-stroke outline eye icon (~1 px stroke at mock scale, ≈1.5 px real, ~11 px → ~18–20 px real). Checkbox tick is a simple stroke. Brand icon is filled. Google G is the full-colour vector. Icon count is minimal (three).

### 3.4 Imagery treatment
- **OBSERVED**: a single large 3D render on a neutral grey backdrop, soft studio lighting, objects bleeding past the panel edges, no overlay gradient or text. The panel's own corner radius (~20 px) clips the art.
- **INFERRED**: in the source video the objects float/rotate (ambient motion). A static image is acceptable for us.

### 3.5 Surfaces, radii, borders, shadows, dividers
- Card: radius ~40 px (mock) / 48–64 px (real), no border, soft wide shadow.
- Illustration panel: radius ~20 px (mock) / ~28–32 px (real), no border.
- Buttons: full pill.
- Inputs: **no surface at all**; only a 1 px bottom rule.
- Checkbox: ~2 px radius square.
- No divider lines anywhere else; grouping is done purely by whitespace.

### 3.6 Density
- Very low density. The form column uses only ~34% of the card width and leaves 45 px gaps around the footer line. Field pitch (label-to-label) is 50 px at mock scale (≈85 px real). The whole form (brand to footer) spans y 117–464 (347 px) inside a 445 px card.

---

## 4. Interactions

### 4.1 Visible or implied (OBSERVED / INFERRED)
- **Text caret** in the password field (OBSERVED) → focused input; no visual focus treatment on the underline (**INFERRED** that the real design would darken the rule on focus; nothing is rendered).
- **Eye toggle** (OBSERVED icon; INFERRED behaviour): show/hide password.
- **Remember me checkbox** checked (OBSERVED).
- **Forgot password?** link (OBSERVED; INFERRED navigates to a reset flow).
- **Log in with Google** (OBSERVED; INFERRED OAuth flow).
- **Sign Up** link (OBSERVED; INFERRED navigates to a registration page/variant; there may be a sibling reference image for that state).
- No hover states, no disabled state, no pressed state, no loading spinner, no validation, no error banner, no success state, no "caps lock" hint are visible.

### 4.2 Hidden states we must design (not in the reference)
| State | Needed because |
|---|---|
| Empty / placeholder | First visit: both fields empty; label-above pattern must still read clearly without a value. Decide whether the label floats or stays static (the reference's static small label above the value works for both). |
| Focus | Keyboard users: underline darkens to ink and thickens to 2 px, plus the site's existing `outline:3px solid #e79410` focus-visible rule from `retail.css` (keep for accessibility; consider restyling to a subtle ring so it does not clash). |
| Validation error | WooCommerce posts the form and returns `woocommerce-error` notices ("Error: The password you entered for the username X is incorrect." etc. in Arabic from the official translation). Design an inline notice block above the form and/or red underline on the offending field. |
| Loading / submitting | Button label swap or spinner while the POST round-trips; disable double-submit. |
| Success | WooCommerce redirects to My Account dashboard or the `redirect` param; no success screen needed, but the dashboard must visually continue the same card language. |
| Lost-password flow | `form-lost-password.php`, `form-reset-password.php`, `lost-password-confirmation.php` templates must be styled in the same card so the "Forgot password?" link does not land on an unstyled page. |
| Logged-in visit | My Account dashboard (nav + content) replaces the form in the same page; design the two-column dashboard inside the same card shell. |
| Registration | Registration is **disabled** on this site (known fact). "Sign Up" must either be hidden or explained (see section 5). |
| Password reveal state | Eye icon with a slash when the password is shown; WooCommerce's own JS injects `<span class="show-password-input">` and toggles the `display-password` class (see 5.1). |
| Checkbox unchecked | Default on first load (WooCommerce never pre-checks it). |
| Mobile | Single column, illustration above or hidden (section 5.4). |

---

## 5. Adaptation notes for نَبْضة (Arabic RTL WooCommerce electronics store)

### 5.1 What maps 1:1 to WooCommerce (OBSERVED in `wp-content/plugins/woocommerce/templates/myaccount/form-login.php`, WooCommerce 11.2.1)
| Reference element | WooCommerce reality |
|---|---|
| Email field | `input#username` (type text, label "Username or email address", `autocomplete="username"`), lines 39–40. Our theme's gettext filter (`functions.php:38`) already maps the label to `اسم المستخدم أو البريد الإلكتروني`. The reference label "Email" alone is shorter; we may shorten to `البريد الإلكتروني` via the same filter only if username login is not promoted. |
| Password field + eye | `input#password` (lines 43–44). WooCommerce's frontend JS (`assets/js/frontend/woocommerce.js`) injects `<span class="show-password-input"></span>` after password inputs, so the eye toggle exists natively; we only restyle and reposition it (it must sit at the **left** end of the field in RTL). |
| Remember me | `input#rememberme` inside `label.woocommerce-form-login__rememberme` (lines 50–52), gettext-mapped to `تذكرني`. |
| Log in button | `button.woocommerce-form-login__submit` (line 54), label mapped to `دخول` by the theme filter (`'Log in'=>'دخول'`). Consider `تسجيل الدخول` for clarity; both strings exist in the filter map. |
| Forgot password? | `p.woocommerce-LostPassword a` (line 56) → `wc_lostpassword_url()`; mapped to `نسيت كلمة المرور؟`. |
| Brand lockup | Site title/logo (`نَبْضة` with the yellow dot used in `footer.php`); replace "Kreative". |
| Card shell | The page is My Account (page ID 8, `[woocommerce_my_account]`). `retail.css` already gives `.woocommerce-account .woocommerce{background:#fff;border-radius:12px;padding:24px}`; the reference asks for a much larger radius, no visible border, and a two-column illustration + form interior. |
| Sign Up link | WooCommerce renders the register column only when `woocommerce_enable_myaccount_registration` is yes (line 72 is conditional). **Registration is disabled on this site**, so there is nothing to link to. |

### 5.2 What would be a fabricated claim if copied, and the honest equivalent
| Reference item | Problem | Honest equivalent |
|---|---|---|
| "Log in with Google" | Implies an OAuth integration that does not exist (no social-login plugin installed; adding one needs Google credentials and a privacy policy). Copying the Google logo also uses a third-party trademark. | **Omit** the secondary button entirely, or replace it with a non-claim secondary action such as `متابعة كزائر` linking to the shop, or a demo-only note `هذا متجر تجريبي — لا يوجد تسجيل دخول عبر الشبكات الاجتماعية`. Do not ship a disabled "Google" button. |
| "Don't have an account? Sign Up" | Registration is disabled; a Sign Up link would be dead or misleading. | Either hide the line, or show `إنشاء الحساب غير متاح في هذا العرض التجريبي` in the tertiary grey style, or (if the owner wants the flow) enable registration and log it in `PROGRESS.md` as a data change. |
| Pre-filled `hello.alex@gmail.com` / `41` | Demo personal data; never pre-fill real-looking credentials. | Empty fields with Arabic labels; if the owner wants a one-click demo login, add a clearly labelled demo-credentials hint block (`بيانات تجريبية`) outside the form and never auto-fill passwords. |
| "Welcome Back!" | Not a claim, but assumes a returning user. | `أهلاً بعودتك!` is fine; subtitle `أدخل بياناتك للمتابعة`. |
| 3D character art | Brand-specific illustration (and the Kreative face icon). | Replace with store-owned imagery: the theme already ships `headphones.png`, `laptop.png`, `phone.png`, `accessory.png`, `promo-demo.webp` in `wp-content/themes/nabta-demo/`; compose a flat product collage on a neutral grey panel, or a simple abstract shape composition in the store palette. No stock 3D render with unclear licence. |
| Designer chip / mute icon | Presentation artefacts. | Ignore. |
| No notices area | Real logins fail; WooCommerce prints `.woocommerce-error` / `.woocommerce-message` above the form. | Reserve space and style the notice as a soft rounded block inside the form column. |

No prices, stock, variations, shipping, coupons or order data appear on this page, so none of the catalogue-mapping questions from the cart/checkout maps apply here.

### 5.3 RTL mirroring implications
- **Column order**: mirror the card so the illustration panel sits on the **right** and the form on the **left** (true RTL mirror), OR keep illustration left / form right because in RTL the eye enters from the right and would hit the form first. **Recommendation**: true mirror (illustration right, form left) for consistency with how the cart/checkout references were mirrored (summary column flipped) and because `direction:rtl` + CSS grid will do this for free; the form column then starts at the card's inline-start.
- **Field internals**: labels and values align to the right edge of the column; the eye toggle moves to the **left** end (`inset-inline-start`); the caret and typed email remain LTR inside the input (`input[type=text][name=username]{direction:ltr;text-align:start}` is safer for emails, or let Unicode bidi handle it with `unicode-bidi:plaintext`).
- **Remember me / Forgot password row**: checkbox + `تذكرني` at the right, `نسيت كلمة المرور؟` at the left (use `justify-content:space-between` so no manual flipping).
- **Headline punctuation**: `أهلاً بعودتك!` keeps the exclamation; Arabic question mark `؟` for the forgot link.
- **Typography**: the reference's geometric Latin sans has no Arabic glyphs. The theme already bundles **Tajawal** (Regular/Bold) and Noto Naskh Arabic UI, and `upgrade.css` defines `--store-font:Tajawal,Tahoma,Arial,sans-serif`. Tajawal Bold at ~34 px for the headline is the closest match to the reference's geometric bold. Latin email text inside the input will fall back to Tahoma/Arial unless a Latin companion is added; acceptable.
- **Numerals**: Western digits in the email/password inputs; no Arabic-Indic numerals needed here.
- **Google G / icons**: the eye icon is symmetric; the checkbox tick is fine unmirrored.

### 5.4 Mobile adaptation (reference shows desktop only)
- Below ~768 px: single column; card radius reduced to ~24 px; card margins 16 px; illustration panel either hidden or reduced to a short banner (~140 px tall) above the form, cropped with `object-fit:cover`.
- Form column takes 100% minus 24 px padding; buttons remain full-width pills, height ≥ 44 px (reference's 32 px mock height scales to ~54 px real, which is fine).
- Underline-only inputs need ≥ 44 px tap height; add vertical padding so the underline pattern still gives a 44 px hit area.
- The "Forgot password?" tertiary grey must be raised to at least `#767676` on white (WCAG AA 4.5:1) on all breakpoints; the reference's `#c8c8c8` fails.

### 5.5 Palette conflict to resolve
The reference is monochrome black/white/grey with a soft grey canvas. The current storefront (`retail.css`) is a blue header (`#153fbb`), yellow accent (`#ffca42`), light blue page bg (`#f4f6fa`), and 7–12 px radii. Options: (a) keep the store palette and borrow only the layout/radii/underline-input idiom (primary button `--retail-blue` instead of near-black); (b) adopt the monochrome idiom site-wide, which the cart/checkout references (also black/white) would support. This is an **owner decision**; the layout work is identical either way.

---

## 6. Acceptance checklist (measurable; real-scale numbers assume a 1140 px card at ≥1024 px viewport, i.e. mock x1.7)

Layout
- [ ] Page body for `is_account_page() && !is_user_logged_in()` renders a single centred card with no store header/nav/footer, or with a minimal header (owner decision; the reference has none). Canvas background flat neutral (`#e2e2e2`–`#e5e5e5` or the store's `--retail-bg`).
- [ ] Card max-width 1100–1200 px, aspect ≈ 1.5:1 on desktop, white, radius ≥ 32 px, no border, one soft shadow (blur ≥ 40 px, alpha ≤ 0.08), vertically and horizontally centred in the viewport.
- [ ] Two-column interior at ≥1024 px: illustration panel **~51% / form area ~49%** of card width; form content column ≈ 34% of card width (330–360 px), centred within its half with ≥ 80 px side gutters.
- [ ] Illustration panel inset from the card edge by ~40 px (sides) / ~60 px (top) / ~32 px (bottom), radius ~28–32 px, image bleeds to the panel edges, no text overlay.
- [ ] RTL: illustration on the right, form on the left (or documented exception), achieved with logical properties, no manual `float`/`left` values.
- [ ] Single column below 768 px; illustration hidden or ≤ 140 px banner; card radius ~24 px; 16 px page gutters; no horizontal scroll.

Form column (top to bottom)
- [ ] Order: brand lockup → headline → subtitle → username/email field → password field → remember-me + forgot-password row → primary button → (optional secondary action) → (optional footer line). All centred except field internals.
- [ ] Headline Tajawal Bold ≈ 34 px (`أهلاً بعودتك!`), subtitle ≈ 13 px grey ≥ 4.5:1 contrast.
- [ ] Inputs are underline-only: no box border, no fill, 1 px rule `#e1e1e1`, label ≈ 12–13 px grey above the value, value ≈ 15–16 px ink; on focus the rule becomes 2 px ink (plus visible focus ring for keyboard).
- [ ] Field pitch (label to next label) ≈ 80–90 px; label-to-underline ≈ 40 px.
- [ ] Password field shows WooCommerce's native `.show-password-input` eye toggle, restyled as a ~20 px thin-stroke icon at the **inline-start (left in RTL)** end of the field; toggles to a slashed eye when revealed.
- [ ] Remember-me row: checkbox ≈ 16 px, 2 px radius, ink tick when checked; `تذكرني` at inline-start; `نسيت كلمة المرور؟` at inline-end; both ≥ 4.5:1 contrast (not the reference's `#c8c8c8`).
- [ ] Primary button: full column width, pill (radius ≥ 999 px), height 50–56 px, solid ink (`#1c1d21`) or `--retail-blue` per palette decision, label `دخول`/`تسجيل الدخول` ≈ 15 px medium; hover darkens/raises ≤ 2 px; disabled/loading state defined.
- [ ] No "Log in with Google" button and no Google logo. If a secondary pill exists it is a real action (e.g. `متابعة كزائر` to the shop) with light-grey `#f3f3f3` fill, no border, same size as primary.
- [ ] No "Sign Up" link while registration is disabled; if a footer line is shown it states the demo limitation in Arabic in tertiary grey.
- [ ] No pre-filled credentials; `autocomplete` attributes preserved from the WooCommerce template; nonce and `redirect` hidden fields intact (template not overridden unless necessary; CSS-only preferred).
- [ ] WooCommerce notices (`.woocommerce-error`, `.woocommerce-message`, `.woocommerce-info`) render inside the form column above the first field as rounded blocks matching the card language, and a failed login still displays the Arabic error from the official translation.
- [ ] Lost-password, reset-password and confirmation templates render inside the same card shell with the same typography (no unstyled fallback).
- [ ] Logged-in My Account dashboard reuses the card shell (navigation + content), so the visual system does not break after a successful login.
- [ ] Iconography count stays minimal (eye, tick); stroke ≈ 1.5 px; no emoji.
- [ ] Rendered page passes a screenshot comparison in the local harness (`node shot.mjs http://store-demo.local/my-account/ <out.png>` and `--mobile`) against these metrics; no `mcp__claude-in-chrome__*` usage.
