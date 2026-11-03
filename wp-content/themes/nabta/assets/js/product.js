/* Nabta product page: swatches over the core variation form, price/stock sync, AJAX add-to-cart with the mini-cart,
 * buy-now guard, gallery keyboard access, sticky mobile bar, share. Depends on app.js and wc-add-to-cart-variation. */
(function () {
	'use strict';
	var $ = window.jQuery;
	var cfg = window.nabtaConfig || { i18n: {} };
	var i18n = cfg.i18n || {};
	var swatchMap = window.nabtaSwatches || {};
	var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var isRtl = document.documentElement.getAttribute('dir') === 'rtl';
	var qs = function (s, r) { return (r || document).querySelector(s); };
	var qsa = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
	var toast = window.nabtaToast || function () {};
	var productCfg = window.nabtaProduct || {};
	var stockCfg = productCfg.stock || {};

	var root = qs('.single-product .site-content > .product') || qs('div.product.type-product');
	if (!root) { return; }
	var summary = qs('.summary', root);
	var form = qs('form.cart', root);
	var mainBtn = form ? qs('.single_add_to_cart_button', form) : null;
	var buyNow = form ? qs('[data-nabta-buy-now]', form) : null;

	function esc(s) { var d = document.createElement('div'); d.textContent = s == null ? '' : String(s); return d.innerHTML; }
	function fmt(tpl, n) { return String(tpl || '').replace('%d', n).replace(/%%/g, '%'); }
	function icon(name, size) { return '<svg class="icon" width="' + (size || 20) + '" height="' + (size || 20) + '" aria-hidden="true" focusable="false"><use href="#i-' + name + '"></use></svg>'; }

	/* ---------- Price + stock sync with the chosen variation ---------- */
	var priceEl = qs('[data-nabta-price]', root);
	var dealEl = qs('[data-nabta-deal]', root);
	var chipEl = dealEl ? qs('.sale-chip', dealEl) : null;
	var endsEl = dealEl ? qs('.sale-ends', dealEl) : null;
	var stockEl = qs('[data-nabta-stock]', root);
	var stickyPrice = qs('[data-nabta-sticky-price]');
	var orig = {
		price: priceEl ? priceEl.innerHTML : '',
		sale: !!(priceEl && priceEl.classList.contains('price--sale')),
		chip: chipEl ? chipEl.innerHTML : '',
		chipHidden: chipEl ? chipEl.hidden : true,
		dealHidden: dealEl ? dealEl.hidden : true,
		endsHidden: endsEl ? endsEl.hidden : true,
		stock: stockEl ? stockEl.innerHTML : ''
	};

	/* ---------- Stock label: the six plural forms come from PHP, so the badge says exactly what it said on load ---------- */
	function pluralIndex(n) {
		if (n === 0) { return 0; }
		if (n === 1) { return 1; }
		if (n === 2) { return 2; }
		if (n % 100 >= 3 && n % 100 <= 10) { return 3; }
		if (n % 100 >= 11) { return 4; }
		return 5;
	}
	function stockLabel(state, qty) {
		if (state === 'out') { return stockCfg.out || (stockEl ? stockEl.getAttribute('data-out') : '') || ''; }
		if (state === 'backorder') { return stockCfg.backorder || ''; }
		if (state === 'low') {
			var forms = stockCfg.left || [];
			var f = forms[pluralIndex(qty)] || forms[forms.length - 1] || '';
			return f.replace('%d', String(qty));
		}
		return stockCfg.inStock || '';
	}

	function setPrice(html, onSale) {
		[priceEl, stickyPrice].forEach(function (el) {
			if (!el) { return; }
			el.innerHTML = html;
			el.classList.toggle('price--sale', !!onSale);
		});
	}

	function showVariation(v) {
		var reg = parseFloat(v.display_regular_price);
		var cur = parseFloat(v.display_price);
		var pct = reg > 0 && cur < reg ? Math.round((reg - cur) / reg * 100) : 0;
		if (priceEl && v.price_html) {
			var tmp = document.createElement('div');
			tmp.innerHTML = v.price_html;
			var inner = tmp.querySelector('.price');
			setPrice(inner ? inner.innerHTML : v.price_html, pct > 0);
		}
		if (dealEl) {
			if (chipEl) {
				chipEl.textContent = pct > 0 ? fmt(dealEl.getAttribute('data-off'), pct) : '';
				chipEl.hidden = pct <= 0;
			}
			if (endsEl) { endsEl.hidden = pct <= 0; }
			dealEl.hidden = pct <= 0;
		}
		if (stockEl) {
			var holder = document.createElement('div');
			holder.innerHTML = v.availability_html || '';
			var p = holder.querySelector('.stock');
			// Same rule as nabta_stock_state() in PHP: "only N left" strictly when N is at or under the low-stock threshold.
			var low = parseInt(stockCfg.low, 10);
			if (isNaN(low)) { low = parseInt(stockEl.getAttribute('data-low'), 10) || 3; }
			var max = parseFloat(v.max_qty); // the variation's stock quantity when WooCommerce manages it without backorders
			var state, qty = 0;
			if (!v.is_in_stock) {
				state = 'out';
			} else if (p && /backorder/.test(p.className)) {
				state = 'backorder';
			} else if (!isNaN(max) && max > 0 && max <= low) {
				state = 'low';
				qty = Math.floor(max);
			} else {
				state = 'in';
			}
			var text = stockLabel(state, qty) || (p ? p.textContent.trim() : '');
			stockEl.innerHTML = '<span class="stock-badge stock-badge--' + state + ' product__stock-badge"><span class="stock-badge__dot" aria-hidden="true"></span>' + esc(text) + '</span>';
		}
	}

	function resetVariation() {
		if (priceEl) { setPrice(orig.price, orig.sale); }
		if (chipEl) { chipEl.innerHTML = orig.chip; chipEl.hidden = orig.chipHidden; }
		if (endsEl) { endsEl.hidden = orig.endsHidden; }
		if (dealEl) { dealEl.hidden = orig.dealHidden; }
		if (stockEl) { stockEl.innerHTML = orig.stock; }
	}

	/* ---------- Swatches: buttons that proxy to the core <select>; the select stays the source of truth ---------- */
	var variations = null;
	if (form && form.classList.contains('variations_form')) {
		try { variations = JSON.parse(form.getAttribute('data-product_variations') || 'null'); } catch (err) { variations = null; }
		if (!Array.isArray(variations)) { variations = null; }
	}
	var groups = [];

	function chosenAttributes(except) {
		var out = {};
		qsa('.variations select', form).forEach(function (s) {
			var name = s.getAttribute('data-attribute_name') || s.name;
			if (name !== except && s.value) { out[name] = s.value; }
		});
		return out;
	}

	// True when every variation that could match this option (given the other choices) is out of stock.
	function optionOutOfStock(attr, value) {
		if (!variations) { return false; }
		var others = chosenAttributes(attr);
		var matches = variations.filter(function (v) {
			var a = v.attributes || {};
			if (!(a[attr] === value || a[attr] === '')) { return false; }
			return Object.keys(others).every(function (k) { return a[k] === others[k] || a[k] === ''; });
		});
		return matches.length > 0 && matches.every(function (v) { return !v.is_in_stock; });
	}

	function buildGroup(sel, index) {
		var row = sel.closest('tr');
		var labelEl = row ? qs('th.label label', row) : null;
		var labelText = labelEl ? labelEl.textContent.trim() : (sel.getAttribute('aria-label') || '');
		var attr = sel.getAttribute('data-attribute_name') || sel.name;
		var opts = qsa('option', sel).filter(function (o) { return o.value !== ''; });
		if (!opts.length) { return null; }
		var isColor = /colou?r|لون/i.test(attr + ' ' + labelText) || opts.every(function (o) { return !!(swatchMap[o.textContent.trim()] || swatchMap[o.value]); });
		var group = document.createElement('div');
		group.className = 'swatches' + (isColor ? ' swatches--color' : ' swatches--chip');
		group.setAttribute('role', 'radiogroup');
		if (labelEl) {
			if (!labelEl.id) { labelEl.id = 'nabta-attr-label-' + index; }
			group.setAttribute('aria-labelledby', labelEl.id);
		} else {
			group.setAttribute('aria-label', labelText);
		}
		opts.forEach(function (o) {
			var text = o.textContent.trim();
			var b = document.createElement('button');
			b.type = 'button';
			b.className = 'swatch' + (isColor ? ' swatch--color' : '');
			b.setAttribute('role', 'radio');
			b.setAttribute('aria-checked', 'false');
			b.setAttribute('tabindex', '-1');
			b.setAttribute('data-value', o.value);
			if (isColor) {
				var hex = swatchMap[text] || swatchMap[o.value] || '';
				if (hex) { b.style.setProperty('--swatch', hex); }
				b.title = text;
				b.innerHTML = '<span class="swatch__dot" aria-hidden="true"></span><span class="screen-reader-text"></span>';
				b.lastChild.textContent = text;
			} else {
				b.textContent = text;
			}
			group.appendChild(b);
		});
		var echo = document.createElement('span');
		echo.className = 'variations__value';
		if (labelEl && labelEl.parentNode) { labelEl.parentNode.appendChild(echo); }
		sel.parentNode.insertBefore(group, sel);
		sel.setAttribute('tabindex', '-1');
		sel.setAttribute('aria-hidden', 'true');
		if (row) { row.classList.add('has-swatches'); }
		var g = { sel: sel, group: group, attr: attr, echo: echo, buttons: qsa('.swatch', group) };

		group.addEventListener('click', function (e) {
			var b = e.target.closest('.swatch');
			if (!b || b.disabled) { return; }
			choose(g, b);
		});
		group.addEventListener('keydown', function (e) {
			var keys = ['ArrowLeft', 'ArrowRight', 'ArrowUp', 'ArrowDown', 'Home', 'End'];
			if (keys.indexOf(e.key) < 0) { return; }
			var btns = g.buttons.filter(function (x) { return !x.disabled; });
			if (!btns.length) { return; }
			var idx = Math.max(0, btns.indexOf(document.activeElement));
			var next = e.key === 'ArrowDown' || e.key === (isRtl ? 'ArrowLeft' : 'ArrowRight');
			var prev = e.key === 'ArrowUp' || e.key === (isRtl ? 'ArrowRight' : 'ArrowLeft');
			var target = e.key === 'Home' ? 0 : e.key === 'End' ? btns.length - 1 : next ? (idx + 1) % btns.length : prev ? (idx - 1 + btns.length) % btns.length : idx;
			e.preventDefault();
			btns[target].focus();
			choose(g, btns[target]);
		});
		return g;
	}

	function choose(g, b) {
		var val = b.getAttribute('data-value');
		if (g.sel.value === val) { return; }
		g.sel.value = val;
		if ($) { $(g.sel).trigger('change'); } else { g.sel.dispatchEvent(new Event('change', { bubbles: true })); }
	}

	function syncGroup(g) {
		var current = g.sel.value;
		var options = qsa('option', g.sel);
		var anyChecked = false;
		g.buttons.forEach(function (b) {
			var val = b.getAttribute('data-value');
			var opt = null;
			for (var i = 0; i < options.length; i++) { if (options[i].value === val) { opt = options[i]; break; } }
			var available = !!opt && !opt.disabled;
			var out = available && optionOutOfStock(g.attr, val);
			var checked = available && !out && current === val;
			b.disabled = !available || out;
			b.classList.toggle('is-unavailable', !available);
			b.classList.toggle('is-out', out);
			b.setAttribute('aria-checked', checked ? 'true' : 'false');
			if (out) { b.setAttribute('aria-label', (b.title || b.textContent.trim()) + ' – ' + (stockEl ? stockEl.getAttribute('data-out') || '' : '')); } else { b.removeAttribute('aria-label'); }
			if (checked) { anyChecked = true; }
		});
		// Roving tabindex: the checked swatch, else the first enabled one.
		var focusable = null;
		g.buttons.forEach(function (b) {
			b.setAttribute('tabindex', '-1');
			if (!focusable && !b.disabled && (anyChecked ? b.getAttribute('aria-checked') === 'true' : true)) { focusable = b; }
		});
		if (focusable) { focusable.setAttribute('tabindex', '0'); }
		var checkedBtn = g.buttons.filter(function (b) { return b.getAttribute('aria-checked') === 'true'; })[0];
		g.echo.textContent = checkedBtn ? (checkedBtn.title || checkedBtn.textContent.trim()) : '';
	}

	function syncAll() { groups.forEach(syncGroup); }

	if (form && $) {
		var $form = $(form);
		qsa('.variations select', form).forEach(function (sel, i) {
			var g = buildGroup(sel, i);
			if (g) { groups.push(g); }
		});
		syncAll();
		$form.on('woocommerce_update_variation_values', syncAll);
		$form.on('change', '.variations select', syncAll);
		$form.on('found_variation', function (e, v) { if (v) { showVariation(v); } syncAll(); syncQty(); });
		$form.on('reset_data', function () { resetVariation(); syncAll(); syncQty(); });
		$form.on('show_variation hide_variation', function () { setTimeout(mirrorDisabled, 0); });
	}

	/* ---------- Buy now + sticky button mirror the core button's state ---------- */
	var stickyBtn = qs('[data-nabta-sticky-add]');
	function mainDisabled() { return !mainBtn || mainBtn.disabled || mainBtn.classList.contains('disabled'); }
	function mirrorDisabled() {
		var off = mainDisabled();
		if (buyNow) { buyNow.disabled = off; buyNow.setAttribute('aria-disabled', off ? 'true' : 'false'); }
		if (stickyBtn) { stickyBtn.setAttribute('aria-disabled', off ? 'true' : 'false'); }
	}
	if (mainBtn && 'MutationObserver' in window) {
		new MutationObserver(mirrorDisabled).observe(mainBtn, { attributes: true, attributeFilter: ['class', 'disabled'] });
	}
	mirrorDisabled();

	function needsOptions() {
		toast(stickyBtn ? stickyBtn.getAttribute('data-needs') || '' : '', { type: 'error', duration: 3000 });
		var target = qs('.variations', root) || summary || root;
		target.scrollIntoView({ behavior: reduced ? 'auto' : 'smooth', block: 'center' });
		var first = qs('.swatch[tabindex="0"]', root) || qs('.variations select:not([aria-hidden])', root);
		if (first) { setTimeout(function () { first.focus({ preventScroll: true }); }, reduced ? 0 : 320); }
	}

	/* ---------- Quantity stepper: dim at the bounds ---------- */
	function syncQty() {
		if (!form) { return; }
		var inp = qs('input.qty', form);
		var wrap = inp ? inp.closest('[data-nabta-qty]') : null;
		if (!inp || !wrap) { return; }
		var v = parseFloat(inp.value) || 0;
		var min = parseFloat(inp.min) || 0;
		var max = inp.max !== '' ? parseFloat(inp.max) : Infinity;
		var dec = qs('[data-qty="dec"]', wrap);
		var inc = qs('[data-qty="inc"]', wrap);
		if (dec) { dec.disabled = v <= min; }
		if (inc) { inc.disabled = v >= max; }
	}
	if (form) {
		form.addEventListener('input', function (e) { if (e.target.matches && e.target.matches('input.qty')) { syncQty(); } });
		form.addEventListener('change', function (e) { if (e.target.matches && e.target.matches('input.qty')) { syncQty(); } });
		syncQty();
	}

	/* ---------- Add to cart through wc-ajax so the mini-cart opens; buy now posts normally and lands on checkout ---------- */
	var lastSubmitter = null;
	if (form && mainBtn) {
		form.addEventListener('click', function (e) {
			var b = e.target.closest('button[type="submit"], input[type="submit"]');
			if (b) { lastSubmitter = b; }
		}, true);

		form.addEventListener('submit', function (e) {
			var submitter = e.submitter || lastSubmitter;
			lastSubmitter = null;
			if (submitter && submitter.name === 'nabta_buy_now') {
				if (mainDisabled()) { e.preventDefault(); needsOptions(); return; }
				submitter.classList.add('is-loading');
				return; // classic POST: WooCommerce adds, then redirects to checkout.
			}
			if (!$ || !cfg.ajaxUrl || form.classList.contains('is-submitting')) { return; }
			var variationInput = qs('input[name="variation_id"]', form);
			var variationId = variationInput ? parseInt(variationInput.value, 10) || 0 : 0;
			var hidden = qs('input[name="add-to-cart"]', form);
			var productId = variationId || parseInt((hidden && hidden.value) || mainBtn.value || form.getAttribute('data-product_id') || '0', 10);
			if (!productId) { return; }
			e.preventDefault();
			var qtyInput = qs('input.qty', form);
			var body = new FormData();
			body.append('product_id', String(productId));
			body.append('quantity', qtyInput && qtyInput.value ? qtyInput.value : '1');
			qsa('.variations select', form).forEach(function (s) { if (s.name) { body.append(s.name, s.value); } });
			form.classList.add('is-submitting');
			mainBtn.classList.add('is-loading');
			mainBtn.setAttribute('aria-busy', 'true');
			var done = function () {
				form.classList.remove('is-submitting');
				mainBtn.classList.remove('is-loading');
				mainBtn.removeAttribute('aria-busy');
			};
			var fallback = function () {
				done();
				if (!hidden) {
					var extra = document.createElement('input');
					extra.type = 'hidden'; extra.name = 'add-to-cart'; extra.value = String(mainBtn.value || form.getAttribute('data-product_id') || productId);
					form.appendChild(extra);
				}
				form.submit(); // classic request: WooCommerce prints its validation notices.
			};
			fetch(cfg.ajaxUrl.replace('%%endpoint%%', 'add_to_cart'), { method: 'POST', body: body, credentials: 'same-origin' })
				.then(function (r) { return r.ok ? r.json() : Promise.reject(new Error('http')); })
				.then(function (res) {
					if (!res || res.error) {
						if (res && res.product_url) { fallback(); return; }
						throw new Error('add');
					}
					if (res.fragments) { $.each(res.fragments, function (key, value) { $(key).replaceWith(value); }); }
					done();
					$(document.body).trigger('added_to_cart', [res.fragments, res.cart_hash, $(mainBtn)]);
				})
				.catch(function () { done(); toast(i18n.addError || '', { type: 'error' }); });
		});
	}

	/* ---------- Gallery: zoom trigger icon, keyboard thumbnails, aria-current ---------- */
	var media = qs('.product__media', root);
	var thumbTpl = media ? media.getAttribute('data-thumb-label') || '%1$d / %2$d' : '%1$d / %2$d';
	var thumbObserver = null;

	function syncThumbs(g) {
		qsa('.flex-control-thumbs img', g).forEach(function (img) {
			if (img.classList.contains('flex-active')) { img.setAttribute('aria-current', 'true'); } else { img.removeAttribute('aria-current'); }
		});
	}

	function enhanceGallery() {
		var g = qs('.woocommerce-product-gallery', root);
		if (!g) { return; }
		var trig = qs('.woocommerce-product-gallery__trigger', g);
		if (trig && !trig.querySelector('svg')) { trig.innerHTML = icon('zoom', 20); }
		var thumbs = qsa('.flex-control-thumbs img', g);
		thumbs.forEach(function (img, i) {
			if (img.getAttribute('data-nabta-thumb')) { return; }
			img.setAttribute('data-nabta-thumb', '1');
			img.setAttribute('tabindex', '0');
			img.setAttribute('role', 'button');
			img.setAttribute('aria-label', thumbTpl.replace('%1$d', i + 1).replace('%2$d', thumbs.length));
		});
		syncThumbs(g);
		var nav = qs('.flex-control-thumbs', g);
		if (nav && 'MutationObserver' in window && !nav.getAttribute('data-nabta-observed')) {
			nav.setAttribute('data-nabta-observed', '1');
			if (thumbObserver) { thumbObserver.disconnect(); }
			thumbObserver = new MutationObserver(function () { syncThumbs(g); });
			thumbObserver.observe(nav, { attributes: true, subtree: true, attributeFilter: ['class'] });
		}
	}

	document.addEventListener('keydown', function (e) {
		var img = e.target && e.target.closest ? e.target.closest('.flex-control-thumbs img') : null;
		if (!img) { return; }
		if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); img.click(); return; }
		var keys = ['ArrowLeft', 'ArrowRight', 'Home', 'End'];
		if (keys.indexOf(e.key) < 0) { return; }
		var all = qsa('.flex-control-thumbs img', img.closest('.woocommerce-product-gallery'));
		var idx = all.indexOf(img);
		var forward = e.key === (isRtl ? 'ArrowLeft' : 'ArrowRight');
		var target = e.key === 'Home' ? 0 : e.key === 'End' ? all.length - 1 : forward ? (idx + 1) % all.length : (idx - 1 + all.length) % all.length;
		e.preventDefault();
		all[target].focus();
	});

	/* ---------- Sticky mobile bar: shows once the CTA row has scrolled out above ---------- */
	var sticky = qs('[data-nabta-sticky]');
	var cta = qs('.product__cta', root) || summary;
	if (sticky && cta && 'IntersectionObserver' in window) {
		var io = new IntersectionObserver(function (entries) {
			var en = entries[0];
			var past = !en.isIntersecting && en.boundingClientRect.top < 0;
			sticky.hidden = !past;
			document.body.classList.toggle('has-product-sticky', past);
		}, { threshold: 0 });
		io.observe(cta);
	}
	if (stickyBtn) {
		stickyBtn.addEventListener('click', function () {
			if (!mainBtn) { return; }
			if (mainDisabled()) { needsOptions(); return; }
			mainBtn.click();
		});
	}

	/* ---------- Tabs: automatic activation — arrows and Home/End move focus and select the tab (Enter/Space still work) ---------- */
	document.addEventListener('keydown', function (e) {
		var tab = e.target && e.target.closest ? e.target.closest('.wc-tabs a[role="tab"]') : null;
		if (!tab || e.altKey || e.ctrlKey || e.metaKey) { return; }
		if (['ArrowLeft', 'ArrowRight', 'Home', 'End'].indexOf(e.key) < 0) { return; }
		var tabs = qsa('a[role="tab"]', tab.closest('.wc-tabs'));
		var idx = tabs.indexOf(tab);
		if (idx < 0 || tabs.length < 2) { return; }
		var forward = e.key === (isRtl ? 'ArrowLeft' : 'ArrowRight');
		var target = e.key === 'Home' ? 0 : e.key === 'End' ? tabs.length - 1 : forward ? (idx + 1) % tabs.length : (idx - 1 + tabs.length) % tabs.length;
		e.preventDefault();
		e.stopPropagation(); // WooCommerce's own handler would only move focus; this one selects the tab as well.
		if (target === idx) { return; }
		tabs[target].focus();
		tabs[target].click(); // WooCommerce's click handler shows the panel and updates aria-selected/tabindex.
	}, true);

	/* ---------- Share: native sheet when available; app.js copies the link otherwise ---------- */
	document.addEventListener('click', function (e) {
		var b = e.target.closest ? e.target.closest('[data-nabta-share]') : null;
		if (!b || !navigator.share) { return; }
		e.preventDefault();
		e.stopPropagation();
		navigator.share({ title: b.getAttribute('data-share-title') || document.title, url: b.getAttribute('data-nabta-copy') || window.location.href }).catch(function () {});
	}, true);

	/* ---------- Init that must follow WooCommerce's own ready handlers ---------- */
	function ready() {
		enhanceGallery();
		if ($) {
			$(document.body).on('wc-product-gallery-after-init', function () { setTimeout(enhanceGallery, 0); });
		}
	}
	if ($) { $(ready); } else if (document.readyState === 'loading') { document.addEventListener('DOMContentLoaded', ready); } else { ready(); }
})();
