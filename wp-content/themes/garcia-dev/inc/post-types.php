<?php
/**
 * Register Custom Post Types
 */

function garcia_dev_register_work_cpt() {

    register_post_type('work', [
        'labels' => [
            'name'          => 'Work',
            'singular_name' => 'Work Item',
            'add_new_item'  => 'Add New Work Item',
            'edit_item'     => 'Edit Work Item',
        ],
        'public' => true,
        'menu_icon' => 'dashicons-portfolio',
        'supports' => [
            'title',
            'editor',
            'excerpt',
            'thumbnail',
            'page-attributes'
        ],
        'has_archive'        => false,
        'publicly_queryable' => true,
        'exclude_from_search'=> true,
        'rewrite'            => false,
        'show_in_rest' => true,
    ]);

    register_post_meta('work', '_gd_work_subtitle', [
        'type'         => 'string',
        'single'       => true,
        'show_in_rest' => true,
        'auth_callback'=> function() {
            return current_user_can('edit_posts');
        }
    ]);

    register_post_meta('work', '_gd_work_url', [
        'type'         => 'string',
        'single'       => true,
        'show_in_rest' => true,
        'auth_callback'=> function() {
            return current_user_can('edit_posts');
        }
    ]);

}

add_action('init', 'garcia_dev_register_work_cpt');

/**
 * Force Work single pages to render as 404 
 */
function garcia_dev_force_work_404( $template ) {
    if ( is_singular( 'work' ) ) {
        global $wp_query;
        $wp_query->set_404();
        status_header( 404 );
        nocache_headers(); // Good practice for 404s

        return get_query_template( '404' );
    }
    return $template;
}
add_filter( 'template_include', 'garcia_dev_force_work_404' );