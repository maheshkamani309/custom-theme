<?php

/**
 * Block : Hero banner
 */

// options
$option      = get_field('options');
$field_id    = $option['section_id'];
$field_class = $option['section_class'];

// content
$image  = get_field('hero_image');
$title  = get_field('hero_title');
$button = get_field('hero_button');

?>

<section <?php echo section_class('static-class', $field_class) . ' ' . section_id('static-id', $field_id); ?>>
    <div class="container">
        <div class="hero-banner-inner">

            <?php
            /**
             * Use fallback image when ACF image is not provided
             * (e.g. hero banner requires an image at all times)
             */
            echo twc_render_acf_image($image, 'img-css-class', 'static alt text here', TWC_THEME_IMAGE . 'hero-placeholder.jpg');

            /**
             * Render image only when ACF image exists 
             * (no fallback image required)
             */
            if (!empty($image)) :
                echo twc_render_acf_image($image, 'img-css-class', 'static alt text here', '');
            endif;
            ?>

            <?php if (!empty($title)) : ?>
                <h1><?php echo esc_html($title); ?></h1>
            <?php endif; ?>

            <?php if (!empty($button)): ?>
                <?php
                $svg = '<svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <path d="M1 8h14" stroke="currentColor" stroke-width="2"/>
                        </svg>';

                echo twc_render_acf_link($button, 'btn-primary', $svg, 'after');
                ?>
            <?php endif; ?>
        </div>
    </div>
</section>