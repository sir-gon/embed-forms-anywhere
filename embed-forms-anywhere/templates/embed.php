<?php
/**
 * Isolated form page.
 *
 * @package EmbedFormsAnywhere
 * @var int           $form_id  Form post ID.
 * @var EMFA_Provider $provider Owner of the form.
 */

defined( 'ABSPATH' ) || exit;

// Rendered before wp_head() so the provider can enqueue its assets.
$emfa_form = $provider->render( $form_id );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="robots" content="noindex">
	<?php wp_head(); ?>
	<style>html, body { margin: 0; padding: 0; min-height: 0; background: transparent; }
		#emfa-embed { display: flow-root; padding: 0 2px 4px; }</style>
</head>
<body <?php body_class( 'emfa-page' ); ?>>
	<?php wp_body_open(); ?>
	<div id="emfa-embed">
		<?php echo $emfa_form; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Markup built by the form plugin. ?>
	</div>
	<?php wp_footer(); ?>
</body>
</html>
