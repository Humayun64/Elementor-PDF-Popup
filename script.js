jQuery(document).ready(function($) {
    'use strict';

    // Click handler for opening popup
    $(document).on('click', '.pdf-popup-trigger', function() {
        var $trigger = $(this);
        var pdfUrl = $trigger.data('pdf');
        var widthDesktop = $trigger.data('width-desktop');
        var heightDesktop = $trigger.data('height-desktop');
        var widthTablet = $trigger.data('width-tablet');
        var heightTablet = $trigger.data('height-tablet');
        var widthMobile = $trigger.data('width-mobile');
        var heightMobile = $trigger.data('height-mobile');
        var widgetId = $trigger.data('widget-id');

        // Validate PDF URL
        if (!pdfUrl) {
            console.error('PDF URL is missing for widget ID: ' + widgetId);
            $trigger.after('<p style="color:red;">Error: PDF URL is missing.</p>');
            return;
        }

        // Determine screen size
        var windowWidth = $(window).width();
        var isMobile = windowWidth < 768;
        var isTablet = windowWidth >= 768 && windowWidth < 1024;
        var width = isMobile ? widthMobile : (isTablet ? widthTablet : widthDesktop);
        var height = isMobile ? heightMobile : (isTablet ? heightTablet : heightDesktop);

        // Update iframe and show modal
        var $modal = $('#pdfPopupModal-' + widgetId);
        var $iframe = $('#pdfIframe-' + widgetId);
        $iframe.css({
            'width': '100%',
            'max-width': width + 'px',
            'height': height + 'px'
        });
        $iframe.attr('src', pdfUrl);
        $modal.fadeIn();

        console.log('Opening PDF popup for widget ID: ' + widgetId);
    });

    // Click handler for closing popup
    $(document).on('click', '.pdf-popup-close', function() {
        var widgetId = $(this).data('widget-id');
        var $modal = $('#pdfPopupModal-' + widgetId);
        var $iframe = $('#pdfIframe-' + widgetId);
        $modal.fadeOut();
        $iframe.attr('src', ''); // Clear iframe to stop loading
        console.log('Closing PDF popup for widget ID: ' + widgetId);
    });

    // Close modal on click outside
    $(document).on('click', '.pdf-popup-modal', function(e) {
        if ($(e.target).hasClass('pdf-popup-modal')) {
            var widgetId = $(this).find('.pdf-popup-close').data('widget-id');
            $('#pdfPopupModal-' + widgetId).fadeOut();
            $('#pdfIframe-' + widgetId).attr('src', '');
        }
    });
});