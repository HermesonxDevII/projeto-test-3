function sendNewsletterFooterForm() {
  console.log('siod')
  const form = $('#newsletter-footer-form');

  form.find('button[type="submit"]')
      .html(
          '<div class="d-flex align-items-center justify-content-center loading">'+
              '<div class="spinner-border"></div>'+
          '</div>'
      )
      .attr('disabled', true);

  $.ajax({
      url: form.attr('action'),
      method: 'POST',
      data: form.serialize(),
      dataType: 'json',
      success: function(data) {
        Toast.fire({
          icon: 'success',
          title: data.message
        });

        form.find('input').val("");

        form.find('button[type="submit"]')
          .text('Cadastrar')
          .attr('disabled', false);
      },
      error: function(error) {
        if (error.responseJSON.message) {
          Toast.fire({
            icon: 'warning',
            title: error.responseJSON.errors.email_newsletter[0]
          });
        }

        form.find('button[type="submit"]')
          .text('Cadastrar')
          .attr('disabled', false);

      }
  });
}

$(document).on('submit', '#newsletter-footer-form', function(event) {
  event.preventDefault();
  sendNewsletterFooterForm();
});