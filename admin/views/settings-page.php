<?php
/**
 * Admin Settings Page Wrapper with Tabbed Navigation.
 *
 * @package AgeAccessVerifier
 */

defined( 'ABSPATH' ) || exit;

$tabs = array(
	'general'     => array(
		'title' => __( 'General', 'age-access-verifier' ),
		'icon'  => 'dashicons-admin-generic',
	),
	'appearance'  => array(
		'title' => __( 'Appearance', 'age-access-verifier' ),
		'icon'  => 'dashicons-art',
	),
	'messages'    => array(
		'title' => __( 'Messages', 'age-access-verifier' ),
		'icon'  => 'dashicons-format-chat',
	),
	'privacy'     => array(
		'title' => __( 'Privacy & GDPR', 'age-access-verifier' ),
		'icon'  => 'dashicons-shield',
	),
);

if ( class_exists( 'WooCommerce' ) ) {
	$tabs['woocommerce'] = array(
		'title' => __( 'WooCommerce', 'age-access-verifier' ),
		'icon'  => 'dashicons-cart',
	);
}
?>

<div class="wrap aav-admin-wrapper">
	<h1 class="screen-reader-text"><?php esc_html_e( 'Age Access Verifier Settings', 'age-access-verifier' ); ?></h1>
	<hr class="wp-header-end" style="border:0; margin:0; height:0;">

	<div id="aav-notices-container">
		<?php settings_errors(); ?>
	</div>

	<div class="aav-admin-header">
		<div class="aav-header-brand">
			<div class="aav-header-icon">
				<span class="dashicons dashicons-lock"></span>
			</div>
			<div class="aav-header-text">
				<div class="aav-header-title-row">
					<span class="aav-header-title"><?php esc_html_e( 'Age Access Verifier', 'age-access-verifier' ); ?></span>
					<span class="aav-badge">v<?php echo esc_html( AAV_VERSION ); ?></span>
				</div>
				<p class="aav-header-desc">
					<?php esc_html_e( 'Secure server-side age comparison and gatekeeping for your website.', 'age-access-verifier' ); ?>
				</p>
			</div>
		</div>
		<div class="aav-header-actions">
			<button type="button" id="aav-reset-test-state" class="button button-secondary">
				<span class="dashicons dashicons-image-rotate"></span>
				<?php esc_html_e( 'Reset My Verification State', 'age-access-verifier' ); ?>
			</button>
		</div>
	</div>

	<div class="aav-admin-container">
		<!-- Sidebar Navigation Tabs -->
		<nav class="nav-tab-wrapper aav-tabs">
			<?php foreach ( $tabs as $tab_id => $tab_data ) : ?>
				<a href="<?php echo esc_url( add_query_arg( 'tab', $tab_id ) ); ?>"
				   class="nav-tab <?php echo ( $active_tab === $tab_id ) ? 'nav-tab-active' : ''; ?>">
					<span class="dashicons <?php echo esc_attr( $tab_data['icon'] ); ?>"></span>
					<?php echo esc_html( $tab_data['title'] ); ?>
				</a>
			<?php endforeach; ?>
		</nav>

		<!-- Settings Form Content -->
		<div class="aav-tab-content card">
			<form method="post" action="options.php" id="aav-settings-form">
				<?php
				settings_fields( 'aav_settings_group' );

				switch ( $active_tab ) {
					case 'appearance':
						require_once AAV_PLUGIN_DIR . 'admin/views/appearance-settings.php';
						break;
					case 'messages':
						require_once AAV_PLUGIN_DIR . 'admin/views/messages-settings.php';
						break;
					case 'privacy':
						require_once AAV_PLUGIN_DIR . 'admin/views/privacy-settings.php';
						break;
					case 'woocommerce':
						if ( class_exists( 'WooCommerce' ) ) {
							require_once AAV_PLUGIN_DIR . 'admin/views/woocommerce-settings.php';
						}
						break;
					case 'general':
					default:
						require_once AAV_PLUGIN_DIR . 'admin/views/general-settings.php';
						break;
				}

				submit_button( __( 'Save All Changes', 'age-access-verifier' ), 'primary aav-save-button' );
				?>
			</form>
		</div>
	</div>
</div>
