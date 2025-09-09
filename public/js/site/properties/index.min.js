function getProperties(filters) {
    $("#properties-filter-form").find("input, select").prop("disabled", true);

    const dataContainer = $("#rent-properties-list .paginator");
    const listContainerId = dataContainer.closest(".list-container").attr("id");
    const loadingLayout = `
      <div class="d-flex justify-content-center align-items-center gap-2">
        <div class="spinner-border" role="status" aria-hidden="true">
          <span class="visually-hidden">Carregando...</span>
        </div>
      </div>
    `;
    const property_comercial_type = getPropertiesTypeComercial(
        filters.tipo_imovel_id
    );

    const scrollToTop = (containerId) => {
        $([document.documentElement, document.body]).animate(
            {
                scrollTop: $(`#${containerId}`).offset().top - 100,
            },
            100
        );
    };

    dataContainer.pagination({
        dataSource: $("#rent-properties-list").data("route"),
        locator: "data",
        totalNumberLocator: function (response) {
            return response.total;
        },
        showPrevious: true,
        showNext: true,
        pageRange: 1,
        prevText: "",
        nextText: "",
        ulClassName: "pagination",
        alias: {
            pageNumber: "page",
            pageSize: "limit",
        },
        afterPreviousOnClick: function () {
            scrollToTop(listContainerId);
        },
        afterNextOnClick: function () {
            scrollToTop(listContainerId);
        },
        afterPageOnClick: function () {
            scrollToTop(listContainerId);
        },
        ajax: {
            beforeSend: function () {
                $(".filter-properties-button").prop("disabled", true);
                $(".finality-filter-button").prop("disabled", true);
                dataContainer.parent().prev().html(loadingLayout);
                dataContainer.parent().hide();

                let h1PropertyType = "";
                let h1Finality = "";
                let h1Location = "";

                let finality;

                const breadcrumbs = [];

                breadcrumbs.push({
                    text: "Mirantte Imóveis",
                    url: "/",
                });

                if ($(".finality-filter-button.active").data("finality") == 1) {
                    finality = "venda";
                    h1Finality = "comprar";
                } else {
                    finality = "aluguel";
                    h1Finality = "alugar";
                }

                let url = `${window.location.origin}/imoveis/${finality}`;

                breadcrumbs.push({
                    text:
                        h1Finality.charAt(0).toUpperCase() +
                        h1Finality.slice(1),
                    url: url,
                });

                const propertyTypeSelected = $(
                    "#property_type_filter.selectpicker option:selected"
                ).data("filter-name");

                if (propertyTypeSelected) {
                    url += `/${propertyTypeSelected}`;

                    var propertyTypeSelectedText = "";
                    var propertyTypeSelectedCount = $(
                        "#property_type_filter.selectpicker option:selected"
                    ).length;

                    $(
                        "#property_type_filter.selectpicker option:selected"
                    ).each(function (i) {
                        if (i <= 3) {
                            if (i > 2) {
                                propertyTypeSelectedText += ` e mais`;
                                return;
                            }

                            if (propertyTypeSelectedCount > 1 && i > 0) {
                                if (propertyTypeSelectedCount - 1 === i) {
                                    propertyTypeSelectedText +=
                                        " e " + $(this).text().trim();
                                    return;
                                }
                                propertyTypeSelectedText +=
                                    ", " + $(this).text().trim();
                                return;
                            }

                            propertyTypeSelectedText += $(this).text().trim();
                        }
                    });

                    h1PropertyType =
                        propertyTypeSelectedText.charAt(0).toUpperCase() +
                        propertyTypeSelectedText.slice(1);

                    breadcrumbs.push({
                        text: propertyTypeSelectedText,
                        url: url,
                    });
                } else {
                    h1PropertyType = "Imóveis";
                }

                const locations =
                    $(".location_or_code").tokenfield("getTokens");

                var queryParamsList = {};

                if (locations.length > 0) {
                    if (!propertyTypeSelected) {
                        url += "/todos";
                    }

                    const firstLocation = locations[0];

                    h1Location = getLocationTitle(locations);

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

                if (locations.length > 0) {
                    breadcrumbs.push({
                        text: h1Location,
                        url:
                            url +
                            "?onde=" +
                            new URLSearchParams(queryParamsList.onde)
                                .toString()
                                .slice(0, -1),
                    });
                }

                const h1 = `${h1PropertyType} para ${h1Finality} ${
                    h1Location ? `em ${h1Location}` : ""
                }`;

                $(".properties-search-title").text(h1);

                $("title").text(h1 + " | Mirantte Negócios Imobiliários");

                let breadcrumbsContent = "";

                $.each(breadcrumbs, function (i, item) {
                    breadcrumbsContent += `<li class="breadcrumb-item">
                    <a href="${item.url}">
                      ${item.text}
                    </a>
                  </li>`;
                });

                $(".breadcrumb-infos .breadcrumb").html(breadcrumbsContent);

                const filtersExcept = [
                    "finalidade_id",
                    // 'sortby',
                    "location",
                    // 'tipo_imovel_id'
                ];

                $.each(filters, function (key, value) {
                    if (!filtersExcept.includes(key)) {
                        queryParamsList[key] = value;
                    }
                });

                if (Object.entries(queryParamsList).length > 0) {
                    const queryParams = new URLSearchParams(
                        queryParamsList
                    ).toString();

                    url += "?" + queryParams;
                }

                history.pushState(null, null, url);
            },
            data: filters,
        },
        callback: function (response, pagination) {
            let dataHtml = "";

            if (typeof response === "string") {
                window.location.href = response;
                return;
            }

            let favoriteIcon = `
              <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="feather feather-heart"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>`;

            $.each(response, function (index, item) {
                let proximitiesLocationTags = "";
                item.proximities.forEach((prox) => {
                    proximitiesLocationTags += `<span class="badge rounded-pill bg-main-dark">${prox}</span>`;
                });

                let imovelImg = "";
                if (item.imagens_lancamento && item.imagens_lancamento.length) {
                    item.imagens_lancamento.forEach((img) => {
                        imovelImg += `
                    <div class="imovel-img">
                        <a href="${item.show_route}" class="stretched-link" target="_blank" rel="noopener noreferrer"></a>
                        <img src="${img}" class="card-img-top" alt="...">
                      </div>
                    `;
                    });
                } else {
                    item.imovel_fotos.forEach((img) => {
                        imovelImg += `
                      <div class="imovel-img">
                        <a href="${item.show_route}" class="stretched-link" target="_blank" rel="noopener noreferrer"></a>
                        <img src="https://s3-sa-east-1.amazonaws.com/miranttebr/fotos/${img.arquivo}" class="card-img-top" alt="...">
                      </div>
                    `;
                    });
                }
                let favorited = item.hasFavorited ? "favorited" : "";
                let trashed = item.hasTrashed ? "trashed" : "";

                let favoriteLinkMobile = "";
                let favoriteLinkDesktop = "";

                const favoriteButtonContent = `<span class="badge rounded-circle favorite-tag ${favorited}">
                    ${favoriteIcon}
                  </span>`;

                if (item.favorite_route_store && item.favorite_route_destroy) {
                    favoriteLinkMobile = `<a
                      class="d-lg-none d-block cursor-pointer favorite-button favorite-button-${item.id}"
                      data-route-store="${item.favorite_route_store}"
                      data-route-destroy="${item.favorite_route_destroy}"
                    >
                      ${favoriteButtonContent}
                    </a>`;

                    favoriteLinkDesktop = `<a class="d-lg-block d-none cursor-pointer position-relative z-index-100 favorite-button favorite-button-${item.id}"
                      data-route="${item.favorite_route}"
                      data-route-store="${item.favorite_route_store}"
                      data-route-destroy="${item.favorite_route_destroy}"
                    >
                      ${favoriteButtonContent}
                    </a>`;
                } else {
                    favoriteLinkMobile = `<a
                      class="d-lg-none d-block cursor-pointer"
                      href="#loginModal"
                      data-bs-toggle="modal"
                    >
                      ${favoriteButtonContent}
                    </a>`;

                    favoriteLinkDesktop = `<a class="d-lg-block d-none cursor-pointer position-relative z-index-100"
                      href="#loginModal"
                      data-bs-toggle="modal"
                    >
                      ${favoriteButtonContent}
                    </a>`;
                }

                let trashLinkMobile = "";
                let trashLinkDesktop = "";

                const trashButtonContent = `<span class="badge rounded-circle trash-tag ${trashed}">
                    <svg width="14" height="14" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 3.5H1.91667H11.25" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.66699 3.50002V2.33335C3.66699 2.02393 3.78991 1.72719 4.0087 1.5084C4.22749 1.2896 4.52424 1.16669 4.83366 1.16669H7.16699C7.47641 1.16669 7.77316 1.2896 7.99195 1.5084C8.21074 1.72719 8.33366 2.02393 8.33366 2.33335V3.50002M10.0837 3.50002V11.6667C10.0837 11.9761 9.96074 12.2729 9.74195 12.4916C9.52316 12.7104 9.22641 12.8334 8.91699 12.8334H3.08366C2.77424 12.8334 2.47749 12.7104 2.2587 12.4916C2.03991 12.2729 1.91699 11.9761 1.91699 11.6667V3.50002H10.0837Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.83301 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.16699 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                  </span>`;

                if (item.trash_route_store && item.trash_route_destroy) {
                    trashLinkMobile = `<a
                      class="d-lg-none d-block trash-button trash-button-${item.id}"
                      role="button"
                      data-route-store="${item.trash_route_store}"
                      data-route-destroy="${item.trash_route_destroy}"
                    >
                      ${trashButtonContent}
                  </a>`;

                    trashLinkDesktop = `<a
                      class="d-lg-block d-none position-relative z-index-100 trash-button trash-button-${item.id}"
                      role="button"
                      data-route-store="${item.trash_route_store}"
                      data-route-destroy="${item.trash_route_destroy}"
                    >
                      ${trashButtonContent}
                    </a>`;
                } else {
                    trashLinkMobile = `<a
                        class="d-lg-none d-block"
                        href="#loginModal"
                        data-bs-toggle="modal"
                      >
                        ${trashButtonContent}
                    </a>`;

                    trashLinkDesktop = `<a
                      class="d-lg-block d-none position-relative z-index-100"
                      href="#loginModal"
                      data-bs-toggle="modal"
                    >
                      ${trashButtonContent}
                    </a>`;
                }

                let tourvirtualmobile = "";
                let tourvirtualdesktop = "";

                if (item.tourvirtual) {
                    tourvirtualmobile = `<a class="d-lg-none d-block" href="${
                        item.show_route + "#property-media"
                    }" target="_blank" rel="noopener noreferrer">
                        <span class="badge rounded-pill virtual-tour-tag">
                        <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.06299 7.06787H8.84159V8.84647" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M2.43848 8.4907H4.21708V6.7121" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M8.84176 7.21011C8.59276 7.49469 8.34375 7.77926 8.05918 8.06384C5.56913 10.5539 2.61665 11.6922 1.47834 10.5539C0.340039 9.41558 1.44277 6.4631 3.96839 3.97305C6.49401 1.48301 9.41091 0.344704 10.5492 1.48301C11.0472 1.98102 11.1184 2.7636 10.8338 3.72405" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.21716 8.31348C4.11045 8.24233 4.0393 8.13562 3.93259 8.0289C1.44254 5.53886 0.304238 2.58638 1.44254 1.44807C2.58085 0.309766 5.53333 1.4125 8.02337 3.93812C10.5134 6.46373 11.6517 9.38064 10.5134 10.5189C9.90869 11.1237 8.80596 11.0881 7.52537 10.5545" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                          Visita virtual
                        </span>
                    </a>`;

                    tourvirtualdesktop = `<a href="${
                        item.show_route + "#property-media"
                    }" class="d-lg-block d-none position-relative z-index-100" target="_blank" rel="noopener noreferrer">
                        <span class="badge rounded-pill virtual-tour-tag">
                            <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.06299 7.06787H8.84159V8.84647" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M2.43848 8.4907H4.21708V6.7121" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M8.84176 7.21011C8.59276 7.49469 8.34375 7.77926 8.05918 8.06384C5.56913 10.5539 2.61665 11.6922 1.47834 10.5539C0.340039 9.41558 1.44277 6.4631 3.96839 3.97305C6.49401 1.48301 9.41091 0.344704 10.5492 1.48301C11.0472 1.98102 11.1184 2.7636 10.8338 3.72405" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.21716 8.31348C4.11045 8.24233 4.0393 8.13562 3.93259 8.0289C1.44254 5.53886 0.304238 2.58638 1.44254 1.44807C2.58085 0.309766 5.53333 1.4125 8.02337 3.93812C10.5134 6.46373 11.6517 9.38064 10.5134 10.5189C9.90869 11.1237 8.80596 11.0881 7.52537 10.5545" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            Visita virtual
                        </span>
                      </a>`;
                }

                let valorVendaOuLocacao = parseFloat(
                    item.valor_venda_ou_locacao
                        .replace(/\./g, "")
                        .replace(",", ".")
                );
                let valorPromo = parseFloat(item.valor_promo);
                var valorNumerico = parseFloat(item.valor_promo);
                var valorFormatado = valorNumerico.toLocaleString("pt-BR", {
                    style: "decimal",
                });

                let from = "";
                let pill_promo = "";

                if (
                    valorPromo != null &&
                    valorFormatado != "0" &&
                    valorPromo < valorVendaOuLocacao
                ) {
                    pill_promo = `<span class="badge rounded-pill bg-main-dark bg-launch" style="background-color: #FFF;color: #000;font-weight: 500;">Baixou o preço</span>`;
                    // pill_promo = `<img src="/assets/img/icons/black-friday.svg" style="position: absolute; bottom: 0; right: 0; z-index: 2;">`;
                    from = `
                        <div class="d-flex align-items-center justify-content-start" style="margin-top: 12px">
                            <div class="d-flex align-items-center justify-content-start" style="margin-right: 20px;">
                                <div class="d-flex flex-column">
                                    <span style="font-weight: 400; font-size: 14px; color: #5F5C6B;">De</span>
                                    <h6 class="imovel-card-price price" style="margin-top: 0; text-decoration-line: line-through; color: #8C8A97;">R$ ${item.valor_venda_ou_locacao}</h6>
                                </div>
                            </div>
                            <div class="d-flex flex-column">
                                <div class="d-flex flex-column">
                                    <span style="font-weight: 400; font-size: 14px; color: #5F5C6B;">Por</span>
                                    <h6 class="imovel-card-price price" style="margin-top: 0;">R$ ${valorFormatado}</h6>
                                </div>
                            </div>
                        </div>
                    `;
                } else {
                    from = `<h6 class="imovel-card-price price">R$ ${item.valor_venda_ou_locacao}</h6>`;
                }

                let isLaunch = getTypeProperty(item.show_route);
                let pill_launch = "";

                let assetUrl = "/assets/img/icons/permuta-de-acesso.png";

                if (item.aceita_permuta_manual == true) {
                    pill_launch = `<img src="${assetUrl}" class="badge-icon" alt="Ícone" width="32" height="32">`;
                } else if (isLaunch == true) {
                    pill_launch = `<span class="badge rounded-pill bg-main-dark bg-launch">LANÇAMENTO</span>`;
                    from = `<p class="imovel-card-location" style="margin-bottom: 0; margin-top: 16px">A partir de:</p>
                          <h6 class="imovel-card-price price" style="margin-top: 0">${item.valor_venda_ou_locacao}</h6>`;
                }

                let propertyTypeName =
                    item.tipo_imovel.nome.indexOf("COBERTURA") !== -1
                        ? "COBERTURA"
                        : item.categoria_tipo_imovel_nome;

                dataHtml += `<li>
                    <div class="card imovel-card w-100">
                      <div class="imovel-card-horizontal flex-lg-row flex-column">
                          <div class="img-content imovel-card-img-group z-index-100">
                          ${pill_launch}
                          ${pill_launch == "" ? pill_promo : ""}
                          <div class="imovel-card-slider slider-reloader">
                              ${imovelImg}
                          </div>
                          ${tourvirtualmobile}
                          ${trashLinkMobile}
                          ${favoriteLinkMobile}
                          </div>
                          <div class="d-flex flex-fill">
                          <div class="card-body">
                            <a href="${
                                item.show_route
                            }" class="stretched-link" target="_blank" rel="noopener noreferrer"></a>

                              <div class="d-flex justify-content-between align-items-center">
                              <h6 class="imovel-type type">${propertyTypeName}</h6>
                              <div class="top-tags d-flex gap-2">
                                  ${tourvirtualdesktop}
                                  <span class="badge rounded-pill tag-cod-imovel code">Cód.: ${
                                      item.id
                                  }</span>
                                  ${favoriteLinkDesktop}
                              </div>
                              </div>

                              ${from}

                              <p class="imovel-card-location location">${
                                  item.cidade.nome
                              }, ${item.bairro.nome}</p>

                              <ul class="imovel-info list-inline">
                              <li class="d-inline-flex align-items-center gap-1">
                                  ${
                                      property_comercial_type === true
                                          ? `<svg width="17" height="17" viewBox="0 0 16 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2.8125 8.4375C3.33026 8.4375 3.75 8.01778 3.75 7.5C3.75 6.98223 3.33026 6.5625 2.8125 6.5625C2.29474 6.5625 1.875 6.98223 1.875 7.5C1.875 8.01778 2.29474 8.4375 2.8125 8.4375ZM0 1.875C0 0.839466 0.839466 0 1.875 0H9.375C10.4106 0 11.25 0.839466 11.25 1.875V13.125C11.25 14.1606 10.4106 15 9.375 15H1.875C0.839466 15 0 14.1606 0 13.125V1.875ZM1.875 14.0625H9.375C9.89278 14.0625 10.3125 13.6428 10.3125 13.125V1.875C10.3125 1.35724 9.89278 0.9375 9.375 0.9375H1.875C1.35724 0.9375 0.9375 1.35724 0.9375 1.875V13.125C0.9375 13.6428 1.35724 14.0625 1.875 14.0625Z" fill="#5F5C6B"/></svg>`
                                          : `<svg width="17" height="17" viewBox="0 0 18 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1 4.42297V14.2691" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M11.4614 0.730713V4.42302" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.61523 2.5769H13.3075" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1 9.34607H15.7692C16.4492 9.34607 17 9.89684 17 10.5768V14.2691" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1 11.8076H17" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1 6.88452V9.34606H5.30769C5.30769 7.98668 4.20554 6.88452 2.84615 6.88452H1Z" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>`
                                  }
                                  <span class="qtBeds">${
                                      item.dormitorios || "-"
                                  }</span>
                              </li>
                              <li class="d-inline-flex align-items-center gap-1">
                                  <svg width="16" height="16" viewBox="0 0 12 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.3333 8.43332H1.93333C1.42 8.43332 1 8.01332 1 7.49998C1 6.98665 1.42 6.56665 1.93333 6.56665H10.3333C10.8467 6.56665 11.2667 6.98665 11.2667 7.49998C11.2667 8.01332 10.8467 8.43332 10.3333 8.43332Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M10.3331 8.43335C10.3331 10.7667 8.46644 12.6333 6.13311 12.6333C3.79977 12.6333 1.93311 10.7667 1.93311 8.43335" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M8.79337 11.7L9.40003 14.5H2.8667L3.47337 11.7" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.86657 6.56667H2.3999V2.36667C2.3999 1.34 3.2399 0.5 4.26657 0.5H7.9999C9.02657 0.5 9.86657 1.34 9.86657 2.36667V6.56667Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.2666 2.3667H5.19993" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                  <span class="qtBaths">${item.wc || "-"}</span>
                              </li>
                              <li class="d-inline-flex align-items-center gap-1">
                                  <svg width="18" height="18" viewBox="0 0 18 19" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M14.6104 13.6562H2.92285C2.33848 13.6562 1.86035 13.1219 1.86035 12.4688V10.0938C1.86035 8.7875 2.8166 7.71875 3.98535 7.71875H13.5479C14.7166 7.71875 15.6729 8.7875 15.6729 10.0938V12.4688C15.6729 13.1219 15.1947 13.6562 14.6104 13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M14.0791 7.71875H3.4541L4.5166 4.9875C4.83535 4.15625 5.5791 3.5625 6.4291 3.5625H11.051C11.901 3.5625 12.6447 4.15625 13.0166 4.9875L14.0791 7.71875Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M5.5791 13.6562H2.3916V14.8438C2.3916 15.4969 2.86973 16.0312 3.4541 16.0312H4.5166C5.10098 16.0312 5.5791 15.4969 5.5791 14.8438V13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M15.1416 13.6562H11.9541V14.8438C11.9541 15.4969 12.4322 16.0312 13.0166 16.0312H14.0791C14.6635 16.0312 15.1416 15.4969 15.1416 14.8438V13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1.86035 7.125H3.6666" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M14.0791 7.125H15.6729" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M11.4229 13.6562H6.11035L6.8541 11.9344C7.01348 11.5188 7.38535 11.2812 7.81035 11.2812H9.66973C10.0947 11.2812 10.4666 11.5188 10.626 11.9344L11.4229 13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.4541 10.6875H5.04785" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M12.4854 10.6875H14.0791" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                  <span class="qtParks">${
                                      item.vagas || "-"
                                  }</span>
                              </li>
                              <li class="d-inline-flex align-items-center gap-1">
                                  <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><mask id="path-1-inside-1" fill="white"><rect x="3.7085" y="0.395874" width="9.76666" height="9.76666" rx="1"/></mask><rect x="3.7085" y="0.395874" width="9.76666" height="9.76666" rx="1" stroke="#5F5C6B" stroke-width="2.4" mask="url(#path-1-inside-1)"/><path d="M1.2666 2.83752V11.6042C1.2666 12.1565 1.71432 12.6042 2.2666 12.6042H11.0333" stroke="#5F5C6B" stroke-width="1.2"/></svg>
                                  <span class="size">
                                  ${
                                      item.categoria_tipo_imovel_nome ==
                                      "TERRENO"
                                          ? item.area_terreno + " m²"
                                          : item.area_util
                                          ? item.area_util + " m²"
                                          : "-"
                                  }
                                  </span>
                              </li>
                              </ul>

                              <div class="d-flex flex-fill justify-content-between">
                              <div class="proximities d-flex flex-wrap gap-1">
                                  ${proximitiesLocationTags}
                              </div>
                              ${trashLinkDesktop}
                              </div>

                          </div>
                          </div>
                      </div>
                    </div>
                  </li>`;
            });

            dataContainer.parent().prev().html(dataHtml);

            $(".imovel-card-slider:not(.slick-initialized)").slick({
                dots: true,
                arrows: true,
            });

            // var parameters = '?' + new URLSearchParams(filters).toString();
            // window.history.pushState('', '', parameters);

            dataContainer.parent().show();
            $(".filter-properties-button").prop("disabled", false);
            $(".finality-filter-button").prop("disabled", false);
            $("#properties-filter-form")
                .find("input, select")
                .prop("disabled", false);
        },
        formatAjaxError: function (error, textStatus, errorThrown) {
            if (error.status) {
                dataContainer
                    .parent()
                    .prev()
                    .html('<span class="h4">Nenhum imóvel encontrado.</span>');
            }

            $(".filter-properties-button").prop("disabled", false);
            $(".finality-filter-button").prop("disabled", false);
            $("#properties-filter-form")
                .find("input, select")
                .prop("disabled", false);
        },
    });
}

function getPortugalProperties(filters) {
    console.log("filters", filters);
    $("#properties-filter-form").find("input, select").prop("disabled", true);

    const dataContainer = $("#rent-properties-list .paginator");
    const listContainerId = dataContainer.closest(".list-container").attr("id");
    const loadingLayout = `
      <div class="d-flex justify-content-center align-items-center gap-2">
        <div class="spinner-border" role="status" aria-hidden="true">
          <span class="visually-hidden">Carregando...</span>
        </div>
      </div>
    `;
    const property_comercial_type = filters.tipo_imovel_id == 7249;

    const scrollToTop = (containerId) => {
        $([document.documentElement, document.body]).animate(
            {
                scrollTop: $(`#${containerId}`).offset().top - 100,
            },
            100
        );
    };

    dataContainer.pagination({
        dataSource: $("#rent-properties-list").data("route"),
        locator: "data",
        totalNumberLocator: function (response) {
            return response.total;
        },
        showPrevious: true,
        showNext: true,
        pageRange: 1,
        prevText: "",
        nextText: "",
        ulClassName: "pagination",
        alias: {
            pageNumber: "page",
            pageSize: "limit",
        },
        afterPreviousOnClick: function () {
            scrollToTop(listContainerId);
        },
        afterNextOnClick: function () {
            scrollToTop(listContainerId);
        },
        afterPageOnClick: function () {
            scrollToTop(listContainerId);
        },
        ajax: {
            beforeSend: function () {
                $(".filter-properties-button").prop("disabled", true);
                $(".finality-filter-button").prop("disabled", true);
                dataContainer.parent().prev().html(loadingLayout);
                dataContainer.parent().hide();

                let h1Finality = "comprar";
                if (filters.finalidade_id === "241") {
                    h1Finality = "alugar";
                } else if (filters.finalidade_id === "1515") {
                    h1Finality = "repasse comercial";
                }

                let h1LocationText = "";
                let locationBreadcrumbUrl = "";

                if (filters.location && filters.location.length > 0) {
                    h1LocationText = filters.location
                        .map((loc) => loc.label)
                        .join(", ");

                    const locationParams = new URLSearchParams();
                    filters.location.forEach((loc, index) => {
                        locationParams.append(
                            `locations[${index}][value]`,
                            loc.value
                        );
                        locationParams.append(
                            `locations[${index}][label]`,
                            loc.label
                        );
                        if (loc.type) {
                            locationParams.append(
                                `locations[${index}][type]`,
                                loc.type
                            );
                        }
                    });

                    locationBreadcrumbUrl = `/imoveis/portugal?${locationParams.toString()}`;
                }

                let h1 = `Imóveis para ${h1Finality}`;
                if (h1LocationText) {
                    h1 += ` em ${h1LocationText}`;
                }

                $(".properties-search-title").text(h1);
                $("title").text(h1 + " | Mirantte Negócios Imobiliários");

                const breadcrumbs = [];
                breadcrumbs.push({
                    text: "Mirantte Imóveis",
                    url: "/",
                });
                breadcrumbs.push({
                    text: "Portugal",
                    url: "/imoveis/portugal",
                });

                if (h1LocationText && locationBreadcrumbUrl) {
                    breadcrumbs.push({
                        text: h1LocationText,
                        url: locationBreadcrumbUrl,
                    });
                }

                let breadcrumbsContent = "";
                $.each(breadcrumbs, function (i, item) {
                    breadcrumbsContent += `<li class="breadcrumb-item">
                    <a href="${item.url}">
                      ${item.text}
                    </a>
                  </li>`;
                });

                $(".breadcrumb-infos .breadcrumb").html(breadcrumbsContent);
            },
            data: filters,
        },
        callback: function (response, pagination) {
            if (typeof response === "string") {
                window.location.href = response;
                return;
            }

            if (response.length === 0) {
                dataContainer
                    .parent()
                    .prev()
                    .html('<span class="h4">Nenhum imóvel encontrado.</span>');

                dataContainer.parent().hide();

                $(".filter-properties-button").prop("disabled", false);
                $(".finality-filter-button").prop("disabled", false);
                $("#properties-filter-form")
                    .find("input, select")
                    .prop("disabled", false);

                return;
            }

            let dataHtml = "";
            $.each(response, function (index, item) {
                let imovelImg = "";
                item.imovel_fotos.forEach((img) => {
                    imovelImg += `
                  <div class="imovel-img">
                    <a href="${item.show_route}" class="stretched-link" target="_blank" rel="noopener noreferrer"></a>
                    <img src="${img.arquivo}" class="card-img-top" alt="...">
                  </div>
                `;
                });

                from = `<h6 class="imovel-card-price price">${item.valor_venda_ou_locacao} €</h6>`;

                let propertyTypeName = item.tipo_imovel_name;

                dataHtml += `<li>
                    <div class="card imovel-card w-100">
                      <div class="imovel-card-horizontal flex-lg-row flex-column">
                          <div class="img-content imovel-card-img-group z-index-100">
                          <div class="imovel-card-slider slider-reloader">
                              ${imovelImg}
                          </div>
                          </div>
                          <div class="d-flex flex-fill">
                          <div class="card-body">
                            <a href="${
                                item.show_route
                            }" class="stretched-link" target="_blank" rel="noopener noreferrer"></a>

                              <div class="d-flex justify-content-between align-items-center">
                              <h6 class="imovel-type type">${propertyTypeName}</h6>
                              <div class="top-tags d-flex gap-2">
                                  <span class="badge rounded-pill tag-cod-imovel code">Cód.: ${
                                      item.id
                                  }</span>
                              </div>
                              </div>

                              ${from}

                              <p class="imovel-card-location location">${
                                  item.cidade
                              }, ${item.bairro}</p>

                              <ul class="imovel-info list-inline">
                              <li class="d-inline-flex align-items-center gap-1">
                                  ${
                                      property_comercial_type === true
                                          ? `<svg width="17" height="17" viewBox="0 0 16 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2.8125 8.4375C3.33026 8.4375 3.75 8.01778 3.75 7.5C3.75 6.98223 3.33026 6.5625 2.8125 6.5625C2.29474 6.5625 1.875 6.98223 1.875 7.5C1.875 8.01778 2.29474 8.4375 2.8125 8.4375ZM0 1.875C0 0.839466 0.839466 0 1.875 0H9.375C10.4106 0 11.25 0.839466 11.25 1.875V13.125C11.25 14.1606 10.4106 15 9.375 15H1.875C0.839466 15 0 14.1606 0 13.125V1.875ZM1.875 14.0625H9.375C9.89278 14.0625 10.3125 13.6428 10.3125 13.125V1.875C10.3125 1.35724 9.89278 0.9375 9.375 0.9375H1.875C1.35724 0.9375 0.9375 1.35724 0.9375 1.875V13.125C0.9375 13.6428 1.35724 14.0625 1.875 14.0625Z" fill="#5F5C6B"/></svg>`
                                          : `<svg width="17" height="17" viewBox="0 0 18 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1 4.42297V14.2691" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M11.4614 0.730713V4.42302" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.61523 2.5769H13.3075" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1 9.34607H15.7692C16.4492 9.34607 17 9.89684 17 10.5768V14.2691" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1 11.8076H17" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1 6.88452V9.34606H5.30769C5.30769 7.98668 4.20554 6.88452 2.84615 6.88452H1Z" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>`
                                  }
                                  <span class="qtBeds">${
                                      item.dormitorios || "-"
                                  }</span>
                              </li>
                              <li class="d-inline-flex align-items-center gap-1">
                                  <svg width="16" height="16" viewBox="0 0 12 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.3333 8.43332H1.93333C1.42 8.43332 1 8.01332 1 7.49998C1 6.98665 1.42 6.56665 1.93333 6.56665H10.3333C10.8467 6.56665 11.2667 6.98665 11.2667 7.49998C11.2667 8.01332 10.8467 8.43332 10.3333 8.43332Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M10.3331 8.43335C10.3331 10.7667 8.46644 12.6333 6.13311 12.6333C3.79977 12.6333 1.93311 10.7667 1.93311 8.43335" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M8.79337 11.7L9.40003 14.5H2.8667L3.47337 11.7" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.86657 6.56667H2.3999V2.36667C2.3999 1.34 3.2399 0.5 4.26657 0.5H7.9999C9.02657 0.5 9.86657 1.34 9.86657 2.36667V6.56667Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.2666 2.3667H5.19993" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                  <span class="qtBaths">${item.wc || "-"}</span>
                              </li>
                              <li class="d-inline-flex align-items-center gap-1">
                                  <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><mask id="path-1-inside-1" fill="white"><rect x="3.7085" y="0.395874" width="9.76666" height="9.76666" rx="1"/></mask><rect x="3.7085" y="0.395874" width="9.76666" height="9.76666" rx="1" stroke="#5F5C6B" stroke-width="2.4" mask="url(#path-1-inside-1)"/><path d="M1.2666 2.83752V11.6042C1.2666 12.1565 1.71432 12.6042 2.2666 12.6042H11.0333" stroke="#5F5C6B" stroke-width="1.2"/></svg>
                                  <span class="size">
                                  ${
                                      item.categoria_tipo_imovel_nome ==
                                      "TERRENO"
                                          ? item.area_terreno + " m²"
                                          : item.area_util
                                          ? item.area_util + " m²"
                                          : "-"
                                  }
                                  </span>
                              </li>
                              </ul>

                          </div>
                          </div>
                      </div>
                    </div>
                  </li>`;
            });

            dataContainer.parent().prev().html(dataHtml);

            $(".imovel-card-slider:not(.slick-initialized)").slick({
                dots: true,
                arrows: true,
            });

            dataContainer.parent().show();
            $(".filter-properties-button").prop("disabled", false);
            $(".finality-filter-button").prop("disabled", false);
            $("#properties-filter-form")
                .find("input, select")
                .prop("disabled", false);
        },
        formatAjaxError: function (error, textStatus, errorThrown) {
            if (error.status) {
                dataContainer
                    .parent()
                    .prev()
                    .html('<span class="h4">Nenhum imóvel encontrado.</span>');
            }

            $(".filter-properties-button").prop("disabled", false);
            $(".finality-filter-button").prop("disabled", false);
            $("#properties-filter-form")
                .find("input, select")
                .prop("disabled", false);
        },
    });
}

var propertiesFilterFormActualLocation = "desktop";

function teleportPropertiesFilterForm() {
    const propertiesFilterForm = $("#properties-filter-form");
    if (
        $(window).width() <= 992 &&
        propertiesFilterFormActualLocation === "desktop"
    ) {
        const formDetached = propertiesFilterForm.detach();
        $(".filter-properties-content-mobile").append(formDetached);
        propertiesFilterFormActualLocation = "mobile";
    }

    if (
        $(window).width() > 992 &&
        propertiesFilterFormActualLocation === "mobile"
    ) {
        const formDetached = propertiesFilterForm.detach();
        $(".filter-properties-content").append(formDetached);
        propertiesFilterFormActualLocation = "desktop";
    }
}

function formatPortugalFilters() {
    let filters = {
        finalidade_id: $("#purpose_select").val(),
        sortby:
            window.screen.width >= 992
                ? $("#order_filter").val()
                : $("#order_filter_mobile").val(),
    };

    if ($("#property_code").val()) {
        filters.id = $("#property_code").val();
    }

    if (locationFilters.length) {
        filters.location = locationFilters;
    }

    if ($("#property_type_select").val()) {
        filters.tipo_imovel_id = $("#property_type_select").val();
    }

    if ($("#price_min_filter").val()) {
        filters.precomin = $("#price_min_filter").val();
    }

    if ($("#price_max_filter").val()) {
        filters.precomax = $("#price_max_filter").val();
    }

    if ($(".bedrooms_filter:checked").length) {
        var dormitorios = [];
        $(".bedrooms_filter:checked").each(function (i) {
            dormitorios[i] = $(this).val();
        });
        filters.dormitorios = dormitorios;
    }

    if ($(".areamin_filter").val()) {
        filters.areamin = $(".areamin_filter").val();
    }

    if ($(".areamax_filter").val()) {
        filters.areamax = $(".areamax_filter").val();
    }
    return filters;
}

function formatFilters() {
    let filters = {
        finalidade_id: $(".finality-filter-button.active").data("finality"),
        sortby:
            window.screen.width >= 992
                ? $("#order_filter").val()
                : $("#order_filter_mobile").val(),
    };

    if ($("#property_code").val()) {
        filters.id = $("#property_code").val();
    }

    if (locationFilters.length) {
        filters.location = locationFilters;
    }

    if ($("#property_type_filter").val()) {
        filters.tipo_imovel_id = $("#property_type_filter").val();
    }

    if ($("#price_min_filter").val()) {
        filters.precomin = $("#price_min_filter").val();
    }

    if ($("#price_max_filter").val()) {
        filters.precomax = $("#price_max_filter").val();
    }

    if ($("#accept_exchange_filter").prop("checked")) {
        filters.aceita_permuta = 1;
    }

    if ($("#video360_filter").prop("checked")) {
        filters.video_360 = 1;
    }

    if ($("#include_iptu_and_cond_filter").prop("checked")) {
        filters.incluir_iptu_e_cond = 1;
    }

    if ($(".parking_lots_filter:checked").length) {
        var vagas = [];
        $(".parking_lots_filter:checked").each(function (i) {
            vagas[i] = $(this).val();
        });
        filters.vagas = vagas;
    }

    if ($(".bedrooms_filter:checked").length) {
        var dormitorios = [];
        $(".bedrooms_filter:checked").each(function (i) {
            dormitorios[i] = $(this).val();
        });
        filters.dormitorios = dormitorios;
    }

    if ($(".bathrooms_filter:checked").length) {
        var wc = [];
        $(".bathrooms_filter:checked").each(function (i) {
            wc[i] = $(this).val();
        });
        filters.wc = wc;
    }

    if ($(".areamin_filter").val()) {
        filters.areamin = $(".areamin_filter").val();
    }

    if ($(".areamax_filter").val()) {
        filters.areamax = $(".areamax_filter").val();
    }

    if ($(".features_filter:checked").length) {
        var selectedFeatures = [];
        $(".features_filter:checked").each(function (i) {
            selectedFeatures[i] = $(this).val();
        });
        filters.features = selectedFeatures;
    }

    if ($(".proximities_filter:checked").length) {
        var selectedProximities = [];
        $(".proximities_filter:checked").each(function (i) {
            selectedProximities[i] = $(this).val();
        });
        filters.proximidades = selectedProximities;
    }

    return filters;
}

function getSelectedLocations() {
    const selectedLocations = $(".location_or_code").data("selected-locations");

    $.each(selectedLocations, function (i, element) {
        $(".location_or_code").tokenfield("createToken", {
            value: element.value,
            label: element.label,
            bairro_slug: element.bairro_slug,
            cidade_slug: element.cidade_slug,
            cidade_nome: element.cidade_nome,
            type: element.type,
        });
    });
}

function getTypeProperty(show_route) {
    let route_array = show_route.split("/");
    return route_array.includes("lancamentos");
}

function getLocationTitle(locations) {
    if (locations.length === 1) {
        return locations[0]["label"];
    }

    let locationsDistinct = [
        ...new Set(locations.map((location) => location.cidade_nome)),
    ];

    if (locationsDistinct.length === 1) {
        return locationsDistinct[0];
    }

    let finalItem = locationsDistinct.pop();

    return locationsDistinct.join(", ") + " e " + finalItem;
}

$(window).on("resize", function () {
    teleportPropertiesFilterForm();
});

$(document).ready(async function () {
    getSelectedLocations();

    teleportPropertiesFilterForm();

    const route = window.location.pathname;
    if (route.includes("portugal")) {
        filters = formatPortugalFilters();

        if (filters.tipo_imovel_id == 7249) {
            $(".type_property").html("Número de salas");
        } else {
            $(".type_property").html("Número de quartos");
        }

        getPortugalProperties(filters);

        $(".filter-properties-button").on("click", function () {
            const filters = {};

            const purpose = $("#purpose_select").val();
            if (purpose) {
                filters.finalidade_id = purpose;
            }

            const locations = $(".location_or_code").tokenfield("getTokens");
            if (locations.length > 0) {
                filters.location = locations;
            }

            const propertyType = $("#property_type_select").val();
            if (propertyType) {
                filters.tipo_imovel_id = propertyType;
            }

            const propertyCode = $("#property_code").val();
            if (propertyCode) {
                filters.codigo = propertyCode.trim();
            }

            const priceMin = $("#price_min_filter").val();
            if (priceMin) {
                filters.valor_min = priceMin
                    .replace("R$", "")
                    .replace(/\./g, "")
                    .replace(",", ".")
                    .trim();
            }
            const priceMax = $("#price_max_filter").val();
            if (priceMax) {
                filters.valor_max = priceMax
                    .replace("R$", "")
                    .replace(/\./g, "")
                    .replace(",", ".")
                    .trim();
            }

            const bedrooms = [];
            $(".bedrooms_filter:checked").each(function () {
                bedrooms.push($(this).val());
            });
            if (bedrooms.length > 0) {
                filters.dormitorios = bedrooms;
            }

            const areaMin = $("#area_min_filter").val();
            if (areaMin) {
                filters.area_min = areaMin.trim();
            }
            const areaMax = $("#area_max_filter").val();
            if (areaMax) {
                filters.area_max = areaMax.trim();
            }

            getPortugalProperties(filters);

            $("#filterModal").find(".btn-close").trigger("click");
        });

        $(".order-by-button").on("change", function () {
            if (window.screen.width >= 992) {
                $("#order_filter_mobile").selectpicker(
                    "val",
                    $("#order_filter").val()
                );
            } else {
                $("#order_filter").selectpicker(
                    "val",
                    $("#order_filter_mobile").val()
                );
            }

            let filters = formatPortugalFilters();
            getPortugalProperties(filters);
        });
    } else {
        filters = formatFilters();

        if (getPropertiesTypeComercial(filters.tipo_imovel_id) == true) {
            $(".type_property").html("Número de salas");
        } else {
            $(".type_property").html("Número de quartos");
        }

        getProperties(filters);

        $(".order-by-button").on("change", function () {
            if (window.screen.width >= 992) {
                $("#order_filter_mobile").selectpicker(
                    "val",
                    $("#order_filter").val()
                );
            } else {
                $("#order_filter").selectpicker(
                    "val",
                    $("#order_filter_mobile").val()
                );
            }

            let filters = formatFilters();
            getProperties(filters);
        });

        $(".finality-filter-button").on("shown.bs.tab", function (e) {
            let filters = formatFilters();
            getProperties(filters);
        });

        $(document).on("click", ".filter-properties-button", function () {
            $("#filterModal").find(".btn-close").trigger("click");

            let filters = formatFilters();
            getProperties(filters);


        });

        $(document).on("change", ".bedrooms_filter", function () {
            let filters = formatFilters();
            getProperties(filters);
        });

        $(document).on("change", ".parking_lots_filter", function () {
            let filters = formatFilters();
            getProperties(filters);
        });

        $(document).on("change", ".bathrooms_filter", function () {
            let filters = formatFilters();
            getProperties(filters);
        });

        $(document).on("change", "#property_type_filter", function () {
            let filters = formatFilters();

            if (getPropertiesTypeComercial(filters.tipo_imovel_id) == true) {
                $(".type_property").html("Número de salas");
            } else {
                $(".type_property").html("Número de quartos");
            }

            getProperties(filters);
        });

        $(document).on("change", ".features_filter", function () {
            let filters = formatFilters();
            getProperties(filters);
        });

        $(document).on("change", ".proximities_filter", function () {
            let filters = formatFilters();
            getProperties(filters);
        });

        $(".location_or_code").on("tokenfield:createdtoken", function (e) {
            let filters = formatFilters();
            getProperties(filters);
        });

        $(".location_or_code").on("tokenfield:removedtoken", function (e) {
            let filters = formatFilters();
            getProperties(filters);
        });

        $(document).on("keydown", "#property_code", function (e) {
            if (e.which === 13) {
                let filters = formatFilters();
                getProperties(filters);
            }
        });

        $(document).on(
            "change",
            ".form-switch > .form-check-input",
            function () {
                let filters = formatFilters();
                getProperties(filters);
            }
        );

        $("#price_min_filter, #price_max_filter").on(
            "keydown focusout",
            function (e) {
                if (
                    e.type === "focusout" ||
                    (e.type === "keydown" && e.which === 13)
                ) {
                    let filters = formatFilters();
                    getProperties(filters);
                }
            }
        );
    }
    getHighlightedProperties();
});

function getPropertiesTypeComercial(types_id) {
    if (types_id.length > 0) {
        let imoveis_tipo = [3, 9, 11, 13];
        let not_comercial_type = 0;
        let is_comercial_type = 0;

        $(types_id).each(function () {
            if ($.inArray(parseInt(this), imoveis_tipo) == -1) {
                not_comercial_type += 1;
            }
            if (
                $.inArray(parseInt(this), imoveis_tipo) !== -1 &&
                not_comercial_type == 0
            ) {
                is_comercial_type = 1;
            }
        });

        if (not_comercial_type == 0 && is_comercial_type == 1) {
            return true;
        } else {
            return false;
        }
    } else {
        return false;
    }
}
