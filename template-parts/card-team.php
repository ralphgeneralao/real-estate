<?php
/**
 * Team card template.
 *
 * @package ProduceEstate
 */

$role = pe_get_field('team_role', get_the_ID(), 'Real Estate Agent');
$email = pe_get_field('team_email', get_the_ID(), '');
?>

<article class="team-card">
    <?php if (has_post_thumbnail()): ?>
        <?php the_post_thumbnail('medium', array('alt' => esc_attr(get_the_title()))); ?>
    <?php else: ?>
        <img src="<?php echo esc_url(PE_THEME_URI . '/assets/img/agent-placeholder.jpg'); ?>"
            alt="<?php echo esc_attr(get_the_title()); ?>">
    <?php endif; ?>

    <div>
        <h3>
            <?php the_title(); ?>
        </h3>
        <p>
            <?php echo esc_html($role); ?>
        </p>

        <?php if ($email): ?>
            <a href="mailto:<?php echo esc_attr($email); ?>">
                <?php echo esc_html($email); ?>
            </a>
        <?php endif; ?>
    </div>
</article>