<?php get_header(); ?>

<section class="search-page">
    <div class="search-container">

        <div class="search-header">
            <span>Search Results</span>
            <h1>
                Search results for:
                <strong><?php echo get_search_query(); ?></strong>
            </h1>
            <p>Find articles, topics, and stories from this website.</p>
        </div>

        <form class="search-page-form" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <input 
                type="search" 
                name="s" 
                placeholder="Search articles, topics..." 
                value="<?php echo get_search_query(); ?>"
            >
            <button type="submit">Search</button>
        </form>

        <div class="search-results-grid">
            <?php if (have_posts()) : ?>
                <?php while (have_posts()) : the_post(); ?>

                    <article class="search-card">
                        <?php if (has_post_thumbnail()) : ?>
                            <a href="<?php the_permalink(); ?>" class="search-thumb">
                                <?php the_post_thumbnail('medium_large'); ?>
                            </a>
                        <?php endif; ?>

                        <div class="search-content">
                            <span class="search-date"><?php echo get_the_date(); ?></span>

                            <h2>
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_title(); ?>
                                </a>
                            </h2>

                            <p><?php echo wp_trim_words(get_the_excerpt(), 24); ?></p>

                            <a class="search-read-more" href="<?php the_permalink(); ?>">
                                Read More →
                            </a>
                        </div>
                    </article>

                <?php endwhile; ?>

                <div class="search-pagination">
                    <?php the_posts_pagination(); ?>
                </div>

            <?php else : ?>

                <div class="no-search-result">
                    <h2>No result found</h2>
                    <p>Try another keyword.</p>
                </div>

            <?php endif; ?>
        </div>

    </div>
</section>

<?php get_footer(); ?>