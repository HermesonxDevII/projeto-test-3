@extends('layouts.site')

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

  .navbar-menu li:last-child a {
    font-weight: 500;
    background-color: #FFF;
    color: #000!important;
  }

  .announce-slider {
      margin-bottom: 4em;
  }

  .announce-slider-img {
      background-color: #CF2929;
      filter: none;
  }

  .announce-slider-form-title {
      font-weight: bold;
  }

  @media (max-width: 991px) {
    .announce-slider-form-card {
        width: 100%;
    }

    .announce-slider-form-card .btn-main {
        height: auto;
        white-space: nowrap;
    }
  }
</style>
@endsection

@section('content')

<section class="slider announce-slider position-relative top-0">

  <div class="announce-slider-img"></div>

  <div class ="slider-content position-absolute w-100 top-0 start-0">
    <div class="container-xl">
      <div class="row px-lg-0 px-3">
        <div class="col-xl-7 col-lg-6">
          <h1 class="slider-title">Para resetar a sua senha preencha o formulário ao lado</h1>
        </div>
        <div class="col-xl-5 col-lg-6">
          <div class="announce-slider-form-card ms-auto">

            @include('_partials.alerts')

            <h2 class="announce-slider-form-title mb-3">Crie uma nova senha</h2>

            <form class="row g-3" method="POST" action="{{ route('site.password.update') }}" autocomplete="off">
              @csrf

              <input type="hidden" name="token" value="{{ $token }}">

              <div class="col-12">
                <label for="email" class="form-label">Email</label>
                <input
                  type="email"
                  name="email"
                  id="email"
                  value="{{ old('email') }}"
                  class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                  placeholder="Insira seu email"
                  aria-label="Insira seu email"
                >
                <div class="invalid-feedback">{{ $errors->first('email') }}</div>
              </div>
              <div class="col-12">
                <label for="password" class="form-label">Senha</label>
                <input
                  type="password"
                  name="password"
                  id="password"
                  class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}"
                  placeholder="Insira uma senha"
                  aria-label="Insira uma senha"
                >
                <div class="invalid-feedback">{{ $errors->first('password') }}</div>
              </div>
              <div class="col-12">
                <label for="password_confirmation" class="form-label">Confirme a senha</label>
                <input
                  type="password"
                  name="password_confirmation"
                  class="form-control"
                  placeholder="Repita a senha"
                  aria-label="Repita a senha"
                >
              </div>
              <div class="col-12 mt-0 mb-5">
                <button type="submit" class="btn btn-main px-5 rounded-pill w-100">Redefinir senha</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
  
</section>

@endsection