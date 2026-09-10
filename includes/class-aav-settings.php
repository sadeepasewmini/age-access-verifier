<?php
/**
 * Settings configuration and retrieval helper.
 *
 * @package AgeAccessVerifier
 */

defined( 'ABSPATH' ) || exit;

class AAV_Settings {

	/**
	 * Settings option key in wp_options.
	 */
	const OPTION_KEY = 'aav_settings';

	/**
	 * Cached settings array.
	 *
	 * @var array|null
	 */
	private static $settings_cache = null;

	/**
	 * Return the full default settings array.
	 *
	 * @return array
	 */
	public static function get_defaults() {
		return array(
			// General Settings.
			'enabled'                  => 1,
			'minimum_age'              => 18,
			'verification_mode'        => 'sitewide', // 'sitewide', 'specific_pages', 'woocommerce_only'
			'specific_pages'           => array(),
			'gate_type'                => 'popup', // 'popup', 'strict_gate'
			'remember_days'            => 30, // 0 for session only
			'redirect_url'             => '',
			'admin_bypass'             => 0, // 1 to bypass for logged-in administrators, 0 to allow admins to test

			// Appearance Settings.
			'popup_title'              => __( 'Age Verification Required', 'age-access-verifier' ),
			'popup_subtitle'           => __( 'Please enter your date of birth to verify your age and continue.', 'age-access-verifier' ),
			'date_input_format'        => 'dmy_select', // 'dmy_select' (3 inputs/selects) or 'single_date' (date picker)
			'popup_width'              => 480,
			'overlay_color'            => '#0f172a',
			'overlay_opacity'          => 85,
			'card_bg_color'            => '#1e293b',
			'card_text_color'          => '#f8fafc',
			'accent_color'             => '#3b82f6',
			'button_text'              => __( 'Verify & Enter', 'age-access-verifier' ),
			'logo_url'                 => '',
			'show_logo'                => 1,
			'show_badge'               => 0,

			// Messages Settings.
			'instruction'              => __( 'Please enter your date of birth to continue.', 'age-access-verifier' ),
			'allow_message'            => __( 'Access Granted. Welcome to the website!', 'age-access-verifier' ),
			'block_message'            => __( 'Access Denied. This website is only accessible to users aged %MIN_AGE% years or older. Your calculated age is %AGE%, so you cannot access this website.', 'age-access-verifier' ),
			'invalid_dob_message'      => __( 'Please enter a valid date of birth.', 'age-access-verifier' ),
			'future_dob_message'       => __( 'Date of birth cannot be in the future.', 'age-access-verifier' ),

			// Privacy Settings.
			'store_user_dob'           => 0, // Save DOB in usermeta for logged-in users
			'store_verification_time'  => 1, // Save timestamp in usermeta
			'delete_data_on_uninstall' => 0,

			// WooCommerce Integration Settings.
			'wc_protect_shop'          => 1,
			'wc_protect_products'      => 1,
			'wc_protect_cart'          => 1,
			'wc_protect_checkout'      => 1,
			'wc_protect_account'       => 0,
		);
	}

	/**
	 * Retrieve all settings merged with defaults.
	 *
	 * @return array
	 */
	public static function get_all() {
		if ( null !== self::$settings_cache ) {
			return self::$settings_cache;
		}

		$options  = get_option( self::OPTION_KEY, array() );
		$defaults = self::get_defaults();

		self::$settings_cache = wp_parse_args( is_array( $options ) ? $options : array(), $defaults );
		return self::$settings_cache;
	}

	/**
	 * Retrieve a single setting value.
	 *
	 * @param string $key Setting key.
	 * @param mixed  $default Default value fallback.
	 * @return mixed
	 */
	public static function get( $key, $default = null ) {
		$settings = self::get_all();

		if ( array_key_exists( $key, $settings ) ) {
			return $settings[ $key ];
		}

		if ( null !== $default ) {
			return $default;
		}

		$defaults = self::get_defaults();
		return array_key_exists( $key, $defaults ) ? $defaults[ $key ] : null;
	}

	/**
	 * Retrieve effective logo URL (custom option, WordPress site logo, or plugin vector icon).
	 *
	 * @return string
	 */
	public static function get_logo_url() {
		// If logo display is toggled off.
		if ( ! self::get( 'show_logo', 1 ) ) {
			return '';
		}

		$custom = self::get( 'logo_url', '' );
		if ( 'none' === $custom ) {
			return '';
		}

		if ( ! empty( $custom ) ) {
			return $custom;
		}

		$custom_logo_id = get_theme_mod( 'custom_logo' );
		if ( $custom_logo_id ) {
			$site_logo_url = wp_get_attachment_url( $custom_logo_id );
			if ( ! empty( $site_logo_url ) ) {
				return $site_logo_url;
			}
		}

		return AAV_PLUGIN_URL . 'assets/images/icon.svg';
	}

	/**
	 * Clear settings cache.
	 */
	public static function clear_cache() {
		self::$settings_cache = null;
	}

	/**
	 * Sanitize all settings on save.
	 *
	 * @param array $input Raw input from options page.
	 * @return array Sanitized array.
	 */
	public static function sanitize_settings( $input ) {
		self::clear_cache();
		$defaults = self::get_defaults();
		$output   = array();

		// General.
		$output['enabled']           = ! empty( $input['enabled'] ) ? 1 : 0;
		$output['minimum_age']       = isset( $input['minimum_age'] ) ? max( 1, min( 120, absint( $input['minimum_age'] ) ) ) : $defaults['minimum_age'];
		$output['verification_mode'] = isset( $input['verification_mode'] ) && in_array( $input['verification_mode'], array( 'sitewide', 'specific_pages', 'woocommerce_only' ), true ) ? $input['verification_mode'] : $defaults['verification_mode'];
		
		$output['specific_pages'] = array();
		if ( ! empty( $input['specific_pages'] ) ) {
			if ( is_array( $input['specific_pages'] ) ) {
				$output['specific_pages'] = array_map( 'absint', $input['specific_pages'] );
			} elseif ( is_string( $input['specific_pages'] ) ) {
				$output['specific_pages'] = array_filter( array_map( 'absint', explode( ',', $input['specific_pages'] ) ) );
			}
		}

		$output['gate_type']     = isset( $input['gate_type'] ) && in_array( $input['gate_type'], array( 'popup', 'strict_gate' ), true ) ? $input['gate_type'] : $defaults['gate_type'];
		$output['remember_days'] = isset( $input['remember_days'] ) ? max( 0, min( 365, absint( $input['remember_days'] ) ) ) : $defaults['remember_days'];
		$output['redirect_url']  = ! empty( $input['redirect_url'] ) ? esc_url_raw( trim( $input['redirect_url'] ) ) : '';
		$output['admin_bypass']  = ! empty( $input['admin_bypass'] ) ? 1 : 0;

		// Appearance.
		$output['popup_title']       = isset( $input['popup_title'] ) ? sanitize_text_field( $input['popup_title'] ) : $defaults['popup_title'];
		$output['popup_subtitle']    = isset( $input['popup_subtitle'] ) ? sanitize_textarea_field( $input['popup_subtitle'] ) : $defaults['popup_subtitle'];
		$output['date_input_format'] = isset( $input['date_input_format'] ) && in_array( $input['date_input_format'], array( 'dmy_select', 'single_date' ), true ) ? $input['date_input_format'] : $defaults['date_input_format'];
		$output['popup_width']       = isset( $input['popup_width'] ) ? max( 320, min( 960, absint( $input['popup_width'] ) ) ) : $defaults['popup_width'];
		$output['overlay_color']     = ! empty( $input['overlay_color'] ) ? sanitize_hex_color( $input['overlay_color'] ) : $defaults['overlay_color'];
		$output['overlay_opacity']   = isset( $input['overlay_opacity'] ) ? max( 0, min( 100, absint( $input['overlay_opacity'] ) ) ) : $defaults['overlay_opacity'];
		$output['card_bg_color']     = ! empty( $input['card_bg_color'] ) ? sanitize_hex_color( $input['card_bg_color'] ) : $defaults['card_bg_color'];
		$output['card_text_color']   = ! empty( $input['card_text_color'] ) ? sanitize_hex_color( $input['card_text_color'] ) : $defaults['card_text_color'];
		$output['accent_color']      = ! empty( $input['accent_color'] ) ? sanitize_hex_color( $input['accent_color'] ) : $defaults['accent_color'];
		$output['button_text']       = isset( $input['button_text'] ) ? sanitize_text_field( $input['button_text'] ) : $defaults['button_text'];
		$raw_logo                    = isset( $input['logo_url'] ) ? sanitize_text_field( $input['logo_url'] ) : '';
		$output['logo_url']          = ( 'none' === $raw_logo ) ? 'none' : ( ! empty( $raw_logo ) ? esc_url_raw( $raw_logo ) : '' );
		$output['show_logo']         = ! empty( $input['show_logo'] ) ? 1 : 0;
		$output['show_badge']        = ! empty( $input['show_badge'] ) ? 1 : 0;

		// Messages.
		$output['instruction']         = isset( $input['instruction'] ) ? sanitize_textarea_field( $input['instruction'] ) : $defaults['instruction'];
		$output['allow_message']       = isset( $input['allow_message'] ) ? sanitize_textarea_field( $input['allow_message'] ) : $defaults['allow_message'];
		$output['block_message']       = isset( $input['block_message'] ) ? sanitize_textarea_field( $input['block_message'] ) : $defaults['block_message'];
		$output['invalid_dob_message'] = isset( $input['invalid_dob_message'] ) ? sanitize_text_field( $input['invalid_dob_message'] ) : $defaults['invalid_dob_message'];
		$output['future_dob_message']  = isset( $input['future_dob_message'] ) ? sanitize_text_field( $input['future_dob_message'] ) : $defaults['future_dob_message'];

		// Privacy.
		$output['store_user_dob']           = ! empty( $input['store_user_dob'] ) ? 1 : 0;
		$output['store_verification_time']  = ! empty( $input['store_verification_time'] ) ? 1 : 0;
		$output['delete_data_on_uninstall'] = ! empty( $input['delete_data_on_uninstall'] ) ? 1 : 0;

		// WooCommerce.
		$output['wc_protect_shop']     = ! empty( $input['wc_protect_shop'] ) ? 1 : 0;
		$output['wc_protect_products'] = ! empty( $input['wc_protect_products'] ) ? 1 : 0;
		$output['wc_protect_cart']     = ! empty( $input['wc_protect_cart'] ) ? 1 : 0;
		$output['wc_protect_checkout'] = ! empty( $input['wc_protect_checkout'] ) ? 1 : 0;
		$output['wc_protect_account']  = ! empty( $input['wc_protect_account'] ) ? 1 : 0;

		return $output;
	}
}
