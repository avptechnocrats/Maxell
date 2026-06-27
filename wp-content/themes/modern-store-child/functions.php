<?php
/**
 * Modern Store Child Theme Functions
 *
 * @package Modern_Store_Child
 */

/**
 * Enqueue parent theme stylesheet
 * 
 * This ensures the parent theme's styles are loaded first,
 * then your child theme styles can override them.
 */
function modern_store_child_enqueue_styles() {
    // Load parent theme stylesheet
    wp_enqueue_style( 
        'modern-store-parent-style',
        get_template_directory_uri() . '/style.css',
        array()
    );
    
    // Load child theme stylesheet (which can override parent styles)
    wp_enqueue_style(
        'modern-store-child-style',
        get_stylesheet_uri(),
        array( 'modern-store-parent-style' ),
        wp_get_theme()->get( 'Version' )
    );
}
add_action( 'wp_enqueue_scripts', 'modern_store_child_enqueue_styles' );

/**
 * Add custom functionality here
 * 
 * This is a safe place to:
 * - Add custom hooks and filters
 * - Register custom post types
 * - Add theme support
 * - Customize WooCommerce
 */
