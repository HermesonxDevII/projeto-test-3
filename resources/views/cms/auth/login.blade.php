@extends('layouts.cms-auth')
@section('content')
<div class="d-flex align-items-center justify-content-center mt-5 w-100">
    <div class="col-10 col-lg-4">
        <div class="form-area">
            @include('_partials.alerts')

            @if($status)
                <div class="alert alert-info alert-dismissible fade show mb-4" role="alert">
                    {{ $status }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <form method="POST" action="{{ route('cms.login.store') }}" autocomplete="off">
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

                <div class="d-flex justify-content-between align-items-center mt-3">
                 
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" name="remember" type="checkbox" id="remember">
                        <label class="form-check-label" for="remember">Lembrar</label>
                    </div>
                
                
                    <div class="w-100 text-end">
                        <a href="{{ route('cms.password.request') }}" class="custom-link-red">Esqueci a senha</a>
                    </div>
                
                </div>

                <button type="submit" class="btn main-button w-100">Entrar</button>
            </form>
        </div>
    </div>
</div>
@endsection