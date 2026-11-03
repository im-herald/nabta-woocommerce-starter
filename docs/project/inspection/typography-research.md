# Typography research: Arabic typefaces for the نَبْضة electronics store

Inspector: typography research agent. Date: 2026-11-03. Scope: evaluate Arabic web typefaces for headings, body, navigation, product names, prices with Western digits and mixed Arabic/English model names (e.g. `iPhone 15 Pro Max 256GB`), download the strongest candidates into the fonts lab, verify them, and propose 3-4 typographic systems. No screenshots were rendered (another agent does that).

Legend used throughout: **OBSERVED** = read from a file on disk or returned by a tool in this session; **INFERRED** = my interpretation of observed numbers; **KNOWLEDGE** = background knowledge not verified in this session (treat as a claim to check, not a fact).

---

## 1. Method and tooling (OBSERVED)

| Step | How | Artefacts |
|---|---|---|
| Upstream metadata + licence | `download_url()` through WP-CLI (`wpx eval-file`) against `https://github.com/google/fonts/raw/main/ofl/<family>/METADATA.pb` and `OFL.txt` for 22 families (44 files, all OK) | `D:\local-sites\store-demo-1\tools\fonts-lab\<family>\METADATA.pb`, `OFL.txt`, log `tools\fonts-lab\log-meta.jsonl` |
| Font binaries | same transport, 32 TTF files (variable TTF where the family ships one, otherwise statics), all OK | `tools\fonts-lab\<family>\*.ttf`, log `tools\fonts-lab\log-fonts.jsonl` |
| Signature + size check | PHP (`bin2hex` of first 4 bytes) and `od -A n -t x1 -N 4` in Git Bash | section 6 |
| Binary inspection | fontTools 4.68.0 + brotli 1.2.1 installed with `pip --target` into the session scratchpad (nothing installed system-wide); scripts run with `python -I` | `tools\fonts-lab\inspect-fonts.py` -> `inspect.json`, `inspect.md`; `check-arabic.py`; `woff2-sizes.py` -> `woff2-sizes.json`; `summarize.py` |
| WOFF2 | generated locally with fontTools (`font.flavor="woff2"`), written next to each TTF; per-weight sizes for variable fonts measured by instancing `wght` 400/500/700 in memory with `fontTools.varLib.instancer` (instances were **not** written to disk) | `tools\fonts-lab\<family>\*.woff2` |
| Theme state | `grep`/`sed` on `wp-content\themes\nabta-demo\*.css|*.php`; homepage HTML fetched with `wp_remote_get()` (not a browser) | section 2 |

Harness note (OBSERVED): the `wpx` function in `tools\wpenv.sh` failed in this agent's shell with `Could not open input file: /c/Users/.../wp-cli.phar` because `MSYS_NO_PATHCONV=1` (exported at the end of `wpenv.sh`) stops Git Bash from converting the POSIX-style phar path for the Windows PHP binary. A wrapper that re-defines `wpx` with Windows-style paths (`C:/Users/...`, `--path=D:/local-sites/store-demo-1/app/public`) works and is saved as `D:\local-sites\store-demo-1\tools\fonts-lab\wpx-win.sh` (source it instead of `wpenv.sh`). Downloader: `D:\local-sites\store-demo-1\tools\fonts-lab\fetch-fonts.php` (usage: `wpx eval-file <fetch-fonts.php> <manifest.json>`; manifests `manifest-meta.json`, `manifest-fonts.json`).

---

## 2. Current typography in the theme (OBSERVED unless marked)

Theme: `D:\local-sites\store-demo-1\app\public\wp-content\themes\nabta-demo\`.

- `upgrade.css:2` - `@font-face{font-family:Tajawal;src:url('fonts/Tajawal-Regular.ttf') format('truetype');font-weight:400;font-display:swap}`
- `upgrade.css:3` - `@font-face{font-family:Tajawal;src:url('fonts/Tajawal-Bold.ttf') format('truetype');font-weight:700 900;font-display:swap}` (Bold file serves 700-900; `style.css:7` sets `.logo{font-weight:900}`)
- `upgrade.css:4` - `:root{--store-font:Tajawal,Tahoma,Arial,sans-serif; ...}`
- `upgrade.css:5` - `body,...{font-family:var(--store-font);font-size:16px;line-height:1.65}` and `button,input,select,textarea{font-family:var(--store-font)}`
- `upgrade.css:11` - `.logo{font-family:var(--store-font);font-size:36px;font-weight:700;line-height:1}`
- Prices: `retail.css:4` (`.price` 17px, `font-variant-numeric:tabular-nums`), `upgrade.css:31` (`.price` 20px 700, `tabular-nums`), `product.css:25` (single product price 25px 700, `tabular-nums`).
- `retail.css:3` declares a second face `'Nabta Arabic'` (`fonts/NotoNaskhArabicUI-Regular.ttf`, Arabic-only `unicode-range`) and `retail.css:13` applies it to `body`; `upgrade.css:5` (loaded later, see `storefront.php:5`) re-sets `body` to `var(--store-font)`. INFERRED: `'Nabta Arabic'` is dead CSS on current pages (browsers only fetch an `@font-face` that is actually used), so the 146,548-byte `NotoNaskhArabicUI-Regular.ttf` is not downloaded but still ships in the theme.
- Fonts folder `themes\nabta-demo\fonts\`: `NotoNaskhArabicUI-Regular.ttf` (146,548 B), `OFL.txt` (4,557 B), `Tajawal-Regular.ttf` (60,364 B), `Tajawal-Bold.ttf` (59,988 B), `Tajawal-OFL.txt` (4,464 B). The two Tajawal TTFs are byte-identical (md5 `d11e9f30...`, `ef7c3dc2...`) to the files fetched from `google/fonts/ofl/tajawal/` today, so they are unmodified upstream OFL files.
- Font weights used across the six CSS layers: `400`, `700`, `bold`, `900` (`style.css:7`), `700 900`. No `500`/`600` anywhere. No `letter-spacing`, no `font-feature-settings`. Line-heights range `1` (`.logo`) to `1.8`.
- Stylesheet order on the homepage (from the fetched HTML, status 200, 67,162 bytes): `style.css` -> `home.css` -> `retail.css` -> `upgrade.css` -> `cards.css` (enqueued in `functions.php:9-12` and `storefront.php:5-6`). The only font-related `<link>` is TI Wishlist's icon-font preload; there are **no** `fonts.googleapis.com` / `fonts.gstatic.com` references, i.e. fonts are fully self-hosted (good for a resellable starter).

### Why Tajawal is a weak default (OBSERVED metrics, INFERRED consequences)

| Metric (Tajawal-Regular.ttf, UPM 1000) | Value | Consequence |
|---|---|---|
| Arabic block coverage U+0600-06FF | 67/256; **missing** U+06F0-06F9 (Extended Arabic-Indic digits), U+066B/066C (Arabic decimal/thousands separators), U+06D4, `چ گ ک ی` (tcheh, gaf, keheh, Farsi yeh) | Fine for Egyptian Arabic, but any Persian/Urdu loan spelling, `٫`/`٬` separators or Farsi digits fall back to Tahoma mid-word (INFERRED) |
| Latin Extended-A | 10/128 | Only basic Latin + Latin-1; fine for English model names |
| Western digit widths (Regular) | `552,375,480,496,553,515,523,423,536,523` -> proportional; no `tnum`/`lnum`/`pnum` features in GSUB/GPOS | The three `font-variant-numeric:tabular-nums` declarations have **no effect** with Tajawal; price columns will not align |
| x-height 0.454 em, cap height 0.633, beh tooth 0.428, alef 0.645 | lowest x-height of all sans candidates | At 14-16 px Tajawal looks small/light; the theme compensates with 16 px body and 1.65 leading (INFERRED) |
| hhea ascender/descender 643/-357 (= 1.00 em), `typoLineGap` 200, `USE_TYPO_METRICS` off; `usWin` 1016/375 | `أ` U+0623 yMax 800, shadda U+0651 yMax 692, `ج` yMin -375 all exceed the hhea box | In any single-line container with `line-height:1` and `overflow:hidden` (e.g. `.logo` at `upgrade.css:11` rendering `نَبْضة` with fatha/sukun) the marks can be clipped; which metrics table a browser picks differs by platform, so this is a cross-browser risk, not a certainty (INFERRED). Fix if Tajawal is kept: `ascent-override`/`descent-override` in `@font-face` or `line-height >= 1.3` on such elements |
| File size | 60 KB TTF / 21 KB WOFF2 per weight | Its genuine advantage: the smallest files of the whole set |

---

## 3. Candidate matrix

All numbers below are OBSERVED from the downloaded binaries (fontTools) or `METADATA.pb` unless marked. Licence: every family is **SIL OFL 1.1** (each `OFL.txt` begins "This Font Software is licensed under the SIL Open Font License, Version 1.1"); the canonical copy is `https://github.com/google/fonts/blob/main/ofl/<dir>/OFL.txt` (dir = the `google/fonts` path in the table). Reserved Font Names (RFN) matter only if you modify a font and redistribute it under the reserved name.

Column notes: "Arabic cov." = code points present in U+0600-06FF (max 256) / Arabic Supplement U+0750-077F (max 48); "Latin cov." = Basic Latin / Latin-1 Supplement / Latin Extended-A; "x/beh/alef" = Latin x-height, isolated beh tooth height, alef height as fraction of em (legibility proxies; beh/x shows whether Arabic reads as large as the Latin); "Digits" = Western digits tabular by default? + `tnum`/`pnum` features (scripts); "Vertical" = hhea ascender/descender as em; sizes: TTF -> WOFF2 (locally generated) and, for variable fonts, the WOFF2 of a single `wght` 400 instance.

### 3.1 Requested candidates

| Family (google/fonts dir) | Designer / foundry (METADATA.pb; name table) | Weights / axes | Arabic cov. | Latin cov. | x / beh / alef (beh/x) | Digits | Vertical | Size | Character (INFERRED/KNOWLEDGE) |
|---|---|---|---|---|---|---|---|---|---|
| **IBM Plex Sans Arabic** (`ofl/ibmplexsansarabic`) | Mike Abbink, Bold Monday, Khajag Apelian, Wael Morcos; mfr Bold Monday; (c) IBM Corp. RFN "Plex" | 7 statics 100-700 (Thin...Bold); no variable, no italic | 252/256, 48/48; all 7 loan letters; separators U+066B/066C present | 95/95, 96/96, 15/128 | 0.516 / 0.380 / 0.740 (0.74) | tabular by default (all 600); **no** `tnum`/`pnum` toggles; `zero`, `ss01-06`, `salt`, `calt` | 1.085/-0.415 (1.50 em); rare U+06B4 overshoots top by 43 units | 230-247 KB TTF -> 72-76 KB WOFF2 per weight | Humanist-grotesque; Latin and Arabic drawn as one system (same designers, same baseline logic). Neutral "tech/corporate" voice, no regional branding. Arabic reads slightly smaller than Latin (beh/x 0.74). |
| **Cairo** (`ofl/cairo`) | Mohamed Gaber (Kief Type Foundry) + Accademia di Belle Arti di Urbino (Latin derived from Titillium - KNOWLEDGE, consistent with the credit) | variable `wght` 200-1000, `slnt` -11..11; 8 named instances | 102/256, 0/48; all loan letters | 95/95, 96/96, 121/128 | 0.500 / 0.500 / 0.717 (1.00) | tabular by default (560); **no** `tnum`/`pnum`/`lnum`; `locl` arab+latn | 1.303/-0.571 (1.87 em); no overshoot | 586 KB TTF -> 177 KB WOFF2 (full VF, incl. slnt); 400 instance 49 KB | Geometric/Kufi-leaning, tall Arabic teeth (beh = x-height -> very even mixed lines). Extremely common on Egyptian/Gulf storefronts (KNOWLEDGE) - recognisable but not distinctive. Tall line box: tune line-height. |
| **Tajawal** (`ofl/tajawal`) - current | Boutros Fonts, Mourad Boutros, Soulaf Khalifeh | 7 statics 200-900; no variable | 67/256, 0/48; missing tcheh/gaf/keheh/Farsi yeh, U+06F0 digits, U+066B/066C | 95/95, 95/96, 10/128 | 0.454 / 0.428 / 0.645 (0.94) | proportional; no numeral features | 0.643/-0.357 (1.00 em) + lineGap 200; `أ` overshoots top by 157, `ج` bottom by 18 | 60 KB -> 21 KB per weight | Low-contrast geometric sans; small on the body; see section 2. |
| **Almarai** (`ofl/almarai`) | Boutros Fonts, Mourad Boutros; commissioned by Almarai (Saudi dairy brand) - name table "(c) 2019 by Almarai. All rights reserved." while `OFL.txt` states OFL 1.1 (OBSERVED discrepancy in wording, licence file governs) | 4 statics 300/400/700/800 | 104/256, 0/48; all loan letters | 95/95, 96/96, 0/128 | 0.514 / 0.460 / 0.716 (0.89) | proportional (`528,355,482,...`); no numeral features; GSUB only `ccmp fina frac init liga medi rlig ss01` | 0.905/-0.211; `أ` yMax 984 overshoots top by 79; `USE_TYPO_METRICS` is **off in Bold, on in Light/Regular/ExtraBold** (inconsistent -> possible line-height jump between weights in some engines, INFERRED) | 146-168 KB -> 48-53 KB per weight | Friendly humanist-geometric Boutros design, larger x-height than Tajawal; closest "drop-in" feel to Tajawal. No Latin Ext-A; prices stay proportional. |
| **Readex Pro** (`ofl/readexpro`) | Thomas Jockin, Nadine Chahine (Arabic), Bonnie Shaver-Troup, Santiago Orozco, Hector Gomez; RFN "RevReading Lexend" | variable `wght` 160-700, `HEXP` 0-100 (hyper-expansion) | **73/256**, 0/48; harakat present but **no** peh/tcheh/gaf/keheh/Farsi yeh (veh only), no U+06F0 digits, no U+06D4 | 95/95, 96/96, 127/128 | 0.525 / 0.438 / 0.740 (0.83) | proportional; no `tnum`; `locl` latn only | 1.000/-0.250; `ي` yMin -473 overshoots bottom by 223 | 279 KB -> 123 KB (VF); 400 instance 37 KB | Wide, airy Lexend-based Latin with a matching Arabic by Nadine Chahine. Reads well for long text, but the Arabic repertoire is the thinnest in the set and descenders exceed the hhea box. |
| **Noto Sans Arabic** (`ofl/notosansarabic`) | Google / Monotype Design Team, Nadine Chahine, Nizar Qandah, Khaled Hosny | variable `wght` 100-900, `wdth` 62.5-100 | **256/256, 48/48** | 95/95, 84/96, 97/128 (Latin is the Noto Sans fallback subset - KNOWLEDGE) | 0.536 / 0.403 / 0.714 (0.75) | tabular by default (572) **and** `tnum`/`pnum` for arab+latn; Arabic-Indic digits also tabular | 1.374/-0.738 (2.11 em, tallest) | 845 KB -> 361 KB (VF with wdth); 400 instance 66 KB | Modern naskh-flavoured sans, maximal coverage (Arabic, Persian, Urdu, Kurdish), the safest "engineering" choice. Needs the `wdth` axis dropped (instance) to be web-light; very tall line boxes. |
| **Noto Kufi Arabic** (`ofl/notokufiarabic`) | Google / Monotype Design Team, David Williams, Khaled Hosny | variable `wght` 100-900 | **256/256, 48/48** | 95/95, 84/96, 97/128 | 0.536 / 0.485 / 0.760 (0.90) | tabular by default (572) + `tnum`/`pnum` (DFLT, arab, latn, cyrl, grek) | 1.282/-0.615 (1.90 em); U+06D6 mark overshoots top by 190 (rare Quranic mark) | 434 KB -> 168 KB (VF); 400 instance 61 KB | Geometric Kufi with tall teeth and open counters: the most legible Arabic at 13-14 px in this set by the metrics. Same full repertoire as Noto Sans Arabic. Latin is serviceable, not distinctive. |
| **Rubik** (`ofl/rubik`) | Hubert and Fischer, Meir Sadan, Cyreal; Arabic by Daniel Grumer, Omaima Dajani | variable `wght` 300-900 + italic VF | 89/256, 0/48; loan letters except heh-doachashmee; no U+06D4 | 95/95, 96/96, 126/128 (+ Hebrew, Cyrillic) | 0.520 / 0.364 / 0.750 (0.70) | proportional default; `tnum`/`pnum` available (DFLT, arab, latn, hebr, cyrl) | 0.935/-0.250; `ي` final yMin -397 overshoots bottom by 147 | 360 KB -> 112 KB (VF); 400 instance 62 KB | Rounded geometric Latin (very popular UI face) with a 2021 Arabic extension. Arabic sits visibly lower than the Latin (beh/x 0.70) so mixed lines look Latin-dominant. Good for Latin-heavy spec sheets, weaker for Arabic body. |
| **Alexandria** (`ofl/alexandria`) | Mohamed Gaber (Kief Type Foundry), Julieta Ulanovsky (Latin: Montserrat lineage - KNOWLEDGE, consistent with credit) | variable `wght` 100-900, 9 instances | 101/256, 0/48; all loan letters; U+066B/066C present | 95/95, 96/96, 127/128 | 0.531 / 0.482 / 0.820 (0.91) | proportional default (`707,375,585,...`) **but** full `tnum`/`lnum`/`onum`/`pnum` (DFLT, arab, latn) + `smcp`, `c2sc`, `case`, `frac` | 0.968/-0.251 (1.22 em); `ي` final (U+FEF2) yMin -566 overshoots bottom by 315 | 332 KB -> 126 KB (VF); 400 instance 56 KB | Geometric Kufi display/UI face with a tall alef (0.82) and a Montserrat-like Latin: punchy for headlines, logos, nav and prices (`tnum` on). Deep final-yeh descender needs line-height >= 1.4 in tight boxes. |
| **Vazirmatn** (`ofl/vazirmatn`) | Saber Rastikerdar (Vazir project) | variable `wght` 100-900 (UPM 2048) | 142/256, 2/48; all loan letters | 95/95, 96/96, 128/128 | 0.528 / 0.351 / 0.672 (0.66) | tabular by default (1151/2048) + `tnum` (arab, latn), `lnum`/`onum` latin | 1.025/-0.537 (1.56 em); small bottom overshoot (29) | 241 KB -> 111 KB (VF); 400 instance 51 KB | Persian-first modern naskh sans; default letterforms lean Persian (`locl` arab present). Low beh tooth: Arabic looks small next to its Latin. Better for Iranian audiences than an Egyptian store (INFERRED). |
| **Changa** (`ofl/changa`) | Eduardo Tunni | variable `wght` 200-800 | 101/256, 0/48 | 95/95, 95/96, 126/128 | 0.500 / 0.470 / 0.630 (0.94) | proportional; no `tnum` | 1.227/-0.613 (1.84 em) | 132 KB -> 54 KB (VF); 400 instance 26 KB | Narrow Kufi-flavoured display sans, very light file. Headline-only; condensed Latin makes `256GB` look squeezed (INFERRED). |
| **El Messiri** (`ofl/elmessiri`) | Mohamed Gaber, Jovanny Lemonad (Latin/Cyrillic) | variable `wght` 400-700 | 101/256, 0/48 | 95/95, 96/96, 13/128 | 0.470 / 0.480 / 0.660 (1.02) | proportional; no numeral features; `locl` arab only | 1.019/-0.544 (1.56 em) | 139 KB -> 57 KB (VF); 400 instance 32 KB | Calligraphic-modern display with naskh terminals. Characterful for a hero line, too mannered for body/prices. |
| **Baloo Bhaijaan 2** (`ofl/baloobhaijaan2`) | Ek Type (Sanskriti Dholi, Noopur Datye) | variable `wght` 400-800 | 103/256, 0/48 | 95/95, 96/96, 127/128 | 0.469 / 0.385 / 0.672 (0.82) | proportional default; `tnum` available (DFLT, arab, latn) | 1.080/-0.632 (1.71 em); no overshoot | 286 KB -> 105 KB (VF); 400 instance 63 KB | Rounded, playful display family (kids/food voice). Wrong register for electronics (INFERRED). |
| **Markazi Text** (`ofl/markazitext`) | Borna Izadpanah (Arabic), Fiona Ross (direction), Florian Runge (Latin) | variable `wght` 400-700 (UPM 2048) | 100/256, 0/48; **missing** U+066A (Arabic percent) | 95/95, 96/96, 127/128 | **0.364 / 0.277 / 0.512** (0.76) | proportional; no `tnum`; `zero` | 0.839/-0.361 | 297 KB -> 86 KB (VF); 400 instance 51 KB | Text naskh/serif for editorial reading at 18 px+; by far the smallest x-height here, unsuitable for 14-16 px UI (INFERRED from metrics). |
| **Amiri** (`ofl/amiri`) | Khaled Hosny (Alif Type), Sebastian Kosch (Latin: Crimson lineage - KNOWLEDGE) | 4 statics: Regular, Bold, Italic, BoldItalic | **255/256, 48/48** | 95/95, 96/96, 128/128; **missing U+2122 (TM)** | 0.420 / 0.379 / 0.695 (0.90) | tabular by default (532) both scripts; `pnum` available | 1.124/-0.634 (1.76 em); Quranic marks overshoot (rare) | 431/413 KB -> 149/140 KB per weight | Classical Bulaq naskh revival, superb for long Arabic prose, wrong voice for a gadget shop; heavy. |

### 3.2 Additional candidates found clearly worth listing (not requested)

| Family (dir) | Designer / foundry | Weights / axes | Arabic cov. | Latin cov. | x / beh / alef (beh/x) | Digits | Vertical | Size | Character |
|---|---|---|---|---|---|---|---|---|---|
| **Beiruti** (`ofl/beiruti`, 2024) | Boutros Fonts: Arlette Boutros, Volker Schnebel; repo `googlefonts/beiruti` | variable `wght` 200-900 | 149/256, 0/48; all loan letters | 95/95, 95/96, 128/128 | 0.390 / 0.388 / 0.631 (0.99) | tabular by default (480) + `tnum`/`lnum`/`onum`/`pnum` (DFLT, arab, latn) | 0.900/-0.300; `ۀ` U+06D0 bottom overshoot 149 | 679 KB -> 177 KB (VF); 400 instance 60 KB | Humanist Arabic sans with a compact, low-x-height Latin: calm and neutral, but small-looking at 14 px (both scripts at ~0.39 em). |
| **Mada** (`ofl/mada`) | Khaled Hosny (Arabic), Paul D. Hunt (Latin = Source Sans; RFN "Source") | variable `wght` 200-900 | 225/256, 25/48 | 95/95, 86/96, 127/128 | 0.486 / n.a.* / 0.624 | tabular by default (497) both scripts; no `tnum` toggle; `locl` arab | 0.950/-0.350; U+06D7 mark overshoot 138 | 181 KB -> 75 KB (VF); 400 instance **34 KB** | Low-contrast geometric Arabic paired with the humanist Source Sans Latin; the lightest "serious" variable option. *Nominal glyphs are empty and shapes come from the `isol` GSUB feature (OBSERVED), so the beh proxy could not be measured; browsers (HarfBuzz) handle this correctly. |
| **Zain** (`ofl/zain`, 2024) | Boutros Fonts for Mobile Telecommunications Company (Zain); repo `googlefonts/zain` | 8 statics 200-900 incl. 2 italics (UPM 800) | 109/256, 0/48 | 95/95, 93/96, 10/128 | 0.460 / 0.448 / 0.695 (0.97) | proportional default; `tnum`/`lnum`/`pnum` (DFLT, arab, latn) | 1.086/-0.574; no overshoot | 184-190 KB -> 54 KB per weight | Telecom-brand humanist sans with a tech voice that suits electronics; the name table identifies it as the Zain corporate face, which is a branding-association risk for a resellable starter (INFERRED). |
| **Kufam** (`ofl/kufam`) | Original Type: Wael Morcos, Artur Schmal | variable `wght` 400-900 + italic VF | 207/256, 47/48 | 95/95, 96/96, 128/128 | 0.544 / 0.504 / 0.760 (0.93) | tabular by default (616) + `tnum`/`lnum`/`onum`/`pnum`, `smcp`, `case`, `zero` | 0.900/-0.400; rare glyph overshoots | 429 KB -> 135 KB (VF); 400 instance 89 KB | Contemporary Kufi with a large x-height and full OpenType kit: excellent display/UI face, heavier files. |
| **Noto Naskh Arabic** (`ofl/notonaskharabic`) | Google / Monotype, Mohamad Dakak, Nizar Qandah | variable `wght` 400-700 | 256/256, 48/48 | 95/95, 84/96, 89/128 | 0.536 / 0.408 / 0.671 | tabular + `tnum`/`pnum` | 1.069/-0.634 | 308 KB -> 124 KB (VF); 400 instance 71 KB | The non-UI sibling of the font already parked in the theme (`NotoNaskhArabicUI`); naskh text face, good for long descriptions, less so for UI. |
| Reem Kufi (`ofl/reemkufi`) | Khaled Hosny; RFN "Josefin Sans" | VF 400-700 | 118/256; missing U+066A/066B/066C | full Latin | 0.418 / 0.300 / 0.800 | proportional; `cv01-03` | 1.1/-0.4 | 127 KB -> 49 KB | Display Kufi (logo/hero only). |
| Lemonada (`ofl/lemonada`) | Mohamed Gaber, Eduardo Tunni | VF 300-700 | 101/256 | full Latin | 0.601 / 0.530 / 0.775 | proportional | 1.345/-0.653 | 189 KB -> 83 KB | Rounded display, off-register for electronics. |

### 3.3 Cross-cutting observations

- **Coverage of the test repertoire** (OBSERVED, `check-arabic.py`): every family covers the full core alphabet U+0621-063A, U+0641-064A and all harakat U+064B-0652 + U+0670. All provide Western digits U+0030-0039 and Arabic-Indic digits U+0660-0669. Only Tajawal and Readex Pro lack the Extended Arabic-Indic digits U+06F0-06F9. Arabic-letter mark U+061C is absent from all but the Noto, Amiri and Baloo files (harmless; it is an invisible control). The product-name symbols `TM (R) deg x en-dash em-dash quotes ellipsis bullet` are present everywhere except `TM` in Amiri.
- **Digits for prices** (OBSERVED): tabular lining Western digits *by default* in IBM Plex Sans Arabic, Cairo, Noto Sans/Kufi/Naskh Arabic, Vazirmatn, Beiruti, Mada, Kufam, Amiri. Proportional by default but switchable with `font-feature-settings:"tnum"` / `font-variant-numeric:tabular-nums`: Alexandria, Rubik, Zain, Baloo Bhaijaan 2. Proportional with **no** switch: Tajawal, Almarai, Readex Pro, Changa, El Messiri, Markazi Text, Lemonada, Reem Kufi. All families' digits sit at cap height (lining) by default except Reem Kufi and Amiri Bold (slightly short).
- **Arabic-Indic digits** are tabular by default only in Noto Sans/Kufi/Naskh, Mada, Amiri, Markazi, Reem Kufi. WooCommerce prints prices with Western digits, so this matters only if a reseller switches to `٠-٩`.
- **Mixed-direction fit**: the beh/x ratio shows which families keep Arabic and Latin at the same optical size. Near 1.0: Cairo (1.00), Beiruti (0.99), Zain (0.97), Tajawal (0.94), Kufam (0.93), Alexandria (0.91), Noto Kufi (0.90), Almarai (0.89). Arabic reads noticeably smaller than its Latin in Vazirmatn (0.66), Rubik (0.70), IBM Plex (0.74), Noto Sans Arabic (0.75), Markazi (0.76). INFERRED: for `سماعات Sony WH-1000XM5` style lines, the first group needs no size compensation; the second group benefits from a slightly larger Arabic size or a smaller Latin via `unicode-range` + `size-adjust`.
- **Vertical metrics**: hhea content boxes range from 1.00 em (Tajawal) to 2.11 em (Noto Sans Arabic). Tall boxes (Cairo 1.87, Noto Kufi 1.90, Noto Sans 2.11, Changa 1.84) make `line-height:normal` very loose and push buttons/inputs taller; keep the theme's explicit unit-less line-heights and expect to re-tune `.logo{line-height:1}` and the 44 px control heights after a font swap. Fonts whose common glyphs exceed the hhea box (Tajawal, Almarai, Readex Pro, Rubik, Alexandria, Beiruti) need `line-height >= 1.3-1.4` or `overflow:visible` in single-line clipped elements.
- **Variable vs static for this theme**: the CSS uses only 400/700/900. A variable font saves requests but the single file is 110-360 KB WOFF2 (and `wdth`/`slnt` axes inflate Cairo/Noto Sans), whereas two instanced static WOFF2 files are 50-75 KB each. For a starter theme, instancing 400 + 700 (and optionally 500/600 for nav/buttons) from the variable source is the lighter and simpler path; keep the variable file for designers who want intermediate weights.

---

## 4. Per-family notes (short, with the decisive facts)

1. **IBM Plex Sans Arabic** - The only family here whose Latin and Arabic were commissioned together as one brand system by the same team (Bold Monday + Morcos/Apelian), which is exactly the use case `iPhone 15 Pro Max 256GB` + `جيجابايت`. Tabular digits out of the box, complete coverage incl. Persian letters (`ڤيديو`, `جوجل`), `zero` for slashed 0 in SKUs. Drawbacks: static files only (4 files needed for 400/500/600/700 ~= 295 KB WOFF2), no italics, Arabic slightly small relative to Latin, RFN "Plex" (no issue unless modified and renamed).
2. **Cairo** - Name/heritage fits an EGP store; even Arabic-Latin size, tabular digits, widest weight range (200-1000) for display use. Costs: large VF, 1.87 em line box, Titillium-style Latin looks "sporty", and ubiquity (half of the Arabic web uses it - KNOWLEDGE) weakens differentiation of a resellable product.
3. **Tajawal** - Keep only as the "light" control; see section 2 for the five concrete deficiencies (thin coverage, proportional digits with no `tnum`, lowest x-height of the sans set, 1.00 em hhea box with overshooting glyphs, `USE_TYPO_METRICS` off while `typoLineGap` is 200 so the line box differs between metric tables).
4. **Almarai** - A drop-in step up from Tajawal if the goal is minimal change (same vendor DNA, larger x-height, 4 small statics) but it fixes neither prices (proportional, no `tnum`) nor coverage (no Latin Ext-A), and its Bold has `USE_TYPO_METRICS` off while the other weights have it on.
5. **Readex Pro** - Lovely Latin for descriptions; Arabic repertoire too thin (73 code points) and no Farsi letters, no `tnum`. Pass for an Arabic-first store.
6. **Noto Sans Arabic** - Maximum robustness; use an instanced `wght`-only build (drop `wdth`) to get 66 KB per weight. Arabic reads small vs Latin (0.75). Latin-1 incomplete (84/96) - fine for English, not for French/German accents.
7. **Noto Kufi Arabic** - Best small-size Arabic legibility by the metrics (tooth 0.485 em, open Kufi counters), full coverage, tabular + `tnum/pnum`. Line box 1.90 em and a generic Latin are the trade-offs. Strong candidate for an Arabic-first "everything" font.
8. **Rubik** - Great Latin, average Arabic fit (0.70). Suits a Latin-heavy spec table, not Arabic nav/body.
9. **Alexandria** - Best display/UI face of the set for headings, nav, badges, prices (`tnum`), logo (`نَبْضة` at 700-900 with tall alef). Not a long-text face; deep final yeh.
10. **Vazirmatn** - Persian defaults, low tooth; skip for Egypt.
11. **Changa / El Messiri / Baloo Bhaijaan 2 / Lemonada / Reem Kufi** - display-only or off-register; none should carry body text or prices.
12. **Markazi Text / Amiri / Noto Naskh Arabic** - editorial naskh text faces; usable for long product descriptions in a "premium editorial" variant, not for UI chrome.
13. **Beiruti** - neutral modern humanist with full numeral features; low x-height means 15-16 px minimum.
14. **Mada** - the lightest serious option (34 KB per weight instance), Source Sans Latin, tabular digits; its Arabic is plainer than Alexandria/Kufam, which makes it a good text partner for a display face.
15. **Zain** - technically good, telecom-brand association.
16. **Kufam** - premium display Kufi with the biggest x-height; heavy; pairs with Mada/IBM Plex for text.

---

## 5. Shortlist: four systems

Test strings for the screenshot agent (all current site content): `نَبْضة`, `إلكترونيات`, `أزرق / أسود`, `iPhone 15 Pro Max 256GB`, `سماعات Sony WH-1000XM5`, `18,999` / `19,499` in a 2-column price list (checks alignment), `شاشة 6.7 بوصة، بلوتوث 5.3`, `ڤيديو 4K` (loan letter), `٪١٥ خصم` (Arabic-Indic digits + percent), `دفع تجريبي`, plus a 14 px paragraph of the product description.

### System A - "One family": IBM Plex Sans Arabic (recommended default for the resellable starter)
- Roles: everything (logo 700, h1/h2 600-700, nav/buttons 500, body 400, prices 600 tabular).
- Why: bilingual by design, tabular lining digits without CSS switches, complete repertoire, neutral tech voice that survives rebranding, stable 1.50 em metrics.
- Cost: ~295 KB WOFF2 for 400/500/600/700 (or 145 KB for 400+700 only); Arabic 26 % optically smaller than Latin -> set body 16 px, keep `line-height:1.6`, and consider `font-size:1.05em` on Arabic-only headings.
- Licence: OFL 1.1, RFN "Plex" (`ofl/ibmplexsansarabic/OFL.txt`). Ship the OFL.txt with the fonts; never rename a modified build "Plex".

### System B - "Arabic-first variable": Noto Kufi Arabic (alt: Cairo)
- Roles: one variable file (168 KB WOFF2) or instanced 400/700 (61 KB each) for everything; Latin falls through to the font's own Latin.
- Why: the most legible Arabic at 13-14 px (tooth 0.485 em), full coverage, `tnum/pnum`, 100-900 range for bold promo headlines; contemporary marketplace look.
- Cost: 1.90 em line box (re-tune `.logo`, controls), heavier than A for a single weight, Latin is plain. Cairo variant: even Arabic/Latin fit and an Egyptian name, but a 177 KB VF (drop `slnt` by instancing to 49 KB/weight), no `tnum` switch (digits are tabular anyway), and ubiquity.
- Licence: OFL 1.1 (`ofl/notokufiarabic/OFL.txt`; `ofl/cairo/OFL.txt`). No RFN.

### System C - "Display + text pairing": Alexandria (display) + Mada (text) [or + IBM Plex Sans Arabic]
- Roles: Alexandria 700-800 for logo/h1/h2/section heads/nav/badges and prices with `font-variant-numeric:tabular-nums`; Mada 400/500 for body, forms, tables, descriptions (tabular digits by default, so cart totals align too).
- Why: Alexandria's tall alef and Montserrat-like Latin give the storefront a distinct retail-tech personality; Mada keeps text light (34 KB per weight) and calm; both are Egyptian-designed (Gaber, Hosny), which is a nice story for an Egyptian demo, and both are variable, so a reseller can tune weights.
- Cost: two families to maintain; Alexandria's final yeh descends 0.57 em (headings need `line-height >= 1.3`); Mada's Latin-1 is incomplete (86/96, fine for English).
- Licence: OFL 1.1 for both (`ofl/alexandria/OFL.txt`; `ofl/mada/OFL.txt`, RFN "Source" - irrelevant unless renamed). Substituting IBM Plex Sans Arabic for Mada gives a richer text face at +40 KB per weight.

### System D - "Minimal change": Almarai replacing Tajawal (fallback option only)
- Roles: Almarai 400/700 (+300 for captions) everywhere, same CSS structure.
- Why: smallest conceptual change, bigger x-height than Tajawal, 49-53 KB per weight.
- Cost: does not fix proportional prices (no `tnum`), no Latin Ext-A, hhea overshoot like Tajawal, mixed `USE_TYPO_METRICS` flags. Only pick if the owner insists on the Tajawal/Boutros look.
- Licence: OFL 1.1 (`ofl/almarai/OFL.txt`).

Ranking for this project (INFERRED from the evidence above): A > C > B > D. If the screenshot pass shows IBM Plex's Arabic too small at 14 px in cards, switch the recommendation to C (Alexandria + IBM Plex Sans Arabic) or B.

### Implementation notes for whoever wires it in (not done in this task)
- Serve WOFF2 first: `src:url('fonts/X.woff2') format('woff2'),url('fonts/X.ttf') format('truetype')`; keep `font-display:swap`; preload the body Regular file only. For a variable font use `font-weight:200 900` in the `@font-face` block (`upgrade.css:3` already uses a range for Tajawal Bold).
- Use `font-variant-numeric:tabular-nums` (already at `retail.css:4`, `upgrade.css:31`, `product.css:25`) - it works with A/B/C, not with Tajawal/Almarai.
- Because A and the Noto fonts have Arabic smaller than Latin, an optional `@font-face` for Latin only (`unicode-range:U+0000-00FF,U+2000-206F,U+2122`) with `size-adjust:95%` evens mixed lines; test before adopting.
- Re-check `.logo{line-height:1}` (`upgrade.css:11`) and the 44 px min-heights after the swap; add `ascent-override`/`descent-override` if a chosen font's hhea box clips.
- Include each family's `OFL.txt` under `themes/nabta-demo/fonts/` (the theme already does this for Tajawal and the Noto UI file) and remove the dead `'Nabta Arabic'` face (`retail.css:3`, `retail.css:13`) plus `NotoNaskhArabicUI-Regular.ttf` once a decision is made (deletion must be logged in `project/PROGRESS.md`).

---

## 6. Download and verification log (OBSERVED)

Destination: `D:\local-sites\store-demo-1\tools\fonts-lab\<family>\`. Source URL pattern: `https://github.com/google/fonts/raw/main/ofl/<family>/<file>`. Transport: WordPress `download_url()` (timeout 120 s) via WP-CLI. Every request returned a file; **no download failed**. Signatures: all 32 TTFs start with `00 01 00 00`; all 32 generated WOFF2 files start with `wOF2`; all 22 `OFL.txt` files start with `Copyright` (Baloo's with a UTF-8 BOM `EF BB BF` then `Copyright`); all 22 `METADATA.pb` start with `name`.

Primary set (the 8 strongest + extras + control), TTF bytes -> local WOFF2 bytes:

| Family dir | File | TTF | WOFF2 |
|---|---|---|---|
| ibmplexsansarabic | IBMPlexSansArabic-Regular.ttf | 235,924 | 71,648 |
| ibmplexsansarabic | IBMPlexSansArabic-Medium.ttf | 242,100 | 75,316 |
| ibmplexsansarabic | IBMPlexSansArabic-SemiBold.ttf | 244,616 | 75,956 |
| ibmplexsansarabic | IBMPlexSansArabic-Bold.ttf | 246,992 | 73,380 |
| cairo | Cairo[slnt,wght].ttf | 599,548 | 176,936 |
| almarai | Almarai-Light/Regular/Bold/ExtraBold.ttf | 149,480 / 152,824 / 156,672 / 168,292 | 48,124 / 49,164 / 50,556 / 52,812 |
| readexpro | ReadexPro[HEXP,wght].ttf | 278,544 | 122,772 |
| notosansarabic | NotoSansArabic[wdth,wght].ttf | 844,676 | 361,012 |
| notokufiarabic | NotoKufiArabic[wght].ttf | 434,204 | 168,136 |
| rubik | Rubik[wght].ttf | 359,804 | 112,468 |
| alexandria | Alexandria[wght].ttf | 332,488 | 126,188 |
| vazirmatn | Vazirmatn[wght].ttf | 241,328 | 111,084 |
| beiruti | Beiruti[wght].ttf | 678,740 | 176,752 |
| tajawal (control) | Tajawal-Regular/Medium/Bold.ttf | 60,364 / 62,280 / 59,988 | 20,752 / 20,764 / 20,992 |

Inspection-only set: changa (132,140), elmessiri (138,664), baloobhaijaan2 (285,508), markazitext (296,896), amiri Regular/Bold (431,116 / 413,480), mada (181,408), zain Regular/Bold (188,468 / 189,816), kufam (428,544), lemonada (189,204), reemkufi (127,152), notonaskharabic (307,592) - all `00 01 00 00`, WOFF2 generated for each.

Honesty notes: (1) I downloaded all 22 families (not only 8 + control) because inspecting the binaries was the only way to make the matrix observational; the 8 I rank strongest are IBM Plex Sans Arabic, Cairo, Noto Kufi Arabic, Noto Sans Arabic, Alexandria, Almarai, Rubik, Readex Pro, with Beiruti/Mada/Vazirmatn as extras. (2) The WOFF2 files are local fontTools conversions, not Google's served files; sizes may differ by a few percent from `fonts.gstatic.com`. (3) Instanced per-weight sizes were computed in memory and not saved. (4) Rubik's italic VF, IBM Plex Thin/ExtraLight/Light, Tajawal ExtraLight/Light/ExtraBold/Black, Almarai nothing else, Zain's other six styles, Amiri italics and Kufam-Italic were **not** downloaded. (5) Readex Pro's `HEXP` axis, Cairo's `slnt` and Noto Sans Arabic's `wdth` were left at default for all measurements.

Files written by this task (none inside the web root): `tools\fonts-lab\fetch-fonts.php`, `wpx-win.sh`, `manifest-meta.json`, `manifest-fonts.json`, `log-meta.jsonl`, `log-fonts.jsonl`, `inspect-fonts.py`, `inspect.json`, `inspect.md`, `check-arabic.py`, `woff2-sizes.py`, `woff2-sizes.json`, `summarize.py`, the 22 family folders, and this report. No WordPress option, page, product, or theme file was modified.

---

## 7. Risks and open questions

- Browser choice of vertical-metrics table (hhea vs OS/2 typo vs win) differs by OS; the overshoot figures are facts, the clipping is a per-browser risk. The screenshot agent should render `.logo` and a price row in Chrome at 100 % and 125 % zoom.
- Google Fonts periodically updates these files (versions observed: IBM Plex 1.101, Cairo 3.130, Noto Kufi 2.109, Noto Sans Arabic 2.012, Alexandria 5.100, Almarai 1.10, Tajawal 1.700, Rubik 2.300, Readex Pro 1.205, Mada 1.5, Beiruti 1.41). Pin the files you ship; do not hot-link.
- Mixed-size compensation (`size-adjust`) and `unicode-range` splitting must be visually verified; metrics alone cannot settle it.
- Almarai's and Tajawal's name tables say "All rights reserved" while their `OFL.txt` grants OFL 1.1; the licence file in `google/fonts` is the governing document for the files obtained from there, but a cautious reseller may prefer families without that wording (IBM Plex, Noto, Alexandria, Mada, Cairo).
- Zain is a telecom's corporate typeface; using it in a product that could be resold to a competing telecom is a brand-association issue, not a licence issue.
