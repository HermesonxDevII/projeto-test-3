
<div
  class="modal fade"
  id="whatsappUnitModal"
  tabindex="-1"
  aria-labelledby="whatsappUnitModal"
  aria-hidden="true"
>
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header border-bottom-0 d-lg-flex d-none">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <h1 class="modal-title-1 d-flex justify-content-lg-start justify-content-between align-items-lg-start align-items-center">
          Whatsapp
          <button type="button" class="btn-close d-block d-lg-none" data-bs-dismiss="modal" aria-label="Close"></button>
        </h1>

        <nav class="d-none">
          <div class="nav nav-tabs" id="whatsapp-nav-tab" role="tablist">
            <button class="nav-link active" id="nav-whatsapp-agency-tab" data-bs-toggle="tab" data-bs-target="#nav-whatsapp-agency" type="button" role="tab" aria-controls="nav-whatsapp-agency" aria-selected="true"></button>
            <button class="nav-link" id="nav-whatsapp-info-tab" data-bs-toggle="tab" data-bs-target="#nav-whatsapp-info" type="button" role="tab" aria-controls="nav-whatsapp-info" aria-selected="false"></button>
          </div>
        </nav>
        <div class="tab-content" id="whatsapp-nav-tabContent">
          <div class="tab-pane fade show active" id="nav-whatsapp-agency" role="tabpanel" aria-labelledby="nav-whatsapp-agency-tab">
            <h2 class="modal-subtitle-1">Selecione a unidade para contato.</h2>

            <div class="alert alert-warning alert-message d-none mt-4"></div>

            <div class="form-radio-group d-flex flex-wrap">

              @foreach(getAgencies() as $agency)
                <input
                  type="radio"
                  class="btn-check agency_item"
                  name="agency_id"
                  value="{{ $agency->id }}"
                  id="agency_option_{{ $agency->id }}"
                  autocomplete="off"
                >
                <label class="btn btn-lg flex-grow-1 text-center btn-secondary" for="agency_option_{{ $agency->id }}">
                  {{ $agency->name }}
                </label>
              @endforeach

            </div>
            <div class="d-flex flex-lg-row flex-column justify-content-lg-end mt-5">
              <button type="button" class="btn btn-main px-5 rounded-pill nextStepBtn">Prosseguir</button>
            </div>
          </div>
          <div class="tab-pane fade" id="nav-whatsapp-info" role="tabpanel" aria-labelledby="nav-whatsapp-info-tab">
            <h2 class="modal-subtitle-1 mb-4">Insira as informações abaixo e entraremos em contato</h2>

            <div class="alert alert-success alert-message d-none mt-4"></div>

            <form
              class="whatsapp-send-contact-form form-ajax"
              id="form-whatsapp-flutuante"
              method="POST"
              action="{{ route('whatsapp-send-contact') }}"
              autocomplete="off"
            >

              <input type="hidden" name="agency_id" class="agency_input">

              <div class="row g-3">
                <div class="col-lg-4">
                  <label for="name" class="form-label">Nome</label>
                  <input
                    type="text"
                    name="name"
                    class="form-control"
                    id="name"
                    placeholder="Digite seu nome"
                  >
                </div>
                <div class="col-lg-4">
                  <label for="email" class="form-label">Email</label>
                  <input
                    type="email"
                    name="email"
                    class="form-control"
                    id="email"
                    placeholder="Digite seu email"
                  >
                </div>
                <div class="col-lg-4">
                  <label for="telephone" class="form-label">Telefone</label>
                  <input
                    type="tel"
                    name="phone"
                    class="form-control phone"
                    id="telephone"
                    placeholder="Digite seu telefone"
                  >
                </div>
              </div>

              <div class="d-flex flex-lg-row flex-column justify-content-between align-items-lg-center gap-4 mt-lg-5 mt-3">
                <div class="form-check">
                  <!-- <input class="form-check-input" type="checkbox" name="terms" id="general_terms">
                  <label class="form-check-label" for="general_terms">
                    Aceito os <a href="#" target="_blank" rel="noopener noreferrer">Termos gerais</a>
                  </label> -->
                </div>
                <div class="d-flex flex-lg-row flex-column gap-2">
                  <a class="btn btn-white px-5 rounded-pill prevStepBtn order-lg-first order-last" href="#">Voltar</a>
                  <button
                    type="submit"
                    class="btn btn-main px-4 rounded-pill order-lg-last order-first submit-button"
                  >
                    Enviar contato
                  </button>
                </div>
              </div>
            </form>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Delete Modal -->
<div class="modal fade delete-modal" id="propertyDeleteModal" tabindex="-1" aria-labelledby="propertyDeleteModal" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header border-bottom-0 d-lg-flex d-none">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <h2 class="modal-help-text">Você tem certeza que gostaria de excluir esse imóvel das suas futuras buscas?</h2>
      </div>
      <div class="modal-footer border-top-0">
        <div class="d-flex flex-lg-row flex-column flex-nowrap justify-content-between flex-fill m-0">
          <input type="hidden" name="property_code" value="">
          <button type="button" data-bs-dismiss="modal" class="btn btn-white order-lg-first order-last rounded-pill border-1 cancel">Não</button>
          <button type="button" class="btn btn-main order-first order-lg-last rounded-pill ok">Sim</button>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Confirm Modal -->
<div class="modal fade delete-modal" id="confirmModal" tabindex="-1" aria-labelledby="confirmModal" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header border-bottom-0 d-lg-flex d-none">
        <button type="button" class="btn-close cancel" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <h2 class="modal-help-text"></h2>
      </div>
      <div class="modal-footer border-top-0">
        <div class="d-flex flex-lg-row flex-column flex-nowrap justify-content-between flex-fill m-0">
          <button type="button" class="btn btn-white order-lg-first order-last rounded-pill border-1 cancel">Não</button>
          <button type="button" class="btn btn-main order-first order-lg-last rounded-pill ok">Sim</button>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Favorites Delete Modal -->
<div class="modal fade delete-modal" id="favoritesDeleteModal" tabindex="-1" aria-labelledby="favoritesDeleteModal" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header border-bottom-0 d-lg-flex d-none">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <h2>Deseja excluir o imóvel?</h2>
        <h3>O imóvel irá sair da sua lista de favoritos.</h3>
      </div>
      <div class="modal-footer border-top-0">
        <form class="d-flex flex-lg-row flex-column flex-nowrap justify-content-between flex-fill m-0" action="">
          <input type="hidden" name="property_code" value="">
          <button data-bs-dismiss="modal" class="btn btn-white order-lg-first order-last rounded-pill border-1">Não</button>
          <button type="submit" class="btn btn-main order-first order-lg-last rounded-pill">Sim</button>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Property Recycle Modal -->
<div class="modal fade delete-modal" id="propertyRecycleModal" tabindex="-1" aria-labelledby="propertyRecycleModal" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header border-bottom-0 d-lg-flex d-none">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <h2>Você deseja que seja exibido novamente esse imóvel nas buscas?</h2>
      </div>
      <div class="modal-footer border-top-0">
        <form class="d-flex flex-lg-row flex-column flex-nowrap justify-content-between flex-fill m-0" action="">
          <input type="hidden" name="property_code" value="">
          <button data-bs-dismiss="modal" class="btn btn-white order-lg-first order-last rounded-pill border-1">Não</button>
          <button type="submit" class="btn btn-main order-first order-lg-last rounded-pill">Sim</button>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Visit Modal Mobile 1 -->
<div class="modal fade visit-modal-mobile" id="visitModalMobile" tabindex="-1" aria-labelledby="visitModalMobile" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header border-bottom-0 d-lg-flex d-none">
      </div>
      <div class="modal-body">
        <div class="d-flex flex-column">
          <div>
            <h1 class="modal-title-1 d-flex justify-content-lg-start justify-content-between align-items-lg-start align-items-center">
              Solicitar visita
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </h1>
            <h2 class="modal-subtitle-1">É facil, em 3 passos você agenda a sua visita.</h2>
          </div>
          <div class="visit-property-card flex-column">
            <div class="d-flex align-items-center mb-2">
              <h5>R$ 1.950.000,00</h5>
              <span class="badge rounded-pill tag-cod-imovel ms-2">Cód.: 001001</span>
            </div>
            <h6>São Paulo, Serra da Cantareira</h6>
          </div>
        </div>

        <div class="visit-form-card">
          <h4 class="visit-form-card-title">Escolha uma data</h4>
          <div class="calendar-box">
            <div class="datepicker" id="visit_datepicker_mobile"></div>
          </div>
          <input type="hidden" id="my_hidden_input">
        </div>

        <div class="visit-mobile-btn-group">
          <a class="btn btn-main px-3 rounded-pill text-white w-100 toggle-modal" href="#"
          data-target="#visitModalMobile2">Próximo</a>
        </div>

      </div>
    </div>
  </div>
</div>

<!-- Visit Modal Mobile 2 -->
<div class="modal fade visit-modal-mobile" id="visitModalMobile2" tabindex="-1" aria-labelledby="visitModalMobile2" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header border-bottom-0 d-lg-flex d-none">
      </div>
      <div class="modal-body">
        <div class="d-flex flex-column">
          <div>
            <h1 class="modal-title-1 d-flex justify-content-lg-start justify-content-between align-items-lg-start align-items-center">
              Solicitar visita
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </h1>
            <h2 class="modal-subtitle-1">É facil, em 3 passos você agenda a sua visita.</h2>
          </div>
          <div class="visit-property-card flex-column">
            <div class="d-flex align-items-center mb-2">
              <h5>R$ 1.950.000,00</h5>
              <span class="badge rounded-pill tag-cod-imovel ms-2">Cód.: 001001</span>
            </div>
            <h6>São Paulo, Serra da Cantareira</h6>
          </div>
        </div>

        <div class="visit-form-card">
          <h4 class="visit-form-card-title">Qual o melhor horário?</h4>
          <div class="form-radio-group d-flex flex-wrap" id="visit-hour">
            <input type="radio" class="btn-check" name="workHereInput" id="hour1_mobile" autocomplete="off">
            <label class="btn btn-lg flex-grow-1 text-center btn-secondary" for="hour1_mobile">9:00 - 10:00</label>

            <input type="radio" class="btn-check" name="workHereInput" id="hour2_mobile" autocomplete="off">
            <label class="btn btn-lg flex-grow-1 text-center btn-secondary" for="hour2_mobile">10:00 - 11:00</label>

            <input type="radio" class="btn-check" name="workHereInput" id="hour3_mobile" autocomplete="off">
            <label class="btn btn-lg flex-grow-1 text-center btn-secondary" for="hour3_mobile">11:00 - 12:00</label>

            <input type="radio" class="btn-check" name="workHereInput" id="hour4_mobile" autocomplete="off">
            <label class="btn btn-lg flex-grow-1 text-center btn-secondary" for="hour4_mobile">12:00 - 13:00</label>

            <input type="radio" class="btn-check" name="workHereInput" id="hour5_mobile" autocomplete="off">
            <label class="btn btn-lg flex-grow-1 text-center btn-secondary" for="hour5_mobile">13:00 - 14:00</label>

            <input type="radio" class="btn-check" name="workHereInput" id="hour6_mobile" autocomplete="off">
            <label class="btn btn-lg flex-grow-1 text-center btn-secondary" for="hour6_mobile">14:00 - 15:00</label>

            <input type="radio" class="btn-check" name="workHereInput" id="hour7_mobile" autocomplete="off">
            <label class="btn btn-lg flex-grow-1 text-center btn-secondary" for="hour7_mobile">15:00 - 16:00</label>

            <input type="radio" class="btn-check" name="workHereInput" id="hour8_mobile" autocomplete="off">
            <label class="btn btn-lg flex-grow-1 text-center btn-secondary" for="hour8_mobile">16:00 - 17:00</label>
          </div>
        </div>

        <div class="visit-mobile-btn-group d-flex gap-2">
          <a class="btn btn-white rounded-pill toggle-modal" href="#" data-target="#visitModalMobile">Voltar</a>
          <a class="btn btn-main rounded-pill text-white toggle-modal" href="#" data-target="#visitModalMobile3">Próximo</a>
        </div>

      </div>
    </div>
  </div>
</div>

<!-- Visit Modal Mobile 3 -->
<div class="modal fade visit-modal-mobile" id="visitModalMobile3" tabindex="-1" aria-labelledby="visitModalMobile3" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header border-bottom-0 d-lg-flex d-none">
      </div>
      <div class="modal-body">
        <div class="d-flex flex-column">
          <div>
            <h1 class="modal-title-1 d-flex justify-content-lg-start justify-content-between align-items-lg-start align-items-center">
              Solicitar visita
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </h1>
            <h2 class="modal-subtitle-1">É facil, em 3 passos você agenda a sua visita.</h2>
          </div>
          <div class="visit-property-card flex-column">
            <div class="d-flex align-items-center mb-2">
              <h5>R$ 1.950.000,00</h5>
              <span class="badge rounded-pill tag-cod-imovel ms-2">Cód.: 001001</span>
            </div>
            <h6>São Paulo, Serra da Cantareira</h6>
          </div>
        </div>

        <div class="visit-form-card">
          <h4 class="visit-form-card-title">Informações de contato</h4>
          <div class="row g-2">
            <div class="col-12">
              <input type="text" class="form-control" placeholder="Insira seu nome" aria-label="Insira seu nome">
            </div>
            <div class="col-12">
              <input type="email" class="form-control" placeholder="Insira seu email" aria-label="Insira seu email">
            </div>
            <div class="col-12">
              <input type="tel" class="form-control" placeholder="Insira seu telefone" aria-label="Insira seu telefone">
            </div>
          </div>
          <div class="row mt-2">
            <div class="col-12">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" value="" id="general_terms">
                <label class="form-check-label" for="general_terms">
                  Aceito os <a href="#" target="_blank" rel="noopener noreferrer">Termos gerais</a>
                </label>
              </div>
            </div>
          </div>
        </div>

        <div class="visit-mobile-btn-group d-flex gap-2">
          <a class="btn btn-white rounded-pill toggle-modal" href="#" data-target="#visitModalMobile2">Voltar</a>
          <a class="btn btn-main rounded-pill text-white toggle-modal" href="#" data-target="#visitConfirmationModal">Solicitar</a>
        </div>

      </div>
    </div>
  </div>
</div>

<!-- Visit Confirmation Modal -->
<div class="modal fade" id="visitConfirmationModal" tabindex="-1" aria-labelledby="visitConfirmationModal" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header border-bottom-0 d-lg-flex d-none">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">
        <svg width="56" height="56" viewBox="0 0 56 56" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="28" cy="28" r="28" fill="#44C176"/><path d="M37.3332 22L24.4998 34.8333L18.6665 29" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
        <h1>Solicitação enviada!</h1>
        <h3>Aguarde que um dos nossos corretores entrará em contato para confirmação.</h3>
        <a class="btn btn-main rounded-pill text-white toggle-modal w-100" href="#" data-target="#visitConfirmationModal">Ir para a Home</a>
      </div>
    </div>
  </div>
</div>

<!-- Login Modal -->
<div
  class="modal fade authModal"
  id="loginModal"
  tabindex="-1"
  aria-labelledby="loginModal"
  aria-hidden="true"
  data-open-modal="{{ session()->has('open-login-modal') ? 'true' : 'false' }}"
>
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header border-bottom-0">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">

        <div class="container-fluid">

          @if(session()->has('login-modal-info'))
            <div class="alert alert-success fade show mb-4" role="alert">
              {{ session('login-modal-info') }}
            </div>
          @endif

          <div class="row">
            <div class="col-lg-6 d-flex align-items-center">
              <img class="img-main d-lg-block d-none" src="{{ asset('assets/img/img-usuario-login.png') }}" alt="" loading="lazy">
              <!-- <div class="login-modal-img d-lg-block d-none">
                <span class="img-append">
                  <img class="img-fluid" data-src="{{ asset('assets/img/mirantte_logo.png') }}" alt="" loading="lazy">
                </span>
                <img class="img-main" data-src="{{ asset('assets/img/login-modal-img.png') }}" alt="" loading="lazy">
              </div> -->
            </div>

            <div class="col-lg-6">
              <h1 class="modal-title-1 d-flex justify-content-lg-start justify-content-between align-items-lg-start align-items-center">
                Entre e acompanhe seus imóveis favoritos, e muito mais!
              </h1>
              <h2 class="modal-subtitle-1">Insira as informações abaixo.</h2>
              <form
                method="POST"
                action="{{ route('site.login.store') }}"
                id="login-form"
                class="row g-3 mt-0 form-ajax"
              >
                <div class="col-12 mt-0">
                  <label for="email" class="form-label">Email</label>
                  <input
                    type="email"
                    name="email"
                    class="form-control"
                    id="email"
                    placeholder="Digite seu email"
                  >
                </div>
                <div class="col-12">
                  <label for="actual_password" class="form-label">Senha</label>
                  <div class="input-group password-input-group">
                    <input
                      type="password"
                      name="password"
                      class="form-control"
                      id="actual_password"
                      placeholder="Digite a senha"
                    >
                    <span class="input-group-text">
                      <a class="password-visibility" href="">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M11.7673 11.7667C11.5384 12.0123 11.2624 12.2093 10.9558 12.3459C10.6491 12.4826 10.3181 12.556 9.98239 12.562C9.64672 12.5679 9.31329 12.5061 9.00199 12.3804C8.6907 12.2547 8.40792 12.0675 8.17052 11.8301C7.93313 11.5927 7.74598 11.31 7.62024 10.9987C7.4945 10.6874 7.43276 10.3539 7.43868 10.0183C7.4446 9.68258 7.51807 9.35154 7.65471 9.04487C7.79135 8.73821 7.98836 8.46221 8.23398 8.23333M14.9507 14.95C13.5261 16.0358 11.7916 16.6374 10.0007 16.6667C4.16732 16.6667 0.833984 10 0.833984 10C1.87056 8.06825 3.30826 6.38051 5.05065 5.05L14.9507 14.95ZM8.25065 3.53333C8.82426 3.39907 9.41154 3.33195 10.0007 3.33333C15.834 3.33333 19.1673 10 19.1673 10C18.6615 10.9463 18.0582 11.8373 17.3673 12.6583L8.25065 3.53333Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M0.833984 0.833344L19.1673 19.1667" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                      </a>
                    </span>
                  </div>

                  <div class="d-flex flex-lg-row flex-column justify-content-between align-items-lg-center mt-2 gap-3">
                    <div class="form-check">
                      <input
                        class="form-check-input"
                        type="checkbox"
                        name="remember"
                        id="keep-connected"
                      >
                      <label class="form-check-label" for="keep-connected">
                        Manter conectado
                      </label>
                    </div>
                    <a class="forgot-password-link toggle-modal" href="#" data-target="#forgotPasswordModal">Esqueci a senha</a>
                  </div>
                </div>
                <div class="col-12 d-flex flex-sm-row flex-column gap-2 login-btn-group justify-content-end">
                  <a class="btn btn-white d-flex rounded-pill du-white-btn order-sm-first order-last toggle-modal" href="#" data-target="#createAccountModal">Cadastre-se!</a>
                  <button
                    type="submit"
                    class="btn btn-main d-flex rounded-pill du-main-btn order-sm-last order-first"
                  >
                    Entrar
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
</div>

<!-- Tenant Modal -->
<div
  class="modal fade authModal"
  id="tenantAreaModal"
  tabindex="-1"
  aria-labelledby="tenantAreaModal"
  aria-hidden="true"
  data-open-modal="{{ session()->has('open-login-modal') ? 'true' : 'false' }}"
>
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header border-bottom-0">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">

        <div class="container-fluid">

          <div class="row">
            <div class="col-lg-6 d-flex align-items-center">
              <a href="{{ url('https://mirantte.tikpag.com.br/authentication_login?next=/')}}" target="_blank"><img class="img-main d-lg-block d-none" src="{{ asset('assets/img/img-inquilino-login_1.png') }}" alt="" loading="lazy"></a>
              <!-- <div class="login-modal-img d-lg-block d-none">
                <span class="img-append">
                  <img class="img-fluid" data-src="{{ asset('assets/img/mirantte_logo.png') }}" alt="" loading="lazy">
                </span>
                <img class="img-main" data-src="{{ asset('assets/img/login-modal-img.png') }}" alt="" loading="lazy">
              </div> -->
            </div>

            <div class="col-lg-6">
              <h1 class="modal-title-1 d-flex justify-content-lg-start justify-content-between align-items-lg-start align-items-center">
                Área do inquilino
              </h1>
              <h2 class="modal-subtitle-1">Insira as informações abaixo.</h2>
              <form
                method="POST"
                action="https://webware.com.br/bin/login.asp"
                target="_blank"
                rel="noopener noreferrer"
                class="row g-3 mt-0 form-ajax"
              >
                <input type="hidden" name="urlErro" value="https://www.webware.com.br/bin/administradora/default.asp?adm=55070353&amp;msg=ERRO">
                <input type="hidden" name="a" value="55070353">

                <div class="col-12 mt-0">
                  <label for="tenant_user" class="form-label">Usuário</label>
                  <input
                    type="text"
                    name="mem"
                    class="form-control"
                    id="tenant_user"
                    placeholder="Digite seu usuário"
                  >
                </div>
                <div class="col-12">
                  <label for="tenant_password" class="form-label">Senha</label>
                  <div class="input-group password-input-group">
                    <input
                      type="password"
                      name="pass"
                      class="form-control"
                      id="tenant_password"
                      placeholder="Digite a senha"
                    >
                    <span class="input-group-text">
                      <a class="password-visibility" href="">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M11.7673 11.7667C11.5384 12.0123 11.2624 12.2093 10.9558 12.3459C10.6491 12.4826 10.3181 12.556 9.98239 12.562C9.64672 12.5679 9.31329 12.5061 9.00199 12.3804C8.6907 12.2547 8.40792 12.0675 8.17052 11.8301C7.93313 11.5927 7.74598 11.31 7.62024 10.9987C7.4945 10.6874 7.43276 10.3539 7.43868 10.0183C7.4446 9.68258 7.51807 9.35154 7.65471 9.04487C7.79135 8.73821 7.98836 8.46221 8.23398 8.23333M14.9507 14.95C13.5261 16.0358 11.7916 16.6374 10.0007 16.6667C4.16732 16.6667 0.833984 10 0.833984 10C1.87056 8.06825 3.30826 6.38051 5.05065 5.05L14.9507 14.95ZM8.25065 3.53333C8.82426 3.39907 9.41154 3.33195 10.0007 3.33333C15.834 3.33333 19.1673 10 19.1673 10C18.6615 10.9463 18.0582 11.8373 17.3673 12.6583L8.25065 3.53333Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M0.833984 0.833344L19.1673 19.1667" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                      </a>
                    </span>
                  </div>

                  <div class="d-flex flex-lg-row flex-column justify-content-end align-items-lg-center mt-2 gap-3">
                    <a
                      class="forgot-password-link"
                      href="https://www.webware.com.br/bin/administradora/lembrarsenha.asp?adm=55070353"
                      target="_blank"
                      rel="noopener noreferrer"
                    >
                      Esqueci a senha
                    </a>
                  </div>
                </div>
                <div class="col-12 d-flex flex-sm-row flex-column gap-2 login-btn-group justify-content-end">
                  <a href="http://" target="_blank" rel="noopener noreferrer"></a>
                  <a
                    class="btn btn-white d-flex rounded-pill du-white-btn order-sm-first order-last"
                    href="https://www.webware.com.br/bin/administradora/cadastro.asp?adm=55070353"
                    target="_blank"
                    rel="noopener noreferrer"
                  >
                    Cadastre-se!
                  </a>
                  <button
                    type="submit"
                    class="btn btn-main d-flex rounded-pill du-main-btn order-sm-last order-first"
                  >
                    Entrar
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
</div>

<!-- Create Account Modal -->
<div class="modal fade" id="createAccountModal" tabindex="-1" aria-labelledby="createAccountModal" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header border-bottom-0">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
          <h1 class="modal-title-1 d-flex justify-content-lg-start justify-content-between align-items-lg-start align-items-center">
            Entre e acompanhe seus imóveis favoritos, e muito mais!
          </h1>
          <h2 class="modal-subtitle-1">Insira as informações abaixo.</h2>

          <form
            method="POST"
            action="{{ route('site.register.store') }}"
            id="form-cadastro-usuario"
            class="row g-3 mt-0 form-ajax"
          >
            <div class="col-lg-6">
              <label for="name" class="form-label">Nome</label>
              <input
                type="text"
                name="name"
                class="form-control"
                id="name"
                placeholder="Digite seu nome completo"
              >
            </div>
            <div class="col-lg-6">
              <label for="email" class="form-label">Email</label>
              <input
                type="email"
                name="email"
                class="form-control"
                id="email"
                placeholder="Digite seu email"
              >
            </div>
            <div class="col-lg-6">
              <label for="password" class="form-label">Senha</label>
              <div class="input-group password-input-group">
                <input
                  type="password"
                  name="password"
                  class="form-control"
                  id="password"
                  placeholder="Digite a senha"
                >
                <span class="input-group-text">
                  <a class="password-visibility" href="">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M11.7673 11.7667C11.5384 12.0123 11.2624 12.2093 10.9558 12.3459C10.6491 12.4826 10.3181 12.556 9.98239 12.562C9.64672 12.5679 9.31329 12.5061 9.00199 12.3804C8.6907 12.2547 8.40792 12.0675 8.17052 11.8301C7.93313 11.5927 7.74598 11.31 7.62024 10.9987C7.4945 10.6874 7.43276 10.3539 7.43868 10.0183C7.4446 9.68258 7.51807 9.35154 7.65471 9.04487C7.79135 8.73821 7.98836 8.46221 8.23398 8.23333M14.9507 14.95C13.5261 16.0358 11.7916 16.6374 10.0007 16.6667C4.16732 16.6667 0.833984 10 0.833984 10C1.87056 8.06825 3.30826 6.38051 5.05065 5.05L14.9507 14.95ZM8.25065 3.53333C8.82426 3.39907 9.41154 3.33195 10.0007 3.33333C15.834 3.33333 19.1673 10 19.1673 10C18.6615 10.9463 18.0582 11.8373 17.3673 12.6583L8.25065 3.53333Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M0.833984 0.833344L19.1673 19.1667" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                  </a>
                </span>
              </div>
            </div>
            <div class="col-lg-6">
              <label for="password_repeat" class="form-label">Repita a senha</label>
              <div class="input-group password-input-group">
                <input
                  type="password"
                  name="password_confirmation"
                  class="form-control"
                  id="password_repeat"
                  placeholder="Digite a senha"
                >
                <span class="input-group-text">
                  <a class="password-visibility" href="">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M11.7673 11.7667C11.5384 12.0123 11.2624 12.2093 10.9558 12.3459C10.6491 12.4826 10.3181 12.556 9.98239 12.562C9.64672 12.5679 9.31329 12.5061 9.00199 12.3804C8.6907 12.2547 8.40792 12.0675 8.17052 11.8301C7.93313 11.5927 7.74598 11.31 7.62024 10.9987C7.4945 10.6874 7.43276 10.3539 7.43868 10.0183C7.4446 9.68258 7.51807 9.35154 7.65471 9.04487C7.79135 8.73821 7.98836 8.46221 8.23398 8.23333M14.9507 14.95C13.5261 16.0358 11.7916 16.6374 10.0007 16.6667C4.16732 16.6667 0.833984 10 0.833984 10C1.87056 8.06825 3.30826 6.38051 5.05065 5.05L14.9507 14.95ZM8.25065 3.53333C8.82426 3.39907 9.41154 3.33195 10.0007 3.33333C15.834 3.33333 19.1673 10 19.1673 10C18.6615 10.9463 18.0582 11.8373 17.3673 12.6583L8.25065 3.53333Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M0.833984 0.833344L19.1673 19.1667" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                  </a>
                </span>
              </div>
            </div>
            <div class="col-12 d-flex flex-sm-row flex-column gap-2 justify-content-end login-btn-group">
              <a class="btn btn-white d-flex rounded-pill du-white-btn order-sm-first order-last toggle-modal" href="#" data-target="#loginModal">Já possuo login</a>
              <button
                type="submit"
                class="btn btn-main d-flex rounded-pill du-main-btn order-sm-last order-first"
              >
                Cadastrar
              </button>
            </div>
          </form>

          </div>
        </div>

      </div>
    </div>
  </div>
</div>

<!-- Login Modal -->
<div class="modal fade" id="forgotPasswordModal" tabindex="-1" aria-labelledby="forgotPasswordModal" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header border-bottom-0">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">

        <div class="container-fluid">
          <div class="row">
            <div class="col-12">
              <h1 class="modal-title-1 d-flex justify-content-lg-start justify-content-between align-items-lg-start align-items-center">
                Esqueci a minha senha
              </h1>
              <h2 class="modal-subtitle-1">Informe o seu e-mail e receba um link de redefinição.</h2>

              <div class="alert alert-success alert-dismissible collapse my-4" role="alert">
                <span class="message"></span>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>

              <form
                method="POST"
                action="{{ route('site.password.email') }}"
                id="reset-password-link-form"
                class="row g-3 form-ajax"
                autocomplete="off"
              >
                <div class="col-12 mt-0">
                  <label for="email" class="form-label">Email</label>
                  <input
                    type="email"
                    name="email"
                    class="form-control"
                    id="email"
                    placeholder="Digite seu email"
                  >
                </div>

                <div class="col-12 d-flex flex-sm-row flex-column gap-2 login-btn-group justify-content-end">
                  <a
                    class="btn btn-white d-flex rounded-pill du-white-btn order-sm-first order-last toggle-modal"
                    href="#"
                    data-target="#loginModal"
                  >
                    Voltar para o login
                  </a>
                  <button
                    type="submit"
                    class="btn btn-main d-flex rounded-pill du-main-btn order-sm-last order-first"
                  >
                    Enviar link
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
</div>

