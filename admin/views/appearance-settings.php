<?php
/**
 * Appearance Settings Tab View.
 *
 * @package AgeAccessVerifier
 */

defined( 'ABSPATH' ) || exit;

$all_settings = AAV_Settings::get_all();
?>

<div class="aav-section-header">
	<h2><?php esc_html_e( 'Modal & Appearance Customization', 'age-access-verifier' ); ?></h2>
	<p class="description">
		<?php esc_html_e( 'Customize the look, feel, typography, colors, and layout of the age verification modal.', 'age-access-verifier' ); ?>
	</p>
</div>

<table class="form-table aav-form-table" role="presentation">
	<tbody>
		<!-- Popup Title -->
		<tr>
			<th scope="row">
				<label for="aav-popup-title"><?php esc_html_e( 'Modal Title', 'age-access-verifier' ); ?></label>
			</th>
			<td>
				<input type="text" id="aav-popup-title" name="aav_settings[popup_title]" value="<?php echo esc_attr( $all_settings['popup_title'] ); ?>" class="regular-text" />
			</td>
		</tr>

		<!-- Popup Subtitle -->
		<tr>
			<th scope="row">
				<label for="aav-popup-subtitle"><?php esc_html_e( 'Modal Subtitle / Note', 'age-access-verifier' ); ?></label>
			</th>
			<td>
				<textarea id="aav-popup-subtitle" name="aav_settings[popup_subtitle]" rows="2" class="large-text"><?php echo esc_textarea( $all_settings['popup_subtitle'] ); ?></textarea>
			</td>
		</tr>

		<!-- Date Input Format -->
		<tr>
			<th scope="row">
				<label for="aav-date-input-format"><?php esc_html_e( 'Date Entry Interface', 'age-access-verifier' ); ?></label>
			</th>
			<td>
				<select name="aav_settings[date_input_format]" id="aav-date-input-format">
					<option value="dmy_select" <?php selected( 'dmy_select', $all_settings['date_input_format'] ); ?>>
						<?php esc_html_e( 'Three Dropdown Selects (Day / Month / Year) - Best cross-browser support', 'age-access-verifier' ); ?>
					</option>
					<option value="single_date" <?php selected( 'single_date', $all_settings['date_input_format'] ); ?>>
						<?php esc_html_e( 'HTML5 Date Picker Input', 'age-access-verifier' ); ?>
					</option>
				</select>
			</td>
		</tr>

		<!-- Show Brand Logo -->
		<tr>
			<th scope="row">
				<label for="aav-show-logo"><?php esc_html_e( 'Display Brand Logo', 'age-access-verifier' ); ?></label>
			</th>
			<td>
				<label class="aav-switch">
					<input type="checkbox" id="aav-show-logo" name="aav_settings[show_logo]" value="1" <?php checked( 1, $all_settings['show_logo'] ); ?> />
					<span class="aav-slider"></span>
				</label>
				<span class="aav-switch-label"><?php esc_html_e( 'Display logo in the verification modal header.', 'age-access-verifier' ); ?></span>
			</td>
		</tr>

		<!-- Logo Image -->
		<tr>
			<th scope="row">
				<label for="aav-logo-url"><?php esc_html_e( 'Brand Logo', 'age-access-verifier' ); ?></label>
			</th>
			<td>
				<div class="aav-media-uploader" style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
					<input type="text" id="aav-logo-url" name="aav_settings[logo_url]" value="<?php echo esc_attr( $all_settings['logo_url'] ); ?>" class="regular-text" placeholder="<?php esc_attr_e( 'URL or leave blank for theme logo', 'age-access-verifier' ); ?>" />
					<button type="button" class="button button-secondary" id="aav-upload-logo-btn">
						<span class="dashicons dashicons-upload"></span> <?php esc_html_e( 'Upload Logo', 'age-access-verifier' ); ?>
					</button>
					<button type="button" class="button button-secondary" id="aav-clear-logo-btn">
						<span class="dashicons dashicons-dismiss"></span> <?php esc_html_e( 'Clear Logo', 'age-access-verifier' ); ?>
					</button>
				</div>
				<div id="aav-logo-preview-box" style="<?php echo ( empty( $all_settings['logo_url'] ) || 'none' === $all_settings['logo_url'] ) ? 'display:none;' : ''; ?>; margin-top: 10px;">
					<img id="aav-logo-preview" src="<?php echo ( 'none' !== $all_settings['logo_url'] ) ? esc_url( $all_settings['logo_url'] ) : ''; ?>" alt="Logo Preview" style="max-height: 70px; border-radius: 6px; background: rgba(0,0,0,0.05); padding: 4px;" />
				</div>
				<p class="description"><?php esc_html_e( 'Upload a custom logo image or click "Clear Logo" to disable and clear the logo.', 'age-access-verifier' ); ?></p>
			</td>
		</tr>

		<!-- Show Age Badge -->
		<tr>
			<th scope="row">
				<label for="aav-show-badge"><?php esc_html_e( 'Show Age Icon Badge', 'age-access-verifier' ); ?></label>
			</th>
			<td>
				<label class="aav-switch">
					<input type="checkbox" id="aav-show-badge" name="aav_settings[show_badge]" value="1" <?php checked( 1, $all_settings['show_badge'] ); ?> />
					<span class="aav-slider"></span>
				</label>
				<span class="aav-switch-label"><?php esc_html_e( 'Display sleek minimum age emblem (e.g. 18+) badge in the header.', 'age-access-verifier' ); ?></span>
			</td>
		</tr>

		<!-- Modal Max Width -->
		<tr>
			<th scope="row">
				<label for="aav-popup-width"><?php esc_html_e( 'Modal Max Width (px)', 'age-access-verifier' ); ?></label>
			</th>
			<td>
				<input type="number" id="aav-popup-width" name="aav_settings[popup_width]" value="<?php echo esc_attr( $all_settings['popup_width'] ); ?>" min="320" max="960" step="10" class="small-text" /> px
			</td>
		</tr>

		<!-- Overlay Color & Opacity -->
		<tr>
			<th scope="row">
				<label for="aav-overlay-color"><?php esc_html_e( 'Backdrop Overlay Color', 'age-access-verifier' ); ?></label>
			</th>
			<td>
				<input type="text" id="aav-overlay-color" name="aav_settings[overlay_color]" value="<?php echo esc_attr( $all_settings['overlay_color'] ); ?>" class="aav-color-picker" data-default-color="#0f172a" />
				<div style="margin-top: 10px;">
					<label for="aav-overlay-opacity"><strong><?php esc_html_e( 'Backdrop Opacity (%)', 'age-access-verifier' ); ?></strong>: </label>
					<input type="range" id="aav-overlay-opacity" name="aav_settings[overlay_opacity]" value="<?php echo esc_attr( $all_settings['overlay_opacity'] ); ?>" min="0" max="100" step="5" oninput="document.getElementById('aav-opacity-val').textContent = this.value;" />
					<span id="aav-opacity-val"><?php echo esc_html( $all_settings['overlay_opacity'] ); ?></span>%
				</div>
			</td>
		</tr>

		<!-- Modal Background Color -->
		<tr>
			<th scope="row">
				<label for="aav-card-bg-color"><?php esc_html_e( 'Card Background Color', 'age-access-verifier' ); ?></label>
			</th>
			<td>
				<input type="text" id="aav-card-bg-color" name="aav_settings[card_bg_color]" value="<?php echo esc_attr( $all_settings['card_bg_color'] ); ?>" class="aav-color-picker" data-default-color="#1e293b" />
			</td>
		</tr>

		<!-- Modal Text Color -->
		<tr>
			<th scope="row">
				<label for="aav-card-text-color"><?php esc_html_e( 'Card Text Color', 'age-access-verifier' ); ?></label>
			</th>
			<td>
				<input type="text" id="aav-card-text-color" name="aav_settings[card_text_color]" value="<?php echo esc_attr( $all_settings['card_text_color'] ); ?>" class="aav-color-picker" data-default-color="#f8fafc" />
			</td>
		</tr>

		<!-- Primary Button & Accent Color -->
		<tr>
			<th scope="row">
				<label for="aav-accent-color"><?php esc_html_e( 'Accent & Button Color', 'age-access-verifier' ); ?></label>
			</th>
			<td>
				<input type="text" id="aav-accent-color" name="aav_settings[accent_color]" value="<?php echo esc_attr( $all_settings['accent_color'] ); ?>" class="aav-color-picker" data-default-color="#3b82f6" />
			</td>
		</tr>

		<!-- Button Text -->
		<tr>
			<th scope="row">
				<label for="aav-button-text"><?php esc_html_e( 'Submit Button Text', 'age-access-verifier' ); ?></label>
			</th>
			<td>
				<input type="text" id="aav-button-text" name="aav_settings[button_text]" value="<?php echo esc_attr( $all_settings['button_text'] ); ?>" class="regular-text" />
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
<input type="hidden" name="aav_settings[instruction]" value="<?php echo esc_attr( $all_settings['instruction'] ); ?>" />
<input type="hidden" name="aav_settings[allow_message]" value="<?php echo esc_attr( $all_settings['allow_message'] ); ?>" />
<input type="hidden" name="aav_settings[block_message]" value="<?php echo esc_attr( $all_settings['block_message'] ); ?>" />
<input type="hidden" name="aav_settings[invalid_dob_message]" value="<?php echo esc_attr( $all_settings['invalid_dob_message'] ); ?>" />
<input type="hidden" name="aav_settings[future_dob_message]" value="<?php echo esc_attr( $all_settings['future_dob_message'] ); ?>" />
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
