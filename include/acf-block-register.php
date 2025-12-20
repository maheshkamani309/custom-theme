<?php
function twc_theme_acf_block_register()
{
    if (function_exists('acf_register_block_type')) {

        register_block_type(__DIR__ . '/../blocks/block_hero_banner');
        

        /* $status = register_block_type(__DIR__ . '/blocks/predictable_and_qualified');
		if (!$status) {
			// error_log('block.json not found');
			exit;
		} */
    }
}
add_action('acf/init', 'twc_theme_acf_block_register');

if (!is_admin()) {
    function twc_remove_duplicate_styles()
    {
        $duplicate = array(
            'acf-block-hero-banner',
        );
        foreach ($duplicate as $dp) {
            for ($i = 2; $i <= 5; $i++) {
                // echo $dp . '-' . $i;
                wp_dequeue_style($dp . '-style-' . $i);
            }
            // exit;
        }
    }
    add_action('wp_print_styles', 'twc_remove_duplicate_styles', 10000);
    add_action('get_footer', 'twc_remove_duplicate_styles', 10000);
}
