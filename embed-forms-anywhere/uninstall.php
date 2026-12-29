<?php
/**
 * Removes plugin data on uninstall.
 *
 * @package EmbedFormsAnywhere
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'emfa_settings' );
