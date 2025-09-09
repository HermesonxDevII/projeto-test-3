@extends('layouts.site')

@section('title', 'Mirantte | Melhor imobiliária na zona norte de São Paulo')

@section('navbar')
    @php
        $darkMenu = false;
    @endphp
@endsection

@section('head')
    <meta
        name="description"
        content="Facilitamos a compra, venda, aluguel e administração de imóveis na zona norte de São Paulo. Anuncie seu imóvel gratuitamente no nosso site!"
    />
@endsection

@section('css')
    <link
        rel="stylesheet"
        type="text/css"
        href="{{ asset('assets/plugins/bootstrap-tokenfield/bootstrap-tokenfield.css') }}"
    />
@endsection

@section('content')
    <section class="home-hero-section">
        <div class="home-hero-container">
            <div class="home-hero-content">
                <h1 class="home-hero-title">Encontre o lugar<br>perfeito para você</h1>

                @include('site.home.partials.form')
            </div>
        </div>
    </section>

    <main class="home-main-container">
        @include('site.home.partials.carroussel')
        @include('site.home.partials.opportunities')
        @include('site.home.partials.administration')
        @include('site.home.partials.announcement')
        @include('site.home.partials.live-in-portugal')
        @include('site.home.partials.sp-neighborhoods')
    </main>
@endsection

@section('js')
    <script src="{{ mix('/js/properties.min.js') }}"></script>
    <script src="{{ mix('/js/typeahead-input.min.js') }}"></script>
    <script src="{{ mix('/js/site/home/slider.min.js') }}"></script>
    <script src="{{ mix('/js/site/home/index.min.js') }}"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const countryTabs = document.querySelectorAll('.home-hero-form-tabs .home-hero-form-tab-item');
            const hiddenCountrySelect = document.getElementById('country_select');

            countryTabs.forEach(tab => {
                tab.addEventListener('click', function () {
                    countryTabs.forEach(t => t.classList.remove('active'));
                    
                    this.classList.add('active');
                    
                    if (hiddenCountrySelect) {
                        hiddenCountrySelect.value = this.dataset.country;                        
                        hiddenCountrySelect.dispatchEvent(new Event('change'));
                    }
                });
            });

            const finalitiesTabs = document.querySelectorAll('.home-main-sp-neighborhoods-tabs .home-main-sp-neighborhoods-tab-item');
            const hiddenFinalitySelect = document.getElementById('neighborhood_select');

            finalitiesTabs.forEach(tab => {
                tab.addEventListener('click', function () {
                    finalitiesTabs.forEach(t => t.classList.remove('active'));

                    this.classList.add('active');

                    if (hiddenFinalitySelect) {
                        hiddenFinalitySelect.value = this.dataset.country;                        
                        hiddenFinalitySelect.dispatchEvent(new Event('change'));
                    }
                });
            });
        });
    </script>
@endsection
