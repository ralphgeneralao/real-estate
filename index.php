<?php
/**
 * Main template file.
 *
 * This is the required fallback template for WordPress classic themes.
 *
 * @package ProduceEstate
 */

get_header();
?>

<section class="page-hero">
    <div class="container">
        <?php if (is_home()): ?>
            <p class="eyebrow">
                <?php esc_html_e('Blog', 'produce-estate'); ?>
            </p>
            <h1>
                <?php esc_html_e('Latest Articles', 'produce-estate'); ?>
            </h1>
            <p>
                <?php esc_html_e('Insights, market updates, and real-estate guidance from our experts.', 'produce-estate'); ?>
            </p>
        <?php elseif (is_search()): ?>
            <p class="eyebrow">
                <?php esc_html_e('Search', 'produce-estate'); ?>
            </p>
            <h1>
                <?php
                printf(
                    esc_html__('Search Results for: %s', 'produce-estate'),
                    '<span>' . esc_html(get_search_query()) . '</span>'
                );
                ?>
            </h1>
        <?php else: ?>
            <p class="eyebrow">
                <?php esc_html_e('Updates', 'produce-estate'); ?>
            </p>
            <h1>
                <?php esc_html_e('Latest Posts', 'produce-estate'); ?>
            </h1>
        <?php endif; ?>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if (have_posts()): ?>

            <div class="blog-grid">
                <?php while (have_posts()): ?>
                    <?php the_post(); ?>

                    <article id="post-<?php the_ID(); ?>" <?php post_class('blog-card'); ?>>
                        <?php if (has_post_thumbnail()): ?>
                            <a href="<?php the_permalink(); ?>" class="blog-card__image">
                                <?php the_post_thumbnail('medium_large', array('alt' => esc_attr(get_the_title()))); ?>
                            </a>
                        <?php endif; ?>

                        <div class="blog-card__body">
                            <p class="eyebrow">
                                <?php echo esc_html(get_the_date()); ?>
                            </p>

                            <h2>
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_title(); ?>
                                </a>
                            </h2>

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
                <?php
                the_posts_pagination(array(
                    'mid_size' => 2,
                    'prev_text' => __('Previous', 'produce-estate'),
                    'next_text' => __('Next', 'produce-estate'),
                ));
                ?>
            </div>

        <?php else: ?>

            <div class="empty-state">
                <h2>
                    <?php esc_html_e('Nothing Found', 'produce-estate'); ?>
                </h2>
                <p>
                    <?php esc_html_e('No content was found. Please check back later.', 'produce-estate'); ?>
                </p>
            </div>

        <?php endif; ?>
    </div>
</section>

<?php
get_footer();