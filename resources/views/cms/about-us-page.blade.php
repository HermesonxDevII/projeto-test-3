@extends('layouts.cms')

@section('content')

<div class="page-top d-flex flex-sm-row gap-sm-0 gap-3 flex-column justify-content-between">
  <h1 class="du-title-1 mt-0">Sobre Nós</h1>
  <div class="d-flex align-items-center gap-3">
    <a class="btn bt-white rounded-pill du-white-btn" href="about-us.php">Acessar página</a>
    <a class="btn bg-main-dark rounded-pill du-main-btn text-white" href="#">Salvar Alterações</a>
  </div>
</div>

<section class="cms-page-accordions">
  <div class="cms-accordion accordion" id="cmsPageAboutUsAccordion">
    <div class="accordion-item">
      <h2 class="accordion-header" id="topAccordionHeader">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#topAccordionItem" aria-expanded="false" aria-controls="topAccordionItem">
          <div class="d-flex flex-fill justify-content-between align-items-center">
            <span class="cms-accordion-title-1">Topo</span>            
          </div>
        </button>
      </h2>
      <div id="topAccordionItem" class="accordion-collapse collapse" aria-labelledby="topAccordionHeader" data-bs-parent="#cmsPageAboutUsAccordion">
        <div class="accordion-body">
          <div class="row gx-4 gy-3">
            <div class="col-lg-5">
              <label class="form-label">Imagem de destaque</label>
                
              <div class="img-upload-preview-group">
                <div class="img-upload-preview"></div>

                <label for="about-us-top-img-input" id="about-us-top-img-label" class="form-control form-control-lg btn-file-input"></label>
                <input class="file-input img-upload-input" id="about-us-top-img-input" type="file">
              </div>
            </div>
            <div class="col-lg-7">
              <label for="about-us-top-title" class="form-label">Título</label>
              <input type="text" class="form-control" id="about-us-top-title">
            </div>
          </div>

          <div class="list-bordered mt-4">
            <div class="row">
              <div class="col-lg-6">
                <div class="row gy-4">
                  <div class="col-10">
                    <label class="form-label">Ícone 1</label>
                      
                    <div class="img-upload-preview-group">
                      <div class="img-upload-preview"></div>
    
                      <label for="about-us-top-icon-input-1" id="about-us-top-icon-label-1" class="form-control form-control-lg btn-file-input"></label>
                      <input class="file-input img-upload-input" id="about-us-top-icon-input-1" type="file">
                    </div>
                  </div>
                  <div class="col-12">
                    <label for="about-us-top-description-1" class="form-label">Descrição 1</label>
                    <textarea class="form-control cms-textarea" name="" id="about-us-top-description-1"></textarea>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="row gy-4">
                  <div class="col-10">
                    <label class="form-label">Ícone 2</label>
                      
                    <div class="img-upload-preview-group">
                      <div class="img-upload-preview"></div>
    
                      <label for="about-us-top-icon-input-2" id="about-us-top-icon-label-2" class="form-control form-control-lg btn-file-input"></label>
                      <input class="file-input img-upload-input" id="about-us-top-icon-input-2" type="file">
                    </div>
                  </div>
                  <div class="col-12">
                    <label for="about-us-top-description-2" class="form-label">Descrição 2</label>
                    <textarea class="form-control cms-textarea" name="" id="about-us-top-description-2"></textarea>
                  </div>
                </div>
              </div>
            </div>
          </div>
          
        </div>
      </div>
    </div>
    <div class="accordion-item">
      <h2 class="accordion-header" id="highlightIconsAccordionHeader">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#highlightIconsAccordionItem" aria-expanded="false" aria-controls="highlightIconsAccordionItem">
          <div class="d-flex flex-fill justify-content-between align-items-center">
            <span class="cms-accordion-title-1">Ícones de destaque</span>
          </div>
        </button>
      </h2>
      <div id="highlightIconsAccordionItem" class="accordion-collapse collapse" aria-labelledby="highlightIconsAccordionHeader" data-bs-parent="#cmsPageAboutUsAccordion">
        <div class="accordion-body">
          <div class="row gx-4 gy-3">
            <div class="col-lg-5">
              <label for="highlight-icons-title" class="form-label">Título</label>
              <input type="text" class="form-control" id="highlight-icons-title">
            </div>
            <div class="col-lg-7">
              <label for="highlight-icons-subtitle" class="form-label">Subtítulo</label>
              <input type="text" class="form-control" id="highlight-icons-subtitle">
            </div>
          </div>

          <div class="list-bordered my-4">
            <div class="row">
              <div class="col-lg-4">
                <label class="form-label">Ícone</label>
                    
                <div class="img-upload-preview-group">
                  <div class="img-upload-preview preview-circle"></div>

                  <label for="highlight-icons-icon-input-1" id="highlight-icons-icon-input-label-1" class="form-control form-control-lg btn-file-input"></label>
                  <input class="file-input img-upload-input" id="highlight-icons-icon-input-1" type="file">
                </div>
              </div>
              <div class="col-lg-4">
                <label for="highlight-icons-item-title-1" class="form-label">Título</label>
                <input type="text" class="form-control" id="highlight-icons-item-title-1">
              </div>
              <div class="col-lg-4">
                <label for="highlight-icons-item-description-1" class="form-label">Descrição</label>
                <div class="d-flex gap-3">
                  <textarea class="form-control cms-textarea" name="" id="highlight-icons-item-description-1"></textarea>
                  <a href="#" class="btn btn-main cms-btn">
                    <svg width="16" height="16" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 3.5H1.91667H11.25" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.66699 3.50002V2.33335C3.66699 2.02393 3.78991 1.72719 4.0087 1.5084C4.22749 1.2896 4.52424 1.16669 4.83366 1.16669H7.16699C7.47641 1.16669 7.77316 1.2896 7.99195 1.5084C8.21074 1.72719 8.33366 2.02393 8.33366 2.33335V3.50002M10.0837 3.50002V11.6667C10.0837 11.9761 9.96074 12.2729 9.74195 12.4916C9.52316 12.7104 9.22641 12.8334 8.91699 12.8334H3.08366C2.77424 12.8334 2.47749 12.7104 2.2587 12.4916C2.03991 12.2729 1.91699 11.9761 1.91699 11.6667V3.50002H10.0837Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.83301 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.16699 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                  </a>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-lg-4">
                <label class="form-label">Ícone</label>
                    
                <div class="img-upload-preview-group">
                  <div class="img-upload-preview preview-circle"></div>

                  <label for="highlight-icons-icon-input-2" id="highlight-icons-icon-input-label-2" class="form-control form-control-lg btn-file-input"></label>
                  <input class="file-input img-upload-input" id="highlight-icons-icon-input-2" type="file">
                </div>
              </div>
              <div class="col-lg-4">
                <label for="highlight-icons-item-title-2" class="form-label">Título</label>
                <input type="text" class="form-control" id="highlight-icons-item-title-2">
              </div>
              <div class="col-lg-4">
                <label for="highlight-icons-item-description-2" class="form-label">Descrição</label>
                <div class="d-flex gap-3">
                  <textarea class="form-control cms-textarea" name="" id="highlight-icons-item-description-2"></textarea>
                  <a href="#" class="btn btn-main cms-btn">
                    <svg width="16" height="16" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 3.5H1.91667H11.25" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.66699 3.50002V2.33335C3.66699 2.02393 3.78991 1.72719 4.0087 1.5084C4.22749 1.2896 4.52424 1.16669 4.83366 1.16669H7.16699C7.47641 1.16669 7.77316 1.2896 7.99195 1.5084C8.21074 1.72719 8.33366 2.02393 8.33366 2.33335V3.50002M10.0837 3.50002V11.6667C10.0837 11.9761 9.96074 12.2729 9.74195 12.4916C9.52316 12.7104 9.22641 12.8334 8.91699 12.8334H3.08366C2.77424 12.8334 2.47749 12.7104 2.2587 12.4916C2.03991 12.2729 1.91699 11.9761 1.91699 11.6667V3.50002H10.0837Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.83301 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.16699 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                  </a>
                </div>
              </div>
            </div>
          </div>
          
          <a class="btn bg-main-dark rounded-pill du-main-btn text-white ms-auto toggleFormContentBtn" href="#" data-target="#formHighlightIcons" data-format="create" data-type="show">Adicionar novo</a>
          
          <div class="add-edit-item" id="formHighlightIcons">
            <h1 class="add-edit-item-title"></h1>

            <div class="add-edit-item-card">
              <form action="" class="row g-3">
                <div class="col-lg-3">
                  <label class="form-label">Ícone</label>
                    
                  <div class="img-upload-preview-group d-block">
                    
                    <label for="new-highlight-icons-icon-input" id="new-highlight-icons-icon-label" class="form-control form-control-lg btn-file-input"></label>
                    <input class="file-input img-upload-input" id="new-highlight-icons-icon-input" type="file">

                    <div class="img-upload-preview preview-circle mt-2"></div>
                  </div>

                </div>                
                <div class="col-lg-4">
                  <label for="new-highlight-icons-item-title" class="form-label">Título</label>
                  <input type="text" class="form-control" id="new-highlight-icons-item-title">
                </div>
                <div class="col-lg-5">
                  <label for="new-highlight-icons-item-description" class="form-label">Descrição</label>
                  <textarea class="form-control cms-textarea" name="" id="new-highlight-icons-item-description"></textarea>
                </div>
                <div class="col-12 d-flex justify-content-end gap-3">
                  <a class="btn bt-white rounded-pill du-white-btn toggleFormContentBtn" href="#" data-target="#formHighlightIcons" data-format="create" data-type="hide">Cancelar</a>
                  <a class="btn bg-main-dark rounded-pill du-main-btn text-white" href="#">Adicionar</a>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="accordion-item">
      <h2 class="accordion-header" id="topAccordionHeader">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#ceoAreaAccordionItem" aria-expanded="false" aria-controls="ceoAreaAccordionItem">
          <div class="d-flex flex-fill justify-content-between align-items-center">
            <span class="cms-accordion-title-1">Área do CEO</span>
            <div class="d-flex align-items-center gap-lg-4 me-lg-5">
              <div class="form-check form-switch form-switch-lg main-switch position-relative z-index-100">
                <input class="form-check-input" type="checkbox" id="show-section">
              </div>
              <label for="show-section" class="form-label mb-0">Exibir</label>
            </div>
          </div>
        </button>
      </h2>
      <div id="ceoAreaAccordionItem" class="accordion-collapse collapse" aria-labelledby="ceoAreaAccordionHeader" data-bs-parent="#cmsPageAboutUsAccordion">
        <div class="accordion-body">
          <div class="row gx-4 gy-3">
            <div class="col-lg-6">
              <label for="ceo-main-phrase" class="form-label">Frase Principal</label>
              <input type="text" class="form-control" id="ceo-main-phrase">
            </div>
            <div class="col-lg-6">
              <label for="ceo-name-role" class="form-label">Nome e cargo</label>
              <input type="text" class="form-control" id="ceo-name-role">
            </div>
            <div class="col-lg-5">
              <label class="form-label">Imagem de destaque</label>
                
              <div class="img-upload-preview-group">
                <div class="img-upload-preview"></div>

                <label for="ceo-img-input" id="ceo-img-label" class="form-control form-control-lg btn-file-input"></label>
                <input class="file-input img-upload-input" id="ceo-img-input" type="file">
              </div>
            </div>
            <div class="col-lg-6 offset-lg-1">
              <label for="ceo-description" class="form-label">Descrição</label>
              <textarea class="form-control cms-textarea" name="" id="ceo-description"></textarea>
            </div>         
          </div>          
        </div>
      </div>
    </div>

  </div>
</section>

@endsection