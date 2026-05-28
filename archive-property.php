<?php
/**
 * Property archive template.
 *
 * @package ProduceEstate
 */

get_header();
?>

<section class="page-hero">
    <div class="container">
        <p class="eyebrow">
            <?php esc_html_e('Browse Listings', 'produce-estate'); ?>
        </p>
        <h1>
            <?php esc_html_e('Available Properties', 'produce-estate'); ?>
        </h1>
        <p>
            <?php esc_html_e('Explore curated homes, apartments, villas, and investment opportunities.', 'produce-estate'); ?>
        </p>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if (have_posts()): ?>
            <div class="card-grid card-grid--3">
                <?php
                while (have_posts()):
                    the_post();
                    get_template_part('template-parts/card', 'property');
                endwhile;
                ?>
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
                    <?php esc_html_e('No properties found', 'produce-estate'); ?>
                </h2>
                <p>
                    <?php esc_html_e('Please check back later for new listings.', 'produce-estate'); ?>
                </p>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php
get_footer();