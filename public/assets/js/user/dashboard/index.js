//remove o imóvel dos favoritos e exclui o item do carousel
function removePropertyItemFromFavoritesCarousel(url, button, carousel) {
    $.ajax({
        url: url,
        method: 'DELETE',
        dataType: 'json',
        success: function(data) {
            const propertyFavoriteItem = $('.property-favorite-item-' + data.imovel_id);
            carousel.slick('slickRemove', propertyFavoriteItem.index());
  
            Toast.fire({
              icon: 'success',
              title: data.message
            });
        },
        error: function(error) {
          if (error.responseJSON.message) {
            Toast.fire({
              icon: 'warning',
              title: error.responseJSON.message
            });
          }
  
          $(button).removeClass('processing');
        }
    });
}

function deleteAlert(button) {
  const form = $('#delete-alert-form');

  const url = $(button).data('route');

  $(button).css('pointer-events', 'none');

  form.attr('action', url).trigger('submit');
}
  
$(document).on('click', '.favorites-delete-button-from-carousel:not(.processing)', function() {
    $(this).addClass('processing');

    const button = this;

    confirmModal('Deseja remover o imóvel da sua lista de favoritos?', function(confirmation) {
        if (confirmation) {
            const url = $(button).data('route-destroy');
            const carouselId = $(button).data('carousel-id');
            removePropertyItemFromFavoritesCarousel(url, button, $('#' + carouselId));
            return;
        }
        $(button).removeClass('processing');
    });
});

$(document).on('click', '.delete-alert-button', function() {
  const button = $(this);

  confirmModal('Tem certeza que deseja excluir este aviso?', function(confirmation) {
    if (confirmation) {
      deleteAlert(button);
    }
  });
});