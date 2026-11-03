/* Cart page: debounced quantity auto-update through WooCommerce's own update-cart flow, stepper limits, coupon apply inside
   the summary (wc-ajax apply_coupon + WooCommerce re-render), undo toast when the notice is off-screen, fragment sync. */
(function () {
	'use strict';
	var $ = window.jQuery;
	if (!$) { return; }
	var cfg = window.nabtaConfig || { i18n: {} };
	var i18n = cfg.i18n || {};
	var t = window.nabtaCart || {};
	var toast = window.nabtaToast || function () {};
	var qs = function (s, r) { return (r || document).querySelector(s); };
	var qsa = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
	var esc = function (s) { var d = document.createElement('div'); d.textContent = s || ''; return d.innerHTML; };

	function form() { return qs('.woocommerce-cart-form'); }

	/* ---------- Stepper limits: minus off at the minimum, plus off at the stock maximum ---------- */
	function syncStepper(inp) {
		var wrap = inp.closest('[data-nabta-qty]');
		if (!wrap) { return; }
		var min = parseFloat(inp.min) || 1, max = parseFloat(inp.max) || Infinity, val = parseFloat(inp.value) || min;
		var dec = qs('[data-qty="dec"]', wrap), inc = qs('[data-qty="inc"]', wrap);
		if (dec) { dec.disabled = val <= min; }
		if (inc) { inc.disabled = val >= max; }
	}
	function syncShipCards() {
		qsa('.ship-card').forEach(function (li) {
			var inp = qs('.ship-card__input', li);
			li.classList.toggle('is-selected', li.classList.contains('ship-card--single') || !!(inp && inp.checked));
		});
	}
	function enhance() {
		var f = form();
		if (f) {
			f.classList.add('is-enhanced');
			qsa('input.qty', f).forEach(syncStepper);
		}
		syncShipCards();
	}

	/* ---------- Quantity change → click WooCommerce's update button (cart.js posts the form and re-renders) ---------- */
	var timer = null;
	document.addEventListener('input', function (e) {
		if (e.target.matches && e.target.matches('.woocommerce-cart-form input.qty')) { syncStepper(e.target); }
	});
	document.addEventListener('change', function (e) {
		var inp = e.target;
		if (!inp.matches || !inp.matches('.woocommerce-cart-form input.qty')) { return; }
		syncStepper(inp);
		clearTimeout(timer);
		timer = setTimeout(function () {
			var f = form();
			var btn = f && qs('button[name="update_cart"]', f);
			if (!btn || f.classList.contains('processing')) { return; }
			btn.disabled = false;
			btn.click();
		}, 400);
	});
	document.addEventListener('change', function (e) {
		if (e.target.matches && e.target.matches('.ship-card__input')) { syncShipCards(); }
	});

	/* ---------- After WooCommerce re-renders: re-apply enhancements, keep header count + mini-cart in sync ---------- */
	var fragTimer = null;
	$(document.body).on('updated_wc_div updated_cart_totals wc_cart_emptied', function () {
		enhance();
		restoreCouponMsg();
		clearTimeout(fragTimer);
		fragTimer = setTimeout(function () { $(document.body).trigger('wc_fragment_refresh'); }, 80);
	});

	/* ---------- Emptied by removing the last item: WooCommerce swaps in the empty state and scrolls to the undo notice
	   with a fixed 100px offset, less than the sticky header + nav. Cancel that scroll (it starts in the ajax "complete"
	   callback, after this handler) and re-scroll honouring the notice's scroll-margin-top from cart.css. ---------- */
	var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var justEmptied = false;
	$(document.body).on('wc_cart_emptied', function () {
		justEmptied = true;
		setTimeout(function () {
			var n = qs('.woocommerce-notices-wrapper [role="alert"]');
			if (!n) { return; }
			$('html, body').stop(true);
			n.scrollIntoView({ block: 'start', behavior: reduced ? 'auto' : 'smooth' });
		}, 0);
	});

	/* ---------- Removal: WooCommerce prints "removed · undo" in the summary notices; echo it as a toast when off-screen ---------- */
	$(document.body).on('item_removed_from_classic_cart', function () {
		if (justEmptied) { justEmptied = false; return; } // the empty state scrolls to the notice itself
		var wrap = qs('.woocommerce-notices-wrapper');
		if (!wrap) { return; }
		var r = wrap.getBoundingClientRect();
		if (r.height > 0 && r.bottom > 0 && r.top < window.innerHeight) { return; }
		var undo = qs('.restore-item', wrap);
		toast(i18n.removed || '', { actionText: undo ? (t.undo || '') : '', actionHref: undo ? undo.href : '', duration: 6000 });
	});

	/* ---------- Coupon inside the summary ---------- */
	var lastMsg = '', lastMsgAt = 0;
	function setMsg(block, html) { var m = block && qs('[data-nabta-coupon-msg]', block); if (m) { m.innerHTML = html; } }
	function restoreCouponMsg() {
		if (!lastMsg || Date.now() - lastMsgAt > 8000) { lastMsg = ''; return; }
		setMsg(qs('[data-nabta-coupon]'), lastMsg);
	}
	function applyCoupon(block) {
		var p = window.wc_cart_params;
		var inp = block && qs('[data-nabta-coupon-code]', block), btn = block && qs('[data-nabta-coupon-apply]', block);
		if (!p || !inp || !btn) { return; }
		var code = inp.value.trim();
		if (!code) {
			lastMsg = '';
			setMsg(block, '<p class="nabta-coupon__hint">' + esc(t.couponEmpty || '') + '</p>');
			inp.focus();
			return;
		}
		btn.classList.add('is-loading');
		btn.disabled = true;
		var body = new URLSearchParams();
		body.append('security', p.apply_coupon_nonce);
		body.append('coupon_code', code);
		fetch(String(p.wc_ajax_url).replace('%%endpoint%%', 'apply_coupon'), { method: 'POST', credentials: 'same-origin', body: body })
			.then(function (r) { if (!r.ok) { throw new Error(r.status); } return r.text(); })
			.then(function (html) {
				lastMsg = html;
				lastMsgAt = Date.now();
				setMsg(block, html);
				if (/woocommerce-message|is-success/.test(html) && !/woocommerce-error|is-error/.test(html)) { inp.value = ''; }
				$(document.body).trigger('wc_update_cart', [true]);
			})
			.catch(function () {
				lastMsg = '';
				setMsg(block, '');
				toast(t.couponError || i18n.addError || '', { type: 'error' });
			})
			.then(function () { btn.classList.remove('is-loading'); btn.disabled = false; });
	}
	document.addEventListener('click', function (e) {
		var b = e.target.closest('[data-nabta-coupon-apply]');
		if (b) { e.preventDefault(); applyCoupon(b.closest('[data-nabta-coupon]')); }
	});
	document.addEventListener('keydown', function (e) {
		if (e.key === 'Enter' && e.target.matches && e.target.matches('[data-nabta-coupon-code]')) {
			e.preventDefault();
			applyCoupon(e.target.closest('[data-nabta-coupon]'));
		}
	});

	enhance();
})();
