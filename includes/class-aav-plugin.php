<?php
/**
 * Main plugin orchestrator and controller class.
 *
 * @package AgeAccessVerifier
 */

defined( 'ABSPATH' ) || exit;

class AAV_Plugin {

	/**
	 * Single instance of this class.
	 *
	 * @var AAV_Plugin|null
	 */
	private static $instance = null;

	/**
	 * Get singleton instance.
	 *
	 * @return AAV_Plugin
	 */
	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor.
	 */
	private function __construct() {
		$this->load_dependencies();
		$this->init_hooks();
	}

	/**
	 * Load all required PHP files.
	 */
	private function load_dependencies() {
		// Core Helpers.
		require_once AAV_PLUGIN_DIR . 'includes/class-aav-settings.php';
		require_once AAV_PLUGIN_DIR . 'includes/class-aav-age-calculator.php';
		require_once AAV_PLUGIN_DIR . 'includes/class-aav-verification.php';
		require_once AAV_PLUGIN_DIR . 'includes/class-aav-access-control.php';
		require_once AAV_PLUGIN_DIR . 'includes/class-aav-ajax.php';
		require_once AAV_PLUGIN_DIR . 'includes/class-aav-shortcode.php';
		require_once AAV_PLUGIN_DIR . 'includes/class-aav-privacy.php';
		require_once AAV_PLUGIN_DIR . 'includes/class-aav-woocommerce.php';

		// Admin & Public handlers.
		require_once AAV_PLUGIN_DIR . 'admin/class-aav-admin.php';
		require_once AAV_PLUGIN_DIR . 'public/class-aav-public.php';
	}

	/**
	 * Initialize all hooks.
	 */
	private function init_hooks() {
		// Admin & Toolbar.
		AAV_Admin::init();

		// Public & Frontend.
		AAV_Public::init();
		AAV_Access_Control::init();
		AAV_Ajax::init();
		AAV_Shortcode::init();
		AAV_Privacy::init();
		AAV_WooCommerce::init();
	}
}
