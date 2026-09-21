<?php
/**
 * Access Denied / Underage Feedback View.
 *
 * @package AgeAccessVerifier
 */

defined( 'ABSPATH' ) || exit;

$settings    = AAV_Settings::get_all();
$min_age     = ! empty( $minimum_age ) ? absint( $minimum_age ) : absint( $settings['minimum_age'] );
$user_age    = ! empty( $age ) ? absint( $age ) : ( $min_age - 1 );

// Failsafe: If visitor is actually eligible for this minimum age, grant access.
if ( AAV_Age_Calculator::is_eligible( $user_age, $min_age ) ) {
	AAV_Verification::set_verification( 'allowed', $user_age );
	$raw_message = AAV_Settings::get( 'allow_message', __( 'Access Granted. Welcome to the website!', 'age-access-verifier' ) );
	$message     = AAV_Access_Control::format_message( $raw_message, $user_age, $min_age );
	?>
	<div class="aav-success-box">
		<div class="aav-success-icon-wrap">
			<svg class="aav-success-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
				<path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
				<polyline points="22 4 12 14.01 9 11.01"></polyline>
			</svg>
		</div>
		<h3 class="aav-success-title"><?php echo esc_html( $message ); ?></h3>
	</div>
	<script>
		setTimeout(function() {
			window.location.reload();
		}, 600);
	</script>
	<?php
	return;
}

$raw_message = $settings['block_message'];
$message     = AAV_Access_Control::format_message( $raw_message, $user_age, $min_age );
$redirect    = ! empty( $settings['redirect_url'] ) ? $settings['redirect_url'] : '';
?>

<div class="aav-access-denied-box">
	<div class="aav-denied-icon-wrap">
		<svg class="aav-denied-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
			<circle cx="12" cy="12" r="10"></circle>
			<line x1="4.93" y1="4.93" x2="19.07" y2="19.07"></line>
		</svg>
	</div>

	<h2 class="aav-denied-title"><?php esc_html_e( 'Access Denied', 'age-access-verifier' ); ?></h2>

	<div class="aav-denied-message">
		<p><?php echo esc_html( $message ); ?></p>
	</div>

	<?php if ( ! empty( $redirect ) ) : ?>
		<div class="aav-denied-actions">
			<a href="<?php echo esc_url( $redirect ); ?>" class="aav-btn aav-exit-btn">
				<?php esc_html_e( 'Leave Website', 'age-access-verifier' ); ?>
			</a>
		</div>
	<?php endif; ?>
</div>
