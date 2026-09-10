<?php
/**
 * WooCommerce integration bridge.
 *
 * @package AgeAccessVerifier
 */

defined( 'ABSPATH' ) || exit;

class AAV_WooCommerce {

	/**
	 * Initialize WooCommerce components.
	 */
	public static function init() {
		require_once AAV_PLUGIN_DIR . 'integrations/woocommerce/class-aav-wc-access.php';
		require_once AAV_PLUGIN_DIR . 'integrations/woocommerce/class-aav-wc-integration.php';

		AAV_WC_Integration::init();
	}

	/**
	 * Check if current query is a protected WooCommerce screen.
	 *
	 * @return bool
	 */
	public static function is_wc_protected_page() {
		return AAV_WC_Access::is_protected();
	}
}
