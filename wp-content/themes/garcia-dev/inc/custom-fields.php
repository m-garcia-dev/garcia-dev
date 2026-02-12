<?php
/**
 * Work CPT meta box: Subtitle + External URL
 */

/**
 * Add meta box
 */
add_action('add_meta_boxes', function () {
    add_meta_box(
        'garcia_dev_work_details',
        'Work Options',
        'garcia_dev_render_work_metabox',
        'work',
        'normal',
        'default'
    );
});

function garcia_dev_render_work_metabox($post) {
    wp_nonce_field('garcia_dev_save_work_details', 'garcia_dev_work_details_nonce');

    $subtitle = get_post_meta($post->ID, '_gd_work_subtitle', true);
    $url      = get_post_meta($post->ID, '_gd_work_url', true);
    ?>
    <p>
        <label for="gd_work_subtitle" style="display:block; font-weight:600; margin-bottom:6px;">
            Subtitle
        </label>
        <input
            type="text"
            id="gd_work_subtitle"
            name="gd_work_subtitle"
            value="<?php echo esc_attr($subtitle); ?>"
            style="width:100%;"
            placeholder="Subtitle"
        />
    </p>

    <p style="margin-top:16px;">
        <label for="gd_work_url" style="display:block; font-weight:600; margin-bottom:6px;">
            External URL
        </label>
        <input
            type="url"
            id="gd_work_url"
            name="gd_work_url"
            value="<?php echo esc_url($url); ?>"
            style="width:100%;"
            placeholder="https://example.com"
        />
    </p>
    <?php
}

/**
 * Save meta box fields
 */
add_action('save_post_work', function ($post_id) {

    // Autosave / revision checks
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (wp_is_post_revision($post_id)) return;

    // Nonce check
    if (!isset($_POST['garcia_dev_work_details_nonce']) || !wp_verify_nonce($_POST['garcia_dev_work_details_nonce'], 'garcia_dev_save_work_details')) {
        return;
    }

    // Capability check
    if (!current_user_can('edit_post', $post_id)) return;

    // Save subtitle
    if (isset($_POST['gd_work_subtitle'])) {
        $subtitle = sanitize_text_field(wp_unslash($_POST['gd_work_subtitle']));
        update_post_meta($post_id, '_gd_work_subtitle', $subtitle);
    }

    // Save URL
    if (isset($_POST['gd_work_url'])) {
        $url = esc_url_raw(wp_unslash($_POST['gd_work_url']));
        update_post_meta($post_id, '_gd_work_url', $url);
    }

});
