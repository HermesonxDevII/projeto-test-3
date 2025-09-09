  $(document).ready(function() {
    let cmsLaunchsRoute = $('#cms-launchs-table').data('route');

    var cmsLaunchsTable = $('#cms-launchs-table').DataTable({
      processing: true,
      serverSide: true,
      ajax: {
        url: cmsLaunchsRoute,
        data: function(d) {
          d.propertySearchInput = $('#propertySearchInput').val();
        }
      },
      columns: [
        { data: 'imovel.id' },
        { name: 'name', data: 'name' },
        { className: 'title-launch-table', data: 'title' },
        { data: 'imovel.bairro.nome' },
        // { data: 'imovel.proprietario_nome' },
        { data: 'imovel.agencia.nome' },
        {
          data: 'status',
          render: function (data) {
            return data === 1 ?
              `<span class="badge badge-green-light">Ativo</span>` :
              `<span class="badge badge-red-light">Inativo</span>`;
          }
        },
        { data: '' },
      ],
      columnDefs: [
        {
          targets: -1,
          render: function ( data, type, row, meta ) {
            console.log(row);
            return `
            <div class="d-flex gap-2 justify-content-end align-items-center">
              <a href="${row.show_route}" target="_blank" class="btn btn-main cms-btn">
                <svg width="20" height="20" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg"><g clip-path="url(#clip0)"><path d="M1.3335 16C1.3335 16 6.66683 5.33331 16.0002 5.33331C25.3335 5.33331 30.6668 16 30.6668 16C30.6668 16 25.3335 26.6666 16.0002 26.6666C6.66683 26.6666 1.3335 16 1.3335 16Z" stroke="#FFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M16 20C18.2091 20 20 18.2091 20 16C20 13.7909 18.2091 12 16 12C13.7909 12 12 13.7909 12 16C12 18.2091 13.7909 20 16 20Z" stroke="#FFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></g><defs><clipPath id="clip0"><rect width="32" height="32" fill="white"/></clipPath></defs></svg>
              </a>
              <a href="launchs/${row.id}/edit" class="btn btn-main cms-btn">
                <svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.0417 2.12501C12.2278 1.93897 12.4486 1.7914 12.6917 1.69071C12.9348 1.59003 13.1953 1.53821 13.4584 1.53821C13.7215 1.53821 13.982 1.59003 14.2251 1.69071C14.4682 1.7914 14.689 1.93897 14.8751 2.12501C15.0611 2.31105 15.2087 2.53191 15.3094 2.77498C15.4101 3.01805 15.4619 3.27858 15.4619 3.54168C15.4619 3.80478 15.4101 4.0653 15.3094 4.30837C15.2087 4.55144 15.0611 4.7723 14.8751 4.95834L5.31258 14.5208L1.41675 15.5833L2.47925 11.6875L12.0417 2.12501Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </a>
              <a href="#cmsDeleteConfirmation" class="btn btn-main cms-btn delete-modal-btn" data-route="launchs/${row.id}" data-name="Imóvel cód.: ${row.imovel.id} - ${row.title}">
                <svg width="16" height="16" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 3.5H1.91667H11.25" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.66699 3.50002V2.33335C3.66699 2.02393 3.78991 1.72719 4.0087 1.5084C4.22749 1.2896 4.52424 1.16669 4.83366 1.16669H7.16699C7.47641 1.16669 7.77316 1.2896 7.99195 1.5084C8.21074 1.72719 8.33366 2.02393 8.33366 2.33335V3.50002M10.0837 3.50002V11.6667C10.0837 11.9761 9.96074 12.2729 9.74195 12.4916C9.52316 12.7104 9.22641 12.8334 8.91699 12.8334H3.08366C2.77424 12.8334 2.47749 12.7104 2.2587 12.4916C2.03991 12.2729 1.91699 11.9761 1.91699 11.6667V3.50002H10.0837Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.83301 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.16699 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </a>
            </div>
            `;
          }
        },
      ],
      "order": [],
      dom: 'rt<"cms-table-bottom d-flex align-items-end justify-content-between" <"d-flex align-items-center"li>p><"clear">',
      language,
      fixedHeader: {
        header: true,
        footer: false
      },
      initComplete: function () {
        insertSearchBtn();
        itemsPerPageSelectpicker();
      },
      fnDrawCallback: function () {
        $('.delete-modal-btn').click(function (event) {
          showDeleteModal(event);
        });
      }
    });

    $('.search-btn').on('click', function() {
      cmsLaunchsTable.draw();
    });
  });
