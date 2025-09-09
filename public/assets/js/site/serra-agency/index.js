let currentPage = 1;

function getHighlightedProperties(page = 1) {
    const serraAgencyContainer = $('.serra-agency-container');

    serraAgencyContainer.html(
        `<div class="d-flex justify-content-center align-items-center gap-2">
            <div class="spinner-border" role="status" aria-hidden="true">
            <span class="visually-hidden">Carregando...</span>
            </div>
        </div>`
    )

    $.ajax({
        url: serraAgencyContainer.data('route'),
        method: 'POST',
        dataType: 'json',
        data: { page: page },
        success: function(response) {

            console.log(response)

            let content = generatePropertiesCarouselContent(response.data);

            serraAgencyContainer.html(content);

            serraAgencyContainer.find('.imovel-card-slider').slick({ dots: true });

            if(response.last_page > 1) {
                currentPage = response.current_page;
                updatePaginationLinks(response.current_page, response.last_page);
            }
        },
        error: function(error) {
            if (error.status === 404) {
                serraAgencyContainer.html(
                    `<div class="d-flex justify-content-center align-items-center gap-2">
                        Nenhum imóvel encontrado.
                    </div>`
                )
            }
        }
    });
}

$('.pagination').on('click', '.page', function(event) {
    event.preventDefault();
    const targetPage = $(this).data('page');

    if (targetPage !== currentPage) {
        getHighlightedProperties(targetPage);
    }
});

function updatePaginationLinks(currentPage, lastPage) {
    const paginationContainer = $('.pagination');
    const paginationHtml = generatePaginationLinks(currentPage, lastPage);
    paginationContainer.html(paginationHtml);
}

function generatePaginationLinks(currentPage, lastPage) {
    let paginationHtml = '';

    // Link para a página anterior
    if (currentPage > 1) {
        paginationHtml += `<button class="prev"><a class="page" href="#" data-page="${currentPage - 1}"></a></button>`;
    } else {
        paginationHtml += `<button class="prev disabled"><a class="page" href="#" data-page="${currentPage - 1}"></a></button>`;
    }

    paginationHtml += `<div class="pages">`;

    // Links para as páginas numeradas
    for (let i = 1; i <= lastPage; i++) {
        paginationHtml += `<button class="item ${currentPage === i ? 'active' : ''}"><a class="page" href="#" data-page="${i}">${i}</a></button>`;
    }

    paginationHtml += `</div>`;

    // Link para a próxima página
    if (currentPage < lastPage) {
        paginationHtml += `<button class="next"><a class="page" href="#" data-page="${currentPage + 1}"></a></button>`;
    } else {
        paginationHtml += `<button class="next disabled"><a class="page" href="#" data-page="${currentPage + 1}"></a></button>`;
    }
    return paginationHtml;
}

$('#contact-serra-btn').on('click', function(event) {
    event.preventDefault();
    handleSerraWhatsapp();
});

function handleSerraWhatsapp() {
    const whatsappModal = $('#whatsappUnitModal');
    const inputElement = $('#agency_option_4');
    const next = $('.nextStepBtn');

    inputElement.click()
    next.click()

    whatsappModal.modal('show');
}
