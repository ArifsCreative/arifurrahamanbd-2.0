<?php
/**
 * Blog Section Template
 */
$blog_args = array(
    'post_type' => 'post',
    'posts_per_page' => 3,
    'post_status' => 'publish',
    'ignore_sticky_posts' => 1,
);
$blog_query = new WP_Query($blog_args);
?>

<!-- Blog Section Start -->
<section id="latest" class="blog-section">
    <div class="container">
        <!-- Section Header -->
        <div class="section-header">
            <span class="section-subtitle"><?php echo esc_html(get_theme_mod('blog_subtitle', 'Latest Updates')); ?></span>
            <h2 class="section-title"><?php echo esc_html(get_theme_mod('blog_title', 'From The Blog')); ?></h2>
            <p class="section-description">
                <?php echo esc_html(get_theme_mod('blog_description', 'Thoughts, tutorials, and insights from my journey')); ?>
            </p>
        </div>

        <?php if ($blog_query->have_posts()) : ?>
        <!-- Blog Grid -->
        <div class="blog-grid">
            <?php while ($blog_query->have_posts()) : $blog_query->the_post(); 
                $post_id = get_the_ID();
                $thumbnail_url = get_the_post_thumbnail_url($post_id, 'blog-large');
                $categories = get_the_category();
                $author_id = get_the_author_meta('ID');
                $author_avatar = get_avatar_url($author_id, array('size' => 96));
            ?>
            
            <article class="blog-card">
                <!-- Blog Image -->
                <div class="blog-image">
                    <a href="<?php the_permalink(); ?>" class="blog-image-link">
                        <?php if ($thumbnail_url) : ?>
                            <img src="<?php echo esc_url($thumbnail_url); ?>" 
                                 alt="<?php the_title_attribute(); ?>"
                                 class="blog-thumbnail">
                        <?php else : ?>
                            <div class="blog-placeholder">
                                <svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                    <polyline points="14 2 14 8 20 8"/>
                                    <line x1="16" y1="13" x2="8" y2="13"/>
                                    <line x1="16" y1="17" x2="8" y2="17"/>
                                    <polyline points="10 9 9 9 8 9"/>
                                </svg>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($categories) : ?>
                        <div class="blog-category-badge">
                            <?php echo esc_html($categories[0]->name); ?>
                        </div>
                        <?php endif; ?>
                    </a>
                </div>
                
                <!-- Blog Content -->
                <div class="blog-content">
                    <!-- Blog Meta -->
                    <div class="blog-meta">
                        <div class="blog-author">
                            <?php if ($author_avatar) : ?>
                            <img src="<?php echo esc_url($author_avatar); ?>" 
                                 alt="<?php echo esc_attr(get_the_author()); ?>"
                                 class="author-avatar">
                            <?php endif; ?>
                            <span class="author-name"><?php the_author(); ?></span>
                        </div>
                        
                        <span class="blog-date">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                                <line x1="16" y1="2" x2="16" y2="6"/>
                                <line x1="8" y1="2" x2="8" y2="6"/>
                                <line x1="3" y1="10" x2="21" y2="10"/>
                            </svg>
                            <?php echo get_the_date('M j, Y'); ?>
                        </span>
                        
                        <span class="blog-reading-time">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <circle cx="12" cy="12" r="10"/>
                                <polyline points="12 6 12 12 16 14"/>
                            </svg>
                            <?php echo personal_theme_reading_time(); ?> min read
                        </span>
                    </div>
                    
                    <!-- Blog Title -->
                    <h3 class="blog-title">
                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                    </h3>
                    
                    <!-- Blog Excerpt -->
                    <div class="blog-excerpt">
                        <?php echo wp_trim_words(get_the_excerpt(), 20); ?>
                    </div>
                    
                    <!-- Read More -->
                    <a href="<?php the_permalink(); ?>" class="read-more">
                        Read Article
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <polyline points="9 18 15 12 9 6"/>
                        </svg>
                    </a>
                </div>
            </article>
            
            <?php endwhile; ?>
        </div>

        <!-- View All Button -->
        <div class="view-all-container">
            <a href="<?php echo esc_url(get_permalink(get_option('page_for_posts'))); ?>" class="btn btn-outline">
                View All Articles
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <polyline points="9 18 15 12 9 6"/>
                </svg>
            </a>
        </div>
        <?php else : ?>
            <p class="no-posts">No blog posts found.</p>
        <?php endif; ?>
        
        <?php wp_reset_postdata(); ?>
    </div>
</section>
<!-- Blog Section End -->