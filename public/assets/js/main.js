// Recarrega os sliders quando a tab é trocada - Início
$('button[data-bs-toggle="tab"]').on('shown.bs.tab', function(e) {
  let targetElementId = $(e.target).attr('data-bs-target');

  $(targetElementId).find('.slider-reloader').each(async function() {
    await $(this).slick('refresh');
  });
});

$('.du-nav-pills').find('.nav-link').on('shown.bs.tab', function(e) {
  $('.tab-content').find('.tab-pane.active').find('.slider-reloader').each(async function() {
    await $(this).slick('refresh');
  });
});
// Recarrega os sliders quando a tab é trocada - Fim

// Exibe e esconde a senha - Início
$('.password-visibility').click(function (event) {
  event.preventDefault();

  let target = $(event.target);
  console.log($(this))
  let input = target.closest('.input-group').find('input');

  if (input.attr('type') === 'password') {
    let eyeIcon = '<svg width="20" height="20" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg"><g clip-path="url(#clip0)"><path d="M1.3335 16C1.3335 16 6.66683 5.33331 16.0002 5.33331C25.3335 5.33331 30.6668 16 30.6668 16C30.6668 16 25.3335 26.6666 16.0002 26.6666C6.66683 26.6666 1.3335 16 1.3335 16Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M16 20C18.2091 20 20 18.2091 20 16C20 13.7909 18.2091 12 16 12C13.7909 12 12 13.7909 12 16C12 18.2091 13.7909 20 16 20Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></g><defs><clipPath id="clip0"><rect width="32" height="32" fill="white"/></clipPath></defs></svg>';

    input.attr('type', 'text');
    $(this).closest('.input-group-text').find('svg').html(eyeIcon);

    return;
  }
  
  let eyeOffIcon = '<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M11.7673 11.7667C11.5384 12.0123 11.2624 12.2093 10.9558 12.3459C10.6491 12.4826 10.3181 12.556 9.98239 12.562C9.64672 12.5679 9.31329 12.5061 9.00199 12.3804C8.6907 12.2547 8.40792 12.0675 8.17052 11.8301C7.93313 11.5927 7.74598 11.31 7.62024 10.9987C7.4945 10.6874 7.43276 10.3539 7.43868 10.0183C7.4446 9.68258 7.51807 9.35154 7.65471 9.04487C7.79135 8.73821 7.98836 8.46221 8.23398 8.23333M14.9507 14.95C13.5261 16.0358 11.7916 16.6374 10.0007 16.6667C4.16732 16.6667 0.833984 10 0.833984 10C1.87056 8.06825 3.30826 6.38051 5.05065 5.05L14.9507 14.95ZM8.25065 3.53333C8.82426 3.39907 9.41154 3.33195 10.0007 3.33333C15.834 3.33333 19.1673 10 19.1673 10C18.6615 10.9463 18.0582 11.8373 17.3673 12.6583L8.25065 3.53333Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M0.833984 0.833344L19.1673 19.1667" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>';

  input.attr('type', 'password');
  $(this).closest('.input-group-text').find('svg').html(eyeOffIcon);
});
// Exibe e esconde a senha - Fim

// Modais de Interação de Imóveis - Início
$('.property-delete-button').on('click', function (event) {
  event.preventDefault();
  let propertyCode = $(this).attr("data-property-code");

  var modal = new bootstrap.Modal(document.getElementById('propertyDeleteModal'), {})
  modal.show();

  $('input[name=property_code]').val(propertyCode);
});

$('.property-recycle-button').on('click', function (event) {
  event.preventDefault();
  let propertyCode = $(this).attr("data-property-code");

  var modal = new bootstrap.Modal(document.getElementById('propertyRecycleModal'), {})
  modal.show();

  $('input[name=property_code]').val(propertyCode);
});
// Modais de Interação de Imóveis - Fim

// Steps Tabs - Início
function nextTabHandler(element) {
  $(element).next().click();
}
function prevTabHandler(element) {
  $(element).prev().click();
}

$('.nextStepBtn').click(function(event) {
  event.preventDefault();

  let target = $(event.target);
  let navId = target.closest('.tab-pane.active').attr("aria-labelledby");

  let activeTab = $(`#${navId}`);

  nextTabHandler(activeTab);
});

$('.prevStepBtn').click(function(event) {
  event.preventDefault();

  let target = $(event.target);
  let navId = target.closest('.tab-pane.active').attr("aria-labelledby");

  let activeTab = $(`#${navId}`);

  prevTabHandler(activeTab);
});
// Steps Tabs - Fim

// Mudança entre modais mantendo apenas um - Fim
$('.toggle-modal').on('click', function (event) {
  event.preventDefault();

  let target = $( event.target );
  let modalToHideId = target.closest('.modal').attr('id');
  let modalToHideEl = document.querySelector(`#${modalToHideId}`);
  let modalToHide = bootstrap.Modal.getOrCreateInstance(modalToHideEl);

  modalToHide.hide();

  let modalTargetId = target.attr('data-target');
  let modalToShowEl = document.querySelector(modalTargetId);
  let modalToShow = bootstrap.Modal.getOrCreateInstance(modalToShowEl);

  modalToShow.show();
});
// Mudança entre modais mantendo apenas um - Fim

var phoneMask = function (val) {
  return val.replace(/\D/g, '').length === 11 ? '(00) 00000-0000' : '(00) 0000-00009';
},
spOptions = {
  onKeyPress: function(val, e, field, options) {
      field.mask(phoneMask.apply({}, arguments), options);
    }
};

$('.phone').mask(phoneMask, spOptions);

$('.money').mask("#.##0,00", {reverse: true});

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
              'input[name="'+fieldName+'"]:not([type="hidden"]), select[name="'+fieldName+'"], select[name="'+fieldName+'[]"], textarea[name="'+fieldName+'"]'
          )

          if (field.parent().hasClass('input-group')) {
            field.parent().addClass('is-invalid');
            field.closest('.input-group').after('<div class="invalid-feedback">'+error+'</div>');
          } else {
            field.addClass('is-invalid');
            field.parent().append('<div class="invalid-feedback">'+error+'</div>');
          }
      });
  }
}

function cleanErrorsInFormFields(form) {
  form.find('input, select, textarea').removeClass('is-invalid');
  form.find('.invalid-feedback').remove();
}

function confirmModal(message, callback) {
  //  put message into the body of modal
  $('#confirmModal').on('show.bs.modal', function (event) {
  //  store current modal reference
    var modal = $(this);

    //  update modal body help text
    modal.find('.modal-body .modal-help-text').text(message);
  });

  //  show modal ringer custom confirmation
  $('#confirmModal').modal('show');

  $('#confirmModal button.ok').off().on('click', function() {
     // close window
     $('#confirmModal').modal('hide');

     // and callback
     callback(true);
  });

  $('#confirmModal button.cancel').off().on('click', function() {
     // close window
     $('#confirmModal').modal('hide');
     // callback
     callback(false);
  });
}

$('.user-panel-logout-button').on('click', function() {
  $('.user-panel-logout-form').trigger('submit')
});

$(function() {
  $('.slider-reloader.slick-initialized').slick('refresh');

  if ($('#newsletter-email-input').hasClass('is-invalid')) {
    $('html, body').animate({
      scrollTop: $('#footer').offset().top
    }, 500);
  }

  $('form:not(".form-ajax")').on('submit', function(event) {
    event.preventDefault();
    $(this).find('button[type="submit"]').prop('disabled', true);
    $(this).unbind('submit');
    $(this).trigger('submit');
  })
});