var locationFilters = [];

function attachTokenfieldEventHandlers() {
    $(".location_or_code")
        .on("tokenfield:createtoken", function (e) {
            if (e.attrs.label === e.attrs.value || isNaN(e.attrs.value)) {
                e.preventDefault();
            }

            let existingTokens = $(this).tokenfield("getTokens");

            $.each(existingTokens, function (index, token) {
                if (token.value === e.attrs.value) e.preventDefault();
            });
        })
        .on("tokenfield:createdtoken", function (e) {
            e.preventDefault();

            const locationTokens = $(this).tokenfield("getTokens");
            locationFilters.splice(0);
            locationTokens.forEach(function (location) {
                locationFilters.push(location);
            });

            let target = $(e.target);

            let locationOrCodeMenu = target
                .closest(".position-relative")
                .find(".locationOrCodeMenu");
            let locationOrCodeBtn = target
                .closest(".position-relative")
                .find(".locationOrCodeBtn");
            let locationOrCodeInput = target
                .closest(".position-relative")
                .find(".tt-input");

            let tokens = target.siblings(".token");
            let tokensClone = tokens.clone();

            locationOrCodeMenu.prepend(tokensClone);
            tokens.hide();

            let count = target.tokenfield("getTokens").length;

            locationOrCodeBtn.addClass("visible");
            locationOrCodeBtn.empty();
            locationOrCodeBtn.append(`+${count}`);
            locationOrCodeInput.css("padding-right", "44px");
        })
        .on("tokenfield:removedtoken", function (e) {
            e.preventDefault();

            const locationTokens = $(this).tokenfield("getTokens");
            locationFilters.splice(0);
            locationTokens.forEach(function (location) {
                locationFilters.push(location.type + "_" + location.value);
            });

            let target = $(e.target);

            let locationOrCodeMenu = target
                .closest(".position-relative")
                .find(".locationOrCodeMenu");
            let locationOrCodeBtn = target
                .closest(".position-relative")
                .find(".locationOrCodeBtn");
            let locationOrCodeInput = target
                .closest(".position-relative")
                .find(".tt-input");

            let count = target.tokenfield("getTokens").length;

            locationOrCodeBtn.empty();

            if (count < 1) {
                locationOrCodeBtn.removeClass("visible");
                $("#locationOrCodeMenu").removeClass("show");
                locationOrCodeInput.css("padding-right", "0");
            } else {
                locationOrCodeBtn.append(`+${count}`);
            }
        });
}

function initializeBrazilLocationInput() {
    var cities = new Bloodhound({
        remote: {
            url: $(".location_or_code").data("city-route") + "?termo=%QUERY",
            wildcard: "%QUERY",
            filter: (locations) =>
                $.map(locations, (location) => ({
                    value: location.cidade_id,
                    label: location.cidade_nome,
                    cidade_slug: location.cidade_slug,
                    type: "city",
                })),
        },
        datumTokenizer: function (d) {
            return Bloodhound.tokenizers.whitespace(d.value);
        },
        queryTokenizer: Bloodhound.tokenizers.whitespace,
    });

    var districts = new Bloodhound({
        remote: {
            url:
                $(".location_or_code").data("district-route") + "?termo=%QUERY",
            wildcard: "%QUERY",
            filter: (locations) =>
                $.map(locations, (location) => ({
                    value: location.id,
                    label: location.bairro_e_cidade,
                    bairro_slug: location.bairro_slug,
                    cidade_slug: location.cidade_slug,
                    bairro_nome: location.bairro_nome,
                    cidade_nome: location.cidade_nome,
                    uf: location.uf || "",
                    type: "district",
                })),
        },
        datumTokenizer: function (d) {
            return Bloodhound.tokenizers.whitespace(d.value);
        },
        queryTokenizer: Bloodhound.tokenizers.whitespace,
    });

    $(".location_or_code").tokenfield({
        typeahead: [
            {
                highlight: true,
                minLength: 0,
            },
            {
                name: "cidades",
                limit: 100,
                source: cities.ttAdapter(),
                display: "label",
                templates: {
                    header: '<h6 class="tt-group-title">Cidades</h6>',
                },
            },
            {
                name: "bairros",
                limit: 100,
                source: districts.ttAdapter(),
                display: "label",
                templates: {
                    header: function (response) {
                        if (!response.query) {
                            return '<h6 class="tt-group-title">Locais mais procurados</h6>';
                        }

                        return '<h6 class="tt-group-title">Bairros</h6>';
                    },
                    suggestion: function (response) {
                        if (!response._query) {
                            return `
              <div class="d-flex flex-column">
                <div class="tt-suggestion tt-selectable p-0">${response.bairro_nome}</div>
                <div style="color:#ACABB7;font-family:'DM Sans',serif;font-size:12px;font-style:normal;font-weight: 400;"
                >${response.cidade_nome} - ${response.uf}</div>
              </div>`;
                        }

                        return `<div class="tt-suggestion tt-selectable">${response.label}</div>`;
                    },
                },
            },
        ],
    });

    attachTokenfieldEventHandlers();
}

function initializePortugalLocationInput() {
    const portugalCountryId = 6824;
    const route = `/integrations/improxyapi/get-districts/${portugalCountryId}?termo=%QUERY`;

    var portugalLocations = new Bloodhound({
        remote: {
            url: route,
            wildcard: "%QUERY",
            filter: (locations) =>
                $.map(locations, (location) => ({
                    value: location.ID,
                    label: location.DESCRIPTION,
                    type: "district",
                })),
        },
        datumTokenizer: function (d) {
            return Bloodhound.tokenizers.whitespace(d.value);
        },
        queryTokenizer: Bloodhound.tokenizers.whitespace,
    });

    $(".location_or_code").tokenfield({
        typeahead: [
            {
                highlight: true,
                minLength: 0,
            },
            {
                name: "distritos_portugal",
                limit: 100,
                source: portugalLocations.ttAdapter(),
                display: "label",
                templates: {
                    header: '<h6 class="tt-group-title">Distritos de Portugal</h6>',
                    suggestion: function (response) {
                        return `<div class="tt-suggestion tt-selectable">${response.label}</div>`;
                    },
                },
            },
        ],
    });

    $(document)
        .off("focus.tokenfield", ".tokenfield .tt-input")
        .on("focus.tokenfield", ".tokenfield .tt-input", function () {
            const $input = $(this);
            if ($input.val() === "") {
                $input.typeahead("val", $input.val());
            }
        });

    attachTokenfieldEventHandlers();
}

$(document).ready(function () {
    const $countrySelect = $("#country_select");
    const $locationContainer = $("#location_container");
    const $finalitySelect = $("#finality_select");
    const $propertyTypeSelect = $("#property_type_select");

    const originalLocationInputHTML = $locationContainer.html();
    const originalFinalitySelectHTML = $finalitySelect.html();
    const originalPropertyTypeSelectHTML = $propertyTypeSelect.html();

    const route = window.location.pathname;

    if (route.includes("portugal")) {
        initializePortugalLocationInput();
    } else {
        initializeBrazilLocationInput();
    }

    $countrySelect.on("change", function () {
        const selectedCountry = $(this).val();

        if ($(".location_or_code").data("bs.tokenfield")) {
            $(".location_or_code").tokenfield("destroy");
        }

        if (selectedCountry === "pt") {
            $locationContainer.html(originalLocationInputHTML);

            initializePortugalLocationInput();

            updateFieldsForPortugal();
        } else {
            $locationContainer.html(originalLocationInputHTML);
            $finalitySelect.html(originalFinalitySelectHTML);
            $propertyTypeSelect.html(originalPropertyTypeSelectHTML);

            $(".selectpicker").selectpicker("refresh");

            initializeBrazilLocationInput();
        }
    });

    function updateFieldsForPortugal() {
        const finalityOptionsHTML = `<option value="240" selected>Comprar</option><option value="241">Alugar</option>`;
        $finalitySelect.html(finalityOptionsHTML);

        const propertyTypeOptionsHTML = `<option value="">Selecione</option><option value="7246">Apartamento</option><option value="7249">Comercial</option><option value="7247">Casas</option><option value="7250">Imóveis Rurais</option>`;
        $propertyTypeSelect.html(propertyTypeOptionsHTML);

        $finalitySelect.selectpicker("refresh");
        $propertyTypeSelect.selectpicker("refresh");
    }

    $(document).on("click", "#locationOrCodeMenu a.close", function (e) {
        e.preventDefault();
        let tokenToDrop = $(this).closest(".token");
        let tokenLabel = tokenToDrop.find(".token-label").text();
        let inputToken = tokenToDrop
            .closest(".position-relative")
            .find(".tokenfield");
        const currentTokens = inputToken.tokenfield("getTokens");
        const newTokens = currentTokens.filter(
            (token) => token.label !== tokenLabel
        );
        inputToken.tokenfield("setTokens", newTokens);
    });

    $(document).on("click", ".clearAllTokensBtn", function (e) {
        e.preventDefault();

        let target = $(e.target);

        let locationOrCodeMenu = target
            .closest(".position-relative")
            .find(".locationOrCodeMenu");
        let locationOrCodeBtn = target
            .closest(".position-relative")
            .find(".locationOrCodeBtn");
        let inputToken = target
            .closest(".position-relative")
            .find(".tokenfield");

        inputToken.find(".token").each(function () {
            $(this).find(".close").trigger("click");
        });

        locationOrCodeMenu.find(".token").remove();

        locationOrCodeBtn.empty();
        locationOrCodeBtn.removeClass("visible");
    });

    $(document).ready(function () {
        close();
    });

    function close() {
        $(document).on("click", "a.close", function (e) {
            e.preventDefault();

            let target = $(e.target);
            let tokenToDrop = target.closest(".token");
            let tokenText = tokenToDrop.find(".token-label").text();

            let inputToken = target
                .closest(".position-relative")
                .find(".tokenfield");

            inputToken.find(".token").each(function () {
                if ($(this).find(".token-label").text() === tokenText) {
                    $(this).find(".close").trigger("click");
                }
            });

            tokenToDrop.remove();
        });
    }
});
