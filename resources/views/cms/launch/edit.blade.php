@extends('layouts.cms')

@section('title', 'Editar Lançamentos')

@section('content')

<form action="{{ route('cms.launchs.update', $launch->id) }}"  id="launch-form" method="POST" enctype="multipart/form-data">
@csrf

@method('PUT')

    <div class="page-top d-flex flex-sm-row gap-sm-0 gap-3 flex-column justify-content-between align-items-center">
        <h1 class="du-title-1 mt-0">Editar Lançamento</h1>
            <div class="form-check launch-check form-switch form-switch-lg main-switch">
                <input class="form-check-input" type="checkbox" id="highlight-property" name="launch[status]"
                {{ isset($launch->status) && $launch->status==1 ? 'checked' : '' }}>
                Ativado
            </div>
        <input type="button" class="btn bg-main-dark rounded-pill du-main-btn text-white btn-submit" value="Salvar"/>
    </div>

    <section class="launchs">
        @include('cms.launch._partials.form')
    </section>
</form>

@endsection

@section('js')
<script src="{{ asset('assets/js/cms/launchs/create.js') }}"></script>
@endsection