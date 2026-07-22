<?php
defined( 'ABSPATH' ) || exit;

// ── Auto-set field widths by type (avoids 100% stretch on short fields) ──────
add_filter( 'acf/prepare_field', function ( $field ) {
    if ( ! empty( $field['wrapper']['width'] ) ) {
        return $field; // respect explicitly set widths
    }
    $widths = [
        'text'        => '50',
        'url'         => '50',
        'email'       => '50',
        'select'      => '30',
        'radio'       => '30',
        'true_false'  => '25',
        'date_picker' => '25',
        'image'       => '50',
        'file'        => '50',
        'post_object' => '50',
        'textarea'    => '75',
    ];
    if ( isset( $widths[ $field['type'] ] ) ) {
        $field['wrapper']['width'] = $widths[ $field['type'] ];
    }
    return $field;
} );

add_action( 'init', function () {
    if ( ! function_exists( 'acf_add_local_field_group' ) ) {
        return;
    }

    // ════════════════════════════════════════════════════════════
    //  1. HEADER SETTINGS  (Options → Header)
    // ════════════════════════════════════════════════════════════
    acf_add_local_field_group( [
        'key'      => 'group_baraya_header',
        'title'    => 'Header Settings',
        'location' => [ [ [ 'param' => 'options_page', 'operator' => '==', 'value' => 'baraya-header-settings' ] ] ],
        'fields'   => [
            [
                'key'   => 'field_header_site_logo_white',
                'label' => 'Site Logo ',
                'name'  => 'site_logo_white',
                'type'  => 'image',
                'return_format' => 'array',
                'preview_size'  => 'medium',
                'instructions'  => 'Recommended size: 176×158px. Used on dark/hero backgrounds. Upload SVG or PNG.',
            ],
            [
                'key'   => 'field_header_show_search',
                'label' => 'Show Search Bar',
                'name'  => 'show_search',
                'type'  => 'true_false',
                'ui'    => 1,
                'default_value' => 1,
            ],
            [
                'key'   => 'field_header_show_language_switcher',
                'label' => 'Show Language Switcher',
                'name'  => 'show_language_switcher',
                'type'  => 'true_false',
                'ui'    => 1,
                'default_value' => 1,
            ],
            [
                'key'   => 'field_header_book_appointment_label',
                'label' => 'Patient Portal Button Label',
                'name'  => 'book_appointment_label',
                'type'  => 'text',
                'maxlength'     => 30,
                'instructions'  => 'Max 30 characters. Text on the Patient Portal header button (e.g. Patient Portal). Leave both empty to hide the button.',
            ],
            [
                'key'   => 'field_header_book_appointment_url',
                'label' => 'Patient Portal Button URL',
                'name'  => 'book_appointment_url',
                'type'  => 'url',
                'instructions' => 'Link for the Patient Portal header button. Full URL (https://…) or path from site root. Leave both empty to hide the button.',
            ],

        ],
    ] );

    // ════════════════════════════════════════════════════════════
    //  2. FOOTER SETTINGS  (Options → Footer)
    // ════════════════════════════════════════════════════════════
    acf_add_local_field_group( [
        'key'      => 'group_baraya_footer',
        'title'    => 'Footer Settings',
        'location' => [ [ [ 'param' => 'options_page', 'operator' => '==', 'value' => 'baraya-footer-settings' ] ] ],
        'fields'   => [
            [
                'key'   => 'field_footer_logo',
                'label' => 'Footer Logo',
                'name'  => 'footer_logo',
                'type'  => 'image',
                'return_format' => 'array',
                'preview_size'  => 'medium',
                'instructions'  => 'Recommended size: 176×158px. Upload SVG or PNG.',
            ],
            [
                'key'   => 'field_footer_description',
                'label' => 'Footer Description',
                'name'  => 'footer_description',
                'type'  => 'textarea',
                'rows'  => 4,
                'instructions' => 'Max ~200 characters. Short tagline or description shown in the footer.',
            ],
            // Quick Links
            [
                'key'           => 'field_footer_quick_links_heading',
                'label'         => 'Quick Links — Column Heading',
                'name'          => 'footer_quick_links_heading',
                'type'          => 'text',
                'default_value' => 'Quick Links',
                'instructions'  => 'Max 40 characters. Footer column heading.',
            ],
            [
                'key'    => 'field_footer_quick_links',
                'label'  => 'Quick Links',
                'name'   => 'footer_quick_links',
                'type'   => 'repeater',
                'layout' => 'table',
                'button_label' => 'Add Link',
                'sub_fields'   => [
                    [ 'key' => 'field_footer_ql_label', 'label' => 'Label', 'name' => 'link_label', 'type' => 'text', 'column_width' => '50' ],
                    [ 'key' => 'field_footer_ql_url',   'label' => 'URL',   'name' => 'link_url',   'type' => 'url',  'column_width' => '50' ],
                ],
            ],
            // Hospitals Links
            [
                'key'           => 'field_footer_hospitals_heading',
                'label'         => 'Hospitals & Clinics — Column Heading',
                'name'          => 'footer_hospitals_heading',
                'type'          => 'text',
                'default_value' => 'Hospitals & Clinics',
                'instructions'  => 'Max 40 characters. Footer column heading.',
            ],
            [
                'key'    => 'field_footer_hospitals_links',
                'label'  => 'Hospitals / Clinics Links',
                'name'   => 'footer_hospitals_links',
                'type'   => 'repeater',
                'layout' => 'table',
                'button_label' => 'Add Link',
                'sub_fields'   => [
                    [ 'key' => 'field_footer_hl_label', 'label' => 'Label', 'name' => 'link_label', 'type' => 'text', 'column_width' => '50' ],
                    [ 'key' => 'field_footer_hl_url',   'label' => 'URL',   'name' => 'link_url',   'type' => 'url',  'column_width' => '50' ],
                ],
            ],
            // Contact Section
            [
                'key'           => 'field_footer_contact_heading',
                'label'         => 'Contact — Column Heading',
                'name'          => 'footer_contact_heading',
                'type'          => 'text',
                'default_value' => 'Contact US',
                'instructions'  => 'Max 40 characters. Footer column heading.',
            ],
            // Email Us
            [
                'key'           => 'field_footer_email_label',
                'label'         => 'Email Us — Label',
                'name'          => 'footer_email_label',
                'type'          => 'text',
                'default_value' => 'Email Us',
                'instructions'  => 'Max 20 characters. e.g. Email Us',
                'wrapper'       => [ 'width' => '40' ],
            ],
            [
                'key'     => 'field_footer_email_address',
                'label'   => 'Email Us — Address',
                'name'    => 'footer_email_address',
                'type'    => 'text',
                'instructions' => 'Enter a valid email address. e.g. info@baraya.com',
                'wrapper' => [ 'width' => '60' ],
            ],
            // Call Us
            [
                'key'           => 'field_footer_call_label',
                'label'         => 'Call Us — Label',
                'name'          => 'footer_call_label',
                'type'          => 'text',
                'default_value' => 'Call Us',
                'instructions'  => 'Max 20 characters. e.g. Call Us',
            ],
            [
                'key'    => 'field_footer_call_items',
                'label'  => 'Call Us — Numbers',
                'name'   => 'footer_call_items',
                'type'   => 'repeater',
                'layout' => 'table',
                'button_label' => 'Add Number',
                'sub_fields'   => [
                    [ 'key' => 'field_footer_call_title',  'label' => 'Title',  'name' => 'call_title',  'type' => 'text', 'instructions' => 'e.g. Riyadh, Main Line', 'column_width' => '40' ],
                    [ 'key' => 'field_footer_call_number', 'label' => 'Number', 'name' => 'call_number', 'type' => 'text', 'instructions' => 'Enter phone number with country code. e.g. +966 11 000 0000', 'column_width' => '60' ],
                ],
            ],
            // Locations
            [
                'key'    => 'field_footer_locations',
                'label'  => 'Locations',
                'name'   => 'footer_locations',
                'type'   => 'repeater',
                'layout' => 'table',
                'button_label' => 'Add Location',
                'sub_fields'   => [
                    [ 'key' => 'field_footer_loc_title',   'label' => 'Title',   'name' => 'location_title',   'type' => 'text',     'instructions' => 'Max 40 characters. e.g. Riyadh HQ', 'column_width' => '35' ],
                    [ 'key' => 'field_footer_loc_address', 'label' => 'Address', 'name' => 'location_address', 'type' => 'textarea', 'instructions' => 'Max ~100 characters. Full street address.', 'column_width' => '65', 'rows' => 2 ],
                ],
            ],
            // Social Links → now managed globally via Theme Settings → Social Links
            [
                'key'   => 'field_footer_copyright',
                'label' => 'Copyright Text',
                'name'  => 'footer_copyright',
                'type'  => 'wysiwyg',
                'tabs'  => 'visual',
                'toolbar' => 'basic',
                'media_upload' => 0,
                'instructions'  => 'Displayed at the bottom of the footer. Use the link button to add links.',
            ],
            [
                'key'           => 'field_whatsapp_enable',
                'label'         => 'Show WhatsApp Chat Button',
                'name'          => 'whatsapp_enable',
                'type'          => 'true_false',
                'ui'            => 1,
                'default_value' => 1,
                'wrapper'       => [ 'width' => '25' ],
            ],
            [
                'key'         => 'field_whatsapp_number',
                'label'       => 'WhatsApp Number',
                'name'        => 'whatsapp_number',
                'type'        => 'text',
                'instructions'=> 'Include country code, no spaces or symbols. e.g. 966501234567',
                'wrapper'     => [ 'width' => '50' ],
            ],
        ],
    ] );

    // ════════════════════════════════════════════════════════════
    //  2b. GLOBAL SOCIAL LINKS  (Theme Settings → Social Links)
    // ════════════════════════════════════════════════════════════
    acf_add_local_field_group( [
        'key'      => 'group_baraya_social',
        'title'    => 'Social Links',
        'location' => [ [ [ 'param' => 'options_page', 'operator' => '==', 'value' => 'baraya-social-links' ] ] ],
        'fields'   => [
            [
                'key'          => 'field_global_social_links',
                'label'        => 'Social Links',
                'name'         => 'social_links',
                'type'         => 'repeater',
                'layout'       => 'table',
                'button_label' => 'Add Social Link',
                'instructions' => 'Add each platform once. These are shared across the footer and contact page.',
                'sub_fields'   => [
                    [ 'key' => 'field_global_sl_platform', 'label' => 'Platform', 'name' => 'platform', 'type' => 'text',  'column_width' => '30', 'instructions' => 'e.g. Instagram' ],
                    [ 'key' => 'field_global_sl_url',      'label' => 'URL',      'name' => 'url',      'type' => 'url',   'column_width' => '40' ],
                    [ 'key' => 'field_global_sl_icon',     'label' => 'Icon',     'name' => 'icon',     'type' => 'image', 'return_format' => 'url', 'column_width' => '30', 'instructions' => '24×24px SVG or PNG.' ],
                ],
            ],
        ],
    ] );

    // ════════════════════════════════════════════════════════════
    //  3. HOME PAGE FIELDS
    // ════════════════════════════════════════════════════════════
    acf_add_local_field_group( [
        'key'      => 'group_baraya_home',
        'title'    => 'Home Page',
        'location' => [ [ [ 'param' => 'page_type', 'operator' => '==', 'value' => 'front_page' ] ] ],
        'fields'   => [

            // ── Hero ─────────────────────────────────────────────
            [ 'key' => 'field_home_tab_hero', 'label' => 'Hero Section', 'name' => '', 'type' => 'tab', 'placement' => 'top' ],
            [
                'key'           => 'field_hero_section_enabled',
                'label'         => 'Show Hero Section',
                'name'          => 'hero_section_enabled',
                'type'          => 'true_false',
                'ui'            => 1,
                'default_value' => 1,
                'wrapper'       => [ 'width' => '100' ],
            ],
            [
                'key'   => 'field_hero_media_type',
                'label' => 'Media Type',
                'name'  => 'hero_media_type',
                'type'  => 'select',
                'choices' => [ 'image' => 'Image', 'video' => 'Vimeo Video', 'mp4' => 'MP4 Video (Media Library)' ],
                'default_value' => 'image',
                'return_format' => 'value',
                'conditional_logic' => [ [ [ 'field' => 'field_hero_section_enabled', 'operator' => '==', 'value' => '1' ] ] ],
            ],
            [
                'key'   => 'field_hero_image',
                'label' => 'Hero Background Image (Desktop)',
                'name'  => 'hero_image',
                'type'  => 'image',
                'return_format' => 'array',
                'preview_size'  => 'large',
                'instructions'  => 'Recommended size: 1920×980px. For Image type: hero background. For Video types: used as poster/fallback image.',
                'conditional_logic' => [ [ [ 'field' => 'field_hero_section_enabled', 'operator' => '==', 'value' => '1' ] ] ],
            ],
            [
                'key'   => 'field_hero_image_mobile',
                'label' => 'Hero Background Image (Mobile)',
                'name'  => 'hero_image_mobile',
                'type'  => 'image',
                'return_format' => 'array',
                'preview_size'  => 'medium',
                'instructions'  => 'Recommended size: 768×980px. Optional – falls back to desktop image if left empty. For Video types: used as poster on mobile.',
                'conditional_logic' => [ [ [ 'field' => 'field_hero_section_enabled', 'operator' => '==', 'value' => '1' ] ] ],
            ],
            [
                'key'   => 'field_hero_vimeo_url',
                'label' => 'Vimeo Video URL',
                'name'  => 'hero_vimeo_url',
                'type'  => 'url',
                'instructions' => 'Paste the full Vimeo video URL e.g. https://vimeo.com/123456789',
                'conditional_logic' => [ [ [ 'field' => 'field_hero_section_enabled', 'operator' => '==', 'value' => '1' ], [ 'field' => 'field_hero_media_type', 'operator' => '==', 'value' => 'video' ] ] ],
            ],
            [
                'key'           => 'field_hero_mp4_video',
                'label'         => 'MP4 Video File',
                'name'          => 'hero_mp4_video',
                'type'          => 'file',
                'return_format' => 'array',
                'library'       => 'all',
                'mime_types'    => 'mp4,webm',
                'instructions'  => 'Upload an MP4/WebM video from the media library. Video will autoplay, loop, muted. Desktop image above is used as poster frame.',
                'conditional_logic' => [ [ [ 'field' => 'field_hero_section_enabled', 'operator' => '==', 'value' => '1' ], [ 'field' => 'field_hero_media_type', 'operator' => '==', 'value' => 'mp4' ] ] ],
            ],
            [ 'key' => 'field_hero_heading',     'label' => 'Heading',     'name' => 'hero_heading',     'type' => 'text', 'maxlength' => 80, 'instructions' => 'Max 80 characters. Main hero headline.',                                                               'conditional_logic' => [ [ [ 'field' => 'field_hero_section_enabled', 'operator' => '==', 'value' => '1' ] ] ] ],
            [ 'key' => 'field_hero_description', 'label' => 'Description', 'name' => 'hero_description', 'type' => 'textarea', 'rows' => 3, 'instructions' => 'Max ~200 characters recommended.',             'conditional_logic' => [ [ [ 'field' => 'field_hero_section_enabled', 'operator' => '==', 'value' => '1' ] ] ] ],
            [ 'key' => 'field_hero_cta_label',   'label' => 'Hero CTA Button Label', 'name' => 'hero_cta_label', 'type' => 'text', 'maxlength' => 30, 'instructions' => 'Max 30 characters. e.g. Book Appointment. Opens the appointment popup when the CF7 shortcode below is set. Leave empty to hide the button.', 'conditional_logic' => [ [ [ 'field' => 'field_hero_section_enabled', 'operator' => '==', 'value' => '1' ] ] ] ],
            [
                'key'   => 'field_hero_appointment_popup_heading',
                'label' => 'Book Appointment Popup Heading',
                'name'  => 'hero_appointment_popup_heading',
                'type'  => 'text',
                'maxlength' => 80,
                'default_value' => 'Fill out the form',
                'instructions' => 'Popup title (e.g. Fill out the form). Shown in the appointment modal for the hero CTA and homepage CTA banner.',
                'conditional_logic' => [ [ [ 'field' => 'field_hero_section_enabled', 'operator' => '==', 'value' => '1' ] ] ],
            ],
            [
                'key'   => 'field_hero_appointment_popup_shortcode',
                'label' => 'Book Appointment Form (Contact Form 7)',
                'name'  => 'hero_appointment_popup_shortcode',
                'type'  => 'text',
                'instructions' => 'Paste the CF7 shortcode e.g. [contact-form-7 id="abcfa7b" title="Book Appointment Form"]. When set, the hero CTA and CTA banner open this popup.',
                'conditional_logic' => [ [ [ 'field' => 'field_hero_section_enabled', 'operator' => '==', 'value' => '1' ] ] ],
            ],
            [
                'key'   => 'field_hero_news_card_enable',
                'label' => 'Show News Card on Hero',
                'name'  => 'hero_news_card_enable',
                'type'  => 'true_false',
                'ui'    => 1,
                'conditional_logic' => [ [ [ 'field' => 'field_hero_section_enabled', 'operator' => '==', 'value' => '1' ] ] ],
            ],
            [
                'key'   => 'field_hero_news_post',
                'label' => 'Select News Post',
                'name'  => 'hero_news_post',
                'type'  => 'post_object',
                'post_type' => [ 'baraya_news' ],
                'return_format' => 'object',
                'allow_null'    => 1,
                'instructions'  => 'Select the news item to display in the hero card.',
                'conditional_logic' => [ [ [ 'field' => 'field_hero_section_enabled', 'operator' => '==', 'value' => '1' ], [ 'field' => 'field_hero_news_card_enable', 'operator' => '==', 'value' => '1' ] ] ],
            ],

            // ── Discover Baraya ───────────────────────────────────
            [ 'key' => 'field_home_tab_discover', 'label' => 'Discover Baraya', 'name' => '', 'type' => 'tab', 'placement' => 'top' ],
            [
                'key'           => 'field_discover_section_enabled',
                'label'         => 'Show Discover Baraya Section',
                'name'          => 'discover_section_enabled',
                'type'          => 'true_false',
                'ui'            => 1,
                'default_value' => 1,
                'wrapper'       => [ 'width' => '100' ],
            ],
            [ 'key' => 'field_discover_label',       'label' => 'Section Label',   'name' => 'discover_label',       'type' => 'text',    'default_value' => 'Discover Baraya', 'maxlength' => 40, 'instructions' => 'Max 40 characters. Small label above the heading.', 'conditional_logic' => [ [ [ 'field' => 'field_discover_section_enabled', 'operator' => '==', 'value' => '1' ] ] ] ],
            [ 'key' => 'field_discover_image',       'label' => 'Image',           'name' => 'discover_image',       'type' => 'image',   'return_format' => 'array', 'preview_size' => 'medium', 'instructions' => 'Recommended size: 570×670px.', 'conditional_logic' => [ [ [ 'field' => 'field_discover_section_enabled', 'operator' => '==', 'value' => '1' ] ] ] ],
            [ 'key' => 'field_discover_heading',     'label' => 'Heading',         'name' => 'discover_heading',     'type' => 'text',    'maxlength' => 80, 'instructions' => 'Max 80 characters. Section main heading.', 'conditional_logic' => [ [ [ 'field' => 'field_discover_section_enabled', 'operator' => '==', 'value' => '1' ] ] ] ],
            [ 'key' => 'field_discover_description', 'label' => 'Description',     'name' => 'discover_description', 'type' => 'wysiwyg', 'tabs' => 'visual', 'toolbar' => 'basic', 'media_upload' => 0, 'conditional_logic' => [ [ [ 'field' => 'field_discover_section_enabled', 'operator' => '==', 'value' => '1' ] ] ] ],
            [ 'key' => 'field_discover_cta_label',   'label' => 'CTA Label',       'name' => 'discover_cta_label',   'type' => 'text',    'maxlength' => 30, 'instructions' => 'Max 30 characters. Button label. e.g. Learn More', 'conditional_logic' => [ [ [ 'field' => 'field_discover_section_enabled', 'operator' => '==', 'value' => '1' ] ] ] ],
            [ 'key' => 'field_discover_cta_url',     'label' => 'CTA URL',         'name' => 'discover_cta_url',     'type' => 'url',     'conditional_logic' => [ [ [ 'field' => 'field_discover_section_enabled', 'operator' => '==', 'value' => '1' ] ] ] ],
            [
                'key'    => 'field_discover_accordion',
                'label'  => 'Vision / Mission / Values',
                'name'   => 'discover_accordion',
                'type'   => 'repeater',
                'layout' => 'block',
                'button_label' => 'Add Item',
                'conditional_logic' => [ [ [ 'field' => 'field_discover_section_enabled', 'operator' => '==', 'value' => '1' ] ] ],
                'sub_fields'   => [
                    [ 'key' => 'field_discover_acc_title', 'label' => 'Title', 'name' => 'accordion_title', 'type' => 'text', 'maxlength' => 40, 'instructions' => 'Max 40 characters. e.g. Our Vision' ],
                    [ 'key' => 'field_discover_acc_description', 'label' => 'Short Description', 'name' => 'accordion_short_description', 'type' => 'textarea', 'rows' => 3, 'instructions' => 'Brief text shown when this accordion item is expanded.' ],
                ],
            ],

            // ── Our Services ──────────────────────────────────────
            [ 'key' => 'field_home_tab_services', 'label' => 'Our Services', 'name' => '', 'type' => 'tab', 'placement' => 'top' ],
            [
                'key'           => 'field_services_section_enabled',
                'label'         => 'Show Services Section',
                'name'          => 'services_section_enabled',
                'type'          => 'true_false',
                'ui'            => 1,
                'default_value' => 1,
                'wrapper'       => [ 'width' => '100' ],
            ],
            [ 'key' => 'field_services_label',              'label' => 'Section Label',      'name' => 'services_label',              'type' => 'text',     'default_value' => 'Our Services',  'maxlength' => 40, 'instructions' => 'Max 40 characters. Small label above the heading.', 'conditional_logic' => [ [ [ 'field' => 'field_services_section_enabled', 'operator' => '==', 'value' => '1' ] ] ] ],
            [ 'key' => 'field_services_heading',             'label' => 'Heading',            'name' => 'services_heading',            'type' => 'text',     'maxlength' => 80, 'instructions' => 'Max 80 characters. Section main heading.',            'conditional_logic' => [ [ [ 'field' => 'field_services_section_enabled', 'operator' => '==', 'value' => '1' ] ] ] ],
            [ 'key' => 'field_services_description',         'label' => 'Description',        'name' => 'services_description',        'type' => 'textarea', 'rows' => 3, 'instructions' => 'Max ~200 characters. Short intro paragraph.',   'conditional_logic' => [ [ [ 'field' => 'field_services_section_enabled', 'operator' => '==', 'value' => '1' ] ] ] ],
            [ 'key' => 'field_services_inpatient_tab_label', 'label' => 'Inpatient Tab Label','name' => 'services_inpatient_tab_label','type' => 'text',     'default_value' => 'Inpatient Care',  'maxlength' => 30, 'instructions' => 'Max 30 characters. Tab label for inpatient services.', 'conditional_logic' => [ [ [ 'field' => 'field_services_section_enabled', 'operator' => '==', 'value' => '1' ] ] ] ],
            [ 'key' => 'field_services_outpatient_tab_label','label' => 'Outpatient Tab Label','name' => 'services_outpatient_tab_label','type' => 'text',   'default_value' => 'Outpatient Care', 'maxlength' => 30, 'instructions' => 'Max 30 characters. Tab label for outpatient services.', 'conditional_logic' => [ [ [ 'field' => 'field_services_section_enabled', 'operator' => '==', 'value' => '1' ] ] ] ],
            [ 'key' => 'field_services_cta_label',           'label' => 'CTA Label',          'name' => 'services_cta_label',          'type' => 'text',     'maxlength' => 30, 'instructions' => 'Max 30 characters. Button label. e.g. View All Services', 'conditional_logic' => [ [ [ 'field' => 'field_services_section_enabled', 'operator' => '==', 'value' => '1' ] ] ] ],
            [ 'key' => 'field_services_cta_url',             'label' => 'CTA URL',            'name' => 'services_cta_url',            'type' => 'url',                                                     'conditional_logic' => [ [ [ 'field' => 'field_services_section_enabled', 'operator' => '==', 'value' => '1' ] ] ] ],

            // ── Rehabilitation Program ────────────────────────────
            [ 'key' => 'field_home_tab_rehab', 'label' => 'Rehabilitation Program', 'name' => '', 'type' => 'tab', 'placement' => 'top' ],
            [
                'key'           => 'field_rehab_section_enabled',
                'label'         => 'Show Rehabilitation Section',
                'name'          => 'rehab_section_enabled',
                'type'          => 'true_false',
                'ui'            => 1,
                'default_value' => 1,
                'wrapper'       => [ 'width' => '100' ],
            ],
            [ 'key' => 'field_rehab_label',       'label' => 'Section Label', 'name' => 'rehab_label',       'type' => 'text',     'default_value' => 'Rehabilitation Program', 'maxlength' => 40, 'instructions' => 'Max 40 characters. Small label above the heading.', 'conditional_logic' => [ [ [ 'field' => 'field_rehab_section_enabled', 'operator' => '==', 'value' => '1' ] ] ] ],
            [ 'key' => 'field_rehab_heading',     'label' => 'Heading',       'name' => 'rehab_heading',     'type' => 'text',     'maxlength' => 80, 'instructions' => 'Max 80 characters. Section main heading.',                                                    'conditional_logic' => [ [ [ 'field' => 'field_rehab_section_enabled', 'operator' => '==', 'value' => '1' ] ] ] ],
            [ 'key' => 'field_rehab_description', 'label' => 'Description',   'name' => 'rehab_description', 'type' => 'textarea', 'rows' => 3, 'instructions' => 'Max ~200 characters. Short intro paragraph.',                                                          'conditional_logic' => [ [ [ 'field' => 'field_rehab_section_enabled', 'operator' => '==', 'value' => '1' ] ] ] ],
            [
                'key'               => 'field_rehab_programs',
                'label'             => 'Select Program Cards',
                'name'              => 'rehab_programs',
                'type'              => 'relationship',
                'post_type'         => [ 'baraya_rehab' ],
                'filters'           => [ 'search' ],
                'return_format'     => 'object',
                'elements'          => [],
                'instructions'      => 'Select and order the rehabilitation program cards to display in this section',
                'conditional_logic' => [ [ [ 'field' => 'field_rehab_section_enabled', 'operator' => '==', 'value' => '1' ] ] ],
            ],

            // ── Healthcare Network ────────────────────────────────
            [ 'key' => 'field_home_tab_network', 'label' => 'Healthcare Network', 'name' => '', 'type' => 'tab', 'placement' => 'top' ],
            [
                'key'           => 'field_network_section_enabled',
                'label'         => 'Show Healthcare Network Section',
                'name'          => 'network_section_enabled',
                'type'          => 'true_false',
                'ui'            => 1,
                'default_value' => 1,
                'wrapper'       => [ 'width' => '100' ],
            ],
            [ 'key' => 'field_network_label',       'label' => 'Section Label', 'name' => 'network_label',       'type' => 'text',     'default_value' => 'Our Healthcare Network', 'maxlength' => 40, 'instructions' => 'Max 40 characters. Small label above the heading.', 'conditional_logic' => [ [ [ 'field' => 'field_network_section_enabled', 'operator' => '==', 'value' => '1' ] ] ] ],
            [ 'key' => 'field_network_heading',     'label' => 'Heading',       'name' => 'network_heading',     'type' => 'text',     'maxlength' => 80, 'instructions' => 'Max 80 characters. Section main heading.',                                                   'conditional_logic' => [ [ [ 'field' => 'field_network_section_enabled', 'operator' => '==', 'value' => '1' ] ] ] ],
            [ 'key' => 'field_network_description', 'label' => 'Description',   'name' => 'network_description', 'type' => 'textarea', 'rows' => 3, 'instructions' => 'Max ~200 characters. Short intro paragraph.',                                                         'conditional_logic' => [ [ [ 'field' => 'field_network_section_enabled', 'operator' => '==', 'value' => '1' ] ] ] ],
            [
                'key'               => 'field_network_tabs',
                'label'             => 'Network Tabs',
                'name'              => 'network_tabs',
                'type'              => 'repeater',
                'layout'            => 'block',
                'max'               => 3,
                'button_label'      => 'Add Tab',
                'conditional_logic' => [ [ [ 'field' => 'field_network_section_enabled', 'operator' => '==', 'value' => '1' ] ] ],
                'sub_fields'   => [
                    [ 'key' => 'field_network_tab_label', 'label' => 'Tab Title', 'name' => 'tab_title', 'type' => 'text', 'maxlength' => 30, 'instructions' => 'Max 30 characters. e.g. Riyadh' ],
                    [
                        'key'          => 'field_network_tab_clinics',
                        'label'        => 'Clinics',
                        'name'         => 'tab_clinics',
                        'type'         => 'repeater',
                        'layout'       => 'block',
                        'max'          => 4,
                        'button_label' => 'Add Clinic',
                        'sub_fields'   => [
                            [ 'key' => 'field_network_clinic_name',        'label' => 'Clinic Name',          'name' => 'clinic_name',        'type' => 'text', 'maxlength' => 60, 'instructions' => 'Max 60 characters. Short name shown on the tab thumbnail.' ],
                             [ 'key' => 'field_network_clinic_heading',        'label' => 'Clinic Heading',          'name' => 'clinic_heading',        'type' => 'text', 'maxlength' => 60, 'instructions' => 'Max 60 characters. Larger heading shown in the clinic card.' ],
                            [ 'key' => 'field_network_clinic_description', 'label' => 'Short Description',    'name' => 'clinic_description', 'type' => 'textarea', 'rows' => 2, 'instructions' => 'Max ~120 characters. Short description shown under the clinic heading.' ],
                            [ 'key' => 'field_network_clinic_image',       'label' => 'Image',                'name' => 'clinic_image',       'type' => 'image', 'return_format' => 'array', 'preview_size' => 'medium', 'instructions' => 'Recommended size: 492×437px.' ],
                            [ 'key' => 'field_network_clinic_link',        'label' => 'Link',                 'name' => 'clinic_link',        'type' => 'link', 'return_format' => 'array' ],
                        ],
                    ],
                ],
            ],

            // ── Our People ────────────────────────────────────────
            [ 'key' => 'field_home_tab_people', 'label' => 'Our People', 'name' => '', 'type' => 'tab', 'placement' => 'top' ],
            [
                'key'           => 'field_people_section_enabled',
                'label'         => 'Show Our People Section',
                'name'          => 'people_section_enabled',
                'type'          => 'true_false',
                'ui'            => 1,
                'default_value' => 1,
                'wrapper'       => [ 'width' => '100' ],
            ],
            [ 'key' => 'field_people_label',        'label' => 'Section Label', 'name' => 'people_label',   'type' => 'text', 'default_value' => 'Our People', 'maxlength' => 40, 'instructions' => 'Max 40 characters. Small label above the heading.', 'conditional_logic' => [ [ [ 'field' => 'field_people_section_enabled', 'operator' => '==', 'value' => '1' ] ] ] ],
            [ 'key' => 'field_people_heading',      'label' => 'Heading',       'name' => 'people_heading', 'type' => 'text', 'maxlength' => 80, 'instructions' => 'Max 80 characters. Section main heading.',                                                           'conditional_logic' => [ [ [ 'field' => 'field_people_section_enabled', 'operator' => '==', 'value' => '1' ] ] ] ],
            [
                'key'               => 'field_people_selection',
                'label'             => 'Select People',
                'name'              => 'people_selection',
                'type'              => 'relationship',
                'post_type'         => [ 'baraya_people' ],
                'filters'           => [ 'search' ],
                'return_format'     => 'object',
                'elements'          => [],
                'conditional_logic' => [ [ [ 'field' => 'field_people_section_enabled', 'operator' => '==', 'value' => '1' ] ] ],
            ],

            // ── CTA Banner ────────────────────────────────────────
            [ 'key' => 'field_home_tab_cta', 'label' => 'CTA Banner', 'name' => '', 'type' => 'tab', 'placement' => 'top' ],
            [
                'key'           => 'field_cta_section_enabled',
                'label'         => 'Show CTA Banner Section',
                'name'          => 'cta_section_enabled',
                'type'          => 'true_false',
                'ui'            => 1,
                'default_value' => 1,
                'wrapper'       => [ 'width' => '100' ],
            ],
            [
                'key'     => 'field_cta_bg_type',
                'label'   => 'Background Type',
                'name'    => 'cta_bg_type',
                'type'    => 'radio',
                'choices' => [ 'image' => 'Image', 'video' => 'Video' ],
                'default_value' => 'image',
                'layout'  => 'horizontal',
            ],
            [
                'key'               => 'field_cta_bg_image',
                'label'             => 'Background Image',
                'name'              => 'cta_bg_image',
                'type'              => 'image',
                'return_format'     => 'array',
                'preview_size'      => 'large',
                'instructions'      => 'Recommended size: 1920×980px. Full-screen CTA background.',
                'conditional_logic' => [ [ [ 'field' => 'field_cta_section_enabled', 'operator' => '==', 'value' => '1' ], [ 'field' => 'field_cta_bg_type', 'operator' => '==', 'value' => 'image' ] ] ],
            ],
            [
                'key'               => 'field_cta_bg_video',
                'label'             => 'Background Video',
                'name'              => 'cta_bg_video',
                'type'              => 'file',
                'return_format'     => 'array',
                'mime_types'        => 'mp4,webm',
                'conditional_logic' => [ [ [ 'field' => 'field_cta_section_enabled', 'operator' => '==', 'value' => '1' ], [ 'field' => 'field_cta_bg_type', 'operator' => '==', 'value' => 'video' ] ] ],
            ],
            [ 'key' => 'field_cta_heading',      'label' => 'Heading',      'name' => 'cta_heading',      'type' => 'text',     'maxlength' => 80, 'instructions' => 'Max 80 characters. Large headline displayed on the CTA banner.', 'conditional_logic' => [ [ [ 'field' => 'field_cta_section_enabled', 'operator' => '==', 'value' => '1' ] ] ] ],
            [ 'key' => 'field_cta_description',  'label' => 'Description',  'name' => 'cta_description',  'type' => 'textarea', 'rows' => 3, 'instructions' => 'Max ~200 characters. Supporting text shown below the heading.',      'conditional_logic' => [ [ [ 'field' => 'field_cta_section_enabled', 'operator' => '==', 'value' => '1' ] ] ] ],
            [ 'key' => 'field_cta_button_url',   'label' => 'Banner CTA Button URL',   'name' => 'cta_button_url',   'type' => 'url', 'instructions' => 'Enter URL first — the label field appears once a URL is saved.',                                                                                       'conditional_logic' => [ [ [ 'field' => 'field_cta_section_enabled', 'operator' => '==', 'value' => '1' ] ] ] ],
            [ 'key' => 'field_cta_button_label', 'label' => 'Banner CTA Button Label', 'name' => 'cta_button_label', 'type' => 'text', 'maxlength' => 30, 'instructions' => 'Max 30 characters. Button label.',                                                                                                                          'conditional_logic' => [ [ [ 'field' => 'field_cta_section_enabled', 'operator' => '==', 'value' => '1' ] ] ] ],

            // ── Latest News ───────────────────────────────────────
            [ 'key' => 'field_home_tab_news', 'label' => 'Latest News', 'name' => '', 'type' => 'tab', 'placement' => 'top' ],
            [
                'key'           => 'field_news_section_enabled',
                'label'         => 'Show Latest News Section',
                'name'          => 'news_section_enabled',
                'type'          => 'true_false',
                'ui'            => 1,
                'default_value' => 1,
                'wrapper'       => [ 'width' => '100' ],
            ],
            [ 'key' => 'field_news_home_label',       'label' => 'Section Label', 'name' => 'news_label',       'type' => 'text',     'default_value' => 'Latest News Insights', 'maxlength' => 40, 'instructions' => 'Max 40 characters. Small label above the heading.', 'conditional_logic' => [ [ [ 'field' => 'field_news_section_enabled', 'operator' => '==', 'value' => '1' ] ] ] ],
            [ 'key' => 'field_news_home_heading',     'label' => 'Heading',       'name' => 'news_heading',     'type' => 'text',     'maxlength' => 80, 'instructions' => 'Max 80 characters. Section main heading.',                                                  'conditional_logic' => [ [ [ 'field' => 'field_news_section_enabled', 'operator' => '==', 'value' => '1' ] ] ] ],
            [ 'key' => 'field_news_home_description', 'label' => 'Description',   'name' => 'news_description', 'type' => 'textarea', 'rows' => 3, 'instructions' => 'Max ~200 characters. Short intro paragraph.',                                                        'conditional_logic' => [ [ [ 'field' => 'field_news_section_enabled', 'operator' => '==', 'value' => '1' ] ] ] ],
            [ 'key' => 'field_news_home_cta_url',     'label' => 'CTA URL',       'name' => 'news_cta_url',     'type' => 'url',  'instructions' => 'Enter URL first — the label field appears once a URL is saved.',                                           'conditional_logic' => [ [ [ 'field' => 'field_news_section_enabled', 'operator' => '==', 'value' => '1' ] ] ] ],
            [ 'key' => 'field_news_home_cta_label',   'label' => 'CTA Label',     'name' => 'news_cta_label',   'type' => 'text',     'maxlength' => 30, 'instructions' => 'Max 30 characters. Button label. e.g. View All News',                                                  'conditional_logic' => [ [ [ 'field' => 'field_news_section_enabled', 'operator' => '==', 'value' => '1' ] ] ] ],
        ],
    ] );

    // ════════════════════════════════════════════════════════════
    //  4. INNER PAGE BANNER  (all pages except front page)
    // ════════════════════════════════════════════════════════════
    acf_add_local_field_group( [
        'key'      => 'group_baraya_inner_banner',
        'title'    => 'Page Banner',
        'location' => [
            [
                [ 'param' => 'post_type', 'operator' => '==', 'value' => 'page' ],
                [ 'param' => 'page_type', 'operator' => '!=', 'value' => 'front_page' ],
            ],
            [
                [ 'param' => 'post_type', 'operator' => '==', 'value' => 'baraya_news' ],
            ],
        ],
        'position' => 'normal',
        'fields'   => [
            [ 'key' => 'field_banner_bg_image_desktop', 'label' => 'Banner Background Image (Desktop)', 'name' => 'banner_bg_image_desktop', 'type' => 'image', 'return_format' => 'array', 'preview_size' => 'large',  'instructions' => 'Recommended size: 1920×700px. Inner page banner (desktop).' ],
            [ 'key' => 'field_banner_bg_image_mobile',  'label' => 'Banner Background Image (Mobile)',  'name' => 'banner_bg_image_mobile',  'type' => 'image', 'return_format' => 'array', 'preview_size' => 'medium', 'instructions' => 'Recommended size: 768×700px. Optional – falls back to desktop image if left empty.' ],
            [ 'key' => 'field_banner_heading',           'label' => 'Banner Heading', 'name' => 'banner_heading', 'type' => 'text', 'maxlength' => 80, 'instructions' => 'Max 80 characters. Headline displayed on the inner page banner.' ],
        ],
    ] );

    // ════════════════════════════════════════════════════════════
    //  4b. INPATIENT SERVICES PAGE FIELDS
    // ════════════════════════════════════════════════════════════
    acf_add_local_field_group( [
        'key'      => 'group_baraya_inpatient_services',
        'title'    => 'Inpatient Services Page',
        'location' => [ [ [ 'param' => 'page_template', 'operator' => '==', 'value' => 'template-inpatient.php' ] ] ],
        'fields'   => [
            [ 'key' => 'field_inpatient_services_heading',     'label' => 'Heading',           'name' => 'inpatient_services_heading',     'type' => 'text',     'maxlength' => 80,  'instructions' => 'Max 80 characters. Section heading above the services list.' ],
            [ 'key' => 'field_inpatient_services_description', 'label' => 'Short Description', 'name' => 'inpatient_services_description', 'type' => 'textarea', 'rows' => 4,     'instructions' => 'Brief intro text shown beside the heading.' ],
            [
                'key'          => 'field_inpatient_services_points',
                'label'        => 'Points',
                'name'         => 'inpatient_services_points',
                'type'         => 'repeater',
                'layout'       => 'table',
                'button_label' => 'Add Point',
                'sub_fields'   => [
                    [ 'key' => 'field_inpatient_services_point_text', 'label' => 'Label',    'name' => 'point_text', 'type' => 'text', 'maxlength' => 80, 'instructions' => 'Max 80 characters. Link label shown in the list.', 'wrapper' => [ 'width' => '40' ] ],
                    [ 'key' => 'field_inpatient_services_point_link', 'label' => 'Link URL', 'name' => 'point_link', 'type' => 'url',  'instructions' => 'Full URL (https://…) or path from site root.', 'wrapper' => [ 'width' => '60' ] ],
                ],
            ],
        ],
    ] );

    // ════════════════════════════════════════════════════════════
    //  4c. OUTPATIENT SERVICES PAGE FIELDS
    // ════════════════════════════════════════════════════════════
    acf_add_local_field_group( [
        'key'      => 'group_baraya_outpatient_services',
        'title'    => 'Outpatient Services Page',
        'location' => [ [ [ 'param' => 'page_template', 'operator' => '==', 'value' => 'template-outpatient.php' ] ] ],
        'fields'   => [
            [ 'key' => 'field_outpatient_services_heading',     'label' => 'Heading',           'name' => 'outpatient_services_heading',     'type' => 'text',     'maxlength' => 80,  'instructions' => 'Max 80 characters. Section heading above the services list.' ],
            [ 'key' => 'field_outpatient_services_description', 'label' => 'Short Description', 'name' => 'outpatient_services_description', 'type' => 'textarea', 'rows' => 4,     'instructions' => 'Brief intro text shown beside the heading.' ],
            [
                'key'          => 'field_outpatient_services_points',
                'label'        => 'Points',
                'name'         => 'outpatient_services_points',
                'type'         => 'repeater',
                'layout'       => 'table',
                'button_label' => 'Add Point',
                'sub_fields'   => [
                    [ 'key' => 'field_outpatient_services_point_text', 'label' => 'Label',    'name' => 'point_text', 'type' => 'text', 'maxlength' => 80, 'instructions' => 'Max 80 characters. Link label shown in the list.', 'wrapper' => [ 'width' => '40' ] ],
                    [ 'key' => 'field_outpatient_services_point_link', 'label' => 'Link URL', 'name' => 'point_link', 'type' => 'url',  'instructions' => 'Full URL (https://…) or path from site root.', 'wrapper' => [ 'width' => '60' ] ],
                ],
            ],
        ],
    ] );

    // ════════════════════════════════════════════════════════════
    //  4d. STROKE & GAIT RECOVERY PAGE FIELDS
    // ════════════════════════════════════════════════════════════
    acf_add_local_field_group( [
        'key'      => 'group_baraya_stroke_gait_recovery',
        'title'    => 'Stroke & Gait Recovery Page',
        'location' => [ [ [ 'param' => 'page_template', 'operator' => '==', 'value' => 'template-stroke-gait-recovery.php' ] ] ],
        'fields'   => [
            [ 'key' => 'field_stroke_gait_tab_overview', 'label' => 'Overview', 'name' => '', 'type' => 'tab', 'placement' => 'top' ],
            [ 'key' => 'field_stroke_gait_overview_label',       'label' => 'Section Label', 'name' => 'stroke_gait_overview_label',       'type' => 'text',     'maxlength' => 40,  'instructions' => 'Max 40 characters. Small label above the heading.' ],
            [ 'key' => 'field_stroke_gait_overview_heading',     'label' => 'Heading',       'name' => 'stroke_gait_overview_heading',     'type' => 'textarea', 'rows' => 3,     'instructions' => 'Main overview heading.' ],
            [ 'key' => 'field_stroke_gait_overview_description', 'label' => 'Description',   'name' => 'stroke_gait_overview_description', 'type' => 'wysiwyg',  'tabs' => 'visual', 'toolbar' => 'basic', 'media_upload' => 0, 'instructions' => 'Overview body copy. Use paragraphs for multiple blocks of text.' ],
            [ 'key' => 'field_stroke_gait_overview_image',         'label' => 'Image',         'name' => 'stroke_gait_overview_image',         'type' => 'image',    'return_format' => 'array', 'preview_size' => 'medium', 'instructions' => 'Recommended size: 824×500px.' ],

            [ 'key' => 'field_stroke_gait_tab_features', 'label' => 'Key Features', 'name' => '', 'type' => 'tab', 'placement' => 'top' ],
            [ 'key' => 'field_stroke_gait_features_heading', 'label' => 'Heading', 'name' => 'stroke_gait_features_heading', 'type' => 'text', 'maxlength' => 80, 'instructions' => 'Max 80 characters. Section heading.' ],
            [ 'key' => 'field_stroke_gait_features_image',     'label' => 'Image',   'name' => 'stroke_gait_features_image',     'type' => 'image', 'return_format' => 'array', 'preview_size' => 'medium', 'instructions' => 'Recommended size: 824×500px.' ],
            [
                'key'          => 'field_stroke_gait_features_items',
                'label'        => 'Feature Items',
                'name'         => 'stroke_gait_features_items',
                'type'         => 'repeater',
                'layout'       => 'table',
                'button_label' => 'Add Feature',
                'sub_fields'   => [
                    [ 'key' => 'field_stroke_gait_feature_text', 'label' => 'Feature', 'name' => 'feature_text', 'type' => 'text', 'maxlength' => 120, 'instructions' => 'Max 120 characters. One bullet item.' ],
                ],
            ],
        ],
    ] );

    // ════════════════════════════════════════════════════════════
    //  4e. PATIENT & FAMILY PAGE FIELDS
    // ════════════════════════════════════════════════════════════
    acf_add_local_field_group( [
        'key'      => 'group_baraya_patient_family',
        'title'    => 'Patient & Family Page',
        'location' => [ [ [ 'param' => 'page_template', 'operator' => '==', 'value' => 'template-patient-and-family.php' ] ] ],
        'fields'   => [
            [ 'key' => 'field_patient_family_tab_admission', 'label' => 'Admission Process', 'name' => '', 'type' => 'tab', 'placement' => 'top' ],
            [ 'key' => 'field_patient_family_admission_label',   'label' => 'Section Label', 'name' => 'patient_family_admission_label',   'type' => 'text',     'maxlength' => 40,  'instructions' => 'Max 40 characters. Small label above the heading.' ],
            [ 'key' => 'field_patient_family_admission_heading', 'label' => 'Heading',       'name' => 'patient_family_admission_heading', 'type' => 'textarea', 'rows' => 3,     'instructions' => 'Section heading.' ],
            [
                'key'          => 'field_patient_family_admission_steps',
                'label'        => 'Process Steps',
                'name'         => 'patient_family_admission_steps',
                'type'         => 'repeater',
                'layout'       => 'block',
                'button_label' => 'Add Step',
                'sub_fields'   => [
                    [ 'key' => 'field_patient_family_step_title',       'label' => 'Title',       'name' => 'step_title',       'type' => 'text',     'maxlength' => 80,  'instructions' => 'Step title.' ],
                    [ 'key' => 'field_patient_family_step_description', 'label' => 'Description', 'name' => 'step_description', 'type' => 'textarea', 'rows' => 3,     'instructions' => 'Short step description.' ],
                ],
            ],

            [ 'key' => 'field_patient_family_tab_expect', 'label' => 'What To Expect', 'name' => '', 'type' => 'tab', 'placement' => 'top' ],
            [ 'key' => 'field_patient_family_expect_label',       'label' => 'Section Label', 'name' => 'patient_family_expect_label',       'type' => 'text',     'maxlength' => 40,  'instructions' => 'Max 40 characters. Small label above the heading.' ],
            [ 'key' => 'field_patient_family_expect_heading',     'label' => 'Heading',       'name' => 'patient_family_expect_heading',     'type' => 'textarea', 'rows' => 3,     'instructions' => 'Main section heading.' ],
            [ 'key' => 'field_patient_family_expect_description', 'label' => 'Description',   'name' => 'patient_family_expect_description', 'type' => 'wysiwyg',  'tabs' => 'visual', 'toolbar' => 'basic', 'media_upload' => 0, 'instructions' => 'Body copy for this section.' ],
            [ 'key' => 'field_patient_family_expect_image',         'label' => 'Image',         'name' => 'patient_family_expect_image',         'type' => 'image',    'return_format' => 'array', 'preview_size' => 'medium', 'instructions' => 'Recommended size: 824×500px.' ],

            [ 'key' => 'field_patient_family_tab_faq', 'label' => 'FAQs', 'name' => '', 'type' => 'tab', 'placement' => 'top' ],
            [ 'key' => 'field_patient_family_faq_label',   'label' => 'Section Label', 'name' => 'patient_family_faq_label',   'type' => 'text', 'maxlength' => 40, 'instructions' => 'Max 40 characters. Small label above the FAQ heading.' ],
            [ 'key' => 'field_patient_family_faq_heading', 'label' => 'Heading',       'name' => 'patient_family_faq_heading', 'type' => 'text', 'maxlength' => 80, 'instructions' => 'Max 80 characters. FAQ section heading.' ],
            [
                'key'           => 'field_patient_family_faq_selection',
                'label'         => 'Select FAQs',
                'name'          => 'patient_family_faq_selection',
                'type'          => 'relationship',
                'post_type'     => [ 'baraya_faq' ],
                'filters'       => [ 'search' ],
                'return_format' => 'object',
                'elements'      => [],
                'instructions'  => 'Select and order FAQ posts. Post title is used as the question; answer comes from the FAQ post.',
            ],

            [ 'key' => 'field_patient_family_tab_form', 'label' => 'Reports Form', 'name' => '', 'type' => 'tab', 'placement' => 'top' ],
            [ 'key' => 'field_patient_family_form_heading',     'label' => 'Heading',     'name' => 'patient_family_form_heading',     'type' => 'text',     'maxlength' => 80,  'instructions' => 'Max 80 characters. Form section heading.' ],
            [ 'key' => 'field_patient_family_form_description', 'label' => 'Description', 'name' => 'patient_family_form_description', 'type' => 'textarea', 'rows' => 3,     'instructions' => 'Short intro text above the form.' ],
            [ 'key' => 'field_patient_family_form_shortcode',   'label' => 'Contact Form 7 Shortcode', 'name' => 'patient_family_form_shortcode', 'type' => 'text', 'instructions' => 'Paste the CF7 shortcode e.g. [contact-form-7 id="123" title="Patient form"]' ],
        ],
    ] );

    // ════════════════════════════════════════════════════════════
    //  5. NEWS SETTINGS  (Options → News)
    // ════════════════════════════════════════════════════════════
    acf_add_local_field_group( [
        'key'      => 'group_baraya_news_settings',
        'title'    => 'News Settings',
        'location' => [ [ [ 'param' => 'options_page', 'operator' => '==', 'value' => 'baraya-news-settings' ] ] ],
        'fields'   => [
            [ 'key' => 'field_news_related_heading', 'label' => 'Related News Section Heading', 'name' => 'news_related_heading', 'type' => 'text', 'instructions' => 'Max 60 characters. Heading shown above the related news grid on single news pages.', 'default_value' => 'Related News' ],
        ],
    ] );

    // ════════════════════════════════════════════════════════════
    //  6. SERVICE CPT FIELDS
    // ════════════════════════════════════════════════════════════
    acf_add_local_field_group( [
        'key'      => 'group_baraya_service',
        'title'    => 'Service Details',
        'location' => [ [ [ 'param' => 'post_type', 'operator' => '==', 'value' => 'baraya_service' ] ] ],
        'fields'   => [
            [
                'key'           => 'field_service_card_image',
                'label'         => 'Service Image',
                'name'          => 'service_card_image',
                'type'          => 'image',
                'return_format' => 'array',
                'preview_size'  => 'medium',
                'instructions'  => 'Recommended size: 389×259px. Used on the service card and popup.',
            ],
            [
                'key'          => 'field_service_popup_items',
                'label'        => 'Popup Bullet List',
                'name'         => 'service_popup_items',
                'type'         => 'repeater',
                'layout'       => 'table',
                'button_label' => 'Add Item',
                'sub_fields'   => [
                    [ 'key' => 'field_service_popup_item_text', 'label' => 'Item', 'name' => 'item_text', 'type' => 'text', 'instructions' => 'Max 80 characters. One bullet point shown in the service popup.' ],
                ],
            ],
            [ 'key' => 'field_service_popup_btn_label', 'label' => 'Popup Button Label', 'name' => 'service_popup_btn_label', 'type' => 'text', 'instructions' => 'Max 30 characters. e.g. Book an Appointment', 'default_value' => 'Book an Appointment', 'maxlength' => 30 ],
            [ 'key' => 'field_service_popup_btn_url',   'label' => 'Popup Button URL',   'name' => 'service_popup_btn_url',   'type' => 'url' ],
        ],
    ] );

    // ════════════════════════════════════════════════════════════
    //  7. PEOPLE CPT FIELDS
    // ════════════════════════════════════════════════════════════
    acf_add_local_field_group( [
        'key'      => 'group_baraya_people',
        'title'    => 'Person Details',
        'location' => [ [ [ 'param' => 'post_type', 'operator' => '==', 'value' => 'baraya_people' ] ] ],
        'fields'   => [
            [ 'key' => 'field_person_image',      'label' => 'Profile Image',   'name' => 'person_image',      'type' => 'image', 'return_format' => 'array', 'preview_size' => 'medium', 'instructions' => 'Recommended size: 420×446px. Professional portrait photo.' ],
            [ 'key' => 'field_person_job_title',  'label' => 'Job Title',       'name' => 'person_job_title',  'type' => 'text', 'maxlength' => 60, 'instructions' => 'Max 60 characters. e.g. Chief Medical Officer' ],
        ],
    ] );

    // ════════════════════════════════════════════════════════════
    //  8. NEWS CPT FIELDS
    // ════════════════════════════════════════════════════════════
    acf_add_local_field_group( [
        'key'      => 'group_baraya_news',
        'title'    => 'News Details',
        'location' => [ [ [ 'param' => 'post_type', 'operator' => '==', 'value' => 'baraya_news' ] ] ],
        'fields'   => [
            [ 'key' => 'field_news_featured_image', 'label' => 'Featured Image',    'name' => 'news_featured_image', 'type' => 'image',    'return_format' => 'array', 'preview_size' => 'medium', 'instructions' => 'Recommended size: 420×277px. Shown on listing card and news detail page.' ],
            [ 'key' => 'field_news_summary',           'label' => 'Summary / Excerpt', 'name' => 'news_summary',        'type' => 'textarea', 'rows' => 3, 'instructions' => 'Max ~200 characters. Short intro shown on the news listing card.' ],
            [ 'key' => 'field_news_date',       'label' => 'Publish Date',      'name' => 'news_date',       'type' => 'date_picker', 'display_format' => 'd M Y', 'return_format' => 'Y-m-d' ],
            [ 'key' => 'field_news_content',    'label' => 'Full Content',      'name' => 'news_content',    'type' => 'wysiwyg', 'tabs' => 'visual', 'toolbar' => 'full', 'media_upload' => 1 ],
        ],
    ] );

    // ════════════════════════════════════════════════════════════
    //  9. FAQ CPT FIELDS
    // ════════════════════════════════════════════════════════════
    acf_add_local_field_group( [
        'key'      => 'group_baraya_faq',
        'title'    => 'FAQ Answer',
        'location' => [ [ [ 'param' => 'post_type', 'operator' => '==', 'value' => 'baraya_faq' ] ] ],
        'fields'   => [
            [ 'key' => 'field_faq_answer', 'label' => 'Answer', 'name' => 'faq_answer', 'type' => 'wysiwyg', 'tabs' => 'visual', 'toolbar' => 'basic', 'media_upload' => 0, 'instructions' => 'Post title is used as the question' ],
        ],
    ] );

    // ════════════════════════════════════════════════════════════
    //  10. REHABILITATION PROGRAM CPT FIELDS
    // ════════════════════════════════════════════════════════════
    acf_add_local_field_group( [
        'key'      => 'group_baraya_rehab',
        'title'    => 'Rehabilitation Program Details',
        'location' => [ [ [ 'param' => 'post_type', 'operator' => '==', 'value' => 'baraya_rehab' ] ] ],
        'fields'   => [
            [
                'key'           => 'field_rehab_card_image',
                'label'         => 'Card Image',
                'name'          => 'rehab_card_image',
                'type'          => 'image',
                'return_format' => 'array',
                'preview_size'  => 'medium',
                'instructions'  => 'Recommended size: 380×460px.',
            ],
            [
                'key'   => 'field_rehab_card_description',
                'label' => 'Card Description',
                'name'  => 'rehab_card_description',
                'type'  => 'textarea',
                'rows'  => 3,
                'instructions' => 'Max ~150 characters. Shown under the card title on the rehabilitation section.',
            ],
        ],
    ] );

    // ════════════════════════════════════════════════════════════
    //  11. DISCOVER BARAYA PAGE FIELDS
    // ════════════════════════════════════════════════════════════
    acf_add_local_field_group( [
        'key'      => 'group_baraya_discover',
        'title'    => 'Discover Baraya Page',
        'location' => [ [ [ 'param' => 'page_template', 'operator' => '==', 'value' => 'template-discover.php' ] ] ],
        'fields'   => [

            // ── About Section ─────────────────────────────────────
            [ 'key' => 'field_discover_tab_about', 'label' => 'About Section', 'name' => '', 'type' => 'tab', 'placement' => 'top' ],
            [ 'key' => 'field_discover_about_label',       'label' => 'Section Label',  'name' => 'discover_about_label',       'type' => 'text',    'default_value' => 'Discover Baraya', 'maxlength' => 40, 'instructions' => 'Max 40 characters. Small label above the heading.' ],
            [ 'key' => 'field_discover_about_image',       'label' => 'Image',          'name' => 'discover_about_image',       'type' => 'image',   'return_format' => 'array', 'preview_size' => 'medium', 'instructions' => 'Recommended size: 824×500px.' ],
            [ 'key' => 'field_discover_about_heading',     'label' => 'Heading',        'name' => 'discover_about_heading',     'type' => 'textarea','rows' => 3, 'instructions' => 'Max ~150 characters. Displayed as large multi-line heading.' ],
            [ 'key' => 'field_discover_about_description', 'label' => 'Description',   'name' => 'discover_about_description', 'type' => 'wysiwyg', 'tabs' => 'visual', 'toolbar' => 'basic', 'media_upload' => 0 ],

            // ── Mission / Vision / Values Section ─────────────────
            [ 'key' => 'field_discover_tab_mvv', 'label' => 'Mission / Vision / Values', 'name' => '', 'type' => 'tab', 'placement' => 'top' ],
            [
                'key'          => 'field_discover_mvv_items',
                'label'        => 'Items',
                'name'         => 'discover_mvv_items',
                'type'         => 'repeater',
                'layout'       => 'block',
                'button_label' => 'Add Item',
                'sub_fields'   => [
                    [ 'key' => 'field_discover_mvv_label',   'label' => 'Label',   'name' => 'mvv_label',   'type' => 'text',     'instructions' => 'e.g. OUR MISSION. Max 30 chars.', 'maxlength' => 30, 'wrapper' => [ 'width' => '30' ] ],
                    [ 'key' => 'field_discover_mvv_content', 'label' => 'Content', 'name' => 'mvv_content', 'type' => 'textarea', 'rows' => 3, 'instructions' => 'Max ~300 characters. Full body text for this Mission / Vision / Value item.', 'wrapper' => [ 'width' => '70' ] ],
                ],
            ],

            // ── Goals & Objectives Section ────────────────────────
            [ 'key' => 'field_discover_tab_goals', 'label' => 'Goals & Objectives', 'name' => '', 'type' => 'tab', 'placement' => 'top' ],
            [ 'key' => 'field_discover_goals_image',   'label' => 'Image',   'name' => 'discover_goals_image',   'type' => 'image',   'return_format' => 'array', 'preview_size' => 'medium', 'instructions' => 'Recommended size: 824×500px.' ],
            [ 'key' => 'field_discover_goals_heading', 'label' => 'Heading', 'name' => 'discover_goals_heading', 'type' => 'text',    'default_value' => 'Goals & Objectives', 'maxlength' => 80, 'instructions' => 'Max 80 characters. Section heading above the goals list.' ],
            [
                'key'          => 'field_discover_goals_items',
                'label'        => 'Goal Items',
                'name'         => 'discover_goals_items',
                'type'         => 'repeater',
                'layout'       => 'table',
                'button_label' => 'Add Goal',
                'sub_fields'   => [
                    [ 'key' => 'field_discover_goal_text', 'label' => 'Goal', 'name' => 'goal_text', 'type' => 'textarea', 'rows' => 2, 'instructions' => 'Max ~150 characters. One goal or objective bullet item.' ],
                ],
            ],
        ],
    ] );

    // ════════════════════════════════════════════════════════════
    //  11. FAQ PAGE FIELDS
    // ════════════════════════════════════════════════════════════
    acf_add_local_field_group( [
        'key'      => 'group_baraya_faq_page',
        'title'    => 'FAQ Page',
        'location' => [ [ [ 'param' => 'page_template', 'operator' => '==', 'value' => 'template-faq.php' ] ] ],
        'fields'   => [
            [ 'key' => 'field_faq_page_heading', 'label' => 'Section Heading', 'name' => 'faq_page_heading', 'type' => 'text', 'instructions' => 'Max 80 characters. Large heading displayed above the FAQ accordion.', 'default_value' => 'How Can We Help You?', 'maxlength' => 80 ],
        ],
    ] );

    // ════════════════════════════════════════════════════════════
    //  12. CONTACT US PAGE FIELDS
    // ════════════════════════════════════════════════════════════
    acf_add_local_field_group( [
        'key'      => 'group_baraya_contact',
        'title'    => 'Contact Us Page',
        'location' => [ [ [ 'param' => 'page_template', 'operator' => '==', 'value' => 'template-contact.php' ] ] ],
        'fields'   => [

            // ── Form section ──────────────────────────────────────
            [ 'key' => 'field_contact_tab_form', 'label' => 'Form Section', 'name' => '', 'type' => 'tab', 'placement' => 'top' ],
            [ 'key' => 'field_contact_form_heading',     'label' => 'Form Heading',     'name' => 'contact_form_heading',     'type' => 'text',     'default_value' => "Let's talk", 'maxlength' => 60, 'instructions' => 'Max 60 characters. Heading shown above the contact form.' ],
            [ 'key' => 'field_contact_form_description', 'label' => 'Form Description', 'name' => 'contact_form_description', 'type' => 'textarea', 'rows' => 2, 'instructions' => 'Max ~150 characters. Short intro shown below the form heading.' ],
            [ 'key' => 'field_contact_form_shortcode',   'label' => 'Contact Form 7 Shortcode', 'name' => 'contact_form_shortcode', 'type' => 'text', 'instructions' => 'Paste the CF7 shortcode here e.g. [contact-form-7 id="123" title="Contact form"]', 'wrapper' => [ 'width' => '75' ] ],

            // ── Contact Info section ──────────────────────────────
            [ 'key' => 'field_contact_tab_info', 'label' => 'Contact Info', 'name' => '', 'type' => 'tab', 'placement' => 'top' ],
            [ 'key' => 'field_contact_info_heading', 'label' => 'Section Heading', 'name' => 'contact_info_heading', 'type' => 'text', 'default_value' => 'Contact Info', 'maxlength' => 60, 'instructions' => 'Max 60 characters. Heading above the contact info items.' ],
            [
                'key'          => 'field_contact_info_items',
                'label'        => 'Contact Items',
                'name'         => 'contact_info_items',
                'type'         => 'repeater',
                'layout'       => 'block',
                'max'          => 4,
                'button_label' => 'Add Item',
                'sub_fields'   => [
                    [ 'key' => 'field_contact_item_icon',       'label' => 'Icon',        'name' => 'item_icon',       'type' => 'image',    'return_format' => 'array', 'preview_size' => 'thumbnail', 'instructions' => '24×24px SVG or PNG icon.', 'wrapper' => [ 'width' => '20' ] ],
                    [ 'key' => 'field_contact_item_title',      'label' => 'Title',       'name' => 'item_title',      'type' => 'text',     'maxlength' => 40, 'instructions' => 'Max 40 characters. e.g. Address, Phone', 'wrapper' => [ 'width' => '40' ] ],
                    [ 'key' => 'field_contact_item_description','label' => 'Description', 'name' => 'item_description','type' => 'textarea', 'rows' => 2, 'instructions' => 'Max ~120 characters. Detail text for this contact item.', 'wrapper' => [ 'width' => '40' ] ],
                    [ 'key' => 'field_contact_item_link_label', 'label' => 'Link Label',  'name' => 'item_link_label', 'type' => 'text',     'instructions' => 'Optional e.g. Get Direction', 'wrapper' => [ 'width' => '30' ] ],
                    [ 'key' => 'field_contact_item_link_url',   'label' => 'Link URL',    'name' => 'item_link_url',   'type' => 'url',      'instructions' => 'Optional', 'wrapper' => [ 'width' => '70' ] ],
                ],
            ],

            // Stay Connected: social links are managed globally via Theme Settings → Social Links
            [ 'key' => 'field_contact_tab_social', 'label' => 'Stay Connected', 'name' => '', 'type' => 'tab', 'placement' => 'top' ],
            [ 'key' => 'field_contact_social_heading',     'label' => 'Heading',     'name' => 'contact_social_heading',     'type' => 'text',     'default_value' => 'Stay Connected', 'maxlength' => 60, 'instructions' => 'Max 60 characters. Heading shown above the social links.' ],
            [ 'key' => 'field_contact_social_description', 'label' => 'Description', 'name' => 'contact_social_description', 'type' => 'textarea', 'rows' => 2, 'instructions' => 'Max ~150 characters. Short text shown below the social heading.' ],
            // Social links pulled from global options: get_field( 'social_links', 'option' )

            // ── CTA Banner section ───────────────────────────────
            [ 'key' => 'field_contact_tab_cta', 'label' => 'CTA Banner', 'name' => '', 'type' => 'tab', 'placement' => 'top' ],
            [ 'key' => 'field_contact_cta_bg_image',      'label' => 'Background Image', 'name' => 'contact_cta_bg_image',      'type' => 'image',    'return_format' => 'array', 'preview_size' => 'large', 'instructions' => 'Desktop: 1920×620px. Mobile: 450×700px.' ],
            [ 'key' => 'field_contact_cta_heading',        'label' => 'Heading',          'name' => 'contact_cta_heading',        'type' => 'text', 'maxlength' => 80, 'instructions' => 'Max 80 characters. Large headline on the contact CTA banner.' ],
            [ 'key' => 'field_contact_cta_description',    'label' => 'Description',      'name' => 'contact_cta_description',    'type' => 'textarea', 'rows' => 2, 'instructions' => 'Max ~200 characters. Supporting text below the CTA heading.' ],
            [ 'key' => 'field_contact_cta_button_label', 'label' => 'Button Label', 'name' => 'contact_cta_button_label', 'type' => 'text', 'maxlength' => 30, 'instructions' => 'Max 30 characters. e.g. Book your appointment. Opens the appointment popup when the Home Page hero CF7 shortcode is set.' ],
            [ 'key' => 'field_contact_cta_button_url',   'label' => 'Button URL',   'name' => 'contact_cta_button_url',   'type' => 'url',  'instructions' => 'Used only when no appointment popup form is set on the Home Page hero. Leave both empty to hide the button.' ],
        ],
    ] );

    // ════════════════════════════════════════════════════════════
    //  14. PRIVACY & TERMS PAGE FIELDS
    // ════════════════════════════════════════════════════════════
    acf_add_local_field_group( [
        'key'      => 'group_baraya_privacy',
        'title'    => 'Privacy & Terms Page',
        'location' => [ [ [ 'param' => 'page_template', 'operator' => '==', 'value' => 'template-privacy.php' ] ] ],
        'fields'   => [
            [
                'key'          => 'field_privacy_content',
                'label'        => 'Page Content',
                'name'         => 'privacy_content',
                'type'         => 'wysiwyg',
                'tabs'         => 'visual',
                'toolbar'      => 'full',
                'media_upload' => 0,
                'wrapper'      => [ 'width' => '100' ],
            ],
        ],
    ] );

    // ════════════════════════════════════════════════════════════
    //  13. HOSPITAL / CLINIC PAGE FIELDS
    // ════════════════════════════════════════════════════════════
    acf_add_local_field_group( [
        'key'      => 'group_baraya_clinic',
        'title'    => 'Hospital / Clinic Page',
        'location' => [ [ [ 'param' => 'page_template', 'operator' => '==', 'value' => 'template-clinic.php' ] ] ],
        'fields'   => [

            // ── Overview ──────────────────────────────────────────
            [ 'key' => 'field_clinic_tab_overview', 'label' => 'Overview', 'name' => '', 'type' => 'tab', 'placement' => 'top' ],
            [ 'key' => 'field_clinic_overview_image',       'label' => 'Overview Image',       'name' => 'clinic_overview_image',       'type' => 'image',    'return_format' => 'array', 'preview_size' => 'medium', 'instructions' => 'Recommended size: 570×450px.' ],
            [ 'key' => 'field_clinic_overview_heading',     'label' => 'Overview Heading',     'name' => 'clinic_overview_heading',     'type' => 'text',     'maxlength' => 80, 'instructions' => 'Max 80 characters. Heading shown above the clinic overview text.' ],
            [ 'key' => 'field_clinic_overview_description', 'label' => 'Overview Description', 'name' => 'clinic_overview_description', 'type' => 'wysiwyg', 'tabs' => 'visual', 'toolbar' => 'basic', 'media_upload' => 0 ],

            // ── Stats ─────────────────────────────────────────────
            [ 'key' => 'field_clinic_tab_stats', 'label' => 'Stats', 'name' => '', 'type' => 'tab', 'placement' => 'top' ],
            [
                'key'          => 'field_clinic_stats',
                'label'        => 'Stat Items',
                'name'         => 'clinic_stats',
                'type'         => 'repeater',
                'layout'       => 'table',
                'button_label' => 'Add Stat',
                'sub_fields'   => [
                    [ 'key' => 'field_clinic_stat_icon', 'label' => 'Icon', 'name' => 'stat_icon', 'type' => 'image', 'return_format' => 'array', 'preview_size' => 'thumbnail', 'instructions' => '48×48px SVG or PNG icon.', 'wrapper' => [ 'width' => '20' ] ],
                    [ 'key' => 'field_clinic_stat_text', 'label' => 'Stat Text', 'name' => 'stat_text', 'type' => 'text', 'instructions' => 'e.g. 1,200 sqm. Max 40 chars.', 'maxlength' => 40, 'wrapper' => [ 'width' => '80' ] ],
                ],
            ],

            // ── Virtual Tour ──────────────────────────────────────
            [ 'key' => 'field_clinic_tab_virtual_tour', 'label' => 'Virtual Tour', 'name' => '', 'type' => 'tab', 'placement' => 'top' ],
            [
                'key'           => 'field_clinic_virtual_tour_enable',
                'label'         => 'Show Virtual Tour Section',
                'name'          => 'clinic_virtual_tour_enable',
                'type'          => 'true_false',
                'ui'            => 1,
                'default_value' => 0,
                'instructions'  => 'Toggle on to display the Virtual Tour section on the frontend.',
            ],
            [
                'key'               => 'field_clinic_virtual_tour_heading',
                'label'             => 'Heading',
                'name'              => 'clinic_virtual_tour_heading',
                'type'              => 'text',
                'maxlength'         => 100,
                'conditional_logic' => [ [ [ 'field' => 'field_clinic_virtual_tour_enable', 'operator' => '==', 'value' => '1' ] ] ],
            ],
            [
                'key'               => 'field_clinic_virtual_tour_description',
                'label'             => 'Description',
                'name'              => 'clinic_virtual_tour_description',
                'type'              => 'textarea',
                'rows'              => 3,
                'maxlength'         => 300,
                'conditional_logic' => [ [ [ 'field' => 'field_clinic_virtual_tour_enable', 'operator' => '==', 'value' => '1' ] ] ],
            ],
            [
                'key'               => 'field_clinic_virtual_tour_features',
                'label'             => 'Tour Feature Items',
                'name'              => 'clinic_virtual_tour_features',
                'type'              => 'repeater',
                'layout'            => 'table',
                'button_label'      => 'Add Feature',
                'max'               => 4,
                'instructions'      => 'Up to 4 feature highlights shown below the description.',
                'conditional_logic' => [ [ [ 'field' => 'field_clinic_virtual_tour_enable', 'operator' => '==', 'value' => '1' ] ] ],
                'sub_fields'        => [
                    [ 'key' => 'field_clinic_vt_feature_icon',  'label' => 'Icon',  'name' => 'feature_icon',  'type' => 'image', 'return_format' => 'array', 'preview_size' => 'thumbnail', 'instructions' => '48×48px SVG or PNG.', 'wrapper' => [ 'width' => '25' ] ],
                    [ 'key' => 'field_clinic_vt_feature_label', 'label' => 'Label', 'name' => 'feature_label', 'type' => 'text',  'maxlength' => 60, 'wrapper' => [ 'width' => '75' ] ],
                ],
            ],
            [
                'key'               => 'field_clinic_virtual_tour_btn_label',
                'label'             => 'Button Label',
                'name'              => 'clinic_virtual_tour_btn_label',
                'type'              => 'text',
                'maxlength'         => 40,
                'default_value'     => 'Start Virtual Tour',
                'conditional_logic' => [ [ [ 'field' => 'field_clinic_virtual_tour_enable', 'operator' => '==', 'value' => '1' ] ] ],
            ],
            [
                'key'               => 'field_clinic_virtual_tour_btn_url',
                'label'             => 'Button URL',
                'name'              => 'clinic_virtual_tour_btn_url',
                'type'              => 'url',
                'conditional_logic' => [ [ [ 'field' => 'field_clinic_virtual_tour_enable', 'operator' => '==', 'value' => '1' ] ] ],
            ],
            [
                'key'               => 'field_clinic_virtual_tour_slides',
                'label'             => 'Tour Slides',
                'name'              => 'clinic_virtual_tour_slides',
                'type'              => 'repeater',
                'layout'            => 'table',
                'button_label'      => 'Add Slide',
                'instructions'      => 'Each slide appears in both the main slider and the thumbnail strip below.',
                'conditional_logic' => [ [ [ 'field' => 'field_clinic_virtual_tour_enable', 'operator' => '==', 'value' => '1' ] ] ],
                'sub_fields'        => [
                    [ 'key' => 'field_clinic_vt_slide_image', 'label' => 'Image',       'name' => 'slide_image', 'type' => 'image', 'return_format' => 'array', 'preview_size' => 'medium', 'instructions' => 'Recommended: 824×500px.', 'wrapper' => [ 'width' => '35' ] ],
                    [ 'key' => 'field_clinic_vt_slide_label', 'label' => 'Slide Label', 'name' => 'slide_label', 'type' => 'text',  'maxlength' => 60, 'instructions' => 'Label shown in the thumbnail strip.', 'wrapper' => [ 'width' => '65' ] ],
                ],
            ],

            // ── Services Section ──────────────────────────────────
            [ 'key' => 'field_clinic_tab_services', 'label' => 'Services Section', 'name' => '', 'type' => 'tab', 'placement' => 'top' ],
            [ 'key' => 'field_clinic_services_heading',              'label' => 'Section Heading',           'name' => 'clinic_services_heading',              'type' => 'text', 'maxlength' => 80, 'instructions' => 'Max 80 characters. Heading above the clinic services tabs.' ],
            [ 'key' => 'field_clinic_services_outpatient_tab_label', 'label' => 'Outpatient Tab Label',      'name' => 'clinic_services_outpatient_tab_label', 'type' => 'text', 'maxlength' => 30, 'instructions' => 'Max 30 characters. Label for the outpatient services tab.' ],
            [
                'key'           => 'field_clinic_services_outpatient',
                'label'         => 'Outpatient Services',
                'name'          => 'clinic_services_outpatient',
                'type'          => 'relationship',
                'post_type'     => [ 'baraya_service' ],
                'filters'       => [ 'search' ],
                'return_format' => 'object',
                'instructions'  => 'Select outpatient services to display in this tab',
            ],
            [ 'key' => 'field_clinic_services_rehab_tab_label', 'label' => 'Rehabilitation Tab Label', 'name' => 'clinic_services_rehab_tab_label', 'type' => 'text', 'maxlength' => 30, 'instructions' => 'Max 30 characters. Label for the rehabilitation programs tab.' ],
            [
                'key'           => 'field_clinic_services_rehab',
                'label'         => 'Rehabilitation Programs',
                'name'          => 'clinic_services_rehab',
                'type'          => 'relationship',
                'post_type'     => [ 'baraya_rehab' ],
                'filters'       => [ 'search' ],
                'return_format' => 'object',
                'instructions'  => 'Select rehabilitation programs to display in this tab',
            ],

            // ── Map ───────────────────────────────────────────────
            [ 'key' => 'field_clinic_tab_map', 'label' => 'Map', 'name' => '', 'type' => 'tab', 'placement' => 'top' ],
            [ 'key' => 'field_clinic_map_heading',   'label' => 'Map Heading',         'name' => 'clinic_map_heading',   'type' => 'text', 'maxlength' => 80, 'instructions' => 'Max 80 characters. e.g. Jeddah Outpatient Clinic Map' ],
            [ 'key' => 'field_clinic_map_embed_url', 'label' => 'Google Maps Embed URL', 'name' => 'clinic_map_embed_url', 'type' => 'url',  'instructions' => 'Paste the src URL from Google Maps embed iframe code' ],
        ],
    ] );

} );
