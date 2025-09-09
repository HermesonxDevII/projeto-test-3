@extends('layouts.cms')

@section('title', 'Usuários do site')

@section('content')

<h1 class="du-title-1">Usuários do site</h1>

<section class="cms-properties">
  <div class="cms-white-card">

    <div class="d-flex justify-content-end align-items-center gap-3">
      <a href="{{ route('cms.site-users-export.index') }}" class="btn bg-main-dark rounded-pill du-main-btn text-white">Download</a>

      <div class="search-input-group input-group justify-content-end">
        <div id="cms-properties-table_filter" class="dataTables_filter">
          <label>
            <input type="search" id="siteUserSearchInput" class="form-control form-control-sm" placeholder="Faça uma busca..." aria-controls="cms-properties-table">
          </label>
        </div>
        <div class="input-group-text">
          <button class="search-btn" type="search">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
          </button>
        </div>
      </div>      
    </div>

    <div class="table-responsive">
      <table id="cms-site-users-table" class="display cms-table" data-route="{{ route('cms.site-users-data.index') }}">
        <thead>
          <tr>
            <th>Data</th>
            <th>Nome</th>
            <th>e-mail</th>
            <!-- <th>telefone</th> -->
            <th></th>
          </tr>
        </thead>
      </table>
    </div>
  </div>
</section>

@endsection

@section('js')
<script src="{{ asset('assets/js/cms/site-users/index.js') }}"></script>
@endsection

@include('cms._partials.modals')