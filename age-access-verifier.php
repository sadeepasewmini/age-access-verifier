<?php
/**
 * Plugin Name:       Age Access Verifier
 * Plugin URI:        https://wordpress.org/plugins/age-access-verifier/
 * Description:       A secure, server-side Age Verification and Comparison plugin with customizable DOB popup, signed verification cookies, and WooCommerce integration.
 * Version:           1.0.0
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            Age Access Verifier Team
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       age-access-verifier
 * Domain Path:       /languages
 *
 * @package           AgeAccessVerifier
 */

defined( 'ABSPATH' ) || exit;

// Define Plugin Constants.
if ( ! defined( 'AAV_VERSION' ) ) {
	define( 'AAV_VERSION', '1.0.0' );
}
if ( ! defined( 'AAV_PLUGIN_FILE' ) ) {
	define( 'AAV_PLUGIN_FILE', __FILE__ );
}
if ( ! defined( 'AAV_PLUGIN_DIR' ) ) {
	define( 'AAV_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
}
if ( ! defined( 'AAV_PLUGIN_URL' ) ) {
	define( 'AAV_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
}
if ( ! defined( 'AAV_PLUGIN_BASENAME' ) ) {
	define( 'AAV_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );
}

/**
 * The code that runs during plugin activation.
 */
function aav_activate_plugin() {
	require_once AAV_PLUGIN_DIR . 'includes/class-aav-activator.php';
	AAV_Activator::activate();
}
register_activation_hook( __FILE__, 'aav_activate_plugin' );

/**
 * The code that runs during plugin deactivation.
 */
function aav_deactivate_plugin() {
	require_once AAV_PLUGIN_DIR . 'includes/class-aav-deactivator.php';
	AAV_Deactivator::deactivate();
}
register_deactivation_hook( __FILE__, 'aav_deactivate_plugin' );

/**
 * Core plugin class bootstrap.
 */
require_once AAV_PLUGIN_DIR . 'includes/class-aav-plugin.php';

/**
 * Begins execution of the plugin.
 *
 * @return AAV_Plugin
 */
function aav_init() {
	return AAV_Plugin::get_instance();
}

// Kick-off plugin execution.
add_action( 'plugins_loaded', 'aav_init' );
