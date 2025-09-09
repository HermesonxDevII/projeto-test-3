function sendConfirmationEmail() {
    $('.send-confirmation-mail-button').attr('disabled', true);

    $.ajax({
        url: $('.send-confirmation-mail-button').data('route'),
        method: 'POST',
        dataType: 'json',
        success: function(data) {
            Toast.fire({
                icon: 'success',
                title: 'Link de confirmação enviado!'
            });

            $('.info .icon').html(`
                <svg width="100" height="100" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="50" cy="50" r="50" fill="#CF2929" fill-opacity="0.21"/>
                    <path d="M70.6667 29L47.75 51.9167" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M70.6667 29L56.0833 70.6667L47.75 51.9167L29 43.5833L70.6667 29Z" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>`
            );

            $('.info .title').text('Confirmação enviada');

            $('.info .description').text('Acesse seu e-mail de cadastro e clique no link para confirmar');

            $('.info .send-confirmation-mail-button')
                .text('Enviar novamente')
                .attr('disabled', false);
        },
        error: function(error) {
            $('.send-confirmation-mail-button').attr('disabled', false);

            if (error.responseJSON.message) {
                Toast.fire({
                    icon: 'warning',
                    title: error.responseJSON.message
                });
            } else {
                Toast.fire({
                    icon: 'error',
                    title: 'Erro ao enviar e-mail de confirmação!'
                });
            }
        }
    });
}

$(document).on('click', '.send-confirmation-mail-button', function() {
    sendConfirmationEmail();
});