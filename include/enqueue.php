<?php

/**
 * To register and enqueque the theme styles and js
 */
function twc_theme_enqueue_styles()
{
    /* enqueue style css file */
    wp_enqueue_style('root-style', TWC_THEME_URL . '/style.css', array(), TWC_THEME_VERSION, 'all');
    wp_enqueue_style('dev-style', TWC_THEME_CSS . 'dev-style.css', array(), TWC_THEME_VERSION, 'all');

    /* enqueue js file */
    wp_enqueue_script('dev-script', TWC_THEME_JS . 'dev-script.js', NULL, NULL, true);
}
add_action('wp_enqueue_scripts', 'twc_theme_enqueue_styles', 999);
