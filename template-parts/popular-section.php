<?php
/**
 * Popular Section
 */

$popular_args = array(
    'post_type'           => 'post',
    'posts_per_page'      => 3,
    'post_status'         => 'publish',
    'ignore_sticky_posts' => 1,
    'orderby'             => 'comment_count',
    'order'               => 'DESC',
);

$popular_query = new WP_Query($popular_args);
?>

<section id="popular" class="popular-section">

    <div class="container">

        <div class="section-header">
            <h2 class="section-title">Popular Posts</h2>
            <p class="section-description">
                Explore the most popular articles from the blog.
            </p>
        </div>

        <?php if ($popular_query->have_posts()) : ?>

            <div class="blog-grid">

                <?php while ($popular_query->have_posts()) : $popular_query->the_post(); ?>

                    <article class="blog-card">

                        <?php if (has_post_thumbnail()) : ?>
                            <div class="blog-image">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail('large'); ?>
                                </a>
                            </div>
                        <?php endif; ?>

                        <div class="blog-content">

                            <h3 class="blog-title">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_title(); ?>
                                </a>
                            </h3>

                            <div class="blog-excerpt">
                                <?php echo wp_trim_words(get_the_excerpt(), 20); ?>
                            </div>

                            <a href="<?php the_permalink(); ?>" class="read-more">
                                Read Article →
                            </a>

                        </div>

                    </article>

                <?php endwhile; ?>

            </div>

        <?php else : ?>

            <p class="no-posts">No popular posts found.</p>

        <?php endif; ?>

        <?php wp_reset_postdata(); ?>

    </div>

</section>