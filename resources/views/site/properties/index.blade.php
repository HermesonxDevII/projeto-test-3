@extends('layouts.site')

@section('title', $pageTitle)

@section('navbar')
  @php
    $darkMenu = false;
  @endphp
@endsection

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('assets/plugins/bootstrap-tokenfield/bootstrap-tokenfield.css') }}"/>
<link rel="stylesheet" href="{{ mix('/css/pagination-style.min.css') }}">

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
        padding-top: 24px;
    }

    section#more-accessed {
        padding: 150px 0 190px;
    }

    @media (max-width: 991px) {
        section#spotlight {
        padding-top: 108px;
        }

        section#more-accessed {
        padding: 110px 0 150px;
        }
    }

    .badge-icon {
      position: absolute;
      top: 1.25rem;  /* Posiciona no mesmo lugar que o texto */
      left: 5%;      /* Alinha com o texto do badge */
      width: 115.81px;   /* Tamanho da imagem - ajuste conforme necessário */
      height: 52px;  /* Tamanho da imagem - ajuste conforme necessário */
      z-index: 90;   /* Para garantir que a imagem fique no topo */
    }
</style>
@endsection

@section('content')
<main>
  <div class="container">
    <div class="row px-sm-0 px-3">
      <div class="col-12">
        <section class="list-of-properties">
          <div class="mobile-options-group d-lg-none d-flex">
            <select class="selectpicker ms-2 order-by-button" data-none-selected-text="Ordernar" data-selected-text-format="static" data-width="fit" data-size="5" id="order_filter_mobile">
              <option value="most_visited" <?= $sortby === 'most_visited' ? 'selected' : '' ?>>Mais visitados</option>
              <option value="most_recent" <?= $sortby === 'most_recent' ? 'selected' : '' ?>>Mais recentes</option>
              <option value="b_preco" <?= $sortby === 'b_preco' ? 'selected' : '' ?>>Menor preço</option>
              <option value="a_preco" <?= $sortby === 'a_preco' ? 'selected' : '' ?>>Maior preço</option>
            </select>
            <span class="vertical-line"></span>
            <button class="filter-btn" id="filter-mobile-btn">
              <svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg"><g clip-path="url(#clip0)"><path d="M2.5 13.125V8.75" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M2.5 6.25V1.875" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.5 13.125V7.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.5 5V1.875" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M12.5 13.125V10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M12.5 7.5V1.875" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M0.625 8.75H4.375" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M5.625 5H9.375" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M10.625 10H14.375" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></g><defs><clipPath id="clip0"><rect width="15" height="15" fill="white"/></clipPath></defs></svg>
              Filtrar
            </button>
            <!-- <span class="vertical-line"></span>
            <div class="form-check form-switch">
              <label class="form-check-label" for="switchMapMobile">Mapa</label>
              <input class="form-check-input" type="checkbox" id="switchMapMobile">
            </div> -->
          </div>

          <nav class="d-flex align-items-center justify-content-between">
            <div class="nav nav-tabs" id="nav-tab" role="tablist">
              <button
                class="nav-link finality-filter-button {{ (isset($finality) && $finality == 2) || !isset($finality) ? 'active' : '' }}"
                id="nav-rent-tab"
                data-bs-toggle="tab"
                type="button"
                role="tab"
                aria-selected="true"
                data-finality="2"
              >
                Alugar
              </button>
              <button
                class="nav-link finality-filter-button {{ (isset($finality) && $finality == 1) ? 'active' : '' }}"
                id="nav-buy-tab"
                data-bs-toggle="tab"
                type="button"
                role="tab"
                aria-selected="false"
                data-finality="1"
              >
                Comprar
              </button>
            </div>
            <div class="d-lg-flex d-none align-items-center">
              <!-- <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" id="switchMap">
                <label class="form-check-label" for="switchMap">Ver mapa</label>
              </div> -->

              <!-- <span class="vertical-line"></span> -->

              <label class="order-by-label">Ordernar por:</label>
              <!-- <button class="order-by-button">
                Mais visitados
                <svg width="10" height="12" viewBox="0 0 10 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M5 10.8463V1.15626" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/><path d="M1.18579 4.87501L4.99989 1.15626L8.814 4.87501" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </button> -->

              <select class="selectpicker ms-2 order-by-button" data-width="fit" data-size="5" id="order_filter">
                <option value="most_visited" <?= $sortby === 'most_visited' ? 'selected' : '' ?>>Mais visitados</option>
                <option value="most_recent" <?= $sortby === 'most_recent' ? 'selected' : '' ?>>Mais recentes</option>
                <option value="b_preco" <?= $sortby === 'b_preco' ? 'selected' : '' ?>>Menor preço</option>
                <option value="a_preco" <?= $sortby === 'a_preco' ? 'selected' : '' ?>>Maior preço</option>
              </select>
            </div>
          </nav>

          <div class="tab-content" id="properties-list-content">
            <div class="tab-pane fade show active">

              <div class="properties-group" id="properties-group-box">
                <div>
                  <div class="filter-properties-content d-lg-block d-none" id="filter-properties-content">
                    @include('site.properties._partials.filters')
                  </div>
                  <button type="button" class="btn d-lg-block d-none w-100 btn-main rounded-pill filter-properties-button mt-3">
                    Aplicar filtros
                  </button>
                </div>
                <span class="vertical-line"></span>
                <div class="properties-results-content">

                  <div id="rent-properties-list" class="list-container" data-route="{{ route('site.properties-data.index') }}">

                    <h1 class="properties-search-title">

                    </h1>

                    <nav class="breadcrumb-infos mb-4" aria-label="breadcrumb">
                      <ol class="breadcrumb mb-0">
                        
                      </ol>
                    </nav>

                    <ul class="list"></ul>

                    <div class="pagination-content justify-content-lg-end justify-content-center">
                      <div class="paginator"></div>
                    </div>
                  </div>

                </div>
              </div>

              <div class="position-relative">
                <div class="properties-map">
                  <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d58452.78616427936!2d-45.4415955!3d-23.70100945!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sen!2sbr!4v1630345249618!5m2!1sen!2sbr" style="border:0;" allowfullscreen="" class="position-absolute" loading="lazy"></iframe>
                </div>
                <div class="imovel-card-map-group main-carousel-style d-lg-none">
                  <div class="imovel-card-map-item">
                    <div class="card imovel-card w-100">
                      <div class="imovel-card-img-group">
                        <div class="imovel-card-map-slider">
                          <div class="imovel-img">
                            <img src="./assets/img/house1.png" class="card-img-top" alt="...">
                          </div>
                          <div class="imovel-img">
                            <img src="./assets/img/house1-inner.jfif" class="card-img-top" alt="...">
                          </div>
                        </div>
                      </div>
                      <div class="card-body">
                        <a href="imovel" class="stretched-link"></a>
                        <div class="d-flex justify-content-between align-items-center">
                          <h6 class="imovel-card-price">R$ 1.950.000,00</h6>
                          <a href="#">
                            <span class="badge rounded-circle favorite-tag">
                              <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="feather feather-heart"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
                            </span>
                          </a>
                        </div>

                        <p class="imovel-card-location">São Paulo, Serra da Cantareira</p>

                      </div>
                    </div>
                  </div>
                  <div class="imovel-card-map-item">
                    <div class="card imovel-card w-100">
                      <div class="imovel-card-img-group">
                        <div class="imovel-card-map-slider">
                          <div class="imovel-img">
                            <img src="./assets/img/house1.png" class="card-img-top" alt="...">
                          </div>
                          <div class="imovel-img">
                            <img src="./assets/img/house1-inner.jfif" class="card-img-top" alt="...">
                          </div>
                        </div>
                      </div>
                      <div class="card-body">
                        <a href="imovel" class="stretched-link"></a>
                        <div class="d-flex justify-content-between align-items-center">
                          <h6 class="imovel-card-price">R$ 1.950.000,00</h6>
                          <a href="#">
                            <span class="badge rounded-circle favorite-tag">
                              <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="feather feather-heart"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
                            </span>
                          </a>
                        </div>

                        <p class="imovel-card-location">São Paulo, Serra da Cantareira</p>

                      </div>
                    </div>
                  </div>
                  <div class="imovel-card-map-item">
                    <div class="card imovel-card w-100">
                      <div class="imovel-card-img-group">
                        <div class="imovel-card-map-slider">
                          <div class="imovel-img">
                            <img src="./assets/img/house1.png" class="card-img-top" alt="...">
                          </div>
                          <div class="imovel-img">
                            <img src="./assets/img/house1-inner.jfif" class="card-img-top" alt="...">
                          </div>
                        </div>
                      </div>
                      <div class="card-body">
                        <a href="imovel" class="stretched-link"></a>
                        <div class="d-flex justify-content-between align-items-center">
                          <h6 class="imovel-card-price">R$ 1.950.000,00</h6>
                          <a href="#">
                            <span class="badge rounded-circle favorite-tag">
                              <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="feather feather-heart"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
                            </span>
                          </a>
                        </div>

                        <p class="imovel-card-location">São Paulo, Serra da Cantareira</p>

                      </div>
                    </div>
                  </div>
                  <div class="imovel-card-map-item">
                    <div class="card imovel-card w-100">
                      <div class="imovel-card-img-group">
                        <div class="imovel-card-map-slider">
                          <div class="imovel-img">
                            <img src="./assets/img/house1.png" class="card-img-top" alt="...">
                          </div>
                          <div class="imovel-img">
                            <img src="./assets/img/house1-inner.jfif" class="card-img-top" alt="...">
                          </div>
                        </div>
                      </div>
                      <div class="card-body">
                        <a href="imovel" class="stretched-link"></a>
                        <div class="d-flex justify-content-between align-items-center">
                          <h6 class="imovel-card-price">R$ 1.950.000,00</h6>
                          <a href="#">
                            <span class="badge rounded-circle favorite-tag">
                              <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="feather feather-heart"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
                            </span>
                          </a>
                        </div>

                        <p class="imovel-card-location">São Paulo, Serra da Cantareira</p>

                      </div>
                    </div>
                  </div>
                </div>
              </div>

            </div>
          </div>

        </section>
      </div>
    </div>
  </div>
</main>

<div class="container">
  <div class="row px-sm-0 px-3">
    <div class="col-12">

      @include('site._partials.highlighted-properties')

      @include('site._partials.most-searched-terms')

    </div>
  </div>
</div>

<!-- Modal -->
<div class="modal fade" id="filterModal" tabindex="-1" aria-labelledby="filterModalLabel" aria-hidden="true" data-bs-backdrop="false">
  <div class="modal-dialog modal-fullscreen">
    <div class="modal-content">
      <div class="modal-body pt-0">
        <div class="container">
          <div class="row">
            <div class="col-12 px-2 d-flex justify-content-between align-items-center p-4">
              <h5 class="modal-title" id="filterModalLabel">Filtrar</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
          </div>

        </div>
        <!-- <form class="form-filter-mobile" action="">
          <div class="row px-2">
            <div class="col-6">
              <label for="exampleInputPassword1" class="form-label">Visita virtual</label>
              <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" id="flexSwitchCheckDefault">
              </div>
            </div>
          </div>
          <div class="row px-2">
            <div class="col-12">
              <label for="localization_code" class="form-label">Localização ou código</label>
              <div class="d-flex position-relative">
                <input type="text" id="location_or_code" class="form-control location_or_code" placeholder="Insira a rua, bairro ou cidade" aria-label="Recipient's username" aria-describedby="basic-addon2">
                <button class="btn btn-secondary dropdown-toggle no-icon locationOrCodeBtn" type="button" id="locationOrCodeBtn" data-bs-toggle="dropdown" aria-expanded="false"></button>
                <ul class="dropdown-menu locationOrCodeMenu" id="locationOrCodeMenu" aria-labelledby="locationOrCodeBtn">
                  <button class="d-flex ms-auto clearAllTokensBtn" id='clearAllTokensBtn'>Limpar tudo</button>
                </ul>
              </div>
            </div>
          </div>
          <div class="row px-2">
            <div class="col-12">
              <label for="exampleInputEmail1" class="form-label">Tipo do imóvel</label>
              <select class="selectpicker" data-width="100%" data-size="5">
                <option value="">Selecione</option>
                <option value="">Apartamento</option>
                <option value="">Sobrado</option>
                <option value="">Casa terrea</option>
                <option value="">Cond. fechado</option>
                <option value="">Terreno</option>
                <option value="">Comercial</option>
                <option value="">Galpao</option>
                <option value="">Flat</option>
                <option value="">Fundo de comércio</option>
                <option value="">Business</option>
                <option value="">Chácara</option>
                <option value="">Conjunto comercial</option>
                <option value="">Loja</option>
                <option value="">Outros</option>
              </select>
            </div>
          </div>
          <div class="row px-2">
            <div class="col-6">
              <label for="exampleInputPassword1" class="form-label">Preço mín.</label>
              <input type="text" inputmode="numeric" class="form-control" placeholder="R$">
            </div>
            <div class="col-6">
              <label for="exampleInputPassword1" class="form-label">Preço máx.</label>
              <input type="text" inputmode="numeric" class="form-control" placeholder="R$">
            </div>
            <div class="col-12">
              <div class="form-check form-check-sm">
                <input type="checkbox" class="form-check-input" id="include_iptu">
                <label class="form-check-label form-check-label-sm" for="include_iptu">Incluir condomínio + IPTU</label>
              </div>
            </div>
          </div>
          <div class="row px-2">
            <div class="col-12">
              <label class="form-label">Número de vagas</label>
              <br>
              <div class="btn-group btn-group-radio-main" role="group" aria-label="Número de vagas">
                <input type="radio" class="btn-check" name="parking_lots" id="parking_lots1_mobile" autocomplete="off" checked>
                <label class="btn btn-group-radio" for="parking_lots1_mobile">1</label>

                <input type="radio" class="btn-check" name="parking_lots" id="parking_lots2_mobile" autocomplete="off">
                <label class="btn btn-group-radio" for="parking_lots2_mobile">2</label>

                <input type="radio" class="btn-check" name="parking_lots" id="parking_lots3_mobile" autocomplete="off">
                <label class="btn btn-group-radio" for="parking_lots3_mobile">3</label>

                <input type="radio" class="btn-check" name="parking_lots" id="parking_lots4_mobile" autocomplete="off">
                <label class="btn btn-group-radio" for="parking_lots4_mobile">4</label>

                <input type="radio" class="btn-check" name="parking_lots" id="parking_lots5_mobile" autocomplete="off">
                <label class="btn btn-group-radio" for="parking_lots5_mobile">5+</label>
              </div>
            </div>
          </div>
          <div class="row px-2">
            <div class="col-12">
              <label class="form-label">Número de quartos</label>
              <br>
              <div class="btn-group btn-group-radio-main" role="group" aria-label="Número de vagas">
                <input type="radio" class="btn-check" name="bedrooms" id="bedrooms1_mobile" autocomplete="off" checked>
                <label class="btn btn-group-radio" for="bedrooms1_mobile">1</label>

                <input type="radio" class="btn-check" name="bedrooms" id="bedrooms2" autocomplete="off">
                <label class="btn btn-group-radio" for="bedrooms2">2</label>

                <input type="radio" class="btn-check" name="bedrooms" id="bedrooms3" autocomplete="off">
                <label class="btn btn-group-radio" for="bedrooms3">3</label>

                <input type="radio" class="btn-check" name="bedrooms" id="bedrooms4" autocomplete="off">
                <label class="btn btn-group-radio" for="bedrooms4">4</label>

                <input type="radio" class="btn-check" name="bedrooms" id="bedrooms5" autocomplete="off">
                <label class="btn btn-group-radio" for="bedrooms5">5+</label>
              </div>
            </div>
          </div>
          <div class="row px-2">
            <div class="col-12">
              <label class="form-label">Número de banheiros</label>
              <br>
              <div class="btn-group btn-group-radio-main" role="group" aria-label="Número de vagas">
                <input type="radio" class="btn-check" name="bathrooms" id="bathrooms1" autocomplete="off" checked>
                <label class="btn btn-group-radio" for="bathrooms1">1</label>

                <input type="radio" class="btn-check" name="bathrooms" id="bathrooms2" autocomplete="off">
                <label class="btn btn-group-radio" for="bathrooms2">2</label>

                <input type="radio" class="btn-check" name="bathrooms" id="bathrooms3" autocomplete="off">
                <label class="btn btn-group-radio" for="bathrooms3">3</label>

                <input type="radio" class="btn-check" name="bathrooms" id="bathrooms4" autocomplete="off">
                <label class="btn btn-group-radio" for="bathrooms4">4</label>

                <input type="radio" class="btn-check" name="bathrooms" id="bathrooms5" autocomplete="off">
                <label class="btn btn-group-radio" for="bathrooms5">5+</label>
              </div>
            </div>
          </div>
          <div class="row px-2">
            <div class="col-6">
                <label for="exampleInputPassword1" class="form-label">Área mín.</label>
                <input type="text" inputmode="numeric" class="form-control" id="exampleInputEmail1" placeholder="m²">
            </div>
            <div class="col-6">
              <label for="exampleInputPassword1" class="form-label">Área máx.</label>
              <input type="text" inputmode="numeric" class="form-control" id="exampleInputEmail1" placeholder="m²">
            </div>
          </div>
          <div class="row px-2">
            <div class="col-12">
              <label class="form-label">Lazer e complementos</label>
              <div class="form-check">
                <input type="checkbox" class="form-check-input" id="pool">
                <label class="form-check-label" for="pool">Piscina</label>
              </div>
              <div class="form-check">
                <input type="checkbox" class="form-check-input" id="barbecue_area">
                <label class="form-check-label" for="barbecue_area">Churrasqueira</label>
              </div>
              <div class="form-check">
                <input type="checkbox" class="form-check-input" id="sauna">
                <label class="form-check-label" for="sauna">Sauna</label>
              </div>
              <div class="form-check">
                <input type="checkbox" class="form-check-input" id="tennis_court">
                <label class="form-check-label" for="tennis_court">Quadra de tênis</label>
              </div>
              <div class="form-check">
                <input type="checkbox" class="form-check-input" id="hot_poll">
                <label class="form-check-label" for="hot_poll">Piscina aquecida</label>
              </div>
              <div class="form-check">
                <input type="checkbox" class="form-check-input" id="soccer_court">
                <label class="form-check-label" for="soccer_court">Quadra de futebol</label>
              </div>
            </div>
          </div>
          <div class="row px-2">
            <div class="col-12">
              <label class="form-label">Próximo de</label>
              <div class="btn-group btn-group-check-main" role="group" aria-label="Número de vagas">
                <input type="checkbox" class="btn-check" name="market" id="market" autocomplete="off" checked>
                <label class="btn btn-group-check" for="market">Mercado</label>

                <input type="checkbox" class="btn-check" name="drugstore" id="drugstore" autocomplete="off">
                <label class="btn btn-group-check" for="drugstore">Farmácia</label>

                <input type="checkbox" class="btn-check" name="school" id="school" autocomplete="off">
                <label class="btn btn-group-check" for="school">Escola</label>

                <input type="checkbox" class="btn-check" name="train_station" id="train_station" autocomplete="off">
                <label class="btn btn-group-check" for="train_station">Estação de trem</label>

                <input type="checkbox" class="btn-check" name="bakery" id="bakery" autocomplete="off">
                <label class="btn btn-group-check" for="bakery">Padaria</label>

                <input type="checkbox" class="btn-check" name="bus_stop" id="bus_stop" autocomplete="off">
                <label class="btn btn-group-check" for="bus_stop">Ponto de ônibus</label>

                <input type="checkbox" class="btn-check" name="supermarket" id="supermarket" autocomplete="off">
                <label class="btn btn-group-check" for="supermarket">Supermercado</label>

                <input type="checkbox" class="btn-check" name="hypermarket" id="hypermarket" autocomplete="off">
                <label class="btn btn-group-check" for="hypermarket">Hipermercado</label>

                <input type="checkbox" class="btn-check" name="grocery" id="grocery" autocomplete="off">
                <label class="btn btn-group-check" for="grocery">Hortifruti</label>
              </div>
            </div>
          </div>
        </form> -->
        <div class="filter-properties-content-mobile"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-main rounded-pill filter-properties-button">
          Aplicar filtros
        </button>
      </div>
    </div>
  </div>
</div>
@endsection
@section('js')
<script src="{{ asset('assets/plugins/pagination-js/pagination.min.js') }}"></script>
<script src="{{ asset('assets/plugins/sweetalert/sweetalert.js') }}"></script>
<script src="{{ mix('/js/properties.min.js') }}"></script>
<script src="{{ mix('/js/properties-list.min.js') }}"></script>
<script src="{{ mix('/js/typeahead-input.min.js') }}"></script>
<script src="{{ mix('/js/site/properties/slider-index.min.js') }}"></script>
{{-- <script src="{{ mix('/js/site/properties/index.min.js') }}"></script> --}}
<script src="{{ asset('assets/js/site/properties/index.js') }}"></script>
<script src="{{ mix('/js/map.min.js') }}"></script>
@endsection
