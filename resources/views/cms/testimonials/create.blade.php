@extends('layouts.cms')

@section('title', 'Criar depoimento')

@section('content')

<h1 class="du-title-1 mb-4">Criar depoimento</h1>

<div class="cms-white-card cms-register-card">
  <div class="add-edit-item-card">
    <form action="{{ route('cms.testimonials.store') }}" method="POST">
      @csrf
      
      @include('cms.testimonials._partials.form')
    </form>
  </div>
</div>

@endsection