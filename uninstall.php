<?php
/**
 * Fired when the plugin is uninstalled.
 *
 * @package AgeAccessVerifier
 */

// If uninstall not called from WordPress, exit.
defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

// Retrieve settings to check if data cleanup is requested.
$settings = get_option( 'aav_settings', array() );

$delete_data = ! empty( $settings['delete_data_on_uninstall'] );

if ( $delete_data ) {
	// Delete plugin options.
	delete_option( 'aav_settings' );

	// Delete user metadata.
	global $wpdb;
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
	$wpdb->query(
		$wpdb->prepare(
			"DELETE FROM {$wpdb->usermeta} WHERE meta_key IN (%s, %s, %s)",
			'_aav_dob',
			'_aav_verified_at',
			'_aav_status'
		)
	);

	// Clear cache.
	wp_cache_flush();

	// Delete transients.
	delete_transient( 'aav_activation_notice' );
}
