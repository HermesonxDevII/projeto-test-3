@extends('layouts.site')

@section('title', 'Calculadora')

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
    <section class="slider property-calculator-slider position-relative top-0">
      <img class="main-slider-img" src="{{ asset('assets/img/announce-slider-img.webp') }}" alt="">
      <div class ="slider-content position-absolute w-100">
        <div class="container">
          <div class="row px-lg-0 px-3">
            <div class="col-12">
              <h1 class="slider-title">
                <strong>Calculadora</strong>
              </h1>
            </div>
          </div>
        </div>
      </div>
    </section>

    <main>
      <iframe
        class="iconatus-iframe"
        src="https://iconatus.com.br/calculadora/iframe/index.php?token=6622257748"
      ></iframe>
    </main>

@endsection
