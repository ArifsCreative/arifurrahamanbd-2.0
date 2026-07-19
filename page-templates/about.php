<?php

/**
 * Template Name: About Page
 */
get_header();
?>

<?php while (have_posts()) : the_post(); ?>

    <section class="about-page">
        <div class="about-container">

            <div class="about-photo-side">
                <div class="about-photo-card">
                    <?php
                    $profile_image = get_theme_mod('profile_image');

                    if (is_numeric($profile_image)) {
                        $profile_image = wp_get_attachment_image_url($profile_image, 'full');
                    }

                    if ($profile_image) : ?>
                        <img src="<?php echo esc_url($profile_image); ?>" alt="<?php the_title_attribute(); ?>">
                    <?php else : ?>
                        <div class="about-placeholder">AR</div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="about-content-side">
                <span class="about-label">About Me</span>
                <h1>
                    <?php echo esc_html(
                        get_theme_mod(
                            'about_heading',
                            'Hi, I’m Arifur Rahaman'
                        )
                    ); ?>
                </h1>

                <div class="about-text">
                    <?php the_content(); ?>
                </div>

                <div class="about-actions">
                    <a href="<?php echo esc_url(home_url('/my-expertise/')); ?>" class="about-btn primary">
                        View My Expertise
                    </a>

                    <a href="<?php echo esc_url(home_url('/about/')); ?>" class="about-btn secondary">
                        Contact Me
                    </a>
                </div>
            </div>

        </div>
    </section>

<?php endwhile; ?>

<?php get_footer(); ?>