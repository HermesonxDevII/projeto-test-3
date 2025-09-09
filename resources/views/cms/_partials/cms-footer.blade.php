
          </div>
        </div>
      </div>
    </div>

  </main>
  
  <footer class="cms-footer">
    <div class="container">
      <div class="d-flex flex-lg-row flex-column justify-content-lg-between align-items-center px-sm-0 px-3">
        <img src="{{ asset('assets/img/mirantte_logo_white.png') }}" alt="Logo da Mirantte" class="mirantte-logo-footer mx-lg-0 mx-auto">
        <a class="footer_smartlead_link" href="https://www.smartlead.com.br" target="_blank" rel="noopener noreferrer">
          Desenvolvido por Smartlead
        </a>
      </div>
    </div>
  </footer>

  @include('_partials.modals')

  <script src="{{ asset('/assets/plugins/bootstrap/popper.min.js') }}"></script>
  <script src="{{ asset('/assets/plugins/bootstrap/bootstrap.min.js') }}"></script>

  <script src="{{ asset('/assets/plugins/jquery/jquery-3.6.0.min.js') }}"></script>
  <script src="{{ asset('/assets/plugins/bootstrap-select/bootstrap-select.min.js') }}"></script>
  <script src="{{ asset('/assets/plugins/slick/slick.min.js') }}"></script>
  <script src="{{ asset('/assets/plugins/list-js/list.min.js') }}"></script>
  <script src="{{ asset('/assets/plugins/typeahead/typeahead.bundle.js') }}"></script>
  <script src="{{ asset('/assets/plugins/bootstrap-tokenfield/bootstrap-tokenfield.min.js') }}"></script>
  <script src="{{ asset('/assets/plugins/bootstrap-datepicker/bootstrap-datepicker.min.js') }}"></script>
  <script src="{{ asset('/assets/plugins/bootstrap-datepicker/bootstrap-datepicker.pt-BR.min.js') }}"></script>
  <script src="{{ asset('assets/plugins/jquery-mask/jquery.mask.min.js') }}"></script>
  <script src="{{ asset('assets/plugins/sweetalert/sweetalert.js') }}"></script>
  <script src="{{ asset('assets/js/global.js') }}"></script>

  <script src="{{ asset('/assets/js/slick-slider.js') }}"></script>
  <script src="{{ asset('/assets/js/property-gallery.js') }}"></script>
  
  <script src="{{ asset('/assets/js/typeahead-input.js') }}"></script>
  <script src="{{ asset('/assets/js/map.js') }}"></script>
  <script src="{{ asset('/assets/js/modals.js') }}"></script>
  
  <script src="{{ asset('/assets/plugins/datatables/datatables.min.js') }}"></script>
  <script src="{{ asset('/assets/js/tables.js') }}"></script>

  <script src="{{ asset('/assets/js/main.js') }}"></script>
  <script src="{{ asset('/assets/js/cms/main.js') }}"></script>
  
  <!-- <script src="./assets/js/properties-list.js"></script> -->
  
  <script>
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
      return new bootstrap.Tooltip(tooltipTriggerEl)
    })
  </script>

  <script>
    $(document).ready(function(){
      if( /Android|webOS|iPhone|iPad|iPod|BlackBerry/i.test(navigator.userAgent) ) {
        $('.selectpicker:not(.no-mobile-style)').selectpicker('mobile');
        $('.selectpicker.no-mobile-style').selectpicker();
      } else {
        $('.selectpicker').selectpicker();
      }      
    });

    $('.selectpicker').on('changed.bs.select', function (e, clickedIndex, isSelected, previousValue) {
      $(this).find('option:selected').val();
      $(this).selectpicker('refresh');
    });
  </script>

  <script>
    $('#mapa-box-mobile-nav').on('changed.bs.select', function (e, clickedIndex, isSelected, previousValue) {
      let tabId = e.target.value;

      let someTabTriggerEl = document.querySelector(tabId);
      let tab = new bootstrap.Tab(someTabTriggerEl);

      tab.show()
    });
  </script>

  <script>
    $('.datepicker').datepicker({
      format: 'dd/mm/yyyy',                
      language: 'pt-BR'
    });
    $('#visit_datepicker').on('changeDate', function() {
      $('#my_hidden_input').val(
          $('#visit_datepicker').datepicker('getFormattedDate')
      );
    });
  </script>
  
  @yield('js')

</body>
</html>