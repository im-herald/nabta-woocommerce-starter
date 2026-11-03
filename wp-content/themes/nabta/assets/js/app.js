/* Nabta storefront core: drawers, header search typeahead, mega menu, quantity steppers, mini-cart, toasts, countdowns, hero slider. */
(function () {
	'use strict';
	var cfg = window.nabtaConfig || { i18n: {} };
	var i18n = cfg.i18n || {};
	var $ = window.jQuery;
	var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var qs = function (s, r) { return (r || document).querySelector(s); };
	var qsa = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };

	/* ---------- Toast ---------- */
	var toastRegion = qs('#nabta-toast');
	function toast(text, opts) {
		if (!toastRegion) { return; }
		opts = opts || {};
		var el = document.createElement('div');
		el.className = 'toast' + (opts.type === 'error' ? ' toast--error' : '');
		var icon = opts.type === 'error' ? 'i-alert' : 'i-check-circle';
		el.innerHTML = '<svg class="icon" aria-hidden="true"><use href="#' + icon + '"></use></svg><span class="toast__text"></span>' +
			(opts.actionText && opts.actionHref ? '<a class="toast__action" href="' + opts.actionHref + '"></a>' : '') +
			'<button type="button" class="toast__close" aria-label="×"><svg class="icon" aria-hidden="true" width="16" height="16"><use href="#i-close"></use></svg></button>';
		el.querySelector('.toast__text').textContent = text;
		if (opts.actionText && opts.actionHref) { el.querySelector('.toast__action').textContent = opts.actionText; }
		var remove = function () { el.classList.add('is-leaving'); setTimeout(function () { el.remove(); }, reduced ? 0 : 220); };
		el.querySelector('.toast__close').addEventListener('click', remove);
		toastRegion.appendChild(el);
		var t = setTimeout(remove, opts.duration || 4500);
		el.addEventListener('mouseenter', function () { clearTimeout(t); });
		el.addEventListener('focusin', function () { clearTimeout(t); });
	}
	window.nabtaToast = toast;

	/* ---------- Dialog drawers ---------- */
	var lastOpener = null;
	function openDrawer(id, opener) {
		var d = document.getElementById(id);
		if (!d || typeof d.showModal !== 'function') { return false; }
		if (d.open) { return true; }
		lastOpener = opener || document.activeElement;
		d.showModal();
		document.body.classList.add('has-drawer');
		qsa('[aria-controls="' + id + '"]').forEach(function (b) { b.setAttribute('aria-expanded', 'true'); });
		var focusTarget = d.querySelector('.drawer__title') || d;
		if (focusTarget && !focusTarget.hasAttribute('tabindex')) { focusTarget.setAttribute('tabindex', '-1'); }
		setTimeout(function () { focusTarget.focus({ preventScroll: true }); }, reduced ? 0 : 60);
		return true;
	}
	function closeDrawer(d) {
		if (!d || !d.open) { return; }
		d.close();
	}
	qsa('[data-nabta-dialog]').forEach(function (d) {
		d.addEventListener('close', function () {
			document.body.classList.remove('has-drawer');
			qsa('[aria-controls="' + d.id + '"]').forEach(function (b) { b.setAttribute('aria-expanded', 'false'); });
			if (lastOpener && typeof lastOpener.focus === 'function') { lastOpener.focus({ preventScroll: true }); }
			lastOpener = null;
		});
		d.addEventListener('click', function (e) {
			// Click on the backdrop (outside the panel) closes.
			if (e.target === d) { closeDrawer(d); }
		});
		qsa('[data-nabta-close]', d).forEach(function (b) { b.addEventListener('click', function () { closeDrawer(d); }); });
	});
	document.addEventListener('click', function (e) {
		var t = e.target.closest('[data-nabta-drawer]');
		if (!t) { return; }
		if (openDrawer(t.getAttribute('data-nabta-drawer'), t)) { e.preventDefault(); }
	});
	window.nabtaOpenDrawer = function (id, opener) { return openDrawer(id, opener); };

	/* ---------- Header search: mobile toggle + typeahead ---------- */
	var searchForm = qs('[data-nabta-search]');
	if (searchForm) {
		var input = qs('.site-search__input', searchForm);
		var results = qs('.site-search__results', searchForm);
		var openBtn = qs('[data-nabta-search-open]');
		var closeBtn = qs('[data-nabta-search-close]', searchForm);
		var timer = null, controller = null, active = -1, items = [];
		var shopUrl = cfg.shopUrl || '/';

		if (openBtn) {
			openBtn.addEventListener('click', function () { searchForm.classList.add('is-open'); setTimeout(function () { input.focus(); }, 30); });
		}
		if (closeBtn) {
			closeBtn.addEventListener('click', function () { searchForm.classList.remove('is-open'); hide(); openBtn && openBtn.focus(); });
		}
		function hide() { results.hidden = true; results.innerHTML = ''; input.setAttribute('aria-expanded', 'false'); input.removeAttribute('aria-activedescendant'); active = -1; items = []; }
		function esc(s) { var d = document.createElement('div'); d.textContent = s || ''; return d.innerHTML; }
		function priceHtml(p) {
			if (!p.prices) { return ''; }
			var minor = Math.pow(10, p.prices.currency_minor_unit || 0);
			var fmt = function (v) { var n = parseInt(v, 10) / minor; return n.toLocaleString('en-US', { maximumFractionDigits: p.prices.currency_minor_unit || 0 }); };
			var sym = p.prices.currency_symbol || cfg.currency || '';
			if (p.prices.price !== p.prices.regular_price) {
				return '<span class="price price--sale"><ins><bdi>' + fmt(p.prices.price) + ' <span class="woocommerce-Price-currencySymbol">' + esc(sym) + '</span></bdi></ins> <del><bdi>' + fmt(p.prices.regular_price) + ' ' + esc(sym) + '</bdi></del></span>';
			}
			return '<span class="price"><bdi>' + fmt(p.prices.price) + ' <span class="woocommerce-Price-currencySymbol">' + esc(sym) + '</span></bdi></span>';
		}
		function render(list, q) {
			if (!list.length) {
				results.innerHTML = '<p class="search-sugg__empty">' + esc(i18n.noResults || '') + '</p>';
			} else {
				var html = '<div class="search-sugg__head"><span>' + esc(i18n.results || '') + '</span><span>' + list.length + '</span></div>';
				list.forEach(function (p, i) {
					var img = p.images && p.images[0] ? '<img src="' + p.images[0].thumbnail + '" alt="" loading="lazy">' : '<span></span>';
					html += '<a class="search-sugg__item" role="option" id="sugg-' + i + '" href="' + p.permalink + '">' + img + '<span class="search-sugg__name">' + esc(p.name) + '</span><span class="search-sugg__price">' + priceHtml(p) + '</span></a>';
				});
				html += '<a class="search-sugg__all" href="' + searchForm.action + '?s=' + encodeURIComponent(q) + '&post_type=product">' + esc(i18n.viewAll || '') + '<svg class="icon" width="16" height="16" aria-hidden="true"><use href="#i-arrow-end"></use></svg></a>';
				results.innerHTML = html;
			}
			results.hidden = false;
			input.setAttribute('aria-expanded', 'true');
			items = qsa('[role="option"]', results);
			active = -1;
		}
		function search(q) {
			if (controller) { controller.abort(); }
			controller = new AbortController();
			var url = cfg.restUrl + 'products?search=' + encodeURIComponent(q) + '&per_page=6&_fields=id,name,permalink,images,prices,is_in_stock';
			fetch(url, { signal: controller.signal, headers: { 'Accept': 'application/json' } })
				.then(function (r) { return r.ok ? r.json() : []; })
				.then(function (list) { render(Array.isArray(list) ? list : [], q); })
				.catch(function (err) { if (err.name !== 'AbortError') { hide(); } });
		}
		input.addEventListener('input', function () {
			var q = input.value.trim();
			clearTimeout(timer);
			if (q.length < 2) { hide(); return; }
			timer = setTimeout(function () { search(q); }, 220);
		});
		input.addEventListener('keydown', function (e) {
			if (results.hidden || !items.length) { if (e.key === 'Escape') { hide(); } return; }
			if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
				e.preventDefault();
				active = e.key === 'ArrowDown' ? (active + 1) % items.length : (active - 1 + items.length) % items.length;
				items.forEach(function (el, i) { el.setAttribute('aria-selected', i === active ? 'true' : 'false'); });
				input.setAttribute('aria-activedescendant', items[active].id);
				items[active].scrollIntoView({ block: 'nearest' });
			} else if (e.key === 'Enter' && active >= 0) {
				e.preventDefault();
				window.location.href = items[active].href;
			} else if (e.key === 'Escape') {
				hide();
			}
		});
		document.addEventListener('click', function (e) { if (!searchForm.contains(e.target)) { hide(); } });
		input.addEventListener('focus', function () { if (input.value.trim().length >= 2 && results.innerHTML) { results.hidden = false; input.setAttribute('aria-expanded', 'true'); } });
	}

	/* ---------- Mega menu (click to open, one at a time) ---------- */
	var navToggles = qsa('.site-nav__toggle');
	function closeMegas(except) {
		navToggles.forEach(function (b) {
			if (b === except) { return; }
			b.setAttribute('aria-expanded', 'false');
			var p = document.getElementById(b.getAttribute('aria-controls'));
			if (p) { p.hidden = true; }
			b.closest('.site-nav__item') && b.closest('.site-nav__item').classList.remove('is-open');
		});
	}
	navToggles.forEach(function (b) {
		b.addEventListener('click', function () {
			var open = b.getAttribute('aria-expanded') === 'true';
			closeMegas(b);
			var p = document.getElementById(b.getAttribute('aria-controls'));
			b.setAttribute('aria-expanded', open ? 'false' : 'true');
			if (p) { p.hidden = open; }
			b.closest('.site-nav__item').classList.toggle('is-open', !open);
		});
	});
	document.addEventListener('click', function (e) { if (!e.target.closest('.site-nav')) { closeMegas(); } });
	document.addEventListener('keydown', function (e) { if (e.key === 'Escape') { closeMegas(); var ab = document.activeElement; if (ab && ab.closest('.site-nav')) { ab.closest('.site-nav__item').querySelector('.site-nav__toggle').focus(); } } });

	/* ---------- Quantity steppers ---------- */
	document.addEventListener('click', function (e) {
		var btn = e.target.closest('[data-qty]');
		if (!btn) { return; }
		var wrap = btn.closest('[data-nabta-qty]');
		var inp = wrap && wrap.querySelector('input.qty__input');
		if (!inp) { return; }
		var min = parseFloat(inp.min) || 0, max = parseFloat(inp.max) || Infinity, step = parseFloat(inp.step) || 1;
		var val = parseFloat(inp.value) || 0;
		val = btn.getAttribute('data-qty') === 'inc' ? Math.min(max, val + step) : Math.max(min, val - step);
		if (String(val) === inp.value) { return; }
		inp.value = val;
		inp.dispatchEvent(new Event('input', { bubbles: true }));
		inp.dispatchEvent(new Event('change', { bubbles: true }));
	});

	/* ---------- Mini-cart: quantity updates post to the cart form, then fragments refresh ---------- */
	function refreshFragments() { if ($) { $(document.body).trigger('wc_fragment_refresh'); } }
	var miniTimer = null;
	document.addEventListener('change', function (e) {
		var inp = e.target;
		if (!inp.matches || !inp.matches('#mini-cart .qty__input')) { return; }
		var item = inp.closest('[data-cart-key]');
		var key = item && item.getAttribute('data-cart-key');
		if (!key || !cfg.cartUrl) { return; }
		clearTimeout(miniTimer);
		miniTimer = setTimeout(function () {
			var body = new FormData();
			body.append('cart[' + key + '][qty]', inp.value);
			body.append('update_cart', '1');
			body.append('woocommerce-cart-nonce', cfg.cartNonce);
			body.append('_wp_http_referer', window.location.pathname);
			var mc = qs('#mini-cart .drawer__body');
			mc && mc.classList.add('is-busy');
			fetch(cfg.cartUrl, { method: 'POST', body: body, credentials: 'same-origin' })
				.then(function () { refreshFragments(); })
				.catch(function () { toast(i18n.addError || '', { type: 'error' }); })
				.finally(function () { mc && mc.classList.remove('is-busy'); });
		}, 350);
	});

	function bumpCount(count) {
		qsa('.cart-count:not(.wishlist_products_counter_number)').forEach(function (el) {
			if (typeof count === 'number') { el.textContent = count; el.setAttribute('data-count', count); el.classList.toggle('cart-count--empty', count === 0); }
			el.classList.add('is-bumped');
			setTimeout(function () { el.classList.remove('is-bumped'); }, 300);
		});
	}

	if ($) {
		$(document.body).on('added_to_cart', function (e, fragments, hash, $button) {
			openDrawer('mini-cart', $button && $button[0]);
			bumpCount();
			toast(i18n.added || '', { actionText: i18n.viewCart, actionHref: cfg.cartUrl, duration: 3500 });
			if ($button && $button.length) { setTimeout(function () { $button.removeClass('added'); }, 2200); }
		});
		$(document.body).on('removed_from_cart', function () { bumpCount(); });
		$(document.body).on('wc_fragments_refreshed wc_fragments_loaded', function () {
			var el = qs('.cart-count:not(.wishlist_products_counter_number)');
			if (el) { var n = parseInt(el.getAttribute('data-count'), 10); qsa('.cart-count:not(.wishlist_products_counter_number)').forEach(function (c) { c.textContent = n; c.setAttribute('data-count', n); c.classList.toggle('cart-count--empty', n === 0); }); }
		});
	}

	/* ---------- Wishlist counter: TI only writes the number; keep the badge hidden at zero ---------- */
	qsa('.wishlist_products_counter_number').forEach(function (el) {
		var sync = function () { var n = parseInt(el.textContent, 10); var empty = !(n > 0); el.classList.toggle('cart-count--empty', empty); if (empty && el.textContent !== '0') { el.textContent = '0'; } };
		new MutationObserver(sync).observe(el, { childList: true, characterData: true, subtree: true });
		sync();
	});

	/* ---------- Countdowns ---------- */
	function pad(n) { return (n < 10 ? '0' : '') + n; }
	// Units get translated once; keep the original single-letter keys for mapping.
	qsa('[data-nabta-countdown] [data-unit]').forEach(function (u) { u.setAttribute('data-key', u.getAttribute('data-unit')); });
	function tickAll() {
		var now = Date.now();
		qsa('[data-nabta-countdown]').forEach(function (el) {
			var end = Date.parse(el.getAttribute('datetime'));
			if (isNaN(end)) { return; }
			var diff = Math.max(0, Math.floor((end - now) / 1000));
			var vals = { d: Math.floor(diff / 86400), h: pad(Math.floor(diff % 86400 / 3600)), m: pad(Math.floor(diff % 3600 / 60)), s: pad(diff % 60) };
			var units = { d: i18n.days, h: i18n.hours, m: i18n.minutes, s: i18n.seconds };
			qsa('[data-key]', el).forEach(function (u) { var k = u.getAttribute('data-key'); u.textContent = vals[k]; u.setAttribute('data-unit', units[k] || k); });
			if (diff === 0) { el.classList.add('is-ended'); }
		});
	}
	if (qs('[data-nabta-countdown]')) { tickAll(); setInterval(tickAll, 1000); }

	/* ---------- Hero slider (scroll-snap track with controls) ---------- */
	qsa('[data-nabta-slider]').forEach(function (slider) {
		var track = qs('.nabta-hero__track', slider);
		var slides = qsa('.nabta-hero__slide', slider);
		var dots = qsa('.nabta-hero__dots button', slider);
		if (!track || slides.length < 2) { return; }
		var current = 0;
		var goTo = function (i) {
			current = (i + slides.length) % slides.length;
			var x = slides[current].offsetLeft - track.offsetLeft;
			track.scrollTo({ left: x, behavior: reduced ? 'auto' : 'smooth' });
		};
		var sync = function () {
			slides.forEach(function (s, i) { s.setAttribute('aria-hidden', i === current ? 'false' : 'true'); });
			dots.forEach(function (d, i) { if (i === current) { d.setAttribute('aria-current', 'true'); } else { d.removeAttribute('aria-current'); } });
		};
		qsa('[data-slide]', slider).forEach(function (b) {
			b.addEventListener('click', function () {
				var v = b.getAttribute('data-slide');
				goTo(v === 'next' ? current + 1 : v === 'prev' ? current - 1 : parseInt(v, 10));
				sync();
			});
		});
		var scrollTimer = null;
		track.addEventListener('scroll', function () {
			clearTimeout(scrollTimer);
			scrollTimer = setTimeout(function () {
				var w = track.clientWidth || 1;
				var idx = Math.round(Math.abs(track.scrollLeft) / w);
				current = Math.min(slides.length - 1, Math.max(0, idx));
				sync();
			}, 80);
		}, { passive: true });
		slider.addEventListener('keydown', function (e) {
			if (e.key === 'ArrowLeft' || e.key === 'ArrowRight') {
				var rtl = cfg.rtl;
				var forward = (e.key === 'ArrowLeft') === !!rtl;
				goTo(forward ? current + 1 : current - 1);
				sync();
			}
		});
		slides[0].setAttribute('aria-hidden', 'false');
	});

	/* ---------- Chat unread indicator (WooChat dispatches 'woochat:unread' with {detail:{count}}) ---------- */
	document.addEventListener('woochat:unread', function (e) {
		var n = e && e.detail && typeof e.detail.count === 'number' ? e.detail.count : 0;
		qsa('[data-nabta-chat-unread]').forEach(function (dot) { dot.hidden = n < 1; dot.setAttribute('aria-label', n ? String(n) : ''); });
	});
	document.addEventListener('woochat:open', function () { qsa('[data-nabta-chat]').forEach(function (b) { b.setAttribute('aria-expanded', 'true'); }); });
	document.addEventListener('woochat:close', function () { qsa('[data-nabta-chat]').forEach(function (b) { b.setAttribute('aria-expanded', 'false'); }); });

	/* ---------- Chat trigger (WooChat) ---------- */
	document.addEventListener('click', function (e) {
		var t = e.target.closest('[data-nabta-chat]');
		if (!t) { return; }
		e.preventDefault();
		var bubble = qs('.woochat-widget__bubble, .woochat-bubble, [data-woochat-toggle]');
		if (window.WooChat && typeof window.WooChat.open === 'function') { window.WooChat.open(); }
		else if (bubble) { bubble.click(); }
		else { document.dispatchEvent(new CustomEvent('nabta:chat-open')); }
	});

	/* ---------- Copy link helper ---------- */
	document.addEventListener('click', function (e) {
		var t = e.target.closest('[data-nabta-copy]');
		if (!t) { return; }
		e.preventDefault();
		var text = t.getAttribute('data-nabta-copy') || window.location.href;
		var done = function () { toast(i18n.copied || '', { duration: 2000 }); };
		if (navigator.clipboard && window.isSecureContext) { navigator.clipboard.writeText(text).then(done); }
		else { var ta = document.createElement('textarea'); ta.value = text; ta.style.position = 'fixed'; ta.style.opacity = '0'; document.body.appendChild(ta); ta.select(); try { document.execCommand('copy'); done(); } catch (err) {} ta.remove(); }
	});
})();
