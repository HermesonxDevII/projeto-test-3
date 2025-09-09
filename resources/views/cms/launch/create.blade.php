@extends('layouts.cms')

@section('title', 'Lançamentos')

@section('content')

<form action="{{ route('cms.launchs.store') }}" method="POST" id="launch-form" enctype="multipart/form-data">
  @csrf

    <div class="page-top d-flex flex-sm-row gap-sm-0 gap-2 flex-column justify-content-between align-items-center">
        <h1 class="du-title-1 mt-0">Novo lançamento</h1>
            <div class="form-check launch-check form-switch form-switch-lg main-switch">
                <input class="form-check-input" type="checkbox" id="highlight-property" name="launch[status]"
                {{ isset($launch->status) ? 'checked' : '' }} >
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
