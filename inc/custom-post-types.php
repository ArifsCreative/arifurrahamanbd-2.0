<?php
// Register Portfolio Custom Post Type
function register_portfolio_post_type() {
    $labels = array(
        'name' => __('Portfolio', 'personal-theme'),
        'singular_name' => __('Portfolio Item', 'personal-theme'),
        'menu_name' => __('Portfolio', 'personal-theme'),
        'add_new' => __('Add New', 'personal-theme'),
        'add_new_item' => __('Add New Portfolio Item', 'personal-theme'),
        'edit_item' => __('Edit Portfolio Item', 'personal-theme'),
        'new_item' => __('New Portfolio Item', 'personal-theme'),
    );
    
    $args = array(
        'labels' => $labels,
        'public' => true,
        'has_archive' => true,
        'menu_icon' => 'dashicons-portfolio',
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'),
        'rewrite' => array('slug' => 'portfolio'),
        'show_in_rest' => true,
    );
    
    register_post_type('portfolio', $args);
    
    // Register Portfolio Categories
    register_taxonomy('portfolio_category', 'portfolio', array(
        'label' => __('Categories', 'personal-theme'),
        'hierarchical' => true,
        'show_in_rest' => true,
    ));
}
add_action('init', 'register_portfolio_post_type');
?>