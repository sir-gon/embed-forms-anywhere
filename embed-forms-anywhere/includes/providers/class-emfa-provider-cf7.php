<?php
/**
 * Contact Form 7 provider.
 *
 * @package EmbedFormsAnywhere
 */

defined( 'ABSPATH' ) || exit;

/**
 * Forms made with Contact Form 7.
 */
class EMFA_Provider_CF7 implements EMFA_Provider {

	/**
	 * Oldest supported version, due to security fixes.
	 */
	const MIN_VERSION = '6.2.4';

	/**
	 * Name shown in the settings screen.
	 *
	 * @return string
	 */
	public function label() {
		return 'Contact Form 7';
	}

	/**
	 * Post type that stores the forms.
	 *
	 * @return string
	 */
	public function post_type() {
		return 'wpcf7_contact_form';
	}

	/**
	 * Whether a supported version is active.
	 *
	 * @return bool
	 */
	public function is_available() {
		return defined( 'WPCF7_VERSION' ) && version_compare( WPCF7_VERSION, self::MIN_VERSION, '>=' );
	}

	/**
	 * Returns the form markup.
	 *
	 * @param int $form_id Form post ID.
	 * @return string
	 */
	public function render( $form_id ) {
		return do_shortcode( sprintf( '[contact-form-7 id="%d"]', $form_id ) );
	}
}
