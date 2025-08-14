/**
 * Admin JavaScript for Onward Lab
 */
(function($) {
    'use strict';

    // Function to toggle visibility of fields based on settings
    function toggleFieldsVisibility() {
        var masterEnabled = $('#onward_lab_master_enable').is(':checked');
        var mode = $('#onward_lab_mode').val();

        // Toggle mode field visibility
        $('.onward-lab-mode-field').toggle(masterEnabled);

        // Toggle jQuery fields visibility
        $('.onward-lab-jquery-fields').toggle(masterEnabled && mode === 'jquery');

        // Toggle Lenis fields visibility
        $('.onward-lab-lenis-fields').toggle(masterEnabled && mode === 'lenis');
    }

    // Initialize when document is ready
    $(document).ready(function() {
        // Initial toggle
        toggleFieldsVisibility();

        // Toggle on master enable change
        $('#onward_lab_master_enable').on('change', toggleFieldsVisibility);

        // Toggle on mode change
        $('#onward_lab_mode').on('change', toggleFieldsVisibility);
    });

})(jQuery);

