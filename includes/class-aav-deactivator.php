<?php
/**
 * Fired during plugin deactivation.
 *
 * @package AgeAccessVerifier
 */

defined( 'ABSPATH' ) || exit;

class AAV_Deactivator {

	/**
	 * Run deactivation procedures.
	 */
	public static function deactivate() {
		delete_transient( 'aav_activation_notice' );
	}
}
