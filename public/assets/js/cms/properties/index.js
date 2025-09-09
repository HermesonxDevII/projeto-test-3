const imoveis_finalidades = {
  1: 'Venda',
  2: 'Locação',
  3: 'Misto'
}

$(document).ready(function() {
  let cmsPropertiesRoute = $('#cms-properties-table').data('route');

  var cmsPropertiesTable = $('#cms-properties-table').DataTable({
    processing: true,
    serverSide: true,
    ajax: {
      url: cmsPropertiesRoute,
      data: function(d) {
        d.propertyCitySelect = $('#propertyCitySelect').val();
        d.propertyForSelect = $('#propertyForSelect').val();
        d.propertyTypeSelect = $('#propertyTypeSelect').val();
        d.propertySearchInput = $('#propertySearchInput').val();
      }
    },
    columns: [
      { data: 'id' },
      { data: 'cidade.nome' },
      { data: 'bairro.nome' },
      { data: 'proprietario_nome' },
      { data: 'agencia.nome' },
      { 
        data: 'categoria_tipo_imovel',
        // render: function(data) {
        //   return data.nome ?? '';
        // }
      },
      { 
        data: 'finalidade_id',
        // render: function(data) {
        //   return imoveis_finalidades[data];
        // }
      },
      // { data: 'imovel_status_id' },
      // { 
      //   data: 'Status',
      //   render: function (data) {
      //     return data === 'Ativo' ?
      //       `<span class="badge badge-green-light">${data}</span>` :
      //       `<span class="badge badge-red-light">${data}</span>`;
      //   }
      // },
      { data: '' },
    ],
    columnDefs: [
      {
        targets: -1,
        render: function ( data, type, row, meta ) {
          return `
            <a href="${row.show_route}" class="btn btn-main cms-btn">
              <svg width="20" height="20" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg"><g clip-path="url(#clip0)"><path d="M1.3335 16C1.3335 16 6.66683 5.33331 16.0002 5.33331C25.3335 5.33331 30.6668 16 30.6668 16C30.6668 16 25.3335 26.6666 16.0002 26.6666C6.66683 26.6666 1.3335 16 1.3335 16Z" stroke="#FFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M16 20C18.2091 20 20 18.2091 20 16C20 13.7909 18.2091 12 16 12C13.7909 12 12 13.7909 12 16C12 18.2091 13.7909 20 16 20Z" stroke="#FFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></g><defs><clipPath id="clip0"><rect width="32" height="32" fill="white"/></clipPath></defs></svg>
            </a>
          `;
        }
      },
    ],
    "order": [],
    // dom: '<"cms-table-top d-flex justify-content-between align-items-center" <"table-filters"><"search-input-group input-group justify-content-end"f<"input-group-text">>>rt<"cms-table-bottom d-flex align-items-end justify-content-between" <"d-flex align-items-center"li>p><"clear">',
    dom: 'rt<"cms-table-bottom d-flex align-items-end justify-content-between" <"d-flex align-items-center"li>p><"clear">',
    language,
    fixedHeader: {
      header: true,
      footer: false
    },
    initComplete: function () {
      insertSearchBtn();
      itemsPerPageSelectpicker();
    }
  });

  $('.tableFilter').on('changed.bs.select', function () {
    cmsPropertiesTable.draw();
  });

  $('.search-btn').on('click', function() {
    cmsPropertiesTable.draw();
  });
});
