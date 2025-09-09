@extends('layouts.cms')

@section('title', 'Imóveis')

@section('content')

<h1 class="du-title-1">Imóveis</h1>
<div class="search-input-group input-group justify-content-end">
  <button type="button" class="btn btn-main" data-bs-toggle="modal" data-bs-target="#AddPermutaModal">
    Incluir Permutas
  </button>
</div>
<section class="cms-properties">
  <div class="cms-white-card">
    <div class="row gy-3">
      <div class="col-12 col-xl-8">
        <div class="row">
          <div class="col-12 col-lg-4 mb-3 mb-lg-0">
            <select
              class="selectpicker light-select-style tableFilter"
              id="propertyCitySelect"
              data-width="100%"
              data-live-search="true"
              title="Cidade"
            >
              <option value="">Todas</option>
              @foreach ($cities as $city)
                <option value="{{ $city['id'] }}">{{ $city['nome'] }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-12 col-lg-4 mb-3 mb-lg-0">
            <select
              class="selectpicker light-select-style tableFilter"
              id="propertyForSelect"
              data-width="100%"
              title="Para: Todos"
            >
              <option value="3">Todos</option>
              <option value="1">Venda</option>
              <option value="2">Locação</option>
              <option value="4">Permuta</option>
            </select>
          </div>
          <div class="col-12 col-lg-4 mb-3 mb-lg-0">
            <select
              class="selectpicker light-select-style tableFilter"
              id="propertyTypeSelect"
              data-width="100%"
              data-live-search="true"
              title="Tipo"
            >
              @foreach ($propertyTypes as $type)
                <option value="{{ $type['id'] }}">{{ $type['nome'] }}</option>
              @endforeach
            </select>
          </div>
        </div>
      </div>
      <div class="col-12 col-xl-4">
        <div class="search-input-group input-group justify-content-end">
          <div id="cms-properties-table_filter" class="dataTables_filter">
            <label>
              <input type="search" id="propertySearchInput" class="form-control form-control-sm" placeholder="Faça uma busca..." aria-controls="cms-properties-table">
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
      <table id="cms-properties-table" class="display cms-table" data-route="{{ route('cms.properties-data.index') }}">
        <thead>
          <tr>
            <th>COD</th>
            <th>Cidade</th>
            <th>Bairro</th>
            <th>Proprietário</th>
            <th>Unidade</th>
            <th>Tipo</th>
            <th>Para</th>
            <!-- <th>Status</th> -->
            <th></th>
          </tr>
        </thead>
      </table>
    </div>
  </div>
</section>

{{-- Modal --}}
<div class="modal fade" id="AddPermutaModal" tabindex="-1" aria-labelledby="AddPermutaModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header border-bottom-0">
        <h5 class="modal-title" id="AddPermutaModalLabel">Inclua os códigos dos imóveis</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>
      <div class="modal-body">
        <form id="customForm" action="{{ route('cms.properties-import-codes.store') }}" method="POST">
          @csrf
          <div class="form-group mb-3">
            <textarea class="form-control" name="codigos" rows="4" placeholder="Inclua os códigos separados por vírgula. Ex: 123, 213"></textarea>
            @error('codigos')
              <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
          </div>
          <div class="d-flex justify-content-end gap-2">
            <button type="button" class="btn btn-white rounded-pill du-white-btn" data-bs-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn bg-main-dark rounded-pill du-main-btn">Salvar</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

@endsection

@section('js')
  <script src="{{ asset('assets/js/cms/properties/index.js') }}"></script>

  @if ($errors->has('codigos'))
    <script>
      var modal = new bootstrap.Modal(document.getElementById('AddPermutaModal'));
      modal.show();
    </script>
  @endif
@endsection

@include('cms._partials.modals')