//apenas adiciona o imóvel nos descartados
function highlightPropertyHandler(url, button) {
  $.ajax({
      url: url,
      method: 'POST',
      dataType: 'json',
      success: function(data) {
        Toast.fire({
          icon: 'success',
          title: data.message
        });
      },
      error: function(error) {
        Toast.fire({
          icon: 'warning',
          title: error.responseJSON.message
        });
      }
  });
}

function permutaPropertyHandler(url, button) {
  $.ajax({
      url: url,
      method: 'POST',
      dataType: 'json',
      success: function(data) {
        Toast.fire({
          icon: 'success',
          title: data.message
        });
      },
      error: function(error) {
        Toast.fire({
          icon: 'warning',
          title: error.responseJSON.message
        });
      }
  });
}

$('#highlight-property').on('change', function() {
    let value = $(this).is(':checked');
    let url = $(this).data('route');

    highlightPropertyHandler(url, value);
});

$('#permuta-property').on('change', function() {
    let value = $(this).is(':checked');
    let url = $(this).data('route');

    highlightPropertyHandler(url, value);
});