<?php
/**
 * Single property template.
 *
 * @package ProduceEstate
 */

get_header();

while (have_posts()):
    the_post();

    $price = pe_get_field('property_price', get_the_ID(), '$850,000');
    $address = pe_get_field('property_address', get_the_ID(), '');
    $beds = pe_get_field('property_beds', get_the_ID(), '4');
    $baths = pe_get_field('property_baths', get_the_ID(), '3');
    $area = pe_get_field('property_area', get_the_ID(), '2,400 sq ft');
    ?>

    <article class="single-property">
        <section class="page-hero">
            <div class="container">
                <p class="eyebrow">
                    <?php echo esc_html($price); ?>
                </p>
                <h1>
                    <?php the_title(); ?>
                </h1>

                <?php if ($address): ?>
                    <p>
                        <?php echo esc_html($address); ?>
                    </p>
                <?php endif; ?>
            </div>
        </section>

        <section class="section">
            <div class="container single-property__grid">
                <div>
                    <div class="single-property__image">
                        <?php if (has_post_thumbnail()): ?>
                            <?php the_post_thumbnail('large', array('alt' => esc_attr(get_the_title()))); ?>
                        <?php else: ?>
                            <img src="<?php echo esc_url(PE_THEME_URI . '/assets/img/property-placeholder.jpg'); ?>"
                                alt="<?php echo esc_attr(get_the_title()); ?>">
                        <?php endif; ?>
                    </div>

                    <div class="single-property__content content-area">
                        <?php the_content(); ?>
                    </div>
                </div>

                <aside class="property-sidebar">
                    <div class="property-sidebar__box">
                        <h2>
                            <?php esc_html_e('Property Details', 'produce-estate'); ?>
                        </h2>

                        <ul class="property-detail-list">
                            <li><span>
                                    <?php esc_html_e('Price', 'produce-estate'); ?>
                                </span><strong>
                                    <?php echo esc_html($price); ?>
                                </strong></li>
                            <li><span>
                                    <?php esc_html_e('Bedrooms', 'produce-estate'); ?>
                                </span><strong>
                                    <?php echo esc_html($beds); ?>
                                </strong></li>
                            <li><span>
                                    <?php esc_html_e('Bathrooms', 'produce-estate'); ?>
                                </span><strong>
                                    <?php echo esc_html($baths); ?>
                                </strong></li>
                            <li><span>
                                    <?php esc_html_e('Area', 'produce-estate'); ?>
                                </span><strong>
                                    <?php echo esc_html($area); ?>
                                </strong></li>
                        </ul>
                    </div>

                    <div class="property-sidebar__box">
                        <h2>
                            <?php esc_html_e('Request Information', 'produce-estate'); ?>
                        </h2>

                        <form class="contact-form" action="<?php echo esc_url(home_url('/contact')); ?>" method="get">
                            <label>
                                <span>
                                    <?php esc_html_e('Name', 'produce-estate'); ?>
                                </span>
                                <input type="text" name="name" required>
                            </label>

                            <label>
                                <span>
                                    <?php esc_html_e('Email', 'produce-estate'); ?>
                                </span>
                                <input type="email" name="email" required>
                            </label>

                            <label>
                                <span>
                                    <?php esc_html_e('Message', 'produce-estate'); ?>
                                </span>
                                <textarea name="message"
                                    rows="4"><?php echo esc_textarea('I am interested in ' . get_the_title()); ?></textarea>
                            </label>

                            <button class="btn btn--primary btn--full" type="submit">
                                <?php esc_html_e('Contact Agent', 'produce-estate'); ?>
                            </button>
                        </form>
                    </div>
                </aside>
            </div>
        </section>
    </article>

    <?php
endwhile;

get_footer();