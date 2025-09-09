@extends('layouts.cms')

@section('title', 'Criar agência')

@section('content')

<form action="{{ route('cms.agencies.store') }}" method="POST" enctype="multipart/form-data">
  @csrf

  <div class="page-top d-flex flex-sm-row gap-sm-0 gap-3 flex-column justify-content-between">
    <h1 class="du-title-1 mt-0">Agências</h1>
    <input type="submit" class="btn bg-main-dark rounded-pill du-main-btn text-white" value="Salvar"/>
  </div>

  <section class="agency">
    <div class="cms-white-card cms-register-card">
      <h1 class="add-edit-item-title">Adicionar agência</h1>

      @include('cms.agencies._partials.form')
    </div>
  </section>
</form>

@endsection