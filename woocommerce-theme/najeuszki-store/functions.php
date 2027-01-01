<?php
/**
 * Naj£€uszki Store theme setup.
 */
if (!defined('ABSPATH')) { exit; }

function najeuszki_store_setup() {
    load_theme_textdomain('najeuszki-store', get_template_directory() . '/languages');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', array('height' => 80, 'width' => 240, 'flex-height' => true, 'flex-width' => true));
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');
    register_nav_menus(array('primary' => __('Menu główne', 'najeuszki-store')));
}
add_action('after_setup_theme', 'najeuszki_store_setup');

function najeuszki_store_assets() {
    wp_enqueue_style('najeuszki-store-style', get_stylesheet_uri(), array(), '0.1.0');
}
add_action('wp_enqueue_scripts', 'najeuszki_store_assets');

function najeuszki_store_body_classes($classes) {
    $classes[] = 'najeuszki-store';
    return $classes;
}
add_filter('body_class', 'najeuszki_store_body_classes');

function najeuszki_store_cart_link() {
    if (!class_exists('WooCommerce')) { return; }
    printf(
        '<a class="ne-button" href="%s">%s (%d)</a>',
        esc_url(wc_get_cart_url()),
        esc_html__('Koszyk', 'najeuszki-store'),
        absint(WC()->cart ? WC()->cart->get_cart_contents_count() : 0)
    );
}

/**
 * Create the starter product categories once WooCommerce is active.
 */
function najeuszki_store_seed_product_categories() {
    if (!taxonomy_exists('product_cat')) { return; }
    $categories = array(
        'ubrania' => 'Ubrania',
        'buty' => 'Buty',
        'akcesoria' => 'Akcesoria',
    );
    foreach ($categories as $slug => $name) {
        if (!term_exists($slug, 'product_cat')) {
            wp_insert_term($name, 'product_cat', array('slug' => $slug));
        }
    }
}
add_action('init', 'najeuszki_store_seed_product_categories', 30);

// Optional OSA Core bridge: server-side order telemetry only.
require_once get_template_directory() . '/inc/osa-core.php';
