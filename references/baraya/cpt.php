<?php
defined( 'ABSPATH' ) || exit;

// ════════════════════════════════════════════════════════════════
//  CUSTOM POST TYPES
// ════════════════════════════════════════════════════════════════

add_action( 'init', function () {

    // ── Services ─────────────────────────────────────────────────
    register_post_type( 'baraya_service', [
        'labels' => [
            'name'               => __( 'Services', 'baraya' ),
            'singular_name'      => __( 'Service', 'baraya' ),
            'add_new'            => __( 'Add New Service', 'baraya' ),
            'add_new_item'       => __( 'Add New Service', 'baraya' ),
            'edit_item'          => __( 'Edit Service', 'baraya' ),
            'all_items'          => __( 'All Services', 'baraya' ),
            'search_items'       => __( 'Search Services', 'baraya' ),
            'not_found'          => __( 'No services found.', 'baraya' ),
            'not_found_in_trash' => __( 'No services found in Trash.', 'baraya' ),
        ],
        'public'              => true,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'menu_position'       => 5,
        'menu_icon'           => 'dashicons-heart',
        'supports'            => [ 'title', 'thumbnail' ],
        'has_archive'         => false,
        'publicly_queryable'  => false,
        'rewrite'             => false,
        'show_in_rest'        => false,
    ] );

    // ── News ─────────────────────────────────────────────────────
    register_post_type( 'baraya_news', [
        'labels' => [
            'name'               => __( 'News', 'baraya' ),
            'singular_name'      => __( 'News Item', 'baraya' ),
            'add_new'            => __( 'Add News', 'baraya' ),
            'add_new_item'       => __( 'Add News Item', 'baraya' ),
            'edit_item'          => __( 'Edit News Item', 'baraya' ),
            'all_items'          => __( 'All News', 'baraya' ),
            'search_items'       => __( 'Search News', 'baraya' ),
            'not_found'          => __( 'No news found.', 'baraya' ),
            'not_found_in_trash' => __( 'No news found in Trash.', 'baraya' ),
        ],
        'public'              => true,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'menu_position'       => 6,
        'menu_icon'           => 'dashicons-megaphone',
        'supports'            => [ 'title', 'thumbnail' ],
        'has_archive'         => false,
        'publicly_queryable'  => true,
        'rewrite'             => [ 'slug' => 'news', 'with_front' => false ],
        'show_in_rest'        => false,
    ] );

    // ── People ───────────────────────────────────────────────────
    register_post_type( 'baraya_people', [
        'labels' => [
            'name'               => __( 'Our People', 'baraya' ),
            'singular_name'      => __( 'Person', 'baraya' ),
            'add_new'            => __( 'Add Person', 'baraya' ),
            'add_new_item'       => __( 'Add Person', 'baraya' ),
            'edit_item'          => __( 'Edit Person', 'baraya' ),
            'all_items'          => __( 'All People', 'baraya' ),
            'search_items'       => __( 'Search People', 'baraya' ),
            'not_found'          => __( 'No people found.', 'baraya' ),
            'not_found_in_trash' => __( 'No people found in Trash.', 'baraya' ),
        ],
        'public'              => true,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'menu_position'       => 7,
        'menu_icon'           => 'dashicons-groups',
        'supports'            => [ 'title', 'thumbnail' ],
        'has_archive'         => false,
        'publicly_queryable'  => false,
        'rewrite'             => false,
        'show_in_rest'        => false,
    ] );

    // ── Rehabilitation Programs ────────────────────────────────
    register_post_type( 'baraya_rehab', [
        'labels' => [
            'name'               => __( 'Rehabilitation Programs', 'baraya' ),
            'singular_name'      => __( 'Rehabilitation Program', 'baraya' ),
            'add_new'            => __( 'Add Program', 'baraya' ),
            'add_new_item'       => __( 'Add Program', 'baraya' ),
            'edit_item'          => __( 'Edit Program', 'baraya' ),
            'all_items'          => __( 'All Programs', 'baraya' ),
            'search_items'       => __( 'Search Programs', 'baraya' ),
            'not_found'          => __( 'No programs found.', 'baraya' ),
            'not_found_in_trash' => __( 'No programs found in Trash.', 'baraya' ),
        ],
        'public'             => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'menu_position'      => 8,
        'menu_icon'          => 'dashicons-universal-access',
        'supports'           => [ 'title' ],
        'has_archive'        => false,
        'publicly_queryable' => false,
        'rewrite'            => false,
        'show_in_rest'       => false,
    ] );

    // ── FAQ ──────────────────────────────────────────────────────
    register_post_type( 'baraya_faq', [
        'labels' => [
            'name'               => __( 'FAQs', 'baraya' ),
            'singular_name'      => __( 'FAQ', 'baraya' ),
            'add_new'            => __( 'Add FAQ', 'baraya' ),
            'add_new_item'       => __( 'Add FAQ', 'baraya' ),
            'edit_item'          => __( 'Edit FAQ', 'baraya' ),
            'all_items'          => __( 'All FAQs', 'baraya' ),
            'search_items'       => __( 'Search FAQs', 'baraya' ),
            'not_found'          => __( 'No FAQs found.', 'baraya' ),
            'not_found_in_trash' => __( 'No FAQs found in Trash.', 'baraya' ),
        ],
        'public'              => true,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'menu_position'       => 8,
        'menu_icon'           => 'dashicons-editor-help',
        'supports'            => [ 'title' ],
        'has_archive'         => false,
        'publicly_queryable'  => false,
        'rewrite'             => false,
        'show_in_rest'        => false,
    ] );

} );

// ════════════════════════════════════════════════════════════════
//  TAXONOMIES
// ════════════════════════════════════════════════════════════════

add_action( 'init', function () {

    // ── Service Type (Inpatient / Outpatient) ─────────────────────
    register_taxonomy( 'service_type', 'baraya_service', [
        'labels' => [
            'name'          => __( 'Service Types', 'baraya' ),
            'singular_name' => __( 'Service Type', 'baraya' ),
            'add_new_item'  => __( 'Add New Service Type', 'baraya' ),
            'edit_item'     => __( 'Edit Service Type', 'baraya' ),
            'all_items'     => __( 'All Service Types', 'baraya' ),
        ],
        'public'            => false,
        'show_ui'           => true,
        'show_in_menu'      => true,
        'hierarchical'      => true,
        'show_admin_column' => true,
        'rewrite'           => false,
        'show_in_rest'      => false,
    ] );

    // ── People Department ─────────────────────────────────────────
    register_taxonomy( 'people_department', 'baraya_people', [
        'labels' => [
            'name'          => __( 'Departments', 'baraya' ),
            'singular_name' => __( 'Department', 'baraya' ),
            'add_new_item'  => __( 'Add New Department', 'baraya' ),
            'edit_item'     => __( 'Edit Department', 'baraya' ),
            'all_items'     => __( 'All Departments', 'baraya' ),
        ],
        'public'            => false,
        'show_ui'           => true,
        'show_in_menu'      => true,
        'hierarchical'      => true,
        'show_admin_column' => true,
        'rewrite'           => false,
        'show_in_rest'      => false,
    ] );

} );
