<?php
/**
 * Settings screen under the Contact Form 7 menu.
 *
 * @package EFCF7
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'admin_init',
	function () {
		register_setting(
			'efcf7',
			EFCF7_OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => 'efcf7_sanitize_settings',
			)
		);
	}
);

add_action(
	'admin_menu',
	function () {
		add_submenu_page(
			'wpcf7',
			__( 'Embed Forms', 'embed-forms-for-contact-form-7' ),
			__( 'Embed', 'embed-forms-for-contact-form-7' ),
			'manage_options',
			'efcf7',
			'efcf7_settings_page'
		);
	},
	20
);

/**
 * Builds the one-line snippet for a form.
 *
 * @param int   $form_id Contact form post ID.
 * @param array $form    Form settings.
 * @return string
 */
function efcf7_snippet( $form_id, $form ) {
	// Text for the user to copy into another site; it is never output as a script here.
	return sprintf(
		// phpcs:ignore WordPress.WP.EnqueuedResources.NonEnqueuedScript
		'<script src="%s" data-site="%s" data-form="%d" data-height="%d" data-auto="%d" data-title="%s" async></script>',
		esc_url( plugins_url( 'assets/js/embed.js', EFCF7_FILE ) ),
		esc_url( home_url( '/' ) ),
		$form_id,
		$form['height'],
		$form['auto'] ? 1 : 0,
		esc_attr( $form['title'] )
	);
}

/**
 * Prints the settings screen.
 */
function efcf7_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$settings = get_option( EFCF7_OPTION, array() );
	$forms    = get_posts(
		array(
			'post_type'   => 'wpcf7_contact_form',
			'numberposts' => -1,
			'orderby'     => 'title',
			'order'       => 'ASC',
		)
	);
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Embed Forms', 'embed-forms-for-contact-form-7' ); ?></h1>
		<?php settings_errors(); ?>
		<form method="post" action="options.php">
			<?php settings_fields( 'efcf7' ); ?>
			<h2><?php esc_html_e( 'Allowed domains', 'embed-forms-for-contact-form-7' ); ?></h2>
			<p><?php esc_html_e( 'One per line, for example https://example.com. Leave empty to allow only this site.', 'embed-forms-for-contact-form-7' ); ?></p>
			<textarea name="efcf7_settings[domains]" rows="4" class="large-text code"><?php echo esc_textarea( $settings['domains'] ?? '' ); ?></textarea>

			<?php foreach ( $forms as $post ) : ?>
				<?php
				$form = efcf7_form_settings( $post->ID );
				$name = 'efcf7_settings[forms][' . $post->ID . ']';
				?>
				<h2><?php echo esc_html( $post->post_title ); ?></h2>
				<table class="form-table" role="presentation">
					<tr>
						<th><?php esc_html_e( 'Embedding', 'embed-forms-for-contact-form-7' ); ?></th>
						<td><label><input type="checkbox" name="<?php echo esc_attr( $name ); ?>[enabled]" value="1" <?php checked( $form['enabled'] ); ?>> <?php esc_html_e( 'Enable', 'embed-forms-for-contact-form-7' ); ?></label></td>
					</tr>
					<tr>
						<th><?php esc_html_e( 'Domains (override)', 'embed-forms-for-contact-form-7' ); ?></th>
						<td><textarea name="<?php echo esc_attr( $name ); ?>[domains]" rows="2" class="large-text code"><?php echo esc_textarea( $form['domains'] ); ?></textarea></td>
					</tr>
					<tr>
						<th><?php esc_html_e( 'Height (px)', 'embed-forms-for-contact-form-7' ); ?></th>
						<td>
							<input type="number" min="100" max="5000" name="<?php echo esc_attr( $name ); ?>[height]" value="<?php echo esc_attr( $form['height'] ); ?>">
							<label><input type="checkbox" name="<?php echo esc_attr( $name ); ?>[auto]" value="1" <?php checked( $form['auto'] ); ?>> <?php esc_html_e( 'Adjust automatically', 'embed-forms-for-contact-form-7' ); ?></label>
						</td>
					</tr>
					<tr>
						<th><?php esc_html_e( 'Frame title', 'embed-forms-for-contact-form-7' ); ?></th>
						<td><input type="text" class="regular-text" name="<?php echo esc_attr( $name ); ?>[title]" value="<?php echo esc_attr( $form['title'] ); ?>"></td>
					</tr>
					<?php if ( $form['enabled'] ) : ?>
						<tr>
							<th><?php esc_html_e( 'Embed code', 'embed-forms-for-contact-form-7' ); ?></th>
							<td><textarea readonly rows="3" class="large-text code" onfocus="this.select()"><?php echo esc_textarea( efcf7_snippet( $post->ID, $form ) ); ?></textarea></td>
						</tr>
					<?php endif; ?>
				</table>
			<?php endforeach; ?>

			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}
