<?php
/**
 * Site footer.
 *
 * @package ProduceEstate
 */
?>

</main>

<footer class="site-footer">
    <div class="container">
        <div class="site-footer__top">
            <div class="site-footer__brand">
                <a class="site-logo site-logo--footer" href="<?php echo esc_url(home_url('/')); ?>">
                    <?php if (has_custom_logo()): ?>
                        <?php the_custom_logo(); ?>
                    <?php else: ?>
                        <span class="site-logo__mark">PE</span>
                        <span class="site-logo__text">
                            <?php bloginfo('name'); ?>
                        </span>
                    <?php endif; ?>
                </a>
            </div>

            <div class="site-footer__widgets">
                <?php if (is_active_sidebar('footer-1')): ?>
                    <?php dynamic_sidebar('footer-1'); ?>
                <?php else: ?>
                    <div class="footer-widget">
                        <h3 class="footer-widget__title">
                            <?php esc_html_e('Company', 'produce-estate'); ?>
                        </h3>
                        <ul>
                            <li><a href="<?php echo esc_url(home_url('/about')); ?>">About</a></li>
                            <li><a href="<?php echo esc_url(home_url('/properties')); ?>">Properties</a></li>
                            <li><a href="<?php echo esc_url(home_url('/blog')); ?>">Blog</a></li>
                            <li><a href="<?php echo esc_url(home_url('/contact')); ?>">Contact</a></li>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php if (is_active_sidebar('footer-2')): ?>
                    <?php dynamic_sidebar('footer-2'); ?>
                <?php else: ?>
                    <div class="footer-widget">
                        <h3 class="footer-widget__title">
                            <?php esc_html_e('Contact', 'produce-estate'); ?>
                        </h3>
                        <ul>
                            <li><a href="mailto:hello@example.com">hello@example.com</a></li>
                            <li><a href="tel:+10000000000">+1 000 000 0000</a></li>
                            <li>New York, USA</li>
                        </ul>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="site-footer__bottom">
            <p>
                &copy;
                <?php echo esc_html(date('Y')); ?>
                <?php bloginfo('name'); ?>.
                <?php esc_html_e('All rights reserved.', 'produce-estate'); ?>
            </p>

            <?php
            wp_nav_menu(array(
                'theme_location' => 'footer',
                'container' => false,
                'menu_class' => 'footer-menu',
                'fallback_cb' => false,
            ));
            ?>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>

</html>