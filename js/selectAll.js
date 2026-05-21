jQuery(document).ready(function() {
    jQuery(document).ajaxComplete(function() {
        var container = jQuery('#submissionsListGridContainer');
        if (container.length && !jQuery('#btnSelectAllCrossref').length) {
            
            // Get strings from localized variable or use fallbacks
            var textSelectAll = 'Select All';
            var textDeselectAll = 'Deselect All';
            
            if (typeof crossrefSelectAllStrings !== 'undefined') {
                textSelectAll = crossrefSelectAllStrings.selectAll;
                textDeselectAll = crossrefSelectAllStrings.deselectAll;
            }

            container.before(
                '<div style="padding:8px 0; margin-bottom: 10px;">' +
                '<button type="button" id="btnSelectAllCrossref" class="pkp_button">' + textSelectAll + '</button> ' +
                '<button type="button" id="btnDeselectAllCrossref" class="pkp_button">' + textDeselectAll + '</button>' +
                '</div>'
            );
        }
        
        jQuery('#btnSelectAllCrossref').off('click').on('click', function() {
            jQuery('#submissionsListGridContainer input[type="checkbox"]').prop('checked', true).trigger('change');
        });
        
        jQuery('#btnDeselectAllCrossref').off('click').on('click', function() {
            jQuery('#submissionsListGridContainer input[type="checkbox"]').prop('checked', false).trigger('change');
        });
    });
});
