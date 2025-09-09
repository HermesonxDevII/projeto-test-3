<div class="row g-4">
  <div class="col-lg-12">
    <label for="newsletter-email" class="form-label">E-mail</label>
    <div class="row">
      <div class="col-lg-7 pe-lg-0">
        <input
          type="email"
          name="email"
          value="{{ old('email') ?? $newsletter->email ?? '' }}"
          @class([
            'form-control',
            'is-invalid' => $errors->has('email')
          ])
          id="newsletter-email"
          required
        >
        <div class="invalid-feedback">{{ $errors->first('email') }}</div>
      </div>
      <div class="col-lg-5 d-flex flex-sm-row flex-column align-items-center justify-content-end gap-2 mt-lg-0 mt-3">
        <a class="btn bt-white rounded-pill du-white-btn" href="{{ route('cms.newsletters.index') }}">Cancelar</a>
        <input type="submit" class="btn bg-main-dark rounded-pill du-main-btn text-white" value="Salvar">
      </div>
    </div>    
  </div>
</div>
      