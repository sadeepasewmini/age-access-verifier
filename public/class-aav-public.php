<?php
/**
 * Public frontend controller, enqueues, and modal injector.
 *
 * @package AgeAccessVerifier
 */

defined( 'ABSPATH' ) || exit;

class AAV_Public {

	/**
	 * Flag to track if assets have already been enqueued.
	 *
	 * @var bool
	 */
	private static $assets_enqueued = false;

	/**
	 * Initialize public frontend hooks.
	 */
	public static function init() {
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'conditionally_enqueue_assets' ) );
		add_action( 'wp_footer', array( __CLASS__, 'render_popup_modal' ), 99 );
	}

	/**
	 * Check and enqueue frontend scripts and styles if protection is needed.
	 */
	public static function conditionally_enqueue_assets() {
		// Enqueue if preview/testing requested.
		if ( AAV_Access_Control::is_preview() ) {
			self::enqueue_assets();
			return;
		}

		if ( AAV_Access_Control::is_protection_required() && ! AAV_Verification::is_verified() ) {
			self::enqueue_assets();
		}
	}

	/**
	 * Enqueue frontend CSS and JavaScript.
	 */
	public static function enqueue_assets() {
		if ( self::$assets_enqueued ) {
			return;
		}

		self::$assets_enqueued = true;

		// Frontend styles.
		wp_enqueue_style(
			'aav-frontend',
			AAV_PLUGIN_URL . 'public/assets/css/frontend.css',
			array(),
			AAV_VERSION
		);

		wp_enqueue_style(
			'aav-form',
			AAV_PLUGIN_URL . 'public/assets/css/form.css',
			array(),
			AAV_VERSION
		);

		wp_enqueue_style(
			'aav-popup',
			AAV_PLUGIN_URL . 'public/assets/css/popup.css',
			array( 'aav-frontend', 'aav-form' ),
			AAV_VERSION
		);

		// Dynamic custom CSS variables based on admin settings.
		$custom_css = self::generate_dynamic_css();
		wp_add_inline_style( 'aav-popup', $custom_css );

		// Scripts.
		wp_enqueue_script(
			'aav-popup-js',
			AAV_PLUGIN_URL . 'public/assets/js/popup.js',
			array( 'jquery' ),
			AAV_VERSION,
			true
		);

		wp_enqueue_script(
			'aav-verification-js',
			AAV_PLUGIN_URL . 'public/assets/js/age-verification.js',
			array( 'jquery', 'aav-popup-js' ),
			AAV_VERSION,
			true
		);

		wp_localize_script(
			'aav-verification-js',
			'aavPublicVars',
			array(
				'ajaxUrl'            => admin_url( 'admin-ajax.php' ),
				'nonce'              => wp_create_nonce( 'aav_verify_nonce' ),
				'minimumAge'         => (int) AAV_Settings::get( 'minimum_age', 18 ),
				'gateType'           => sanitize_key( AAV_Settings::get( 'gate_type', 'popup' ) ),
				'redirectUrl'        => esc_url_raw( AAV_Settings::get( 'redirect_url', '' ) ),
				'strings'            => array(
					'verifying'      => __( 'Verifying...', 'age-access-verifier' ),
					'requiredDob'    => __( 'Please enter your complete date of birth.', 'age-access-verifier' ),
					'invalidDob'     => AAV_Settings::get( 'invalid_dob_message', __( 'Please provide a valid date of birth.', 'age-access-verifier' ) ),
					'futureDob'      => AAV_Settings::get( 'future_dob_message', __( 'Date of birth cannot be in the future.', 'age-access-verifier' ) ),
					'networkError'   => __( 'An error occurred during verification. Please try again.', 'age-access-verifier' ),
					'leaveSite'      => __( 'Leave Website', 'age-access-verifier' ),
				),
			)
		);
	}

	/**
	 * Generate CSS variables for custom styling.
	 *
	 * @return string
	 */
	private static function generate_dynamic_css() {
		$width        = absint( AAV_Settings::get( 'popup_width', 480 ) );
		$overlay_hex  = sanitize_hex_color( AAV_Settings::get( 'overlay_color', '#0f172a' ) );
		$opacity      = absint( AAV_Settings::get( 'overlay_opacity', 85 ) ) / 100;
		$card_bg      = sanitize_hex_color( AAV_Settings::get( 'card_bg_color', '#1e293b' ) );
		$card_text    = sanitize_hex_color( AAV_Settings::get( 'card_text_color', '#f8fafc' ) );
		$accent_color = sanitize_hex_color( AAV_Settings::get( 'accent_color', '#3b82f6' ) );

		// Convert overlay hex to rgb for opacity.
		list( $r, $g, $b ) = sscanf( $overlay_hex, '#%02x%02x%02x' );
		$overlay_rgba = sprintf( 'rgba(%d, %d, %d, %s)', $r, $g, $b, $opacity );

		return ":root {
			--aav-popup-max-width: {$width}px;
			--aav-overlay-bg: {$overlay_rgba};
			--aav-card-bg: {$card_bg};
			--aav-card-text: {$card_text};
			--aav-accent: {$accent_color};
		}";
	}

	/**
	 * Render the verification popup modal into the footer.
	 */
	public static function render_popup_modal() {
		$is_preview = AAV_Access_Control::is_preview();

		$minimum_age = (int) AAV_Settings::get( 'minimum_age', 18 );

		if ( ! $is_preview ) {
			// Only render if protection is active, visitor is unverified, and mode is popup.
			if ( ! AAV_Access_Control::is_protection_required() ) {
				return;
			}

			if ( AAV_Verification::is_verified( $minimum_age ) ) {
				return;
			}
		}

		// Check for blocked state against required minimum age.
		$blocked_state = AAV_Verification::is_blocked( $minimum_age );

		$template = locate_template( array( 'age-access-verifier/popup.php', 'templates/popup.php' ) );
		if ( ! $template ) {
			$template = AAV_PLUGIN_DIR . 'templates/popup.php';
		}

		include $template;
	}
}
