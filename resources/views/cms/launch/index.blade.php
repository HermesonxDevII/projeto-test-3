@extends('layouts.cms')

@section('title', 'Lançamentos')

@section('content')

<div class="page-top d-flex flex-sm-row gap-sm-0 gap-3 flex-column justify-content-between">
  <h1 class="du-title-1 mt-0">Lançamentos</h1>
  <a class="btn bg-main-dark rounded-pill du-main-btn text-white" href="{{ route('cms.launchs.create') }}">Adicionar novo</a>
</div>

<section class="cms-properties">
  <div class="cms-white-card">
    <div class="row gy-3">
      <div class="col-12 col-xl-8">
        <div class="row">
          <!-- <div class="col-12 col-lg-6 mb-4 mb-lg-0">
            <select
              class="selectpicker light-select-style tableFilter"
              id="propertyCitySelect"
              data-width="100%"
              data-live-search="true"
              title="Cidade"
            >
              <option value="">Todas</option>
              {{--@foreach ($cities as $city)
                <option value="{{ $city['id'] }}">{{ $city['nome'] }}</option>
              @endforeach--}}
            </select>
          </div> -->

          <!-- <div class="col-12 col-lg-6 mb-4 mb-lg-0">
            <select
              class="selectpicker light-select-style tableFilter"
              id="propertyTypeSelect"
              data-width="100%"
              data-live-search="true"
              title="Tipo"
            >
              {{--@foreach ($propertyTypes as $type)
                <option value="{{ $type['id'] }}">{{ $type['nome'] }}</option>
              @endforeach--}}
            </select>
          </div> -->
        </div>
      </div>
      <div class="col-12 col-xl-4">
        <div class="search-input-group input-group justify-content-end">
          <div id="cms-properties-table_filter" class="dataTables_filter">
            <label>
              <input type="search" id="propertySearchInput" class="form-control form-control-sm" placeholder="Faça uma busca..." aria-controls="cms-properties-table" value="">
            </label>
          </div>
          <div class="input-group-text">
            <button class="search-btn" type="search">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
            </button>
          </div>
        </div>
      </div>

    </div>
    <div class="table-responsive">
      <table id="cms-launchs-table" class="display cms-table" data-route="{{ route('cms.launchs-data.index') }}">
        <thead>
          <tr>
            <th>COD</th>
            <th>Nome</th>
            <th>Título</th>
            <th>Bairro</th>
            <!-- <th>Proprietário</th> -->
            <th>Unidade</th>
            <!-- <th>Tipo</th> -->
            <!-- <th>Para</th> -->
            <th>Status</th>
            <th></th>
          </tr>
        </thead>
      </table>
    </div>
  </div>
</section>

@endsection

@section('js')
<script src="{{ asset('assets/js/cms/launchs/index.js') }}"></script>
@endsection

@include('cms._partials.modals')
