<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  
  @yield('head')
  
  <title>@yield('title')</title>

  <script>
    (function(w,d,s,l,i) {
      w[l]=w[l]||[];
      w[l].push({'gtm.start': new Date().getTime(),event:'gtm.js'});
      var f=d.getElementsByTagName(s)[0], j=d.createElement(s), dl=l!='dataLayer'?'&l='+l:'';
      j.async=true;
      j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;
      f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-TTW6HBV');
  </script>

  <meta name="grecaptcha-key" content="{{ config('recaptcha.v3.public_key') }}">
  <link rel="icon" href="{{ asset('assets/img/ico-mirantte.png') }}" sizes="32x32" />
  <link rel="icon" href="{{ asset('assets/img/ico-mirantte.png') }}" sizes="192x192" />
  <link rel="apple-touch-icon" href="{{ asset('assets/img/ico-mirantte.png') }}" />

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="{{ asset('assets/plugins/bootstrap/bootstrap.min.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ asset('assets/plugins/slick/slick.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ asset('assets/plugins/slick/slick-theme.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ asset('assets/plugins/bootstrap-select/bootstrap-select.min.css') }}">

  <link rel="stylesheet" href="{{ mix('/css/style.min.css') }}">

  @yield('css')

  <script src="https://www.google.com/recaptcha/api.js?render={{config('recaptcha.v3.public_key')}}" defer></script>

  @yield('navbar')

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const navbarContainer = document.querySelector('.navbar-container');
      const mainMenu = document.querySelector('.header-main-menu');
      const secondaryMenu = document.querySelector('.header-secondary-menu');
      const headerLogo = document.querySelector('.header-logo');

      let isMobileSetupActive = false;
      let originalHtmlStructure = null; 

      const setupMobileMenu = () => {
        if (isMobileSetupActive) return;
        isMobileSetupActive = true;

        originalHtmlStructure = {
          mainMenuParent: mainMenu.parentNode,
          secondaryMenuParent: secondaryMenu.parentNode,
          mainMenuNextSibling: mainMenu.nextSibling,
          secondaryMenuNextSibling: secondaryMenu.nextSibling
        };

        // Cria o botão hambúrguer no navbar-container
        const menuButton = document.createElement('button');
        menuButton.id = 'menu-button';
        menuButton.className = 'navbar-toggler';
        menuButton.type = 'button';
        menuButton.innerHTML = '<div id="hamburguer"></div>';
        headerLogo.insertAdjacentElement('afterend', menuButton);

        // Cria o wrapper para os menus laterais
        const navWrapper = document.createElement('div');
        navWrapper.className = 'mobile-nav-wrapper';
        navbarContainer.appendChild(navWrapper); // Adiciona o wrapper como filho do navbar-container

        // Cria o header interno do menu lateral (com logo e botão de fechar)
        const menuHeader = document.createElement('div');
        menuHeader.className = 'menu-header';
        navWrapper.appendChild(menuHeader);

        const menuHeaderLogo = headerLogo.cloneNode(true); // Clona o logo original
        menuHeader.appendChild(menuHeaderLogo);

        const closeButton = document.createElement('button');
        closeButton.className = 'menu-close-button';
        closeButton.type = 'button';
        closeButton.innerHTML = '<div class="close-icon"></div>';
        menuHeader.appendChild(closeButton);

        // Move os menus para dentro do wrapper
        navWrapper.appendChild(mainMenu);
        navWrapper.appendChild(secondaryMenu);
        
        // Event listeners
        menuButton.addEventListener('click', toggleMobileMenu);
        menuButton.addEventListener('touchstart', toggleMobileMenu);
        closeButton.addEventListener('click', toggleMobileMenu);
        closeButton.addEventListener('touchstart', toggleMobileMenu);
      };

      const destroyMobileMenu = () => {
        if (!isMobileSetupActive) return;
        isMobileSetupActive = false;

        const menuButton = document.getElementById('menu-button');
        const navWrapper = document.querySelector('.mobile-nav-wrapper');
        const closeButton = document.querySelector('.menu-close-button');
        const menuHeader = document.querySelector('.menu-header');

        // Remove listeners
        if (menuButton) {
            menuButton.removeEventListener('click', toggleMobileMenu);
            menuButton.removeEventListener('touchstart', toggleMobileMenu);
        }
        if (closeButton) {
            closeButton.removeEventListener('click', toggleMobileMenu);
            closeButton.removeEventListener('touchstart', toggleMobileMenu);
        }

        // Restaura a estrutura original
        if (originalHtmlStructure) {
          originalHtmlStructure.mainMenuParent.insertBefore(mainMenu, originalHtmlStructure.mainMenuNextSibling);
          originalHtmlStructure.secondaryMenuParent.insertBefore(secondaryMenu, originalHtmlStructure.secondaryMenuNextSibling);
        } else {
           navbarContainer.appendChild(mainMenu);
           navbarContainer.appendChild(secondaryMenu);
        }
        
        // Remove elementos criados dinamicamente
        if (navWrapper && navbarContainer.contains(navWrapper)) {
            if (menuHeader && navWrapper.contains(menuHeader)) {
                navWrapper.removeChild(menuHeader);
            }
            navbarContainer.removeChild(navWrapper);
        }
        if (menuButton && menuButton.parentNode) {
            menuButton.parentNode.removeChild(menuButton);
        }
        
        navbarContainer.classList.remove('opened');
        document.body.style.overflowY = 'auto';
      };

      const toggleMobileMenu = (event) => {
        if (event.type === 'touchstart') event.preventDefault();
        navbarContainer.classList.toggle('opened');
        document.body.style.overflowY = navbarContainer.classList.contains('opened') ? 'hidden' : 'auto';
      };

      const checkMenuState = () => {
        if (window.innerWidth <= 1399) {
          setupMobileMenu();
        } else {
          destroyMobileMenu();
        }
      };

      checkMenuState();
      window.addEventListener('resize', checkMenuState);
    });
  </script>
</head>

<body class="bg-white">
  <noscript>
    <iframe
      src="https://www.googletagmanager.com/ns.html?id=GTM-TTW6HBV"
      height="0"
      width="0"
      style="display:none;visibility:hidden"
    ></iframe>
  </noscript>
  
  <header>
    <nav class="navbar-container">
      <div class="header-logo">
        <a href="{{ route('site.home.index') }}">
          @if($darkMenu)
            <img
              class="mirantte-header-logo logo-white"
              src="{{ asset('assets/img/mirantte_logo_white@3x.png') }}"
              alt="Logo Mirantte"
            />

            <picture>
              <source
                srcset="{{ asset('assets/img/mirantte_logo@2x.webp') }}"
                type="image/webp"
              />
              <img
                class="mirantte-header-logo"
                src="{{ asset('assets/img/mirantte_logo@2x.png') }}"
                alt="Logo Mirantte"
              />
            </picture>
          @else
            <picture>
              <source
                srcset="{{ asset('assets/img/mirantte_logo@2x.webp') }}"
                type="image/webp"
              />
              <img
                class="mirantte-header-logo"
                src="{{ asset('assets/img/mirantte_logo@2x.png') }}"
                alt="Logo Mirantte"
              />
            </picture>
          @endif
        </a>
      </div>

      <ul class="header-main-menu">
        <li><a href="{{ route('site.properties.index.rent') }}">Alugar</a></li>
        <li><a href="{{ route('site.properties.index.buy') }}">Comprar</a></li>
        <li><a href="#">Quem somos</a></li>
        <li><a href="{{ route('site.blog.index') }}" target="_blank">Blog</a></li>
        <li><a href="{{ route('site.contact.index') }}">Contato</a></li>
        <li>
          <div class="dropdown">
              <button
                class="btn btn-main btn-menu-xxl dropdown-toggle align-items-center d-flex"
                type="button"
                id="dropdownMenuButton"
                data-bs-toggle="dropdown"
                data-toggle="dropdown"
                aria-haspopup="true"
                aria-expanded="false"
              >
                <div class="text-btn-xxl">
                  Anuncie grátis
                </div>
              </button>

              <div class="dropdown-menu dropdown-navbar" aria-labelledby="dropdownMenuButton">
                <a class="dropdown-item" href="{{ route('site.announce.index') }}">Anunciar para venda</a>
                <a class="dropdown-item" href="{{ route('site.administration.index') }}">Anunciar para locação</a>
              </div>
          </div>
        </li>
      </ul>

      <ul class="header-secondary-menu">
        @if(auth()->check() && auth()->user()->role->name === 'site')
          <li>
            <a href="{{ route('user.favorites.index') }}">
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="16"
                height="16"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
                class="header-menu-icon"
              >
                  <path
                    d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"
                  ></path>
              </svg>
              Favoritos
            </a>
          </li>
        @endif

        <li>
          <a href="#tenantAreaModal" data-bs-toggle="modal" role="button">
            <svg
              width="16"
              height="16"
              viewBox="0 0 17 17"
              fill="none"
              xmlns="http://www.w3.org/2000/svg"
              class="header-menu-icon"
            >
              <path
                d="M14.1668 14.875V13.4583C14.1668 12.7069 13.8683 11.9862 13.337 11.4549C12.8056 10.9235 12.0849 10.625 11.3335 10.625H5.66683C4.91538 10.625 4.19471 10.9235 3.66336 11.4549C3.13201 11.9862 2.8335 12.7069 2.8335 13.4583V14.875"
                stroke="currentColor"
                stroke-width="1.5"
                stroke-linecap="round"
                stroke-linejoin="round"
              />
              <path
                d="M8.49984 7.79167C10.0646 7.79167 11.3332 6.52314 11.3332 4.95833C11.3332 3.39353 10.0646 2.125 8.49984 2.125C6.93503 2.125 5.6665 3.39353 5.6665 4.95833C5.6665 6.52314 6.93503 7.79167 8.49984 7.79167Z"
                stroke="currentColor"
                stroke-width="1.5"
                stroke-linecap="round"
                stroke-linejoin="round"
              />
            </svg>
            Área do inquilino
          </a>
        </li>

        @guest
          <li>
            <a href="#loginModal" data-bs-toggle="modal" role="button">
              <svg
                width="16"
                height="16"
                viewBox="0 0 16 16"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
                class="header-menu-icon"
              >
                <path
                  d="M10.25 1.25H13.25C13.6478 1.25 14.0294 1.40804 14.3107 1.68934C14.592 1.97064 14.75 2.35218 14.75 2.75V13.25C14.75 13.6478 14.592 14.0294 14.3107 14.3107C14.0294 14.592 13.6478 14.75 13.25 14.75H10.25"
                  stroke="currentColor"
                  stroke-width="1.5"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                />
                <path
                  d="M6.5 11.75L10.25 8L6.5 4.25"
                  stroke="currentColor"
                  stroke-width="1.5"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                />
                <path
                  d="M10.25 8H1.25"
                  stroke="currentColor"
                  stroke-width="1.5"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                />
              </svg>
              Entrar
            </a>
          </li>
        @endguest
      </ul>
    </nav>
  </header>