<?php

require_once get_template_directory() . '/inc/blocks/work-card.php';

add_action('init', function () {
    register_block_type('garcia-dev/work-card', [
        'api_version'     => 2,
        'title'           => 'Work Card',
        'category'        => 'widgets',
        'supports'        => [ 'html' => false ],
        'render_callback' => 'garcia_dev_render_work_card',
    ]);
});

add_action('enqueue_block_editor_assets', function () {
    wp_enqueue_script(
        'garcia-dev-work-card-block',
        get_theme_file_uri('/assets/editor/work-card-block.js'),
        [ 'wp-blocks', 'wp-element' ],
        filemtime(get_theme_file_path('/assets/editor/work-card-block.js'))
  );
});