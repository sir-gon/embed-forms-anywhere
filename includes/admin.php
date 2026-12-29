<?php
/**
 * Settings screen under the Settings menu.
 *
 * @package EmbedFormsAnywhere
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'admin_init',
	function () {
		register_setting(
			'emfa',
			EMFA_OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => 'emfa_sanitize_settings',
			)
		);
	}
);

add_action(
	'admin_menu',
	function () {
		add_options_page(
			__( 'Embed Forms Anywhere', 'embed-forms-anywhere' ),
			__( 'Embed Forms', 'embed-forms-anywhere' ),
			'manage_options',
			'emfa',
			'emfa_settings_page'
		);
	}
);

add_filter(
	'plugin_action_links_' . plugin_basename( EMFA_FILE ),
	function ( $links ) {
		if ( ! current_user_can( 'manage_options' ) ) {
			return $links;
		}

		$settings_link = sprintf(
			'<a href="%s">%s</a>',
			esc_url( admin_url( 'options-general.php?page=emfa' ) ),
			esc_html__( 'Settings', 'embed-forms-anywhere' )
		);

		array_unshift( $links, $settings_link );

		return $links;
	}
);

/**
 * Builds the one-line snippet for a form.
 *
 * @param int   $form_id Form post ID.
 * @param array $form    Form settings.
 * @return string
 */
function emfa_snippet( $form_id, $form ) {
	// Text for the user to copy into another site; it is never output as a script here.
	return sprintf(
		// phpcs:ignore WordPress.WP.EnqueuedResources.NonEnqueuedScript
		'<script src="%s" data-site="%s" data-form="%d" data-height="%d" data-auto="%d" data-title="%s" async></script>',
		esc_url( plugins_url( 'assets/js/embed.js', EMFA_FILE ) ),
		esc_url( home_url( '/' ) ),
		$form_id,
		$form['height'],
		$form['auto'] ? 1 : 0,
		esc_attr( $form['title'] )
	);
}

/**
 * Prints the fields of one form.
 *
 * @param WP_Post $post Form post.
 */
function emfa_form_fields( $post ) {
	$form = emfa_form_settings( $post->ID );
	$name = EMFA_OPTION . '[forms][' . $post->ID . ']';
	?>
	<h3><?php echo esc_html( $post->post_title ? $post->post_title : '#' . $post->ID ); ?></h3>
	<table class="form-table" role="presentation">
		<tr>
			<th><?php esc_html_e( 'Embedding', 'embed-forms-anywhere' ); ?></th>
			<td><label><input type="checkbox" name="<?php echo esc_attr( $name ); ?>[enabled]" value="1" <?php checked( $form['enabled'] ); ?>> <?php esc_html_e( 'Enable', 'embed-forms-anywhere' ); ?></label></td>
		</tr>
		<tr>
			<th><?php esc_html_e( 'Domains (override)', 'embed-forms-anywhere' ); ?></th>
			<td><textarea name="<?php echo esc_attr( $name ); ?>[domains]" rows="2" class="large-text code"><?php echo esc_textarea( $form['domains'] ); ?></textarea></td>
		</tr>
		<tr>
			<th><?php esc_html_e( 'Height (px)', 'embed-forms-anywhere' ); ?></th>
			<td>
				<input type="number" min="100" max="5000" name="<?php echo esc_attr( $name ); ?>[height]" value="<?php echo esc_attr( $form['height'] ); ?>">
				<label><input type="checkbox" name="<?php echo esc_attr( $name ); ?>[auto]" value="1" <?php checked( $form['auto'] ); ?>> <?php esc_html_e( 'Adjust automatically', 'embed-forms-anywhere' ); ?></label>
			</td>
		</tr>
		<tr>
			<th><?php esc_html_e( 'Frame title', 'embed-forms-anywhere' ); ?></th>
			<td><input type="text" class="regular-text" name="<?php echo esc_attr( $name ); ?>[title]" value="<?php echo esc_attr( $form['title'] ); ?>"></td>
		</tr>
		<?php if ( $form['enabled'] ) : ?>
			<tr>
				<th><?php esc_html_e( 'Embed code', 'embed-forms-anywhere' ); ?></th>
				<td><textarea readonly rows="3" class="large-text code" onfocus="this.select()"><?php echo esc_textarea( emfa_snippet( $post->ID, $form ) ); ?></textarea></td>
			</tr>
		<?php endif; ?>
	</table>
	<?php
}

/**
 * Prints the settings screen.
 */
function emfa_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$settings  = get_option( EMFA_OPTION, array() );
	$providers = emfa_providers();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Embed Forms Anywhere', 'embed-forms-anywhere' ); ?></h1>
		<?php if ( ! $providers ) : ?>
			<div class="notice notice-warning"><p><?php esc_html_e( 'No supported form plugin is active.', 'embed-forms-anywhere' ); ?></p></div>
		<?php endif; ?>
		<form method="post" action="options.php">
			<?php settings_fields( 'emfa' ); ?>
			<h2><?php esc_html_e( 'Allowed domains', 'embed-forms-anywhere' ); ?></h2>
			<p><?php esc_html_e( 'One per line, for example https://example.com. Leave empty to allow only this site.', 'embed-forms-anywhere' ); ?></p>
			<textarea name="<?php echo esc_attr( EMFA_OPTION ); ?>[domains]" rows="4" class="large-text code"><?php echo esc_textarea( $settings['domains'] ?? '' ); ?></textarea>
			<?php
			foreach ( $providers as $provider ) {
				$forms = get_posts(
					array(
						'post_type'   => $provider->post_type(),
						'post_status' => 'publish',
						'numberposts' => -1,
						'orderby'     => 'title',
						'order'       => 'ASC',
					)
				);

				echo '<h2>' . esc_html( $provider->label() ) . '</h2>';

				if ( ! $forms ) {
					echo '<p>' . esc_html__( 'No saved forms found.', 'embed-forms-anywhere' ) . '</p>';
				}

				array_map( 'emfa_form_fields', $forms );
			}

			submit_button();
			?>
		</form>
	</div>
	<?php
}
