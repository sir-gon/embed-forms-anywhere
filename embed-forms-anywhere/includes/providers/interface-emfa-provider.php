<?php
/**
 * Contract for form providers.
 *
 * @package EmbedFormsAnywhere
 */

defined( 'ABSPATH' ) || exit;

/**
 * A plugin whose forms are stored as posts and can be rendered by ID.
 */
interface EMFA_Provider {

	/**
	 * Name shown in the settings screen.
	 *
	 * @return string
	 */
	public function label();

	/**
	 * Post type that stores the forms.
	 *
	 * @return string
	 */
	public function post_type();

	/**
	 * Whether the underlying plugin is usable.
	 *
	 * @return bool
	 */
	public function is_available();

	/**
	 * Returns the form markup and enqueues its assets.
	 *
	 * @param int $form_id Form post ID.
	 * @return string
	 */
	public function render( $form_id );
}
