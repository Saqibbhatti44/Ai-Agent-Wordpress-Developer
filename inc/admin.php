<?php
defined( 'ABSPATH' ) || exit;

// ── Hide admin menu items for non-admins ──────────────────────────────────────
add_action( 'admin_menu', function () {
	if ( current_user_can( 'manage_options' ) ) {
		return;
	}
	remove_menu_page( 'edit-comments.php' );
	remove_menu_page( 'tools.php' );
} );

// ── Hide default Posts CPT from admin menu and dashboard ─────────────────────
// We never use WordPress default posts — all news/blog content uses custom CPTs.
add_action( 'admin_menu', function () {
	remove_menu_page( 'edit.php' );
} );

add_action( 'admin_bar_menu', function ( $wp_admin_bar ) {
	$wp_admin_bar->remove_node( 'new-post' );
}, 999 );

add_filter( 'post_type_link', function( $link, $post ) {
	return $link;
}, 10, 2 );

// Remove Posts from dashboard At a Glance widget
add_filter( 'dashboard_glance_items', function( $items ) {
	foreach ( $items as $key => $item ) {
		if ( strpos( $item, 'post' ) !== false ) {
			unset( $items[ $key ] );
		}
	}
	return $items;
} );

// ── Custom login page branding ────────────────────────────────────────────────
add_action( 'login_enqueue_scripts', function () {
	// TODO: replace logo path with project logo
	$logo_url = DGS_ASSETS_URI . '/svg/logo.svg';
	echo '<style>
		body.login { background: #0a0a0a; }
		#login h1 a {
			background-image: url(' . esc_url( $logo_url ) . ');
			background-size: contain;
			width: 200px;
			height: 60px;
		}
	</style>';
} );

add_filter( 'login_headerurl', function () {
	return home_url();
} );

// ── SVG safe upload ───────────────────────────────────────────────────────────
add_filter( 'wp_check_filetype_and_ext', function ( $data, $file, $filename, $mimes ) {
	if ( ! $data['type'] ) {
		$ext = strtolower( pathinfo( $filename, PATHINFO_EXTENSION ) );
		if ( $ext === 'svg' ) {
			$data['type'] = 'image/svg+xml';
			$data['ext']  = 'svg';
		}
	}
	return $data;
}, 10, 4 );

// ── Disable block editor everywhere except Privacy and Terms pages ───────────
// All content is managed via ACF. Classic editor is allowed only on pages that
// use template-privacy.php or template-terms.php (plain content, no ACF fields).
add_filter( 'use_block_editor_for_post', function ( $use, $post ) {
	if ( $post->post_type !== 'page' ) {
		return false;
	}
	$allowed_templates = [
		'template-privacy.php',
		'template-terms.php',
	];
	$template = get_page_template_slug( $post->ID );
	return in_array( $template, $allowed_templates, true );
}, 10, 2 );

// Disable block editor for all CPTs
add_filter( 'use_block_editor_for_post_type', function ( $use, $post_type ) {
	if ( $post_type === 'page' ) {
		return $use;
	}
	return false;
}, 10, 2 );

// ── Force title on custom post types ─────────────────────────────────────────
// TODO: add your CPT slugs to the array below
add_action( 'save_post', function ( $post_id, $post ) {
	$enforced_types = [
		// 'your_cpt_slug',
	];

	if ( ! in_array( $post->post_type, $enforced_types, true ) ) {
		return;
	}
	if ( empty( trim( $post->post_title ) ) && $post->post_status === 'publish' ) {
		wp_update_post( [
			'ID'          => $post_id,
			'post_status' => 'draft',
		] );
	}
}, 10, 2 );
