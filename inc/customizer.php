<?php

/**
 * Theme Customizer Settings
 */
if (! defined('ABSPATH')) {
  exit;
}

function personal_theme_customize_register($wp_customize)
{

  // Profile Image
  $wp_customize->add_setting('profile_image', array(
    'default' => '',
    'sanitize_callback' => 'esc_url_raw',
  ));

  $wp_customize->add_control(
    new WP_Customize_Image_Control(
      $wp_customize,
      'profile_image',
      array(
        'label' => 'Profile Image',
        'section' => 'title_tagline',
        'settings' => 'profile_image',
      )
    )
  );


  // About Page Settings
$wp_customize->add_section('about_page_settings', array(
    'title'    => __('About Page Settings', 'arifurrahamanbd'),
    'priority' => 35,
));

$wp_customize->add_setting('about_heading', array(
    'default'           => 'Hi, I’m Arifur Rahaman',
    'sanitize_callback' => 'sanitize_text_field',
));

$wp_customize->add_control('about_heading', array(
    'label'   => __('About Heading', 'arifurrahamanbd'),
    'section' => 'about_page_settings',
    'type'    => 'text',
));

  // Header Settings
  $wp_customize->add_section('header_settings', array(
    'title'    => __('Header Settings', 'personal-theme'),
    'priority' => 25,
  )); // ✅ fixed semicolon

  $wp_customize->add_setting('header_enable', array(
    'default'           => true,
    'sanitize_callback' => function ($v) {
      return (bool) $v;
    },
  ));
  $wp_customize->add_control('header_enable', array(
    'label'   => __('Enable Header', 'personal-theme'),
    'section' => 'header_settings',
    'type'    => 'checkbox',
  ));

  // Social URLs (re-using your IDs)
  $wp_customize->add_setting('instagram_url', array(
    'default'           => '#',
    'sanitize_callback' => 'esc_url_raw',
  ));
  $wp_customize->add_control('instagram_url', array(
    'label'   => __('Instagram URL', 'personal-theme'),
    'section' => 'header_settings',
    'type'    => 'url',
  ));

  $wp_customize->add_setting('youtube_url', array(
    'default'           => '#',
    'sanitize_callback' => 'esc_url_raw',
  ));
  $wp_customize->add_control('youtube_url', array(
    'label'   => __('YouTube URL', 'personal-theme'),
    'section' => 'header_settings',
    'type'    => 'url',
  ));

  $wp_customize->add_setting('twitter_url', array(
    'default'           => '#',
    'sanitize_callback' => 'esc_url_raw',
  ));
  $wp_customize->add_control('twitter_url', array(
    'label'   => __('Twitter/X URL', 'personal-theme'),
    'section' => 'header_settings',
    'type'    => 'url',
  ));
}
add_action('customize_register', 'personal_theme_customize_register');


/**
 * HERO SECTION (Panel + Sections)
 */
function personal_theme_hero_customizer($wp_customize)
{

  // Panel
  $wp_customize->add_panel('hero_settings', array(
    'title'    => __('Hero Section', 'personal-theme'),
    'priority' => 30,
  ));

  // Profile Image Section
  $wp_customize->add_section('hero_image', array(
    'title' => __('Profile Image', 'personal-theme'),
    'panel' => 'hero_settings',
  ));

  // ✅ missing section fixed
  $wp_customize->add_section('hero_content', array(
    'title' => __('Hero Content', 'personal-theme'),
    'panel' => 'hero_settings',
  ));

  $wp_customize->add_setting('hero_profile_image', array(
    'default'           => '',
    'sanitize_callback' => 'esc_url_raw',
  ));

  $wp_customize->add_control(
    new WP_Customize_Image_Control($wp_customize, 'hero_profile_image', array(
      'label'    => __('Profile Image', 'personal-theme'),
      'section'  => 'hero_image',
      'settings' => 'hero_profile_image',
    ))
  );

  // Experience Start Year
  $wp_customize->add_setting('experience_start_year', array(
    'default'           => (int) date('Y') - 5,
    'sanitize_callback' => 'absint',
  ));

  $wp_customize->add_control('experience_start_year', array(
    'label'       => __('Experience Start Year', 'personal-theme'),
    'section'     => 'hero_content', // ✅ now exists
    'type'        => 'number',
    'input_attrs' => array(
      'min'  => 1990,
      'max'  => (int) date('Y'),
      'step' => 1,
    ),
  ));
}
add_action('customize_register', 'personal_theme_hero_customizer');

/**
 * BLOG SECTION
 */
function personal_theme_blog_customizer($wp_customize)
{

  $wp_customize->add_section('blog_section', array(
    'title'    => __('Blog Section', 'personal-theme'),
    'priority' => 40,
  ));

  $wp_customize->add_setting('blog_subtitle', array(
    'default'           => __('Latest Updates', 'personal-theme'),
    'sanitize_callback' => 'sanitize_text_field',
  ));
  $wp_customize->add_control('blog_subtitle', array(
    'label'   => __('Blog Subtitle', 'personal-theme'),
    'section' => 'blog_section',
    'type'    => 'text',
  ));

  $wp_customize->add_setting('blog_title', array(
    'default'           => __('From The Blog', 'personal-theme'),
    'sanitize_callback' => 'sanitize_text_field',
  ));
  $wp_customize->add_control('blog_title', array(
    'label'   => __('Blog Title', 'personal-theme'),
    'section' => 'blog_section',
    'type'    => 'text',
  ));

  $wp_customize->add_setting('blog_description', array(
    'default'           => __('Thoughts, tutorials, and insights from my journey', 'personal-theme'),
    'sanitize_callback' => 'sanitize_textarea_field',
  ));
  $wp_customize->add_control('blog_description', array(
    'label'   => __('Blog Description', 'personal-theme'),
    'section' => 'blog_section',
    'type'    => 'textarea',
  ));
}
add_action('customize_register', 'personal_theme_blog_customizer');


/**
 * PORTFOLIO SECTION (this is what you were missing)
 */
function personal_theme_portfolio_customizer($wp_customize)
{

  $wp_customize->add_section('portfolio_section', array(
    'title'    => __('Portfolio Section', 'personal-theme'),
    'priority' => 45,
  ));

  $wp_customize->add_setting('portfolio_subtitle', array(
    'default'           => __('My Work', 'personal-theme'),
    'sanitize_callback' => 'sanitize_text_field',
  ));
  $wp_customize->add_control('portfolio_subtitle', array(
    'label'   => __('Portfolio Subtitle', 'personal-theme'),
    'section' => 'portfolio_section',
    'type'    => 'text',
  ));

  $wp_customize->add_setting('portfolio_title', array(
    'default'           => __('Featured Projects', 'personal-theme'),
    'sanitize_callback' => 'sanitize_text_field',
  ));
  $wp_customize->add_control('portfolio_title', array(
    'label'   => __('Portfolio Title', 'personal-theme'),
    'section' => 'portfolio_section',
    'type'    => 'text',
  ));

  $wp_customize->add_setting('portfolio_description', array(
    'default'           => __('A selection of my recent projects and case studies', 'personal-theme'),
    'sanitize_callback' => 'sanitize_textarea_field',
  ));
  $wp_customize->add_control('portfolio_description', array(
    'label'   => __('Portfolio Description', 'personal-theme'),
    'section' => 'portfolio_section',
    'type'    => 'textarea',
  ));
}
add_action('customize_register', 'personal_theme_portfolio_customizer');


/**
 * FOOTER SETTINGS
 */
function personal_theme_footer_customizer($wp_customize)
{

  $wp_customize->add_section('footer_section', array(
    'title'    => __('Footer Settings', 'personal-theme'),
    'priority' => 50,
  ));

  $wp_customize->add_setting('footer_description', array(
    'default'           => __('A passionate web developer & designer creating beautiful digital experiences', 'personal-theme'),
    'sanitize_callback' => 'sanitize_textarea_field',
  ));
  $wp_customize->add_control('footer_description', array(
    'label'   => __('Footer Description', 'personal-theme'),
    'section' => 'footer_section',
    'type'    => 'textarea',
  ));

  $wp_customize->add_setting('contact_email', array(
    'default'           => '',
    'sanitize_callback' => 'sanitize_email',
  ));
  $wp_customize->add_control('contact_email', array(
    'label'   => __('Contact Email', 'personal-theme'),
    'section' => 'footer_section',
    'type'    => 'email',
  ));

  $wp_customize->add_setting('contact_phone', array(
    'default'           => '',
    'sanitize_callback' => 'sanitize_text_field',
  ));
  $wp_customize->add_control('contact_phone', array(
    'label'   => __('Contact Phone', 'personal-theme'),
    'section' => 'footer_section',
    'type'    => 'text',
  ));

  $wp_customize->add_setting('contact_location', array(
    'default'           => '',
    'sanitize_callback' => 'sanitize_text_field',
  ));
  $wp_customize->add_control('contact_location', array(
    'label'   => __('Location', 'personal-theme'),
    'section' => 'footer_section',
    'type'    => 'text',
  ));

  $wp_customize->add_setting('footer_copyright', array(
    'default'           => __('All rights reserved.', 'personal-theme'),
    'sanitize_callback' => 'sanitize_text_field',
  ));
  $wp_customize->add_control('footer_copyright', array(
    'label'   => __('Copyright Text', 'personal-theme'),
    'section' => 'footer_section',
    'type'    => 'text',
  ));
}
add_action('customize_register', 'personal_theme_footer_customizer');


/**
 * BLOGGER HERO (optional section you had)
 */
function personal_theme_blogger_customizer($wp_customize)
{

  $wp_customize->add_section('blogger_hero', array(
    'title'    => __('Blogger Hero', 'personal-theme'),
    'priority' => 25,
  ));

  $wp_customize->add_setting('blogger_name', array(
    'default'           => get_bloginfo('name'),
    'sanitize_callback' => 'sanitize_text_field',
  ));
  $wp_customize->add_control('blogger_name', array(
    'label'   => __('Your Name', 'personal-theme'),
    'section' => 'blogger_hero',
    'type'    => 'text',
  ));

  $wp_customize->add_setting('blogger_tagline', array(
    'default'           => __('Sharing thoughts on technology, lifestyle, and creative living', 'personal-theme'),
    'sanitize_callback' => 'sanitize_textarea_field',
  ));
  $wp_customize->add_control('blogger_tagline', array(
    'label'   => __('Tagline', 'personal-theme'),
    'section' => 'blogger_hero',
    'type'    => 'textarea',
  ));

  // Blogger Profile Image
  $wp_customize->add_setting('blogger_profile_image', array(
    'default'           => '',
    'sanitize_callback' => 'esc_url_raw',
  ));
  $wp_customize->add_control(
    new WP_Customize_Image_Control($wp_customize, 'blogger_profile_image', array(
      'label'       => __('Profile Image', 'personal-theme'),
      'section'     => 'blogger_hero',
      'settings'    => 'blogger_profile_image',
      'description' => __('Upload your blogger profile picture (Recommended: 500x500px or larger)', 'personal-theme'),
    ))
  );

  // Social Links
  $wp_customize->add_setting('instagram_url', array(
    'default'           => '#',
    'sanitize_callback' => 'esc_url_raw',
  ));
  $wp_customize->add_control('instagram_url', array(
    'label'   => __('Instagram URL', 'personal-theme'),
    'section' => 'header_settings',   // ✅ changed
    'type'    => 'url',
  ));

  $wp_customize->add_setting('youtube_url', array(
    'default'           => '#',
    'sanitize_callback' => 'esc_url_raw',
  ));
  $wp_customize->add_control('youtube_url', array(
    'label'   => __('YouTube URL', 'personal-theme'),
    'section' => 'header_settings',   // ✅ changed
    'type'    => 'url',
  ));


  // Stats
  $wp_customize->add_setting('subscriber_count', array(
    'default'           => 2500,
    'sanitize_callback' => 'absint',
  ));
  $wp_customize->add_control('subscriber_count', array(
    'label'   => __('Subscriber Count', 'personal-theme'),
    'section' => 'blogger_hero',
    'type'    => 'number',
  ));

  $wp_customize->add_setting('follower_count', array(
    'default'           => 15000,
    'sanitize_callback' => 'absint',
  ));
  $wp_customize->add_control('follower_count', array(
    'label'   => __('Social Follower Count', 'personal-theme'),
    'section' => 'blogger_hero',
    'type'    => 'number',
  ));

  $wp_customize->add_setting('post_count', array(
    'default'           => 150,
    'sanitize_callback' => 'absint',
  ));
  $wp_customize->add_control('post_count', array(
    'label'   => __('Articles', 'personal-theme'),
    'section' => 'blogger_hero',
    'type'    => 'number',
  ));
}

add_action('customize_register', 'personal_theme_blogger_customizer');


function arifur_certificates_customizer($wp_customize)
{

  // Section
  $wp_customize->add_section('arifur_certificates_section', [
    'title'       => __('Certificates', 'arifur'),
    'priority'    => 35,
    'description' => __('Manage the certificates section shown after the hero area.', 'arifur'),
  ]);

  // Enable
  $wp_customize->add_setting('certificates_enable', [
    'default'           => true,
    'sanitize_callback' => 'wp_validate_boolean',
  ]);
  $wp_customize->add_control('certificates_enable', [
    'type'    => 'checkbox',
    'section' => 'arifur_certificates_section',
    'label'   => __('Enable Certificates Section', 'arifur'),
  ]);

  // Title
  $wp_customize->add_setting('certificates_title', [
    'default'           => 'My Certificates',
    'sanitize_callback' => 'sanitize_text_field',
  ]);
  $wp_customize->add_control('certificates_title', [
    'type'    => 'text',
    'section' => 'arifur_certificates_section',
    'label'   => __('Section Title', 'arifur'),
  ]);

  // Subtitle
  $wp_customize->add_setting('certificates_subtitle', [
    'default'           => 'Credentials & achievements I’ve earned',
    'sanitize_callback' => 'sanitize_text_field',
  ]);
  $wp_customize->add_control('certificates_subtitle', [
    'type'    => 'text',
    'section' => 'arifur_certificates_section',
    'label'   => __('Section Subtitle', 'arifur'),
  ]);

  // Count
  $wp_customize->add_setting('certificates_count', [
    'default'           => 6,
    'sanitize_callback' => function ($v) {
      $v = absint($v);
      if ($v < 1) $v = 1;
      if ($v > 12) $v = 12;
      return $v;
    },
  ]);
  $wp_customize->add_control('certificates_count', [
    'type'        => 'number',
    'section'     => 'arifur_certificates_section',
    'label'       => __('How many certificates', 'arifur'),
    'input_attrs' => ['min' => 1, 'max' => 12, 'step' => 1],
  ]);

  // Items (fixed max 12, show based on count)
  for ($i = 1; $i <= 12; $i++) {

    $wp_customize->add_setting("certificate_{$i}_title", [
      'default'           => '',
      'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control("certificate_{$i}_title", [
      'type'    => 'text',
      'section' => 'arifur_certificates_section',
      'label'   => sprintf(__('Certificate %d Title', 'arifur'), $i),
      'active_callback' => function () use ($i) {
        return (int) get_theme_mod('certificates_count', 6) >= $i;
      }
    ]);

    $wp_customize->add_setting("certificate_{$i}_issuer", [
      'default'           => '',
      'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control("certificate_{$i}_issuer", [
      'type'    => 'text',
      'section' => 'arifur_certificates_section',
      'label'   => sprintf(__('Certificate %d Issuer', 'arifur'), $i),
      'active_callback' => function () use ($i) {
        return (int) get_theme_mod('certificates_count', 6) >= $i;
      }
    ]);

    $wp_customize->add_setting("certificate_{$i}_date", [
      'default'           => '',
      'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control("certificate_{$i}_date", [
      'type'    => 'text',
      'section' => 'arifur_certificates_section',
      'label'   => sprintf(__('Certificate %d Date (e.g. 2025)', 'arifur'), $i),
      'active_callback' => function () use ($i) {
        return (int) get_theme_mod('certificates_count', 6) >= $i;
      }
    ]);

    $wp_customize->add_setting("certificate_{$i}_url", [
      'default'           => '',
      'sanitize_callback' => 'esc_url_raw',
    ]);
    $wp_customize->add_control("certificate_{$i}_url", [
      'type'    => 'url',
      'section' => 'arifur_certificates_section',
      'label'   => sprintf(__('Certificate %d Credential URL', 'arifur'), $i),
      'active_callback' => function () use ($i) {
        return (int) get_theme_mod('certificates_count', 6) >= $i;
      }
    ]);

    // Image (uses built-in WP image control)
    $wp_customize->add_setting("certificate_{$i}_image", [
      'default'           => '',
      'sanitize_callback' => 'esc_url_raw',
    ]);
    $wp_customize->add_control(new WP_Customize_Image_Control(
      $wp_customize,
      "certificate_{$i}_image",
      [
        'label'   => sprintf(__('Certificate %d Image', 'arifur'), $i),
        'section' => 'arifur_certificates_section',
        'active_callback' => function () use ($i) {
          return (int) get_theme_mod('certificates_count', 6) >= $i;
        }
      ]
    ));
  }
}

add_action('customize_register', 'arifur_certificates_customizer');
