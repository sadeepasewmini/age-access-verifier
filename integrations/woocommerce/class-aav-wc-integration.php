<?php
/**
 * WooCommerce integration controller.
 *
 * @package AgeAccessVerifier
 */

defined( 'ABSPATH' ) || exit;

class AAV_WC_Integration {

	/**
	 * Initialize WooCommerce hooks.
	 */
	public static function init() {
		if ( ! class_exists( 'WooCommerce' ) ) {
			return;
		}

		// Prevent checkout progression if unverified or blocked.
		add_action( 'woocommerce_check_cart_items', array( __CLASS__, 'validate_checkout_age' ) );
		add_action( 'woocommerce_after_checkout_validation', array( __CLASS__, 'validate_checkout_submission' ), 10, 2 );
	}

	/**
	 * Check cart items / checkout access.
	 */
	public static function validate_checkout_age() {
		if ( ! AAV_Settings::get( 'enabled', 1 ) ) {
			return;
		}

		if ( ! AAV_Settings::get( 'wc_protect_checkout', 1 ) ) {
			return;
		}

		$minimum_age = (int) AAV_Settings::get( 'minimum_age', 18 );

		if ( ! AAV_Verification::is_verified( $minimum_age ) ) {
			wc_add_notice(
				sprintf(
					/* translators: %d: required minimum age */
					esc_html__( 'Age verification is required to complete this purchase. You must be %d years or older.', 'age-access-verifier' ),
					$minimum_age
				),
				'error'
			);
		}
	}

	/**
	 * Secondary validation on checkout POST submit.
	 *
	 * @param array    $data
	 * @param WP_Error $errors
	 */
	public static function validate_checkout_submission( $data, $errors ) {
		if ( ! AAV_Settings::get( 'enabled', 1 ) ) {
			return;
		}

		$minimum_age = (int) AAV_Settings::get( 'minimum_age', 18 );

		if ( ! AAV_Verification::is_verified( $minimum_age ) ) {
			$errors->add(
				'aav_age_unverified',
				sprintf(
					/* translators: %d: required minimum age */
					esc_html__( 'You must verify that you are at least %d years old before placing an order.', 'age-access-verifier' ),
					$minimum_age
				)
			);
		}
	}
}
