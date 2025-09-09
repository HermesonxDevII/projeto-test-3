@extends('layouts.cms')

@section('content')


<div class="page-top d-flex flex-sm-row gap-sm-0 gap-3 flex-column justify-content-between">
  <h1 class="du-title-1 mt-0">Usuários CMS</h1>
  <a class="btn bg-main-dark rounded-pill du-main-btn text-white" href="/cms/usuarios/create">Adicionar novo</a>
</div>


<section class="cms-properties">
  <div class="cms-white-card">
    <div class="table-responsive">
      <table id="cms-users-table" class="display cms-table">
        <thead>
          <tr>
            <th>Data</th>
            <th>Nome</th>
            <th>e-mail</th>
            <th></th>
          </tr>
        </thead>
      </table>
    </div>
  </div>
</section>

@endsection