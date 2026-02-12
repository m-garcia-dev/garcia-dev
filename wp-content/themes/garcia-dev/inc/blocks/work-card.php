<?php

function garcia_dev_render_work_card() {

    $post_id = get_the_ID();
    if (! $post_id) return '';

    $title    = get_the_title($post_id);
    $subtitle = get_post_meta($post_id, '_gd_work_subtitle', true);
    $url      = get_post_meta($post_id, '_gd_work_url', true) ?: get_permalink($post_id);

    ob_start(); ?>
    <a class="work-card" href="<?php echo esc_url($url); ?>" target="_blank" rel="noopener">
        <h3 class="work-card__title"><?php echo esc_html($title); ?></h3>
        <?php if ($subtitle) : ?>
        <p class="work-card__subtitle"><?php echo esc_html($subtitle); ?></p>
        <?php endif; ?>
    </a>
    <?php
    return ob_get_clean();
}
