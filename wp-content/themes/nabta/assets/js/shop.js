/* Nabta shop: one filter form that lives in the rail (desktop) or the sheet (small screens), clean URL building,
   dual-thumb price range, live result count in the sheet, sort and navigation busy states, "show more" lists. */
(function () {
	'use strict';
	var cfg = window.nabtaShop || {};
	var i18n = cfg.i18n || {};
	var qs = function (s, r) { return (r || document).querySelector(s); };
	var qsa = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };

	var form = qs('#shop-filters');
	var rail = qs('#shop-rail');
	var sheet = qs('#shop-sheet');
	var sheetBody = sheet ? qs('[data-shop-sheet-body]', sheet) : null;
	var applyBtn = sheet ? qs('[data-shop-apply]', sheet) : null;
	var applyText = applyBtn ? qs('[data-shop-apply-text]', applyBtn) : null;
	var main = qs('#shop-main');
	var toolbar = qs('[data-nabta-toolbar]');
	var mq = window.matchMedia('(max-width: 1023px)');
	var inSheet = false;
	var navigating = false;

	/* ---------- Busy states (cleared again when the page is restored from bfcache) ---------- */
	function busy() {
		if (main) { main.classList.add('is-busy'); }
		if (toolbar) { toolbar.classList.add('is-busy'); }
		if (form) { form.setAttribute('aria-busy', 'true'); }
		if (applyBtn) { applyBtn.classList.add('is-loading'); }
	}
	function idle() {
		navigating = false;
		if (main) { main.classList.remove('is-busy'); }
		if (toolbar) { toolbar.classList.remove('is-busy'); }
		if (form) { form.removeAttribute('aria-busy'); }
		if (applyBtn) { applyBtn.classList.remove('is-loading'); }
	}
	window.addEventListener('pageshow', function (e) { if (e.persisted) { idle(); } });

	/* ---------- Sort: WooCommerce submits on change when jQuery is present; we add the busy state ---------- */
	qsa('.woocommerce-ordering select.orderby').forEach(function (sel) {
		sel.addEventListener('change', function () {
			busy();
			if (!window.jQuery && sel.form) { sel.form.submit(); }
		});
	});

	/* ---------- Links that reload the listing ---------- */
	document.addEventListener('click', function (e) {
		if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey) { return; }
		var a = e.target.closest('.shop-chip, .shop-chips__reset, .shop-facet__link, .shop-rail__reset, .woocommerce-pagination a, .shop-sheet__foot a');
		if (a) { busy(); }
	});

	if (!form) { return; }

	/* ---------- Placement: rail on wide screens, sheet below 1024px ---------- */
	function place() {
		if (!sheetBody || !rail) { return; }
		var toSheet = mq.matches;
		if (toSheet && form.parentNode !== sheetBody) {
			sheetBody.appendChild(form);
		} else if (!toSheet && form.parentNode !== rail) {
			rail.appendChild(form);
			if (sheet && sheet.open) { sheet.close(); }
		}
		inSheet = toSheet;
	}
	place();
	if (mq.addEventListener) { mq.addEventListener('change', place); } else if (mq.addListener) { mq.addListener(place); }

	/* ---------- Price: number inputs mirrored by a dual-thumb range; min never exceeds max.
	   The range step comes from PHP (about 200 stops over the bounds); the number inputs stay exact. ---------- */
	var minInput = qs('input[name="min_price"]', form);
	var maxInput = qs('input[name="max_price"]', form);
	var range = qs('[data-shop-range]', form);
	var rMin = range ? qs('[data-range="min"]', range) : null;
	var rMax = range ? qs('[data-range="max"]', range) : null;
	var lo = minInput ? parseFloat(minInput.getAttribute('data-bound')) : 0;
	var hi = maxInput ? parseFloat(maxInput.getAttribute('data-bound')) : 0;
	if (isNaN(lo)) { lo = 0; }
	if (isNaN(hi)) { hi = 0; }

	function clampPair(a, b) {
		a = isNaN(a) ? lo : Math.min(hi, Math.max(lo, a));
		b = isNaN(b) ? hi : Math.min(hi, Math.max(lo, b));
		return [Math.min(a, b), Math.max(a, b)];
	}
	function paint(a, b) {
		if (!range || hi <= lo) { return; }
		range.style.setProperty('--lo', String((a - lo) / (hi - lo)));
		range.style.setProperty('--hi', String((b - lo) / (hi - lo)));
		// When both thumbs sit at the top end, the min thumb must stay reachable.
		if (rMin) { rMin.style.zIndex = a >= hi - (hi - lo) * 0.05 ? '3' : ''; }
	}
	function normalisePrices() {
		if (!minInput || !maxInput) { return; }
		var p = clampPair(parseFloat(minInput.value), parseFloat(maxInput.value));
		minInput.value = String(p[0]);
		maxInput.value = String(p[1]);
		if (rMin && rMax) { rMin.value = String(p[0]); rMax.value = String(p[1]); }
		paint(p[0], p[1]);
	}
	if (minInput && maxInput && range && rMin && rMax && hi > lo) {
		range.hidden = false;
		var fromRange = function (which) {
			// Only the moved thumb writes its input: the other thumb sits on a step while its input may hold an exact typed value.
			var curLo = parseFloat(minInput.value), curHi = parseFloat(maxInput.value);
			if (isNaN(curLo)) { curLo = lo; }
			if (isNaN(curHi)) { curHi = hi; }
			if (which === 'min') {
				var a = parseFloat(rMin.value);
				if (a > curHi) { a = curHi; rMin.value = String(a); }
				minInput.value = String(a);
				curLo = a;
			} else {
				var b = parseFloat(rMax.value);
				if (b < curLo) { b = curLo; rMax.value = String(b); }
				maxInput.value = String(b);
				curHi = b;
			}
			paint(curLo, curHi);
		};
		rMin.addEventListener('input', function () { fromRange('min'); });
		rMax.addEventListener('input', function () { fromRange('max'); });
		minInput.addEventListener('input', function () {
			var p = clampPair(parseFloat(minInput.value), parseFloat(maxInput.value));
			rMin.value = String(p[0]); rMax.value = String(p[1]); paint(p[0], p[1]);
		});
		maxInput.addEventListener('input', function () {
			var p = clampPair(parseFloat(minInput.value), parseFloat(maxInput.value));
			rMin.value = String(p[0]); rMax.value = String(p[1]); paint(p[0], p[1]);
		});
		normalisePrices();
	}

	/* ---------- URL building: one comma-joined value per filter, no empties, bounds dropped ---------- */
	function readForm() {
		normalisePrices();
		var seen = {};
		var order = [];
		new FormData(form).forEach(function (value, key) {
			value = String(value).trim();
			if (value === '' || key.indexOf('query_type_') === 0) { return; }
			if (key === 'min_price' && parseFloat(value) === lo) { return; }
			if (key === 'max_price' && parseFloat(value) === hi) { return; }
			if (!seen.hasOwnProperty(key)) { order.push(key); seen[key] = value; } else { seen[key] += ',' + value; }
		});
		qsa('input[data-query-type-for]', form).forEach(function (h) {
			var target = h.getAttribute('data-query-type-for');
			if (seen[target]) { order.push(h.name); seen[h.name] = h.value; }
		});
		return { keys: order, values: seen };
	}
	function buildQuery() {
		var data = readForm();
		var params = new URLSearchParams();
		data.keys.forEach(function (k) { params.append(k, data.values[k]); });
		return params.toString().replace(/%2C/gi, ',');
	}
	function navigate() {
		if (navigating) { return; }
		navigating = true;
		var q = buildQuery();
		var action = form.getAttribute('action') || window.location.pathname;
		busy();
		window.location.assign(q ? action + (action.indexOf('?') > -1 ? '&' : '?') + q : action);
	}
	form.addEventListener('submit', function (e) { e.preventDefault(); navigate(); });

	/* ---------- Desktop: checkboxes and price apply on change; sheet: refresh the live count ---------- */
	var autoTimer = null;
	form.addEventListener('change', function (e) {
		if (inSheet) { liveCount(); return; }
		var t = e.target;
		if (t && t.matches && t.matches('input[type="checkbox"], input[type="range"], input[type="number"]')) {
			clearTimeout(autoTimer);
			autoTimer = setTimeout(navigate, t.type === 'checkbox' ? 300 : 500);
		}
	});

	/* ---------- Live count (Store API) for the sheet's apply button ---------- */
	var countTimer = null;
	var controller = null;
	function pluralIndex(n) {
		if (n === 0) { return 0; }
		if (n === 1) { return 1; }
		if (n === 2) { return 2; }
		if (n % 100 >= 3 && n % 100 <= 10) { return 3; }
		if (n % 100 >= 11) { return 4; }
		return 5;
	}
	function showText(n) {
		var forms = cfg.showForms || [];
		var f = forms[pluralIndex(n)] || forms[forms.length - 1] || '%d';
		return f.replace('%d', String(n));
	}
	function storeParams() {
		var data = readForm();
		var v = data.values;
		var ctx = cfg.context || {};
		var unit = Math.pow(10, parseInt(cfg.minorUnit, 10) || 0);
		var p = new URLSearchParams();
		p.set('per_page', '1');
		p.set('_fields', 'id');
		if (ctx.search) { p.set('search', ctx.search); }
		var cat = v.product_cat || ctx.category;
		if (cat) { p.set('category', cat); }
		var brand = v.product_brand || ctx.brand;
		if (brand) { p.set('brand', brand); }
		if (ctx.tag) { p.set('tag', ctx.tag); }
		if (v.on_sale === '1') { p.set('on_sale', 'true'); }
		if (v.filter_stock_status) { v.filter_stock_status.split(',').forEach(function (s) { p.append('stock_status[]', s); }); }
		if (v.min_price) { p.set('min_price', String(Math.round(parseFloat(v.min_price) * unit))); }
		if (v.max_price) { p.set('max_price', String(Math.round(parseFloat(v.max_price) * unit))); }
		var i = 0;
		data.keys.forEach(function (k) {
			if (k.indexOf('filter_') !== 0 || k === 'filter_stock_status') { return; }
			var name = k.slice(7);
			p.set('attributes[' + i + '][attribute]', 'pa_' + name);
			v[k].split(',').forEach(function (slug) { p.append('attributes[' + i + '][slug][]', slug); });
			p.set('attributes[' + i + '][operator]', v['query_type_' + name] === 'and' ? 'and' : 'in');
			i++;
		});
		return p.toString();
	}
	function liveCount() {
		if (!applyText || !cfg.countUrl || typeof window.fetch !== 'function') { return; }
		clearTimeout(countTimer);
		countTimer = setTimeout(function () {
			if (controller) { controller.abort(); }
			controller = new AbortController();
			applyBtn.setAttribute('aria-busy', 'true');
			fetch(cfg.countUrl + '?' + storeParams(), { signal: controller.signal, headers: { Accept: 'application/json' }, credentials: 'same-origin' })
				.then(function (r) {
					if (!r.ok) { throw new Error(String(r.status)); }
					var n = parseInt(r.headers.get('X-WP-Total'), 10);
					if (isNaN(n)) { throw new Error('count'); }
					applyText.textContent = showText(n);
				})
				.catch(function (err) { if (!err || err.name !== 'AbortError') { applyText.textContent = i18n.apply || ''; } })
				.finally(function () { applyBtn.removeAttribute('aria-busy'); });
		}, 350);
	}

	/* ---------- Long lists: show the first six, reveal the rest on demand ---------- */
	qsa('[data-collapsible]', form).forEach(function (list) {
		var limit = parseInt(list.getAttribute('data-collapsible'), 10) || 6;
		var items = qsa(':scope > li', list);
		if (items.length <= limit + 1) { return; }
		var hiddenChecked = items.slice(limit).some(function (li) { var c = li.querySelector('input'); return c && c.checked; });
		if (hiddenChecked) { return; }
		list.classList.add('is-collapsed');
		var btn = document.createElement('button');
		btn.type = 'button';
		btn.className = 'shop-more';
		btn.setAttribute('aria-expanded', 'false');
		var label = function () {
			var collapsed = list.classList.contains('is-collapsed');
			btn.textContent = collapsed ? (i18n.more || '') + ' (' + (items.length - limit) + ')' : (i18n.less || '');
			btn.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
		};
		label();
		btn.addEventListener('click', function () { list.classList.toggle('is-collapsed'); label(); });
		list.insertAdjacentElement('afterend', btn);
	});
})();
