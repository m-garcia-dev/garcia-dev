<?php

/**
 * Enqueue theme assets
 */
function garcia_dev_enqueue_assets() {

	$asset = include get_theme_file_path( 'build/index.asset.php' );

    wp_enqueue_style(
        'garcia-dev-style',
        get_theme_file_uri( 'build/style-index.css' ),
        [],
        $asset['version']
    );

    wp_enqueue_script(
        'garcia-dev-script',
        get_theme_file_uri( 'build/index.js' ),
        $asset['dependencies'],
        $asset['version'],
        array(
		'in_footer' => true,
		'strategy'  => 'defer',
	)
    );

}
add_action( 'wp_enqueue_scripts', 'garcia_dev_enqueue_assets' );

/**
 * Remove default WordPress front-end assets
 */
function garcia_dev_cleanup_wp_defaults() {

	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );

}
add_action( 'init', 'garcia_dev_cleanup_wp_defaults' );

add_action('after_setup_theme', function () {
    add_image_size( 'work-card-optimized', 540, 540, true );
    add_image_size( 'work-card-retina', 800, 800, true );
});


require get_template_directory() . '/inc/post-types.php';
require get_template_directory() . '/inc/custom-fields.php';
require get_template_directory() . '/inc/custom-blocks.php';
require get_template_directory() . '/inc/animations-helpers.php';