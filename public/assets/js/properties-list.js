// Ver mais filtros - Início
$('.btn-see-more-filters').on('click', function (event) {
  event.preventDefault();

  let target = $(event.target);

  var filterContent = target.closest('.filter-properties-content');
  filterContent.toggleClass('expanded');
});
// Ver mais filtros - Fim

// Filtros Mobile - Início
var filterButton = document.getElementById('filter-mobile-btn');
var closeModalButton = $('#filterModal').find('.btn-close')[0];
var filterModal = new bootstrap.Modal(document.getElementById("filterModal"), {});

const showMobileFilter = (event) => {
  if (event.cancelable && event.type === 'touchstart') event.preventDefault();

  filterModal.show();
  menuButton.classList.toggle('invisible');
}

const closeMobileFilter = (event) => {
  if (event.cancelable && event.type === 'touchstart') event.preventDefault();

  filterModal.hide();
  menuButton.classList.toggle('invisible');
}

filterButton.addEventListener('click', showMobileFilter);
filterButton.addEventListener('touchstart', showMobileFilter);
closeModalButton.addEventListener('click', closeMobileFilter);
closeModalButton.addEventListener('touchstart', closeMobileFilter);

$(window).on('resize', function() {
  if ($('#filterModal').hasClass('show') && $(window).width() > 992) {
    closeMobileFilter();
  }
});
// Filtros Mobile - Fim
