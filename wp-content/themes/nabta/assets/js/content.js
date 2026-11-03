/* Nabta content pages: policy table of contents (sticky on desktop), contact form validation and submit state, order tracking form polish. */
(function () {
	'use strict';
	var cfg = window.nabtaContent || {};
	var i18n = cfg.i18n || {};
	var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var qs = function (s, r) { return (r || document).querySelector(s); };
	var qsa = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };

	/* ---------- Policy pages: table of contents from the H2s of the article ---------- */
	(function toc() {
		var article = qs('.page-article');
		var prose = article && qs('.prose', article);
		if (!article || !prose || article.classList.contains('page-article--contact') || article.classList.contains('page-article--tracking')) { return; }
		var heads = qsa('h2', prose).filter(function (h) { return h.textContent.trim() !== '' && !h.closest('.woocommerce'); });
		if (heads.length < 3) { return; }

		var nav = document.createElement('nav');
		nav.className = 'page-toc';
		nav.setAttribute('aria-label', i18n.tocLabel || 'Table of contents');
		var details = document.createElement('details');
		details.className = 'page-toc__details';
		var summary = document.createElement('summary');
		summary.className = 'page-toc__summary';
		summary.innerHTML = '<span></span><svg class="icon" width="16" height="16" aria-hidden="true" focusable="false"><use href="#i-chevron-down"></use></svg>';
		summary.firstChild.textContent = i18n.onThisPage || 'On this page';
		var list = document.createElement('ol');
		list.className = 'page-toc__list';
		var links = [];
		heads.forEach(function (h, i) {
			if (!h.id) { h.id = 'section-' + (i + 1); }
			var li = document.createElement('li');
			var a = document.createElement('a');
			a.href = '#' + h.id;
			a.textContent = h.textContent.trim();
			li.appendChild(a);
			list.appendChild(li);
			links.push(a);
		});
		details.appendChild(summary);
		details.appendChild(list);
		nav.appendChild(details);
		article.classList.add('has-toc');
		article.insertBefore(nav, prose);
		var wrap = article.closest('.site-content');
		if (wrap) { wrap.classList.add('has-toc'); }

		// Desktop: always open, summary is a static title. Smaller screens: a collapsible block above the text.
		var mq = window.matchMedia('(min-width: 1024px)');
		function sync() {
			details.open = mq.matches;
			summary.tabIndex = mq.matches ? -1 : 0;
		}
		sync();
		if (mq.addEventListener) { mq.addEventListener('change', sync); } else if (mq.addListener) { mq.addListener(sync); }
		details.addEventListener('toggle', function () { if (mq.matches && !details.open) { details.open = true; } });
		list.addEventListener('click', function (e) {
			if (!mq.matches && e.target.closest('a')) { details.open = false; }
		});

		// Scroll spy: the last heading that passed the sticky header is the current section.
		function setCurrent(id) {
			links.forEach(function (a) {
				if (a.getAttribute('href') === '#' + id) { a.setAttribute('aria-current', 'location'); } else { a.removeAttribute('aria-current'); }
			});
		}
		var ticking = false;
		function spy() {
			ticking = false;
			var headerH = parseFloat(getComputedStyle(document.documentElement).getPropertyValue('--header-h')) || 72;
			var line = headerH + 32;
			var current = heads[0];
			for (var i = 0; i < heads.length; i++) {
				if (heads[i].getBoundingClientRect().top <= line) { current = heads[i]; } else { break; }
			}
			if (window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 2) { current = heads[heads.length - 1]; }
			setCurrent(current.id);
		}
		window.addEventListener('scroll', function () { if (!ticking) { ticking = true; window.requestAnimationFrame(spy); } }, { passive: true });
		window.addEventListener('resize', spy);
		spy();
	})();

	/* ---------- Contact form: inline validation (mirrors the server rules) and one submit at a time ---------- */
	(function contact() {
		var form = qs('.nabta-contact__form');
		if (!form) { return; }
		var btn = qs('button[type="submit"]', form);
		var rules = {
			nabta_name: function (v) { return v.trim().length >= 2 ? '' : (i18n.name || 'Enter your name.'); },
			nabta_email: function (v) { return /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v.trim()) ? '' : (i18n.email || 'Enter a valid e-mail address.'); },
			nabta_phone: function (v) {
				v = v.replace(/[^0-9+]/g, '').replace(/^(\+20|0020)/, '0');
				return v === '' || /^01[0125][0-9]{8}$/.test(v) ? '' : (i18n.phone || 'Enter an Egyptian mobile number (11 digits starting with 010, 011, 012 or 015).');
			},
			nabta_message: function (v) { return v.trim().length >= 10 ? '' : (i18n.message || 'Write a message of at least 10 characters.'); }
		};
		function wrapOf(input) { return input.closest('.nabta-field'); }
		function setError(input, msg) {
			var wrap = wrapOf(input);
			if (!wrap) { return; }
			var err = qs('.field-error', wrap);
			if (msg) {
				if (!err) {
					err = document.createElement('span');
					err.className = 'field-error';
					err.id = input.id + '-error';
					wrap.appendChild(err);
				}
				err.textContent = msg;
				wrap.classList.add('is-invalid');
				input.setAttribute('aria-invalid', 'true');
				input.setAttribute('aria-describedby', err.id);
			} else {
				if (err) { err.remove(); }
				wrap.classList.remove('is-invalid');
				input.removeAttribute('aria-invalid');
				input.removeAttribute('aria-describedby');
			}
		}
		function check(input) {
			var rule = rules[input.name];
			if (!rule) { return true; }
			var msg = rule(input.value);
			setError(input, msg);
			return !msg;
		}
		Object.keys(rules).forEach(function (name) {
			var input = form.elements[name];
			if (!input) { return; }
			input.addEventListener('blur', function () { if (input.value !== '' || input.required) { check(input); } });
			input.addEventListener('input', function () { var w = wrapOf(input); if (w && w.classList.contains('is-invalid')) { check(input); } });
		});
		form.addEventListener('submit', function (e) {
			if (form.getAttribute('data-busy') === '1') { e.preventDefault(); return; }
			var firstBad = null;
			Object.keys(rules).forEach(function (name) {
				var input = form.elements[name];
				if (input && !check(input) && !firstBad) { firstBad = input; }
			});
			if (firstBad) {
				e.preventDefault();
				firstBad.focus();
				firstBad.scrollIntoView({ block: 'center', behavior: reduced ? 'auto' : 'smooth' });
				return;
			}
			form.setAttribute('data-busy', '1');
			if (btn) { btn.classList.add('is-loading'); btn.setAttribute('aria-disabled', 'true'); }
		});
		window.addEventListener('pageshow', function () {
			form.removeAttribute('data-busy');
			if (btn) { btn.classList.remove('is-loading'); btn.removeAttribute('aria-disabled'); }
		});
		// After a submit the page returns to #nabta-contact (the form); bring the server notice above it into view.
		if (window.location.hash === '#nabta-contact') {
			var notice = qs('.nabta-contact .nabta-notice');
			if (notice) {
				notice.id = 'nabta-contact-notice';
				notice.setAttribute('tabindex', '-1');
				window.setTimeout(function () {
					notice.scrollIntoView({ block: 'start', behavior: 'auto' });
					notice.focus({ preventScroll: true });
				}, 0);
			}
		}
	})();

	/* ---------- Order tracking: keyboard hints on the inputs, one submit at a time ---------- */
	(function tracking() {
		var form = qs('form.track_order');
		if (!form) { return; }
		var id = qs('#orderid', form);
		var email = qs('#order_email', form);
		if (id) { id.setAttribute('inputmode', 'numeric'); id.setAttribute('autocomplete', 'off'); }
		if (email) { email.setAttribute('inputmode', 'email'); email.setAttribute('autocomplete', 'email'); email.setAttribute('spellcheck', 'false'); }
		var btn = qs('button[type="submit"]', form);
		form.addEventListener('submit', function (e) {
			if (form.getAttribute('data-busy') === '1') { e.preventDefault(); return; }
			form.setAttribute('data-busy', '1');
			if (btn) { btn.classList.add('is-loading'); btn.setAttribute('aria-disabled', 'true'); }
		});
		window.addEventListener('pageshow', function () {
			form.removeAttribute('data-busy');
			if (btn) { btn.classList.remove('is-loading'); btn.removeAttribute('aria-disabled'); }
		});
	})();
})();
