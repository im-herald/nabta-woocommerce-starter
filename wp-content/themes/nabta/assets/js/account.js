/* Nabta account: auth tabs (login / registration), registration pre-check with visible errors, notice focus, submit guard,
   wishlist feedback through the theme toast. */
(function () {
	'use strict';
	var cfg = window.nabtaAccount || { i18n: {} };
	var i18n = cfg.i18n || {};
	var app = window.nabtaConfig || {};
	var $ = window.jQuery;
	var qs = function (s, r) { return (r || document).querySelector(s); };
	var qsa = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
	var rtl = document.documentElement.getAttribute('dir') === 'rtl';

	/* ---------- Auth tabs: one WooCommerce form at a time; links keep working without JS ---------- */
	var tablist = qs('[data-auth-tabs]');
	var panels = qsa('[data-auth-panel]');
	var activate = function () {};
	if (tablist) {
		var tabs = qsa('[role="tab"]', tablist);

		activate = function (name, focusTab) {
			tabs.forEach(function (t) {
				var on = t.getAttribute('data-auth-tab') === name;
				t.setAttribute('aria-selected', on ? 'true' : 'false');
				t.tabIndex = on ? 0 : -1;
				if (on && focusTab) { t.focus(); }
			});
			panels.forEach(function (p) { p.hidden = p.getAttribute('data-auth-panel') !== name; });
			try {
				var url = new URL(window.location.href);
				if (name === 'register') { url.searchParams.set('action', 'register'); } else { url.searchParams.delete('action'); }
				url.hash = '';
				window.history.replaceState(null, '', url.toString());
			} catch (err) { /* older browsers: the links still carry the state */ }
		};
		var focusFirstField = function (name) {
			var first = qs('[data-auth-panel="' + name + '"] input:not([type="hidden"]):not([type="checkbox"])');
			if (first) { first.focus({ preventScroll: true }); }
		};

		tabs.forEach(function (t, i) {
			t.addEventListener('click', function (e) {
				e.preventDefault();
				activate(t.getAttribute('data-auth-tab'), false);
				focusFirstField(t.getAttribute('data-auth-tab'));
			});
			t.addEventListener('keydown', function (e) {
				var forward = rtl ? e.key === 'ArrowLeft' : e.key === 'ArrowRight';
				var backward = rtl ? e.key === 'ArrowRight' : e.key === 'ArrowLeft';
				var next;
				if (forward) { next = i + 1; } else if (backward) { next = i - 1; } else if (e.key === 'Home') { next = 0; } else if (e.key === 'End') { next = tabs.length - 1; } else { return; }
				e.preventDefault();
				next = (next + tabs.length) % tabs.length;
				activate(tabs[next].getAttribute('data-auth-tab'), true);
			});
		});
		qsa('[data-auth-switch]').forEach(function (a) {
			a.addEventListener('click', function (e) {
				e.preventDefault();
				activate(a.getAttribute('data-auth-switch'), false);
				focusFirstField(a.getAttribute('data-auth-switch'));
			});
		});
		if (window.location.hash === '#register') { activate('register', false); }
	}

	/* ---------- Notices: a server-rendered notice sits inside its panel; make that panel the active one and move focus to it ---------- */
	var focusNotice = function (el) {
		if (!el) { return; }
		if (!el.hasAttribute('tabindex')) { el.setAttribute('tabindex', '-1'); }
		el.focus();
	};
	var serverNotice = qs('[data-auth-notices] .woocommerce-error, [data-auth-notices] .woocommerce-message, [data-auth-notices] .woocommerce-info');
	if (serverNotice) {
		var noticePanel = serverNotice.closest('[data-auth-panel]');
		if (noticePanel && noticePanel.hidden) { activate(noticePanel.getAttribute('data-auth-panel'), false); }
		focusNotice(serverNotice);
	}

	/* ---------- Registration pre-check: the same rules nabta-core applies on the server, shown inline before the round trip ---------- */
	var phoneRe = new RegExp(cfg.phonePattern || '^01[0125][0-9]{8}$');
	var emailRe = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
	var labelOf = function (input) {
		var label = input.id ? qs('label[for="' + input.id + '"]') : null;
		if (!label) { return input.name || ''; }
		var clone = label.cloneNode(true);
		qsa('.required, .screen-reader-text, .optional', clone).forEach(function (n) { n.parentNode.removeChild(n); });
		return clone.textContent.replace(/\s+/g, ' ').trim();
	};
	var describedBy = function (input) { return (input.getAttribute('aria-describedby') || '').split(/\s+/).filter(Boolean); };
	var clearFieldError = function (input) {
		var row = input.closest('.form-row');
		if (row) { row.classList.remove('woocommerce-invalid', 'woocommerce-invalid-required-field'); }
		input.removeAttribute('aria-invalid');
		var err = input.id ? document.getElementById(input.id + '-error') : null;
		if (!err) { return; }
		var ids = describedBy(input).filter(function (id) { return id !== err.id; });
		if (ids.length) { input.setAttribute('aria-describedby', ids.join(' ')); } else { input.removeAttribute('aria-describedby'); }
		err.parentNode.removeChild(err);
	};
	var setFieldError = function (input, message) {
		var row = input.closest('.form-row');
		if (row) { row.classList.add('woocommerce-invalid', 'woocommerce-invalid-required-field'); }
		input.setAttribute('aria-invalid', 'true');
		if (!input.id) { return; }
		var err = document.createElement('span');
		err.className = 'field-error';
		err.id = input.id + '-error';
		err.textContent = message;
		(row || input.parentNode).appendChild(err);
		var ids = describedBy(input);
		if (ids.indexOf(err.id) === -1) { ids.push(err.id); }
		input.setAttribute('aria-describedby', ids.join(' '));
	};
	var validateRegister = function (form) {
		var errors = [];
		qsa('input[required]:not([type="hidden"]):not([type="checkbox"]):not([type="radio"])', form).forEach(function (input) {
			clearFieldError(input);
			var value = input.value.trim();
			var message = '';
			if (!value) {
				message = (i18n.required || '%s').replace('%s', labelOf(input));
			} else if (input.type === 'email' && !emailRe.test(value)) {
				message = i18n.email || '';
			} else if (input.name === 'nabta_phone') {
				var digits = value.replace(/[^0-9+]/g, '').replace(/^(\+20|0020)/, '0');
				if (!phoneRe.test(digits)) { message = i18n.phone || ''; }
			}
			if (message) {
				setFieldError(input, message);
				errors.push(message);
			}
		});
		return errors;
	};
	var noticeBox = function (form) {
		var panel = form.closest('[data-auth-panel]');
		return panel ? qs('[data-auth-notices]', panel) : null;
	};
	var showSummary = function (form, messages) {
		var box = noticeBox(form);
		if (!box) { return null; }
		box.innerHTML = '';
		var list = document.createElement('ul');
		list.className = 'woocommerce-error';
		list.setAttribute('role', 'alert');
		list.setAttribute('tabindex', '-1');
		list.setAttribute('data-client-notice', '');
		messages.forEach(function (m) {
			var li = document.createElement('li');
			li.textContent = m;
			list.appendChild(li);
		});
		box.appendChild(list);
		return list;
	};
	var clearSummary = function (form) {
		var box = noticeBox(form);
		var list = box ? qs('[data-client-notice]', box) : null;
		if (list && !qs('[aria-invalid="true"]', form)) { list.parentNode.removeChild(list); }
	};

	/* ---------- Submit guard: pre-check (registration), then one submission per form with a loading state on the button ---------- */
	qsa('[data-auth-form]').forEach(function (form) {
		var busy = false;
		var btn = form.querySelector('button[type="submit"]');
		var isRegister = form.classList.contains('register');
		var reset = function () { busy = false; if (btn) { btn.classList.remove('is-loading'); btn.removeAttribute('aria-disabled'); } };
		if (isRegister) {
			form.addEventListener('input', function (e) {
				var input = e.target;
				if (input && input.getAttribute && input.getAttribute('aria-invalid') === 'true') {
					clearFieldError(input);
					clearSummary(form);
				}
			});
		}
		form.addEventListener('submit', function (e) {
			if (isRegister) {
				var errors = validateRegister(form);
				if (errors.length) {
					e.preventDefault();
					focusNotice(showSummary(form, errors) || qs('[aria-invalid="true"]', form));
					return;
				}
			}
			if (busy) { e.preventDefault(); return; }
			busy = true;
			// Mark after the submit event has been dispatched so the button's name/value still reach the server.
			setTimeout(function () { if (btn) { btn.classList.add('is-loading'); btn.setAttribute('aria-disabled', 'true'); } }, 0);
			setTimeout(reset, 10000);
		});
		window.addEventListener('pageshow', reset);
	});

	/* ---------- Wishlist page: theme toast + mini-cart instead of the plugin dialog ---------- */
	if ($ && qs('.wishlist')) {
		var lastAction = '';
		document.addEventListener('click', function (e) {
			var b = e.target.closest('button[name="tinvwl-add-to-cart"], button[name="tinvwl-remove"], button[name^="tinvwl-action-"]');
			if (b) { lastAction = b.name === 'tinvwl-remove' ? 'remove' : 'cart'; }
		}, true);

		var openMiniCart = function () {
			var opened = false;
			var open = function () {
				if (opened) { return; }
				opened = true;
				var trigger = qs('[data-nabta-drawer="mini-cart"]');
				if (trigger) { trigger.click(); }
			};
			// The plugin asks WooCommerce to refresh the cart fragments; open once they have arrived.
			$(document.body).one('wc_fragments_refreshed', open);
			setTimeout(open, 1500);
		};

		$(document.body).on('tinvwl_wishlist_ajax_response', function (e, ctx, response) {
			qsa('body > .tinv-wishlist .tinv-modal').forEach(function (m) { m.remove(); });
			if (!response || !window.nabtaToast) { return; }
			var text = '';
			if (typeof response.msg === 'string' && response.msg) {
				var d = document.createElement('div');
				d.innerHTML = response.msg;
				var t = d.querySelector('.tinv-txt');
				text = (t ? t.textContent : d.textContent).replace(/\s+/g, ' ').trim();
			}
			if (response.status === false) {
				window.nabtaToast(text || i18n.error || '', { type: 'error' });
			} else if (lastAction === 'cart') {
				window.nabtaToast(text || i18n.cartAdded || '', { actionText: i18n.viewCart, actionHref: app.cartUrl, duration: 3500 });
				openMiniCart();
			} else if (lastAction === 'remove') {
				window.nabtaToast(text || i18n.wishlistRemoved || '', { duration: 3000 });
			}
			lastAction = '';
		});
	}
})();
