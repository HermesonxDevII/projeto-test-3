@extends('layouts.site')

@section('title', $pageTitle)

@section('head')
    <meta name="description" content="{{ $property['descricao_completa'] }}">
    <link rel="canonical" href="{{ $property->show_link }}" />

    <meta property="og:url" content="{{ $property->show_link }}" />
    <meta property="og:type" content="article" />
    <meta property="og:title" content="{{ $pageTitle }}" />
    <meta property="og:description" content="{{ $property['descricao_completa'] }}" />
    <script
        src=https://ruadois-widget-producao.s3-sa-east-1.amazonaws.com/88b2d9e0dd20f653d4e5645eafde4900bd62b1f3/schedule-widget.min.js>
    </script>
    <script src="https://mirantte.com.br/assets/plugins/jquery/jquery-3.6.0.min.js" data-pagespeed-no-defer></script>

    @if (isset($property['imovel_fotos'][0]))
        <link rel="image_src"
            href="https://s3-sa-east-1.amazonaws.com/miranttebr/fotos/{{ $property['imovel_fotos'][0]['arquivo'] }}">
        <meta property="og:image"
            content="https://s3-sa-east-1.amazonaws.com/miranttebr/fotos/{{ $property['imovel_fotos'][0]['arquivo'] }}" />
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

    @if (count($property['imovel_fotos']) > 4)
        <style>
            .more-photos::after {
                content: '+ <?= count($property['imovel_fotos']) - 4 ?> fotos';
            }
        </style>
    @endif

@endsection

@section('content')
    <main>
        <div class="d-flex">
            <div class="container-lg property-images-container ms-0">
                <!-- <div class="row">
                <div class="col-12"> -->
                <section class="property-selected-galery d-lg-block d-none">
                    <div class="property-selected-imgs d-flex gap-3">
                        @if (isset($property['imovel_fotos'][0]))
                            <a href="#" class="gallery-photo">
                                <img src="https://s3-sa-east-1.amazonaws.com/miranttebr/fotos/{{ $property['imovel_fotos'][0]['arquivo'] }}"
                                    alt="" class="img-fluid property-main-img" data-slide="0">
                            </a>
                        @endif
                        <div class="d-flex flex-column">
                            @if (isset($property['imovel_fotos'][1]))
                                <a href="#" class="gallery-photo">
                                    <img src="https://s3-sa-east-1.amazonaws.com/miranttebr/fotos/{{ $property['imovel_fotos'][1]['arquivo'] }}"
                                        alt="" class="img-fluid property-img" data-slide="1">
                                </a>
                            @endif
                            @if (isset($property['imovel_fotos'][2]))
                                <a href="#" class="gallery-photo">
                                    <img src="https://s3-sa-east-1.amazonaws.com/miranttebr/fotos/{{ $property['imovel_fotos'][2]['arquivo'] }}"
                                        alt="" class="img-fluid property-img" data-slide="2">
                                </a>
                            @endif
                            @if (isset($property['imovel_fotos'][3]))
                                <a href="#" class="gallery-photo more-photos">
                                    <img src="https://s3-sa-east-1.amazonaws.com/miranttebr/fotos/{{ $property['imovel_fotos'][3]['arquivo'] }}"
                                        alt="" class="img-fluid property-img" data-slide="3">
                                </a>
                            @endif
                        </div>
                    </div>
                </section>

                <div class="property-selected-galery-slider white-dots d-lg-none d-block">
                    @if (isset($property['imovel_fotos'][0]))
                        <div class="property-selected-galery-slider-item d-flex justify-content-center">
                            <a href="#" class="gallery-photo">
                                <img src="https://s3-sa-east-1.amazonaws.com/miranttebr/fotos/{{ $property['imovel_fotos'][0]['arquivo'] }}"
                                    alt="" class="img-fluid property-main-img" data-slide="0">
                            </a>
                        </div>
                    @endif
                    @if (isset($property['imovel_fotos'][1]))
                        <div class="property-selected-galery-slider-item d-flex justify-content-center">
                            <a href="#" class="gallery-photo">
                                <img src="https://s3-sa-east-1.amazonaws.com/miranttebr/fotos/{{ $property['imovel_fotos'][1]['arquivo'] }}"
                                    alt="" class="img-fluid property-main-img" data-slide="1">
                            </a>
                        </div>
                    @endif
                    @if (isset($property['imovel_fotos'][2]))
                        <div class="property-selected-galery-slider-item d-flex justify-content-center">
                            <a href="#" class="gallery-photo">
                                <img src="https://s3-sa-east-1.amazonaws.com/miranttebr/fotos/{{ $property['imovel_fotos'][2]['arquivo'] }}"
                                    alt="" class="img-fluid property-main-img" data-slide="2">
                            </a>
                        </div>
                    @endif
                    @if (isset($property['imovel_fotos'][3]))
                        <div class="property-selected-galery-slider-item d-flex justify-content-center">
                            <a href="#" class="gallery-photo more-photos">
                                <img src="https://s3-sa-east-1.amazonaws.com/miranttebr/fotos/{{ $property['imovel_fotos'][3]['arquivo'] }}"
                                    alt="" class="img-fluid property-main-img" data-slide="3">
                            </a>
                        </div>
                    @endif
                </div>

                <section class="property-infos">

                    <!-- <nav class="breadcrumb-infos d-lg-block d-none" aria-label="breadcrumb">
                      <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">BREADCRUMB</li>
                      </ol>
                    </nav> -->

                    <div class="d-flex flex-xxl-row flex-column justify-content-between">
                        <div class="d-flex flex-fill flex-column">
                            <!-- <h1 class="property-selected-location">{{ $property['cidade_nome'] }}, {{ $property['bairro_nome'] }}</h1> -->
                            <!-- <h1 class="property-selected-location">{{ $property['categoria_tipo_imovel_nome'] }}em {{ $property['bairro_nome'] }} com {{ $property['area_util'] }}m²</h1> -->
                            <h1 class="property-selected-location">{{ $propertyTitle }}</h1>
                        </div>
                        <div class="share-property-group d-lg-flex d-none align-items-center">
                            <p>Compartilhe!</p>
                            <div class="d-flex gap-3 ms-3 mb-0">

                                <a href="https://api.whatsapp.com/send?text={{ $pageTitle }} | Mirantte Negócios Imobiliários - {{ $property->show_link }}"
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


                                <a href="http://www.facebook.com/share.php?u={{ $property->show_link }}" target="_blank"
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


                                <a href="https://twitter.com/intent/tweet?text={{ $pageTitle }}&url={{ $property->show_link }}"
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

                    <div class="publish-info d-flex flex-lg-row flex-column mt-xxl-0 mt-lg-3 mt-0">
                        <p>{{ $propertyAddress }}</p>
                        <p>Publicado {{ $property['publicado_em'] }}</p>
                    </div>

                    <div class="property-cta-buttons d-flex flex-lg-row flex-column">
                        @if ($property['youtubeurl'])
                            <a class="btn btn-main" href="#property-media" data-target-tab="#pills-video-tab">
                                <svg width="15" height="18" viewBox="0 0 15 18" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1.33337 1.59998L13.4667 8.79998L1.33337 16V1.59998Z" stroke="currentColor"
                                        stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                Ver vídeo do imóvel
                            </a>
                        @endif
                        @if ($property['tourvirtual'])
                            <a class="btn btn-main" href="#property-media" data-target-tab="#pills-tour-tab">
                                <svg width="16" height="16" viewBox="0 0 12 12" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M7.06299 7.06787H8.84159V8.84647" stroke="currentColor"
                                        stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M2.43848 8.4907H4.21708V6.7121" stroke="currentColor" stroke-miterlimit="10"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                    <path
                                        d="M8.84176 7.21011C8.59276 7.49469 8.34375 7.77926 8.05918 8.06384C5.56913 10.5539 2.61665 11.6922 1.47834 10.5539C0.340039 9.41558 1.44277 6.4631 3.96839 3.97305C6.49401 1.48301 9.41091 0.344704 10.5492 1.48301C11.0472 1.98102 11.1184 2.7636 10.8338 3.72405"
                                        stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                    <path
                                        d="M4.21716 8.31348C4.11045 8.24233 4.0393 8.13562 3.93259 8.0289C1.44254 5.53886 0.304238 2.58638 1.44254 1.44807C2.58085 0.309766 5.53333 1.4125 8.02337 3.93812C10.5134 6.46373 11.6517 9.38064 10.5134 10.5189C9.90869 11.1237 8.80596 11.0881 7.52537 10.5545"
                                        stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                                Ver visita virtual
                            </a>
                        @endif
                    </div>

                    <div
                        class="share-property-group d-lg-none d-flex align-items-center justify-content-lg-start justify-content-between">
                        <p>Compartilhe!</p>
                        <div class="d-flex gap-3 ms-3 mb-0">
                            <a href="https://api.whatsapp.com/send?text={{ $pageTitle }} | Mirantte Negócios Imobiliários - {{ $property->show_link }}"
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
                            <a href="http://www.facebook.com/share.php?u={{ $property->show_link }}" target="_blank"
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
                            <a href="https://twitter.com/intent/tweet?text={{ $pageTitle }}&url={{ $property->show_link }}"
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
                                    <h6 class="property-type">{{ $property['categoria_tipo_imovel_nome'] }}</h6>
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

                                {{-- <h5 class="property-price">R$ {{ $property['valor_venda'] }}</h5> --}}

                                @if ($promotion)
                                    <div class="d-flex flex-column" style="margin: 24px 0">
                                        <div class="d-flex align-items-center justify-content-start"
                                            style="margin-right: 20px;">
                                            <div class="d-flex">
                                                <span
                                                    style="font-weight: 400; font-size: 14px; color: #5F5C6B; margin-right: 8px;">De</span>
                                                <h6 class="imovel-card-price price"
                                                    style="margin-top: 0; text-decoration-line: line-through; color: #8C8A97;">
                                                    R$ {{ $property['valor_venda'] }}</h6>
                                            </div>
                                        </div>
                                        <div class="d-flex flex-column">
                                            <div class="d-flex align-items-baseline">
                                                <span
                                                    style="font-weight: 400; font-size: 14px; color: #5F5C6B; margin-right: 8px;">Por</span>
                                                <h5 class="property-price" style="margin: 0px; font-size: 24px">R$
                                                    {{ $valorFormatado }}</h5>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <h5 class="property-price">R$ {{ $property['valor_venda'] }}</h5>
                                @endif

                                <ul class="list-group list-group-flush">
                                    @if ($property['valor_condominio'] > 0)
                                        <li
                                            class="list-group-item d-flex flex-wrap justify-content-between align-items-center">
                                            <p class="list-group-item-key d-flex gap-1 align-items-center">
                                                Condomínio
                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="feather feather-info">
                                                    <circle cx="12" cy="12" r="10"></circle>
                                                    <line x1="12" y1="16" x2="12" y2="12">
                                                    </line>
                                                    <line x1="12" y1="8" x2="12.01" y2="8">
                                                    </line>
                                                </svg>
                                            </p>
                                            <p class="list-group-item-value">R${{ $property['valor_condominio'] }}/mês</p>
                                        </li>
                                    @endif
                                    <li
                                        class="list-group-item d-flex flex-wrap justify-content-between align-items-center">
                                        <p class="list-group-item-key d-flex gap-1 align-items-center">
                                            IPTU
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="feather feather-info">
                                                <circle cx="12" cy="12" r="10"></circle>
                                                <line x1="12" y1="16" x2="12" y2="12">
                                                </line>
                                                <line x1="12" y1="8" x2="12.01" y2="8">
                                                </line>
                                            </svg>
                                        </p>
                                        <p class="list-group-item-value">
                                            {{ $property['valor_iptu'] <= 1 ? 'Isento' : "R$" . $property['valor_iptu'] }}
                                        </p>
                                    </li>
                                </ul>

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

                                @if ($propertyIsInHighDemand)
                                    <div class="high-search-card">
                                        <svg width="28" height="28" viewBox="0 0 28 28" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path d="M14 23.3333V11.6667" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                            <path d="M21 23.3333V4.66667" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                            <path d="M7 23.3333V18.6667" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                        <p><strong>Este imóvel está com alta
                                                procura</strong><br>{{ $propertyRecentlyViewsCount }} visitas recentemente
                                        </p>
                                    </div>
                                @endif

                                <a data-bs-toggle="modal" href="#whatsappPropertyModal" role="button"
                                    class="broker-whatsapp">
                                    <svg width="22" height="22" viewBox="0 0 22 22" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M0.548309 21.4536L2.02508 16.0851C1.11402 14.5142 0.63492 12.7314 0.635469 10.9056C0.638209 5.19322 5.30644 0.545837 11.0436 0.545837C13.8278 0.546929 16.4404 1.62608 18.4055 3.58405C20.3702 5.54256 21.4523 8.14518 21.4512 10.9137C21.449 16.6261 16.7797 21.274 11.0436 21.274C11.0431 21.274 11.0436 21.274 11.0436 21.274H11.0392C9.29768 21.2735 7.58574 20.8384 6.06566 20.0125L0.548309 21.4536Z"
                                            fill="white" />
                                        <path
                                            d="M0.548504 21.7265C0.476146 21.7265 0.40598 21.6981 0.353903 21.6457C0.285382 21.5764 0.258522 21.4754 0.284286 21.3821L1.73091 16.1223C0.834102 14.536 0.36103 12.7347 0.362126 10.9061C0.364319 5.04257 5.15589 0.272919 11.0438 0.272919C13.8998 0.27401 16.5831 1.38154 18.5998 3.39137C20.6165 5.40174 21.7266 8.07314 21.7255 10.9137C21.7233 16.7767 16.9312 21.5469 11.0438 21.5469C9.29568 21.5464 7.5662 21.1168 6.03132 20.304L0.618122 21.7172C0.595099 21.7238 0.572076 21.7265 0.548504 21.7265Z"
                                            fill="currentColor" />
                                        <path
                                            d="M17.1623 4.82095C15.5287 3.19322 13.3574 2.29638 11.0463 2.29584C6.27503 2.29584 2.39453 6.15828 2.39233 10.9061C2.39179 12.5333 2.84896 14.1173 3.71507 15.4891L3.92119 15.8149L3.04685 18.9923L6.32108 18.1375L6.63738 18.3242C7.96505 19.1092 9.48787 19.524 11.0403 19.5245H11.0436C15.8116 19.5245 19.6921 15.6616 19.6937 10.9132C19.6943 8.61243 18.7958 6.44867 17.1623 4.82095Z"
                                            fill="white" />
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M8.44199 6.57477C8.24739 6.14355 8.04237 6.13481 7.85654 6.12717C7.7047 6.12062 7.53148 6.12117 7.35825 6.12117C7.18503 6.12117 6.90327 6.18612 6.66482 6.4454C6.42636 6.70468 5.7543 7.33077 5.7543 8.60479C5.7543 9.87881 6.6862 11.1102 6.81611 11.2827C6.94603 11.4552 8.61521 14.1534 11.2585 15.1916C13.455 16.054 13.9023 15.8826 14.3792 15.8395C14.8561 15.7964 15.918 15.2134 16.1345 14.6086C16.351 14.0038 16.351 13.4858 16.2863 13.3777C16.2211 13.2696 16.0479 13.2052 15.788 13.0753C15.5282 12.9454 14.2493 12.3193 14.0109 12.2331C13.7724 12.1468 13.5992 12.1037 13.4254 12.363C13.2522 12.6217 12.7539 13.2052 12.6021 13.3777C12.4502 13.5508 12.2984 13.5726 12.0385 13.4427C11.7787 13.3128 10.9411 13.0398 9.94727 12.1577C9.17435 11.4716 8.65249 10.6239 8.50064 10.3646C8.3488 10.1059 8.4842 9.9656 8.61466 9.83623C8.73142 9.71997 8.8745 9.53383 9.00496 9.38263C9.13488 9.23143 9.17818 9.12335 9.26479 8.95086C9.35141 8.77783 9.3081 8.62662 9.24287 8.49726C9.17873 8.36734 8.67332 7.08678 8.44199 6.57477Z"
                                            fill="currentColor" />
                                    </svg>
                                    Fale com o corretor
                                </a>

                                <a class="btn btn-main px-3 rounded-pill text-white w-100 openVisitModal" href="#">Solicitar visita</a>
                            </div>
                            <div class="tab-pane fade {{ $activePriceTab === 'rent' ? 'show active' : '' }}"
                                id="rent-mobile" role="tabpanel" aria-labelledby="rent-tab">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h6 class="property-type">{{ $property['categoria_tipo_imovel_nome'] }}</h6>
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

                                <h5 class="property-price">R$ {{ $property['valor_locacao'] }}</h5>

                                <ul class="list-group list-group-flush">
                                    @if ($property['valor_condominio'] > 0)
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            <p class="list-group-item-key d-flex gap-1 align-items-center">
                                                Condomínio
                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="feather feather-info">
                                                    <circle cx="12" cy="12" r="10"></circle>
                                                    <line x1="12" y1="16" x2="12" y2="12">
                                                    </line>
                                                    <line x1="12" y1="8" x2="12.01" y2="8">
                                                    </line>
                                                </svg>
                                            </p>
                                            <p class="list-group-item-value">R${{ $property['valor_condominio'] }}/mês</p>
                                        </li>
                                    @endif
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <p class="list-group-item-key d-flex gap-1 align-items-center">
                                            IPTU
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="feather feather-info">
                                                <circle cx="12" cy="12" r="10"></circle>
                                                <line x1="12" y1="16" x2="12" y2="12">
                                                </line>
                                                <line x1="12" y1="8" x2="12.01" y2="8">
                                                </line>
                                            </svg>
                                        </p>
                                        <p class="list-group-item-value">
                                            {{ $property['valor_iptu'] <= 1 ? 'Isento' : "R$" . $property['valor_iptu'] }}
                                        </p>
                                    </li>
                                </ul>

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

                                @if ($propertyIsInHighDemand)
                                    <div class="high-search-card">
                                        <svg width="28" height="28" viewBox="0 0 28 28" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path d="M14 23.3333V11.6667" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                            <path d="M21 23.3333V4.66667" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                            <path d="M7 23.3333V18.6667" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                        <p><strong>Este imóvel está com alta
                                                procura</strong><br>{{ $propertyRecentlyViewsCount }} visitas recentemente
                                        </p>
                                    </div>
                                @endif

                                <a data-bs-toggle="modal" href="#whatsappPropertyModal" role="button"
                                    class="broker-whatsapp">
                                    <svg width="22" height="22" viewBox="0 0 22 22" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M0.548309 21.4536L2.02508 16.0851C1.11402 14.5142 0.63492 12.7314 0.635469 10.9056C0.638209 5.19322 5.30644 0.545837 11.0436 0.545837C13.8278 0.546929 16.4404 1.62608 18.4055 3.58405C20.3702 5.54256 21.4523 8.14518 21.4512 10.9137C21.449 16.6261 16.7797 21.274 11.0436 21.274C11.0431 21.274 11.0436 21.274 11.0436 21.274H11.0392C9.29768 21.2735 7.58574 20.8384 6.06566 20.0125L0.548309 21.4536Z"
                                            fill="white" />
                                        <path
                                            d="M0.548504 21.7265C0.476146 21.7265 0.40598 21.6981 0.353903 21.6457C0.285382 21.5764 0.258522 21.4754 0.284286 21.3821L1.73091 16.1223C0.834102 14.536 0.36103 12.7347 0.362126 10.9061C0.364319 5.04257 5.15589 0.272919 11.0438 0.272919C13.8998 0.27401 16.5831 1.38154 18.5998 3.39137C20.6165 5.40174 21.7266 8.07314 21.7255 10.9137C21.7233 16.7767 16.9312 21.5469 11.0438 21.5469C9.29568 21.5464 7.5662 21.1168 6.03132 20.304L0.618122 21.7172C0.595099 21.7238 0.572076 21.7265 0.548504 21.7265Z"
                                            fill="currentColor" />
                                        <path
                                            d="M17.1623 4.82095C15.5287 3.19322 13.3574 2.29638 11.0463 2.29584C6.27503 2.29584 2.39453 6.15828 2.39233 10.9061C2.39179 12.5333 2.84896 14.1173 3.71507 15.4891L3.92119 15.8149L3.04685 18.9923L6.32108 18.1375L6.63738 18.3242C7.96505 19.1092 9.48787 19.524 11.0403 19.5245H11.0436C15.8116 19.5245 19.6921 15.6616 19.6937 10.9132C19.6943 8.61243 18.7958 6.44867 17.1623 4.82095Z"
                                            fill="white" />
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M8.44199 6.57477C8.24739 6.14355 8.04237 6.13481 7.85654 6.12717C7.7047 6.12062 7.53148 6.12117 7.35825 6.12117C7.18503 6.12117 6.90327 6.18612 6.66482 6.4454C6.42636 6.70468 5.7543 7.33077 5.7543 8.60479C5.7543 9.87881 6.6862 11.1102 6.81611 11.2827C6.94603 11.4552 8.61521 14.1534 11.2585 15.1916C13.455 16.054 13.9023 15.8826 14.3792 15.8395C14.8561 15.7964 15.918 15.2134 16.1345 14.6086C16.351 14.0038 16.351 13.4858 16.2863 13.3777C16.2211 13.2696 16.0479 13.2052 15.788 13.0753C15.5282 12.9454 14.2493 12.3193 14.0109 12.2331C13.7724 12.1468 13.5992 12.1037 13.4254 12.363C13.2522 12.6217 12.7539 13.2052 12.6021 13.3777C12.4502 13.5508 12.2984 13.5726 12.0385 13.4427C11.7787 13.3128 10.9411 13.0398 9.94727 12.1577C9.17435 11.4716 8.65249 10.6239 8.50064 10.3646C8.3488 10.1059 8.4842 9.9656 8.61466 9.83623C8.73142 9.71997 8.8745 9.53383 9.00496 9.38263C9.13488 9.23143 9.17818 9.12335 9.26479 8.95086C9.35141 8.77783 9.3081 8.62662 9.24287 8.49726C9.17873 8.36734 8.67332 7.08678 8.44199 6.57477Z"
                                            fill="currentColor" />
                                    </svg>
                                    Fale com o corretor
                                </a>

                                <a class="btn btn-main px-3 rounded-pill text-white w-100 openVisitModal" href="#">Solicitar visita</a>
                                {{-- <a class="btn btn-main px-3 rounded-pill text-white w-100" href="#"
                                    onclick="openWidgetModal()">Solicitar visita</a> --}}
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
                                                <path d="M9.61523 2.5769H13.3075" stroke="currentColor"
                                                    stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round"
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
                            @if ($property['vagas'])
                                <div class="property-features-item">
                                    <div class="property-features-card">
                                        <svg width="37" height="33" viewBox="0 0 17 17" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M14.6104 13.6562H2.92285C2.33848 13.6562 1.86035 13.1219 1.86035 12.4688V10.0938C1.86035 8.7875 2.8166 7.71875 3.98535 7.71875H13.5479C14.7166 7.71875 15.6729 8.7875 15.6729 10.0938V12.4688C15.6729 13.1219 15.1947 13.6562 14.6104 13.6562Z"
                                                stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                            <path
                                                d="M14.0791 7.71875H3.4541L4.5166 4.9875C4.83535 4.15625 5.5791 3.5625 6.4291 3.5625H11.051C11.901 3.5625 12.6447 4.15625 13.0166 4.9875L14.0791 7.71875Z"
                                                stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                            <path
                                                d="M5.5791 13.6562H2.3916V14.8438C2.3916 15.4969 2.86973 16.0312 3.4541 16.0312H4.5166C5.10098 16.0312 5.5791 15.4969 5.5791 14.8438V13.6562Z"
                                                stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                            <path
                                                d="M15.1416 13.6562H11.9541V14.8438C11.9541 15.4969 12.4322 16.0312 13.0166 16.0312H14.0791C14.6635 16.0312 15.1416 15.4969 15.1416 14.8438V13.6562Z"
                                                stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                            <path d="M1.86035 7.125H3.6666" stroke="currentColor" stroke-miterlimit="10"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                            <path d="M14.0791 7.125H15.6729" stroke="currentColor" stroke-miterlimit="10"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                            <path
                                                d="M11.4229 13.6562H6.11035L6.8541 11.9344C7.01348 11.5188 7.38535 11.2812 7.81035 11.2812H9.66973C10.0947 11.2812 10.4666 11.5188 10.626 11.9344L11.4229 13.6562Z"
                                                stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                            <path d="M3.4541 10.6875H5.04785" stroke="currentColor"
                                                stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                            <path d="M12.4854 10.6875H14.0791" stroke="currentColor"
                                                stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                        <p>{{ $property['vagas'] }} vagas</p>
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
                                            <p>{{ $property['categoria_tipo_imovel_nome'] === 'TERRENO'
                                                    ? $property['area_terreno']
                                                    : $property['area_util'] }}m²
                                            </p>
                                        </div>
                                    </div>
                                @endif
                            @endif

                            @if ($property['ACEITA_PERMUTA'])
                                <div class="property-features-item">
                                    <div class="property-features-card">
                                        <svg width="33" height="32" viewBox="0 0 33 32" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M8.79165 31H4.16665C3.3489 31 2.56464 30.6839 1.9864 30.1213C1.40816 29.5587 1.08331 28.7956 1.08331 28V17.5C1.08331 16.7044 1.40816 15.9413 1.9864 15.3787C2.56464 14.8161 3.3489 14.5 4.16665 14.5H8.79165M19.5833 11.5V5.5C19.5833 4.30653 19.096 3.16193 18.2287 2.31802C17.3613 1.47411 16.1849 1 14.9583 1L8.79165 14.5V31H26.1816C26.9252 31.0082 27.6468 30.7546 28.2134 30.286C28.78 29.8174 29.1535 29.1654 29.265 28.45L31.3925 14.95C31.4596 14.52 31.4297 14.081 31.3051 13.6634C31.1805 13.2457 30.9641 12.8594 30.6708 12.5313C30.3775 12.2031 30.0144 11.9409 29.6066 11.7628C29.1988 11.5848 28.7561 11.4951 28.3091 11.5H19.5833Z"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                        </svg>
                                        <p>Aceita permuta</p>
                                    </div>
                                </div>
                            @endif

                            @if (in_array('Aceita Pet', $attributes))
                                <div class="property-features-item">
                                    <div class="property-features-card">
                                        <svg width="33" height="33" viewBox="0 0 33 33" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                d="M7.70007 24.42C7.70007 27.093 9.86707 29.26 12.5401 29.26C14.4924 29.26 15.1796 27.9539 16.9401 27.9539C18.7005 27.9539 19.3878 29.26 21.3401 29.26C24.0131 29.26 26.1801 27.093 26.1801 24.42C26.1801 22.2028 24.6894 20.3339 22.6552 19.7608C22.6583 19.7009 22.6601 19.6405 22.6601 19.58C22.6601 16.907 20.4852 14.74 16.9401 14.74C13.395 14.74 11.2201 16.907 11.2201 19.58C11.2201 19.6405 11.2218 19.7009 11.2249 19.7608C9.19079 20.3339 7.70007 22.2028 7.70007 24.42Z"
                                                stroke="black" stroke-width="2" stroke-miterlimit="10"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                d="M13.8155 11.9176C16.6565 10.6439 16.2639 9.03689 15.4267 7.0086C14.5894 4.98031 12.3767 3.48464 10.6499 4.16752C9.57663 4.59201 9.29734 5.36091 9.17282 6.6698C9.0483 7.97869 8.8558 8.71393 9.17282 9.48151C10.01 11.5098 10.9751 13.1911 13.8155 11.9176Z"
                                                stroke="black" stroke-width="2" stroke-miterlimit="10"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                d="M21.2245 11.9176C18.3835 10.6439 18.7761 9.03689 19.6133 7.0086C20.4507 4.98031 22.6634 3.48464 24.3901 4.16752C25.4634 4.59201 25.7426 5.36091 25.8672 6.6698C25.9917 7.97869 26.1842 8.71393 25.8672 9.48151C25.03 11.5098 24.065 13.1911 21.2245 11.9176Z"
                                                stroke="black" stroke-width="2" stroke-miterlimit="10"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                            <path
                                                d="M8.2943 17.2943C9.34529 16.2433 8.99041 14.1844 7.50164 12.6956C6.01287 11.2069 3.95398 10.852 2.90299 11.903C1.852 12.954 2.20689 15.0129 3.69566 16.5016C5.18443 17.9904 7.24331 18.3453 8.2943 17.2943Z"
                                                stroke="black" stroke-width="2" stroke-miterlimit="10"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                d="M25.5151 18.0438C26.4929 19.0932 28.5319 18.8588 30.0699 17.5202C31.608 16.1815 32.0621 14.2457 31.0848 13.1963C30.1074 12.1469 28.068 12.3813 26.53 13.72C24.9923 15.0584 24.5378 16.9943 25.5151 18.0438Z"
                                                stroke="black" stroke-width="2" stroke-miterlimit="10"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>

                                        <p>Aceita Pet</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="description-box gray-light-box">
                        <h5>Descrição</h5>
                        <p style="white-space: pre-line;">
                            {{ $property['descricao_completa'] }}
                        </p>
                        @if (isset($property->atributos) && count($property->atributos) > 0)
                            <h5>Mais Detalhes</h5>
                            <p>
                                @foreach ($property->atributos as $atributo)
                                    <span class="property-attributes">
                                        <img src="{{ asset('images/red-check.svg') }}" alt="Red Check">
                                        {{ $atributo->nome }}
                                    </span>
                                @endforeach
                            </p>
                        @endif
                        <h5>Estabelecimentos próximos</h5>
                        <div class="proximities d-flex flex-wrap gap-1">
                            @forelse ($property['proximidades'] as $proximity)
                                <span class="badge rounded-pill bg-main-dark">{{ $proximity }}</span>
                            @empty
                                <p>Nenhum registro de estabelecimento próximo.</p>
                            @endforelse
                        </div>
                    </div>

                    @if (
                        (isset($property['google_maps_iframe_src']) && $property['google_maps_iframe_src']) ||
                            $property['tourvirtual'] ||
                            $property['youtubeurl']
                    )
                        <div class="mapa-box gray-light-box" id="property-media">
                            <ul class="nav nav-pills mb-3" id="map-box-tab" role="tablist">
                                @if (isset($property['google_maps_iframe_src']) && $property['google_maps_iframe_src'])
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="pills-map-tab" data-bs-toggle="pill"
                                            data-bs-target="#pills-map" type="button" role="tab"
                                            aria-controls="pills-map" aria-selected="true">
                                            <svg width="11" height="13" viewBox="0 0 11 13" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M10.375 5.41663C10.375 9.20829 5.5 12.4583 5.5 12.4583C5.5 12.4583 0.625 9.20829 0.625 5.41663C0.625 4.1237 1.13861 2.88372 2.05285 1.96948C2.96709 1.05524 4.20707 0.541626 5.5 0.541626C6.79293 0.541626 8.03291 1.05524 8.94715 1.96948C9.86139 2.88372 10.375 4.1237 10.375 5.41663Z"
                                                    stroke="currentColor" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                                <path
                                                    d="M5.5 7.04163C6.39746 7.04163 7.125 6.31409 7.125 5.41663C7.125 4.51916 6.39746 3.79163 5.5 3.79163C4.60254 3.79163 3.875 4.51916 3.875 5.41663C3.875 6.31409 4.60254 7.04163 5.5 7.04163Z"
                                                    stroke="currentColor" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>
                                            Mapa
                                        </button>
                                    </li>
                                @endif
                                @if ($property['tourvirtual'])
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="pills-tour-tab" data-bs-toggle="pill"
                                            data-bs-target="#pills-tour" type="button" role="tab"
                                            aria-controls="pills-tour" aria-selected="false">
                                            <svg width="12" height="12" viewBox="0 0 12 12" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M7.06299 7.06787H8.84159V8.84647" stroke="currentColor"
                                                    stroke-miterlimit="10" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                                <path d="M2.43848 8.4907H4.21708V6.7121" stroke="currentColor"
                                                    stroke-miterlimit="10" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                                <path
                                                    d="M8.84176 7.21011C8.59276 7.49469 8.34375 7.77926 8.05918 8.06384C5.56913 10.5539 2.61665 11.6922 1.47834 10.5539C0.340039 9.41558 1.44277 6.4631 3.96839 3.97305C6.49401 1.48301 9.41091 0.344704 10.5492 1.48301C11.0472 1.98102 11.1184 2.7636 10.8338 3.72405"
                                                    stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                                <path
                                                    d="M4.21716 8.31348C4.11045 8.24233 4.0393 8.13562 3.93259 8.0289C1.44254 5.53886 0.304238 2.58638 1.44254 1.44807C2.58085 0.309766 5.53333 1.4125 8.02337 3.93812C10.5134 6.46373 11.6517 9.38064 10.5134 10.5189C9.90869 11.1237 8.80596 11.0881 7.52537 10.5545"
                                                    stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>
                                            Tour virtual
                                        </button>
                                    </li>
                                @endif
                                @if ($property['youtubeurl'])
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="pills-video-tab" data-bs-toggle="pill"
                                            data-bs-target="#pills-video" type="button" role="tab"
                                            aria-controls="pills-video" aria-selected="false">
                                            <svg width="12" height="12" viewBox="0 0 15 18" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1.33337 1.59998L13.4667 8.79998L1.33337 16V1.59998Z"
                                                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>
                                            Vídeo do imóvel
                                        </button>
                                    </li>
                                @endif
                            </ul>

                            <select class="mapa-box-mobile-nav selectpicker no-mobile-style d-lg-none"
                                id="mapa-box-mobile-nav" data-width="100%" data-mobile="false">
                                @if (isset($property['google_maps_iframe_src']) && $property['google_maps_iframe_src'])
                                    <option value="#pills-map-tab">Mapa</option>
                                @endif
                                @if ($property['tourvirtual'])
                                    <option value="#pills-tour-tab">Tour virtual</option>
                                @endif
                                @if ($property['youtubeurl'])
                                    <option value="#pills-video-tab">Vídeo do imóvel</option>
                                @endif
                            </select>

                            <div class="tab-content" id="map-box-tabContent">
                                @if (isset($property['google_maps_iframe_src']) && $property['google_maps_iframe_src'])
                                    <div class="tab-pane fade" id="pills-map" role="tabpanel"
                                        aria-labelledby="pills-map-tab">
                                        <div class="position-relative">
                                            <iframe src="{{ $property['google_maps_iframe_src'] }}"></iframe>
                                        </div>
                                    </div>
                                @endif
                                @if ($property['tourvirtual'])
                                    <div class="tab-pane fade" id="pills-tour" role="tabpanel"
                                        aria-labelledby="pills-tour-tab">
                                        <div class="position-relative">
                                            <iframe class="embed-responsive-item" src="{{ $property['tourvirtual'] }}"
                                                allowfullscreen></iframe>
                                        </div>
                                    </div>
                                @endif
                                @if ($property['youtubeurl'])
                                    @if(!empty($property['youtube_video_id']))
                                        <div class="tab-pane fade" id="pills-video" role="tabpanel"
                                            aria-labelledby="pills-video-tab">
                                            <div class="position-relative">
                                                <iframe
                                                    src="https://www.youtube.com/embed/{{ $property['youtube_video_id'] }}"
                                                    title="YouTube video player" frameborder="0"
                                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                    allowfullscreen></iframe>
                                            </div>
                                        </div>
                                    @endif
                                @endif
                            </div>
                        </div>
                    @endif

                    <div class="contact-box">
                        <h3>Quero mais informações deste imóvel!</h3>
                        <p>Preencha as informações abaixo.</p>

                        <div class="alert alert-success alert-message d-none mt-4"></div>

                        <form method="POST" action="{{ route('site.properties.send-contact') }}"
                            class="contact-form row g-3 form-ajax" id="form-imovel-selecionado" autocomplete="off">

                            <input type="hidden" name="corretor_id" value="{{ $brokerId }}">
                            <input type="hidden" name="imovel_id" value="{{ $property['id'] }}">
                            <input type="hidden" name="finalidade_id" id="form-imovel-selecionado-finalidade-id">

                            <div class="col-xl-4">
                                <input type="text" name="name" class="form-control" placeholder="Insira seu nome"
                                    aria-label="Insira seu nome">
                            </div>
                            <div class="col-xl-4">
                                <input type="email" name="email" class="form-control" placeholder="Insira seu email"
                                    aria-label="Insira seu email">
                            </div>
                            <div class="col-xl-4">
                                <input type="tel" name="phone" class="form-control phone"
                                    placeholder="Insira seu telefone" aria-label="Insira seu telefone">
                            </div>
                            <div class="col-12">
                                <textarea name="message" class="form-control" aria-label="Descrição" placeholder="Insira sua mensagem">Olá, tenho interesse no imóvel COD {{ $property['id'] }}</textarea>
                            </div>

                            <div class="d-flex flex-lg-row flex-column gap-2 justify-content-end contact-form-btn-group">
                                <button type="button" class="btn btn-white rounded-pill"
                                    id="send-contact-whatsapp-button"
                                    data-whatsapp-link="https://api.whatsapp.com/send?phone=55{{ $whatsapp['original'] }}&text=">
                                    <svg width="30" height="30" viewBox="0 0 31 31" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M0.750244 29.4772L2.77074 22.101C1.52424 19.9425 0.868744 17.493 0.869494 14.9842C0.873244 7.1355 7.26024 0.75 15.1097 0.75C18.919 0.7515 22.4935 2.23425 25.1822 4.9245C27.8702 7.6155 29.3507 11.1915 29.3492 14.9955C29.3462 22.8442 22.9577 29.2305 15.1097 29.2305C15.109 29.2305 15.1097 29.2305 15.1097 29.2305H15.1037C12.721 29.2297 10.3787 28.632 8.29899 27.4972L0.750244 29.4772Z"
                                            fill="white" />
                                        <path
                                            d="M0.750283 29.8523C0.651283 29.8523 0.555283 29.8133 0.484033 29.7413C0.390283 29.646 0.353533 29.5073 0.388783 29.379L2.36803 22.152C1.14103 19.9725 0.493782 17.4975 0.495282 14.985C0.498282 6.9285 7.05403 0.375 15.1098 0.375C19.0173 0.3765 22.6885 1.89825 25.4478 4.65975C28.207 7.422 29.7258 11.0925 29.7243 14.9955C29.7213 23.0513 23.1648 29.6055 15.1098 29.6055C12.718 29.6048 10.3518 29.0145 8.25178 27.8978L0.845532 29.8395C0.814032 29.8485 0.782533 29.8523 0.750283 29.8523Z"
                                            fill="white" />
                                        <path
                                            d="M23.4813 6.62404C21.2463 4.38754 18.2756 3.15529 15.1136 3.15454C8.58557 3.15454 3.27632 8.46154 3.27332 14.985C3.27257 17.2208 3.89807 19.3973 5.08307 21.282L5.36507 21.7298L4.16882 26.0955L8.64857 24.921L9.08132 25.1775C10.8978 26.256 12.9813 26.826 15.1053 26.8268H15.1098C21.6333 26.8268 26.9426 21.519 26.9448 14.9948C26.9456 11.8335 25.7163 8.86054 23.4813 6.62404Z"
                                            fill="#40C351" />
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M11.5503 9.03379C11.284 8.44129 11.0035 8.42929 10.7493 8.41879C10.5415 8.40979 10.3045 8.41054 10.0675 8.41054C9.83055 8.41054 9.44505 8.49979 9.1188 8.85604C8.79255 9.21229 7.87305 10.0725 7.87305 11.823C7.87305 13.5735 9.14805 15.2655 9.3258 15.5025C9.50355 15.7395 11.7873 19.4468 15.4038 20.8733C18.409 22.0583 19.021 21.8228 19.6735 21.7635C20.326 21.7043 21.7788 20.9033 22.075 20.0723C22.3713 19.2413 22.3713 18.5295 22.2828 18.381C22.1935 18.2325 21.9565 18.144 21.601 17.9655C21.2455 17.787 19.4958 16.9268 19.1695 16.8083C18.8433 16.6898 18.6063 16.6305 18.3685 16.9868C18.1315 17.3423 17.4498 18.144 17.242 18.381C17.0343 18.6188 16.8265 18.6488 16.471 18.4703C16.1155 18.2918 14.9695 17.9168 13.6098 16.7048C12.5523 15.762 11.8383 14.5973 11.6305 14.241C11.4228 13.8855 11.608 13.6928 11.7865 13.515C11.9463 13.3553 12.142 13.0995 12.3205 12.8918C12.4983 12.684 12.5575 12.5355 12.676 12.2985C12.7945 12.0608 12.7353 11.853 12.646 11.6753C12.5583 11.4968 11.8668 9.73729 11.5503 9.03379Z"
                                            fill="white" />
                                    </svg>
                                    Chamar no WhatsApp
                                </button>
                                <button type="button" class="btn btn-white rounded-pill" id="send-contact-button">
                                    Enviar contato
                                </button>
                            </div>
                        </form>
                    </div>

                    @if ($property['ACEITA_PERMUTA'] && $property['permuta_descricao'] && trim($property['permuta_descricao']) !== '')
                        <div class="exchange-box gray-light-box">
                            <h5>Permuta</h5>
                            <p>
                                {{ $property['permuta_descricao'] }}
                            </p>
                        </div>
                    @endif

                    <div class="credit-box">
                        <div class="row">
                            <div class="col-lg-5 pe-lg-5">
                                <h5>Simule seu crédito</h5>
                                <p>Clique no botão e faça a simulação do seu crédito imobiliário com as melhores taxas do
                                    mercado!</p>
                                <a class="btn btn-main rounded-pill"
                                    href="https://simulador.credihome.com.br/mirantte?product=home_equity"
                                    target="_blank" rel="noopener noreferrer">Fazer simulação</a>
                            </div>
                        </div>
                    </div>

                </section>
                <!-- </div>
              </div> -->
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
                                    Comprar
                                </button>
                            </li>
                        @endif
                        @if ($property['finalidade_id'] != 1 && $property['valor_locacao'] > 0)
                            <li class="nav-item" role="presentation">
                                <button
                                    class="nav-link finality-tab-desktop-button {{ $activePriceTab === 'rent' ? 'active' : '' }}"
                                    id="rent-tab" data-bs-toggle="tab" data-bs-target="#rent" type="button"
                                    role="tab" aria-controls="rent" aria-selected="false" data-finality-id="2">
                                    Alugar
                                </button>
                            </li>
                        @endif
                    </ul>
                    <div class="tab-content" id="overviewPropertyTabContent">
                        <div class="tab-pane fade {{ $activePriceTab === 'buy' ? 'show active' : '' }}" id="buy"
                            role="tabpanel" aria-labelledby="buy-tab">
                            <div class="d-flex justify-content-between align-items-center">
                                <h6 class="property-type">{{ $property['categoria_tipo_imovel_nome'] }}</h6>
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

                            @if ($promotion)
                                <div class="d-flex flex-column" style="margin: 24px 0">
                                    <div class="d-flex align-items-center justify-content-start"
                                        style="margin-right: 20px;">
                                        <div class="d-flex">
                                            <span
                                                style="font-weight: 400; font-size: 14px; color: #5F5C6B; margin-right: 8px;">De</span>
                                            <h6 class="imovel-card-price price"
                                                style="margin-top: 0; text-decoration-line: line-through; color: #8C8A97;">
                                                R$ {{ $property['valor_venda'] }}</h6>
                                        </div>
                                    </div>
                                    <div class="d-flex flex-column">
                                        <div class="d-flex align-items-baseline">
                                            <span
                                                style="font-weight: 400; font-size: 14px; color: #5F5C6B; margin-right: 8px;">Por</span>
                                            <h5 class="property-price" style="margin: 0px; font-size: 24px">R$
                                                {{ $valorFormatado }}</h5>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <h5 class="property-price">R$ {{ $property['valor_venda'] }}</h5>
                            @endif


                            <ul class="list-group list-group-flush">
                                @if ($property['valor_condominio'] > 0)
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <p class="list-group-item-key d-flex gap-1 align-items-center">
                                            Condomínio
                                            <svg data-bs-toggle="tooltip" data-bs-placement="right"
                                                title="Valores sujeitos à alteração, solicite a confirmação antes da contratação"
                                                xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="feather feather-info">
                                                <circle cx="12" cy="12" r="10"></circle>
                                                <line x1="12" y1="16" x2="12" y2="12">
                                                </line>
                                                <line x1="12" y1="8" x2="12.01" y2="8">
                                                </line>
                                            </svg>
                                        </p>
                                        <p class="list-group-item-value">R${{ $property['valor_condominio'] }}/mês</p>
                                    </li>
                                @endif
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <p class="list-group-item-key d-flex gap-1 align-items-center">
                                        IPTU
                                        <svg data-bs-toggle="tooltip" data-bs-placement="right"
                                            title="Valores sujeitos à alteração, solicite a confirmação antes da contratação"
                                            xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                            class="feather feather-info">
                                            <circle cx="12" cy="12" r="10"></circle>
                                            <line x1="12" y1="16" x2="12" y2="12">
                                            </line>
                                            <line x1="12" y1="8" x2="12.01" y2="8">
                                            </line>
                                        </svg>
                                    </p>
                                    <p class="list-group-item-value">
                                        {{ $property['valor_iptu'] <= 1 ? 'Isento' : "R$" . $property['valor_iptu'] }}</p>
                                </li>
                            </ul>

                            @if ($propertyIsInHighDemand)
                                <div class="high-search-card">
                                    <svg width="28" height="28" viewBox="0 0 28 28" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path d="M14 23.3333V11.6667" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M21 23.3333V4.66667" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M7 23.3333V18.6667" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    <p><strong>Este imóvel está com alta
                                            procura</strong><br>{{ $propertyRecentlyViewsCount }} visitas recentemente</p>
                                </div>
                            @endif

                            <!-- <a
                      data-bs-toggle="modal"
                      href="#whatsappUnitModal"
                      role="button"
                      class="broker-whatsapp">WhatsApp do corretor {{ $whatsapp['formatted'] }}
                    </a> -->

                            <a data-bs-toggle="modal" href="#whatsappPropertyModal" role="button"
                                class="broker-whatsapp">
                                <svg width="22" height="22" viewBox="0 0 22 22" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M0.548309 21.4536L2.02508 16.0851C1.11402 14.5142 0.63492 12.7314 0.635469 10.9056C0.638209 5.19322 5.30644 0.545837 11.0436 0.545837C13.8278 0.546929 16.4404 1.62608 18.4055 3.58405C20.3702 5.54256 21.4523 8.14518 21.4512 10.9137C21.449 16.6261 16.7797 21.274 11.0436 21.274C11.0431 21.274 11.0436 21.274 11.0436 21.274H11.0392C9.29768 21.2735 7.58574 20.8384 6.06566 20.0125L0.548309 21.4536Z"
                                        fill="white" />
                                    <path
                                        d="M0.548504 21.7265C0.476146 21.7265 0.40598 21.6981 0.353903 21.6457C0.285382 21.5764 0.258522 21.4754 0.284286 21.3821L1.73091 16.1223C0.834102 14.536 0.36103 12.7347 0.362126 10.9061C0.364319 5.04257 5.15589 0.272919 11.0438 0.272919C13.8998 0.27401 16.5831 1.38154 18.5998 3.39137C20.6165 5.40174 21.7266 8.07314 21.7255 10.9137C21.7233 16.7767 16.9312 21.5469 11.0438 21.5469C9.29568 21.5464 7.5662 21.1168 6.03132 20.304L0.618122 21.7172C0.595099 21.7238 0.572076 21.7265 0.548504 21.7265Z"
                                        fill="currentColor" />
                                    <path
                                        d="M17.1623 4.82095C15.5287 3.19322 13.3574 2.29638 11.0463 2.29584C6.27503 2.29584 2.39453 6.15828 2.39233 10.9061C2.39179 12.5333 2.84896 14.1173 3.71507 15.4891L3.92119 15.8149L3.04685 18.9923L6.32108 18.1375L6.63738 18.3242C7.96505 19.1092 9.48787 19.524 11.0403 19.5245H11.0436C15.8116 19.5245 19.6921 15.6616 19.6937 10.9132C19.6943 8.61243 18.7958 6.44867 17.1623 4.82095Z"
                                        fill="white" />
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M8.44199 6.57477C8.24739 6.14355 8.04237 6.13481 7.85654 6.12717C7.7047 6.12062 7.53148 6.12117 7.35825 6.12117C7.18503 6.12117 6.90327 6.18612 6.66482 6.4454C6.42636 6.70468 5.7543 7.33077 5.7543 8.60479C5.7543 9.87881 6.6862 11.1102 6.81611 11.2827C6.94603 11.4552 8.61521 14.1534 11.2585 15.1916C13.455 16.054 13.9023 15.8826 14.3792 15.8395C14.8561 15.7964 15.918 15.2134 16.1345 14.6086C16.351 14.0038 16.351 13.4858 16.2863 13.3777C16.2211 13.2696 16.0479 13.2052 15.788 13.0753C15.5282 12.9454 14.2493 12.3193 14.0109 12.2331C13.7724 12.1468 13.5992 12.1037 13.4254 12.363C13.2522 12.6217 12.7539 13.2052 12.6021 13.3777C12.4502 13.5508 12.2984 13.5726 12.0385 13.4427C11.7787 13.3128 10.9411 13.0398 9.94727 12.1577C9.17435 11.4716 8.65249 10.6239 8.50064 10.3646C8.3488 10.1059 8.4842 9.9656 8.61466 9.83623C8.73142 9.71997 8.8745 9.53383 9.00496 9.38263C9.13488 9.23143 9.17818 9.12335 9.26479 8.95086C9.35141 8.77783 9.3081 8.62662 9.24287 8.49726C9.17873 8.36734 8.67332 7.08678 8.44199 6.57477Z"
                                        fill="currentColor" />
                                </svg>
                                Fale com o corretor
                            </a>

                            <a class="btn btn-main px-3 rounded-pill text-white w-100 openVisitModal" href="#">Solicitar visita</a>
                        </div>
                        <div class="tab-pane fade {{ $activePriceTab === 'rent' ? 'show active' : '' }}" id="rent"
                            role="tabpanel" aria-labelledby="rent-tab">
                            <div class="d-flex justify-content-between align-items-center">
                                <h6 class="property-type">{{ $property['categoria_tipo_imovel_nome'] }}</h6>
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

                            <h5 class="property-price">R$ {{ $property['valor_locacao'] }}</h5>

                            <ul class="list-group list-group-flush">
                                @if ($property['valor_condominio'] > 0)
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <p class="list-group-item-key d-flex gap-1 align-items-center">
                                            Condomínio
                                            <svg data-bs-toggle="tooltip" data-bs-placement="right"
                                                title="Valores sujeitos à alteração, solicite a confirmação antes da contratação"
                                                xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="feather feather-info">
                                                <circle cx="12" cy="12" r="10"></circle>
                                                <line x1="12" y1="16" x2="12" y2="12">
                                                </line>
                                                <line x1="12" y1="8" x2="12.01" y2="8">
                                                </line>
                                            </svg>
                                        </p>
                                        <p class="list-group-item-value">R${{ $property['valor_condominio'] }}/mês</p>
                                    </li>
                                @endif
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <p class="list-group-item-key d-flex gap-1 align-items-center">
                                        IPTU
                                        <svg data-bs-toggle="tooltip" data-bs-placement="right"
                                            title="Valores sujeitos à alteração, solicite a confirmação antes da contratação"
                                            xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                            class="feather feather-info">
                                            <circle cx="12" cy="12" r="10"></circle>
                                            <line x1="12" y1="16" x2="12" y2="12">
                                            </line>
                                            <line x1="12" y1="8" x2="12.01" y2="8">
                                            </line>
                                        </svg>
                                    </p>
                                    <p class="list-group-item-value">
                                        {{ $property['valor_iptu'] <= 1 ? 'Isento' : "R$" . $property['valor_iptu'] }}</p>
                                </li>
                            </ul>

                            @if ($propertyIsInHighDemand)
                                <div class="high-search-card">
                                    <svg width="28" height="28" viewBox="0 0 28 28" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path d="M14 23.3333V11.6667" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M21 23.3333V4.66667" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M7 23.3333V18.6667" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    <p><strong>Este imóvel está com alta
                                            procura</strong><br>{{ $propertyRecentlyViewsCount }} visitas recentemente</p>
                                </div>
                            @endif

                            <a data-bs-toggle="modal" href="#whatsappPropertyModal" role="button"
                                class="broker-whatsapp">
                                <svg width="22" height="22" viewBox="0 0 22 22" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M0.548309 21.4536L2.02508 16.0851C1.11402 14.5142 0.63492 12.7314 0.635469 10.9056C0.638209 5.19322 5.30644 0.545837 11.0436 0.545837C13.8278 0.546929 16.4404 1.62608 18.4055 3.58405C20.3702 5.54256 21.4523 8.14518 21.4512 10.9137C21.449 16.6261 16.7797 21.274 11.0436 21.274C11.0431 21.274 11.0436 21.274 11.0436 21.274H11.0392C9.29768 21.2735 7.58574 20.8384 6.06566 20.0125L0.548309 21.4536Z"
                                        fill="white" />
                                    <path
                                        d="M0.548504 21.7265C0.476146 21.7265 0.40598 21.6981 0.353903 21.6457C0.285382 21.5764 0.258522 21.4754 0.284286 21.3821L1.73091 16.1223C0.834102 14.536 0.36103 12.7347 0.362126 10.9061C0.364319 5.04257 5.15589 0.272919 11.0438 0.272919C13.8998 0.27401 16.5831 1.38154 18.5998 3.39137C20.6165 5.40174 21.7266 8.07314 21.7255 10.9137C21.7233 16.7767 16.9312 21.5469 11.0438 21.5469C9.29568 21.5464 7.5662 21.1168 6.03132 20.304L0.618122 21.7172C0.595099 21.7238 0.572076 21.7265 0.548504 21.7265Z"
                                        fill="currentColor" />
                                    <path
                                        d="M17.1623 4.82095C15.5287 3.19322 13.3574 2.29638 11.0463 2.29584C6.27503 2.29584 2.39453 6.15828 2.39233 10.9061C2.39179 12.5333 2.84896 14.1173 3.71507 15.4891L3.92119 15.8149L3.04685 18.9923L6.32108 18.1375L6.63738 18.3242C7.96505 19.1092 9.48787 19.524 11.0403 19.5245H11.0436C15.8116 19.5245 19.6921 15.6616 19.6937 10.9132C19.6943 8.61243 18.7958 6.44867 17.1623 4.82095Z"
                                        fill="white" />
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M8.44199 6.57477C8.24739 6.14355 8.04237 6.13481 7.85654 6.12717C7.7047 6.12062 7.53148 6.12117 7.35825 6.12117C7.18503 6.12117 6.90327 6.18612 6.66482 6.4454C6.42636 6.70468 5.7543 7.33077 5.7543 8.60479C5.7543 9.87881 6.6862 11.1102 6.81611 11.2827C6.94603 11.4552 8.61521 14.1534 11.2585 15.1916C13.455 16.054 13.9023 15.8826 14.3792 15.8395C14.8561 15.7964 15.918 15.2134 16.1345 14.6086C16.351 14.0038 16.351 13.4858 16.2863 13.3777C16.2211 13.2696 16.0479 13.2052 15.788 13.0753C15.5282 12.9454 14.2493 12.3193 14.0109 12.2331C13.7724 12.1468 13.5992 12.1037 13.4254 12.363C13.2522 12.6217 12.7539 13.2052 12.6021 13.3777C12.4502 13.5508 12.2984 13.5726 12.0385 13.4427C11.7787 13.3128 10.9411 13.0398 9.94727 12.1577C9.17435 11.4716 8.65249 10.6239 8.50064 10.3646C8.3488 10.1059 8.4842 9.9656 8.61466 9.83623C8.73142 9.71997 8.8745 9.53383 9.00496 9.38263C9.13488 9.23143 9.17818 9.12335 9.26479 8.95086C9.35141 8.77783 9.3081 8.62662 9.24287 8.49726C9.17873 8.36734 8.67332 7.08678 8.44199 6.57477Z"
                                        fill="currentColor" />
                                </svg>
                                Fale com o corretor
                            </a>

                            {{-- <a class="btn btn-main px-3 rounded-pill text-white w-100"
                                onclick="openWidgetModal()">Solicitar visita</a> --}}

                            <a class="btn btn-main px-3 rounded-pill text-white w-100 openVisitModal" href="#">Solicitar visita</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <div class="container-fluid similar-properties-container"
        data-route="{{ route('site.properties-similar-data.index', $property['id']) }}">
        <div class="row">
            <div class="col-12">
                <section id="spotlight">
                    <h3 class="title-3 spotlight-title">Imóveis semelhantes</h3>
                    <div class="imovel-card-group main-carousel-style"></div>
                </section>
            </div>
        </div>
    </div>

    <!-- Widget RuaDois -->
    <script type="text/javascript">
        var elem = document.createElement("schedule-widget");
        elem.setAttribute("id", "widget");
        elem.setAttribute("propertycode", {{ $property['id'] }});
        elem.setAttribute("companyid", "377");
        elem.setAttribute("externalcompanycode", true);
        elem.setAttribute("widgetposition", "onright");
        elem.setAttribute("widgetcolor", "#cf2928");
        elem.setAttribute("heighthide", false);
        elem.setAttribute("origin", "widget-site-cliente");
        elem.setAttribute("environment", "production");
        elem.setAttribute("style", "display:none");

        document.body.appendChild(elem);

        $(window).on("load", function() {
            setTimeout(() => {
                hideBtn();
                $("#widget").show();
            }, 500);
        });

        const getBtnWidget = () => {
            let w = $("#widget");
            let sr = w[0].shadowRoot;
            return $(sr).find('.widgetbutton');
        }

        const hideBtn = () => {
            let btn = getBtnWidget();
            btn.css("visibility", "hidden");
        }

        const openWidgetModal = () => {
            let btn = getBtnWidget();
            btn.click();
        }
    </script>

    <!-- Galery Modal -->
    <div class="modal fade" id="galleryModal" tabindex="-1" aria-labelledby="galleryModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content">
                <div class="modal-header justify-content-lg-between flex-lg-row flex-column">
                    <div class="modal-header-left d-flex flex-column">
                        <div
                            class="d-flex align-items-lg-center align-items-start justify-content-lg-start justify-content-between">
                            <h5 class="modal-title" id="galleryModalLabel">{{ $property['cidade_nome'] }},
                                {{ $property['bairro_nome'] }}</h5>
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
                            <p>{{ $property['cidade_nome'] }}, {{ $property['bairro_nome'] }}</p>
                            <p>Publicado {{ $property['publicado_em'] }}</p>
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
                    <div
                        class="modal-header-right d-flex align-items-center justify-content-lg-start justify-content-between">
                        {{-- @if ($activePriceTab === 'buy')
            @if ($property['finalidade_id'] != 2 && $property['valor_venda'] > 0)
              <p class="property-price-modal">R$ {{ $property['valor_venda'] }}</p>
              <a class="btn btn-main px-3 rounded-pill text-white" href="#" data-bs-toggle="modal" data-bs-target="#visitModal">Solicitar visita</a>
            @endif
          @else
            @if ($property['finalidade_id'] != 1 && $property['valor_locacao'] > 0)
              <p class="property-price-modal">R$ {{ $property['valor_locacao'] }}</p>
              <a class="btn btn-main px-3 rounded-pill text-white" href="#" onclick="openWidgetModal()">Solicitar visita</a>
            @endif
          @endif --}}

                        <button type="button" class="btn-close d-lg-block d-none" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                </div>
                <div class="modal-body d-block px-5">
                    <div class="slider slider-single">
                        @foreach ($property['imovel_fotos'] as $photo)
                            <div>
                                <img src="https://s3-sa-east-1.amazonaws.com/miranttebr/fotos/{{ $photo['arquivo'] }}"
                                    alt="">
                            </div>
                        @endforeach
                    </div>

                    <div class="property-cta-buttons d-flex flex-lg-row flex-column position-relative z-index-100">
                        @if ($property['youtubeurl'])
                            <a class="btn btn-main" href="#property-media" data-target-tab="#pills-video-tab">
                                <svg width="15" height="18" viewBox="0 0 15 18" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1.33337 1.59998L13.4667 8.79998L1.33337 16V1.59998Z" stroke="currentColor"
                                        stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                Ver vídeo do imóvel
                            </a>
                        @endif
                        @if ($property['tourvirtual'])
                            <a class="btn btn-main" href="#property-media" data-target-tab="#pills-tour-tab">
                                <svg width="16" height="16" viewBox="0 0 12 12" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M7.06299 7.06787H8.84159V8.84647" stroke="currentColor"
                                        stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M2.43848 8.4907H4.21708V6.7121" stroke="currentColor"
                                        stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                    <path
                                        d="M8.84176 7.21011C8.59276 7.49469 8.34375 7.77926 8.05918 8.06384C5.56913 10.5539 2.61665 11.6922 1.47834 10.5539C0.340039 9.41558 1.44277 6.4631 3.96839 3.97305C6.49401 1.48301 9.41091 0.344704 10.5492 1.48301C11.0472 1.98102 11.1184 2.7636 10.8338 3.72405"
                                        stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                    <path
                                        d="M4.21716 8.31348C4.11045 8.24233 4.0393 8.13562 3.93259 8.0289C1.44254 5.53886 0.304238 2.58638 1.44254 1.44807C2.58085 0.309766 5.53333 1.4125 8.02337 3.93812C10.5134 6.46373 11.6517 9.38064 10.5134 10.5189C9.90869 11.1237 8.80596 11.0881 7.52537 10.5545"
                                        stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                                Ver visita virtual
                            </a>
                        @endif
                    </div>

                    <div class="slider slider-nav" id="slider-nav">
                        @foreach ($property['imovel_fotos'] as $photo)
                            <div>
                                <img src="https://s3-sa-east-1.amazonaws.com/miranttebr/fotos/{{ $photo['arquivo'] }}"
                                    alt="">
                            </div>
                        @endforeach
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Visit Modal -->
    <div class="modal fade px-lg-2" id="visitModal" tabindex="-1" aria-labelledby="visitModal"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header border-bottom-0 d-lg-flex d-none">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="d-flex flex-lg-row flex-column justify-content-between">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h1
                                    class="modal-title-1 d-flex justify-content-lg-start justify-content-between align-items-lg-start align-items-center">
                                    Solicitar visita
                                </h1>
                                <h2 class="modal-subtitle-1">É facil, em 3 passos você agenda a sua visita.</h2>
                            </div>
                            <div class="modal-header border-bottom-0 d-lg-none d-flex p-2">
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                        </div>
                        <div class="visit-property-card">
                            <img class="d-sm-block d-none"
                                src="https://images.unsplash.com/photo-1493663284031-b7e3aefcae8e?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=750&q=80"
                                alt="">
                            <div>
                                <div class="d-flex align-items-center mb-2">
                                    <h5 class="buy-price">{{ $property['valor_venda'] }}</h5>
                                    <h5 class="rent-price">{{ $property['valor_locacao'] }}</h5>
                                    <span class="badge rounded-pill tag-cod-imovel ms-2">Cód.:
                                        {{ $property['id'] }}</span>
                                </div>
                                <h6>{{ $property['cidade_nome'] }}, {{ $property['bairro_nome'] }}</h6>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-success alert-message d-none mt-4"></div>

                    <form id="form-solicitar-visita" class="form-ajax" method="POST"
                        action="{{ route('site.properties.request-visit') }}" autocomplete="off">
                        <input type="hidden" name="corretor_id" value="{{ $brokerId }}">
                        <input type="hidden" name="imovel_id" value="{{ $property['id'] }}">

                        <nav class="d-none">
                            <div class="nav nav-tabs steps-nav-tabs" id="visit-nav-tab" role="tablist">
                                <button class="nav-link active" id="nav-date-tab" data-bs-toggle="tab"
                                    data-bs-target="#nav-date" type="button" role="tab"
                                    aria-controls="nav-date" aria-selected="true"></button>
                                <button class="nav-link" id="nav-hour-tab" data-bs-toggle="tab"
                                    data-bs-target="#nav-hour" type="button" role="tab"
                                    aria-controls="nav-hour" aria-selected="false"></button>
                                <button class="nav-link" id="nav-info-tab" data-bs-toggle="tab"
                                    data-bs-target="#nav-info" type="button" role="tab"
                                    aria-controls="nav-info" aria-selected="false"></button>
                            </div>
                        </nav>
                        <div class="tab-content steps-tab-content" id="visit-nav-tabContent">
                            <div class="tab-pane fade show active" id="nav-date" role="tabpanel"
                                aria-labelledby="nav-date-tab">

                                <div class="visit-form-card">
                                    <h4 class="visit-form-card-title">Escolha uma data</h4>
                                    <div class="calendar-box">
                                        <div class="datepicker" id="visit_datepicker_mobile"></div>
                                    </div>
                                    <input type="hidden" name="date" class="date-input">
                                </div>

                                <div class="visit-mobile-btn-group d-lg-none d-flex">
                                    <a class="btn btn-main px-3 rounded-pill text-white w-100 nextStepBtn"
                                        href="#">Próximo</a>
                                </div>
                            </div>
                            <span class="d-lg-flex d-none arrow-right"></span>
                            <div class="tab-pane fade" id="nav-hour" role="tabpanel"
                                aria-labelledby="nav-hour-tab">

                                <div class="visit-form-card">
                                    <h4 class="visit-form-card-title">Qual o melhor horário?</h4>
                                    <div class="form-radio-group d-flex flex-wrap" id="visit-hour">
                                        <input type="radio" class="btn-check" name="hour" value="9:00 - 10:00"
                                            id="hour1_mobile" autocomplete="off">
                                        <label class="btn btn-lg flex-grow-1 text-center btn-secondary"
                                            for="hour1_mobile">9:00 - 10:00</label>

                                        <input type="radio" class="btn-check" name="hour" value="10:00 - 11:00"
                                            id="hour2_mobile" autocomplete="off">
                                        <label class="btn btn-lg flex-grow-1 text-center btn-secondary"
                                            for="hour2_mobile">10:00 - 11:00</label>

                                        <input type="radio" class="btn-check" name="hour" value="11:00 - 12:00"
                                            id="hour3_mobile" autocomplete="off">
                                        <label class="btn btn-lg flex-grow-1 text-center btn-secondary"
                                            for="hour3_mobile">11:00 - 12:00</label>

                                        <input type="radio" class="btn-check" name="hour" value="12:00 - 13:00"
                                            id="hour4_mobile" autocomplete="off">
                                        <label class="btn btn-lg flex-grow-1 text-center btn-secondary"
                                            for="hour4_mobile">12:00 - 13:00</label>

                                        <input type="radio" class="btn-check" name="hour" value="13:00 - 14:00"
                                            id="hour5_mobile" autocomplete="off">
                                        <label class="btn btn-lg flex-grow-1 text-center btn-secondary"
                                            for="hour5_mobile">13:00 - 14:00</label>

                                        <input type="radio" class="btn-check" name="hour" value="14:00 - 15:00"
                                            id="hour6_mobile" autocomplete="off">
                                        <label class="btn btn-lg flex-grow-1 text-center btn-secondary"
                                            for="hour6_mobile">14:00 - 15:00</label>

                                        <input type="radio" class="btn-check" name="hour" value="15:00 - 16:00"
                                            id="hour7_mobile" autocomplete="off">
                                        <label class="btn btn-lg flex-grow-1 text-center btn-secondary"
                                            for="hour7_mobile">15:00 - 16:00</label>

                                        <input type="radio" class="btn-check" name="hour" value="16:00 - 17:00"
                                            id="hour8_mobile" autocomplete="off">
                                        <label class="btn btn-lg flex-grow-1 text-center btn-secondary"
                                            for="hour8_mobile">16:00 - 17:00</label>
                                    </div>
                                </div>

                                <div class="visit-mobile-btn-group d-lg-none d-flex gap-2">
                                    <a class="btn btn-white rounded-pill prevStepBtn" href="#">Voltar</a>
                                    <a class="btn btn-main rounded-pill text-white nextStepBtn"
                                        href="#">Próximo</a>
                                </div>
                            </div>
                            <span class="d-lg-flex d-none arrow-right"></span>
                            <div class="tab-pane fade" id="nav-info" role="tabpanel"
                                aria-labelledby="nav-info-tab">
                                <div class="visit-form-card">
                                    <h4 class="visit-form-card-title">Informações de contato</h4>
                                    <div class="row g-2">
                                        <div class="col-12">
                                            <input type="text" name="name" class="form-control"
                                                placeholder="Insira seu nome" aria-label="Insira seu nome">
                                        </div>
                                        <div class="col-12">
                                            <input type="email" name="email" class="form-control"
                                                placeholder="Insira seu email" aria-label="Insira seu email">
                                        </div>
                                        <div class="col-12">
                                            <input type="tel" name="phone" class="form-control phone"
                                                placeholder="Insira seu telefone" aria-label="Insira seu telefone">
                                        </div>
                                        @if($property['finalidade_id'] == 1)
                                            <input type="hidden" name="finalidade_id" value="1">
                                            <div class="col-12 mt-3">
                                                <label>Interesse:</label>
                                                <p>Comprar</p>
                                            </div>
                                        @else
                                            <input type="hidden" name="finalidade_id" value="2">
                                            <div class="col-12 mt-3">
                                                <label>Interesse:</label>
                                                <p>Alugar</p>
                                            </div>
                                        @endif
                                        {{-- @if ($property['finalidade_id'] == 1 || $property['finalidade_id'] == 2)
                    <input
                      type="hidden"
                      name="finalidade_id"
                      value=" {{$property['finalidade_id']}}">
                  @else
                    <div class="col-12 mt-3">
                      <label>Interesse:</label>
                      <select
                        class="selectpicker finality_select light-select-style"
                        data-width="100%"
                        data-style="btn-white"
                        title="Selecione"
                        name="finalidade_id"
                      >
                        <option value="1" <?= $activePriceTab === 'buy' ? 'selected' : '' ?>>Comprar</option>
                        <option value="2" <?= $activePriceTab === 'rent' ? 'selected' : '' ?>>Alugar</option>
                      </select>
                    </div>
                  @endif --}}
                                    </div>
                                    <!-- <div class="row mt-2">
                          <div class="col-12">
                            <div class="form-check">
                              <input class="form-check-input" type="checkbox" name="terms" id="general_terms">
                              <label class="form-check-label" for="general_terms">
                                Aceito os <a href="#" target="_blank" rel="noopener noreferrer">Termos gerais</a>
                              </label>
                            </div>
                          </div>
                        </div> -->
                                    <div class="row mt-3 d-lg-flex d-none">
                                        <div class="col-12">
                                            <button type="submit" id="requestVisitBtn" class="btn btn-main px-5 rounded-pill w-100">
                                                Solicitar visita
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="visit-mobile-btn-group d-flex d-lg-none gap-2">
                                    <a class="btn btn-white rounded-pill prevStepBtn" href="#">Voltar</a>
                                    <!-- <input type="submit" class="btn btn-main rounded-pill text-white"
                                        value="Solicitar"> -->

                                    <button type="submit" id="requestVisitMobileBtn" class="btn btn-main rounded-pill">
                                        Solicitar
                                    </button>
                                </div>

                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="whatsappPropertyModal" tabindex="-1" aria-labelledby="whatsappUnitModal"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header border-bottom-0 d-lg-flex d-none">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h1
                        class="modal-title-1 d-flex justify-content-lg-start justify-content-between align-items-lg-start align-items-center">
                        Whatsapp
                        <button type="button" class="btn-close d-block d-lg-none" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </h1>

                    <h2 class="modal-subtitle-1 mb-4">Insira as informações abaixo e entraremos em contato</h2>

                    <div class="alert alert-success alert-message d-none mt-4"></div>

                    <form class="whatsapp-send-contact-form form-ajax" id="form-whatsapp-flutuante" method="POST"
                        action="{{ route('site.properties.whatsapp-send-contact') }}" autocomplete="off">

                        <input type="hidden" name="corretor_id" value="{{ $brokerId }}">
                        <input type="hidden" name="imovel_id" value="{{ $property['id'] }}">

                        <div class="row g-3">
                            <div class="col-lg-4">
                                <label for="name" class="form-label">Nome</label>
                                <input type="text" name="name" class="form-control" id="name"
                                    placeholder="Digite seu nome">
                            </div>
                            <div class="col-lg-4">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" id="email"
                                    placeholder="Digite seu email">
                            </div>
                            <div class="col-lg-4">
                                <label for="telephone" class="form-label">Telefone</label>
                                <input type="tel" name="phone" class="form-control phone" id="telephone"
                                    placeholder="Digite seu telefone">
                            </div>
                            @if ($property['finalidade_id'] == 1 || $property['finalidade_id'] == 2)
                                <input type="hidden" name="finalidade_id" value="{{ $property['finalidade_id'] }}">
                            @else
                                <div class="col-lg-4">
                                    <label class="form-label">Interesse:</label>
                                    <select class="selectpicker finality_select light-select-style" data-width="100%"
                                        data-style="btn-white" title="Selecione" name="finalidade_id">
                                        <option value="1" <?= $activePriceTab === 'buy' ? 'selected' : '' ?>>Comprar
                                        </option>
                                        <option value="2" <?= $activePriceTab === 'rent' ? 'selected' : '' ?>>Alugar
                                        </option>
                                    </select>
                                </div>
                            @endif
                        </div>

                        <div
                            class="d-flex flex-lg-row flex-column justify-content-between align-items-lg-center gap-4 mt-lg-5 mt-3">
                            <div class="form-check">
                                <!-- <input class="form-check-input" type="checkbox" name="terms" id="whatsapp-send-contact-form">
                      <label class="form-check-label" for="whatsapp-send-contact-form">
                        Aceito os <a href="#" target="_blank" rel="noopener noreferrer">Termos gerais</a>
                      </label> -->
                            </div>
                            <div class="d-flex flex-lg-row flex-column gap-2">
                                <button type="submit"
                                    class="btn btn-main px-4 rounded-pill order-lg-last order-first submit-button">
                                    Enviar contato
                                </button>
                            </div>
                        </div>
                    </form>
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
