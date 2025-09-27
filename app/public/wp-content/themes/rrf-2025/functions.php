<?php

function rrf_theme_files() {
    // Theme Stylesheet
    wp_enqueue_style('theme-style', get_stylesheet_uri());

    // Slick Slider
    wp_enqueue_style('slick-css', "https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.css", array(), '1.9.0');

    // jQuery
    wp_enqueue_script('jquery');

    // Slick JS
    wp_enqueue_script('slick-js', 'https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.js', array('jquery'), '1.9.0', true);

    // Main JS
    wp_enqueue_script('main-scripts', get_template_directory_uri() . '/assets/js/script.js', array(), true);
}
add_action('wp_enqueue_scripts', 'rrf_theme_files');

function rrf_theme_basic_setup() {
    // Register Navigation Menus
    register_nav_menus(array(
        'primary' => 'Primary Menu'
    ));
}
add_action('init', 'rrf_theme_basic_setup');