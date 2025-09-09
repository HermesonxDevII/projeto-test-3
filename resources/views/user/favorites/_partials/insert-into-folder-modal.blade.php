<div class="modal fade" id="insertIntoFolderModal" tabindex="-1" aria-labelledby="insertIntoFolderModal" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header border-bottom-0">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <h2>Selecione uma pasta</h2>
        <h3>Organize seus imóveis por pastas</h3>

        <form
          class="d-flex flex-column flex-nowrap justify-content-between flex-fill m-0 form-ajax insert-into-folder-form"
        >
      
          <select
            class="selectpicker"
            data-width="100%"
            name="site_imovel_favorito_pasta_id"
            data-route="{{ route('user.favorite-folders.data') }}"
          >
          </select>

          <div class="d-flex flex-lg-row flex-column justify-content-lg-end gap-2">
            <button type="submit" class="btn btn-main order-1 order-lg-2 rounded-pill">Salvar</button>
          </div>
          
        </form>
      </div>
    </div>
  </div>
</div>