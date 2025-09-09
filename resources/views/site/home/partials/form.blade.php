<form
    data-route-rent="{{ route('site.properties.index.rent') }}"
    data-route-buy="{{ route('site.properties.index.buy') }}"
    data-route-pt="{{ route('site.properties.index.pt') }}"
    class="home-hero-form"
>
    <div class="home-hero-form-tabs">
        <div class="home-hero-form-tab-item active" data-country="br">Brasil</div>
        <div class="home-hero-form-tab-item" data-country="pt">Portugal</div>
        <select id="country_select" name="pais" class="d-none">
            <option value="br" selected>Brasil</option>
            <option value="pt">Portugal</option>
        </select>
    </div>

    <div class="home-hero-form-content">
        <div class="home-hero-form-field">
            <label for="finality_select">O que você deseja?</label>
            <select id="finality_select" class="selectpicker finality_input" name="finalidade_id" data-width="100%">
                <option value="buy" selected>Comprar</option>
                <option value="rent">Alugar</option>
                <option value="exchange">Permutar</option>
            </select>
        </div>

        <div class="home-hero-form-field">
            <label for="property_type_select">Que tipo de imóvel?</label>
            <select id="property_type_select" class="selectpicker property_type_select" name="tipo_imovel_id" data-width="100%" data-size="5">
                <option value="">Selecione</option>
                @forelse($propertyTypesOptions as $propertyTypeOption)
                    <option value="{{ implode('-', explode(' ', mb_strtolower($propertyTypeOption['id']))) }}">
                        {{ ucfirst(mb_strtolower($propertyTypeOption['nome'])) }}
                    </option>
                @empty
                    <option disabled>Nenhum tipo disponível</option>
                @endforelse
            </select>
        </div>

        <div class="home-hero-form-field">
            <label for="location_or_code">Digite a cidade, bairro ou região</label>
            
            <div id="location_container" class="d-flex position-relative w-100">
                <input
                    type="text"
                    id="location_or_code"
                    class="form-control location_or_code border-0"
                    placeholder="Digite aqui"
                    name="locations"
                    data-district-route="{{ route('locations.search-districts') }}"
                    data-city-route="{{ route('locations.search-cities') }}"
                >
                
                <button
                    class="btn btn-secondary dropdown-toggle locationOrCodeBtn no-icon"
                    type="button"
                    id="locationOrCodeBtn"
                    data-bs-toggle="dropdown"
                    aria-expanded="false"
                ></button>
                <ul
                    class="dropdown-menu locationOrCodeMenu"
                    id="locationOrCodeMenu"
                    aria-labelledby="locationOrCodeBtn"
                >
                    <button
                        type="button"
                        class="d-flex ms-auto clearAllTokensBtn"
                        id='clearAllTokensBtn'
                    > Limpar tudo </button>
                </ul>
            </div>
        </div>

        <div class="home-hero-form-field">
            <label for="property_rooms_select">Quantos quartos?</label>
            <select id="property_rooms_select" class="selectpicker bedrooms_select" name="qt_bedrooms" data-width="100%" data-size="5">
                <option value="">Selecione</option>
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
                <option value="4">4</option>
                <option value="5">5+</option>
            </select>
        </div>

        <button type="button" class="home-hero-form-button">
            Encontre Agora
        </button>
    </div>
</form>