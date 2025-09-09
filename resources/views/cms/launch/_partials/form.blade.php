<div class="cms-white-card cms-register-card">
    <h1 class="add-edit-item-title">Topo</h1>

    <div class="row pb-2">
        <div class="col-lg-3">
            <label for="launch-crm-id" class="form-label">ID - CRM</label>
            <input type="text" name="launch[property_crm_id]"
            @class([
                'form-control',
                'is-invalid' => $errors->has('launch.property_crm_id')
            ]) id="launch-crm-id"
            value="{{ old('launch.property_crm_id') ?? $launch->property_crm_id ?? '' }}">
            <div class="invalid-feedback">{{ $errors->first('launch.property_crm_id') }}</div>
        </div>
        <div class="col-lg-3">
            <label for="launch-name" class="form-label">Nome empreendimento</label>
            <input type="text" name="launch[name]"
            @class([
                'form-control',
                'is-invalid' => $errors->has('launch.name')
            ])
            id="launch-name"
            value="{{ old('launch.name') ?? $launch->name ?? '' }}">
            <div class="invalid-feedback">{{ $errors->first('launch.name') }}</div>
            <!-- <div class="new-launch-subtitle">Ex: Apartamento de 145m² com 3 quartos em Santana</div> -->
        </div>
        <div class="col-lg-6">
            <label for="launch-title" class="form-label">Título do imóvel</label>
            <input type="text" name="launch[title]"
            @class([
                'form-control',
                'is-invalid' => $errors->has('launch.title')
            ])
            id="launch-title"
            value="{{ old('launch.title') ?? $launch->title ?? '' }}">
            <div class="invalid-feedback">{{ $errors->first('launch.title') }}</div>
            <!-- <div class="new-launch-subtitle">Ex: Apartamento de 145m² com 3 quartos em Santana</div> -->
        </div>

        <div class="col-lg-5 mt-4">
            <label class="form-label">Imagem Topo</label>

            <div class="img-upload-preview-group flex-wrap">
                <div class="img-upload-preview">
                    @if(isset($launch->top_image))
                        <img src={{ url(imageView($launch->top_image)) }} alt="{{imageViewName($launch->top_image)}}">
                        <input type="hidden" name="launch[top_image]" value="{{$launch->top_image}}">
                    @endif
                </div>
                <div class="flex-1 flex-column">
                    <label for="branch-img-input" id="branch-img-label" class="form-control form-control-lg btn-file-input">{{isset($launch->top_image) ? imageViewName($launch->top_image) : ''}}</label>

                    <input type="file" name="launch[top_image]"
                        @class([
                            'file-input',
                            'img-upload-input',
                            'is-invalid' => $errors->has('launch.top_image')
                        ])
                        id="branch-img-input"
                        value="{{ old('launch.top_image') ?? $launch->top_image ?? '' }}">
                    <div class="invalid-feedback">{{ $errors->first('launch.top_image') }}</div>
                </div>
            </div>
        </div>

        <span class="hr-lighter-90 my-4"></span>


        <div class="col-lg-12 img-upload-preview-gallery">
            <div class="page-top d-flex flex-sm-row gap-sm-0 gap-2 flex-column justify-content-between align-items-center">
                <label class="form-label">Galeria de imagens</label>
                <input type="button" class="btn bg-main-dark rounded-pill du-main-btn text-white" value="Selecionar imagens" id="gallery-btn"/>
                <input class="files d-none" type="file" name="launch[images][]" data-button="" multiple="" accept="image/jpeg, image/png, image/jpg,">
            </div>

            @if(isset($launch->launchGallery) && count($launch->launchGallery)>0)
                @foreach($launch->launchGallery as $key => $img)
                <div class="rounded float-start new-img-gallery">
                    <input type="hidden" name="launch[images-read][{{$key}}][id]" value="{{ $img['id'] ?? null }}">
                    <button type="button" class="btn btn-rm-gallery">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-x-lg" viewBox="0 0 16 16"> <path fill-rule="evenodd" d="M13.854 2.146a.5.5 0 0 1 0 .708l-11 11a.5.5 0 0 1-.708-.708l11-11a.5.5 0 0 1 .708 0Z"/> <path fill-rule="evenodd" d="M2.146 2.146a.5.5 0 0 0 0 .708l11 11a.5.5 0 0 0 .708-.708l-11-11a.5.5 0 0 0-.708 0Z"/> </svg>
                    </button>
                    <img src={{ url(imageView($img->image)) }} alt="{{imageViewName($img->image)}}">
                    <input type="hidden" name="launch[images-read][{{$key}}][image]" value="{{$img->image}}">
                </div>
                @endforeach
            @else
                <div class="new-launch-subtitle m-4">Nenhuma imagem disponível</div>
            @endif
        </div>

        <span class="hr-lighter-90 my-4"></span>

        <h5 class="mb-1">Plantas</h5>

        <div class="col-lg-12 mt-2">
            <label for="launch-plantas-descricao" class="form-label">Descrição</label>
            <textarea rows="3" name="launch[plant_description]" id="launch-plantas-descricao"
                @class([
                    'form-control',
                    'is-invalid' => $errors->has('launch.plant_description')
                ])
            >{{ old('launch.plant_description') ?? $launch->plant_description ?? '' }}</textarea>
            <div class="invalid-feedback"></div>
        </div>

        <div class="col-lg-12 add-gallery">
            <div class="page-top d-flex flex-sm-row gap-sm-0 gap-2 flex-column justify-content-between align-items-center">
                <label class="form-label">Galeria de imagens</label>
                <input type="button" class="btn bg-main-dark rounded-pill du-main-btn text-white" value="Adicionar Galerias" id="add-new-gallery"/>
                <input type="checkbox" class="d-none" {{ isset($launch->plants) ? 'checked' : '' }} id="galeria-update">
            </div>

            @if(isset($launch->plants) && count($launch->plants)>0)
                @foreach($launch->plants as $key => $plant)
                <div class="new-gallery gallery-{{$key}}">
                    <hr style="color: #a4a4a7bf"/>

                    <div class="mt-1 mb-4 d-flex flex-sm-row flex-column align-items-center">
                        <input type="hidden" name="launch[plant][{{$key}}][id]" value="{{ $plant->id ?? null }}">
                        <div class="col-2">
                            <label class="form-label">Título da aba</label>
                        </div>
                        <div class="col-4">
                            <input type="text" name="launch[plant][{{$key}}][title]" class='form-control col-3 plant-title'
                                value="{{ $plant->title ?? '' }}">
                            <div class="invalid-feedback">Campo obrigatório</div>
                        </div>
                        <div class="col-6">
                            <input type="file" name="launch[plant][{{$key}}][{{count($plant->plantGallery)}}][images]" accept="image/jpeg, image/png, image/jpg," class="d-none plant-img img-{{count($plant->plantGallery)}}">
                            <button type="button" class="btn bg-main-dark text-white float-end ms-2 btn-rm-title">
                                <svg width="16" height="16" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 3.5H1.91667H11.25" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.66699 3.50002V2.33335C3.66699 2.02393 3.78991 1.72719 4.0087 1.5084C4.22749 1.2896 4.52424 1.16669 4.83366 1.16669H7.16699C7.47641 1.16669 7.77316 1.2896 7.99195 1.5084C8.21074 1.72719 8.33366 2.02393 8.33366 2.33335V3.50002M10.0837 3.50002V11.6667C10.0837 11.9761 9.96074 12.2729 9.74195 12.4916C9.52316 12.7104 9.22641 12.8334 8.91699 12.8334H3.08366C2.77424 12.8334 2.47749 12.7104 2.2587 12.4916C2.03991 12.2729 1.91699 11.9761 1.91699 11.6667V3.50002H10.0837Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.83301 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.16699 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </button>
                            <button type="button" class="btn btn-secondary rounded-pill float-end btn-add-image-gallery">Selecionar imagem</button>
                        </div>
                    </div>

                    @foreach($plant->plantGallery as $keyGallery => $imagem)
                    <div class="mt-1 d-flex flex-sm-row flex-column align-items-center new-img-list">
                        <input type="hidden" name="launch[plant][{{$key}}][{{$keyGallery}}][id]" value="{{ $imagem->id ?? null }}">
                        <div class="col-2">
                            <div class="rounded float-start new-img-gallery m-2">
                                <!-- <img src=" imagem['src'] " alt=" imagem['alt'] "> -->
                                <img src={{ url(imageView($imagem->image)) }} alt="{{imageViewName($imagem->image)}}">
                                <input type="hidden" name="launch[plant][{{$key}}][{{$keyGallery}}][images-read]" value="{{$imagem->image}}">
                            </div>
                        </div>
                        <div class="col-7">
                            <label class="form-label">Legenda</label>
                            <input type="text" name="launch[plant][{{$key}}][{{$keyGallery}}][legenda]" class='form-control'
                                value="{{ $imagem->subtitle ?? '' }}">
                        </div>
                        <div class="col-3 p-2">
                            <button type="button" class="btn bg-main-dark text-white mt-4 btn-rm-image-list">
                                    <svg width="16" height="16" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 3.5H1.91667H11.25" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.66699 3.50002V2.33335C3.66699 2.02393 3.78991 1.72719 4.0087 1.5084C4.22749 1.2896 4.52424 1.16669 4.83366 1.16669H7.16699C7.47641 1.16669 7.77316 1.2896 7.99195 1.5084C8.21074 1.72719 8.33366 2.02393 8.33366 2.33335V3.50002M10.0837 3.50002V11.6667C10.0837 11.9761 9.96074 12.2729 9.74195 12.4916C9.52316 12.7104 9.22641 12.8334 8.91699 12.8334H3.08366C2.77424 12.8334 2.47749 12.7104 2.2587 12.4916C2.03991 12.2729 1.91699 11.9761 1.91699 11.6667V3.50002H10.0837Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.83301 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.16699 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </button>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endforeach
            @else
                <div class="new-launch-subtitle m-4">Nenhuma galeria adicionada</div>
            @endif

        </div>

        <span class="hr-lighter-90 my-4"></span>


    </div>

</div>
