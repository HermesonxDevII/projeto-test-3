    $(document).on('click','#gallery-btn', function(e){
    let index = $('.files').length;
    $('.files')[index-1].click();
})

$(document).on('change','.files', function (event) {
    if($('.new-launch-subtitle').length){
        $('.new-launch-subtitle').remove();
    }

    $(event.target).parent().append('<input class="files d-none" type="file" name="launch[images][]" data-button="" multiple="" accept="image/jpeg, image/png, image/jpg,">')

    $(event.target.files).each(function(){
        let [file] = $(this);

        let target = $(event.target);
        let imgUploadPreview = target.closest('.img-upload-preview-gallery');

        if (file) {
            let fileName = file.name.length > 0 ? file.name : '...';
            imgUploadPreview.append(
                `<div class="rounded float-start new-img-gallery">
                    <button type="button" class="btn btn-rm-gallery">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-x-lg" viewBox="0 0 16 16"> <path fill-rule="evenodd" d="M13.854 2.146a.5.5 0 0 1 0 .708l-11 11a.5.5 0 0 1-.708-.708l11-11a.5.5 0 0 1 .708 0Z"/> <path fill-rule="evenodd" d="M2.146 2.146a.5.5 0 0 0 0 .708l11 11a.5.5 0 0 0 .708-.708l-11-11a.5.5 0 0 0-.708 0Z"/> </svg>
                    </button>
                    <img src="${URL.createObjectURL(file)}" alt="${fileName}">
                </div>`);
        }
    })

});

$(document).on('click', '.btn-rm-gallery', function(event){
    $(event.target).parents('.new-img-gallery').remove();
    if($('.img-upload-preview-gallery').find('.new-img-gallery').length == 0){
        $('.img-upload-preview-gallery').append('<div class="new-launch-subtitle m-4">Nenhuma imagem disponível</div>');
    }
})

$('#add-new-gallery').click(function(){
    let counter = $('.new-gallery').length;
    let galeria_update = $('#galeria-update').is(':checked');

    let TitlePart = `<div class="new-gallery gallery-${counter}">
            <hr style="color: #a4a4a7bf"/>

            <div class="mt-1 mb-4 d-flex flex-sm-row flex-column align-items-center">

                <div class="col-2">
                    <label class="form-label">Título da aba</label>
                </div>
                <div class="col-4">
                    <input type="text" name="launch[plant][${counter}][title]" class='form-control col-3 plant-title'>
                    <div class="invalid-feedback">Campo obrigatório</div>
                </div>
                <div class="col-6">
                    <input type="file" name="launch[plant][${counter}][][images]" ${(galeria_update==false ? 'data-button="" multiple=""': '')} accept="image/jpeg, image/png, image/jpg," class="d-none plant-img img-0">
                    <button type="button" class="btn bg-main-dark text-white float-end ms-2 btn-rm-title">
                        <svg width="16" height="16" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M0.75 3.5H1.91667H11.25" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M3.66699 3.50002V2.33335C3.66699 2.02393 3.78991 1.72719 4.0087 1.5084C4.22749 1.2896 4.52424 1.16669 4.83366 1.16669H7.16699C7.47641 1.16669 7.77316 1.2896 7.99195 1.5084C8.21074 1.72719 8.33366 2.02393 8.33366 2.33335V3.50002M10.0837 3.50002V11.6667C10.0837 11.9761 9.96074 12.2729 9.74195 12.4916C9.52316 12.7104 9.22641 12.8334 8.91699 12.8334H3.08366C2.77424 12.8334 2.47749 12.7104 2.2587 12.4916C2.03991 12.2729 1.91699 11.9761 1.91699 11.6667V3.50002H10.0837Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M4.83301 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.16699 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                    <button type="button" class="btn btn-secondary rounded-pill float-end btn-add-image-gallery">${(galeria_update==false ?'Selecionar imagens':'Selecionar imagem')}</button>
                </div>

            </div>
        </div>`;
    $(this).parents('.add-gallery').append(TitlePart);
    $('#add-new-gallery').attr('disabled', true);
    $('.add-gallery').find('.new-launch-subtitle').remove();
})

$(document).on('click','.btn-rm-title',function(){
    $('#add-new-gallery').attr('disabled', false);
    $(this).parents(".new-gallery").remove();
    if($('.add-gallery').find('.new-gallery').length==0){
        $('.add-gallery').append('<div class="new-launch-subtitle m-4">Nenhuma galeria adicionada</div>');
    }
})

$(document).on('click', '.btn-add-image-gallery',function(e){
    let index = $(e.target).parent().find('.plant-img').length;
    $(this).parent().find('.plant-img')[index-1].click();
})

$(document).on('change','.plant-img', function (event) {
    if($(event.target.files).length>0){
        $('#add-new-gallery').attr('disabled', false);
    }
    let galeria_update = $('#galeria-update').is(':checked');
    let counter = $(event.target).parents('.new-gallery').attr('class').split('-')[2];

    if($(this).parents('.new-gallery').find('.text-danger').length>0){
        $(this).parents('.new-gallery').find('.text-danger').remove();
    }

    $(event.target.files).each(function(){
        let [file] = $(this);
        let target = $(event.target);
        let imagesLength = $(event.target).parents('.new-gallery').find('.new-img-list').length;

        if (file) {
            let fileName = file.name.length > 0 ? file.name : '...';
            $(target).parents('.new-gallery').append(
            `<div class="mt-1 d-flex flex-sm-row flex-column align-items-center new-img-list">
                <div class="col-2">
                    <div class="rounded float-start new-img-gallery m-2">
                        <img src="${URL.createObjectURL(file)}" alt="${fileName}">
                    </div>
                </div>
                <div class="col-7">
                    <label class="form-label">Legenda</label>
                    <input type="text" name="launch[plant][${counter}][${imagesLength}][legenda]" class='form-control'>
                </div>
                <div class="col-3 p-2">
                    <button type="button" class="btn bg-main-dark text-white mt-4 btn-rm-image-list">
                            <svg width="16" height="16" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 3.5H1.91667H11.25" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.66699 3.50002V2.33335C3.66699 2.02393 3.78991 1.72719 4.0087 1.5084C4.22749 1.2896 4.52424 1.16669 4.83366 1.16669H7.16699C7.47641 1.16669 7.77316 1.2896 7.99195 1.5084C8.21074 1.72719 8.33366 2.02393 8.33366 2.33335V3.50002M10.0837 3.50002V11.6667C10.0837 11.9761 9.96074 12.2729 9.74195 12.4916C9.52316 12.7104 9.22641 12.8334 8.91699 12.8334H3.08366C2.77424 12.8334 2.47749 12.7104 2.2587 12.4916C2.03991 12.2729 1.91699 11.9761 1.91699 11.6667V3.50002H10.0837Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.83301 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.16699 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>
                </div>
            </div>`);
        }

    })
    let imagesLength = $(event.target).parents('.new-gallery').find('.new-img-list').length;
    if($(`input[name='launch[plant][${counter}][${imagesLength}][images]']`).length==0){
        $(event.target).parent().append(
            `<input type="file" name="launch[plant][${counter}][${imagesLength}][images]" ${(galeria_update==true||(galeria_update==false&&imagesLength!=0)) ? '': 'data-button="" multiple=""'} accept="image/jpeg, image/png, image/jpg," class="d-none plant-img img-${imagesLength}">`);
    }

})

$(document).on('click', '.btn-rm-image-list', function(){

    let counter = $(this).parents('.new-gallery').attr('class').split('-')[2];
    let name = $(this).parents('.new-gallery').find('.plant-img').attr('class');
    let counterName = name.split('-')[3] - 1;
    let imagesLength = $(this).parents('.new-gallery').find('.new-img-list').length;

    if( $(this).parents('.new-gallery').find('.plant-img').length==1 ){
        $(this).parents('.new-gallery').find('.plant-img').attr('name',`launch[plant][${counter}][${counterName}][images]`);
        $(this).parents('.new-gallery').find('.plant-img').attr('class',`d-none plant-img img-${counterName}`);
    }else{
        $(`input[name='launch[plant][${counter}][${imagesLength}][images]']`).remove();
    }

    $(this).parents('.new-img-list').remove();

    if($('.new-img-list').length==0){
        $('#add-new-gallery').attr('disabled', true);
    }
})

$(document).on('blur', '#launch-crm-id', async function(){
    let id = $(this).val()
    let result = await realizarMudanca(id);
    let imovel = result['imovel']
    let titulo_nome =  capitalizeFirstLetter(imovel['categoria_tipo_imovel_nome'])

    let titulo = (imovel['area_util']) ? `${titulo_nome} de ${imovel['area_util']} m²` : titulo_nome;
    titulo += ` com ${imovel['dormitorios']} quartos em ${result['bairro_nome']}`;
    $('#launch-title').val(titulo);
})

function realizarMudanca(id) {
    return new Promise((resolve) => {
        $.ajax({
        type: 'GET',
        url: '/cms/launchs/create/'+id,
        success: function(response){
            resolve(response)
        }
        })
    })
}

function capitalizeFirstLetter(string) {
    return string.charAt(0).toUpperCase() + string.slice(1).toLowerCase();
}

$(document).on('click', '.btn-submit', function(){
    let form = $(this).parents('#launch-form');
    let titulo_plantas = $('.plant-title')
    let erros = 0;
    if(titulo_plantas.length>0){
        $(titulo_plantas).each(function(){
            if($(this).val()==''){
                $(this).addClass('is-invalid');
                erros += 1;
                $(this).focus();
            }else if($(this).hasClass('is-invalid')){
                $(this).removeClass('is-invalid');
            }

            if($(this).parents('.new-gallery').find('.new-img-list').length==0)
            {
                erros +=1;
                if(erros==1)$(this).focus();
                if($(this).parents('.new-gallery').find('.text-danger').length==0){
                    $(this).parents('.new-gallery').append('<div class="text-danger m-4">Nenhuma imagem na galeria</div>')
                }
            }else if(
                    $(this).parents('.new-gallery').find('.text-danger').length>0 &&
                    $(this).parents('.new-gallery').find('.new-img-list').length > 0)
            {
                $(this).parents('.new-gallery').find('.text-danger').remove();
            }
        })
    }
    if(erros == 0){
        form.submit();
    }
})
