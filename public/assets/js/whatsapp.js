function sendWhatsappContact() {
    const form = $('#whatsappUnitModal').find('.whatsapp-send-contact-form');

    const button = form.find('.submit-button');

    button
        .html(
            '<div class="d-flex align-items-center justify-content-center loading">'+
                '<div class="spinner-border"></div>'+
            '</div>'
        )
        .attr('disabled', true);

    cleanErrorsInFormFields(form);

    $('#whatsapp-nav-tabContent')
        .find('.alert-message')
        .addClass('d-none')
        .text('');

    $.ajax({
        url: form.attr('action'),
        method: 'POST',
        data: form.serialize(),
        dataType: 'json',
        success: function(data) {
            form.fadeOut();

            form.parent()
                .find('.alert-message')
                .text(data.message)
                .hide()
                .removeClass('d-none')
                .fadeIn();

            //window.open(data.whatsapp_link, '_blank');
        },
        error: function(error) {
            showErrorsInFormFields(form, error);

            const agencyError = error.responseJSON.errors.agency_id;

            if (agencyError) {
                $('#whatsapp-nav-tabContent')
                    .find('.alert-message.alert-warning')
                    .text(agencyError)
                    .hide()
                    .removeClass('d-none')
                    .fadeIn();

                $('#nav-whatsapp-agency-tab').tab('show');
            }

            button
                .text('Enviar contato')
                .attr('disabled', false);
        }
    });
}

$(document).on('submit', '#whatsappUnitModal .whatsapp-send-contact-form', function(event) {
    event.preventDefault();
    
    sendWhatsappContact();
});

$(document).on('change', '.agency_item', function() {
    const agencyId = $('.agency_item:checked').val();

    $('.agency_input').val(agencyId);
});