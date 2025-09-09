<div class="row g-4">
  <div class="col-lg-12">
    <label for="testimonial-author" class="form-label">Nome</label>
    <div class="row g-4">
      <div class="col-lg-9">
        <input type="text" name="name" class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}" id="testimonial-author" placeholder="Insira o nome" value="{{ old('name') ?? $testimonial->name ?? '' }}">
        <div class="invalid-feedback">{{ $errors->first('name') }}</div>
      </div>
      <div class="col-lg-3">
        <label class="form-label">Exibição</label>
        <div>
          @php
            $display_on_home_page = old('display_on_home_page') 
              ? (old('display_on_home_page') ? 'checked' : '')
              : (isset($testimonial->display_on_home_page) 
                ? ($testimonial->display_on_home_page ? 'checked' : '') : '');
            
            $display_on_announce_page = old('display_on_announce_page') 
              ? (old('display_on_announce_page') ? 'checked' : '')
              : (isset($testimonial->display_on_announce_page) 
                ? ($testimonial->display_on_announce_page ? 'checked' : '') : '');
          @endphp

          <div class="form-check form-check-inline">
            <input class="form-check-input" name="display_on_home_page" type="checkbox" id="testimonial-home-page" value="1" {{ $display_on_home_page }}>
            <label class="form-check-label" for="testimonial-home-page">Home</label>
          </div>
          <div class="form-check form-check-inline">
            <input class="form-check-input" name="display_on_announce_page" type="checkbox" id="testimonial-announce-page" value="1" {{ $display_on_announce_page }}>
            <label class="form-check-label" for="testimonial-announce-page">Anuncie</label>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-lg-12">
    <label for="testimonial-description" class="form-label">Depoimento</label>
    <textarea class="form-control cms-textarea {{ $errors->has('testimonial') ? 'is-invalid' : '' }}" name="testimonial" id="testimonial-description" placeholder="Insira o depoimento do cliente...">{{ old('testimonial') ?? $testimonial->testimonial ?? '' }}</textarea>
    <div class="invalid-feedback">{{ $errors->first('testimonial') }}</div>
  </div> 
    
  <div class="col-12 d-flex flex-sm-row flex-column align-items-center justify-content-end gap-2 cms-btn-group">
    <a class="btn bt-white rounded-pill du-white-btn" href="{{ route('cms.testimonials.index') }}">Cancelar</a>
    <input type="submit" class="btn bg-main-dark rounded-pill du-main-btn text-white" value="Salvar">
  </div>
</div>
      