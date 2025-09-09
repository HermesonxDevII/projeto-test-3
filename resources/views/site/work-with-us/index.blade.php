@extends('layouts.site')

@section('title', 'Trabalhe na melhor imobiliária de São Paulo!')

@section('head')
    <meta name="description"
        content="Você é corretor(a)? Trabalhe em uma das melhores imobiliárias de São Paulo com mais de 80 mil imóveis e com acesso aos melhores lançamentos da Zona Norte!">
@endsection

@section('css')
    <style>
        .file-name {
            margin-left: 10px;
        }

        .file-upload {
            position: relative;
            overflow: hidden;
            display: inline-block;
            cursor: pointer;
        }

        .file-input {
            position: absolute;
            font-size: 100px;
            opacity: 0;
            right: 0;
            top: 0;
            cursor: pointer;
        }

        .file-button {
            background-color: #fff;
            color: #000;
            font-weight: 500;
            border-radius: 50rem;
            padding: 8px 20px;
            display: inline-block;
            cursor: pointer;
        }

        header .navbar:not(.opened) .mirantte-header-logo:not(.logo-white) {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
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
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }
    </style>
@endsection

@section('content')
    <section class="slider administration-slider position-relative top-0">

        <img class="main-slider-img" src="{{ asset('assets/img/work-with-us.png') }}" alt="Administração - Imagem de destaque">

        <div class ="slider-content position-absolute w-100">
            <div class="container">
                <div class="row px-lg-0 px-3">
                    <div class="col-xl-7 col-lg-9">
                        <h1 class="slider-title">Venha ser um corretor de imóveis Mirantte, a melhor imobiliária de São
                            Paulo</h1>
                        <a href="#offer-request-now" class="btn btn-main rounded-pill offer-request-btn">Tenho Interesse</a>
                    </div>
                    <div class="col-12">
                        <nav class="breadcrumb-infos breadcrumb-white" aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('site.home.index') }}">
                                        Mirantte Imóveis
                                    </a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">Trabalhe Conosco</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>

    </section>

    <main>
        <div class="container">
            <div class="row px-sm-0 px-3">
                <div class="col-12">
                    <section class="administration-advantages">
                        <div class="row administration-advantages-group d-lg-flex d-none">
                            <div class="col-lg-6">
                                <div class="administration-advantages-card">
                                    <img src="{{ asset('assets/img/work-with-us-1.png') }}" alt="">
                                    <div>
                                        <h4 class="administration-advantages-card-title">6 Agências próprias no Brasil</h4>
                                        <p class="administration-advantages-card-description">Uma infraestrutura completa e
                                            organizada para que o corretor posso trabalhar em diferentes locais.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="administration-advantages-card">
                                    <img src="{{ asset('assets/img/work-with-us-2.png') }}" alt="">
                                    <div>
                                        <h4 class="administration-advantages-card-title">Portfólio com mais de 80 mil
                                            imóveis</h4>
                                        <p class="administration-advantages-card-description">Um portfólio qualificado para
                                            que o corretor consiga atender seus clientes com as melhores opções do mercado.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="administration-advantages-card">
                                    <img src="{{ asset('assets/img/work-with-us-3.png') }}" alt="">
                                    <div>
                                        <h4 class="administration-advantages-card-title">Inteligência artificial trabalhando
                                            para os corretores</h4>
                                        <p class="administration-advantages-card-description">Receba leads qualificados e já
                                            filtrados por nossa inteligência artificial e ganhe produtividade no seu dia a
                                            dia.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="administration-advantages-card">
                                    <img src="{{ asset('assets/img/work-with-us-4.png') }}" alt="">
                                    <div>
                                        <h4 class="administration-advantages-card-title">Recebimento de leads e acesso a
                                            plataforma Mirantte remotamente</h4>
                                        <p class="administration-advantages-card-description">Receba leads e trabalhe onde
                                            estiver</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="administration-advantages-card">
                                    <img src="{{ asset('assets/img/work-with-us-5.png') }}" alt="">
                                    <div>
                                        <h4 class="administration-advantages-card-title">Treinamentos constantes</h4>
                                        <p class="administration-advantages-card-description">Investimos contantemente em
                                            treinamentos que possam elevar o nível dos nossos corretores</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="administration-advantages-card">
                                    <img src="{{ asset('assets/img/work-with-us-6.png') }}" alt="">
                                    <div>
                                        <h4 class="administration-advantages-card-title">Lançamentos exclusivos</h4>
                                        <p class="administration-advantages-card-description">Tenha acesso aos melhores
                                            produtos e lançamentos do mercado.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="administration-advantages-slider d-lg-none d-block">
                            <div>
                                <div class="administration-advantages-slider-item">
                                    <img src="{{ asset('assets/img/work-with-us-1.png') }}" alt="">
                                    <h4 class="administration-advantages-card-title">6 Agências próprias no Brasil</h4>
                                    <p class="administration-advantages-card-description">Uma infraestrutura completa e
                                        organizada para que o corretor posso trabalhar em diferentes locais.</p>
                                </div>
                            </div>
                            <div>
                                <div class="administration-advantages-slider-item">
                                    <img src="{{ asset('assets/img/work-with-us-2.png') }}" alt="">
                                    <h4 class="administration-advantages-card-title">Portfólio com mais de 80 mil
                                        imóveis</h4>
                                    <p class="administration-advantages-card-description">Um portfólio qualificado para
                                        que o corretor consiga atender seus clientes com as melhores opções do mercado.</p>
                                </div>
                            </div>
                            <div>
                                <div class="administration-advantages-slider-item">
                                    <img src="{{ asset('assets/img/work-with-us-3.png') }}" alt="">
                                    <h4 class="administration-advantages-card-title">Inteligência artificial trabalhando
                                        para os corretores</h4>
                                    <p class="administration-advantages-card-description">Receba leads qualificados e já
                                        filtrados por nossa inteligência artificial e ganhe produtividade no seu dia a
                                        dia.</p>
                                </div>
                            </div>
                            <div>
                                <div class="administration-advantages-slider-item">
                                    <img src="{{ asset('assets/img/work-with-us-4.png') }}" alt="">
                                    <h4 class="administration-advantages-card-title">Recebimento de leads e acesso a
                                        plataforma Mirantte remotamente</h4>
                                    <p class="administration-advantages-card-description">Receba leads e trabalhe onde
                                        estiver</p>
                                </div>
                            </div>
                            <div>
                                <div class="administration-advantages-slider-item">
                                    <img src="{{ asset('assets/img/work-with-us-5.png') }}" alt="">
                                    <h4 class="administration-advantages-card-title">Treinamentos constantes</h4>
                                    <p class="administration-advantages-card-description">Investimos contantemente em
                                        treinamentos que possam elevar o nível dos nossos corretores</p>
                                </div>
                            </div>
                            <div>
                                <div class="administration-advantages-slider-item">
                                    <img src="{{ asset('assets/img/work-with-us-6.png') }}" alt="">
                                    <h4 class="administration-advantages-card-title">Lançamentos exclusivos</h4>
                                    <p class="administration-advantages-card-description">Tenha acesso aos melhores
                                        produtos e lançamentos do mercado.</p>
                                </div>
                            </div>
                        </div>

                        <a href="#offer-request-now" class="btn btn-main rounded-pill offer-request-btn">Tenho interesse</a>

                        <div id="administration-advantages-dots" class="main-dots-style d-lg-none d-block"></div>
                    </section>

                    <section class="fix">
                        <h3 class="title-3">Outros benefícios em ser um corretor Mirantte!</h3>
                        <div class="row fix-card-group">
                            <div class="col-lg-4">
                                <div class="fix-card-item">
                                    <svg class="d-lg-block d-none" width="22" height="22" viewBox="0 0 22 22"
                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <g opacity="0.1">
                                            <rect width="22" height="22" rx="11" fill="#CF2929" />
                                        </g>
                                        <path d="M16.2147 7.77783L9.73256 13.2223L6.78613 10.7475" stroke="#B30101"
                                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    <div>
                                        <div class="d-flex gap-2">
                                            <svg class="d-lg-none d-block" width="22" height="22"
                                                viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <g opacity="0.1">
                                                    <rect width="22" height="22" rx="11" fill="#CF2929" />
                                                </g>
                                                <path d="M16.2147 7.77783L9.73256 13.2223L6.78613 10.7475" stroke="#B30101"
                                                    stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                            <h6 class="fix-card-item-title">
                                                Imóveis em Portugal
                                            </h6>
                                        </div>
                                        <p class="fix-card-item-description">Tenha acesso a uma variedade de bons imóveis
                                            em Portugal</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="fix-card-item">
                                    <svg class="d-lg-block d-none" width="22" height="22" viewBox="0 0 22 22"
                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <g opacity="0.1">
                                            <rect width="22" height="22" rx="11" fill="#CF2929" />
                                        </g>
                                        <path d="M16.2147 7.77783L9.73256 13.2223L6.78613 10.7475" stroke="#B30101"
                                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    <div>
                                        <div class="d-flex gap-2">
                                            <svg class="d-lg-none d-block" width="22" height="22"
                                                viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <g opacity="0.1">
                                                    <rect width="22" height="22" rx="11" fill="#CF2929" />
                                                </g>
                                                <path d="M16.2147 7.77783L9.73256 13.2223L6.78613 10.7475" stroke="#B30101"
                                                    stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                            <h6 class="fix-card-item-title">
                                                Agência em Portugal
                                            </h6>
                                        </div>
                                        <p class="fix-card-item-description">A Mirantte possui uma agência em Portugal</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="fix-card-item">
                                    <svg class="d-lg-block d-none" width="22" height="22" viewBox="0 0 22 22"
                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <g opacity="0.1">
                                            <rect width="22" height="22" rx="11" fill="#CF2929" />
                                        </g>
                                        <path d="M16.2147 7.77783L9.73256 13.2223L6.78613 10.7475" stroke="#B30101"
                                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    <div>
                                        <div class="d-flex gap-2">
                                            <svg class="d-lg-none d-block" width="22" height="22"
                                                viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <g opacity="0.1">
                                                    <rect width="22" height="22" rx="11" fill="#CF2929" />
                                                </g>
                                                <path d="M16.2147 7.77783L9.73256 13.2223L6.78613 10.7475" stroke="#B30101"
                                                    stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                            <h6 class="fix-card-item-title">
                                                Clientes novos todos os meses
                                            </h6>
                                        </div>
                                        <p class="fix-card-item-description">Tenha acesso a uma grande quantidade de leads
                                            gerados através do nosso investimento</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="fix-card-item">
                                    <svg class="d-lg-block d-none" width="22" height="22" viewBox="0 0 22 22"
                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <g opacity="0.1">
                                            <rect width="22" height="22" rx="11" fill="#CF2929" />
                                        </g>
                                        <path d="M16.2147 7.77783L9.73256 13.2223L6.78613 10.7475" stroke="#B30101"
                                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    <div>
                                        <div class="d-flex gap-2">
                                            <svg class="d-lg-none d-block" width="22" height="22"
                                                viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <g opacity="0.1">
                                                    <rect width="22" height="22" rx="11" fill="#CF2929" />
                                                </g>
                                                <path d="M16.2147 7.77783L9.73256 13.2223L6.78613 10.7475" stroke="#B30101"
                                                    stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                            <h6 class="fix-card-item-title">
                                                Gravações de imóveis com Drones e Tour Virtual 360°
                                            </h6>
                                        </div>
                                        <p class="fix-card-item-description">Imóveis com materiais diferenciados para
                                            enviar aos clientes</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="fix-card-item">
                                    <svg class="d-lg-block d-none" width="22" height="22" viewBox="0 0 22 22"
                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <g opacity="0.1">
                                            <rect width="22" height="22" rx="11" fill="#CF2929" />
                                        </g>
                                        <path d="M16.2147 7.77783L9.73256 13.2223L6.78613 10.7475" stroke="#B30101"
                                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    <div>
                                        <div class="d-flex gap-2">
                                            <svg class="d-lg-none d-block" width="22" height="22"
                                                viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <g opacity="0.1">
                                                    <rect width="22" height="22" rx="11" fill="#CF2929" />
                                                </g>
                                                <path d="M16.2147 7.77783L9.73256 13.2223L6.78613 10.7475" stroke="#B30101"
                                                    stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                            <h6 class="fix-card-item-title">
                                                App do Corretor e do Proprietário
                                            </h6>
                                        </div>
                                        <p class="fix-card-item-description">Tecnologia que facilita o dia a dia do
                                            corretor Mirantte</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="fix-card-item">
                                    <svg class="d-lg-block d-none" width="22" height="22" viewBox="0 0 22 22"
                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <g opacity="0.1">
                                            <rect width="22" height="22" rx="11" fill="#CF2929" />
                                        </g>
                                        <path d="M16.2147 7.77783L9.73256 13.2223L6.78613 10.7475" stroke="#B30101"
                                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    <div>
                                        <div class="d-flex gap-2">
                                            <svg class="d-lg-none d-block" width="22" height="22"
                                                viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <g opacity="0.1">
                                                    <rect width="22" height="22" rx="11" fill="#CF2929" />
                                                </g>
                                                <path d="M16.2147 7.77783L9.73256 13.2223L6.78613 10.7475" stroke="#B30101"
                                                    stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                            <h6 class="fix-card-item-title">
                                                Estrutura jurídica
                                            </h6>
                                        </div>
                                        <p class="fix-card-item-description">Um departamento jurídico completo para dar
                                            suporte aos corretores e clientes</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="fix-card-item">
                                    <svg class="d-lg-block d-none" width="22" height="22" viewBox="0 0 22 22"
                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <g opacity="0.1">
                                            <rect width="22" height="22" rx="11" fill="#CF2929" />
                                        </g>
                                        <path d="M16.2147 7.77783L9.73256 13.2223L6.78613 10.7475" stroke="#B30101"
                                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    <div>
                                        <div class="d-flex gap-2">
                                            <svg class="d-lg-none d-block" width="22" height="22"
                                                viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <g opacity="0.1">
                                                    <rect width="22" height="22" rx="11" fill="#CF2929" />
                                                </g>
                                                <path d="M16.2147 7.77783L9.73256 13.2223L6.78613 10.7475" stroke="#B30101"
                                                    stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                            <h6 class="fix-card-item-title">
                                                Assessoria para certificado CRECI
                                            </h6>
                                        </div>
                                        <p class="fix-card-item-description">Os corretores Mirantte pode contar com todo
                                            nosso apoio para tirar seu certificado</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="fix-card-item">
                                    <svg class="d-lg-block d-none" width="22" height="22" viewBox="0 0 22 22"
                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <g opacity="0.1">
                                            <rect width="22" height="22" rx="11" fill="#CF2929" />
                                        </g>
                                        <path d="M16.2147 7.77783L9.73256 13.2223L6.78613 10.7475" stroke="#B30101"
                                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    <div>
                                        <div class="d-flex gap-2">
                                            <svg class="d-lg-none d-block" width="22" height="22"
                                                viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <g opacity="0.1">
                                                    <rect width="22" height="22" rx="11" fill="#CF2929" />
                                                </g>
                                                <path d="M16.2147 7.77783L9.73256 13.2223L6.78613 10.7475" stroke="#B30101"
                                                    stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                            <h6 class="fix-card-item-title">
                                                App do Corretor e do Proprietário
                                            </h6>
                                        </div>
                                        <p class="fix-card-item-description">Tecnologia que facilita o dia a dia do
                                            corretor Mirantte</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="fix-card-item">
                                    <svg class="d-lg-block d-none" width="22" height="22" viewBox="0 0 22 22"
                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <g opacity="0.1">
                                            <rect width="22" height="22" rx="11" fill="#CF2929" />
                                        </g>
                                        <path d="M16.2147 7.77783L9.73256 13.2223L6.78613 10.7475" stroke="#B30101"
                                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    <div>
                                        <div class="d-flex gap-2">
                                            <svg class="d-lg-none d-block" width="22" height="22"
                                                viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <g opacity="0.1">
                                                    <rect width="22" height="22" rx="11" fill="#CF2929" />
                                                </g>
                                                <path d="M16.2147 7.77783L9.73256 13.2223L6.78613 10.7475" stroke="#B30101"
                                                    stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                            <h6 class="fix-card-item-title">
                                                Melhores lançamentos da Zona Norte de São Paulo
                                            </h6>
                                        </div>
                                        <p class="fix-card-item-description">Tenha os melhores produtos da Zona Norte a
                                            sua disposição!</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section id="offer-request-now" class="offer-request-now">
                        <div class="contact-box">
                            @include('_partials.alerts')

                            <h3>Envie seu contato e currículo!</h3>

                            <form id="form-adm" class="contact-form"
                                action="{{ route('site.work-with-us.send-mail') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <h5>Informações pessoais</h5>

                                <div class="row gy-3 gx-4" style="margin-bottom: 20px;">
                                    <div class="col-lg-4">
                                        <input type="text" name="name" value="{{ old('name') }}"
                                            class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
                                            placeholder="Insira seu nome" aria-label="Insira seu nome">
                                        <div class="invalid-feedback text-warning">{{ $errors->first('name') }}</div>
                                    </div>
                                    <div class="col-lg-4">
                                        <input type="email" name="email" value="{{ old('email') }}"
                                            class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                                            placeholder="exemplo@email.com.br" aria-label="Insira seu email">
                                        <div class="invalid-feedback text-warning">{{ $errors->first('email') }}</div>
                                    </div>
                                    <div class="col-lg-4">
                                        <input type="tel" name="phone" value="{{ old('phone') }}"
                                            class="form-control phone {{ $errors->has('phone') ? 'is-invalid' : '' }}"
                                            placeholder="(99) 99999-99999" aria-label="Insira seu telefone">
                                        <div class="invalid-feedback text-warning">{{ $errors->first('phone') }}</div>
                                    </div>
                                </div>

                                <div class="row gy-3 gx-4" style="margin-bottom: 20px;">
                                    <div class="col-lg-12">
                                        <input type="text" name="message" value="{{ old('message') }}"
                                            class="form-control {{ $errors->has('message') ? 'is-invalid' : '' }}"
                                            placeholder="Digite uma mensagem (opcional)"
                                            aria-label="Digite uma mensagem (opcional)" style="height: 88px;">
                                        <div class="invalid-feedback text-warning">{{ $errors->first('message') }}
                                        </div>
                                    </div>
                                </div>

                                <div class="row gy-3 gx-4">
                                    <div class="col-lg-12">
                                        <div class="file-upload {{ $errors->has('resume') ? 'is-invalid' : '' }}">
                                            <input type="file" name="resume" class="file-input"
                                                onchange="updateFileName(this)">
                                            <span class="file-button">Anexar currículo</span>
                                            <span id="fileName" class="file-name"></span>
                                        </div>
                                        <div class="invalid-feedback text-warning">{{ $errors->first('resume') }}
                                        </div>
                                    </div>
                                </div>

                                <div
                                    class="d-flex flex-lg-row flex-column gap-lg-2 gap-4 justify-content-between align-items-lg-center contact-form-btn-group">
                                    <div class="form-check">
                                    </div>
                                    <button type="submit" class="btn btn-white rounded-pill">
                                        Enviar
                                    </button>
                                </div>
                            </form>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </main>

@endsection

@section('js')
    <script src="{{ mix('/js/site/administration/slider.min.js') }}"></script>
    <script>
        function updateFileName(input) {
            var fileName = document.getElementById("fileName");
            if (input.files.length > 0) {
                fileName.textContent = input.files[0].name;
            } else {
                fileName.textContent = "";
            }
        }
    </script>
@endsection
