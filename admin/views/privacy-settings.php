<?php
/**
 * Privacy & GDPR Settings Tab View.
 *
 * @package AgeAccessVerifier
 */

defined( 'ABSPATH' ) || exit;

$all_settings = AAV_Settings::get_all();
?>

<div class="aav-section-header">
	<h2><?php esc_html_e( 'Privacy, GDPR & Data Retention', 'age-access-verifier' ); ?></h2>
	<p class="description">
		<?php esc_html_e( 'Manage personal data collection, account profile storage, and plugin cleanup procedures.', 'age-access-verifier' ); ?>
	</p>
</div>

<table class="form-table aav-form-table" role="presentation">
	<tbody>
		<!-- Store DOB for Logged-In Users -->
		<tr>
			<th scope="row">
				<label for="aav-store-user-dob"><?php esc_html_e( 'Store DOB for Logged-In Users', 'age-access-verifier' ); ?></label>
			</th>
			<td>
				<label class="aav-switch">
					<input type="checkbox" id="aav-store-user-dob" name="aav_settings[store_user_dob]" value="1" <?php checked( 1, $all_settings['store_user_dob'] ); ?> />
					<span class="aav-slider"></span>
				</label>
				<span class="aav-switch-label">
					<?php esc_html_e( 'Save submitted Date of Birth in user profile (_aav_dob meta key).', 'age-access-verifier' ); ?>
				</span>
				<p class="description">
					<?php esc_html_e( 'For maximum GDPR data minimization, keep disabled. Verification state is safely maintained without storing the full birth date.', 'age-access-verifier' ); ?>
				</p>
			</td>
		</tr>

		<!-- Store Verification Time -->
		<tr>
			<th scope="row">
				<label for="aav-store-verification-time"><?php esc_html_e( 'Store Verification Timestamp', 'age-access-verifier' ); ?></label>
			</th>
			<td>
				<label class="aav-switch">
					<input type="checkbox" id="aav-store-verification-time" name="aav_settings[store_verification_time]" value="1" <?php checked( 1, $all_settings['store_verification_time'] ); ?> />
					<span class="aav-slider"></span>
				</label>
				<span class="aav-switch-label">
					<?php esc_html_e( 'Record when a registered user verified their age (_aav_verified_at).', 'age-access-verifier' ); ?>
				</span>
			</td>
		</tr>

		<!-- Delete on Uninstall -->
		<tr>
			<th scope="row">
				<label for="aav-delete-data-on-uninstall"><?php esc_html_e( 'Clean Uninstall', 'age-access-verifier' ); ?></label>
			</th>
			<td>
				<label class="aav-switch">
					<input type="checkbox" id="aav-delete-data-on-uninstall" name="aav_settings[delete_data_on_uninstall]" value="1" <?php checked( 1, $all_settings['delete_data_on_uninstall'] ); ?> />
					<span class="aav-slider"></span>
				</label>
				<span class="aav-switch-label">
					<strong class="aav-warning-text"><?php esc_html_e( 'Completely erase all plugin settings and user verification metadata when deleted.', 'age-access-verifier' ); ?></strong>
				</span>
			</td>
		</tr>
	</tbody>
</table>

<div class="aav-info-card aav-gdpr-card">
	<h3><span class="dashicons dashicons-lock"></span> <?php esc_html_e( 'WordPress Core Privacy Compliance', 'age-access-verifier' ); ?></h3>
	<p>
		<?php esc_html_e( 'This plugin automatically integrates with core WordPress Privacy features:', 'age-access-verifier' ); ?>
	</p>
	<ul>
		<li><strong><?php esc_html_e( 'Privacy Policy Guide:', 'age-access-verifier' ); ?></strong> <?php esc_html_e( 'Visit Tools > Privacy to copy recommended disclosures regarding age gate cookies.', 'age-access-verifier' ); ?></li>
		<li><strong><?php esc_html_e( 'Export Personal Data:', 'age-access-verifier' ); ?></strong> <?php esc_html_e( 'Supported via Tools > Export Personal Data.', 'age-access-verifier' ); ?></li>
		<li><strong><?php esc_html_e( 'Erase Personal Data:', 'age-access-verifier' ); ?></strong> <?php esc_html_e( 'Supported via Tools > Erase Personal Data.', 'age-access-verifier' ); ?></li>
	</ul>
</div>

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
<?php if ( class_exists( 'WooCommerce' ) ) : ?>
<input type="hidden" name="aav_settings[wc_protect_shop]" value="<?php echo esc_attr( $all_settings['wc_protect_shop'] ); ?>" />
<input type="hidden" name="aav_settings[wc_protect_products]" value="<?php echo esc_attr( $all_settings['wc_protect_products'] ); ?>" />
<input type="hidden" name="aav_settings[wc_protect_cart]" value="<?php echo esc_attr( $all_settings['wc_protect_cart'] ); ?>" />
<input type="hidden" name="aav_settings[wc_protect_checkout]" value="<?php echo esc_attr( $all_settings['wc_protect_checkout'] ); ?>" />
<input type="hidden" name="aav_settings[wc_protect_account]" value="<?php echo esc_attr( $all_settings['wc_protect_account'] ); ?>" />
<?php endif; ?>
