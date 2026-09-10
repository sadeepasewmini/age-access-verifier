<?php
/**
 * Exact server-side age calculation helper.
 *
 * @package AgeAccessVerifier
 */

defined( 'ABSPATH' ) || exit;

class AAV_Age_Calculator {

	/**
	 * Calculate exact age in years based on Date of Birth and site timezone.
	 *
	 * @param string|int $dob_or_year Either 'YYYY-MM-DD' string or Year integer.
	 * @param int|null   $month       Month integer (1-12) if $dob_or_year is year.
	 * @param int|null   $day         Day integer (1-31) if $dob_or_year is year.
	 * @return array {
	 *     @type bool        $valid     Whether the date provided is valid.
	 *     @type int|null    $age       Calculated age in years.
	 *     @type string|null $dob       Normalized date of birth in Y-m-d format.
	 *     @type string|null $error     Error message if invalid.
	 * }
	 */
	public static function calculate( $dob_or_year, $month = null, $day = null ) {
		$year = null;

		if ( null !== $month && null !== $day ) {
			$year  = absint( $dob_or_year );
			$month = absint( $month );
			$day   = absint( $day );
		} elseif ( is_string( $dob_or_year ) ) {
			$dob_trimmed = trim( $dob_or_year );

			// Check standard YYYY-MM-DD or YYYY/MM/DD.
			if ( preg_match( '/^(\d{4})[-\/](\d{1,2})[-\/](\d{1,2})$/', $dob_trimmed, $matches ) ) {
				$year  = absint( $matches[1] );
				$month = absint( $matches[2] );
				$day   = absint( $matches[3] );
			} elseif ( preg_match( '/^(\d{1,2})[-\/](\d{1,2})[-\/](\d{4})$/', $dob_trimmed, $matches ) ) {
				// Fallback DD-MM-YYYY.
				$day   = absint( $matches[1] );
				$month = absint( $matches[2] );
				$year  = absint( $matches[3] );
			}
		}

		if ( empty( $year ) || empty( $month ) || empty( $day ) ) {
			return array(
				'valid' => false,
				'age'   => null,
				'dob'   => null,
				'error' => __( 'Please provide a complete date of birth.', 'age-access-verifier' ),
			);
		}

		// Validate calendar date.
		if ( ! checkdate( $month, $day, $year ) ) {
			return array(
				'valid' => false,
				'age'   => null,
				'dob'   => null,
				'error' => __( 'The date of birth provided is not a valid calendar date.', 'age-access-verifier' ),
			);
		}

		// Ensure realistic birth year (at most 130 years ago).
		$timezone = function_exists( 'wp_timezone' ) ? wp_timezone() : new DateTimeZone( 'UTC' );
		$now      = new DateTimeImmutable( 'now', $timezone );
		$cur_year = (int) $now->format( 'Y' );

		if ( $year < ( $cur_year - 130 ) ) {
			return array(
				'valid' => false,
				'age'   => null,
				'dob'   => null,
				'error' => __( 'Please enter a valid, realistic birth year.', 'age-access-verifier' ),
			);
		}

		$formatted_dob = sprintf( '%04d-%02d-%02d', $year, $month, $day );

		try {
			$birthdate = new DateTimeImmutable( $formatted_dob . ' 00:00:00', $timezone );
		} catch ( Exception $e ) {
			return array(
				'valid' => false,
				'age'   => null,
				'dob'   => null,
				'error' => __( 'Invalid date format.', 'age-access-verifier' ),
			);
		}

		// Verify birthdate is not in the future.
		$today_start = new DateTimeImmutable( $now->format( 'Y-m-d' ) . ' 00:00:00', $timezone );
		if ( $birthdate > $today_start ) {
			return array(
				'valid' => false,
				'age'   => null,
				'dob'   => $formatted_dob,
				'error' => __( 'Date of birth cannot be in the future.', 'age-access-verifier' ),
			);
		}

		// Calculate exact age in completed years.
		$interval = $birthdate->diff( $now );
		$age      = (int) $interval->y;

		return array(
			'valid' => true,
			'age'   => $age,
			'dob'   => $formatted_dob,
			'error' => null,
		);
	}

	/**
	 * Compare calculated age with required minimum age.
	 *
	 * @param int $age Calculated age.
	 * @param int $minimum_age Minimum required age.
	 * @return bool True if satisfied, false if underage.
	 */
	public static function is_eligible( $age, $minimum_age ) {
		return ( (int) $age >= (int) $minimum_age );
	}
}
