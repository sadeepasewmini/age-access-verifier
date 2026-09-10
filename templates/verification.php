<?php
/**
 * Template: Strict Gate Screen or Shortcode View
 *
 * This template can be overridden by copying it to yourtheme/age-access-verifier/verification.php
 *
 * @package AgeAccessVerifier
 */

defined( 'ABSPATH' ) || exit;

$settings      = AAV_Settings::get_all();
$min_age       = ! empty( $args['minimum_age'] ) ? absint( $args['minimum_age'] ) : absint( $settings['minimum_age'] );
$title         = ! empty( $args['title'] ) ? $args['title'] : $settings['popup_title'];
$desc          = ! empty( $args['description'] ) ? $args['description'] : $settings['instruction'];
$logo_url      = AAV_Settings::get_logo_url();
$is_standalone = ! did_action( 'wp_head' ); // Called as strict gate before wp_head
?>

<?php if ( $is_standalone ) : ?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?php echo esc_html( $title ); ?> &mdash; <?php bloginfo( 'name' ); ?></title>
	<meta name="robots" content="noindex, nofollow">
	<?php
	// Load scripts & styles for standalone gate.
	AAV_Public::enqueue_assets();
	wp_print_styles();
	wp_print_head_scripts();
	?>
</head>
<body class="aav-strict-gate-body">
<?php endif; ?>

<div class="aav-verification-container" style="max-width: <?php echo esc_attr( $settings['popup_width'] ); ?>px; margin: 30px auto;">
	<div class="aav-modal-card" style="margin: 0 auto; box-shadow: 0 10px 25px rgba(0,0,0,0.2);">
		<div class="aav-card-header">
			<?php if ( ! empty( $logo_url ) ) : ?>
				<div class="aav-logo-wrap">
					<img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ?: __( 'Site Logo', 'age-access-verifier' ) ); ?>" class="aav-logo" />
				</div>
			<?php endif; ?>

			<h2 class="aav-title"><?php echo esc_html( $title ); ?></h2>
			<p class="aav-subtitle"><?php echo esc_html( $desc ); ?></p>
		</div>

		<div class="aav-card-body">
			<?php
			$custom_min_age = $min_age;
			require AAV_PLUGIN_DIR . 'public/views/age-form.php';
			?>
		</div>
	</div>
</div>

<?php if ( $is_standalone ) : ?>
	<?php wp_print_footer_scripts(); ?>
</body>
</html>
<?php endif; ?>
