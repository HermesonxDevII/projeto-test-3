@extends('layouts.logged')

@section('title', 'Meus imóveis')

@section('content')
  <h1 class="du-title-1">Meus imóveis</h1>

  <div class="mt-3">@include('_partials.alerts')</div>

  @if (!auth()->user()->has_my_properties_permission || !$userHasProperties)
      <section class="user-my-properties-info-section">
          <div class="info d-flex flex-column text-center justify-content-center align-items-center mt-5">
              <div class="w-50">
                  <span class="icon">
                      <svg width="100" height="100" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <circle cx="50" cy="50" r="50" fill="#CF2929" fill-opacity="0.21"/>
                          <path d="M31.25 43.7501L50 29.1667L68.75 43.7501V66.6668C68.75 67.7718 68.311 68.8316 67.5296 69.613C66.7482 70.3944 65.6884 70.8334 64.5833 70.8334H35.4167C34.3116 70.8334 33.2518 70.3944 32.4704 69.613C31.689 68.8316 31.25 67.7718 31.25 66.6668V43.7501Z" stroke="#404040" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                          <path d="M43.75 70.8333V50H56.25V70.8333" stroke="#404040" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                      </svg>
                  </span>
                  <h3 class="title mt-3">{{ $infoTitle }}</h3>
                  <p class="description">{{ $infoDescription }}</p>
                  @if($userHasProperties)
                      <button
                          class="btn btn-main rounded-pill mt-3 send-confirmation-mail-button"
                          data-route="{{ route('user.my-properties.send-confirmation-mail') }}"
                      >
                          Confirmar e-mail
                      </button>
                  @endif
              </div>
          </div>
      </section>
  @endif

  @if (auth()->user()->has_my_properties_permission && $userHasProperties)
    <section class="dp-dashboard-info">
      <div class="dp-info-card">
        <div class="d-flex align-items-center">
          <h2 class="dp-info-card-number">{{ $myPropertiesViewsCount }}</h2>
          <p class="dp-info-card-text ms-3">visualizações <br> em seus imóveis</p>
        </div>
        <span class="vertical-line"></span>
        <div class="d-flex align-items-center">
          <h2 class="dp-info-card-number">{{ $myPropertiesContactsCount }}</h2>
          <p class="dp-info-card-text ms-3">contatos para <br> mais informações</p>
        </div>
      </div>
    </section>

    <section class="dp-dashboard-properties">

      <h2 class="du-title-2 mb-4">Confira seus imóveis</h2>

      <div class="row">
        @foreach($myProperties as $property)
        <div class="col-12 col-md-6 col-lg-4 mb-4">
          <div class="card imovel-card w-100">

          <a class="stretched-link" href="{{ route('user.my-properties.show', $property->id) }}"></a>
                    
            <div class="imovel-card-img-group">
              <div class="imovel-card-slider slider-reloader">
                @foreach($property->imovelFotos as $photo)
                  <div class="imovel-img">
                    <img src="{{ 'https://s3-sa-east-1.amazonaws.com/miranttebr/fotos/' . $photo['arquivo'] }}" class="card-img-top" alt="...">
                  </div>
                @endforeach
              </div>   
            </div>
            <div class="card-body position-relative">
            
              <div class="d-flex justify-content-between align-items-center">
                <h6 class="imovel-type">{{ $property->categoria_tipo_imovel_nome }}</h6>
                <span class="badge rounded-pill tag-cod-imovel">Cód.: {{ $property->id }}</span>
              </div>

              <h6 class="imovel-card-price">R$ {{ $property->valor_venda_ou_locacao }}</h6>
              <p class="imovel-card-location">{{ $property->cidade_nome }}, {{ $property->bairro_nome }}</p>

              <ul class="imovel-info list-inline">
                <li class="d-inline-flex align-items-center gap-1">
                  <svg width="17" height="17" viewBox="0 0 18 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1 4.42297V14.2691" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M11.4614 0.730713V4.42302" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.61523 2.5769H13.3075" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1 9.34607H15.7692C16.4492 9.34607 17 9.89684 17 10.5768V14.2691" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1 11.8076H17" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1 6.88452V9.34606H5.30769C5.30769 7.98668 4.20554 6.88452 2.84615 6.88452H1Z" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                  {{ $property->dormitorios }}
                </li>
                <li class="d-inline-flex align-items-center gap-1">
                  <svg width="16" height="16" viewBox="0 0 12 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.3333 8.43332H1.93333C1.42 8.43332 1 8.01332 1 7.49998C1 6.98665 1.42 6.56665 1.93333 6.56665H10.3333C10.8467 6.56665 11.2667 6.98665 11.2667 7.49998C11.2667 8.01332 10.8467 8.43332 10.3333 8.43332Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M10.3331 8.43335C10.3331 10.7667 8.46644 12.6333 6.13311 12.6333C3.79977 12.6333 1.93311 10.7667 1.93311 8.43335" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M8.79337 11.7L9.40003 14.5H2.8667L3.47337 11.7" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.86657 6.56667H2.3999V2.36667C2.3999 1.34 3.2399 0.5 4.26657 0.5H7.9999C9.02657 0.5 9.86657 1.34 9.86657 2.36667V6.56667Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.2666 2.3667H5.19993" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                  {{ $property->wc }}
                </li>
                <li class="d-inline-flex align-items-center gap-1">
                  <svg width="18" height="18" viewBox="0 0 18 19" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M14.6104 13.6562H2.92285C2.33848 13.6562 1.86035 13.1219 1.86035 12.4688V10.0938C1.86035 8.7875 2.8166 7.71875 3.98535 7.71875H13.5479C14.7166 7.71875 15.6729 8.7875 15.6729 10.0938V12.4688C15.6729 13.1219 15.1947 13.6562 14.6104 13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M14.0791 7.71875H3.4541L4.5166 4.9875C4.83535 4.15625 5.5791 3.5625 6.4291 3.5625H11.051C11.901 3.5625 12.6447 4.15625 13.0166 4.9875L14.0791 7.71875Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M5.5791 13.6562H2.3916V14.8438C2.3916 15.4969 2.86973 16.0312 3.4541 16.0312H4.5166C5.10098 16.0312 5.5791 15.4969 5.5791 14.8438V13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M15.1416 13.6562H11.9541V14.8438C11.9541 15.4969 12.4322 16.0312 13.0166 16.0312H14.0791C14.6635 16.0312 15.1416 15.4969 15.1416 14.8438V13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1.86035 7.125H3.6666" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M14.0791 7.125H15.6729" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M11.4229 13.6562H6.11035L6.8541 11.9344C7.01348 11.5188 7.38535 11.2812 7.81035 11.2812H9.66973C10.0947 11.2812 10.4666 11.5188 10.626 11.9344L11.4229 13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.4541 10.6875H5.04785" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M12.4854 10.6875H14.0791" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                  {{ $property->vagas }}
                </li>
                <li class="d-inline-flex align-items-center gap-1">
                  <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><mask id="path-1-inside-1" fill="white"><rect x="3.7085" y="0.395874" width="9.76666" height="9.76666" rx="1"/></mask><rect x="3.7085" y="0.395874" width="9.76666" height="9.76666" rx="1" stroke="#5F5C6B" stroke-width="2.4" mask="url(#path-1-inside-1)"/><path d="M1.2666 2.83752V11.6042C1.2666 12.1565 1.71432 12.6042 2.2666 12.6042H11.0333" stroke="#5F5C6B" stroke-width="1.2"/></svg>
                  {{ $property->area_util ?? '-' }}m²
                </li>
              </ul>

              <div class="proximities d-flex gap-1">
                @forelse ($property['proximidades'] as $proximity)
                  <span class="badge rounded-pill bg-main-dark">{{ $proximity }}</span>
                @empty
                <span class="badge"></span>
                @endforelse
                @if ($property['possui_mais_de_3_proximidades'])
                  <span class="badge rounded-circle bg-main-dark">+</span>
                @endif
              </div>                      
            </div>
          </div>
        </div>
        @endforeach
      </div>
  @endif

</section>

@endsection
@section('js')
  <script src="{{ mix('/js/user/my-properties/index.min.js') }}"></script>
@endsection