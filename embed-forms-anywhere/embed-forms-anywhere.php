<?php
/**
 * Plugin Name:       Embed Forms Anywhere
 * Description:       Embed the forms of your WordPress site on external websites.
 * Version:           0.2.0
 * Requires at least: 6.8
 * Requires PHP:      7.4
 * Author:            Gonzalo Díaz
 * Author URI:        https://gon.cl/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       embed-forms-anywhere
 *
 * @package EmbedFormsAnywhere
 */

defined( 'ABSPATH' ) || exit;

define( 'EMFA_VERSION', '0.2.0' );
define( 'EMFA_FILE', __FILE__ );
define( 'EMFA_DIR', plugin_dir_path( __FILE__ ) );

require_once EMFA_DIR . 'includes/providers.php';
require_once EMFA_DIR . 'includes/settings.php';
require_once EMFA_DIR . 'includes/render.php';

if ( is_admin() ) {
	require_once EMFA_DIR . 'includes/admin.php';
}
