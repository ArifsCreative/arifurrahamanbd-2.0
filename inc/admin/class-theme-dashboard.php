<?php
/**
 * Theme Admin Dashboard
 */
class PersonalTheme_Admin_Dashboard {
    
    public function __construct() {
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('admin_init', array($this, 'register_settings'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_scripts'));
        add_filter('admin_footer_text', array($this, 'custom_admin_footer'));
        add_action('wp_dashboard_setup', array($this, 'add_dashboard_widgets'));
    }
    
    public function add_admin_menu() {
        // Main theme menu
        add_menu_page(
            __('Personal Theme', 'personal-theme'),
            __('Personal Theme', 'personal-theme'),
            'manage_options',
            'personal-theme',
            array($this, 'render_dashboard_page'),
            'dashicons-admin-customizer',
            30
        );
        
        // Submenu pages
        add_submenu_page(
            'personal-theme',
            __('Dashboard', 'personal-theme'),
            __('Dashboard', 'personal-theme'),
            'manage_options',
            'personal-theme',
            array($this, 'render_dashboard_page')
        );
        
        add_submenu_page(
            'personal-theme',
            __('Theme Settings', 'personal-theme'),
            __('Theme Settings', 'personal-theme'),
            'manage_options',
            'personal-theme-settings',
            array($this, 'render_settings_page')
        );
        
        add_submenu_page(
            'personal-theme',
            __('Portfolio Settings', 'personal-theme'),
            __('Portfolio', 'personal-theme'),
            'manage_options',
            'personal-theme-portfolio',
            array($this, 'render_portfolio_page')
        );
        
        add_submenu_page(
            'personal-theme',
            __('Contact Messages', 'personal-theme'),
            __('Contact Messages', 'personal-theme'),
            'manage_options',
            'personal-theme-contact',
            array($this, 'render_contact_page')
        );
        
        add_submenu_page(
            'personal-theme',
            __('Documentation', 'personal-theme'),
            __('Documentation', 'personal-theme'),
            'manage_options',
            'personal-theme-docs',
            array($this, 'render_docs_page')
        );
    }
    
    public function render_dashboard_page() {
        ?>
        <div class="wrap personal-theme-dashboard">
            <h1><?php _e('Personal Theme Dashboard', 'personal-theme'); ?></h1>
            
            <div class="dashboard-widgets">
                <div class="dashboard-widget">
                    <h3><?php _e('Theme Info', 'personal-theme'); ?></h3>
                    <div class="widget-content">
                        <p><strong><?php _e('Version:', 'personal-theme'); ?></strong> <?php echo THEME_VERSION; ?></p>
                        <p><strong><?php _e('Author:', 'personal-theme'); ?></strong> Your Name</p>
                        <p><strong><?php _e('Support:', 'personal-theme'); ?></strong> support@example.com</p>
                    </div>
                </div>
                
                <div class="dashboard-widget">
                    <h3><?php _e('Quick Actions', 'personal-theme'); ?></h3>
                    <div class="widget-content">
                        <a href="<?php echo admin_url('customize.php'); ?>" class="button button-primary">
                            <?php _e('Customize Theme', 'personal-theme'); ?>
                        </a>
                        <a href="<?php echo admin_url('post-new.php?post_type=portfolio'); ?>" class="button">
                            <?php _e('Add Portfolio Item', 'personal-theme'); ?>
                        </a>
                        <a href="<?php echo admin_url('admin.php?page=personal-theme-settings'); ?>" class="button">
                            <?php _e('Theme Settings', 'personal-theme'); ?>
                        </a>
                    </div>
                </div>
                
                <div class="dashboard-widget">
                    <h3><?php _e('System Status', 'personal-theme'); ?></h3>
                    <div class="widget-content">
                        <?php
                        $memory_limit = wp_convert_hr_to_bytes(ini_get('memory_limit'));
                        $memory_usage = memory_get_usage(true);
                        $memory_percent = ($memory_usage / $memory_limit) * 100;
                        ?>
                        <p><strong><?php _e('PHP Version:', 'personal-theme'); ?></strong> <?php echo phpversion(); ?></p>
                        <p><strong><?php _e('WordPress Version:', 'personal-theme'); ?></strong> <?php echo get_bloginfo('version'); ?></p>
                        <p><strong><?php _e('Memory Usage:', 'personal-theme'); ?></strong> 
                            <?php echo size_format($memory_usage); ?> / <?php echo size_format($memory_limit); ?>
                            (<?php echo round($memory_percent, 2); ?>%)
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="dashboard-content">
                <h2><?php _e('Recent Activity', 'personal-theme'); ?></h2>
                
                <?php
                // Recent posts
                $recent_posts = wp_get_recent_posts(array(
                    'numberposts' => 5,
                    'post_status' => 'publish'
                ));
                
                if ($recent_posts) :
                ?>
                <div class="recent-posts">
                    <h3><?php _e('Recent Posts', 'personal-theme'); ?></h3>
                    <ul>
                        <?php foreach ($recent_posts as $post) : ?>
                            <li>
                                <a href="<?php echo get_permalink($post['ID']); ?>"><?php echo esc_html($post['post_title']); ?></a>
                                <span class="post-date"><?php echo get_the_date('', $post['ID']); ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>
                
                <?php
                // Recent portfolio items
                $recent_portfolio = wp_get_recent_posts(array(
                    'numberposts' => 5,
                    'post_type' => 'portfolio',
                    'post_status' => 'publish'
                ));
                
                if ($recent_portfolio) :
                ?>
                <div class="recent-portfolio">
                    <h3><?php _e('Recent Portfolio Items', 'personal-theme'); ?></h3>
                    <ul>
                        <?php foreach ($recent_portfolio as $portfolio) : ?>
                            <li>
                                <a href="<?php echo get_permalink($portfolio['ID']); ?>"><?php echo esc_html($portfolio['post_title']); ?></a>
                                <span class="portfolio-date"><?php echo get_the_date('', $portfolio['ID']); ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php
    }
    
    public function render_settings_page() {
        ?>
        <div class="wrap personal-theme-settings">
            <h1><?php _e('Theme Settings', 'personal-theme'); ?></h1>
            
            <form method="post" action="options.php">
                <?php
                settings_fields('personal_theme_settings');
                do_settings_sections('personal-theme-settings');
                submit_button();
                ?>
            </form>
            
            <div class="settings-tabs">
                <h2 class="nav-tab-wrapper">
                    <a href="#general" class="nav-tab nav-tab-active"><?php _e('General', 'personal-theme'); ?></a>
                    <a href="#seo" class="nav-tab"><?php _e('SEO', 'personal-theme'); ?></a>
                    <a href="#social" class="nav-tab"><?php _e('Social Media', 'personal-theme'); ?></a>
                    <a href="#performance" class="nav-tab"><?php _e('Performance', 'personal-theme'); ?></a>
                    <a href="#security" class="nav-tab"><?php _e('Security', 'personal-theme'); ?></a>
                </h2>
                
                <div id="general" class="tab-content active">
                    <table class="form-table">
                        <tr>
                            <th><?php _e('Custom Logo', 'personal-theme'); ?></th>
                            <td>
                                <input type="text" name="custom_logo_url" id="custom_logo_url" 
                                       value="<?php echo esc_attr(get_option('custom_logo_url')); ?>" />
                                <button type="button" class="button upload-logo"><?php _e('Upload Logo', 'personal-theme'); ?></button>
                            </td>
                        </tr>
                        <tr>
                            <th><?php _e('Favicon', 'personal-theme'); ?></th>
                            <td>
                                <input type="text" name="favicon_url" id="favicon_url" 
                                       value="<?php echo esc_attr(get_option('favicon_url')); ?>" />
                                <button type="button" class="button upload-favicon"><?php _e('Upload Favicon', 'personal-theme'); ?></button>
                            </td>
                        </tr>
                    </table>
                </div>
                
                <div id="seo" class="tab-content">
                    <!-- SEO settings -->
                </div>
            </div>
        </div>
        <?php
    }
    
    public function register_settings() {
        register_setting('personal_theme_settings', 'custom_logo_url');
        register_setting('personal_theme_settings', 'favicon_url');
        // Add more settings as needed
    }
    
    public function enqueue_admin_scripts($hook) {
        if (strpos($hook, 'personal-theme') !== false) {
            wp_enqueue_style(
                'personal-theme-admin',
                THEME_URI . '/assets/dist/css/admin.min.css',
                array(),
                THEME_VERSION
            );
            
            wp_enqueue_script(
                'personal-theme-admin',
                THEME_URI . '/assets/dist/js/admin.min.js',
                array('jquery', 'media-upload', 'thickbox'),
                THEME_VERSION,
                true
            );
            
            wp_localize_script('personal-theme-admin', 'personalThemeAdmin', array(
                'ajax_url' => admin_url('admin-ajax.php'),
                'nonce' => wp_create_nonce('personal_theme_admin_nonce'),
            ));
        }
    }
    
    public function custom_admin_footer($text) {
        if (strpos($_SERVER['REQUEST_URI'], 'admin.php?page=personal-theme') !== false) {
            return sprintf(
                __('Thank you for using %s. Need help? <a href="%s">Contact support</a>.', 'personal-theme'),
                'Personal Theme',
                'mailto:support@example.com'
            );
        }
        return $text;
    }
    
    public function add_dashboard_widgets() {
        wp_add_dashboard_widget(
            'personal_theme_stats',
            __('Portfolio Stats', 'personal-theme'),
            array($this, 'render_dashboard_stats_widget')
        );
        
        wp_add_dashboard_widget(
            'personal_theme_quick_links',
            __('Theme Quick Links', 'personal-theme'),
            array($this, 'render_dashboard_links_widget')
        );
    }
    
    public function render_dashboard_stats_widget() {
        $portfolio_count = wp_count_posts('portfolio');
        $published_portfolio = $portfolio_count->publish;
        
        $posts_count = wp_count_posts('post');
        $published_posts = $posts_count->publish;
        
        $contact_count = $this->get_contact_count();
        ?>
        
        <div class="theme-stats-widget">
            <div class="stat-item">
                <span class="stat-number"><?php echo $published_portfolio; ?></span>
                <span class="stat-label"><?php _e('Portfolio Items', 'personal-theme'); ?></span>
            </div>
            
            <div class="stat-item">
                <span class="stat-number"><?php echo $published_posts; ?></span>
                <span class="stat-label"><?php _e('Blog Posts', 'personal-theme'); ?></span>
            </div>
            
            <div class="stat-item">
                <span class="stat-number"><?php echo $contact_count; ?></span>
                <span class="stat-label"><?php _e('Contact Messages', 'personal-theme'); ?></span>
            </div>
        </div>
        
        <style>
        .theme-stats-widget {
            display: flex;
            justify-content: space-between;
            margin: 15px 0;
        }
        
        .stat-item {
            text-align: center;
            padding: 10px;
            flex: 1;
        }
        
        .stat-number {
            display: block;
            font-size: 24px;
            font-weight: bold;
            color: #2271b1;
        }
        
        .stat-label {
            display: block;
            font-size: 12px;
            color: #646970;
        }
        </style>
        
        <?php
    }
    
    public function render_dashboard_links_widget() {
        ?>
        <ul>
            <li>
                <a href="<?php echo admin_url('post-new.php?post_type=portfolio'); ?>">
                    <?php _e('Add New Portfolio Item', 'personal-theme'); ?>
                </a>
            </li>
            <li>
                <a href="<?php echo admin_url('customize.php'); ?>">
                    <?php _e('Customize Theme', 'personal-theme'); ?>
                </a>
            </li>
            <li>
                <a href="<?php echo admin_url('admin.php?page=personal-theme-settings'); ?>">
                    <?php _e('Theme Settings', 'personal-theme'); ?>
                </a>
            </li>
            <li>
                <a href="<?php echo admin_url('admin.php?page=personal-theme-contact'); ?>">
                    <?php _e('View Contact Messages', 'personal-theme'); ?>
                </a>
            </li>
        </ul>
        <?php
    }
    
    private function get_contact_count() {
        global $wpdb;
        $table_name = $wpdb->prefix . 'personal_contacts';
        
        if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") == $table_name) {
            return $wpdb->get_var("SELECT COUNT(*) FROM $table_name");
        }
        
        return 0;
    }
}
?>