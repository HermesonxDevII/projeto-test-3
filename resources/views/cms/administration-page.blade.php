@extends('layouts.cms')

@section('content')

<div class="page-top d-flex flex-sm-row gap-sm-0 gap-3 flex-column justify-content-between">
  <h1 class="du-title-1 mt-0">Administração de condomínio</h1>
  <div class="d-flex align-items-center gap-3">
    <a class="btn bt-white rounded-pill du-white-btn" href="/administration">Acessar página</a>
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
                
                <label for="about-us-top-img-input" id="about-us-top-img-label" class="form-control form-control-lg btn-file-input mt-2 flex-0"></label>
                <input class="file-input img-upload-input" id="about-us-top-img-input" type="file">
              </div>
            </div>
            <div class="col-lg-7">
              <div class="row g-4">
                <div class="col-12 mb-3">
                  <label for="administration-top-title" class="form-label">Título</label>
                  <input type="text" class="form-control" id="administration-top-title">
                </div>
                <div class="col-12 mt-4">
                  <label for="administration-top-description-1" class="form-label">Descrição</label>
                  <textarea class="form-control cms-textarea" name="" id="administration-top-description-1"></textarea>
                </div>
              </div>
            </div>
          </div>          
        </div>
      </div>
    </div>
    <div class="accordion-item">
      <h2 class="accordion-header" id="highlightCardsAccordionHeader">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#highlightCardsAccordionItem" aria-expanded="false" aria-controls="highlightCardsAccordionItem">
          <div class="d-flex flex-fill justify-content-between align-items-center">
            <span class="cms-accordion-title-1">Cards em destaque</span>
            <div class="d-flex align-items-center gap-lg-4 me-lg-5">
              <div class="form-check form-switch form-switch-lg main-switch position-relative z-index-100">
                <input class="form-check-input" type="checkbox" id="show-section">
              </div>
              <label for="show-section" class="form-label mb-0">Exibir</label>
            </div>
          </div>
        </button>
      </h2>
      <div id="highlightCardsAccordionItem" class="accordion-collapse collapse" aria-labelledby="highlightCardsAccordionHeader" data-bs-parent="#cmsPageAdministrationAccordion">
        <div class="accordion-body">

          <div class="list-bordered mb-4">
            <div class="row border-top-0 g-4">
              <div class="col-xl-4">
                <label class="form-label">Ícone (125x125px)</label>
                    
                <div class="img-upload-preview-group">
                  <div class="img-upload-preview preview-circle"></div>

                  <label for="highlight-cards-icon-input-1" id="highlight-cards-icon-input-label-1" class="form-control form-control-lg btn-file-input"></label>
                  <input class="file-input img-upload-input" id="highlight-cards-icon-input-1" type="file">
                </div>
              </div>
              <div class="col-xl-4">
                <label for="highlight-cards-item-title-1" class="form-label">Título</label>
                <input type="text" class="form-control" id="highlight-cards-item-title-1">
              </div>
              <div class="col-xl-4">
                <label for="highlight-cards-item-description-1" class="form-label">Descrição</label>
                <div class="d-flex gap-3">
                  <textarea class="form-control cms-textarea" name="" id="highlight-cards-item-description-1"></textarea>
                  <a href="#" class="btn btn-main cms-btn">
                    <svg width="16" height="16" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 3.5H1.91667H11.25" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.66699 3.50002V2.33335C3.66699 2.02393 3.78991 1.72719 4.0087 1.5084C4.22749 1.2896 4.52424 1.16669 4.83366 1.16669H7.16699C7.47641 1.16669 7.77316 1.2896 7.99195 1.5084C8.21074 1.72719 8.33366 2.02393 8.33366 2.33335V3.50002M10.0837 3.50002V11.6667C10.0837 11.9761 9.96074 12.2729 9.74195 12.4916C9.52316 12.7104 9.22641 12.8334 8.91699 12.8334H3.08366C2.77424 12.8334 2.47749 12.7104 2.2587 12.4916C2.03991 12.2729 1.91699 11.9761 1.91699 11.6667V3.50002H10.0837Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.83301 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.16699 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                  </a>
                </div>
              </div>
            </div>
            <div class="row g-4">
              <div class="col-xl-4">
                <label class="form-label">Ícone</label>
                    
                <div class="img-upload-preview-group">
                  <div class="img-upload-preview preview-circle"></div>

                  <label for="highlight-cards-icon-input-2" id="highlight-cards-icon-input-label-2" class="form-control form-control-lg btn-file-input"></label>
                  <input class="file-input img-upload-input" id="highlight-cards-icon-input-2" type="file">
                </div>
              </div>
              <div class="col-xl-4">
                <label for="highlight-cards-item-title-2" class="form-label">Título</label>
                <input type="text" class="form-control" id="highlight-cards-item-title-2">
              </div>
              <div class="col-xl-4">
                <label for="highlight-cards-item-description-2" class="form-label">Descrição</label>
                <div class="d-flex gap-3">
                  <textarea class="form-control cms-textarea" name="" id="highlight-cards-item-description-2"></textarea>
                  <a href="#" class="btn btn-main cms-btn">
                    <svg width="16" height="16" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 3.5H1.91667H11.25" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.66699 3.50002V2.33335C3.66699 2.02393 3.78991 1.72719 4.0087 1.5084C4.22749 1.2896 4.52424 1.16669 4.83366 1.16669H7.16699C7.47641 1.16669 7.77316 1.2896 7.99195 1.5084C8.21074 1.72719 8.33366 2.02393 8.33366 2.33335V3.50002M10.0837 3.50002V11.6667C10.0837 11.9761 9.96074 12.2729 9.74195 12.4916C9.52316 12.7104 9.22641 12.8334 8.91699 12.8334H3.08366C2.77424 12.8334 2.47749 12.7104 2.2587 12.4916C2.03991 12.2729 1.91699 11.9761 1.91699 11.6667V3.50002H10.0837Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.83301 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.16699 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                  </a>
                </div>
              </div>
            </div>
          </div>
          
          <a class="btn bg-main-dark rounded-pill du-main-btn text-white ms-auto toggleFormContentBtn" href="#" data-target="#formHighlightCards" data-format="create" data-type="show">Adicionar novo</a>
          
          <div class="add-edit-item" id="formHighlightCards">
            <h1 class="add-edit-item-title"></h1>

            <div class="add-edit-item-card">
              <form action="" class="row g-3">
                <div class="col-lg-3">
                  <label class="form-label">Ícone</label>
                    
                  <div class="img-upload-preview-group d-block">
                    
                    <label for="new-highlight-cards-icon-input" id="new-highlight-cards-icon-label" class="form-control form-control-lg btn-file-input"></label>
                    <input class="file-input img-upload-input" id="new-highlight-cards-icon-input" type="file">

                    <div class="img-upload-preview preview-circle mt-2"></div>
                  </div>

                </div>                
                <div class="col-lg-4">
                  <label for="new-highlight-cards-item-title" class="form-label">Título</label>
                  <input type="text" class="form-control" id="new-highlight-cards-item-title">
                </div>
                <div class="col-lg-5">
                  <label for="new-highlight-cards-item-description" class="form-label">Descrição</label>
                  <textarea class="form-control cms-textarea" name="" id="new-highlight-cards-item-description"></textarea>
                </div>
                <div class="col-12 d-flex justify-content-end gap-3">
                  <a class="btn bt-white rounded-pill du-white-btn toggleFormContentBtn" href="#" data-target="#formHighlightCards" data-format="create" data-type="hide">Cancelar</a>
                  <a class="btn bg-main-dark rounded-pill du-main-btn text-white" href="#">Adicionar</a>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="accordion-item">
      <h2 class="accordion-header" id="howWorksAccordionHeader">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#howWorksAccordionItem" aria-expanded="false" aria-controls="howWorksAccordionItem">
          <div class="d-flex flex-fill justify-content-between align-items-center">
            <span class="cms-accordion-title-1">Como funciona</span>
            <div class="d-flex align-items-center gap-lg-4 me-lg-5">
              <div class="form-check form-switch form-switch-lg main-switch position-relative z-index-100">
                <input class="form-check-input" type="checkbox" id="show-section">
              </div>
              <label for="show-section" class="form-label mb-0">Exibir</label>
            </div>
          </div>
        </button>
      </h2>
      <div id="howWorksAccordionItem" class="accordion-collapse collapse" aria-labelledby="howWorksAccordionHeader" data-bs-parent="#cmsPageAdministrationAccordion">
        <div class="accordion-body">
          <div class="list-border-bottom">
            <div class="row gy-4">
              <div class="col-lg-2">
                <label for="how-works-item-number-1" class="form-label">Nº</label>
                <input type="text" class="form-control" id="benefits-item-number-1">
              </div>
              <div class="col-lg-5">
                <label for="how-works-item-title-1" class="form-label">Título</label>
                <input type="text" class="form-control" id="how-works-item-title-1">
              </div>
              <div class="col-lg-5">
                <label for="how-works-item-description-1" class="form-label">Descrição</label>
                <div class="d-flex gap-2 align-items-center">
                  <input type="text" class="form-control flex-1" id="how-works-item-description-1">                  
                  <a href="#" class="btn btn-main cms-btn">
                    <svg width="16" height="16" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 3.5H1.91667H11.25" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.66699 3.50002V2.33335C3.66699 2.02393 3.78991 1.72719 4.0087 1.5084C4.22749 1.2896 4.52424 1.16669 4.83366 1.16669H7.16699C7.47641 1.16669 7.77316 1.2896 7.99195 1.5084C8.21074 1.72719 8.33366 2.02393 8.33366 2.33335V3.50002M10.0837 3.50002V11.6667C10.0837 11.9761 9.96074 12.2729 9.74195 12.4916C9.52316 12.7104 9.22641 12.8334 8.91699 12.8334H3.08366C2.77424 12.8334 2.47749 12.7104 2.2587 12.4916C2.03991 12.2729 1.91699 11.9761 1.91699 11.6667V3.50002H10.0837Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.83301 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.16699 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                  </a>
                </div>
              </div>
            </div>
            
            <div class="row gy-4">
              <div class="col-lg-2">
                <label for="how-works-item-number-2" class="form-label">Nº</label>
                <input type="text" class="form-control" id="how-works-item-title-2">
              </div>
              <div class="col-lg-5">
                <label for="how-works-item-title-2" class="form-label">Título</label>
                <input type="text" class="form-control" id="how-works-item-title-2">
              </div>
              <div class="col-lg-5">
                <label for="how-works-item-description-2" class="form-label">Descrição</label>
                <div class="d-flex gap-2 align-items-center">
                  <input type="text" class="form-control flex-1" id="how-works-item-description-2">                  
                  <a href="#" class="btn btn-main cms-btn">
                    <svg width="16" height="16" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 3.5H1.91667H11.25" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.66699 3.50002V2.33335C3.66699 2.02393 3.78991 1.72719 4.0087 1.5084C4.22749 1.2896 4.52424 1.16669 4.83366 1.16669H7.16699C7.47641 1.16669 7.77316 1.2896 7.99195 1.5084C8.21074 1.72719 8.33366 2.02393 8.33366 2.33335V3.50002M10.0837 3.50002V11.6667C10.0837 11.9761 9.96074 12.2729 9.74195 12.4916C9.52316 12.7104 9.22641 12.8334 8.91699 12.8334H3.08366C2.77424 12.8334 2.47749 12.7104 2.2587 12.4916C2.03991 12.2729 1.91699 11.9761 1.91699 11.6667V3.50002H10.0837Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.83301 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.16699 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                  </a>
                </div>
              </div>
            </div>
            
            <div class="row gy-4">
              <div class="col-lg-2">
                <label for="how-works-item-number-3" class="form-label">Nº</label>
                <input type="text" class="form-control" id="how-works-item-title-3">
              </div>
              <div class="col-lg-5">
                <label for="how-works-item-title-3" class="form-label">Título</label>
                <input type="text" class="form-control" id="how-works-item-title-3">
              </div>
              <div class="col-lg-5">
                <label for="how-works-item-description-3" class="form-label">Descrição</label>
                <div class="d-flex gap-2 align-items-center">
                  <input type="text" class="form-control flex-1" id="how-works-item-description-3">                  
                  <a href="#" class="btn btn-main cms-btn">
                    <svg width="16" height="16" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 3.5H1.91667H11.25" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.66699 3.50002V2.33335C3.66699 2.02393 3.78991 1.72719 4.0087 1.5084C4.22749 1.2896 4.52424 1.16669 4.83366 1.16669H7.16699C7.47641 1.16669 7.77316 1.2896 7.99195 1.5084C8.21074 1.72719 8.33366 2.02393 8.33366 2.33335V3.50002M10.0837 3.50002V11.6667C10.0837 11.9761 9.96074 12.2729 9.74195 12.4916C9.52316 12.7104 9.22641 12.8334 8.91699 12.8334H3.08366C2.77424 12.8334 2.47749 12.7104 2.2587 12.4916C2.03991 12.2729 1.91699 11.9761 1.91699 11.6667V3.50002H10.0837Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.83301 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.16699 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                  </a>
                </div>
              </div>
            </div>
          </div>

          <a class="btn bg-main-dark rounded-pill du-main-btn text-white ms-auto toggleFormContentBtn" href="#" data-target="#formHowWorks" data-format="create" data-type="show">Adicionar novo</a>

          <div class="add-edit-item" id="formHowWorks">
            <h1 class="add-edit-item-title"></h1>

            <div class="add-edit-item-card">
              <div class="row g-4">
                <div class="col-lg-2">
                  <label for="how-works-item-number-1" class="form-label">Nº</label>
                  <input type="text" class="form-control" id="benefits-item-number-1">
                </div>
                <div class="col-lg-5">
                  <label for="new-benefit-title" class="form-label">Título</label>
                  <input type="text" class="form-control" id="new-benefit-title">
                </div>
                <div class="col-lg-5">
                  <label for="new-benefit-description" class="form-label">Descrição</label>
                  <input type="text" class="form-control" id="new-benefit-description">
                </div>
                <div class="col-12 d-flex justify-content-end gap-3">
                  <a class="btn bt-white rounded-pill du-white-btn toggleFormContentBtn" href="#" data-target="#formHowWorks" data-format="create" data-type="hide">Cancelar</a>
                  <a class="btn bg-main-dark rounded-pill du-main-btn text-white" href="#">Adicionar</a>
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
              <label for="offer-request-emails" class="form-label">E-mail(s)</label>
              <input type="email" class="form-control" id="offer-request-emails">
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
      <h2 class="accordion-header" id="questionsAccordionHeader">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#questionsAccordionItem" aria-expanded="false" aria-controls="questionsAccordionItem">
          <div class="d-flex flex-fill justify-content-between align-items-center">
            <span class="cms-accordion-title-1">Dúvidas FAQ</span>
            <div class="d-flex align-items-center gap-lg-4 me-lg-5">
              <div class="form-check form-switch form-switch-lg main-switch position-relative z-index-100">
                <input class="form-check-input" type="checkbox" id="show-section">
              </div>
              <label for="show-section" class="form-label mb-0">Exibir</label>
            </div>
          </div>
        </button>
      </h2>
      <div id="questionsAccordionItem" class="accordion-collapse collapse" aria-labelledby="questionsAccordionHeader" data-bs-parent="#cmsPageAdministrationAccordion">
        <div class="accordion-body">
          
          <div class="row gx-4 gy-3">
            <div class="col-lg-5">
              <label for="questions-title" class="form-label">Título</label>
              <input type="text" class="form-control" id="questions-title">
            </div>
            <div class="col-lg-7">
              <label for="questions-subtitle" class="form-label">Subtítulo</label>
              <input type="text" class="form-control" id="questions-subtitle">
            </div>
          </div>

          <div class="list-bordered my-4">
            <div class="row gx-4">
              <div class="col-xl-11 col-sm-10">
                <div class="row g-4">
                  <div class="col-12">
                    <label for="questions-item-question-1" class="form-label">Pergunta</label>
                    <input type="text" class="form-control" id="questions-item-question-1">
                  </div>
                  <div class="col-12">
                    <label for="questions-item-response-1" class="form-label">Resposta</label>
                    <textarea class="form-control cms-textarea" name="" id="questions-item-response-1"></textarea>
                  </div>
                </div>
              </div>
              <div class="col-xl-1 col-sm-2 d-flex justify-content-end">
                <a href="#" class="btn btn-main cms-btn">
                  <svg width="16" height="16" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 3.5H1.91667H11.25" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.66699 3.50002V2.33335C3.66699 2.02393 3.78991 1.72719 4.0087 1.5084C4.22749 1.2896 4.52424 1.16669 4.83366 1.16669H7.16699C7.47641 1.16669 7.77316 1.2896 7.99195 1.5084C8.21074 1.72719 8.33366 2.02393 8.33366 2.33335V3.50002M10.0837 3.50002V11.6667C10.0837 11.9761 9.96074 12.2729 9.74195 12.4916C9.52316 12.7104 9.22641 12.8334 8.91699 12.8334H3.08366C2.77424 12.8334 2.47749 12.7104 2.2587 12.4916C2.03991 12.2729 1.91699 11.9761 1.91699 11.6667V3.50002H10.0837Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.83301 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.16699 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
              </div>
            </div>
            <div class="row gx-4">
              <div class="col-xl-11 col-sm-10">
                <div class="row g-4">
                  <div class="col-12">
                    <label for="questions-item-question-1" class="form-label">Pergunta</label>
                    <input type="text" class="form-control" id="questions-item-question-1">
                  </div>
                  <div class="col-12">
                    <label for="questions-item-response-1" class="form-label">Resposta</label>
                    <textarea class="form-control cms-textarea" name="" id="questions-item-response-1"></textarea>
                  </div>
                </div>
              </div>
              <div class="col-xl-1 col-sm-2 d-flex justify-content-end">
                <a href="#" class="btn btn-main cms-btn">
                  <svg width="16" height="16" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 3.5H1.91667H11.25" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.66699 3.50002V2.33335C3.66699 2.02393 3.78991 1.72719 4.0087 1.5084C4.22749 1.2896 4.52424 1.16669 4.83366 1.16669H7.16699C7.47641 1.16669 7.77316 1.2896 7.99195 1.5084C8.21074 1.72719 8.33366 2.02393 8.33366 2.33335V3.50002M10.0837 3.50002V11.6667C10.0837 11.9761 9.96074 12.2729 9.74195 12.4916C9.52316 12.7104 9.22641 12.8334 8.91699 12.8334H3.08366C2.77424 12.8334 2.47749 12.7104 2.2587 12.4916C2.03991 12.2729 1.91699 11.9761 1.91699 11.6667V3.50002H10.0837Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.83301 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.16699 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
              </div>
            </div>
          </div>
          
          <a class="btn bg-main-dark rounded-pill du-main-btn text-white ms-auto toggleFormContentBtn" href="#" data-target="#formQuestions" data-format="create" data-type="show">Adicionar novo</a>
          
          <div class="add-edit-item" id="formQuestions">
            <h1 class="add-edit-item-title"></h1>

            <div class="add-edit-item-card">
              <div class="row g-3">              
                <div class="col-lg-12">
                  <label for="new-questions-item-question" class="form-label">Pergunta</label>
                  <input type="text" class="form-control" id="new-questions-item-question">
                </div>
                <div class="col-lg-12">
                  <label for="new-questions-item-response" class="form-label">Resposta</label>
                  <textarea class="form-control cms-textarea" name="" id="new-questions-item-response"></textarea>
                </div>
                <div class="col-12 d-flex justify-content-end gap-3">
                  <a class="btn bt-white rounded-pill du-white-btn toggleFormContentBtn" href="#" data-target="#formQuestions" data-format="create" data-type="hide">Cancelar</a>
                  <a class="btn bg-main-dark rounded-pill du-main-btn text-white" href="#">Adicionar</a>
                </div>
              </div>
            </div>
          </div>         
        </div>
      </div>
    </div>

  </div>
</section>

@endsection