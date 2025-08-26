jQuery(document).ready(function($) {
    // Ensure quote updates daily
    function updateDailyQuote() {
        var today = new Date().toDateString();
        var lastUpdate = localStorage.getItem('quoteLastUpdate');
        var lastQuote = localStorage.getItem('quoteText');

        if (lastUpdate !== today) {
            $.ajax({
                url: '<?php echo admin_url('admin-ajax.php'); ?>',
                type: 'POST',
                data: {
                    action: 'get_daily_quote'
                },
                success: function(response) {
                    $('#daily-quote p').fadeOut(300, function() {
                        $(this).text(response).fadeIn(300);
                        localStorage.setItem('quoteText', response);
                        localStorage.setItem('quoteLastUpdate', today);
                    });
                }
            });
        } else if (lastQuote) {
            $('#daily-quote p').text(lastQuote);
        }
    }

    // Check if quote exists and update if necessary
    if ($('#daily-quote').length) {
        updateDailyQuote();
    }
});

// AJAX handler for getting daily quote
wp_localize_script('daily-quotes-script', 'dailyQuotesAjax', {
    ajaxurl: '<?php echo admin_url('admin-ajax.php'); ?>'
});