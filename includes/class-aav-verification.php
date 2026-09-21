<?php
/**
 * Cryptographic verification token and cookie state manager.
 *
 * @package AgeAccessVerifier
 */

defined( 'ABSPATH' ) || exit;

class AAV_Verification {

	/**
	 * Cookie name for storing signed verification token.
	 */
	const COOKIE_NAME = 'aav_age_verified';

	/**
	 * Check if current visitor has valid verified access.
	 *
	 * @param int|null $required_age Optional minimum age override.
	 * @return bool
	 */
	public static function is_verified( $required_age = null ) {
		// Force unverified if preview or test query parameter is present.
		if ( AAV_Access_Control::is_preview() ) {
			return false;
		}

		// Check if admin bypass is explicitly enabled in settings.
		if ( AAV_Settings::get( 'admin_bypass', 0 ) && current_user_can( 'manage_options' ) ) {
			return true;
		}

		if ( null === $required_age ) {
			$required_age = (int) AAV_Settings::get( 'minimum_age', 18 );
		}

		// Check logged-in user meta first if available.
		if ( is_user_logged_in() ) {
			$user_id     = get_current_user_id();
			$verified_at = get_user_meta( $user_id, '_aav_verified_at', true );
			$stored_dob  = get_user_meta( $user_id, '_aav_dob', true );

			if ( ! empty( $verified_at ) && ! empty( $stored_dob ) ) {
				$calc = AAV_Age_Calculator::calculate( $stored_dob );
				if ( $calc['valid'] && AAV_Age_Calculator::is_eligible( $calc['age'], $required_age ) ) {
					return true;
				}
			}
		}

		// Check cookie state.
		$state = self::get_cookie_state();

		if ( null !== $state['age'] ) {
			if ( AAV_Age_Calculator::is_eligible( $state['age'], $required_age ) ) {
				// If status was previously 'blocked' but now satisfies required age, upgrade to 'allowed'.
				if ( 'blocked' === $state['status'] ) {
					self::set_verification( 'allowed', $state['age'] );
				}
				return true;
			}
		}

		return false;
	}

	/**
	 * Check if visitor is explicitly blocked (underage).
	 *
	 * @param int|null $required_age Optional minimum age to verify against.
	 * @return array {
	 *     @type bool     $blocked
	 *     @type int|null $age
	 * }
	 */
	public static function is_blocked( $required_age = null ) {
		if ( null === $required_age ) {
			$required_age = (int) AAV_Settings::get( 'minimum_age', 18 );
		}

		$state = self::get_cookie_state();

		// If no cookie state or no age recorded, not blocked.
		if ( 'none' === $state['status'] || null === $state['age'] ) {
			return array(
				'blocked' => false,
				'age'     => null,
			);
		}

		// Re-evaluate eligibility against current required age.
		$eligible = AAV_Age_Calculator::is_eligible( $state['age'], $required_age );

		if ( $eligible ) {
			// Visitor meets or exceeds the required age; not blocked.
			if ( 'blocked' === $state['status'] ) {
				self::set_verification( 'allowed', $state['age'] );
			}
			return array(
				'blocked' => false,
				'age'     => $state['age'],
			);
		}

		// Visitor is underage for the required age.
		if ( 'allowed' === $state['status'] ) {
			self::set_verification( 'blocked', $state['age'] );
		}

		return array(
			'blocked' => true,
			'age'     => $state['age'],
		);
	}

	/**
	 * Retrieve and validate the current cookie state.
	 *
	 * @return array {
	 *     @type string $status 'allowed', 'blocked', or 'none'
	 *     @type int|null $age
	 *     @type int|null $timestamp
	 * }
	 */
	public static function get_cookie_state() {
		$empty_state = array(
			'status'    => 'none',
			'age'       => null,
			'timestamp' => null,
		);

		if ( empty( $_COOKIE[ self::COOKIE_NAME ] ) ) {
			return $empty_state;
		}

		$raw_cookie = sanitize_text_field( wp_unslash( $_COOKIE[ self::COOKIE_NAME ] ) );
		$decoded    = base64_decode( $raw_cookie, true );

		if ( false === $decoded ) {
			return $empty_state;
		}

		$parts = explode( '|', $decoded );
		if ( 4 !== count( $parts ) ) {
			return $empty_state;
		}

		list( $status, $age_str, $timestamp_str, $signature ) = $parts;

		$status    = sanitize_key( $status );
		$age       = absint( $age_str );
		$timestamp = absint( $timestamp_str );

		if ( ! in_array( $status, array( 'allowed', 'blocked' ), true ) ) {
			return $empty_state;
		}

		// Verify cryptographic HMAC signature.
		$expected_signature = self::generate_signature( $status, $age, $timestamp );
		if ( ! hash_equals( $expected_signature, $signature ) ) {
			return $empty_state;
		}

		// Verify expiry if remember_days is configured.
		$remember_days = (int) AAV_Settings::get( 'remember_days', 30 );
		if ( $remember_days > 0 ) {
			$expiry = $timestamp + ( $remember_days * DAY_IN_SECONDS );
			if ( time() > $expiry ) {
				return $empty_state;
			}
		}

		return array(
			'status'    => $status,
			'age'       => $age,
			'timestamp' => $timestamp,
		);
	}

	/**
	 * Set the signed verification cookie and optional user metadata.
	 *
	 * @param string      $status 'allowed' or 'blocked'.
	 * @param int         $age Visitor calculated age.
	 * @param string|null $dob Normalized date of birth.
	 * @return bool
	 */
	public static function set_verification( $status, $age, $dob = null ) {
		$timestamp     = time();
		$remember_days = (int) AAV_Settings::get( 'remember_days', 30 );
		$signature     = self::generate_signature( $status, $age, $timestamp );

		$payload   = implode( '|', array( $status, (int) $age, $timestamp, $signature ) );
		$encoded   = base64_encode( $payload );
		$expire_ts = ( $remember_days > 0 ) ? ( $timestamp + ( $remember_days * DAY_IN_SECONDS ) ) : 0;

		$cookie_path   = COOKIEPATH ? COOKIEPATH : '/';
		$cookie_domain = COOKIE_DOMAIN ? COOKIE_DOMAIN : '';
		$is_ssl        = is_ssl();

		// Set cookie via PHP header.
		if ( ! headers_sent() ) {
			setcookie(
				self::COOKIE_NAME,
				$encoded,
				array(
					'expires'  => $expire_ts,
					'path'     => $cookie_path,
					'domain'   => $cookie_domain,
					'secure'   => $is_ssl,
					'httponly' => true,
					'samesite' => 'Lax',
				)
			);
		}

		$_COOKIE[ self::COOKIE_NAME ] = $encoded;

		// If user is logged in, optionally store in user meta.
		if ( is_user_logged_in() ) {
			$user_id = get_current_user_id();

			if ( AAV_Settings::get( 'store_verification_time', 1 ) ) {
				update_user_meta( $user_id, '_aav_verified_at', $timestamp );
				update_user_meta( $user_id, '_aav_status', $status );
			}

			if ( ! empty( $dob ) && AAV_Settings::get( 'store_user_dob', 0 ) ) {
				update_user_meta( $user_id, '_aav_dob', sanitize_text_field( $dob ) );
			}
		}

		return true;
	}

	/**
	 * Clear verification cookie and state.
	 */
	public static function clear_verification() {
		$cookie_path   = COOKIEPATH ? COOKIEPATH : '/';
		$cookie_domain = COOKIE_DOMAIN ? COOKIE_DOMAIN : '';

		if ( ! headers_sent() ) {
			setcookie(
				self::COOKIE_NAME,
				'',
				array(
					'expires'  => time() - 3600,
					'path'     => $cookie_path,
					'domain'   => $cookie_domain,
					'secure'   => is_ssl(),
					'httponly' => true,
					'samesite' => 'Lax',
				)
			);
			if ( '/' !== $cookie_path ) {
				setcookie(
					self::COOKIE_NAME,
					'',
					array(
						'expires'  => time() - 3600,
						'path'     => '/',
						'domain'   => $cookie_domain,
						'secure'   => is_ssl(),
						'httponly' => true,
						'samesite' => 'Lax',
					)
				);
			}
		}

		unset( $_COOKIE[ self::COOKIE_NAME ] );

		if ( is_user_logged_in() ) {
			$user_id = get_current_user_id();
			delete_user_meta( $user_id, '_aav_verified_at' );
			delete_user_meta( $user_id, '_aav_status' );
			delete_user_meta( $user_id, '_aav_dob' );
		}
	}

	/**
	 * Generate an HMAC-SHA256 signature for verification payload.
	 *
	 * @param string $status
	 * @param int    $age
	 * @param int    $timestamp
	 * @return string
	 */
	private static function generate_signature( $status, $age, $timestamp ) {
		$salt = wp_salt( 'auth' );
		$data = sprintf( '%s|%d|%d', $status, (int) $age, (int) $timestamp );
		return hash_hmac( 'sha256', $data, $salt );
	}
}
