//apenas adiciona o imóvel aos  favoritos
function favoriteStore(url, button) {
    $.ajax({
        url: url,
        method: 'POST',
        dataType: 'json',
        success: function (data) {
            favoriteTag = $(button).find('.favorite-tag');

            $(favoriteTag).addClass('favorited');

            Toast.fire({
                icon: 'success',
                title: data.message
            });

            $(button).removeClass('processing');
        },
        error: function (error) {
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

//apenas remove o imóvel dos favoritos
function favoriteDestroy(url, button) {
    $.ajax({
        url: url,
        method: 'DELETE',
        dataType: 'json',
        success: function (data) {
            favoriteTag = $(button).find('.favorite-tag');

            $(favoriteTag).removeClass('favorited');

            Toast.fire({
                icon: 'success',
                title: data.message
            });

            $(button).removeClass('processing');
        },
        error: function (error) {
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

//apenas adiciona o imóvel nos descartados
function trashStore(url, button) {
    $.ajax({
        url: url,
        method: 'POST',
        dataType: 'json',
        success: function (data) {
            trashTag = $('.trash-button-' + data.imovel_id).find('.trash-tag');

            $(trashTag).addClass('trashed');

            Toast.fire({
                icon: 'success',
                title: data.message
            });

            $(button).removeClass('processing');
        },
        error: function (error) {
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

//apenas remove o imóvel dos descartados
function trashDestroy(url, button) {
    $.ajax({
        url: url,
        method: 'DELETE',
        dataType: 'json',
        success: function (data) {
            trashTag = $('.trash-button-' + data.imovel_id).find('.trash-tag');

            $(trashTag).removeClass('trashed');

            Toast.fire({
                icon: 'success',
                title: data.message
            });

            $(button).removeClass('processing');
        },
        error: function (error) {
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

//adiciona o imóvel aos descartados e remove do carousel
function trashAndRemoveFromCarousel(url, button, carousel) {
    $.ajax({
        url: url,
        method: 'POST',
        dataType: 'json',
        success: function (data) {
            const carousel = $(button).closest('.imovel-card-group');
            const propertyIndex = carousel.find('.property-item-' + data.imovel_id);
            carousel.slick('slickRemove', propertyIndex.index());

            carousel.find('.imovel-card-slider').slick('refresh');

            Toast.fire({
                icon: 'success',
                title: data.message
            });
        },
        error: function (error) {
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


function getHighlightedPropertiesPaginated() {
    const dataContainer = $('#highlighted-properties-list .paginator');
    const listContainerId = dataContainer.closest('.list-container').attr('id');
    const loadingLayout = `
      <div class="d-flex justify-content-center align-items-center gap-2">
        <div class="spinner-border" role="status" aria-hidden="true">
          <span class="visually-hidden">Carregando...</span>
        </div>
      </div>
    `;

    const scrollToTop = (containerId) => {
      $([document.documentElement, document.body]).animate({
        scrollTop: $(`#${containerId}`).offset().top - 100
      }, 100);
    }

    dataContainer.pagination({
        dataSource: $('#highlighted-properties-list').data('route'),
        pageSize: 20,
        locator: 'data',
        totalNumberLocator: function(response) {
            return response.total
        },
        showPrevious: true,
        showNext: true,
        pageRange: 1,
        prevText: '',
        nextText: '',
        ulClassName: 'pagination',
        alias: {
            pageNumber: 'page',
            pageSize: 'limit'
        },
        afterPreviousOnClick: function() {
          scrollToTop(listContainerId);
        },
        afterNextOnClick: function() {
          scrollToTop(listContainerId);
        },
        afterPageOnClick: function() {
          scrollToTop(listContainerId);
        },
        ajax: {
            beforeSend: function () {
                dataContainer.parent().prev().html(loadingLayout);
                dataContainer.parent().hide();
            }
        },
        callback: function (data, pagination) {
            let dataHtml = '';
            
            $.each(data, function (i, item) {
                dataHtml += generatePropertiesCard(item);
            });

            dataContainer.parent().prev().html(dataHtml);

            $('.imovel-card-slider:not(.slick-initialized)').slick({
                dots: true,
                arrows: true
            });

            dataContainer.parent().show();
        },
        formatAjaxError: function (error, textStatus, errorThrown) {
            if (error.status) {
                dataContainer.parent().prev().html('<span class="h4">Nenhum imóvel encontrado.</span>');
            }

        }
    });
}

function generatePropertiesCard(item) {

    let proximitiesLocationTags = '';

        if (item.proximidades.length === 0) {
            proximitiesLocationTags += '<span class="badge"></span>';
        }

        item.proximidades.forEach(prox => {
            proximitiesLocationTags += `<span class="badge rounded-pill bg-main-dark">${prox}</span>`;
        });

        if (item.possui_mais_de_3_proximidades) {
            proximitiesLocationTags += '<span class="badge rounded-circle bg-main-dark">+</span>';
        }


    let propertyPhotos = '';
    if (item.imagens_lancamento && item.imagens_lancamento.length) {
        item.imagens_lancamento.forEach(img => {
        propertyPhotos += `
        <div class="imovel-img">
            <a href="${item.show_route}" class="stretched-link" target="_blank" rel="noopener noreferrer"></a>
            <img src="${img}" class="card-img-top" alt="...">
            </div>
        `;
        });
    }else{
        item.imovel_fotos.forEach(img => {
        propertyPhotos += `
            <div class="imovel-img">
            <a href="${item.show_route}" class="stretched-link" target="_blank" rel="noopener noreferrer"></a>
            <img src="https://s3-sa-east-1.amazonaws.com/miranttebr/fotos/${img.arquivo}" class="card-img-top" alt="...">
            </div>
        `;
        });
    }

    let tourvirtual = '';

    if (item.tourvirtual) {
        tourvirtual =
            `<a href="${item.show_route + '#property-media'}" target="_blank" rel="noopener noreferrer">
                <span class="badge rounded-pill virtual-tour-tag">
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.06299 7.06787H8.84159V8.84647" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M2.43848 8.4907H4.21708V6.7121" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M8.84176 7.21011C8.59276 7.49469 8.34375 7.77926 8.05918 8.06384C5.56913 10.5539 2.61665 11.6922 1.47834 10.5539C0.340039 9.41558 1.44277 6.4631 3.96839 3.97305C6.49401 1.48301 9.41091 0.344704 10.5492 1.48301C11.0472 1.98102 11.1184 2.7636 10.8338 3.72405" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.21716 8.31348C4.11045 8.24233 4.0393 8.13562 3.93259 8.0289C1.44254 5.53886 0.304238 2.58638 1.44254 1.44807C2.58085 0.309766 5.53333 1.4125 8.02337 3.93812C10.5134 6.46373 11.6517 9.38064 10.5134 10.5189C9.90869 11.1237 8.80596 11.0881 7.52537 10.5545" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Visita virtual
                </span>
            </a>`
    }

    let buttons = '';

    const trashButtonContent =
        `<span class="badge rounded-circle trash-tag">
        <svg width="14" height="14" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 3.5H1.91667H11.25" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.66699 3.50002V2.33335C3.66699 2.02393 3.78991 1.72719 4.0087 1.5084C4.22749 1.2896 4.52424 1.16669 4.83366 1.16669H7.16699C7.47641 1.16669 7.77316 1.2896 7.99195 1.5084C8.21074 1.72719 8.33366 2.02393 8.33366 2.33335V3.50002M10.0837 3.50002V11.6667C10.0837 11.9761 9.96074 12.2729 9.74195 12.4916C9.52316 12.7104 9.22641 12.8334 8.91699 12.8334H3.08366C2.77424 12.8334 2.47749 12.7104 2.2587 12.4916C2.03991 12.2729 1.91699 11.9761 1.91699 11.6667V3.50002H10.0837Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.83301 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.16699 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </span>`

    if (item.trash_route_store) {
        buttons +=
            `<a
        class="trash-and-remove-from-carousel-button cursor-pointer"
        data-route-store="${item.trash_route_store}"
        >
        ${trashButtonContent}
        </a>`;
    } else {
        buttons +=
            `<a
        class="cursor-pointer"
        href="#loginModal"
        data-bs-toggle="modal"
        >
        ${trashButtonContent}
        </a>`;
    }

    const favoriteButtonContent =
        `<span class="badge rounded-circle favorite-tag ${item.hasFavorited ? 'favorited' : ''}">
        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="feather feather-heart"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
    </span>`

    if (item.favorite_route_store && item.favorite_route_destroy) {
        buttons +=
            `<a
        class="cursor-pointer favorite-button"
        data-route-store="${item.favorite_route_store}"
        data-route-destroy="${item.favorite_route_destroy}"
        >
        ${favoriteButtonContent}
        </a>`
    } else {
        buttons +=
            `<a
        class="cursor-pointer"
        href="#loginModal"
        data-bs-toggle="modal"
        >
        ${favoriteButtonContent}
        </a>`
    }

    let route_array = item.show_route.split('/');

    let valorformatado = item.valor_venda_ou_locacao;
    let valorVendaOuLocacao = valorformatado.toLocaleString('pt-BR', { minimumFractionDigits: 2 });

    let valorPromo = parseFloat(item.valor_promo);

    var valorNumerico = parseFloat(item.valor_promo);

    var valorFormatado = valorNumerico.toLocaleString('pt-BR', { style: 'decimal', });

    let from = '';

    let pill_promo = '';

    if ((valorPromo != null && valorFormatado != '0') && valorPromo < valorVendaOuLocacao) {
        pill_promo = `<span class="badge rounded-pill bg-main-dark bg-launch" style="background-color: #FFF;color: #000;font-weight: 500;">Baixou o preço</span>`;
        from = `
            <div class="d-flex align-items-center justify-content-start" style="margin-top: 12px">
                <div class="d-flex align-items-center justify-content-start" style="margin-right: 20px;">
                    <div class="d-flex flex-column">
                        <span style="font-weight: 400; font-size: 14px; color: #5F5C6B;">De</span>
                        <h6 class="imovel-card-price price" style="margin-top: 0; text-decoration-line: line-through; color: #8C8A97; font-size: 13px;">R$ ${valorVendaOuLocacao}</h6>
                    </div>
                </div>
                <div class="d-flex flex-column">
                    <div class="d-flex flex-column">
                        <span style="font-weight: 400; font-size: 14px; color: #5F5C6B;">Por</span>
                        <h6 class="imovel-card-price price" style="margin-top: 0; font-size: 13px;">R$ ${valorFormatado}</h6>
                    </div>
                </div>
            </div>
        `;
    } else {
        from = `<h6 class="imovel-card-price price">R$ ${valorVendaOuLocacao}</h6>`;
    }

    let isLaunch = getTypeProperty(item.show_route);

    if(isLaunch==true){
        pill_launch = `<span class="badge rounded-pill bg-main-dark bg-launch">LANÇAMENTO</span>`;
        from = `<p class="imovel-card-location" style="margin-bottom: 0; margin-top: 16px">A partir de:</p>
            <h6 class="imovel-card-price price" style="margin-top: 0">${item.valor_venda_ou_locacao}</h6>`;
    }

    let nome_empreendimento = '';
    if(item.nome_empreendimento != null && item.nome_empreendimento != ''){
        nome_empreendimento = item.nome_empreendimento;
    }
    from = `<p class="imovel-card-price price" style="margin-bottom: 5px; margin-top: 16px">${nome_empreendimento}</p>
        <p class="imovel-card-location" style="margin-bottom: 0;">A partir de:</p>
        <h6 class="imovel-card-price price" style="margin-bottom: 15px; margin-top: 0">${valorVendaOuLocacao}</h6>`;

    propertyTypeName = (item.tipo_imovel.nome.indexOf('COBERTURA') !== -1) ? 'COBERTURA' : item.categoria_tipo_imovel_nome;
    propertyCity = `<p class="imovel-card-location">${item.cidade.nome}, ${item.bairro.nome}</p>`;

    return `
        <div class="col-12 col-md-6 col-lg-3 justify-content-center mt-5 property-item-${item.id}" id="imovel-card-trade">
            <div class="card imovel-card">

                <div class="imovel-card-img-group z-index-100">
                    <div class="imovel-card-slider">
                        ${propertyPhotos}
                    </div>
                    ${pill_launch}
                    ${(pill_launch == '') ? pill_promo : ''}
                    ${(pill_launch == '' && pill_promo == '') ? tourvirtual : ''}
                    ${buttons}
                    </div>
                    <div class="card-body">
                        <a href="${item.show_route}" class="stretched-link" target="_blank" rel="noopener noreferrer"></a>

                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="imovel-type">${propertyTypeName}</h6>
                        <span class="badge rounded-pill tag-cod-imovel">Cód.: ${item.id}</span>
                    </div>

                    ${from}
                    ${propertyCity}

                    <ul class="imovel-info list-inline">
                        <li class="d-inline-flex align-items-center gap-1">
                        <svg width="17" height="17" viewBox="0 0 18 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1 4.42297V14.2691" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M11.4614 0.730713V4.42302" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.61523 2.5769H13.3075" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1 9.34607H15.7692C16.4492 9.34607 17 9.89684 17 10.5768V14.2691" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1 11.8076H17" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1 6.88452V9.34606H5.30769C5.30769 7.98668 4.20554 6.88452 2.84615 6.88452H1Z" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        ${item.dormitorios || '-'}
                        </li>
                        <li class="d-inline-flex align-items-center gap-1">
                        <svg width="16" height="16" viewBox="0 0 12 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.3333 8.43332H1.93333C1.42 8.43332 1 8.01332 1 7.49998C1 6.98665 1.42 6.56665 1.93333 6.56665H10.3333C10.8467 6.56665 11.2667 6.98665 11.2667 7.49998C11.2667 8.01332 10.8467 8.43332 10.3333 8.43332Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M10.3331 8.43335C10.3331 10.7667 8.46644 12.6333 6.13311 12.6333C3.79977 12.6333 1.93311 10.7667 1.93311 8.43335" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M8.79337 11.7L9.40003 14.5H2.8667L3.47337 11.7" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.86657 6.56667H2.3999V2.36667C2.3999 1.34 3.2399 0.5 4.26657 0.5H7.9999C9.02657 0.5 9.86657 1.34 9.86657 2.36667V6.56667Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.2666 2.3667H5.19993" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        ${item.wc || '-'}
                        </li>
                        <li class="d-inline-flex align-items-center gap-1">
                        <svg width="18" height="18" viewBox="0 0 18 19" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M14.6104 13.6562H2.92285C2.33848 13.6562 1.86035 13.1219 1.86035 12.4688V10.0938C1.86035 8.7875 2.8166 7.71875 3.98535 7.71875H13.5479C14.7166 7.71875 15.6729 8.7875 15.6729 10.0938V12.4688C15.6729 13.1219 15.1947 13.6562 14.6104 13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M14.0791 7.71875H3.4541L4.5166 4.9875C4.83535 4.15625 5.5791 3.5625 6.4291 3.5625H11.051C11.901 3.5625 12.6447 4.15625 13.0166 4.9875L14.0791 7.71875Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M5.5791 13.6562H2.3916V14.8438C2.3916 15.4969 2.86973 16.0312 3.4541 16.0312H4.5166C5.10098 16.0312 5.5791 15.4969 5.5791 14.8438V13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M15.1416 13.6562H11.9541V14.8438C11.9541 15.4969 12.4322 16.0312 13.0166 16.0312H14.0791C14.6635 16.0312 15.1416 15.4969 15.1416 14.8438V13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1.86035 7.125H3.6666" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M14.0791 7.125H15.6729" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M11.4229 13.6562H6.11035L6.8541 11.9344C7.01348 11.5188 7.38535 11.2812 7.81035 11.2812H9.66973C10.0947 11.2812 10.4666 11.5188 10.626 11.9344L11.4229 13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.4541 10.6875H5.04785" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M12.4854 10.6875H14.0791" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        ${item.vagas || '-'}
                        </li>
                        <li class="d-inline-flex align-items-center gap-1">
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><mask id="path-1-inside-1" fill="white"><rect x="3.7085" y="0.395874" width="9.76666" height="9.76666" rx="1"/></mask><rect x="3.7085" y="0.395874" width="9.76666" height="9.76666" rx="1" stroke="#5F5C6B" stroke-width="2.4" mask="url(#path-1-inside-1)"/><path d="M1.2666 2.83752V11.6042C1.2666 12.1565 1.71432 12.6042 2.2666 12.6042H11.0333" stroke="#5F5C6B" stroke-width="1.2"/></svg>
                        ${item.area_util ? (item.area_util + ' m²') : '-'}
                        </li>
                    </ul>

                    <div class="proximities d-flex gap-1">
                        ${proximitiesLocationTags}
                    </div>
                </div>
            </div>
        </div>`;
}

function getTypeProperty(show_route){
  let route_array = show_route.split('/');
  return route_array.includes('lancamentos');
}

$(document).on('click', '.favorite-button:not(.processing)', function () {
    $(this).addClass('processing');

    const favoriteTag = $(this).find('.favorite-tag');

    if (favoriteTag.hasClass('favorited')) {
        const url = $(this).data('route-destroy');
        favoriteDestroy(url, this);
        return;
    }

    if (!favoriteTag.hasClass('favorited')) {        
        const url = $(this).data('route-store');
        favoriteStore(url, this);
        return;
    }
});

$(document).on('click', '.trash-button:not(.processing)', function () {
    $(this).addClass('processing');

    const button = this;

    const trashTag = $(button).find('.trash-tag');

    if (trashTag.hasClass('trashed')) {
        const text = 'Você tem certeza que gostaria de incluir novamente esse imóvel nas suas futuras buscas?';

        confirmModal(text, function (confirmation) {
            if (confirmation) {
                const url = $(button).data('route-destroy');
                trashDestroy(url, button);
                return;
            }
            $(button).removeClass('processing');
        });
    }

    if (!trashTag.hasClass('trashed')) {
        const text = 'Você tem certeza que gostaria de descartar esse imóvel das suas futuras buscas?'

        confirmModal(text, function (confirmation) {
            if (confirmation) {
                const url = $(button).data('route-store');
                trashStore(url, button);
                return;
            }
            $(button).removeClass('processing');
        });
    }
});

$(document).on('click', '.trash-and-remove-from-carousel-button:not(.processing)', function () {
    $(this).addClass('processing');

    const button = this;

    confirmModal('Você tem certeza que gostaria de descartar esse imóvel das suas futuras buscas?', function (confirmation) {
        if (confirmation) {
            const url = $(button).data('route-store');
            trashAndRemoveFromCarousel(url, button);
            return;
        }
        $(button).removeClass('processing');
    });
});

$(".openVisitModal").on("click", function (e) {
    e.preventDefault();

    var selectedFinalityId = $(
        ".nav-link.finality-tab-desktop-button.active"
    ).data("finality-id");

    var selectedFinalityName = $(
        ".nav-link.finality-tab-desktop-button.active"
    ).text();

    var visitModalFinalityId = $('#visitModal input[name="finalidade_id"]');

    var visitModalFinalityName = $(".visit-form-card p");

    visitModalFinalityName.text(selectedFinalityName);

    visitModalFinalityId.val(selectedFinalityId);

    $("#visitModal").modal("show");
});


$(function () {
    getHighlightedPropertiesPaginated();
});
