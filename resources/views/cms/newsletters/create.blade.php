@extends('layouts.cms')

@section('title', 'Adicionar e-mail')

@section('content')

<h1 class="du-title-1 mb-4">Adicionar e-mail</h1>

<div class="cms-white-card cms-register-card mb-lg-0 mb-5">
  <div class="add-edit-item-card">
    <form action="{{ route('cms.newsletters.store') }}" method="POST">
      @csrf

      @include('cms.newsletters._partials.form')
    </form>
  </div>
</div>

@endsection