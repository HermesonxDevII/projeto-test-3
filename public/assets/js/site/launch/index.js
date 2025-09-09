function getHighlightedProperties() {
    const highlightedLaunchsContainer = $('.highlighted-launchs-container');
    highlightedLaunchsContainer.html(
        `<div class="d-flex justify-content-center align-items-center gap-2">
            <div class="spinner-border" role="status" aria-hidden="true">
            <span class="visually-hidden">Carregando...</span>
            </div>
        </div>`
    )

    $.ajax({
        url: highlightedLaunchsContainer.data('route'),
        method: 'GET',
        dataType: 'json',
        success: function(data) {

            let content = generatePropertiesCarouselContent(data);

            highlightedLaunchsContainer.html(content).slick('refresh');

            highlightedLaunchsContainer.find('.imovel-card-slider:not(.slick-initialized)').slick({ dots: true });
        },
        error: function(error) {
            if (error.status === 404) {
                highlightedLaunchsContainer.html(
                    `<div class="d-flex justify-content-center align-items-center gap-2">
                        Nenhum imóvel de lançamento encontrado.
                    </div>`
                )
            }
        }
    });
}

function getDistrict_or_city_id(){
    let city_id =    $('.highlighted-launchs-city-select.selectpicker').val();
    let city = city_id.split('_');
    return city[1];
}

$(document).on('change','.highlighted-launchs-city-select.selectpicker',function(){
    let select = $('.highlighted-launchs-city-select.selectpicker');
    let data = getDistrict_or_city_id();
    const div = select.parents('section').find('.district-tag-group');
    div.html(
        `<div class="d-flex justify-content-center align-items-center gap-2">
            <div class="spinner-border" role="status" aria-hidden="true">
            <span class="visually-hidden">Carregando...</span>
            </div>
        </div>`
    );

    $.ajax({
        url: select.data('route'),
        method: 'GET',
        data: {'city':data},
        dataType: 'json',
        success: function(data) {

            let pills = '';
            $.each(data, function(index, item){
                pills +=
                `<a href="${item.route}">
                    <span class="badge rounded-pill district-tag">${item.bairro.nome}</span>
                </a>`;
            });

            div.html(pills);
        },
        error: function(error) {
            if (error.status === 404) {
                div.html('');
                console.log('Nenhum dado encontrado');
            }
        }
    });
})
