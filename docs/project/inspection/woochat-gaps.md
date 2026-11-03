# WooChat source inspection — gaps, build state and integration needs

Inspector report for the نَبْضة takeover (milestone M6). Source inspected READ-ONLY at `F:\Dev\projects\WooCHAT-plugin` (branch `006-persistence-identity-gdpr`, HEAD `b735778` 2026-05-12 16:15 +0300, 30 commits). Demo site facts come from `wpx eval` on `D:\local-sites\store-demo-1\app\public`.

Legend: **OBSERVED** = read in a file or returned by a command (file:line cited). **INFERRED** = conclusion drawn from observed code; needs runtime verification before it is treated as fact. Nothing in this report was verified in a browser; every "Verification status" is `untested`.

---

## 0. Executive summary

1. **The plugin is a Phase 1–5 build with Phase 5 (agent dashboard/inbox) uncommitted** (+3,277 / −112 lines in 26 files, `git diff --stat`). `woochat.zip` (2026-05-12 22:51) is byte-identical to the working tree (71/71 files SAME, script in §2), so the zip IS the newest build and the working tree has no newer edits.
2. **Phase 6 (persistence/identity/GDPR) is 0/46 tasks**; its two target classes `class-woochat-lifecycle.php` and `class-woochat-notifications.php` are empty shells (18 lines each) that the bootstrap does not even `require`. Phases 7 and 8 have no specs. `ai/` holds three empty constructors. No email (`wp_mail`) is sent anywhere in the plugin.
3. **All 42 PHP files pass `php -l` (PHP 8.2.29)**; PHPCS (vendor copy, runnable with the Local PHP binary) reports 11 errors + 3 warnings in 2 files, all auto-fixable formatting.
4. **Arabic i18n is effectively absent**: POT has 24 msgids against ~240 unique source strings; `woochat-ar.mo` is 173 bytes (compiled before the .po was edited). Settings defaults (greeting, offline message, panel title) are English literals stored in the DB.
5. **Several integration-blocking defects are visible in source** (§9): guest cookie is set from `wp_enqueue_scripts` (after output has started) and a new `chat_sessions` row is inserted on every cookie-less guest page view; `is_rtl()` is `false` on the demo site so the RTL stylesheet and position flip never load; widget reads `d.history` but the API returns `chat_history`; guest name/email, chat rating and order-card metadata are never persisted; the "use business hours" state of `manual_status` is unreachable from the settings UI; brand colour / title / avatar settings are never consumed by the widget.
6. **Feasible for the demo**: launcher + panel, persistent messaging, inbox + reply, guest/logged-in identity and merge, unread/online state, authorised order context, rebranding — all exist in some form and need targeted fixes (§11). **Defer**: browser push (no sender, no VAPID generation), AI (stubs), cleanup/GDPR (unbuilt; a thin privacy exporter/eraser is a reasonable stretch goal), WhatsApp/Telegram (nothing but an enum value).

---

## 1. Planned capabilities not yet built

### 1.1 Spec 006 — Persistence, Identity & GDPR (`specs/006-persistence-identity-gdpr/`)

OBSERVED: `tasks.md` lists T001–T046, all `[ ]` (0 done). `plan.md` §"Source Code" names the files to create/extend. Cross-checked against the working tree:

| Spec item (FR) | Planned location | State in tree |
|---|---|---|
| FR-001/002 cryptographic token + `httpOnly` cookie, 30-day expiry (T007–T008) | `includes/class-woochat-session.php` | PARTIAL, but in a different place: token = `woochat_generate_token()` (`includes/class-woochat-helpers.php:76-84`, two `wp_hash()` halves = 64 hex); cookie set in `public/class-woochat-public.php:323-330` (`setcookie(... httponly=true)`, 30 days). Cookie name is `woochat_guest_token`, not the spec's `woochat_session_token`. Expiry not configurable (T016 `chat_cookie_expiry_days` absent). |
| FR-003 localStorage fallback when cookies blocked (T014) | `public/assets/js/woochat-public.js` | NOT BUILT. `woochat-public.js` is a 15-line dead scaffold (no longer enqueued; the enqueue was removed in the uncommitted diff). `localStorage` in `woochat-widget.js` is used only for unread/cross-tab state (lines 1756–1824). |
| FR-005/006 merge on `wp_login`, clear cookie (T012, T015) | session + main class | PARTIAL: `includes/class-woochat-session.php:25` hooks `wp_login`; `:34-54` merges via `WooCHAT_DB::update_session_user`. Cookie is NOT cleared after merge (T009 absent). |
| FR-013 reset `deletion_flagged_at` on new message (T004, T042) | DB + pipeline | NOT BUILT: `includes/class-woochat-db.php:352-358` updates `last_message_at` only. |
| FR-007…FR-012, FR-019, FR-021 cleanup cron, digest, auto-delete, warning, Chat Cleanup page (T017–T031) | lifecycle, notifications, `admin/class-woochat-cleanup.php`, `admin/views/page-cleanup.php` | NOT BUILT. `includes/class-woochat-lifecycle.php` and `includes/class-woochat-notifications.php` are empty classes (18 lines each) and are not required by `includes/class-woochat.php:79-103`. No `wp_schedule_event`, `cron_schedules`, `wp_mail` anywhere (grep). Columns `never_delete`, `deletion_flagged_at` exist in schema (`db.php:45-46`) but are only ever written as defaults (`db.php:186-187`). |
| FR-014/015/020 WooCommerce privacy eraser/exporter + anonymize/delete mode (T032–T039, T041) | admin/main class | NOT BUILT (no `wp_privacy_*` filters; no `gdpr_erasure_mode` setting). |
| FR-016 CSV export (T035, T040) | `admin/class-woochat-csv.php` | NOT BUILT. |
| FR-018 unknown token → treat as new guest | public | PRESENT by accident: `public/class-woochat-public.php:503-518` falls through to `empty_input`. |
| Settings keys named in tasks (`chat_cleanup_enabled`, `chat_cleanup_inactivity_days`, `chat_cleanup_auto_delete_days`, `chat_cookie_expiry_days`, `gdpr_erasure_mode`) | settings class | MISMATCH: the real settings use dot-notation groups `cleanup.auto_cleanup_enabled`, `cleanup.inactivity_threshold`, `cleanup.auto_delete_grace_days`, `cleanup.digest_day`, `cleanup.digest_time` (`includes/class-woochat-activator.php:112-119`, `admin/class-woochat-settings.php:38-43`). Spec 006 tasks were written without reading the Phase 2 key names. |
| Tests `tests/test-session-merge.php`, `test-lifecycle-cron.php`, `test-privacy-hooks.php` | tests/ | NOT BUILT; `tests/bootstrap.php` is a 15-line comment, `tests/test-pipeline.php` asserts `true` (line 26). |

### 1.2 Brief §15 Phase 7 — Polish, Customizer & Production Hardening (no spec exists)

| Deliverable | State |
|---|---|
| Widget appearance customizer (colour picker, greeting texts, position, avatar upload) | Settings fields exist (`admin/views/page-settings.php` names `widget[brand_color]`, `widget[title]`, `widget[avatar_attachment_id]`, `widget[position]`, `widget[online_greeting]`, `widget[offline_message]`) but **brand colour, title and avatar are never read outside the settings code** (grep `brand_color|widget.title|avatar_attachment_id|wp_add_inline_style` → only `class-woochat-settings.js:127,147`). Panel title is the literal `'WooChat Support'` (`public/class-woochat-public.php:197`). Position is forced to `bottom-left` whenever `is_rtl()` (`:124-126`). |
| Business hours scheduler UI | Present (`page-settings.php` `availability[business_hours][day][open/close/enabled]`). Evaluated in `api/class-woochat-rest-agents.php:131-146` only; the server-side initial state `WooCHAT_Public::get_agent_online_status()` (`public/class-woochat-public.php:337-355`) ignores business hours. See §9.7 for the `manual_status` and UTC-weekday problems. |
| Conditional display rules UI | `display.show_on` + `display[category_ids][]` have UI (`page-settings.php:569-575`); `display.exclude_page_ids` has sanitizer (`settings.php:47`) and runtime use (`public.php:230-236`) but **no form field** (no `name="display[exclude_page_ids]"` in the view). |
| Email for unanswered chats (15-min delay) | NOT BUILT. Settings `availability.unanswered_alert_delay`, `availability.alert_email_recipients`, `notifications.email_notifications_enabled` exist; no consumer (grep `wp_mail` → 0 hits). |
| Asset audit (defer, critical CSS, lazy HTML) | `defer` set (`public.php:106`). Widget JS 13.6 KB gz, widget CSS 3.6 KB gz, admin JS 7.5 KB gz, admin CSS 4.3 KB gz (gzip -c measurement) — within F-09 limits. No critical-CSS inlining or lazy HTML. |
| QA pass WP 6.4–6.7 / WC 8–9 / PHP 8.1–8.3 | Not evidenced. Plugin header `Requires at least: 6.4`, `Requires PHP: 8.1` (`woochat.php:7-8`); `readme.txt` says `Tested up to: 6.7`, `Stable tag: 1.0.0` while `WOOCHAT_VERSION` is `1.0.1` (`woochat.php:19`). Demo runs WP 7.1.4 / WC 11.2.1 — untested territory. |
| `readme.txt` / `README.md` | Placeholders from Phase 1 (`readme.txt` changelog only lists 1.0.0 "placeholder pages"; `README.md` links spec 001). |
| `.pot` + Arabic `.po/.mo` | Stale (see §7). |
| Security audit, zero PHP notices | Not evidenced; see §9 for issues found by reading. |

### 1.3 Brief §15 Phase 8 — AI Integration Layer (no spec)

OBSERVED: `ai/class-woochat-ai.php`, `ai/class-woochat-ai-client.php`, `ai/class-woochat-ai-context.php` each contain only an empty constructor with the comment "will be implemented in Phase 8". None is required by the bootstrap. Settings section `ai.*` exists (activator defaults `:126-137`, form fields `ai[...]`), the inbox has an "AI-Handled" tab gated on `ai_enabled` (`admin/class-woochat-inbox.php` → `woochat_get_setting('ai_integration.enabled')`) — **key mismatch**: the stored key is `ai.ai_enabled`, so the tab can never show (also `admin/class-woochat-admin.php:248`). Nothing else from the Phase 8 list exists (no pipeline handler, no suggested-reply panel, no "needs agent" flag beyond the `ai_handled` column).

### 1.4 Brief §16 deferred items

| Item | State |
|---|---|
| WhatsApp / Telegram | Only the `channel` enum value in schema (`db.php:41`) and an empty `integrations/` dir. |
| Live page tracking | Dropped by the brief; nothing in code (widget never sends page/product context). |
| Multisite, mobile app, video/audio, chatbot builder | Nothing. |
| Paid license gating | Scaffold only: `WOOCHAT_LICENSE_STATUS = 'free'` (`woochat.php:24`), `includes/class-woochat-license.php:24-30` always returns valid. |

### 1.5 Brief §18 open questions — still open

Agent role (custom `woochat_agent` vs `shop_manager`): code uses `manage_woocommerce` everywhere (menus `admin/class-woochat-admin.php:81-112`, REST closures, `user_can($agent_id,'manage_woocommerce')` in `api/class-woochat-rest-agents.php:419`). File storage: `uploads/woochat/YYYY/MM` with `.htaccess` `Deny from all` (`includes/class-woochat-message.php:142-172`) — see §9.12. Quick replies ownership: table has `created_by` but no CRUD. Rating visibility: client shows "thank you" (`woochat-widget.js:1302-1312`) but rating is not stored (§9.5).

---

## 2. Build state: `woochat.zip` vs working tree

Script written per task: `D:\local-sites\store-demo-1\tools\compare-woochat-zip.py` (read-only; SHA-256 per file; strips the single `woochat/` root inside the zip). Run:

```
python -I D:/local-sites/store-demo-1/tools/compare-woochat-zip.py F:/Dev/projects/WooCHAT-plugin/woochat.zip F:/Dev/projects/WooCHAT-plugin/woochat
```

OBSERVED result: zip files 71, tree files 71, **SAME 71, DIFFERENT 0, MISSING 0, EXTRA 0**. Zip archive mtime 2026-05-12 22:51:22; newest entry inside the zip and newest file in the tree are both `api/class-woochat-rest-controller.php` @ 2026-05-12 22:38:08. **Verdict: the zip is the newest build and equals the working tree (including all uncommitted Phase 5 work and the `.gitkeep` placeholders, the empty `.mo`, the dead `woochat-public.js`).** The zip is NOT a clean distributable: it ships `tests/`, `.gitkeep` files, and `README.md`.

Git facts (OBSERVED): branch `006-persistence-identity-gdpr`; HEAD `b735778` "feat(widget): complete Phase 6 frontend tasks T069-T082" — note the commit messages for spec 004 call its own phases "Phase 5/6", unrelated to brief Phase 6. `git status`: 26 modified tracked files; untracked `specs/005-agent-dashboard-inbox/`, `specs/006-persistence-identity-gdpr/`, `woochat.zip`, `woochat/api/class-woochat-rest-stats.php`. `.gitignore` ignores `composer.lock` yet `composer.lock` is committed. Line-ending warnings (LF→CRLF) on every modified file: the repo has autocrlf drift; copying to the demo should normalise to LF.

---

## 3. Uncommitted changes, summarised by feature

Full diff saved to scratchpad (3,881 lines). OBSERVED from `git diff --stat` and hunk headers:

| Feature | Files (insertions/deletions) | What it adds |
|---|---|---|
| **Agent inbox page** (spec 005 US1) | `admin/class-woochat-inbox.php` (+75), `admin/views/page-inbox.php` (+97/−?; was 15 lines), `admin/assets/js/woochat-admin.js` (+1059/−25; was 27 lines), `admin/assets/css/woochat-admin.css` (+858/−27; was 294), `-rtl.css` (+80) | Stats cards, status tabs, search/sort, paginated session list rendered client-side from `GET sessions/list`; `GET dashboard/stats`. |
| **Conversation detail page** (US2) | `admin/class-woochat-conversation.php` (+82), `admin/views/page-conversation.php` (+55), `partials/agent-assignment.php` (+17), `partials/order-sidebar.php` (+42) | Thread with load-older, reply box, internal-note toggle, file upload, status buttons, agent assignment select, WC order sidebar (orders by `user_id` only). |
| **Toasts / heartbeat** (US3) | `admin/assets/js/woochat-heartbeat.js` (+169/−6), `admin/class-woochat-admin.php` (+117) | Heartbeat JS now enqueued on every admin page; tab-title unread count; sidebar badge via `add_menu_badge()` (`admin.php:58-71`); hook-name list for asset gating changed from `strpos($hook,'woochat')` to an exact `in_array` (`admin.php:167`). |
| **REST additions** | `api/class-woochat-rest-sessions.php` (+157): `GET /sessions/list`, `GET /sessions/{id}/order-suggestion`; `api/class-woochat-rest-agents.php` (+162): `POST /sessions/{id}/assign`, `GET /agents/list`, `GET /quick-replies`; new untracked `api/class-woochat-rest-stats.php`: `GET /dashboard/stats`; `api/class-woochat-rest-controller.php` (+26): `rest_pre_dispatch` filter copying `X-Woochat-Session` header into `session_token` param; `api/class-woochat-rest-messages.php` (+4): hide `internal_note` from non-agents. |
| **DB layer** | `includes/class-woochat-db.php` (+275): `get_all_sessions`, `get_session_stats`, `assign_agent`, `get_quick_replies`, `get_order_suggestion`, `get_agents_for_assign`, plus a hunk at `:357` inside `insert_message`. |
| **Bootstrap / versions** | `includes/class-woochat.php` (+4): require + register stats route; `woochat.php`: version 1.0.0→1.0.1; `.specify/feature.json`, `AGENTS.md`: point to spec 006. |
| **Session cookie rename** | `includes/class-woochat-session.php`: `woochat_session_token` → `woochat_guest_token` (aligns with public class). |
| **Widget tweaks** | `public/class-woochat-public.php` (−17 enqueue of dead `woochat-public.js`; `read` string becomes "✓✓"); `woochat-widget.js` (SVG `className`→`setAttribute`; adds literal `aria-label="Read"` at `:1021`); `woochat-widget.css` font-family→`inherit`; `woochat-push-sw.js` removes English fallback title. |
| **Settings view** | `admin/views/page-settings.php:569-575`: indentation regression and `selected => $display['category_ids']` without `array_map('absint')` — this hunk is what PHPCS flags. |

INFERRED: this is the whole of spec 005 (Phase 5) implemented but never committed; `specs/005-agent-dashboard-inbox/tasks.md` should be checked by whoever commits it. Nothing in the diff touches spec 006 scope except the cookie-name fix.

---

## 4. REST routes and permission callbacks (namespace `woochat/v1`)

OBSERVED from `grep register_rest_route` and reading each class. "Inside" = checks performed in the callback body, after WP's `permission_callback`.

| # | Method | Route | Registered at | `permission_callback` | Inside the callback |
|---|---|---|---|---|---|
| 1 | GET | `/` | `api/class-woochat-rest-controller.php:58` | `__return_true` | none (namespace info) |
| 2 | GET | `/sessions` | `api/class-woochat-rest-sessions.php:25-33` | `__return_true` | `woochat_verify_nonce(X-WP-Nonce)` (`:130-138`); logged-in → own sessions; guest → `session_token` param or `$_COOKIE['woochat_guest_token']` (`:206-215`) |
| 3 | POST | `/sessions` | `sessions.php:34-38` | `__return_true` | **no nonce check** (`create_session` `:294-427`); creates guest session with `guest_name/guest_email` |
| 4 | GET | `/sessions/{id}/status` | `sessions.php:42-57` | `__return_true` | nonce + `validate_session_ownership` (`:439-467`) |
| 5 | GET | `/sessions/list` | `sessions.php:59-98` | closure `current_user_can('manage_woocommerce')` | nonce + cap again (`:514-530`) |
| 6 | GET | `/sessions/{id}/order-suggestion` | `sessions.php:100-117` | closure `manage_woocommerce` | nonce + cap (`:573-589`) |
| 7 | GET | `/sessions/{id}/messages` | `api/class-woochat-rest-messages.php:25-33` | `__return_true` | nonce + ownership (`:61-91`); `internal_note` stripped unless `manage_woocommerce` (`:114-116`) |
| 8 | POST | `/sessions/{id}/messages` | `messages.php:34-38` | `__return_true` | nonce (`:170-178`); sender = agent if `manage_woocommerce` else customer (`:182-191`); ownership (`:238-247`); closed check; rate limit 20/60s (`:257-268`, `includes/class-woochat-rate-limiter.php:42`); feature flag for uploads (`:288`) |
| 9 | POST | `/sessions/messages` | `messages.php:42-50` | `__return_true` | same handler; with no `id` it auto-creates a session for the caller (`:195-226`) |
| 10 | GET | `/agents/status` | `api/class-woochat-rest-agents.php:26-34` | `__return_true` | **no nonce** (public presence/business-hours/greeting endpoint) |
| 11 | POST | `/sessions/{id}/typing` | `agents.php:36-44` | `__return_true` | feature flag + nonce + ownership (`:173-212`) |
| 12 | POST | `/sessions/{id}/read` | `agents.php:46-54` | `__return_true` | feature flag + nonce + ownership (`:252-291`) |
| 13 | POST | `/sessions/{id}/status` | `agents.php:56-64` | `__return_true` | nonce + ownership + `WooCHAT_Status::transition` state machine (`includes/class-woochat-status.php:31-45`) |
| 14 | POST | `/sessions/{id}/assign` | `agents.php:66-76` | closure `manage_woocommerce` | nonce + cap; target agent must have `manage_woocommerce` (`:419`) |
| 15 | GET | `/agents/list` | `agents.php:78-88` | closure `manage_woocommerce` | nonce + cap |
| 16 | GET | `/quick-replies` | `agents.php:90-100` | closure `manage_woocommerce` | nonce + cap; table has no writer (see §9.10) |
| 17 | POST | `/push/subscribe` | `api/class-woochat-rest-push.php:25-33` | `__return_true` | feature flag (`features.push_notifications_enabled`, default 0) + nonce + ownership |
| 18 | GET | `/sessions/{id}/typing` | `api/class-woochat-rest-typing.php:25-33` | `__return_true` | feature flag + nonce + ownership |
| 19 | GET | `/dashboard/stats` | `api/class-woochat-rest-stats.php:23-33`, registered via `includes/class-woochat.php:153-154` | closure `manage_woocommerce` | nonce + cap |

Notes (OBSERVED unless marked):
- Nonce: `woochat_verify_nonce()` = `wp_verify_nonce($nonce,'wp_rest')` (`includes/class-woochat-helpers.php:92-94`). Widget sends `X-WP-Nonce` from `woochatData.nonce` (`public.php:152`, `woochat-widget.js:1352-1361`). Guests get a `wp_rest` nonce for user 0, which `wp_verify_nonce` accepts.
- Guest proof of ownership is only the token: `validate_session_ownership()` (`includes/class-woochat-session.php:114-132`) returns true on `user_id` match, OR `session_token` match, OR any logged-in user with `manage_woocommerce`. The token is exposed to JS (`woochatData.guestToken`, `public.php:153`) and travels as `X-Woochat-Session` → `session_token` (`controller.php:41-52`). So "httpOnly" (spec FR-017) is cosmetic.
- Route 13 lets a **customer** move a session `open→pending_close`, `waiting_for_customer→open`, `closed→open` (`status.php:31-45`, actor `both`), which is what the widget's "Mark as Resolved"/"Reopen" use (`woochat-widget.js:1476`).
- `/sessions/{id}/typing` is registered twice (GET in typing class, POST in agents class); WP merges endpoint arrays, so this works (INFERRED from `WP_REST_Server::register_route`).

### 4.1 admin-ajax and Heartbeat handlers

OBSERVED: **no `wp_ajax_*` handlers** (grep over `woochat/`). Heartbeat:
- `admin/class-woochat-toast.php:27` `add_filter('heartbeat_received', handle_heartbeat, 10, 3)` — gated on `manage_woocommerce` (`:52`), updates agent presence (`:56` `WooCHAT_DB::update_agent_presence(uid,1)`), returns `unread_total`, `sidebar_badge`, `toasts` (last 5 customer messages since `last_checked_at`, `db.php:559`), `typing_sessions`, `status_changes`, `updated_sessions` (`:120-131`).
- `admin/class-woochat-toast.php:28` `add_filter('heartbeat_settings', set_heartbeat_interval)` → `notifications.heartbeat_interval` (default 5 s; WP clamps to ≥15 s unless `heartbeat_settings` is also filtered in JS — INFERRED, verify actual tick rate).
- Client: `admin/assets/js/woochat-heartbeat.js:23-30` binds `heartbeat-send.woochat` / `heartbeat-tick.woochat` with **jQuery** (required by WP Heartbeat; violates design rule F-02 by necessity). Enqueued on **every** admin page (`admin/class-woochat-admin.php:149-165`), with deps `['heartbeat']`.
- Agent presence therefore exists only while an agent has any wp-admin page open; `is_online` decays after 60 s (`api/class-woochat-rest-agents.php:116`, `public.php:343`). There is no "set me offline" action.

---

## 5. PHPCS configuration and tooling

OBSERVED:
- `phpcs.xml`: ruleset `WordPress` with `WordPress.WP.Capabilities.Unknown` excluded; `<file>./woochat</file>`; excludes js/css/svg/txt/md/pot/po/mo; `testVersion 8.1-`; parallel 8.
- `composer.json`: `squizlabs/php_codesniffer ^3.11`, `wp-coding-standards/wpcs ^3.1`, `dealerdirect/phpcodesniffer-composer-installer ^1.0`, `phpcsstandards/phpcsutils ^1.2`, `phpcsstandards/phpcsextra ^1.5`; scripts `lint`, `lint-fix`.
- `vendor/` is present and runnable with the Local PHP binary: `phpcs --version` → **PHP_CodeSniffer 3.13.5**; `phpcs -i` lists WordPress, WordPress-Core, WordPress-Docs, WordPress-Extra, PHPCSUtils, Universal, Modernize, NormalizedArrays.
- `run-phpcs.ps1` is stale: it prepends a WinGet PHP 8.1 path and calls `D:\Dev\projects\WooCHAT-plugin\vendor\bin\phpcs.bat` — the repo lives on `F:`. Working command (run from any cwd, read-only):

  ```
  "${LOCAL_APPDATA_ROAMING:-~/AppData/Roaming/Local}/lightning-services/php-8.2.29+0/bin/win64/php.exe" -d display_startup_errors=0 F:/Dev/projects/WooCHAT-plugin/vendor/squizlabs/php_codesniffer/bin/phpcs --standard=F:/Dev/projects/WooCHAT-plugin/phpcs.xml --report=summary --no-colors F:/Dev/projects/WooCHAT-plugin/woochat
  ```
- **PHPCS result on the working tree (42 files, 16.8 s): 11 errors, 3 warnings, 2 files**, all `[x]` auto-fixable: `admin/views/page-settings.php:569-575` (array alignment/indentation inside `wp_dropdown_categories` args — the uncommitted hunk) and `api/class-woochat-rest-controller.php:36-38` (docblock param spacing).
- `tests/bootstrap.php` (15 lines) only has an ABSPATH guard and a comment; `tests/test-pipeline.php` (28 lines) extends `WP_UnitTestCase` and asserts `true`. No `phpunit.xml`, no wp-tests config. The test suite cannot run and tests nothing.
- `php -l` (script `scratchpad/php-lint.sh`, PHP 8.2.29, `-d display_startup_errors=0`): **42/42 files "No syntax errors"**, 0 failures.

---

## 6. Design system vs CSS

`design/woochat-design-system.md` (362 lines) is not a token spec in the usual sense; it is the "Global Frontend Principles" F-01…F-12. OBSERVED contents:
- **Tokens (F-03)**: brand `--woochat-accent #5B6AF0` (+hover/light/subtle), semantic success/warning/danger/ai, text 900→300 greys, border ×3, surface ×3, four shadow levels, radius sm/md/lg/xl/full, motion durations 120/180/250 ms and two easings. **No typography scale, no spacing scale, no font-size tokens are defined**, even though F-01 says every font size must come from the file.
- **Type**: "Font stack inherits from the active WordPress theme" (F-09); no sizes/weights listed.
- **Components**: none specified; only BEM naming (F-04: `.woochat-widget__header--offline`, `.woochat-bubble--customer`, `.woochat-inbox__item--selected`), file locations (F-05), RTL rule (F-06), i18n (F-07), view-file rule (F-08), perf budgets (F-09), a11y (F-10: roles `button`/`dialog`/`log`, aria-live, Escape closes), reduced motion (F-11), review checklist (F-12).
- The customizer intent: "Phase 7 … outputs one line of PHP: `--woochat-accent: [admin's chosen color]`" — never implemented (§1.2).

CSS compliance measured (awk/grep, OBSERVED):

| File | `:root` | tokens defined | `var(--woochat-)` uses | raw hex outside `:root` | `!important` | reduced-motion block | raw `font-size: Npx` | gzip |
|---|---|---|---|---|---|---|---|---|
| `public/assets/css/woochat-widget.css` (1074 lines) | 1 | 34 (identical to the doc) | 228 | 0 | 4 (all inside the F-11 block, lines 1069-1072) | yes | 31 | 3,640 B |
| `public/assets/css/woochat-widget-rtl.css` (109) | 0 | 0 | 6 | 0 | 4 (F-11 block) | yes | 0 | 579 B |
| `admin/assets/css/woochat-admin.css` (1126) | 1 | 50 | 193 | 0 | 4 (F-11 block) | yes | 44 | 4,348 B |
| `admin/assets/css/woochat-admin-rtl.css` (151) | 0 | 0 | 10 | 0 | 0 | no | 0 | 832 B |

Conclusion: colours/radius/shadows/motion follow the doc (zero stray hex); typography does not and cannot (no scale exists); raw pixel font sizes are everywhere. `.woochat-widget` uses `font-family: inherit` (uncommitted change) so it will pick up the theme's Tajawal. The widget's `:root` tokens are global on the page — the `--woochat-*` prefix avoids collisions with the theme, but the theme cannot restyle the widget without overriding these.

JS: `woochat-widget.js` is vanilla; `woochat-heartbeat.js` uses jQuery (F-02 exception); widget a11y markers present: `role=button` (`:177`), `role=dialog` (`:197`), `aria-live` status (`:281`), `role=log aria-live=polite` (`:338-339`), Escape closes (`:473-476`), history items `tabindex=0 role=button` (`:731-732`).

---

## 7. Languages

OBSERVED (script `scratchpad/po-stats.py`, `python -I`):
- `languages/woochat.pot`: **24 msgids** (plugin name/description, 20 REST/status error and system-event strings, the API description). POT-Creation-Date 2026-05-10.
- `languages/woochat-ar.po`: 24 msgids, **23 translated, 1 untranslated** ("WooCHAT — Live Support"), 0 fuzzy; identical msgid set to the POT.
- `languages/woochat-ar.mo`: **173 bytes, dated May 10 17:05**, i.e. compiled *before* the .po was last edited (May 11 21:47). INFERRED: it is an empty catalogue — none of the 23 translations are live at runtime.
- Source strings actually wrapped in `__()/esc_html__()/esc_attr_e()`…: **~240 unique** (grep over PHP). So the POT covers ~10%. Not in the POT: every widget string in `public/class-woochat-public.php:167-200` (41 strings), every admin string in `admin/class-woochat-admin.php:212-241`, all settings labels (`page-settings.php`, 785 lines), inbox/conversation views.
- `includes/class-woochat-i18n.php` loads `woochat` from `languages/` on `plugins_loaded` (`includes/class-woochat.php:127-130`). With the demo's locale `ar` (§10) WP will look for `woochat-ar.mo` and get the empty file.

Hard-coded English not passing through i18n (OBSERVED):
- Settings **defaults stored in the DB** on activation: `'Ask us anything — we're here'`, `"We're offline — leave a message and we'll reply soon"`, `'Live Support'` (`includes/class-woochat-activator.php:45-48`); the same English fallbacks in `api/class-woochat-rest-agents.php:148-149` and `public.php:167-168`.
- JS literals: `woochat-widget.js:1021` `aria-label 'Read'`; `woochat-admin.js:384,390` `'Guest'`, `'Open conversation with '`; `:796` `'Agent'`; `:985-988` order card body `"Is this the order you're asking about?"` (sent as message content to the customer); `woochat-heartbeat.js:9` `'WooChat — Dashboard'`, `:110` `'New message'`.
- PHP views: `page-settings.php:648,660` placeholders (`https://api.openai.com/v1`, `gpt-4o`) — acceptable. Conversation status badge prints the raw enum with underscores replaced (`page-conversation.php` header) — not translated. Inbox stat "Avg Response" formats `%dm %ds` (English units).
- `get_order_suggestion` regex is English-only: `/order\s*#?\s*(\d+)/i` and `/#(\d{4,})/` (`db.php:973-978`) — Arabic "طلب رقم 34" or "#34" (2 digits) never match.

---

## 8. Settings model (for the integration plan)

OBSERVED: single option `woochat_settings` (nested array, groups `general|widget|availability|features|notifications|cleanup|display|ai|license`, defaults in `includes/class-woochat-activator.php:33-144`, created with `add_option` on activation `:25`). Read via `woochat_get_setting('group.key', default)` which caches the option in a **static** for the request (`includes/class-woochat-helpers.php:19-27`). Save path: POST form with nonce `woochat_save_settings` + `manage_woocommerce` (`admin/class-woochat-settings.php:286-290`), per-field type map (`:20-78`) and validators (`:184-262`). Types: `toggle` → `(int)(bool)`, so a toggle can only be 0/1.

Keys the demo will touch: `widget.online_greeting`, `widget.offline_message`, `widget.title`, `widget.position` (`bottom-right|bottom-left`), `widget.brand_color` (hex), `widget.avatar_attachment_id`, `availability.manual_status`, `availability.business_hours.{monday..sunday}.{enabled,open,close}`, `availability.unanswered_alert_delay`, `availability.alert_email_recipients`, `features.*` (uploads, typing, read receipts, rating, quick replies, guest prompt, push, order history, order confirmation), `notifications.heartbeat_interval`, `display.show_on`, `display.exclude_page_ids`.

---

## 9. Defects and risks found by reading (affect the minimum integration)

Ordered by impact. Each needs a runtime check (all `untested`).

**9.1 Guest cookie set after output has started; a DB session per guest page view.** OBSERVED: `WooCHAT_Public::enqueue_public_assets` (hook `wp_enqueue_scripts`, `public.php:61`) → `localize_widget_data()` → `get_guest_token()` (`:281-316`): if no cookie and no `?woochat_token=`, it calls `create_guest_session()` (inserts a `chat_sessions` row) and `setcookie()` (`:329`). INFERRED: `wp_enqueue_scripts` fires inside `wp_head()` after `<!doctype html>…<head>` has been echoed (`header.php:1`), so `setcookie()` will fail with "headers already sent" unless output buffering is active; the browser never receives the cookie, every guest page view creates another orphan session, and the widget's `GUEST_TOKEN` changes on each reload (no reload persistence for guests). Must be verified first (`tools/browser` + `wpx eval` row count). Fix direction: resolve/create the token on `init`/`template_redirect` (before output) or only create the session lazily from the REST layer (route 9 already auto-creates) and set the cookie there.

**9.2 `is_rtl()` is false on the demo site, so the RTL stylesheet and position flip never activate.** OBSERVED: `wpx eval` → `locale=ar`, `determine_locale=ar`, `text_direction=ltr`, `is_rtl()=0`, `_x('ltr','text direction')='ltr'`, while `wp-content/languages/ar.mo` and `ar.l10n.php` exist (Nov 2). The theme forces the locale only on the frontend via `add_filter('locale', …)` and forces `lang="ar" dir="rtl"` through `language_attributes` (`themes/nabta-demo/functions.php:31-32`); `WPLANG` option is empty. INFERRED: core's default textdomain was loaded for `en_US` before the theme's filter existed, so `$wp_locale->text_direction` stays `ltr`. Consequences in WooChat: `woochat-widget-rtl.css` not enqueued (`public.php:89-96`), position not flipped (`:124-126`), admin RTL CSS not enqueued (`admin.php:175`). Options: (a) set `WPLANG=ar` (site-wide, also flips wp-admin to Arabic — then the admin menu hook names in `admin.php:167,255` built from the *translated* "Live Chat" title would no longer match and admin assets would silently stop loading; INFERRED from `get_plugin_page_hookname()`); (b) in the demo copy, replace `is_rtl()`/`woochat_is_rtl()` with a filterable check that also honours a `widget.force_rtl` setting or the theme's `dir` attribute. (b) is safer and keeps the plugin rebrandable.

**9.3 Widget never renders the history list.** OBSERVED: bootstrap reads `d.messages` / `d.history` (`woochat-widget.js:2093-2101`) but `GET /sessions` returns `chat_history` (`sessions.php:187,368`) and never `messages`. Logged-in customers with only closed chats get `history_list` as server `initialView` (`public.php:482-484`) but the client cannot fill it.

**9.4 Guest name/email from the prompt are never saved.** OBSERVED: widget posts `guest_name`/`guest_email` with the first message (`woochat-widget.js:1954-1960` → route 8/9), but `send_message` reads only `content`, `type`, files (`messages.php:270-297`); only route 3 (`POST /sessions`, unused by the widget) stores them. Inbox then shows `'Guest'` for everyone.

**9.5 Chat rating is never persisted.** OBSERVED: `submitRating()` only calls `POST /sessions/{id}/status {closed}` (`woochat-widget.js:1294-1318`); no route/DB method writes `chat_sessions.rating`; inbox "Ratings" card (`page-inbox.php`) will always be 0/0.

**9.6 Order-card metadata is dropped; order suggestion is unscoped and English-only.** OBSERVED: admin sends `type:'order_card', metadata:{…}` (`woochat-admin.js:985-997`) but `send_message` and `WooCHAT_Message::create()` have no `metadata` parameter (grep → 0 hits in `messages.php`/`message.php`), so the customer receives a plain English sentence. `get_order_suggestion` (`db.php:955-1003`) takes any order number typed by the customer and calls `wc_get_order()` without checking the order belongs to the session's user/email → an agent can be shown another customer's order summary from a typed number (agent-only, but violates "authorized order context"). The order **sidebar** is correctly scoped: `wc_get_orders(customer_id = session->user_id)` (`admin/class-woochat-conversation.php:56-64`) and guests get none.

**9.7 Business hours can never take effect from the UI; weekday computed in UTC.** OBSERVED: `availability.manual_status` is typed `toggle` (`settings.php:20`, checkbox `page-settings.php:221`) → stored 0/1. The runtime treats `null`/`''` as "use schedule" and `0` as "forced offline" (`agents.php:128-131`, `public.php:349-352`). Default is `1` (always online). Also `$today = strtolower(gmdate('l'))` (UTC) while `$now = current_time('H:i')` (site TZ) (`agents.php:132-133`). The demo site has `timezone_string` empty / `gmt_offset 0` (OBSERVED), so Africa/Cairo must be set and the toggle must become tri-state.

**9.8 Rebranding settings not applied.** See §1.2: `brand_color`, `title`, `avatar` unused; panel title literal; greetings default English in three places.

**9.9 Token in URL = session fixation.** OBSERVED: `?woochat_token=…` is accepted and written into the cookie (`public.php:296-302`, `:498-501`). Anyone who obtains a token (shared link, referrer leak) can take over the guest session; remove in the demo copy.

**9.10 Quick replies are dead.** OBSERVED: no insert/update/delete method in `WooCHAT_DB` (method list) and no admin UI; `woochat-admin.js` never calls `GET /quick-replies` (state stays `[]`, `:529`); `partials/quick-replies.php` is a comment.

**9.11 Heartbeat JS on every wp-admin page** (`admin.php:149-165`) — contrary to F-09; every admin pageview registers presence and polls. Acceptable for the demo but should be gated to WooChat screens plus the dashboard.

**9.12 Upload protection assumes Apache.** OBSERVED: `.htaccess` `Deny from all` + stored `file_path` = public URL (`message.php:112-116,155-172`). The demo runs nginx (PROGRESS.md) → the `.htaccess` is ignored and files are directly reachable by URL; on Apache the opposite happens and the chat's own file links 403. Either way the design is wrong; for the demo, note it and keep uploads enabled only with small test files.

**9.13 Misc.** `aiEnabled` key mismatch (`ai_integration.enabled` vs `ai.ai_enabled`, §1.3). `readme.txt` Stable tag 1.0.0 vs version 1.0.1. `woochat-public.js` is dead but shipped. `woochat_get_setting()` static cache means settings changed in the same request (e.g. by a setup CLI) are not visible until the next request. `insert_message` format array (`db.php:343`) lists 11 placeholders for a 11-key `$data` only if callers never add keys — adding `metadata` support must extend it. `get_session_stats` `closed_today` uses `updated_at` not a close timestamp. Admin agent name shown to customers is `display_name` (`messages.php:109-110`) — the demo agent user's display name should be Arabic.

**9.14 Customer-side "agent online" differs from `/agents/status`.** `public.php:337-355` ignores business hours; the widget then polls `/agents/status` every 4 s (`woochat-widget.js:1525`) which does use them → the header may flip online→offline right after load. Three `setInterval`s at 4 s each per open widget (`:1525-1535`) is heavy for a demo with Mailpit-level hosting but fine locally.

---

## 10. Demo-site facts relevant to integration (OBSERVED via `wpx`)

- `wp-content/plugins/` contains only `index.php`, `ti-woocommerce-wishlist`, `woocommerce` — **no `woochat` yet**; `SHOW TABLES LIKE '%chat_%'` → 0 tables; `$wpdb->prefix = wp_`.
- `get_locale()=ar` on the frontend (theme filter), `is_rtl()=false` (§9.2); wp-admin stays `en_US` (the theme's filter returns the original locale when `is_admin()`), so the English admin menu hook names in `admin.php:167,255` will match as long as the admin language is not changed.
- `timezone_string` empty, `gmt_offset 0` (`wp_timezone_string()` → `+00:00`).
- `users_can_register=0`; one user (`ID 1`, administrator). No shop_manager/agent user exists.
- Theme calls `wp_head()` (`header.php:1`) and `wp_footer()` (`footer.php`) — the widget's `wp_footer` injection (`public.php:62`) and `wp_enqueue_scripts` will fire.
- Web server nginx 1.26 (PROGRESS.md) — see §9.12. Mailpit available for any `wp_mail` work.
- The site's known data (products 15–23, orders #34/#35, pages 5/6/7/8/26/44) is untouched by the plugin; activation only runs `dbDelta` for five `wp_chat_*` tables and `add_option('woochat_settings')` (`includes/class-woochat-activator.php:22-26`, `db.php:118-127`). Uninstall drops the tables and both options (`uninstall.php`, `db.php:132`).

---

## 11. Integration plan for the demo

### 11.1 Copy

1. Checkpoint first: `backups/<date>-pre-woochat/` (DB dump via `wpx db export` is blocked by the `localhost:3306` default — use `wpx db export --host`/`--dbhost=127.0.0.1:10005` or `mysqldump` from Local's binary; alternatively `wpx eval` to dump the option list) and copy of `wp-content/plugins`.
2. Copy the **working tree folder** (not the zip, same content, but the folder avoids an extra extraction step): `F:/Dev/projects/WooCHAT-plugin/woochat/` → `D:/local-sites/store-demo-1/app/public/wp-content/plugins/woochat/`. Exclude `tests/`, every `.gitkeep`, `README.md`, and `public/assets/js/woochat-public.js`. Normalise line endings to LF. Record the source commit (`b735778` + uncommitted diff SHA of the saved patch) in `project/PROGRESS.md` and keep the full patch in `backups/`.
3. Treat the copy as the editable plugin from then on; never write back to `F:`.
4. Log in PROGRESS.md "Data changes": plugin activation (5 tables + `woochat_settings` option), `timezone_string`, the agent user, settings values.

### 11.2 Activation prerequisites

- WooCommerce active (soft requirement: `woochat_is_woocommerce_active()` only shows a notice, `includes/class-woochat.php:108-122`). WP ≥ 6.4, PHP ≥ 8.1: satisfied (7.1.4 / 8.2.29), but WP 7.x is outside anything the plugin was tested on — watch for deprecations in debug.log after activation.
- Activate with `wpx plugin activate woochat`; verify `wpx eval 'global $wpdb; print_r($wpdb->get_col("SHOW TABLES LIKE \"wp_chat_%\""));'` → 5 tables, and `wpx option get woochat_settings --format=json`.
- Make sure pretty permalinks / REST work: `curl http://store-demo.local/wp-json/woochat/v1/` (route 1) and `/wp-json/woochat/v1/agents/status` (route 10) from the harness.
- Create a demo agent: `wpx user create agent_demo agent@store-demo.local --role=shop_manager --display_name="فريق نَبْضة" --user_pass=…` (shop_manager has `manage_woocommerce`). Log it.
- Set `timezone_string=Africa/Cairo` (`wpx option update timezone_string Africa/Cairo`). Log it.

### 11.3 Settings to configure (via `wpx option patch update woochat_settings …` or a small `wpx eval-file` setup script in `tools/`; mark all demo copy as demo in Arabic)

| Key | Value for demo |
|---|---|
| `widget.title` | `دعم نَبْضة` (will only show after fix 11.4-P1-8) |
| `widget.online_greeting` | `أهلاً بك في نَبْضة — اسألنا أي شيء، فريقنا معك الآن` |
| `widget.offline_message` | `نحن غير متاحين حالياً — اترك رسالتك وسنرد عليك في أقرب وقت` |
| `widget.position` | `bottom-left` (RTL: launcher on the visual left) — currently only honoured when `is_rtl()`; see 9.2 |
| `widget.brand_color` | the نَبْضة accent from the design system (M1) |
| `availability.manual_status` | needs tri-state fix; target: schedule mode |
| `availability.business_hours` | Sun–Thu `10:00–22:00` enabled; Fri/Sat disabled (Egyptian week) — Africa/Cairo |
| `availability.alert_email_recipients` | a Mailpit address (only useful once an email feature exists) |
| `features.push_notifications_enabled` | `0` (deferred) |
| `features.file_uploads_enabled` | `1` with `file_max_size_mb` 2 for the demo, or `0` if §9.12 is unacceptable |
| `features.guest_prompt_enabled` | `1` (after fix 9.4) |
| `notifications.heartbeat_interval` | `15` |
| `display.show_on` | `all`; `display.exclude_page_ids` = checkout page 7 (optional; needs the missing UI or CLI) |
| Agent role | `shop_manager` (existing capability model); custom `woochat_agent` role deferred |

### 11.4 Work required for the assignment's minimum integration

P0 — blocking (verify, then fix in the copy):
1. §9.1 guest token/cookie timing and session-per-pageview (reload persistence, isolation, DB hygiene).
2. §9.2 RTL detection → filterable `woochat_is_rtl()` honouring a setting/theme attribute; verify `woochat-widget-rtl.css` loads and the launcher sits bottom-left.
3. Arabic strings: regenerate POT (`wpx i18n make-pot wp-content/plugins/woochat`), translate all ~240 strings in `woochat-ar.po`, compile (`wpx i18n make-mo`), and replace English defaults in the activator with translatable `__()` calls evaluated at runtime (or seed Arabic values in the setup script). Also fix JS literals (§7).
4. §9.3 history list field name; §9.4 persist guest name/email; §9.5 persist rating (new DB method + accept `rating` on route 13 or a new `POST /sessions/{id}/rating`).
5. §9.7 tri-state manual status + local weekday; set Africa/Cairo.
6. §9.9 remove `?woochat_token=` acceptance.

P1 — needed for "polished / rebrandable / authorised order context":
7. §9.8 apply `widget.brand_color` via `wp_add_inline_style('woochat-widget', ':root{--woochat-accent:…}')`, `widget.title` → `panelTitle`, avatar in header; expose a small `woochat_widget_data` filter so the nabta-core plugin can override strings/colours for the second-brand clone (M7).
8. §9.6 persist `metadata` (schema column exists), render the order card in the widget with Arabic text; scope `get_order_suggestion` to the session's customer (`user_id` or `guest_email` match) and add Arabic/short-number patterns (`طلب`, `#34`).
9. Offline/unanswered: minimal `wp_mail` to `alert_email_recipients` when a customer message arrives while no agent is online (Mailpit verifies). Uses the pipeline hook `woochat_after_message_save` (`includes/class-woochat-pipeline.php:38`).
10. Unread/status polish: verify dot badge (`woochat-widget.js:1756-1776`), cross-tab (`:1779-1824`), `✓✓` read receipts, status bar strings in Arabic; agent presence decay (60 s) acceptable.
11. Admin: gate heartbeat JS (§9.11), fix `aiEnabled` key, PHPCS auto-fix (`phpcbf`), bump version/readme, Arabic display name for the agent, translate status badge and `%dm %ds`.
12. Quick replies: either seed 3–5 Arabic rows in `wp_chat_quick_replies` via the setup script and make `woochat-admin.js` fetch route 16, or hide the feature flag. (Small.)

P2 — stretch within the demo:
13. Thin GDPR: register `wp_privacy_personal_data_exporters/erasers` with `get_sessions_by_email` + anonymise (spec T032-T039 is ~200 lines).
14. Cleanup: a single daily cron flagging `closed` sessions older than `cleanup.inactivity_threshold` and an admin list — only if time permits; the digest/warning email workflow is out of scope.

### 11.5 Feasible vs deferred (recovered features)

| Feature | Verdict | Why |
|---|---|---|
| Launcher + responsive accessible panel | Feasible (exists) | `woochat-widget.js` 2,145 lines with roles/aria/Escape; needs RTL fix + Arabic |
| Persistent messaging (reload) | Feasible after §9.1/§9.3 | DB + REST exist |
| Agent inbox + reply workflow | Feasible (uncommitted Phase 5 exists) | Needs Arabic, heartbeat gating, i18n of badges |
| Guest identity continuity + login merge + ownership checks | Feasible | `wp_login` merge exists; fix cookie timing, clear cookie post-merge, remove URL token |
| Unread / offline / status | Feasible | Needs tri-state status + TZ |
| Product/page context | **Not built anywhere** (dropped by brief §16) | Could add `page_url`/`product_id` to the first message `metadata` once §9.6 is done — optional |
| Authorised order context | Feasible | Sidebar already scoped; fix suggestion scoping |
| Rebrandable settings | Feasible after P1-7 | Fields exist, consumers missing |
| Isolation between customers | Feasible | `validate_session_ownership` is sound; test with separate browser profiles (an admin testing the widget sends as *agent*, `messages.php:182-184`) |
| Browser push | **Defer** | Only subscription storage exists (route 17, `includes/class-woochat-push.php`); no web-push sender, no VAPID key generation (`woochat_vapid_public_key` option never written, `public.php:362-368`), SW only displays payloads |
| AI (Phase 8) | **Defer** | Stubs only |
| Cleanup / GDPR (Phase 6) | **Defer** (P2 thin exporter/eraser optional) | 0/46 tasks; classes empty |
| WhatsApp / Telegram | **Defer** | Enum value only |
| Email notifications | Minimal version feasible (P1-9) | No `wp_mail` exists today |

---

## 12. Requirements-matrix skeleton

| Planned capability | Existing implementation (file:line) | Integration work needed | Verification status |
|---|---|---|---|
| Launcher bubble + panel (open/close, Escape, focus) | `woochat-widget.js:177-200, 458-481, 620-640`; `public/class-woochat-widget.php:44-56` | RTL stylesheet load (§9.2), Arabic strings, brand colour | untested |
| Responsive layout (mobile) | `woochat-widget.css` media queries (not audited line-by-line) | Browser check at 390 px with harness `--mobile` | untested |
| Accessibility (roles, aria-live, keyboard) | `woochat-widget.js:177,197,281,338-339,473-476,731-732` | Arabic `aria-label`s; fix literal `'Read'` (`:1021`) | untested |
| Guest session creation + token | `public.php:281-330`; `helpers.php:76-84`; `sessions.php:294-427` | Fix cookie timing/orphan rows (§9.1); drop URL token (§9.9) | untested |
| Reload persistence (guest) | cookie `woochat_guest_token` → `GET /sessions` (`sessions.php:206-243`) | depends on §9.1 | untested |
| Reload persistence (logged-in) | `sessions.php:145-204`; `public.php:471-487` | fix `chat_history` vs `history` (§9.3) | untested |
| Guest → user merge on login | `session.php:25-54`; `db.php:271` | clear cookie after merge; verify two-device edge | untested |
| Ownership / isolation | `session.php:114-132`; all routes 4,7,8,11,12,13,17,18 | negative tests: other user, wrong token, closed session | untested |
| Send/receive messages, polling | `messages.php:169-357`; `woochat-widget.js:1430,1525-1535` | Arabic; rate-limit message string | untested |
| Guest name/email prompt | `widget.php:71-93`; `woochat-widget.js:1057,1954-1960` | persist on server (§9.4) | untested |
| Typing indicators, read receipts | routes 11,12,18; `woochat-widget.js:1480-1484` | none beyond i18n | untested |
| File upload | `message.php:87-117`; `messages.php:285-297`; `woochat-admin.js:839` | nginx exposure note (§9.12); size limits | untested |
| Status machine (resolve/reopen/waiting/pending close) | `status.php:31-45,86-164`; route 13 | Arabic system-event strings via .mo | untested |
| Rating | `woochat-widget.js:1229-1318` (client only) | server persistence (§9.5) | untested |
| Agent inbox list/filters/search/pagination | `admin/class-woochat-inbox.php`; `db.php:774-872`; `woochat-admin.js:244-320` | i18n; PHPCS fix | untested |
| Conversation view + reply + internal notes | `admin/class-woochat-conversation.php`; `page-conversation.php`; `woochat-admin.js:540-900` | i18n | untested |
| Agent assignment | route 14; `db.php:919`; `partials/agent-assignment.php` | create agent user | untested |
| Agent presence / online state | `toast.php:56`; `db.php:466`; `agents.php:109-164`; `public.php:337-355` | tri-state manual status; TZ; unify public vs REST logic (§9.7, §9.14) | untested |
| Unread badges (customer dot, admin tab title, sidebar) | `woochat-widget.js:1756-1776`; `woochat-heartbeat.js`; `admin.php:58-71` | gate heartbeat; verify interval | untested |
| Toasts for new chats | `toast.php:51-134`; `woochat-heartbeat.js:100-120` | i18n `'New message'` | untested |
| Order history sidebar (authorised) | `conversation.php:56-64`; `partials/order-sidebar.php` | none (verify with orders #34/#35 and a logged-in customer) | untested |
| Order suggestion + confirmation card | `db.php:955-1003`; `woochat-admin.js:956-1000` | scope + Arabic regex + metadata persistence (§9.6) | untested |
| Quick replies | route 16; `db.php:942` (read-only) | seed + client fetch or hide (§9.10) | untested |
| Business hours | `agents.php:131-146`; settings UI | TZ + tri-state + local weekday | untested |
| Conditional display | `public.php:216-271` | add `exclude_page_ids` UI or CLI seed | untested |
| Rebranding (colour, title, avatar, greetings) | settings only | consumers (§9.8) + filter for nabta-core | untested |
| Arabic UI (widget + admin) | `woochat-ar.po` 23/24 of 24; `.mo` empty | full POT/PO/MO regeneration | untested |
| Email: unanswered/offline alerts | none | minimal `wp_mail` (P1-9) | untested |
| Browser push | route 17; `push.php`; SW | deferred | untested |
| Cleanup cron / digest / never-delete | none (columns only) | deferred | untested |
| GDPR exporter/eraser, CSV | none | deferred / P2 thin | untested |
| AI assist / auto-reply | stubs | deferred | untested |
| WhatsApp / Telegram | enum only | deferred | untested |
| Uninstall cleanliness | `uninstall.php`; `db.php:132` | verify no leftovers (`woochat_vapid_public_key` not deleted) | untested |

---

## 13. Appendix — commands and artefacts produced

- Zip comparison script: `D:\local-sites\store-demo-1\tools\compare-woochat-zip.py` (usage in §2).
- Scratch scripts (session temp, not part of the project): `po-stats.py`, `php-lint.sh`; full uncommitted diff saved as `woochat-uncommitted.diff` in the session scratchpad.
- PHPCS invocation that works with the Local PHP binary: §5.
- `php -l` loop: 42 files OK, PHP 8.2.29.
- Nothing under `F:\Dev\projects\WooCHAT-plugin` was modified; git was used read-only (`status`, `log`, `diff`, `show`).
