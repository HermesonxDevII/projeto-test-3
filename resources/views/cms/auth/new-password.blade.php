@extends('layouts.cms-auth')
@section('content')
<div class="d-flex align-items-center justify-content-center mt-5">
    <div class="col-10 col-lg-4">
        <div class="form-area">
            @include('_partials.alerts')

            <form method="POST" action="{{ route('cms.password.update') }}" autocomplete="off">
                @csrf

                <input type="hidden" name="token" value="{{ $token }}">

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

                <div class="form-group mt-3">
                    <label class="custom-label" for="password">Senha</label>
                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}"
                    >
                    <div class="invalid-feedback">{{ $errors->first('password') }}</div>
                </div>

                <div class="form-group mt-3">
                    <label class="custom-label" for="password_confirmation">Confirmar senha</label>
                    <input
                        type="password"
                        name="password_confirmation"
                        id="password_confirmation"
                        class="form-control"
                    >
                </div>

                <button type="submit" class="btn main-button w-100">Resetar senha</button>

                <div class="w-100 text-center mt-3">
                    <a href="{{ route('cms.login.create') }}" class="custom-link-red">Voltar para o login</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection