@extends('layouts.site')

@section('title', 'Imobiliária Mirantte | Melhor administradora de imóveis de São Paulo')

@section('head')
  <meta name="description" content="Somos a mais completa e melhor administradora de aluguéis de São Paulo. Cuidamos de toda a burocracia e documentação. Conheça o serviço e solicite sua proposta!">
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
<section class="slider administration-slider position-relative top-0">

  <img class="main-slider-img" src="{{ asset('assets/img/administration-slider-img.png') }}" alt="Administração - Imagem de destaque">

  <div class ="slider-content position-absolute w-100">
    <div class="container">
      <div class="row px-lg-0 px-3">
        <div class="col-xl-7 col-lg-9">
          <h1 class="slider-title">A melhor administração de aluguéis de São Paulo</h1>
          <p class="slider-subtitle">
            Chega de dor de cabeça com o seu imóvel! Use o seu tempo para o que mais importa e deixe o resto com a gente.
          </p>
          <a href="#offer-request-now" class="btn btn-main rounded-pill offer-request-btn">Quero uma proposta</a>
        </div>
        <div class="col-12">
          <nav class="breadcrumb-infos breadcrumb-white" aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
              <li class="breadcrumb-item">
                <a href="{{ route('site.home.index') }}">
                  Mirantte Imóveis
                </a>
              </li>
              <li class="breadcrumb-item active" aria-current="page">Administração</li>
            </ol>
          </nav>
        </div>
      </div>
    </div>
  </div>

</section>

<main>
  <div class="container">
    <div class="row px-sm-0 px-3">
      <div class="col-12">
        <section class="administration-advantages">
          <div class="row administration-advantages-group d-lg-flex d-none">
            <div class="col-lg-6">
              <div class="administration-advantages-card">
                <img src="{{ asset('assets/img/gerenciamento_imovel.svg') }}" alt="">
                <div>
                  <h4 class="administration-advantages-card-title">Gerenciamos o seu contrato</h4>
                  <p class="administration-advantages-card-description">Recebemos o valor do aluguel e transferimos para a sua conta na data combinada. É mais controle e segurança para as suas finanças.</p>
                </div>
              </div>
            </div>

            <div class="col-lg-6">
              <div class="administration-advantages-card">
                <img src="{{ asset('assets/img/imovel_preservado.svg') }}" alt="">
                <div>
                  <h4 class="administration-advantages-card-title">Preservamos o seu imóvel</h4>
                  <p class="administration-advantages-card-description">Através de prestadores de serviços parceiros, cuidamos de reformas e reparos nos imóveis. Também ajudamos nas intermediações com os inquilinos.</p>
                </div>
              </div>
            </div>
            <div class="col-lg-6">
              <div class="administration-advantages-card">
                <img src="{{ asset('assets/img/rentabilidade_online.svg') }}" alt="">
                <div>
                  <h4 class="administration-advantages-card-title">Tomamos conta da sua propriedade</h4>
                  <p class="administration-advantages-card-description">No site ou app você acompanha todas as movimentações da sua conta e tem total controle sobre as suas finanças.</p>
                </div>
              </div>
            </div>
            <div class="col-lg-6">
              <div class="administration-advantages-card">
                <img src="{{ asset('assets/img/alta_demanda.svg') }}" alt="">
                <div>
                  <h4 class="administration-advantages-card-title">Mantemos o seu imóvel alugado</h4>
                  <p class="administration-advantages-card-description">Cuidamos de todas as renovações de contratos de aluguel, reajustando valores e controlando as negociações. Nada de imóvel vazio!</p>
                </div>
              </div>
            </div>
          </div>

          <div class="administration-advantages-slider d-lg-none d-block">
            <div>
              <div class="administration-advantages-slider-item">
                <img src="{{ asset('assets/img/gerenciamento_imovel.svg') }}" alt="">
                <h4 class="administration-advantages-card-title">Gerenciamos o seu contrato</h4>
                <p class="administration-advantages-card-description">Recebemos o valor do aluguel e automaticamente transferimos para a sua conta na data combinada. É mais controle e segurança para as suas finanças.</p>
              </div>
            </div>
            {{-- <div>
              <div class="administration-advantages-slider-item">
                <img src="{{ asset('assets/img/pagamento_dia.svg') }}" alt="">
                <h4 class="administration-advantages-card-title">Cuidamos dos pagamentos em dia</h4>
                <p class="administration-advantages-card-description">Além dos pagamentos do aluguel no prazo, também cuidados de taxas de condomínios, IPTU e mais. Fazemos tudo para você, sem atrasos ou complicações.</p>
              </div>
            </div>
            <div>
              <div class="administration-advantages-slider-item">
                <img src="{{ asset('assets/img/centralizacao_documentos.svg') }}" alt="">
                <h4 class="administration-advantages-card-title">Centralizamos a documentação</h4>
                <p class="administration-advantages-card-description">Sabemos o quão difícil (e chato!) isso pode ser. Por isso te ajudamos com a documentação fiscal/tributária e fornecemos suporte jurídico.</p>
              </div>
            </div> --}}
            <div>
              <div class="administration-advantages-slider-item">
                <img src="{{ asset('assets/img/imovel_preservado.svg') }}" alt="">
                <h4 class="administration-advantages-card-title">Preservamos o seu imóvel</h4>
                <p class="administration-advantages-card-description">Através de prestadores de serviços parceiros, cuidamos de reformas e reparos nos imóveis. Também ajudamos nas intermediações com os inquilinos.</p>
              </div>
            </div>
            <div>
              <div class="administration-advantages-slider-item">
                <img src="{{ asset('assets/img/rentabilidade_online.svg') }}" alt="">
                <h4 class="administration-advantages-card-title">Tomamos conta da sua rentabilidade</h4>
                <p class="administration-advantages-card-description">No site ou app você acompanha todas as movimentações da sua conta e tem total controle sobre as suas finanças e rentabilidade.</p>
              </div>
            </div>
            <div>
              <div class="administration-advantages-slider-item">
                <img src="{{ asset('assets/img/alta_demanda.svg') }}" alt="">
                <h4 class="administration-advantages-card-title">Mantemos o seu imóvel alugado</h4>
                <p class="administration-advantages-card-description">Cuidamos de todas as renovações de contratos de aluguel, reajustando valores e controlando as negociações. Nada de imóvel vazio!</p>
              </div>
            </div>
          </div>

          <a href="#offer-request-now" class="btn btn-main rounded-pill offer-request-btn">Quero uma proposta</a>

          <div id="administration-advantages-dots" class="main-dots-style d-lg-none d-block"></div>
        </section>

        <section class="how-it-works">
          <h3 class="how-it-works-title">Como funciona? Olha só como é simples:</h3>
          <div class="how-it-works-group gap-xxl-5 gap-lg-4">

            <div class="how-it-works-item">
              <h2 class="how-it-works-item-number">01</h2>
              <div>
                <h5 class="how-it-works-item-title">Solicite sua proposta</h5>
                <p class="how-it-works-item-text">Preencha aqui embaixo suas informações e as do imóvel.</p>
              </div>
            </div>

            <svg width="3" height="30" viewBox="0 0 3 30" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M1.5 3C2.32843 3 3 2.32843 3 1.5C3 0.671573 2.32843 0 1.5 0C0.671573 0 0 0.671573 0 1.5C0 2.32843 0.671573 3 1.5 3ZM1.5 12C2.32843 12 3 11.3284 3 10.5C3 9.67157 2.32843 9 1.5 9C0.671573 9 0 9.67157 0 10.5C0 11.3284 0.671573 12 1.5 12ZM3 19.5C3 20.3284 2.32843 21 1.5 21C0.671573 21 0 20.3284 0 19.5C0 18.6716 0.671573 18 1.5 18C2.32843 18 3 18.6716 3 19.5ZM1.5 30C2.32843 30 3 29.3284 3 28.5C3 27.6716 2.32843 27 1.5 27C0.671573 27 0 27.6716 0 28.5C0 29.3284 0.671573 30 1.5 30Z" fill="#C6C5CE"/></svg>

            <div class="how-it-works-item">
              <h2 class="how-it-works-item-number">02</h2>
              <div>
                <h5 class="how-it-works-item-title">Entraremos em contato</h5>
                <p class="how-it-works-item-text">Um dos nossos consultores irá analisar suas informações e enviará a proposta personalizada.</p>
              </div>
            </div>

            <svg width="3" height="30" viewBox="0 0 3 30" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M1.5 3C2.32843 3 3 2.32843 3 1.5C3 0.671573 2.32843 0 1.5 0C0.671573 0 0 0.671573 0 1.5C0 2.32843 0.671573 3 1.5 3ZM1.5 12C2.32843 12 3 11.3284 3 10.5C3 9.67157 2.32843 9 1.5 9C0.671573 9 0 9.67157 0 10.5C0 11.3284 0.671573 12 1.5 12ZM3 19.5C3 20.3284 2.32843 21 1.5 21C0.671573 21 0 20.3284 0 19.5C0 18.6716 0.671573 18 1.5 18C2.32843 18 3 18.6716 3 19.5ZM1.5 30C2.32843 30 3 29.3284 3 28.5C3 27.6716 2.32843 27 1.5 27C0.671573 27 0 27.6716 0 28.5C0 29.3284 0.671573 30 1.5 30Z" fill="#C6C5CE"/></svg>

            <div class="how-it-works-item">
              <h2 class="how-it-works-item-number">03</h2>
              <div>
                <h5 class="how-it-works-item-title">Pronto!</h5>
                <p class="how-it-works-item-text">Com tudo definido assinamos o contrato e agora o seu imóvel estará sendo administrado e muito bem cuidado por nós.</p>
              </div>
            </div>

          </div>
        </section>

        <section class="fix">
          <h3 class="title-3">Nunca mais se preocupe com o estado do seu imóvel</h3>
          <div class="row fix-card-group">
            <div class="col-lg-4">
              <div class="fix-card-item">
                <svg class="d-lg-block d-none" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg"><g opacity="0.1"><rect width="22" height="22" rx="11" fill="#CF2929"/></g><path d="M16.2147 7.77783L9.73256 13.2223L6.78613 10.7475" stroke="#B30101" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <div>
                  <div class="d-flex gap-2">
                    <svg class="d-lg-none d-block" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg"><g opacity="0.1"><rect width="22" height="22" rx="11" fill="#CF2929"/></g><path d="M16.2147 7.77783L9.73256 13.2223L6.78613 10.7475" stroke="#B30101" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    <h6 class="fix-card-item-title">
                      Acompanhamento em tempo real
                    </h6>
                  </div>
                  <p class="fix-card-item-description">Tenha acesso ao que está acontecendo no seu imóvel a qualquer momento.</p>
                </div>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="fix-card-item">
                <svg class="d-lg-block d-none" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg"><g opacity="0.1"><rect width="22" height="22" rx="11" fill="#CF2929"/></g><path d="M16.2147 7.77783L9.73256 13.2223L6.78613 10.7475" stroke="#B30101" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <div>
                  <div class="d-flex gap-2">
                    <svg class="d-lg-none d-block" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg"><g opacity="0.1"><rect width="22" height="22" rx="11" fill="#CF2929"/></g><path d="M16.2147 7.77783L9.73256 13.2223L6.78613 10.7475" stroke="#B30101" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    <h6 class="fix-card-item-title">
                      Cuidados com o imóvel
                    </h6>
                  </div>
                  <p class="fix-card-item-description">Receba de volta o imóvel nas mesmas condições em que você o alugou.</p>
                </div>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="fix-card-item">
                <svg class="d-lg-block d-none" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg"><g opacity="0.1"><rect width="22" height="22" rx="11" fill="#CF2929"/></g><path d="M16.2147 7.77783L9.73256 13.2223L6.78613 10.7475" stroke="#B30101" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <div>
                  <div class="d-flex gap-2">
                    <svg class="d-lg-none d-block" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg"><g opacity="0.1"><rect width="22" height="22" rx="11" fill="#CF2929"/></g><path d="M16.2147 7.77783L9.73256 13.2223L6.78613 10.7475" stroke="#B30101" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    <h6 class="fix-card-item-title">
                      Confiabilidade
                    </h6>
                  </div>
                  <p class="fix-card-item-description">Todos os profissionais prestadores de serviços são certificados e você tem acesso às avaliações de outros clientes.</p>
                </div>
              </div>
            </div>
          </div>
        </section>

        <section id="offer-request-now" class="offer-request-now">
          <div class="contact-box">
            @include('_partials.alerts')

            <h3>Solicite agora mesmo a sua proposta</h3>

            <form id="form-adm" class="contact-form" action="{{ route('site.administration.send-mail') }}" method="POST">
              @csrf
              <h5>Informações pessoais</h5>

              <div class="row gy-3 gx-4">
                <div class="col-lg-4">
                  <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
                    placeholder="Insira seu nome"
                    aria-label="Insira seu nome"
                  >
                  <div class="invalid-feedback text-warning">{{ $errors->first('name') }}</div>
                </div>
                <div class="col-lg-4">
                  <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                    placeholder="exemplo@email.com.br"
                    aria-label="Insira seu email"
                  >
                  <div class="invalid-feedback text-warning">{{ $errors->first('email') }}</div>
                </div>
                <div class="col-lg-4">
                  <input
                    type="tel"
                    name="phone"
                    value="{{ old('phone') }}"
                    class="form-control phone {{ $errors->has('phone') ? 'is-invalid' : '' }}"
                    placeholder="(99) 99999-99999"
                    aria-label="Insira seu telefone"
                  >
                  <div class="invalid-feedback text-warning">{{ $errors->first('phone') }}</div>
                </div>
              </div>

              <h5>Informações do imóvel</h5>

              <div class="row gy-3 gx-4">
                <div class="col-lg-4">
                  <input
                    type="text"
                    name="address_street"
                    value="{{ old('address_street') }}"
                    class="form-control {{ $errors->has('address_street') ? 'is-invalid' : '' }}"
                    placeholder="Digite o endereço do imóvel"
                    aria-label="Digite o endereço do imóvel"
                  >
                  <div class="invalid-feedback text-warning">{{ $errors->first('address_street') }}</div>
                </div>
                <div class="col-lg-4">
                  <input
                    type="text"
                    name="address_number"
                    value="{{ old('address_number') }}"
                    class="form-control {{ $errors->has('address_number') ? 'is-invalid' : '' }}"
                    placeholder="Número do imóvel"
                    aria-label="Número do imóvel"
                  >
                  <div class="invalid-feedback text-warning">{{ $errors->first('address_number') }}</div>
                </div>
                <div class="col-lg-4">
                  <input
                    type="text"
                    name="address_district"
                    value="{{ old('address_district') }}"
                    class="form-control {{ $errors->has('address_district') ? 'is-invalid' : '' }}"
                    placeholder="Bairro"
                    aria-label="Bairro"
                  >
                  <div class="invalid-feedback text-warning">{{ $errors->first('address_district') }}</div>
                </div>
                <div class="col-lg-4">
                  <input
                    type="text"
                    name="address_city"
                    value="{{ old('address_city') }}"
                    class="form-control {{ $errors->has('address_city') ? 'is-invalid' : '' }}"
                    placeholder="Cidade"
                    aria-label="Cidade"
                  >
                  <div class="invalid-feedback text-warning">{{ $errors->first('address_city') }}</div>
                </div>
                <div class="col-lg-8">
                  <textarea
                    name="description"
                    value="{{ old('description') }}"
                    class="form-control {{ $errors->has('description') ? 'is-invalid' : '' }}"
                    placeholder="Descreva seu email"
                    aria-label="Descreva seu email"
                  >{{ old('description') }}</textarea>
                  <div class="invalid-feedback text-warning">{{ $errors->first('description') }}</div>
                </div>
              </div>

              <div class="d-flex flex-lg-row flex-column gap-lg-2 gap-4 justify-content-between align-items-lg-center contact-form-btn-group">
                <div class="form-check">
                  <!-- <input
                    class="form-check-input {{ $errors->has('terms') ? 'is-invalid' : '' }}"
                    type="checkbox"
                    name="terms"
                    id="general_terms"
                  >
                  <label class="form-check-label" for="general_terms">
                    Aceito os <a href="#" target="_blank" rel="noopener noreferrer">Termos gerais</a>
                  </label>
                  <div class="invalid-feedback text-warning">{{ $errors->first('terms') }}</div> -->
                </div>
                <button type="submit" class="btn btn-white rounded-pill">
                  Solicitar proposta
                </button>
              </div>
            </form>
          </div>
        </div>

        <!-- <section class="questions">
          <div class="row">
            <div class="col-xl-4 col-lg-4">
              <h2 class="questions-title">Alguma dúvida?</h2>
              <p class="questions-description">
                Aqui você pode conferir algumas das perguntas mais frequentes, mas se precisar entre em contato com a gente e responderemos o mais rápido possível.
              </p>
            </div>
            <div class="col-xl-8 col-lg-8">
              <div class="input-group questions-search-input-group">
                <input type="text" class="form-control" placeholder="Procure por uma palavra-chave" aria-label="Procure por uma palavra-chave">
                <span class="input-group-text">
                  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                </span>
              </div>
              <div class="questions-accordion accordion" id="questionsAccordion">
                <div class="accordion-item">
                  <h2 class="accordion-header" id="questionsAccordionHeader1">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#questionsAccordionItem1" aria-expanded="false" aria-controls="questionsAccordionItem1">
                      Etiam feugiat accumsan ante, vitae faucibus purus euismod eleifend?
                    </button>
                  </h2>
                  <div id="questionsAccordionItem1" class="accordion-collapse collapse" aria-labelledby="questionsAccordionHeader1" data-bs-parent="#questionsAccordion">
                    <div class="accordion-body">
                      Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec sit amet mauris eu nulla volutpat finibus vitae non purus. Donec nec tellus iaculis, auctor leo at, ultricies ex. In hac habitasse platea dictumst. Pellentesque ac urna tincidunt, suscipit justo ac, sollicitudin enim.
                    </div>
                  </div>
                </div>
                <div class="accordion-item">
                  <h2 class="accordion-header" id="questionsAccordionHeader2">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#questionsAccordionItem2" aria-expanded="false" aria-controls="questionsAccordionItem2">
                      Etiam feugiat accumsan ante, vitae faucibus purus euismod eleifend?
                    </button>
                  </h2>
                  <div id="questionsAccordionItem2" class="accordion-collapse collapse" aria-labelledby="questionsAccordionHeader2" data-bs-parent="#questionsAccordion">
                    <div class="accordion-body">
                      Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec sit amet mauris eu nulla volutpat finibus vitae non purus. Donec nec tellus iaculis, auctor leo at, ultricies ex. In hac habitasse platea dictumst. Pellentesque ac urna tincidunt, suscipit justo ac, sollicitudin enim.
                    </div>
                  </div>
                </div>
                <div class="accordion-item">
                  <h2 class="accordion-header" id="questionsAccordionHeader3">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#questionsAccordionItem3" aria-expanded="false" aria-controls="questionsAccordionItem3">
                      Etiam feugiat accumsan ante, vitae faucibus purus euismod eleifend?
                    </button>
                  </h2>
                  <div id="questionsAccordionItem3" class="accordion-collapse collapse" aria-labelledby="questionsAccordionHeader3" data-bs-parent="#questionsAccordion">
                    <div class="accordion-body">
                      Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec sit amet mauris eu nulla volutpat finibus vitae non purus. Donec nec tellus iaculis, auctor leo at, ultricies ex. In hac habitasse platea dictumst. Pellentesque ac urna tincidunt, suscipit justo ac, sollicitudin enim.
                    </div>
                  </div>
                </div>
                <div class="accordion-item">
                  <h2 class="accordion-header" id="questionsAccordionHeader4">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#questionsAccordionItem4" aria-expanded="false" aria-controls="questionsAccordionItem4">
                      Etiam feugiat accumsan ante, vitae faucibus purus euismod eleifend?
                    </button>
                  </h2>
                  <div id="questionsAccordionItem4" class="accordion-collapse collapse" aria-labelledby="questionsAccordionHeader4" data-bs-parent="#questionsAccordion">
                    <div class="accordion-body">
                      Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec sit amet mauris eu nulla volutpat finibus vitae non purus. Donec nec tellus iaculis, auctor leo at, ultricies ex. In hac habitasse platea dictumst. Pellentesque ac urna tincidunt, suscipit justo ac, sollicitudin enim.
                    </div>
                  </div>
                </div>
              </div>

              <div class="d-flex flex-lg-row flex-column gap-lg-2 gap-3 justify-content-center questions-btn-group">
                <a href="{{ route('site.contact.index') }}" class="btn btn-white rounded-pill px-5 order-lg-first order-last">
                  Entre em contato
                </a>
                <a href="#" class="btn btn-main rounded-pill px-5 order-lg-last order-first">
                  Carregar mais
                </a>
              </div>
            </div>
          </div>
        </section> -->
      </div>
    </div>
  </div>
</main>

@endsection

@section('js')
  <script src="{{ mix('/js/site/administration/slider.min.js') }}"></script>
@endsection
