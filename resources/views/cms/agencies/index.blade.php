@extends('layouts.cms')

@section('title', 'Agências')

@section('content')

<div class="page-top d-flex flex-sm-row gap-sm-0 gap-3 flex-column justify-content-between">
  <h1 class="du-title-1 mt-0">Agências</h1>
  <a class="btn bg-main-dark rounded-pill du-main-btn text-white" href="{{ route('cms.agencies.create') }}">Adicionar novo</a>
</div>

<section class="cms-properties">
  <div class="cms-white-card">
    <div class="table-responsive">
      <table id="cms-agencies-table" class="display cms-table" data-route="{{ route('cms.agencies-data.index') }}">
        <thead>
          <tr>
            <th>Unidade</th>
            <th>Whatsapp</th>
            <th></th>
          </tr>
        </thead>
      </table>
    </div>
  </div>
</section>

@endsection

@section('js')
<script src="{{ asset('assets/js/cms/agencies/index.js') }}"></script>
@endsection

@include('cms._partials.modals')