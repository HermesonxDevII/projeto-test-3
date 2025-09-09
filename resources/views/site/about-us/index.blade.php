@extends('layouts.site')

@section('title', 'Imobiliária Mirantte | Melhor imobiliária na zona norte de São Paulo')

@section('navbar')
  @php
    $darkMenu = true;
  @endphp
@endsection

@section('head')
  <meta name="description" content="Somos a mais completa e melhor imobiliária da zona norte de São Paulo, com mais de {{$years}} anos de mercado. Conheça as nossas soluções!">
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

</style>
@endsection

@section('content')
<div class="slider-about-us">
  <div class="container">
    <div class="row px-sm-0 px-3 align-items-center">
      <div class="col-lg-6">
        <h1 class="slider-about-us-title">Imobiliária Mirantte: lidamos com sonhos e sabemos da importância disso</h1>
        <div class="row">
          <div class="col-xl-6 col-lg-12 col-6">
            <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M27.7867 6.14666C27.1057 5.46533 26.2971 4.92485 25.4071 4.5561C24.5172 4.18735 23.5633 3.99756 22.6 3.99756C21.6367 3.99756 20.6828 4.18735 19.7929 4.5561C18.9029 4.92485 18.0943 5.46533 17.4133 6.14666L16 7.55999L14.5867 6.14666C13.2111 4.77107 11.3454 3.99827 9.4 3.99827C7.45462 3.99827 5.58892 4.77107 4.21333 6.14666C2.83774 7.52225 2.06494 9.38795 2.06494 11.3333C2.06494 13.2787 2.83774 15.1444 4.21333 16.52L5.62666 17.9333L16 28.3067L26.3733 17.9333L27.7867 16.52C28.468 15.839 29.0085 15.0304 29.3772 14.1405C29.746 13.2505 29.9358 12.2966 29.9358 11.3333C29.9358 10.37 29.746 9.41613 29.3772 8.52619C29.0085 7.63624 28.468 6.82767 27.7867 6.14666V6.14666Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            <p class="slider-about-us-text pe-xxl-5 pe-xl-0 pe-lg-5">Seja para compra, venda, locação ou administração, cuidamos do seu imóvel com responsabilidade e transparência.</p>
          </div>
          <div class="col-xl-6 col-lg-12 col-6">
            <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M15.9998 20C21.1545 20 25.3332 15.8213 25.3332 10.6667C25.3332 5.512 21.1545 1.33333 15.9998 1.33333C10.8452 1.33333 6.6665 5.512 6.6665 10.6667C6.6665 15.8213 10.8452 20 15.9998 20Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M10.9468 18.52L9.3335 30.6667L16.0002 26.6667L22.6668 30.6667L21.0535 18.5067" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            <p class="slider-about-us-text pe-xxl-5 pe-xl-0 pe-lg-5">Somos a mais completa e melhor imobiliária da zona norte de São Paulo, com mais de {{ $years }} anos de mercado.</p>
          </div>
        </div>
        
        <div class="row">
          <div class="col-12">
            <nav class="breadcrumb-infos breadcrumb-white" aria-label="breadcrumb">
              <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">
                  <a href="{{ route('site.home.index') }}">
                    Mirantte Imóveis
                  </a>
                </li>          
                <li class="breadcrumb-item active" aria-current="page">Quem somos</li>
              </ol>
            </nav>
          </div>      
        </div>
      </div>
      <div class="col-lg-6 d-flex justify-content-center">
        <!-- <img class="slider-about-us-img" src="{{ asset('assets/img/img-topo-quemsomos.webp') }}" alt="Sobre nós - Imagem de destaque"> -->
        <picture>
          <source srcset="{{ asset('assets/img/img-topo-quemsomos.webp') }}" type="image/webp">
          <img class="slider-about-us-img" src="{{ asset('assets/img/img-topo-quemsomos.png') }}" alt="Sobre nós">
        </picture>
      </div>
    </div>
  </div>
</div>

<main>
  <div class="container">
    <div class="row px-sm-0 px-3">
      <div class="col-12">
        <section class="pillars">
          <h2 class="pillars-title text-start text-lg-center">Desde 1985 inovamos no mercado imobiliário</h2>
          <h3 class="pillars-subtitle text-start text-lg-center">Nos tornamos líderes porque valorizamos o principal: a confiança de nossos clientes.</h3>
          <div class="pillars-group">
            <div class="pillars-item">
              <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M5.3335 20C5.3335 20 6.66683 18.6667 10.6668 18.6667C14.6668 18.6667 17.3335 21.3334 21.3335 21.3334C25.3335 21.3334 26.6668 20 26.6668 20V4.00002C26.6668 4.00002 25.3335 5.33335 21.3335 5.33335C17.3335 5.33335 14.6668 2.66669 10.6668 2.66669C6.66683 2.66669 5.3335 4.00002 5.3335 4.00002V20Z" stroke="#CF2929" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path d="M5.3335 29.3333V20" stroke="#CF2929" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
              <h4 class="pillars-item-title text-start text-lg-center">Missão</h4>
              <p class="pillars-item-description text-start text-lg-center">Realizar sonhos, proporcionando a melhor experiência na negociação de imóveis.</p>
            </div>
            <div class="pillars-item">
              <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg"><g clip-path="url(#clip0)"><path d="M1.3335 16C1.3335 16 6.66683 5.33331 16.0002 5.33331C25.3335 5.33331 30.6668 16 30.6668 16C30.6668 16 25.3335 26.6666 16.0002 26.6666C6.66683 26.6666 1.3335 16 1.3335 16Z" stroke="#CF2929" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path d="M16 20C18.2091 20 20 18.2091 20 16C20 13.7909 18.2091 12 16 12C13.7909 12 12 13.7909 12 16C12 18.2091 13.7909 20 16 20Z" stroke="#CF2929" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></g><defs><clipPath id="clip0"><rect width="32" height="32" fill="white"/></clipPath></defs></svg>
              <h4 class="pillars-item-title text-start text-lg-center">Visão</h4>
              <p class="pillars-item-description text-start text-lg-center">Ser referência no mercado imobiliário brasileiro, atendendo às necessidades dos nossos clientes.</p>
            </div>
            <div class="pillars-item">
              <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none" stroke="#CF2929" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="feather feather-heart"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
              <h4 class="pillars-item-title text-start text-lg-center">Valores</h4>
              <p class="pillars-item-description text-start text-lg-center">Agilidade, inovação, comprometimento, credibilidade, transparência, eficiência, integração e agressividade comercial.</p>
            </div>
          </div>
        </section>

        <section class="ceo-quote">
          <div class="ceo-quote-banner">
            <div class="ceo-banner-right d-flex flex-lg-row flex-column ms-lg-auto">
              <svg width="37" height="26" viewBox="0 0 37 26" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8.26703 26C5.7802 26 3.76385 25.1746 2.21798 23.5238C0.739328 21.8095 0 19.5873 0 16.8571C0 13.3016 1.10899 10 3.32698 6.95238C5.54496 3.84127 8.30064 1.52381 11.594 0L12.1989 1.14285C10.7875 2.15873 9.54405 3.46032 8.46867 5.04762C7.39328 6.63492 6.62035 8.60317 6.14986 10.9524L8.26703 11.4286C10.6194 11.9365 12.4342 12.8889 13.7112 14.2857C15.0554 15.6191 15.7275 17.2381 15.7275 19.1429C15.7275 21.1746 14.9882 22.8254 13.5095 24.0952C12.0981 25.3651 10.3506 26 8.26703 26ZM29.5395 26C27.0527 26 25.0363 25.1746 23.4905 23.5238C22.0118 21.8095 21.2725 19.5873 21.2725 16.8571C21.2725 13.3016 22.3815 10 24.5995 6.95238C26.8174 3.84127 29.5731 1.52381 32.8665 0L33.4714 1.14285C32.0599 2.15873 30.8165 3.46032 29.7411 5.04762C28.6658 6.63492 27.8928 8.60317 27.4223 10.9524L29.5395 11.4286C31.8919 11.9365 33.7066 12.8889 34.9837 14.2857C36.3279 15.6191 37 17.2381 37 19.1429C37 21.1746 36.2607 22.8254 34.782 24.0952C33.3706 25.3651 31.6231 26 29.5395 26Z" fill="#CF2929"/></svg>
              <div class="ceo-quote-banner-text">
                <h2 class="ceo-banner-title">Frase do CEO.”</h2>
                <p class="ceo-banner-author">Luiz Kechichian, CEO da Mirantte</p>
                <p class="ceo-banner-description">A Mirantte foi inaugurada em 1985, no Mirante de Santana. Seu idealista, Dr. Luiz Carlos Kechichian, na época um jovem corretor e empreendedor, tornou realidade o seu sonho criando a “Mirantte Imóveis”, hoje a imobiliária líder em seu segmento. Com quatro agências, se tornou a número um na Zona Norte de São Paulo, na Serra da Cantareira e em Guarulhos. Em 2016 abriu um escritório societário na Flórida e em 2017 expandiu para Portugal, se tornando referência também fora do país. Hoje sua atuação é nas áreas de compra, venda, locação e administração de imóveis novos e usados, para fins comerciais e residenciais, além de lançamentos imobiliários.</p>
              </div>
            </div>
            
          </div>
        </section>

        <section class="our-branches">
          @include('site._partials.agencies')
        </section>
        <!-- <section class="our-branches">
          <h2 class="our-branches-title">Conheça nossas unidades</h2>

          <div class="branches-group main-carousel-style d-lg-block d-none">
            @foreach($agencies as $key => $agency)
              @if($key % 2 === 0)
                <div class="branches-item">
              @endif
                <div class="branch-item-block" data-route="{{ route('site.agencies.show', $agency->id) }}">
                  <div class="branch-item-inner">
                    <div class="branch-item-img">
                      <img src="{{ $agency->photo }}" alt="">
                    </div>
                    <div class="brach-item-text">
                      <h4 class="branch-card-title">{{ $agency->name }}</h4>
                      <p class="branch-card-info">
                        Ver informações 
                        <svg width="19" height="19" viewBox="0 0 19 19" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3.9585 9.5H15.0418" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.5 3.95825L15.0417 9.49992L9.5 15.0416" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                      </p>
                    </div>
                  </div>                
                </div>
              @if(($key + 1) % 2 === 0)
                </div>
              @endif
            @endforeach
          </div>

          <div class="branches-group-mobile d-lg-none d-flex flex-column">
            @foreach($agencies as $key => $agency)
              <div class="branch-item-block" data-route="{{ route('site.agencies.show', $agency->id) }}">
                <div class="branch-item-inner">
                  <div class="branch-item-img">
                    <img src="{{ $agency->photo }}" alt="">
                  </div>
                  <div class="brach-item-text">
                    <h4 class="branch-card-title">{{ $agency->name }}s</h4>
                    <p class="branch-card-info"> 
                      Ver informações
                      <svg width="19" height="19" viewBox="0 0 19 19" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3.9585 9.5H15.0418" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.5 3.95825L15.0417 9.49992L9.5 15.0416" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </p>
                  </div>
                </div>                
              </div>
            @endforeach
          </div>

        </section> -->

      </div>
    </div>
  </div>
</main>

@include('site._partials.agency-modal')

@endsection

@section('js')
  <script src="{{ mix('/js/site/agencies.min.js') }}"></script>
  <script src="{{ mix('/js/site/about-us/slider.min.js') }}"></script>
@endsection
