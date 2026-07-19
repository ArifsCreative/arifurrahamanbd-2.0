<?php
/**
 * Recent Posts Widget
 */
class PersonalTheme_Recent_Posts_Widget extends WP_Widget {
    
    public function __construct() {
        parent::__construct(
            'personal_theme_recent_posts',
            __('Recent Posts (Custom)', 'personal-theme'),
            array(
                'description' => __('Custom recent posts with thumbnails', 'personal-theme'),
                'customize_selective_refresh' => true,
            )
        );
    }
    
    public function widget($args, $instance) {
        $title = !empty($instance['title']) ? apply_filters('widget_title', $instance['title']) : '';
        $number = !empty($instance['number']) ? absint($instance['number']) : 5;
        $show_thumbnail = !empty($instance['show_thumbnail']) ? true : false;
        $show_date = !empty($instance['show_date']) ? true : false;
        $show_excerpt = !empty($instance['show_excerpt']) ? true : false;
        $excerpt_length = !empty($instance['excerpt_length']) ? absint($instance['excerpt_length']) : 15;
        $category = !empty($instance['category']) ? $instance['category'] : '';
        
        echo $args['before_widget'];
        
        if ($title) {
            echo $args['before_title'] . $title . $args['after_title'];
        }
        
        $query_args = array(
            'posts_per_page' => $number,
            'post_type' => 'post',
            'post_status' => 'publish',
            'ignore_sticky_posts' => true,
        );
        
        if ($category) {
            $query_args['cat'] = $category;
        }
        
        $recent_posts = new WP_Query($query_args);
        
        if ($recent_posts->have_posts()) :
            echo '<ul class="recent-posts-widget">';
            
            while ($recent_posts->have_posts()) : $recent_posts->the_post();
                echo '<li class="recent-post-item">';
                
                if ($show_thumbnail && has_post_thumbnail()) {
                    echo '<div class="recent-post-thumbnail">';
                    echo '<a href="' . esc_url(get_permalink()) . '">';
                    the_post_thumbnail('thumbnail', array('class' => 'alignleft'));
                    echo '</a>';
                    echo '</div>';
                }
                
                echo '<div class="recent-post-content">';
                echo '<h4 class="recent-post-title">';
                echo '<a href="' . esc_url(get_permalink()) . '">' . get_the_title() . '</a>';
                echo '</h4>';
                
                if ($show_date) {
                    echo '<span class="recent-post-date">' . get_the_date() . '</span>';
                }
                
                if ($show_excerpt) {
                    echo '<div class="recent-post-excerpt">';
                    echo wp_trim_words(get_the_excerpt(), $excerpt_length);
                    echo '</div>';
                }
                
                echo '</div>';
                echo '</li>';
            endwhile;
            
            echo '</ul>';
            
            wp_reset_postdata();
        else :
            echo '<p>' . __('No posts found.', 'personal-theme') . '</p>';
        endif;
        
        echo $args['after_widget'];
    }
    
    public function form($instance) {
        $defaults = array(
            'title' => __('Recent Posts', 'personal-theme'),
            'number' => 5,
            'show_thumbnail' => true,
            'show_date' => true,
            'show_excerpt' => false,
            'excerpt_length' => 15,
            'category' => '',
        );
        
        $instance = wp_parse_args((array) $instance, $defaults);
        ?>
        
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>">
                <?php _e('Title:', 'personal-theme'); ?>
            </label>
            <input class="widefat" 
                   id="<?php echo esc_attr($this->get_field_id('title')); ?>" 
                   name="<?php echo esc_attr($this->get_field_name('title')); ?>" 
                   type="text" 
                   value="<?php echo esc_attr($instance['title']); ?>" />
        </p>
        
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('number')); ?>">
                <?php _e('Number of posts:', 'personal-theme'); ?>
            </label>
            <input class="widefat" 
                   id="<?php echo esc_attr($this->get_field_id('number')); ?>" 
                   name="<?php echo esc_attr($this->get_field_name('number')); ?>" 
                   type="number" 
                   min="1" 
                   max="20" 
                   value="<?php echo esc_attr($instance['number']); ?>" />
        </p>
        
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('category')); ?>">
                <?php _e('Category:', 'personal-theme'); ?>
            </label>
            <?php
            wp_dropdown_categories(array(
                'show_option_all' => __('All Categories', 'personal-theme'),
                'selected' => $instance['category'],
                'id' => $this->get_field_id('category'),
                'name' => $this->get_field_name('category'),
                'class' => 'widefat',
                'hide_empty' => false,
            ));
            ?>
        </p>
        
        <p>
            <input class="checkbox" 
                   type="checkbox" 
                   id="<?php echo esc_attr($this->get_field_id('show_thumbnail')); ?>" 
                   name="<?php echo esc_attr($this->get_field_name('show_thumbnail')); ?>" 
                   <?php checked($instance['show_thumbnail'], true); ?> />
            <label for="<?php echo esc_attr($this->get_field_id('show_thumbnail')); ?>">
                <?php _e('Show thumbnail', 'personal-theme'); ?>
            </label>
        </p>
        
        <p>
            <input class="checkbox" 
                   type="checkbox" 
                   id="<?php echo esc_attr($this->get_field_id('show_date')); ?>" 
                   name="<?php echo esc_attr($this->get_field_name('show_date')); ?>" 
                   <?php checked($instance['show_date'], true); ?> />
            <label for="<?php echo esc_attr($this->get_field_id('show_date')); ?>">
                <?php _e('Show date', 'personal-theme'); ?>
            </label>
        </p>
        
        <p>
            <input class="checkbox" 
                   type="checkbox" 
                   id="<?php echo esc_attr($this->get_field_id('show_excerpt')); ?>" 
                   name="<?php echo esc_attr($this->get_field_name('show_excerpt')); ?>" 
                   <?php checked($instance['show_excerpt'], true); ?> />
            <label for="<?php echo esc_attr($this->get_field_id('show_excerpt')); ?>">
                <?php _e('Show excerpt', 'personal-theme'); ?>
            </label>
        </p>
        
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('excerpt_length')); ?>">
                <?php _e('Excerpt length (words):', 'personal-theme'); ?>
            </label>
            <input class="widefat" 
                   id="<?php echo esc_attr($this->get_field_id('excerpt_length')); ?>" 
                   name="<?php echo esc_attr($this->get_field_name('excerpt_length')); ?>" 
                   type="number" 
                   min="5" 
                   max="50" 
                   value="<?php echo esc_attr($instance['excerpt_length']); ?>" 
                   <?php echo $instance['show_excerpt'] ? '' : 'disabled'; ?> />
        </p>
        
        <script>
        jQuery(document).ready(function($) {
            $('#<?php echo esc_js($this->get_field_id('show_excerpt')); ?>').on('change', function() {
                $('#<?php echo esc_js($this->get_field_id('excerpt_length')); ?>').prop('disabled', !this.checked);
            });
        });
        </script>
        
        <?php
    }
    
    public function update($new_instance, $old_instance) {
        $instance = $old_instance;
        
        $instance['title'] = sanitize_text_field($new_instance['title']);
        $instance['number'] = absint($new_instance['number']);
        $instance['category'] = absint($new_instance['category']);
        $instance['show_thumbnail'] = isset($new_instance['show_thumbnail']) ? true : false;
        $instance['show_date'] = isset($new_instance['show_date']) ? true : false;
        $instance['show_excerpt'] = isset($new_instance['show_excerpt']) ? true : false;
        $instance['excerpt_length'] = absint($new_instance['excerpt_length']);
        
        return $instance;
    }
}
?>