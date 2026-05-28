<?php
/**
 * Testimonial card template.
 *
 * @package ProduceEstate
 */
?>

<article class="testimonial-card">
    <p>“
        <?php echo esc_html(wp_strip_all_tags(get_the_excerpt())); ?>”
    </p>

    <h3>
        <?php the_title(); ?>
    </h3>
</article>