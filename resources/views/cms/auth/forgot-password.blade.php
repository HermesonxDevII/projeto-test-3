@extends('layouts.cms-auth')
@section('content')
<div class="d-flex align-items-center justify-content-center mt-5">
    <div class="col-10 col-lg-4">
        <div class="form-area">
            @include('_partials.alerts')

            @if($status)
                <div class="alert alert-info alert-dismissible fade show mb-4" role="alert">
                    {{ $status }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <form method="POST" action="{{ route('cms.password.email') }}">
                @csrf
                <div class="form-group">
                    <label class="custom-label" for="email">E-mail</label>
                    <input
                        type="email"
                        name="email"
                        id="email"
                        value="{{ old('email') }}"
                        class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                    >
                    <div class="invalid-feedback">{{ $errors->first('email') }}</div>
                </div>

                <button type="submit" class="btn main-button w-100">Enviar link de recuperação por e-mail</button>

                <div class="w-100 text-center mt-3">
                    <a href="{{ route('cms.login.create') }}" class="custom-link-red">Voltar para o login</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection