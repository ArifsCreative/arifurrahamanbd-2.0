<?php
/**
 * Blog Posts Index (Posts Page)
 * This file is used when a page is set as "Posts page" in Settings → Reading
 */
get_header();
?>

<main id="primary" class="site-main">

    <div class="container">

        <!-- Blog Page Title -->
        <header class="page-header">
            <h1 class="page-title">
                <?php
                $posts_page_id = get_option('page_for_posts');
                echo esc_html(
                    $posts_page_id ? get_the_title($posts_page_id) : 'Blog'
                );
                ?>
            </h1>
        </header>

        <?php if ( have_posts() ) : ?>

            <div class="blog-grid">
                <?php while ( have_posts() ) : the_post(); ?>

                    <article <?php post_class('blog-card'); ?>>

                        <?php if ( has_post_thumbnail() ) : ?>
                            <div class="blog-image">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail('medium'); ?>
                                </a>
                            </div>
                        <?php endif; ?>

                        <div class="blog-content">
                            <h3 class="blog-title">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_title(); ?>
                                </a>
                            </h3>

<div class="blog-meta">
    <?php
    $cats = get_the_category();
    if (!empty($cats)) {
        echo '<a class="blog-cat" href="'. esc_url(get_category_link($cats[0]->term_id)) .'">'. esc_html($cats[0]->name) .'</a>';
    }
    ?>
    <span class="blog-date"><?php echo esc_html(get_the_date()); ?></span>

    <?php if ( function_exists('reading_time') ) : ?>
        <span class="blog-reading-time"><?php echo esc_html(reading_time()); ?></span>
    <?php endif; ?>
</div>


                    </article>

                <?php endwhile; ?>
            </div>

            <!-- Pagination -->
            <div class="blog-pagination">
                <?php
                the_posts_pagination(array(
                    'mid_size'  => 2,
                    'prev_text' => __('« Prev', 'personal-theme'),
                    'next_text' => __('Next »', 'personal-theme'),
                ));
                ?>
            </div>

        <?php else : ?>

            <p class="no-posts">
                <?php esc_html_e('No posts found.', 'personal-theme'); ?>
            </p>

        <?php endif; ?>

    </div>

</main>

<?php
get_footer();
