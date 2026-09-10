<?php
/**
 * General Settings Tab View.
 *
 * @package AgeAccessVerifier
 */

defined( 'ABSPATH' ) || exit;

// Preserve other tab settings as hidden fields when saving this tab.
$all_settings = AAV_Settings::get_all();
?>

<div class="aav-section-header">
	<h2><?php esc_html_e( 'General Verification Configuration', 'age-access-verifier' ); ?></h2>
	<p class="description">
		<?php esc_html_e( 'Configure core gatekeeping rules, minimum required age, and protection scope.', 'age-access-verifier' ); ?>
	</p>
</div>

<table class="form-table aav-form-table" role="presentation">
	<tbody>
		<!-- Enable / Disable -->
		<tr>
			<th scope="row">
				<label for="aav-enabled"><?php esc_html_e( 'Enable Age Verification', 'age-access-verifier' ); ?></label>
			</th>
			<td>
				<label class="aav-switch">
					<input type="checkbox" id="aav-enabled" name="aav_settings[enabled]" value="1" <?php checked( 1, $all_settings['enabled'] ); ?> />
					<span class="aav-slider"></span>
				</label>
				<span class="aav-switch-label"><?php esc_html_e( 'Activate age gatekeeping across the site.', 'age-access-verifier' ); ?></span>
			</td>
		</tr>

		<!-- Minimum Required Age -->
		<tr>
			<th scope="row">
				<label for="aav-minimum-age"><?php esc_html_e( 'Minimum Required Age', 'age-access-verifier' ); ?></label>
			</th>
			<td>
				<input type="number" id="aav-minimum-age" name="aav_settings[minimum_age]" value="<?php echo esc_attr( $all_settings['minimum_age'] ); ?>" min="1" max="120" step="1" class="small-text" />
				<span class="description"><?php esc_html_e( 'years old. (e.g. 18 for adult content, 21 for alcohol/cannabis/tobacco).', 'age-access-verifier' ); ?></span>
			</td>
		</tr>

		<!-- Verification Mode -->
		<tr>
			<th scope="row">
				<label for="aav-verification-mode"><?php esc_html_e( 'Protection Scope', 'age-access-verifier' ); ?></label>
			</th>
			<td>
				<fieldset>
					<label class="aav-radio-option">
						<input type="radio" name="aav_settings[verification_mode]" value="sitewide" <?php checked( 'sitewide', $all_settings['verification_mode'] ); ?> />
						<strong><?php esc_html_e( 'Entire Website (Site-Wide)', 'age-access-verifier' ); ?></strong>
						<span class="description"><?php esc_html_e( 'Gate all public posts, pages, and catalog content.', 'age-access-verifier' ); ?></span>
					</label>
					<br />
					<label class="aav-radio-option">
						<input type="radio" name="aav_settings[verification_mode]" value="specific_pages" <?php checked( 'specific_pages', $all_settings['verification_mode'] ); ?> />
						<strong><?php esc_html_e( 'Specific Pages Only', 'age-access-verifier' ); ?></strong>
						<span class="description"><?php esc_html_e( 'Gate only selected WordPress pages.', 'age-access-verifier' ); ?></span>
					</label>
					<?php if ( class_exists( 'WooCommerce' ) ) : ?>
					<br />
					<label class="aav-radio-option">
						<input type="radio" name="aav_settings[verification_mode]" value="woocommerce_only" <?php checked( 'woocommerce_only', $all_settings['verification_mode'] ); ?> />
						<strong><?php esc_html_e( 'WooCommerce Pages Only', 'age-access-verifier' ); ?></strong>
						<span class="description"><?php esc_html_e( 'Gate only shop archives, single products, cart, and checkout.', 'age-access-verifier' ); ?></span>
					</label>
					<?php endif; ?>
				</fieldset>
			</td>
		</tr>

		<!-- Specific Pages Selection -->
		<tr id="aav-row-specific-pages" class="<?php echo ( 'specific_pages' === $all_settings['verification_mode'] ) ? '' : 'aav-hidden'; ?>">
			<th scope="row">
				<label for="aav-specific-pages"><?php esc_html_e( 'Selected Pages', 'age-access-verifier' ); ?></label>
			</th>
			<td>
				<?php
				$all_pages      = get_pages( array( 'post_status' => 'publish', 'number' => 200 ) );
				$selected_pages = is_array( $all_settings['specific_pages'] ) ? $all_settings['specific_pages'] : array();
				?>
				<select name="aav_settings[specific_pages][]" id="aav-specific-pages" multiple="multiple" class="aav-multi-select" style="min-width: 350px; height: 160px;">
					<?php foreach ( $all_pages as $page_obj ) : ?>
						<option value="<?php echo esc_attr( $page_obj->ID ); ?>" <?php echo in_array( $page_obj->ID, $selected_pages, true ) ? 'selected="selected"' : ''; ?>>
							<?php echo esc_html( $page_obj->post_title ); ?> (ID: <?php echo esc_html( $page_obj->ID ); ?>)
						</option>
					<?php endforeach; ?>
				</select>
				<p class="description"><?php esc_html_e( 'Hold Ctrl (or Cmd on Mac) to select multiple pages.', 'age-access-verifier' ); ?></p>
			</td>
		</tr>

		<!-- Gate Type -->
		<tr>
			<th scope="row">
				<label for="aav-gate-type"><?php esc_html_e( 'Gate Presentation Type', 'age-access-verifier' ); ?></label>
			</th>
			<td>
				<select name="aav_settings[gate_type]" id="aav-gate-type">
					<option value="popup" <?php selected( 'popup', $all_settings['gate_type'] ); ?>>
						<?php esc_html_e( 'Interactive Modal Popup (Recommended)', 'age-access-verifier' ); ?>
					</option>
					<option value="strict_gate" <?php selected( 'strict_gate', $all_settings['gate_type'] ); ?>>
						<?php esc_html_e( 'Strict Full-Page Gate (Blocks page DOM execution)', 'age-access-verifier' ); ?>
					</option>
				</select>
				<p class="description">
					<?php esc_html_e( 'Popup mode loads page with background blurred until age is verified. Strict gate completely halts template rendering.', 'age-access-verifier' ); ?>
				</p>
			</td>
		</tr>

		<!-- Remember Days -->
		<tr>
			<th scope="row">
				<label for="aav-remember-days"><?php esc_html_e( 'Remember Verification', 'age-access-verifier' ); ?></label>
			</th>
			<td>
				<input type="number" id="aav-remember-days" name="aav_settings[remember_days]" value="<?php echo esc_attr( $all_settings['remember_days'] ); ?>" min="0" max="365" class="small-text" />
				<span class="description"><?php esc_html_e( 'days. Set to 0 to require verification each browser session.', 'age-access-verifier' ); ?></span>
			</td>
		</tr>

		<!-- Underage Redirect URL -->
		<tr>
			<th scope="row">
				<label for="aav-redirect-url"><?php esc_html_e( 'Underage Redirect URL (Optional)', 'age-access-verifier' ); ?></label>
			</th>
			<td>
				<input type="url" id="aav-redirect-url" name="aav_settings[redirect_url]" value="<?php echo esc_attr( $all_settings['redirect_url'] ); ?>" class="regular-text" placeholder="https://..." />
				<p class="description"><?php esc_html_e( 'Leave blank to display the customizable on-site Access Denied screen.', 'age-access-verifier' ); ?></p>
			</td>
		</tr>

		<!-- Bypass for Administrators -->
		<tr>
			<th scope="row">
				<label for="aav-admin-bypass"><?php esc_html_e( 'Bypass for Administrators', 'age-access-verifier' ); ?></label>
			</th>
			<td>
				<label class="aav-switch">
					<input type="checkbox" id="aav-admin-bypass" name="aav_settings[admin_bypass]" value="1" <?php checked( 1, ! empty( $all_settings['admin_bypass'] ) ); ?> />
					<span class="aav-slider"></span>
				</label>
				<span class="aav-switch-label"><?php esc_html_e( 'Bypass age verification for logged-in Administrators.', 'age-access-verifier' ); ?></span>
				<p class="description">
					<?php esc_html_e( 'Keep OFF while testing so you can see and verify the popup modal directly on the frontend.', 'age-access-verifier' ); ?>
				</p>
			</td>
		</tr>
	</tbody>
</table>

<!-- Retain hidden values for other tabs -->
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
<?php if ( class_exists( 'WooCommerce' ) ) : ?>
<input type="hidden" name="aav_settings[wc_protect_shop]" value="<?php echo esc_attr( $all_settings['wc_protect_shop'] ); ?>" />
<input type="hidden" name="aav_settings[wc_protect_products]" value="<?php echo esc_attr( $all_settings['wc_protect_products'] ); ?>" />
<input type="hidden" name="aav_settings[wc_protect_cart]" value="<?php echo esc_attr( $all_settings['wc_protect_cart'] ); ?>" />
<input type="hidden" name="aav_settings[wc_protect_checkout]" value="<?php echo esc_attr( $all_settings['wc_protect_checkout'] ); ?>" />
<input type="hidden" name="aav_settings[wc_protect_account]" value="<?php echo esc_attr( $all_settings['wc_protect_account'] ); ?>" />
<?php endif; ?>
