<?php
/**
 * Serves the isolated form page at /?efcf7_form=ID.
 *
 * @package EFCF7
 */

defined( 'ABSPATH' ) || exit;

/**
 * Renders the form when requested and enabled.
 */
function efcf7_render_embed() {
	// Public, read-only endpoint: a nonce does not apply.
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$form_id = isset( $_GET['efcf7_form'] ) ? absint( $_GET['efcf7_form'] ) : 0;

	if ( ! $form_id ) {
		return;
	}

	if ( 'wpcf7_contact_form' !== get_post_type( $form_id ) || ! efcf7_form_settings( $form_id )['enabled'] ) {
		status_header( 404 );
		nocache_headers();
		exit;
	}

	// Ask page cache plugins to skip this response, so headers stay current.
	if ( ! defined( 'DONOTCACHEPAGE' ) ) {
		define( 'DONOTCACHEPAGE', true ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals
	}

	status_header( 200 );
	nocache_headers();
	header_remove( 'X-Frame-Options' );
	header( "Content-Security-Policy: frame-ancestors 'self' " . implode( ' ', efcf7_allowed_origins( $form_id ) ) );

	add_filter( 'show_admin_bar', '__return_false' );
	wp_enqueue_script( 'efcf7-resize', plugins_url( 'assets/js/resize.js', EFCF7_FILE ), array(), EFCF7_VERSION, true );

	require EFCF7_DIR . 'templates/embed.php';
	exit;
}
add_action( 'template_redirect', 'efcf7_render_embed', 0 );
