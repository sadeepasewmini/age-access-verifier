<?php
/**
 * WooCommerce route and page access detection.
 *
 * @package AgeAccessVerifier
 */

defined( 'ABSPATH' ) || exit;

class AAV_WC_Access {

	/**
	 * Check if current query is a protected WooCommerce screen based on settings.
	 *
	 * @return bool
	 */
	public static function is_protected() {
		if ( ! class_exists( 'WooCommerce' ) ) {
			return false;
		}

		// Shop page & product taxonomy archives.
		if ( AAV_Settings::get( 'wc_protect_shop', 1 ) ) {
			if ( function_exists( 'is_shop' ) && is_shop() ) {
				return true;
			}
			if ( function_exists( 'is_product_taxonomy' ) && is_product_taxonomy() ) {
				return true;
			}
		}

		// Single product pages.
		if ( AAV_Settings::get( 'wc_protect_products', 1 ) ) {
			if ( function_exists( 'is_product' ) && is_product() ) {
				return true;
			}
		}

		// Cart page.
		if ( AAV_Settings::get( 'wc_protect_cart', 1 ) ) {
			if ( function_exists( 'is_cart' ) && is_cart() ) {
				return true;
			}
		}

		// Checkout page.
		if ( AAV_Settings::get( 'wc_protect_checkout', 1 ) ) {
			if ( function_exists( 'is_checkout' ) && is_checkout() ) {
				return true;
			}
		}

		// My Account page.
		if ( AAV_Settings::get( 'wc_protect_account', 0 ) ) {
			if ( function_exists( 'is_account_page' ) && is_account_page() ) {
				return true;
			}
		}

		return false;
	}
}
