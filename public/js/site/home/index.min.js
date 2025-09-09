// function getHighlightedProperties() {
//     const highlightedPropertiesContainer = $('.highlighted-properties-container');

//     highlightedPropertiesContainer.html(
//         `<div class="d-flex justify-content-center align-items-center gap-2">
//             <div class="spinner-border" role="status" aria-hidden="true">
//             <span class="visually-hidden">Carregando...</span>
//             </div>
//         </div>`
//     )

//     $.ajax({
//         url: highlightedPropertiesContainer.data('route'),
//         method: 'GET',
//         dataType: 'json',
//         data: {
//             'endereco_cidade_id': $('.highlighted-properties-city-select.selectpicker').val()
//         },
//         success: function(data) {
//             const shouldDisplayButtons = highlightedPropertiesContainer.data('should-display-buttons');

//             let content = generatePropertiesCarouselContent(data, shouldDisplayButtons, shouldDisplayButtons);

//             highlightedPropertiesContainer.html(content).slick('refresh');

//             highlightedPropertiesContainer.find('.imovel-card-slider:not(.slick-initialized)').slick({
//                 dots: true,
//                 arrows: true
//             });
//         },
//         error: function(error) {
//             if (error.status === 404) {
//                 highlightedPropertiesContainer.html(
//                     `<div class="d-flex justify-content-center align-items-center gap-2">
//                         Nenhum imóvel encontrado.
//                     </div>`
//                 )
//             }
//         }
//     });
// }

// $('.highlighted-properties-city-select.selectpicker').on('change', function() {
//     $('.highlighted-properties-container').slick('slickRemove', null, null, true);
//     $('.highlighted-properties-container').slick('unslick');
//     getHighlightedProperties();
// });

$(document).on("click", ".search-properties-button", function (event) {
    event.preventDefault();

    const form = $(".search-properties-form");
    const selectedCountry = $("#country_select").val();

    if (selectedCountry === "pt") {
        const searchData = {
            finalidade_id: $("#finality_select").val(),
            tipo_imovel_id: $("#property_type_select").val(),
            locations: locationFilters,
            qt_bedrooms: $("#property_rooms_select").val(),
        };

        const cleanParams = {};
        for (const key in searchData) {
            const value = searchData[key];
            if (value !== null && value !== undefined && value.length !== 0) {
                cleanParams[key] = value;
            }
        }

        const queryString = $.param(cleanParams);

        const baseUrl = form.data("route-pt");

        const finalUrl = `${baseUrl}?${queryString}`;

        console.log("Redirecionando para:", finalUrl);
        window.location.href = finalUrl;
    } else {
        let url = "";
        const finalityInputValue = form
            .find(".finality_input.selectpicker")
            .val();
        const route =
            finalityInputValue === "rent"
                ? form.data("route-rent")
                : form.data("route-buy");
        url += route;

        const propertyTypeSelected = form
            .find(".property_type_select.selectpicker")
            .val();
        const locations = form
            .find(".location_or_code")
            .tokenfield("getTokens");
        var queryParamsList = {};

        if (propertyTypeSelected) {
            queryParamsList.tipo_imovel_id = propertyTypeSelected;
        }

        if (locations.length > 0) {
            if (!propertyTypeSelected) {
                url += "/todos";
            }
            const firstLocation = locations[0];
            if (firstLocation["cidade_slug"]) {
                url += `/${firstLocation["cidade_slug"]}`;
            }
            if (firstLocation["bairro_slug"]) {
                url += `/${firstLocation["bairro_slug"]}`;
            }

            let locationsFilter = "";
            $.each(locations, function (i, element) {
                if (element["cidade_slug"]) {
                    locationsFilter += `${element["cidade_slug"]}`;
                }
                if (element["bairro_slug"]) {
                    locationsFilter += `>${element["bairro_slug"]}`;
                }
                if (i + 1 != locations.length) {
                    locationsFilter += ",";
                }
            });
            queryParamsList.onde = locationsFilter;
        }

        const bedrooms = form.find(".bedrooms_select.selectpicker").val();
        if (bedrooms) {
            queryParamsList.dormitorios = bedrooms;
        }

        if (Object.entries(queryParamsList).length > 0) {
            const queryParams = new URLSearchParams(queryParamsList).toString();
            url += "?" + queryParams;
        }
        console.log("Redirecionando para:", url);
        window.location.href = url;
    }
});

$(function () {
    getHighlightedProperties();
});
