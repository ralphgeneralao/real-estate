<?php
/**
 * Default page template.
 *
 * @package ProduceEstate
 */

get_header();

while (have_posts()):
    the_post();
    ?>

    <section class="page-hero">
        <div class="container">
            <p class="eyebrow">
                <?php esc_html_e('Page', 'produce-estate'); ?>
            </p>
            <h1>
                <?php the_title(); ?>
            </h1>
        </div>
    </section>

    <section class="section">
        <div class="container container--narrow content-area">
            <?php the_content(); ?>
        </div>
    </section>

    <?php
endwhile;

get_footer();