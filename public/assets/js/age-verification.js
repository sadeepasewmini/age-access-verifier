/**
 * Age Access Verifier - Core AJAX Verification Handler
 */

(function($) {
	'use strict';

	$(document).ready(function() {
		// Listen to all AAV forms (popup, strict gate, or shortcode).
		$(document).on('submit', '.aav-form', function(e) {
			e.preventDefault();

			var $form     = $(this);
			var $btn      = $form.find('.aav-submit-btn');
			var $spinner  = $form.find('.aav-btn-spinner');
			var $btnText  = $form.find('.aav-btn-text');
			var $alert    = $form.find('.aav-alert-box');
			var $cardBody = $form.closest('.aav-card-body, .aav-verification-container');

			// Hide prior alerts.
			$alert.removeClass('aav-alert-error aav-alert-success').addClass('aav-hidden').empty();

			// Gather inputs.
			var day   = $form.find('select[name="dob_day"]').val();
			var month = $form.find('select[name="dob_month"]').val();
			var year  = $form.find('select[name="dob_year"]').val();
			var dob   = $form.find('input[name="dob"]').val();

			// Validation.
			var hasDmy = (day && month && year);
			var hasDob = Boolean(dob);

			if (!hasDmy && !hasDob) {
				showAlert($alert, 'error', aavPublicVars.strings.requiredDob);
				return;
			}

			// Prepare request payload.
			var formData = $form.serializeArray();
			formData.push({ name: 'nonce', value: aavPublicVars.nonce });

			// Set Loading UI.
			$btn.prop('disabled', true);
			$spinner.removeClass('aav-hidden');
			var originalBtnText = $btnText.text();
			$btnText.text(aavPublicVars.strings.verifying);

			$.ajax({
				url: aavPublicVars.ajaxUrl,
				type: 'POST',
				data: $.param(formData),
				dataType: 'json',
				success: function(response) {
					if (response && response.success && response.data.status === 'allowed') {
						// Access Granted!
						handleSuccess($cardBody, $alert, response.data);
					} else if (response && response.data && response.data.status === 'blocked') {
						// Access Denied (Underage)
						handleBlocked($cardBody, response.data);
					} else {
						// Validation Error (e.g. invalid date or leap year issue)
						var errorMsg = (response && response.data && response.data.message) ? response.data.message : aavPublicVars.strings.invalidDob;
						showAlert($alert, 'error', errorMsg);
						resetButton($btn, $spinner, $btnText, originalBtnText);
					}
				},
				error: function() {
					showAlert($alert, 'error', aavPublicVars.strings.networkError);
					resetButton($btn, $spinner, $btnText, originalBtnText);
				}
			});
		});

		/**
		 * Display notification alert.
		 */
		function showAlert($box, type, message) {
			$box.removeClass('aav-alert-error aav-alert-success aav-hidden');
			if (type === 'error') {
				$box.addClass('aav-alert-error');
			} else {
				$box.addClass('aav-alert-success');
			}
			$box.html(message);
		}

		/**
		 * Reset submit button state.
		 */
		function resetButton($btn, $spinner, $btnText, text) {
			$btn.prop('disabled', false);
			$spinner.addClass('aav-hidden');
			$btnText.text(text);
		}

		/**
		 * Handle verified success flow.
		 */
		function handleSuccess($cardBody, $alert, data) {
			var successHtml = '<div class="aav-success-box">' +
				'<div class="aav-success-icon-wrap">' +
					'<svg class="aav-success-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">' +
						'<path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>' +
						'<polyline points="22 4 12 14.01 9 11.01"></polyline>' +
					'</svg>' +
				'</div>' +
				'<h3 class="aav-success-title">' + (data.message || 'Age Verified') + '</h3>' +
			'</div>';

			$cardBody.html(successHtml);

			var $overlay = $('#aav-popup-overlay');
			if ($overlay.length) {
				// Smoothly dismiss modal after 700ms.
				setTimeout(function() {
					if (window.AAV_Popup) {
						window.AAV_Popup.closeModal($overlay);
					} else {
						$overlay.fadeOut(300, function() { $(this).remove(); });
						$('body').removeClass('aav-locked');
					}
				}, 700);
			} else {
				// Standalone page reload or custom redirect.
				setTimeout(function() {
					if (aavPublicVars.redirectUrl) {
						window.location.href = aavPublicVars.redirectUrl;
					} else {
						window.location.reload();
					}
				}, 600);
			}
		}

		/**
		 * Handle underage blocked flow.
		 */
		function handleBlocked($cardBody, data) {
			var exitBtn = '';
			if (data.redirect_url) {
				exitBtn = '<div class="aav-denied-actions"><a href="' + data.redirect_url + '" class="aav-btn aav-exit-btn">' + (aavPublicVars.strings.leaveSite || 'Leave Website') + '</a></div>';
			}

			var blockedHtml = '<div class="aav-access-denied-box">' +
				'<div class="aav-denied-icon-wrap">' +
					'<svg class="aav-denied-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' +
						'<circle cx="12" cy="12" r="10"></circle>' +
						'<line x1="4.93" y1="4.93" x2="19.07" y2="19.07"></line>' +
					'</svg>' +
				'</div>' +
				'<h2 class="aav-denied-title">Access Denied</h2>' +
				'<div class="aav-denied-message"><p>' + data.message + '</p></div>' +
				exitBtn +
			'</div>';

			$cardBody.html(blockedHtml);

			if (data.redirect_url) {
				setTimeout(function() {
					window.location.href = data.redirect_url;
				}, 3500);
			}
		}
	});

})(jQuery);
