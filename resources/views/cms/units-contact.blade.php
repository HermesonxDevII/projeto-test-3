@extends('layouts.cms')

@section('content')


<div class="page-top d-flex flex-sm-row gap-sm-0 gap-3 flex-column justify-content-between">
  <h1 class="du-title-1 mt-0">Contato unidades</h1>
  <a class="btn bg-main-dark rounded-pill du-main-btn text-white toggleFormContentBtn" href="#" data-target="#formUnitsContact" data-format="create" data-type="show">Adicionar novo</a>
</div>

<div class="add-edit-item" id="formUnitsContact">
  <div class="cms-white-card cms-register-card">
    <h1 class="add-edit-item-title visible-create">Adicionar novo</h1>
    <h1 class="add-edit-item-title visible-edit">Editar</h1>

    <div class="add-edit-item-card">
      <form action="" class="row g-4">
        <div class="col-lg-12">
          <label for="unit-contact-name" class="form-label">Unidade</label>
          <div class="row g-4">
            <div class="col-lg-8">
              <input type="text" class="form-control" id="unit-contact-name" placeholder="Nome da Unidade">
            </div>
            <div class="col-lg-4 d-flex align-items-center gap-lg-2">
              <div class="form-check form-switch form-switch-lg main-switch position-relative">
                <input class="form-check-input" type="checkbox" id="show-contact">
              </div>
              <label for="show-contact" class="form-label mb-0">Exibir contato</label>
            </div>
          </div>
        </div>

        <div class="col-lg-8">
          <label for="unit-contact-whatsapp" class="form-label">Whatsapp para contato</label>
          <input type="text" class="form-control" id="unit-contact-whatsapp" placeholder="(11) 9.9999-9999">
        </div> 
          
        <div class="col-12 d-flex flex-sm-row flex-column align-items-center justify-content-end gap-2 cms-btn-group">
          <a class="btn bt-white rounded-pill du-white-btn toggleFormContentBtn" href="#" data-target="#formUnitsContact" data-format="create" data-type="hide">Cancelar</a>
          <input type="submit" class="btn bg-main-dark rounded-pill du-main-btn text-white visible-create" value="Adicionar">
          <input type="submit" class="btn bg-main-dark rounded-pill du-main-btn text-white visible-edit" value="Salvar">
        </div>
      </form>
    </div>
  </div>
</div>

<section class="cms-properties">
  <div class="cms-white-card">
    <div class="table-responsive">
      <table id="units-contact-table" class="display cms-table">
        <thead>
          <tr>
            <th>Unidade</th>
            <th>Whatsapp</th>
            <th></th>
          </tr>
        </thead>
      </table>
    </div>
  </div>
</section>

@endsection