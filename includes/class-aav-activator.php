<?php
/**
 * Fired during plugin activation.
 *
 * @package AgeAccessVerifier
 */

defined( 'ABSPATH' ) || exit;

class AAV_Activator {

	/**
	 * Run activation procedures.
	 */
	public static function activate() {
		// Minimum PHP check.
		if ( version_compare( PHP_VERSION, '7.4', '<' ) ) {
			deactivate_plugins( plugin_basename( AAV_PLUGIN_FILE ) );
			wp_die(
				esc_html__( 'Age Access Verifier requires PHP 7.4 or higher. Please upgrade your PHP version.', 'age-access-verifier' ),
				esc_html__( 'Plugin Activation Error', 'age-access-verifier' ),
				array( 'back_link' => true )
			);
		}

		// Initialize default settings if not already present.
		if ( ! get_option( 'aav_settings' ) ) {
			require_once AAV_PLUGIN_DIR . 'includes/class-aav-settings.php';
			update_option( 'aav_settings', AAV_Settings::get_defaults() );
		}

		// Store activation timestamp and transient for admin notice.
		set_transient( 'aav_activation_notice', true, 60 );
	}
}
