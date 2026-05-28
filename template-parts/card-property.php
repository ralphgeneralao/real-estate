<?php
/**
 * Property card template.
 *
 * @package ProduceEstate
 */

$price = pe_get_field('property_price', get_the_ID(), '$850,000');
$address = pe_get_field('property_address', get_the_ID(), '');
$beds = pe_get_field('property_beds', get_the_ID(), '4');
$baths = pe_get_field('property_baths', get_the_ID(), '3');
$area = pe_get_field('property_area', get_the_ID(), '2,400 sq ft');
?>

<article class="property-card">
    <a class="property-card__image" href="<?php the_permalink(); ?>">
        <?php if (has_post_thumbnail()): ?>
            <?php the_post_thumbnail('pe-property-card', array('alt' => esc_attr(get_the_title()))); ?>
        <?php else: ?>
            <img src="<?php echo esc_url(PE_THEME_URI . '/assets/img/property-placeholder.jpg'); ?>"
                alt="<?php echo esc_attr(get_the_title()); ?>">
        <?php endif; ?>
    </a>

    <div class="property-card__body">
        <p class="property-card__price">
            <?php echo esc_html($price); ?>
        </p>

        <h3>
            <a href="<?php the_permalink(); ?>">
                <?php the_title(); ?>
            </a>
        </h3>

        <?php if ($address): ?>
            <p class="property-card__location">
                <?php echo esc_html($address); ?>
            </p>
        <?php endif; ?>

        <div class="property-card__meta">
            <span>
                <?php echo esc_html($beds); ?>
                <?php esc_html_e('Beds', 'produce-estate'); ?>
            </span>
            <span>
                <?php echo esc_html($baths); ?>
                <?php esc_html_e('Baths', 'produce-estate'); ?>
            </span>
            <span>
                <?php echo esc_html($area); ?>
            </span>
        </div>
    </div>
</article>