/* Checkout: duplicate-submit guard on top of WooCommerce's .processing, scroll to the first error under the sticky header,
   shipping-card / payment-tile selection sync and busy state, coupon apply inside the summary, login disclosure focus,
   mobile total peek. Bails on order-received / order-pay pages (no form.checkout). */
(function () {
	'use strict';
	var $ = window.jQuery;
	var form = document.querySelector('form.checkout.woocommerce-checkout');
	if (!$ || !form) { return; }
	var cfg = window.nabtaConfig || { i18n: {} };
	var i18n = cfg.i18n || {};
	var t = window.nabtaCheckout || {};
	var toast = window.nabtaToast || function () {};
	var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var qs = function (s, r) { return (r || document).querySelector(s); };
	var qsa = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
	var esc = function (s) { var d = document.createElement('div'); d.textContent = s || ''; return d.innerHTML; };

	/* ---------- Duplicate-submit guard ---------- */
	// WooCommerce ignores submits while form.checkout has .processing; this adds a 10 s local lock for user-initiated
	// submits (jQuery-triggered re-submits from gateways bypass native listeners, so they are never blocked here).
	var lockedUntil = 0, releaseTimer = null;
	function placeBtn() { return document.getElementById('place_order'); }
	// Busy = .is-loading + disabled + aria-disabled. Safe to disable: WooCommerce serialises the form synchronously in its
	// submit handler (before this runs) and never posts the submit button itself, so no field is lost.
	function setBusy(on) {
		var b = placeBtn();
		if (!b) { return; }
		b.classList.toggle('is-loading', on);
		b.disabled = on;
		if (on) { b.setAttribute('aria-disabled', 'true'); } else { b.removeAttribute('aria-disabled'); }
	}
	function release() { lockedUntil = 0; clearTimeout(releaseTimer); setBusy(false); }
	form.addEventListener('submit', function (e) {
		if (form.classList.contains('processing') || Date.now() < lockedUntil) {
			e.preventDefault();
			e.stopImmediatePropagation();
			return;
		}
		setTimeout(function () {
			if (!form.classList.contains('processing')) { return; }
			lockedUntil = Date.now() + 10000;
			setBusy(true);
			clearTimeout(releaseTimer);
			releaseTimer = setTimeout(release, 10000);
		}, 0);
	}, true);
	// Back/forward cache restore after a redirect: the button must not come back disabled or the form stuck in .processing.
	window.addEventListener('pageshow', function (e) {
		if (!e.persisted) { return; }
		release();
		form.classList.remove('processing');
		if ($.fn.unblock) { $(form).unblock(); }
	});

	/* ---------- Errors: release the lock and scroll with the sticky header offset ---------- */
	function scrollToError() {
		window.requestAnimationFrame(function () {
			$('html, body').stop(true);
			var el = form.querySelector('.woocommerce-NoticeGroup-checkout') || form.querySelector('.form-row.woocommerce-invalid');
			if (el) { el.scrollIntoView({ block: 'start', behavior: reduced ? 'auto' : 'smooth' }); }
		});
	}
	$(document.body).on('checkout_error', function () { release(); scrollToError(); });

	/* ---------- Cards and tiles: mirror :checked into a class; busy state while recalculating ---------- */
	function syncCards() {
		qsa('.ship-card').forEach(function (li) {
			var inp = qs('.ship-card__input', li);
			li.classList.toggle('is-selected', li.classList.contains('ship-card--single') || !!(inp && inp.checked));
		});
		qsa('.pay-tile').forEach(function (li) {
			var inp = qs('.pay-tile__input', li);
			li.classList.toggle('is-selected', !!(inp && inp.checked));
		});
	}
	document.addEventListener('change', function (e) {
		if (e.target.matches && e.target.matches('.ship-card__input, .pay-tile__input')) { syncCards(); }
	});
	$(document.body).on('update_checkout', function () {
		var s = qs('.nabta-shipping-methods');
		if (s) { s.classList.add('is-busy'); }
	});
	$(document.body).on('updated_checkout', function () {
		syncCards();
		syncTotal();
		var s = qs('.nabta-shipping-methods');
		if (s) { s.classList.remove('is-busy'); }
	});

	/* ---------- Mobile peek: keep the total in sync with the review table ---------- */
	function syncTotal() {
		var src = qs('.review-table tr.order-total td .woocommerce-Price-amount');
		var dst = qs('[data-nabta-total]');
		if (src && dst) { dst.innerHTML = src.outerHTML; }
	}

	/* ---------- Login disclosure: focus the first field when opened ---------- */
	var login = qs('[data-nabta-login]');
	if (login) {
		login.addEventListener('toggle', function () {
			if (!login.open) { return; }
			var f = qs('input.input-text, input[type="text"]', login);
			if (f) { setTimeout(function () { f.focus(); }, 30); }
		});
	}

	/* ---------- Coupon inside the summary (outside the review-table fragment, so the message survives updates) ---------- */
	function setMsg(block, html) { var m = block && qs('[data-nabta-coupon-msg]', block); if (m) { m.innerHTML = html; } }
	function applyCoupon(block) {
		var p = window.wc_checkout_params;
		var inp = block && qs('[data-nabta-coupon-code]', block), btn = block && qs('[data-nabta-coupon-apply]', block);
		if (!p || !inp || !btn) { return; }
		var code = inp.value.trim();
		if (!code) {
			setMsg(block, '<p class="nabta-coupon__hint">' + esc(t.couponEmpty || '') + '</p>');
			inp.focus();
			return;
		}
		btn.classList.add('is-loading');
		btn.disabled = true;
		var body = new URLSearchParams();
		body.append('security', p.apply_coupon_nonce);
		body.append('coupon_code', code);
		var email = qs('#billing_email', form);
		if (email && email.value) { body.append('billing_email', email.value); }
		fetch(String(p.wc_ajax_url).replace('%%endpoint%%', 'apply_coupon'), { method: 'POST', credentials: 'same-origin', body: body })
			.then(function (r) { if (!r.ok) { throw new Error(r.status); } return r.text(); })
			.then(function (html) {
				setMsg(block, html);
				var ok = /woocommerce-message|is-success/.test(html) && !/woocommerce-error|is-error/.test(html);
				if (ok) {
					inp.value = '';
					$(document.body).trigger('applied_coupon_in_checkout', [code]);
				}
				$(document.body).trigger('update_checkout', { update_shipping_method: false });
			})
			.catch(function () {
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
	// WooCommerce's remove-coupon handler prints its notice before the table; move it next to the coupon field.
	$(document.body).on('removed_coupon_in_checkout', function () {
		setTimeout(function () {
			var block = qs('[data-nabta-coupon]');
			var n = qs('.checkout-summary > .woocommerce-message, .checkout-summary > .woocommerce-error, .checkout-summary .woocommerce-checkout-review-order > .woocommerce-message, .checkout-summary .woocommerce-checkout-review-order > .woocommerce-error');
			if (block && n) { setMsg(block, n.outerHTML); n.remove(); }
		}, 0);
	});

	syncCards();
	syncTotal();
})();
