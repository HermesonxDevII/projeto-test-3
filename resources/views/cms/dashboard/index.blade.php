@extends('layouts.cms')

@section('title', 'Dashboard')

@section('content')

<h1 class="du-title-1">Dashboard</h1>

<section class="cms-dashboard-info">
  <div class="row">
    <div class="col-xl-4 col-lg-6 mb-3 mb-lg-0">
      <div class="cms-main-card">
        <svg width="52" height="52" viewBox="0 0 52 52" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M43.3333 6.5H8.66665C6.27341 6.5 4.33331 8.4401 4.33331 10.8333V32.5C4.33331 34.8932 6.27341 36.8333 8.66665 36.8333H43.3333C45.7265 36.8333 47.6666 34.8932 47.6666 32.5V10.8333C47.6666 8.4401 45.7265 6.5 43.3333 6.5Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M17.3333 45.5H34.6666" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M26 36.8333V45.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        <div>
          <h5 class="cms-main-card-title">Usuários</h5>
          <h4 class="cms-main-card-qtd">{{ $usersCount }}</h4>
        </div>
        <a href="{{ route('cms.site-users.index') }}" class="stretched-link"></a>
      </div>
    </div>
    <div class="col-xl-4 col-lg-6 mb-3 mb-lg-0">
      <div class="cms-main-card">
        <svg xmlns="http://www.w3.org/2000/svg" width="52" height="52" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
        <div>
          <h5 class="cms-main-card-title">Imóveis Listados</h5>
          <h4 class="cms-main-card-qtd">{{ $propertiesCount }}</h4>
        </div>
        <a href="{{ route('cms.properties.index') }}" class="stretched-link"></a>
      </div>
    </div>
    <!-- <div class="col-lg-4">
      <div class="cms-main-card">
        <svg width="52" height="52" viewBox="0 0 53 53" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M41.9583 6.625H11.0417C8.60241 6.625 6.625 8.60241 6.625 11.0417V41.9583C6.625 44.3976 8.60241 46.375 11.0417 46.375H41.9583C44.3976 46.375 46.375 44.3976 46.375 41.9583V11.0417C46.375 8.60241 44.3976 6.625 41.9583 6.625Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M6.625 19.875H46.375" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M19.875 46.375V19.875" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        <div>
          <h5 class="cms-main-card-title">Páginas</h5>
          <h4 class="cms-main-card-qtd">5</h4>
        </div>
        <a href="/cms/paginas" class="stretched-link"></a>
      </div>
    </div> -->
  </div>
</section>

@endsection