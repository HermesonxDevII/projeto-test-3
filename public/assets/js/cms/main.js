// Image Preview - Início
$('.img-upload-input').on('change', function (event) {
  let [file] = event.target.files;
  let target = $(event.target);
  let imgUploadPreview = target.closest('.img-upload-preview-group').find('.img-upload-preview');
  
  let btnFileInput = target.closest('.img-upload-preview-group').find('.btn-file-input')[0];
  let limit = 14;
  let dotsOrEmpty = file.name.length > limit ? '...' : '';
  console.log(file)
  btnFileInput.innerHTML = file.name.substring(0, limit) + dotsOrEmpty;

  if (file) {
    imgUploadPreview.html(`<img src="${URL.createObjectURL(file)}">`);
  }
});
// Image Preview - Fim

// Image Preview - Início
var toggleFormContentBtns = document.getElementsByClassName("toggleFormContentBtn");

const handlerFormContentBtn = (event) => {
  event.preventDefault();
  
  let target = $(event.target);
  let targetElementId = target.data('target');
  let type = target.data('type');
  
  if (type === 'show') {

    let format = target.data('format');
    $(targetElementId).find('input[type=hidden]').remove();

    if (format === 'create') {
      $(targetElementId).find('form').attr('method', 'POST');
      // $(targetElementId).find('.add-edit-item-title').text('Adicionar novo');
      $(targetElementId).find('.visible-edit').hide();
      $(targetElementId).find('.visible-create').show();
    } else {
      $(targetElementId).find('form').attr('method', 'PUT');
      $(targetElementId).find('form').append(`<input type="hidden" name="" value="${target.data('code')}">`);
      // $(targetElementId).find('.add-edit-item-title').text('Editar Banner');
      $(targetElementId).find('.visible-create').hide();
      $(targetElementId).find('.visible-edit').show();
    }    
    
    $(targetElementId).slideDown();

  } else {
    $(targetElementId).slideUp();
  }

}

Array.from(toggleFormContentBtns).forEach(function(element) {
  element.addEventListener('click', handlerFormContentBtn);
});

// Image Preview - Fim

// Modal de exclusão - Início
const showDeleteModal = (event) => {
  event.preventDefault();

  let target = event.target.localName === "a" ? $(event.target) : $(event.target).closest("a");

  let route = target.data("route");
  let name = target.data("name");
  let modalId = target.attr('href');

  var modal = new bootstrap.Modal(document.querySelector(modalId), {});

  modal.show();

  $(modalId).find('form').attr('action', route);
  $(modalId).find('#modalName').html(name);   
}
// Modal de exclusão - Fim

$(function() {
  // Travar formulário após o envio - Início
  $('form:not(".form-ajax")').on('submit', function(event) {
    event.preventDefault();
    $(this).find('[type="submit"]').prop('disabled', true);
    $(this).unbind('submit');
    $(this).trigger('submit');
  })
  // Travar formulário após o envio - Fim
});

var phoneMask = function (val) {
  return val.replace(/\D/g, '').length === 11 ? '(00) 00000-0000' : '(00) 0000-00009';
},
spOptions = {
  onKeyPress: function(val, e, field, options) {
      field.mask(phoneMask.apply({}, arguments), options);
    }
};

$('.phone').mask(phoneMask, spOptions);