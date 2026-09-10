<?php
/**
 * WooCommerce Settings Tab View.
 *
 * @package AgeAccessVerifier
 */

defined( 'ABSPATH' ) || exit;

$all_settings = AAV_Settings::get_all();
?>

<div class="aav-section-header">
	<h2><?php esc_html_e( 'WooCommerce Store Protection', 'age-access-verifier' ); ?></h2>
	<p class="description">
		<?php esc_html_e( 'Select which WooCommerce store areas require age verification before access or purchasing is allowed.', 'age-access-verifier' ); ?>
	</p>
</div>

<table class="form-table aav-form-table" role="presentation">
	<tbody>
		<!-- Protect Shop & Catalog -->
		<tr>
			<th scope="row">
				<label for="aav-wc-protect-shop"><?php esc_html_e( 'Protect Shop & Category Archives', 'age-access-verifier' ); ?></label>
			</th>
			<td>
				<label class="aav-switch">
					<input type="checkbox" id="aav-wc-protect-shop" name="aav_settings[wc_protect_shop]" value="1" <?php checked( 1, $all_settings['wc_protect_shop'] ); ?> />
					<span class="aav-slider"></span>
				</label>
				<span class="aav-switch-label"><?php esc_html_e( 'Gate the main /shop/ page and all product category/tag archives.', 'age-access-verifier' ); ?></span>
			</td>
		</tr>

		<!-- Protect Products -->
		<tr>
			<th scope="row">
				<label for="aav-wc-protect-products"><?php esc_html_e( 'Protect Single Product Pages', 'age-access-verifier' ); ?></label>
			</th>
			<td>
				<label class="aav-switch">
					<input type="checkbox" id="aav-wc-protect-products" name="aav_settings[wc_protect_products]" value="1" <?php checked( 1, $all_settings['wc_protect_products'] ); ?> />
					<span class="aav-slider"></span>
				</label>
				<span class="aav-switch-label"><?php esc_html_e( 'Gate individual product details pages.', 'age-access-verifier' ); ?></span>
			</td>
		</tr>

		<!-- Protect Cart -->
		<tr>
			<th scope="row">
				<label for="aav-wc-protect-cart"><?php esc_html_e( 'Protect Cart Page', 'age-access-verifier' ); ?></label>
			</th>
			<td>
				<label class="aav-switch">
					<input type="checkbox" id="aav-wc-protect-cart" name="aav_settings[wc_protect_cart]" value="1" <?php checked( 1, $all_settings['wc_protect_cart'] ); ?> />
					<span class="aav-slider"></span>
				</label>
				<span class="aav-switch-label"><?php esc_html_e( 'Gate viewing the shopping cart.', 'age-access-verifier' ); ?></span>
			</td>
		</tr>

		<!-- Protect Checkout -->
		<tr>
			<th scope="row">
				<label for="aav-wc-protect-checkout"><?php esc_html_e( 'Protect Checkout Page', 'age-access-verifier' ); ?></label>
			</th>
			<td>
				<label class="aav-switch">
					<input type="checkbox" id="aav-wc-protect-checkout" name="aav_settings[wc_protect_checkout]" value="1" <?php checked( 1, $all_settings['wc_protect_checkout'] ); ?> />
					<span class="aav-slider"></span>
				</label>
				<span class="aav-switch-label">
					<strong><?php esc_html_e( 'Gate the checkout screen and enforce server-side age validation before order placement.', 'age-access-verifier' ); ?></strong>
				</span>
			</td>
		</tr>

		<!-- Protect My Account -->
		<tr>
			<th scope="row">
				<label for="aav-wc-protect-account"><?php esc_html_e( 'Protect My Account Page', 'age-access-verifier' ); ?></label>
			</th>
			<td>
				<label class="aav-switch">
					<input type="checkbox" id="aav-wc-protect-account" name="aav_settings[wc_protect_account]" value="1" <?php checked( 1, $all_settings['wc_protect_account'] ); ?> />
					<span class="aav-slider"></span>
				</label>
				<span class="aav-switch-label"><?php esc_html_e( 'Gate customer account dashboards and orders history.', 'age-access-verifier' ); ?></span>
			</td>
		</tr>
	</tbody>
</table>

<!-- Retain hidden values for other tabs -->
<input type="hidden" name="aav_settings[enabled]" value="<?php echo esc_attr( $all_settings['enabled'] ); ?>" />
<input type="hidden" name="aav_settings[minimum_age]" value="<?php echo esc_attr( $all_settings['minimum_age'] ); ?>" />
<input type="hidden" name="aav_settings[verification_mode]" value="<?php echo esc_attr( $all_settings['verification_mode'] ); ?>" />
<?php if ( ! empty( $all_settings['specific_pages'] ) && is_array( $all_settings['specific_pages'] ) ) : ?>
	<?php foreach ( $all_settings['specific_pages'] as $p_id ) : ?>
		<input type="hidden" name="aav_settings[specific_pages][]" value="<?php echo esc_attr( $p_id ); ?>" />
	<?php endforeach; ?>
<?php endif; ?>
<input type="hidden" name="aav_settings[gate_type]" value="<?php echo esc_attr( $all_settings['gate_type'] ); ?>" />
<input type="hidden" name="aav_settings[remember_days]" value="<?php echo esc_attr( $all_settings['remember_days'] ); ?>" />
<input type="hidden" name="aav_settings[redirect_url]" value="<?php echo esc_attr( $all_settings['redirect_url'] ); ?>" />
<input type="hidden" name="aav_settings[admin_bypass]" value="<?php echo esc_attr( ! empty( $all_settings['admin_bypass'] ) ? 1 : 0 ); ?>" />
<input type="hidden" name="aav_settings[popup_title]" value="<?php echo esc_attr( $all_settings['popup_title'] ); ?>" />
<input type="hidden" name="aav_settings[popup_subtitle]" value="<?php echo esc_attr( $all_settings['popup_subtitle'] ); ?>" />
<input type="hidden" name="aav_settings[date_input_format]" value="<?php echo esc_attr( $all_settings['date_input_format'] ); ?>" />
<input type="hidden" name="aav_settings[popup_width]" value="<?php echo esc_attr( $all_settings['popup_width'] ); ?>" />
<input type="hidden" name="aav_settings[overlay_color]" value="<?php echo esc_attr( $all_settings['overlay_color'] ); ?>" />
<input type="hidden" name="aav_settings[overlay_opacity]" value="<?php echo esc_attr( $all_settings['overlay_opacity'] ); ?>" />
<input type="hidden" name="aav_settings[card_bg_color]" value="<?php echo esc_attr( $all_settings['card_bg_color'] ); ?>" />
<input type="hidden" name="aav_settings[card_text_color]" value="<?php echo esc_attr( $all_settings['card_text_color'] ); ?>" />
<input type="hidden" name="aav_settings[accent_color]" value="<?php echo esc_attr( $all_settings['accent_color'] ); ?>" />
<input type="hidden" name="aav_settings[button_text]" value="<?php echo esc_attr( $all_settings['button_text'] ); ?>" />
<input type="hidden" name="aav_settings[logo_url]" value="<?php echo esc_attr( $all_settings['logo_url'] ); ?>" />
<input type="hidden" name="aav_settings[show_logo]" value="<?php echo esc_attr( $all_settings['show_logo'] ); ?>" />
<input type="hidden" name="aav_settings[show_badge]" value="<?php echo esc_attr( $all_settings['show_badge'] ); ?>" />
<input type="hidden" name="aav_settings[instruction]" value="<?php echo esc_attr( $all_settings['instruction'] ); ?>" />
<input type="hidden" name="aav_settings[allow_message]" value="<?php echo esc_attr( $all_settings['allow_message'] ); ?>" />
<input type="hidden" name="aav_settings[block_message]" value="<?php echo esc_attr( $all_settings['block_message'] ); ?>" />
<input type="hidden" name="aav_settings[invalid_dob_message]" value="<?php echo esc_attr( $all_settings['invalid_dob_message'] ); ?>" />
<input type="hidden" name="aav_settings[future_dob_message]" value="<?php echo esc_attr( $all_settings['future_dob_message'] ); ?>" />
<input type="hidden" name="aav_settings[store_user_dob]" value="<?php echo esc_attr( $all_settings['store_user_dob'] ); ?>" />
<input type="hidden" name="aav_settings[store_verification_time]" value="<?php echo esc_attr( $all_settings['store_verification_time'] ); ?>" />
<input type="hidden" name="aav_settings[delete_data_on_uninstall]" value="<?php echo esc_attr( $all_settings['delete_data_on_uninstall'] ); ?>" />
