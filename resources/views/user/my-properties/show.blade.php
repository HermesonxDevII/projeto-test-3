@extends('layouts.logged')

@section('title', 'Informações do imóvel')

@section('content')

<section class="dp-property-top">
  <div class="d-flex justify-content-between align-items-center ">
    <h1 class="du-title-1 mt-0">Informações do imóvel</h1>

    <div class="d-lg-flex d-none gap-3">
        <a class="see-property-page" target="_blank" href="{{ $propertySiteUrl }}">Ver página do imóvel</a>
        <a class="btn btn-main d-flex rounded-pill du-main-btn" data-bs-toggle="modal" href="#editPropertyModal" role="button">
            Solicitar modificações
        </a>
    </div>
  </div>
</section>

<section class="dp-property-info">
  <div class="dp-info-card">
    <div class="d-flex align-items-center">
      <h2 class="dp-info-card-number">{{ $viewsCount }}</h2>
      <p class="dp-info-card-text ms-3">visualizações <br> neste imóvel</p>
    </div>
    <span class="vertical-line"></span>

    @if($broker->creci !== '')
      <dl class="dp-info-card-list">
        <dt>Corretor responsável</dt>
        <dd>{{ $broker->nome }} - CRECI {{ $broker->creci }}</dd>
        <dd><a href="mailto:{{ $broker->email }}">{{ $broker->email }}</a> | <a href="tel:+55{{$broker->celular}}">{{ $broker->phone_formatted }}</a></dd>
      </dl>
    @endif

    <dl class="dp-info-card-list ms-lg-3">
      <dt>Unidade responsável</dt>
      <dd>{{ $agency->name }}</dd>
      <dd><a href="tel:+55{{ $agency->whatsapp_clean }}">{{ $agency->whatsapp }}</a></dd>
    </dl>
  </div>

  <div class="d-lg-none d-flex flex-column justify-content-center gap-3 mt-4 mb-3">
    <a class="see-property-page" target="_blank" href="{{ $propertySiteUrl }}">Ver página do imóvel</a>
    <a class="btn btn-main d-flex rounded-pill du-main-btn w-100" data-bs-toggle="modal" href="#editPropertyModal" role="button">Solicitar modificações</a>
  </div>
</section>

<!-- DP - Edit Property Modal -->
<div class="modal fade" id="editPropertyModal" tabindex="-1" aria-labelledby="editPropertyModal" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header border-bottom-0">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <h2>O que você gostaria de modificar em seu imóvel?</h2>
        
        <form
          id="request-changes-form"
          class="d-flex flex-column flex-nowrap justify-content-between flex-fill m-0 form-ajax"
          action="{{ $propertyRequestChangesUrl }}"
        >
          <div>
            <label for="alterationsText" class="form-label">Descreva as mudanças</label>
            <textarea
              class="form-control"
              id="alterationsText"
              placeholder="Insira as mudanças desejadas"
              name="message"
            ></textarea>
          </div>

          <div class="d-flex flex-lg-row flex-column justify-content-lg-end gap-2 mt-4">
            <button type="button" data-bs-dismiss="modal" aria-label="Close" class="btn btn-white order-lg-1 order-2 rounded-pill border-1">Cancelar</button>
            <button type="submit" class="btn btn-main order-1 order-lg-2 rounded-pill request-changes-button">
              Salvar
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- DP - Edit Property Confirmation Modal -->
<div class="modal fade" id="editPropertyConfirmationModal" tabindex="-1" aria-labelledby="editPropertyConfirmationModal" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header border-bottom-0">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">
        <svg width="56" height="56" viewBox="0 0 56 56" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="28" cy="28" r="28" fill="#44C176"/><path d="M37.3332 22L24.4998 34.8333L18.6665 29" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
        <h1>Solicitação enviada com sucesso!</h1>
        <h3>Entraremos em contato em breve.</h3>
        <!-- <button type="button" class="btn btn-white rounded-pill toggle-modal" data-bs-dismiss="modal">Voltar para o imóvel</button> -->
      </div>
    </div>
  </div>
</div>

@endsection
@section('js')
  <script src="{{ mix('/js/user/my-properties/show.min.js') }}"></script>
@endsection