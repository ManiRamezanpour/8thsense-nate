<?php
// Ensure that ACF is loaded
if (function_exists('get_field')) {
    // Load ACF fields
    $event_time = get_field('event_time');
    $event_type = get_field('event_type');

    $event_pre_title = get_field('title_text_before_shape');
    $event_shape_title = get_field('title_text_shape');
    $event_suf_title = get_field('title_text_after_shape_');

    $event_title = get_the_title();
    $event_permalink = get_permalink();
    $event_excerpt = get_the_excerpt();

    $base_url = site_url('reservation');

    // Initialize query parameters array
    $query_params = array();

    // Retrieve field values
    $event_reserve_date = get_field('event_book_date');
    $event_reserve_custom_text = get_field('event_book_custom_text');
    $event_reserve_area = get_field('event_reserve_item');

    $dateObject = DateTime::createFromFormat('d/m/Y', $event_reserve_date);

    // German days of the week
    $german_days = [
        0 => 'Sonntag', // Sunday
        1 => 'Montag',  // Monday
        2 => 'Dienstag', // Tuesday
        3 => 'Mittwoch', // Wednesday
        4 => 'Donnerstag', // Thursday
        5 => 'Freitag', // Friday
        6 => 'Samstag', // Saturday
    ];

    if ($dateObject) {
        // Get the day of the week in German
        $day_of_week = $dateObject->format('w');
        $event_day_german = $german_days[$day_of_week];
    } else {
        $event_day_german = "";
    }

    // Append to query params array if values exist
    if ($event_reserve_area) {
        $query_params['reserve'] = $event_reserve_area;
    }
    if ($event_reserve_date) {

        if ($dateObject) {
            $query_params['date'] = $dateObject->format('d.m.Y');
        }
    }
    if ($event_reserve_custom_text) {
        $query_params['custom_text'] = $event_reserve_custom_text;
    }

    // Build query string from query params array
    $query_string = http_build_query($query_params);

    // Construct the final URL
    $book_a_table_url = $base_url . '?' . $query_string;

    $event_artists = get_the_terms(get_the_ID(), 'event_artist');
    $event_artist_names = '';

    if ($event_artists && !is_wp_error($event_artists)) {
        $event_artist_names = implode(', ', wp_list_pluck($event_artists, 'name'));
    }

    $thumbnail_url = has_post_thumbnail() ? get_the_post_thumbnail_url(get_the_ID(), 'full') : EIGHTHSENSE_PLUGIN_URL . 'assets/img/Rectangle-70.png';

    $formatted_event_reserve_date = $dateObject ? $dateObject->format('d.m') : '';
?>
    <article class="event-item">
        <div class="event-preview" style="background-image: url(<?php echo esc_url($thumbnail_url); ?>);">
            <p class="event-title">
                <?php
                $pre_title_html = '';
                if (!empty($event_pre_title)) {
                    $pre_title_html = '<span class="event-title-text-pre">' . esc_html($event_pre_title) . '</span>';
                }

                $title_html = '';
                if (!empty($event_shape_title)) {
                    $title_html = '<span class="event-title-text">' . esc_html($event_shape_title) . '<svg width="386" height="117" viewBox="0 0 386 117" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M213.79 10.6999C105.606 1.6932 18.6098 22.5384 4.78769 51.3914C-16.1508 95.0976 75.0692 114.711 178.892 114.711C309.76 114.711 383.875 92.0829 383.875 58.2011C383.875 23.3616 303.811 1.69141 205.044 1.69141C193.195 1.69141 181.612 2.05548 170.407 2.75133" stroke="#E9E4E3" stroke-width="3" stroke-miterlimit="10"/></svg></span>';
                }

                $suf_title_html = '';
                if (!empty($event_suf_title)) {
                    $suf_title_html = '<span class="event-title-text-suf">' . esc_html($event_suf_title) . '</span>';
                }

                echo $pre_title_html . $title_html . $suf_title_html;
                ?>
            </p>
        </div>

        <div class="event-time">
            <p class="time-data">
                <span class="day"><?php echo esc_html($event_day_german); ?></span>
                |
                <span class="time"><?php echo esc_html($event_time); ?></span>
            </p>
            <p class="event-date"><?php echo esc_html($formatted_event_reserve_date); ?></p>
        </div>
        <div class="event-data">
            <span class="event-type"><?php echo esc_html($event_type); ?></span>
            <p class="event-artists">
                <?php
                if ($event_artists && !is_wp_error($event_artists)) {
                    foreach ($event_artists as $artist) {
                        echo '<span class="artist">' . esc_html($artist->name) . '</span>';
                        echo '<span class="seprator"> | </span>';
                    }
                }
                ?>
            </p>
        </div>
        <p class="event-exerpt"><?php echo esc_html($event_excerpt); ?></p>

        <a href="<?php echo $book_a_table_url; ?>" class="book-event">book a table</a>

        <span class="icon-holder">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 50 50" id="open-content">
                <path d="M10.1701 48L48 48L48 10.9946" stroke="#D9D9D9" stroke-width="3" stroke-linecap="round" />
                <path d="M47.2983 47.3242L2.20997 2.23588" stroke="#D9D9D9" stroke-width="3" stroke-linecap="round" />
            </svg>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 50 50" id="close-content">
                <path d="M47.0879 47.0879L1.99955 1.99955" stroke="#0A0515" stroke-width="3" stroke-linecap="round" class="close" />
                <path d="M2.00098 47.0879L47.0893 1.99955" stroke="#0A0515" stroke-width="3" stroke-linecap="round" class="close" />
            </svg>
        </span>
    </article>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const eventPreviews = document.querySelectorAll('.event-preview');
            eventPreviews.forEach(function(element) {
                const backgroundUrl = element.getAttribute('data-background-image');
                if (backgroundUrl) {
                    element.style.backgroundImage = 'url("' + backgroundUrl + '")';
                }
            });
        });
    </script>
<?php
} // End ACF check
?>