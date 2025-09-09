@extends('layouts.site')

@section('title', $pageTitle)

@section('head')
  <meta name="description" content="{{ $property['descricao_completa'] }}">
  <link rel="canonical" href="{{ $property->show_link }}" />

  <meta property="og:url" content="{{ $property->show_link }}"/>
  <meta property="og:type" content="article"/>
  <meta property="og:title" content="{{ $pageTitle }}"/>
  <meta property="og:description" content="{{ $property['descricao_completa'] }}"/>

  @if(isset($property['imovel_fotos'][0]))
    <link rel="image_src" href="https://s3-sa-east-1.amazonaws.com/miranttebr/fotos/{{ $property['imovel_fotos'][0]['arquivo'] }}">
    <meta property="og:image" content="https://s3-sa-east-1.amazonaws.com/miranttebr/fotos/{{ $property['imovel_fotos'][0]['arquivo'] }}"/>
  @endif
@endsection

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('assets/plugins/bootstrap-datepicker/bootstrap-datepicker.min.css') }}"/>
<link rel="stylesheet" href="{{ mix('/css/property-gallery.min.css') }}">

<style>
  header {
    position: relative;
  }
  header .navbar {
    background-color: #FFF;
  }
  header .navbar .navbar-nav .nav-link {
    color: #000;
  }

  section#spotlight {
    padding: 4rem !important;
  }

  .fill {
    display: flex;
    justify-content: center;
    align-items: center;
    overflow: hidden
}
  .fill img {
    flex-shrink: 0;
    min-width: 100%;
    min-height: 100%
}

.fs-34px {
    font-size: 34px;
}

.launch-name {
    margin-bottom: 0px;
    font-size: 40px;
}

</style>

@if (count($property['imovel_fotos']) > 4)
  <style>
    .more-photos::after {
      content: '+ <?= count($property['imovel_fotos']) - 4 ?> fotos';
    }
  </style>
@endif

@endsection

@section('content')
<section class="slider home-slider position-relative top-0">

  <div id="sliderHome" class="carousel slide" data-bs-ride="">
    <div class="slider-home-item">
      <picture>
        @if(isset($launch->top_image))
          <img src="{{ url(imageView($launch->top_image)) }}" alt="Slider principal">
        @else
          <img src="{{ asset('assets/img/banner-lancamento.jpg') }}" alt="Slider principal">
        @endif
      </picture>
    </div>
  </div>

  <div class ="slider-content launch-header position-absolute w-100 top-50 start-0 translate-middle-y">
    <div class="container-xl">
      <div class="row px-lg-0 px-3">
        <div class="col-xxl-10">
            <span class="badge rounded-pill bg-danger launch-bdg">LANÇAMENTO</span>
            @if (isset($launch->name))
                <h1 class="slider-title launch-ttl launch-name">{{ $launch->name }}</h1>
                <h2 class="slider-title launch-ttl fs-34px">
                    {{ $launch->title ? $launch->title : $propertyTitle }} </h2>
            @else
                <h2 class="slider-title launch-ttl">{{ $launch->title ? $launch->title : $propertyTitle }} </h2>
            @endif

          <div class="d-flex flex-column gap-lg-2 gap-3">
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

            <div id="slider-home-dots" class="position-relative order-lg-last order-first"></div>
          </div>

        </div>
      </div>
    </div>
  </div>

  <a href="#home-main-content" class="home-arrow-down-anchor d-lg-block d-none"></a>
</section>

<main>
  <div class="d-flex">
    <div class="container-lg property-images-container ms-0">

      <section class="property-infos infos-launch">

        <nav class="breadcrumb-infos d-lg-block" aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Lançamentos</li>
          </ol>
        </nav>

        <div class="d-flex flex-xxl-row flex-column justify-content-between">
          <div class="d-flex flex-fill flex-column">
            <h1 class="property-selected-location">Lançamento Exclusivo</h1>
          </div>
          <div class="share-property-group d-lg-flex d-none align-items-center">
            <p>Compartilhe!</p>
            <div class="d-flex gap-3 ms-3 mb-0">
              <a href="https://api.whatsapp.com/send?text={{ $pageTitle }} | Mirantte Negócios Imobiliários - {{ $property->show_link }}" target="_blank">
                <svg width="31" height="31" viewBox="0 0 63 63" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="31.5" cy="31.5" r="31.5" fill="#40C351"></circle><path d="M17.75 44.4772L19.7705 37.101C18.524 34.9425 17.8685 32.493 17.8692 29.9842C17.873 22.1355 24.26 15.75 32.1095 15.75C35.9188 15.7515 39.4932 17.2342 42.182 19.9245C44.87 22.6155 46.3505 26.1915 46.349 29.9955C46.346 37.8442 39.9575 44.2305 32.1095 44.2305C32.1088 44.2305 32.1095 44.2305 32.1095 44.2305H32.1035C29.7208 44.2297 27.3785 43.632 25.2987 42.4972L17.75 44.4772Z" fill="white"></path><path d="M17.7506 44.8523C17.6516 44.8523 17.5556 44.8133 17.4844 44.7413C17.3906 44.646 17.3539 44.5073 17.3891 44.379L19.3684 37.152C18.1414 34.9725 17.4941 32.4975 17.4956 29.985C17.4986 21.9285 24.0544 15.375 32.1102 15.375C36.0177 15.3765 39.6889 16.8983 42.4482 19.6598C45.2074 22.422 46.7262 26.0925 46.7246 29.9955C46.7216 38.0513 40.1651 44.6055 32.1102 44.6055C29.7184 44.6048 27.3521 44.0145 25.2521 42.8978L17.8459 44.8395C17.8144 44.8485 17.7829 44.8523 17.7506 44.8523Z" fill="white"></path><path d="M40.4814 21.624C38.2464 19.3875 35.2757 18.1553 32.1137 18.1545C25.5857 18.1545 20.2764 23.4615 20.2734 29.985C20.2727 32.2208 20.8982 34.3973 22.0832 36.282L22.3652 36.7298L21.1689 41.0955L25.6487 39.921L26.0814 40.1775C27.8979 41.256 29.9814 41.826 32.1054 41.8268H32.1099C38.6334 41.8268 43.9427 36.519 43.9449 29.9948C43.9457 26.8335 42.7164 23.8605 40.4814 21.624Z" fill="#40C351"></path><path fill-rule="evenodd" clip-rule="evenodd" d="M28.5503 24.0338C28.284 23.4413 28.0035 23.4293 27.7493 23.4188C27.5415 23.4098 27.3045 23.4105 27.0675 23.4105C26.8305 23.4105 26.445 23.4998 26.1188 23.856C25.7925 24.2123 24.873 25.0725 24.873 26.823C24.873 28.5735 26.148 30.2655 26.3258 30.5025C26.5035 30.7395 28.7873 34.4468 32.4038 35.8733C35.409 37.0583 36.021 36.8228 36.6735 36.7635C37.326 36.7043 38.7788 35.9033 39.075 35.0723C39.3713 34.2413 39.3713 33.5295 39.2828 33.381C39.1935 33.2325 38.9565 33.144 38.601 32.9655C38.2455 32.787 36.4958 31.9268 36.1695 31.8083C35.8433 31.6898 35.6063 31.6305 35.3685 31.9868C35.1315 32.3423 34.4498 33.144 34.242 33.381C34.0343 33.6188 33.8265 33.6488 33.471 33.4703C33.1155 33.2918 31.9695 32.9168 30.6098 31.7048C29.5523 30.762 28.8383 29.5973 28.6305 29.241C28.4228 28.8855 28.608 28.6928 28.7865 28.515C28.9463 28.3553 29.142 28.0995 29.3205 27.8918C29.4983 27.684 29.5575 27.5355 29.676 27.2985C29.7945 27.0608 29.7353 26.853 29.646 26.6753C29.5583 26.4968 28.8668 24.7373 28.5503 24.0338Z" fill="white"></path></svg>
              </a>

              <a href="http://www.facebook.com/share.php?u={{ $property->show_link }}" target="_blank" rel="noopener noreferrer">
                <svg width="31" height="31" viewBox="0 0 31 31" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M15.5 31C24.0604 31 31 24.0604 31 15.5C31 6.93959 24.0604 0 15.5 0C6.93959 0 0 6.93959 0 15.5C0 24.0604 6.93959 31 15.5 31Z" fill="#3975EA"/><path fill-rule="evenodd" clip-rule="evenodd" d="M13.1555 24.4457V15.4995H11.3373V12.534H13.1555V10.7407C13.1555 8.32176 13.8787 6.57748 16.5272 6.57748H19.6779V9.53686H17.4593C16.3483 9.53686 16.0951 10.2751 16.0951 11.0483V12.534H19.5142L19.0475 15.4995H16.0951V24.4457H13.1555Z" fill="white"/></svg>
              </a>

              <a href="https://twitter.com/intent/tweet?text={{ $pageTitle }}&url={{ $property->show_link }}" target="_blank" rel="noopener noreferrer">
                <svg width="31" height="31" viewBox="0 0 30 31" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M15 31C23.2843 31 30 24.0604 30 15.5C30 6.93959 23.2843 0 15 0C6.71573 0 0 6.93959 0 15.5C0 24.0604 6.71573 31 15 31Z" fill="#1CB7EB"/><path d="M23 9.94583C22.4375 10.2687 21.75 10.4625 21.125 10.5271C21.8125 10.075 22.3125 9.36458 22.5625 8.525C21.9375 8.9125 21.25 9.23541 20.4375 9.42916C19.8125 8.71875 19 8.26666 18.0625 8.26666C16.25 8.26666 14.75 9.88125 14.75 11.9479C14.75 12.2062 14.75 12.5292 14.8125 12.7875C12.0625 12.6583 9.625 11.1729 8 8.97708C7.6875 9.49375 7.5625 10.1396 7.5625 10.85C7.5625 12.1417 8.125 13.2396 9 13.8854C8.4375 13.8854 7.9375 13.6917 7.5 13.4333V13.4979C7.5 15.2417 8.625 16.7271 10.125 17.1146C9.875 17.1792 9.5625 17.2437 9.25 17.2437C9.0625 17.2437 8.8125 17.2437 8.625 17.1792C9.0625 18.6646 10.25 19.6979 11.6875 19.6979C10.5625 20.6667 9.125 21.2479 7.625 21.2479C7.375 21.2479 7.125 21.2479 6.8125 21.1833C8.25 22.2167 10 22.8625 11.875 22.8625C17.9375 22.8625 21.25 17.3083 21.25 12.4646C21.25 12.3354 21.25 12.1417 21.25 12.0125C22 11.3667 22.5625 10.7208 23 9.94583Z" fill="white"/></svg>
              </a>
            </div>
          </div>
        </div>

        <div class="publish-info d-flex flex-lg-row flex-column mt-xxl-0 mt-lg-3 mt-0">
          <p>{{ $propertyAddress }}</p>
        </div>

        <div class="share-property-group d-flex d-lg-none align-items-center">
          <p>Compartilhe!</p>
          <div class="d-flex gap-4 ms-4 mb-0">
            <a href="https://api.whatsapp.com/send?text={{ $pageTitle }} | Mirantte Negócios Imobiliários - {{ $property->show_link }}" target="_blank">
              <svg width="31" height="31" viewBox="0 0 63 63" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="31.5" cy="31.5" r="31.5" fill="#40C351"></circle><path d="M17.75 44.4772L19.7705 37.101C18.524 34.9425 17.8685 32.493 17.8692 29.9842C17.873 22.1355 24.26 15.75 32.1095 15.75C35.9188 15.7515 39.4932 17.2342 42.182 19.9245C44.87 22.6155 46.3505 26.1915 46.349 29.9955C46.346 37.8442 39.9575 44.2305 32.1095 44.2305C32.1088 44.2305 32.1095 44.2305 32.1095 44.2305H32.1035C29.7208 44.2297 27.3785 43.632 25.2987 42.4972L17.75 44.4772Z" fill="white"></path><path d="M17.7506 44.8523C17.6516 44.8523 17.5556 44.8133 17.4844 44.7413C17.3906 44.646 17.3539 44.5073 17.3891 44.379L19.3684 37.152C18.1414 34.9725 17.4941 32.4975 17.4956 29.985C17.4986 21.9285 24.0544 15.375 32.1102 15.375C36.0177 15.3765 39.6889 16.8983 42.4482 19.6598C45.2074 22.422 46.7262 26.0925 46.7246 29.9955C46.7216 38.0513 40.1651 44.6055 32.1102 44.6055C29.7184 44.6048 27.3521 44.0145 25.2521 42.8978L17.8459 44.8395C17.8144 44.8485 17.7829 44.8523 17.7506 44.8523Z" fill="white"></path><path d="M40.4814 21.624C38.2464 19.3875 35.2757 18.1553 32.1137 18.1545C25.5857 18.1545 20.2764 23.4615 20.2734 29.985C20.2727 32.2208 20.8982 34.3973 22.0832 36.282L22.3652 36.7298L21.1689 41.0955L25.6487 39.921L26.0814 40.1775C27.8979 41.256 29.9814 41.826 32.1054 41.8268H32.1099C38.6334 41.8268 43.9427 36.519 43.9449 29.9948C43.9457 26.8335 42.7164 23.8605 40.4814 21.624Z" fill="#40C351"></path><path fill-rule="evenodd" clip-rule="evenodd" d="M28.5503 24.0338C28.284 23.4413 28.0035 23.4293 27.7493 23.4188C27.5415 23.4098 27.3045 23.4105 27.0675 23.4105C26.8305 23.4105 26.445 23.4998 26.1188 23.856C25.7925 24.2123 24.873 25.0725 24.873 26.823C24.873 28.5735 26.148 30.2655 26.3258 30.5025C26.5035 30.7395 28.7873 34.4468 32.4038 35.8733C35.409 37.0583 36.021 36.8228 36.6735 36.7635C37.326 36.7043 38.7788 35.9033 39.075 35.0723C39.3713 34.2413 39.3713 33.5295 39.2828 33.381C39.1935 33.2325 38.9565 33.144 38.601 32.9655C38.2455 32.787 36.4958 31.9268 36.1695 31.8083C35.8433 31.6898 35.6063 31.6305 35.3685 31.9868C35.1315 32.3423 34.4498 33.144 34.242 33.381C34.0343 33.6188 33.8265 33.6488 33.471 33.4703C33.1155 33.2918 31.9695 32.9168 30.6098 31.7048C29.5523 30.762 28.8383 29.5973 28.6305 29.241C28.4228 28.8855 28.608 28.6928 28.7865 28.515C28.9463 28.3553 29.142 28.0995 29.3205 27.8918C29.4983 27.684 29.5575 27.5355 29.676 27.2985C29.7945 27.0608 29.7353 26.853 29.646 26.6753C29.5583 26.4968 28.8668 24.7373 28.5503 24.0338Z" fill="white"></path></svg>
            </a>

            <a href="http://www.facebook.com/share.php?u={{ $property->show_link }}" target="_blank" rel="noopener noreferrer">
              <svg width="31" height="31" viewBox="0 0 31 31" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M15.5 31C24.0604 31 31 24.0604 31 15.5C31 6.93959 24.0604 0 15.5 0C6.93959 0 0 6.93959 0 15.5C0 24.0604 6.93959 31 15.5 31Z" fill="#3975EA"/><path fill-rule="evenodd" clip-rule="evenodd" d="M13.1555 24.4457V15.4995H11.3373V12.534H13.1555V10.7407C13.1555 8.32176 13.8787 6.57748 16.5272 6.57748H19.6779V9.53686H17.4593C16.3483 9.53686 16.0951 10.2751 16.0951 11.0483V12.534H19.5142L19.0475 15.4995H16.0951V24.4457H13.1555Z" fill="white"/></svg>
            </a>

            <a href="https://twitter.com/intent/tweet?text={{ $pageTitle }}&url={{ $property->show_link }}" target="_blank" rel="noopener noreferrer">
              <svg width="31" height="31" viewBox="0 0 30 31" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M15 31C23.2843 31 30 24.0604 30 15.5C30 6.93959 23.2843 0 15 0C6.71573 0 0 6.93959 0 15.5C0 24.0604 6.71573 31 15 31Z" fill="#1CB7EB"/><path d="M23 9.94583C22.4375 10.2687 21.75 10.4625 21.125 10.5271C21.8125 10.075 22.3125 9.36458 22.5625 8.525C21.9375 8.9125 21.25 9.23541 20.4375 9.42916C19.8125 8.71875 19 8.26666 18.0625 8.26666C16.25 8.26666 14.75 9.88125 14.75 11.9479C14.75 12.2062 14.75 12.5292 14.8125 12.7875C12.0625 12.6583 9.625 11.1729 8 8.97708C7.6875 9.49375 7.5625 10.1396 7.5625 10.85C7.5625 12.1417 8.125 13.2396 9 13.8854C8.4375 13.8854 7.9375 13.6917 7.5 13.4333V13.4979C7.5 15.2417 8.625 16.7271 10.125 17.1146C9.875 17.1792 9.5625 17.2437 9.25 17.2437C9.0625 17.2437 8.8125 17.2437 8.625 17.1792C9.0625 18.6646 10.25 19.6979 11.6875 19.6979C10.5625 20.6667 9.125 21.2479 7.625 21.2479C7.375 21.2479 7.125 21.2479 6.8125 21.1833C8.25 22.2167 10 22.8625 11.875 22.8625C17.9375 22.8625 21.25 17.3083 21.25 12.4646C21.25 12.3354 21.25 12.1417 21.25 12.0125C22 11.3667 22.5625 10.7208 23 9.94583Z" fill="white"/></svg>
            </a>
          </div>
        </div>

        <div class="description-box p-1">
          <h5>Descrição</h5>
          <p>
            {{ $property['descricao_completa'] }}
          </p>
          <h5>Estabelecimentos próximos</h5>
          <div class="proximities d-flex flex-wrap gap-1">
            @forelse ($property['proximidades'] as $proximity)
              <span class="badge rounded-pill bg-main-dark">{{ $proximity }}</span>
            @empty
              <p>Nenhum registro de estabelecimento próximo.</p>
            @endforelse
          </div>
        </div>

        <div class="launch-div-slider">
          <div class="slider-single-launch main-carousel-style" id="slider-launch">
            @if(isset($launch->launchGallery) && count($launch->launchGallery)>0)
              @foreach($launch->launchGallery as $photo)
              <div class="imovel-launch-card-slider fill">
                {{-- <a href="#" class="gallery-photo"> --}}
                  <img src="{{ url(imageView($photo->image)) }}" alt="{{imageViewName($photo->image)}}" >
                {{-- </a> --}}
              </div>
              @endforeach
            @elseif(isset($property['imovel_fotos']))
              @foreach($property['imovel_fotos'] as $photo)
              <div class="imovel-launch-card-slider fill">
                {{-- <a href="#" class="gallery-photo"> --}}
                  <img src="https://s3-sa-east-1.amazonaws.com/miranttebr/fotos/{{ $photo['arquivo'] }}" alt="" >
                {{-- </a> --}}
              </div>
              @endforeach
            @endif
          </div>
        </div>

        <div class="overview-property-card p-4 mt-4 d-lg-none d-block">
          <ul class="nav nav-tabs nav-justified" id="overviewPropertyTab" role="tablist">
            <h1 class="interesse-title">Tenho Interesse</h1>
            <h2 class="interesse-subtitle">Preencha o formulário e um dos nossos corretores entrará em contato.</h2>
          </ul>

          <div class="tab-content" id="overviewLaunch">
            <form class="form-ajax"
                id="interesse-form-launch-mobile"
                method="POST"
                action="{{ route('site.launch.send-interest') }}"
                autocomplete="off"
            >
              <input type="hidden" name="corretor_id" value="{{ $brokerId }}">
              <input type="hidden" name="imovel_id" value="{{ $property['id'] }}">
              <!-- <input type="hidden" name="finalidade_id" id="form-imovel-selecionado-finalidade-id"> -->

              <label for="interesse-name-mb" class="form-label">Nome</label>
              <input type="text" name="name" class="form-control" id="interesse-name-mb" placeholder="Digite seu nome">

              <label for="interesse-email-mb" class="form-label">Email</label>
              <input type="email" name="email" class="form-control" id="interesse-email-mb" placeholder="Digite seu email">

              <label for="interesse-telephone-mb" class="form-label">Telefone</label>
              <input type="tel" name="phone" class="form-control phone" id="interesse-telephone-mb" placeholder="Digite seu telefone">

            </form>
            <button
              type="submit"
              class="btn btn-main px-3 rounded-pill text-white w-100"
            >Enviar Contato </button>
          </div>

        </div>

        <div class="description-box p-1 mt-3">
          @if(count($launch->plants)>0 || strlen($launch->plant_description)>0)
          <h5 class="mt-4">Plantas</h5>
            @if(isset($launch->plant_description) && strlen($launch->plant_description)>0)
              <p>
                {!! nl2br($launch->plant_description) !!}
              </p>
            @endif
          @endif

          @if(isset($launch->plants) && count($launch->plants)>0)
            <ul class="nav nav-pills" id="plant-box-tab" role="tablist">
            @foreach($launch->plants as $key => $plant)
              <li class="nav-item pbt {{$key==0?'active':''}}" role="presentation">
                @php
                    $title = $plant->title;
                    $title = str_replace(" ", "", $title);
                @endphp
                <button class="nav-link {{$key==0?'active':''}}" id="pills-{{ $title }}-tab" data-bs-toggle="pill" data-bs-target="#pills-{{$title}}" type="button" role="tab" aria-controls="pills-{{$title}}" aria-selected="false">
                  {{$plant->title}}
                </button>
              </li>
            @endforeach
            </ul>
            <select class="mapa-box-mobile-nav box-mobile-nav selectpicker no-mobile-style d-lg-none" id="plant-box-mobile-nav" data-width="100%" data-mobile="false">
            @foreach($launch->plants as $key => $plant)
                @php
                    $title = $plant->title;
                    $title = str_replace(" ", "", $title);
                @endphp
                <option value="#pills-{{$title}}-tab">{{$plant->title}}</option>
            @endforeach
            </select>

            <div class="tab-content" id="plant-box-tabContent">
              @foreach($launch->plants as $key => $plant)
              @php
                  $title = $plant->title;
                  $title = str_replace(" ", "", $title);
              @endphp
              <div class="tab-pane fade {{$key==0?'show active':''}}" id="pills-{{$title}}" role="tabpanel" aria-labelledby="pills-{{$title}}-tab">
                <div class="launch-div-slider-tab part-maps slider-single-launch main-carousel-style">
                  @foreach($plant->plantGallery as $imagem)
                    <div class="part-card-slider">
                      <img src="{{ url(imageView($imagem->image)) }}" alt="{{imageViewName($imagem->image)}}">
                      @if(isset($imagem->subtitle))
                      <span class="tab-subtitle">{{$imagem->subtitle}}</span>
                      @endif
                    </div>
                   @endforeach
                </div>
              </div>
              @endforeach

            </div>
          @endif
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
                  <button class="nav-link" id="pills-map-tab" data-bs-toggle="pill" data-bs-target="#pills-map" type="button" role="tab" aria-controls="pills-map" aria-selected="true">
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

            <select class="mapa-box-mobile-nav box-mobile-nav selectpicker no-mobile-style d-lg-none" id="mapa-box-mobile-nav" data-width="100%" data-mobile="false">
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
                <div class="tab-pane fade" id="pills-map" role="tabpanel" aria-labelledby="pills-map-tab">
                  <div class="position-relative">
                    <iframe src="{{ $property['google_maps_iframe_src'] }}"></iframe>
                  </div>
                </div>
              @endif
              @if($property['tourvirtual'])
                <div class="tab-pane fade" id="pills-tour" role="tabpanel" aria-labelledby="pills-tour-tab">
                  <div class="position-relative">
                    <iframe class="embed-responsive-item" src="{{ $property['tourvirtual'] }}" allowfullscreen></iframe>
                  </div>
                </div>
              @endif
              @if($property['youtubeurl'])
                @if(!empty($property['youtube_video_id']))
                    <div class="tab-pane fade" id="pills-video" role="tabpanel" aria-labelledby="pills-video-tab">
                        <div class="position-relative">
                            <iframe src="https://www.youtube.com/embed/{{ $property['youtube_video_id'] }}" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                        </div>
                    </div>
                @endif
              @endif
            </div>
          </div>
        @endif

      </section>
    </div>

    <div class="sticky-top sticky-property-card d-lg-block d-none mt-4">
      <div class="overview-property-card p-4 mt-4">
        <ul class="nav nav-tabs nav-justified" id="overviewPropertyTab" role="tablist">
          <h1 class="interesse-title">Tenho Interesse</h1>
          <h2 class="interesse-subtitle">Preencha o formulário e um dos nossos corretores entrará em contato.</h2>
        </ul>
        <div class="alert alert-success alert-message d-none mt-4"></div>

        <div class="tab-content" id="overviewLaunch">
          <form
            class="form-ajax"
            id="interesse-form-launch"
            method="POST"
            action="{{ route('site.launch.send-interest') }}"
            autocomplete="off"
          >
              <input type="hidden" name="corretor_id" value="{{ $brokerId }}">
              <input type="hidden" name="imovel_id" value="{{ $property['id'] }}">

            <div class="formulario-tenho-interesse">
              <label for="interesse-name" class="form-label">Nome</label>
              <input type="text" name="name" class="form-control" id="interesse-name" placeholder="Digite seu nome">
            </div>

            <div class="formulario-tenho-interesse">
              <label for="interesse-email" class="form-label">Email</label>
              <input type="email" name="email" class="form-control" id="interesse-email" placeholder="Digite seu email">
            </div>

            <div class="formulario-tenho-interesse">
              <label for="interesse-telephone" class="form-label">Telefone</label>
              <input type="tel" name="phone" class="form-control phone" id="interesse-telephone" placeholder="Digite seu telefone">
            </div>

            <button
              type="submit"
              class="btn btn-main px-3 rounded-pill text-white w-100"
            >Enviar Contato</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</main>

<div class="container-fluid another-launchs-container"
  data-route="{{ route('site.launch-anothers-data.index', $property['id']) }}"
>
  <div class="row">
    <div class="col-12">
      <section id="spotlight" class="others-launch">
        <h1>Outros Lançamentos</h1>
        <div class="imovel-card-group main-carousel-style mt-3"></div>
      </section>
    </div>
  </div>
</div>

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
              @if($shouldDisplayFavoriteButton)
                <a
                  class="d-lg-block d-none cursor-pointer favorite-button"
                  data-route-store="{{ route('properties.favorites.store', $property['id']) }}"
                  data-route-destroy="{{ route('properties.favorites.destroy', $property['id']) }}"
                >
                  <span class="badge rounded-circle favorite-tag {{ $propertyFavorited ? 'favorited' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="feather feather-heart"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
                  </span>
                </a>
              @endif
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
              <a class="cursor-pointer favorite-button"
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

        <div class="property-cta-buttons d-flex flex-lg-row flex-column position-relative z-index-100">
          @if($property['youtubeurl'])
            <a class="btn btn-main" href="#">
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
<script src="{{ mix('/js/site/launch/slider.min.js') }}"></script>

<script src="{{ mix('/js/properties.min.js') }}"></script>
<script src="{{ mix('/js/property-gallery.min.js') }}"></script>
<script src="{{ mix('/js/site/properties/slider-show.min.js') }}"></script>

<script src="{{ mix('/js/site/launch/show.min.js') }}"></script>
@endsection
