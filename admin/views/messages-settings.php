<?php
/**
 * Messages & Localization Settings Tab View.
 *
 * @package AgeAccessVerifier
 */

defined( 'ABSPATH' ) || exit;

$all_settings = AAV_Settings::get_all();
?>

<div class="aav-section-header">
	<h2><?php esc_html_e( 'Feedback & System Messages', 'age-access-verifier' ); ?></h2>
	<p class="description">
		<?php esc_html_e( 'Customize user feedback, alert messages, and underage notification copy.', 'age-access-verifier' ); ?>
	</p>
</div>

<div class="aav-info-card">
	<h3><span class="dashicons dashicons-info"></span> <?php esc_html_e( 'Available Dynamic Placeholders', 'age-access-verifier' ); ?></h3>
	<p><?php esc_html_e( 'You can use the following dynamic tags inside your messages:', 'age-access-verifier' ); ?></p>
	<ul>
		<li><code>%MIN_AGE%</code> &mdash; <?php esc_html_e( 'The required minimum age set in General settings (e.g. 18).', 'age-access-verifier' ); ?></li>
		<li><code>%AGE%</code> &mdash; <?php esc_html_e( 'The visitor’s calculated age based on their submitted DOB (e.g. 16).', 'age-access-verifier' ); ?></li>
		<li><code>%SITE_NAME%</code> &mdash; <?php esc_html_e( 'The name of your WordPress site.', 'age-access-verifier' ); ?></li>
	</ul>
</div>

<table class="form-table aav-form-table" role="presentation">
	<tbody>
		<!-- Instruction Message -->
		<tr>
			<th scope="row">
				<label for="aav-instruction"><?php esc_html_e( 'Input Instructions', 'age-access-verifier' ); ?></label>
			</th>
			<td>
				<textarea id="aav-instruction" name="aav_settings[instruction]" rows="2" class="large-text"><?php echo esc_textarea( $all_settings['instruction'] ); ?></textarea>
				<p class="description"><?php esc_html_e( 'Guidance text displayed above the DOB input fields.', 'age-access-verifier' ); ?></p>
			</td>
		</tr>

		<!-- Access Granted Message -->
		<tr>
			<th scope="row">
				<label for="aav-allow-message"><?php esc_html_e( 'Access Granted Message', 'age-access-verifier' ); ?></label>
			</th>
			<td>
				<textarea id="aav-allow-message" name="aav_settings[allow_message]" rows="2" class="large-text"><?php echo esc_textarea( $all_settings['allow_message'] ); ?></textarea>
				<p class="description"><?php esc_html_e( 'Shown briefly upon successful verification before entering.', 'age-access-verifier' ); ?></p>
			</td>
		</tr>

		<!-- Access Denied / Blocked Message -->
		<tr>
			<th scope="row">
				<label for="aav-block-message"><?php esc_html_e( 'Access Denied / Underage Message', 'age-access-verifier' ); ?></label>
			</th>
			<td>
				<textarea id="aav-block-message" name="aav_settings[block_message]" rows="4" class="large-text"><?php echo esc_textarea( $all_settings['block_message'] ); ?></textarea>
				<p class="description">
					<?php esc_html_e( 'Displayed when a visitor calculates under the required age. Use %MIN_AGE% and %AGE% to personalize.', 'age-access-verifier' ); ?>
				</p>
			</td>
		</tr>

		<!-- Invalid Date of Birth Message -->
		<tr>
			<th scope="row">
				<label for="aav-invalid-dob-message"><?php esc_html_e( 'Invalid Date Error Message', 'age-access-verifier' ); ?></label>
			</th>
			<td>
				<input type="text" id="aav-invalid-dob-message" name="aav_settings[invalid_dob_message]" value="<?php echo esc_attr( $all_settings['invalid_dob_message'] ); ?>" class="large-text" />
			</td>
		</tr>

		<!-- Future Date of Birth Message -->
		<tr>
			<th scope="row">
				<label for="aav-future-dob-message"><?php esc_html_e( 'Future Date Error Message', 'age-access-verifier' ); ?></label>
			</th>
			<td>
				<input type="text" id="aav-future-dob-message" name="aav_settings[future_dob_message]" value="<?php echo esc_attr( $all_settings['future_dob_message'] ); ?>" class="large-text" />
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
<input type="hidden" name="aav_settings[store_user_dob]" value="<?php echo esc_attr( $all_settings['store_user_dob'] ); ?>" />
<input type="hidden" name="aav_settings[store_verification_time]" value="<?php echo esc_attr( $all_settings['store_verification_time'] ); ?>" />
<input type="hidden" name="aav_settings[delete_data_on_uninstall]" value="<?php echo esc_attr( $all_settings['delete_data_on_uninstall'] ); ?>" />
<?php if ( class_exists( 'WooCommerce' ) ) : ?>
<input type="hidden" name="aav_settings[wc_protect_shop]" value="<?php echo esc_attr( $all_settings['wc_protect_shop'] ); ?>" />
<input type="hidden" name="aav_settings[wc_protect_products]" value="<?php echo esc_attr( $all_settings['wc_protect_products'] ); ?>" />
<input type="hidden" name="aav_settings[wc_protect_cart]" value="<?php echo esc_attr( $all_settings['wc_protect_cart'] ); ?>" />
<input type="hidden" name="aav_settings[wc_protect_checkout]" value="<?php echo esc_attr( $all_settings['wc_protect_checkout'] ); ?>" />
<input type="hidden" name="aav_settings[wc_protect_account]" value="<?php echo esc_attr( $all_settings['wc_protect_account'] ); ?>" />
<?php endif; ?>
