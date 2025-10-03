<?php
/**
 * OceanWP Child functions and definitions
 *
 * @package OceanWP_Child
 */

add_action( 'wp_enqueue_scripts', 'oceanwp_child_enqueue_assets' );
function oceanwp_child_enqueue_assets() {

    wp_enqueue_style(
        'oceanwp-parent-style',
        get_template_directory_uri() . '/style.css'
    );

    wp_enqueue_style(
        'oceanwp-child-style',
        get_stylesheet_directory_uri() . '/style.css',
        array( 'oceanwp-parent-style' ),
        wp_get_theme()->get('Version')
    );

    wp_enqueue_style(
        'oceanwp-child-main',
        get_stylesheet_directory_uri() . '/assets/css/main.css',
        array( 'oceanwp-child-style' ),
        wp_get_theme()->get('Version')
    );

    wp_enqueue_script(
        'oceanwp-child-main',
        get_stylesheet_directory_uri() . '/assets/js/main.js',
        array( 'jquery' ),
        wp_get_theme()->get('Version'),
        true
    );
}

// Load custom functions
require_once get_stylesheet_directory() . '/inc/custom-functions.php';

// Load text domain
add_action( 'after_setup_theme', 'oceanwp_child_load_textdomain' );
function oceanwp_child_load_textdomain() {
    load_child_theme_textdomain( 'oceanwp-child', get_stylesheet_directory() . '/languages' );
}
