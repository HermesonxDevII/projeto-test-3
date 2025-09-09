@extends('layouts.cms')

@section('title', 'Imóvel selecionado')

@section('content')

<div class="property-top d-flex flex-sm-row gap-sm-0 gap-3 flex-column justify-content-between">
  <div class="d-flex align-items-center gap-3">
    <h1 class="du-title-1 mt-0">Imóvel</h1>
    <span class="badge badge-lg rounded-pill tag-cod-imovel">Cód.: {{ $property['id'] }}</span>
  </div>
  <a class="btn bg-main-dark rounded-pill du-main-btn text-white" target="_blank" href="{{ $propertySiteUrl }}">Acessar página</a>
</div>

<section class="cms-dashboard-info">
  <div class="row gy-4">
    <div class="col-lg-4">
      <div class="cms-main-card flex-xl-row flex-column">
        <svg width="52" height="52" viewBox="0 0 52 52" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M43.3333 6.5H8.66665C6.27341 6.5 4.33331 8.4401 4.33331 10.8333V32.5C4.33331 34.8932 6.27341 36.8333 8.66665 36.8333H43.3333C45.7265 36.8333 47.6666 34.8932 47.6666 32.5V10.8333C47.6666 8.4401 45.7265 6.5 43.3333 6.5Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M17.3333 45.5H34.6666" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M26 36.8333V45.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        <div class="text-xl-start text-center">
          <h5 class="cms-main-card-title">Qtd Acessos</h5>
          <h4 class="cms-main-card-qtd">{{ $propertyViewsCount }}</h4>
        </div>
      </div>
    </div>
    <div class="col-lg-4">
      <div class="cms-main-card flex-xl-row flex-column">
        <svg xmlns="http://www.w3.org/2000/svg" width="52" height="52" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="feather feather-heart"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
        <div class="text-xl-start text-center">
          <h5 class="cms-main-card-title">Favoritos</h5>
          <h4 class="cms-main-card-qtd">{{ $propertyFavoritesCount }}</h4>
        </div>
      </div>
    </div>
    <!-- <div class="col-lg-4">
      <div class="cms-main-card flex-xl-row flex-column">
        <svg width="54" height="54" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2.83366 2.83334H14.167C14.9462 2.83334 15.5837 3.47084 15.5837 4.25V12.75C15.5837 13.5292 14.9462 14.1667 14.167 14.1667H2.83366C2.05449 14.1667 1.41699 13.5292 1.41699 12.75V4.25C1.41699 3.47084 2.05449 2.83334 2.83366 2.83334Z" stroke="currentColor" stroke-width="0.75" stroke-linecap="round" stroke-linejoin="round"/><path d="M15.5837 4.25L8.50033 9.20833L1.41699 4.25" stroke="currentColor" stroke-width="0.75" stroke-linecap="round" stroke-linejoin="round"/></svg>
        <div class="text-xl-start text-center">
          <h5 class="cms-main-card-title">Contatos</h5>
          <h4 class="cms-main-card-qtd">100</h4>
        </div>
      </div>
    </div> -->
  </div>
</section>

<section class="cms-property-info">
  <div class="row gy-4">
    <div class="col-xl-6">
      <div class="cms-white-card">
        <h4 class="cms-property-info-title">{{ $property['cidade_nome'] }}, {{ $property['bairro_nome'] }}</h4>
        <h5 class="cms-property-info-subtitle">{{ $property['cidade_nome'] }}, {{ $property['bairro_nome'] }}</h5>

        <ul class="nav nav-tabs" id="cmsPropertyInfoTab" role="tablist">
          @if($property['finalidade_id'] != 2 && $property['valor_venda'] > 0)
            <li class="nav-item" role="presentation">
              <button            
                @class([
                  'nav-link',
                  'active' => $activePriceTab === 'buy'
                ])
                id="sell-tab"
                data-bs-toggle="tab"
                data-bs-target="#sell"
                type="button"
                role="tab"
                aria-controls="sell"
                aria-selected="true"
              >
                Venda
              </button>
            </li>
          @endif
          @if($property['finalidade_id'] != 1 && $property['valor_locacao'] > 0)
            <li class="nav-item" role="presentation">
              <button
                @class([
                  'nav-link',
                  'active' => $activePriceTab === 'rent'
                ])
                id="rent-tab"
                data-bs-toggle="tab"
                data-bs-target="#rent"
                type="button"
                role="tab"
                aria-controls="rent"
                aria-selected="false"
              >
                Aluguel
              </button>
            </li>
          @endif
        </ul>

        <div class="tab-content" id="cmsPropertyInfoTabContent">
          <div
            @class([
              'tab-pane',
              'fade',
              'active' => $activePriceTab === 'buy',
              'show' => $activePriceTab === 'buy',
            ])
            id="sell"
            role="tabpanel"
            aria-labelledby="sell-tab"
          >
            <h6 class="property-type">{{ $property['categoria_tipo_imovel_nome'] }}</h6>
            <h5 class="property-price">R$ {{ $property['valor_venda'] }}</h5>

            <ul class="list-group list-group-flush">
              <li class="list-group-item d-flex justify-content-between align-items-center">
                <p class="list-group-item-key">Condomínio</p>
                <p class="list-group-item-value">R${{ $property['valor_condominio'] }}/mês</p>
              </li>
              <li class="list-group-item d-flex justify-content-between align-items-center">
                <p class="list-group-item-key">IPTU</p>
                <p class="list-group-item-value">R${{ $property['valor_iptu'] }}</p>
              </li>
            </ul>
          </div>
          <div
            @class([
              'tab-pane',
              'fade',
              'active' => $activePriceTab === 'rent',
              'show' => $activePriceTab === 'rent',
            ])
            id="rent"
            role="tabpanel"
            aria-labelledby="rent-tab"
          >
            <h6 class="property-type">{{ $property['categoria_tipo_imovel_nome'] }}</h6>
            <h5 class="property-price">R$ {{ $property['valor_locacao'] }}</h5>

            <ul class="list-group list-group-flush">
              <li class="list-group-item d-flex justify-content-between align-items-center">
                <p class="list-group-item-key">Condomínio</p>
                <p class="list-group-item-value">R${{ $property['valor_condominio'] }}/mês</p>
              </li>
              <li class="list-group-item d-flex justify-content-between align-items-center">
                <p class="list-group-item-key">IPTU</p>
                <p class="list-group-item-value">R${{ $property['valor_iptu'] }}</p>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
    <div class="col-xl-6">
      <div class="cms-white-card">
        @if($propertyIsInHighDemand)
          <div class="high-search-card">
            <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M14 23.3333V11.6667" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M21 23.3333V4.66667" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M7 23.3333V18.6667" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            <p><strong>Este imóvel está com alta procura</strong><br>{{ $propertyRecentlyViewsCount }} visitas recentemente</p>
          </div>
        @endif

        <h4 class="cms-property-info-title">Opções</h4>

        <div class="row cms-property-info-switch-group">
          <div class="col-lg-6">
            <label for="highlight-property" class="form-label">Destacar imóvel?</label>
            <div class="form-check form-switch form-switch-lg main-switch">
              <input
                class="form-check-input"
                type="checkbox"
                id="highlight-property"
                data-route="{{ route('cms.properties-highlight.index', $property->id) }}"
                {{ $property->destaque ? 'checked' : '' }}
              >
            </div>
            <p class="sub-info">
              Ao destacar o imóvel ele terá prioridade nas exibições das buscas.
            </p>
          </div>
          <div class="col-lg-6">
            <label for="permuta-property" class="form-label">Aceita Permuta?</label>
            <div class="form-check form-switch form-switch-lg main-switch">
              <input 
                class="form-check-input" 
                type="checkbox" 
                id="permuta-property"
                data-route="{{ route('cms.properties-permuta.index', $property->id) }}"
                {{ $property->ACEITA_PERMUTA ? 'checked' : '' }}
              >
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<main>

  <!-- <section class="property-selected-galery d-lg-block d-none">
    <div class="property-selected-imgs d-flex gap-3">
      @if(isset($property['imovel_fotos'][0]))
        <a href="#" class="gallery-photo">
          <img src="https://s3-sa-east-1.amazonaws.com/miranttebr/fotos/{{ $property['imovel_fotos'][0]['arquivo'] }}" alt="" class="img-fluid property-main-img" data-slide="0">
        </a>
      @endif
      <div class="d-flex flex-column">
        @if(isset($property['imovel_fotos'][1]))
          <a href="#" class="gallery-photo">
            <img src="https://s3-sa-east-1.amazonaws.com/miranttebr/fotos/{{ $property['imovel_fotos'][1]['arquivo'] }}" alt="" class="img-fluid property-img" data-slide="1">
          </a>
        @endif
        @if(isset($property['imovel_fotos'][2]))
          <a href="#" class="gallery-photo">
            <img src="https://s3-sa-east-1.amazonaws.com/miranttebr/fotos/{{ $property['imovel_fotos'][2]['arquivo'] }}" alt="" class="img-fluid property-img" data-slide="2">
          </a>
        @endif
        @if(isset($property['imovel_fotos'][3]))
          <a href="#" class="gallery-photo more-photos">
            <img src="https://s3-sa-east-1.amazonaws.com/miranttebr/fotos/{{ $property['imovel_fotos'][3]['arquivo'] }}" alt="" class="img-fluid property-img" data-slide="3">
          </a>
        @endif
      </div>          
    </div>
  </section>

  <div class="property-selected-galery-slider white-dots d-lg-none d-block">
    @if(isset($property['imovel_fotos'][0]))
      <div class="property-selected-galery-slider-item d-flex justify-content-center">
        <a href="#" class="gallery-photo">
          <img src="https://s3-sa-east-1.amazonaws.com/miranttebr/fotos/{{ $property['imovel_fotos'][0]['arquivo'] }}" alt="" class="img-fluid property-main-img" data-slide="0">
        </a>
      </div>
    @endif
    @if(isset($property['imovel_fotos'][1]))
      <div class="property-selected-galery-slider-item d-flex justify-content-center">
        <a href="#" class="gallery-photo">
          <img src="https://s3-sa-east-1.amazonaws.com/miranttebr/fotos/{{ $property['imovel_fotos'][1]['arquivo'] }}" alt="" class="img-fluid property-main-img" data-slide="1">
        </a>
      </div>
    @endif
    @if(isset($property['imovel_fotos'][2]))
      <div class="property-selected-galery-slider-item d-flex justify-content-center">
        <a href="#" class="gallery-photo">
          <img src="https://s3-sa-east-1.amazonaws.com/miranttebr/fotos/{{ $property['imovel_fotos'][2]['arquivo'] }}" alt="" class="img-fluid property-main-img" data-slide="2">
        </a>
      </div>
    @endif
    @if(isset($property['imovel_fotos'][3]))
      <div class="property-selected-galery-slider-item d-flex justify-content-center">
        <a href="#" class="gallery-photo more-photos">
          <img src="https://s3-sa-east-1.amazonaws.com/miranttebr/fotos/{{ $property['imovel_fotos'][3]['arquivo'] }}" alt="" class="img-fluid property-main-img" data-slide="3">
        </a>
      </div>
    @endif
  </div> -->

  <section class="property-selected-galery cms-property-gallery d-lg-block d-none">
    <div class="property-selected-imgs d-flex gap-3">
      @if(isset($property['imovel_fotos'][0]))
        <a href="#" class="gallery-photo">
          <img src="https://s3-sa-east-1.amazonaws.com/miranttebr/fotos/{{ $property['imovel_fotos'][0]['arquivo'] }}" alt="" class="img-fluid property-main-img" data-slide="0">
        </a>
      @endif

      <div class="d-flex flex-column">
        @if(isset($property['imovel_fotos'][1]))
          <a href="#" class="gallery-photo">
            <img src="https://s3-sa-east-1.amazonaws.com/miranttebr/fotos/{{ $property['imovel_fotos'][1]['arquivo'] }}" alt="" class="img-fluid property-img" data-slide="1">
          </a>
        @endif
        @if(isset($property['imovel_fotos'][2]))
          <a href="#" class="gallery-photo">
            <img src="https://s3-sa-east-1.amazonaws.com/miranttebr/fotos/{{ $property['imovel_fotos'][2]['arquivo'] }}" alt="" class="img-fluid property-img" data-slide="2">
          </a>
        @endif
        @if(isset($property['imovel_fotos'][3]))
          <a href="#" class="gallery-photo more-photos" data-slide="3">
            <img src="https://s3-sa-east-1.amazonaws.com/miranttebr/fotos/{{ $property['imovel_fotos'][3]['arquivo'] }}" alt="" class="img-fluid property-img">
          </a>
        @endif
      </div>
    </div>   
  </section>

  <div class="property-selected-galery-slider cms-property-gallery white-dots d-lg-none d-block">
    @if(isset($property['imovel_fotos'][0]))
      <div class="property-selected-galery-slider-item d-flex justify-content-center">
        <a href="#" class="gallery-photo">
          <img src="https://s3-sa-east-1.amazonaws.com/miranttebr/fotos/{{ $property['imovel_fotos'][0]['arquivo'] }}" alt="" data-slide="0">
        </a>
      </div>
    @endif
    @if(isset($property['imovel_fotos'][1]))
      <div class="property-selected-galery-slider-item d-flex justify-content-center">
        <a href="#" class="gallery-photo">
          <img src="https://s3-sa-east-1.amazonaws.com/miranttebr/fotos/{{ $property['imovel_fotos'][1]['arquivo'] }}" alt="" data-slide="1">
        </a>
      </div>
    @endif
    @if(isset($property['imovel_fotos'][2]))
      <div class="property-selected-galery-slider-item d-flex justify-content-center">
        <a href="#" class="gallery-photo">
          <img src="https://s3-sa-east-1.amazonaws.com/miranttebr/fotos/{{ $property['imovel_fotos'][2]['arquivo'] }}" alt="" data-slide="2">
        </a>
      </div>
    @endif
    @if(isset($property['imovel_fotos'][3]))
      <div class="property-selected-galery-slider-item d-flex justify-content-center">
        <a href="#" class="gallery-photo more-photos">
          <img src="https://s3-sa-east-1.amazonaws.com/miranttebr/fotos/{{ $property['imovel_fotos'][3]['arquivo'] }}" alt="" data-slide="3">
        </a>
      </div>
    @endif
  </div>

  <section class="property-infos cms-property-content">
    
    <div class="property-cta-buttons mt-0 d-flex flex-lg-row flex-column">
      @if($property['youtubeurl'])
        <a class="btn btn-main" href="#property-media">
          <svg width="15" height="18" viewBox="0 0 15 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.33337 1.59998L13.4667 8.79998L1.33337 16V1.59998Z" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
          Ver vídeo do imóvel
        </a>
      @endif
      @if($property['tourvirtual'])
        <a class="btn btn-main" href="#property-media">
          <svg width="16" height="16" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.06299 7.06787H8.84159V8.84647" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M2.43848 8.4907H4.21708V6.7121" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M8.84176 7.21011C8.59276 7.49469 8.34375 7.77926 8.05918 8.06384C5.56913 10.5539 2.61665 11.6922 1.47834 10.5539C0.340039 9.41558 1.44277 6.4631 3.96839 3.97305C6.49401 1.48301 9.41091 0.344704 10.5492 1.48301C11.0472 1.98102 11.1184 2.7636 10.8338 3.72405" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.21716 8.31348C4.11045 8.24233 4.0393 8.13562 3.93259 8.0289C1.44254 5.53886 0.304238 2.58638 1.44254 1.44807C2.58085 0.309766 5.53333 1.4125 8.02337 3.93812C10.5134 6.46373 11.6517 9.38064 10.5134 10.5189C9.90869 11.1237 8.80596 11.0881 7.52537 10.5545" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
          Ver visita virtual
        </a>
      @endif
    </div>

    <div class="position-relative property-features-content">
      <div class="property-features-slider position-absolute w-100 main-dots-style">
        @if($property['dormitorios'])
          <div class="property-features-item">
            <div class="property-features-card">
              <svg width="33" height="28" viewBox="0 0 18 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1 4.42297V14.2691" stroke="currentColor" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M11.4614 0.730713V4.42302" stroke="currentColor" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.61523 2.5769H13.3075" stroke="currentColor" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1 9.34607H15.7692C16.4492 9.34607 17 9.89684 17 10.5768V14.2691" stroke="currentColor" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1 11.8076H17" stroke="currentColor" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1 6.88452V9.34606H5.30769C5.30769 7.98668 4.20554 6.88452 2.84615 6.88452H1Z" stroke="currentColor" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
              <p>{{ $property['dormitorios'] }} quartos</p>
            </div>
          </div>
        @endif
        @if($property['wc'])
          <div class="property-features-item">
            <div class="property-features-card">
              <svg width="24" height="33" viewBox="0 0 12 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.3333 8.43332H1.93333C1.42 8.43332 1 8.01332 1 7.49998C1 6.98665 1.42 6.56665 1.93333 6.56665H10.3333C10.8467 6.56665 11.2667 6.98665 11.2667 7.49998C11.2667 8.01332 10.8467 8.43332 10.3333 8.43332Z" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M10.3331 8.43335C10.3331 10.7667 8.46644 12.6333 6.13311 12.6333C3.79977 12.6333 1.93311 10.7667 1.93311 8.43335" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M8.79337 11.7L9.40003 14.5H2.8667L3.47337 11.7" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.86657 6.56667H2.3999V2.36667C2.3999 1.34 3.2399 0.5 4.26657 0.5H7.9999C9.02657 0.5 9.86657 1.34 9.86657 2.36667V6.56667Z" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.2666 2.3667H5.19993" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
              <p>{{ $property['wc'] }} banheiros</p>
            </div>
          </div>
        @endif
        @if($property['vagas'])
          <div class="property-features-item">
            <div class="property-features-card">
              <svg width="37" height="42" viewBox="0 0 18 19" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M14.6104 13.6562H2.92285C2.33848 13.6562 1.86035 13.1219 1.86035 12.4688V10.0938C1.86035 8.7875 2.8166 7.71875 3.98535 7.71875H13.5479C14.7166 7.71875 15.6729 8.7875 15.6729 10.0938V12.4688C15.6729 13.1219 15.1947 13.6562 14.6104 13.6562Z" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M14.0791 7.71875H3.4541L4.5166 4.9875C4.83535 4.15625 5.5791 3.5625 6.4291 3.5625H11.051C11.901 3.5625 12.6447 4.15625 13.0166 4.9875L14.0791 7.71875Z" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M5.5791 13.6562H2.3916V14.8438C2.3916 15.4969 2.86973 16.0312 3.4541 16.0312H4.5166C5.10098 16.0312 5.5791 15.4969 5.5791 14.8438V13.6562Z" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M15.1416 13.6562H11.9541V14.8438C11.9541 15.4969 12.4322 16.0312 13.0166 16.0312H14.0791C14.6635 16.0312 15.1416 15.4969 15.1416 14.8438V13.6562Z" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1.86035 7.125H3.6666" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M14.0791 7.125H15.6729" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M11.4229 13.6562H6.11035L6.8541 11.9344C7.01348 11.5188 7.38535 11.2812 7.81035 11.2812H9.66973C10.0947 11.2812 10.4666 11.5188 10.626 11.9344L11.4229 13.6562Z" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.4541 10.6875H5.04785" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M12.4854 10.6875H14.0791" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
              <p>{{ $property['vagas'] }} vagas</p>
            </div>
          </div>
        @endif
        @if($property['area_util'])
          <div class="property-features-item">
            <div class="property-features-card">
              <svg width="30" height="30" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><mask id="path-1-inside-1" fill="white"><rect x="3.7085" y="0.395874" width="9.76666" height="9.76666" rx="1"/></mask><rect x="3.7085" y="0.395874" width="9.76666" height="9.76666" rx="1" stroke="currentColor" stroke-width="2.4" mask="url(#path-1-inside-1)"/><path d="M1.2666 2.83752V11.6042C1.2666 12.1565 1.71432 12.6042 2.2666 12.6042H11.0333" stroke="currentColor" stroke-width="1.2"/></svg>
              <p>{{ $property['area_util'] }}m²</p>
            </div>
          </div>
        @endif
        @if($property['ACEITA_PERMUTA'])
          <div class="property-features-item">
            <div class="property-features-card">
              <svg width="33" height="32" viewBox="0 0 33 32" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8.79165 31H4.16665C3.3489 31 2.56464 30.6839 1.9864 30.1213C1.40816 29.5587 1.08331 28.7956 1.08331 28V17.5C1.08331 16.7044 1.40816 15.9413 1.9864 15.3787C2.56464 14.8161 3.3489 14.5 4.16665 14.5H8.79165M19.5833 11.5V5.5C19.5833 4.30653 19.096 3.16193 18.2287 2.31802C17.3613 1.47411 16.1849 1 14.9583 1L8.79165 14.5V31H26.1816C26.9252 31.0082 27.6468 30.7546 28.2134 30.286C28.78 29.8174 29.1535 29.1654 29.265 28.45L31.3925 14.95C31.4596 14.52 31.4297 14.081 31.3051 13.6634C31.1805 13.2457 30.9641 12.8594 30.6708 12.5313C30.3775 12.2031 30.0144 11.9409 29.6066 11.7628C29.1988 11.5848 28.7561 11.4951 28.3091 11.5H19.5833Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
              <p>Aceita permuta</p>
            </div>
          </div>
        @endif
      </div>
    </div>
    
    <div class="description-box gray-light-box">
      <h5>Descrição</h5>
      <p>
        {{ $property['descricao_completa'] }}
      </p>
      <h5>Estabelecimentos próximos</h5>
      <div class="proximities d-flex flex-wrap gap-1">
        @forelse ($property['proximidades'] as $proximity)
          <span class="badge rounded-pill bg-main-dark">{{ $proximity }}</span>
        @empty
          <p class="m-0">Nenhum registro de estabelecimento próximo.</p>
        @endforelse
      </div>
    </div>

    @if(
      (isset($property['google_maps_iframe_src']) && $property['google_maps_iframe_src']) ||
      $property['tourvirtual'] ||
      $property['youtubeurl']
    )
      <div class="mapa-box gray-light-box" id="property-media">
        <ul class="nav nav-pills mb-3" id="map-box-tab" role="tablist">
          @if(isset($property['google_maps_iframe_src']) && $property['google_maps_iframe_src'])
            <li class="nav-item" role="presentation">
              <button class="nav-link active" id="pills-map-tab" data-bs-toggle="pill" data-bs-target="#pills-map" type="button" role="tab" aria-controls="pills-map" aria-selected="true">
                <svg width="11" height="13" viewBox="0 0 11 13" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.375 5.41663C10.375 9.20829 5.5 12.4583 5.5 12.4583C5.5 12.4583 0.625 9.20829 0.625 5.41663C0.625 4.1237 1.13861 2.88372 2.05285 1.96948C2.96709 1.05524 4.20707 0.541626 5.5 0.541626C6.79293 0.541626 8.03291 1.05524 8.94715 1.96948C9.86139 2.88372 10.375 4.1237 10.375 5.41663Z" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/><path d="M5.5 7.04163C6.39746 7.04163 7.125 6.31409 7.125 5.41663C7.125 4.51916 6.39746 3.79163 5.5 3.79163C4.60254 3.79163 3.875 4.51916 3.875 5.41663C3.875 6.31409 4.60254 7.04163 5.5 7.04163Z" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Mapa
              </button>
            </li>
          @endif
          @if($property['tourvirtual'])
            <li class="nav-item" role="presentation">
              <button class="nav-link" id="pills-tour-tab" data-bs-toggle="pill" data-bs-target="#pills-tour" type="button" role="tab" aria-controls="pills-tour" aria-selected="false">
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.06299 7.06787H8.84159V8.84647" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M2.43848 8.4907H4.21708V6.7121" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M8.84176 7.21011C8.59276 7.49469 8.34375 7.77926 8.05918 8.06384C5.56913 10.5539 2.61665 11.6922 1.47834 10.5539C0.340039 9.41558 1.44277 6.4631 3.96839 3.97305C6.49401 1.48301 9.41091 0.344704 10.5492 1.48301C11.0472 1.98102 11.1184 2.7636 10.8338 3.72405" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.21716 8.31348C4.11045 8.24233 4.0393 8.13562 3.93259 8.0289C1.44254 5.53886 0.304238 2.58638 1.44254 1.44807C2.58085 0.309766 5.53333 1.4125 8.02337 3.93812C10.5134 6.46373 11.6517 9.38064 10.5134 10.5189C9.90869 11.1237 8.80596 11.0881 7.52537 10.5545" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Tour virtual
              </button>
            </li>
          @endif
          @if($property['youtubeurl'])
            <li class="nav-item" role="presentation">
              <button class="nav-link" id="pills-video-tab" data-bs-toggle="pill" data-bs-target="#pills-video" type="button" role="tab" aria-controls="pills-video" aria-selected="false">
                <svg width="12" height="12" viewBox="0 0 15 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.33337 1.59998L13.4667 8.79998L1.33337 16V1.59998Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Vídeo do imóvel
              </button>
            </li>
          @endif
        </ul>

        <select class="mapa-box-mobile-nav selectpicker no-mobile-style d-lg-none" id="mapa-box-mobile-nav" data-width="100%" data-mobile="false">
          @if(isset($property['google_maps_iframe_src']) && $property['google_maps_iframe_src'])
            <option value="#pills-map-tab">Mapa</option>
          @endif
          @if($property['tourvirtual'])
            <option value="#pills-tour-tab">Tour virtual</option>
          @endif
          @if($property['youtubeurl'])
            <option value="#pills-video-tab">Vídeo do imóvel</option>
          @endif
        </select>
        
        <div class="tab-content" id="map-box-tabContent">
          @if(isset($property['google_maps_iframe_src']) && $property['google_maps_iframe_src'])
            <div class="tab-pane fade show active" id="pills-map" role="tabpanel" aria-labelledby="pills-map-tab">                  
              <div class="position-relative">
                <iframe src="{{ $property['google_maps_iframe_src'] }}" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
              </div>
            </div>
          @endif
          @if($property['tourvirtual'])
            <div class="tab-pane fade show" id="pills-tour" role="tabpanel" aria-labelledby="pills-tour-tab">
              <div class="position-relative">
                <iframe src="https://www.google.com/maps/embed?pb=!4v1630613218271!6m8!1m7!1sCAoSLEFGMVFpcE5ONkZrdktucTJtOGs2MkhEZXZoNlExZkh4X1g3NkxQWjh3T1J1!2m2!1d-23.6540923!2d-45.43678870000001!3f240!4f0!5f0.7820865974627469" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
              </div>
            </div>
          @endif
          @if($property['youtubeurl'])
            <div class="tab-pane fade show" id="pills-video" role="tabpanel" aria-labelledby="pills-video-tab"></div>
          @endif
        </div>
      </div>
    @endif

    @if (isset($property['permuta_descricao']) && trim($property['permuta_descricao']) !== '')
      <div class="exchange-box gray-light-box">
        <h5>Permuta</h5>
        <p>
          {{ $property['permuta_descricao'] }}
        </p>
      </div>
    @endif

  </section>

</main>

<!-- Galery Modal -->
<div class="modal fade" id="galleryModal" tabindex="-1" aria-labelledby="galleryModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-fullscreen">
    <div class="modal-content">
      <div class="modal-header justify-content-lg-between flex-lg-row flex-column">
        <div class="modal-header-left d-flex flex-column">
          <div class="d-flex align-items-lg-center align-items-start justify-content-lg-start justify-content-between">
            <h5 class="modal-title" id="galleryModalLabel">{{ $property['cidade_nome'] }}, {{ $property['bairro_nome'] }}</h5>
            <div class="top-tags d-lg-flex d-none gap-2">
              <span class="badge rounded-pill tag-cod-imovel">Cód.: {{ $property['id'] }}</span>
            </div>
            <button type="button" class="btn-close d-lg-none d-block" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="publish-info d-flex">
            <p>{{ $property['cidade_nome'] }}, {{ $property['bairro_nome'] }}</p>
            <p>Publicado {{ $property['publicado_em'] }}</p>
          </div>
          <div class="top-tags d-lg-none d-flex gap-2">
            <span class="badge rounded-pill tag-cod-imovel">Cód.: {{ $property['id'] }}</span>
            @if($shouldDisplayFavoriteButton)
              <a
                class="cursor-pointer favorite-button"
                data-route-store="{{ route('properties.favorites.store', $property['id']) }}"
                data-route-destroy="{{ route('properties.favorites.destroy', $property['id']) }}"
              >
                <span class="badge rounded-circle favorite-tag {{ $propertyFavorited ? 'favorited' : '' }}">
                  <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="feather feather-heart"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
                </span>
              </a> 
            @endif
          </div>
        </div>
        <div class="modal-header-right d-flex align-items-center justify-content-lg-start justify-content-between">
          <!-- <p class="property-price-modal">R$ 1.950.000,00</p> -->
          <button type="button" class="btn-close d-lg-block d-none" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
      </div>
      <div class="modal-body d-block px-5">
        <div class="slider slider-single">
          @foreach($property['imovel_fotos'] as $photo)
            <div>
              <img src="https://s3-sa-east-1.amazonaws.com/miranttebr/fotos/{{ $photo['arquivo'] }}" alt="">
            </div>  
          @endforeach
        </div>

        <div class="property-cta-buttons d-flex flex-lg-row flex-column">
          @if($property['youtubeurl'])
            <a class="btn btn-main" href="#">
              <svg width="15" height="18" viewBox="0 0 15 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.33337 1.59998L13.4667 8.79998L1.33337 16V1.59998Z" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
              Ver vídeo do imóvel
            </a>
          @endif
          @if($property['tourvirtual'])
            <a class="btn btn-main" href="#">
              <svg width="16" height="16" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.06299 7.06787H8.84159V8.84647" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M2.43848 8.4907H4.21708V6.7121" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M8.84176 7.21011C8.59276 7.49469 8.34375 7.77926 8.05918 8.06384C5.56913 10.5539 2.61665 11.6922 1.47834 10.5539C0.340039 9.41558 1.44277 6.4631 3.96839 3.97305C6.49401 1.48301 9.41091 0.344704 10.5492 1.48301C11.0472 1.98102 11.1184 2.7636 10.8338 3.72405" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.21716 8.31348C4.11045 8.24233 4.0393 8.13562 3.93259 8.0289C1.44254 5.53886 0.304238 2.58638 1.44254 1.44807C2.58085 0.309766 5.53333 1.4125 8.02337 3.93812C10.5134 6.46373 11.6517 9.38064 10.5134 10.5189C9.90869 11.1237 8.80596 11.0881 7.52537 10.5545" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
              Ver visita virtual
            </a>
          @endif
        </div>

        <div class="slider slider-nav" id="slider-nav">
          @foreach($property['imovel_fotos'] as $photo)
            <div>
              <img src="https://s3-sa-east-1.amazonaws.com/miranttebr/fotos/{{ $photo['arquivo'] }}" alt="">
            </div>  
          @endforeach
        </div>

      </div>
    </div>
  </div>
</div>

@endsection

@section('js')
<script src="{{ asset('assets/js/cms/properties/show.js') }}"></script>
<script src="{{ asset('assets/js/cms/properties/slider-show.js') }}"></script>
@endsection