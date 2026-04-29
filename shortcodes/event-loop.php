<?php
class Eight_Sense_Event_Loop
{
    public function __construct()
    {
        add_action('init', array($this, 'register_shortcode'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_assets'));
        add_action('wp_ajax_get_events_by_month', array($this, 'get_events_by_month'));
        add_action('wp_ajax_nopriv_get_events_by_month', array($this, 'get_events_by_month'));
    }

    public function register_shortcode()
    {
        add_shortcode('event_loop', array($this, 'event_loop_shortcode'));
    }

    public function enqueue_assets()
    {
        wp_enqueue_style('event-loop-css', EIGHTHSENSE_PLUGIN_URL . 'assets/css/event-loop.css');
        wp_enqueue_script('event-loop-js', EIGHTHSENSE_PLUGIN_URL . 'assets/js/event-loop.js', array('jquery'), '', true);

        wp_localize_script('event-loop-js', 'eventLoopAjax', array(
            'ajaxurl' => admin_url('admin-ajax.php'),
            'security' => wp_create_nonce('event-loop-ajax-nonce')
        ));
    }

    public function event_loop_shortcode($atts)
    {
        $atts = shortcode_atts(
            array(
                'month' => '',
                'ajax_month' => 'false',
                'months' => '',
				'upcoming' => 'false',
            ),
            $atts,
            'event_loop'
        );
		
		// Map month numbers to slugs
		$month_slugs = [
			'01' => 'jan', '02' => 'feb', '03' => 'mar', '04' => 'apr',
			'05' => 'may', '06' => 'jun', '07' => 'jul', '08' => 'aug',
			'09' => 'sep', '10' => 'oct', '11' => 'nov', '12' => 'dec',
		];
		
		// Determine current month slug
		$current_month_numeric = current_time('m');
		$current_month_slug = $month_slugs[$current_month_numeric];
		
		// If ajax_month is enabled but no upcoming or month specified, default to showing upcoming events
		if ($atts['ajax_month'] === 'true' && empty($atts['month']) && $atts['upcoming'] !== 'true') {
			$atts['upcoming'] = 'true';
		}
		
		$current_date = current_time('Y-m-d'); // Adjusted to Y-m-d format for direct comparison
		$args = array(
			'post_type' => 'events',
			'posts_per_page' => 12, 
			'orderby' => 'meta_value',
			'meta_key' => 'event_book_date',
			'order' => 'ASC',
		);

        if (!empty($atts['month'])) {
            $args['tax_query'] = array(
                array(
                    'taxonomy' => 'event_month',
                    'field' => 'slug',
                    'terms' => $atts['month'],
                ),
            );
        }
		
		if ($atts['upcoming'] === 'true') {
			// Convert current date to match the ACF date field format
			$current_date = current_time('d/m/Y');
			$args['posts_per_page'] = 3; // Show only 3 upcoming
			$args['meta_query'] = array(
				array(
					'key' => 'event_book_date',
					'value' => DateTime::createFromFormat('d/m/Y', $current_date)->format('Y-m-d'),
					'compare' => '>=',
					'type' => 'DATE',
				),
			);
		}

        $events_query = new WP_Query($args);

        ob_start();

        if ($events_query->have_posts()) {
            echo '<div id="eightthsense_event-loop">';
            while ($events_query->have_posts()) {
                $events_query->the_post();
                include EIGHTHSENSE_PLUGIN_PATH . 'templates/event-loop-design.php';
            }
            echo '</div>';
            wp_reset_postdata();
        } else {
            return;
        }
		
// Determine next month for filter
        $current_year = current_time('Y');
        $next_month_numeric = (int)$current_month_numeric + 1;
        $next_month_year = $current_year;
        
        // Adjust for December to January transition
        if ($next_month_numeric > 12) {
            $next_month_numeric = 1;
            $next_month_year += 1;
        }

        // Determine next month slug
        $next_month_numeric_formatted = sprintf("%02d", $next_month_numeric); // Ensure two-digit format
        $next_month_slug = isset($month_slugs[$next_month_numeric_formatted]) ? $month_slugs[$next_month_numeric_formatted] : '';

        if ($atts['ajax_month'] === 'true') {
            echo '<div id="eightthsense_event-months">';

            // Show only current and next month for filtering
            if (!empty($current_month_slug)) {
                echo '<span class="event-month" data-month="' . esc_attr($current_month_slug) . '">' . esc_html($current_month_slug) . '</span>';
            }
            if (!empty($next_month_slug)) {
                echo '<span class="event-month" data-month="' . esc_attr($next_month_slug) . '">' . esc_html($next_month_slug) . '</span>';
            }
            
            echo '</div>';
        }

        return ob_get_clean();
    }

    public function get_events_by_month()
    {
        check_ajax_referer('event-loop-ajax-nonce', 'security');

        $month = sanitize_text_field($_POST['month']);
        
        // Map month slugs to numbers
        $month_map = [
            'jan' => '01', 'feb' => '02', 'mar' => '03', 'apr' => '04',
            'may' => '05', 'jun' => '06', 'jul' => '07', 'aug' => '08',
            'sep' => '09', 'oct' => '10', 'nov' => '11', 'dec' => '12',
        ];
        
        $month_num = isset($month_map[$month]) ? $month_map[$month] : '';
        
        // Get current date for comparison (using WordPress timezone)
        $current_date = DateTime::createFromFormat('d/m/Y', current_time('d/m/Y'));
        
		// Get all events and filter in PHP
		$args = array(
			'post_type' => 'events',
			'posts_per_page' => 100,
			'orderby' => 'meta_value',
			'meta_key' => 'event_book_date',
			'order' => 'ASC',
		);
		
        $events_query = new WP_Query($args);
        ob_start();
        
        $upcoming_events = array();
        
        if ($events_query->have_posts()) {
            while ($events_query->have_posts()) {
                $events_query->the_post();
                
                // Get the event date and filter for upcoming events in the selected month
                $event_date_str = get_field('event_book_date');
                if ($event_date_str) {
                    // Parse date in DD/MM/YYYY format
                    $event_date = DateTime::createFromFormat('d/m/Y', $event_date_str);
                    
                    // Check if date is valid and in the correct month and is upcoming
                    if ($event_date) {
                        $event_month = $event_date->format('m');
                        
                        // Match month and check if event is today or in the future
                        if ($event_month === $month_num && $event_date >= $current_date) {
                            $upcoming_events[] = get_the_ID();
                        }
                    }
                }
            }
            wp_reset_postdata();
            
            // Now display only upcoming events
            if (!empty($upcoming_events)) {
                foreach ($upcoming_events as $event_id) {
                    $post = get_post($event_id);
                    setup_postdata($post);
                    include EIGHTHSENSE_PLUGIN_PATH . 'templates/event-loop-design.php';
                }
                wp_reset_postdata();
            } else {
                echo '<span class="no-event-found">No upcoming events found for ' . esc_html($month) . '.</span>';
            }
        } else {
            echo '<span class="no-event-found">No events found.</span>';
        }
        
        wp_die();
    }
}

$eight_sense_event_loop = new Eight_Sense_Event_Loop();
