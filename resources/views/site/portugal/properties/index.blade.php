@extends('layouts.site')

@section('title', $pageTitle)

@section('navbar')
    @php
        $darkMenu = false;
    @endphp
@endsection

@section('css')
    <link rel="stylesheet" type="text/css"
        href="{{ asset('assets/plugins/bootstrap-tokenfield/bootstrap-tokenfield.css') }}" />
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
            top: 1.25rem;
            left: 5%;
            width: 115.81px;
            height: 52px;
            z-index: 90;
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
                            <select class="selectpicker ms-2 order-by-button" data-none-selected-text="Ordernar"
                                data-selected-text-format="static" data-width="fit" data-size="5" id="order_filter_mobile">
                                <option value="mais_recentes"
                                    <?= ($sortby ?? 'mais_recentes') === 'mais_recentes' ? 'selected' : '' ?>>Mais recentes
                                </option>
                                <option value="b_preco" <?= ($sortby ?? '') === 'b_preco' ? 'selected' : '' ?>>Menor preço
                                </option>
                                <option value="a_preco" <?= ($sortby ?? '') === 'a_preco' ? 'selected' : '' ?>>Maior preço
                                </option>
                            </select>
                            <span class="vertical-line"></span>
                            <button class="filter-btn" id="filter-mobile-btn">
                                <svg width="15" height="15" viewBox="0 0 15 15" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <g clip-path="url(#clip0)">
                                        <path d="M2.5 13.125V8.75" stroke="currentColor" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M2.5 6.25V1.875" stroke="currentColor" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M7.5 13.125V7.5" stroke="currentColor" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M7.5 5V1.875" stroke="currentColor" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M12.5 13.125V10" stroke="currentColor" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M12.5 7.5V1.875" stroke="currentColor" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M0.625 8.75H4.375" stroke="currentColor" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M5.625 5H9.375" stroke="currentColor" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M10.625 10H14.375" stroke="currentColor" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </g>
                                    <defs>
                                        <clipPath id="clip0">
                                            <rect width="15" height="15" fill="white" />
                                        </clipPath>
                                    </defs>
                                </svg>
                                Filtrar
                            </button>
                        </div>

                        <div class="d-flex align-items-center justify-content-between"
                            style="border-bottom: 2px solid #E1E0E7">
                            <h3>Imóveis em Portugal</h3>
                            <div class="d-lg-flex d-none align-items-center">
                                <label class="order-by-label">Ordernar por:</label>
                                <select class="selectpicker ms-2 order-by-button" data-width="fit" data-size="5"
                                    id="order_filter">
                                    <option value="mais_recentes"
                                        <?= ($sortby ?? 'mais_recentes') === 'mais_recentes' ? 'selected' : '' ?>>Mais
                                        recentes</option>
                                    <option value="b_preco" <?= ($sortby ?? '') === 'b_preco' ? 'selected' : '' ?>>Menor
                                        preço</option>
                                    <option value="a_preco" <?= ($sortby ?? '') === 'a_preco' ? 'selected' : '' ?>>Maior
                                        preço</option>
                                </select>
                            </div>
                        </div>

                        <div class="tab-content" id="properties-list-content">
                            <div class="tab-pane fade show active">

                                <div class="properties-group" id="properties-group-box">
                                    <div>
                                        <div class="filter-properties-content d-lg-block d-none"
                                            id="filter-properties-content" style="height: auto !important;">
                                            @include('site.portugal.properties._partials.filters')
                                        </div>
                                        <button type="button"
                                            class="btn d-lg-block d-none w-100 btn-main rounded-pill filter-properties-button mt-3">
                                            Aplicar filtros
                                        </button>
                                    </div>
                                    <span class="vertical-line"></span>
                                    <div class="properties-results-content">

                                        <div id="rent-properties-list" class="list-container"
                                            data-route="{{ route('site.properties.data.pt') }}">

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
                                        <iframe
                                            src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d58452.78616427936!2d-45.4415955!3d-23.70100945!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sen!2sbr!4v1630345249618!5m2!1sen!2sbr"
                                            style="border:0;" allowfullscreen="" class="position-absolute"
                                            loading="lazy"></iframe>
                                    </div>
                                    <div class="imovel-card-map-group main-carousel-style d-lg-none">
                                        <div class="imovel-card-map-item">
                                            <div class="card imovel-card w-100">
                                                <div class="imovel-card-img-group">
                                                    <div class="imovel-card-map-slider">
                                                        <div class="imovel-img">
                                                            <img src="./assets/img/house1.png" class="card-img-top"
                                                                alt="...">
                                                        </div>
                                                        <div class="imovel-img">
                                                            <img src="./assets/img/house1-inner.jfif" class="card-img-top"
                                                                alt="...">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="card-body">
                                                    <a href="imovel" class="stretched-link"></a>
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <h6 class="imovel-card-price">R$ 1.950.000,00</h6>
                                                        <a href="#">
                                                            <span class="badge rounded-circle favorite-tag">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="14"
                                                                    height="14" viewBox="0 0 24 24" fill="none"
                                                                    stroke="currentColor" stroke-width="2.5"
                                                                    stroke-linecap="round" stroke-linejoin="round"
                                                                    class="feather feather-heart">
                                                                    <path
                                                                        d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z">
                                                                    </path>
                                                                </svg>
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
                                                            <img src="./assets/img/house1.png" class="card-img-top"
                                                                alt="...">
                                                        </div>
                                                        <div class="imovel-img">
                                                            <img src="./assets/img/house1-inner.jfif" class="card-img-top"
                                                                alt="...">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="card-body">
                                                    <a href="imovel" class="stretched-link"></a>
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <h6 class="imovel-card-price">R$ 1.950.000,00</h6>
                                                        <a href="#">
                                                            <span class="badge rounded-circle favorite-tag">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="14"
                                                                    height="14" viewBox="0 0 24 24" fill="none"
                                                                    stroke="currentColor" stroke-width="2.5"
                                                                    stroke-linecap="round" stroke-linejoin="round"
                                                                    class="feather feather-heart">
                                                                    <path
                                                                        d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z">
                                                                    </path>
                                                                </svg>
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
                                                            <img src="./assets/img/house1.png" class="card-img-top"
                                                                alt="...">
                                                        </div>
                                                        <div class="imovel-img">
                                                            <img src="./assets/img/house1-inner.jfif" class="card-img-top"
                                                                alt="...">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="card-body">
                                                    <a href="imovel" class="stretched-link"></a>
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <h6 class="imovel-card-price">R$ 1.950.000,00</h6>
                                                        <a href="#">
                                                            <span class="badge rounded-circle favorite-tag">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="14"
                                                                    height="14" viewBox="0 0 24 24" fill="none"
                                                                    stroke="currentColor" stroke-width="2.5"
                                                                    stroke-linecap="round" stroke-linejoin="round"
                                                                    class="feather feather-heart">
                                                                    <path
                                                                        d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z">
                                                                    </path>
                                                                </svg>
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
                                                            <img src="./assets/img/house1.png" class="card-img-top"
                                                                alt="...">
                                                        </div>
                                                        <div class="imovel-img">
                                                            <img src="./assets/img/house1-inner.jfif" class="card-img-top"
                                                                alt="...">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="card-body">
                                                    <a href="imovel" class="stretched-link"></a>
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <h6 class="imovel-card-price">R$ 1.950.000,00</h6>
                                                        <a href="#">
                                                            <span class="badge rounded-circle favorite-tag">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="14"
                                                                    height="14" viewBox="0 0 24 24" fill="none"
                                                                    stroke="currentColor" stroke-width="2.5"
                                                                    stroke-linecap="round" stroke-linejoin="round"
                                                                    class="feather feather-heart">
                                                                    <path
                                                                        d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z">
                                                                    </path>
                                                                </svg>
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

    <div class="modal fade" id="filterModal" tabindex="-1" aria-labelledby="filterModalLabel" aria-hidden="true"
        data-bs-backdrop="false">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content">
                <div class="modal-body pt-0">
                    <div class="container">
                        <div class="row">
                            <div class="col-12 px-2 d-flex justify-content-between align-items-center p-4">
                                <h5 class="modal-title" id="filterModalLabel">Filtrar</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                        </div>

                    </div>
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
    <script src="{{ mix('/js/site/properties/index.min.js') }}"></script>
    {{-- <script src="{{ asset('assets/js/site/properties/index.js') }}"></script> --}}
    <script src="{{ mix('/js/map.min.js') }}"></script>
@endsection
