<?php
/**
 * AJAX endpoints for age verification and calculation.
 *
 * @package AgeAccessVerifier
 */

defined( 'ABSPATH' ) || exit;

class AAV_Ajax {

	/**
	 * Register AJAX hooks.
	 */
	public static function init() {
		add_action( 'wp_ajax_aav_verify_age', array( __CLASS__, 'handle_verify_age' ) );
		add_action( 'wp_ajax_nopriv_aav_verify_age', array( __CLASS__, 'handle_verify_age' ) );

		add_action( 'wp_ajax_aav_reset_verification', array( __CLASS__, 'handle_reset_verification' ) );
		add_action( 'wp_ajax_nopriv_aav_reset_verification', array( __CLASS__, 'handle_reset_verification' ) );
	}

	/**
	 * Handle AJAX age verification request.
	 */
	public static function handle_verify_age() {
		// Nonce validation.
		check_ajax_referer( 'aav_verify_nonce', 'nonce' );

		// Extract date components or raw string.
		$year  = isset( $_POST['dob_year'] ) ? absint( $_POST['dob_year'] ) : null;
		$month = isset( $_POST['dob_month'] ) ? absint( $_POST['dob_month'] ) : null;
		$day   = isset( $_POST['dob_day'] ) ? absint( $_POST['dob_day'] ) : null;
		$dob   = isset( $_POST['dob'] ) ? sanitize_text_field( wp_unslash( $_POST['dob'] ) ) : '';

		// Calculate age.
		if ( ! empty( $year ) && ! empty( $month ) && ! empty( $day ) ) {
			$result = AAV_Age_Calculator::calculate( $year, $month, $day );
		} elseif ( ! empty( $dob ) ) {
			$result = AAV_Age_Calculator::calculate( $dob );
		} else {
			wp_send_json_error(
				array(
					'status'  => 'error',
					'message' => AAV_Settings::get( 'invalid_dob_message', __( 'Please provide a valid date of birth.', 'age-access-verifier' ) ),
				)
			);
		}

		if ( ! $result['valid'] ) {
			wp_send_json_error(
				array(
					'status'  => 'invalid_dob',
					'message' => ! empty( $result['error'] ) ? $result['error'] : AAV_Settings::get( 'invalid_dob_message', __( 'Invalid date of birth.', 'age-access-verifier' ) ),
				)
			);
		}

		$calculated_age = (int) $result['age'];
		$normalized_dob = $result['dob'];

		// Determine required minimum age.
		$minimum_age = (int) AAV_Settings::get( 'minimum_age', 18 );
		if ( ! empty( $_POST['custom_min_age'] ) ) {
			$custom_min = absint( $_POST['custom_min_age'] );
			if ( $custom_min > 0 && $custom_min <= 120 ) {
				$minimum_age = $custom_min;
			}
		}

		// Perform comparison.
		$is_eligible = AAV_Age_Calculator::is_eligible( $calculated_age, $minimum_age );

		if ( $is_eligible ) {
			// Access Granted!
			AAV_Verification::set_verification( 'allowed', $calculated_age, $normalized_dob );

			$raw_message = AAV_Settings::get( 'allow_message', __( 'Access Granted. Welcome to the website!', 'age-access-verifier' ) );
			$message     = AAV_Access_Control::format_message( $raw_message, $calculated_age, $minimum_age );

			wp_send_json_success(
				array(
					'status'      => 'allowed',
					'age'         => $calculated_age,
					'minimum_age' => $minimum_age,
					'message'     => esc_html( $message ),
				)
			);
		} else {
			// Access Denied!
			AAV_Verification::set_verification( 'blocked', $calculated_age, $normalized_dob );

			$raw_message  = AAV_Settings::get( 'block_message', __( 'Access Denied. This website is only accessible to users aged %MIN_AGE% years or older. Your age is %AGE%, so you cannot access this website.', 'age-access-verifier' ) );
			$message      = AAV_Access_Control::format_message( $raw_message, $calculated_age, $minimum_age );
			$redirect_url = AAV_Settings::get( 'redirect_url', '' );

			wp_send_json_error(
				array(
					'status'       => 'blocked',
					'age'          => $calculated_age,
					'minimum_age'  => $minimum_age,
					'message'      => esc_html( $message ),
					'redirect_url' => ! empty( $redirect_url ) ? esc_url( $redirect_url ) : '',
				)
			);
		}
	}

	/**
	 * Reset verification for testing.
	 */
	public static function handle_reset_verification() {
		check_ajax_referer( 'aav_verify_nonce', 'nonce' );
		AAV_Verification::clear_verification();

		wp_send_json_success(
			array(
				'message' => __( 'Verification state cleared.', 'age-access-verifier' ),
			)
		);
	}
}
