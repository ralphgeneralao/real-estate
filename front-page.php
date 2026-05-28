<?php
/**
 * Front page template.
 *
 * @package ProduceEstate
 */

get_header();

$hero_label = pe_get_field('hero_label', get_the_ID(), 'Modern Real Estate Platform');
$hero_title = pe_get_field('hero_title', get_the_ID(), 'Discover Your Dream Property with Estatein');
$hero_text = pe_get_field('hero_text', get_the_ID(), 'Your journey to finding the perfect property begins here. Explore our listings to find the home that matches your dreams.');
$hero_button_text = pe_get_field('hero_button_text', get_the_ID(), 'Learn More');
$hero_button_url = pe_get_field('hero_button_url', get_the_ID(), home_url('/properties'));
$hero_image = pe_get_field('hero_image', get_the_ID(), null);
$hero_image_url = $hero_image && isset($hero_image['url']) ? $hero_image['url'] : PE_THEME_URI . '/assets/img/hero-placeholder.png';
?>

<section class="section">
    <div class="container hero__grid">
        <div class="hero__content">
            <!-- <p class="eyebrow"><?php echo esc_html($hero_label); ?></p> -->
            <h1 style="font-size: 60px"><?php echo esc_html($hero_title); ?></h1>
            <p class="hero__text" style="font-size: 18px"><?php echo esc_html($hero_text); ?></p>

            <div class="hero__actions">
                <a class="btn btn--primary" href="<?php echo esc_url($hero_button_url); ?>"
                    style="color: #fff;background-color:#141414">
                    <?php echo esc_html($hero_button_text); ?>
                </a>
                <a class="btn btn--ghost" href="<?php echo esc_url(home_url('/contact')); ?>"
                    style="color: #fff;background-color:#703bf7">
                    <?php esc_html_e('Browse Properties', 'produce-estate'); ?>
                </a>
            </div>

            <div class="hero-stats" aria-label="<?php esc_attr_e('Company statistics', 'produce-estate'); ?>">
                <div>
                    <strong>200+</strong>
                    <span><?php esc_html_e('Happy Clients', 'produce-estate'); ?></span>
                </div>
                <div>
                    <strong>10k+</strong>
                    <span><?php esc_html_e('Properties For Clients', 'produce-estate'); ?></span>
                </div>
                <div>
                    <strong>16+</strong>
                    <span><?php esc_html_e('Years Experience', 'produce-estate'); ?></span>
                </div>
            </div>
        </div>

        <div">
            <img src="<?php echo esc_url($hero_image_url); ?>"
                alt="<?php esc_attr_e('Luxury property interior', 'produce-estate'); ?>">
            <!-- <div class="floating-card">
                <span><?php esc_html_e('Starting From', 'produce-estate'); ?></span>
                <strong>$450K</strong>
            </div> -->
    </div>
    </div>
</section>

<section class="feature-strip-section">
    <div class="container">
        <div class="feature-strip">
            <article class="feature-box">
                <div class="feature-box__icon" aria-hidden="true">
                    <?php echo file_get_contents(get_template_directory() . '/assets/img/Icon-Container1.svg'); ?>
                </div>

                <div>
                    <h3>Find Your Dream Home</h3>
                </div>
            </article>

            <article class="feature-box">
                <div class="feature-box__icon" aria-hidden="true">
                    <?php echo file_get_contents(get_template_directory() . '/assets/img/Icon-Container2.svg'); ?>
                </div>

                <div>
                    <h3>Unlock Property Value</h3>
                </div>
            </article>

            <article class="feature-box">
                <div class="feature-box__icon" aria-hidden="true">
                    <?php echo file_get_contents(get_template_directory() . '/assets/img/Icon-Container3.svg'); ?>
                </div>

                <div>
                    <h3>Effortless Property Management</h3>
                </div>
            </article>

            <article class="feature-box">
                <div class="feature-box__icon" aria-hidden="true">
                    <?php echo file_get_contents(get_template_directory() . '/assets/img/Icon-Container4.svg'); ?>
                </div>

                <div>
                    <h3>Smart Investments, Informed Decisions</h3>
                </div>
            </article>
        </div>
    </div>
</section>

<?php
get_footer();