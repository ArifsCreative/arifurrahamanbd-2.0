<?php
// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Get Articles Count
function personal_theme_get_post_count() {
    $count = wp_count_posts('post');
    return isset($count->publish) ? (int) $count->publish : 0;
}

// Get Subscriber Count
function personal_theme_get_subscriber_count() {
    return (int) get_option('personal_subscriber_count', 0);
}


// Get Social Followers Count
function personal_theme_get_social_followers() {
    return get_theme_mod( 'follower_count', 0 );
}
