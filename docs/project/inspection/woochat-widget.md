# WooChat customer widget — source inspection

Inspector: WooChat widget source reviewer (نَبْضة takeover). Date: 2026-11-03.
Scope: the customer-facing widget only (`woochat/public/*`, widget JS/CSS, Arabic `.po`), checked against the brief (sections 5, 6, 8, 11), `specs/004-customer-chat-widget/*` and `design/woochat-design-system.md`. The REST controllers were read only where the widget calls them, to verify that the JS and PHP agree on request/response shapes.

Vocabulary: **OBSERVED** = read directly in the file at the cited line. **INFERRED** = consequence derived from observed code; not executed in a browser. Nothing in this report was run against the live site; the plugin is not installed there (see 1.2).

Source root (READ-ONLY): `F:\Dev\projects\WooCHAT-plugin`. All line numbers are 1-based and refer to the working tree as of HEAD `b735778` plus uncommitted changes (`git status` shows modifications to `woochat/api/*`, `woochat/public/class-woochat-public.php` (+19/-?), `woochat/public/assets/js/woochat-widget.js` (+7), `woochat/public/assets/css/woochat-widget.css` (+2), `woochat/public/assets/js/woochat-push-sw.js` (+4)). `woochat.zip` (2026-05-12 22:51) contains byte-identical copies of every `public/` and `languages/` file (sizes match the working tree).

---

## 1. Headline verdict

1. **The widget chrome is complete and reasonably clean, but the data layer is broken in ways that make the core flows non-functional as shipped.** The JS was written against the contract in `specs/004-customer-chat-widget/contracts/widget-api.md`; the REST controllers in `woochat/api/` implement a different, older shape (`{success, data:{...}}` with `chat_history`, no `messages`, no `since`, no `last_read_message_id`, no `unread_count` on status). The JS partially adapted (`data.data`), but the remaining mismatches mean: existing conversations never load into the thread on first open; message/status polling never starts on the first open of a page; logged-in customers cannot start a chat at all; read receipts never render; the guest name/email is never saved; the rating is never sent; the push subscription always 404s; the "Retry" button in the error view does nothing. Details with line numbers in section 4.
2. **Arabic is 0 % covered for the widget.** `woochat-ar.po` contains 24 real msgids (REST error strings and system-message texts), 23 translated; none of the 34 `esc_html__()` strings in `public/class-woochat-public.php` are in the POT or the PO. `woochat-ar.mo` (173 bytes) is a plain-text placeholder comment, not a compiled catalog, so even the 23 existing translations are not active at runtime.
3. **RTL is only partly correct.** Position/badge/panel/header flip correctly. The message-alignment overrides *un-mirror* the thread (customer bubbles stay on the right in RTL) while flipping the bubble "tail" radii, so the tail ends up on the inner side. The input bar is also un-mirrored (`row-reverse`). Several server-rendered guest-prompt classes have no RTL rule (they do not need one, flex auto-mirrors) and one RTL rule targets a class that is never rendered.
4. **Bundle budgets pass comfortably**: JS 69,911 B raw / 13,529 B gzip (limit 30 KB gzip); CSS 24,326 B / 3,609 B gzip (limit 15 KB gzip); RTL CSS 2,372 B / 577 B; SW 1,136 B / 569 B. No runtime dependencies (vanilla DOM + XHR).
5. **XSS posture is good** (everything is `textContent`/`createElement`; no `innerHTML` with data), but the server double-escapes with `esc_html()` and the client renders with `textContent`, so any `&`, `'`, `"`, `<`, `>` in a message or in a localized string will display as a literal entity (`We&#039;re online`). This is a visible defect, not a security one.
6. **UI quality:** generic indigo/slate "SaaS support widget" look. It is structurally polished (tokens, BEM, focus rings, reduced motion) but will clash with the نَبْضة green/lime palette and must be re-skinned via the `--woochat-*` custom properties. The admin "brand color" setting exists in the settings registry but is not wired to the widget. Sizes, z-index, bubble offsets and font sizes are hardcoded (not tokens). Section 9 lists every hook available.
7. **Collision with the theme:** the theme's cart toast `.nabta-cart-feedback` is `position:fixed; bottom:24px; left:24px; z-index:9999` (`themes/nabta-demo/upgrade.css:42`). In RTL the widget bubble is `bottom:24px; left:24px` at z-index 999999 (`woochat-widget-rtl.css:1-4`, `woochat-widget.css:38-41`). The bubble will sit on top of the cart-feedback toast.

### 1.2 Installation state (OBSERVED)

`D:\local-sites\store-demo-1\app\public\wp-content\plugins\` contains only `index.php`, `ti-woocommerce-wishlist`, `woocommerce`. **There is no `woochat` directory**, so nothing in this report has been exercised on the demo site. Per CLAUDE.md, work must happen on a copy placed in `wp-content/plugins/woochat`; the source is read-only.

---

## 2. How the widget gets its configuration

### 2.1 Hooks (OBSERVED, `woochat/public/class-woochat-public.php`)

| Hook | Line | Purpose |
|---|---|---|
| `init` → `maybe_serve_service_worker` | 60, 399-441 | Intercepts `GET /woochat-push-sw.js` (path compared via `wp_parse_url(home_url(...))`) and `readfile()`s the SW with `Service-Worker-Allowed: /`. |
| `wp_enqueue_scripts` → `enqueue_public_assets` | 61, 73-109 | Early-returns on `is_admin()` (74) and when `should_display_widget()` is false (78). Enqueues `woochat-widget.css` (82-87), `woochat-widget-rtl.css` only when `is_rtl()` (89-96), `woochat-widget.js` in footer (98-104) with `wp_script_add_data(..., 'defer', true)` (106), then localizes (108). |
| `wp_footer` → `maybe_render_widget` | 62, 449-460 | Re-checks `is_admin()` and `should_display_widget()`, then `WooCHAT_Widget::render_widget()`. |

The class is instantiated unconditionally by `includes/class-woochat.php:146` (`new WooCHAT_Public();`) inside `init()` on `plugins_loaded`. `woochat/public/assets/js/woochat-public.js` (296 B, Phase 3 scaffold) is never enqueued anywhere (grep for `woochat-public`/`woochat_nonce` found no enqueue) — dead file.

### 2.2 `wp_localize_script( 'woochat-widget', 'woochatData', ... )` keys (OBSERVED, lines 150-204)

| Key | Source | Notes |
|---|---|---|
| `restUrl` | `rest_url('woochat/v1/')` | |
| `nonce` | `wp_create_nonce('wp_rest')` | Verified server-side by `woochat_verify_nonce()` → `wp_verify_nonce($n,'wp_rest')` (`includes/class-woochat-helpers.php:92-94`). Works for logged-out users (uid 0). Page caching would serve stale nonces; not an issue on the demo. |
| `guestToken` | `get_guest_token()` (281-316) | `''` for logged-in users. For guests: cookie `woochat_guest_token` → `$_GET['woochat_token']` → **creates a new DB session row on every cookieless page view** (305-313) and calls `setcookie()` (323-330) from inside `wp_enqueue_scripts`, i.e. after `<head>` output has started. INFERRED: works only while PHP output buffering holds the headers; bots/crawlers without cookies will insert one `chat_sessions` row per request. |
| `vapidPublicKey` | `get_option('woochat_vapid_public_key')` only when `features.push_notifications_enabled` | Empty string otherwise. |
| `pushSwUrl` | `home_url('/woochat-push-sw.js')` | |
| `pollInterval` | hardcoded `4000` (156) | Not a setting. |
| `pollingTimeout` | hardcoded `5000` (157) | Also used as the XHR timeout for *every* request including file uploads (JS 1376, 1441). |
| `uploadMaxSize` | `features.file_max_size_mb` × 1024² (128-129), default 5 MB | |
| `allowedTypes` | `features.file_allowed_types` CSV → MIME via a 7-entry map (131-140, 376-388) | Extensions outside `jpg,jpeg,png,gif,pdf,doc,docx` are silently dropped (unknown MIME → not added), e.g. `webp`, `xlsx`, `zip` can never be allowed client-side. |
| `widgetPosition` | `widget.position`, forced to `bottom-left` when `is_rtl()` (120, 124-126) | **Not consumed by the JS or CSS at all** (JS reads it into `WIDGET_POSITION` at line 27 and never uses it; CSS positions purely by `[dir="rtl"]`). The admin position setting therefore has no effect. |
| `initialView` | `resolve_session_state()` (471-519) | Set into state at JS 1734-1736, but `openPanel()` (601-606) always overrides with `'loading'` and the view is re-resolved from the API. Effectively unused. Same for the `data-initial-view` attribute (`class-woochat-widget.php:46`). |
| `agentOnline` | `get_agent_online_status()` (337-355): presence within 60 s OR `availability.manual_status` | Ignores business hours; the REST `/agents/status` endpoint does include business hours (`api/class-woochat-rest-agents.php:122-146`). INFERRED: initial render and first poll can disagree for 4 s. |
| `pushNotificationsEnabled` | `features.push_notifications_enabled` (default 0) | |
| `chatRatingEnabled` | `features.chat_rating_enabled` (default 1) | |
| `guestNamePromptEnabled` | `features.guest_prompt_enabled` (default 1) | |
| `strings` (33 keys) | `esc_html__()` with `woochat` domain (166-201); `onlineGreeting`/`offlineMessage` prefer the admin settings `widget.online_greeting` / `widget.offline_message` | `read` is the literal `"✓✓"` (175). `panelTitle` = `'WooChat Support'` (197) → used as the dialog `aria-label` (JS 198) — rebrand point. `poweredBy` is localized but never rendered. |

WP 7.1.4 `WP_Scripts::localize()` (`wp-includes/class-wp-scripts.php:657-665`, OBSERVED) casts top-level scalars to strings and `html_entity_decode`s them, but leaves nested arrays untouched. Consequences (INFERRED): `pollInterval` becomes `"4000"`, `agentOnline` becomes `"1"`/`""` — the JS coercions happen to work; but every value in `strings` keeps its `esc_html` entities, so `"We're online"` arrives as `We&#039;re online` and is rendered literally via `textContent` (JS 273, 277, 693, 697). The two default greetings (167-168) and `weAreOnline`/`weAreOffline` (172-173) all contain an apostrophe.

Settings keys read by the public class all exist in the registry `admin/class-woochat-settings.php:27-66` (`general.plugin_enabled`, `widget.section_enabled`, `widget.position`, `widget.online_greeting`, `widget.offline_message`, `features.*`, `display.show_on`, `display.category_ids`, `display.exclude_page_ids`, `availability.manual_status`). Registry keys that the widget **ignores**: `widget.brand_color`, `widget.title`, `widget.avatar_attachment_id`, `features.read_receipts_enabled`, `features.typing_indicators_enabled`, `features.file_uploads_enabled` (the upload button is always shown; the server rejects with 400 when disabled, `api/class-woochat-rest-messages.php:288-294`, and the JS maps that to the generic "Something went wrong").

### 2.3 Server-rendered markup (OBSERVED, `class-woochat-widget.php`)

`render_widget()` (44-56) prints `<div id="woochat-widget-root" data-initial-view="…" [data-guest-prompt="true"]>` and, when `$show_guest_prompt` (guest + prompt enabled + state `empty_input`, computed at `class-woochat-public.php:145`), the guest form (71-93) with an inline `style="display:none;"` (72; the spec's F-05 bans inline styles). Everything else is built by JS (`renderWidget`, JS 170-212). The research doc's stated decision ("server-side PHP generates the widget HTML container … no client-side DOM generation") is not what was built; the JS builds the whole UI.

---

## 3. Capability matrix

Status legend: **IMPL** works per the code as read · **PARTIAL** exists but materially incomplete · **BROKEN** present but will not work because of a defect found in the code · **MISSING** not implemented · **NV** not verifiable from source.

| Capability | Requirement source | Status | Evidence (file:line) | Notes |
|---|---|---|---|---|
| Launcher injection on all storefront pages | Brief §5 "Presence"; FR-001, FR-003 | IMPL | public.php:61-62, 73-80, 449-460 | Injected via `wp_footer`, assets via `wp_enqueue_scripts`; both guarded by `is_admin()` and `should_display_widget()`. |
| Conditional display rules | Brief §12 s7; FR-001 | IMPL | public.php:216-271 | `display.show_on`: `all` (with `display.exclude_page_ids`, 230-236, matched on `get_the_ID()` so it works on singular pages only), `products` (`is_product()`), `specific_categories` (product pages whose `product_cat` intersects `display.category_ids`). Plugin/widget master toggles 217-225. |
| Position setting consumed | Brief §12 s2 | BROKEN | public.php:120,124-126,160; JS:27 (read, never used); CSS:50-53,119-123; RTL:1-14 | Position is decided solely by `[dir="rtl"]`. The `widget.position` setting is dead. |
| Brand color / title / avatar consumed | Brief §12 s2; design F-03 rationale | MISSING | settings registry admin/class-woochat-settings.php:33,36,37; no reference in public/ | No `wp_add_inline_style` override of `--woochat-accent`. Header has no title or avatar. |
| Online / offline visual state | Brief §5 "Online/offline"; FR-004/005 | PARTIAL | JS:268-277 (header), 648-655 (bubble class), 679-699 (updates); CSS:81-87, 173-195 | Bubble is white with a 1.5 px accent **border** when online vs grey border when offline (CSS 81-87) — not the "brand color bubble / muted grey bubble" the brief describes. Header shows green dot + "We're online" + greeting; offline uses `--woochat-text-400`. Online status is updated by polling `/agents/status` only while the panel is open (see Polling). |
| Business-hours scheduler | Brief §5 | PARTIAL | api/class-woochat-rest-agents.php:122-146; public.php:337-355 | REST honours `availability.business_hours`; the PHP-side initial state does not. The settings registry (admin/class-woochat-settings.php:38-41) has no `availability.business_hours` entry; NV whether the admin UI can set it. |
| Open behaviour: active chat → history → first message | Brief §5 "Widget open behavior"; FR-008/009a | BROKEN | JS:2077-2110 vs api/class-woochat-rest-sessions.php:129-257 | JS expects `d.messages` (2093) and `d.history` (2098). `GET /sessions` never returns `messages` and returns `chat_history` (187) only for logged-in users. Result: an existing conversation resolves to `empty_input` with an empty thread; history list never renders. See 4.1. |
| Loading spinner + 5 s timeout + retry | Spec clarification; FR-008 | BROKEN | JS:2070-2075 (timeout), 465-471 (retry emits `retry-load`) | No listener for `retry-load` anywhere (grep: only line 469). Retry switches to the spinner forever. |
| Guest name/email prompt | Brief §5; FR-018 | BROKEN (client ok, server drops data) | widget.php:71-93; JS:1057-1099, 2101-2107, 1953-1960; api/class-woochat-rest-messages.php:169-357 | Prompt renders and stores name/email in state; first `POST /sessions/{id}/messages` includes `guest_name`/`guest_email` (JS 1956-1959) but `send_message()` never reads those params. Only `POST /sessions` (`create_session`, sessions.php:375-405) accepts them and the widget never calls it. Also: heading text reuses `guestNameLabel` so "Your name" appears twice (JS 1071, 1074); footer input stays usable beneath the prompt. |
| Message thread rendering: customer / agent / system | FR-013 | IMPL | JS:798-900; CSS:300-357 | Customer = accent bubble right, agent = raised bubble left, system = centred pill. Sender names (`sender_name` from API) are not rendered. Timestamps via `toLocaleTimeString` (1155-1161) — locale from the browser, not the site. |
| Order card message | Brief §7 "Order confirmation card flow" | MISSING | JS:815-859 handles only `image`, `file`, else text | No `order_card`/metadata rendering; an order-confirmation message would render as plain text (or empty if content is empty). |
| Sending text (optimistic, retry) | FR-010/011 | PARTIAL | JS:518-537, 1932-1983, 2040-2059 | Works when `session.id` is set. Optimistic bubble with `•••`, failed → "Retry" button. **Logged-in users never get a `session.id` unless an open session already exists** (see 4.3) and `handleSend` bails silently (528-530). Closed session: text is left in the box and nothing happens (531-533). Timeout is 5 s (1376); a slow but successful POST is marked failed → duplicate on retry. |
| File / image upload, client validation | FR-014/015 | PARTIAL | JS:499-515, 547-564, 1704-1725, 1985-2038; CSS:934-976 | Validates size and `file.type ∈ allowedTypes` (1705-1713); no extension check, no `accept` attribute on the input, no `multiple`. Progress is stored in state (2013-2016) but never rendered (the `.woochat-widget__upload-progress` CSS 1008-1021 is unused). Retry of a failed file re-emits with a fake `{name,size,type}` object (2055) → `URL.createObjectURL()` throws (caught by the emitter at 135-140, logged to console) — retry for files is broken. Upload XHR timeout is 5 s (1441). |
| Typing indicator | Brief §5; FR-016 | IMPL (when polling runs) | JS:956-993, 1845-1851; sessions.php:471,497 (`agent_is_typing`) | Key names agree. Depends on status polling, which has the start bug in 4.2. Indicator is appended outside the `role="log"` region (976), so it is not announced. |
| Read receipts | Brief §5; FR-017 | BROKEN | JS:995-1024, 1601, 1853-1855; sessions.php:490-504 | JS reads `d.last_read_message_id`; the status endpoint returns no such key (returns `has_unread`, `agent_is_typing`, `agent_name`, …). Messages do carry `read_at` (messages.php:136) but the JS ignores it. The "Read" label never shows. `aria-label="Read"` is hardcoded English (1021). |
| Unread red dot — localStorage | Brief §5 "Notification dot"; FR-026/027/028 | PARTIAL | JS:668-673, 1754-1777, 2061-2068; CSS:103-117 | Dot shown from `localStorage.woochat_unread` on load; cleared on open. But `unreadCount` is only ever set from `GET /sessions` (2112-2114, on open) and from polls that run only while open (1585-1587 — the messages endpoint has no `unread_count`; 1602 — status endpoint has no `unread_count`, so it is reset to 0 every 4 s). INFERRED: the dot can never appear for an agent reply that arrives while the panel is closed. |
| Unread red dot — server flag | Brief §5 | PARTIAL | sessions.php:140-160, 221-224, 236-237 (`has_unread`, `unread_count`) | Server computes it; the page-load path (`woochatData`) does not include it, and no request is made while closed. Only consumed on open (2118-2120) — where it is immediately cleared. |
| Cross-tab sync | T061b | IMPL | JS:1779-1838 | `storage` events for `woochat_unread` and `woochat_state`. |
| Polling: interval / endpoints | FR-012; research §2 | PARTIAL | JS:1516-1621 | 4 s `setInterval` for `/agents/status` always; `/sessions/{id}/messages?per_page=50` and `/sessions/{id}/status` only if `session.id` exists **at `start()` time**. See 4.2 for the start-order bug. |
| Polling: backoff / inactivity / visibility | research §2 | PARTIAL | JS:1553-1559, 1612-1618 | `document.hidden` sets a flag; intervals keep firing and return early. No error backoff, no inactivity stop, no 429 handling in polls (errors swallowed 1569-1571, 1588-1590, 1607-1609). Polling stops entirely when the panel closes (1738-1744). |
| Polling: request cost | — | — | messages.php:93-96, 141-160; db.php:388-416 | Per 4 s with panel open and session known: 3 requests (agents/status; messages `per_page=50` **full page every time** since `since` is ignored server-side — one `SELECT … LIMIT 50` + one `COUNT(*)` + N `get_userdata`; status: one session read + one count + two transients). ≈ 45 req/min per open widget. |
| Push: permission only on user action? | Brief §5/§11; FR-029 | IMPL (gesture) / aggressive | JS:1626-1651 | `requestPermission()` runs in the `panel-open` handler, i.e. inside the bubble click → user gesture, yes. But it runs on **every** open while permission is `default` (no "asked once" memory), and `subscribe()` re-registers the SW and re-POSTs on every open when granted. |
| Push: subscription registered | FR-030 | BROKEN | JS:1668-1673; api/class-woochat-rest-push.php:61-62, 101-110 | JS posts `{subscription:{endpoint, keys}}`; the endpoint requires `session_id` (`absint(get_param('session_id'))` → 0 → `get_session_by_id(0)` → 404 "Session not found"). Also requires `features.push_notifications_enabled` and a stored VAPID key (`woochat_vapid_public_key` option; NV whether anything generates it). |
| Service worker | FR-030 | IMPL | push-sw.js:10-48; public.php:399-441 | `push` → `showNotification(title,{body,icon,data:url})`; `notificationclick` focuses an exact-URL match or opens the URL. Served from site root with `Service-Worker-Allowed: /` and `Cache-Control: no-cache`. INFERRED: works on Local's nginx because non-existent files fall through to `index.php`. |
| Status display (Open / Pending Close / Closed) | Brief §5/§6; FR-020 | IMPL (when status known) | JS:701-719 (header "— OPEN"), 1163-1222 (status bar), 1857-1867 | Rendered twice (header line + status bar above the thread). Only triggered by `change:session.status`, which does **not** fire when the session object is first set via `set('session', …)` (2091) — so a pre-existing `closed` or `pending_close` session shows no status, no Reopen button, and an enabled input that silently refuses to send. |
| Request close ("Mark as Resolved") | Brief §5/§6; FR-021 | IMPL | JS:1190-1201, 1869-1890; agents.php:307-390; status.php:31-47 | `POST /sessions/{id}/status {status:'pending_close'}`; `open → pending_close` allowed for `both`. System message appended from `res.data.system_message.content`. Note the state machine does **not** allow the customer to leave `pending_close` (status.php:36-39) — only an agent can. |
| Reopen closed chat | Brief §5/§6; FR-022 | IMPL | JS:1202-1214, 1892-1913; status.php:43-45 | `closed → open` allowed for both. From the history list the "Reopen" button (769-779) only mutates local state, it never calls the API. |
| Input disabled when closed | FR-023 | IMPL | JS:1125-1143; CSS:593-596 | Driven by `change:session.status` (same caveat as status display). |
| Rating UI | Brief §5; FR-024/025 | BROKEN (cosmetic only) | JS:1224-1317 | Thumbs up/down render; on click the value is stored in local state and `WoochatAPI.postStatus(session.id,'closed')` is sent (1314) — **the rating value is never transmitted**, and `closed → closed` is an invalid transition (status.php:43-45) so the call 400s silently. No REST endpoint accepts a rating (grep `rating` in `api/`: none). "Once per closed chat" is not persisted (reload → prompt again). |
| History list / new conversation | Brief §5; FR-009a | BROKEN | JS:721-796, 2098-2100; sessions.php:172-179, 187 | Never reached (key mismatch). Even if it were: entries carry `session_id,status,last_message_at,message_count` — no `last_message_preview`; opening an item sets local session only and never fetches that session's messages; guest users never get history (sessions.php:206-243 returns a single `session`). There is no "start a new conversation" affordance anywhere. |
| RTL layout | Brief §5 "RTL"; FR-031; F-06 | PARTIAL | RTL:1-109; public.php:89-96 | See section 5. |
| Strings translatable | FR-032/033; F-07 | PARTIAL | public.php:166-201; JS:1021 ('Read'), 717 ('— '), 869 ('•••') | All UI strings pass through `esc_html__()`; one hardcoded English `aria-label`. But entities are not decoded (2.2) and the catalog does not contain them (section 5.3). |
| Arabic .po coverage | — | 0 % for widget | languages/woochat-ar.po, woochat.pot, woochat-ar.mo | 34 widget strings, 0 in POT/PO. PO: 23/24 translated of a stale POT. `.mo` is a text placeholder. |
| Accessibility | FR-041; F-10 | PARTIAL | see section 6 | Roles/labels present; no focus management, no focus trap, `aria-hidden` on an element that can still receive focus while animating out, hardcoded label. |
| Responsiveness | FR-039 edge case; T062 | PARTIAL | CSS:1029-1062; RTL:75-97 | ≤420 px: near-full-width panel; ≤360 px: full-screen `100vh` panel. `100vh` (not `dvh`) on iOS; bubble covered by the full-screen panel (header close button remains). See section 7 for theme overlap. |
| Bundle size | FR-038/039; SC-006 | IMPL | measured with `gzip -9` | JS 13.5 KB gz, CSS 3.6 KB gz. |
| XSS safety | Principle I | IMPL | JS:823,847,858 (`textContent`); 817 (`img.src` from `esc_url`'d `file_path`); `innerHTML` only as `''` (726, 934, 1306) | No HTML injection path found. Double-escape display bug (2.2, 4.6). |
| Error / offline handling | Edge cases; SC-007; T060/T061 | PARTIAL | JS:13-17, 1378-1411, 2131-2137 | Missing `woochatData` → warn + return. Session load failure → error view (whose Retry is dead). 401/403 → one immediate retry with the **same** nonce, then error view (1386-1394; no nonce refresh, no "please refresh" string). 429 → `retryAfter` parsed from a `Retry-After` header the server never sets (server puts it in the error body as `retry_after_seconds`, messages.php:263-267) and callers ignore it anyway. Network errors during polling are swallowed with no backoff. |

---

## 4. Defects in detail (ordered by impact)

### 4.1 Existing conversations never load; history list never shows (BROKEN)

OBSERVED: `panel-open` handler, JS 2077-2110:

```js
if ( d.messages && d.messages.length ) { … 'active_chat' }
else if ( d.history && d.history.length ) { … 'history_list' }
else if ( GUEST_PROMPT_ENABLED … ) { … 'empty_input' + prompt }
else { 'empty_input' }
```

OBSERVED: `GET /sessions` (`api/class-woochat-rest-sessions.php:129-257`) returns `data.session`, `data.has_unread`, `data.unread_count`, `data.agent_online`, and for logged-in users `data.chat_history` (187). It never returns `messages` or `history`.

INFERRED: every open resolves to `empty_input`. The thread is only populated later by `pollMessages()` (full `per_page=50` fetch because `lastId` is null, 1578-1581) — and that poll does not start on the first open (4.2). Even when it does run, `WooCHAT_DB::get_messages_by_session` orders `created_at DESC` (`includes/class-woochat-db.php:397`) and nothing reverses it, so the thread renders newest-first and `scrollToBottom()` lands on the oldest message.

### 4.2 Message/status polling does not start on the first open (BROKEN)

OBSERVED order inside `openPanel()` (601-606): `set('isOpen', true)` → listener at 1738-1744 calls `WoochatPolling.start()` → `start()` reads `WoochatState.get('session')` (1527) which is still `null` (the session is only set at 2091 after the async `fetchSession()` resolves) → only `agentInterval` is created (1525). There is no `change:session` listener and nothing restarts polling after the session arrives (grep confirms). INFERRED: on a fresh page load, the first open polls only `/agents/status`; messages, typing, read state and status changes are never fetched until the user closes and reopens the panel. After a close/reopen, `start()` sees the session and all three intervals run.

### 4.3 Logged-in customers cannot start a chat (BROKEN)

OBSERVED: `get_guest_token()` returns `''` for logged-in users (282-284) and no session is pre-created. `GET /sessions` for a logged-in user without an active session returns no `session` (183-203). JS builds `session.id = d.session_id || d.session && d.session.id || null` (2085) → `null`. `handleSend()` returns when `!session.id` (527-530); so does `send-message` (1933-1936) and `onFileSelect` (558-561). The REST layer does offer `POST /sessions/messages` without an id (messages.php:42-50, 195-226) which would create a session, but the widget never calls it. INFERRED: a logged-in customer with no open session sees an input that swallows Enter and does nothing. Guests are unaffected only because PHP pre-creates a session row per cookieless visitor (2.2).

### 4.4 Rating, guest identity and push subscription never reach the server (BROKEN)

- Rating: JS 1294-1317 — value stays client-side; `postStatus(id,'closed')` sent instead; `closed→closed` invalid (status.php:43-45). No rating endpoint exists.
- Guest name/email: JS 1953-1960 adds `guest_name`/`guest_email` to the first message POST; `send_message()` (messages.php:169-357) reads only `content`, `type`, files.
- Push: JS 1668-1673 omits `session_id`; push.php:61, 101-110 requires it → 404. VAPID key must also exist in option `woochat_vapid_public_key` (public.php:362-368); NV whether it is ever generated.

### 4.5 Dead controls

- Error view "Retry" (JS 465-471) emits `retry-load` with no listener.
- History item "Reopen" (769-779) and item click (782-785) set local state only; no fetch, no API call.
- `widgetPosition`, `initialView`, `data-initial-view`, `WIDGET_POSITION` — read, never used.
- `upload.uploadProgress` state (2013-2016) never rendered.
- `.woochat-widget__guest-field/-label/-input/-actions/-btn` CSS (659-738) targets classes the server never emits; the real classes are `__guest-prompt-*` (widget.php:72-88, CSS 740-821). The RTL rule for `__guest-actions` (RTL:61-63) therefore matches nothing.
- `.woochat-widget__empty-icon`, `__error-icon` CSS (522-526, 544-548) — no such elements are created.

### 4.6 Visible escaping defect (double-escape)

OBSERVED: server escapes message `content`/`file_name` with `esc_html()` (messages.php:132-134, 315-317); client renders with `textContent` (JS 823, 847, 858). Localized strings go through `esc_html__()` (public.php:167-200) and are nested under `strings`, which `wp_localize_script` does not entity-decode (class-wp-scripts.php:657-665). INFERRED: `'`→`&#039;`, `&`→`&amp;`, `"`→`&quot;`, `<`/`>` → `&lt;`/`&gt;` are displayed literally in bubbles, the header greeting and the online/offline label. Arabic letters are unaffected; punctuation and any admin-entered greeting containing `&`/quotes are. Fix on the plugin copy: either stop escaping in the REST layer (client already escapes by construction) or decode on the client.

### 4.7 Smaller defects

- `set('session', …)` (2091) does not emit `change:session.status`; pre-existing `closed`/`pending_close` sessions therefore render with no status bar, no Reopen button, enabled input (1125-1143 never called). `handleSend` then silently refuses (531-533).
- `pollSessionStatus` sets `unreadCount` to `d.unread_count || 0` every 4 s (1602) — the key does not exist on that endpoint, so any unread state is wiped while open (harmless now, wrong once 4.1 is fixed).
- `pollAgentStatus` ignores `greeting`/`offline_message` returned by `/agents/status` (agents.php:156-157) — only the page-load strings are used.
- Status label prefix `'— '` (717) and `text-transform: uppercase; letter-spacing` (CSS 206-207, 492-493, 894-895) — meaningless for Arabic, harmless.
- Timestamps/dates use browser locale (`toLocaleTimeString([], …)`, 1160; `toLocaleDateString()`, 755) → on an Arabic-locale browser, Arabic-Indic digits; on an English browser, Western digits. Not tied to the site locale.
- Inline styles set by JS: 689 (status dot background), 824 (`marginTop`), 874-878 (retry button), 1039/1043/1053 (`display`), 1109 (sentinel height), 509 (file input) — F-05 says "no inline styles except dynamic JS-set values"; 874-878 are static styling and belong in CSS.
- `bubble.setAttribute('role','button')` on a `<button>` (175-177) is redundant.
- `@media (prefers-reduced-motion)` block uses `!important` four times in each CSS file (CSS 1069-1072, RTL 104-107) — mandated by F-11 but contradicts F-02 "no `!important`". Noted, not a problem.
- `widget.setAttribute('aria-hidden','false')` on the wrapper (173) is noise.
- Cookie: `setcookie()` in `wp_enqueue_scripts` (329) — runs after output starts; relies on output buffering. Guest session row created per cookieless request (305-313).
- `allowedTypes` MIME map (376-388) cannot express any type beyond 7 extensions.

---

## 5. RTL and Arabic

### 5.1 RTL mechanics (OBSERVED)

`woochat-widget-rtl.css` is enqueued only when `is_rtl()` (public.php:89-96) and all its selectors are `[dir="rtl"] …`. The theme forces `lang="ar" dir="rtl"` via a `language_attributes` filter (`themes/nabta-demo/functions.php:32`) and `header.php:1` calls `language_attributes()`, so the selectors will match on the demo site.

### 5.2 Directional-property audit (OBSERVED LTR rule → RTL override)

| LTR rule (woochat-widget.css) | RTL override (woochat-widget-rtl.css) | Assessment |
|---|---|---|
| `__bubble right:24px` (53) | `right:auto; left:24px` (1-4) | Correct. |
| `__bubble-badge right:-2px` (106) | `right:auto; left:-2px` (6-9) | Correct (badge on the outer corner). |
| `__panel right:24px` (122) | `right:auto; left:24px` (11-14) | Correct. |
| `__header-accent left:0; border-radius 0 full full 0` (157, 162) | `left:auto; right:0; border-radius full 0 0 full` (16-20) | Correct. |
| `__header-info margin-left:16px` (167) | `margin-left:0; margin-right:16px` (22-25) | Correct. |
| `__message--customer align-self:flex-end` (318) / `--agent flex-start` (322) | customer → `flex-start`, agent → `flex-end` (27-33) | In a column flexbox under `dir=rtl`, `flex-start` on the cross axis is the **right** edge. The override therefore keeps customer bubbles on the right and agent on the left — the LTR arrangement, not a mirror. (Without the override the layout would have mirrored automatically.) Debatable; many Arabic chat UIs mirror (own messages on the left). |
| customer bubble `border-bottom-right-radius: sm` (341) / agent `border-bottom-left-radius: sm` (348) | customer: `bottom-right: lg; bottom-left: sm` (35-38); agent: `bottom-left: lg; bottom-right: sm` (40-43) | INFERRED mismatch: the "tail" corner is flipped to the inner side while the bubble itself was *not* mirrored (row above). Either mirror both or neither. |
| customer `__message-meta justify-content:flex-end` (369) | customer `flex-start`, agent `flex-end` (45-51) | Consistent with the un-mirrored bubbles (meta sits on the right for customer). |
| `__history-meta align-items:flex-end` (477) | `flex-start` (53-55) | Un-mirrors (keeps right). Consistent with above. |
| `__input-area` (DOM order: textarea, upload, send) (583-591) | `flex-direction: row-reverse` (57-59) | In RTL, a plain `row` already places the textarea on the right and the send button on the left (mirrored). `row-reverse` restores the LTR arrangement (textarea left, send right). Un-mirrored on purpose; unusual for Arabic. |
| `__new-messages left:50%; translateX(-50%)` (981-982, 1000) | `left:auto; right:50%; translateX(50%)` (65-73) | Equivalent; harmless. |
| `__message--system text-align:center` (356) | — | None needed. |
| `__empty-state`, `__error-state text-align:center` | — | None needed. |
| `__guest-prompt-actions` (777-781) | — (RTL has `__guest-actions` 61-63, a class never rendered) | Flex auto-mirrors; the RTL rule is dead. |
| `__status-bar justify-content:space-between` (887) | — | Auto. |
| `__file-attachment` gap/flex (934-943) | — | Auto. |
| `@media ≤420px panel right/left:16px` (1032-1033) | duplicated (75-85) | Fine. |
| `@media ≤360px panel right/left:0` (1049-1050) | duplicated (87-97) | Fine. |
| `textarea` direction | — | Inherits `dir=rtl` from `<html>`; placeholder and caret will be RTL. No `dir="auto"` on bubbles, so a Latin-script message in an RTL site is right-aligned with RTL punctuation order. Consider `dir="auto"` on `.woochat-widget__message-bubble`. |

Verdict: positioning is right; thread/input mirroring is a deliberate-looking but inconsistent "keep LTR arrangement" choice with one visual bug (tail corners). Workable, but should be decided explicitly in the re-skin.

### 5.3 Arabic catalog (OBSERVED)

- `languages/woochat.pot`: 24 msgids (+ header). All are REST error strings or system-event texts from `includes/`/`api/`. Zero strings from `public/` or `admin/`. POT dated 2026-05-10; widget strings were added 2026-05-12.
- `languages/woochat-ar.po`: same 24 msgids; 23 translated, 1 empty (`"WooCHAT — Live Support"`). No fuzzy entries. Coverage **of the POT**: 23/24 = 95.8 %. Coverage **of the widget's 34 translatable strings** (public.php 167-200 = 33, plus 430): **0/34 = 0 %**. Coverage of everything in the plugin: NV without regenerating the POT, but certainly far below 50 %.
- `languages/woochat-ar.mo` (173 B): plain text `# This is a placeholder .mo file for the Arabic translation. # It will be compiled from woochat-ar.po in Phase 7. …` — not a valid MO binary. INFERRED: `load_plugin_textdomain()` (`includes/class-woochat-i18n.php:22-28`) loads nothing; at runtime every string, including the 23 translated system messages (e.g. `"طلب العميل إغلاق هذه المحادثة."`), is served in English.
- Loader: `load_plugin_textdomain('woochat', false, dirname(WOOCHAT_PLUGIN_BASENAME).'/languages/')` on `plugins_loaded` (via `WooCHAT::set_locale()`); standard. Translation calls in the widget path happen at `wp_enqueue_scripts`, i.e. after `init`, so no WP 6.7+ "just-in-time" notice is expected from the widget.
- System messages are translated **at creation time** and stored in `chat_messages.content` (`includes/class-woochat-status.php:141` returns `$system_content` built with `__()`), so once the `.mo` is compiled, new system messages will be Arabic but historical rows stay English.

What is needed for Arabic: regenerate POT (`wp i18n make-pot`), translate ~34 widget + N admin strings, compile `.mo` (`wp i18n make-mo` or `msgfmt`), and decode entities (4.6). Additionally the admin-entered `widget.online_greeting`/`widget.offline_message` can be typed in Arabic directly and bypass the catalog.

---

## 6. Accessibility (OBSERVED unless marked)

| Area | Finding | Evidence |
|---|---|---|
| Bubble | `<button type="button">` with `aria-label` (open/close strings), `aria-expanded` toggled, Enter/Space handled (redundant: native button already does), `:focus-visible` outline 2 px accent | JS 175-180, 594-599, 614-646; CSS 76-79 |
| Panel | `role="dialog"`, `aria-label="WooChat Support"`, `aria-hidden` toggled; **no `aria-modal`, no focus move into the panel on open, no focus return to the bubble on close, no focus trap**; Escape handled on `document` (473-477) | JS 195-199, 601-612 |
| Close button | `aria-label`, focus ring | JS 287-290; CSS 246-249 |
| Messages | `role="log" aria-live="polite" aria-label` | JS 336-340 |
| Typing indicator | appended **outside** the log (to `views.active_chat`), no live region → not announced | JS 976 |
| Status | header chat-status span has `aria-live="polite"`; online/offline status text has none (F-10 asks for it) | JS 279-281, 267-273 |
| Input | `<textarea aria-label placeholder rows=1>`; Enter sends, Shift+Enter newline; auto-resize to 120 px | JS 393-397, 481-489 |
| Upload / send buttons | `aria-label`s, focus rings, 32×32 px (below the 44 px touch target the design doc implies for rating buttons) | JS 399-402, 419-422; CSS 618-636 |
| History items | `<div role="button" tabindex="0">` with Enter/Space | JS 729-732, 787-792 |
| Rating | buttons with `aria-label` "Good"/"Needs work", 44×44 px | JS 1249-1252, 1268-1271; CSS 843-860 |
| Read receipt | `aria-label="Read"` hardcoded English | JS 1021 |
| Reduced motion | `prefers-reduced-motion` block in both files; spinner (`woochat-spin`), message entrance, typing bounce, bubble hover scale, panel transform all covered | CSS 1064-1074; RTL 99-109 |
| Colour contrast | Tokens are the design system's; `--woochat-text-400 #94A3B8` on white is ≈ 2.9:1 and is used for meta text, timestamps, offline status, placeholder (CSS 182-184, 360-361, 373-375, 614-616) → below AA for 11-12 px text. INFERRED from the hex values. |
| `outline: none` | set on bubble, close, buttons, input (CSS 66, 236, 565, 609, 632, 686, 712, 767, 794, 857, 921, 992) — each has a `:focus-visible` replacement except the `textarea` (609) and the guest-prompt inputs (which use `:focus` border/box-shadow, 691-694, 772-775). Acceptable. |

---

## 7. Responsiveness and overlap with the store

OBSERVED CSS: desktop panel 380×600 px, `max-height: calc(100vh - 108px)`, anchored `bottom:84px; right:24px` (119-125). ≤420 px: `width: calc(100vw - 32px); height: calc(100vh - 96px); bottom:80px; left/right:16px` (1029-1038) and bubble at 16 px (1040-1043). ≤360 px: `top:0; bottom:0; height:100vh; width:100vw; border-radius:0; border:none` (1046-1056); bubble `bottom: max(16px, env(safe-area-inset-bottom))` (1059).

INFERRED:
- The 360 px breakpoint is narrow; most phones (375-430 px) get the "≤420" layout where the panel occupies `100vh - 96px` and leaves the bubble exposed below it. Fine.
- `100vh` on iOS Safari includes the collapsed toolbar area → the footer input can sit under the browser chrome in the ≤360 layout; `100dvh` would fix it. In the ≤420 layout the on-screen keyboard shrinks the visual viewport but not `100vh`, so the input may be pushed off-screen when focused (classic fixed-panel issue; NV without a device).
- No `padding-bottom: env(safe-area-inset-bottom)` on the panel/footer itself (only the bubble uses the inset) → the input can touch the iPhone home indicator in the full-screen layout.
- Overlap with the theme: `.nabta-cart-feedback` (toast after add-to-cart) is `fixed; bottom:24px; left:24px; z-index:9999` (`themes/nabta-demo/upgrade.css:42`). The RTL bubble is at the same coordinates with z-index 999999 → the bubble will cover the toast's left end (where its close button or link may be). The widget root is above the WP admin bar (99999) and above everything in the theme (max z-index seen in theme CSS: 9999). No sticky checkout/add-to-cart bar was found in the theme CSS (`grep` for `position: fixed/sticky` in `themes/nabta-demo/*.css` returned only `.nabta-cart-feedback`, `.skip-link` and the product `.onsale` badge), so the checkout "Place order" button is not covered by the widget unless the page is shorter than the viewport and the button sits in the bottom-left 72 px. The theme inspector should confirm on `/checkout/` at 390 px width.
- `#woochat-widget-root` is `position:fixed; z-index:999999` with no size (CSS 38-41) — harmless.

---

## 8. Polling, cost and lifecycle (summary of OBSERVED behaviour)

- Closed panel: **0 requests** (polling starts on `isOpen=true`, stops on false; JS 1738-1744). The brief's "dot updates from polling" cannot happen while closed.
- Open panel, first open after page load: 1 request / 4 s (`GET agents/status`), see 4.2.
- Open panel after a close/reopen with a known session: 3 requests / 4 s = 45/min. The messages request always carries `per_page=50` and `since=<lastId>` (1421-1427); the server ignores `since` (`woochat_parse_pagination` reads only `page`/`per_page`, helpers.php:102-122), so each poll returns the newest 50 rows (dedup by id on the client, 1915-1930).
- Each request: XHR, 5 s timeout, headers `Content-Type: application/json`, `X-WP-Nonce`, `X-Woochat-Session` (guest only; 1353-1362) — the server copies the header into `session_token` via `rest_pre_dispatch` (`api/class-woochat-rest-controller.php:41-52`).
- Visibility: `document.hidden` only sets a flag; timers keep running (1553-1559, 1612-1618). No inactivity timeout, no exponential backoff, no jitter, no `AbortController`.
- Typing from the customer side is never sent (there is a `postTyping` wrapper, 1483-1485, but no caller), so agents never see "customer is typing".
- `POST /sessions/{id}/read` is sent once on open when the thread has a last message id (2122-2129) — with 4.1 unfixed the thread is empty at that point so it is never sent.

---

## 9. UI quality assessment and theming hooks

### 9.1 What it looks like (INFERRED from CSS/JS; not rendered)

- 48 px white circular launcher with a 1.5 px border that turns accent-coloured when online, indigo outline chat icon, `--woochat-shadow-float`, hover scale 1.05. Red 12 px dot top-right/-left.
- 380×600 panel, 16 px radius, 1 px border, large soft shadow; opens with a 250 ms translate/scale fade (`--woochat-duration-smooth`, `--woochat-ease-default`).
- Header: white, 3 px accent bar on the leading edge, three stacked text lines (green-dot "We're online" 12 px 600, greeting 13 px grey, "— OPEN" 11 px uppercase). No title, no avatar, no brand mark.
- Thread: 14 px bubbles, accent-filled customer bubbles (white text), raised-grey agent bubbles with border, centred grey system pills, 11 px meta line with time. Typing dots. "New messages" accent pill floating at the bottom.
- Status bar (raised grey strip, uppercase label + outlined action button) above the thread. Rating block (two 44 px round buttons) below the thread.
- Footer: rounded raised input well with paperclip and accent paper-plane icons.
- Empty state: a single grey line reading the input placeholder text ("Message...") — thin.
- Font: `font-family: inherit` (CSS 44) → will pick up the theme's Arabic font. Base 14 px.

Judgement: structurally polished and consistent (tokens, BEM, motion, focus states), but visually generic and tuned for an indigo SaaS palette on a white page. On نَبْضة (green/lime, custom Arabic type) it will read as a foreign component unless re-skinned. The uppercase/letter-spacing micro-labels and the three-line header are the weakest pieces for Arabic; the launcher's white-with-border treatment is low-presence on light backgrounds (the brief asked for a brand-coloured bubble).

**Recommendation: re-skin via token overrides, not a rewrite of the CSS.** Everything colour/shadow/radius/motion related is tokenised, so a single `:root { --woochat-accent: var(--store-green); … }` block (via `wp_add_inline_style('woochat-widget', …)` in the plugin copy, which the design doc explicitly allows, or from the theme) gets 80 % of the way. The remaining 20 % (sizes, header composition, launcher fill, RTL mirroring decision, status-bar duplication, empty state) needs targeted CSS/JS edits in the copy. The functional defects in section 4 are the real blocker, not the skin.

### 9.2 CSS custom properties defined (OBSERVED, `woochat-widget.css:1-36`)

Brand: `--woochat-accent`, `--woochat-accent-hover`, `--woochat-accent-light`, `--woochat-accent-subtle`
Semantic: `--woochat-success`, `--woochat-warning`, `--woochat-danger`, `--woochat-ai`
Text: `--woochat-text-900`, `-700`, `-600`, `-500`, `-400`, `-300`
Borders: `--woochat-border`, `--woochat-border-subtle`, `--woochat-border-strong`
Surfaces: `--woochat-surface`, `--woochat-surface-raised`, `--woochat-page-bg`
Shadows: `--woochat-shadow-raise`, `--woochat-shadow-float`, `--woochat-shadow-lift`, `--woochat-shadow-widget`
Radii: `--woochat-radius-sm` (6), `-md` (8), `-lg` (12), `-xl` (16), `-full`
Motion: `--woochat-duration-fast` (120 ms), `-normal` (180 ms), `-smooth` (250 ms), `--woochat-ease-default`, `--woochat-ease-spring`

Where each matters for a re-skin: launcher border/icon = `--woochat-accent`; customer bubble bg = `--woochat-accent`, text = `--woochat-surface`; agent bubble = `--woochat-surface-raised` + `--woochat-border`; header accent bar = `--woochat-accent`; online dot/label = `--woochat-success`; offline = `--woochat-text-400`; dot badge = `--woochat-danger`; panel bg = `--woochat-surface`; send icon = `--woochat-accent`; focus rings = `--woochat-accent`; new-messages pill = `--woochat-accent`.

### 9.3 Not tokenised (must be edited directly)

Bubble size 48 px and offsets 24/16 px (50-55, 1040-1043, 1058-1061); panel 380×600 and `bottom: 84px` (119-125); z-index 999999 (40); all font sizes (11-14 px) and weights; paddings/gaps; icon sizes; `max-width: 80%` of bubbles (302); image preview 200×150 (971-976); `text-transform: uppercase; letter-spacing` (206-207, 492-493, 894-895); status/badge colours for `pending_close` (`--woochat-warning` on white text, 501-504); `box-shadow: 0 0 0 3px var(--woochat-accent-light)` focus (693, 774); spinner 32 px / 3 px (275-282); the typing-dot animation timing (`1.4s ease-in-out`, 404) and spinner (`1s linear`, 281) are not token durations.

### 9.4 Other theming/rebrand hooks

- All classes are `.woochat-widget__*` BEM; the root is `#woochat-widget-root`.
- Strings: `woochatData.strings.panelTitle` (`'WooChat Support'`) and `poweredBy` are the only product-name strings in the widget path; `panelTitle` is also the dialog's `aria-label`. Translate/replace via the catalog or a `gettext` filter on the copy.
- Icons are inline SVG built in JS (chat, close, paperclip, send, file, thumbs) — swapping them means editing `createChatIcon()` etc. (JS 214-255, 404-443, 831-841, 1253-1282).
- `font-family: inherit` already picks up the theme font.
- No dark-mode tokens; no `prefers-color-scheme` block.

---

## 10. Bundle and dependency facts (OBSERVED, `gzip -9`)

| File | Raw bytes | Gzip bytes | Notes |
|---|---|---|---|
| `public/assets/js/woochat-widget.js` | 69,911 | 13,529 | 2,145 lines, single IIFE, ES5-style with Promise/`Object.assign`/`findIndex`/`String.repeat`/`IntersectionObserver`/`Element.replaceWith`/`URL.createObjectURL`; no polyfills; no jQuery/frameworks. |
| `public/assets/js/woochat-push-sw.js` | 1,136 | 569 | Served from site root by PHP. |
| `public/assets/js/woochat-public.js` | 296 | 262 | Dead (not enqueued). |
| `public/assets/css/woochat-widget.css` | 24,326 | 3,609 | 1,074 lines. |
| `public/assets/css/woochat-widget-rtl.css` | 2,372 | 577 | 109 lines. |

Enqueue: CSS normal in `<head>`; JS in footer with `defer`; versioned with `WOOCHAT_VERSION` (`1.0.1`, `woochat.php:19`). No external fonts, no CDN.

---

## 11. Spec-vs-implementation discrepancies worth knowing during the takeover

- The spec's contract (`contracts/widget-api.md`) documents flat responses (`{session, history, unread_count, agent_online}`, `since` param, `last_read_message_id`, `POST /sessions/{id}/status` with rating metadata, errors as `{error, message}`); the API implements `{success, data}` envelopes and none of the extra fields. `tasks.md` marks T015-T061b as done; the mismatches above show T015/T023/T026/T041/T042/T044/T045/T055/T058 were only done on one side.
- `research.md §3` promises a `localStorage` fallback for the guest token; the JS never reads or writes `woochat_guest_token` in localStorage.
- Brief §8: "Token is generated on first message" — actually generated on first page view (public.php:305-313).
- Brief §5: "customer sees when their message was read" — unimplemented end-to-end (4.4/matrix).
- Brief §11: "Notification permission is requested the first time the customer opens the widget" — requested on every open until decided.

---

## 12. Recommended order of work on the plugin copy (`wp-content/plugins/woochat`)

1. Install the copy, activate, confirm tables and that the widget renders at all; then fix the data layer in this order: (a) make `GET /sessions` return `messages` (ascending) and `history`, or change the JS resolver to use `chat_history` and fetch messages after the session is set; (b) restart polling on `change:session` (or start it after `fetchSession` resolves); (c) create a session for logged-in users (call `POST /sessions` or `POST /sessions/messages` on first send); (d) emit `change:session.status` after setting the session; (e) add `since` support server-side; (f) stop escaping in REST responses or decode on the client; (g) wire `retry-load`.
2. Then the secondary features: read receipts from `read_at`, push `session_id`, rating endpoint, guest name/email on `send_message`, "asked once" memory for the permission prompt, unread polling while closed (or at least `has_unread` in `woochatData`).
3. Arabic: regenerate POT, translate, compile `.mo`; decide RTL mirroring; add `dir="auto"` on bubbles; fix the tail radii.
4. Re-skin: token override block mapped to the نَبْضة palette; brand-filled launcher; header with title/avatar; drop uppercase labels; remove the duplicated status line; fix the cart-toast collision (move the toast up or the bubble to `bottom-right` in RTL, or raise the toast's z-index); `100dvh` + safe-area padding.
5. Keep `woochat-public.js` out of the build; strip `poweredBy`/`panelTitle` product names.

---

## Appendix A — Files read

- `F:\Dev\projects\WooCHAT-plugin\woochat-project-brief.md` §5, §6, §8, §11 (+ §12 s2/s7, Phase 4 deliverables)
- `F:\Dev\projects\WooCHAT-plugin\specs\004-customer-chat-widget\{spec,plan,research,data-model,quickstart,tasks}.md`, `contracts\widget-api.md`, `checklists\requirements.md`
- `F:\Dev\projects\WooCHAT-plugin\design\woochat-design-system.md`
- `F:\Dev\projects\WooCHAT-plugin\woochat\public\class-woochat-public.php`, `class-woochat-widget.php`
- `F:\Dev\projects\WooCHAT-plugin\woochat\public\assets\js\woochat-widget.js`, `woochat-push-sw.js`, `woochat-public.js`
- `F:\Dev\projects\WooCHAT-plugin\woochat\public\assets\css\woochat-widget.css`, `woochat-widget-rtl.css`
- `F:\Dev\projects\WooCHAT-plugin\woochat\languages\woochat-ar.po`, `woochat.pot`, `woochat-ar.mo`
- Cross-checked (read-only): `woochat\api\class-woochat-rest-{sessions,messages,agents,push,typing,controller}.php`, `woochat\includes\class-woochat-{helpers,session,status,message,i18n,db}.php` (targeted lines), `woochat\admin\class-woochat-settings.php:27-66`, `woochat\includes\class-woochat.php:100-160`, `woochat\woochat.php`
- Site: `wp-includes\class-wp-scripts.php` (localize), `wp-content\themes\nabta-demo\{header.php,functions.php,upgrade.css}` (grep only), `wp-content\plugins\` listing
