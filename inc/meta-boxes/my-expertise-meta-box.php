<?php

add_action('add_meta_boxes', 'myexp_add_meta_box');
function myexp_add_meta_box() {
    add_meta_box(
        'myexp_meta_box',
        'My Expertise Content',
        'myexp_meta_box_html',
        'page',
        'normal',
        'high'
    );
}

function myexp_meta_box_html($post) {
    wp_nonce_field('myexp_save_meta_box', 'myexp_meta_box_nonce');

    $template = get_page_template_slug($post->ID);

    function myexp_field_value($post_id, $key) {
        return get_post_meta($post_id, $key, true);
    }

    $hero_image_id  = myexp_field_value($post->ID, '_myexp_hero_image_id');
    $hero_image_url = $hero_image_id ? wp_get_attachment_image_url($hero_image_id, 'thumbnail') : '';

    ?>
    <style>
        .myexp-box {
            border: 1px solid #ddd;
            background: #fff;
            padding: 15px;
            margin-bottom: 15px;
        }
        .myexp-box h3 {
            margin-top: 0;
        }
        .myexp-box input[type="text"],
        .myexp-box textarea {
            width: 100%;
        }
        .myexp-preview img {
            max-width: 140px;
            height: auto;
            display: block;
            margin-top: 10px;
        }
        .myexp-template-note {
            padding: 10px 12px;
            background: #fff8e5;
            border: 1px solid #e7d7a5;
            margin-bottom: 15px;
        }
        .myexp-tags-wrapper label {
            font-weight: 600;
        }
        .myexp-tag-item {
            display: flex;
            gap: 8px;
            align-items: center;
            margin: 8px 0;
        }
        .myexp-tag-item input[type="text"] {
            flex: 1;
        }
        .myexp-add-tag {
            margin-top: 5px !important;
        }
    </style>

    <?php if ($template !== 'page-templates/page-my-expertise.php') : ?>
        <div class="myexp-template-note">
            This content box is made for the <strong>My Expertise</strong> page template.
            Select template: <strong>My Expertise</strong>.
        </div>
    <?php endif; ?>

    <div class="myexp-box">
        <h3>Top Content</h3>
        <p>
            <label>Label</label><br>
            <input type="text" name="myexp_label" value="<?php echo esc_attr(myexp_field_value($post->ID, '_myexp_label')); ?>">
        </p>
        <p>
            <label>Title</label><br>
            <textarea name="myexp_title" rows="3"><?php echo esc_textarea(myexp_field_value($post->ID, '_myexp_title')); ?></textarea>
        </p>
        <p>
            <label>Description</label><br>
            <textarea name="myexp_description" rows="4"><?php echo esc_textarea(myexp_field_value($post->ID, '_myexp_description')); ?></textarea>
        </p>

        <input type="hidden" id="myexp_hero_image_id" name="myexp_hero_image_id" value="<?php echo esc_attr($hero_image_id); ?>">

        <p>
            <button type="button" class="button" id="myexp_upload_image_button">Select Hero Image</button>
            <button type="button" class="button" id="myexp_remove_image_button">Remove Image</button>
        </p>

        <div class="myexp-preview" id="myexp_image_preview">
            <?php if ($hero_image_url) : ?>
                <img src="<?php echo esc_url($hero_image_url); ?>" alt="">
            <?php endif; ?>
        </div>
    </div>

    <?php for ($i = 1; $i <= 4; $i++) : ?>
        <div class="myexp-box">
            <h3>Card <?php echo $i; ?></h3>
            <p>
                <label>Icon</label><br>
                <input type="text" name="myexp_card_<?php echo $i; ?>_icon" value="<?php echo esc_attr(myexp_field_value($post->ID, "_myexp_card_{$i}_icon")); ?>">
            </p>
            <p>
                <label>Title</label><br>
                <input type="text" name="myexp_card_<?php echo $i; ?>_title" value="<?php echo esc_attr(myexp_field_value($post->ID, "_myexp_card_{$i}_title")); ?>">
            </p>
            <p>
                <label>Description</label><br>
                <textarea name="myexp_card_<?php echo $i; ?>_desc" rows="3"><?php echo esc_textarea(myexp_field_value($post->ID, "_myexp_card_{$i}_desc")); ?></textarea>
            </p>
            <?php
            $tags = myexp_field_value($post->ID, "_myexp_card_{$i}_tags");

            // Backward compatibility: if old Tag 1/2/3 values exist, show them in the new dynamic tag system.
            if (!is_array($tags) || empty($tags)) {
                $tags = [];
                for ($t = 1; $t <= 3; $t++) {
                    $old_tag = myexp_field_value($post->ID, "_myexp_card_{$i}_tag{$t}");
                    if (!empty($old_tag)) {
                        $tags[] = $old_tag;
                    }
                }
            }

            $tags = is_array($tags) ? $tags : [];
            ?>

            <div class="myexp-tags-wrapper" data-card="<?php echo esc_attr($i); ?>">
                <label>Tags</label>

                <div class="myexp-tags-list">
                    <?php if (!empty($tags)) : ?>
                        <?php foreach ($tags as $tag) : ?>
                            <p class="myexp-tag-item">
                                <input type="text"
                                       name="myexp_card_<?php echo esc_attr($i); ?>_tags[]"
                                       value="<?php echo esc_attr($tag); ?>">
                                <button type="button" class="button myexp-remove-tag">Remove</button>
                            </p>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <p class="myexp-tag-item">
                            <input type="text"
                                   name="myexp_card_<?php echo esc_attr($i); ?>_tags[]"
                                   value="">
                            <button type="button" class="button myexp-remove-tag">Remove</button>
                        </p>
                    <?php endif; ?>
                </div>

                <button type="button" class="button myexp-add-tag">+ Add Tag</button>
            </div>
        </div>
    <?php endfor; ?>

    <div class="myexp-box">
        <h3>Bottom Strip</h3>
        <p>
            <label>Projects Number</label><br>
            <input type="text" name="myexp_bottom_projects" value="<?php echo esc_attr(myexp_field_value($post->ID, '_myexp_bottom_projects')); ?>">
        </p>
        <p>
            <label>Bottom Text 1</label><br>
            <input type="text" name="myexp_bottom_text_1" value="<?php echo esc_attr(myexp_field_value($post->ID, '_myexp_bottom_text_1')); ?>">
        </p>
        <p>
            <label>Bottom Text 2</label><br>
            <input type="text" name="myexp_bottom_text_2" value="<?php echo esc_attr(myexp_field_value($post->ID, '_myexp_bottom_text_2')); ?>">
        </p>
        <p>
            <label>Bottom Text 3</label><br>
            <input type="text" name="myexp_bottom_text_3" value="<?php echo esc_attr(myexp_field_value($post->ID, '_myexp_bottom_text_3')); ?>">
        </p>
    </div>

    <script>
        jQuery(document).ready(function ($) {
            $(document).on('click', '.myexp-add-tag', function () {
                const wrapper = $(this).closest('.myexp-tags-wrapper');
                const card = wrapper.data('card');

                const field = `
                    <p class="myexp-tag-item">
                        <input type="text" name="myexp_card_${card}_tags[]" value="">
                        <button type="button" class="button myexp-remove-tag">Remove</button>
                    </p>
                `;

                wrapper.find('.myexp-tags-list').append(field);
            });

            $(document).on('click', '.myexp-remove-tag', function () {
                const list = $(this).closest('.myexp-tags-list');
                $(this).closest('.myexp-tag-item').remove();

                if (list.find('.myexp-tag-item').length === 0) {
                    const wrapper = list.closest('.myexp-tags-wrapper');
                    const card = wrapper.data('card');

                    list.append(`
                        <p class="myexp-tag-item">
                            <input type="text" name="myexp_card_${card}_tags[]" value="">
                            <button type="button" class="button myexp-remove-tag">Remove</button>
                        </p>
                    `);
                }
            });
        });
    </script>
    <?php
}

add_action('save_post', 'myexp_save_meta_box_data');
function myexp_save_meta_box_data($post_id) {
    if (!isset($_POST['myexp_meta_box_nonce'])) {
        return;
    }

    if (!wp_verify_nonce($_POST['myexp_meta_box_nonce'], 'myexp_save_meta_box')) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    if (get_post_type($post_id) !== 'page') {
        return;
    }

    $fields = [
        '_myexp_label' => 'myexp_label',
        '_myexp_title' => 'myexp_title',
        '_myexp_description' => 'myexp_description',
        '_myexp_hero_image_id' => 'myexp_hero_image_id',
        '_myexp_bottom_projects' => 'myexp_bottom_projects',
        '_myexp_bottom_text_1' => 'myexp_bottom_text_1',
        '_myexp_bottom_text_2' => 'myexp_bottom_text_2',
        '_myexp_bottom_text_3' => 'myexp_bottom_text_3',
    ];

    for ($i = 1; $i <= 4; $i++) {
        $fields["_myexp_card_{$i}_icon"]  = "myexp_card_{$i}_icon";
        $fields["_myexp_card_{$i}_title"] = "myexp_card_{$i}_title";
        $fields["_myexp_card_{$i}_desc"]  = "myexp_card_{$i}_desc";
    }

    foreach ($fields as $meta_key => $form_key) {
        if (isset($_POST[$form_key])) {
            update_post_meta($post_id, $meta_key, sanitize_text_field($_POST[$form_key]));
        }
    }

    for ($i = 1; $i <= 4; $i++) {
        $tag_form_key = "myexp_card_{$i}_tags";
        $tag_meta_key = "_myexp_card_{$i}_tags";

        if (isset($_POST[$tag_form_key]) && is_array($_POST[$tag_form_key])) {
            $tags = array_map('sanitize_text_field', wp_unslash($_POST[$tag_form_key]));
            $tags = array_values(array_filter($tags));

            if (!empty($tags)) {
                update_post_meta($post_id, $tag_meta_key, $tags);
            } else {
                delete_post_meta($post_id, $tag_meta_key);
            }
        } else {
            delete_post_meta($post_id, $tag_meta_key);
        }
    }
}

add_action('admin_enqueue_scripts', 'myexp_admin_scripts');
function myexp_admin_scripts($hook) {
    global $post;

    if (($hook === 'post.php' || $hook === 'post-new.php') && isset($post) && $post->post_type === 'page') {
        wp_enqueue_media();
        wp_enqueue_script(
            'myexp-admin-script',
            get_template_directory_uri() . '/assets/js/my-expertise-admin.js',
            ['jquery'],
            '1.0.0',
            true
        );
    }
}