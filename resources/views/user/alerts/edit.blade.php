@extends('layouts.logged')

@section('title', 'Atualizar aviso')

@section('content')

<h1 class="du-title-1">Atualizar aviso</h1>

<section class="profile-form">

  <div class="du-form-card card">
    <form id="alerts-form" method="POST" action="{{ route('user.alerts.update', $alert->id) }}" autocomplete="off">
        @method('PUT')
        @include('user.alerts._partials.form')
    </form>
  </div>

</section>

@endsection

@section('js')
  <script src="{{ mix('/js/typeahead-input.min.js') }}"></script>
  <script src="{{ mix('/js/user/alerts/index.min.js') }}"></script>
@endsection