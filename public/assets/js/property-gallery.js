$('a.gallery-photo').click(function(event) {
  event.preventDefault();

  let galleryModal = new bootstrap.Modal(document.getElementById('galleryModal'), {});
  galleryModal.show();

  let slideSelected = event.target.getAttribute('data-slide');

  setTimeout(() => { $('.slider-single').slick('refresh'); }, 200);
  setTimeout(() => { $('.slider-nav').slick('refresh'); }, 200);

  $('.slider-single').slick('slickGoTo', parseInt(slideSelected));  
})