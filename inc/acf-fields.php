<?php
defined( 'ABSPATH' ) || exit;

// ── Auto field widths in ACF admin UI ─────────────────────────────────────────
add_filter( 'acf/prepare_field', function ( $field ) {
	if ( empty( $field['type'] ) ) {
		return $field;
	}

	$widths = [
		'text'     => '50%',
		'url'      => '50%',
		'email'    => '50%',
		'image'    => '50%',
		'link'     => '50%',
		'textarea' => '75%',
		'true_false' => '25%',
		'repeater' => '100%',
	];

	if ( isset( $widths[ $field['type'] ] ) ) {
		$field['wrapper']['width'] = $widths[ $field['type'] ];
	}

	return $field;
} );

// ── ACF field groups ──────────────────────────────────────────────────────────
// Register all ACF field groups here via acf_add_local_field_group().
// This keeps field definitions in code (version-controlled) instead of the DB.
//
// Starter groups already registered in inc/options.php:
//   - Header Settings  (site logo, alt logo, language switcher toggle)
//   - Footer Settings  (footer logo, copyright text, social links)
//   - 404 Settings     (heading, description, CTA label)
//
// TODO: Add project-specific field groups below.
// Example:
// acf_add_local_field_group([
//     'key'    => 'group_home_hero',
//     'title'  => 'Home Hero',
//     'fields' => [...],
//     'location' => [[['param'=>'page_template','operator'=>'==','value'=>'front-page.php']]],
// ]);
