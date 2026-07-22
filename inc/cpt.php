<?php
defined( 'ABSPATH' ) || exit;

// ── Custom Post Types ─────────────────────────────────────────────────────────
// TODO: register project-specific post types here.
//
// Naming convention used in Fibrex:  {project_slug}_{post_type}
// Example for a "News" CPT:
//
// add_action( 'init', function () {
//     register_post_type( 'dgs_news', [
//         'labels' => [
//             'name'          => __( 'News',     DGS_TEXTDOMAIN ),
//             'singular_name' => __( 'News Item', DGS_TEXTDOMAIN ),
//         ],
//         'public'            => true,
//         'show_in_rest'      => false,
//         'supports'          => [ 'title' ],   // ACF handles all other fields
//         'has_archive'       => false,
//         'rewrite'           => [ 'slug' => 'news' ],
//         'menu_icon'         => 'dashicons-megaphone',
//     ] );
// } );
//
// After adding CPTs: Settings → Permalinks → Save (to flush rewrite rules).
