<?php

get_header();

if (have_posts()):

    while (have_posts()): the_post();

        if (have_rows('page_layouts')) :

            while (have_rows('page_layouts')) : the_row();

                $layout = get_row_layout();

                get_template_part('template-parts/section/' . $layout);

            endwhile;

        else:

            the_content();

        endif;

    endwhile;

endif;

get_footer();