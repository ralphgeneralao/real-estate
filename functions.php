<?php
/**
 * Produce Estate theme functions.
 *
 * @package ProduceEstate
 */

if (!defined('ABSPATH')) {
    exit;
}

define('PE_THEME_VERSION', '1.0.0');
define('PE_THEME_DIR', get_template_directory());
define('PE_THEME_URI', get_template_directory_uri());

/**
 * Theme setup.
 */
function pe_theme_setup()
{
    load_theme_textdomain('produce-estate', PE_THEME_DIR . '/languages');

    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script'
    ));
    add_theme_support('automatic-feed-links');
    add_theme_support('custom-logo', array(
        'height' => 80,
        'width' => 220,
        'flex-height' => true,
        'flex-width' => true,
    ));

    register_nav_menus(array(
        'primary' => __('Primary Menu', 'produce-estate'),
        'footer' => __('Footer Menu', 'produce-estate'),
    ));

    add_image_size('pe-property-card', 720, 520, true);
    add_image_size('pe-hero', 1400, 900, true);
}
add_action('after_setup_theme', 'pe_theme_setup');

/**
 * Enqueue scripts and styles.
 */
function pe_enqueue_assets()
{
    wp_enqueue_style(
        'pe-google-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap',
        array(),
        null
    );

    wp_enqueue_style(
        'pe-main',
        PE_THEME_URI . '/assets/css/main.css',
        array('pe-google-fonts'),
        PE_THEME_VERSION
    );

    wp_enqueue_script(
        'pe-main',
        PE_THEME_URI . '/assets/js/main.js',
        array(),
        PE_THEME_VERSION,
        true
    );
}
add_action('wp_enqueue_scripts', 'pe_enqueue_assets');

/**
 * Register widget areas.
 */
function pe_register_sidebars()
{
    register_sidebar(array(
        'name' => __('Footer Column 1', 'produce-estate'),
        'id' => 'footer-1',
        'description' => __('Footer widget area one.', 'produce-estate'),
        'before_widget' => '<div class="footer-widget">',
        'after_widget' => '</div>',
        'before_title' => '<h3 class="footer-widget__title">',
        'after_title' => '</h3>',
    ));

    register_sidebar(array(
        'name' => __('Footer Column 2', 'produce-estate'),
        'id' => 'footer-2',
        'description' => __('Footer widget area two.', 'produce-estate'),
        'before_widget' => '<div class="footer-widget">',
        'after_widget' => '</div>',
        'before_title' => '<h3 class="footer-widget__title">',
        'after_title' => '</h3>',
    ));
}
add_action('widgets_init', 'pe_register_sidebars');

/**
 * Register custom post types.
 */
function pe_register_custom_post_types()
{
    register_post_type('property', array(
        'labels' => array(
            'name' => __('Properties', 'produce-estate'),
            'singular_name' => __('Property', 'produce-estate'),
            'add_new_item' => __('Add New Property', 'produce-estate'),
            'edit_item' => __('Edit Property', 'produce-estate'),
            'new_item' => __('New Property', 'produce-estate'),
            'view_item' => __('View Property', 'produce-estate'),
            'search_items' => __('Search Properties', 'produce-estate'),
            'not_found' => __('No properties found', 'produce-estate'),
        ),
        'public' => true,
        'menu_icon' => 'dashicons-admin-home',
        'has_archive' => true,
        'rewrite' => array('slug' => 'properties'),
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt'),
        'show_in_rest' => true,
    ));

    register_post_type('service', array(
        'labels' => array(
            'name' => __('Services', 'produce-estate'),
            'singular_name' => __('Service', 'produce-estate'),
        ),
        'public' => true,
        'menu_icon' => 'dashicons-building',
        'has_archive' => false,
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt'),
        'show_in_rest' => true,
    ));

    register_post_type('team', array(
        'labels' => array(
            'name' => __('Team Members', 'produce-estate'),
            'singular_name' => __('Team Member', 'produce-estate'),
        ),
        'public' => true,
        'menu_icon' => 'dashicons-groups',
        'has_archive' => false,
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt'),
        'show_in_rest' => true,
    ));

    register_post_type('testimonial', array(
        'labels' => array(
            'name' => __('Testimonials', 'produce-estate'),
            'singular_name' => __('Testimonial', 'produce-estate'),
        ),
        'public' => true,
        'menu_icon' => 'dashicons-format-quote',
        'has_archive' => false,
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt'),
        'show_in_rest' => true,
    ));
}
add_action('init', 'pe_register_custom_post_types');

/**
 * Register taxonomies.
 */
function pe_register_taxonomies()
{
    register_taxonomy('property_type', 'property', array(
        'labels' => array(
            'name' => __('Property Types', 'produce-estate'),
            'singular_name' => __('Property Type', 'produce-estate'),
        ),
        'public' => true,
        'hierarchical' => true,
        'rewrite' => array('slug' => 'property-type'),
        'show_in_rest' => true,
    ));

    register_taxonomy('property_location', 'property', array(
        'labels' => array(
            'name' => __('Locations', 'produce-estate'),
            'singular_name' => __('Location', 'produce-estate'),
        ),
        'public' => true,
        'hierarchical' => true,
        'rewrite' => array('slug' => 'property-location'),
        'show_in_rest' => true,
    ));
}
add_action('init', 'pe_register_taxonomies');

/**
 * Helper function for ACF fields with fallback.
 */
function pe_get_field($field_name, $post_id = null, $fallback = '')
{
    if (function_exists('get_field')) {
        $value = get_field($field_name, $post_id);
        return $value !== null && $value !== '' ? $value : $fallback;
    }

    return $fallback;
}

/**
 * ACF local fields.
 * These only load if Advanced Custom Fields is active.
 */
function pe_register_acf_fields()
{
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group(array(
        'key' => 'group_pe_home_page',
        'title' => 'Home Page Sections',
        'fields' => array(
            array(
                'key' => 'field_pe_hero_label',
                'label' => 'Hero Label',
                'name' => 'hero_label',
                'type' => 'text',
                'default_value' => 'Modern Real Estate Platform',
            ),
            array(
                'key' => 'field_pe_hero_title',
                'label' => 'Hero Title',
                'name' => 'hero_title',
                'type' => 'text',
                'default_value' => 'Discover Your Dream Property With Us',
            ),
            array(
                'key' => 'field_pe_hero_text',
                'label' => 'Hero Text',
                'name' => 'hero_text',
                'type' => 'textarea',
                'default_value' => 'Find premium homes, apartments, and investment properties with a trusted real-estate partner.',
            ),
            array(
                'key' => 'field_pe_hero_button_text',
                'label' => 'Hero Button Text',
                'name' => 'hero_button_text',
                'type' => 'text',
                'default_value' => 'Explore Properties',
            ),
            array(
                'key' => 'field_pe_hero_button_url',
                'label' => 'Hero Button URL',
                'name' => 'hero_button_url',
                'type' => 'url',
                'default_value' => '/properties',
            ),
            array(
                'key' => 'field_pe_hero_image',
                'label' => 'Hero Image',
                'name' => 'hero_image',
                'type' => 'image',
                'return_format' => 'array',
                'preview_size' => 'medium',
            ),
            array(
                'key' => 'field_pe_featured_title',
                'label' => 'Featured Properties Title',
                'name' => 'featured_properties_title',
                'type' => 'text',
                'default_value' => 'Featured Properties',
            ),
            array(
                'key' => 'field_pe_cta_title',
                'label' => 'CTA Title',
                'name' => 'cta_title',
                'type' => 'text',
                'default_value' => 'Ready to Find Your Next Home?',
            ),
            array(
                'key' => 'field_pe_cta_text',
                'label' => 'CTA Text',
                'name' => 'cta_text',
                'type' => 'textarea',
                'default_value' => 'Talk with our property experts and get a curated list of homes that match your lifestyle.',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_type',
                    'operator' => '==',
                    'value' => 'front_page',
                ),
            ),
        ),
    ));

    acf_add_local_field_group(array(
        'key' => 'group_pe_property_details',
        'title' => 'Property Details',
        'fields' => array(
            array(
                'key' => 'field_pe_property_price',
                'label' => 'Price',
                'name' => 'property_price',
                'type' => 'text',
                'placeholder' => '$850,000',
            ),
            array(
                'key' => 'field_pe_property_address',
                'label' => 'Address',
                'name' => 'property_address',
                'type' => 'text',
            ),
            array(
                'key' => 'field_pe_property_beds',
                'label' => 'Bedrooms',
                'name' => 'property_beds',
                'type' => 'number',
            ),
            array(
                'key' => 'field_pe_property_baths',
                'label' => 'Bathrooms',
                'name' => 'property_baths',
                'type' => 'number',
            ),
            array(
                'key' => 'field_pe_property_area',
                'label' => 'Area',
                'name' => 'property_area',
                'type' => 'text',
                'placeholder' => '2,400 sq ft',
            ),
            array(
                'key' => 'field_pe_property_featured',
                'label' => 'Featured Property',
                'name' => 'property_featured',
                'type' => 'true_false',
                'ui' => 1,
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'property',
                ),
            ),
        ),
    ));

    acf_add_local_field_group(array(
        'key' => 'group_pe_team_details',
        'title' => 'Team Member Details',
        'fields' => array(
            array(
                'key' => 'field_pe_team_role',
                'label' => 'Role',
                'name' => 'team_role',
                'type' => 'text',
                'default_value' => 'Real Estate Agent',
            ),
            array(
                'key' => 'field_pe_team_phone',
                'label' => 'Phone',
                'name' => 'team_phone',
                'type' => 'text',
            ),
            array(
                'key' => 'field_pe_team_email',
                'label' => 'Email',
                'name' => 'team_email',
                'type' => 'email',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'team',
                ),
            ),
        ),
    ));
}
add_action('acf/init', 'pe_register_acf_fields');

/**
 * Basic excerpt length.
 */
function pe_excerpt_length($length)
{
    return 22;
}
add_filter('excerpt_length', 'pe_excerpt_length');

/**
 * Change excerpt more text.
 */
function pe_excerpt_more($more)
{
    return '...';
}
add_filter('excerpt_more', 'pe_excerpt_more');

/**
 * Add accessible menu button classes.
 */
function pe_menu_link_attributes($atts, $item, $args)
{
    if (isset($args->theme_location) && $args->theme_location === 'primary') {
        $atts['class'] = isset($atts['class']) ? $atts['class'] . ' nav-link' : 'nav-link';
    }

    return $atts;
}
add_filter('nav_menu_link_attributes', 'pe_menu_link_attributes', 10, 3);