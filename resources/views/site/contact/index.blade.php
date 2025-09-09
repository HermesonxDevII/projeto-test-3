@extends('layouts.site')

@section('title', 'Contato')

@section('css')
    <style>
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
    <section class="slider contact-slider position-relative top-0">

        <img class="main-slider-img" src="{{ url('assets/img/contact-slider-img.png') }}" alt="">

        <div class ="slider-content position-absolute w-100">
            <div class="container">
                <div class="row px-lg-0 px-3">
                    <div class="col-12">
                        <h1 class="slider-title">
                            <strong>Ficou com dúvidas?</strong><br>
                            Entre em contato com a unidade responsável.
                        </h1>
                    </div>
                </div>
            </div>
        </div>

    </section>

    <main>
        <div class="container">
            <div class="row px-sm-0 px-3">
                <div class="col-12">

                    <section class="contact-form">
                        <div class="contact-form-card">
                            <nav class="breadcrumb-infos breadcrumb-white" aria-label="breadcrumb">
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item">
                                        <a href="{{ route('site.home.index') }}">
                                            Mirantte Imóveis
                                        </a>
                                    </li>
                                    <li class="breadcrumb-item active" aria-current="page">Contato</li>
                                </ol>
                            </nav>
                            <form id="form-contato" method="POST" action="{{ route('site.contact.send-mail') }}">
                                @csrf
                                <div class="card-body">

                                    @include('_partials.alerts')

                                    <h2 class="contact-form-title">Insira seus dados abaixo</h2>
                                    <h3 class="contact-form-subtitle">Entraremos em contato para coletar mais informações.
                                    </h3>

                                    <div class="row">
                                        <div class="col-lg-4">
                                            <label for="name" class="form-label">Nome</label>
                                            <input type="text" name="name"
                                                class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
                                                value="{{ old('name') }}" id="name" placeholder="Insira seu nome">
                                            <div class="invalid-feedback">{{ $errors->first('name') }}</div>
                                        </div>
                                        <div class="col-lg-4">
                                            <label for="email" class="form-label">Email</label>
                                            <input type="email" name="email"
                                                class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                                                value="{{ old('email') }}" id="email"
                                                placeholder="exemplo@email.com.br">
                                            <div class="invalid-feedback">{{ $errors->first('email') }}</div>
                                        </div>
                                        <div class="col-lg-4">
                                            <label for="telephone" class="form-label">Telefone</label>
                                            <input type="tel" name="phone"
                                                class="form-control phone {{ $errors->has('phone') ? 'is-invalid' : '' }}"
                                                value="{{ old('phone') }}" id="telephone" placeholder="(99) 99999-99999">
                                            <div class="invalid-feedback">{{ $errors->first('phone') }}</div>
                                        </div>
                                        <div class="col-lg-4">
                                            <label for="subject" class="form-label">Assunto</label>
                                            <select name="subject" id="subject"
                                                class="selectpicker contact-form-select {{ $errors->has('subject') ? 'is-invalid' : '' }}"
                                                data-width="100%" title="Selecione">
                                                <option <?= old('subject') === 'Compra' ? 'selected' : '' ?>>Compra
                                                </option>
                                                <option <?= old('subject') === 'Venda' ? 'selected' : '' ?>>Venda
                                                </option>
                                                <option <?= old('subject') === 'Locação' ? 'selected' : '' ?>>Locação
                                                </option>
                                                <option <?= old('subject') === 'Outros' ? 'selected' : '' ?>>Outros
                                                </option>
                                            </select>
                                            <div class="invalid-feedback">{{ $errors->first('subject') }}</div>
                                        </div>
                                        <div class="col-lg-4" style="{{ $selectedAgency ? 'display:none' : '' }}">
                                            <label for="agency" class="form-label">Qual a agência mais próxima?</label>
                                            <select name="agency_id" id="agency"
                                                class="selectpicker contact-form-select {{ $errors->has('agency_id') ? 'is-invalid' : '' }}"
                                                data-width="100%" title="Selecione">
                                                @foreach ($agenciesOptions as $agency)
                                                    <option value="{{ $agency->id }}"
                                                        {{ old('agency_id') == $agency->id || $selectedAgency == $agency->name ? 'selected' : '' }}>
                                                        {{ $agency->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <div class="invalid-feedback">{{ $errors->first('agency_id') }}</div>
                                        </div>
                                        <div class="col-12">
                                            <label for="contact-form-message" class="form-label">Mensagem</label>
                                            <textarea class="form-control {{ $errors->has('message') ? 'is-invalid' : '' }}" name="message"
                                                id="contact-form-message" placeholder="Insira sua mensagem">{{ old('message') ?? '' }}</textarea>
                                            <div class="invalid-feedback">{{ $errors->first('message') }}</div>
                                        </div>
                                    </div>

                                    <div class="contact-card-footer d-flex flex-lg-row flex-column justify-content-between">
                                        <div class="form-check">
                                        </div>
                                        <button type="submit" class="btn btn-main px-lg-5 rounded-pill">Enviar
                                            contato</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </section>

                    <section class="our-branches our-branches-contact">
                        @include('site._partials.agencies')
                    </section>
                </div>
            </div>
        </div>
    </main>

    @include('site._partials.agency-modal')

@endsection

@section('js')
    <script src="{{ mix('/js/site/agencies.min.js') }}"></script>
    <script src="{{ mix('/js/site/contact/slider.min.js') }}"></script>
@endsection
