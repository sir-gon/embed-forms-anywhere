<?php
/**
 * Jetpack Forms provider.
 *
 * @package EmbedFormsAnywhere
 */

defined( 'ABSPATH' ) || exit;

/**
 * Saved forms of Jetpack Forms. Forms written inline in a page have no ID of their own.
 */
class EMFA_Provider_Jetpack implements EMFA_Provider {

	/**
	 * Name shown in the settings screen.
	 *
	 * @return string
	 */
	public function label() {
		return 'Jetpack Forms';
	}

	/**
	 * Post type that stores the forms.
	 *
	 * @return string
	 */
	public function post_type() {
		return 'jetpack_form';
	}

	/**
	 * Whether the forms module is active.
	 *
	 * @return bool
	 */
	public function is_available() {
		return post_type_exists( 'jetpack_form' ) && WP_Block_Type_Registry::get_instance()->is_registered( 'jetpack/contact-form' );
	}

	/**
	 * Returns the form markup.
	 *
	 * @param int $form_id Form post ID.
	 * @return string
	 */
	public function render( $form_id ) {
		global $post;

		// Jetpack turns its stylesheet on during wp_head, which has not run yet.
		if ( class_exists( '\Automattic\Jetpack\Forms\ContactForm\Contact_Form' ) ) {
			\Automattic\Jetpack\Forms\ContactForm\Contact_Form::style_on();
		}

		// Jetpack records the current post as the source of a submission. Without this
		// it would be the latest blog post, taken from the home query.
		$post = get_post( $form_id ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
		setup_postdata( $post );
		$html = do_blocks( sprintf( '<!-- wp:jetpack/contact-form {"ref":%d} /-->', $form_id ) );
		wp_reset_postdata();

		return $html;
	}
}
