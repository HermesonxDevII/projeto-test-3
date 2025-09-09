@extends('layouts.site')

@section('title', 'Imobiliária Mirantte | Anuncie grátis o seu imóvel rapidamente')

@section('head')
  <meta name="description" content="Grátis, rápido e fácil. Realize agora o anúncio gratuito do seu imóvel e venda muito mais rápido. Visite o site para saber mais e conferir todas as vantagens!">
@endsection

@section('css')
<style>  
  header .navbar:not(.opened) .mirantte-header-logo:not(.logo-white) {
    position: absolute;
    width: 1px;
    height: 1px;
    padding: 0;
    margin: -1px;
    overflow: hidden;
    clip: rect(0,0,0,0);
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
    clip: rect(0,0,0,0);
    white-space: nowrap;
    border: 0;
  }
</style>
@endsection

@section('content')

<section class="slider announce-slider position-relative top-0">

  <img class="announce-slider-img" src="{{ asset('assets/img/announce-slider-img.png') }}" alt="Anuncie - Imagem de destaque">

  <div class ="slider-content position-relative w-100 top-0 start-0">
    <div class="container-xxl">
      <div class="row px-lg-0 px-3">
        <div class="col-xl-7 col-lg-6">
          <h1 class="slider-title">Anuncie o seu imóvel gratuitamente e venda muito mais rápido</h1>
          
          <div class="announce-slider-group">
            <div class="announce-slider-item">
              <svg width="24" height="24" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M14.1668 14.875V13.4583C14.1668 12.7069 13.8683 11.9862 13.337 11.4549C12.8056 10.9235 12.0849 10.625 11.3335 10.625H5.66683C4.91538 10.625 4.19471 10.9235 3.66336 11.4549C3.13201 11.9862 2.8335 12.7069 2.8335 13.4583V14.875" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M8.49984 7.79167C10.0646 7.79167 11.3332 6.52314 11.3332 4.95833C11.3332 3.39353 10.0646 2.125 8.49984 2.125C6.93503 2.125 5.6665 3.39353 5.6665 4.95833C5.6665 6.52314 6.93503 7.79167 8.49984 7.79167Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
              <h6 class="announce-slider-title">Cadastro</h6>
              <p class="announce-slider-description">Grátis, rápido e fácil. Cadastre o seu imóvel em alguns minutos.</p>
            </div>
            <div class="announce-slider-item">
              <img src="{{ asset('assets/img/icons/megaphone.png') }}" width="24" height="24" alt="Megafone">
              <h6 class="announce-slider-item">Divulgação</h6>
              <p class="announce-slider-description">Além do nosso site, seu imóvel será divulgado nos principais portais imobiliários e nas redes sociais Facebook e Instagram.</p>
            </div>
            <div class="announce-slider-item">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M20 7H4C2.89543 7 2 7.89543 2 9V19C2 20.1046 2.89543 21 4 21H20C21.1046 21 22 20.1046 22 19V9C22 7.89543 21.1046 7 20 7Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M16 21V5C16 4.46957 15.7893 3.96086 15.4142 3.58579C15.0391 3.21071 14.5304 3 14 3H10C9.46957 3 8.96086 3.21071 8.58579 3.58579C8.21071 3.96086 8 4.46957 8 5V21" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
              <h6 class="announce-slider-item">Negócios</h6>
              <p class="announce-slider-description">Damos suporte para as visitas e negociações, sempre com apoio jurídico.</p>
            </div>
          </div>

          
          <nav class="breadcrumb-infos breadcrumb-white" aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
              <li class="breadcrumb-item">
                <a href="{{ route('site.home.index') }}">
                  Mirantte Imóveis
                </a>
              </li>          
              <li class="breadcrumb-item active" aria-current="page">Anuncie Grátis</li>
            </ol>
          </nav>

        </div>
        <div class="col-xl-5 col-lg-6">
          <div class="announce-slider-form-card ms-auto">

            @include('_partials.alerts')

            <h2 class="announce-slider-form-title">Coloque seus dados aqui</h2>
            <h3 class="announce-slider-form-subtitle">Em breve entraremos em contato para concluir o cadastro.</h3>

            <form class="row g-3" id="form-anuncie" method="POST" action="{{ route('site.announce.send-mail') }}" autocomplete="false">
              @csrf
              <h4 class="section-title">Informações pessoais</h4>
              <div class="col-lg-6">
                <input
                  type="text"
                  name="name"
                  value="{{ old('name') }}"
                  class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
                  placeholder="Insira seu nome"
                  aria-label="Insira seu nome"
                >
                <div class="invalid-feedback">{{ $errors->first('name') }}</div>
              </div>
              <div class="col-lg-6">
                <input
                  type="tel"
                  name="phone"
                  value="{{ old('phone') }}"
                  class="form-control phone {{ $errors->has('phone') ? 'is-invalid' : '' }}"
                  placeholder="(99) 99999-99999"
                  aria-label="Insira seu telefone"
                >
                <div class="invalid-feedback">{{ $errors->first('phone') }}</div>
              </div>
              <div class="col-12">
                <input
                  type="email"
                  name="email"
                  value="{{ old('email') }}"
                  class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                  placeholder="exemplo@email.com.br"
                  aria-label="Insira seu email"
                >
                <div class="invalid-feedback">{{ $errors->first('email') }}</div>
              </div>

              <h4 class="section-title">Informações do imóvel</h4>
              <div class="col-lg-6">
                <select
                  name="property[type_id]"
                  data-size="5"
                  id="property_type"
                  class="selectpicker light-select-style {{ $errors->has('property.type_id') ? 'is-invalid' : '' }}"
                  data-width="100%"
                  title="Tipo do imóvel"
                >
                  @forelse($propertyTypesOptions as $propertyTypeOption)
                    <option
                      value="{{ $propertyTypeOption['id'] }}"
                    >
                      {{ ucfirst(mb_strtolower($propertyTypeOption['nome'])) }}
                    </option>
                  @empty
                      Nenhum tipo disponível
                  @endforelse
                </select>
                <div class="invalid-feedback">{{ $errors->first('property.type_id') }}</div>
              </div>
              <div class="col-lg-6">
                <select
                  name="property[qt_bedrooms]"
                  class="selectpicker light-select-style {{ $errors->has('property.qt_bedrooms') ? 'is-invalid' : '' }}"
                  id="property_bedrooms"
                  data-width="100%"
                  data-size="8"
                  title="Quartos"
                >
                  <option value="1">1</option>
                  <option value="2">2</option>
                  <option value="3">3</option>
                  <option value="4">4</option>
                  <option value="5">5+</option>
                </select>
                <div class="invalid-feedback">{{ $errors->first('property.qt_bedrooms') }}</div>
              </div>
              <div class="col-lg-6">
                <input
                  type="text"
                  name="property[city]"
                  id="property_city"
                  value="{{ old('property.city') }}"
                  class="form-control {{ $errors->has('property.city') ? 'is-invalid' : '' }}"
                  placeholder="Cidade"
                  aria-label="Digite a cidade do imóvel"
                >
                <div class="invalid-feedback">{{ $errors->first('property.city') }}</div>
              </div>
              <div class="col-lg-6">
                <input
                  type="text"
                  name="property[district]"
                  id="property_district"
                  value="{{ old('property.district') }}"
                  class="form-control {{ $errors->has('property.district') ? 'is-invalid' : '' }}"
                  placeholder="Bairro"
                  aria-label="Digite o bairro do imóvel"
                >
                <div class="invalid-feedback">{{ $errors->first('property.district') }}</div>
              </div>

              <!-- <div class="col-12 mt-0">
                <div class="form-check">
                  <input
                    class="form-check-input {{ $errors->has('terms') ? 'is-invalid' : '' }}"
                    type="checkbox"
                    name="terms"
                    id="general_terms"
                  >
                  <label class="form-check-label" for="general_terms">
                    Aceito os <a href="#" target="_blank" rel="noopener noreferrer">Termos gerais</a>
                  </label>
                  <div class="invalid-feedback">{{ $errors->first('terms') }}</div>
                </div>
              </div> -->
              <div class="col-12 mt-0">
                <button 
                  type="submit"
                  class="btn btn-main rounded-pill w-100"
                  id="announce-button"
                >Enviar informações</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
  
</section>

<div class="container">
  <div class="row px-sm-0 px-3">
    <div class="col-12">
      <section class="announce-testimonials">
          <h3 class="title-3 imovel-ad-title">O que dizem sobre nós</h3>
          <h3 class="subtitle-3">Compradores, vendedores e inquilinos satisfeitos com o nosso trabalho.</h3>

          <div class="testimonial-group main-carousel-style">
            @foreach ($testimonials as $testimonial)
              <div class="d-flex justify-content-center align-items-center">
                <div class="testimonial-item">
                  <img src="./assets/img/icons/citation-circle.svg" alt="">

                  <p class="testimonial-item-text">
                    {{ $testimonial->testimonial }}
                  </p>
                  <p class="testimonial-item-author">
                    {{ $testimonial->name }}
                  </p>
                </div>
              </div>
            @endforeach
          </div>
      </section>
    </div>
  </div>
</div>

@endsection

@section('js')
  <script src="{{ mix('/js/site/announce/index.min.js') }}"></script>
  <script src="{{ mix('/js/site/announce/slider.min.js') }}"></script>
@endsection