/**
 * Age Access Verifier - Modal Focus & Scroll Lock Controller
 */

(function($) {
	'use strict';

	window.AAV_Popup = {
		init: function() {
			var $overlay = $('#aav-popup-overlay');
			if ($overlay.length) {
				this.openModal($overlay);
				this.trapFocus($overlay);
			}
		},

		openModal: function($overlay) {
			$('body').addClass('aav-locked');
			$overlay.removeClass('aav-fade-out');

			// Focus first input field.
			setTimeout(function() {
				$overlay.find('select, input:not([type="hidden"]), button').first().focus();
			}, 100);
		},

		closeModal: function($overlay, callback) {
			$overlay.addClass('aav-fade-out');
			$('body').removeClass('aav-locked');

			setTimeout(function() {
				$overlay.remove();
				if (typeof callback === 'function') {
					callback();
				}
			}, 400);
		},

		trapFocus: function($element) {
			var focusableSelectors = 'a[href], area[href], input:not([disabled]):not([type="hidden"]), select:not([disabled]), textarea:not([disabled]), button:not([disabled]), [tabindex="0"]';

			$(document).on('keydown', function(e) {
				if (!$('#aav-popup-overlay').length) {
					return;
				}

				if (e.key === 'Tab' || e.keyCode === 9) {
					var focusables = $element.find(focusableSelectors);
					if (!focusables.length) {
						e.preventDefault();
						return;
					}

					var firstFocusable = focusables.first()[0];
					var lastFocusable = focusables.last()[0];

					if (e.shiftKey) {
						if (document.activeElement === firstFocusable) {
							e.preventDefault();
							lastFocusable.focus();
						}
					} else {
						if (document.activeElement === lastFocusable) {
							e.preventDefault();
							firstFocusable.focus();
						}
					}
				}
			});
		}
	};

	$(document).ready(function() {
		window.AAV_Popup.init();
	});

})(jQuery);
