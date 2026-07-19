<!-- Footer Start -->
<footer id="colophon" class="site-footer site-footer--simple">
  <div class="container">

    <div class="footer-top footer-top--simple">

      <!-- About -->
      <div class="footer-about">
        <div class="footer-logo">
          <?php if (has_custom_logo()) : ?>
            <?php the_custom_logo(); ?>
          <?php else : ?>
            <h2 class="footer-site-title">
              <a href="<?php echo esc_url(home_url('/')); ?>">
                <?php bloginfo('name'); ?>
              </a>
            </h2>
          <?php endif; ?>
        </div>

        <p class="footer-description">
          <?php echo esc_html(get_theme_mod('footer_description', 'A passionate web developer & designer creating beautiful digital experiences')); ?>
        </p>

        <?php
          $ig = get_theme_mod('instagram_url', '');
          $yt = get_theme_mod('youtube_url', '');
          $tw = get_theme_mod('twitter_url', '');
        ?>

        <?php if ($ig || $yt || $tw) : ?>
          <div class="footer-social">
            <div class="footer-social__icons">
              <?php if (!empty($ig) && $ig !== '#') : ?>
                <a href="<?php echo esc_url($ig); ?>" class="social-icon" target="_blank" rel="noopener" aria-label="Instagram">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
                    <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/>
                    <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>
                  </svg>
                </a>
              <?php endif; ?>

              <?php if (!empty($yt) && $yt !== '#') : ?>
                <a href="<?php echo esc_url($yt); ?>" class="social-icon" target="_blank" rel="noopener" aria-label="YouTube">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"/>
                    <polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02"/>
                  </svg>
                </a>
              <?php endif; ?>

              <?php if (!empty($tw) && $tw !== '#') : ?>
                <a href="<?php echo esc_url($tw); ?>" class="social-icon" target="_blank" rel="noopener" aria-label="Twitter">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"/>
                  </svg>
                </a>
              <?php endif; ?>
            </div>
          </div>
        <?php endif; ?>
      </div>

      <!-- Quick Links -->
      <div class="footer-column">
        <h3 class="footer-column-title">Quick Links</h3>
        <?php
          wp_nav_menu(array(
            'theme_location' => 'footer-menu',
            'menu_class' => 'footer-menu',
            'container' => false,
            'fallback_cb' => false,
          ));

          if (!has_nav_menu('footer-menu')) : ?>
            <ul class="footer-menu">
              <li><a href="<?php echo esc_url(home_url('/')); ?>">Home</a></li>
              <li><a href="<?php echo esc_url(get_permalink(get_option('page_for_posts'))); ?>">Blog</a></li>
              <li><a href="<?php echo esc_url( home_url('/about/') ); ?>">About</a></li>
              <li><a href="<?php echo esc_url(home_url('/about/')); ?>">Contact</a></li>
            </ul>
        <?php endif; ?>
      </div>

      <!-- Recent Posts (minimal) -->
      <div class="footer-column">
        <h3 class="footer-column-title">Recent Posts</h3>
        <ul class="footer-recent-posts">
          <?php
            $recent = new WP_Query(array(
              'posts_per_page' => 3,
              'post_status' => 'publish',
            ));
            if ($recent->have_posts()) :
              while ($recent->have_posts()) : $recent->the_post(); ?>
                <li>
                  <a class="footer-post-link" href="<?php the_permalink(); ?>">
                    <span class="footer-post-title"><?php the_title(); ?></span>
                    <span class="footer-post-date"><?php echo esc_html(get_the_date()); ?></span>
                  </a>
                </li>
              <?php endwhile; wp_reset_postdata();
            endif;
          ?>
        </ul>
      </div>

      <!-- Categories -->
      <div class="footer-column">
        <h3 class="footer-column-title">Categories</h3>
        <ul class="footer-categories">
          <?php
            $categories = get_categories(array(
              'orderby' => 'count',
              'order' => 'DESC',
              'number' => 5,
            ));
            foreach ($categories as $category) : ?>
              <li>
                <a href="<?php echo esc_url(get_category_link($category->term_id)); ?>">
                  <span><?php echo esc_html($category->name); ?></span>
                  <span class="category-count">(<?php echo esc_html($category->count); ?>)</span>
                </a>
              </li>
          <?php endforeach; ?>
        </ul>
      </div>

      <!-- Contact -->
      <div class="footer-column">
        <h3 class="footer-column-title">Contact Info</h3>
        <ul class="contact-info">
          <?php if (get_theme_mod('contact_email')) : ?>
            <li class="contact-item">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                <polyline points="22,6 12,13 2,6"/>
              </svg>
              <a href="mailto:<?php echo esc_attr(get_theme_mod('contact_email')); ?>">
                <?php echo esc_html(get_theme_mod('contact_email')); ?>
              </a>
            </li>
          <?php endif; ?>

          <?php if (get_theme_mod('contact_phone')) : ?>
            <li class="contact-item">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
              </svg>
              <a href="tel:<?php echo esc_attr(get_theme_mod('contact_phone')); ?>">
                <?php echo esc_html(get_theme_mod('contact_phone')); ?>
              </a>
            </li>
          <?php endif; ?>

          <?php if (get_theme_mod('contact_location')) : ?>
            <li class="contact-item">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                <circle cx="12" cy="10" r="3"/>
              </svg>
              <span><?php echo esc_html(get_theme_mod('contact_location')); ?></span>
            </li>
          <?php endif; ?>
        </ul>
      </div>

    </div>

    <!-- Footer Bottom -->
    <div class="footer-bottom footer-bottom--simple">
      <div class="copyright">
        &copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>.
        <?php echo esc_html(get_theme_mod('footer_copyright', 'All rights reserved.')); ?>
      </div>

      <div class="footer-bottom-links">
        <?php
          wp_nav_menu(array(
            'theme_location' => 'footer-menu',
            'menu_class' => 'footer-bottom-menu',
            'container' => false,
            'depth' => 1,
            'fallback_cb' => false,
          ));
        ?>
      </div>
    </div>

  </div>

  <!-- Back to Top Button -->
  <button class="back-to-top" aria-label="Back to top">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor">
      <polyline points="18 15 12 9 6 15"/>
    </svg>
  </button>
</footer>
<!-- Footer End -->

<?php wp_footer(); ?>
</body>
</html>
