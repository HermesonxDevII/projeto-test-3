@extends('layouts.site')

@section('title', 'Imobiliária Mirantte | Lançamentos')

@section('navbar')
  @php
    $darkMenu = false;
  @endphp
@endsection

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('assets/plugins/bootstrap-tokenfield/bootstrap-tokenfield.css') }}"/>
<link rel="stylesheet" href="{{ mix('/css/pagination-style.min.css') }}">

@endsection

@section('content')

<section class="launch-slider position-relative top-0">

  <div id="sliderLaunch" class="carousel slide launch" data-bs-ride="">

    <div class="slider-home-item">
      <picture>
        <img src="{{ asset('assets/img/slider-principal-home.jpg') }}" alt="Slider principal">
      </picture>
    </div>

  </div>

  <div class ="slider-content position-absolute w-100 start-0">
    <div class="container-xl">
      <div class="row px-lg-0 px-3">
        <div class="col-xxl-10">
          <h1 class="slider-title mb-0">Lançamentos</h1>
        </div>
      </div>
    </div>
  </div>

</section>

<main id="home-main-content">
  <div class="container">
    <div class="row px-sm-0 px-3">
        <div class="col-12">

            <section class="mt-5">
              {{-- <div class="imovel-card-group main-carousel-style highlighted-launchs-container"
                    data-route="{{ route('site.launchs-highlighted-data.index') }}"> --}}
              <div id="highlighted-properties-list"
                class="list-container row"
                data-route="{{ route('site.launchs-highlighted-data.index') }}">

                <div class="row list p-0 m-0"></div>

                <div class="pagination-content justify-content-lg-end justify-content-center mt-5">
                    <div class="paginator"></div>
                </div>
              </div>
            </section>

            <section class="p-5">
                <h2 class="title-3 spotlight-title text-center">
                Bairros mais vistos em
                <select class="selectpicker highlighted-launchs-city-select" data-width="fit" data-size="5"
                    data-route="{{ route('site.launch-views-data.index') }}">
                    <option value="city_4850">São Paulo</option>
                    <option value="city_2036">Guarulhos</option>
                </select>
                <div class="row">
                    <div class="col-12 text-center district-tag-group">
                      @if(isset($bairros))
                        @foreach($bairros as $bairro)
                        <a href="{{$bairro['route']}}">
                            <span class="badge rounded-pill district-tag">{{$bairro->bairro['nome']}}</span>
                        </a>
                        @endforeach
                      @endif
                    </div>
                </div>
            </section>

        </div>
    </div>
  </div>
</main>

@endsection

@section('js')
<script src="{{ asset('assets/plugins/pagination-js/pagination.min.js') }}"></script>
<script src="{{ asset('assets/plugins/sweetalert/sweetalert.js') }}"></script>
<script src="{{ asset('assets/js/site/properties/highlighted-list.js') }}"></script>
{{-- <script src="{{ mix('/js/properties.min.js') }}"></script> --}}
{{-- <script src="{{ mix('/js/site/launch/index.min.js') }}"></script> --}}
{{-- <script src="{{ mix('/js/site/launch/slider.min.js') }}"></script>
<script src="{{ mix('/js/site/properties/slider-index.min.js') }}"></script> --}}
{{-- <script src="{{ mix('/js/site/home/index.min.js') }}"></script> --}}
{{-- <script src="{{ mix('/js/map.min.js') }}"></script> --}}
@endsection
