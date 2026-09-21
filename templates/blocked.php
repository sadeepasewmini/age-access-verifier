<?php
/**
 * Template: Blocked / Access Denied Screen (HTTP 403)
 *
 * This template can be overridden by copying it to yourtheme/age-access-verifier/blocked.php
 *
 * @package AgeAccessVerifier
 */

defined( 'ABSPATH' ) || exit;

$settings    = AAV_Settings::get_all();
$min_age     = ! empty( $minimum_age ) ? absint( $minimum_age ) : absint( $settings['minimum_age'] );
$user_age    = ! empty( $age ) ? absint( $age ) : ( $min_age - 1 );

// Failsafe: if visitor is actually eligible, grant access and redirect.
if ( AAV_Age_Calculator::is_eligible( $user_age, $min_age ) ) {
	AAV_Verification::set_verification( 'allowed', $user_age );
	$redirect_url = isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : home_url( '/' );
	wp_safe_redirect( $redirect_url );
	exit;
}

$raw_message = $settings['block_message'];
$message     = AAV_Access_Control::format_message( $raw_message, $user_age, $min_age );
$redirect    = ! empty( $settings['redirect_url'] ) ? $settings['redirect_url'] : '';
$logo_url    = ! empty( $settings['logo_url'] ) ? $settings['logo_url'] : '';
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?php esc_html_e( 'Access Denied - Age Restriction', 'age-access-verifier' ); ?> &mdash; <?php bloginfo( 'name' ); ?></title>
	<meta name="robots" content="noindex, nofollow">
	<style>
		:root {
			--bg-color: <?php echo esc_html( $settings['card_bg_color'] ); ?>;
			--text-color: <?php echo esc_html( $settings['card_text_color'] ); ?>;
			--accent: <?php echo esc_html( $settings['accent_color'] ); ?>;
		}
		* { box-sizing: border-box; margin: 0; padding: 0; }
		body {
			background: #0b1120;
			color: #f8fafc;
			font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
			display: flex;
			align-items: center;
			justify-content: center;
			min-height: 100vh;
			padding: 24px;
		}
		.aav-blocked-card {
			background: var(--bg-color, #1e293b);
			color: var(--text-color, #f8fafc);
			max-width: 520px;
			width: 100%;
			border-radius: 16px;
			padding: 44px 36px;
			text-align: center;
			box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.6), 0 0 0 1px rgba(255, 255, 255, 0.08);
		}
		.aav-blocked-logo {
			max-height: 60px;
			margin-bottom: 24px;
		}
		.aav-icon-wrap {
			width: 72px;
			height: 72px;
			margin: 0 auto 20px auto;
			background: rgba(239, 68, 68, 0.15);
			border: 2px solid rgba(239, 68, 68, 0.35);
			border-radius: 50%;
			display: flex;
			align-items: center;
			justify-content: center;
			color: #ef4444;
		}
		.aav-icon-wrap svg {
			width: 36px;
			height: 36px;
		}
		h1 {
			font-size: 26px;
			font-weight: 700;
			color: #f87171;
			margin-bottom: 16px;
		}
		p {
			font-size: 16px;
			line-height: 1.6;
			opacity: 0.9;
			margin-bottom: 28px;
		}
		.aav-btn {
			display: inline-block;
			background: rgba(255, 255, 255, 0.1);
			color: #ffffff;
			border: 1px solid rgba(255, 255, 255, 0.2);
			padding: 12px 28px;
			border-radius: 8px;
			text-decoration: none;
			font-weight: 600;
			font-size: 15px;
			transition: all 0.2s ease;
			cursor: pointer;
		}
		.aav-btn:hover {
			background: rgba(255, 255, 255, 0.2);
		}
	</style>
</head>
<body>
	<main class="aav-blocked-card" role="main">
		<?php if ( ! empty( $logo_url ) ) : ?>
			<img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php bloginfo( 'name' ); ?>" class="aav-blocked-logo">
		<?php endif; ?>

		<div class="aav-icon-wrap">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
				<circle cx="12" cy="12" r="10"></circle>
				<line x1="4.93" y1="4.93" x2="19.07" y2="19.07"></line>
			</svg>
		</div>

		<h1><?php esc_html_e( 'Access Denied', 'age-access-verifier' ); ?></h1>

		<p><?php echo esc_html( $message ); ?></p>

		<?php if ( ! empty( $redirect ) ) : ?>
			<div class="aav-denied-actions">
				<a href="<?php echo esc_url( $redirect ); ?>" class="aav-btn">
					<?php esc_html_e( 'Leave Website', 'age-access-verifier' ); ?>
				</a>
			</div>
		<?php endif; ?>
	</main>
</body>
</html>
