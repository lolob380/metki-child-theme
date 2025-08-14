<?php
/**
 * Metki Child Theme functions
 */

// Enqueue parent and child styles safely.
add_action('wp_enqueue_scripts', function () {
    $parent_style = 'parent-style';
    // Try to detect parent automatically; fallback handle.
    $theme  = wp_get_theme();
    $parent = $theme->parent();
    if ( $parent ) {
        wp_enqueue_style( $parent->get_stylesheet(), get_template_directory_uri() . '/style.css', [], $parent->get('Version') );
    }
    wp_enqueue_style( 'metki-child', get_stylesheet_uri(), [], wp_get_theme()->get('Version') );
});

// Example: add theme support if needed.
// add_action('after_setup_theme', function () {
//     add_theme_support('woocommerce');
// });