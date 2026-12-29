<?php
/**
 * Serves the isolated form page at /?emfa_form=ID.
 *
 * @package EmbedFormsAnywhere
 */

defined( 'ABSPATH' ) || exit;

/**
 * Renders the form when requested and enabled.
 */
function emfa_render_embed() {
	// Public, read-only endpoint: a nonce does not apply.
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$form_id = isset( $_GET['emfa_form'] ) ? absint( $_GET['emfa_form'] ) : 0;

	if ( ! $form_id ) {
		return;
	}

	$provider = emfa_provider_for( $form_id );

	if ( ! $provider || ! emfa_form_settings( $form_id )['enabled'] ) {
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
	header( "Content-Security-Policy: frame-ancestors 'self' " . implode( ' ', emfa_allowed_origins( $form_id ) ) );

	add_filter( 'show_admin_bar', '__return_false' );
	wp_enqueue_script( 'emfa-resize', plugins_url( 'assets/js/resize.js', EMFA_FILE ), array(), EMFA_VERSION, true );

	require EMFA_DIR . 'templates/embed.php';
	exit;
}
add_action( 'template_redirect', 'emfa_render_embed', 0 );
