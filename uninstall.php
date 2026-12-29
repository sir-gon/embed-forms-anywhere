<?php
/**
 * Removes plugin data on uninstall.
 *
 * @package EFCF7
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'efcf7_settings' );
