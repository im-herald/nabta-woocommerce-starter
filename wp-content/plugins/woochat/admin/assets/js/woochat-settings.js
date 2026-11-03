/**
 * WooCHAT Settings JavaScript
 *
 * Handles section-level show/hide toggles, feature-level cascade,
 * and media uploader integration for the settings page.
 */

(function () {
	'use strict';

	// Section-level show/hide.
	function initSectionToggles() {
		var toggles = document.querySelectorAll('.woochat-section-toggle');
		for (var i = 0; i < toggles.length; i++) {
			updateSectionVisibility(toggles[i]);
			toggles[i].addEventListener('change', function () {
				updateSectionVisibility(this);
			});
		}
	}

	function updateSectionVisibility(checkbox) {
		var section = checkbox.closest('.woochat-section');
		if (!section) {
			return;
		}
		var body = section.querySelector('.woochat-section-body');
		if (!body) {
			return;
		}
		if (checkbox.checked) {
			body.style.display = 'block';
			section.setAttribute('data-section-enabled', '1');
		} else {
			body.style.display = 'none';
			section.setAttribute('data-section-enabled', '0');
		}
	}

	// Feature-level cascade for sub-options.
	function initFeatureToggles() {
		var form = document.querySelector('.woochat-settings-form');
		if (!form) {
			return;
		}

		form.addEventListener('change', function (e) {
			var target = e.target;
			var toggleParent = target.getAttribute('data-toggle-for') || target.id;
			if (!toggleParent) {
				return;
			}

			// Find containers with data-toggle-parent matching the target id.
			var containers = document.querySelectorAll('[data-toggle-parent]');
			for (var i = 0; i < containers.length; i++) {
				if (containers[i].getAttribute('data-toggle-parent') === toggleParent) {
					containers[i].style.display = target.checked ? 'block' : 'none';
				}
			}
		});

		// Set initial visibility for feature toggle sub-options.
		var toggleParents = document.querySelectorAll('[data-toggle-parent]');
		for (var i = 0; i < toggleParents.length; i++) {
			var parentName = toggleParents[i].getAttribute('data-toggle-parent');
			var parentCheckbox = document.getElementById(parentName);
			if (parentCheckbox) {
				toggleParents[i].style.display = parentCheckbox.checked ? 'block' : 'none';
			}
		}
	}

	// AI sub-options enable/disable based on API key.
	function initAiKeyToggle() {
		var apiKeyInput = document.getElementById('ai_api_key');
		if (!apiKeyInput) {
			return;
		}

		function toggleAiSubOptions() {
			var hasKey = apiKeyInput.value.trim().length > 0;
			var subOptions = document.querySelectorAll('.woochat-ai-sub-option');
			for (var i = 0; i < subOptions.length; i++) {
				var inputs = subOptions[i].querySelectorAll('input, textarea, select');
				for (var j = 0; j < inputs.length; j++) {
					inputs[j].disabled = !hasKey;
				}
			}

			var notice = document.querySelector('.woochat-ai-key-notice');
			if (notice) {
				notice.style.display = hasKey ? 'none' : '';
			}
		}

		apiKeyInput.addEventListener('input', toggleAiSubOptions);
		toggleAiSubOptions();
	}

	// Media uploader fallback for avatar.
	function initMediaUploader() {
		var uploadBtn = document.querySelector('.woochat-avatar-upload');
		if (!uploadBtn) {
			return;
		}

		var frame;

		uploadBtn.addEventListener('click', function (e) {
			e.preventDefault();

			if (typeof wp === 'undefined' || typeof wp.media === 'undefined') {
				return;
			}

			if (!frame) {
				frame = wp.media({
					title: woochatSettingsL10n.avatarTitle || 'Select Avatar',
					button: { text: woochatSettingsL10n.avatarSelect || 'Select' },
					multiple: false,
					library: { type: 'image' },
				});

				frame.on('select', function () {
					var attachment = frame.state().get('selection').first().toJSON();
					var hiddenInput = document.getElementById('widget_avatar_attachment_id');
					if (hiddenInput) {
						hiddenInput.value = attachment.id;
					}

					var preview = document.querySelector('.woochat-avatar-preview');
					if (preview) {
						preview.style.display = 'block';
						preview.innerHTML = '<img src="' + attachment.url + '" style="max-width:80px;max-height:80px;border-radius:4px;" alt="" /><a href="#" class="woochat-avatar-remove">' + (woochatSettingsL10n.removeText || 'Remove') + '</a>';
					}
				});
			}

			frame.open();
		});

		// Remove avatar.
		document.addEventListener('click', function (e) {
			if (e.target.classList.contains('woochat-avatar-remove')) {
				e.preventDefault();
				var hiddenInput = document.getElementById('widget_avatar_attachment_id');
				if (hiddenInput) {
					hiddenInput.value = '0';
				}
				var preview = document.querySelector('.woochat-avatar-preview');
				if (preview) {
					preview.style.display = 'none';
					preview.innerHTML = '';
				}
			}
		});
	}

	// Brand colour: keep the hex text field and the native swatch picker in sync.
	function initColorFields() {
		var swatches = document.querySelectorAll('input[type="color"][data-color-for]');
		for (var i = 0; i < swatches.length; i++) {
			(function (swatch) {
				var text = document.getElementById(swatch.getAttribute('data-color-for'));
				if (!text) {
					return;
				}
				swatch.addEventListener('input', function () {
					text.value = swatch.value;
				});
				text.addEventListener('input', function () {
					if (/^#[0-9a-fA-F]{6}$/.test(text.value)) {
						swatch.value = text.value;
					}
				});
			})(swatches[i]);
		}
	}

	// Initialize.
	document.addEventListener('DOMContentLoaded', function () {
		initSectionToggles();
		initFeatureToggles();
		initAiKeyToggle();
		initMediaUploader();
		initColorFields();
	});
})();