# WOOCHAT-INTEGRATION — requirements matrix, implementation record and test plan

Status: **M6 implemented on the copy (2026-11-03, evening); round-1 defects of the WooChat lane fixed (2026-11-03, night — M3, M4, M10, m1, m4, m12, m14, m15, m17, m19, m20; see §0.5)**. The read-only source stays at `F:\Dev\projects\WooCHAT-plugin\woochat\` (HEAD `b735778` + uncommitted Phase 5, snapshot in `backups/2026-11-03-woochat-source/`). All work happened on `D:\local-sites\store-demo-1\app\public\wp-content\plugins\woochat\` (abbreviated `copy/`). Verification so far is **REST/CLI/curl only** (BUILD-CONTRACT §0.1: page builders never drive the browser); §9 lists what the browser verifier must still run. Status legend for rows: **FIXED** (defect repaired on the copy, REST-verified) · **IMPL** (worked already, kept) · **IMPL (theme)** (done in the theme bridge) · **DEFERRED** (documented, code kept but disabled) · **OPEN** (needs the browser round or a decision).

Detail of the original findings lives in the inspection reports; references are kept as **B§n** (`inspection/woochat-backend.md`), **W§n** (`woochat-widget.md`), **I§n** (`woochat-inbox.md`), **G§n** (`woochat-gaps.md`).

---

## 0. Implementation record (what changed on the copy)

### 0.1 Copy and activation
- `robocopy F:\Dev\projects\WooCHAT-plugin\woochat → wp-content/plugins/woochat` excluding `tests/` and every `.gitkeep` (56 files). `README.md` and the dead `public/assets/js/woochat-public.js` are still present (not enqueued; harmless).
- `wpx plugin activate woochat` → five tables exist (`wp_chat_sessions`, `wp_chat_messages`, `wp_chat_agents`, `wp_chat_quick_replies`, `wp_chat_push_subscriptions`), `woochat_db_version=1.0.0`, `woochat_settings` created.
- Before the fix, 7 `curl` page views inserted 7 orphan `chat_sessions` rows (14 → 21), reproducing B§3.1. After the fix: 20 cookie-less views of `/shop/` → 0 rows.

### 0.2 Files changed / added in the copy (all `php -l` and `node --check` clean)

| File | Change |
|---|---|
| `woochat.php` | `Requires Plugins: woocommerce`, `WC requires at least/tested up to`, HPOS compatibility declaration. `readme.txt` stable tag 1.0.1, tested up to 7.1. |
| `includes/class-woochat-helpers.php` | `woochat_is_rtl()` honours `widget.force_rtl` (auto/rtl/ltr) and is filterable (`woochat_is_rtl`); `woochat_agent_capability()` (+ filter); UTC helpers `woochat_now()` / `woochat_to_iso()`; CSPRNG token (`random_bytes`); cookie helpers (httpOnly, `SameSite=Lax`, secure on SSL, 30 days filterable, 64-hex validation); `woochat_client_key()`; `woochat_format_message()` (raw sanitised text, decoded `metadata`, ISO-8601 dates). |
| `includes/class-woochat-presence.php` (new) | Single "is support online" source: tri-state `availability.manual_status` (`online` / `offline` / `schedule`, legacy 1/0 mapped), business hours evaluated in the site timezone from a `DateTimeImmutable` (`within_business_hours( ?DateTimeInterface $at )`: the weekday key comes from `format('l')`, never from the localised `wp_date('l')` — round-1 M3; overnight ranges supported; a moment can be injected for tests), agent heartbeat presence compared in UTC (60 s TTL), filter `woochat_team_status`; greeting/offline text accessors. Used by `/agents/status`, `GET /sessions`, `GET /sessions/{id}/status`, the public bootstrap and the e-mail alert. |
| `includes/class-woochat-notifications.php` (new, loaded) | `woochat_after_message_save` handler: when a customer writes while the team is offline, one `wp_mail` per session per `availability.unanswered_alert_delay` minutes to `availability.alert_email_recipients` (fallback admin e-mail). Verified in Mailpit. |
| `includes/class-woochat-session.php` | Login merge skips agents, clears the guest cookie after merging; `create_user_session()`, `get_active_session_for_user()`; `hash_equals` token compare. |
| `includes/class-woochat-status.php` | `pending_close → closed` becomes `agent_or_confirm`: the customer may confirm only when the last transition was an agent-initiated close request (checked via `WooCHAT_DB::get_last_transition`); new system message for that case; `woochat_status_changed` action; returns the system message id. |
| `includes/class-woochat-message.php` | Message type whitelist per sender (`customer → text/file/image`, `agent → + internal_note/order_card`, `system → system_event`; filter `woochat_allowed_message_types`); the server decides `image`/`file` from the upload MIME; uploads stored with random 28-char names under `uploads/woochat/YYYY/MM`, `index.php` only (legacy `.htaccess Deny` removed because it 403s the plugin's own links on Apache); size/extension/`wp_check_filetype_and_ext` checks; `metadata` parameter with a customer whitelist (`page_url`, `page_title`, `product_id`, `product_name`). |
| `includes/class-woochat-rate-limiter.php` | Fixed window stored inside the transient (object-cache safe); string keys (per-IP session creation 10 / 10 min, per-user 10 / 10 min) in addition to the 20 msgs / 60 s per session. |
| `includes/class-woochat-db.php` | All timestamps UTC (`woochat_now()`); `get_messages_by_session( …, args )` with `since_id`, `order`, `include_notes`; `get_message_by_id`, `update_message_metadata`, `mark_messages_read( …, up_to )` (notes excluded), `get_last_read_message_id`, `set_session_rating` (once), `get_last_transition`, `update_guest_details`, `insert_quick_reply`; `update_session_user()` (login merge) now also nulls `guest_name`/`guest_email` so the account record is the only identity after a merge (round-1 m17); `order_summary()` decodes the `&nbsp;` entity out of the stripped `wc_price()` markup (round-1 m12); internal notes no longer bump `last_message_at`/`first_response_at` nor unread counts; `get_all_sessions` no longer returns `session_token`, excludes notes from previews, `UTC_TIMESTAMP()` for waiting time; stats use the site-local "today" converted to a UTC range; heartbeat toast name falls back to the user's display name; order suggestion scoped to the session's customer (`user_id` or guest e-mail = billing e-mail), Arabic/Arabic-Indic patterns (`طلب رقم 34`, `#34`, `اوردر 34`, `order 34`); `order_belongs_to_session()`, `order_summary()` (WC_Order facts only); agents listed by capability; unassign (`agent_id` NULL). |
| `api/class-woochat-rest-controller.php` | `session_token` resolution: param → `X-Woochat-Session` header → httpOnly cookie (64-hex only); `Cache-Control: no-store, private` on every `woochat/v1` response. |
| `api/class-woochat-rest-sessions.php` | Rewritten. `GET /sessions` returns `session` (+ `token` for guests, `rating`, `can_confirm_close`), `messages` (last 50, ascending, no notes), `history` (and `chat_history` alias), `unread_count`, `agent_online`, greeting strings — never creates rows. `POST /sessions` (nonce + rate limit) creates lazily: guests get the row **and** the httpOnly cookie here; logged-in users resume their active session or get one. `GET /sessions/{id}/status` adds `unread_count`, `agent_online`, `last_read_message_id`, `rating`, `can_confirm_close`. New `POST /sessions/{id}/rating` (closed sessions, once). `GET /sessions/list` without tokens, ISO dates. Order suggestion honours `features.order_confirmation_enabled`. |
| `api/class-woochat-rest-messages.php` | Rewritten. `GET` supports `since` (ascending, incremental), `order=asc`, hides notes for non-agents and excludes them from `pagination.total`, returns `session_status`, `unread_count`, `last_read_message_id`, `metadata`, raw text. `POST` persists `guest_name`/`guest_email`, accepts customer page context and agent `order_card` (server builds the card from `order_id` after an ownership check; an `order_card` may arrive with empty `content` because the caption is defaulted server-side — the "missing required field" check used to run first and returned 400, round-1 M4), auto-assigns the replying agent, returns the inserted row by id; auto-create path (`POST /sessions/messages`) fixed (owner = creator, cookie set). New `POST /sessions/{id}/order-card/{message_id}` `{confirmed}` → records the customer's answer in the card metadata and inserts a system event. |
| `api/class-woochat-rest-agents.php` | `/agents/status` via `WooCHAT_Presence`, raw strings; `read` honours `up_to_message_id`; `status` returns the stored system message; `assign` allows unassign and validates the session; capability via `woochat_agent_capability()` (also in typing/push/stats). |
| `public/class-woochat-public.php` | Rewritten. No session/cookie on page view; `?woochat_token=` removed; token never printed in HTML; config passed as typed JSON (`wp_add_inline_script`) with `title`, `avatarUrl`, `locale` (`ar-u-nu-latn` → Western digits), page/product `context`, feature flags, polling bounds (4 s / 20 s / 10 min / 15 s timeout); strings via `__()` (no `esc_html__` double escaping); `strings.unreadCount` = the six `_n( '%d unread message', '%d unread messages', n )` forms keyed by CLDR category (`zero/one/two/few/many/other`, evaluated for n = 0/1/2/3/11/100) so the launcher's unread `aria-label` is grammatical in Arabic (round-1 m15); `wp_add_inline_style` prints `--woochat-accent` from `widget.brand_color`; filters `woochat_widget_data`, `woochat_widget_css_vars`, `woochat_display_widget`; RTL stylesheet when `woochat_is_rtl()`; `is_product()` guarded; `display.exclude_page_ids` uses `get_queried_object_id()`. |
| `public/class-woochat-widget.php` | Root carries `data-position`, `dir`; guest prompt uses `hidden`, has heading + intro. |
| `public/assets/js/woochat-widget.js` | Rewritten against the fixed contract: bootstrap from `GET /sessions` (messages/history/empty), lazy `POST /sessions` on first send (guest or logged-in), token kept in memory and sent as header (cookie fallback after reload), polling bounded (4 s active with `since`, status every 8 s, 20 s unread check while closed, stop on hidden tab / after 10 min without interaction, resume on visibility or interaction, exponential backoff on errors), read receipts from `read_at`/`last_read_message_id`, customer typing (throttled), status bar (resolve / confirm agent close / reopen), rating → `POST rating`, history list + "start new conversation", order card with confirm/reject, retry for text and files, guest prompt with a real heading, focus moved into the panel and returned to the launcher, Tab trap, Escape, `dir="auto"` bubbles, Western-digit times, unread `aria-label` built by `unreadLabel()` (`Intl.PluralRules( locale ).select( count )` picks the `_n()` form, fallback one/other), `window.WooChat.{open,close,toggle,isOpen,getUnreadCount}`, events `woochat:ready/open/close/unread` (`detail.count`), listens to `nabta:chat-open`. Push code kept, inert while the flag is 0 (asks once, sends `session_id`). |
| `public/assets/css/woochat-widget.css`, `-rtl.css` | Rewritten in the `woochat` cascade layer with logical properties (thread mirrors in RTL: own messages inline-end, support inline-start, tails `border-end-*-radius`), launcher side from `data-position`, brand-filled launcher with count badge, header with avatar/title/status, no uppercase micro-labels, 44 px controls, 16 px input (no iOS zoom), full-height sheet under 480 px, reduced motion through the duration tokens; size/typography tokens added (`--woochat-font*`, `--woochat-text-*`, `--woochat-launcher-size`, `--woochat-offset-*`, `--woochat-panel-*`, `--woochat-z`, `--woochat-control`). RTL file now holds only glyph flips. |
| `admin/class-woochat-admin.php` | Hook suffixes taken from `add_menu_page()/add_submenu_page()` return values (translation-proof); heartbeat JS + admin CSS only on the plugin screens and the Dashboard (`woochat_heartbeat_screens` filter); `aiEnabled` reads `ai.ai_enabled`; ~70 localized strings (status labels, order card, suggestion sentence, time units); PHP 8.4-safe nullable signature. |
| `admin/class-woochat-settings.php` | `enum` field type with whitelists (`position`, `force_rtl`, `manual_status`, `show_on`, `auto_reply_when`); `manual_status` no longer a checkbox; `license.section_enabled` always 1 (section no longer hides itself); `int_array` branch reachable. |
| `admin/views/page-settings.php` | Manual status as a tri-state select with the timezone hint; "Text direction" select; the duplicate push checkbox in Notifications replaced by a note. Round-1 m4/m14: the "Categories" and "Exclude pages" fields are real `<select multiple>` lists built from `get_terms()` / `get_pages()` (`wp_dropdown_categories()`/`wp_dropdown_pages()` have no `multiple` option and the array `selected` produced the 6 "Array to string conversion" warnings); "Brand Color" is a `regular-text code` hex field (7 characters visible) with a native `<input type="color">` swatch kept in sync by `woochat-settings.js` (`initColorFields`); `woochat-admin.css` gained `.woochat-color-field*` and `.woochat-multiselect`. |
| `admin/views/page-conversation.php`, `partials/order-sidebar.php` | Translated status pill, customer e-mail and "started on" product/page context in the header, controls rendered for every status (`data-show-for`) incl. Reopen for waiting/pending, inputs disabled when closed, notice region; sidebar honours `features.order_history_enabled`, shows guest e-mail note, payment and shipping method, cards only when `order_confirmation_enabled` and not closed. |
| `admin/class-woochat-conversation.php`, `class-woochat-inbox.php`, `views/page-inbox.php` | Context extraction from the first customer message; wasted PHP list query dropped; ratings shown as labelled counts (no emoji); localized `%1$d min %2$d s`. |
| `admin/assets/js/woochat-admin.js` | Rewritten: live thread (`since` fetch on heartbeat `woochat:sessions-updated`/`status-changes`, visibility), mark read on load and on new customer messages, status pill/controls/inputs re-rendered from state, agent typing POST (throttled), quick replies fetched from `GET /quick-replies`, unassign, auto-assign reflected, order cards (banner + sidebar) with response state, class names `--internal-note`/`--order-card` fixed, localized everything, initials avatar instead of Gravatar requests, inline error notices instead of `alert()`. Round 1: `Utils.decodeEntities()` applied to the pre-formatted price in the suggestion banner and the card (m12); `apiFetch` keeps the server's error `message` and `sendOrderCard` shows it instead of the generic "could not be sent" (M4 diagnostics); `setCustomerTyping()` expires "Customer is typing…" after 8 s on its own (m1). |
| `admin/assets/js/woochat-heartbeat.js` | Localized toast strings, cursor advanced on every tick (no replay), `woochat:tick` / `woochat:status-changes` events, DOM-built toasts; a quiet tick (no `woochat` payload) now also dispatches `woochat:typing {isTyping:false}` for the open conversation — before, the last "typing" state stuck for ever because quiet ticks carry no `typing_sessions` (m1; the server transient already expires after 5 s). `admin/assets/css/woochat-admin.css` gained ~15 lines for the new elements. |
| `languages/woochat.pot`, `woochat-ar.po`, `woochat-ar.mo` | POT regenerated with `wpx i18n make-pot` (316 msgids); **316/316 translated** in `woochat-ar.po` (all widget strings, system messages, REST errors, admin UI and settings); real binary `.mo` (24 KB) compiled with `wpx i18n make-mo`. Runtime check: `__('Chat with support','woochat')` → `الدردشة مع الدعم`. Round 1 (m15): plural entry `%d unread message` / `%d unread messages` with all six Arabic forms (`لا رسائل غير مقروءة` / `رسالة واحدة غير مقروءة` / `رسالتان غير مقروءتان` / `%d رسائل غير مقروءة` / `%d رسالة غير مقروءة` ×2), plus `Pick a brand color` and the reworded "Exclude pages" hint; `.mo` recompiled (318 msgids). |

Theme side (owned by this lane): `wp-content/themes/nabta/assets/css/woochat.css` (`@layer pages`): maps every `--woochat-*` token to the theme tokens (fonts Alexandria/Mada, colours, radii, shadows, motion, 44 px controls), launcher bottom-inline-end 24 px on desktop (accent count badge), mobile launcher at `calc(var(--bottom-nav-h) + safe-area + 16px)`, panel as a full-height sheet under 768 px with body scroll lock, launcher hidden on checkout/cart under 768 px (the bottom-nav chat button opens the widget via `window.WooChat.open()`), `--woochat-z: 1100` (above header/bottom nav, under toasts and `<dialog>` drawers). Enqueued automatically by `inc/assets.php` when `WooCHAT` exists.

Cascade facts (round 1, m19/M10): the lead's `tokens.css` now opens with `@layer woochat, tokens, base, components, layout, pages;`, so `woochat` is the lowest layer and every theme layer wins without `!important` — **including the base reset** `button { background: none; border: 0; padding: 0 } input, button { color: inherit }`. That reset silently beat the plugin's own launcher and button rules: the online launcher rendered as a transparent disc with an ink glyph, the offline launcher (ink-2 fill from the bridge) showed an ink glyph on an ink disc, the open-state "×" was invisible on the offline disc (m19), and the guest-prompt "متابعة/تخطي", status-bar and order-card buttons rendered as bare text. The bridge therefore restates every control surface the reset strips: launcher states (closed online = `--primary` fill + `--primary-ink` glyph, closed offline = `--ink-2` fill + `--surface` glyph, open = `--surface` disc, `--ink` glyph, 1 px `--line` border, same in both presence states), `.woochat-widget__button` (+`--primary`), guest-prompt skip/continue, status action, order-card buttons, rating buttons, send/upload/header-close, "new messages" pill. Launcher position on the product page: `product.js` toggles `body.has-product-sticky`; the sticky bar measures 88 px at 390 px wide (1 px border + 8 px padding + 64 px min-height row that grows to ~72 px with the two-line name/price block + 8 px; verifier: top 516/bottom 604 of 664) on top of the 60 px bottom nav, and the earlier bridge rule raised the launcher by only 76 px (launcher bottom at 136 px, overlapping the bar's 148 px top edge). The bridge now redefines `--woochat-offset-y` on `body.has-product-sticky` (closer than `:root`, same layer, so the plugin's single `bottom: var(--woochat-offset-y)` rule keeps working) to `60 + 88 + 16 = 164 px`: the 52 px disc spans y 448–500 and clears the bar by 16 px.

Recommended hardening for the lead (optional; the bridge works without it): declare `@layer tokens, base, woochat, components, layout, pages;` **before** the plugin stylesheet prints (e.g. `wp_head` priority 1) and in `tokens.css`, so the plugin's layer sits above the base reset but below components/layout/pages; the bridge's restated rules then become redundant but harmless.

### 0.3 Settings applied (data change, via `wpx eval-file` script; idempotent; also logged for PROGRESS.md)

| Key | Value |
|---|---|
| `widget.title` | `دعم نَبْضة` |
| `widget.online_greeting` | `أهلاً بك في نَبْضة. اسألنا أي شيء وفريقنا يرد عليك هنا.` |
| `widget.offline_message` | `فريق الدعم غير متاح الآن. اترك رسالتك وسنرد عليك خلال ساعات العمل.` |
| `widget.position` | `bottom-left` (= inline-end in RTL) |
| `widget.brand_color` | `#1446a0` (read from `nabta_brand('color_primary')`) |
| `widget.force_rtl` | `auto` |
| `availability.manual_status` | `schedule`; business hours Saturday–Thursday 10:00–22:00 enabled, Friday disabled; evaluated in `Africa/Cairo` (site timezone already set) |
| `availability.alert_email_recipients` | `support@store-demo.local` (Mailpit); `unanswered_alert_delay` 15 |
| `features.*` | uploads **on**, 2 MB, `jpg,jpeg,png,gif,webp,pdf` (random file names, public URL = access control; see §4 S5); typing, read receipts, rating, quick replies, guest prompt, order history, order confirmation on; **push off** |
| `notifications` | e-mail on, heartbeat 15 s |
| `display.show_on` | `all`, no excluded pages (the theme hides the launcher on checkout/cart under 768 px instead) |
| `ai.*` | section collapsed, disabled, no key |
| `wp_chat_quick_replies` | 3 Arabic rows seeded (ترحيب / رقم الطلب / الدفع عند الاستلام) |
| Cleanup | 31 orphan `chat_sessions` rows created by the old page-view bug deleted; after the REST test suite the chat tables were truncated (quick replies kept) so the verifier starts clean |

No agent user was created (task scope): the administrator (`manage_woocommerce`) acts as agent; a `shop_manager` with an Arabic display name is listed as a needed data change in the report.

### 0.4 REST verification (internal `rest_do_request` suite, 66 checks, final run `pass=66 fail=0` on a clean DB)

All checks pass on a clean state (the only failures seen during development were test-state pollution from re-running the suite and the per-IP creation limiter kicking in after 4 runs, which is the intended behaviour). Covered: discovery; `/agents/status` schedule source with Arabic greeting, no entities; guest `GET /sessions` creates nothing; guest A lazy creation with 64-hex token and persisted name; message with page context (`evil` key dropped, `page_url` kept), raw content, ISO dates; reload via token returns session + messages; customer `internal_note`/`system_event` → 400; guest B cannot read/post/status A (403, 403, 403, 403); agent reply with display name, auto-assign, `first_response_at`; internal note hidden from the customer and excluded from `total` and unread (unread = 1); `since` returns only newer rows; agent sees the note; read receipts both ways (`last_read_message_id`); order suggestion null for an unrelated guest and for a non-owner (order #34 has `customer_id 0`, billing `demo@example.test`), Arabic-Indic digits parsed; user 2 lazy session creation and resume (201 then 200); cross-user 403s; order card for a non-owner → 400; agent `pending_close` → customer `can_confirm_close` → confirmed closed with the Arabic-translatable system message; message on closed → 400; rating once (second ignored), stats count it; customer reopen; customer cannot confirm their own close request; `sessions/list` without tokens, 401 for guests; unassign; non-agent assignment → 400; quick replies ≥ 3; typing both ways; heartbeat toasts with a 10-minute cursor and none with a "now" cursor (no timezone replay), presence stored in UTC; offline e-mail captured by Mailpit (`[نَبْضة] رسالة دردشة جديدة من زائر أثناء عدم توفر الدعم` to `support@store-demo.local`); `wp_login` merge attaches the guest session to user 3, nulls the token, clears the cookie, old token → 403, user 3 sees the session.

### 0.5 Round-1 fixes (2026-11-03, night; `php -l`/`node --check` clean; suite in the lane's scratchpad re-run: **42 checks, 0 failures**, test sessions deleted afterwards)

| Id | Fix | Verified by |
|---|---|---|
| M3 | `within_business_hours()` keys the schedule with the non-localised weekday (`DateTimeImmutable::format('l')` in `wp_timezone()`), optional `$at` for tests | `wpx eval-file`: Tue 21:40 → true, Tue 23:30 / Wed 09:59 / Thu 22:01 / Fri 12:00 → false, Sat 10:30 / Thu 22:00 → true, UTC input converted; `/agents/status` `status_source=schedule`, `business_hours_active` matches the current Cairo time |
| M4 | `POST /sessions/{id}/messages` accepts `type=order_card` with empty `content` (caption defaulted) | agent_demo card on a user-2 session with #90 → 201 with full metadata; #96 → 400 with the Arabic message; no metadata → 400; guest `order_card` → 400; customer confirm → 200 |
| M10 | bridge: `body.has-product-sticky` sets `--woochat-offset-y` = nav 60 + bar 88 + 16 px | cascade reasoning + verifier's measured rects (see "Cascade facts" above) |
| m1 | heartbeat quiet tick dispatches typing=false; 8 s client expiry; server TTL confirmed 5 s | typing POST → transient TTL 5 s, GET true, POST false clears |
| m4 | settings view: real `<select multiple>` for categories/pages | settings page rendered via `render_page()` in CLI: no new `debug.log` lines; the 6 old warnings removed from `debug.log` |
| m12 | `order_summary().total` entity-decoded; admin JS `decodeEntities` for stored cards | suggestion and card totals `374 ج.م` |
| m14 | brand colour: `regular-text code` + native swatch synced by JS | rendered markup contains `woochat-color-field__text` and `type="color"` |
| m15 | `_n( '%d unread message', '%d unread messages' )` forms passed as `strings.unreadCount`, chosen with `Intl.PluralRules` | `_n()` under `ar` returns the six Arabic forms; `woochatData.strings.unreadCount` present on `/` |
| m17 | merge nulls `guest_name`/`guest_email` | `update_session_user()` → `[3, null, null, null]` |
| m19 | bridge restates launcher background/colour per state and the plugin's buttons (theme base `button` reset outranks the plugin layer) | cascade reasoning + verifier screenshots (online open = white disc with ink ×; offline open was ink on ink) |
| m20 | §2.3 / §9.5 wording aligned with the implementation (agent Close is final; confirm step is for the customer-initiated path) | doc only |

curl: homepage 200 with `<div id="woochat-widget-root" data-initial-view="empty_input" data-position="bottom-left" dir="rtl" data-guest-prompt="true">`, typed JSON config (`"rtl":true`, `"locale":"ar-u-nu-latn"`, `"title":"دعم نَبْضة"`, `"openChat":"الدردشة مع الدعم"`, no `guestToken`), stylesheet order `woochat-widget → woochat-widget-rtl → … → nabta-tokens … → nabta-woochat`, inline `:root{--woochat-accent:#1446a0;…}`, deferred widget script; product page (`?p=15`, followed) carries `"product_id":15,"product_name":"هاتف نَبْضة One"`; checkout (followed to cart when empty) and cart render the root; **no `Set-Cookie` on page views**; `GET/POST /sessions` without nonce → 401; `Cache-Control: no-store, private` on REST. `debug.log`: zero entries referencing `plugins/woochat` (the only new lines are two warnings from the throwaway test script itself).

---

## 1. Sources recovered (unchanged from the inspection round)

The MASTER-BRIEF "recovered prior project intent" paragraph was partial; the six SpecKit specs, the design-system file, the phase plan, heartbeat notifications, lifecycle/GDPR scope, license scaffold and dashboard stats were recovered from the source and are reflected in §2. Spec 005 (dashboard) existed only as uncommitted work — now part of the copy. Spec 006 (persistence/GDPR) remains 0/46 except for the items this lane implemented (cookie policy, merge, unknown token → new guest).

---

## 2. Requirements matrix (status after M6)

### 2.1 Widget

| Capability | Status | Evidence / note |
|---|---|---|
| Launcher + assets injected, deferred | IMPL | curl: root + deferred script on home/product/cart/checkout |
| Conditional display (all / products / categories, excludes) | IMPL (+ `woochat_display_widget` filter) | categories and excluded pages are real multi-selects since round 1 (m4); no PHP warnings |
| Position setting effective | FIXED | `data-position` on root; CSS places launcher/panel by setting, independent of `dir` |
| Brand colour / title / avatar consumed | FIXED | inline `--woochat-accent`; `title` in header + dialog label; avatar image or icon |
| Responsive panel, safe areas, `dvh` | FIXED | plugin sheet ≤ 480 px; theme sheet ≤ 767 px with bottom-nav offset |
| Accessibility | FIXED (needs browser confirmation) | focus in/out, Tab trap, Escape, `aria-controls`, typing `role=status`, localized "Read", 44 px controls, `--woochat-text-400` darkened; unread `aria-label` uses `_n()` plural forms (`رسالة واحدة غير مقروءة`, `رسالتان…`, `%d رسائل…`) — round-1 m15 |
| RTL layout | FIXED | `woochat_is_rtl()` filterable + `widget.force_rtl`; logical CSS; thread mirrored (own messages inline-end) |
| Arabic strings in widget | FIXED | 318/318 msgids translated, binary `.mo`; strings passed raw (no entities) |
| Visual re-skin for نَبْضة | FIXED (theme) | `assets/css/woochat.css` token bridge; launcher states restated against the theme's base `button` reset (closed online brand fill / closed offline ink-2 / open surface disc with ink "×") — round-1 m19; plugin text buttons, guest prompt, rating and send controls restated for the same reason; product-page launcher clears the 88 px sticky bar — round-1 M10 |
| Bundle budgets | IMPL | widget JS 74.6 KB raw / 16.2 KB gz (limit 30), CSS 28.6 KB raw / 4.9 KB gz (limit 15); theme bridge 5.1 KB |

### 2.2 Messaging

| Capability | Status | Evidence / note |
|---|---|---|
| Open behaviour: active chat → history → first message | FIXED | `GET /sessions` returns `messages` (asc) + `history`; JS resolver matches |
| Polling bounded | FIXED | 4 s open (`since`), status every other tick, 20 s unread while closed, stop on hidden/10 min idle, backoff |
| Send text (optimistic, retry, lazy session) | FIXED | `ensureSession()` → `POST /sessions`; 15 s timeout; retry re-sends |
| Guest auto-create route | FIXED | owner = creator, cookie set, token returned |
| Agent send/receive live | FIXED | heartbeat-driven `since` refresh, inputs disabled when closed |
| Attachments | FIXED (model: random public names) | server-decided type, 2 MB, images+pdf, `index.php` only; admin pre-check |
| Typing both directions | FIXED | widget throttled POST (true every 3 s while typing, false 4 s after the last key); server transient TTL 5 s; admin indicator cleared on quiet heartbeat ticks and by an 8 s client-side expiry — round-1 m1 |
| Read receipts | FIXED | `read_at` + `last_read_message_id`; `up_to_message_id` honoured |
| Double escaping | FIXED | REST returns raw sanitised text; JS uses `textContent` |
| Rate limiting | FIXED | per-session 20/60 s, per-IP and per-user creation 10/10 min, cache-safe |
| Pipeline contract | IMPL (+ `metadata`) | e-mail alert attached to `woochat_after_message_save` |
| Message type whitelist per sender | FIXED | REST-verified 400s |

### 2.3 Status lifecycle

| Capability | Status | Evidence / note |
|---|---|---|
| State machine + system events | FIXED | Actual flow (round-1 m20, documented rather than changed): agent **Close** → `closed` immediately, customer sees the closed notice + rating + "إعادة فتح المحادثة"; customer **تم حل المشكلة** → `pending_close` → agent **Accept close request** → `closed`. The REST state machine also allows an agent-initiated `pending_close` that the customer confirms (`can_confirm_close`, system message), but the inbox has no "request close" button for it (DEFERRED). |
| Customer close request / reopen | IMPL | widget status bar; history reopen loads the session (POST status on reopen button) |
| Status display + input disabled | FIXED | `applyStatus()` on every session set/poll |
| Agent status controls | FIXED | Close / Waiting for customer (open), Accept close request (pending_close), Reopen (waiting/pending/closed) by `data-show-for`; pill + inputs updated |
| Chat rating | FIXED | `POST /sessions/{id}/rating`, once, stats real |

### 2.4 Identity

| Capability | Status | Evidence / note |
|---|---|---|
| Token generation | FIXED | `random_bytes(32)` |
| Cookie transport | FIXED | set only by REST on creation, httpOnly, SameSite=Lax, secure on SSL; never in HTML |
| Session created on first message, not page view | FIXED | 20 cookie-less views → 0 rows |
| localStorage fallback | DEFERRED | cookies required (documented) |
| `?woochat_token=` | FIXED (removed) | |
| Guest → user merge | FIXED | cookie cleared, agents never merged; an existing open user session coexists (history shows both) |
| Ownership validation | IMPL (+ `hash_equals`) | negative tests pass |
| Guest name/email persisted | FIXED | on `POST /sessions` and first message |
| Unknown token → new guest | IMPL | |
| Agent capability | IMPL (+ `woochat_agent_capability` filter) | agents listed by capability |

### 2.5 Agent inbox

| Capability | Status | Evidence / note |
|---|---|---|
| Menu + pages | IMPL | `error=session_not_found` still not displayed (minor) |
| Asset loading per page | FIXED | hook suffixes from registration; heartbeat on plugin screens + Dashboard only; toast CSS wherever heartbeat loads |
| Filter tabs incl. AI | FIXED key | AI tab hidden while `ai.ai_enabled=0` |
| Search / sort | IMPL | last-message-only search documented |
| Inbox rows | FIXED | initials avatar (no Gravatar request), translated status, unread count, live refresh on heartbeat, badge hidden for closed |
| Non-JS fallback | DROPPED | wasted PHP query removed |
| Conversation thread live | FIXED | `since` fetch on heartbeat/visibility |
| Internal notes | FIXED | class names, excluded from activity/first-response/unread/previews |
| Quick replies | FIXED (minimal) | seeded rows + `GET /quick-replies` fetched; no CRUD UI (DEFERRED) |
| Assignment | FIXED | unassign, auto-assign on reply, feedback notice |
| Mark read on open | FIXED | on load, on new customer messages, on visibility |
| Order history sidebar | IMPL (+ flag, guest note, payment/shipping method) | HPOS-safe `wc_get_orders` |
| Order auto-suggestion | FIXED | scoped to customer, Arabic patterns, guests only with e-mail |
| Order confirmation card flow | FIXED | server-built card from `order_id` (ownership checked), widget card with نعم هذا طلبي / ليس طلبي, system events, response recorded; round-1 M4: the empty-`content` 400 is gone (REST-verified: agent_demo card on a customer-a session with #90 → 201, caption `هل هذا هو الطلب الذي تسأل عنه؟`, total `374 ج.م`; #96 → 400 `هذا الطلب لا يخص هذا العميل.` shown in the inbox notice) |
| Dashboard stats | FIXED | UTC-safe "today", rating real, localized units |
| Admin RTL + Arabic | FIXED (strings) | admin strings translated; admin locale stays per user (D12) |

### 2.6 Settings

| Capability | Status | Evidence / note |
|---|---|---|
| Option model | IMPL | |
| Sanitising | FIXED | enum whitelists, `int_array` |
| Widget appearance | FIXED | Arabic values seeded; translatable defaults in the activator; brand colour = readable hex field + native colour swatch (round-1 m14) |
| Availability | FIXED | tri-state select, local weekday/time, one presence class; weekday key no longer localised (round-1 M3: `/agents/status` reports `business_hours_active` correctly under `WPLANG=ar`, verified for Tue 21:40 → online, Tue 23:30 / Fri → offline) |
| Feature toggles honoured | FIXED | widget hides upload/typing/read/rating per flag; admin honours order flags/quick replies/typing |
| Notifications | FIXED | duplicate push checkbox removed |
| Lifecycle/cleanup | DEFERRED | settings without consumer |
| AI settings | IMPL (disabled) | key never localized to JS |
| License | FIXED UI | section no longer hides itself; logic inert |

### 2.7 Notifications and push

| Capability | Status | Evidence / note |
|---|---|---|
| Heartbeat toasts / title / badge | FIXED | UTC-consistent cursor, localized, display name for logged-in customers |
| E-mail alert while offline | FIXED (new) | Mailpit-verified |
| Push subscription storage | IMPL (inert) | widget sends `session_id`, asks once |
| Push delivery | DEFERRED | flag 0 |
| Agent presence | IMPL | heartbeat decay 60 s, UTC |

### 2.8–2.10 Lifecycle/GDPR, AI, channels — unchanged: DEFERRED (code present, not loaded or disabled); product/page context now attached to the first message and shown in the conversation header (2.10 row FIXED).

---

## 3. Work items — all P0/P1 rows of the former §3 are done except: quick-reply CRUD UI, `error=session_not_found` notice, an inbox "request close" button for the agent-initiated confirm flow (minor, listed in §9).

---

## 4. Security and privacy checklist (status)

| # | Finding | Status |
|---|---|---|
| S1 | Session fixation via `?woochat_token=` | FIXED (removed) |
| S2 | Page-cache leak of token/nonce | FIXED for the token (never printed; cookie set by REST). The REST nonce is still printed in HTML: under a full-page cache it would expire — production note: exclude pages from caching or serve the nonce from a no-cache endpoint |
| S3 | DB write per page view | FIXED |
| S4 | Message-type spoofing | FIXED |
| S5 | Attachments | FIXED (model chosen): random 28-char names under a public URL, `index.php` prevents listing, no `.htaccess` so Apache serves the plugin's own links; 2 MB, images+pdf; per-session message limiter + per-IP creation limiter bound the disk growth. An authenticated proxy remains a possible hardening |
| S6 | Internal-note race / total | FIXED (row by id, totals exclude notes) |
| S7 | `session_token` in agent list | FIXED |
| S8 | Unscoped order suggestion | FIXED |
| S9 | AI key plaintext | unchanged (AI off, never sent to JS) |
| S10 | Rate limiter | FIXED |
| S11 | Double escaping | FIXED |
| S12 | SQL | unchanged (all prepared); `insert_message` format array still positional — `metadata` is a known key |
| S13 | Capability model | unchanged, now filterable |
| S14 | Cookie | FIXED (SameSite, set before output) |
| S15 | Privacy exporter/eraser | DEFERRED |
| S16 | Timezone | FIXED (UTC storage, ISO output, site-tz hours) |

---

## 5. Architecture summary (delta)

Bootstrap now also loads `WooCHAT_Presence` and `WooCHAT_Notifications`. REST surface: 22 routes (added `POST /sessions/{id}/rating`, `POST /sessions/{id}/order-card/{message_id}`); customer routes keep `permission_callback => __return_true` with nonce + ownership inside; `rest_pre_dispatch` resolves the token (param/header/cookie); `rest_post_dispatch` adds `no-store`. All DB datetimes are UTC; REST emits ISO-8601 with offset; business hours use `wp_date()`. Theme-independence guarantees from the inspection still hold: the theme only ships `assets/css/woochat.css` (token mapping) and reads `window.WooChat` / `woochat:unread`; the plugin exposes `woochat_widget_data`, `woochat_widget_css_vars`, `woochat_is_rtl`, `woochat_display_widget`, `woochat_team_status`, `woochat_agent_capability`, `woochat_allowed_message_types`, `woochat_alert_recipients`, `woochat_heartbeat_screens`, `woochat_cookie_expiry_days` and the four pipeline actions.

---

## 6. Deferred (unchanged list, with reasons): push delivery (no VAPID/web-push), AI layer, lifecycle cron/digest/auto-delete, privacy exporter/eraser and CSV export, WhatsApp/Telegram, localStorage token fallback, per-agent manual toggle, non-JS inbox, quick-reply CRUD UI, PHPUnit suite, production cache/Apache/object-cache hardening beyond what §4 lists.

---

## 7. Open questions — answers taken

1. Admin language: admin strings are translated; wp-admin stays `en_US` per D12 (agent can switch their profile locale to Arabic; hook names are now translation-proof).
2. Guest token under page caching: token via REST + cookie; nonce still in HTML → document cache exclusion for resale.
3. Attachments: random public names (S5).
4. RTL thread mirroring: mirrored (own messages inline-end), via logical properties.
5. Order-card flow: implemented end to end.
6. Merge policy: guest session attaches to the user; an existing open session stays; both appear in history.
7. Demo logged-in customer: `customer-a` (2) and `customer-b` (3) already exist; order #34/#35 have `customer_id 0`, so the suggestion/card flow is only demonstrable with an order placed by a logged-in test customer (verifier task) or by matching a guest's e-mail to an order's billing e-mail.
8. nabta-core overrides: filters exist; the setup CLI can reuse the settings script (snippet in the report).
9. `wpx` works from Git Bash with `source tools/wpenv.sh`.
10. Heartbeat: 15 s configured.
11. Source commit: unchanged (read-only).

---

## 8. Data changes made by this lane (for PROGRESS.md)

| Date | Change | Reason | Reversal |
|---|---|---|---|
| 2026-11-03 | Plugin `woochat` copied to `wp-content/plugins/woochat` and activated (5 `wp_chat_*` tables, options `woochat_settings`, `woochat_db_version`) | M6 | `wpx plugin deactivate woochat`; uninstall drops tables/options; delete the folder |
| 2026-11-03 | `woochat_settings` values of §0.3 | Arabic demo configuration | re-run the activator defaults or the script with other values |
| 2026-11-03 | 3 rows in `wp_chat_quick_replies` | demo canned replies | `TRUNCATE wp_chat_quick_replies` |
| 2026-11-03 | 31 orphan `wp_chat_sessions` rows deleted; chat tables truncated after the REST suite | they were created by the fixed page-view bug / by tests | none needed (no real conversations existed) |
| 2026-11-03 | Mailpit received test alert e-mails to `support@store-demo.local` | offline alert verification | none |

---

## 9. Remaining verification for the browser lane (TEST-RESULTS.md)

Use separate `--profile=` per actor; the admin acts as agent until a `shop_manager` exists.

| # | Scenario | Expected |
|---|---|---|
| 9.1 | Guest A opens the launcher on `/` (desktop 1440 and mobile 390) | brand-filled launcher bottom-left (RTL inline-end), above the bottom nav on mobile; opening focuses the panel; header shows `دعم نَبْضة`, status `متاحون الآن` while inside Sat–Thu 10:00–22:00 Cairo (else offline wording), greeting text; guest prompt heading `قبل أن نبدأ` |
| 9.2 | A sends two messages, reloads three pages | same session id (cookie `woochat_guest_token` httpOnly, SameSite=Lax), messages visible, status bar `تم حل المشكلة`, exactly one `chat_sessions` row |
| 9.3 | Guest B (second profile) | own empty session; `GET /sessions/{A}/messages` with B's cookie → 403 |
| 9.4 | Agent opens wp-admin › Live Chat | inbox row with name/preview/unread count; conversation thread shows the "started on" context; reply arrives in A's widget within ~4 s with read receipt `تمت القراءة` after A views it; agent sees `العميل يكتب…` while A types and it disappears within ~8 s after A stops (round-1 m1) |
| 9.5 | Agent presses **Close** → A's widget | status `مغلقة` immediately (no customer confirm step: the agent close is final by design), closed notice + rating thumbs + `إعادة فتح المحادثة`; rating stored (`SELECT rating`), inbox stats update. Customer-initiated path: A presses `تم حل المشكلة` → pill `بانتظار الإغلاق` → agent **Accept close request** → `مغلقة` |
| 9.6 | Offline: set `availability.manual_status=offline` (or test outside hours) | launcher dark, header offline text, message still sent, e-mail in Mailpit |
| 9.7 | Logged-in `customer-a` with no session sends first message | session created lazily; `history` list appears after closing it and starting a new one |
| 9.8 | Login as `customer-b` from a guest session | session merged (user_id set, cookie cleared), messages still visible |
| 9.9 | Order card: as `customer-a` write `طلب رقم 90` (order #90 belongs to user 2); agent sees the suggestion (`374 ج.م`, no `&nbsp;`) and presses "Send confirmation card" | 201, notice `Confirmation card sent.`; widget card with facts only, buttons نعم هذا طلبي / ليس طلبي, system event after answering |
| 9.10 | Mobile checkout | launcher hidden under 768 px on checkout/cart, bottom-nav chat button opens the full-height sheet, `تأكيد الطلب` never covered |
| 9.11 | Theme switch to Twenty Twenty-Five and back | widget renders with plugin defaults (indigo) and no fatal; RTL follows the site |
| 9.12 | Idle: leave the panel open 10 min, then interact; hide the tab | network tab shows polling stop/resume per §0.2 |
| 9.13 | Unread dot: agent replies while the panel is closed | launcher badge count within 20 s; launcher `aria-label` `الدردشة مع الدعم (رسالة واحدة غير مقروءة)` / `(رسالتان غير مقروءتان)` / `(3 رسائل غير مقروءة)`; `woochat:unread` event (theme bottom-nav dot once the lead wires it) |
| 9.14 | Screenshots per REFERENCE-MAP V12: closed, open, offline, closed-session, history, order card, 390 px sheet | 0 console errors; no overflow at 360 px; launcher: online closed = blue disc + white chat glyph, offline closed = dark disc + white glyph, open = white disc + ink "×" (both presence states); guest-prompt "متابعة" is a filled primary button, "تخطي" a bordered one |
| 9.15 | Product page at 390 px, scroll past the buy box so the sticky bar shows | launcher bottom edge ≥ 16 px above the bar (bar top ≈ 516 → launcher bottom ≈ 500 in a 664 px viewport); sticky "أضف إلى السلة" clickable |
| 9.16 | wp-admin › Live Chat › Settings | no PHP warnings in `debug.log`; Categories / Exclude pages are multi-selects; Brand Color shows the full `#1446a0` with a colour swatch |
