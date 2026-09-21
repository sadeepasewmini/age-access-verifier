<?php
/**
 * Server-side access control and page gatekeeper.
 *
 * @package AgeAccessVerifier
 */

defined( 'ABSPATH' ) || exit;

class AAV_Access_Control {

	/**
	 * Hook access control procedures into template_redirect.
	 */
	public static function init() {
		add_action( 'template_redirect', array( __CLASS__, 'handle_access' ), 1 );
	}

	/**
	 * Check if preview mode is requested via query parameter.
	 *
	 * @return bool
	 */
	public static function is_preview() {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only preview query parameter.
		return ( isset( $_GET['aav_preview'] ) || isset( $_GET['aav_test'] ) );
	}

	/**
	 * Check if verification is required for the current request.
	 *
	 * @return bool
	 */
	public static function is_protection_required() {
		// Allow testing/preview via query parameter.
		if ( self::is_preview() ) {
			return true;
		}

		// Plugin enabled check.
		if ( ! AAV_Settings::get( 'enabled', 1 ) ) {
			return false;
		}

		// Don't gate wp-admin area.
		if ( is_admin() ) {
			return false;
		}

		// Optional: bypass for logged-in administrators if enabled in settings.
		if ( AAV_Settings::get( 'admin_bypass', 0 ) && current_user_can( 'manage_options' ) ) {
			return false;
		}

		// Don't gate WP CLI or Cron.
		if ( ( defined( 'WP_CLI' ) && WP_CLI ) || ( defined( 'DOING_CRON' ) && DOING_CRON ) ) {
			return false;
		}

		// Don't gate AJAX requests.
		if ( wp_doing_ajax() ) {
			return false;
		}

		// Don't gate feeds or trackbacks.
		if ( is_feed() || is_trackback() ) {
			return false;
		}

		// Don't gate login, registration, or password reset screens.
		if ( in_array( $GLOBALS['pagenow'], array( 'wp-login.php', 'wp-register.php' ), true ) ) {
			return false;
		}

		$mode = AAV_Settings::get( 'verification_mode', 'sitewide' );

		// WooCommerce only mode.
		if ( 'woocommerce_only' === $mode ) {
			if ( class_exists( 'AAV_WooCommerce' ) ) {
				return AAV_WooCommerce::is_wc_protected_page();
			}
			return false;
		}

		// Specific pages mode.
		if ( 'specific_pages' === $mode ) {
			$pages = AAV_Settings::get( 'specific_pages', array() );
			if ( empty( $pages ) ) {
				return false;
			}
			return is_page( $pages ) || is_single( $pages );
		}

		// Sitewide mode (default).
		return true;
	}

	/**
	 * Main gatekeeper handler called on template_redirect.
	 */
	public static function handle_access() {
		// Handle fallback standard POST submission (e.g. if JS is disabled).
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- Nonce is verified inside handle_direct_post_verify().
		if ( ! empty( $_POST['action'] ) && 'aav_verify_age' === $_POST['action'] && ! wp_doing_ajax() ) {
			self::handle_direct_post_verify();
		}

		if ( ! self::is_protection_required() ) {
			return;
		}

		// If preview/test parameter is set, let page load and render modal popup.
		if ( self::is_preview() ) {
			return;
		}

		$minimum_age = (int) AAV_Settings::get( 'minimum_age', 18 );

		// Check if user is already verified.
		if ( AAV_Verification::is_verified( $minimum_age ) ) {
			return;
		}

		// Check if user is known to be blocked (underage).
		$blocked_state = AAV_Verification::is_blocked( $minimum_age );
		if ( $blocked_state['blocked'] ) {
			self::render_blocked_screen( $blocked_state['age'] );
			exit;
		}

		// Strict gate mode: if visitor is not verified, do not render page content at all.
		$gate_type = AAV_Settings::get( 'gate_type', 'popup' );
		if ( 'strict_gate' === $gate_type ) {
			self::render_gate_screen();
			exit;
		}

		// In 'popup' mode, we let the template render, but flag for modal injection in footer.
	}

	/**
	 * Direct POST fallback verification (no-JS support).
	 */
	public static function handle_direct_post_verify() {
		if ( empty( $_POST['aav_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['aav_nonce'] ) ), 'aav_verify_nonce' ) ) {
			return;
		}

		$year  = isset( $_POST['dob_year'] ) ? absint( $_POST['dob_year'] ) : null;
		$month = isset( $_POST['dob_month'] ) ? absint( $_POST['dob_month'] ) : null;
		$day   = isset( $_POST['dob_day'] ) ? absint( $_POST['dob_day'] ) : null;
		$dob   = isset( $_POST['dob'] ) ? sanitize_text_field( wp_unslash( $_POST['dob'] ) ) : '';

		if ( ! empty( $year ) && ! empty( $month ) && ! empty( $day ) ) {
			$result = AAV_Age_Calculator::calculate( $year, $month, $day );
		} elseif ( ! empty( $dob ) ) {
			$result = AAV_Age_Calculator::calculate( $dob );
		} else {
			return;
		}

		if ( ! $result['valid'] ) {
			return;
		}

		$min_age = (int) AAV_Settings::get( 'minimum_age', 18 );
		if ( AAV_Age_Calculator::is_eligible( $result['age'], $min_age ) ) {
			AAV_Verification::set_verification( 'allowed', $result['age'], $result['dob'] );
			$redirect_url = isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : home_url( '/' );
			wp_safe_redirect( $redirect_url );
			exit;
		} else {
			AAV_Verification::set_verification( 'blocked', $result['age'], $result['dob'] );
			self::render_blocked_screen( $result['age'] );
			exit;
		}
	}

	/**
	 * Render the Access Denied / Blocked screen.
	 *
	 * @param int|null $calculated_age
	 */
	public static function render_blocked_screen( $calculated_age = null ) {
		// If custom redirect URL is provided, redirect safely.
		$redirect_url = AAV_Settings::get( 'redirect_url', '' );
		if ( ! empty( $redirect_url ) ) {
			$redirect_host = wp_parse_url( $redirect_url, PHP_URL_HOST );
			if ( $redirect_host ) {
				add_filter(
					'allowed_redirect_hosts',
					function( $hosts ) use ( $redirect_host ) {
						$hosts[] = $redirect_host;
						return array_unique( $hosts );
					}
				);
			}
			wp_safe_redirect( esc_url_raw( $redirect_url ) );
			exit;
		}

		// Send 403 Forbidden header.
		status_header( 403 );
		nocache_headers();

		// Check for theme override.
		$template = locate_template( array( 'age-access-verifier/blocked.php', 'templates/blocked.php' ) );
		if ( ! $template ) {
			$template = AAV_PLUGIN_DIR . 'templates/blocked.php';
		}

		$minimum_age = (int) AAV_Settings::get( 'minimum_age', 18 );

		// If visitor actually meets required age, grant access rather than blocking.
		if ( null !== $calculated_age && AAV_Age_Calculator::is_eligible( $calculated_age, $minimum_age ) ) {
			AAV_Verification::set_verification( 'allowed', $calculated_age );
			$redirect_url = isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : home_url( '/' );
			wp_safe_redirect( $redirect_url );
			exit;
		}

		$age = ( null !== $calculated_age ) ? (int) $calculated_age : ( $minimum_age - 1 );

		// Load template file with context.
		include $template;
	}

	/**
	 * Render the Strict Gate screen (full page verification).
	 */
	public static function render_gate_screen() {
		nocache_headers();

		$template = locate_template( array( 'age-access-verifier/verification.php', 'templates/verification.php' ) );
		if ( ! $template ) {
			$template = AAV_PLUGIN_DIR . 'templates/verification.php';
		}

		include $template;
	}

	/**
	 * Replace dynamic tags in messages.
	 *
	 * @param string   $message
	 * @param int|null $age
	 * @param int|null $minimum_age
	 * @return string
	 */
	public static function format_message( $message, $age = null, $minimum_age = null ) {
		if ( null === $minimum_age ) {
			$minimum_age = (int) AAV_Settings::get( 'minimum_age', 18 );
		}

		$replacements = array(
			'%MIN_AGE%'   => $minimum_age,
			'%AGE%'       => ( null !== $age ) ? $age : '',
			'%SITE_NAME%' => get_bloginfo( 'name' ),
		);

		return str_replace( array_keys( $replacements ), array_values( $replacements ), $message );
	}
}
