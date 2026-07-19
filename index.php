<?php
/**
 * Fallback Template (index.php)
 * Used when no other template matches.
 * Do NOT put homepage sections here.
 */
get_header();
?>

<main id="primary" class="site-main">
  <div class="container">

    <header class="page-header">
      <h1 class="page-title">
        <?php
        if (is_search()) {
          printf(esc_html__('Search Results for: %s', 'personal-theme'), esc_html(get_search_query()));
        } elseif (is_archive()) {
          the_archive_title();
        } else {
          esc_html_e('Latest Posts', 'personal-theme');
        }
        ?>
      </h1>

      <?php if (is_archive()) : ?>
        <div class="archive-description">
          <?php the_archive_description(); ?>
        </div>
      <?php endif; ?>
    </header>

    <?php if (have_posts()) : ?>

      <div class="blog-grid">
        <?php while (have_posts()) : the_post(); ?>
          <article <?php post_class('blog-card'); ?>>

            <?php if (has_post_thumbnail()) : ?>
              <div class="blog-image">
                <a href="<?php the_permalink(); ?>">
                  <?php the_post_thumbnail('medium'); ?>
                </a>
              </div>
            <?php endif; ?>

            <div class="blog-content">
              <h3 class="blog-title">
                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
              </h3>

              <div class="blog-meta">
                <span class="blog-date"><?php echo esc_html(get_the_date()); ?></span>
                <?php if (function_exists('reading_time')) : ?>
                  <span class="blog-reading-time"><?php echo esc_html(reading_time()); ?></span>
                <?php endif; ?>
              </div>

              <p class="blog-excerpt">
                <?php echo esc_html(wp_trim_words(get_the_excerpt(), 20)); ?>
              </p>
            </div>

          </article>
        <?php endwhile; ?>
      </div>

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

      <p class="no-posts"><?php esc_html_e('Nothing found.', 'personal-theme'); ?></p>

      <?php if (is_search()) : ?>
        <?php get_search_form(); ?>
      <?php endif; ?>

    <?php endif; ?>

  </div>
</main>

<?php get_footer(); ?>
