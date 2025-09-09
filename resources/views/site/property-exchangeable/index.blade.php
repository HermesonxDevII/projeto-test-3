@extends('layouts.site')

@section('title', 'Imóveis que Aceitam Permuta | As Melhores Oportunidades Selecionadas')

@section('navbar')
  @php
    $darkMenu = true;
  @endphp
@endsection

@section('head')
  <meta name="description" content="Encontre os melhores imóveis que aceitam permuta em São Paulo! Nossa equipe de corretores selecionou as melhores oportunidades para você trocar seu imóvel com segurança e praticidade. Confira agora!">
@endsection

@section('css')
  <style>
    header { 
      position: relative; 
    }
    header .navbar {
      background-color: #CF2929;
    }
    header .navbar .navbar-nav .nav-link {
      color: #FFF;
    }
    
    header .navbar:not(.opened) .mirantte-header-logo:not(.logo-white) {
      position: absolute;
      width: 1px;
      height: 1px;
      padding: 0;
      margin: -1px;
      overflow: hidden;
      clip: rect(0,0,0,0);
      white-space: nowrap;
      border: 0;
    }
    header .navbar.opened .mirantte-header-logo.logo-white {
      position: absolute;
      width: 1px;
      height: 1px;
      padding: 0;
      margin: -1px;
      overflow: hidden;
      clip: rect(0,0,0,0);
      white-space: nowrap;
      border: 0;
    }

    .badge-icon {
      position: absolute;
      top: 1.25rem;  /* Posiciona no mesmo lugar que o texto */
      left: 5%;      /* Alinha com o texto do badge */
      width: 115.81px;   /* Tamanho da imagem - ajuste conforme necessário */
      height: 52px;  /* Tamanho da imagem - ajuste conforme necessário */
      z-index: 90;   /* Para garantir que a imagem fique no topo */
    }

    @media (max-width: 1529px) {
      #imovel-card-trade {
          width: 33.33%;
      }
    }

    @media (max-width: 956px) {
      #imovel-card-trade {
          width: 50%;
      }
    }

    @media (min-width: 320px) and (max-width: 955px){
      #imovel-card-trade {
          width: 100%;
      }
    }

    @media (max-width: 575px) {
      :root {
        --padding-fixed: var(--padding-xs);
        --container-width: var(--container-xs);

      }

      .slider-properties-trade-img {
        width: 21.875rem !important;
        height: 24.9375rem !important;
        margin-top: 3.125rem;
      }
    }

    @media (max-width: 350px) {

      .slider-properties-trade-img {
        width: 100%;
      }
    }

    .slider-properties-trade-img {
      width: 28.125rem;
      height: 27.75rem;
      border-radius: 1.25rem;    
      transform: skew(-4deg);
        -webkit-transform: skew(-4deg);
        -ms-transform: skew(-4deg);
    }

    .loading-container {
      position: fixed;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      z-index: 1050; /* Para garantir que fique acima de outros elementos */
    }
  </style>
@endsection

@section('content')
<div class="slider-about-us">
  <div class="container">
    <div class="row px-sm-0 px-3 align-items-center">
      <div class="col-lg-6">
        <h1 class="slider-about-us-title">As melhores oportunidades de permuta para você!</h1>
        <div class="row">
          <div class="col-xl-6 col-lg-12 col-6">
            <img src="{{ asset('assets/img/icons/box.svg') }}" alt="Ícone" width="32" height="32">
            <p class="slider-about-us-text pe-xxl-5 pe-xl-0 pe-lg-5">Descubra imóveis selecionados que aceitam permuta, oferecendo segurança e praticidade na troca.</p>
          </div>
          <div class="col-xl-6 col-lg-12 col-6">
            <img src="{{ asset('assets/img/icons/box.svg') }}" alt="Ícone" width="32" height="32">
            <p class="slider-about-us-text pe-xxl-5 pe-xl-0 pe-lg-5">Aproveite as melhores oportunidades e encontre o imóvel para sua negociação de permuta.</p>
          </div>
        </div>
        
      </div>
      <div class="col-lg-6 d-flex justify-content-center">
        <!-- <img class="slider-about-us-img" src="{{ asset('assets/img/img-topo-quemsomos.webp') }}" alt="Sobre nós - Imagem de destaque"> -->
        <picture>
          <source srcset="{{ asset('assets/img/img-permuta.png') }}" type="image/webp">
          <img class="slider-properties-trade-img" src="{{ asset('assets/img/img-permuta.png') }}" alt="Permuta de sucesso - Imagem de destaque">
        </picture>
      </div>
    </div>
  </div>
</div>

<main id="home-main-content">
  <div class="container">
    <div class="row px-sm-0 px-3">
        <div class="col-12">

            <section class="mt-5">
              <div class="imovel-card-group main-carousel-style trade-launchs-container mb-5 row"
                  data-route="{{ route('site.launchs-trade-data.index') }}">
              </div>
            </section>
        </div>
    </div>
  </div>
</main>

@include('site._partials.agency-modal')

@endsection

@section('js')
  <script src="{{ asset('assets/js/properties-trade.js') }}"></script>
  <script src="{{ asset('assets/js/site/launch-properties-trade/index.js') }}"></script>
  <script src="{{ asset('assets/js/site/launch/slider.js') }}"></script>
  <script src="{{ asset('assets/js/site/properties/slider-index.js') }}"></script>
  <script src="{{ asset('assets/js/site/properties-trade/index.js') }}"></script>
@endsection
