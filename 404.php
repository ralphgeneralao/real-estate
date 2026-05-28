<?php
/**
 * 404 template.
 *
 * @package ProduceEstate
 */

get_header();
?>

<section class="page-hero">
    <div class="container container--narrow">
        <p class="eyebrow">
            <?php esc_html_e('404', 'produce-estate'); ?>
        </p>
        <h1>
            <?php esc_html_e('Page Not Found', 'produce-estate'); ?>
        </h1>
        <p>
            <?php esc_html_e('The page you are looking for may have moved or no longer exists.', 'produce-estate'); ?>
        </p>

        <a class="btn btn--primary" href="<?php echo esc_url(home_url('/')); ?>">
            <?php esc_html_e('Back to Home', 'produce-estate'); ?>
        </a>
    </div>
</section>

<?php
get_footer();