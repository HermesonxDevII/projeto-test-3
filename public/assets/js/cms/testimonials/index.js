$(document).ready(function() {
  let cmsTestimonialsRoute = $('#testimonials-table').data('route');

  $('#testimonials-table').DataTable({
    processing: true,
    serverSide: true,
    ajax: {
      url: cmsTestimonialsRoute
    },
    columns: [
      { data: 'name' },
      { 
        data: 'display_on_announce_page',
        render: function ( data, type, row, meta ) {
          if (row.display_on_home_page === 1 && row.display_on_announce_page === 1) {
            return 'Home, Anuncie Conosco';
          } else if (row.display_on_home_page === 1) {
            return 'Home';
          } else if (row.display_on_announce_page === 1) {
            return 'Anuncie Conosco';
          } else {
            return 'Nenhuma';
          }
        },
      },
      { data: '' },
    ],
    columnDefs: [
      {
        targets: -1,    
        render: function ( data, type, row, meta ) {
          return `
            <div class="d-flex gap-2 justify-content-end align-items-center">
              <a href="${row.edit_route}" class="btn btn-main cms-btn">
                <svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.0417 2.12501C12.2278 1.93897 12.4486 1.7914 12.6917 1.69071C12.9348 1.59003 13.1953 1.53821 13.4584 1.53821C13.7215 1.53821 13.982 1.59003 14.2251 1.69071C14.4682 1.7914 14.689 1.93897 14.8751 2.12501C15.0611 2.31105 15.2087 2.53191 15.3094 2.77498C15.4101 3.01805 15.4619 3.27858 15.4619 3.54168C15.4619 3.80478 15.4101 4.0653 15.3094 4.30837C15.2087 4.55144 15.0611 4.7723 14.8751 4.95834L5.31258 14.5208L1.41675 15.5833L2.47925 11.6875L12.0417 2.12501Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </a>
              <a href="#cmsDeleteConfirmation" class="btn btn-main cms-btn delete-modal-btn" data-route="${row.delete_route}" data-name="${row.name}">
                <svg width="16" height="16" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 3.5H1.91667H11.25" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.66699 3.50002V2.33335C3.66699 2.02393 3.78991 1.72719 4.0087 1.5084C4.22749 1.2896 4.52424 1.16669 4.83366 1.16669H7.16699C7.47641 1.16669 7.77316 1.2896 7.99195 1.5084C8.21074 1.72719 8.33366 2.02393 8.33366 2.33335V3.50002M10.0837 3.50002V11.6667C10.0837 11.9761 9.96074 12.2729 9.74195 12.4916C9.52316 12.7104 9.22641 12.8334 8.91699 12.8334H3.08366C2.77424 12.8334 2.47749 12.7104 2.2587 12.4916C2.03991 12.2729 1.91699 11.9761 1.91699 11.6667V3.50002H10.0837Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.83301 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.16699 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </a>
            </div>
          `;  
        },
      },
    ],
    dom: 'rt<"cms-table-bottom d-flex align-items-end justify-content-between" <"d-flex align-items-center"li>p><"clear">',
    buttons: [
      'copy', 'csv', 'excel', 'pdf', 'print'
    ],
    language,
    fixedHeader: {
      header: true,
      footer: false
    },
    initComplete: function () {
      itemsPerPageSelectpicker();
    },
    fnDrawCallback: function () {
      $('.delete-modal-btn').click(function (event) {
        showDeleteModal(event);     
      });
    }
  });

});