@extends('layouts.site')

@section('title', $pageTitle)

@section('head')
    <meta name="description" content="{{ Str::limit($property['descricao_completa'], 150) }}">
    <link rel="canonical" href="{{ $property['show_link'] }}" />

    <meta property="og:url" content="{{ $property['show_link'] }}" />
    <meta property="og:type" content="article" />
    <meta property="og:title" content="{{ $pageTitle }}" />
    <meta property="og:description" content="{{ Str::limit($property['descricao_completa'], 150) }}" />
    <script
        src=https://ruadois-widget-producao.s3-sa-east-1.amazonaws.com/88b2d9e0dd20f653d4e5645eafde4900bd62b1f3/schedule-widget.min.js>
    </script>
    <script src="https://mirantte.com.br/assets/plugins/jquery/jquery-3.6.0.min.js" data-pagespeed-no-defer></script>

    @if (!empty($property['imovel_fotos']))
        <link rel="image_src" href="{{ $property['imovel_fotos'][0]['arquivo'] }}">
        <meta property="og:image" content="{{ $property['imovel_fotos'][0]['arquivo'] }}" />
    @endif
@endsection

@section('css')
    <link rel="stylesheet" type="text/css"
        href="{{ asset('assets/plugins/bootstrap-datepicker/bootstrap-datepicker.min.css') }}" />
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
    </style>

@endsection

@section('content')
    <main>
        <div class="d-flex">
            <div class="container-lg property-images-container ms-0">
                <section class="property-selected-galery d-lg-block d-none">
                    <div class="property-selected-imgs d-flex gap-3">
                        @if (!empty($property['imovel_fotos']))
                            <a href="#" class="gallery-photo">
                                <img src="{{ $property['imovel_fotos'][0]['arquivo'] }}" alt=""
                                    class="img-fluid property-main-img" data-slide="0">
                            </a>
                            <div class="d-flex flex-column">
                                @foreach (array_slice($property['imovel_fotos'], 1, 3) as $key => $foto)
                                    <a href="#"
                                        class="gallery-photo {{ $loop->last && count($property['imovel_fotos']) > 4 ? 'more-photos' : '' }}">
                                        <img src="{{ $foto['arquivo'] }}" alt="" class="img-fluid property-img"
                                            data-slide="{{ $key + 1 }}">
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </section>

                <div class="property-selected-galery-slider white-dots d-lg-none d-block">
                    @foreach ($property['imovel_fotos'] as $foto)
                        <div class="property-selected-galery-slider-item d-flex justify-content-center">
                            <a href="#" class="gallery-photo">
                                <img src="{{ $foto['arquivo'] }}" alt="" class="img-fluid property-main-img"
                                    data-slide="{{ $loop->index }}">
                            </a>
                        </div>
                    @endforeach
                </div>

                <section class="property-infos">

                    <div class="d-flex flex-xxl-row flex-column justify-content-between">
                        <div class="d-flex flex-fill flex-column">
                            <h1 class="property-selected-location">{{ $pageTitle }}</h1>
                        </div>
                        <div class="share-property-group d-lg-flex d-none align-items-center">
                            <p>Compartilhe!</p>
                            <div class="d-flex gap-3 ms-3 mb-0">

                                <a href="https://api.whatsapp.com/send?text={{ $pageTitle }} | Mirantte Negócios Imobiliários - {{ $property['show_link'] }}"
                                    target="_blank">
                                    <svg width="31" height="31" viewBox="0 0 63 63" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <circle cx="31.5" cy="31.5" r="31.5" fill="#40C351"></circle>
                                        <path
                                            d="M17.75 44.4772L19.7705 37.101C18.524 34.9425 17.8685 32.493 17.8692 29.9842C17.873 22.1355 24.26 15.75 32.1095 15.75C35.9188 15.7515 39.4932 17.2342 42.182 19.9245C44.87 22.6155 46.3505 26.1915 46.349 29.9955C46.346 37.8442 39.9575 44.2305 32.1095 44.2305C32.1088 44.2305 32.1095 44.2305 32.1095 44.2305H32.1035C29.7208 44.2297 27.3785 43.632 25.2987 42.4972L17.75 44.4772Z"
                                            fill="white"></path>
                                        <path
                                            d="M17.7506 44.8523C17.6516 44.8523 17.5556 44.8133 17.4844 44.7413C17.3906 44.646 17.3539 44.5073 17.3891 44.379L19.3684 37.152C18.1414 34.9725 17.4941 32.4975 17.4956 29.985C17.4986 21.9285 24.0544 15.375 32.1102 15.375C36.0177 15.3765 39.6889 16.8983 42.4482 19.6598C45.2074 22.422 46.7262 26.0925 46.7246 29.9955C46.7216 38.0513 40.1651 44.6055 32.1102 44.6055C29.7184 44.6048 27.3521 44.0145 25.2521 42.8978L17.8459 44.8395C17.8144 44.8485 17.7829 44.8523 17.7506 44.8523Z"
                                            fill="white"></path>
                                        <path
                                            d="M40.4814 21.624C38.2464 19.3875 35.2757 18.1553 32.1137 18.1545C25.5857 18.1545 20.2764 23.4615 20.2734 29.985C20.2727 32.2208 20.8982 34.3973 22.0832 36.282L22.3652 36.7298L21.1689 41.0955L25.6487 39.921L26.0814 40.1775C27.8979 41.256 29.9814 41.826 32.1054 41.8268H32.1099C38.6334 41.8268 43.9427 36.519 43.9449 29.9948C43.9457 26.8335 42.7164 23.8605 40.4814 21.624Z"
                                            fill="#40C351"></path>
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M28.5503 24.0338C28.284 23.4413 28.0035 23.4293 27.7493 23.4188C27.5415 23.4098 27.3045 23.4105 27.0675 23.4105C26.8305 23.4105 26.445 23.4998 26.1188 23.856C25.7925 24.2123 24.873 25.0725 24.873 26.823C24.873 28.5735 26.148 30.2655 26.3258 30.5025C26.5035 30.7395 28.7873 34.4468 32.4038 35.8733C35.409 37.0583 36.021 36.8228 36.6735 36.7635C37.326 36.7043 38.7788 35.9033 39.075 35.0723C39.3713 34.2413 39.3713 33.5295 39.2828 33.381C39.1935 33.2325 38.9565 33.144 38.601 32.9655C38.2455 32.787 36.4958 31.9268 36.1695 31.8083C35.8433 31.6898 35.6063 31.6305 35.3685 31.9868C35.1315 32.3423 34.4498 33.144 34.242 33.381C34.0343 33.6188 33.8265 33.6488 33.471 33.4703C33.1155 33.2918 31.9695 32.9168 30.6098 31.7048C29.5523 30.762 28.8383 29.5973 28.6305 29.241C28.4228 28.8855 28.608 28.6928 28.7865 28.515C28.9463 28.3553 29.142 28.0995 29.3205 27.8918C29.4983 27.684 29.5575 27.5355 29.676 27.2985C29.7945 27.0608 29.7353 26.853 29.646 26.6753C29.5583 26.4968 28.8668 24.7373 28.5503 24.0338Z"
                                            fill="white"></path>
                                    </svg>
                                </a>

                                <a href="http://www.facebook.com/share.php?u={{ $property['show_link'] }}" target="_blank"
                                    rel="noopener noreferrer">
                                    <svg width="31" height="31" viewBox="0 0 31 31" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M15.5 31C24.0604 31 31 24.0604 31 15.5C31 6.93959 24.0604 0 15.5 0C6.93959 0 0 6.93959 0 15.5C0 24.0604 6.93959 31 15.5 31Z"
                                            fill="#3975EA" />
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M13.1555 24.4457V15.4995H11.3373V12.534H13.1555V10.7407C13.1555 8.32176 13.8787 6.57748 16.5272 6.57748H19.6779V9.53686H17.4593C16.3483 9.53686 16.0951 10.2751 16.0951 11.0483V12.534H19.5142L19.0475 15.4995H16.0951V24.4457H13.1555Z"
                                            fill="white" />
                                    </svg>
                                </a>

                                <a href="https://twitter.com/intent/tweet?text={{ $pageTitle }}&url={{ $property['show_link'] }}"
                                    target="_blank" rel="noopener noreferrer">
                                    <svg width="31" height="31" viewBox="0 0 30 31" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M15 31C23.2843 31 30 24.0604 30 15.5C30 6.93959 23.2843 0 15 0C6.71573 0 0 6.93959 0 15.5C0 24.0604 6.71573 31 15 31Z"
                                            fill="#1CB7EB" />
                                        <path
                                            d="M23 9.94583C22.4375 10.2687 21.75 10.4625 21.125 10.5271C21.8125 10.075 22.3125 9.36458 22.5625 8.525C21.9375 8.9125 21.25 9.23541 20.4375 9.42916C19.8125 8.71875 19 8.26666 18.0625 8.26666C16.25 8.26666 14.75 9.88125 14.75 11.9479C14.75 12.2062 14.75 12.5292 14.8125 12.7875C12.0625 12.6583 9.625 11.1729 8 8.97708C7.6875 9.49375 7.5625 10.1396 7.5625 10.85C7.5625 12.1417 8.125 13.2396 9 13.8854C8.4375 13.8854 7.9375 13.6917 7.5 13.4333V13.4979C7.5 15.2417 8.625 16.7271 10.125 17.1146C9.875 17.1792 9.5625 17.2437 9.25 17.2437C9.0625 17.2437 8.8125 17.2437 8.625 17.1792C9.0625 18.6646 10.25 19.6979 11.6875 19.6979C10.5625 20.6667 9.125 21.2479 7.625 21.2479C7.375 21.2479 7.125 21.2479 6.8125 21.1833C8.25 22.2167 10 22.8625 11.875 22.8625C17.9375 22.8625 21.25 17.3083 21.25 12.4646C21.25 12.3354 21.25 12.1417 21.25 12.0125C22 11.3667 22.5625 10.7208 23 9.94583Z"
                                            fill="white" />
                                    </svg>
                                </a>

                            </div>
                        </div>
                    </div>

                    <div
                        class="share-property-group d-lg-none d-flex align-items-center justify-content-lg-start justify-content-between">
                        <p>Compartilhe!</p>
                        <div class="d-flex gap-3 ms-3 mb-0">
                            <a href="https://api.whatsapp.com/send?text={{ $pageTitle }} | Mirantte Negócios Imobiliários - {{ $property['show_link'] }}"
                                target="_blank" rel="noopener noreferrer">
                                <svg width="31" height="31" viewBox="0 0 63 63" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="31.5" cy="31.5" r="31.5" fill="#40C351"></circle>
                                    <path
                                        d="M17.75 44.4772L19.7705 37.101C18.524 34.9425 17.8685 32.493 17.8692 29.9842C17.873 22.1355 24.26 15.75 32.1095 15.75C35.9188 15.7515 39.4932 17.2342 42.182 19.9245C44.87 22.6155 46.3505 26.1915 46.349 29.9955C46.346 37.8442 39.9575 44.2305 32.1095 44.2305C32.1088 44.2305 32.1095 44.2305 32.1095 44.2305H32.1035C29.7208 44.2297 27.3785 43.632 25.2987 42.4972L17.75 44.4772Z"
                                        fill="white"></path>
                                    <path
                                        d="M17.7506 44.8523C17.6516 44.8523 17.5556 44.8133 17.4844 44.7413C17.3906 44.646 17.3539 44.5073 17.3891 44.379L19.3684 37.152C18.1414 34.9725 17.4941 32.4975 17.4956 29.985C17.4986 21.9285 24.0544 15.375 32.1102 15.375C36.0177 15.3765 39.6889 16.8983 42.4482 19.6598C45.2074 22.422 46.7262 26.0925 46.7246 29.9955C46.7216 38.0513 40.1651 44.6055 32.1102 44.6055C29.7184 44.6048 27.3521 44.0145 25.2521 42.8978L17.8459 44.8395C17.8144 44.8485 17.7829 44.8523 17.7506 44.8523Z"
                                        fill="white"></path>
                                    <path
                                        d="M40.4814 21.624C38.2464 19.3875 35.2757 18.1553 32.1137 18.1545C25.5857 18.1545 20.2764 23.4615 20.2734 29.985C20.2727 32.2208 20.8982 34.3973 22.0832 36.282L22.3652 36.7298L21.1689 41.0955L25.6487 39.921L26.0814 40.1775C27.8979 41.256 29.9814 41.826 32.1054 41.8268H32.1099C38.6334 41.8268 43.9427 36.519 43.9449 29.9948C43.9457 26.8335 42.7164 23.8605 40.4814 21.624Z"
                                        fill="#40C351"></path>
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M28.5503 24.0338C28.284 23.4413 28.0035 23.4293 27.7493 23.4188C27.5415 23.4098 27.3045 23.4105 27.0675 23.4105C26.8305 23.4105 26.445 23.4998 26.1188 23.856C25.7925 24.2123 24.873 25.0725 24.873 26.823C24.873 28.5735 26.148 30.2655 26.3258 30.5025C26.5035 30.7395 28.7873 34.4468 32.4038 35.8733C35.409 37.0583 36.021 36.8228 36.6735 36.7635C37.326 36.7043 38.7788 35.9033 39.075 35.0723C39.3713 34.2413 39.3713 33.5295 39.2828 33.381C39.1935 33.2325 38.9565 33.144 38.601 32.9655C38.2455 32.787 36.4958 31.9268 36.1695 31.8083C35.8433 31.6898 35.6063 31.6305 35.3685 31.9868C35.1315 32.3423 34.4498 33.144 34.242 33.381C34.0343 33.6188 33.8265 33.6488 33.471 33.4703C33.1155 33.2918 31.9695 32.9168 30.6098 31.7048C29.5523 30.762 28.8383 29.5973 28.6305 29.241C28.4228 28.8855 28.608 28.6928 28.7865 28.515C28.9463 28.3553 29.142 28.0995 29.3205 27.8918C29.4983 27.684 29.5575 27.5355 29.676 27.2985C29.7945 27.0608 29.7353 26.853 29.646 26.6753C29.5583 26.4968 28.8668 24.7373 28.5503 24.0338Z"
                                        fill="white"></path>
                                </svg>
                            </a>
                            <a href="http://www.facebook.com/share.php?u={{ $property['show_link'] }}" target="_blank"
                                rel="noopener noreferrer">
                                <svg width="31" height="31" viewBox="0 0 31 31" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M15.5 31C24.0604 31 31 24.0604 31 15.5C31 6.93959 24.0604 0 15.5 0C6.93959 0 0 6.93959 0 15.5C0 24.0604 6.93959 31 15.5 31Z"
                                        fill="#3975EA" />
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M13.1555 24.4457V15.4995H11.3373V12.534H13.1555V10.7407C13.1555 8.32176 13.8787 6.57748 16.5272 6.57748H19.6779V9.53686H17.4593C16.3483 9.53686 16.0951 10.2751 16.0951 11.0483V12.534H19.5142L19.0475 15.4995H16.0951V24.4457H13.1555Z"
                                        fill="white" />
                                </svg>
                            </a>
                            <a href="https://twitter.com/intent/tweet?text={{ $pageTitle }}&url={{ $property['show_link'] }}"
                                target="_blank" rel="noopener noreferrer">
                                <svg width="31" height="31" viewBox="0 0 30 31" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M15 31C23.2843 31 30 24.0604 30 15.5C30 6.93959 23.2843 0 15 0C6.71573 0 0 6.93959 0 15.5C0 24.0604 6.71573 31 15 31Z"
                                        fill="#1CB7EB" />
                                    <path
                                        d="M23 9.94583C22.4375 10.2687 21.75 10.4625 21.125 10.5271C21.8125 10.075 22.3125 9.36458 22.5625 8.525C21.9375 8.9125 21.25 9.23541 20.4375 9.42916C19.8125 8.71875 19 8.26666 18.0625 8.26666C16.25 8.26666 14.75 9.88125 14.75 11.9479C14.75 12.2062 14.75 12.5292 14.8125 12.7875C12.0625 12.6583 9.625 11.1729 8 8.97708C7.6875 9.49375 7.5625 10.1396 7.5625 10.85C7.5625 12.1417 8.125 13.2396 9 13.8854C8.4375 13.8854 7.9375 13.6917 7.5 13.4333V13.4979C7.5 15.2417 8.625 16.7271 10.125 17.1146C9.875 17.1792 9.5625 17.2437 9.25 17.2437C9.0625 17.2437 8.8125 17.2437 8.625 17.1792C9.0625 18.6646 10.25 19.6979 11.6875 19.6979C10.5625 20.6667 9.125 21.2479 7.625 21.2479C7.375 21.2479 7.125 21.2479 6.8125 21.1833C8.25 22.2167 10 22.8625 11.875 22.8625C17.9375 22.8625 21.25 17.3083 21.25 12.4646C21.25 12.3354 21.25 12.1417 21.25 12.0125C22 11.3667 22.5625 10.7208 23 9.94583Z"
                                        fill="white" />
                                </svg>
                            </a>
                        </div>
                    </div>

                    <div class="overview-property-card d-lg-none d-block">
                        <ul class="nav nav-tabs nav-justified" id="overviewPropertyTab" role="tablist">
                            @if ($property['finalidade_id'] != 2 && $property['valor_venda'] > 0)
                                <li class="nav-item" role="presentation">
                                    <button
                                        class="nav-link finality-tab-button {{ $activePriceTab === 'buy' ? 'active' : '' }}"
                                        id="buy-tab" data-bs-toggle="tab" data-bs-target="#buy-mobile" type="button"
                                        role="tab" aria-controls="buy-mobile" aria-selected="true"
                                        data-finality-id="1">
                                        Comprar
                                    </button>
                                </li>
                            @endif
                            @if ($property['finalidade_id'] != 1 && $property['valor_locacao'] > 0)
                                <li class="nav-item" role="presentation">
                                    <button
                                        class="nav-link finality-tab-button {{ $activePriceTab === 'rent' ? 'active' : '' }}"
                                        id="rent-tab" data-bs-toggle="tab" data-bs-target="#rent-mobile" type="button"
                                        role="tab" aria-controls="rent-mobile" aria-selected="false"
                                        data-finality-id="2">
                                        Alugar
                                    </button>
                                </li>
                            @endif
                        </ul>
                        <div class="tab-content" id="overviewPropertyTabContent">
                            <div class="tab-pane fade {{ $activePriceTab === 'buy' ? 'show active' : '' }}"
                                id="buy-mobile" role="tabpanel" aria-labelledby="buy-tab">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h6 class="property-type">{{ $property['tipo_imovel_name'] }}</h6>
                                    <div class="top-tags d-flex gap-2">
                                        <span class="badge rounded-pill tag-cod-imovel">Cód.: {{ $property['id'] }}</span>
                                        @if ($shouldDisplayFavoriteButton)
                                            <a class="d-lg-block d-none cursor-pointer favorite-button"
                                                data-route-store="{{ route('properties.favorites.store', $property['id']) }}"
                                                data-route-destroy="{{ route('properties.favorites.destroy', $property['id']) }}">
                                                <span
                                                    class="badge rounded-circle favorite-tag {{ $propertyFavorited ? 'favorited' : '' }}">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                        stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                                                        class="feather feather-heart">
                                                        <path
                                                            d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z">
                                                        </path>
                                                    </svg>
                                                </span>
                                            </a>
                                        @endif
                                    </div>
                                </div>

                                <h5 class="property-price">{{ $property['valor_venda'] }} €</h5>

                                <div class="info-text">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" class="feather feather-info">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <line x1="12" y1="16" x2="12" y2="12"></line>
                                        <line x1="12" y1="8" x2="12.01" y2="8"></line>
                                    </svg>
                                    <p>Valores sujeitos à alteração, solicite a confirmação antes da contratação</p>
                                </div>
                            </div>
                            <div class="tab-pane fade {{ $activePriceTab === 'rent' ? 'show active' : '' }}"
                                id="rent-mobile" role="tabpanel" aria-labelledby="rent-tab">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h6 class="property-type">{{ $property['tipo_imovel_name'] }}</h6>
                                    <div class="top-tags d-flex gap-2">
                                        <span class="badge rounded-pill tag-cod-imovel">Cód.: {{ $property['id'] }}</span>
                                        @if ($shouldDisplayFavoriteButton)
                                            <a class="d-lg-block d-none cursor-pointer favorite-button"
                                                data-route-store="{{ route('properties.favorites.store', $property['id']) }}"
                                                data-route-destroy="{{ route('properties.favorites.destroy', $property['id']) }}">
                                                <span
                                                    class="badge rounded-circle favorite-tag {{ $propertyFavorited ? 'favorited' : '' }}">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                        stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                                                        class="feather feather-heart">
                                                        <path
                                                            d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z">
                                                        </path>
                                                    </svg>
                                                </span>
                                            </a>
                                        @endif
                                    </div>
                                </div>

                                <h5 class="property-price">{{ $property['valor_locacao'] }} €</h5>

                                <div class="info-text">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" class="feather feather-info">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <line x1="12" y1="16" x2="12" y2="12"></line>
                                        <line x1="12" y1="8" x2="12.01" y2="8"></line>
                                    </svg>
                                    <p>Valores sujeitos à alteração, solicite a confirmação antes da contratação</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="position-relative property-features-content">
                        <div class="property-features-slider position-absolute w-100 main-dots-style">
                            @if ($property['dormitorios'])
                                <div class="property-features-item">
                                    <div class="property-features-card">
                                        @if ($propertyComercialType)
                                            <svg width="24" height="33" viewBox="0 0 25 33" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M6.1875 18.5625C7.32658 18.5625 8.25 17.6391 8.25 16.5C8.25 15.3609 7.32658 14.4375 6.1875 14.4375C5.04842 14.4375 4.125 15.3609 4.125 16.5C4.125 17.6391 5.04842 18.5625 6.1875 18.5625ZM0 4.125C0 1.84682 1.84682 0 4.125 0H20.625C22.9032 0 24.75 1.84682 24.75 4.125V28.875C24.75 31.1532 22.9032 33 20.625 33H4.125C1.84682 33 0 31.1532 0 28.875V4.125ZM4.125 30.9375H20.625C21.7641 30.9375 22.6875 30.0141 22.6875 28.875V4.125C22.6875 2.98592 21.7641 2.0625 20.625 2.0625H4.125C2.98592 2.0625 2.0625 2.98592 2.0625 4.125V28.875C2.0625 30.0141 2.98592 30.9375 4.125 30.9375Z"
                                                    fill="black" />
                                            </svg>
                                            <p>{{ $property['dormitorios'] }} salas</p>
                                        @else
                                            <svg width="33" height="28" viewBox="0 0 18 15" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 4.42297V14.2691" stroke="currentColor" stroke-width="1.2"
                                                    stroke-miterlimit="10" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                                <path d="M11.4614 0.730713V4.42302" stroke="currentColor"
                                                    stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                                <path d="M9.61523 2.5769H13.3075" stroke="currentColor" stroke-width="1.2"
                                                    stroke-miterlimit="10" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                                <path d="M1 9.34607H15.7692C16.4492 9.34607 17 9.89684 17 10.5768V14.2691"
                                                    stroke="currentColor" stroke-width="1.2" stroke-miterlimit="10"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                                <path d="M1 11.8076H17" stroke="currentColor" stroke-width="1.2"
                                                    stroke-miterlimit="10" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                                <path
                                                    d="M1 6.88452V9.34606H5.30769C5.30769 7.98668 4.20554 6.88452 2.84615 6.88452H1Z"
                                                    stroke="currentColor" stroke-width="1.2" stroke-miterlimit="10"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                            <p>{{ $property['dormitorios'] }} quartos</p>
                                        @endif
                                    </div>
                                </div>
                            @endif
                            @if ($property['wc'])
                                <div class="property-features-item">
                                    <div class="property-features-card">
                                        <svg width="24" height="33" viewBox="0 0 12 15" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M10.3333 8.43332H1.93333C1.42 8.43332 1 8.01332 1 7.49998C1 6.98665 1.42 6.56665 1.93333 6.56665H10.3333C10.8467 6.56665 11.2667 6.98665 11.2667 7.49998C11.2667 8.01332 10.8467 8.43332 10.3333 8.43332Z"
                                                stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                            <path
                                                d="M10.3331 8.43335C10.3331 10.7667 8.46644 12.6333 6.13311 12.6333C3.79977 12.6333 1.93311 10.7667 1.93311 8.43335"
                                                stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                            <path d="M8.79337 11.7L9.40003 14.5H2.8667L3.47337 11.7" stroke="currentColor"
                                                stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                            <path
                                                d="M9.86657 6.56667H2.3999V2.36667C2.3999 1.34 3.2399 0.5 4.26657 0.5H7.9999C9.02657 0.5 9.86657 1.34 9.86657 2.36667V6.56667Z"
                                                stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                            <path d="M4.2666 2.3667H5.19993" stroke="currentColor" stroke-miterlimit="10"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                        <p>{{ $property['wc'] }} banheiros</p>
                                    </div>
                                </div>
                            @endif

                            @if ($shouldDisplayTotalArea)
                                @if (isset($property['area_terreno']) || isset($property['area_total']))
                                    <div class="property-features-item">
                                        <div class="property-features-card property-area-card">
                                            <svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" role="img"
                                                width="38" height="43" preserveAspectRatio="xMidYMid meet"
                                                viewBox="0 0 15 5">
                                                <path fill="currentColor" fill-rule="evenodd"
                                                    d="M.5 4a.5.5 0 0 0-.5.5v6a.5.5 0 0 0 .5.5h14a.5.5 0 0 0 .5-.5v-6a.5.5 0 0 0-.5-.5H.5Zm.5 6V5h1.075v2.5a.425.425 0 0 0 .85 0V5h1.15v1.5a.425.425 0 0 0 .85 0V5h1.15v1.5a.425.425 0 0 0 .85 0V5h1.15v2.5a.425.425 0 0 0 .85 0V5h1.15v1.5a.425.425 0 0 0 .85 0V5h1.15v1.5a.425.425 0 0 0 .85 0V5H14v5H1Z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                            <p>Área Total: <br>
                                                {{ $property['area_total'] ?? $property['area_terreno'] }}m²</p>
                                        </div>
                                    </div>
                                @endif
                                @if ($property['area_util'])
                                    <div class="property-features-item">
                                        <div class="property-features-card property-area-card">
                                            <svg width="30" height="45" viewBox="0 0 14 5" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <mask id="path-1-inside-1" fill="white">
                                                    <rect x="3.7085" y="0.395874" width="9.76666" height="9.76666"
                                                        rx="1" />
                                                </mask>
                                                <rect x="3.7085" y="0.395874" width="9.76666" height="9.76666"
                                                    rx="1" stroke="currentColor" stroke-width="2.4"
                                                    mask="url(#path-1-inside-1)" />
                                                <path
                                                    d="M1.2666 2.83752V11.6042C1.2666 12.1565 1.71432 12.6042 2.2666 12.6042H11.0333"
                                                    stroke="currentColor" stroke-width="1.2" />
                                            </svg>
                                            <p>Área Construída: <br> {{ $property['area_util'] }}m²</p>
                                        </div>
                                    </div>
                                @endif
                            @else
                                @if ($property['area_util'])
                                    <div class="property-features-item">
                                        <div class="property-features-card">
                                            <svg width="30" height="30" viewBox="0 0 14 14" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <mask id="path-1-inside-1" fill="white">
                                                    <rect x="3.7085" y="0.395874" width="9.76666" height="9.76666"
                                                        rx="1" />
                                                </mask>
                                                <rect x="3.7085" y="0.395874" width="9.76666" height="9.76666"
                                                    rx="1" stroke="currentColor" stroke-width="2.4"
                                                    mask="url(#path-1-inside-1)" />
                                                <path
                                                    d="M1.2666 2.83752V11.6042C1.2666 12.1565 1.71432 12.6042 2.2666 12.6042H11.0333"
                                                    stroke="currentColor" stroke-width="1.2" />
                                            </svg>
                                            <p>{{ $property['categoria_tipo_imovel_nome'] === 'TERRENO' ? $property['area_terreno'] : $property['area_util'] }}m²
                                            </p>
                                        </div>
                                    </div>
                                @endif
                            @endif
                        </div>
                    </div>

                    <div class="description-box gray-light-box">
                        <h5>Descrição</h5>
                        <p style="white-space: pre-line;">
                            {{ $property['descricao_completa'] }}
                        </p>
                    </div>

                    <div class="overview-property-card p-4 mt-4 d-lg-none d-block" style="margin-bottom: 200px;">
                        <ul class="nav nav-tabs nav-justified" id="overviewPropertyTab" role="tablist">
                            <h1 class="interesse-title">Tenho Interesse</h1>
                            <h2 class="interesse-subtitle">Preencha o formulário e um dos nossos corretores entrará em
                                contato.</h2>
                        </ul>

                        @if (session('success'))
                            <div class="alert alert-success alert-message mb-4 mt-2">
                                {{ session('success') }}
                            </div>
                        @endif

                        <div class="tab-content" id="overviewLaunch">
                            <form class="form-ajax" id="interesse-form-launch-mobile" method="POST"
                                action="{{ route('site.portugal.send-interest') }}" autocomplete="off">
                                @csrf
                                <input type="hidden" name="imovel_id" value="{{ $property['id'] }}">
                                <input type="hidden" name="page_url" value="{{ url()->current() }}">

                                <label for="interesse-name-mb" class="form-label">Nome</label>
                                <input type="text" name="name" class="form-control" id="interesse-name-mb"
                                    placeholder="Digite seu nome">

                                <label for="interesse-email-mb" class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" id="interesse-email-mb"
                                    placeholder="Digite seu email">

                                <label for="interesse-telephone-mb" class="form-label">Telefone</label>
                                <input type="tel" name="phone" class="form-control phone"
                                    id="interesse-telephone-mb" placeholder="Digite seu telefone">

                                <button type="submit" class="btn btn-main px-3 rounded-pill text-white w-100 mt-2">Enviar
                                    Contato
                                </button>
                            </form>
                        </div>

                    </div>
                </section>
            </div>
            <div class="sticky-top sticky-property-card d-lg-block d-none">

                <div class="overview-property-card">
                    <ul class="nav nav-tabs nav-justified" id="overviewPropertyTab" role="tablist">
                        @if ($property['finalidade_id'] != 2 && $property['valor_venda'] > 0)
                            <li class="nav-item" role="presentation">
                                <button
                                    class="nav-link finality-tab-desktop-button {{ $activePriceTab === 'buy' ? 'active' : '' }}"
                                    id="buy-tab" data-bs-toggle="tab" data-bs-target="#buy" type="button"
                                    role="tab" aria-controls="buy" aria-selected="true" data-finality-id="1">
                                    {{ $purpose }}
                                </button>
                            </li>
                        @endif
                        @if ($property['finalidade_id'] != 1 && $property['valor_locacao'] > 0)
                            <li class="nav-item" role="presentation">
                                <button
                                    class="nav-link finality-tab-desktop-button {{ $activePriceTab === 'rent' ? 'active' : '' }}"
                                    id="rent-tab" data-bs-toggle="tab" data-bs-target="#rent" type="button"
                                    role="tab" aria-controls="rent" aria-selected="false" data-finality-id="2">
                                    {{ $purpose }}
                                </button>
                            </li>
                        @endif
                    </ul>
                    <div class="tab-content" id="overviewPropertyTabContent">
                        <div class="tab-pane fade {{ $activePriceTab === 'buy' ? 'show active' : '' }}" id="buy"
                            role="tabpanel" aria-labelledby="buy-tab">
                            <div class="d-flex justify-content-between align-items-center">
                                <h6 class="property-type">{{ $property['tipo_imovel_name'] }}</h6>
                                <div class="top-tags d-flex gap-2">
                                    <span class="badge rounded-pill tag-cod-imovel">Cód.: {{ $property['id'] }}</span>
                                </div>
                            </div>


                            <h5 class="property-price">{{ $property['valor_venda'] }} €</h5>
                        </div>
                        <div class="tab-pane fade {{ $activePriceTab === 'rent' ? 'show active' : '' }}" id="rent"
                            role="tabpanel" aria-labelledby="rent-tab">
                            <div class="d-flex justify-content-between align-items-center">
                                <h6 class="property-type">{{ $property['tipo_imovel_name'] }}</h6>
                                <div class="top-tags d-flex gap-2">
                                    <span class="badge rounded-pill tag-cod-imovel">Cód.: {{ $property['id'] }}</span>
                                    @if ($shouldDisplayFavoriteButton)
                                        <a class="d-lg-block d-none cursor-pointer favorite-button"
                                            data-route-store="{{ route('properties.favorites.store', $property['id']) }}"
                                            data-route-destroy="{{ route('properties.favorites.destroy', $property['id']) }}">
                                            <span
                                                class="badge rounded-circle favorite-tag {{ $propertyFavorited ? 'favorited' : '' }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                                                    class="feather feather-heart">
                                                    <path
                                                        d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z">
                                                    </path>
                                                </svg>
                                            </span>
                                        </a>
                                    @endif
                                </div>
                            </div>

                            <h5 class="property-price">{{ $property['valor_locacao'] }} €</h5>
                        </div>
                    </div>
                </div>

                <div class="overview-property-card p-4 mt-4">
                    <ul class="nav nav-tabs nav-justified" id="overviewPropertyTab" role="tablist">
                        <h1 class="interesse-title">Tenho Interesse</h1>
                        <h2 class="interesse-subtitle">Preencha o formulário e um dos nossos corretores entrará em contato.
                        </h2>
                    </ul>
                    @if (session('success'))
                        <div class="alert alert-success alert-message mb-4 mt-2">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="tab-content" id="overviewLaunch">
                        <form class="form-ajax" id="interesse-form-launch" method="POST"
                            action="{{ route('site.portugal.send-interest') }}" autocomplete="off">
                            @csrf
                            <input type="hidden" name="imovel_id" value="{{ $property['id'] }}">
                            <input type="hidden" name="page_url" value="{{ url()->current() }}">

                            <div class="formulario-tenho-interesse">
                                <label for="interesse-name" class="form-label">Nome</label>
                                <input type="text" name="name" class="form-control" id="interesse-name"
                                    placeholder="Digite seu nome">
                            </div>

                            <div class="formulario-tenho-interesse">
                                <label for="interesse-email" class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" id="interesse-email"
                                    placeholder="Digite seu email">
                            </div>

                            <div class="formulario-tenho-interesse">
                                <label for="interesse-telephone" class="form-label">Telefone</label>
                                <input type="tel" name="phone" class="form-control phone" id="interesse-telephone"
                                    placeholder="Digite seu telefone">
                            </div>

                            <button type="submit" class="btn btn-main px-3 rounded-pill text-white w-100">Enviar
                                Contato</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <div class="modal fade" id="galleryModal" tabindex="-1" aria-labelledby="galleryModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content">
                <div class="modal-header justify-content-lg-between flex-lg-row flex-column">
                    <div class="modal-header-left d-flex flex-column">
                        <div
                            class="d-flex align-items-lg-center align-items-start justify-content-lg-start justify-content-between">
                            <h5 class="modal-title" id="galleryModalLabel">Cidade ,
                                Bairro</h5>
                            <div class="top-tags d-lg-flex d-none gap-2">
                                <span class="badge rounded-pill tag-cod-imovel">Cód.: {{ $property['id'] }}</span>
                                @if ($shouldDisplayFavoriteButton)
                                    <a class="d-lg-block d-none cursor-pointer favorite-button"
                                        data-route-store="{{ route('properties.favorites.store', $property['id']) }}"
                                        data-route-destroy="{{ route('properties.favorites.destroy', $property['id']) }}">
                                        <span
                                            class="badge rounded-circle favorite-tag {{ $propertyFavorited ? 'favorited' : '' }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                                                class="feather feather-heart">
                                                <path
                                                    d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z">
                                                </path>
                                            </svg>
                                        </span>
                                    </a>
                                @endif
                            </div>
                            <button type="button" class="btn-close d-lg-none d-block" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="publish-info d-flex">
                            <p>Cidade, Bairro</p>
                            <p>Publicado</p>
                        </div>
                        <div class="top-tags d-lg-none d-flex gap-2">
                            <span class="badge rounded-pill tag-cod-imovel">Cód.: {{ $property['id'] }}</span>
                            @if ($shouldDisplayFavoriteButton)
                                <a class="cursor-pointer favorite-button"
                                    data-route-store="{{ route('properties.favorites.store', $property['id']) }}"
                                    data-route-destroy="{{ route('properties.favorites.destroy', $property['id']) }}">
                                    <span
                                        class="badge rounded-circle favorite-tag {{ $propertyFavorited ? 'favorited' : '' }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                                            stroke-linecap="round" stroke-linejoin="round" class="feather feather-heart">
                                            <path
                                                d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z">
                                            </path>
                                        </svg>
                                    </span>
                                </a>
                            @endif
                        </div>
                    </div>
                    <div
                        class="modal-header-right d-flex align-items-center justify-content-lg-start justify-content-between">

                        <button type="button" class="btn-close d-lg-block d-none" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                </div>
                <div class="modal-body d-block px-5">
                    <div class="slider slider-single">
                        @foreach ($property['imovel_fotos'] as $photo)
                            <div>
                                <img src="{{ $photo['arquivo'] }}" alt="">
                            </div>
                        @endforeach
                    </div>

                    <div class="slider slider-nav" id="slider-nav">
                        @foreach ($property['imovel_fotos'] as $photo)
                            <div>
                                <img src="{{ $photo['arquivo'] }}" alt="">
                            </div>
                        @endforeach
                    </div>

                </div>
            </div>
        </div>
    </div>

@endsection

@section('js')
    <script src="{{ mix('/js/properties.min.js') }}"></script>
    <script src="{{ mix('/js/property-gallery.min.js') }}"></script>
    <script src="{{ mix('/js/site/properties/show.min.js') }}"></script>
    <script src="{{ mix('/js/site/properties/slider-show.min.js') }}"></script>
@endsection
