<!-- CMS - Delete Confirmation Modal -->
<div class="modal fade" id="cmsDeleteConfirmation" tabindex="-1" aria-labelledby="cmsDeleteConfirmation" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header border-bottom-0">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">
        <svg width="120" height="120" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M60 110C87.6142 110 110 87.6142 110 60C110 32.3858 87.6142 10 60 10C32.3858 10 10 32.3858 10 60C10 87.6142 32.3858 110 60 110Z" stroke="#CF2929" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M75 45L45 75" stroke="#CF2929" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M45 45L75 75" stroke="#CF2929" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>

        <h1>Você tem certeza que gostaria de apagar ”<span id="modalName" class="text-main"></span>” do CMS?</h1>

        <div class="d-flex gap-2 justify-content-center">
          <button type="button" class="btn btn-white rounded-pill du-white-btn" data-bs-dismiss="modal">Cancelar</button>

          <form class="m-0" action="" method="post">
            @method('DELETE')

            @csrf
            
            <button type="submit" class="btn bg-main-dark rounded-pill du-main-btn text-white">Excluir</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>