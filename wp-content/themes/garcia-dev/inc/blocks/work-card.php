<?php

function garcia_dev_render_work_card() {

    $post_id = get_the_ID();
    if (! $post_id) return '';

    $title    = get_the_title($post_id);
    $subtitle = get_post_meta($post_id, '_gd_work_subtitle', true);
    $url      = get_post_meta($post_id, '_gd_work_url', true) ?: get_permalink($post_id);

    ob_start(); ?>
    <div class="gd-anim anim-down">
    <a class="work-card" href="<?php echo esc_url($url); ?>" target="_blank" rel="noopener">
        
        <?php if ( has_post_thumbnail( $post_id ) ) : ?>
            <div class="work-card__image">
                <?php echo get_the_post_thumbnail(
                    $post_id,
                    'work-card-optimized',
                    [
                        'class' => 'work-card__img',
                        'loading' => 'lazy',
                        'sizes'   => '(max-width: 768px) 100vw, 540px'
                    ]
                ); ?>
            </div>
        <?php endif; ?>

        <div class="work-card__description">
            <h3 class="work-card__description__title"><?php echo esc_html($title); ?></h3>
            <?php if ($subtitle) : ?>
            <p class="work-card__description__subtitle"><?php echo esc_html($subtitle); ?></p>
            <?php endif; ?>
        </div>
    </a>
    </div>
    <?php
    return ob_get_clean();
}
