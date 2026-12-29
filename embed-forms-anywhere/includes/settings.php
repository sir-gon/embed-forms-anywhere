<?php
/**
 * Settings access and sanitization.
 *
 * @package EmbedFormsAnywhere
 */

defined( 'ABSPATH' ) || exit;

const EMFA_OPTION = 'emfa_settings';

/**
 * Returns the settings of one form, merged with the defaults.
 *
 * @param int $form_id Form post ID.
 * @return array
 */
function emfa_form_settings( $form_id ) {
	$settings = get_option( EMFA_OPTION, array() );
	$defaults = array(
		'enabled' => false,
		'domains' => '',
		'height'  => 500,
		'auto'    => true,
		'title'   => '',
	);

	return wp_parse_args( $settings['forms'][ $form_id ] ?? array(), $defaults );
}

/**
 * Returns the origins allowed to frame a form. Form domains override the global list.
 *
 * @param int $form_id Form post ID.
 * @return string[]
 */
function emfa_allowed_origins( $form_id ) {
	$settings = get_option( EMFA_OPTION, array() );
	$domains  = emfa_form_settings( $form_id )['domains'];

	if ( '' === $domains ) {
		$domains = $settings['domains'] ?? '';
	}

	return array_values( array_filter( explode( "\n", $domains ) ) );
}

/**
 * Reduces a list of URLs to valid origins, one per line.
 *
 * @param string $value Raw textarea value.
 * @return string
 */
function emfa_sanitize_origins( $value ) {
	$origins = array();

	foreach ( preg_split( '/[\s,]+/', (string) $value, -1, PREG_SPLIT_NO_EMPTY ) as $line ) {
		$parts  = wp_parse_url( $line );
		$scheme = strtolower( $parts['scheme'] ?? '' );
		$host   = strtolower( $parts['host'] ?? '' );

		// The host is restricted because it ends up inside an HTTP header.
		if ( ! in_array( $scheme, array( 'http', 'https' ), true ) || ! preg_match( '/^[a-z0-9.-]+$/', $host ) ) {
			continue;
		}

		$port      = isset( $parts['port'] ) ? ':' . (int) $parts['port'] : '';
		$origins[] = $scheme . '://' . $host . $port;
	}

	return implode( "\n", array_unique( $origins ) );
}

/**
 * Sanitizes the whole option before it is saved.
 *
 * @param mixed $input Submitted value.
 * @return array
 */
function emfa_sanitize_settings( $input ) {
	$input = is_array( $input ) ? $input : array();
	$saved = get_option( EMFA_OPTION, array() );

	// Forms of a deactivated provider are not submitted; keep their settings.
	$output = array(
		'domains' => emfa_sanitize_origins( $input['domains'] ?? '' ),
		'forms'   => $saved['forms'] ?? array(),
	);

	foreach ( (array) ( $input['forms'] ?? array() ) as $form_id => $form ) {
		$output['forms'][ absint( $form_id ) ] = array(
			'enabled' => ! empty( $form['enabled'] ),
			'domains' => emfa_sanitize_origins( $form['domains'] ?? '' ),
			'height'  => min( 5000, max( 100, absint( $form['height'] ?? 500 ) ) ),
			'auto'    => ! empty( $form['auto'] ),
			'title'   => sanitize_text_field( $form['title'] ?? '' ),
		);
	}

	return $output;
}
