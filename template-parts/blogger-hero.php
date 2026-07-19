<!-- Blogger Hero Section -->
<section class="blogger-hero-section">

    <!-- Hero Content -->
    <div class="container">
        <div class="blogger-hero-content">
            <!-- Left Column: Text & Stats -->
            <div class="blogger-hero-text">
                <!-- Category Badge -->
                <div class="category-badge">
                    <span class="badge-icon">✍️</span>
                    <span class="badge-text">Lifestyle & Tech Blogger</span>
                </div>

                <!-- Main Title -->
                <h1 class="blogger-title">
                    <span class="title-line">Hello, I'm</span>
                    <span class="title-name"><?php echo esc_html(get_theme_mod('blogger_name', get_bloginfo('name'))); ?></span>
                </h1>

                <!-- Tagline -->
                <p class="blogger-tagline">
                    <?php echo esc_html(get_theme_mod('blogger_tagline', 'Sharing thoughts on technology, lifestyle, and creative living')); ?>
                </p>

                <!-- Featured Categories -->
                <div class="featured-categories">
                    <span class="categories-label">Featured Topics:</span>

                    <div class="categories-list">
                        <?php
                        $categories = get_categories(array(
                            'orderby' => 'count',
                            'order'   => 'DESC',
                            'number'  => 5,
                        ));

                        foreach ($categories as $category) :
                        ?>
                            <a href="<?php echo esc_url(get_category_link($category->term_id)); ?>" class="category-tag">
                                <?php echo esc_html($category->name); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- CTA Buttons -->
                <div class="blogger-cta">
                    <?php
                    $posts_page_id = (int) get_option('page_for_posts');
                    $blog_url = $posts_page_id ? get_permalink($posts_page_id) : get_post_type_archive_link('post');
                    if (!$blog_url) { $blog_url = home_url('/'); }
                    ?>
                    <a href="<?php echo esc_url($blog_url); ?>" class="cta-btn primary">
                        <span class="btn-icon">📚</span>
                        <span class="btn-text">Read My Blog</span>
                    </a>

<a href="<?php echo esc_url( home_url('/about/') ); ?>" class="cta-btn secondary">
    <span class="btn-icon">👋</span>
    <span class="btn-text">About Me</span>
</a>
                </div>
            </div>

            <!-- Right Column: Profile Picture -->
            <div class="blogger-hero-image">
                <div class="profile-frame">
                    <!-- Main Profile Picture -->
                    <div class="main-profile">
                        <?php
                        $profile_image = get_theme_mod('hero_profile_image');
                        if ($profile_image) : ?>
                            <img src="<?php echo esc_url($profile_image); ?>"
                                 alt="<?php echo esc_attr(get_bloginfo('name')); ?>"
                                 class="profile-pic">
                        <?php else : ?>
                            <div class="profile-placeholder">
                                <svg width="100" height="100" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <circle cx="12" cy="7" r="4"/>
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                </svg>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Floating Elements -->
<div class="floating-badge badge-1">
    <div class="badge-content">
        <span class="badge-icon">✍️</span>
        <span class="badge-text">From Arifur</span>
    </div>
</div>

<div class="floating-badge badge-2">
    <div class="badge-content">
        <span class="badge-icon">💻</span>
        <span class="badge-text">Tech Explorer</span>
    </div>
</div>

                    <!-- Recent Posts Preview -->
                    <div class="recent-posts-preview">
                        <h4 class="preview-title">Latest Stories</h4>
                        <div class="preview-list">
                            <?php
                            $recent_posts = wp_get_recent_posts(array(
                                'numberposts' => 3,
                                'post_status' => 'publish'
                            ));

                            foreach ($recent_posts as $rp) : ?>
                                <a href="<?php echo esc_url(get_permalink($rp['ID'])); ?>" class="preview-item">
                                    <span class="post-title"><?php echo esc_html($rp['post_title']); ?></span>
                                    <span class="post-date"><?php echo esc_html(get_the_date('M j', $rp['ID'])); ?></span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Navigation & Search -->
    <div class="hero-bottom-nav">
        <div class="container">
            <!-- Quick Links -->
            <div class="quick-links">
                <a href="#latest" class="quick-link active">
                    <span class="link-icon">📝</span>
                    <span class="link-text">Latest Posts</span>
                </a>
                <a href="#popular" class="quick-link">
                    <span class="link-icon">🔥</span>
                    <span class="link-text">Popular</span>
                </a>
                <a href="#categories" class="quick-link">
                    <span class="link-icon">📂</span>
                    <span class="link-text">Categories</span>
                </a>
                <a href="#newsletter" class="quick-link">
                    <span class="link-icon">✉️</span>
                    <span class="link-text">Newsletter</span>
                </a>
            </div>

            <!-- Search Bar -->
            <div class="hero-search">
                <form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
                    <input type="search" class="search-field"
                           placeholder="Search articles, topics, guides..."
                           value="<?php echo esc_attr(get_search_query()); ?>"
                           name="s">
                    <button type="submit" class="search-submit" aria-label="Search">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <circle cx="11" cy="11" r="8"/>
                            <path d="m21 21-4.35-4.35"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Mobile Menu Panel -->
    <div class="mobile-menu-panel">
        <div class="mobile-menu-header">
            <button class="mobile-close" aria-label="Close">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path d="M18 6 6 18"/>
                    <path d="m6 6 12 12"/>
                </svg>
            </button>
        </div>
        <div class="mobile-menu-content">
            <?php
            wp_nav_menu(array(
                'theme_location' => 'primary-menu',
                'menu_class'     => 'mobile-blogger-menu',
                'container'      => false,
            ));
            ?>

            <div class="mobile-social">
                <a href="#" class="social-link">Instagram</a>
                <a href="#" class="social-link">YouTube</a>
                <a href="#" class="social-link">Twitter</a>
                <a href="#" class="social-link">Newsletter</a>
            </div>
        </div>
    </div>
</section>
