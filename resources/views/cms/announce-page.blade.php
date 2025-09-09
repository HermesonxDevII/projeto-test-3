@extends('layouts.cms')

@section('content')

<div class="page-top d-flex flex-sm-row gap-sm-0 gap-3 flex-column justify-content-between">
  <h1 class="du-title-1 mt-0">Anuncie conosco</h1>
  <div class="d-flex align-items-center gap-3">
    <a class="btn bt-white rounded-pill du-white-btn" href="/anuncie">Acessar página</a>
    <a class="btn bg-main-dark rounded-pill du-main-btn text-white" href="#">Salvar Alterações</a>
  </div>
</div>

<section class="cms-page-accordions">
  <div class="cms-accordion accordion" id="cmsPageAdministrationAccordion">
    <div class="accordion-item">
      <h2 class="accordion-header" id="topAccordionHeader">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#topAccordionItem" aria-expanded="false" aria-controls="topAccordionItem">
          <div class="d-flex flex-fill justify-content-between align-items-center">
            <span class="cms-accordion-title-1">Topo</span>            
          </div>
        </button>
      </h2>
      <div id="topAccordionItem" class="accordion-collapse collapse" aria-labelledby="topAccordionHeader" data-bs-parent="#cmsPageAdministrationAccordion">
        <div class="accordion-body">
          <div class="row gx-4 gy-3">
            <div class="col-lg-5">
              <label class="form-label">Imagem background (tamanho x tamanho)</label>
                
              <div class="img-upload-preview-group flex-column">
                <div class="img-upload-preview mb-3"></div>
                
                <label for="announce-top-img-input" id="announce-top-img-label" class="form-control form-control-lg btn-file-input mt-2 flex-0"></label>
                <input class="file-input img-upload-input" id="announce-top-img-input" type="file">
              </div>
            </div>
            <div class="col-lg-7">
              <div class="row g-4">
                <div class="col-12 mb-3">
                  <label for="announce-top-title" class="form-label">Título</label>
                  <input type="text" class="form-control" id="announce-top-title">
                </div>
                <div class="col-12 mt-4">
                  <label for="announce-top-description-1" class="form-label">Descrição</label>
                  <textarea class="form-control cms-textarea" name="" id="announce-top-description-1"></textarea>
                </div>
              </div>
            </div>
          </div>          
        </div>
      </div>
    </div>
    <div class="accordion-item">
      <h2 class="accordion-header" id="formAccordionHeader">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#formAccordionItem" aria-expanded="false" aria-controls="formAccordionItem">
          <div class="d-flex flex-fill justify-content-between align-items-center">
            <span class="cms-accordion-title-1">Formulário</span>
          </div>
        </button>
      </h2>
      <div id="formAccordionItem" class="accordion-collapse collapse" aria-labelledby="formAccordionHeader" data-bs-parent="#cmsPageAdministrationAccordion">
        <div class="accordion-body">
          <div class="row gx-4">
            <div class="col-6 pe-4">
              <label for="announce-emails" class="form-label">E-mail(s)</label>
              <input type="email" class="form-control" id="announce-emails">
            </div>
            <div class="col-6 d-flex align-items-end">
              <p class="emails-info">
                E-mail(s) que vão receber o contato
                <br>
                Se houver mais de um utilize ”,” virgula entre os e-mails.
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>    
    <div class="accordion-item">
      <h2 class="accordion-header" id="testimonialsAccordionHeader">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#testimonialsAccordionItem" aria-expanded="false" aria-controls="testimonialsAccordionItem">
          <div class="d-flex flex-fill justify-content-between align-items-center">
            <span class="cms-accordion-title-1">Depoimentos</span>
          </div>
        </button>
      </h2>
      <div id="testimonialsAccordionItem" class="accordion-collapse collapse" aria-labelledby="testimonialsAccordionHeader" data-bs-parent="#cmsPageAdministrationAccordion">
        <div class="accordion-body">
          <div class="row g-4">
            <div class="col-6">
              <label for="testimonials-title" class="form-label">Título</label>
              <input type="email" class="form-control" id="testimonials-title">
            </div>
            <div class="col-6">
              <label for="testimonials-subtitle" class="form-label">Subtítulo</label>
              <input type="email" class="form-control" id="testimonials-subtitle">
            </div>
            <div class="col-12">
              <p class="testimonials-info">
                Para incluir novos depoimentos acesse o menu depoimentos.
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

@endsection