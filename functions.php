<?php

/**
 * Define theme constants
 * Used to manage theme paths, URLs, and versioning in one place
 */
if (!defined('TWC_THEME_URL')) {
    define('TWC_THEME_URL', get_stylesheet_directory_uri());
    define('TWC_THEME_DIR', get_template_directory());
    define('TWC_THEME_JS', get_stylesheet_directory_uri() . '/assets/js/');
    define('TWC_THEME_CSS', get_stylesheet_directory_uri() . '/assets/css/');
    define('TWC_THEME_IMAGE', get_stylesheet_directory_uri() . '/assets/images/');
    define('TWC_THEME_VERSION', '1.1');
}

/**
 * Include required theme files
 * Handles scripts, custom post types, and theme settings
 */
require_once TWC_THEME_DIR . '/include/enqueue.php';
require_once TWC_THEME_DIR . '/include/acf-block-register.php';
require_once TWC_THEME_DIR . '/include/theme-settings.php';

/**
 * Set custom ACF JSON save location
 * Stores ACF field group JSON files inside the theme folder
 */

function my_acf_json_save_point($path)
{
    return get_stylesheet_directory() . '/acf-json';
}
add_filter('acf/settings/save_json', 'my_acf_json_save_point');
