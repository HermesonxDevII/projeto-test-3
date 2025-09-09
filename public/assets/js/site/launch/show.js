$(document).on('submit', '#interesse-form-launch', function(event) {
    event.preventDefault();
    requestInterest($(event.target));
});
$(document).on('submit', '#interesse-form-launch-mobile', function(event) {
    event.preventDefault();
    requestInterest($(event.target));
});

function requestInterest(form) {

    form.find('button[type="submit"]')
        .html(
            `<div class="d-flex align-items-center justify-content-center loading">
                <div class="spinner-border"></div>
            </div>`
        )
        .attr('disabled', true);

    cleanErrorsInFormFields(form);
    var corretor_id = $('input[name="corretor_id"]').val();
    var imovel_id   = $('input[name="imovel_id"]').val();

    $.ajax({
        url: form.attr('action'),
        method: 'POST',
        data: form.serialize(),
        dataType: 'json',
        success: function(data) {
            
            Swal.fire(data.message, '', 'success')

            form.find('button[type="submit"]')
                .text('Enviar Contato')
                .attr('disabled', false);

        },
        error: function(error) {
            
            Swal.fire('Algo deu errado, por favor preencha todos os campos e tente novamente.', '', 'error')
            
            form.find('button[type="submit"]')
                .text('Enviar Contato')
                .attr('disabled', false);

            showErrorsInFormFields(form, error)
        }
    });

    $('input[name="corretor_id"]').val(corretor_id);
    $('input[name="imovel_id"]').val(imovel_id);
}


$(document).ready(function() {
    const anothersContainer = $('.another-launchs-container');

    $.ajax({
        url: anothersContainer.data('route'),
        method: 'GET',
        dataType: 'json',
        success: function(data) {
            let content = generatePropertiesCarouselContent(data)

            if (content) {
                anothersContainer
                    .find('.imovel-card-group')
                    .html(content)
                    .slick('refresh')

                anothersContainer.find('.imovel-card-slider:not(.slick-initialized)').slick({
                    dots: true,
                    arrows: true
                });
            } else {
                $(anothersContainer).find('#spotlight').children().addClass('d-none');
            }
        }
    });
})