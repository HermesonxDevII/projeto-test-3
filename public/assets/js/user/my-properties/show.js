function requestChanges() {
    $('.request-changes-button').attr('disabled', true);

    const form = $('#request-changes-form');

    $.ajax({
        url: form.attr('action'),
        method: 'POST',
        data: form.serialize(),
        dataType: 'json',
        success: function(data) {
            $('.request-changes-button').attr('disabled', false);

            $('#editPropertyModal').modal('hide');
            $('#editPropertyConfirmationModal').modal('show'); 
        },
        error: function(error) {
            $('.request-changes-button').attr('disabled', false);
            showErrorsInFormFields(form, error);
        }
    });
}

$('#request-changes-form').on('submit', function(event) {
    event.preventDefault();
    requestChanges();
});