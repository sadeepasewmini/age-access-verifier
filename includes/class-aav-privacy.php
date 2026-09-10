<?php
/**
 * Privacy and GDPR compliance hooks (WP Privacy Policy Guide, Data Export & Erasure).
 *
 * @package AgeAccessVerifier
 */

defined( 'ABSPATH' ) || exit;

class AAV_Privacy {

	/**
	 * Register privacy hooks.
	 */
	public static function init() {
		// Privacy policy suggestions.
		add_action( 'admin_init', array( __CLASS__, 'add_privacy_policy_content' ) );

		// Core data exporter.
		add_filter( 'wp_privacy_personal_data_exporters', array( __CLASS__, 'register_exporter' ) );

		// Core data eraser.
		add_filter( 'wp_privacy_personal_data_erasers', array( __CLASS__, 'register_eraser' ) );
	}

	/**
	 * Add suggested privacy policy content.
	 */
	public static function add_privacy_policy_content() {
		if ( ! function_exists( 'wp_add_privacy_policy_content' ) ) {
			return;
		}

		$content = sprintf(
			'<h3>%s</h3>' .
			'<p>%s</p>' .
			'<p>%s</p>' .
			'<p>%s</p>',
			esc_html__( 'Age Verification Data', 'age-access-verifier' ),
			esc_html__( 'When you submit your date of birth on this website, the information is processed server-side to calculate your age and confirm eligibility to access restricted content. Submitted birth dates are not used for marketing or sold to third parties.', 'age-access-verifier' ),
			esc_html__( 'To remember your verification status, a cryptographically signed cookie (aav_age_verified) is stored on your device. This cookie contains your eligibility status, age in years, and an HMAC cryptographic signature.', 'age-access-verifier' ),
			esc_html__( 'For registered and logged-in accounts, verification timestamps may be associated with your user profile. If configured by the site administrator, your submitted date of birth may also be stored in your account profile.', 'age-access-verifier' )
		);

		wp_add_privacy_policy_content(
			__( 'Age Access Verifier', 'age-access-verifier' ),
			wp_kses_post( wpautop( $content, false ) )
		);
	}

	/**
	 * Register user data exporter.
	 *
	 * @param array $exporters
	 * @return array
	 */
	public static function register_exporter( $exporters ) {
		$exporters['age-access-verifier'] = array(
			'exporter_friendly_name' => __( 'Age Verification Data', 'age-access-verifier' ),
			'callback'               => array( __CLASS__, 'export_user_data' ),
		);
		return $exporters;
	}

	/**
	 * Callback for user data export.
	 *
	 * @param string $email_address
	 * @param int    $page
	 * @return array
	 */
	public static function export_user_data( $email_address, $page = 1 ) {
		$data_to_export = array();
		$user           = get_user_by( 'email', $email_address );

		if ( $user instanceof WP_User ) {
			$item_data = array();

			$verified_at = get_user_meta( $user->ID, '_aav_verified_at', true );
			if ( ! empty( $verified_at ) ) {
				$item_data[] = array(
					'name'  => __( 'Verification Timestamp', 'age-access-verifier' ),
					'value' => wp_date( 'Y-m-d H:i:s', absint( $verified_at ) ),
				);
			}

			$status = get_user_meta( $user->ID, '_aav_status', true );
			if ( ! empty( $status ) ) {
				$item_data[] = array(
					'name'  => __( 'Verification Status', 'age-access-verifier' ),
					'value' => esc_html( ucfirst( $status ) ),
				);
			}

			$dob = get_user_meta( $user->ID, '_aav_dob', true );
			if ( ! empty( $dob ) ) {
				$item_data[] = array(
					'name'  => __( 'Submitted Date of Birth', 'age-access-verifier' ),
					'value' => esc_html( $dob ),
				);
			}

			if ( ! empty( $item_data ) ) {
				$data_to_export[] = array(
					'group_id'    => 'age_verification',
					'group_label' => __( 'Age Verification Records', 'age-access-verifier' ),
					'item_id'     => "aav-user-{$user->ID}",
					'data'        => $item_data,
				);
			}
		}

		return array(
			'data' => $data_to_export,
			'done' => true,
		);
	}

	/**
	 * Register user data eraser.
	 *
	 * @param array $erasers
	 * @return array
	 */
	public static function register_eraser( $erasers ) {
		$erasers['age-access-verifier'] = array(
			'eraser_friendly_name' => __( 'Age Verification Data', 'age-access-verifier' ),
			'callback'              => array( __CLASS__, 'erase_user_data' ),
		);
		return $erasers;
	}

	/**
	 * Callback for user data eraser.
	 *
	 * @param string $email_address
	 * @param int    $page
	 * @return array
	 */
	public static function erase_user_data( $email_address, $page = 1 ) {
		$user          = get_user_by( 'email', $email_address );
		$items_removed = 0;

		if ( $user instanceof WP_User ) {
			if ( delete_user_meta( $user->ID, '_aav_verified_at' ) ) {
				$items_removed++;
			}
			if ( delete_user_meta( $user->ID, '_aav_status' ) ) {
				$items_removed++;
			}
			if ( delete_user_meta( $user->ID, '_aav_dob' ) ) {
				$items_removed++;
			}
		}

		return array(
			'items_removed'  => $items_removed,
			'items_retained' => false,
			'messages'       => array(),
			'done'           => true,
		);
	}
}
