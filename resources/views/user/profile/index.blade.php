@extends('layouts.logged')

@section('title', 'Perfil')

@section('content')

<h1 class="du-title-1">{{ $user->first_name }}, confirme suas informações</h1>

@if(session()->has('success'))
  <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

<section class="profile-form">

  <div class="du-form-card card">
    <form method="POST" action="{{ route('user.profile.update') }}">
      @csrf
      @method('PUT')

      <div class="card-body">
        
        <h2 class="du-form-card-title">Dados pessoais</h2>
        <div class="row g-lg-4 g-3">
          <div class="col-xl-4 col-md-6">
            <label for="fullname" class="form-label">Nome completo</label>
            <input
              type="text"
              name="name"
              value="{{ old('name', $user->name) }}"
              class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
              id="fullname"
              placeholder="Digite o nome"
            >
            <div class="invalid-feedback">{{ $errors->first('name') }}</div>
          </div>
          <div class="col-xl-4 col-md-6">
            <label for="user_email" class="form-label">Email</label>
            <input
              type="email"
              name="email"
              value="{{ old('email', $user->email) }}"
              class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
              id="user_email"
              placeholder="Digite o email"
            >
            <div class="invalid-feedback">{{ $errors->first('email') }}</div>
          </div>
        </div>

        <h2 class="du-form-card-title mt-5">Senha</h2>
        <div class="row g-lg-4 g-3">
          <div class="col-xl-4 col-lg-12 col-md-4">
            <label for="actual_password" class="form-label">Senha atual</label>
            <div class="input-group password-input-group {{ $errors->has('current_password') ? 'border border-danger' : '' }}">
              <input
                type="password"
                name="current_password"
                class="form-control"
                id="actual_password"
                placeholder="Digite a senha"
              >
              <span class="input-group-text">
                <a class="password-visibility" href="">
                  <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M11.7673 11.7667C11.5384 12.0123 11.2624 12.2093 10.9558 12.3459C10.6491 12.4826 10.3181 12.556 9.98239 12.562C9.64672 12.5679 9.31329 12.5061 9.00199 12.3804C8.6907 12.2547 8.40792 12.0675 8.17052 11.8301C7.93313 11.5927 7.74598 11.31 7.62024 10.9987C7.4945 10.6874 7.43276 10.3539 7.43868 10.0183C7.4446 9.68258 7.51807 9.35154 7.65471 9.04487C7.79135 8.73821 7.98836 8.46221 8.23398 8.23333M14.9507 14.95C13.5261 16.0358 11.7916 16.6374 10.0007 16.6667C4.16732 16.6667 0.833984 10 0.833984 10C1.87056 8.06825 3.30826 6.38051 5.05065 5.05L14.9507 14.95ZM8.25065 3.53333C8.82426 3.39907 9.41154 3.33195 10.0007 3.33333C15.834 3.33333 19.1673 10 19.1673 10C18.6615 10.9463 18.0582 11.8373 17.3673 12.6583L8.25065 3.53333Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M0.833984 0.833344L19.1673 19.1667" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
              </span>
            </div>
            <div class="invalid-feedback d-block">{{ $errors->first('current_password') }}</div>
          </div>
          <div class="col-xl-4 col-lg-12 col-md-4">
            <label for="new_password" class="form-label">Nova senha</label>
            <div class="input-group password-input-group {{ $errors->has('new_password') ? 'border border-danger' : '' }}">
              <input
                type="password"
                name="new_password"
                class="form-control"
                id="new_password"
                placeholder="Digite uma nova senha"
              >
              <span class="input-group-text">
                <a class="password-visibility" href="">
                  <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M11.7673 11.7667C11.5384 12.0123 11.2624 12.2093 10.9558 12.3459C10.6491 12.4826 10.3181 12.556 9.98239 12.562C9.64672 12.5679 9.31329 12.5061 9.00199 12.3804C8.6907 12.2547 8.40792 12.0675 8.17052 11.8301C7.93313 11.5927 7.74598 11.31 7.62024 10.9987C7.4945 10.6874 7.43276 10.3539 7.43868 10.0183C7.4446 9.68258 7.51807 9.35154 7.65471 9.04487C7.79135 8.73821 7.98836 8.46221 8.23398 8.23333M14.9507 14.95C13.5261 16.0358 11.7916 16.6374 10.0007 16.6667C4.16732 16.6667 0.833984 10 0.833984 10C1.87056 8.06825 3.30826 6.38051 5.05065 5.05L14.9507 14.95ZM8.25065 3.53333C8.82426 3.39907 9.41154 3.33195 10.0007 3.33333C15.834 3.33333 19.1673 10 19.1673 10C18.6615 10.9463 18.0582 11.8373 17.3673 12.6583L8.25065 3.53333Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M0.833984 0.833344L19.1673 19.1667" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
              </span>
            </div>
            <div class="invalid-feedback d-block">{{ $errors->first('new_password') }}</div>
          </div>
          <div class="col-xl-4 col-lg-12 col-md-4">
            <label for="confirm_new_password" class="form-label">Confirmar nova senha</label>
            <div class="input-group password-input-group">
              <input
                type="password"
                name="new_password_confirmation"
                class="form-control"
                id="confirm_new_password"
                placeholder="Digite novamente"
              >
              <span class="input-group-text">
                <a class="password-visibility" href="">
                  <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M11.7673 11.7667C11.5384 12.0123 11.2624 12.2093 10.9558 12.3459C10.6491 12.4826 10.3181 12.556 9.98239 12.562C9.64672 12.5679 9.31329 12.5061 9.00199 12.3804C8.6907 12.2547 8.40792 12.0675 8.17052 11.8301C7.93313 11.5927 7.74598 11.31 7.62024 10.9987C7.4945 10.6874 7.43276 10.3539 7.43868 10.0183C7.4446 9.68258 7.51807 9.35154 7.65471 9.04487C7.79135 8.73821 7.98836 8.46221 8.23398 8.23333M14.9507 14.95C13.5261 16.0358 11.7916 16.6374 10.0007 16.6667C4.16732 16.6667 0.833984 10 0.833984 10C1.87056 8.06825 3.30826 6.38051 5.05065 5.05L14.9507 14.95ZM8.25065 3.53333C8.82426 3.39907 9.41154 3.33195 10.0007 3.33333C15.834 3.33333 19.1673 10 19.1673 10C18.6615 10.9463 18.0582 11.8373 17.3673 12.6583L8.25065 3.53333Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M0.833984 0.833344L19.1673 19.1667" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
              </span>
            </div>
          </div>
        </div>

      </div>

      <div class="card-footer d-flex justify-content-lg-end gap-lg-2 gap-3">
        <!-- <a class="btn btn-white d-flex rounded-pill du-white-btn" href="#">Cancelar</a> -->
        <button type="submit" class="btn btn-main d-flex rounded-pill du-main-btn">Salvar</button>
      </div>

    </form>
  </div>

</section>

@endsection