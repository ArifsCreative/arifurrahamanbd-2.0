<?php
/**
 * Single Post Template (Clean + Unique)
 */
get_header();
?>

<div class="sp-progress" aria-hidden="true">
  <span class="sp-progress__bar" id="spReadingProgress"></span>
</div>

<main id="primary" class="site-main">
  <div class="sp-shell">

    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>

      <div class="sp-layout">

        <!-- MAIN -->
        <article <?php post_class('sp-article'); ?>>

          <header class="sp-header">
            <div class="sp-meta-top">
              <?php
              $cats = get_the_category();
              if (!empty($cats)) {
                $cat = $cats[0];
                echo '<a class="sp-pill" href="' . esc_url(get_category_link($cat->term_id)) . '">' . esc_html($cat->name) . '</a>';
              }
              ?>
              <span class="sp-sep">•</span>
              <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date()); ?></time>

              <?php if (function_exists('reading_time')) : ?>
                <span class="sp-sep">•</span>
                <span><?php echo esc_html(reading_time()); ?></span>
              <?php endif; ?>
            </div>

            <h1 class="sp-title"><?php the_title(); ?></h1>

            <div class="sp-meta-bottom">
              <span class="sp-author">
                <?php echo get_avatar(get_the_author_meta('ID'), 28, '', '', ['class' => 'sp-author__avatar']); ?>
                <span class="sp-author__name"><?php echo esc_html(get_the_author()); ?></span>
              </span>
              <span class="sp-sep">•</span>
              <span class="sp-muted">Updated: <?php echo esc_html(get_the_modified_date()); ?></span>
            </div>
          </header>

          <div class="sp-content" id="spPostContent">
            <?php
              the_content();

              wp_link_pages([
                'before' => '<div class="sp-pages"><span class="sp-pages__label">' . esc_html__('Pages:', 'personal-theme') . '</span>',
                'after'  => '</div>',
              ]);
            ?>
          </div>

          <?php $tags = get_the_tags(); if ($tags) : ?>
            <div class="sp-tags">
              <?php foreach ($tags as $tag) : ?>
                <a class="sp-tag" href="<?php echo esc_url(get_tag_link($tag->term_id)); ?>">
                  #<?php echo esc_html($tag->name); ?>
                </a>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>

          <div class="sp-divider"></div>

                <?php
        $comment_count = get_comments_number();
        $show_comments = (comments_open() || $comment_count > 0);
      ?>

      <?php if ($show_comments) : ?>
        <section class="sp-comments-wrap">
          <div class="sp-comments-meta">
            <strong>
              <?php
                if ($comment_count === 0) echo 'No comments yet';
                elseif ($comment_count === 1) echo '1 comment';
                else echo esc_html($comment_count . ' comments');
              ?>
            </strong>
          </div>

          <div class="sp-comments-card">
            <?php comments_template(); ?>
          </div>
        </section>
      <?php endif; ?>

        </article>

        <!-- SIDEBAR -->
        <aside class="sp-aside">

          <div class="sp-card sp-sticky">
            <h3 class="sp-card__title">Share</h3>

            <?php
              $permalink = rawurlencode(get_permalink());
              $title     = rawurlencode(get_the_title());
            ?>

            <div class="sp-share">
              <a class="sp-share__btn" target="_blank" rel="noopener"
                 href="<?php echo esc_url('https://www.facebook.com/sharer/sharer.php?u=' . $permalink); ?>">
                Facebook
              </a>

              <a class="sp-share__btn" target="_blank" rel="noopener"
                 href="<?php echo esc_url('https://twitter.com/intent/tweet?url=' . $permalink . '&text=' . $title); ?>">
                X
              </a>

              <a class="sp-share__btn" target="_blank" rel="noopener"
                 href="<?php echo esc_url('https://www.linkedin.com/sharing/share-offsite/?url=' . $permalink); ?>">
                LinkedIn
              </a>
            </div>

            <div class="sp-divider sm"></div>

            <h3 class="sp-card__title">Keep reading</h3>
            <div class="sp-nextprev">
              <?php $prev = get_previous_post(); if ($prev) : ?>
                <a class="sp-nextprev__item" href="<?php echo esc_url(get_permalink($prev)); ?>">
                  <small>← Previous</small>
                  <strong><?php echo esc_html(get_the_title($prev)); ?></strong>
                </a>
              <?php endif; ?>

              <?php $next = get_next_post(); if ($next) : ?>
                <a class="sp-nextprev__item" href="<?php echo esc_url(get_permalink($next)); ?>">
                  <small>Next →</small>
                  <strong><?php echo esc_html(get_the_title($next)); ?></strong>
                </a>
              <?php endif; ?>
            </div>
          </div>

          <div class="sp-card">
            <h3 class="sp-card__title">Related posts</h3>

            <?php
              $cat_ids = wp_get_post_categories(get_the_ID());
              $args = [
                'post_type'           => 'post',
                'posts_per_page'      => 4,
                'post__not_in'        => [get_the_ID()],
                'ignore_sticky_posts' => true,
              ];
              if (!empty($cat_ids)) $args['category__in'] = $cat_ids;

              $related = new WP_Query($args);
              if ($related->have_posts()) :
            ?>
              <div class="sp-related">
                <?php while ($related->have_posts()) : $related->the_post(); ?>
                  <a class="sp-related__item" href="<?php the_permalink(); ?>">
                    <div class="sp-related__thumb">
                      <?php if (has_post_thumbnail()) the_post_thumbnail('medium'); ?>
                    </div>
                    <div class="sp-related__meta">
                      <h4 class="sp-related__title"><?php the_title(); ?></h4>
                      <p class="sp-related__excerpt"><?php echo esc_html(wp_trim_words(get_the_excerpt(), 12)); ?></p>
                    </div>
                  </a>
                <?php endwhile; ?>
              </div>
            <?php else : ?>
              <p class="sp-muted">No related posts yet.</p>
            <?php endif; wp_reset_postdata(); ?>
          </div>

        </aside>

      </div><!-- /.sp-layout -->



    <?php endwhile; endif; ?>

  </div><!-- /.sp-shell -->
</main>

<script>
(function() {
  const bar = document.getElementById('spReadingProgress');
  const content = document.getElementById('spPostContent');
  if (!bar || !content) return;

  function onScroll() {
    const rect = content.getBoundingClientRect();
    const top = window.scrollY + rect.top;
    const height = content.offsetHeight;
    const y = window.scrollY;

    const progress = Math.min(1, Math.max(0, (y - top) / (height - window.innerHeight)));
    bar.style.transform = `scaleX(${progress})`;
  }

  window.addEventListener('scroll', onScroll, { passive: true });
  window.addEventListener('resize', onScroll);
  onScroll();
})();
</script>

<?php get_footer(); ?>
