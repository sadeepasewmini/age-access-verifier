<?php
/**
 * Admin menu, settings registration, and asset enqueues.
 *
 * @package AgeAccessVerifier
 */

defined( 'ABSPATH' ) || exit;

class AAV_Admin {

	/**
	 * Hook admin procedures.
	 */
	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'add_settings_menu' ) );
		add_action( 'admin_init', array( __CLASS__, 'register_settings' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue_assets' ) );
		add_filter( 'plugin_action_links_' . AAV_PLUGIN_BASENAME, array( __CLASS__, 'add_action_links' ) );
	}

	/**
	 * Add Top-level and Settings menu pages.
	 */
	public static function add_settings_menu() {
		// Top-level menu in admin sidebar.
		add_menu_page(
			__( 'Age Access Verifier', 'age-access-verifier' ),
			__( 'Age Verifier', 'age-access-verifier' ),
			'manage_options',
			'age-access-verifier',
			array( __CLASS__, 'render_settings_page' ),
			'dashicons-shield',
			65
		);

		// Keep under Settings submenu as well.
		add_options_page(
			__( 'Age Access Verifier Settings', 'age-access-verifier' ),
			__( 'Age Access Verifier', 'age-access-verifier' ),
			'manage_options',
			'age-access-verifier',
			array( __CLASS__, 'render_settings_page' )
		);
	}

	/**
	 * Register settings with WordPress Settings API.
	 */
	public static function register_settings() {
		register_setting(
			'aav_settings_group',
			AAV_Settings::OPTION_KEY,
			array(
				'sanitize_callback' => array( 'AAV_Settings', 'sanitize_settings' ),
				'default'           => AAV_Settings::get_defaults(),
			)
		);
	}

	/**
	 * Enqueue admin scripts and styles only on our settings page.
	 *
	 * @param string $hook
	 */
	public static function enqueue_assets( $hook ) {
		if ( 'settings_page_age-access-verifier' !== $hook && 'toplevel_page_age-access-verifier' !== $hook ) {
			return;
		}

		// WordPress Core Media Uploader & Color Picker.
		wp_enqueue_media();
		wp_enqueue_style( 'wp-color-picker' );
		wp_enqueue_script( 'wp-color-picker' );

		// Plugin Admin CSS.
		wp_enqueue_style(
			'aav-admin-css',
			AAV_PLUGIN_URL . 'admin/assets/css/admin.css',
			array( 'wp-color-picker' ),
			AAV_VERSION
		);

		// Plugin Admin JS.
		wp_enqueue_script(
			'aav-admin-js',
			AAV_PLUGIN_URL . 'admin/assets/js/admin.js',
			array( 'jquery', 'wp-color-picker' ),
			AAV_VERSION,
			true
		);

		wp_localize_script(
			'aav-admin-js',
			'aavAdminVars',
			array(
				'chooseLogoTitle'  => __( 'Select or Upload Verification Logo', 'age-access-verifier' ),
				'chooseLogoButton' => __( 'Use This Logo', 'age-access-verifier' ),
				'ajaxUrl'          => admin_url( 'admin-ajax.php' ),
				'resetNonce'       => wp_create_nonce( 'aav_verify_nonce' ),
				'resetSuccess'     => __( 'Verification state successfully reset for your browser.', 'age-access-verifier' ),
			)
		);
	}

	/**
	 * Add direct Settings link on the Plugins list table.
	 *
	 * @param array $links
	 * @return array
	 */
	public static function add_action_links( $links ) {
		$settings_link = sprintf(
			'<a href="%s">%s</a>',
			esc_url( admin_url( 'admin.php?page=age-access-verifier' ) ),
			esc_html__( 'Settings', 'age-access-verifier' )
		);
		array_unshift( $links, $settings_link );
		return $links;
	}

	/**
	 * Render the complete settings screen.
	 */
	public static function render_settings_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have sufficient permissions to access this page.', 'age-access-verifier' ) );
		}

		$active_tab = isset( $_GET['tab'] ) ? sanitize_key( $_GET['tab'] ) : 'general'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$allowed_tabs = array( 'general', 'appearance', 'messages', 'privacy', 'woocommerce' );

		if ( ! in_array( $active_tab, $allowed_tabs, true ) ) {
			$active_tab = 'general';
		}

		$settings = AAV_Settings::get_all();

		require_once AAV_PLUGIN_DIR . 'admin/views/settings-page.php';
	}
}
