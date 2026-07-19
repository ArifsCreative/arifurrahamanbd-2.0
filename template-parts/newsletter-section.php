<?php

/**
 * Newsletter Section
 */
?>

<section id="newsletter" class="newsletter-section">

    <div class="container">

        <div class="newsletter-wrapper">

            <div class="newsletter-icon">
                ✉️
            </div>

            <div class="section-header">
                <span class="section-subtitle">Stay Updated</span>

                <h2 class="section-title">
                    Join My Newsletter
                </h2>

                <p class="section-description">
                    Get the latest blog posts, technology insights, and useful resources delivered directly to your inbox.
                </p>
            </div>

            <?php if (isset($_GET['subscribed']) && $_GET['subscribed'] === 'true') : ?>
                <div class="newsletter-success">
                    ✅ Thank you for subscribing!
                </div>
            <?php endif; ?>

            <form class="newsletter-form"
                action="<?php echo esc_url(admin_url('admin-post.php')); ?>"
                method="post">

                <?php wp_nonce_field('newsletter_subscribe', 'newsletter_nonce'); ?>

                <input type="hidden" name="action" value="save_newsletter_email">

                <input
                    type="email"
                    name="newsletter_email"
                    placeholder="Enter your email address"
                    required>

                <button type="submit">
                    Subscribe Now
                </button>

            </form>

        </div>

    </div>

</section>