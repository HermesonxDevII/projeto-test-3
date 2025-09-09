function getSelectedLocations() {
    const selectedLocations = $('.location_or_code').data('selected-locations');
  
    $.each(selectedLocations, function(i, element) {
      $('.location_or_code').tokenfield('createToken', {
        value: element.value,
        label: element.label,
        type: element.type
      });
    });
}

$(document).on('change', '#locations_ids', function() {
    const locations = $('#alerts-form').find('.location_or_code').tokenfield('getTokens');

    const locationsIds = [];

    $.each(locations, function(i, element) {
        locationsIds.push(element['type'] + '_' + element['value']);
    });

    $('#locations').val(locationsIds);
});

$(function() {
    getSelectedLocations();
});