@csrf

<input type="hidden" name="localidades" id="locations">

<div class="card-body">
  
  <h2 class="du-form-card-title">Filtros básicos</h2>
  <div class="row g-lg-4 g-3">
    <div class="col-xl-4 col-md-6">
      <label for="fullname" class="form-label">O que você deseja?</label>
      <select
        name="finalidade_id"
        id="fullname"
        class="selectpicker light-select-style {{ $errors->has('finalidade_id') ? 'is-invalid' : '' }}"
        data-width="100%"
      >
        <option value="2" <?= old('finalidade_id', $alert->finalidade_id ?? '') == 2 ? 'selected' : '' ?>>Alugar</option>
        <option value="1" <?= old('finalidade_id', $alert->finalidade_id ?? '') == 1 ? 'selected' : '' ?>>Comprar</option>
      </select>
      <div class="invalid-feedback">{{ $errors->first('finalidade_id') }}</div>
    </div>
    <div class="col-xl-4 col-md-6">
      <label for="property_type" class="form-label">Tipo de imóvel</label>
      <select
        name="categoria_tipo_imovel_id"
        id="property_type"
        class="selectpicker light-select-style {{ $errors->has('categoria_tipo_imovel_id') ? 'is-invalid' : '' }}"
        data-width="100%"
        title="Selecione"
      >
        <option value="">Selecione</option>
        @forelse($propertyTypesOptions as $propertyTypeOption)
          <option
            value="{{$propertyTypeOption['id']}}"
            <?= old('categoria_tipo_imovel_id', $alert->categoria_tipo_imovel_id ?? '') == $propertyTypeOption['id'] ? 'selected' : '' ?>
          >{{ ucfirst(mb_strtolower($propertyTypeOption['nome'])) }}</option>
        @empty
            Nenhum tipo disponível
        @endforelse
      </select>
      <div class="invalid-feedback">{{ $errors->first('categoria_tipo_imovel_id') }}</div>
    </div>
    <div class="col-xl-4 col-md-12">
      <label for="location" class="form-label">Cidade ou bairro</label>
      <div class="d-flex position-relative {{ $errors->has('localidades') ? 'is-invalid' : '' }}">
        <input
          type="text"
          id="locations_ids"
          class="form-control location_or_code"
          placeholder="Insira a cidade ou bairro"
          aria-describedby="Insira a cidade ou bairro"
          name="locations_ids[]"
          data-selected-locations="{{ $selectedLocations ?? '' }}"
          data-district-route="{{ route('locations.search-districts') }}"
          data-city-route="{{ route('locations.search-cities') }}"
        >
        <button class="btn btn-secondary dropdown-toggle no-icon locationOrCodeBtn" type="button" id="locationOrCodeBtn" data-bs-toggle="dropdown" aria-expanded="false"></button>
        <ul class="dropdown-menu locationOrCodeMenu" id="locationOrCodeMenu" aria-labelledby="locationOrCodeBtn">
          <button class="d-flex ms-auto clearAllTokensBtn" id='clearAllTokensBtn'>Limpar tudo</button>
        </ul>
      </div>
      <div class="invalid-feedback">{{ $errors->first('localidades') }}</div>
    </div>
  </div>

  <h2 class="du-form-card-title mt-5">Filtros avançados</h2>
  <div class="row g-lg-4 g-3">
    <!-- <div class="col-xxl-4 col-xl-3 col-md-6">
      <label for="property-code" class="form-label">Código do imóvel</label>
      <input
        type="text"
        name="imovel_id"
        class="form-control {{ $errors->has('imovel_id') ? 'is-invalid' : '' }}"
        id="property-code"
        placeholder="Digite o código"
      >
      <div class="invalid-feedback">{{ $errors->first('imovel_id') }}</div>
    </div> -->
    <div class="col-xl-4 col-md-6">
      <div class="row gx-2">
        <div class="col-6">
          <label for="min-price" class="form-label">Preço mín.</label>
          <input
            type="text"
            name="precomin"
            value="{{ old('precomin', $alert->precomin ?? '') }}"
            inputmode="numeric"
            class="form-control money {{ $errors->has('precomin') ? 'is-invalid' : '' }}"
            id="min-price"
            placeholder="R$"
          >
          <div class="invalid-feedback">{{ $errors->first('precomin') }}</div>
        </div>
        <div class="col-6">
          <label for="max-price" class="form-label">Preço máx.</label>
          <input
            type="text"
            name="precomax"
            value="{{ old('precomax', $alert->precomax ?? '') }}"
            inputmode="numeric"
            class="form-control money {{ $errors->has('precomax') ? 'is-invalid' : '' }}"
            id="max-price"
            placeholder="R$"
          >
          <div class="invalid-feedback">{{ $errors->first('precomax') }}</div>
        </div>
        <div class="col-12 mt-2">
          <div class="form-check form-check-sm">
            <input
              type="checkbox"
              name="incluir_iptu_e_cond"
              value="1"
              class="form-check-input {{ $errors->has('incluir_iptu_e_cond') ? 'is-invalid' : '' }}"
              id="include_iptu"
              <?= old('incluir_iptu_e_cond', $alert->incluir_iptu_e_cond ?? '') == 1 ? 'checked' : '' ?>
            >
            <label class="form-check-label" for="include_iptu">Incluir condomínio + IPTU</label>
            <div class="invalid-feedback">{{ $errors->first('incluir_iptu_e_cond') }}</div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-xxl-2 col-xl-3 col-6">
      <label for="exampleInputPassword1" class="form-label d-flex align-items-center gap-1 pt-1">
        Aceita permuta
        <svg data-bs-toggle="tooltip" data-bs-placement="top" title="Lorem ipsum dolor sit amet" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-info"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
      </label>
      <div class="form-check form-switch main-switch">
        <input
          class="form-check-input {{ $errors->has('aceita_permuta') ? 'is-invalid' : '' }}"
          type="checkbox"
          name="aceita_permuta"
          value="1"
          id="flexSwitchCheckDefault"
          <?= old('aceita_permuta', $alert->aceita_permuta ?? '') == 1 ? 'checked' : '' ?>
        >
        <div class="invalid-feedback">{{ $errors->first('aceita_permuta') }}</div>
      </div>
    </div>
    <div class="col-xl-2 col-6">
      <label for="exampleInputPassword1" class="form-label">Visita virtual</label>
      <div class="form-check form-switch main-switch">
        <input
          class="form-check-input {{ $errors->has('tourvirtual') ? 'is-invalid' : '' }}"
          type="checkbox"
          name="tourvirtual"
          value="1"
          id="flexSwitchCheckDefault"
          <?= old('tourvirtual', $alert->tourvirtual ?? '') == 1 ? 'checked' : '' ?>
        >
        <div class="invalid-feedback">{{ $errors->first('tourvirtual') }}</div>
      </div>
    </div>
    <div class="col-xl-8">
      <div class="row g-3">
        <div class="col-md-4">
          <label for="parks-number" class="form-label">Número de vagas</label>
          <select
            name="vagas"
            id="parks-number"
            class="selectpicker light-select-style {{ $errors->has('vagas') ? 'is-invalid' : '' }}"
            data-width="100%"
            title="Selecione"
          >
            <option value="1" <?= old('vagas', $alert->vagas ?? '') == 1 ? 'selected' : '' ?>>1</option>
            <option value="2" <?= old('vagas', $alert->vagas ?? '') == 2 ? 'selected' : '' ?>>2</option>
            <option value="3" <?= old('vagas', $alert->vagas ?? '') == 3 ? 'selected' : '' ?>>3</option>
            <option value="4" <?= old('vagas', $alert->vagas ?? '') == 4 ? 'selected' : '' ?>>4</option>
            <option value="5" <?= old('vagas', $alert->vagas ?? '') == 5 ? 'selected' : '' ?>>5+</option>
          </select>
          <div class="invalid-feedback">{{ $errors->first('vagas') }}</div>
        </div>
        <div class="col-md-4">
          <label for="beds-number" class="form-label">Número de quartos</label>
          <select
            name="dormitorios"
            id="beds-number"
            class="selectpicker light-select-style {{ $errors->has('dormitorios') ? 'is-invalid' : '' }}"
            data-width="100%"
            title="Selecione"
          >
            <option value="1" <?= old('dormitorios', $alert->dormitorios ?? '') == 1 ? 'selected' : '' ?>>1</option>
            <option value="2" <?= old('dormitorios', $alert->dormitorios ?? '') == 2 ? 'selected' : '' ?>>2</option>
            <option value="3" <?= old('dormitorios', $alert->dormitorios ?? '') == 3 ? 'selected' : '' ?>>3</option>
            <option value="4" <?= old('dormitorios', $alert->dormitorios ?? '') == 4 ? 'selected' : '' ?>>4</option>
            <option value="5" <?= old('dormitorios', $alert->dormitorios ?? '') == 5 ? 'selected' : '' ?>>5+</option>
          </select>
          <div class="invalid-feedback">{{ $errors->first('dormitorios') }}</div>
        </div>
        <div class="col-md-4">
          <label for="baths-number" class="form-label">Número de banheiros</label>
          <select
            name="wc"
            id="baths-number"
            class="selectpicker light-select-style {{ $errors->has('wc') ? 'is-invalid' : '' }}"
            data-width="100%"
            title="Selecione"
          >
            <option value="1" <?= old('wc', $alert->wc ?? '') == 1 ? 'selected' : '' ?>>1</option>
            <option value="2" <?= old('wc', $alert->wc ?? '') == 2 ? 'selected' : '' ?>>2</option>
            <option value="3" <?= old('wc', $alert->wc ?? '') == 3 ? 'selected' : '' ?>>3</option>
            <option value="4" <?= old('wc', $alert->wc ?? '') == 4 ? 'selected' : '' ?>>4</option>
            <option value="5" <?= old('wc', $alert->wc ?? '') == 5 ? 'selected' : '' ?>>5+</option>
          </select>
          <div class="invalid-feedback">{{ $errors->first('wc') }}</div>
        </div>
      </div>
    </div>
    <div class="col-xl-4">
      <div class="row gx-2">
        <div class="col-6">
          <label for="min-area" class="form-label">Área mín.</label>
          <input
            type="number"
            name="areamin"
            value="{{ old('areamin', $alert->areamin ?? '') }}"
            inputmode="numeric"
            class="form-control {{ $errors->has('areamin') ? 'is-invalid' : '' }}"
            id="max-area"
            placeholder="m²"
          >
          <div class="invalid-feedback">{{ $errors->first('areamin') }}</div>
        </div>
        <div class="col-6">
          <label for="max-area" class="form-label">Área max.</label>
          <input
            type="number"
            name="areamax"
            value="{{ old('areamax', $alert->areamax ?? '') }}"
            inputmode="numeric"
            class="form-control {{ $errors->has('areamax') ? 'is-invalid' : '' }}"
            id="max-area"
            placeholder="m²"
          >
          <div class="invalid-feedback">{{ $errors->first('areamax') }}</div>
        </div>
      </div>
    </div>

    <div class="col-12">
      <label class="form-label">Lazer e complementos</label>
      <div class="form-check-inline d-flex flex-wrap {{ $errors->has('atributos') ? 'is-invalid' : '' }}">
        @forelse($featuresOptions as $key => $feature)
          <div class="form-check me-4">
              <input
                type="checkbox"
                name="atributos[]"
                value="{{ $feature['id'] }}"
                class="form-check-input features_filter"
                id="feature_{{ $key }}"
                <?= in_array($feature->id, old('atributos', isset($alert) ? $alert->atributos()->pluck('id')->toArray() : [])) ? 'checked' : '' ?>
              >
              <label class="form-check-label" for="feature_{{ $key }}">
                {{ $feature['nome'] }}
              </label>
          </div>
        @empty
          Nenhum atributo disponível
        @endforelse
      </div>
      <div class="invalid-feedback">{{ $errors->first('atributos') }}</div>
    </div>

    <div class="col-12">
      <div class="{{ $errors->has('proximidades') ? 'is-invalid' : '' }}">
        <label class="form-label">Próximo de</label>
        <div
          class="btn-group btn-group-check-main"
          role="group"
          aria-label="Número de vagas"
        >
          <input
              type="checkbox"
              name="proximidades[]"
              class="btn-check proximities_filter"
              id="subway_proximities_filter"
              value="NOME_METRO_1"
              autocomplete="off"
              <?= in_array('NOME_METRO_1', old('proximidades', $alert->proximidades_array ?? [])) ? 'checked' : '' ?>
          >
          <label class="btn btn-group-check" for="subway_proximities_filter">Metrô</label>

          <input
              type="checkbox"
              name="proximidades[]"
              class="btn-check proximities_filter"
              id="school_proximities_filter"
              value="NOME_ESCOLA_1"
              autocomplete="off"
              <?= in_array('NOME_ESCOLA_1', old('proximidades', $alert->proximidades_array ?? [])) ? 'checked' : '' ?>
          >
          <label class="btn btn-group-check" for="school_proximities_filter">Escola</label>
          
          <input
              type="checkbox"
              name="proximidades[]"
              class="btn-check proximities_filter"
              id="bus_stop_proximities_filter"
              value="NOME_ONIBUS_1"
              autocomplete="off"
              <?= in_array('NOME_ONIBUS_1', old('proximidades', $alert->proximidades_array ?? [])) ? 'checked' : '' ?>
          >
          <label class="btn btn-group-check" for="bus_stop_proximities_filter">Ponto de ônibus</label>

          <input
              type="checkbox"
              name="proximidades[]"
              class="btn-check proximities_filter"
              id="shopping_proximities_filter"
              value="SHOPPING_NOME1"
              autocomplete="off"
              <?= in_array('SHOPPING_NOME1', old('proximidades', $alert->proximidades_array ?? [])) ? 'checked' : '' ?>
          >
          <label class="btn btn-group-check" for="shopping_proximities_filter">Shopping</label>

          <input
              type="checkbox"
              name="proximidades[]"
              class="btn-check proximities_filter"
              id="bike_lane_proximities_filter"
              value="NOME_CICLO_1"
              autocomplete="off"
              <?= in_array('NOME_CICLO_1', old('proximidades', $alert->proximidades_array ?? [])) ? 'checked' : '' ?>
          >
          <label class="btn btn-group-check" for="bike_lane_proximities_filter">Ciclovia</label>

          <input
              type="checkbox"
              name="proximidades[]"
              class="btn-check proximities_filter"
              id="hospital_proximities_filter"
              value="NOME_HOSPITAL_1"
              autocomplete="off"
              <?= in_array('NOME_HOSPITAL_1', old('proximidades', $alert->proximidades_array ?? [])) ? 'checked' : '' ?>
          >
          <label class="btn btn-group-check" for="hospital_proximities_filter">Hospital</label>

          <input
              type="checkbox"
              name="proximidades[]"
              class="btn-check proximities_filter"
              id="fair_proximities_filter"
              value="FEIRA_NOME_1"
              autocomplete="off"
              <?= in_array('FEIRA_NOME_1', old('proximidades', $alert->proximidades_array ?? [])) ? 'checked' : '' ?>
          >
          <label class="btn btn-group-check" for="fair_proximities_filter">Feira</label>

          <input
              type="checkbox"
              name="proximidades[]"
              class="btn-check proximities_filter"
              id="park_proximities_filter"
              value="PARQUE_1"
              autocomplete="off"
              <?= in_array('PARQUE_1', old('proximidades', $alert->proximidades_array ?? [])) ? 'checked' : '' ?>
          >
          <label class="btn btn-group-check" for="park_proximities_filter">Parque</label>

          <input
              type="checkbox"
              name="proximidades[]"
              class="btn-check proximities_filter"
              id="club_proximities_filter"
              value="NOME_CLUBE_1"
              autocomplete="off"
              <?= in_array('NOME_CLUBE_1', old('proximidades', $alert->proximidades_array ?? [])) ? 'checked' : '' ?>
          >
          <label class="btn btn-group-check" for="club_proximities_filter">Clube</label>
        </div>
      </div>
      <div class="invalid-feedback mt-2">{{ $errors->first('proximidades') }}</div>
    </div>
  </div>
</div>
<div class="card-footer d-flex justify-content-end gap-lg-2 gap-3">
  <a class="btn btn-white d-flex rounded-pill du-white-btn" href="{{ route('user.dashboard.index') }}">Cancelar</a>
  <button
    type="submit"
    class="btn btn-main d-flex rounded-pill du-main-btn"
  >
    {{ isset($alert) ? 'Atualizar' : 'Criar' }} aviso
  </button>
</div>