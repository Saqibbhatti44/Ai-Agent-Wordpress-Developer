<?php
defined( 'ABSPATH' ) || exit;

// Register ACF Options page — Theme Settings
add_action( 'init', function () {
    if ( ! function_exists( 'acf_add_options_page' ) ) {
        return;
    }

    acf_add_options_page( [
        'page_title'  => __( 'Theme Settings', 'baraya' ),
        'menu_title'  => __( 'Theme Settings', 'baraya' ),
        'menu_slug'   => 'baraya-theme-settings',
        'capability'  => 'manage_options',
        'icon_url'    => 'dashicons-admin-customizer',
        'position'    => 2,
        'redirect'    => true,
    ] );

    acf_add_options_sub_page( [
        'page_title'  => __( 'Header Settings', 'baraya' ),
        'menu_title'  => __( 'Header', 'baraya' ),
        'menu_slug'   => 'baraya-header-settings',
        'parent_slug' => 'baraya-theme-settings',
        'capability'  => 'manage_options',
    ] );

    acf_add_options_sub_page( [
        'page_title'  => __( 'Footer Settings', 'baraya' ),
        'menu_title'  => __( 'Footer', 'baraya' ),
        'menu_slug'   => 'baraya-footer-settings',
        'parent_slug' => 'baraya-theme-settings',
        'capability'  => 'manage_options',
    ] );

    acf_add_options_sub_page( [
        'page_title'  => __( 'News Settings', 'baraya' ),
        'menu_title'  => __( 'News', 'baraya' ),
        'menu_slug'   => 'baraya-news-settings',
        'parent_slug' => 'baraya-theme-settings',
        'capability'  => 'manage_options',
    ] );

    acf_add_options_sub_page( [
        'page_title'  => __( 'Social Links', 'baraya' ),
        'menu_title'  => __( 'Social Links', 'baraya' ),
        'menu_slug'   => 'baraya-social-links',
        'parent_slug' => 'baraya-theme-settings',
        'capability'  => 'manage_options',
    ] );
} );
