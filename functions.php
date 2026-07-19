<?php

/**
 * Personal Blog & Portfolio Theme
 * Core Functions and Theme Setup
 */

// Prevent direct access
if (! defined('ABSPATH')) {
    exit;
}

/**
 * Define theme constants
 */
define('THEME_VERSION', '1.0.0');
define('THEME_PATH', get_template_directory());
define('THEME_URI', get_template_directory_uri());
define('ASSETS_PATH', THEME_PATH . '/assets');
define('ASSETS_URI', THEME_URI . '/assets');
define('INCLUDES_PATH', THEME_PATH . '/inc');

/**
 * Theme Autoloader
 * Automatically loads all PHP classes from inc directory
 */
spl_autoload_register(function ($class_name) {
    $prefix   = 'PersonalTheme_';
    $base_dir = INCLUDES_PATH . '/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class_name, $len) !== 0) {
        return;
    }

    $relative_class = substr($class_name, $len);
    $file = $base_dir . str_replace('_', '/', $relative_class) . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});

/**
 * Load required files (class files)
 */
$required_files = array(
    // Core functionality
    'core/class-theme-core',
    'core/class-security',
    'core/class-optimization',
    'core/class-api',



    // Meta Boxes
    'meta-boxes/class-page-meta',

    // Widgets
    'widgets/class-recent-posts',
    'widgets/class-social-icons',

    // Shortcodes
    'shortcodes/class-contact-form',

    // AJAX Handlers
    'ajax/class-contact-ajax',

    // Customizer (class-based if you have it)
    'customizer/class-general-settings',

    // Admin
    'admin/class-theme-dashboard',
);

foreach ($required_files as $file) {
    $file_path = INCLUDES_PATH . '/' . $file . '.php';
    if (file_exists($file_path)) {
        require_once $file_path;
    }
}

/**
 * Load theme Customizer file
 */
require_once get_template_directory() . '/inc/customizer.php';

/**
 * Initialize theme core
 */
function personal_theme_init()
{

    if (class_exists('PersonalTheme_Core')) {
        $theme_core = new PersonalTheme_Core();
        $theme_core->init();
    }

    if (class_exists('PersonalTheme_Security')) {
        $theme_security = new PersonalTheme_Security();
        $theme_security->init();
    }

    if (class_exists('PersonalTheme_Optimization')) {
        $theme_optimization = new PersonalTheme_Optimization();
        $theme_optimization->init();
    }



    // Initialize widgets
    add_action('widgets_init', function () {
        if (class_exists('PersonalTheme_Recent_Posts_Widget')) {
            register_widget('PersonalTheme_Recent_Posts_Widget');
        }

        if (class_exists('PersonalTheme_Social_Icons_Widget')) {
            register_widget('PersonalTheme_Social_Icons_Widget');
        }
    });

    // Register shortcodes
    if (class_exists('PersonalTheme_Portfolio_Grid_Shortcode')) {
        $portfolio_shortcode = new PersonalTheme_Portfolio_Grid_Shortcode();
        $portfolio_shortcode->register();
    }

    if (class_exists('PersonalTheme_Contact_Form_Shortcode')) {
        $contact_form_shortcode = new PersonalTheme_Contact_Form_Shortcode();
        $contact_form_shortcode->register();
    }
}
add_action('after_setup_theme', 'personal_theme_init');

/**
 * Theme setup
 */
function personal_theme_setup()
{

    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');

    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ));

    // Use WP built-in Custom Logo (Site Identity)
    add_theme_support('custom-logo', array(
        'height'      => 100,
        'width'       => 400,
        'flex-height' => true,
        'flex-width'  => true,
    ));

    add_theme_support('customize-selective-refresh-widgets');
    add_theme_support('responsive-embeds');
    add_theme_support('align-wide');
    add_theme_support('editor-styles');
    add_editor_style(array('assets/dist/css/editor.min.css'));

    // Image sizes

    add_image_size('blog-featured', 800, 500, true);

    // Menus
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'personal-theme'),
        'mobile'  => __('Mobile Menu', 'personal-theme'),
        'footer'  => __('Footer Menu', 'personal-theme'),
        'social'  => __('Social Menu', 'personal-theme'),
    ));
}
add_action('after_setup_theme', 'personal_theme_setup');

/**
 * Enqueue scripts and styles
 */
function personal_theme_enqueue_assets()
{

    $theme_version = wp_get_theme()->get('Version');


    /* my-expertise.css */

    wp_enqueue_style(
        'personal-theme-main',
        ASSETS_URI . '/css/style.css',
        array(),
        $theme_version
    );

    if (is_page_template('page-templates/page-my-expertise.php')) {
        wp_enqueue_style(
            'my-expertise-css',
            get_template_directory_uri() . '/assets/css/my-expertise.css',
            array(),
            $theme_version
        );
    }


    /* ✅ Responsive CSS (loads after main) */
    wp_enqueue_style(
        'personal-theme-responsive',
        ASSETS_URI . '/css/responsive.css',
        array('personal-theme-main'),
        $theme_version
    );

    wp_enqueue_style(
        'personal-theme-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Source+Code+Pro:wght@400;500&display=swap',
        array(),
        null
    );

    wp_enqueue_script(
        'certificates-lightbox',
        get_template_directory_uri() . '/assets/js/certificates.js',
        [],
        '1.0.0',
        true
    );

    wp_enqueue_script(
        'lenis',
        'https://cdn.jsdelivr.net/npm/lenis@1.3.4/dist/lenis.min.js',
        array(),
        '1.3.4',
        true
    );

    wp_enqueue_script(
        'arifur-main',
        get_template_directory_uri() . '/assets/js/main.js',
        array('lenis'),
        filemtime(get_template_directory() . '/assets/js/main.js'),
        true
    );



    wp_localize_script('personal-theme-main', 'personalTheme', array(
        'ajax_url'     => admin_url('admin-ajax.php'),
        'nonce'        => wp_create_nonce('personal_theme_nonce'),
        'theme_url'    => THEME_URI,
        'is_home'      => is_front_page(),
        'is_portfolio' => is_post_type_archive('portfolio'),
    ));

    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}
add_action('wp_enqueue_scripts', 'personal_theme_enqueue_assets');

/**
 * Register widget areas
 */
function personal_theme_widgets_init()
{

    register_sidebar(array(
        'name'          => __('Main Sidebar', 'personal-theme'),
        'id'            => 'sidebar-main',
        'description'   => __('Widgets in this area will be shown on all posts and pages.', 'personal-theme'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));

    for ($i = 1; $i <= 4; $i++) {
        register_sidebar(array(
            'name'          => sprintf(__('Footer Widget Area %d', 'personal-theme'), $i),
            'id'            => sprintf('footer-%d', $i),
            'description'   => __('Widgets in this area will be shown in the footer.', 'personal-theme'),
            'before_widget' => '<div id="%1$s" class="widget %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h4 class="widget-title">',
            'after_title'   => '</h4>',
        ));
    }
}
add_action('widgets_init', 'personal_theme_widgets_init');

/**
 * Jetpack compatibility
 */
if (defined('JETPACK__VERSION')) {
    require_once INCLUDES_PATH . '/jetpack-compatibility.php';
}

/**
 * Helpers
 */

function personal_theme_get_experience_years()
{
    $start_year   = (int) get_theme_mod('experience_start_year', (int) date('Y') - 5);
    $current_year = (int) date('Y');
    return max(0, $current_year - $start_year);
}

function personal_theme_reading_time()
{
    $content      = get_post_field('post_content');
    $word_count   = str_word_count(strip_tags((string) $content));
    $reading_time = (int) ceil($word_count / 200);
    return max(1, $reading_time);
}

/**
 * Default menu fallback
 */
function personal_theme_default_menu()
{ ?>
    <ul class="blogger-menu">
        <li><a href="<?php echo esc_url(home_url('/')); ?>">Home</a></li>
        <li><a href="<?php echo esc_url(get_permalink(get_option('page_for_posts'))); ?>">Blog</a></li>
        <li><a href="#about">About</a></li>
        <li><a href="#portfolio">Portfolio</a></li>
        <li><a href="#contact">Contact</a></li>
    </ul>
<?php }


/* my-expertise.css */

require_once get_template_directory() . '/inc/meta-boxes/my-expertise-meta-box.php';
/**
 * Template tags
 */
require_once get_template_directory() . '/inc/template-tags.php';

/**
 * Extra script
 */
function personal_theme_scripts()
{
    wp_enqueue_script(
        'personal-counter',
        get_template_directory_uri() . '/assets/js/counter.js',
        array(),
        THEME_VERSION,
        true
    );
}
add_action('wp_enqueue_scripts', 'personal_theme_scripts');



function mytheme_single_post_assets()
{
    if (is_single() && get_post_type() === 'post') {
        wp_enqueue_style(
            'mytheme-single-post',
            get_template_directory_uri() . '/assets/css/single-post.css',
            array(),
            '1.0.0'
        );

        wp_enqueue_script(
            'mytheme-single-post',
            get_template_directory_uri() . '/assets/js/single-post.js',
            array(),
            '1.0.0',
            true
        );
    }
}
add_action('wp_enqueue_scripts', 'mytheme_single_post_assets');


function arifurrahamanbd_theme_scripts()
{

    wp_enqueue_style('main-style', get_stylesheet_uri());

    if (is_page('about')) {
        wp_enqueue_style(
            'about-style',
            get_template_directory_uri() . '/assets/css/about.css',
            array(),
            filemtime(get_template_directory() . '/assets/css/about.css')
        );
    }
}
add_action('wp_enqueue_scripts', 'arifurrahamanbd_theme_scripts');

function arifurrahamanbd_category_styles()
{

    if (is_category()) {

        wp_enqueue_style(
            'category-style',
            get_template_directory_uri() . '/assets/css/category.css',
            array(),
            '1.0'
        );
    }
}
add_action('wp_enqueue_scripts', 'arifurrahamanbd_category_styles');


// Save Newsletter Email
function save_newsletter_email()
{

    if (
        !isset($_POST['newsletter_nonce']) ||
        !wp_verify_nonce($_POST['newsletter_nonce'], 'newsletter_subscribe')
    ) {
        wp_die('Security check failed.');
    }

    if (isset($_POST['newsletter_email'])) {

        $email = sanitize_email($_POST['newsletter_email']);

        if (is_email($email)) {

            global $wpdb;

            $table_name = $wpdb->prefix . 'newsletter_subscribers';

            $exists = $wpdb->get_var(
                $wpdb->prepare(
                    "SELECT id FROM {$table_name} WHERE email = %s",
                    $email
                )
            );

            if (!$exists) {
                $wpdb->insert(
                    $table_name,
                    array(
                        'email'      => $email,
                        'created_at' => current_time('mysql')
                    ),
                    array(
                        '%s',
                        '%s'
                    )
                );
            }
        }
    }

    wp_redirect(home_url('/?subscribed=true#newsletter'));
    exit;
}

add_action('admin_post_save_newsletter_email', 'save_newsletter_email');
add_action('admin_post_nopriv_save_newsletter_email', 'save_newsletter_email');


/**
 * Create Newsletter Subscribers Table
 */
function personal_theme_create_newsletter_table()
{

    global $wpdb;

    $table_name = $wpdb->prefix . 'newsletter_subscribers';

    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE $table_name (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        email varchar(255) NOT NULL,
        created_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
        PRIMARY KEY (id),
        UNIQUE KEY email (email)
    ) $charset_collate;";

    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
}

add_action('after_switch_theme', 'personal_theme_create_newsletter_table');


// Newsletter Subscribers Admin Menu
function personal_theme_newsletter_admin_menu()
{
    add_menu_page(
        'Newsletter Subscribers',
        'Newsletter Subscribers',
        'manage_options',
        'newsletter-subscribers',
        'personal_theme_newsletter_admin_page',
        'dashicons-email-alt',
        26
    );
}
add_action('admin_menu', 'personal_theme_newsletter_admin_menu');


// Newsletter Subscribers Admin Page
function personal_theme_newsletter_admin_page()
{
    global $wpdb;

    $table_name = $wpdb->prefix . 'newsletter_subscribers';

    $subscribers = $wpdb->get_results("SELECT * FROM $table_name ORDER BY created_at ASC");
?>

    <div class="wrap">
        <h1>Newsletter Subscribers</h1>

        <a href="<?php echo esc_url(admin_url('admin.php?page=newsletter-subscribers&export_newsletter_csv=1')); ?>" class="button button-primary">
            Export Subscribers CSV
        </a>

        <br><br>

        <table class="widefat striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Email</th>
                    <th>Subscribed Date</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!empty($subscribers)) : ?>
                    <?php
                    $serial = 1;
                    foreach ($subscribers as $subscriber) :
                    ?>
                        <tr>
                            <td><?php echo esc_html($serial++); ?></td>
                            <td><?php echo esc_html($subscriber->email); ?></td>
                            <td><?php echo esc_html($subscriber->created_at); ?></td>
                            <td>
                                <a
                                    href="<?php echo esc_url(admin_url('admin-post.php?action=delete_newsletter_subscriber&delete_subscriber=' . $subscriber->id)); ?>"
                                    class="button button-small"
                                    onclick="return confirm('Are you sure you want to delete this subscriber?');">
                                    Delete
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="3">No subscribers found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

<?php
}


// Export Newsletter Subscribers CSV
function personal_theme_export_newsletter_csv()
{

    if (!current_user_can('manage_options')) {
        wp_die('You do not have permission.');
    }

    if (!isset($_GET['export_newsletter_csv'])) {
        return;
    }

    global $wpdb;
    $table_name = $wpdb->prefix . 'newsletter_subscribers';

    $subscribers = $wpdb->get_results("SELECT email, created_at FROM $table_name ORDER BY created_at DESC");

    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="newsletter-subscribers.csv"');

    $output = fopen('php://output', 'w');

    fputcsv($output, array('Email', 'Subscribed Date'));

    foreach ($subscribers as $subscriber) {
        fputcsv($output, array(
            $subscriber->email,
            $subscriber->created_at
        ));
    }

    fclose($output);
    exit;
}
add_action('admin_init', 'personal_theme_export_newsletter_csv');



function personal_theme_delete_newsletter_subscriber()
{

    if (!current_user_can('manage_options')) {
        wp_die('Permission denied.');
    }

    if (isset($_GET['delete_subscriber'])) {
        global $wpdb;

        $table_name = $wpdb->prefix . 'newsletter_subscribers';
        $id = intval($_GET['delete_subscriber']);

        $wpdb->delete(
            $table_name,
            array('id' => $id),
            array('%d')
        );
    }

    wp_redirect(admin_url('admin.php?page=newsletter-subscribers'));
    exit;
}
add_action('admin_post_delete_newsletter_subscriber', 'personal_theme_delete_newsletter_subscriber');
