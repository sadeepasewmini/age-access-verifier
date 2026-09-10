<?php
/**
 * Shortcode [aav_verification] registration and handler.
 *
 * @package AgeAccessVerifier
 */

defined( 'ABSPATH' ) || exit;

class AAV_Shortcode {

	/**
	 * Register the shortcode.
	 */
	public static function init() {
		add_shortcode( 'aav_verification', array( __CLASS__, 'render_shortcode' ) );
	}

	/**
	 * Render [aav_verification] shortcode output.
	 *
	 * @param array $atts
	 * @return string HTML output.
	 */
	public static function render_shortcode( $atts ) {
		$defaults = array(
			'minimum_age'  => AAV_Settings::get( 'minimum_age', 18 ),
			'title'        => AAV_Settings::get( 'popup_title', __( 'Age Verification Required', 'age-access-verifier' ) ),
			'description'  => AAV_Settings::get( 'instruction', __( 'Please enter your date of birth to continue.', 'age-access-verifier' ) ),
			'redirect_url' => AAV_Settings::get( 'redirect_url', '' ),
			'show_badge'   => AAV_Settings::get( 'show_badge', 1 ),
		);

		$args = shortcode_atts( $defaults, $atts, 'aav_verification' );
		$args['minimum_age'] = absint( $args['minimum_age'] );

		// Enqueue scripts & styles for standalone shortcode usage.
		if ( class_exists( 'AAV_Public' ) ) {
			AAV_Public::enqueue_assets();
		}

		$is_verified = AAV_Verification::is_verified( $args['minimum_age'] );
		$blocked     = AAV_Verification::is_blocked();

		ob_start();

		$template = locate_template( array( 'age-access-verifier/verification.php', 'templates/verification.php' ) );
		if ( ! $template ) {
			$template = AAV_PLUGIN_DIR . 'templates/verification.php';
		}

		include $template;

		return ob_get_clean();
	}
}
