<?php get_header(); ?>

<section class="category-page">
    <div class="category-container">

        <div class="category-header">
            <span>Featured Topic</span>
            <h1><?php single_cat_title(); ?></h1>
            <p>Explore all posts from this category.</p>
        </div>

        <div class="category-grid">
            <?php if (have_posts()) : ?>
                <?php while (have_posts()) : the_post(); ?>

                    <article class="category-card">
                        <?php if (has_post_thumbnail()) : ?>
                            <a href="<?php the_permalink(); ?>" class="category-thumb">
                                <?php the_post_thumbnail('medium_large'); ?>
                            </a>
                        <?php endif; ?>

                        <div class="category-content">
                            <h2>
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_title(); ?>
                                </a>
                            </h2>

                            <p><?php echo wp_trim_words(get_the_excerpt(), 22); ?></p>

                            <a class="read-more" href="<?php the_permalink(); ?>">
                                Read More →
                            </a>
                        </div>
                    </article>

                <?php endwhile; ?>
            <?php else : ?>
                <p>No posts found in this category.</p>
            <?php endif; ?>
        </div>

    </div>
</section>

<?php get_footer(); ?>