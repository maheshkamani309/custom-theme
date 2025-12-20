<?php

/**
 * Disable for gutunberg editor
 */
add_filter('use_block_editor_for_post_type', '__return_false');

/**
 * Register custom menu for header and footer
 */
function twc_theme_register_custom_menu()
{
    register_nav_menus(array(
        'header_nav_menu' => __('Header Menu', 'twc-athenyx'),
        'footer_nav_menu'  => __('Footer Menu', 'twc-athenyx')
    ));
}
add_action('init', 'twc_theme_register_custom_menu');


/**
 * Returns an HTML id attribute if a section ID is provided.
 * @use section_id(array of static ids, $section_id )
 */
function section_id($static_id, $section_id)
{
    $ids = [];

    if (is_array($static_id)):
        $ids = array_filter($static_id);
    elseif (!empty($static_id)):
        $ids[] = $static_id;
    endif;

    if (!empty($section_id)):
        $ids[] = $section_id;
    endif;

    $id_attribute = '';
    if (!empty($ids)):
        $id_attribute = ' id="' . implode(' ', $ids) . '"';
    endif;

    return $id_attribute;
}

/**
 * Returns an HTML id attribute if a section Class is provided.
 * @use section_id(array of static classes, section_class)
 */
function section_class($static_class, $section_class)
{
    $classes = [];

    if (is_array($static_class)):
        $classes = array_filter($static_class);
    elseif (!empty($static_class)):
        $classes[] = $static_class;
    endif;

    if (!empty($section_class)):
        $classes[] = $section_class;
    endif;

    $class_attribute = '';
    if (!empty($classes)):
        $class_attribute = ' class="' . implode(' ', $classes) . '"';
    endif;

    return $class_attribute;
}

/**
 * Render ACF link with optional icon (SVG / IMG) + title
 *
 * @param array  $link        ACF link field
 * @param string $class       Anchor class
 * @param string $icon_html   SVG or IMG HTML (optional)
 * @param string $icon_pos    icon postion = before | after
 *
 * @return string
 */
function twc_render_acf_link($link, $class = '', $icon_html = '', $icon_pos = 'before')
{

    if (empty($link) || !is_array($link)) {
        return '';
    }

    $url    = esc_url($link['url'] ?? '#');
    $title  = esc_html($link['title'] ?? '');
    $target = (!empty($link['target']) ? esc_attr($link['target']) : esc_attr('_self'));

    // Build inner content
    if (!empty($icon_html)) {
        if ($icon_pos === 'after') {
            $inner_html = '<span>' . $title . '</span>' . $icon_html;
        } else {
            $inner_html = $icon_html . '<span>' . $title . '</span>';
        }
    } else {
        $inner_html = $title;
    }

    return sprintf(
        '<a href="%s" target="%s" class="%s">%s</a>',
        $url,
        $target,
        esc_attr($class),
        $inner_html
    );
}


/**
 * Render ACF image field safely
 *
 * @param mixed  $image        - ACF image field (array | ID | URL)
 * @param string $class        - Image CSS class
 * @param string $static_alt   - static alt text
 * @param string $fallback_url - fallback static url
 *
 * @return string
 */
function twc_render_acf_image($image, $class = '', $static_alt = '', $fallback_url = '')
{
    // Defaults to avoid undefined variables
    $url = $fallback_url;
    $alt = $static_alt;

    if (is_array($image)) {

        $url = !empty($image['url']) ? $image['url'] : $fallback_url;
        $alt = !empty($image['alt']) ? $image['alt'] : $static_alt;

    } elseif (is_numeric($image)) {

        $image_url = wp_get_attachment_image_url($image, 'full');
        $image_alt = get_post_meta($image, '_wp_attachment_image_alt', true);

        $url = !empty($image_url) ? $image_url : $fallback_url;
        $alt = !empty($image_alt) ? $image_alt : $static_alt;

    } elseif (!empty($image)) {

        $url = $image;
        $alt = $static_alt;
    }

    // Final safety check
    if (empty($url)) {
        return '';
    }

    return sprintf(
        '<img src="%s" class="%s" alt="%s">',
        esc_url($url),
        esc_attr($class),
        esc_attr($alt)
    );
}

