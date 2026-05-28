<?php
/**
 * Service card template.
 *
 * @package ProduceEstate
 */
?>

<article class="service-card">
    <div class="service-card__icon" aria-hidden="true">✦</div>

    <h3>
        <a href="<?php the_permalink(); ?>">
            <?php the_title(); ?>
        </a>
    </h3>

    <p>
        <?php echo esc_html(get_the_excerpt()); ?>
    </p>
</article>