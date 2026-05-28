<?php
/**
 * Default archive template.
 *
 * @package ProduceEstate
 */

get_header();
?>

<section class="page-hero">
    <div class="container">
        <p class="eyebrow">
            <?php esc_html_e('Archive', 'produce-estate'); ?>
        </p>
        <h1>
            <?php the_archive_title(); ?>
        </h1>
        <?php the_archive_description('<p>', '</p>'); ?>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if (have_posts()): ?>
            <div class="blog-grid">
                <?php while (have_posts()):
                    the_post(); ?>
                    <article class="blog-card">
                        <?php if (has_post_thumbnail()): ?>
                            <a href="<?php the_permalink(); ?>" class="blog-card__image">
                                <?php the_post_thumbnail('medium_large', array('alt' => esc_attr(get_the_title()))); ?>
                            </a>
                        <?php endif; ?>

                        <div class="blog-card__body">
                            <p class="eyebrow">
                                <?php echo esc_html(get_the_date()); ?>
                            </p>
                            <h2><a href="<?php the_permalink(); ?>">
                                    <?php the_title(); ?>
                                </a></h2>
                            <p>
                                <?php echo esc_html(get_the_excerpt()); ?>
                            </p>
                            <a class="text-link" href="<?php the_permalink(); ?>">
                                <?php esc_html_e('Read More', 'produce-estate'); ?>
                            </a>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>

            <div class="pagination">
                <?php the_posts_pagination(); ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <h2>
                    <?php esc_html_e('No posts found', 'produce-estate'); ?>
                </h2>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php
get_footer();