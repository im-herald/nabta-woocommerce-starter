# Reference map: `D:\local-sites\login-page-reference.jpg` (registration / "Join Us" page)

Inspector: design-reference mapper (subagent). Date: 2026-11-03.
Source: `D:\local-sites\login-page-reference.jpg`, 735x551 px, RGB JPEG. Opened with the Read tool, plus pixel scans and 2-5x crops (scratchpad files `left.png`, `right.png`, `form.png`, `cta.png`, `steps.png`) to measure bounds and sample colors.
Classification (owner filename rule): EXPLICIT TARGET for the login/registration page. The variant shown is the **registration ("Join Us") form**, with a "Log in" link to the sibling login variant that is not pictured.

Legend: **OBSERVED** = directly visible/measured in the image. **INFERRED** = reasonable reading that the image does not prove. All pixel numbers are image pixels (ipx) at 735 wide; the shot is a scaled-down presentation (Dribbble-style dark mat), so real UI values are roughly 2x (noted as "~2x") - that factor itself is INFERRED.

---

## 1) Identification

| Item | Finding |
|---|---|
| Page type | OBSERVED: account **registration** (sign-up) page. Title "Join Us", primary button "Continue", "Already have an account? Log in", "Sign up with Google". |
| Device / viewport | OBSERVED: desktop/laptop framing. A rounded card 638x433 ipx sits on a dark mat; card aspect ~1.47:1. INFERRED: represents a ~1280-1440 px wide viewport; the card is a centered "floating window" layout, not full-bleed. |
| UI state(s) shown | OBSERVED: step 1 of a 3-step onboarding (step card 1 active/white, 2 and 3 translucent). Form is partially filled: phone shows a country prefix with placeholder digits; Full Name shows placeholder text with a blinking caret (focused-looking) but no visible focus ring; Username is filled ("julietux") with a green check (valid state); Password is filled and masked with an eye toggle; helper text under password highlights one rule ("lowercase letters") in a darker weight than the others. |
| Mockup or real site | INFERRED: a design mockup (Dribbble/Behance shot). Evidence: dark presentation mat with large margins, a fictional brand "ninth", placeholder-like copy, no browser chrome, no cookie bar, no footer. |
| Brand shown | OBSERVED: "ninth" with a small hex-ring/cube glyph (white, top-left of blue panel). Armenian flag with +374 in phone field. Google "G" logo on the social button. We do not copy any of these: no "ninth", no Armenian default, and no Google button unless a real OAuth integration exists. |
| Language / direction | OBSERVED: English, LTR, sentence case. |

---

## 2) Section-by-section map (top to bottom, left to right)

### 2.0 Page frame
- OBSERVED: mat background `#242424`. Card from x=52 to 689, y=59 to 492 ipx (638x433). Card corner radius ~16 ipx (~32 real, INFERRED range 24-32px). Card has a ~3 ipx white rim: white starts at x=52/y=59, the blue panel starts at x=55/y=62. So the blue panel is an **inset** rounded panel inside a white card (gives the "window inside a window" look). Blue panel inner radius ~14 ipx.
- OBSERVED: no header bar, no nav, no breadcrumbs, no search, no footer. The page is a dedicated auth shell.

### 2.1 Two-column split
- OBSERVED: left blue panel x=55-418 (363 ipx), right white panel x=418-689 (271 ipx) => **57/43 split** of the card width (`363/634`). The right column's content (labels, inputs, button) is a narrower stack: x=456-651 (195 ipx), i.e. form width ~72% of the white column with ~38 ipx side padding each side (~76 real).
- OBSERVED: vertical rhythm on the right: title centered at y~108, first label y~137; form groups repeat every ~54 ipx (label -> 8 ipx gap -> 24 ipx input -> ~22 ipx gap).

### 2.2 Left panel (hero / onboarding explainer) - top to bottom
1. **Logo** (OBSERVED): glyph + wordmark "ninth" at x~82, y~95, white, ~10 ipx cap height (~20 real), left aligned with ~27 ipx inset from panel edge (~54 real). Panel padding appears to be the same on left/bottom (~27 ipx).
2. **Large empty gradient space** (OBSERVED): from y~110 to ~270. No imagery, no product shots, only the gradient glow. This is intentional breathing room; headline block is bottom-anchored.
3. **Chip / tag** (OBSERVED): "Join Us to Build" + star-eyes emoji. Pill x=82-177, y=273-293 (95x20 ipx, ~190x40 real). Fill: translucent white over blue (sampled `#6297d9`-`#7f9fe0` vs surrounding `#577bc7`), i.e. rgba(255,255,255,~0.18). Text white, ~8 ipx x-height (~14 real), fully rounded radius.
4. **Headline** (OBSERVED): "Start your Journey", white, y~318, cap height ~18 ipx (~36-40 real; INFERRED 40-44px font size), regular-to-medium weight, tight tracking, sentence case.
5. **Subtitle** (OBSERVED): "Follow these simple steps to set up your account.", white at ~80% opacity (sampled `#c9dcf7`-ish over blue), ~8 ipx x-height (~15-16 real), y~348.
6. **Step cards row** (OBSERVED): three equal cards, y=380-462 (82 ipx tall, ~164 real), each ~96 ipx wide (~192 real), gap ~9 ipx (~18 real). Row spans x=82-389 (whole content width of panel). Radius ~8 ipx (~16 real).
   - Card 1 (active): solid white `#ffffff`, number badge filled blue `#1a4ad2`-ish (sampled core `#164ad2`) with white "1", ~12 ipx circle at top-left (x~98, y~395); label "Register your account" dark `#1b1b1b`, semibold, 2 lines, bottom-left aligned.
   - Card 2 and 3 (inactive): translucent white over gradient (sampled `#8fa2e4`, `#618cd0` vs bg `#5a7bc7`-`#4e6fc0`), i.e. rgba(255,255,255,~0.25); number badge is an **outlined** circle (1 ipx white stroke, ~50% opacity) with white "2"/"3"; labels "Set up your profile information" / "Verify your identity through passport/ID", white at ~75% opacity, same bottom-left anchoring.
   - Hierarchy: number badge top-left, label bottom-left, large empty middle. Nothing else inside cards (no icons, no chevrons).

### 2.3 Right panel (form) - top to bottom
1. **Title** "Join Us" (OBSERVED): centered over the form column, y~108, ~12 ipx cap height (~24-26 real), semibold, near-black `#1a1a1a`. No subtitle under it.
2. **Phone number field** (OBSERVED): label "Phone number" (~7 ipx x-height, ~13 real, semibold, `#1a1a1a`) at y~137. Input y=148-171 (23 ipx, ~46 real), x=456-651, fill `#f8f8f8`, no visible border (hairline at most ~`#f0f0f0`), radius ~6 ipx (~12 real). Inside, left: flag (Armenia) ~9x7 ipx, then "+374" in dark text, then placeholder "0000 00 00" in light grey `#c7c7c7`. INFERRED: the flag/prefix is a country selector (no chevron visible, so it may be static).
3. **Full Name + Username** (OBSERVED): two half-width fields on one row, each ~95 ipx wide (~190 real) with ~5 ipx gap (~10-12 real). Labels at y~191; inputs y=202-226.
   - Full Name: placeholder "Juliette Karapetyan" (grey `#c7c7c7`) + a visible blue text caret => INFERRED "focused but empty" state, yet **no focus ring / border change** is drawn.
   - Username: value "julietux" (dark) + green check icon at the right inside the field (sampled `#2fb37a`-ish, stroke icon ~8 ipx). => inline async validation success state.
4. **Password** (OBSERVED): label y~245; input y=256-280; value masked as ~15 small dots (`#9a9a9a`); eye-slash toggle icon on the right, light grey stroke.
   - Helper text (OBSERVED), two lines, ~5 ipx x-height (~10-11 real), left-aligned, y~290-300: line 1 "At least 12 characters, no more than 20 characters." in mid grey; line 2 "Uppercase letters, lowercase letters, numbers, and symbols." in light grey, with "lowercase letters" in a **darker/bolder** tone. INFERRED: a live rule checklist where satisfied rules change color.
5. **Primary button** "Continue" (OBSERVED): x=457-650, y=314-344 (full form width, 30 ipx tall ~ 60 real; INFERRED 52-56px real), fill `#1a4ad2` (sampled `#164ad2`), white semibold label centered, radius ~6 ipx (~12 real). No icon.
6. **Secondary link line** (OBSERVED): "Already have an account? Log in", centered, y~353, grey `#6b6b6b` with "Log in" in blue `#2f5fd8`-ish, ~10-11 real px.
7. **Divider** (OBSERVED): "Or" centered at y~374 with faint hairlines (`#ececec`) either side.
8. **Social button** (OBSERVED): "Sign up with Google", white fill, 1 ipx border `#e5e5e5`, same width as primary, y~391-420 (29 ipx), radius ~6 ipx; multicolor "G" logo (~7 ipx) left of the label; label dark semibold, centered as a group.
9. **Legal line** (OBSERVED): y~440-450, two centered lines, ~5 ipx x-height, grey: "By signing up I confirm that I carefully have read and agree to the Ninth" + blue link "Privacy Policy and Terms of Service."
10. Nothing below (no footer, no language switch, no help link).

### 2.4 Component inventory (ordered)
Logo > chip > headline > subtitle > 3 step cards (progress) | title > text input (phone w/ prefix) > 2-up text inputs (one with success icon) > password input (with visibility toggle + helper rules) > primary button > inline link > "Or" divider > outlined social button > legal text with links.
Not present: search, nav, breadcrumbs, badges (other than step numbers), selects (except the implied country prefix), checkboxes (no explicit consent checkbox - consent is implicit text), steppers, overlays, toasts, footers.

---

## 3) Visual language

### Typography (OBSERVED unless noted)
- Single geometric grotesque sans (INFERRED: Inter / SF Pro-like; rounded "y" and "J" suggest a humanist-geometric face). Weights: headline regular/medium; section title and labels semibold (600); button labels semibold; body/helper regular (400).
- Relative scale (real px, INFERRED from ~2x): headline 40-44; form title 24-26; labels 13-14; input text 14-15; button 15-16; link line 12-13; helper/legal 10-11.
- Casing: sentence case everywhere ("Join Us" is title case, "Start your Journey" mixed). No all-caps. Numerals are proportional lining figures (step numbers, "+374", "12", "20").
- Line-height tight on headline (~1.1), relaxed on helper text (~1.5).

### Color palette (sampled, approximate hex)
| Role | Hex | Note |
|---|---|---|
| Mat / presentation background | `#242424` | not part of the UI |
| Card surface | `#ffffff` | |
| Hero gradient deep indigo (top-left) | `#3f57b7` | sampled (100,100) |
| Hero gradient mid blue (top-right) | `#4c8ae1` | sampled (300,80) |
| Hero gradient bright sky (center glow) | `#75c1fb` | sampled (200,200) |
| Hero gradient lavender-blue (bottom-right) | `#8fa2e4` | sampled (350,450) |
| Hero gradient bottom-left | `#577bc7` | |
| Primary action blue | `#1a4ad2` | button, active step badge |
| Link blue | `#2f5fd8` | "Log in", policy links |
| Text primary | `#1a1a1a` | |
| Text secondary | `#6b6b6b` | |
| Text tertiary / placeholder | `#c7c7c7` | |
| Input fill | `#f8f8f8` | borderless |
| Hairline border / divider | `#e5e5e5` - `#ececec` | social button, "Or" rule |
| Success green | `#2fb37a` | username check (approx) |
| Translucent white overlays | rgba(255,255,255,0.18-0.28) | chip, inactive step cards |
- Gradient character: INFERRED multi-stop radial/mesh: indigo at top-left, bright cyan-blue glow slightly above center, lavender-blue toward bottom-right. Looks like 2-3 overlapping radial gradients, not a linear one.

### Iconography
- OBSERVED: thin stroke icons (eye-slash, check) at ~1.5 px stroke (real), ~16-18 px size; brand glyph is a line-drawn hex ring; Google "G" is the official multicolor mark; flag is a flat rounded rectangle; one emoji in the chip. Overall: minimal, monochrome strokes, colored only for status (green check) and third-party marks.

### Imagery
- OBSERVED: none (no photos, no illustrations). The hero is purely a gradient surface. No shadows on the card beyond a subtle one implied by the dark mat (not measurable).

### Surfaces
- Radii (real, INFERRED from ~2x): outer card 24-32; inset hero panel 24-28; step cards 16; inputs/buttons 10-12; chip pill 999; number badge circle.
- Borders: inputs are borderless fills; only the social button and the "Or" rule use hairlines. No dividers between form groups.
- Shadows: none visible on inputs/buttons. Step card 1 has no visible elevation beyond being opaque white.

### Density
- OBSERVED: airy. Form uses ~22-24 ipx (~44-48 real) between groups, 8 ipx (~16) label-to-input, inputs ~46 real tall, buttons ~56-60 real. Left panel has >40% empty space above the headline block.

---

## 4) Interactions visible or implied

Visible / implied by the image (OBSERVED unless marked):
- **Progress steps**: card 1 active (opaque white, filled badge), 2-3 pending (translucent, outlined badge). INFERRED: steps are informational, not clickable; later screens flip the active card.
- **Username success**: green check inside the field => inline availability/format validation after input (INFERRED: debounce + async check).
- **Password visibility toggle**: eye-slash icon => click to reveal.
- **Password rule hints**: one rule rendered darker => INFERRED live checklist (satisfied/unsatisfied styling).
- **Focus**: caret shown in Full Name but no ring => the mockup omits the focus style; we must design one.
- **Phone prefix**: flag + code is presumably a dropdown (no chevron drawn).
- **Links**: "Log in", "Privacy Policy and Terms of Service" are plain blue text links (no underline).
- **Primary button**: single enabled state shown.

Hidden states we must design (not in the image):
- Input: default, hover, **focus ring** (2 px primary at ~40% + border), filled, error (red border + message under field), success (green icon as shown), disabled.
- Password: show/hide toggled icon; strength/rules checklist with satisfied/unsatisfied/neutral; mismatch if a confirm field is added.
- Button: hover (darken ~8%), active, **loading** (spinner + disabled, label "جارٍ الإنشاء..."), disabled while the form is invalid or submitting.
- Form-level: server error banner (WooCommerce `woocommerce-error` notices, e.g. existing email), success redirect to My Account, registration-disabled state.
- Social button: not applicable unless real OAuth exists (see section 5).
- Step cards: active / done (check instead of number) / pending.
- Empty state for the whole page when registration is disabled (currently the case on this install: registration disabled) - show login form only and a notice, never a dead "Join Us" form.
- Keyboard: tab order phone > name > username > password > continue > login link > google > links; Enter submits.
- Responsive collapse (section 5).

---

## 5) Adaptation notes for نَبْضة (Arabic RTL WooCommerce electronics store)

### What maps 1:1 to WooCommerce
- The right-hand form maps to WooCommerce My Account **register form** (`woocommerce/templates/myaccount/form-login.php`, register block) and **login form** (same template). Real fields WooCommerce supports natively: email (required), password (unless "generate password" option), and, via the standard `woocommerce_register_form` hook, extra fields (first/last name, phone) saved as `billing_phone` / `first_name` user meta.
- "Continue" => `woocommerce-form-register__submit` (register) / `woocommerce-form-login__submit` (login). "Already have an account? Log in" => tab or link switching between the two forms on the same page (page ID 8, `[woocommerce_my_account]`, which renders both forms side by side when logged out and registration is enabled).
- Password rules helper => WooCommerce already ships a password strength meter (`wc-password-strength-meter` script) - reuse it instead of inventing a rules checklist, or style its output as the reference's two-line hint.
- Error/success notices => `woocommerce_output_all_notices()` (`woocommerce-error`, `woocommerce-message`); the official Arabic translation provides the strings.
- "Lost password" link (not in the reference, but standard in WC login form) must stay.
- Privacy/terms line => WooCommerce "Registration privacy policy" text (`woocommerce_registration_privacy_policy_text`, Settings > Accounts & Privacy) rendered as `woocommerce-privacy-policy-text`. Use that, pointing at the demo's real privacy page, not a fabricated "Terms of Service" page unless one is created.

### What would be a fabricated claim if copied verbatim (and the honest equivalent)
- **Username field + green availability check**: WooCommerce by default generates usernames from email (`woocommerce_registration_generate_username`). Showing a username field with "available" checks implies an async API that does not exist here. Honest: email as the identity field (WC requires it); optional display name; no fake live checkmark unless implemented via the WC AJAX/REST check (not present).
- **Phone number with Armenian flag/+374 as the first field**: our store has no phone-first login. Honest: email first (required by WC), phone optional, default prefix suited to the target locale, Arabic digits/Latin digits consistent with the rest of the theme.
- **"Sign up with Google"**: no social login plugin is installed. Rendering the button would be a non-functional/fake affordance. Honest: omit it and the "Or" divider entirely, or leave a documented, feature-flagged slot for a resale buyer who adds a social-login plugin.
- **3-step onboarding ("Set up your profile", "Verify identity through passport/ID")**: the store has no KYC. Honest 3-step narrative using real post-registration steps: 1) إنشاء الحساب 2) إضافة عنوان الشحن (billing/shipping address in My Account) 3) تتبع الطلبات (orders page). Only present steps that genuinely exist on My Account.
- **"Join Us to Build" chip / emoji**: copy only; replace with brand-neutral Arabic tagline (e.g. "انضم إلينا") and avoid emoji in a resale starter unless rebrandable.
- **Registration currently disabled** on this install (known fact). Shipping a "Join Us" form while `woocommerce_enable_myaccount_registration` is "no" would be a dead form. Decision needed: enable registration for the demo, or ship the login variant as primary with a register variant behind the setting.
- **Legal text naming "Ninth"**: replace with the store name via a theme option / `bloginfo('name')` so it is rebrandable.

### RTL mirroring implications
- Mirror the column order: hero (blue) panel on the **right**, form on the **left** (the "start" side in RTL is right). Logo at top-right of the hero; chip/headline/subtitle right-aligned; step cards flow right-to-left with step 1 at the right.
- Inside inputs: flag/prefix at the inline-start (right), success check and eye toggle at the inline-end (left). Use CSS logical properties (`padding-inline-start`, `inset-inline-end`) rather than left/right, consistent with the theme's layered CSS.
- Caret and placeholder alignment: `text-align: start`. Phone numbers and digits: keep LTR for the number itself (`direction: ltr; unicode-bidi: isolate` on the phone input, or `dir="ltr"` with `text-align: start`) so "+966 5x xxx xxxx" does not reorder.
- The "Or" divider is symmetric; the "G" logo would sit on the inline-start if kept.
- Gradient: mirror the glow direction horizontally so the bright area stays near the top-inner side (optional; gradients are not semantic).
- Typography: pick an Arabic face that matches the geometric grotesque feel (e.g. IBM Plex Sans Arabic, Tajawal, or the theme's existing font); headline weight medium, labels semibold; Arabic lacks casing, so hierarchy comes from size/weight only.

### Mobile adaptation
- Below ~1024px: stack. Hero panel becomes a short top band (logo + chip + headline + subtitle, step cards as a horizontal scroll or a compact 3-dot stepper), form full width with 16px gutters; or hide the hero band entirely under 640px and show only the step indicator above the form title.
- The 2-up Full Name/Username row collapses to one column under ~480px.
- Primary button stays full width, min 48px tall; keep the "Log in" switch link directly under it.
- Ensure the My Account page's dual forms (login + register) do not render side by side on phones (WooCommerce default CSS floats them 50/50 at >768px; the theme must override to one column or tabs).

---

## 6) Acceptance checklist (measurable)

Layout
- [ ] Auth page renders as a centered card on a neutral page background (not full-bleed), max-width ~1120-1280px, radius 24-32px, with the hero panel **inset** inside the white card by ~6-8px and its own radius.
- [ ] Two-column split ~57/43 (hero/form) at >=1024px; hero on the inline-start (right in RTL), form on the inline-end (left).
- [ ] Form stack width ~72% of its column (~380-420px), horizontally centered in the column.
- [ ] No site header/nav/footer chrome on the auth page (or a minimal logo-only header), no breadcrumbs.
- [ ] Below 1024px: single column, hero reduced to a top band; below 640px hero band hidden or collapsed to logo + stepper.

Hero panel
- [ ] Multi-stop blue gradient (indigo ~#3f57b7, sky ~#75c1fb, lavender ~#8fa2e4) with at least one radial glow; no stock photo.
- [ ] Logo top-inline-start, ~54px inset; headline block bottom-anchored with >=35% empty space above it on desktop.
- [ ] Chip pill with translucent white fill (rgba 255,255,255,0.18) above a ~40px headline and a 16px, 80%-opacity subtitle.
- [ ] Three equal step cards, ~160px tall, 16px radius, ~18px gap; active card opaque white with filled primary-color number badge and dark label; pending cards translucent (0.25 alpha) with outlined badges and white labels; labels bottom-anchored.
- [ ] Step copy describes real My Account steps only (account, address, orders); no KYC/passport, no "Join Us to Build".

Form
- [ ] Title centered ~24-26px semibold; labels 13-14px semibold above each input; inputs ~46-48px tall, radius 10-12px, borderless light fill (#f8f8f8), placeholder #c7c7c7.
- [ ] Group rhythm: 8px label-to-input, ~24px between groups, ~32px before the primary button.
- [ ] Two-up row (e.g. first name / last name) with ~12px gap at >=480px, stacking below.
- [ ] Email is the required identity field (WooCommerce requirement); no username availability check unless implemented; phone optional with LTR number input.
- [ ] Password field has a working show/hide toggle at the inline-end and uses WooCommerce's strength meter (or a styled two-line rule hint driven by it).
- [ ] Primary button full form width, ~52-56px tall, fill ~#1a4ad2 (or theme primary token), white semibold label, radius 10-12px; hover/active/loading/disabled states present.
- [ ] "Already have an account? / Log in" switch line centered under the button and functional (switches to the login form or links to it).
- [ ] No "Sign up with Google" and no "Or" divider unless a social-login integration is installed and working.
- [ ] Privacy text uses WooCommerce's registration privacy policy text with the store name from settings (rebrandable), linking to a real page.
- [ ] WooCommerce notices (error/success) render inside the form column above the title or above the button, styled to the card (not default WC yellow/red bars).
- [ ] Focus ring visible on every input/button (2px outline, >=3:1 contrast); tab order matches visual order in RTL.
- [ ] Registration-disabled case handled: login form only + message, no orphaned register form.

Visual language
- [ ] Single sans family (Arabic-capable), weights 400/500/600 only; sentence-case Arabic copy; proportional numerals.
- [ ] Only two accent colors (primary blue, success green) plus greys; links in link blue without underline but underlined on hover/focus.
- [ ] Stroke icons ~16-18px, 1.5px stroke; no filled icon mix.
- [ ] Contrast: label/body text >=4.5:1 on white; white-on-gradient headline >=4.5:1 at its darkest point; pending step labels >=3:1 (large text) or raise opacity.
