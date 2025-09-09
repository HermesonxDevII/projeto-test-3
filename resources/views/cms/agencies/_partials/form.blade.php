<div class="row pb-4 gy-4">
  <div class="col-lg-6">
    <label for="branch-title" class="form-label">Título</label>
    <input
      type="text"
      name="agency[name]"
      @class([
        'form-control',
        'is-invalid' => $errors->has('agency.name')
      ])
      id="branch-title"
      value="{{ old('agency.name') ?? $agency->name ?? '' }}"
    >
    <div class="invalid-feedback">{{ $errors->first('agency.name') }}</div>
  </div>
  <div class="col-lg-3">
    <label for="agency-crm-id" class="form-label">ID da Agência no CRM</label>
    <input
      type="text"
      name="agency[agency_crm_id]"
      @class([
        'form-control',
        'is-invalid' => $errors->has('agency.agency_crm_id')
      ])
      id="agency-crm-id"
      value="{{ old('agency.agency_crm_id') ?? $agency->agency_crm_id ?? '' }}"
    >
    <div class="invalid-feedback">{{ $errors->first('agency.agency_crm_id') }}</div>
  </div>


  <span class="hr-lighter-90 my-4"></span>
  
  <div class="col-lg-5">
    <label class="form-label">Foto</label>
      
    <div class="img-upload-preview-group flex-wrap">
      <div class="img-upload-preview">
        @if (isset($agency->photo))
          <img src="{{ url('storage/'.$agency->photo) }}" alt="">        
        @endif
      </div>

      <div class="flex-1 flex-column">
        <label for="branch-img-input" id="branch-img-label" class="form-control form-control-lg btn-file-input {{ $errors->has('agency.photo') ? 'is-invalid' : '' }}"></label>

        <input
          type="file"
          name="agency[photo]"
          @class([
            'file-input',
            'img-upload-input',
            'is-invalid' => $errors->has('agency.photo')
          ])
          id="branch-img-input"
          value="{{ old('agency.photo') ?? $agency->photo ?? '' }}"
        >
        <div class="invalid-feedback">{{ $errors->first('agency.photo') }}</div>
      </div>
      
    </div>
  </div>
  <div class="col-lg-6">
    <label for="branch-address" class="form-label">Endereço</label>
    <input
      type="text"
      name="agency[address]"
      @class([
        'form-control',
        'is-invalid' => $errors->has('agency.address')
      ])
      id="branch-address"
      value="{{ old('agency.address') ?? $agency->address ?? '' }}"
    >
    <div class="invalid-feedback">{{ $errors->first('agency.address') }}</div>
  </div>

  <span class="hr-lighter-90 my-4"></span>

  <h3 class="cms-accordion-title-1 mb-4">Contato principal</h3>

  <div class="col-lg-3">
    <label for="agency-whatsapp" class="form-label">Whatsapp</label>
    <input
      type="tel"
      name="agency[whatsapp]"
      @class([
        'form-control',
        'phone',
        'is-invalid' => $errors->has('agency.whatsapp')
      ])
      id="agency-whatsapp"
      value="{{ old('agency.whatsapp') ?? $agency->whatsapp ?? '' }}"
    >
    <div class="invalid-feedback">{{ $errors->first('agency.whatsapp') }}</div>
  </div>
  <div class="col-lg-6">
    <label for="agency-email" class="form-label">Email</label>
    <input
      type="email"
      name="agency[email]"
      @class([
        'form-control',
        'is-invalid' => $errors->has('agency.email')
      ])
      id="agency-email"
      value="{{ old('agency.email') ?? $agency->email ?? '' }}"
    >
    <div class="invalid-feedback">{{ $errors->first('agency.email') }}</div>
  </div>

  <span class="hr-lighter-90 mt-4 mb-0"></span>

  <div class="d-flex justify-content-between align-items-center mt-4 flex-wrap">
    <h3 class="cms-accordion-title-1">Departamentos</h3>
    <a href="#" class="btn btn-gray rounded-pill du-main-btn" id="addDepartment">+ opções</a>
  </div>

  <div class="d-flex flex-column gap-4" id="departmentsContent">
    @forelse (old('agency_departments', $agencyDepartments) as $index => $agencyDepartment)

      <div class="row departmentItem gy-4">
        <input type="hidden" name="agency_departments[{{$index}}][id]" value="{{ $agencyDepartment['id'] ?? null }}">

        <div class="col-lg-3">
          <label class="form-label">Departamento</label>
          <input
            type="text"
            @class([
              'form-control',
              'is-invalid' => $errors->has("agency_departments.$index.name")
            ])
            name="agency_departments[{{$index}}][name]"
            value="{{ $agencyDepartment['name'] }}"
          >
          <div class="invalid-feedback">{{ $errors->first("agency_departments.$index.name") }}</div>
        </div>
        <div class="col-lg-3">
          <label class="form-label">Número</label>
          <input
            type="text"
            @class([
              'form-control',
              'phone',
              'is-invalid' => $errors->has("agency_departments.$index.phone")
            ])
            name="agency_departments[{{$index}}][phone]"
            value="{{ $agencyDepartment['phone'] }}"
          >
          <div class="invalid-feedback">{{ $errors->first("agency_departments.$index.phone") }}</div>
        </div>
        <div class="col-lg-4">
          <label class="form-label">Email</label>
          <div class="d-flex gap-3 align-items-center">
            <div class="d-flex flex-column flex-1">
              <input
                type="email"
                @class([
                  'form-control',
                  'd-flex',
                  'flex-1',
                  'is-invalid' => $errors->has("agency_departments.$index.email")
                ])
                name="agency_departments[{{$index}}][email]"
                value="{{ $agencyDepartment['email'] }}"
              >
              <div class="invalid-feedback">{{ $errors->first("agency_departments.$index.email") }}</div>
            </div>
            <a class="btn btn-main cms-btn removeDepartment" href="#">
              <svg width="16" height="16" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 3.5H1.91667H11.25" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.66699 3.50002V2.33335C3.66699 2.02393 3.78991 1.72719 4.0087 1.5084C4.22749 1.2896 4.52424 1.16669 4.83366 1.16669H7.16699C7.47641 1.16669 7.77316 1.2896 7.99195 1.5084C8.21074 1.72719 8.33366 2.02393 8.33366 2.33335V3.50002M10.0837 3.50002V11.6667C10.0837 11.9761 9.96074 12.2729 9.74195 12.4916C9.52316 12.7104 9.22641 12.8334 8.91699 12.8334H3.08366C2.77424 12.8334 2.47749 12.7104 2.2587 12.4916C2.03991 12.2729 1.91699 11.9761 1.91699 11.6667V3.50002H10.0837Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.83301 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.16699 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
          </div>
        </div>
      </div>
    @empty
      <div class="row departmentItem gy-4">
        <div class="col-lg-3">
          <label class="form-label">Departamento</label>
          <input
            type="text"
            @class([
              'form-control',
              'is-invalid' => $errors->has('agency_departments.0.name')
            ])
            name="agency_departments[0][name]"
            value="{{ old('agency_departments.0.name') ?? '' }}"
          >
          <div class="invalid-feedback">{{ $errors->first('agency_departments.0.name') }}</div>
        </div>
        <div class="col-lg-3">
          <label class="form-label">Número</label>
          <input
            type="text"
            @class([
              'form-control',
              'phone',
              'is-invalid' => $errors->has('agency_departments.0.phone')
            ])
            name="agency_departments[0][phone]"
            value="{{ old('agency_departments.0.phone') ?? '' }}"
          >
          <div class="invalid-feedback">{{ $errors->first('agency_departments.0.phone') }}</div>
        </div>
        <div class="col-lg-4">
          <label class="form-label">Email</label>
          <div class="d-flex gap-3 align-items-center">
            <div class="d-flex flex-column flex-1">
              <input
                type="email"
                @class([
                  'form-control',
                  'd-flex',
                  'flex-1',
                  'is-invalid' => $errors->has('agency_departments.0.email')
                ])
                name="agency_departments[0][email]"
                value="{{ old('agency_departments.0.phone') ?? '' }}"
              >
              <div class="invalid-feedback">{{ $errors->first('agency_departments.0.email') }}</div>
            </div>
            <a class="btn btn-main cms-btn removeDepartment" href="#">
              <svg width="16" height="16" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 3.5H1.91667H11.25" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.66699 3.50002V2.33335C3.66699 2.02393 3.78991 1.72719 4.0087 1.5084C4.22749 1.2896 4.52424 1.16669 4.83366 1.16669H7.16699C7.47641 1.16669 7.77316 1.2896 7.99195 1.5084C8.21074 1.72719 8.33366 2.02393 8.33366 2.33335V3.50002M10.0837 3.50002V11.6667C10.0837 11.9761 9.96074 12.2729 9.74195 12.4916C9.52316 12.7104 9.22641 12.8334 8.91699 12.8334H3.08366C2.77424 12.8334 2.47749 12.7104 2.2587 12.4916C2.03991 12.2729 1.91699 11.9761 1.91699 11.6667V3.50002H10.0837Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.83301 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.16699 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
          </div>
        </div>
      </div>
    @endforelse


    <!-- <div class="row">
      <div class="col-lg-3">
        <label class="form-label">Departamento</label>
        <input type="text" class="form-control">
      </div>
      <div class="col-lg-3">
        <label class="form-label">Número</label>
        <input type="text" class="form-control">
      </div>
      <div class="col-lg-4">
        <label class="form-label">Email</label>
        <div class="d-flex gap-3 align-items-center">
          <input type="email" class="form-control d-flex flex-1">
          <a class="btn btn-main cms-btn" data-bs-toggle="modal" href="#cmsDeleteConfirmation" role="button">
            <svg width="16" height="16" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 3.5H1.91667H11.25" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.66699 3.50002V2.33335C3.66699 2.02393 3.78991 1.72719 4.0087 1.5084C4.22749 1.2896 4.52424 1.16669 4.83366 1.16669H7.16699C7.47641 1.16669 7.77316 1.2896 7.99195 1.5084C8.21074 1.72719 8.33366 2.02393 8.33366 2.33335V3.50002M10.0837 3.50002V11.6667C10.0837 11.9761 9.96074 12.2729 9.74195 12.4916C9.52316 12.7104 9.22641 12.8334 8.91699 12.8334H3.08366C2.77424 12.8334 2.47749 12.7104 2.2587 12.4916C2.03991 12.2729 1.91699 11.9761 1.91699 11.6667V3.50002H10.0837Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.83301 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.16699 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </a>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-lg-3">
        <label class="form-label">Departamento</label>
        <input type="text" class="form-control">
      </div>
      <div class="col-lg-3">
        <label class="form-label">Número</label>
        <input type="text" class="form-control">
      </div>
      <div class="col-lg-4">
        <label class="form-label">Email</label>
        <div class="d-flex gap-3 align-items-center">
          <input type="email" class="form-control d-flex flex-1">
          <a data-bs-toggle="modal" href="#cmsDeleteConfirmation" role="button" class="btn btn-main cms-btn">
            <svg width="16" height="16" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 3.5H1.91667H11.25" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.66699 3.50002V2.33335C3.66699 2.02393 3.78991 1.72719 4.0087 1.5084C4.22749 1.2896 4.52424 1.16669 4.83366 1.16669H7.16699C7.47641 1.16669 7.77316 1.2896 7.99195 1.5084C8.21074 1.72719 8.33366 2.02393 8.33366 2.33335V3.50002M10.0837 3.50002V11.6667C10.0837 11.9761 9.96074 12.2729 9.74195 12.4916C9.52316 12.7104 9.22641 12.8334 8.91699 12.8334H3.08366C2.77424 12.8334 2.47749 12.7104 2.2587 12.4916C2.03991 12.2729 1.91699 11.9761 1.91699 11.6667V3.50002H10.0837Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.83301 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.16699 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </a>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-lg-3">
        <label class="form-label">Departamento</label>
        <input type="text" class="form-control">
      </div>
      <div class="col-lg-3">
        <label class="form-label">Número</label>
        <input type="text" class="form-control">
      </div>
      <div class="col-lg-4">
        <label class="form-label">Email</label>
        <div class="d-flex gap-3 align-items-center">
          <input type="email" class="form-control d-flex flex-1">
          <a data-bs-toggle="modal" href="#cmsDeleteConfirmation" role="button" class="btn btn-main cms-btn">
            <svg width="16" height="16" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 3.5H1.91667H11.25" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.66699 3.50002V2.33335C3.66699 2.02393 3.78991 1.72719 4.0087 1.5084C4.22749 1.2896 4.52424 1.16669 4.83366 1.16669H7.16699C7.47641 1.16669 7.77316 1.2896 7.99195 1.5084C8.21074 1.72719 8.33366 2.02393 8.33366 2.33335V3.50002M10.0837 3.50002V11.6667C10.0837 11.9761 9.96074 12.2729 9.74195 12.4916C9.52316 12.7104 9.22641 12.8334 8.91699 12.8334H3.08366C2.77424 12.8334 2.47749 12.7104 2.2587 12.4916C2.03991 12.2729 1.91699 11.9761 1.91699 11.6667V3.50002H10.0837Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.83301 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.16699 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </a>
        </div>
      </div>
    </div> -->
  </div>

  <div class="d-flex justify-content-between align-items-center mt-5 flex-wrap">
    <h3 class="cms-accordion-title-1">Horários</h3>
    <button type="button" class="btn btn-gray rounded-pill du-main-btn" id="addSchedule">+ opções</button>
  </div>

  <div class="d-flex flex-column gap-4" id="schedulesContent">
    @forelse (old('agency_schedules', $agencySchedules) as $index => $agencySchedules)

      <div class="row scheduleItem gy-4">
        <input type="hidden" name="agency_schedules[{{$index}}][id]" value="{{ $agencySchedules['id'] ?? null }}">

        <div class="col-lg-3">
          <label class="form-label">Dias</label>
          <input
            type="text"
            @class([
              'form-control',
              'is-invalid' => $errors->has("agency_schedules.$index.days")
            ])
            name="agency_schedules[{{$index}}][days]"
            value="{{ $agencySchedules['days'] }}"
          >
          <div class="invalid-feedback">{{ $errors->first("agency_schedules.$index.days") }}</div>
        </div>
        <div class="col-lg-3">
          <label class="form-label">Horário de abertura</label>
          <input
            type="text"
            @class([
              'form-control',
              'hora',
              'is-invalid' => $errors->has("agency_schedules.$index.opening")
            ])
            name="agency_schedules[{{$index}}][opening]"
            value="{{ $agencySchedules['opening'] }}"
          >
          <div class="invalid-feedback">{{ $errors->first("agency_schedules.$index.opening") }}</div>
        </div>
        <div class="col-lg-4">
          <label class="form-label">Horário de fechamento</label>
          <div class="d-flex gap-3 align-items-center">
            <div class="d-flex flex-column flex-1">
              <input
                type="text"
                @class([
                  'form-control',
                  'd-flex',
                  'flex-1',
                  'hora',
                  'is-invalid' => $errors->has("agency_schedules.$index.closure")
                ])
                name="agency_schedules[{{$index}}][closure]"
                value="{{ $agencySchedules['closure'] }}"
              >
              <div class="invalid-feedback">{{ $errors->first("agency_schedules.$index.closure") }}</div>
            </div>
            <button type="button" class="btn btn-main cms-btn removeSchedule">
              <svg width="16" height="16" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 3.5H1.91667H11.25" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.66699 3.50002V2.33335C3.66699 2.02393 3.78991 1.72719 4.0087 1.5084C4.22749 1.2896 4.52424 1.16669 4.83366 1.16669H7.16699C7.47641 1.16669 7.77316 1.2896 7.99195 1.5084C8.21074 1.72719 8.33366 2.02393 8.33366 2.33335V3.50002M10.0837 3.50002V11.6667C10.0837 11.9761 9.96074 12.2729 9.74195 12.4916C9.52316 12.7104 9.22641 12.8334 8.91699 12.8334H3.08366C2.77424 12.8334 2.47749 12.7104 2.2587 12.4916C2.03991 12.2729 1.91699 11.9761 1.91699 11.6667V3.50002H10.0837Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.83301 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.16699 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </button>
          </div>
        </div>
      </div>
    @empty
    @endforelse
  </div>

</div>

@section('js')
  <script src="{{ asset('/assets/js/cms/agencies/form.js') }}"></script>
@endsection
