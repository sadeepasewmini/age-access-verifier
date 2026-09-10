<?php
/**
 * Age Verification Form Template.
 *
 * @package AgeAccessVerifier
 */

defined( 'ABSPATH' ) || exit;

$settings          = AAV_Settings::get_all();
$input_format      = ! empty( $custom_format ) ? $custom_format : $settings['date_input_format'];
$form_id           = ! empty( $custom_form_id ) ? $custom_form_id : 'aav-age-form';
$min_age           = ! empty( $custom_min_age ) ? absint( $custom_min_age ) : absint( $settings['minimum_age'] );
$button_text       = ! empty( $settings['button_text'] ) ? $settings['button_text'] : __( 'Verify & Enter', 'age-access-verifier' );
$instruction       = ! empty( $settings['instruction'] ) ? $settings['instruction'] : __( 'Please enter your date of birth to continue.', 'age-access-verifier' );

$current_year = (int) wp_date( 'Y' );
$min_year     = $current_year - 120;
?>

<form id="<?php echo esc_attr( $form_id ); ?>" class="aav-form" method="post" novalidate>
	<?php wp_nonce_field( 'aav_verify_nonce', 'aav_nonce' ); ?>
	<input type="hidden" name="action" value="aav_verify_age" />
	<input type="hidden" name="custom_min_age" value="<?php echo esc_attr( $min_age ); ?>" />

	<?php if ( empty( $hide_instruction ) && ! empty( $instruction ) ) : ?>
		<div class="aav-instruction">
			<p><?php echo esc_html( $instruction ); ?></p>
		</div>
	<?php endif; ?>

	<!-- Date Input Fields -->
	<div class="aav-dob-container">
		<?php if ( 'single_date' === $input_format ) : ?>
			<div class="aav-input-group aav-single-date-group">
				<label for="<?php echo esc_attr( $form_id ); ?>-dob" class="aav-label">
					<?php esc_html_e( 'Date of Birth', 'age-access-verifier' ); ?>
				</label>
				<input type="date"
					   id="<?php echo esc_attr( $form_id ); ?>-dob"
					   name="dob"
					   class="aav-input aav-date-input"
					   max="<?php echo esc_attr( wp_date( 'Y-m-d' ) ); ?>"
					   min="<?php echo esc_attr( sprintf( '%d-01-01', $min_year ) ); ?>"
					   required />
			</div>
		<?php else : ?>
			<div class="aav-dmy-grid">
				<!-- Day Select -->
				<div class="aav-select-wrapper">
					<label for="<?php echo esc_attr( $form_id ); ?>-day" class="aav-label"><?php esc_html_e( 'Day', 'age-access-verifier' ); ?></label>
					<select id="<?php echo esc_attr( $form_id ); ?>-day" name="dob_day" class="aav-select" required>
						<option value=""><?php esc_html_e( 'DD', 'age-access-verifier' ); ?></option>
						<?php for ( $d = 1; $d <= 31; $d++ ) : ?>
							<option value="<?php echo esc_attr( $d ); ?>"><?php echo esc_html( sprintf( '%02d', $d ) ); ?></option>
						<?php endfor; ?>
					</select>
				</div>

				<!-- Month Select -->
				<div class="aav-select-wrapper">
					<label for="<?php echo esc_attr( $form_id ); ?>-month" class="aav-label"><?php esc_html_e( 'Month', 'age-access-verifier' ); ?></label>
					<select id="<?php echo esc_attr( $form_id ); ?>-month" name="dob_month" class="aav-select" required>
						<option value=""><?php esc_html_e( 'Month', 'age-access-verifier' ); ?></option>
						<?php
						$months = array(
							1  => __( 'January', 'age-access-verifier' ),
							2  => __( 'February', 'age-access-verifier' ),
							3  => __( 'March', 'age-access-verifier' ),
							4  => __( 'April', 'age-access-verifier' ),
							5  => __( 'May', 'age-access-verifier' ),
							6  => __( 'June', 'age-access-verifier' ),
							7  => __( 'July', 'age-access-verifier' ),
							8  => __( 'August', 'age-access-verifier' ),
							9  => __( 'September', 'age-access-verifier' ),
							10 => __( 'October', 'age-access-verifier' ),
							11 => __( 'November', 'age-access-verifier' ),
							12 => __( 'December', 'age-access-verifier' ),
						);
						foreach ( $months as $m_num => $m_name ) : ?>
							<option value="<?php echo esc_attr( $m_num ); ?>"><?php echo esc_html( $m_name ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>

				<!-- Year Select -->
				<div class="aav-select-wrapper">
					<label for="<?php echo esc_attr( $form_id ); ?>-year" class="aav-label"><?php esc_html_e( 'Year', 'age-access-verifier' ); ?></label>
					<select id="<?php echo esc_attr( $form_id ); ?>-year" name="dob_year" class="aav-select" required>
						<option value=""><?php esc_html_e( 'YYYY', 'age-access-verifier' ); ?></option>
						<?php for ( $y = $current_year; $y >= $min_year; $y-- ) : ?>
							<option value="<?php echo esc_attr( $y ); ?>"><?php echo esc_html( $y ); ?></option>
						<?php endfor; ?>
					</select>
				</div>
			</div>
		<?php endif; ?>
	</div>

	<!-- Alert/Notification Box -->
	<div class="aav-alert-box aav-hidden" role="alert" aria-live="assertive"></div>

	<!-- Submit Button -->
	<div class="aav-submit-container">
		<button type="submit" class="aav-btn aav-submit-btn">
			<span class="aav-btn-spinner aav-hidden"></span>
			<span class="aav-btn-text"><?php echo esc_html( $button_text ); ?></span>
		</button>
	</div>
</form>
