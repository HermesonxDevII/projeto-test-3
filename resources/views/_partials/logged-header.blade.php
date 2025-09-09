<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title') | Mirantte Negócios Imobiliários</title>

  <link rel="icon" href="{{ asset('assets/img/ico-mirantte.png') }}" sizes="32x32" />
  <link rel="icon" href="{{ asset('assets/img/ico-mirantte.png') }}" sizes="192x192" />
  <link rel="apple-touch-icon" href="{{ asset('assets/img/ico-mirantte.png') }}" />

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Roboto:wght@400;500;700&family=Montserrat&family=Poppins:wght@400;500;700&family=Open+Sans:wght@400;500;700&family=Raleway:wght@600&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="{{ asset('assets/plugins/bootstrap/bootstrap.min.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ asset('assets/plugins/slick/slick.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ asset('assets/plugins/slick/slick-theme.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ asset('assets/plugins/bootstrap-select/bootstrap-select.min.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ asset('assets/plugins/bootstrap-tokenfield/bootstrap-tokenfield.css') }}"/>
  <link rel="stylesheet" type="text/css" href="{{ asset('assets/plugins/bootstrap-datepicker/bootstrap-datepicker.min.css') }}"/>

  <link rel="stylesheet" href="{{ mix('/css/style.min.css') }}">
  <link rel="stylesheet" href="{{ mix('/css/property-gallery.min.css') }}">
  <link rel="stylesheet" href="{{ mix('/css/pagination-style.min.css') }}">

  @yield('css')
  @yield('navbar')
  
  <style>
    header { 
      position: relative; 
    }
    header .navbar {
      background-color: #FFF;
      border-bottom: 1px solid #F1F1F3;
    }
    header .navbar .navbar-nav .nav-link {
      color: #000;
    }
  </style>

</head>
<body class="bg-white">
  <header>
    <nav class="navbar navbar-expand-lg dark-menu" id="navbar">
      <div class="container px-0">
        <a class="navbar-brand p-0" href="{{ route('site.home.index') }}">
          <img class="mirantte-header-logo" src="{{ asset('assets/img/mirantte_logo@2x.png') }}" alt="Logo Mirantte">
        </a>
        <button id="menu-button" class="navbar-toggler d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
          <div id="hamburguer"></div>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <span class="horizontal-line d-xxl-none"></span>

          <div class="navbar-nav du-menu ms-auto align-items-lg-center">
            <li class="nav-item">
              <a class="nav-link d-flex align-items-center gap-lg-2 gap-3 back-to-site" href="{{ route('site.home.index') }}">
                <svg width="24" height="12" transform="rotate(180)" viewBox="0 0 24 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M23.5303 6.53033C23.8232 6.23744 23.8232 5.76257 23.5303 5.46967L18.7574 0.696701C18.4645 0.403807 17.9896 0.403807 17.6967 0.696701C17.4038 0.989594 17.4038 1.46447 17.6967 1.75736L21.9393 6L17.6967 10.2426C17.4038 10.5355 17.4038 11.0104 17.6967 11.3033C17.9896 11.5962 18.4645 11.5962 18.7574 11.3033L23.5303 6.53033ZM-6.55671e-08 6.75L23 6.75L23 5.25L6.55671e-08 5.25L-6.55671e-08 6.75Z" fill="#CF2929"/></svg>
                Voltar para o site
              </a>
            </li>

            <h2 class="du-menu-mobile-title ms-3 d-lg-none">Olá, {{ auth()->user()->first_name }}</h2>

            <?php if(!in_array($request_uri, $dpUris)): ?>
              <li class="nav-item d-block d-lg-none">
                <a 
                  href="{{ route('user.dashboard.index') }}"
                  @class([
                    'nav-link',
                    'active' => \Route::currentRouteName() === 'user.dashboard.index'
                  ])
                >
                  <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.22222 1H1V7.22222H7.22222V1Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M16.9996 1H10.7773V7.22222H16.9996V1Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M16.9996 10.7778H10.7773V17H16.9996V10.7778Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.22222 10.7778H1V17H7.22222V10.7778Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                  Dashboard
                </a>
              </li>
              <li class="nav-item d-block d-lg-none">
                <a
                  href="{{ route('user.favorites.index') }}"
                  @class([
                    'nav-link',
                    'active' => \Route::currentRouteName() === 'user.favorites.index'
                  ])
                >
                  <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-heart"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
                  Favoritos
                </a>
              </li>
              <li class="nav-item d-block d-lg-none">
                <a
                  href="{{ route('user.my-properties.index') }}"
                  @class([
                    'nav-link',
                    'active' => \Route::currentRouteName() === 'user.my-properties.index'
                  ])
                >
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                  Meus imóveis
                </a>
              </li>
              <li class="nav-item d-block d-lg-none">
                <a 
                  href="{{ route('user.profile.index') }}"
                  @class([
                    'nav-link',
                    'active' => \Route::currentRouteName() === 'user.profile.index'
                  ])
                >
                  <svg width="18" height="18" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M14.1668 14.875V13.4583C14.1668 12.7069 13.8683 11.9862 13.337 11.4549C12.8056 10.9235 12.0849 10.625 11.3335 10.625H5.66683C4.91538 10.625 4.19471 10.9235 3.66336 11.4549C3.13201 11.9862 2.8335 12.7069 2.8335 13.4583V14.875" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M8.49984 7.79167C10.0646 7.79167 11.3332 6.52314 11.3332 4.95833C11.3332 3.39353 10.0646 2.125 8.49984 2.125C6.93503 2.125 5.6665 3.39353 5.6665 4.95833C5.6665 6.52314 6.93503 7.79167 8.49984 7.79167Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                  Perfil
                </a>
              </li>
              <li class="nav-item d-block d-lg-none">
                <form method="POST" action="{{ route('site.logout') }}">
                  @csrf
                  <button type="submit" class="nav-link">
                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M11.6667 17H15.2222C15.6937 17 16.1459 16.8127 16.4793 16.4793C16.8127 16.1459 17 15.6937 17 15.2222V2.77778C17 2.30628 16.8127 1.8541 16.4793 1.5207C16.1459 1.1873 15.6937 1 15.2222 1H11.6667" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M5.44336 13.4446L0.998915 9.00011L5.44336 4.55566" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M0.99935 9H11.666" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    Sair
                  </button>
                </form>
              </li>
            <?php else: ?>
              <li class="nav-item d-block d-lg-none">
                <a class="nav-link" href="dp-dashboard.php">
                  <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.22222 1H1V7.22222H7.22222V1Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M16.9996 1H10.7773V7.22222H16.9996V1Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M16.9996 10.7778H10.7773V17H16.9996V10.7778Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.22222 10.7778H1V17H7.22222V10.7778Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                  Dashboard
                </a>
              </li>
              <li class="nav-item d-block d-lg-none">
                <a class="nav-link" href="#">
                  <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M11.6667 17H15.2222C15.6937 17 16.1459 16.8127 16.4793 16.4793C16.8127 16.1459 17 15.6937 17 15.2222V2.77778C17 2.30628 16.8127 1.8541 16.4793 1.5207C16.1459 1.1873 15.6937 1 15.2222 1H11.6667" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M5.44336 13.4446L0.998915 9.00011L5.44336 4.55566" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M0.99935 9H11.666" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                  Sair
                </a>
              </li>
            <?php endif; ?>


            <span class="du-nav-vetical-line d-lg-block d-none"></span>

            <li class="nav-item dropdown order-3 d-lg-flex d-none">
              <a class="nav-link dropdown-toggle d-flex align-items-center gap-lg-1 gap-3" href="#" id="navbarDarkDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                Olá, {{ auth()->user()->first_name }}
              </a>
              <ul id="navbar-dropdown-menu" class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDarkDropdownMenuLink">
                <?php if(!in_array($request_uri, $dpUris)): ?>
                  <li><a class="dropdown-item" href="{{ route('user.favorites.index') }}">Meus favoritos</a></li>
                  <li><a class="dropdown-item" href="{{ route('user.profile.index') }}">Meu perfil</a></li>
                <?php endif; ?>
                <li>
                  <form method="POST" action="{{ route('site.logout') }}">
                    @csrf
                    <button type="submit" class="dropdown-item">
                      Sair
                    </button>
                  </form>
                </li>
              </ul>
            </li>

            
          </div>

        </div>
      </div>
    </nav>
  </header>

  <main>
    <div class="d-flex">

      <div class="nav d-lg-flex d-none flex-column nav-pills du-nav-pills sticky-top" id="du-pills-tab" role="tablist" aria-orientation="vertical">
        <a
          href="{{ route('user.dashboard.index') }}"
          class="nav-link d-flex align-items-center {{ \Route::currentRouteName() === 'user.dashboard.index'  ? 'active' : '' }}"
        >
          <svg width="16" height="16" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.22222 1H1V7.22222H7.22222V1Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M16.9996 1H10.7773V7.22222H16.9996V1Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M16.9996 10.7778H10.7773V17H16.9996V10.7778Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.22222 10.7778H1V17H7.22222V10.7778Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
          Dashboard
        </a>
        <a
          href="{{ route('user.favorites.index') }}"
          class="nav-link d-flex align-items-center {{ \Route::currentRouteName() === 'user.favorites.index' || \Route::currentRouteName() === 'user.favorite-folders.show'  ? 'active' : '' }}"
        >
          <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-heart"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
          Favoritos
        </a>
        <a
          href="{{ route('user.my-properties.index') }}"
          class="nav-link d-flex align-items-center {{ request()->route()->named('user.my-properties.*')  ? 'active' : '' }}"
        >
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
          Meus imóveis
        </a>
        <a
          href="{{ route('user.profile.index') }}"
          class="nav-link d-flex align-items-center {{ \Route::currentRouteName() === 'user.profile.index'  ? 'active' : '' }}"
        >
          <svg width="18" height="18" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M14.1668 14.875V13.4583C14.1668 12.7069 13.8683 11.9862 13.337 11.4549C12.8056 10.9235 12.0849 10.625 11.3335 10.625H5.66683C4.91538 10.625 4.19471 10.9235 3.66336 11.4549C3.13201 11.9862 2.8335 12.7069 2.8335 13.4583V14.875" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M8.49984 7.79167C10.0646 7.79167 11.3332 6.52314 11.3332 4.95833C11.3332 3.39353 10.0646 2.125 8.49984 2.125C6.93503 2.125 5.6665 3.39353 5.6665 4.95833C5.6665 6.52314 6.93503 7.79167 8.49984 7.79167Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
          Perfil
        </a>
        <a class="nav-link d-flex align-items-center cursor-pointer user-panel-logout-button">
          <svg width="16" height="16" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M11.6667 17H15.2222C15.6937 17 16.1459 16.8127 16.4793 16.4793C16.8127 16.1459 17 15.6937 17 15.2222V2.77778C17 2.30628 16.8127 1.8541 16.4793 1.5207C16.1459 1.1873 15.6937 1 15.2222 1H11.6667" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M5.44336 13.4446L0.998915 9.00011L5.44336 4.55566" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M0.99935 9H11.666" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
          Sair

          <form class="user-panel-logout-form" method="POST" action="{{ route('site.logout') }}">
            @csrf
          </form>
        </a>
      </div>
      <!-- <div class="nav d-lg-flex d-none flex-column nav-pills du-nav-pills sticky-top" id="du-pills-tab" role="tablist" aria-orientation="vertical">
        <a href="dp-dashboard.php" class="nav-link active d-flex align-items-center">
          <svg width="16" height="16" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.22222 1H1V7.22222H7.22222V1Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M16.9996 1H10.7773V7.22222H16.9996V1Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M16.9996 10.7778H10.7773V17H16.9996V10.7778Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.22222 10.7778H1V17H7.22222V10.7778Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
          Dashboard
        </a>
        <a href="#" class="nav-link d-flex align-items-center">
          <svg width="16" height="16" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M11.6667 17H15.2222C15.6937 17 16.1459 16.8127 16.4793 16.4793C16.8127 16.1459 17 15.6937 17 15.2222V2.77778C17 2.30628 16.8127 1.8541 16.4793 1.5207C16.1459 1.1873 15.6937 1 15.2222 1H11.6667" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M5.44336 13.4446L0.998915 9.00011L5.44336 4.55566" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M0.99935 9H11.666" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
          Sair
        </a>
      </div> -->


      <div class="du-container">
        <div class="row px-lg-0 px-3">
          <div class="col-12">