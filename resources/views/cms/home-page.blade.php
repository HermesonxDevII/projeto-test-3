@extends('layouts.cms')

@section('content')

<div class="page-top d-flex flex-sm-row gap-sm-0 gap-3 flex-column justify-content-between">
  <h1 class="du-title-1 mt-0">Página principal</h1>
  <div class="d-flex align-items-center gap-3">
    <a class="btn bt-white rounded-pill du-white-btn" href="index.php">Acessar página</a>
    <a class="btn bg-main-dark rounded-pill du-main-btn text-white" href="#">Salvar Alterações</a>
  </div>
</div>

<section class="cms-page-accordions">
  <div class="cms-accordion accordion" id="cmsPageHomeAccordion">
    <div class="accordion-item" id="highlight-banner">
      <h2 class="accordion-header" id="cmsPageHomeBanner">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#cmsPageHome" aria-expanded="false" aria-controls="cmsPageHome">
          <div class="d-flex flex-fill justify-content-between align-items-center">
            <span class="cms-accordion-title-1">Banner de destaque</span>
            <div class="d-flex align-items-center gap-lg-4 me-lg-5 d-none">
              <div class="form-check form-switch form-switch-lg main-switch position-relative z-index-100">
                <input class="form-check-input" type="checkbox" id="show-section">
              </div>
              <label for="show-section" class="form-label mb-0">Exibir</label>
            </div>
          </div>
        </button>        
      </h2>
      <div id="cmsPageHome" class="accordion-collapse collapse" aria-labelledby="cmsPageHomeBanner" data-bs-parent="#cmsPageHomeAccordion">
        <div class="accordion-body">
          <table class="display cms-table">
            <thead>
              <tr>
                <th>Nome da página</th>
                <th class="w-75"></th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>Banner 1</td>
                <td class="d-flex gap-2">
                  <a class="btn btn-main cms-btn ms-auto toggleFormContentBtn" href="#" data-target="#formHighlightBanner" data-format="edit" data-type="show" data-code="1234">
                    <svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.0417 2.12501C12.2278 1.93897 12.4486 1.7914 12.6917 1.69071C12.9348 1.59003 13.1953 1.53821 13.4584 1.53821C13.7215 1.53821 13.982 1.59003 14.2251 1.69071C14.4682 1.7914 14.689 1.93897 14.8751 2.12501C15.0611 2.31105 15.2087 2.53191 15.3094 2.77498C15.4101 3.01805 15.4619 3.27858 15.4619 3.54168C15.4619 3.80478 15.4101 4.0653 15.3094 4.30837C15.2087 4.55144 15.0611 4.7723 14.8751 4.95834L5.31258 14.5208L1.41675 15.5833L2.47925 11.6875L12.0417 2.12501Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                  </a>
                  <a href="#" class="btn btn-main cms-btn toggleFormContentBtn" href="#" data-target="#formHighlightBanner" data-format="edit" data-type="show" data-code="1234">
                    <svg width="16" height="16" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 3.5H1.91667H11.25" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.66699 3.50002V2.33335C3.66699 2.02393 3.78991 1.72719 4.0087 1.5084C4.22749 1.2896 4.52424 1.16669 4.83366 1.16669H7.16699C7.47641 1.16669 7.77316 1.2896 7.99195 1.5084C8.21074 1.72719 8.33366 2.02393 8.33366 2.33335V3.50002M10.0837 3.50002V11.6667C10.0837 11.9761 9.96074 12.2729 9.74195 12.4916C9.52316 12.7104 9.22641 12.8334 8.91699 12.8334H3.08366C2.77424 12.8334 2.47749 12.7104 2.2587 12.4916C2.03991 12.2729 1.91699 11.9761 1.91699 11.6667V3.50002H10.0837Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.83301 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.16699 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                  </a>
                </td>
              </tr>
              <tr>
                <td>Banner 2</td>
                <td class="d-flex gap-2">
                  <a class="btn btn-main cms-btn ms-auto toggleFormContentBtn" href="#" data-target="#formHighlightBanner" data-format="edit" data-type="show" data-code="2345">
                    <svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.0417 2.12501C12.2278 1.93897 12.4486 1.7914 12.6917 1.69071C12.9348 1.59003 13.1953 1.53821 13.4584 1.53821C13.7215 1.53821 13.982 1.59003 14.2251 1.69071C14.4682 1.7914 14.689 1.93897 14.8751 2.12501C15.0611 2.31105 15.2087 2.53191 15.3094 2.77498C15.4101 3.01805 15.4619 3.27858 15.4619 3.54168C15.4619 3.80478 15.4101 4.0653 15.3094 4.30837C15.2087 4.55144 15.0611 4.7723 14.8751 4.95834L5.31258 14.5208L1.41675 15.5833L2.47925 11.6875L12.0417 2.12501Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                  </a>
                  <a href="#" class="btn btn-main cms-btn">
                    <svg width="16" height="16" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 3.5H1.91667H11.25" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.66699 3.50002V2.33335C3.66699 2.02393 3.78991 1.72719 4.0087 1.5084C4.22749 1.2896 4.52424 1.16669 4.83366 1.16669H7.16699C7.47641 1.16669 7.77316 1.2896 7.99195 1.5084C8.21074 1.72719 8.33366 2.02393 8.33366 2.33335V3.50002M10.0837 3.50002V11.6667C10.0837 11.9761 9.96074 12.2729 9.74195 12.4916C9.52316 12.7104 9.22641 12.8334 8.91699 12.8334H3.08366C2.77424 12.8334 2.47749 12.7104 2.2587 12.4916C2.03991 12.2729 1.91699 11.9761 1.91699 11.6667V3.50002H10.0837Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.83301 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.16699 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                  </a>
                </td>
              </tr>
              <tr>
                <td>Banner 3</td>
                <td class="d-flex gap-2">
                  <a class="btn btn-main cms-btn ms-auto toggleFormContentBtn" href="#" data-target="#formHighlightBanner" data-format="edit" data-type="show" data-code="3456">
                    <svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.0417 2.12501C12.2278 1.93897 12.4486 1.7914 12.6917 1.69071C12.9348 1.59003 13.1953 1.53821 13.4584 1.53821C13.7215 1.53821 13.982 1.59003 14.2251 1.69071C14.4682 1.7914 14.689 1.93897 14.8751 2.12501C15.0611 2.31105 15.2087 2.53191 15.3094 2.77498C15.4101 3.01805 15.4619 3.27858 15.4619 3.54168C15.4619 3.80478 15.4101 4.0653 15.3094 4.30837C15.2087 4.55144 15.0611 4.7723 14.8751 4.95834L5.31258 14.5208L1.41675 15.5833L2.47925 11.6875L12.0417 2.12501Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                  </a>
                  <a href="#" class="btn btn-main cms-btn">
                    <svg width="16" height="16" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 3.5H1.91667H11.25" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.66699 3.50002V2.33335C3.66699 2.02393 3.78991 1.72719 4.0087 1.5084C4.22749 1.2896 4.52424 1.16669 4.83366 1.16669H7.16699C7.47641 1.16669 7.77316 1.2896 7.99195 1.5084C8.21074 1.72719 8.33366 2.02393 8.33366 2.33335V3.50002M10.0837 3.50002V11.6667C10.0837 11.9761 9.96074 12.2729 9.74195 12.4916C9.52316 12.7104 9.22641 12.8334 8.91699 12.8334H3.08366C2.77424 12.8334 2.47749 12.7104 2.2587 12.4916C2.03991 12.2729 1.91699 11.9761 1.91699 11.6667V3.50002H10.0837Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.83301 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.16699 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                  </a>
                </td>
              </tr>
            </tbody>
          </table>

          <hr>

          <a class="btn bg-main-dark rounded-pill du-main-btn text-white ms-auto toggleFormContentBtn" href="#" data-target="#formHighlightBanner" data-format="create" data-type="show">Adicionar novo</a>

          <div class="add-edit-item" id="formHighlightBanner">
            <h1 class="add-edit-item-title"></h1>

            <div class="add-edit-item-card">
              <form action="" class="row g-4">
                <div class="col-lg-5">
                  <label for="banner-title" class="form-label">Título</label>
                  <input type="text" class="form-control" id="banner-title">
                </div>
                <div class="col-lg-7">
                  <label for="main-phrase" class="form-label">Frase principal</label>
                  <input type="text" class="form-control" id="main-phrase">
                </div>
                <div class="col-lg-6">
                  <label class="form-label mb-4">Background</label>
                  
                  <div class="img-upload-preview-group">
                    <div class="img-upload-preview"></div>

                    <label for="background-input" id="background-input-label" class="form-control form-control-lg btn-file-input"></label>
                    <input class="file-input img-upload-input" id="background-input" type="file">
                  </div>

                </div>
                <div class="col-lg-6 d-flex align-items-end justify-content-end gap-2">
                  <a class="btn bt-white rounded-pill du-white-btn toggleFormContentBtn" href="#" data-target="#formHighlightBanner" data-format="create" data-type="hide">Cancelar</a>
                  <a class="btn bg-main-dark rounded-pill du-main-btn text-white" href="#">Salvar Alterações</a>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="accordion-item">
      <h2 class="accordion-header" id="iconAccordionHeader">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#iconAccordionItem" aria-expanded="false" aria-controls="iconAccordionItem">
          <div class="d-flex flex-fill justify-content-between align-items-center">
            <span class="cms-accordion-title-1">Ícones de destaque</span>
            <div class="d-flex align-items-center gap-lg-4 me-lg-5">
              <div class="form-check form-switch form-switch-lg main-switch position-relative z-index-100">
                <input class="form-check-input" type="checkbox" id="show-section">
              </div>
              <label for="show-section" class="form-label mb-0">Exibir</label>
            </div>
          </div>
        </button>
      </h2>
      <div id="iconAccordionItem" class="accordion-collapse collapse" aria-labelledby="iconAccordionHeader" data-bs-parent="#cmsPageHomeAccordion">
        <div class="accordion-body">
          <div class="list-border-bottom">
            <div class="row">
              <div class="col-lg-4">
                <label class="form-label">Ícone</label>
                    
                <div class="img-upload-preview-group">
                  <div class="img-upload-preview preview-circle"></div>

                  <label for="highlight-icon-input-1" id="highlight-icon-input-label-1" class="form-control form-control-lg btn-file-input"></label>
                  <input class="file-input img-upload-input" id="highlight-icon-input-1" type="file">
                </div>
              </div>
              <div class="col-lg-4">
                <label for="icon-title-1" class="form-label">Título</label>
                <input type="text" class="form-control" id="icon-title-1">
              </div>
              <div class="col-lg-4">
                <label for="icon-description-1" class="form-label">Descrição</label>
                <div class="d-flex gap-2">
                  <textarea class="form-control cms-textarea" name="" id="icon-description-1"></textarea>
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

                  <label for="highlight-icon-input-2" id="highlight-icon-input-label-2" class="form-control form-control-lg btn-file-input"></label>
                  <input class="file-input img-upload-input" id="highlight-icon-input-2" type="file">
                </div>
              </div>
              <div class="col-lg-4">
                <label for="icon-title-2" class="form-label">Título</label>
                <input type="text" class="form-control" id="icon-title-2">
              </div>
              <div class="col-lg-4">
                <label for="icon-description-2" class="form-label">Descrição</label>
                <div class="d-flex gap-2">
                  <textarea class="form-control cms-textarea" name="" id="icon-description-2"></textarea>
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

                  <label for="highlight-icon-input-3" id="highlight-icon-input-label-3" class="form-control form-control-lg btn-file-input"></label>
                  <input class="file-input img-upload-input" id="highlight-icon-input-3" type="file">
                </div>
              </div>
              <div class="col-lg-4">
                <label for="icon-title-3" class="form-label">Título</label>
                <input type="text" class="form-control" id="icon-title-3">
              </div>
              <div class="col-lg-4">
                <label for="icon-description-3" class="form-label">Descrição</label>
                <div class="d-flex gap-2">
                  <textarea class="form-control cms-textarea" name="" id="icon-description-3"></textarea>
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
                    
                    <label for="new-highlight-icon-input-1" id="new-highlight-icon-input-label-1" class="form-control form-control-lg btn-file-input"></label>
                    <input class="file-input img-upload-input" id="new-highlight-icon-input-1" type="file">

                    <div class="img-upload-preview preview-circle mt-2"></div>
                  </div>

                </div>                
                <div class="col-lg-4">
                  <label for="new-highlight-icon-title" class="form-label">Título</label>
                  <input type="text" class="form-control" id="new-highlight-icon-title">
                </div>
                <div class="col-lg-5">
                  <label for="new-highlight-icon-description" class="form-label">Descrição</label>
                  <textarea class="form-control cms-textarea" name="" id="new-highlight-icon-description"></textarea>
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
      <h2 class="accordion-header" id="announceAccordionHeader">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#announceAccordionItem" aria-expanded="false" aria-controls="announceAccordionItem">
          <div class="d-flex flex-fill justify-content-between align-items-center">
            <span class="cms-accordion-title-1">Anuncie seu imóvel</span>
            <div class="d-flex align-items-center gap-lg-4 me-lg-5">
              <div class="form-check form-switch form-switch-lg main-switch position-relative z-index-100">
                <input class="form-check-input" type="checkbox" id="show-section">
              </div>
              <label for="show-section" class="form-label mb-0">Exibir</label>
            </div>
          </div>
        </button>
      </h2>
      <div id="announceAccordionItem" class="accordion-collapse collapse" aria-labelledby="announceAccordionHeader" data-bs-parent="#cmsPageHomeAccordion">
        <div class="accordion-body">
          <div class="row gx-4 gy-3">
            <div class="col-lg-5">
              <label for="announce-title" class="form-label">Título</label>
              <input type="text" class="form-control" id="announce-title">
            </div>
            <div class="col-lg-7">
              <label for="announce-subtitle" class="form-label">Subtítulo</label>
              <input type="text" class="form-control" id="announce-subtitle">
            </div>
          </div>

          <div class="list-bordered my-4">
            <div class="row">
              <div class="col-lg-4">
                <label class="form-label">Ícone</label>
                    
                <div class="img-upload-preview-group">
                  <div class="img-upload-preview preview-circle"></div>

                  <label for="announce-icon-input-1" id="announce-icon-input-label-1" class="form-control form-control-lg btn-file-input"></label>
                  <input class="file-input img-upload-input" id="announce-icon-input-1" type="file">
                </div>
              </div>
              <div class="col-lg-4">
                <label for="announce-item-title-1" class="form-label">Título</label>
                <input type="text" class="form-control" id="announce-item-title-1">
              </div>
              <div class="col-lg-4">
                <label for="announce-item-description-1" class="form-label">Descrição</label>
                <div class="d-flex gap-3">
                  <textarea class="form-control cms-textarea" name="" id="announce-item-description-1"></textarea>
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

                  <label for="announce-icon-input-2" id="announce-icon-input-label-2" class="form-control form-control-lg btn-file-input"></label>
                  <input class="file-input img-upload-input" id="announce-icon-input-2" type="file">
                </div>
              </div>
              <div class="col-lg-4">
                <label for="announce-item-title-2" class="form-label">Título</label>
                <input type="text" class="form-control" id="announce-item-title-2">
              </div>
              <div class="col-lg-4">
                <label for="announce-item-description-2" class="form-label">Descrição</label>
                <div class="d-flex gap-3">
                  <textarea class="form-control cms-textarea" name="" id="announce-item-description-2"></textarea>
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

                  <label for="announce-icon-input-3" id="announce-icon-input-label-3" class="form-control form-control-lg btn-file-input"></label>
                  <input class="file-input img-upload-input" id="announce-icon-input-3" type="file">
                </div>
              </div>
              <div class="col-lg-4">
                <label for="announce-item-title-3" class="form-label">Título</label>
                <input type="text" class="form-control" id="announce-item-title-3">
              </div>
              <div class="col-lg-4">
                <label for="announce-item-description-3" class="form-label">Descrição</label>
                <div class="d-flex gap-3">
                  <textarea class="form-control cms-textarea" name="" id="announce-item-description-3"></textarea>
                  <a href="#" class="btn btn-main cms-btn">
                    <svg width="16" height="16" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 3.5H1.91667H11.25" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.66699 3.50002V2.33335C3.66699 2.02393 3.78991 1.72719 4.0087 1.5084C4.22749 1.2896 4.52424 1.16669 4.83366 1.16669H7.16699C7.47641 1.16669 7.77316 1.2896 7.99195 1.5084C8.21074 1.72719 8.33366 2.02393 8.33366 2.33335V3.50002M10.0837 3.50002V11.6667C10.0837 11.9761 9.96074 12.2729 9.74195 12.4916C9.52316 12.7104 9.22641 12.8334 8.91699 12.8334H3.08366C2.77424 12.8334 2.47749 12.7104 2.2587 12.4916C2.03991 12.2729 1.91699 11.9761 1.91699 11.6667V3.50002H10.0837Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.83301 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.16699 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                  </a>
                </div>
              </div>
            </div>
          </div>
          
          <a class="btn bg-main-dark rounded-pill du-main-btn text-white ms-auto toggleFormContentBtn" href="#" data-target="#formAnnounce" data-format="create" data-type="show">Adicionar novo</a>
          
          <div class="add-edit-item" id="formAnnounce">
            <h1 class="add-edit-item-title"></h1>

            <div class="add-edit-item-card">
              <form action="" class="row g-3">
                <div class="col-lg-3">
                  <label class="form-label">Ícone</label>
                    
                  <div class="img-upload-preview-group d-block">
                    
                    <label for="new-announce-icon-input" id="new-announce-icon-label" class="form-control form-control-lg btn-file-input"></label>
                    <input class="file-input img-upload-input" id="new-announce-icon-input" type="file">

                    <div class="img-upload-preview preview-circle mt-2"></div>
                  </div>

                </div>                
                <div class="col-lg-4">
                  <label for="new-announce-item-title" class="form-label">Título</label>
                  <input type="text" class="form-control" id="new-announce-item-title">
                </div>
                <div class="col-lg-5">
                  <label for="new-announce-item-description" class="form-label">Descrição</label>
                  <textarea class="form-control cms-textarea" name="" id="new-announce-item-description"></textarea>
                </div>
                <div class="col-12 d-flex justify-content-end gap-3">
                  <a class="btn bt-white rounded-pill du-white-btn toggleFormContentBtn" href="#" data-target="#formAnnounce" data-format="create" data-type="hide">Cancelar</a>
                  <a class="btn bg-main-dark rounded-pill du-main-btn text-white" href="#">Adicionar</a>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="accordion-item">
      <h2 class="accordion-header" id="twoCardsAccordionHeader">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#twoCardsAccordionItem" aria-expanded="false" aria-controls="twoCardsAccordionItem">
          <div class="d-flex flex-fill justify-content-between align-items-center">
            <span class="cms-accordion-title-1">2 Cards de destaque</span>
            <div class="d-flex align-items-center gap-lg-4 me-lg-5">
              <div class="form-check form-switch form-switch-lg main-switch position-relative z-index-100">
                <input class="form-check-input" type="checkbox" id="show-section">
              </div>
              <label for="show-section" class="form-label mb-0">Exibir</label>
            </div>
          </div>
        </button>
      </h2>
      <div id="twoCardsAccordionItem" class="accordion-collapse collapse" aria-labelledby="twoCardsAccordionHeader" data-bs-parent="#questionsAccordion">
        <div class="accordion-body">
          <div class="row g-5">
            <div class="col-lg-6">
              <div class="row gy-4">
                <div class="col-12">
                  <label for="two-cards-title-1" class="form-label">Título</label>
                  <input type="text" class="form-control" id="two-cards-title-1">
                </div>
                <div class="col-12">
                  <label for="two-cards-description-1" class="form-label">Descrição</label>
                  <textarea class="form-control cms-textarea" name="" id="two-cards-description-1"></textarea>
                </div>
                <div class="col-12">
                  <label class="form-label mb-4">Imagem</label>
                    
                  <div class="img-upload-preview-group">
                    <div class="img-upload-preview"></div>
  
                    <label for="two-cards-img-input-1" id="two-cards-img-label-1" class="form-control form-control-lg btn-file-input"></label>
                    <input class="file-input img-upload-input" id="two-cards-img-input-1" type="file">
                  </div>
                </div>
                <div class="col-lg-6">
                  <label for="two-cards-btn-text-1" class="form-label">Texto botão</label>
                  <input type="text" class="form-control" id="two-cards-btn-text-1">
                </div>
              </div>
            </div>
            <div class="col-lg-6">
              <div class="row gy-4">
                <div class="col-12">
                  <label for="two-cards-title-2" class="form-label">Título</label>
                  <input type="text" class="form-control" id="two-cards-title-2">
                </div>
                <div class="col-12">
                  <label for="two-cards-description-2" class="form-label">Descrição</label>
                  <textarea class="form-control cms-textarea" name="" id="two-cards-description-2"></textarea>
                </div>
                <div class="col-12">
                  <label class="form-label mb-4">Imagem</label>
                    
                  <div class="img-upload-preview-group">
                    <div class="img-upload-preview"></div>
  
                    <label for="two-cards-img-input-2" id="two-cards-img-label-2" class="form-control form-control-lg btn-file-input"></label>
                    <input class="file-input img-upload-input" id="two-cards-img-input-2" type="file">
                  </div>
                </div>
                <div class="col-lg-6">
                  <label for="two-cards-btn-text-2" class="form-label">Texto botão</label>
                  <input type="text" class="form-control" id="two-cards-btn-text-2">
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="accordion-item">
      <h2 class="accordion-header" id="administrationAccordionHeader">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#administrationAccordionItem" aria-expanded="false" aria-controls="administrationAccordionItem">
          <div class="d-flex flex-fill justify-content-between align-items-center" class="cms-accordion-title-1">
            <span class="cms-accordion-title-1">Cards - Processo de administração</span>
            <div class="d-flex align-items-center gap-lg-4 me-lg-5">
              <div class="form-check form-switch form-switch-lg main-switch position-relative z-index-100">
                <input class="form-check-input" type="checkbox" id="show-section">
              </div>
              <label for="show-section" class="form-label mb-0">Exibir</label>
            </div>
          </div>
        </button>
      </h2>
      <div id="administrationAccordionItem" class="accordion-collapse collapse" aria-labelledby="administrationAccordionHeader" data-bs-parent="#cmsPageHomeAccordion">
        <div class="accordion-body">
          <div class="row gx-4 gy-3">
            <div class="col-lg-4">
              <label for="administration-title" class="form-label">Título</label>
              <input type="text" class="form-control" id="administration-title">
            </div>
            <div class="col-lg-8">
              <label for="administration-subtitle" class="form-label">Subtítulo</label>
              <input type="text" class="form-control" id="administration-subtitle">
            </div>
          </div>

          <div class="list-bordered my-4">
            <div class="row">
              <div class="col-lg-6">
                <label class="form-label">Imagem</label>
                    
                <div class="img-upload-preview-group">
                  <div class="img-upload-preview"></div>

                  <label for="administration-img-input-1" id="administration-img-label-1" class="form-control form-control-lg btn-file-input"></label>
                  <input class="file-input img-upload-input" id="administration-img-input-1" type="file">
                </div>
              </div>
              <div class="col-lg-6">
                <label for="administration-title-1" class="form-label">Título</label>
                <div class="d-flex align-items-center gap-3">
                  <input type="text" class="form-control" id="administration-title-1">
                  <a href="#" class="btn btn-main cms-btn">
                    <svg width="16" height="16" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 3.5H1.91667H11.25" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.66699 3.50002V2.33335C3.66699 2.02393 3.78991 1.72719 4.0087 1.5084C4.22749 1.2896 4.52424 1.16669 4.83366 1.16669H7.16699C7.47641 1.16669 7.77316 1.2896 7.99195 1.5084C8.21074 1.72719 8.33366 2.02393 8.33366 2.33335V3.50002M10.0837 3.50002V11.6667C10.0837 11.9761 9.96074 12.2729 9.74195 12.4916C9.52316 12.7104 9.22641 12.8334 8.91699 12.8334H3.08366C2.77424 12.8334 2.47749 12.7104 2.2587 12.4916C2.03991 12.2729 1.91699 11.9761 1.91699 11.6667V3.50002H10.0837Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.83301 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.16699 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                  </a>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-lg-6">
                <label class="form-label">Imagem</label>
                    
                <div class="img-upload-preview-group">
                  <div class="img-upload-preview"></div>

                  <label for="administration-img-input-2" id="administration-img-label-2" class="form-control form-control-lg btn-file-input"></label>
                  <input class="file-input img-upload-input" id="administration-img-input-2" type="file">
                </div>
              </div>
              <div class="col-lg-6">
                <label for="administration-title-2" class="form-label">Título</label>
                <div class="d-flex align-items-center gap-3">
                  <input type="text" class="form-control" id="administration-title-2">
                  <a href="#" class="btn btn-main cms-btn">
                    <svg width="16" height="16" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 3.5H1.91667H11.25" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.66699 3.50002V2.33335C3.66699 2.02393 3.78991 1.72719 4.0087 1.5084C4.22749 1.2896 4.52424 1.16669 4.83366 1.16669H7.16699C7.47641 1.16669 7.77316 1.2896 7.99195 1.5084C8.21074 1.72719 8.33366 2.02393 8.33366 2.33335V3.50002M10.0837 3.50002V11.6667C10.0837 11.9761 9.96074 12.2729 9.74195 12.4916C9.52316 12.7104 9.22641 12.8334 8.91699 12.8334H3.08366C2.77424 12.8334 2.47749 12.7104 2.2587 12.4916C2.03991 12.2729 1.91699 11.9761 1.91699 11.6667V3.50002H10.0837Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.83301 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.16699 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                  </a>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-lg-6">
                <label class="form-label">Imagem</label>
                    
                <div class="img-upload-preview-group">
                  <div class="img-upload-preview"></div>

                  <label for="administration-img-input-3" id="administration-img-label-3" class="form-control form-control-lg btn-file-input"></label>
                  <input class="file-input img-upload-input" id="administration-img-input-3" type="file">
                </div>
              </div>
              <div class="col-lg-6">
                <label for="administration-title-3" class="form-label">Título</label>
                <div class="d-flex align-items-center gap-3">
                  <input type="text" class="form-control" id="administration-title-3">
                  <a href="#" class="btn btn-main cms-btn">
                    <svg width="16" height="16" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 3.5H1.91667H11.25" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.66699 3.50002V2.33335C3.66699 2.02393 3.78991 1.72719 4.0087 1.5084C4.22749 1.2896 4.52424 1.16669 4.83366 1.16669H7.16699C7.47641 1.16669 7.77316 1.2896 7.99195 1.5084C8.21074 1.72719 8.33366 2.02393 8.33366 2.33335V3.50002M10.0837 3.50002V11.6667C10.0837 11.9761 9.96074 12.2729 9.74195 12.4916C9.52316 12.7104 9.22641 12.8334 8.91699 12.8334H3.08366C2.77424 12.8334 2.47749 12.7104 2.2587 12.4916C2.03991 12.2729 1.91699 11.9761 1.91699 11.6667V3.50002H10.0837Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.83301 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.16699 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                  </a>
                </div>
              </div>
            </div>
          </div>
          
          <a class="btn bg-main-dark rounded-pill du-main-btn text-white ms-auto toggleFormContentBtn" href="#" data-target="#formAdministration" data-format="create" data-type="show">Adicionar novo</a>

          <div class="add-edit-item" id="formAdministration">
            <h1 class="add-edit-item-title"></h1>

            <div class="add-edit-item-card">
              <div class="row g-3">
                <div class="col-lg-6">
                  <label class="form-label">Imagem</label>
                    
                  <div class="img-upload-preview-group">
                    <div class="img-upload-preview"></div>
  
                    <label for="new-administration-img-input" id="new-administration-img-label" class="form-control form-control-lg btn-file-input"></label>
                    <input class="file-input img-upload-input" id="new-administration-img-input" type="file">
                  </div>

                </div>                
                <div class="col-lg-6">
                  <label for="new-administration-title" class="form-label">Título</label>
                  <input type="text" class="form-control" id="new-administration-title">
                </div>
                <div class="col-12 d-flex justify-content-end gap-3">
                  <a class="btn bt-white rounded-pill du-white-btn toggleFormContentBtn" href="#" data-target="#formAdministration" data-format="create" data-type="hide">Cancelar</a>
                  <a class="btn bg-main-dark rounded-pill du-main-btn text-white" href="#">Adicionar</a>
                </div>
              </div>
            </div>
          </div>
          
        </div>
      </div>
    </div>
    <div class="accordion-item">
      <h2 class="accordion-header" id="benefitsAccordionHeader">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#benefitsAccordionItem" aria-expanded="false" aria-controls="benefitsAccordionItem">
          <div class="d-flex flex-fill justify-content-between align-items-center">
            <span class="cms-accordion-title-1">Benefícios usuários cadastrados</span>
            <div class="d-flex align-items-center gap-lg-4 me-lg-5">
              <div class="form-check form-switch form-switch-lg main-switch position-relative z-index-100">
                <input class="form-check-input" type="checkbox" id="show-section">
              </div>
              <label for="show-section" class="form-label mb-0">Exibir</label>
            </div>
          </div>
        </button>
      </h2>
      <div id="benefitsAccordionItem" class="accordion-collapse collapse" aria-labelledby="benefitsAccordionHeader" data-bs-parent="#cmsPageHomeAccordion">
        <div class="accordion-body">
          <div class="list-border-bottom">
            <div class="row">
              <div class="col-lg-4">
                <label for="benefits-item-title-1" class="form-label">Título</label>
                <input type="text" class="form-control" id="benefits-item-title-1">
              </div>
              <div class="col-lg-8">
                <label for="benefits-item-description-1" class="form-label">Descrição</label>
                <div class="d-flex gap-2 align-items-center">
                  <input type="text" class="form-control" id="benefits-item-description-1">                  
                  <a href="#" class="btn btn-main cms-btn">
                    <svg width="16" height="16" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 3.5H1.91667H11.25" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.66699 3.50002V2.33335C3.66699 2.02393 3.78991 1.72719 4.0087 1.5084C4.22749 1.2896 4.52424 1.16669 4.83366 1.16669H7.16699C7.47641 1.16669 7.77316 1.2896 7.99195 1.5084C8.21074 1.72719 8.33366 2.02393 8.33366 2.33335V3.50002M10.0837 3.50002V11.6667C10.0837 11.9761 9.96074 12.2729 9.74195 12.4916C9.52316 12.7104 9.22641 12.8334 8.91699 12.8334H3.08366C2.77424 12.8334 2.47749 12.7104 2.2587 12.4916C2.03991 12.2729 1.91699 11.9761 1.91699 11.6667V3.50002H10.0837Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.83301 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.16699 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                  </a>
                </div>
              </div>
            </div>
            
            <div class="row">
              <div class="col-lg-4">
                <label for="benefits-item-title-2" class="form-label">Título</label>
                <input type="text" class="form-control" id="benefits-item-title-2">
              </div>
              <div class="col-lg-8">
                <label for="benefits-item-description-2" class="form-label">Descrição</label>
                <div class="d-flex gap-2 align-items-center">
                  <input type="text" class="form-control" id="benefits-item-description-2">                  
                  <a href="#" class="btn btn-main cms-btn">
                    <svg width="16" height="16" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 3.5H1.91667H11.25" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.66699 3.50002V2.33335C3.66699 2.02393 3.78991 1.72719 4.0087 1.5084C4.22749 1.2896 4.52424 1.16669 4.83366 1.16669H7.16699C7.47641 1.16669 7.77316 1.2896 7.99195 1.5084C8.21074 1.72719 8.33366 2.02393 8.33366 2.33335V3.50002M10.0837 3.50002V11.6667C10.0837 11.9761 9.96074 12.2729 9.74195 12.4916C9.52316 12.7104 9.22641 12.8334 8.91699 12.8334H3.08366C2.77424 12.8334 2.47749 12.7104 2.2587 12.4916C2.03991 12.2729 1.91699 11.9761 1.91699 11.6667V3.50002H10.0837Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.83301 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.16699 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                  </a>
                </div>
              </div>
            </div>
            
            <div class="row">
              <div class="col-lg-4">
                <label for="benefits-item-title-3" class="form-label">Título</label>
                <input type="text" class="form-control" id="benefits-item-title-3">
              </div>
              <div class="col-lg-8">
                <label for="benefits-item-description-3" class="form-label">Descrição</label>
                <div class="d-flex gap-2 align-items-center">
                  <input type="text" class="form-control" id="benefits-item-description-3">                  
                  <a href="#" class="btn btn-main cms-btn">
                    <svg width="16" height="16" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 3.5H1.91667H11.25" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.66699 3.50002V2.33335C3.66699 2.02393 3.78991 1.72719 4.0087 1.5084C4.22749 1.2896 4.52424 1.16669 4.83366 1.16669H7.16699C7.47641 1.16669 7.77316 1.2896 7.99195 1.5084C8.21074 1.72719 8.33366 2.02393 8.33366 2.33335V3.50002M10.0837 3.50002V11.6667C10.0837 11.9761 9.96074 12.2729 9.74195 12.4916C9.52316 12.7104 9.22641 12.8334 8.91699 12.8334H3.08366C2.77424 12.8334 2.47749 12.7104 2.2587 12.4916C2.03991 12.2729 1.91699 11.9761 1.91699 11.6667V3.50002H10.0837Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.83301 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.16699 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                  </a>
                </div>
              </div>
            </div>
            
            <div class="row">
              <div class="col-lg-4">
                <label for="benefits-item-title-4" class="form-label">Título</label>
                <input type="text" class="form-control" id="benefits-item-title-4">
              </div>
              <div class="col-lg-8">
                <label for="benefits-item-description-4" class="form-label">Descrição</label>
                <div class="d-flex gap-2 align-items-center">
                  <input type="text" class="form-control" id="benefits-item-description-4">                  
                  <a href="#" class="btn btn-main cms-btn">
                    <svg width="16" height="16" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 3.5H1.91667H11.25" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.66699 3.50002V2.33335C3.66699 2.02393 3.78991 1.72719 4.0087 1.5084C4.22749 1.2896 4.52424 1.16669 4.83366 1.16669H7.16699C7.47641 1.16669 7.77316 1.2896 7.99195 1.5084C8.21074 1.72719 8.33366 2.02393 8.33366 2.33335V3.50002M10.0837 3.50002V11.6667C10.0837 11.9761 9.96074 12.2729 9.74195 12.4916C9.52316 12.7104 9.22641 12.8334 8.91699 12.8334H3.08366C2.77424 12.8334 2.47749 12.7104 2.2587 12.4916C2.03991 12.2729 1.91699 11.9761 1.91699 11.6667V3.50002H10.0837Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.83301 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.16699 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                  </a>
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-lg-4">
              <label for="benefits-btn-text" class="form-label">Texto botão</label>
              <input type="text" class="form-control" id="benefits-btn-text">
            </div>
            <div class="col-lg-8">
              <label for="benefits-btn-url" class="form-label">URL</label>
              <input type="text" class="form-control" id="benefits-btn-url">
            </div>
          </div>

          <a class="btn bg-main-dark rounded-pill du-main-btn text-white ms-auto toggleFormContentBtn" href="#" data-target="#formBenefits" data-format="create" data-type="show">Adicionar novo</a>

          <div class="add-edit-item" id="formBenefits">
            <h1 class="add-edit-item-title"></h1>

            <div class="add-edit-item-card">
              <div class="row g-4">             
                <div class="col-lg-4">
                  <label for="new-benefit-title" class="form-label">Título</label>
                  <input type="text" class="form-control" id="new-benefit-title">
                </div>
                <div class="col-lg-8">
                  <label for="new-benefit-description" class="form-label">Descrição</label>
                  <input type="text" class="form-control" id="new-benefit-description">
                </div>
                <div class="col-12 d-flex justify-content-end gap-3">
                  <a class="btn bt-white rounded-pill du-white-btn toggleFormContentBtn" href="#" data-target="#formBenefits" data-format="create" data-type="hide">Cancelar</a>
                  <a class="btn bg-main-dark rounded-pill du-main-btn text-white" href="#">Adicionar</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="accordion-item">
      <h2 class="accordion-header" id="appAccordionHeader">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#appAccordion" aria-expanded="false" aria-controls="appAccordion">
          <div class="d-flex flex-fill justify-content-between align-items-center">
            <span class="cms-accordion-title-1">Baixe o App</span>
            <div class="d-flex align-items-center gap-lg-4 me-lg-5">
              <div class="form-check form-switch form-switch-lg main-switch position-relative z-index-100">
                <input class="form-check-input" type="checkbox" id="show-section">
              </div>
              <label for="show-section" class="form-label mb-0">Exibir</label>
            </div>
          </div>
        </button>
      </h2>
      <div id="appAccordion" class="accordion-collapse collapse" aria-labelledby="appAccordionHeader" data-bs-parent="#cmsPageHomeAccordion">
        <div class="accordion-body">          
          <div class="row gx-4 gy-3">
            <div class="col-lg-4">
              <label for="app-title" class="form-label">Título</label>
              <input type="text" class="form-control" id="app-title">
            </div>
            <div class="col-lg-8">
              <label for="app-subtitle" class="form-label">Subtítulo</label>
              <input type="text" class="form-control" id="app-subtitle">
            </div>
          </div>

          <div class="list-bordered my-4">
            <div class="row">
              <div class="col-12 mb-3">
                <span class="cms-accordion-title-1">Lojas</span>
              </div>
              <div class="col-lg-5">
                <label class="form-label">Imagem</label>
                    
                <div class="img-upload-preview-group">
                  <div class="img-upload-preview"></div>

                  <label for="store-img-input-1" id="store-img-label-1" class="form-control form-control-lg btn-file-input"></label>
                  <input class="file-input img-upload-input" id="store-img-input-1" type="file">
                </div>
              </div>
              <div class="col-lg-7">
                <label for="store-url-1" class="form-label">URL</label>
                <input type="text" class="form-control" id="store-url-1">
              </div>

              <div class="col-lg-5">
                <label class="form-label">Imagem</label>
                    
                <div class="img-upload-preview-group">
                  <div class="img-upload-preview"></div>

                  <label for="store-img-input-2" id="store-img-label-2" class="form-control form-control-lg btn-file-input"></label>
                  <input class="file-input img-upload-input" id="store-img-input-2" type="file">
                </div>
              </div>
              <div class="col-lg-7">
                <label for="store-url-2" class="form-label">URL</label>
                <input type="text" class="form-control" id="store-url-2">
              </div>
            </div>
            <div class="row">
              <div class="col-lg-4">
                <label class="form-label">Ícone</label>
                    
                <div class="img-upload-preview-group">
                  <div class="img-upload-preview preview-circle"></div>

                  <label for="app-item-icon-input-1" id="app-item-icon-label-1" class="form-control form-control-lg btn-file-input"></label>
                  <input class="file-input img-upload-input" id="app-item-icon-input-1" type="file">
                </div>
              </div>
              <div class="col-lg-4">
                <label for="app-item-title-1" class="form-label">Título</label>
                <input type="text" class="form-control" id="app-item-title-1">
              </div>
              <div class="col-lg-4">
                <label for="app-item-description-1" class="form-label">Descrição</label>
                <div class="d-flex gap-3">
                  <textarea class="form-control cms-textarea" name="" id="app-item-description-1"></textarea>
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

                  <label for="app-item-icon-input-2" id="app-item-icon-label-2" class="form-control form-control-lg btn-file-input"></label>
                  <input class="file-input img-upload-input" id="app-item-icon-input-2" type="file">
                </div>
              </div>
              <div class="col-lg-4">
                <label for="app-item-title-2" class="form-label">Título</label>
                <input type="text" class="form-control" id="app-item-title-2">
              </div>
              <div class="col-lg-4">
                <label for="app-item-description-2" class="form-label">Descrição</label>
                <div class="d-flex gap-3">
                  <textarea class="form-control cms-textarea" name="" id="app-item-description-2"></textarea>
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

                  <label for="app-item-icon-input-3" id="app-item-icon-label-3" class="form-control form-control-lg btn-file-input"></label>
                  <input class="file-input img-upload-input" id="app-item-icon-input-3" type="file">
                </div>
              </div>
              <div class="col-lg-4">
                <label for="app-item-title-3" class="form-label">Título</label>
                <input type="text" class="form-control" id="app-item-title-3">
              </div>
              <div class="col-lg-4">
                <label for="app-item-description-3" class="form-label">Descrição</label>
                <div class="d-flex gap-3">
                  <textarea class="form-control cms-textarea" name="" id="app-item-description-3"></textarea>
                  <a href="#" class="btn btn-main cms-btn">
                    <svg width="16" height="16" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 3.5H1.91667H11.25" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.66699 3.50002V2.33335C3.66699 2.02393 3.78991 1.72719 4.0087 1.5084C4.22749 1.2896 4.52424 1.16669 4.83366 1.16669H7.16699C7.47641 1.16669 7.77316 1.2896 7.99195 1.5084C8.21074 1.72719 8.33366 2.02393 8.33366 2.33335V3.50002M10.0837 3.50002V11.6667C10.0837 11.9761 9.96074 12.2729 9.74195 12.4916C9.52316 12.7104 9.22641 12.8334 8.91699 12.8334H3.08366C2.77424 12.8334 2.47749 12.7104 2.2587 12.4916C2.03991 12.2729 1.91699 11.9761 1.91699 11.6667V3.50002H10.0837Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.83301 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.16699 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                  </a>
                </div>
              </div>
            </div>
          </div>
          
          <a class="btn bg-main-dark rounded-pill du-main-btn text-white ms-auto toggleFormContentBtn" href="#" data-target="#formApp" data-format="create" data-type="show">Adicionar novo</a>
          
          <div class="add-edit-item" id="formApp">
            <h1 class="add-edit-item-title"></h1>

            <div class="add-edit-item-card">
              <form action="" class="row g-3">
                <div class="col-lg-3">
                  <label class="form-label">Ícone</label>
                    
                  <div class="img-upload-preview-group d-block">
                    
                    <label for="new-app-item-input" id="new-app-item-label" class="form-control form-control-lg btn-file-input"></label>
                    <input class="file-input img-upload-input" id="new-app-item-input" type="file">

                    <div class="img-upload-preview preview-circle mt-2"></div>
                  </div>

                </div>                
                <div class="col-lg-4">
                  <label for="new-app-item-title" class="form-label">Título</label>
                  <input type="text" class="form-control" id="new-app-item-title">
                </div>
                <div class="col-lg-5">
                  <label for="new-app-item-description" class="form-label">Descrição</label>
                  <textarea class="form-control cms-textarea" name="" id="new-app-item-description"></textarea>
                </div>
                <div class="col-12 d-flex justify-content-end gap-3">
                  <a class="btn bt-white rounded-pill du-white-btn toggleFormContentBtn" href="#" data-target="#formApp" data-format="create" data-type="hide">Cancelar</a>
                  <a class="btn bg-main-dark rounded-pill du-main-btn text-white" href="#">Adicionar</a>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="accordion-item">
      <h2 class="accordion-header" id="abroadAccordionHeader">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#abroadAccordionItem" aria-expanded="false" aria-controls="abroadAccordionItem">
          <div class="d-flex flex-fill justify-content-between align-items-center">
            <span class="cms-accordion-title-1">Mirantte Internacional</span>
            <div class="d-flex align-items-center gap-lg-4 me-lg-5">
              <div class="form-check form-switch form-switch-lg main-switch position-relative z-index-100">
                <input class="form-check-input" type="checkbox" id="show-section">
              </div>
              <label for="show-section" class="form-label mb-0">Exibir</label>
            </div>
          </div>
        </button>
      </h2>
      <div id="abroadAccordionItem" class="accordion-collapse collapse" aria-labelledby="abroadAccordionHeader" data-bs-parent="#questionsAccordion">
        <div class="accordion-body">
          <div class="row gx-4 gy-3">
            <div class="col-lg-4">
              <label for="abroad-title" class="form-label">Título</label>
              <input type="text" class="form-control" id="abroad-title">
            </div>
            <div class="col-lg-8">
              <label for="abroad-subtitle" class="form-label">Subtítulo</label>
              <input type="text" class="form-control" id="abroad-subtitle">
            </div>
          </div>

          <div class="list-bordered my-4">
            <div class="row">
              <div class="col-lg-6">
                <label class="form-label">Imagem</label>
                    
                <div class="img-upload-preview-group">
                  <div class="img-upload-preview"></div>

                  <label for="abroad-item-img-input-1" id="abroad-item-img-label-1" class="form-control form-control-lg btn-file-input"></label>
                  <input class="file-input img-upload-input" id="abroad-item-img-input-1" type="file">
                </div>
              </div>
              <div class="col-lg-6">
                <label for="abroad-item-title-1" class="form-label">Título</label>
                <div class="d-flex align-items-center gap-3">
                  <input type="text" class="form-control" id="abroad-item-title-1">
                  <a href="#" class="btn btn-main cms-btn">
                    <svg width="16" height="16" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 3.5H1.91667H11.25" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.66699 3.50002V2.33335C3.66699 2.02393 3.78991 1.72719 4.0087 1.5084C4.22749 1.2896 4.52424 1.16669 4.83366 1.16669H7.16699C7.47641 1.16669 7.77316 1.2896 7.99195 1.5084C8.21074 1.72719 8.33366 2.02393 8.33366 2.33335V3.50002M10.0837 3.50002V11.6667C10.0837 11.9761 9.96074 12.2729 9.74195 12.4916C9.52316 12.7104 9.22641 12.8334 8.91699 12.8334H3.08366C2.77424 12.8334 2.47749 12.7104 2.2587 12.4916C2.03991 12.2729 1.91699 11.9761 1.91699 11.6667V3.50002H10.0837Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.83301 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.16699 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                  </a>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-lg-6">
                <label class="form-label">Imagem</label>
                    
                <div class="img-upload-preview-group">
                  <div class="img-upload-preview"></div>

                  <label for="abroad-item-img-input-2" id="abroad-item-img-label-2" class="form-control form-control-lg btn-file-input"></label>
                  <input class="file-input img-upload-input" id="abroad-item-img-input-2" type="file">
                </div>
              </div>
              <div class="col-lg-6">
                <label for="abroad-item-title-2" class="form-label">Título</label>
                <div class="d-flex align-items-center gap-3">
                  <input type="text" class="form-control" id="abroad-item-title-2">
                  <a href="#" class="btn btn-main cms-btn">
                    <svg width="16" height="16" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 3.5H1.91667H11.25" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.66699 3.50002V2.33335C3.66699 2.02393 3.78991 1.72719 4.0087 1.5084C4.22749 1.2896 4.52424 1.16669 4.83366 1.16669H7.16699C7.47641 1.16669 7.77316 1.2896 7.99195 1.5084C8.21074 1.72719 8.33366 2.02393 8.33366 2.33335V3.50002M10.0837 3.50002V11.6667C10.0837 11.9761 9.96074 12.2729 9.74195 12.4916C9.52316 12.7104 9.22641 12.8334 8.91699 12.8334H3.08366C2.77424 12.8334 2.47749 12.7104 2.2587 12.4916C2.03991 12.2729 1.91699 11.9761 1.91699 11.6667V3.50002H10.0837Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.83301 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.16699 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                  </a>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-lg-6">
                <label class="form-label">Imagem</label>
                    
                <div class="img-upload-preview-group">
                  <div class="img-upload-preview"></div>

                  <label for="abroad-item-img-input-3" id="abroad-item-img-label-3" class="form-control form-control-lg btn-file-input"></label>
                  <input class="file-input img-upload-input" id="abroad-item-img-input-3" type="file">
                </div>
              </div>
              <div class="col-lg-6">
                <label for="abroad-item-title-3" class="form-label">Título</label>
                <div class="d-flex align-items-center gap-3">
                  <input type="text" class="form-control" id="abroad-item-title-3">
                  <a href="#" class="btn btn-main cms-btn">
                    <svg width="16" height="16" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 3.5H1.91667H11.25" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.66699 3.50002V2.33335C3.66699 2.02393 3.78991 1.72719 4.0087 1.5084C4.22749 1.2896 4.52424 1.16669 4.83366 1.16669H7.16699C7.47641 1.16669 7.77316 1.2896 7.99195 1.5084C8.21074 1.72719 8.33366 2.02393 8.33366 2.33335V3.50002M10.0837 3.50002V11.6667C10.0837 11.9761 9.96074 12.2729 9.74195 12.4916C9.52316 12.7104 9.22641 12.8334 8.91699 12.8334H3.08366C2.77424 12.8334 2.47749 12.7104 2.2587 12.4916C2.03991 12.2729 1.91699 11.9761 1.91699 11.6667V3.50002H10.0837Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.83301 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.16699 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                  </a>
                </div>
              </div>
            </div>
          </div>

          <a class="btn bg-main-dark rounded-pill du-main-btn text-white ms-auto toggleFormContentBtn" href="#" data-target="#formAbroad" data-format="create" data-type="show">Adicionar novo</a>

          <div class="add-edit-item" id="formAbroad">
            <h1 class="add-edit-item-title"></h1>

            <div class="add-edit-item-card">
              <div class="row g-3">
                <div class="col-lg-6">
                  <label class="form-label">Imagem</label>
                    
                  <div class="img-upload-preview-group">
                    <div class="img-upload-preview"></div>
  
                    <label for="new-abroad-item-img-input" id="new-abroad-item-img-label" class="form-control form-control-lg btn-file-input"></label>
                    <input class="file-input img-upload-input" id="new-abroad-item-img-input" type="file">
                  </div>

                </div>                
                <div class="col-lg-6">
                  <label for="new-abroad-item-title" class="form-label">Título</label>
                  <input type="text" class="form-control" id="new-abroad-item-title">
                </div>
                <div class="col-12 d-flex justify-content-end gap-3">
                  <a class="btn bt-white rounded-pill du-white-btn toggleFormContentBtn" href="#" data-target="#formAbroad" data-format="create" data-type="hide">Cancelar</a>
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