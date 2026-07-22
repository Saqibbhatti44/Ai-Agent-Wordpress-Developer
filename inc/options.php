<?php
defined( 'ABSPATH' ) || exit;

// ── ACF Options Pages ─────────────────────────────────────────────────────────
// Requires ACF Pro. Creates a "Theme Settings" parent with sub-pages.
// TODO: rename the menu_slug and page_title values to match the project.

if ( ! function_exists( 'acf_add_options_page' ) ) {
	return;
}

acf_add_options_page( [
	'page_title'  => __( 'Theme Settings', DGS_TEXTDOMAIN ),
	'menu_title'  => __( 'Theme Settings', DGS_TEXTDOMAIN ),
	'menu_slug'   => 'dgs-theme-settings',
	'capability'  => 'manage_options',
	'redirect'    => true,
	'icon_url'    => 'dashicons-admin-appearance',
] );

acf_add_options_sub_page( [
	'page_title'  => __( 'Header Settings', DGS_TEXTDOMAIN ),
	'menu_title'  => __( 'Header', DGS_TEXTDOMAIN ),
	'menu_slug'   => 'dgs-header-settings',
	'parent_slug' => 'dgs-theme-settings',
] );

acf_add_options_sub_page( [
	'page_title'  => __( 'Footer Settings', DGS_TEXTDOMAIN ),
	'menu_title'  => __( 'Footer', DGS_TEXTDOMAIN ),
	'menu_slug'   => 'dgs-footer-settings',
	'parent_slug' => 'dgs-theme-settings',
] );

acf_add_options_sub_page( [
	'page_title'  => __( '404 Page', DGS_TEXTDOMAIN ),
	'menu_title'  => __( '404 Page', DGS_TEXTDOMAIN ),
	'menu_slug'   => 'dgs-404-settings',
	'parent_slug' => 'dgs-theme-settings',
] );

// TODO: add project-specific sub-pages below (e.g. Home Hero, Contact, etc.)

// ── ACF field definitions for the above option pages ─────────────────────────
// (can move to inc/acf-fields.php if the list grows large)

add_action( 'acf/init', function () {

	// Header
	acf_add_local_field_group( [
		'key'    => 'group_dgs_header',
		'title'  => 'Header Settings',
		'fields' => [
			[
				'key'           => 'field_dgs_site_logo',
				'label'         => 'Site Logo',
				'name'          => 'site_logo',
				'type'          => 'image',
				'return_format' => 'array',
			],
			[
				'key'           => 'field_dgs_alt_logo',
				'label'         => 'Alternate Logo (e.g. white version)',
				'name'          => 'alt_logo',
				'type'          => 'image',
				'return_format' => 'array',
			],
			[
				'key'           => 'field_dgs_show_lang_switcher',
				'label'         => 'Show Language Switcher',
				'name'          => 'show_language_switcher',
				'type'          => 'true_false',
				'default_value' => 1,
			],
		],
		'location' => [ [ [ 'param' => 'options_page', 'operator' => '==', 'value' => 'dgs-header-settings' ] ] ],
	] );

	// Footer
	acf_add_local_field_group( [
		'key'    => 'group_dgs_footer',
		'title'  => 'Footer Settings',
		'fields' => [
			[
				'key'           => 'field_dgs_footer_logo',
				'label'         => 'Footer Logo',
				'name'          => 'footer_logo',
				'type'          => 'image',
				'return_format' => 'array',
			],
			[
				'key'     => 'field_dgs_copyright',
				'label'   => 'Copyright Text',
				'name'    => 'footer_copyright',
				'type'    => 'text',
				'default_value' => '© ' . date( 'Y' ) . ' ' . get_bloginfo( 'name' ) . '. All Rights Reserved.',
			],
			[
				'key'        => 'field_dgs_social_links',
				'label'      => 'Social Links',
				'name'       => 'social_links',
				'type'       => 'repeater',
				'sub_fields' => [
					[ 'key' => 'field_dgs_social_platform', 'label' => 'Platform', 'name' => 'platform', 'type' => 'text' ],
					[ 'key' => 'field_dgs_social_url',      'label' => 'URL',      'name' => 'url',      'type' => 'url'  ],
					[ 'key' => 'field_dgs_social_icon',     'label' => 'Icon',     'name' => 'icon',     'type' => 'image', 'return_format' => 'array' ],
				],
			],
		],
		'location' => [ [ [ 'param' => 'options_page', 'operator' => '==', 'value' => 'dgs-footer-settings' ] ] ],
	] );

	// 404
	acf_add_local_field_group( [
		'key'    => 'group_dgs_404',
		'title'  => '404 Page',
		'fields' => [
			[ 'key' => 'field_dgs_404_label',       'label' => 'Error Label',   'name' => '404_error_label',  'type' => 'text', 'default_value' => 'Error'          ],
			[ 'key' => 'field_dgs_404_subheading',  'label' => 'Subheading',    'name' => '404_subheading',   'type' => 'text', 'default_value' => 'Page not found.' ],
			[ 'key' => 'field_dgs_404_description', 'label' => 'Description',   'name' => '404_description',  'type' => 'textarea', 'default_value' => 'The page you are looking for doesn\'t exist or has been moved.' ],
			[ 'key' => 'field_dgs_404_cta',         'label' => 'Button Label',  'name' => '404_cta_label',    'type' => 'text', 'default_value' => 'Go to Homepage'  ],
		],
		'location' => [ [ [ 'param' => 'options_page', 'operator' => '==', 'value' => 'dgs-404-settings' ] ] ],
	] );

} );
