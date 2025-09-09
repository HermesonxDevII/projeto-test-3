@extends('layouts.cms')

@section('title', 'Editar depoimento')

@section('content')

<h1 class="du-title-1 mb-4">Editar depoimento</h1>

<div class="cms-white-card cms-register-card">
  <div class="add-edit-item-card">
    <form action="{{ route('cms.testimonials.update', $testimonial->id) }}" method="POST">
      @csrf

      @method('PUT')

      @include('cms.testimonials._partials.form')
    </form>
  </div>
</div>

@endsection
