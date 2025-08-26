<?php
/*
Plugin Name: Daily Quotes
Description: Displays a new aesthetic quote daily at the top of the website, below the site name.
Version: 1.0
Author: khushboo
*/

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Enqueue CSS and JS
function dq_enqueue_scripts() {
    wp_enqueue_style('daily-quotes-style', plugins_url('assets/style.css', __FILE__));
    wp_enqueue_script('daily-quotes-script', plugins_url('assets/script.js', __FILE__), array('jquery'), '1.0', true);
}
add_action('wp_enqueue_scripts', 'dq_enqueue_scripts');

// Function to get daily quote
function dq_get_daily_quote() {
    $quotes = array(
        // Happiness
        "Embrace the joy of small moments, for they weave the tapestry of a happy life.",
        "Happiness blooms where kindness is planted.",
        "A smile is the shortest distance between two hearts.",
        "Find joy in the ordinary, and life becomes extraordinary.",
        "Let your heart dance to the rhythm of your dreams.",
        // Health
        "A healthy body is the canvas for a vibrant soul.",
        "Nourish your body with love, and it will carry you far.",
        "Breathe deeply, live fully, love endlessly.",
        "Wellness is the harmony of mind, body, and spirit.",
        "Every step you take is a step toward a stronger you.",
        // Environment
        "The earth whispers beauty; listen with your heart.",
        "Plant a seed today, and tomorrow blooms with hope.",
        "Nature’s embrace is the warmest hug you’ll ever receive.",
        "Protect the earth, for it cradles all our dreams.",
        "Every leaf tells a story of resilience and renewal.",
        // Daily Life
        "Each dawn brings a canvas for new beginnings.",
        "Life is a mosaic of moments; make each one count.",
        "In the quiet of routine, find the spark of purpose.",
        "The beauty of life lies in its simple, fleeting moments.",
        "Chase dreams, not deadlines, for a life well-lived."
    );

    // Use the day of the year to select a quote
    $day_of_year = date('z'); // 0 to 365
    $quote_index = $day_of_year % count($quotes); // Ensures no repetition within cycle
    return $quotes[$quote_index];
}

// Add quote to the top of the content
function dq_add_quote_to_content($content) {
    if (is_single() || is_page() || is_home()) {
        $quote = dq_get_daily_quote();
        $quote_html = '<div id="daily-quote" class="daily-quote"><p>' . esc_html($quote) . '</p></div>';
        // Prepend quote to content
        $content = $quote_html . $content;
    }
    return $content;
}
add_filter('the_content', 'dq_add_quote_to_content');

// Add shortcode for manual placement
function dq_quote_shortcode() {
    $quote = dq_get_daily_quote();
    return '<div id="daily-quote" class="daily-quote"><p>' . esc_html($quote) . '</p></div>';
}
add_shortcode('daily_quote', 'dq_quote_shortcode');

// Add quote below site title in header (for themes using wp_head)
function dq_add_quote_to_header() {
    if (is_admin()) {
        return; // Don't display in admin
    }
    ?>
    <script>
        jQuery(document).ready(function($) {
            var quoteHtml = $('#daily-quote').length ? $('#daily-quote').detach() : $('<div id="daily-quote" class="_daily-quote"><p><?php echo esc_js(dq_get_daily_quote()); ?></p></div>');
            // Insert after site title or header
            if ($('.site-title').length) {
                $('.site-title').after(quoteHtml);
            } else if ($('header').length) {
                $('header').first().append(quoteHtml);
            } else {
                $('body').prepend(quoteHtml);
            }
        });
    </script>
    <?php
}
add_action('wp_head', 'dq_add_quote_to_header');
?>