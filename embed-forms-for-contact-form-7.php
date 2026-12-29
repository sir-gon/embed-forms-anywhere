<?php
/**
 * Plugin Name:       Embed Forms for Contact Form 7
 * Description:       Embed Contact Form 7 forms on external websites.
 * Version:           0.1.0
 * Requires at least: 6.5
 * Requires PHP:      7.4
 * Requires Plugins:  contact-form-7
 * Author:            Gonzalo Díaz
 * Author URI:        https://gon.cl/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       embed-forms-for-contact-form-7
 *
 * @package EFCF7
 */

defined( 'ABSPATH' ) || exit;

define( 'EFCF7_VERSION', '0.1.0' );
define( 'EFCF7_MIN_CF7', '6.2.4' );
define( 'EFCF7_FILE', __FILE__ );
define( 'EFCF7_DIR', plugin_dir_path( __FILE__ ) );

/**
 * Loads the plugin when a supported Contact Form 7 version is active.
 */
function efcf7_bootstrap() {
	if ( ! defined( 'WPCF7_VERSION' ) || version_compare( WPCF7_VERSION, EFCF7_MIN_CF7, '<' ) ) {
		add_action( 'admin_notices', 'efcf7_requirements_notice' );
		return;
	}

	require_once EFCF7_DIR . 'includes/settings.php';
	require_once EFCF7_DIR . 'includes/render.php';

	if ( is_admin() ) {
		require_once EFCF7_DIR . 'includes/admin.php';
	}
}
add_action( 'plugins_loaded', 'efcf7_bootstrap' );

/**
 * Shows the unmet requirement in the dashboard.
 */
function efcf7_requirements_notice() {
	printf(
		'<div class="notice notice-error"><p>%s</p></div>',
		esc_html(
			sprintf(
				/* translators: %s: minimum Contact Form 7 version. */
				__( 'Embed Forms requires Contact Form 7 %s or later.', 'embed-forms-for-contact-form-7' ),
				EFCF7_MIN_CF7
			)
		)
	);
}
