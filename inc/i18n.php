<?php
defined( 'ABSPATH' ) || exit;

define( 'DGS_TEXTDOMAIN', 'dg-starter' );

/**
 * Returns the current active language code.
 * Prefers WPML; falls back to WordPress locale.
 */
function dgs_get_current_language() {
	if ( defined( 'ICL_LANGUAGE_CODE' ) ) {
		return ICL_LANGUAGE_CODE;
	}
	return function_exists( 'determine_locale' ) ? determine_locale() : get_locale();
}

/**
 * Translate a post/term ID to the current language using WPML.
 * Returns the original ID if WPML is not active.
 */
function dgs_translate_object_id( $id, $type = 'page', $return_original = true ) {
	if ( ! function_exists( 'wpml_object_id_filter' ) ) {
		return $id;
	}
	$translated = apply_filters( 'wpml_object_id', $id, $type, $return_original );
	return $translated ?: $id;
}
