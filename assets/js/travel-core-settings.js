/**
 * Travel Core — Settings page interactions (tabs, color swatch, hero preview).
 */
(function () {
	'use strict';

	function initTabs(root) {
		var tabs = root.querySelectorAll('[data-tc-tab]');
		var panels = root.querySelectorAll('[data-tc-panel]');

		tabs.forEach(function (tab) {
			tab.addEventListener('click', function () {
				var target = tab.getAttribute('data-tc-tab');

				tabs.forEach(function (item) {
					var active = item === tab;
					item.classList.toggle('is-active', active);
					item.setAttribute('aria-selected', active ? 'true' : 'false');
				});

				panels.forEach(function (panel) {
					var isActive = panel.getAttribute('data-tc-panel') === target;
					panel.hidden = !isActive;
				});
			});
		});
	}

	function initColorFields(root) {
		root.querySelectorAll('.tc-color-field').forEach(function (field) {
			var input = field.querySelector('input[type="color"]');
			var label = field.querySelector('span');
			if (!input || !label) {
				return;
			}

			input.addEventListener('input', function () {
				label.textContent = input.value;
			});
		});
	}

	function initHeroPreviews(root) {
		root.querySelectorAll('[data-tc-hero-preview]').forEach(function (preview) {
			var key = preview.getAttribute('data-tc-hero-preview');
			var input = root.querySelector('[data-tc-hero-input="' + key + '"]');
			if (!input) {
				return;
			}

			input.addEventListener('input', function () {
				var url = input.value.trim();
				var safe = /^(https?:\/\/|\/)/i.test(url);
				preview.style.backgroundImage = safe && url ? 'url("' + url.replace(/"/g, '') + '")' : '';
			});
		});
	}

	function initModelCards(root) {
		var inputs = root.querySelectorAll('.tc-model-card input[type="radio"]');
		if (!inputs.length) {
			return;
		}

		function sync() {
			inputs.forEach(function (input) {
				var card = input.closest('.tc-model-card');
				if (card) {
					card.classList.toggle('is-selected', input.checked);
				}
			});
		}

		inputs.forEach(function (input) {
			input.addEventListener('change', sync);
		});

		sync();
	}

	document.addEventListener('DOMContentLoaded', function () {
		var root = document.querySelector('.tc-settings-modern');
		if (!root) {
			return;
		}

		initTabs(root);
		initColorFields(root);
		initHeroPreviews(root);
		initModelCards(root);
	});
})();
