<?php
/**
 * Isolated form page.
 *
 * @package EFCF7
 * @var int $form_id Contact form post ID.
 */

defined( 'ABSPATH' ) || exit;

// Rendered before wp_head() so Contact Form 7 can enqueue its assets.
$efcf7_form = do_shortcode( sprintf( '[contact-form-7 id="%d"]', $form_id ) );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="robots" content="noindex">
	<?php wp_head(); ?>
	<style>html, body { margin: 0; padding: 0; min-height: 0; background: transparent; }</style>
</head>
<body>
	<div id="efcf7-embed">
		<?php echo $efcf7_form; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Markup built by Contact Form 7. ?>
	</div>
	<?php wp_footer(); ?>
</body>
</html>
