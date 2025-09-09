// Configuração de CSRF para requisições AJAX - Início
$.ajaxSetup({
  headers:
  { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
});
// Configuração de CSRF para requisições AJAX - Fim

// Configuração do Switch Alert - Início
const Toast = Swal.mixin({
  toast: true,
  position: 'top-end',
  showConfirmButton: false,
  timer: 3000,
  timerProgressBar: true,
  showCloseButton: true,
  didOpen: (toast) => {
      toast.addEventListener('mouseenter', Swal.stopTimer)
      toast.addEventListener('mouseleave', Swal.resumeTimer)
  }
})
// Configuração do Switch Alert - Fim

// Menu mobile - Início
var menuButton = document.getElementById('menu-button');

//verificando se o botão existe
if (menuButton) {
  const handlerMobileMenu = (event) => {
    if (event.type === 'touchstart') event.preventDefault();

    var nav = document.getElementById('navbar');
    nav.classList.toggle('opened');

    var body = document.body;
    body.style.cssText = nav.classList.contains('opened') 
      ? 'overflow-y:hidden' : 'overflow-y:auto';
  }

  menuButton.addEventListener('click', handlerMobileMenu);
  menuButton.addEventListener('touchstart', handlerMobileMenu);
}

$( window ).resize(function() {
  if($(this).width() > 1399) {
    var nav = document.getElementById('navbar');
    nav.classList.remove('opened');

    var body = document.body;
    body.style.cssText = 'overflow-y:auto';
  }
});
// Menu mobile - Fim

//Desabilita o botão ao enviar o formulário (exceto AJAX) - Início
$('form:not(".form-ajax")').on('submit', function(event) {
  event.preventDefault();
  $(this).find('button[type="submit"]').prop('disabled', true);
  $(this).unbind('submit');
  $(this).trigger('submit');
})
//Desabilita o botão ao enviar o formulário (exceto AJAX) - Fim
