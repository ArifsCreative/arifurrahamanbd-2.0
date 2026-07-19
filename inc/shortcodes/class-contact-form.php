<?php
/**
 * Contact Form Shortcode and Handler
 */
class PersonalTheme_Contact_Form_Shortcode {
    
    private $shortcode_tag = 'contact_form';
    private $nonce_action = 'personal_theme_contact_form';
    private $nonce_name = 'personal_theme_contact_nonce';
    
    public function register() {
        add_shortcode($this->shortcode_tag, array($this, 'render_shortcode'));
        add_action('wp_ajax_submit_contact_form', array($this, 'handle_form_submission'));
        add_action('wp_ajax_nopriv_submit_contact_form', array($this, 'handle_form_submission'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_form_scripts'));
    }
    
    public function render_shortcode($atts) {
        $atts = shortcode_atts(array(
            'title' => __('Get In Touch', 'personal-theme'),
            'description' => __('Fill out the form below and I\'ll get back to you as soon as possible.', 'personal-theme'),
            'email_to' => get_option('admin_email'),
            'submit_text' => __('Send Message', 'personal-theme'),
            'success_message' => __('Thank you! Your message has been sent.', 'personal-theme'),
            'error_message' => __('There was an error sending your message. Please try again.', 'personal-theme'),
        ), $atts, $this->shortcode_tag);
        
        ob_start();
        ?>
        
        <div class="personal-contact-form-wrapper">
            <div class="contact-form-header">
                <?php if ($atts['title']) : ?>
                    <h2 class="contact-form-title"><?php echo esc_html($atts['title']); ?></h2>
                <?php endif; ?>
                
                <?php if ($atts['description']) : ?>
                    <p class="contact-form-description"><?php echo esc_html($atts['description']); ?></p>
                <?php endif; ?>
            </div>
            
            <form id="personal-contact-form" class="contact-form" method="post" novalidate>
                <?php wp_nonce_field($this->nonce_action, $this->nonce_name); ?>
                
                <input type="hidden" name="action" value="submit_contact_form">
                <input type="hidden" name="email_to" value="<?php echo esc_attr($atts['email_to']); ?>">
                
                <div class="form-group">
                    <label for="contact_name"><?php _e('Name *', 'personal-theme'); ?></label>
                    <input type="text" 
                           id="contact_name" 
                           name="contact_name" 
                           class="form-control" 
                           required 
                           data-error="<?php esc_attr_e('Please enter your name', 'personal-theme'); ?>">
                    <div class="form-error" data-field="contact_name"></div>
                </div>
                
                <div class="form-group">
                    <label for="contact_email"><?php _e('Email *', 'personal-theme'); ?></label>
                    <input type="email" 
                           id="contact_email" 
                           name="contact_email" 
                           class="form-control" 
                           required 
                           data-error="<?php esc_attr_e('Please enter a valid email', 'personal-theme'); ?>">
                    <div class="form-error" data-field="contact_email"></div>
                </div>
                
                <div class="form-group">
                    <label for="contact_phone"><?php _e('Phone', 'personal-theme'); ?></label>
                    <input type="tel" 
                           id="contact_phone" 
                           name="contact_phone" 
                           class="form-control">
                    <div class="form-error" data-field="contact_phone"></div>
                </div>
                
                <div class="form-group">
                    <label for="contact_subject"><?php _e('Subject *', 'personal-theme'); ?></label>
                    <input type="text" 
                           id="contact_subject" 
                           name="contact_subject" 
                           class="form-control" 
                           required 
                           data-error="<?php esc_attr_e('Please enter a subject', 'personal-theme'); ?>">
                    <div class="form-error" data-field="contact_subject"></div>
                </div>
                
                <div class="form-group">
                    <label for="contact_message"><?php _e('Message *', 'personal-theme'); ?></label>
                    <textarea id="contact_message" 
                              name="contact_message" 
                              class="form-control" 
                              rows="6" 
                              required 
                              data-error="<?php esc_attr_e('Please enter your message', 'personal-theme'); ?>"></textarea>
                    <div class="form-error" data-field="contact_message"></div>
                </div>
                
                <!-- Honeypot field for spam protection -->
                <div class="form-group honeypot" style="display: none;">
                    <label for="contact_website"><?php _e('Website', 'personal-theme'); ?></label>
                    <input type="text" id="contact_website" name="contact_website">
                </div>
                
                <div class="form-group">
                    <div class="g-recaptcha" data-sitekey="<?php echo esc_attr(get_theme_mod('recaptcha_site_key', '')); ?>"></div>
                    <div class="form-error" data-field="recaptcha"></div>
                </div>
                
                <div class="form-submit">
                    <button type="submit" class="submit-btn" disabled>
                        <span class="btn-text"><?php echo esc_html($atts['submit_text']); ?></span>
                        <span class="spinner" style="display: none;"></span>
                    </button>
                </div>
                
                <div class="form-message"></div>
            </form>
        </div>
        
        <?php
        return ob_get_clean();
    }
    
    public function handle_form_submission() {
        // Verify nonce
        if (!isset($_POST[$this->nonce_name]) || 
            !wp_verify_nonce($_POST[$this->nonce_name], $this->nonce_action)) {
            wp_send_json_error(array(
                'message' => __('Security check failed.', 'personal-theme')
            ));
        }
        
        // Check honeypot field
        if (!empty($_POST['contact_website'])) {
            wp_send_json_success(array(
                'message' => __('Message sent successfully.', 'personal-theme')
            ));
        }
        
        // Validate reCAPTCHA
        $recaptcha_secret = get_theme_mod('recaptcha_secret_key', '');
        if ($recaptcha_secret) {
            $recaptcha_response = isset($_POST['g-recaptcha-response']) ? $_POST['g-recaptcha-response'] : '';
            
            $recaptcha_url = 'https://www.google.com/recaptcha/api/siteverify';
            $recaptcha_data = array(
                'secret' => $recaptcha_secret,
                'response' => $recaptcha_response,
                'remoteip' => $_SERVER['REMOTE_ADDR']
            );
            
            $recaptcha_options = array(
                'http' => array(
                    'method' => 'POST',
                    'content' => http_build_query($recaptcha_data)
                )
            );
            
            $recaptcha_context = stream_context_create($recaptcha_options);
            $recaptcha_result = file_get_contents($recaptcha_url, false, $recaptcha_context);
            $recaptcha_response = json_decode($recaptcha_result);
            
            if (!$recaptcha_response->success) {
                wp_send_json_error(array(
                    'message' => __('reCAPTCHA verification failed.', 'personal-theme')
                ));
            }
        }
        
        // Sanitize and validate data
        $name = sanitize_text_field($_POST['contact_name']);
        $email = sanitize_email($_POST['contact_email']);
        $phone = sanitize_text_field($_POST['contact_phone']);
        $subject = sanitize_text_field($_POST['contact_subject']);
        $message = sanitize_textarea_field($_POST['contact_message']);
        $email_to = sanitize_email($_POST['email_to']);
        
        // Validation
        $errors = array();
        
        if (empty($name)) {
            $errors['contact_name'] = __('Name is required.', 'personal-theme');
        }
        
        if (empty($email) || !is_email($email)) {
            $errors['contact_email'] = __('Valid email is required.', 'personal-theme');
        }
        
        if (empty($subject)) {
            $errors['contact_subject'] = __('Subject is required.', 'personal-theme');
        }
        
        if (empty($message)) {
            $errors['contact_message'] = __('Message is required.', 'personal-theme');
        }
        
        if (!empty($errors)) {
            wp_send_json_error(array(
                'message' => __('Please fill all required fields correctly.', 'personal-theme'),
                'errors' => $errors
            ));
        }
        
        // Prepare email
        $headers = array(
            'Content-Type: text/html; charset=UTF-8',
            'From: ' . $name . ' <' . $email . '>',
            'Reply-To: ' . $email
        );
        
        $email_subject = sprintf(__('[Contact Form] %s', 'personal-theme'), $subject);
        
        $email_body = '<!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>' . esc_html($email_subject) . '</title>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #f8f9fa; padding: 20px; border-radius: 5px; }
                .content { background: white; padding: 20px; border: 1px solid #dee2e6; border-radius: 5px; margin-top: 20px; }
                .field { margin-bottom: 15px; }
                .field-label { font-weight: bold; color: #495057; margin-bottom: 5px; }
                .field-value { color: #212529; }
                .footer { margin-top: 30px; padding-top: 20px; border-top: 1px solid #dee2e6; color: #6c757d; font-size: 0.9em; }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <h2>' . esc_html__('New Contact Form Submission', 'personal-theme') . '</h2>
                    <p>' . sprintf(esc_html__('Received on %s at %s', 'personal-theme'), date_i18n(get_option('date_format')), date_i18n(get_option('time_format'))) . '</p>
                </div>
                
                <div class="content">
                    <div class="field">
                        <div class="field-label">' . esc_html__('Name', 'personal-theme') . '</div>
                        <div class="field-value">' . esc_html($name) . '</div>
                    </div>
                    
                    <div class="field">
                        <div class="field-label">' . esc_html__('Email', 'personal-theme') . '</div>
                        <div class="field-value">' . esc_html($email) . '</div>
                    </div>
                    
                    <div class="field">
                        <div class="field-label">' . esc_html__('Phone', 'personal-theme') . '</div>
                        <div class="field-value">' . esc_html($phone) . '</div>
                    </div>
                    
                    <div class="field">
                        <div class="field-label">' . esc_html__('Subject', 'personal-theme') . '</div>
                        <div class="field-value">' . esc_html($subject) . '</div>
                    </div>
                    
                    <div class="field">
                        <div class="field-label">' . esc_html__('Message', 'personal-theme') . '</div>
                        <div class="field-value">' . nl2br(esc_html($message)) . '</div>
                    </div>
                </div>
                
                <div class="footer">
                    <p>' . esc_html__('This email was sent from the contact form on', 'personal-theme') . ' ' . esc_html(get_bloginfo('name')) . '</p>
                    <p>' . esc_html__('IP Address:', 'personal-theme') . ' ' . esc_html($_SERVER['REMOTE_ADDR']) . '</p>
                </div>
            </div>
        </body>
        </html>';
        
        // Send email
        $mail_sent = wp_mail($email_to, $email_subject, $email_body, $headers);
        
        if ($mail_sent) {
            // Save to database (optional)
            $this->save_contact_to_database(array(
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'subject' => $subject,
                'message' => $message,
                'ip_address' => $_SERVER['REMOTE_ADDR'],
                'user_agent' => $_SERVER['HTTP_USER_AGENT'],
                'created_at' => current_time('mysql'),
            ));
            
            wp_send_json_success(array(
                'message' => __('Thank you! Your message has been sent.', 'personal-theme')
            ));
        } else {
            wp_send_json_error(array(
                'message' => __('There was an error sending your message. Please try again.', 'personal-theme')
            ));
        }
    }
    
    private function save_contact_to_database($data) {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'personal_contacts';
        
        // Create table if it doesn't exist
        $charset_collate = $wpdb->get_charset_collate();
        
        $sql = "CREATE TABLE IF NOT EXISTS $table_name (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            name varchar(100) NOT NULL,
            email varchar(100) NOT NULL,
            phone varchar(50),
            subject varchar(200) NOT NULL,
            message text NOT NULL,
            ip_address varchar(45),
            user_agent text,
            status varchar(20) DEFAULT 'unread',
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id)
        ) $charset_collate;";
        
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
        
        // Insert the contact
        $wpdb->insert(
            $table_name,
            $data,
            array('%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s')
        );
    }
    
    public function enqueue_form_scripts() {
        if (has_shortcode(get_post()->post_content, $this->shortcode_tag)) {
            // reCAPTCHA script
            if (get_theme_mod('recaptcha_site_key')) {
                wp_enqueue_script('google-recaptcha', 'https://www.google.com/recaptcha/api.js', array(), null, true);
            }
            
            // Form validation script
            wp_enqueue_script(
                'contact-form-js',
                THEME_URI . '/assets/js/contact-form.js',
                array('jquery'),
                THEME_VERSION,
                true
            );
            
            wp_localize_script('contact-form-js', 'contactForm', array(
                'ajax_url' => admin_url('admin-ajax.php'),
                'nonce' => wp_create_nonce($this->nonce_action),
                'messages' => array(
                    'success' => __('Message sent successfully!', 'personal-theme'),
                    'error' => __('Please fix the errors below.', 'personal-theme'),
                )
            ));
        }
    }
}
?>