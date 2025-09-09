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
  
  <link rel="stylesheet" href="{{ asset('assets/plugins/datatables/datatables.min.css') }}">
  <link rel="stylesheet" href="{{ mix('/css/cms-style.min.css') }}">
  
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
        <a class="navbar-brand p-0" href="{{ route('cms.dashboard.index') }}">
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

            <h2 class="du-menu-mobile-title ms-3 d-lg-none">Olá, {{ auth()->user()->name }}</h2>

            <li class="nav-item d-block d-lg-none">
              <a
                class="nav-link {{ request()->route()->named('cms.dashboard.*') ? 'active' : '' }}"
                href="{{ route('cms.dashboard.index') }}"
              >
                <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.22222 1H1V7.22222H7.22222V1Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M16.9996 1H10.7773V7.22222H16.9996V1Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M16.9996 10.7778H10.7773V17H16.9996V10.7778Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.22222 10.7778H1V17H7.22222V10.7778Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Dashboard
              </a>
            </li>
            <li class="nav-item d-block d-lg-none">
              <a
                class="nav-link {{ request()->route()->named('cms.properties.*') ? 'active' : '' }}"
                href="{{ route('cms.properties.index') }}"
              >
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                Imóveis
              </a>
            </li>
            <li class="nav-item d-block d-lg-none">
              <a
                class="nav-link {{ request()->route()->named('cms.launchs.*') ? 'active' : '' }}"
                href="{{ route('cms.launchs.index') }}"
              >
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                Lançamentos
              </a>
            </li>
            <li class="nav-item d-block d-lg-none">
              <a
                class="nav-link {{ request()->route()->named('cms.testimonials.*') ? 'active' : '' }}"
                href="{{ route('cms.testimonials.index') }}"
              >
                <svg width="19" height="19" viewBox="0 0 19 19" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M16.625 11.875C16.625 12.2949 16.4582 12.6977 16.1613 12.9946C15.8643 13.2915 15.4616 13.4583 15.0417 13.4583H5.54167L2.375 16.625V3.95833C2.375 3.53841 2.54181 3.13568 2.83875 2.83875C3.13568 2.54181 3.53841 2.375 3.95833 2.375H15.0417C15.4616 2.375 15.8643 2.54181 16.1613 2.83875C16.4582 3.13568 16.625 3.53841 16.625 3.95833V11.875Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Depoimentos
              </a>
            </li>
            <li class="nav-item d-block d-lg-none">
              <a
                class="nav-link {{ request()->route()->named('cms.site-users.*') ? 'active' : '' }}"
                href="{{ route('cms.site-users.index') }}"
              >
              <svg width="18" height="18" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M14.1668 14.875V13.4583C14.1668 12.7069 13.8683 11.9862 13.337 11.4549C12.8056 10.9235 12.0849 10.625 11.3335 10.625H5.66683C4.91538 10.625 4.19471 10.9235 3.66336 11.4549C3.13201 11.9862 2.8335 12.7069 2.8335 13.4583V14.875" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M8.49984 7.79167C10.0646 7.79167 11.3332 6.52314 11.3332 4.95833C11.3332 3.39353 10.0646 2.125 8.49984 2.125C6.93503 2.125 5.6665 3.39353 5.6665 4.95833C5.6665 6.52314 6.93503 7.79167 8.49984 7.79167Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Usuários do site
              </a>
            </li>
            <li class="nav-item d-block d-lg-none">
              <a
                class="nav-link {{ request()->route()->named('cms.newsletters.*') ? 'active' : '' }}"
                href="{{ route('cms.newsletters.index') }}"
              >
                <svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2.83366 2.83334H14.167C14.9462 2.83334 15.5837 3.47084 15.5837 4.25V12.75C15.5837 13.5292 14.9462 14.1667 14.167 14.1667H2.83366C2.05449 14.1667 1.41699 13.5292 1.41699 12.75V4.25C1.41699 3.47084 2.05449 2.83334 2.83366 2.83334Z" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/><path d="M15.5837 4.25L8.50033 9.20833L1.41699 4.25" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Newsletter
              </a>
            </li>
            <li class="nav-item d-block d-lg-none">
              <a
                class="nav-link {{ request()->route()->named('cms.agencies.*') ? 'active' : '' }}"
                href="{{ route('cms.agencies.index') }}"
              >
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                Agências
              </a>
            </li>
            <li class="nav-item d-block d-lg-none">
              <form method="POST" action="{{ route('cms.logout') }}">
                @csrf
                <button type="submit" class="nav-link">
                  <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M11.6667 17H15.2222C15.6937 17 16.1459 16.8127 16.4793 16.4793C16.8127 16.1459 17 15.6937 17 15.2222V2.77778C17 2.30628 16.8127 1.8541 16.4793 1.5207C16.1459 1.1873 15.6937 1 15.2222 1H11.6667" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M5.44336 13.4446L0.998915 9.00011L5.44336 4.55566" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M0.99935 9H11.666" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                  Sair
                </button>
              </form>
            </li>

            <span class="du-nav-vetical-line d-lg-block d-none"></span>

            <li class="nav-item dropdown order-3 d-lg-flex d-none">
              <a class="nav-link dropdown-toggle d-flex align-items-center gap-lg-1 gap-3" href="#" id="navbarDarkDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                Olá, {{ auth()->user()->name }}
              </a>
              <ul id="navbar-dropdown-menu" class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDarkDropdownMenuLink">
                <li>
                  <form method="POST" action="{{ route('cms.logout') }}">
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
          class="nav-link d-flex align-items-center {{ request()->route()->named('cms.dashboard.*') ? 'active' : '' }}"
        >
          <svg width="16" height="16" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.22222 1H1V7.22222H7.22222V1Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M16.9996 1H10.7773V7.22222H16.9996V1Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M16.9996 10.7778H10.7773V17H16.9996V10.7778Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.22222 10.7778H1V17H7.22222V10.7778Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
          Dashboard
        </a>
        <a
          href="{{ route('cms.properties.index') }}"
          class="nav-link d-flex align-items-center {{ request()->route()->named('cms.properties.*') ? 'active' : '' }}"
        >
          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
          Imóveis
        </a>
        <a
          href="{{ route('cms.launchs.index') }}"
          class="nav-link d-flex align-items-center {{ request()->route()->named('cms.launchs.*') ? 'active' : '' }}"
        >
          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
          Lançamentos
        </a>
        <!-- <a href="/cms/paginas" class="nav-link d-flex align-items-center">
          <svg width="18" height="18" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M14.1668 14.875V13.4583C14.1668 12.7069 13.8683 11.9862 13.337 11.4549C12.8056 10.9235 12.0849 10.625 11.3335 10.625H5.66683C4.91538 10.625 4.19471 10.9235 3.66336 11.4549C3.13201 11.9862 2.8335 12.7069 2.8335 13.4583V14.875" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M8.49984 7.79167C10.0646 7.79167 11.3332 6.52314 11.3332 4.95833C11.3332 3.39353 10.0646 2.125 8.49984 2.125C6.93503 2.125 5.6665 3.39353 5.6665 4.95833C5.6665 6.52314 6.93503 7.79167 8.49984 7.79167Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
          Páginas
        </a> -->
        <a
          href="{{ route('cms.testimonials.index') }}"
          class="nav-link d-flex align-items-center {{ request()->route()->named('cms.testimonials.*') ? 'active' : '' }}"
        >
          <svg width="19" height="19" viewBox="0 0 19 19" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M16.625 11.875C16.625 12.2949 16.4582 12.6977 16.1613 12.9946C15.8643 13.2915 15.4616 13.4583 15.0417 13.4583H5.54167L2.375 16.625V3.95833C2.375 3.53841 2.54181 3.13568 2.83875 2.83875C3.13568 2.54181 3.53841 2.375 3.95833 2.375H15.0417C15.4616 2.375 15.8643 2.54181 16.1613 2.83875C16.4582 3.13568 16.625 3.53841 16.625 3.95833V11.875Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
          Depoimentos
        </a>
        <a
          href="{{ route('cms.site-users.index') }}"
          class="nav-link d-flex align-items-center {{ request()->route()->named('cms.site-users.*') ? 'active' : '' }}"
        >
          <svg width="18" height="18" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M14.1668 14.875V13.4583C14.1668 12.7069 13.8683 11.9862 13.337 11.4549C12.8056 10.9235 12.0849 10.625 11.3335 10.625H5.66683C4.91538 10.625 4.19471 10.9235 3.66336 11.4549C3.13201 11.9862 2.8335 12.7069 2.8335 13.4583V14.875" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M8.49984 7.79167C10.0646 7.79167 11.3332 6.52314 11.3332 4.95833C11.3332 3.39353 10.0646 2.125 8.49984 2.125C6.93503 2.125 5.6665 3.39353 5.6665 4.95833C5.6665 6.52314 6.93503 7.79167 8.49984 7.79167Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
          Usuários do site
        </a>
        <a
          href="{{ route('cms.newsletters.index') }}"
          class="nav-link d-flex align-items-center {{ request()->route()->named('cms.newsletters.*') ? 'active' : '' }}"
        >
          <svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2.83366 2.83334H14.167C14.9462 2.83334 15.5837 3.47084 15.5837 4.25V12.75C15.5837 13.5292 14.9462 14.1667 14.167 14.1667H2.83366C2.05449 14.1667 1.41699 13.5292 1.41699 12.75V4.25C1.41699 3.47084 2.05449 2.83334 2.83366 2.83334Z" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/><path d="M15.5837 4.25L8.50033 9.20833L1.41699 4.25" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
          Newsletter
        </a>
        <!-- <a
          href="/cms/configuracoes"
          class="nav-link d-flex align-items-center"
        >
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="feather feather-settings"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>  
          Configurações
        </a> -->
        <a
          href="{{ route('cms.agencies.index') }}"
          class="nav-link d-flex align-items-center {{ request()->route()->named('cms.agencies.*') ? 'active' : '' }}"
        >
          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
          Agências
        </a>
        <form method="POST" action="{{ route('cms.logout') }}">
          @csrf
          <button type="submit" class="nav-link d-flex align-items-center">
            <svg width="16" height="16" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M11.6667 17H15.2222C15.6937 17 16.1459 16.8127 16.4793 16.4793C16.8127 16.1459 17 15.6937 17 15.2222V2.77778C17 2.30628 16.8127 1.8541 16.4793 1.5207C16.1459 1.1873 15.6937 1 15.2222 1H11.6667" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M5.44336 13.4446L0.998915 9.00011L5.44336 4.55566" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M0.99935 9H11.666" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            Sair
          </button>
        </form>
      </div>

      <div class="du-container">
        <div class="row px-lg-0 px-3">
          <div class="col-12">
            <div class="cms-alert">
                @include('_partials.alerts')
            </div>
