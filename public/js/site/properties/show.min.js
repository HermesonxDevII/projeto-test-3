function requestVisit() {
    const form = $('#form-solicitar-visita');

    form.find('button[type="submit"]')
        .html(
            '<div class="d-flex align-items-center justify-content-center loading">'+
                '<div class="spinner-border spinner-border-sm"></div>'+
            '</div>'
        )
        .attr('disabled', true);

    cleanErrorsInFormFields(form);

    $.ajax({
        url: form.attr('action'),
        method: 'POST',
        data: form.serialize(),
        dataType: 'json',
        success: function(data) {
            form.fadeOut();

            form.parent()
                .find('.alert-message')
                .text(data.message)
                .hide()
                .removeClass('d-none')
                .fadeIn();

            form.find('input').val('').prop('checked', false);

            $('#visit_datepicker_mobile').datepicker('setDate', null);

            let visitModalEl = document.getElementById('visitModal');
            let visitModal = bootstrap.Modal.getOrCreateInstance(visitModalEl);

            visitModal.hide();

            Swal.fire(data.message, '', 'success')

        },
        error: function(error) {
            form.find('#requestVisitBtn')
                .text('Solicitar visita')
                .attr('disabled', false);

            form.find('#requestVisitMobileBtn')
                .text('Solicitar')
                .attr('disabled', false);

            showErrorsInFormFields(form, error)
        }
    });
}

function sendContact(redirectToWhatsapp = false) {
    const form = $('#form-imovel-selecionado');

    button = redirectToWhatsapp
        ? $('#send-contact-whatsapp-button')
        : $('#send-contact-button');

    button
        .html(
            '<div class="d-flex align-items-center justify-content-center loading">'+
                '<div class="spinner-border"></div>'+
            '</div>'
        )
        .attr('disabled', true);

    cleanErrorsInFormFields(form);

    $.ajax({
        url: form.attr('action'),
        method: 'POST',
        data: form.serialize(),
        dataType: 'json',
        success: function(data) {
            console.log(data);
            form.fadeOut();

            form.parent()
                .find('.alert-message')
                .text(data.message)
                .hide()
                .removeClass('d-none')
                .fadeIn(400, function() {
                    if (redirectToWhatsapp) {
                        const whatsappLink = $('#send-contact-whatsapp-button').data('whatsapp-link');
                        const whatsappMsg = `Olá meu nome é ${data.name}, tel. ${data.phone}, email: ${data.email} e tenho interesse no imóvel COD ${data.imovel_id}`;
                        const whatsappLinkWithText = whatsappLink + whatsappMsg;
                        //window.open(whatsappLinkWithText, '_blank');
                    }
                });
        },
        error: function(error) {
            showErrorsInFormFields(form, error);

            let whatsappIcon = `<svg width="30" height="30" viewBox="0 0 31 31" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.750244 29.4772L2.77074 22.101C1.52424 19.9425 0.868744 17.493 0.869494 14.9842C0.873244 7.1355 7.26024 0.75 15.1097 0.75C18.919 0.7515 22.4935 2.23425 25.1822 4.9245C27.8702 7.6155 29.3507 11.1915 29.3492 14.9955C29.3462 22.8442 22.9577 29.2305 15.1097 29.2305C15.109 29.2305 15.1097 29.2305 15.1097 29.2305H15.1037C12.721 29.2297 10.3787 28.632 8.29899 27.4972L0.750244 29.4772Z" fill="white"/><path d="M0.750283 29.8523C0.651283 29.8523 0.555283 29.8133 0.484033 29.7413C0.390283 29.646 0.353533 29.5073 0.388783 29.379L2.36803 22.152C1.14103 19.9725 0.493782 17.4975 0.495282 14.985C0.498282 6.9285 7.05403 0.375 15.1098 0.375C19.0173 0.3765 22.6885 1.89825 25.4478 4.65975C28.207 7.422 29.7258 11.0925 29.7243 14.9955C29.7213 23.0513 23.1648 29.6055 15.1098 29.6055C12.718 29.6048 10.3518 29.0145 8.25178 27.8978L0.845532 29.8395C0.814032 29.8485 0.782533 29.8523 0.750283 29.8523Z" fill="white"/><path d="M23.4813 6.62404C21.2463 4.38754 18.2756 3.15529 15.1136 3.15454C8.58557 3.15454 3.27632 8.46154 3.27332 14.985C3.27257 17.2208 3.89807 19.3973 5.08307 21.282L5.36507 21.7298L4.16882 26.0955L8.64857 24.921L9.08132 25.1775C10.8978 26.256 12.9813 26.826 15.1053 26.8268H15.1098C21.6333 26.8268 26.9426 21.519 26.9448 14.9948C26.9456 11.8335 25.7163 8.86054 23.4813 6.62404Z" fill="#40C351"/><path fill-rule="evenodd" clip-rule="evenodd" d="M11.5503 9.03379C11.284 8.44129 11.0035 8.42929 10.7493 8.41879C10.5415 8.40979 10.3045 8.41054 10.0675 8.41054C9.83055 8.41054 9.44505 8.49979 9.1188 8.85604C8.79255 9.21229 7.87305 10.0725 7.87305 11.823C7.87305 13.5735 9.14805 15.2655 9.3258 15.5025C9.50355 15.7395 11.7873 19.4468 15.4038 20.8733C18.409 22.0583 19.021 21.8228 19.6735 21.7635C20.326 21.7043 21.7788 20.9033 22.075 20.0723C22.3713 19.2413 22.3713 18.5295 22.2828 18.381C22.1935 18.2325 21.9565 18.144 21.601 17.9655C21.2455 17.787 19.4958 16.9268 19.1695 16.8083C18.8433 16.6898 18.6063 16.6305 18.3685 16.9868C18.1315 17.3423 17.4498 18.144 17.242 18.381C17.0343 18.6188 16.8265 18.6488 16.471 18.4703C16.1155 18.2918 14.9695 17.9168 13.6098 16.7048C12.5523 15.762 11.8383 14.5973 11.6305 14.241C11.4228 13.8855 11.608 13.6928 11.7865 13.515C11.9463 13.3553 12.142 13.0995 12.3205 12.8918C12.4983 12.684 12.5575 12.5355 12.676 12.2985C12.7945 12.0608 12.7353 11.853 12.646 11.6753C12.5583 11.4968 11.8668 9.73729 11.5503 9.03379Z" fill="white"/></svg>`;

            const buttonOriginalText = redirectToWhatsapp
                ? `${whatsappIcon} Chamar no WhatsApp`
                : 'Enviar contato';

            button
                .html(buttonOriginalText)
                .attr('disabled', false);
        }
    });
}

function sendPropertyWhatsappContact() {
    const form = $('#whatsappPropertyModal').find('.whatsapp-send-contact-form');

    const button = form.find('.submit-button');

    button
        .html(
            '<div class="d-flex align-items-center justify-content-center loading">'+
                '<div class="spinner-border"></div>'+
            '</div>'
        )
        .attr('disabled', true);

    cleanErrorsInFormFields(form);

    $.ajax({
        url: form.attr('action'),
        method: 'POST',
        data: form.serialize(),
        dataType: 'json',
        success: function(data) {
            console.log(data);

            form.fadeOut();

            form.parent()
                .find('.alert-message')
                .text(data.message)
                .hide()
                .removeClass('d-none')
                .fadeIn();

            const whatsappLink = $('#send-contact-whatsapp-button').data('whatsapp-link');
            const whatsappMsg = `Olá meu nome é ${data.name}, tel. ${data.phone}, email: ${data.email} e tenho interesse no imóvel COD ${data.imovel_id}`;
            const whatsappLinkWithText = whatsappLink + whatsappMsg;
            //window.open(whatsappLinkWithText, '_blank');
        },
        error: function(error) {
            showErrorsInFormFields(form, error);

            button
                .text('Enviar contato')
                .attr('disabled', false);
        }
    });
}

function favoriteStore(url, button) {
    $.ajax({
        url: url,
        method: 'POST',
        dataType: 'json',
        success: function(data) { 
            $(button).find('.favorite-tag').addClass('favorited');

            Toast.fire({
                icon: 'success',
                title: data.message
            });

            $(button).removeClass('processing');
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

function favoriteDestroy(url, button) {
    $.ajax({
        url: url,
        method: 'DELETE',
        dataType: 'json',
        success: function(data) {        
            $(button).find('.favorite-tag').removeClass('favorited');

            Toast.fire({
                icon: 'success',
                title: data.message
            });

            $(button).removeClass('processing');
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

function getSimilarProperties() {
    const similarPropertiesContainer = $('.similar-properties-container');

    $.ajax({
        url: similarPropertiesContainer.data('route'),
        method: 'GET',
        dataType: 'json',
        success: function(data) {
            let content = generatePropertiesCarouselContent(data)

            if (content) {
                similarPropertiesContainer
                    .find('.imovel-card-group')
                    .html(content)
                    .slick('refresh')

                similarPropertiesContainer.find('.imovel-card-slider:not(.slick-initialized)').slick({
                    dots: true,
                    arrows: true
                });
            } else {
                $('.similar-properties-container').find('.spotlight-title').addClass('d-none');
            }
        }
    });
}

function setPropertyMediaTabs() {
    $('#map-box-tab > .nav-item:first-child > .nav-link').addClass('active');
    $('#map-box-tabContent > .tab-pane:first-child').addClass('show active');
    
    $('#mapa-box-mobile-nav')
}

$('#visit_datepicker_mobile').on('changeDate', function() {
    $('#form-solicitar-visita .date-input').val(
        $('#visit_datepicker_mobile').datepicker('getFormattedDate')
    );
});

$('.finality-tab-desktop-button').on('shown.bs.tab', function (e) {
    const activeFinalityTab = $('.finality-tab-desktop-button.active');
    const finality = activeFinalityTab.data('finality-id');

    if (finality == 1) {
        $('.visit-property-card .buy-price').removeClass('d-none');
        $('.visit-property-card .rent-price').addClass('d-none');
        $('.finality_select option[value="1"]').prop('selected', true);
        $('.selectpicker').selectpicker('refresh');
        $('#form-imovel-selecionado-finalidade-id').val(1);
    } else {
        $('.visit-property-card .buy-price').addClass('d-none');
        $('.visit-property-card .rent-price').removeClass('d-none');
        $('.finality_select option[value="2"]').prop('selected', true);
        $('.selectpicker').selectpicker('refresh');
        $('#form-imovel-selecionado-finalidade-id').val(2);
    }
});

$('.finality-tab-button').on('shown.bs.tab', function (e) {
    const activeFinalityTab = $('.finality-tab-button.active');
    const finality = activeFinalityTab.data('finality-id');

    if (finality == 1) {
        $('.visit-property-card .buy-price').removeClass('d-none');
        $('.visit-property-card .rent-price').addClass('d-none');
        $('.finality_select option[value="1"]').prop('selected', true);
        $('.selectpicker').selectpicker('refresh');
        $('#form-imovel-selecionado-finalidade-id').val(1);
    } else {
        $('.visit-property-card .buy-price').addClass('d-none');
        $('.visit-property-card .rent-price').removeClass('d-none');
        $('.finality_select option[value="2"]').prop('selected', true);
        $('.selectpicker').selectpicker('refresh');
        $('#form-imovel-selecionado-finalidade-id').val(2);
    }
});

$(document).on('click', '#send-contact-button', function() {
    sendContact();
});

$(document).on('click', '#send-contact-whatsapp-button', function() {
    sendContact(false);
});

$(document).on('click', "#galleryModal .property-cta-buttons > a, #galleryModal [data-bs-toggle='modal']", function() {
    let galleryModalEl = document.getElementById('galleryModal');
    let galleryModal = bootstrap.Modal.getOrCreateInstance(galleryModalEl);
    galleryModal.hide();
});

$(document).on('submit', '#form-solicitar-visita', function(event) {
    event.preventDefault();
    requestVisit();
});

$(document).on('submit', '#whatsappPropertyModal .whatsapp-send-contact-form', function(event) {
    event.preventDefault();
    sendPropertyWhatsappContact();
});

$(document).on('click', 'a[href="#property-media"]', function(e) {
    e.preventDefault();

    let targetTab = $(this).data('target-tab');

    $('#mapa-box-mobile-nav').selectpicker('val', targetTab);

    let virtualTourEl = document.querySelector(targetTab);
    let tab = new bootstrap.Tab(virtualTourEl);
  
    tab.show();

    let targetId = $(this).attr('href');

    $('html, body').animate({ scrollTop: $(targetId).offset().top }, 200);
});

// Select para trocar de tab no mobile - Início
$('#mapa-box-mobile-nav').on('changed.bs.select', function (e, clickedIndex, isSelected, previousValue) {
    let tabId = e.target.value;

    let someTabTriggerEl = document.querySelector(tabId);
    let tab = new bootstrap.Tab(someTabTriggerEl);

    tab.show()
});
// Select para trocar de tab no mobile - Fim

// Inicializador de calendário - Início
$('.datepicker').datepicker({
    format: 'dd/mm/yyyy',                
    language: 'pt-BR'
});
// Inicializador de calendário - Fim

$(function() {
    const activeFinalityTab = $('.finality-tab-desktop-button.active');
    const finality = activeFinalityTab.data('finality-id');

    if (finality == 1) {
        $('.visit-property-card .buy-price').removeClass('d-none');
        $('.visit-property-card .rent-price').addClass('d-none');
        $('.finality_select option[value="1"]').prop('selected', true);
        $('#form-imovel-selecionado-finalidade-id').val(1);
    } else {
        $('.visit-property-card .buy-price').addClass('d-none');
        $('.visit-property-card .rent-price').removeClass('d-none');
        $('.finality_select option[value="2"]').prop('selected', true);
        $('#form-imovel-selecionado-finalidade-id').val(2);
    }

    getSimilarProperties();
    setPropertyMediaTabs();
    
    $('#visit_datepicker_mobile').datepicker('setStartDate', '0d');
    $('#visit_datepicker_mobile').datepicker('setEndDate', '+30d');
});