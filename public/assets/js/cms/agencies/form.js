// Agências - Departamentos - Início
$('#addDepartment').click(function(event) {
  event.preventDefault();

  let counter = $('.departmentItem').length;

  let departmentLayout = $(`
    <div class="row gy-4 departmentItem">
      <input type="hidden" name="agency_departments[${counter}][id]">
      <div class="col-lg-3">
        <label class="form-label">Departamento</label>
        <input type="text" class="form-control" name="agency_departments[${counter}][name]">
      </div>
      <div class="col-lg-3">
        <label class="form-label">Número</label>
        <input type="text" class="form-control phone" name="agency_departments[${counter}][phone]">
      </div>
      <div class="col-lg-4">
        <label class="form-label">Email</label>
        <div class="d-flex gap-3 align-items-center">
          <input type="email" class="form-control d-flex flex-1" name="agency_departments[${counter}][email]">
          <a class="btn btn-main cms-btn removeDepartment" href="#">
            <svg width="16" height="16" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 3.5H1.91667H11.25" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.66699 3.50002V2.33335C3.66699 2.02393 3.78991 1.72719 4.0087 1.5084C4.22749 1.2896 4.52424 1.16669 4.83366 1.16669H7.16699C7.47641 1.16669 7.77316 1.2896 7.99195 1.5084C8.21074 1.72719 8.33366 2.02393 8.33366 2.33335V3.50002M10.0837 3.50002V11.6667C10.0837 11.9761 9.96074 12.2729 9.74195 12.4916C9.52316 12.7104 9.22641 12.8334 8.91699 12.8334H3.08366C2.77424 12.8334 2.47749 12.7104 2.2587 12.4916C2.03991 12.2729 1.91699 11.9761 1.91699 11.6667V3.50002H10.0837Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.83301 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.16699 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </a>
        </div>
      </div>
    </div>`);

  $("#departmentsContent").append(departmentLayout);
  $('.phone').mask(phoneMask, spOptions);
  
  $('.removeDepartment').click(function(event) {
    event.preventDefault();

    if ($('.departmentItem').length > 1) {
      $(this).closest('.departmentItem').remove();
    }
  });
});

$('.removeDepartment').click(function(event) {
  event.preventDefault();
  
  if ($('.departmentItem').length > 1) {
    $(this).closest('.departmentItem').remove();
  }
});

// Agências - Departamentos - Fim

//  Horários - Ínicio
$('#addSchedule').click(function(event) {
  let counter = $('.scheduleItem').length;
  let scheduleLayout = $(`
    <div class="row scheduleItem gy-4">
      <input type="hidden" name="agency_schedules[${counter}][id]" value="">
        <div class="col-lg-3">
          <label class="form-label">Dias</label>
          <input type="text" class="form-control" name="agency_schedules[${counter}][days]" value="">
        </div>
        <div class="col-lg-3">
          <label class="form-label">Horário de abertura</label>
          <input type="text" class="form-control hora" name="agency_schedules[${counter}][opening]" value="">
        </div>
        <div class="col-lg-4">
          <label class="form-label">Horário de fechamento</label>
          <div class="d-flex gap-3 align-items-center">
            <div class="d-flex flex-column flex-1">
              <input type="text" class="form-control hora" name="agency_schedules[${counter}][closure]" value="">
            </div>
            <button type="button" class="btn btn-main cms-btn removeSchedule">
              <svg width="16" height="16" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 3.5H1.91667H11.25" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.66699 3.50002V2.33335C3.66699 2.02393 3.78991 1.72719 4.0087 1.5084C4.22749 1.2896 4.52424 1.16669 4.83366 1.16669H7.16699C7.47641 1.16669 7.77316 1.2896 7.99195 1.5084C8.21074 1.72719 8.33366 2.02393 8.33366 2.33335V3.50002M10.0837 3.50002V11.6667C10.0837 11.9761 9.96074 12.2729 9.74195 12.4916C9.52316 12.7104 9.22641 12.8334 8.91699 12.8334H3.08366C2.77424 12.8334 2.47749 12.7104 2.2587 12.4916C2.03991 12.2729 1.91699 11.9761 1.91699 11.6667V3.50002H10.0837Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.83301 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.16699 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </button>
          </div>
        </div>
      </div>
  `);
  $("#schedulesContent").append(scheduleLayout);
  $('.hora').mask('00:00');
})

$(document).on('click','.removeSchedule',function() {
  console.log($('.scheduleItem').length)
  if ($('.scheduleItem').length > 0) {
    $(this).closest('.scheduleItem').remove();
  }
});

$(document).ready(function(){
  $('.hora').mask('99:99');
})
// Horários - Fim
