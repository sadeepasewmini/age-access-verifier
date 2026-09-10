/**
 * Age Access Verifier - Admin Scripts
 */

(function($) {
	'use strict';

	$(document).ready(function() {
		// Initialize Color Pickers.
		if ($.fn.wpColorPicker) {
			$('.aav-color-picker').wpColorPicker();
		}

		// Conditional toggle for Specific Pages select box.
		$('input[name="aav_settings[verification_mode]"]').on('change', function() {
			if ($(this).val() === 'specific_pages') {
				$('#aav-row-specific-pages').removeClass('aav-hidden').slideDown(200);
			} else {
				$('#aav-row-specific-pages').slideUp(200, function() {
					$(this).addClass('aav-hidden');
				});
			}
		});

		// Logo Media Uploader.
		var mediaUploader;
		$('#aav-upload-logo-btn').on('click', function(e) {
			e.preventDefault();

			if (mediaUploader) {
				mediaUploader.open();
				return;
			}

			mediaUploader = wp.media({
				title: aavAdminVars.chooseLogoTitle || 'Choose Logo',
				button: {
					text: aavAdminVars.chooseLogoButton || 'Use Logo'
				},
				multiple: false
			});

			mediaUploader.on('select', function() {
				var attachment = mediaUploader.state().get('selection').first().toJSON();
				$('#aav-logo-url').val(attachment.url);
				$('#aav-logo-preview').attr('src', attachment.url);
				$('#aav-logo-preview-box').slideDown(200);
				$('#aav-show-logo').prop('checked', true);
			});

			mediaUploader.open();
		});

		// Clear / Remove Logo.
		$('#aav-clear-logo-btn, #aav-remove-logo-btn').on('click', function(e) {
			e.preventDefault();
			$('#aav-logo-url').val('none');
			$('#aav-logo-preview').attr('src', '');
			$('#aav-logo-preview-box').slideUp(200);
			$('#aav-show-logo').prop('checked', false);
		});

		// Reset Current User Verification State (for testing).
		$('#aav-reset-test-state').on('click', function(e) {
			e.preventDefault();
			var $btn = $(this);
			$btn.prop('disabled', true).css('opacity', '0.6');

			$.ajax({
				url: aavAdminVars.ajaxUrl,
				type: 'POST',
				data: {
					action: 'aav_reset_verification',
					nonce: aavAdminVars.resetNonce
				},
				success: function(response) {
					alert(aavAdminVars.resetSuccess);
				},
				error: function() {
					alert('Failed to reset state. Please check network.');
				},
				complete: function() {
					$btn.prop('disabled', false).css('opacity', '1');
				}
			});
		});

		// Move all notices above the plugin header card into #aav-notices-container.
		function relocateNoticesAboveHeader() {
			var $header = $('.aav-admin-header');
			var $container = $('#aav-notices-container');
			if (!$header.length) {
				return;
			}

			// 1. Move any notices trapped inside .aav-admin-header.
			$header.find('.notice, .updated, .error, .notice-info, .notice-warning, .notice-error, .notice-success, .is-dismissible').each(function() {
				if ($container.length) {
					$(this).appendTo($container);
				} else {
					$(this).insertBefore($header);
				}
			});

			// 2. Move any notices in the wrapper that appear after the header.
			$('.aav-admin-wrapper > .notice, .aav-admin-wrapper > .updated, .aav-admin-wrapper > .error').each(function() {
				if ($container.length && !$.contains($container[0], this)) {
					$(this).appendTo($container);
				}
			});
		}

		relocateNoticesAboveHeader();
		setTimeout(relocateNoticesAboveHeader, 50);
		setTimeout(relocateNoticesAboveHeader, 200);
		setTimeout(relocateNoticesAboveHeader, 800);
		$(window).on('load', relocateNoticesAboveHeader);
	});

})(jQuery);
