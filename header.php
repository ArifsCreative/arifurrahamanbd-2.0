<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- Header Start -->
<header id="masthead" class="site-header">

    <!-- Top Navigation Bar (Same on all pages) -->
    <div class="blogger-navbar">
        <div class="container">
            <div class="navbar-inner">

                <!-- Logo -->
                <div class="navbar-logo">
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="logo-link">
                        <?php if (has_custom_logo()) : ?>
                            <?php the_custom_logo(); ?>
                        <?php else : ?>
                            <span class="logo-text"><?php bloginfo('name'); ?></span>
                        <?php endif; ?>
                    </a>
                </div>

                <!-- Main Navigation Menu -->
                <nav class="navbar-menu" aria-label="<?php esc_attr_e('Primary Menu', 'personal-theme'); ?>">
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'primary',
                        'menu_class'     => 'blogger-menu',
                        'container'      => false,
                        'fallback_cb'    => 'personal_theme_default_menu',
                    ));
                    ?>
                </nav>

<?php get_template_part('template-parts/social-icons'); ?>


                    <!-- Search Button -->
<a href="<?php echo esc_url(home_url('/?s=')); ?>" 
   class="navbar-search"
   aria-label="<?php esc_attr_e('Search', 'personal-theme'); ?>">

    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <circle cx="11" cy="11" r="8"/>
        <path d="m21 21-4.35-4.35"/>
    </svg>

</a>

                </div>

                <!-- Mobile Menu Toggle -->
                <button class="mobile-toggle" aria-label="<?php esc_attr_e('Menu', 'personal-theme'); ?>" aria-expanded="false">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>

            </div>
        </div>
    </div>

    <!-- Mobile Menu Panel (same on all pages) -->
    <div class="mobile-menu-panel" aria-hidden="true">
        <div class="mobile-menu-header">
            <button class="mobile-close" aria-label="<?php esc_attr_e('Close', 'personal-theme'); ?>">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path d="M18 6 6 18"/>
                    <path d="m6 6 12 12"/>
                </svg>
            </button>
        </div>

        <div class="mobile-menu-content">
            <?php
            wp_nav_menu(array(
                'theme_location' => 'primary',
                'menu_class'     => 'mobile-blogger-menu',
                'container'      => false,
            ));
            ?>

            <?php get_template_part('template-parts/social-icons'); ?>

        </div>
    </div>


</header>
<!-- Header End -->
