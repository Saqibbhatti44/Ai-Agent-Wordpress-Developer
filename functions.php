<?php
defined( 'ABSPATH' ) || exit;

// ── Constants ─────────────────────────────────────────────────────────────────
// TODO: update version each release
define( 'DGS_VERSION',    '1.0.0' );
define( 'DGS_DIR',        get_template_directory() );
define( 'DGS_URI',        get_template_directory_uri() );
define( 'DGS_ASSETS_DIR', DGS_DIR . '/assets' );
define( 'DGS_ASSETS_URI', DGS_URI . '/assets' );

// ── Core includes ─────────────────────────────────────────────────────────────
require_once DGS_DIR . '/inc/i18n.php';
require_once DGS_DIR . '/inc/enqueue.php';
require_once DGS_DIR . '/inc/nav-walker.php';
require_once DGS_DIR . '/inc/admin.php';
require_once DGS_DIR . '/inc/acf-fields.php';
require_once DGS_DIR . '/inc/cf7-validation.php';
// Project-specific (fill in per project):
require_once DGS_DIR . '/inc/options.php';
require_once DGS_DIR . '/inc/cpt.php';
require_once DGS_DIR . '/inc/ajax.php';

// ── SVG upload support ────────────────────────────────────────────────────────
add_filter( 'upload_mimes', function ( $mimes ) {
	$mimes['svg'] = 'image/svg+xml';
	return $mimes;
} );

// ── Helpers ───────────────────────────────────────────────────────────────────

/**
 * Get an ACF options field with a safe fallback.
 * Works with WPML multilingual option pages automatically.
 */
function dgs_get_option( $field_name, $default = null ) {
	if ( ! function_exists( 'get_field' ) ) {
		return $default;
	}
	$value = get_field( $field_name, 'option' );
	if ( null === $value || '' === $value || [] === $value ) {
		return $default;
	}
	return $value;
}

/**
 * Find the permalink of the first page using a given template file.
 * Respects WPML language filtering.
 */
function dgs_get_template_page_url( $template_name ) {
	$pages = get_posts( [
		'post_type'      => 'page',
		'post_status'    => 'publish',
		'posts_per_page' => 1,
		'meta_key'       => '_wp_page_template',
		'meta_value'     => $template_name,
		'fields'         => 'ids',
	] );
	return empty( $pages ) ? '' : get_permalink( $pages[0] );
}

// ── Theme setup ───────────────────────────────────────────────────────────────
add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'html5', [ 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' ] );
	load_theme_textdomain( DGS_TEXTDOMAIN, DGS_DIR . '/languages' );

	register_nav_menus( [
		'primary' => __( 'Primary Navigation', DGS_TEXTDOMAIN ),
	] );
} );

// ── Disable Gutenberg for all pages/CPTs ──────────────────────────────────────
// All content is managed via ACF fields — no need for the block editor.
add_filter( 'use_block_editor_for_post', '__return_false' );
add_filter( 'use_block_editor_for_post_type', '__return_false' );

// ── Remove default Posts from admin (if not needed) ───────────────────────────
// Uncomment if the project has no blog:
// add_action( 'init', function () {
//     unregister_post_type( 'post' );
// } );

// ── Disable CF7 auto-paragraph wrapping ───────────────────────────────────────
add_filter( 'wpcf7_autop_or_not', '__return_false' );


// ── Contact Form 7 tweaks ─────────────────────────────────────────────────────
// Prevent CF7 from auto-wrapping form fields in <p> tags (keeps custom layout intact).
add_filter( 'wpcf7_autop_or_not', '__return_false' );



// Prevents logo/icon flicker and layout shifts (CLS). No effect if WP Rocket is not active.
add_filter( 'rocket_lazyload_excluded_src', function ( $src ) {
    $src[] = 'svg';
    return $src;
} );




function my_cf7_autohide_script() {
    if ( function_exists( 'wpcf7' ) ) {
        wp_enqueue_script(
            'cf7-autohide',
            get_template_directory_uri() . '/inc/cf7-autohide.js',
            array('jquery'),
            '5.0',
            true // load in footer
        );
    }
}
add_action( 'wp_enqueue_scripts', 'my_cf7_autohide_script' );



add_filter('wpcf7_form_elements', function($content) {
    return str_replace(
        'id="cvUpload"',
        'id="cvUpload" multiple',
        $content
    );
});
