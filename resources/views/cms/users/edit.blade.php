@extends('layouts.cms')

@section('content')

<h1 class="du-title-1 mb-4">Editar usuário</h1>

<div class="cms-white-card cms-register-card">
  <div class="add-edit-item-card">
    <form action="" method="">
      @include('cms.users._partials.form')
    </form>
  </div>
</div>

@endsection
