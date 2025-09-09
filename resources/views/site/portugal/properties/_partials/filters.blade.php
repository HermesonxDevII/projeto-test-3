<form class="row" id="properties-filter-form" autocomplete="off" autocomplete="chrome-off">

    <input autocomplete="false" name="hidden" type="text" style="display:none;">

    <div class="col-12">
        <label for="exampleInputEmail1" class="form-label">O que você deseja?</label>
        <select class="selectpicker" data-width="100%" data-size="5" id="purpose_select" title="Selecione">
            @foreach ($purposeOptions as $option)
                <option value="{{ $option['value'] }}"
                    {{ isset($filters['finalidade_id']) && $filters['finalidade_id'] == $option['value'] ? 'selected' : '' }}>
                    {{ $option['label'] }}
                </option>
            @endforeach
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
        >
        <button class="btn btn-secondary dropdown-toggle no-icon locationOrCodeBtn" type="button" id="locationOrCodeBtn" data-bs-toggle="dropdown" aria-expanded="false"></button>
        <ul class="dropdown-menu locationOrCodeMenu" id="locationOrCodeMenu" aria-labelledby="locationOrCodeBtn">
            <button class="d-flex ms-auto clearAllTokensBtn" id='clearAllTokensBtn'>Limpar tudo</button>
        </ul>
        </div>
    </div>

    <div class="col-12">
        <label for="exampleInputEmail1" class="form-label">Tipo de Imóvel</label>
        <select class="selectpicker" data-width="100%" data-size="5" id="property_type_select" title="Selecione">
            @foreach ($propertyTypeOptions as $option)
                <option value="{{ $option['value'] }}"
                    {{ isset($filters['tipo_imovel_id']) && $filters['tipo_imovel_id'] == $option['value'] ? 'selected' : '' }}>
                    {{ $option['label'] }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-12">
        <label for="property_code" class="form-label">Código do imóvel</label>
        <input type="text" id="property_code" class="form-control" placeholder="Insira o código do imóvel"
            value="{{ $propertyCode ?? '' }}">
    </div>

    <div class="col-12">
        <div class="row gy-lg-2 gy-3">
            <div class="col-6 pe-lg-1 pe-2">
                <label for="exampleInputPassword1" class="form-label">Preço mín.</label>
                <input type="text" inputmode="numeric" class="form-control money" id="price_min_filter"
                    placeholder="€" value="{{ $priceMin ?? '' }}">
            </div>
            <div class="col-6 ps-lg-1 ps-2">
                <label for="exampleInputPassword1" class="form-label">Preço máx.</label>
                <input type="text" inputmode="numeric" class="form-control money" id="price_max_filter"
                    placeholder="€" value="{{ $priceMax ?? '' }}">
            </div>
        </div>

    </div>

    <div class="col-12">
        <label class="form-label type_property">Número de quartos</label>
        <div class="btn-group btn-group-radio-main" role="group" aria-label="Número de quartos">
            <input type="checkbox" class="btn-check bedrooms_filter" name="bedrooms" value="1"
                id="bedrooms1_mobile" autocomplete="off"
                <?= isset($filters['qt_bedrooms']) && 1 == $filters['qt_bedrooms'] ? 'checked' : '' ?>>
            <label class="btn btn-group-radio" for="bedrooms1_mobile">1</label>

            <input type="checkbox" class="btn-check bedrooms_filter" name="bedrooms" value="2"
                id="bedrooms2_mobile" autocomplete="off"
                <?= isset($filters['qt_bedrooms']) && 2 == $filters['qt_bedrooms'] ? 'checked' : '' ?>>
            <label class="btn btn-group-radio" for="bedrooms2_mobile">2</label>

            <input type="checkbox" class="btn-check bedrooms_filter" name="bedrooms" value="3"
                id="bedrooms3_mobile" autocomplete="off"
                <?= isset($filters['qt_bedrooms']) && 3 == $filters['qt_bedrooms'] ? 'checked' : '' ?>>
            <label class="btn btn-group-radio" for="bedrooms3_mobile">3</label>

            <input type="checkbox" class="btn-check bedrooms_filter" name="bedrooms" value="4"
                id="bedrooms4_mobile" autocomplete="off"
                <?= isset($filters['qt_bedrooms']) && 4 == $filters['qt_bedrooms'] ? 'checked' : '' ?>>
            <label class="btn btn-group-radio" for="bedrooms4_mobile">4</label>

            <input type="checkbox" class="btn-check bedrooms_filter" name="bedrooms" value="5"
                id="bedrooms5_mobile" autocomplete="off"
                <?= isset($filters['qt_bedrooms']) && 5 == $filters['qt_bedrooms'] ? 'checked' : '' ?>>
            <label class="btn btn-group-radio" for="bedrooms5_mobile">5+</label>
        </div>
    </div>

    <div class="col-12">
        <div class="row gy-3">
            <div class="col-6 pe-lg-1 pe-2">
                <label for="exampleInputPassword1" class="form-label">Área mín.</label>
                <input id="area_min_filter" type="text" inputmode="numeric" value="{{ $areamin ?? '' }}"
                    class="form-control areamin_filter" id="exampleInputEmail1" placeholder="m²">
            </div>
            <div class="col-6 ps-lg-1 ps-2">
                <label for="exampleInputPassword1" class="form-label">Área máx.</label>
                <input id="area_max_filter" type="text" inputmode="numeric" value="{{ $areamax ?? '' }}"
                    class="form-control areamax_filter" id="exampleInputEmail1" placeholder="m²">
            </div>
        </div>
    </div>

</form>
