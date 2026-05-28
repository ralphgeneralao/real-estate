<?php
/**
 * Site header.
 *
 * @package ProduceEstate
 */
?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <?php if (is_singular()): ?>
        <meta name="description" content="<?php echo esc_attr(wp_strip_all_tags(get_the_excerpt())); ?>">
    <?php else: ?>
        <meta name="description" content="<?php echo esc_attr(get_bloginfo('description')); ?>">
    <?php endif; ?>

    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <a class="skip-link" href="#main-content">
        <?php esc_html_e('Skip to content', 'produce-estate'); ?>
    </a>

    <header class="site-header" data-site-header>
        <div class="container site-header__inner">
            <a class="site-logo" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php bloginfo('name'); ?>"
                style="display: none">
                <?php if (has_custom_logo()): ?>
                    <?php the_custom_logo(); ?>
                <?php else: ?>
                    <span class="site-logo__mark">PE</span>
                    <span class="site-logo__text"><?php bloginfo('name'); ?></span>
                <?php endif; ?>
            </a>

            <button class="nav-toggle" type="button" aria-label="<?php esc_attr_e('Open menu', 'produce-estate'); ?>"
                aria-expanded="false" data-nav-toggle>
                <span></span>
                <span></span>
                <span></span>
            </button>

            <nav class="primary-nav" aria-label="<?php esc_attr_e('Primary Navigation', 'produce-estate'); ?>"
                data-primary-nav>
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'primary',
                    'container' => false,
                    'menu_class' => 'primary-nav__menu',
                    'fallback_cb' => function () {
                        echo '<ul class="primary-nav__menu">';
                        echo '<li><a class="nav-link" href="' . esc_url(home_url('/')) . '">Home</a></li>';
                        echo '<li><a class="nav-link" href="' . esc_url(home_url('/properties')) . '">About Us</a></li>';
                        echo '<li><a class="nav-link" href="' . esc_url(home_url('/blog')) . '">Properties</a></li>';
                        echo '<li><a class="nav-link" href="' . esc_url(home_url('/contact')) . '">Services</a></li>';
                        echo '</ul>';
                    },
                ));
                ?>
            </nav>

            <a class="btn btn--small btn--outline site-header__cta" href="<?php echo esc_url(home_url('/contact')); ?>">
                <?php esc_html_e('Contact Us', 'produce-estate'); ?>
            </a>
        </div>
    </header>

    <main id="main-content" class="site-main"></main>