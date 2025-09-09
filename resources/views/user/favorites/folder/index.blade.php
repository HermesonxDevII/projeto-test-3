@extends('layouts.logged')

@section('title', $folder->nome)

@section('content')
          
<!-- <nav class="breadcrumb-folder" aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="{{ route('user.dashboard.index') }}">Home</a></li>
    <li class="breadcrumb-item"><a href="{{ route('user.favorites.index') }}">Meus favoritos</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $folder->nome }}</li>
  </ol>
</nav> -->

<section class="folder-top">
  <div class="d-flex justify-content-between align-items-center">
    <h1 class="du-title-1">{{ $folder->nome }}</h1>
    <a
      class="btn btn-main d-lg-flex d-none rounded-pill du-main-btn delete-folder-button"
      role="button"
      data-route-destroy="{{ route('user.favorite-folders.destroy', $folder->id) }}"
    >
      Excluir pasta
    </a>
  </div>
  <p class="du-folder-qtd">{{ $folder->imovelFavoritos->count() }} imóveis</p>
</section>

<section class="du-properties-folder">
  <div
    class="properties-grid row favorite-properties-area" id="favorite-properties-area"
    data-route="{{ route('user.favorite-folder-properties.data', $folder->id) }}"
  >
  </div>

  <div class="row mt-5">
      <div class="col-12 d-flex justify-content-center">
          <a class="btn btn-main rounded-pill load-more-btn btn-load-more-favorite-properties">Carregar mais</a>
      </div>
  </div>
</section>

<!-- Insert Into Folder Modal -->
@include('user.favorites._partials.insert-into-folder-modal')

<!-- Delete Folder Modal -->
@include('user.favorites._partials.delete-folder-modal')

@endsection

@section('js')
  <script src="{{ asset('assets/js/user/favorites/favorites.js') }}"></script>
  <script src="{{ asset('assets/js/user/favorites/folder/index.js') }}"></script>
@endsection