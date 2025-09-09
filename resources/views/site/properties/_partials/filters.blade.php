<form class="row" id="properties-filter-form" autocomplete="off" autocomplete="chrome-off">

    <input autocomplete="false" name="hidden" type="text" style="display:none;">

    <div class="col-6">
        <label class="form-label white-space-nowrap">Aceita permuta</label>
        <div class="form-check form-switch">
        <input
            class="form-check-input"
            type="checkbox"
            id="accept_exchange_filter"
            <?= $acceptExchange ? 'checked' : '' ?>
        >
        </div>
    </div>
    <div class="col-6">
        <label for="exampleInputPassword1" class="form-label">Visita virtual</label>
        <div class="form-check form-switch">
        <input
            class="form-check-input"
            type="checkbox"
            id="video360_filter"
            <?= $video360 ? 'checked' : '' ?>
        >
        </div>
    </div>
    <div class="col-12">
        <label for="exampleInputEmail1" class="form-label">Tipo do imóvel</label>
        <select class="selectpicker" data-width="100%" data-size="5" id="property_type_filter" title="Selecione" multiple>
            <!-- <option value="">Selecione</option> -->
            @forelse($propertyTypesOptions as $propertyTypeOption)
                <option
                    value="{{$propertyTypeOption['id']}}"
                    data-filter-name="{{ implode('-', explode(' ', mb_strtolower($propertyTypeOption['nome']))) }}"
                    <?= in_array($propertyTypeOption['id'], $propertyTypes) ? 'selected' : '' ?>
                >
                    {{ ucfirst(mb_strtolower($propertyTypeOption['nome'])) }}
                </option>
            @empty
                Nenhum tipo disponível
            @endforelse
        </select>
    </div>
    <div class="col-12">
        <label for="localization_code" class="form-label">Localização</label>
        <div class="d-flex position-relative">
        <input
            type="text"
            class="form-control location_or_code"
            placeholder="Insira o bairro ou a cidade"
            autocomplete="off"
            name="location"
            data-selected-locations="{{ $selectedLocations }}"
            data-district-route="{{ route('locations.search-districts') }}"
            data-city-route="{{ route('locations.search-cities') }}"
        >
        <button class="btn btn-secondary dropdown-toggle no-icon locationOrCodeBtn" type="button" id="locationOrCodeBtn" data-bs-toggle="dropdown" aria-expanded="false"></button>
        <ul class="dropdown-menu locationOrCodeMenu" id="locationOrCodeMenu" aria-labelledby="locationOrCodeBtn">
            <button class="d-flex ms-auto clearAllTokensBtn" id='clearAllTokensBtn'>Limpar tudo</button>
        </ul>
        </div>
    </div>
    <div class="col-12">
        <label for="property_code" class="form-label">Código do imóvel</label>
        <input
        type="text"
        id="property_code"
        class="form-control"
        placeholder="Insira o código do imóvel"
        value="{{ $propertyCode }}"
        >
    </div>
    <div class="col-12">
        <label class="form-label type_property">Número de quartos</label>
        <div class="btn-group btn-group-radio-main" role="group" aria-label="Número de quartos">
        <input
            type="checkbox"
            class="btn-check bedrooms_filter"
            name="bedrooms"
            value="1"
            id="bedrooms1_mobile"
            autocomplete="off"
            <?= isset($bedrooms) && in_array(1, $bedrooms) ? 'checked' : '' ?>
        >
        <label class="btn btn-group-radio" for="bedrooms1_mobile">1</label>

        <input
            type="checkbox"
            class="btn-check bedrooms_filter"
            name="bedrooms"
            value="2"
            id="bedrooms2_mobile"
            autocomplete="off"
            <?= isset($bedrooms) && in_array(2, $bedrooms) ? 'checked' : '' ?>
        >
        <label class="btn btn-group-radio" for="bedrooms2_mobile">2</label>

        <input
            type="checkbox"
            class="btn-check bedrooms_filter"
            name="bedrooms"
            value="3"
            id="bedrooms3_mobile"
            autocomplete="off"
            <?= isset($bedrooms) && in_array(3, $bedrooms) ? 'checked' : '' ?>
        >
        <label class="btn btn-group-radio" for="bedrooms3_mobile">3</label>

        <input
            type="checkbox"
            class="btn-check bedrooms_filter"
            name="bedrooms"
            value="4"
            id="bedrooms4_mobile"
            autocomplete="off"
            <?= isset($bedrooms) && in_array(4, $bedrooms) ? 'checked' : '' ?>
        >
        <label class="btn btn-group-radio" for="bedrooms4_mobile">4</label>

        <input
            type="checkbox"
            class="btn-check bedrooms_filter"
            name="bedrooms"
            value="5"
            id="bedrooms5_mobile"
            autocomplete="off"
            <?= isset($bedrooms) && in_array(5, $bedrooms) ? 'checked' : '' ?>
        >
        <label class="btn btn-group-radio" for="bedrooms5_mobile">5+</label>
        </div>
    </div>
    <div class="col-12">
        <div class="row gy-lg-2 gy-3">
            <div class="col-6 pe-lg-1 pe-2">
                <label for="exampleInputPassword1" class="form-label">Preço mín.</label>
                <input
                    type="text"
                    inputmode="numeric"
                    class="form-control money"
                    id="price_min_filter"
                    placeholder="R$"
                    value="{{ $priceMin }}"
                >
            </div>
            <div class="col-6 ps-lg-1 ps-2">
                <label for="exampleInputPassword1" class="form-label">Preço máx.</label>
                <input
                    type="text"
                    inputmode="numeric"
                    class="form-control money"
                    id="price_max_filter"
                    placeholder="R$"
                    value="{{ $priceMax }}"
                >
            </div>
            <div class="col-12">
            <div class="form-check form-check-sm">
                <input
                type="checkbox"
                class="form-check-input"
                id="include_iptu_and_cond_filter"
                <?= $includeIptuAndCond ? 'checked' : '' ?>
                >
                <label class="form-check-label iptu-label" for="include_iptu_and_cond_filter">Incluir condomínio + IPTU</label>
            </div>
        </div>                    
    </div>

    </div>
    <div class="col-12">
        <label class="form-label">Número de vagas</label>
        <div class="btn-group btn-group-radio-main" role="group" aria-label="Número de vagas">
        <input
            type="checkbox"
            class="btn-check parking_lots_filter"
            name="parking_lots"
            value="1"
            id="parking_lots1"
            autocomplete="off"
            <?= isset($parkingLots) && in_array(1, $parkingLots) ? 'checked' : '' ?>
        >
        <label class="btn btn-group-radio" for="parking_lots1">1</label>

        <input
            type="checkbox"
            class="btn-check parking_lots_filter"
            name="parking_lots"
            value="2"
            id="parking_lots2"
            autocomplete="off"
            <?= isset($parkingLots) && in_array(2, $parkingLots) ? 'checked' : '' ?>
        >
        <label class="btn btn-group-radio" for="parking_lots2">2</label>

        <input
            type="checkbox"
            class="btn-check parking_lots_filter"
            name="parking_lots"
            value="3"
            id="parking_lots3"
            autocomplete="off"
            <?= isset($parkingLots) && in_array(3, $parkingLots) ? 'checked' : '' ?>
        >
        <label class="btn btn-group-radio" for="parking_lots3">3</label>

        <input
            type="checkbox"
            class="btn-check parking_lots_filter"
            name="parking_lots"
            value="4"
            id="parking_lots4"
            autocomplete="off"
            <?= isset($parkingLots) && in_array(4, $parkingLots) ? 'checked' : '' ?>
        >
        <label class="btn btn-group-radio" for="parking_lots4">4</label>

        <input
            type="checkbox"
            class="btn-check parking_lots_filter"
            name="parking_lots"
            value="5"
            id="parking_lots5"
            autocomplete="off"
            <?= isset($parkingLots) && in_array(5, $parkingLots) ? 'checked' : '' ?>
        >
        <label class="btn btn-group-radio" for="parking_lots5">5+</label>
        </div>
    </div>

    <div class="col-12 expanded-show">
        <label class="form-label">Número de banheiros</label>
        <div class="btn-group btn-group-radio-main" role="group" aria-label="Número de vagas">
        <input
            type="checkbox"
            class="btn-check bathrooms_filter"
            name="bathrooms"
            value="1"
            id="bathrooms1_mobile"
            autocomplete="off"
            <?= isset($bathrooms) && in_array(1, $bathrooms) ? 'checked' : '' ?>
        >
        <label class="btn btn-group-radio" for="bathrooms1_mobile">1</label>

        <input
            type="checkbox"
            class="btn-check bathrooms_filter"
            name="bathrooms"
            value="2"
            id="bathrooms2_mobile"
            autocomplete="off"
            <?= isset($bathrooms) && in_array(2, $bathrooms) ? 'checked' : '' ?>
        >
        <label class="btn btn-group-radio" for="bathrooms2_mobile">2</label>

        <input
            type="checkbox"
            class="btn-check bathrooms_filter"
            name="bathrooms"
            value="3"
            id="bathrooms3_mobile"
            autocomplete="off"
            <?= isset($bathrooms) && in_array(3, $bathrooms) ? 'checked' : '' ?>
        >
        <label class="btn btn-group-radio" for="bathrooms3_mobile">3</label>

        <input
            type="checkbox"
            class="btn-check bathrooms_filter"
            name="bathrooms"
            value="4"
            id="bathrooms4_mobile"
            autocomplete="off"
            <?= isset($bathrooms) && in_array(4, $bathrooms) ? 'checked' : '' ?>
        >
        <label class="btn btn-group-radio" for="bathrooms4_mobile">4</label>

        <input
            type="checkbox"
            class="btn-check bathrooms_filter"
            name="bathrooms"
            value="5"
            id="bathrooms5_mobile"
            autocomplete="off"
            <?= isset($bathrooms) && in_array(5, $bathrooms) ? 'checked' : '' ?>
        >
        <label class="btn btn-group-radio" for="bathrooms5_mobile">5+</label>
        </div>
    </div>

    <div class="col-12 expanded-show">
        <div class="row gy-3">
            <div class="col-6 pe-lg-1 pe-2">
                <label for="exampleInputPassword1" class="form-label">Área mín.</label>
                <input
                    type="text"
                    inputmode="numeric"
                    value="{{ $areamin }}"
                    class="form-control areamin_filter"
                    id="exampleInputEmail1"
                    placeholder="m²"
                >
            </div>
            <div class="col-6 ps-lg-1 ps-2">
                <label for="exampleInputPassword1" class="form-label">Área máx.</label>
                <input
                type="text"
                inputmode="numeric"
                value="{{ $areamax }}"
                class="form-control areamax_filter"
                id="exampleInputEmail1"
                placeholder="m²"
                >
            </div>
        </div>
    </div>

    <div class="col-12 expanded-show">
        <label class="form-label">Lazer e complementos</label>
        @forelse($featuresOptions as $key => $feature)
        <div class="form-check">
            <input
            type="checkbox"
            name="features_filter[]"
            value="{{ $feature['id'] }}"
            class="form-check-input features_filter"
            id="feature_{{ $key }}"
            <?= isset($features) && in_array($feature['id'], explode(',', $features)) ? 'checked' : '' ?>
            >
            <label class="form-check-label" for="feature_{{ $key }}">
            {{ $feature['nome'] }}
            </label>
        </div>
        @empty
        Nenhum atributo disponível
        @endforelse
    </div>

    <div class="col-12 expanded-show">
        <label class="form-label">Próximo de</label>
        <div class="btn-group btn-group-check-main" role="group" aria-label="Número de vagas">

        <input
            type="checkbox"
            class="btn-check proximities_filter"
            id="subway_proximities_filter"
            value="NOME_METRO_1"
            autocomplete="off"
            <?= isset($proximities) && in_array('NOME_METRO_1', explode(',', $proximities)) ? 'checked' : '' ?>
        >
        <label class="btn btn-group-check" for="subway_proximities_filter">Metrô</label>

        <input
            type="checkbox"
            class="btn-check proximities_filter"
            id="school_proximities_filter"
            value="NOME_ESCOLA_1"
            autocomplete="off"
            <?= isset($proximities) && in_array('NOME_ESCOLA_1', explode(',', $proximities)) ? 'checked' : '' ?>
        >
        <label class="btn btn-group-check" for="school_proximities_filter">Escola</label>
        
        <input
            type="checkbox"
            class="btn-check proximities_filter"
            id="bus_stop_proximities_filter"
            value="NOME_ONIBUS_1"
            autocomplete="off"
            <?= isset($proximities) && in_array('NOME_ONIBUS_1', explode(',', $proximities)) ? 'checked' : '' ?>
        >
        <label class="btn btn-group-check" for="bus_stop_proximities_filter">Ponto de ônibus</label>

        <input
            type="checkbox"
            class="btn-check proximities_filter"
            id="shopping_proximities_filter"
            value="SHOPPING_NOME1"
            autocomplete="off"
            <?= isset($proximities) && in_array('SHOPPING_NOME1', explode(',', $proximities)) ? 'checked' : '' ?>
        >
        <label class="btn btn-group-check" for="shopping_proximities_filter">Shopping</label>

        <input
            type="checkbox"
            class="btn-check proximities_filter"
            id="bike_lane_proximities_filter"
            value="NOME_CICLO_1"
            autocomplete="off"
            <?= isset($proximities) && in_array('NOME_CICLO_1', explode(',', $proximities)) ? 'checked' : '' ?>
        >
        <label class="btn btn-group-check" for="bike_lane_proximities_filter">Ciclovia</label>

        <input
            type="checkbox"
            class="btn-check proximities_filter"
            id="hospital_proximities_filter"
            value="NOME_HOSPITAL_1"
            autocomplete="off"
            <?= isset($proximities) && in_array('NOME_HOSPITAL_1', explode(',', $proximities)) ? 'checked' : '' ?>
        >
        <label class="btn btn-group-check" for="hospital_proximities_filter">Hospital</label>

        <input
            type="checkbox"
            class="btn-check proximities_filter"
            id="fair_proximities_filter"
            value="FEIRA_NOME_1"
            autocomplete="off"
            <?= isset($proximities) && in_array('FEIRA_NOME_1', explode(',', $proximities)) ? 'checked' : '' ?>
        >
        <label class="btn btn-group-check" for="fair_proximities_filter">Feira</label>

        <input
            type="checkbox"
            class="btn-check proximities_filter"
            id="park_proximities_filter"
            value="PARQUE_1"
            autocomplete="off"
            <?= isset($proximities) && in_array('PARQUE_1', explode(',', $proximities)) ? 'checked' : '' ?>
        >
        <label class="btn btn-group-check" for="park_proximities_filter">Parque</label>

        <input
            type="checkbox"
            class="btn-check proximities_filter"
            id="club_proximities_filter"
            value="NOME_CLUBE_1"
            autocomplete="off"
            <?= isset($proximities) && in_array('NOME_CLUBE_1', explode(',', $proximities)) ? 'checked' : '' ?>
        >
        <label class="btn btn-group-check" for="club_proximities_filter">Clube</label>
        </div>
    </div>

    <button class="btn-see-more-filters d-none d-lg-flex" id="btn-see-more-filters"></button>

</form>