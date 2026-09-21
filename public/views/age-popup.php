<?php
/**
 * Age Verification Popup Modal Template.
 *
 * @package AgeAccessVerifier
 */

defined( 'ABSPATH' ) || exit;

$settings      = AAV_Settings::get_all();
$min_age       = absint( $settings['minimum_age'] );
$blocked_state = AAV_Verification::is_blocked( $min_age );
$is_blocked    = $blocked_state['blocked'];
$user_age      = $blocked_state['age'];
$logo_url      = AAV_Settings::get_logo_url();
?>

<div id="aav-popup-overlay" class="aav-overlay <?php echo $is_blocked ? 'aav-state-blocked' : ''; ?>" role="dialog" aria-modal="true" aria-labelledby="aav-popup-title" aria-describedby="aav-popup-desc">
	<div class="aav-modal-card">
		<!-- Header -->
		<div class="aav-card-header">
			<?php if ( ! empty( $logo_url ) ) : ?>
				<div class="aav-logo-wrap">
					<img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ?: __( 'Site Logo', 'age-access-verifier' ) ); ?>" class="aav-logo" />
				</div>
			<?php endif; ?>

			<h2 id="aav-popup-title" class="aav-title">
				<?php echo esc_html( $settings['popup_title'] ); ?>
			</h2>

			<?php if ( ! empty( $settings['popup_subtitle'] ) && ! $is_blocked ) : ?>
				<p id="aav-popup-desc" class="aav-subtitle">
					<?php echo esc_html( $settings['popup_subtitle'] ); ?>
				</p>
			<?php endif; ?>
		</div>

		<!-- Content Body -->
		<div class="aav-card-body" id="aav-card-body-content">
			<?php
			if ( $is_blocked ) {
				$age         = $user_age;
				$minimum_age = $min_age;
				require AAV_PLUGIN_DIR . 'public/views/access-denied.php';
			} else {
				$hide_instruction = true;
				require AAV_PLUGIN_DIR . 'public/views/age-form.php';
			}
			?>
		</div>
	</div>
</div>
