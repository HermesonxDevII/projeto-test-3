@extends('layouts.logged')

@section('title', 'Favoritos')

@section('content')

<h1 class="du-title-1">Meus favoritos</h1>

<section class="du-folders">
  <div class="d-flex justify-content-between align-items-end">
    <h2 class="du-title-2">Pastas</h2>
    <a
      class="btn btn-main d-lg-flex d-none rounded-pill du-main-btn"
      data-bs-toggle="modal"
      href="#createFolderModal"
      role="button"
    >
      Criar nova pasta
    </a>
  </div>

  <div class="row du-folders-group" data-route="{{ route('user.favorite-folders.data') }}">
  </div>

  <a
    class="btn btn-main d-lg-none d-flex rounded-pill du-main-btn" 
    data-bs-toggle="modal"
    href="#createFolderModal"
    role="button"
  >
    Criar nova pasta
  </a>
</section>

<section class="du-properties-tabs">
  <nav class="d-flex align-items-center justify-content-between">
    <div class="nav nav-tabs du-nav-tabs" id="favorites-and-discards-tab" role="tablist">
      <button class="nav-link ms-0 active" id="nav-du-favorites-tab" data-bs-toggle="tab" data-bs-target="#nav-du-favorites" type="button" role="tab" aria-controls="nav-du-favorites" aria-selected="true">Favoritos</button>
      <button class="nav-link" id="nav-discards-tab" data-bs-toggle="tab" data-bs-target="#nav-du-discards" type="button" role="tab" aria-controls="nav-discards" aria-selected="false">Descartados</button>
    </div>
  </nav>
  <div class="tab-content" id="favorites-and-discards-tabsContent">
    <div class="tab-pane fade show active" id="nav-du-favorites" role="tabpanel" aria-labelledby="nav-du-favorites-tab">
        <div
          class="properties-grid row favorite-properties-area" id="favorite-properties-area"
          data-route="{{ route('user.favorites.data') }}"
        >
        </div>

        <div class="row mt-5">
            <div class="col-12 d-flex justify-content-center">
                <a class="btn btn-main rounded-pill load-more-btn btn-load-more-favorite-properties">Carregar mais</a>
            </div>
        </div>
    </div>
    
    <div class="tab-pane fade" id="nav-du-discards" role="tabpanel" aria-labelledby="nav-discards-tab">
      <div
        class="properties-grid row trashed-properties-area" id="trashed-properties-area"
        data-route="{{ route('user.trashed.data') }}"
      >
      </div>

      <div class="row mt-5">
          <div class="col-12 d-flex justify-content-center">
              <a class="btn btn-main rounded-pill load-more-btn btn-load-more-trashed-properties">Carregar mais</a>
          </div>
      </div>
    </div>
  </div>
</section>

<!-- Create Folder Modal -->
<div class="modal fade" id="createFolderModal" tabindex="-1" aria-labelledby="createFolderModal" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header border-bottom-0 d-lg-flex d-none">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <h2>Criar Pasta</h2>
        
        <form
          class="d-flex flex-column flex-nowrap justify-content-between flex-fill m-0 create-folder-form form-ajax"
          action="{{ route('user.favorite-folders.store') }}"
          autocomplete="off"
        >
          @csrf

          <div class="form-group">
            <input
              type="text"
              name="nome"
              class="form-control"
              id="folder_name"
              placeholder="Digite o nome da pasta"
            >
          </div>

          <div class="d-flex flex-sm-row flex-column justify-content-sm-end gap-2">
            <button type="button" data-bs-dismiss="modal" aria-label="Close" class="btn btn-white order-sm-1 order-2 rounded-pill border-1">Cancelar</button>
            <button type="submit" class="btn btn-main order-1 order-sm-2 rounded-pill">Salvar</button>
          </div>
          
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Edit Folder Modal -->
<div class="modal fade" id="editFolderModal" tabindex="-1" aria-labelledby="editFolderModal" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header border-bottom-0 d-lg-flex d-none">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <h2>Editar Pasta</h2>
        
        <form
          class="d-flex flex-column flex-nowrap justify-content-between flex-fill m-0 edit-folder-form form-ajax"
          autocomplete="off"
        >
          @csrf
          @method('PUT')
        
          <div class="form-group">
            <input
              type="text"
              name="nome"
              class="form-control folder_name_input"
              id="folder_name"
              placeholder="Digite o nome da pasta"
            >
          </div>

          <div class="d-flex flex-lg-row flex-column justify-content-lg-end gap-2">
            <button data-bs-dismiss="modal" aria-label="Close" class="btn btn-white order-lg-1 order-2 rounded-pill border-1">Cancelar</button>
            <button type="submit" class="btn btn-main order-1 order-lg-2 rounded-pill">Salvar</button>
          </div>
          
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Insert Into Folder Modal -->
@include('user.favorites._partials.insert-into-folder-modal')

<!-- Delete Folder Modal -->
@include('user.favorites._partials.delete-folder-modal')

@endsection
@section('js')
  <script src="{{ asset('assets/js/user/favorites/favorites.js') }}"></script>
  <script src="{{ asset('assets/js/user/favorites/index.js') }}"></script>
@endsection