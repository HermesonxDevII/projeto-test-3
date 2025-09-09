@extends('layouts.site')

@section('title', 'Imóveis a venda na Serra da Cantareira')

@section('head')
  <meta name="description" content="Encontre os melhores imóveis na Serra da Cantareira com a Mirantte. Nossos experientes corretores estão prontos para ajudá-lo a encontrar o lar dos seus sonhos.">
@endsection

@section('navbar')
  @php
    $darkMenu = false;
  @endphp
@endsection

@section('content')

<section class="launch-slider position-relative top-0">

  <div id="sliderLaunch" class="carousel slide launch" data-bs-ride="">

    <div class="slider-home-item">
      <picture>
        <img src="{{ asset('assets/img/serra-agency-slider.png') }}" alt="Slider principal">
      </picture>
    </div>

  </div>

  <div class ="slider-content position-absolute w-100 start-0">
    <div class="container-xl">
      <div class="row px-lg-0 px-3">
        <div class="col-xxl-10">
          <h1 class="slider-title mb-0">Agência Serra</h1>
        </div>
      </div>
    </div>
  </div>

</section>

<main id="home-main-content">
  <div class="container">
    <div class="row px-sm-0 px-3">
        <div class="col-12">

            <div class="col-12 d-flex align-items-center @desktop justify-content-between mt-82px pl-4px @elsedesktop justify-content-center my-48px @enddesktop">
                <h1 class="@desktop title-3 m-0 @elsedesktop m-serra-agency-title @enddesktop">More na Serra da Cantareira</h1>
                @desktop
                <a href="https://mirantte.com.br/imoveis/venda/todos/sao_paulo/serra_da_cantareira?onde=sao_paulo%3Eserra_da_cantareira%2Cmairipora%3Eserra_da_cantareira&sortby=most_visited&tipo_imovel_id=">
                    <button class="btn btn-main rounded-pill serra-agency-btn" type="button">Ver Todos</button>
                </a>
                @enddesktop
            </div>

            <section class="@desktop mt-62px @enddesktop">
                <div class="serra-agency-container @desktop d-serra-grid d-w @elsedesktop m-serra-grid m-w @enddesktop"
                    data-route="{{ route('site.serra-agency-data') }}">
                </div>
                <div class="pagination @desktop d-pagination-padding justify-content-end @elsedesktop justify-content-center m-pagination-padding @enddesktop"></div>

                @mobile
                <a href="https://mirantte.com.br/imoveis/venda/todos/sao_paulo/serra_da_cantareira?onde=sao_paulo%3Eserra_da_cantareira%2Cmairipora%3Eserra_da_cantareira&sortby=most_visited&tipo_imovel_id=">
                    <button class="btn btn-main rounded-pill serra-agency-btn w-100p" type="button">Ver Todos</button>
                </a>
                @endmobile
            </section>

            <section id="imovel-ad ml-20px" class="@mobile my-65px @elsemobile mb-190px @endmobile">
                <div class="row align-items-center">
                  <div class="col-lg-6">
                    <div class="imovel-ad-text">
                      <h2 class="imovel-ad-title title-3">Viva a natureza da Serra da Cantareira</h2>
                      <h3 class="imovel-ad-subtitle subtitle-3">com a qualidade Mirantte</h3>

                      <div class="facilities-group d-flex flex-column gap-4">
                        <div class="facilities-item d-flex align-items-lg-center gap-lg-3 gap-2">
                            <svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M25 7.5L11.25 21.25L5 15" stroke="#B30101" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            <div class="d-flex flex-column flex-1">
                                <h4 class="facilities-item-title">Um Refúgio Natural em São Paulo</h4>
                                <p class="facilities-item-description">
                                Morar na Serra da Cantareira: uma fuga da agitação da cidade grande
                                </p>
                            </div>
                        </div>
                        <div class="facilities-item d-flex align-items-lg-center gap-lg-3 gap-2">
                            <svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M25 7.5L11.25 21.25L5 15" stroke="#B30101" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            <div class="d-flex flex-column flex-1">
                                <h4 class="facilities-item-title">Ar Puro e Qualidade de Vida</h4>
                                <p class="facilities-item-description">
                                Respire fundo: os benefícios do ar puro da Serra da Cantareira
                                </p>
                            </div>
                        </div>
                        <div class="facilities-item d-flex align-items-lg-center gap-lg-3 gap-2">
                          <svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M25 7.5L11.25 21.25L5 15" stroke="#B30101" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                          <div class="d-flex flex-column flex-1">
                            <h4 class="facilities-item-title">Lugares Verdes</h4>
                            <p class="facilities-item-description">
                                Aproveite o melhor da natureza em sua porta com a Serra da Cantareira
                            </p>
                          </div>
                        </div>
                      </div>

                      <div class="imovel-ad-btns-group">
                        <button id="contact-serra-btn" role="button" class="imovel-ad-btn btn btn-lg btn-main rounded-pill">Entre em contato</button>
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-6 d-flex">
                    <img
                      class="img-main ms-auto me-lg-5 me-auto"
                      src="{{ asset('assets/img/serra-cantareira.png') }}"
                      alt="Familia feliz na Serra da Cantareira"
                      loading="lazy"
                      width="473"
                      height="496"
                    >
                  </div>
                </div>
              </section>
        </div>
    </div>
  </div>
</main>

@endsection

@section('js')
<script src="{{ mix('/js/properties.min.js') }}"></script>
{{-- <script src="{{ asset('assets/js/properties.js') }}"></script>
<script src="{{ asset('assets/js/site/serra-agency/index.min.js') }}"></script> --}}
<script src="{{ mix('/js/site/serra-agency/index.min.js') }}"></script>
<script src="{{ mix('/js/site/properties/slider-index.min.js') }}"></script>
<script src="{{ mix('/js/site/home/index.min.js') }}"></script>
@endsection
