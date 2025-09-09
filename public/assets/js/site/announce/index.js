function announce() {
  cleanErrorsInFormFields($('#form-anuncie'));
  $('#send-reset-password-link-button').attr('disabled', true);

  $.ajax({
      url: $('#form-anuncie').attr('action'),
      method: 'POST',
      dataType: 'json',
      data: $('#form-anuncie').serialize(),
      success: function(data) {
          Toast.fire({
              icon: 'success',
              title: data.message
          });

          $('#announce-button').attr('disabled', false);
          $('#form-anuncie')[0].reset();
          $('#form-anuncie .selectpicker').selectpicker('val', '');
      },
      error: function(error) {
          $('#announce-button').attr('disabled', false);
          showErrorAlert(error);
          showErrorsInFormFields($('#form-anuncie'), error)
      }
  });
}

function showErrorAlert(error) {
  console.log(error)
  if (error.responseJSON.message) {
      Toast.fire({
          icon: 'warning',
          title: error.responseJSON.message
      });
      return;
  }

  Toast.fire({
      icon: 'error',
      title: 'Ocorreu um erro inesperado!'
  });
}

function formatFieldNameDotNotationToArray(fieldName) {
  customFieldName = '';

  fieldName.split('.').forEach(function(element, i) {
    if (i === 0) {
      customFieldName += element
    } else {
      customFieldName += '['+element+']'
    }
  });

  return customFieldName;
}

function showErrorsInFormFields(form, error) {
  if (error.status === 422) {
    $.each(error.responseJSON.errors, function(fieldName, error) {
      if (Array.isArray(error)) {
        error = error[0];
      }

      if (fieldName.includes('.')) {
        fieldName = formatFieldNameDotNotationToArray(fieldName);
      }

      const field = form.find(
        'input[name="'+fieldName+'"], select[name="'+fieldName+'"], select[name="'+fieldName+'[]"], textarea[name="'+fieldName+'"]'
      );

      field.addClass('is-invalid');

      const fieldErrorLocation = field.data('error-location');

      if (fieldErrorLocation) {
        $(fieldErrorLocation).append('<div class="custom-invalid-feedback">'+error+'</div>');
      } else {
        field.parent().append('<div class="invalid-feedback">'+error+'</div>');
      }
    });
  }
}

function cleanErrorsInFormFields(form) {
  form.find('input, select, textarea').removeClass('is-invalid');
  form.find('.invalid-feedback').remove();
  form.find('.custom-invalid-feedback').remove();
}

$(document).on('submit', '#form-anuncie', function(event){
  event.preventDefault();
  $('#announce-button').attr('disabled', true);
  addGoogleRecaptchaInput(this, announce);
});

$(function () {
  $('#announce-button').attr('disabled', false);
});