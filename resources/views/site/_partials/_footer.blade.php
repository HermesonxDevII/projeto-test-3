  <style>
      #cookie-modal {
          position: fixed;
          bottom: 50px;
          left: 100px;
          right: 100px;
          height: 97px;
          border-radius: 10px;
          background: #FFF;
          display: flex;
          align-items: center;
          justify-content: space-between;
          padding: 20px;
          box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
          z-index: 100;
      }

      #cookie-modal p {
          font-family: 'DM Sans', sans-serif;
          font-weight: 400;
          font-size: 16px;
          line-height: 21.28px;
          letter-spacing: 0%;
          color: #404040;
          margin: 0;
          flex: 1;
          padding-right: 70px;
      }

      #cookie-modal a {
          color: #B20101;
          text-decoration: none;
      }

      #cookie-accept {
          width: 121px;
          height: 47px;
          border-radius: 50px;
          background: #CF2929;
          color: #FFF;
          border: none;
          font-family: 'DM Sans', sans-serif;
          font-size: 16px;
          cursor: pointer;
      }

    @media (max-width: 600px) {
          #cookie-modal {
              bottom: 20px;
              left: 10px;
              right: 10px;
              height: auto;
              padding: 15px;
              flex-direction: column;
              align-items: center;
              text-align: center;
              gap: 10px;
          }

          #cookie-modal p {
              font-size: 16px;
              padding-right: 0;
              text-align: center;
          }

          #cookie-accept {
              width: 121px;
              max-width: 200px;
              height: 40px;
              font-size: 16px;
          }
    }

    .logo-mirantte {
        width: 11rem;
        height: 2.125rem;
    }

    @media (max-width: 991px) {
        .logo-mirantte {
            max-height: 40px;
        }

        .logo-loft {
            max-height: 60px;
        }
    }
  </style>

  <footer id="footer">
      <div class="container">
          @if (session('newsletter_success'))
              <div class="alert alert-success alert-dismissible fade show mb-5" role="alert">
                  {{ session('newsletter_success') }}
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
          @endif
          <form class="form-ajax" id="newsletter-footer-form" method="POST"
              action="{{ route('site.newsletter.email.store') }}">
                <div class="d-flex flex-lg-row flex-column justify-content-lg-between px-sm-0 px-3">

                    <div class="d-flex align-items-center gap-3 mx-lg-0 mx-auto mb-4">
                    <img src="{{ asset('assets/img/mirantte_logo_white.png') }}" alt="Logo da Mirantte"
                            class="logo-mirantte" loading="lazy">
                    <img src="{{ asset('assets/img/tecnologia_loft.svg') }}" alt="Logo da Loft"
                            class="logo-loft" loading="lazy">
                    </div>

                    <div class="d-inline-flex flex-lg-row flex-column text-lg-start text-center align-self-start mx-auto mx-lg-0">
                        <p class="newsletter-text-footer">
                            <strong>Fique por dentro das novidades!</strong>
                            <br class="d-lg-none">
                            Cadastre-se na newsletter
                        </p>
                        <div class="input-group newsletter-input-group">
                            <input 
                                type="email" 
                                name="email_newsletter"
                                class="form-control {{ $errors->has('email_newsletter') ? 'is-invalid' : '' }}"
                                id="newsletter-email-input" 
                                placeholder="Insira seu email" 
                                aria-label="Insira seu email"
                                aria-describedby="button-addon2"
                            >
                            <span class="input-group-text">
                                <button class="btn btn-main rounded-pill" type="submit"
                                    id="button-addon2">Cadastrar</button>
                            </span>
                            <div class="invalid-feedback text-warning">{{ $errors->first('email') }}</div>
                        </div>
                    </div>
                </div>
          </form>

          <div
              class="nav-footer-group text-lg-start text-center d-flex flex-lg-row flex-column justify-content-between px-sm-0 px-3">
              <ul class="d-flex flex-lg-row flex-column navbar-nav navbar-menu">
                  <li class="nav-item">
                      <a class="nav-link" href="{{ route('site.properties.index.rent') }}">Alugar</a>
                  </li>
                  <li class="nav-item">
                      <a class="nav-link" href="{{ route('site.properties.index.buy') }}">Comprar</a>
                  </li>
                  <li class="nav-item">
                      <a class="nav-link" href="{{ route('site.administration.index') }}">Administração</a>
                  </li>
                  <li class="nav-item">
                      <a class="nav-link" href="{{ route('site.about-us.index') }}">Quem somos</a>
                  </li>
                  <li class="nav-item">
                      <a class="nav-link" href="{{ route('site.blog.index') }}">Blog</a>
                  </li>
                  <li class="nav-item">
                      <a class="nav-link" href="{{ route('site.contact.index') }}">Contato</a>
                  </li>
                  <li class="nav-item">
                      <a class="nav-link" href="{{ route('site.work-with-us.index') }}">Trabalhe Conosco</a>
                  </li>
                  <li class="nav-item d-lg-block d-none">
                      <a class="btn btn-white rounded-pill px-3" href="{{ route('site.announce.index') }}">Anuncie
                          grátis</a>
                  </li>
              </ul>
              <div class="d-flex flex-lg-row flex-column navbar-nav navbar-options">
                  <li class="nav-item align-self-lg-start align-self-center">
                      <a class="nav-link d-flex align-items-center gap-1" href="#loginModal" data-bs-toggle="modal"
                          role="button">
                          <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                              xmlns="http://www.w3.org/2000/svg">
                              <path
                                  d="M10.25 1.25H13.25C13.6478 1.25 14.0294 1.40804 14.3107 1.68934C14.592 1.97064 14.75 2.35218 14.75 2.75V13.25C14.75 13.6478 14.592 14.0294 14.3107 14.3107C14.0294 14.592 13.6478 14.75 13.25 14.75H10.25"
                                  stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                              <path d="M6.5 11.75L10.25 8L6.5 4.25" stroke="white" stroke-width="1.5"
                                  stroke-linecap="round" stroke-linejoin="round" />
                              <path d="M10.25 8H1.25" stroke="white" stroke-width="1.5" stroke-linecap="round"
                                  stroke-linejoin="round" />
                          </svg>
                          Entrar
                      </a>
                  </li>
                  <li class="nav-item align-self-lg-start align-self-center">
                      <a class="nav-link d-flex align-items-center gap-1" href="#tenantAreaModal" data-bs-toggle="modal"
                          role="button">
                          <svg width="16" height="16" viewBox="0 0 17 17" fill="none"
                              xmlns="http://www.w3.org/2000/svg">
                              <path
                                  d="M14.1668 14.875V13.4583C14.1668 12.7069 13.8683 11.9862 13.337 11.4549C12.8056 10.9235 12.0849 10.625 11.3335 10.625H5.66683C4.91538 10.625 4.19471 10.9235 3.66336 11.4549C3.13201 11.9862 2.8335 12.7069 2.8335 13.4583V14.875"
                                  stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                              <path
                                  d="M8.49984 7.79167C10.0646 7.79167 11.3332 6.52314 11.3332 4.95833C11.3332 3.39353 10.0646 2.125 8.49984 2.125C6.93503 2.125 5.6665 3.39353 5.6665 4.95833C5.6665 6.52314 6.93503 7.79167 8.49984 7.79167Z"
                                  stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                          </svg>
                          Área do inquilino
                      </a>
                  </li>
                  <li class="nav-item d-lg-none d-block">
                      <a class="btn w-100 btn-white rounded-pill px-3"
                          href="{{ route('site.announce.index') }}">Anuncie grátis</a>
                  </li>
              </div>
          </div>

          <hr>

          <div class="footer-end d-flex flex-lg-row flex-column justify-content-between align-items-center text-white">
              <ul class="list-inline mx-lg-0 mx-auto mb-0">
                  {{-- <li class="list-inline-item">
            <a href="privacy-terms.php">Termos gerais</a>
          </li> --}}
                  <li class="list-inline-item">
                      <a href="{{ route('site.privacy.index') }}">Política de privacidade</a>
                  </li>
              </ul>
              <div
                  class="d-flex flex-lg-row flex-column justify-content-lg-center align-items-lg-start align-items-center">
                  <p class="social-medias-text">Acompanhe nas redes</p>
                  <div class="d-flex gap-4 ms-lg-3">
                      <a href="https://www.youtube.com/channel/UCmTkAWUPxiM-zxXf5qIXNyw" target="_blank"
                          rel="noopener noreferrer">
                          <svg width="23" height="16" viewBox="0 0 23 16" fill="none"
                              xmlns="http://www.w3.org/2000/svg">
                              <path
                                  d="M22.0622 7.93106C22.0622 7.87688 22.0622 7.81533 22.0597 7.74392C22.0572 7.54447 22.0523 7.32041 22.0474 7.08156C22.0277 6.39458 21.9932 5.71006 21.9391 5.06494C21.8652 4.17605 21.7568 3.4349 21.6091 2.87842C21.4532 2.29769 21.1476 1.76805 20.7229 1.34244C20.2981 0.916822 19.7691 0.610147 19.1887 0.453062C18.4918 0.265928 17.1277 0.1502 15.2071 0.0787934C14.2936 0.0443213 13.3161 0.0221605 12.3386 0.00984903C11.9963 0.00492444 11.6787 0.0024623 11.393 0H10.6691C10.3835 0.0024623 10.0659 0.00492444 9.72361 0.00984903C8.74608 0.0221605 7.76854 0.0443213 6.85503 0.0787934C4.93444 0.152662 3.56787 0.26839 2.8735 0.453062C2.29289 0.609762 1.76367 0.916307 1.33886 1.34198C0.914051 1.76765 0.608581 2.2975 0.453063 2.87842C0.302862 3.4349 0.196984 4.17605 0.123115 5.06494C0.0689443 5.71006 0.0344721 6.39458 0.0147737 7.08156C0.00738685 7.32041 0.00492455 7.54447 0.00246226 7.74392C0.00246226 7.81533 0 7.87688 0 7.93106V8.06894C0 8.12311 -3.76083e-08 8.18467 0.00246226 8.25608C0.00492455 8.45552 0.00984915 8.67959 0.0147737 8.91844C0.0344721 9.60542 0.0689443 10.2899 0.123115 10.9351C0.196984 11.8239 0.305325 12.5651 0.453063 13.1216C0.768236 14.301 1.69406 15.2318 2.8735 15.5469C3.56787 15.7341 4.93444 15.8498 6.85503 15.9212C7.76854 15.9557 8.74608 15.9778 9.72361 15.9901C10.0659 15.9951 10.3835 15.9975 10.6691 16H11.393C11.6787 15.9975 11.9963 15.9951 12.3386 15.9901C13.3161 15.9778 14.2936 15.9557 15.2071 15.9212C17.1277 15.8473 18.4943 15.7316 19.1887 15.5469C20.3681 15.2318 21.2939 14.3035 21.6091 13.1216C21.7593 12.5651 21.8652 11.8239 21.9391 10.9351C21.9932 10.2899 22.0277 9.60542 22.0474 8.91844C22.0548 8.67959 22.0572 8.45552 22.0597 8.25608C22.0597 8.18467 22.0622 8.12311 22.0622 8.06894V7.93106ZM20.2893 8.05909C20.2893 8.1108 20.2893 8.16743 20.2869 8.23392C20.2844 8.42598 20.2795 8.63773 20.2745 8.86673C20.2573 9.5217 20.2228 10.1767 20.1711 10.7849C20.1046 11.5777 20.0111 12.2278 19.8954 12.6636C19.7427 13.2324 19.2945 13.683 18.7282 13.8332C18.2111 13.9711 16.9086 14.0819 15.1382 14.1484C14.2419 14.1828 13.2767 14.205 12.3139 14.2173C11.9766 14.2222 11.6639 14.2247 11.3832 14.2247H10.679L9.74823 14.2173C8.78547 14.205 7.82271 14.1828 6.92398 14.1484C5.15359 14.0794 3.84857 13.9711 3.33395 13.8332C2.76762 13.6805 2.31948 13.2324 2.16682 12.6636C2.05109 12.2278 1.95753 11.5777 1.89104 10.7849C1.83934 10.1767 1.80733 9.5217 1.78763 8.86673C1.78024 8.63773 1.77778 8.42351 1.77532 8.23392C1.77532 8.16743 1.77285 8.10834 1.77285 8.05909V7.9409C1.77285 7.8892 1.77285 7.83256 1.77532 7.76608C1.77778 7.57402 1.7827 7.36226 1.78763 7.13327C1.80486 6.4783 1.83934 5.82333 1.89104 5.21514C1.95753 4.42228 2.05109 3.77224 2.16682 3.33641C2.31948 2.76762 2.76762 2.31702 3.33395 2.16682C3.85103 2.02893 5.15359 1.91813 6.92398 1.85165C7.82025 1.81717 8.78547 1.79501 9.74823 1.7827C10.0856 1.77778 10.3983 1.77532 10.679 1.77532H11.3832L12.3139 1.7827C13.2767 1.79501 14.2395 1.81717 15.1382 1.85165C16.9086 1.92059 18.2136 2.02893 18.7282 2.16682C19.2945 2.31948 19.7427 2.76762 19.8954 3.33641C20.0111 3.77224 20.1046 4.42228 20.1711 5.21514C20.2228 5.82333 20.2548 6.4783 20.2745 7.13327C20.2819 7.36226 20.2844 7.57648 20.2869 7.76608C20.2869 7.83256 20.2893 7.89166 20.2893 7.9409V8.05909ZM8.83964 11.2995L14.5522 7.97538L8.83964 4.70052V11.2995Z"
                                  fill="white" />
                          </svg>
                      </a>

                      <a href="https://www.linkedin.com/company/mirantte-solucoes-imobiliarias/" target="_blank"
                          rel="noopener noreferrer">
                          <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                              xmlns="http://www.w3.org/2000/svg">
                              <path
                                  d="M0.362012 16H3.36201V4.9H0.362012V16ZM1.86201 0C0.862012 0 0.0620117 0.8 0.0620117 1.8C0.0620117 2.8 0.862012 3.6 1.86201 3.6C2.86201 3.6 3.66201 2.8 3.66201 1.8C3.66201 0.8 2.86201 0 1.86201 0ZM8.46201 6.6V4.9H5.46201V16H8.46201V10.3C8.46201 7.1 12.562 6.9 12.562 10.3V16H15.562V9.2C15.562 3.8 9.86201 4 8.46201 6.6Z"
                                  fill="white" />
                          </svg>
                      </a>

                      <a href="https://www.facebook.com/Mirantte/" target="_blank" rel="noopener noreferrer">
                          <svg width="10" height="16" viewBox="0 0 10 16" fill="none"
                              xmlns="http://www.w3.org/2000/svg">
                              <path
                                  d="M8.56951 8.9995L9.01401 6.104H6.23551V4.225C6.23551 3.433 6.62351 2.6605 7.86801 2.6605H9.13101V0.1955C9.13101 0.1955 7.98501 0 6.88901 0C4.60101 0 3.10551 1.387 3.10551 3.8975V6.1045H0.562012V9H3.10551V16H6.23551V9L8.56951 8.9995Z"
                                  fill="white" />
                          </svg>
                      </a>

                      <a href="https://www.instagram.com/mirantteimobiliaria/" target="_blank"
                          rel="noopener noreferrer">
                          <svg width="17" height="16" viewBox="0 0 17 16" fill="none"
                              xmlns="http://www.w3.org/2000/svg">
                              <path
                                  d="M8.13135 0C5.95658 0 5.68554 0.0105013 4.83444 0.0465058C3.97983 0.0885111 3.40176 0.221028 2.89169 0.419052C2.35786 0.620588 1.8744 0.936125 1.47502 1.34367C1.06634 1.74212 0.750623 2.22584 0.5504 2.76035C0.352375 3.27041 0.219859 3.84848 0.177853 4.70309C0.139349 5.55469 0.131348 5.82523 0.131348 8C0.131348 10.1748 0.141849 10.4458 0.177853 11.2969C0.219859 12.149 0.352375 12.7296 0.5504 13.2397C0.751935 13.7735 1.06747 14.257 1.47502 14.6563C1.87346 15.065 2.35719 15.3807 2.89169 15.5809C3.40176 15.7765 3.98233 15.9115 4.83444 15.9535C5.68604 15.992 5.95658 16 8.13135 16C10.3061 16 10.5772 15.9895 11.4283 15.9535C12.2804 15.9115 12.8609 15.776 13.371 15.5809C13.9048 15.3794 14.3883 15.0639 14.7877 14.6563C15.1969 14.2583 15.5127 13.7745 15.7123 13.2397C15.9078 12.7296 16.0428 12.149 16.0848 11.2969C16.1233 10.4453 16.1313 10.1748 16.1313 8C16.1313 5.82523 16.1208 5.55419 16.0848 4.70309C16.0428 3.85098 15.9073 3.26741 15.7123 2.76035C15.5108 2.22651 15.1952 1.74305 14.7877 1.34367C14.3897 0.934462 13.9058 0.618667 13.371 0.419052C12.8609 0.221028 12.2804 0.0885111 11.4283 0.0465058C10.5767 0.008001 10.3061 0 8.13135 0ZM8.13135 1.44018C10.2671 1.44018 10.5221 1.45068 11.3663 1.48669C12.1448 1.52319 12.5689 1.65321 12.8504 1.76322C13.1985 1.8917 13.5135 2.09619 13.7726 2.3618C14.0377 2.61974 14.2414 2.93404 14.3686 3.28141C14.4786 3.56295 14.6087 3.987 14.6452 4.7656C14.6812 5.6097 14.6917 5.86523 14.6917 8.0005C14.6917 10.1358 14.6812 10.3913 14.6422 11.2354C14.6002 12.014 14.4701 12.4381 14.3606 12.7196C14.2091 13.0951 14.0401 13.3577 13.7611 13.6417C13.5011 13.9056 13.1863 14.1092 12.8389 14.2378C12.5609 14.3478 12.1308 14.4778 11.3492 14.5143C10.5006 14.5503 10.2506 14.5608 8.10935 14.5608C5.96808 14.5608 5.71855 14.5503 4.86894 14.5113C4.09034 14.4693 3.66079 14.3393 3.37925 14.2298C2.99921 14.0783 2.73867 13.9092 2.45964 13.6302C2.1781 13.3487 1.99908 13.0806 1.86106 12.7081C1.74905 12.4301 1.62103 12 1.57953 11.2184C1.55103 10.3798 1.53752 10.1198 1.53752 7.9885C1.53752 5.85823 1.55103 5.5977 1.57953 4.74859C1.62103 3.967 1.74905 3.53794 1.86106 3.25891C1.99908 2.87836 2.1786 2.61833 2.45964 2.33679C2.73817 2.05826 2.99921 1.87823 3.37925 1.73722C3.66079 1.6277 4.07984 1.49769 4.86144 1.45868C5.71005 1.42818 5.96008 1.41718 8.09834 1.41718L8.13135 1.44018ZM8.13135 3.89399C7.59195 3.89379 7.0578 3.99989 6.55943 4.20621C6.06105 4.41254 5.60822 4.71505 5.22681 5.09646C4.8454 5.47787 4.54289 5.93071 4.33656 6.42908C4.13023 6.92746 4.02414 7.4616 4.02433 8.001C4.02414 8.5404 4.13023 9.07454 4.33656 9.57292C4.54289 10.0713 4.8454 10.5241 5.22681 10.9055C5.60822 11.2869 6.06105 11.5895 6.55943 11.7958C7.0578 12.0021 7.59195 12.1082 8.13135 12.108C8.67074 12.1082 9.20489 12.0021 9.70327 11.7958C10.2016 11.5895 10.6545 11.2869 11.0359 10.9055C11.4173 10.5241 11.7198 10.0713 11.9261 9.57292C12.1325 9.07454 12.2386 8.5404 12.2384 8.001C12.2386 7.4616 12.1325 6.92746 11.9261 6.42908C11.7198 5.93071 11.4173 5.47787 11.0359 5.09646C10.6545 4.71505 10.2016 4.41254 9.70327 4.20621C9.20489 3.99989 8.67074 3.89379 8.13135 3.89399ZM8.13135 10.6678C6.65716 10.6678 5.46451 9.47518 5.46451 8.001C5.46451 6.52682 6.65716 5.33417 8.13135 5.33417C9.60553 5.33417 10.7982 6.52682 10.7982 8.001C10.7982 9.47518 9.60553 10.6678 8.13135 10.6678ZM13.364 3.72997C13.3637 3.98483 13.2623 4.22917 13.082 4.40929C12.9017 4.58941 12.6572 4.69059 12.4024 4.69059C12.2764 4.69059 12.1516 4.66577 12.0352 4.61754C11.9187 4.56931 11.8129 4.49863 11.7238 4.40952C11.6347 4.32041 11.564 4.21462 11.5158 4.0982C11.4676 3.98177 11.4428 3.85699 11.4428 3.73097C11.4428 3.60495 11.4676 3.48016 11.5158 3.36374C11.564 3.24731 11.6347 3.14152 11.7238 3.05241C11.8129 2.9633 11.9187 2.89262 12.0352 2.84439C12.1516 2.79617 12.2764 2.77135 12.4024 2.77135C12.9309 2.77135 13.364 3.2014 13.364 3.72997Z"
                                  fill="white" />
                          </svg>
                      </a>

                      <a href="https://twitter.com/mirantte_" target="_blank" rel="noopener noreferrer">
                          <svg width="20" height="16" viewBox="0 0 20 16" fill="none"
                              xmlns="http://www.w3.org/2000/svg">
                              <path
                                  d="M19.826 1.9006C19.1017 2.21303 18.3136 2.43788 17.5018 2.52545C18.3446 2.02471 18.9758 1.23362 19.2769 0.300601C18.486 0.771108 17.6195 1.10104 16.716 1.27575C16.3383 0.872024 15.8816 0.5504 15.3742 0.330915C14.8668 0.11143 14.3197 -0.00121132 13.7668 9.82343e-06C11.5302 9.82343e-06 9.73134 1.81303 9.73134 4.03788C9.73134 4.3503 9.76921 4.66273 9.83075 4.96332C6.48164 4.78817 3.49466 3.18817 1.50886 0.738471C1.14703 1.3565 0.957415 2.06019 0.959749 2.77634C0.959749 4.17752 1.67217 5.41302 2.75856 6.13965C2.11834 6.11444 1.4931 5.93846 0.933714 5.62604V5.67575C0.933714 7.63787 2.3207 9.26391 4.16922 9.63787C3.82214 9.72803 3.46509 9.77415 3.10649 9.77515C2.84377 9.77515 2.59525 9.74912 2.34436 9.71361C2.85561 11.3136 4.34436 12.4757 6.11714 12.5136C4.73016 13.6 2.99288 14.2391 1.1065 14.2391C0.768034 14.2391 0.455608 14.2272 0.131348 14.1894C1.9207 15.3373 4.04377 16 6.33016 16C13.7526 16 17.8142 9.85089 17.8142 4.51362C17.8142 4.33847 17.8142 4.16332 17.8023 3.98817C18.5881 3.41303 19.2769 2.7006 19.826 1.9006Z"
                                  fill="white" />
                          </svg>
                      </a>
                  </div>
              </div>
              <div class="d-flex justify-content-center align-items-center gap-2">
                  <p class="developed-by">Desenvolvido por:</p>
                  <a href="https://www.smartlead.com.br" target="_blank" rel="noopener noreferrer">
                      <svg width="24" height="30" viewBox="0 0 24 30" fill="none"
                          xmlns="http://www.w3.org/2000/svg">
                          <path
                              d="M12.8597 2.48672L2.55034 12.559C1.14452 13.9325 1.14452 16.1593 2.55034 17.5328L2.55048 17.533C3.9563 18.9065 6.23557 18.9065 7.64139 17.533L17.9507 7.4607C19.3565 6.08722 19.3565 3.86035 17.9507 2.48686L17.9506 2.48672C16.5447 1.11323 14.2655 1.11323 12.8597 2.48672Z"
                              fill="white" />
                          <path opacity="0.797"
                              d="M17.9456 22.5392L7.63627 12.4669C6.23046 11.0934 3.95118 11.0934 2.54537 12.4669L2.54522 12.467C1.1394 13.8405 1.1394 16.0674 2.54522 17.4409L12.8545 27.5131C14.2604 28.8866 16.5396 28.8866 17.9454 27.5131L17.9456 27.513C19.3514 26.1395 19.3514 23.9126 17.9456 22.5392Z"
                              fill="white" />
                          <path
                              d="M19.7301 19.1353L23.0801 15.8623C23.5369 15.416 23.5369 14.6924 23.0801 14.2461C22.6233 13.7998 21.8827 13.7998 21.4259 14.2461L18.0759 17.5191C17.6191 17.9654 17.6191 18.689 18.0759 19.1353C18.5327 19.5816 19.2733 19.5816 19.7301 19.1353Z"
                              fill="white" />
                          <path opacity="0.8"
                              d="M18.1398 12.6518L21.4898 15.9248C21.9466 16.3711 22.6872 16.3711 23.144 15.9248L23.1442 15.9247C23.601 15.4784 23.601 14.7548 23.1442 14.3085L19.7941 11.0355C19.3373 10.5892 18.5967 10.5892 18.1399 11.0355L18.1398 11.0357C17.683 11.482 17.683 12.2055 18.1398 12.6518Z"
                              fill="white" />
                      </svg>
                  </a>
              </div>
          </div>

            <div class="d-flex flex-lg-row flex-column justify-content-center align-items-center text-white" style="margin-top: 2.5rem;">
                <p class="social-medias-text">Mirantte Intermediação de Negócios e Administração Ltda. - 55.070.353/0001-50</p>
            </div>

      </div>

      <div id="cookie-modal">
          <p>
              Utilizamos cookies para aprimorar sua experiência, personalizar conteúdos e oferecer recomendações
              relevantes. Ao continuar navegando, você concorda com o uso de cookies. Para mais informações, consulte
              nossa
              <a href="/politica-de-privacidade">Política de
                  Privacidade</a>.
          </p>
          <button id="cookie-accept">Entendi</button>
      </div>
  </footer>

  <!-- <div class="cookie-popup alert alert-light alert-dismissible fade show" role="alert">
    <img src="{{ asset('assets/img/icons/cookie.svg') }}" alt="Cookie">
    <p>Nós utilizamos cookies para aprimorar a sua experiência.</p>
    <button class="ms-sm-auto" type="button" data-bs-dismiss="alert" aria-label="Close">
      <svg xmlns="http://www.w3.org/2000/svg" width="28" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
    </button>
  </div> -->

  <!-- <div class="whatsapp-popup">
    <a
      data-bs-toggle="modal"
      href="{{ \Route::currentRouteName() === 'site.properties.show' ? '#whatsappPropertyModal' : '#whatsappUnitModal' }}"
      role="button"
    >
      <svg width="63" height="63" viewBox="0 0 63 63" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="31.5" cy="31.5" r="31.5" fill="#40C351"/><path d="M17.75 44.4772L19.7705 37.101C18.524 34.9425 17.8685 32.493 17.8692 29.9842C17.873 22.1355 24.26 15.75 32.1095 15.75C35.9188 15.7515 39.4932 17.2342 42.182 19.9245C44.87 22.6155 46.3505 26.1915 46.349 29.9955C46.346 37.8442 39.9575 44.2305 32.1095 44.2305C32.1088 44.2305 32.1095 44.2305 32.1095 44.2305H32.1035C29.7208 44.2297 27.3785 43.632 25.2987 42.4972L17.75 44.4772Z" fill="white"/><path d="M17.7506 44.8523C17.6516 44.8523 17.5556 44.8133 17.4844 44.7413C17.3906 44.646 17.3539 44.5073 17.3891 44.379L19.3684 37.152C18.1414 34.9725 17.4941 32.4975 17.4956 29.985C17.4986 21.9285 24.0544 15.375 32.1102 15.375C36.0177 15.3765 39.6889 16.8983 42.4482 19.6598C45.2074 22.422 46.7262 26.0925 46.7246 29.9955C46.7216 38.0513 40.1651 44.6055 32.1102 44.6055C29.7184 44.6048 27.3521 44.0145 25.2521 42.8978L17.8459 44.8395C17.8144 44.8485 17.7829 44.8523 17.7506 44.8523Z" fill="white"/><path d="M40.4814 21.624C38.2464 19.3875 35.2757 18.1553 32.1137 18.1545C25.5857 18.1545 20.2764 23.4615 20.2734 29.985C20.2727 32.2208 20.8982 34.3973 22.0832 36.282L22.3652 36.7298L21.1689 41.0955L25.6487 39.921L26.0814 40.1775C27.8979 41.256 29.9814 41.826 32.1054 41.8268H32.1099C38.6334 41.8268 43.9427 36.519 43.9449 29.9948C43.9457 26.8335 42.7164 23.8605 40.4814 21.624Z" fill="#40C351"/><path fill-rule="evenodd" clip-rule="evenodd" d="M28.5503 24.0338C28.284 23.4413 28.0035 23.4293 27.7493 23.4188C27.5415 23.4098 27.3045 23.4105 27.0675 23.4105C26.8305 23.4105 26.445 23.4998 26.1188 23.856C25.7925 24.2123 24.873 25.0725 24.873 26.823C24.873 28.5735 26.148 30.2655 26.3258 30.5025C26.5035 30.7395 28.7873 34.4468 32.4038 35.8733C35.409 37.0583 36.021 36.8228 36.6735 36.7635C37.326 36.7043 38.7788 35.9033 39.075 35.0723C39.3713 34.2413 39.3713 33.5295 39.2828 33.381C39.1935 33.2325 38.9565 33.144 38.601 32.9655C38.2455 32.787 36.4958 31.9268 36.1695 31.8083C35.8433 31.6898 35.6063 31.6305 35.3685 31.9868C35.1315 32.3423 34.4498 33.144 34.242 33.381C34.0343 33.6188 33.8265 33.6488 33.471 33.4703C33.1155 33.2918 31.9695 32.9168 30.6098 31.7048C29.5523 30.762 28.8383 29.5973 28.6305 29.241C28.4228 28.8855 28.608 28.6928 28.7865 28.515C28.9463 28.3553 29.142 28.0995 29.3205 27.8918C29.4983 27.684 29.5575 27.5355 29.676 27.2985C29.7945 27.0608 29.7353 26.853 29.646 26.6753C29.5583 26.4968 28.8668 24.7373 28.5503 24.0338Z" fill="white"/></svg>
    </a>
  </div> -->

  @include('_partials.modals')

  <script src="{{ asset('assets/plugins/bootstrap/popper.min.js') }}"></script>
  <script src="{{ asset('assets/plugins/bootstrap/bootstrap.min.js') }}"></script>

  <script src="{{ asset('assets/plugins/jquery/jquery-3.6.0.min.js') }}" data-pagespeed-no-defer></script>
  <script src="{{ asset('assets/plugins/bootstrap-select/bootstrap-select.min.js') }}"></script>
  <script src="{{ asset('assets/plugins/slick/slick.min.js') }}"></script>
  <script src="{{ asset('assets/plugins/typeahead/typeahead.bundle.js') }}"></script>
  <script src="{{ asset('assets/plugins/bootstrap-tokenfield/bootstrap-tokenfield.min.js') }}"></script>
  <script src="{{ asset('assets/plugins/bootstrap-datepicker/bootstrap-datepicker.min.js') }}"></script>
  <script src="{{ asset('assets/plugins/bootstrap-datepicker/bootstrap-datepicker.pt-BR.min.js') }}"></script>
  <script src="{{ asset('assets/plugins/jquery-mask/jquery.mask.min.js') }}"></script>
  <script src="{{ asset('assets/plugins/sweetalert/sweetalert.js') }}"></script>

  <script src="{{ mix('/js/global.min.js') }}"></script>
  <script src="{{ mix('/js/slick-slider.min.js') }}"></script>
  <script src="{{ mix('/js/main.min.js') }}"></script>
  <script src="{{ mix('/js/site/auth.min.js') }}"></script>
  <script src="{{ mix('/js/site/site.min.js') }}"></script>
  <script src="{{ mix('/js/whatsapp.min.js') }}"></script>
  <script src="{{ mix('/js/newsletter.min.js') }}"></script>

  <!-- Meta Pixel Code -->
  <script>
      ! function(f, b, e, v, n, t, s) {
          if (f.fbq) return;
          n = f.fbq = function() {
              n.callMethod ?
                  n.callMethod.apply(n, arguments) : n.queue.push(arguments)
          };
          if (!f._fbq) f._fbq = n;
          n.push = n;
          n.loaded = !0;
          n.version = '2.0';
          n.queue = [];
          t = b.createElement(e);
          t.async = !0;
          t.src = v;
          s = b.getElementsByTagName(e)[0];
          s.parentNode.insertBefore(t, s)
      }(window, document, 'script',
          'https://connect.facebook.net/en_US/fbevents.js%27');
      fbq('init', '628516118211533');
      fbq('track', 'PageView');
  </script>
  <noscript><img height="1" width="1" style="display:none"
          src="https://www.facebook.com/tr?id=628516118211533&ev=PageView&noscript=1" /></noscript>
  <!-- End Meta Pixel Code -->

  <script>
      var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
      var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
          return new bootstrap.Tooltip(tooltipTriggerEl)
      })
  </script>

  <script>
      $(document).ready(function() {
          if (/Android|webOS|iPhone|iPad|iPod|BlackBerry/i.test(navigator.userAgent)) {
              $('.selectpicker:not(.no-mobile-style)').selectpicker('mobile');
              $('.selectpicker.no-mobile-style').selectpicker();
          } else {
              $('.selectpicker').selectpicker();
          }
      });

      $('.selectpicker').on('changed.bs.select', function(e, clickedIndex, isSelected, previousValue) {
          $(this).find('option:selected').val();
          $(this).selectpicker('refresh');
      });
  </script>

  <script>
      $('#mapa-box-mobile-nav').on('changed.bs.select', function(e, clickedIndex, isSelected, previousValue) {
          let tabId = e.target.value;

          let someTabTriggerEl = document.querySelector(tabId);
          let tab = new bootstrap.Tab(someTabTriggerEl);

          tab.show()
      });
  </script>

  <script>
      $(function() {
          const loginModal = $('#loginModal');

          if (loginModal.data('open-modal')) {
              loginModal.modal('show');
          }
      })
  </script>

  <!-- <script>
      if ('loading' in HTMLImageElement.prototype) {
          const images = document.querySelectorAll('img[loading="lazy"]');
          images.forEach(img => {
              img.src = img.dataset.src;
          });
      } else {
          // Dynamically import the LazySizes library
          const lazysizesUrl = document.querySelector('meta[name=lazysizes]').content;
          const script = document.createElement('script');
          script.src = lazysizesUrl;
          document.body.appendChild(script);
      }
  </script> -->

  <!-- Global site tag (gtag.js) - Google Analytics -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=UA-12005783-3"></script>
  <script>
      window.dataLayer = window.dataLayer || [];

      function gtag() {
          dataLayer.push(arguments);
      }
      gtag('js', new Date());

      gtag('config', 'UA-12005783-3');
  </script>

  <script>
      document.getElementById('cookie-accept').addEventListener('click', function() {
          document.getElementById('cookie-modal').style.display = 'none';
          localStorage.setItem('cookieAccepted', 'true');
      });

      if (localStorage.getItem('cookieAccepted') === 'true') {
          document.getElementById('cookie-modal').style.display = 'none';
      }
  </script>

  {{-- <script>
        (function (i, d, s, v, x, y) {
        i.iVeraObjectName=v,i[v+'_host']=s,i[v]=i[v]||function(){(i[v].q=i[v].q||[]).push(arguments)},i[v].l=1*new Date,x=d.createElement("script"),y=d.getElementsByTagName("script")[0],x.async=1,x.src=s,y.parentNode.insertBefore(x,y);
        })(window, document, 'https://ivera.com.br/javascripts/ivera.sdk.js', 'ivera');
        ivera('create', 'IVERA-YF5WCNR7OA');
    </script> --}}

  <script type="text/javascript" async
      src="https://d335luupugsy2.cloudfront.net/js/loader-scripts/668bf515-e93c-48ce-83d2-b623c10332dc-loader.js">
  </script>

  @yield('js')
  </body>

  </html>
