<?php
/**
 * Single blog post template.
 *
 * @package ProduceEstate
 */

get_header();

while (have_posts()):
    the_post();
    ?>

    <article>
        <section class="page-hero">
            <div class="container container--narrow">
                <p class="eyebrow">
                    <?php echo esc_html(get_the_date()); ?>
                </p>
                <h1>
                    <?php the_title(); ?>
                </h1>
            </div>
        </section>

        <section class="section">
            <div class="container container--narrow">
                <?php if (has_post_thumbnail()): ?>
                    <div class="post-featured-image">
                        <?php the_post_thumbnail('large', array('alt' => esc_attr(get_the_title()))); ?>
                    </div>
                <?php endif; ?>

                <div class="content-area">
                    <?php the_content(); ?>
                </div>
            </div>
        </section>
    </article>

    <?php
endwhile;

get_footer();