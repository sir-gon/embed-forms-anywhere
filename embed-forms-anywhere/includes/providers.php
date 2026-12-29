<?php
/**
 * Form provider registry.
 *
 * @package EmbedFormsAnywhere
 */

defined( 'ABSPATH' ) || exit;

require_once EMFA_DIR . 'includes/providers/interface-emfa-provider.php';
require_once EMFA_DIR . 'includes/providers/class-emfa-provider-cf7.php';
require_once EMFA_DIR . 'includes/providers/class-emfa-provider-jetpack.php';

/**
 * Returns the providers that can be used on this site. Call after `init`.
 *
 * @return EMFA_Provider[]
 */
function emfa_providers() {
	/**
	 * Filters the form providers.
	 *
	 * @param EMFA_Provider[] $providers Registered providers.
	 */
	$providers = apply_filters( 'emfa_providers', array( new EMFA_Provider_CF7(), new EMFA_Provider_Jetpack() ) );

	return array_filter(
		$providers,
		function ( $provider ) {
			return $provider instanceof EMFA_Provider && $provider->is_available();
		}
	);
}

/**
 * Returns the provider that owns a form, if the form is published.
 *
 * @param int $form_id Form post ID.
 * @return EMFA_Provider|null
 */
function emfa_provider_for( $form_id ) {
	if ( 'publish' !== get_post_status( $form_id ) ) {
		return null;
	}

	foreach ( emfa_providers() as $provider ) {
		if ( get_post_type( $form_id ) === $provider->post_type() ) {
			return $provider;
		}
	}

	return null;
}
