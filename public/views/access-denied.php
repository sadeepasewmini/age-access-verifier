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
