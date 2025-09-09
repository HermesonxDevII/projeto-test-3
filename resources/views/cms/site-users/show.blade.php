@extends('layouts.cms')

@section('title', $user->name)

@section('content')

<div class="page-top d-flex flex-sm-row gap-sm-0 gap-3 flex-column justify-content-between">
  <h1 class="du-title-1 mt-0">{{ $user->name }}</h1>
  <a class="btn bg-main-dark rounded-pill du-main-btn text-white" href="{{ route('cms.site-users.edit', $user->id) }}">Editar dados</a>
</div>

<section class="du-notifications">
  <h2 class="du-title-2">Avisos</h2>

  <div class="row du-notification-group">
    <div class="col-lg-6">
      <div class="du-notification-card main-notification">
        <div class="d-flex justify-content-between align-items-center">
          <div class="d-flex gap-2 align-items-center">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="12" cy="12" r="12" fill="white"/><path d="M15.1443 9.90479C15.1443 9.07125 14.8131 8.27185 14.2237 7.68245C13.6343 7.09305 12.8349 6.76193 12.0014 6.76193C11.1679 6.76193 10.3685 7.09305 9.77906 7.68245C9.18966 8.27185 8.85854 9.07125 8.85854 9.90479C8.85854 13.5715 7.28711 14.6191 7.28711 14.6191H16.7157C16.7157 14.6191 15.1443 13.5715 15.1443 9.90479Z" stroke="black" stroke-linecap="round" stroke-linejoin="round"/><path d="M12.9061 16.7143C12.814 16.873 12.6819 17.0048 12.5228 17.0964C12.3638 17.188 12.1835 17.2362 11.9999 17.2362C11.8164 17.2362 11.6361 17.188 11.4771 17.0964C11.318 17.0048 11.1858 16.873 11.0938 16.7143" stroke="black" stroke-linecap="round" stroke-linejoin="round"/></svg>
            <h5>Apê na Vila Guilherme</h5>
          </div>
          <div class="d-flex gap-2 align-items-center">
            <a href="/du/avisos">
              <span class="badge rounded-circle favorite-tag">
                <svg width="14" height="14" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.0417 2.12501C12.2278 1.93897 12.4486 1.7914 12.6917 1.69071C12.9348 1.59003 13.1953 1.53821 13.4584 1.53821C13.7215 1.53821 13.982 1.59003 14.2251 1.69071C14.4682 1.7914 14.689 1.93897 14.8751 2.12501C15.0611 2.31105 15.2087 2.53191 15.3094 2.77498C15.4101 3.01805 15.4619 3.27858 15.4619 3.54168C15.4619 3.80478 15.4101 4.0653 15.3094 4.30837C15.2087 4.55144 15.0611 4.7723 14.8751 4.95834L5.31258 14.5208L1.41675 15.5833L2.47925 11.6875L12.0417 2.12501Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </span>
            </a>
            <a data-bs-toggle="modal" href="#notificationDeleteModal" role="button">
              <span class="badge rounded-circle trash-tag">
                <svg width="14" height="14" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 3.5H1.91667H11.25" stroke="currentColor" stroke-width="1.1" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.66699 3.50002V2.33335C3.66699 2.02393 3.78991 1.72719 4.0087 1.5084C4.22749 1.2896 4.52424 1.16669 4.83366 1.16669H7.16699C7.47641 1.16669 7.77316 1.2896 7.99195 1.5084C8.21074 1.72719 8.33366 2.02393 8.33366 2.33335V3.50002M10.0837 3.50002V11.6667C10.0837 11.9761 9.96074 12.2729 9.74195 12.4916C9.52316 12.7104 9.22641 12.8334 8.91699 12.8334H3.08366C2.77424 12.8334 2.47749 12.7104 2.2587 12.4916C2.03991 12.2729 1.91699 11.9761 1.91699 11.6667V3.50002H10.0837Z" stroke="currentColor" stroke-width="1.1" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.83301 6.41669V9.91669" stroke="currentColor" stroke-width="1.1" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.16699 6.41669V9.91669" stroke="currentColor" stroke-width="1.1" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </span>
            </a>
          </div>
        </div>
        <p>Alugar um apartamento em Vila Guilherme, de R$2500 até R$3500 incluso condomínio + IPTU com 3 quartos e 2 vagas, próximos à escola, farmácia e mercado.</p>
      </div>
    </div>
  </div>
</section>

<div class="cms-users-folders-content">

  <section class="cms-users-folders-item">

    <h2 class="du-title-2 mb-4">Nome da pasta</h2>

    <div class="grid-slider slider-reloader d-lg-block d-none" id="contact-sent-gridSlider">
      <div class="px-3">
        <div class="card imovel-card">
          
          <div class="imovel-card-img-group">
            <div class="imovel-card-slider slider-reloader">
              <div class="imovel-img">
                <img src="{{ asset('assets/img/house1.png') }}" class="card-img-top" alt="...">
              </div>
              <div class="imovel-img">
                <img src="{{ asset('assets/img/house1-inner.jfif') }}" class="card-img-top" alt="...">
              </div>
            </div>
            <a href="#" target="_blank" rel="noopener noreferrer">
              <span class="badge rounded-pill virtual-tour-tag">
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.06299 7.06787H8.84159V8.84647" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M2.43848 8.4907H4.21708V6.7121" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M8.84176 7.21011C8.59276 7.49469 8.34375 7.77926 8.05918 8.06384C5.56913 10.5539 2.61665 11.6922 1.47834 10.5539C0.340039 9.41558 1.44277 6.4631 3.96839 3.97305C6.49401 1.48301 9.41091 0.344704 10.5492 1.48301C11.0472 1.98102 11.1184 2.7636 10.8338 3.72405" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.21716 8.31348C4.11045 8.24233 4.0393 8.13562 3.93259 8.0289C1.44254 5.53886 0.304238 2.58638 1.44254 1.44807C2.58085 0.309766 5.53333 1.4125 8.02337 3.93812C10.5134 6.46373 11.6517 9.38064 10.5134 10.5189C9.90869 11.1237 8.80596 11.0881 7.52537 10.5545" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Visita virtual
              </span>
            </a>
            <a data-bs-toggle="modal" href="#propertyDeleteModal" role="button">
              <span class="badge rounded-circle trash-tag">
                <svg width="14" height="14" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 3.5H1.91667H11.25" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.66699 3.50002V2.33335C3.66699 2.02393 3.78991 1.72719 4.0087 1.5084C4.22749 1.2896 4.52424 1.16669 4.83366 1.16669H7.16699C7.47641 1.16669 7.77316 1.2896 7.99195 1.5084C8.21074 1.72719 8.33366 2.02393 8.33366 2.33335V3.50002M10.0837 3.50002V11.6667C10.0837 11.9761 9.96074 12.2729 9.74195 12.4916C9.52316 12.7104 9.22641 12.8334 8.91699 12.8334H3.08366C2.77424 12.8334 2.47749 12.7104 2.2587 12.4916C2.03991 12.2729 1.91699 11.9761 1.91699 11.6667V3.50002H10.0837Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.83301 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.16699 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </span>
            </a>
            <a href="#">
              <span class="badge rounded-circle favorite-tag">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="feather feather-heart"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
              </span>
            </a>
          </div>
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
              <h6 class="imovel-type">Apartamento</h6>
              <span class="badge rounded-pill tag-cod-imovel">Cód.: 001001</span>
            </div>

            <h6 class="imovel-card-price">R$ 1.950.000,00</h6>
            <p class="imovel-card-location">São Paulo, Serra da Cantareira</p>

            <ul class="imovel-info list-inline">
              <li class="d-inline-flex align-items-center gap-1">
                <svg width="17" height="17" viewBox="0 0 18 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1 4.42297V14.2691" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M11.4614 0.730713V4.42302" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.61523 2.5769H13.3075" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1 9.34607H15.7692C16.4492 9.34607 17 9.89684 17 10.5768V14.2691" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1 11.8076H17" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1 6.88452V9.34606H5.30769C5.30769 7.98668 4.20554 6.88452 2.84615 6.88452H1Z" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                5
              </li>
              <li class="d-inline-flex align-items-center gap-1">
                <svg width="16" height="16" viewBox="0 0 12 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.3333 8.43332H1.93333C1.42 8.43332 1 8.01332 1 7.49998C1 6.98665 1.42 6.56665 1.93333 6.56665H10.3333C10.8467 6.56665 11.2667 6.98665 11.2667 7.49998C11.2667 8.01332 10.8467 8.43332 10.3333 8.43332Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M10.3331 8.43335C10.3331 10.7667 8.46644 12.6333 6.13311 12.6333C3.79977 12.6333 1.93311 10.7667 1.93311 8.43335" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M8.79337 11.7L9.40003 14.5H2.8667L3.47337 11.7" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.86657 6.56667H2.3999V2.36667C2.3999 1.34 3.2399 0.5 4.26657 0.5H7.9999C9.02657 0.5 9.86657 1.34 9.86657 2.36667V6.56667Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.2666 2.3667H5.19993" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                8
              </li>
              <li class="d-inline-flex align-items-center gap-1">
                <svg width="18" height="18" viewBox="0 0 18 19" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M14.6104 13.6562H2.92285C2.33848 13.6562 1.86035 13.1219 1.86035 12.4688V10.0938C1.86035 8.7875 2.8166 7.71875 3.98535 7.71875H13.5479C14.7166 7.71875 15.6729 8.7875 15.6729 10.0938V12.4688C15.6729 13.1219 15.1947 13.6562 14.6104 13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M14.0791 7.71875H3.4541L4.5166 4.9875C4.83535 4.15625 5.5791 3.5625 6.4291 3.5625H11.051C11.901 3.5625 12.6447 4.15625 13.0166 4.9875L14.0791 7.71875Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M5.5791 13.6562H2.3916V14.8438C2.3916 15.4969 2.86973 16.0312 3.4541 16.0312H4.5166C5.10098 16.0312 5.5791 15.4969 5.5791 14.8438V13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M15.1416 13.6562H11.9541V14.8438C11.9541 15.4969 12.4322 16.0312 13.0166 16.0312H14.0791C14.6635 16.0312 15.1416 15.4969 15.1416 14.8438V13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1.86035 7.125H3.6666" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M14.0791 7.125H15.6729" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M11.4229 13.6562H6.11035L6.8541 11.9344C7.01348 11.5188 7.38535 11.2812 7.81035 11.2812H9.66973C10.0947 11.2812 10.4666 11.5188 10.626 11.9344L11.4229 13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.4541 10.6875H5.04785" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M12.4854 10.6875H14.0791" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                5
              </li>
              <li class="d-inline-flex align-items-center gap-1">
                <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><mask id="path-1-inside-1" fill="white"><rect x="3.7085" y="0.395874" width="9.76666" height="9.76666" rx="1"/></mask><rect x="3.7085" y="0.395874" width="9.76666" height="9.76666" rx="1" stroke="#5F5C6B" stroke-width="2.4" mask="url(#path-1-inside-1)"/><path d="M1.2666 2.83752V11.6042C1.2666 12.1565 1.71432 12.6042 2.2666 12.6042H11.0333" stroke="#5F5C6B" stroke-width="1.2"/></svg>
                600m²
              </li>
            </ul>

            <div class="proximities d-flex gap-1">
              <span class="badge rounded-pill bg-main-dark">Mercado</span>
              <span class="badge rounded-pill bg-main-dark">Escola</span>
              <span class="badge rounded-pill bg-main-dark">Farmácia</span>
              <span class="badge rounded-circle bg-main-dark">+</span>
            </div>                  
          </div>
        </div>
      </div>
      <div class="px-3">
        <div class="card imovel-card">
          
          <div class="imovel-card-img-group">
            <div class="imovel-card-slider slider-reloader">
              <div class="imovel-img">
                <img src="{{ asset('assets/img/house1.png') }}" class="card-img-top" alt="...">
              </div>
              <div class="imovel-img">
                <img src="{{ asset('assets/img/house1-inner.jfif') }}" class="card-img-top" alt="...">
              </div>
            </div>
            <a href="#" target="_blank" rel="noopener noreferrer">
              <span class="badge rounded-pill virtual-tour-tag">
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.06299 7.06787H8.84159V8.84647" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M2.43848 8.4907H4.21708V6.7121" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M8.84176 7.21011C8.59276 7.49469 8.34375 7.77926 8.05918 8.06384C5.56913 10.5539 2.61665 11.6922 1.47834 10.5539C0.340039 9.41558 1.44277 6.4631 3.96839 3.97305C6.49401 1.48301 9.41091 0.344704 10.5492 1.48301C11.0472 1.98102 11.1184 2.7636 10.8338 3.72405" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.21716 8.31348C4.11045 8.24233 4.0393 8.13562 3.93259 8.0289C1.44254 5.53886 0.304238 2.58638 1.44254 1.44807C2.58085 0.309766 5.53333 1.4125 8.02337 3.93812C10.5134 6.46373 11.6517 9.38064 10.5134 10.5189C9.90869 11.1237 8.80596 11.0881 7.52537 10.5545" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Visita virtual
              </span>
            </a>
            <a data-bs-toggle="modal" href="#propertyDeleteModal" role="button">
              <span class="badge rounded-circle trash-tag">
                <svg width="14" height="14" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 3.5H1.91667H11.25" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.66699 3.50002V2.33335C3.66699 2.02393 3.78991 1.72719 4.0087 1.5084C4.22749 1.2896 4.52424 1.16669 4.83366 1.16669H7.16699C7.47641 1.16669 7.77316 1.2896 7.99195 1.5084C8.21074 1.72719 8.33366 2.02393 8.33366 2.33335V3.50002M10.0837 3.50002V11.6667C10.0837 11.9761 9.96074 12.2729 9.74195 12.4916C9.52316 12.7104 9.22641 12.8334 8.91699 12.8334H3.08366C2.77424 12.8334 2.47749 12.7104 2.2587 12.4916C2.03991 12.2729 1.91699 11.9761 1.91699 11.6667V3.50002H10.0837Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.83301 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.16699 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </span>
            </a>
            <a href="#">
              <span class="badge rounded-circle favorite-tag">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="feather feather-heart"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
              </span>
            </a>              
          </div>
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
              <h6 class="imovel-type">Apartamento</h6>
              <span class="badge rounded-pill tag-cod-imovel">Cód.: 001001</span>
            </div>

            <h6 class="imovel-card-price">R$ 1.950.000,00</h6>
            <p class="imovel-card-location">São Paulo, Serra da Cantareira</p>

            <ul class="imovel-info list-inline">
              <li class="d-inline-flex align-items-center gap-1">
                <svg width="17" height="17" viewBox="0 0 18 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1 4.42297V14.2691" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M11.4614 0.730713V4.42302" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.61523 2.5769H13.3075" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1 9.34607H15.7692C16.4492 9.34607 17 9.89684 17 10.5768V14.2691" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1 11.8076H17" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1 6.88452V9.34606H5.30769C5.30769 7.98668 4.20554 6.88452 2.84615 6.88452H1Z" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                5
              </li>
              <li class="d-inline-flex align-items-center gap-1">
                <svg width="16" height="16" viewBox="0 0 12 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.3333 8.43332H1.93333C1.42 8.43332 1 8.01332 1 7.49998C1 6.98665 1.42 6.56665 1.93333 6.56665H10.3333C10.8467 6.56665 11.2667 6.98665 11.2667 7.49998C11.2667 8.01332 10.8467 8.43332 10.3333 8.43332Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M10.3331 8.43335C10.3331 10.7667 8.46644 12.6333 6.13311 12.6333C3.79977 12.6333 1.93311 10.7667 1.93311 8.43335" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M8.79337 11.7L9.40003 14.5H2.8667L3.47337 11.7" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.86657 6.56667H2.3999V2.36667C2.3999 1.34 3.2399 0.5 4.26657 0.5H7.9999C9.02657 0.5 9.86657 1.34 9.86657 2.36667V6.56667Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.2666 2.3667H5.19993" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                8
              </li>
              <li class="d-inline-flex align-items-center gap-1">
                <svg width="18" height="18" viewBox="0 0 18 19" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M14.6104 13.6562H2.92285C2.33848 13.6562 1.86035 13.1219 1.86035 12.4688V10.0938C1.86035 8.7875 2.8166 7.71875 3.98535 7.71875H13.5479C14.7166 7.71875 15.6729 8.7875 15.6729 10.0938V12.4688C15.6729 13.1219 15.1947 13.6562 14.6104 13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M14.0791 7.71875H3.4541L4.5166 4.9875C4.83535 4.15625 5.5791 3.5625 6.4291 3.5625H11.051C11.901 3.5625 12.6447 4.15625 13.0166 4.9875L14.0791 7.71875Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M5.5791 13.6562H2.3916V14.8438C2.3916 15.4969 2.86973 16.0312 3.4541 16.0312H4.5166C5.10098 16.0312 5.5791 15.4969 5.5791 14.8438V13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M15.1416 13.6562H11.9541V14.8438C11.9541 15.4969 12.4322 16.0312 13.0166 16.0312H14.0791C14.6635 16.0312 15.1416 15.4969 15.1416 14.8438V13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1.86035 7.125H3.6666" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M14.0791 7.125H15.6729" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M11.4229 13.6562H6.11035L6.8541 11.9344C7.01348 11.5188 7.38535 11.2812 7.81035 11.2812H9.66973C10.0947 11.2812 10.4666 11.5188 10.626 11.9344L11.4229 13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.4541 10.6875H5.04785" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M12.4854 10.6875H14.0791" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                5
              </li>
              <li class="d-inline-flex align-items-center gap-1">
                <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><mask id="path-1-inside-1" fill="white"><rect x="3.7085" y="0.395874" width="9.76666" height="9.76666" rx="1"/></mask><rect x="3.7085" y="0.395874" width="9.76666" height="9.76666" rx="1" stroke="#5F5C6B" stroke-width="2.4" mask="url(#path-1-inside-1)"/><path d="M1.2666 2.83752V11.6042C1.2666 12.1565 1.71432 12.6042 2.2666 12.6042H11.0333" stroke="#5F5C6B" stroke-width="1.2"/></svg>
                600m²
              </li>
            </ul>

            <div class="proximities d-flex gap-1">
              <span class="badge rounded-pill bg-main-dark">Mercado</span>
              <span class="badge rounded-pill bg-main-dark">Escola</span>
              <span class="badge rounded-pill bg-main-dark">Farmácia</span>
              <span class="badge rounded-circle bg-main-dark">+</span>
            </div>                  
          </div>
        </div>
      </div>
      <div class="px-3">
        <div class="card imovel-card">
          
          <div class="imovel-card-img-group">
            <div class="imovel-card-slider slider-reloader">
              <div class="imovel-img">
                <img src="{{ asset('assets/img/house1.png') }}" class="card-img-top" alt="...">
              </div>
              <div class="imovel-img">
                <img src="{{ asset('assets/img/house1-inner.jfif') }}" class="card-img-top" alt="...">
              </div>
            </div>
            <a href="#" target="_blank" rel="noopener noreferrer">
              <span class="badge rounded-pill virtual-tour-tag">
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.06299 7.06787H8.84159V8.84647" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M2.43848 8.4907H4.21708V6.7121" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M8.84176 7.21011C8.59276 7.49469 8.34375 7.77926 8.05918 8.06384C5.56913 10.5539 2.61665 11.6922 1.47834 10.5539C0.340039 9.41558 1.44277 6.4631 3.96839 3.97305C6.49401 1.48301 9.41091 0.344704 10.5492 1.48301C11.0472 1.98102 11.1184 2.7636 10.8338 3.72405" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.21716 8.31348C4.11045 8.24233 4.0393 8.13562 3.93259 8.0289C1.44254 5.53886 0.304238 2.58638 1.44254 1.44807C2.58085 0.309766 5.53333 1.4125 8.02337 3.93812C10.5134 6.46373 11.6517 9.38064 10.5134 10.5189C9.90869 11.1237 8.80596 11.0881 7.52537 10.5545" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Visita virtual
              </span>
            </a>
            <a data-bs-toggle="modal" href="#propertyDeleteModal" role="button">
              <span class="badge rounded-circle trash-tag">
                <svg width="14" height="14" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 3.5H1.91667H11.25" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.66699 3.50002V2.33335C3.66699 2.02393 3.78991 1.72719 4.0087 1.5084C4.22749 1.2896 4.52424 1.16669 4.83366 1.16669H7.16699C7.47641 1.16669 7.77316 1.2896 7.99195 1.5084C8.21074 1.72719 8.33366 2.02393 8.33366 2.33335V3.50002M10.0837 3.50002V11.6667C10.0837 11.9761 9.96074 12.2729 9.74195 12.4916C9.52316 12.7104 9.22641 12.8334 8.91699 12.8334H3.08366C2.77424 12.8334 2.47749 12.7104 2.2587 12.4916C2.03991 12.2729 1.91699 11.9761 1.91699 11.6667V3.50002H10.0837Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.83301 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.16699 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </span>
            </a>
            <a href="#">
              <span class="badge rounded-circle favorite-tag">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="feather feather-heart"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
              </span>
            </a>              
          </div>
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
              <h6 class="imovel-type">Apartamento</h6>
              <span class="badge rounded-pill tag-cod-imovel">Cód.: 001001</span>
            </div>

            <h6 class="imovel-card-price">R$ 1.950.000,00</h6>
            <p class="imovel-card-location">São Paulo, Serra da Cantareira</p>

            <ul class="imovel-info list-inline">
              <li class="d-inline-flex align-items-center gap-1">
                <svg width="17" height="17" viewBox="0 0 18 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1 4.42297V14.2691" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M11.4614 0.730713V4.42302" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.61523 2.5769H13.3075" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1 9.34607H15.7692C16.4492 9.34607 17 9.89684 17 10.5768V14.2691" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1 11.8076H17" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1 6.88452V9.34606H5.30769C5.30769 7.98668 4.20554 6.88452 2.84615 6.88452H1Z" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                5
              </li>
              <li class="d-inline-flex align-items-center gap-1">
                <svg width="16" height="16" viewBox="0 0 12 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.3333 8.43332H1.93333C1.42 8.43332 1 8.01332 1 7.49998C1 6.98665 1.42 6.56665 1.93333 6.56665H10.3333C10.8467 6.56665 11.2667 6.98665 11.2667 7.49998C11.2667 8.01332 10.8467 8.43332 10.3333 8.43332Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M10.3331 8.43335C10.3331 10.7667 8.46644 12.6333 6.13311 12.6333C3.79977 12.6333 1.93311 10.7667 1.93311 8.43335" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M8.79337 11.7L9.40003 14.5H2.8667L3.47337 11.7" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.86657 6.56667H2.3999V2.36667C2.3999 1.34 3.2399 0.5 4.26657 0.5H7.9999C9.02657 0.5 9.86657 1.34 9.86657 2.36667V6.56667Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.2666 2.3667H5.19993" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                8
              </li>
              <li class="d-inline-flex align-items-center gap-1">
                <svg width="18" height="18" viewBox="0 0 18 19" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M14.6104 13.6562H2.92285C2.33848 13.6562 1.86035 13.1219 1.86035 12.4688V10.0938C1.86035 8.7875 2.8166 7.71875 3.98535 7.71875H13.5479C14.7166 7.71875 15.6729 8.7875 15.6729 10.0938V12.4688C15.6729 13.1219 15.1947 13.6562 14.6104 13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M14.0791 7.71875H3.4541L4.5166 4.9875C4.83535 4.15625 5.5791 3.5625 6.4291 3.5625H11.051C11.901 3.5625 12.6447 4.15625 13.0166 4.9875L14.0791 7.71875Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M5.5791 13.6562H2.3916V14.8438C2.3916 15.4969 2.86973 16.0312 3.4541 16.0312H4.5166C5.10098 16.0312 5.5791 15.4969 5.5791 14.8438V13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M15.1416 13.6562H11.9541V14.8438C11.9541 15.4969 12.4322 16.0312 13.0166 16.0312H14.0791C14.6635 16.0312 15.1416 15.4969 15.1416 14.8438V13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1.86035 7.125H3.6666" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M14.0791 7.125H15.6729" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M11.4229 13.6562H6.11035L6.8541 11.9344C7.01348 11.5188 7.38535 11.2812 7.81035 11.2812H9.66973C10.0947 11.2812 10.4666 11.5188 10.626 11.9344L11.4229 13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.4541 10.6875H5.04785" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M12.4854 10.6875H14.0791" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                5
              </li>
              <li class="d-inline-flex align-items-center gap-1">
                <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><mask id="path-1-inside-1" fill="white"><rect x="3.7085" y="0.395874" width="9.76666" height="9.76666" rx="1"/></mask><rect x="3.7085" y="0.395874" width="9.76666" height="9.76666" rx="1" stroke="#5F5C6B" stroke-width="2.4" mask="url(#path-1-inside-1)"/><path d="M1.2666 2.83752V11.6042C1.2666 12.1565 1.71432 12.6042 2.2666 12.6042H11.0333" stroke="#5F5C6B" stroke-width="1.2"/></svg>
                600m²
              </li>
            </ul>

            <div class="proximities d-flex gap-1">
              <span class="badge rounded-pill bg-main-dark">Mercado</span>
              <span class="badge rounded-pill bg-main-dark">Escola</span>
              <span class="badge rounded-pill bg-main-dark">Farmácia</span>
              <span class="badge rounded-circle bg-main-dark">+</span>
            </div>                  
          </div>
        </div>
      </div>
      <div class="px-3">
        <div class="card imovel-card">
          
          <div class="imovel-card-img-group">
            <div class="imovel-card-slider slider-reloader">
              <div class="imovel-img">
                <img src="{{ asset('assets/img/house1.png') }}" class="card-img-top" alt="...">
              </div>
              <div class="imovel-img">
                <img src="{{ asset('assets/img/house1-inner.jfif') }}" class="card-img-top" alt="...">
              </div>
            </div>
            <a href="#" target="_blank" rel="noopener noreferrer">
              <span class="badge rounded-pill virtual-tour-tag">
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.06299 7.06787H8.84159V8.84647" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M2.43848 8.4907H4.21708V6.7121" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M8.84176 7.21011C8.59276 7.49469 8.34375 7.77926 8.05918 8.06384C5.56913 10.5539 2.61665 11.6922 1.47834 10.5539C0.340039 9.41558 1.44277 6.4631 3.96839 3.97305C6.49401 1.48301 9.41091 0.344704 10.5492 1.48301C11.0472 1.98102 11.1184 2.7636 10.8338 3.72405" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.21716 8.31348C4.11045 8.24233 4.0393 8.13562 3.93259 8.0289C1.44254 5.53886 0.304238 2.58638 1.44254 1.44807C2.58085 0.309766 5.53333 1.4125 8.02337 3.93812C10.5134 6.46373 11.6517 9.38064 10.5134 10.5189C9.90869 11.1237 8.80596 11.0881 7.52537 10.5545" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Visita virtual
              </span>
            </a>
            <a data-bs-toggle="modal" href="#propertyDeleteModal" role="button">
              <span class="badge rounded-circle trash-tag">
                <svg width="14" height="14" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 3.5H1.91667H11.25" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.66699 3.50002V2.33335C3.66699 2.02393 3.78991 1.72719 4.0087 1.5084C4.22749 1.2896 4.52424 1.16669 4.83366 1.16669H7.16699C7.47641 1.16669 7.77316 1.2896 7.99195 1.5084C8.21074 1.72719 8.33366 2.02393 8.33366 2.33335V3.50002M10.0837 3.50002V11.6667C10.0837 11.9761 9.96074 12.2729 9.74195 12.4916C9.52316 12.7104 9.22641 12.8334 8.91699 12.8334H3.08366C2.77424 12.8334 2.47749 12.7104 2.2587 12.4916C2.03991 12.2729 1.91699 11.9761 1.91699 11.6667V3.50002H10.0837Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.83301 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.16699 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </span>
            </a>
            <a href="#">
              <span class="badge rounded-circle favorite-tag">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="feather feather-heart"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
              </span>
            </a>              
          </div>
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
              <h6 class="imovel-type">Apartamento</h6>
              <span class="badge rounded-pill tag-cod-imovel">Cód.: 001001</span>
            </div>

            <h6 class="imovel-card-price">R$ 1.950.000,00</h6>
            <p class="imovel-card-location">São Paulo, Serra da Cantareira</p>

            <ul class="imovel-info list-inline">
              <li class="d-inline-flex align-items-center gap-1">
                <svg width="17" height="17" viewBox="0 0 18 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1 4.42297V14.2691" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M11.4614 0.730713V4.42302" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.61523 2.5769H13.3075" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1 9.34607H15.7692C16.4492 9.34607 17 9.89684 17 10.5768V14.2691" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1 11.8076H17" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1 6.88452V9.34606H5.30769C5.30769 7.98668 4.20554 6.88452 2.84615 6.88452H1Z" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                5
              </li>
              <li class="d-inline-flex align-items-center gap-1">
                <svg width="16" height="16" viewBox="0 0 12 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.3333 8.43332H1.93333C1.42 8.43332 1 8.01332 1 7.49998C1 6.98665 1.42 6.56665 1.93333 6.56665H10.3333C10.8467 6.56665 11.2667 6.98665 11.2667 7.49998C11.2667 8.01332 10.8467 8.43332 10.3333 8.43332Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M10.3331 8.43335C10.3331 10.7667 8.46644 12.6333 6.13311 12.6333C3.79977 12.6333 1.93311 10.7667 1.93311 8.43335" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M8.79337 11.7L9.40003 14.5H2.8667L3.47337 11.7" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.86657 6.56667H2.3999V2.36667C2.3999 1.34 3.2399 0.5 4.26657 0.5H7.9999C9.02657 0.5 9.86657 1.34 9.86657 2.36667V6.56667Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.2666 2.3667H5.19993" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                8
              </li>
              <li class="d-inline-flex align-items-center gap-1">
                <svg width="18" height="18" viewBox="0 0 18 19" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M14.6104 13.6562H2.92285C2.33848 13.6562 1.86035 13.1219 1.86035 12.4688V10.0938C1.86035 8.7875 2.8166 7.71875 3.98535 7.71875H13.5479C14.7166 7.71875 15.6729 8.7875 15.6729 10.0938V12.4688C15.6729 13.1219 15.1947 13.6562 14.6104 13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M14.0791 7.71875H3.4541L4.5166 4.9875C4.83535 4.15625 5.5791 3.5625 6.4291 3.5625H11.051C11.901 3.5625 12.6447 4.15625 13.0166 4.9875L14.0791 7.71875Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M5.5791 13.6562H2.3916V14.8438C2.3916 15.4969 2.86973 16.0312 3.4541 16.0312H4.5166C5.10098 16.0312 5.5791 15.4969 5.5791 14.8438V13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M15.1416 13.6562H11.9541V14.8438C11.9541 15.4969 12.4322 16.0312 13.0166 16.0312H14.0791C14.6635 16.0312 15.1416 15.4969 15.1416 14.8438V13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1.86035 7.125H3.6666" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M14.0791 7.125H15.6729" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M11.4229 13.6562H6.11035L6.8541 11.9344C7.01348 11.5188 7.38535 11.2812 7.81035 11.2812H9.66973C10.0947 11.2812 10.4666 11.5188 10.626 11.9344L11.4229 13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.4541 10.6875H5.04785" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M12.4854 10.6875H14.0791" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                5
              </li>
              <li class="d-inline-flex align-items-center gap-1">
                <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><mask id="path-1-inside-1" fill="white"><rect x="3.7085" y="0.395874" width="9.76666" height="9.76666" rx="1"/></mask><rect x="3.7085" y="0.395874" width="9.76666" height="9.76666" rx="1" stroke="#5F5C6B" stroke-width="2.4" mask="url(#path-1-inside-1)"/><path d="M1.2666 2.83752V11.6042C1.2666 12.1565 1.71432 12.6042 2.2666 12.6042H11.0333" stroke="#5F5C6B" stroke-width="1.2"/></svg>
                600m²
              </li>
            </ul>

            <div class="proximities d-flex gap-1">
              <span class="badge rounded-pill bg-main-dark">Mercado</span>
              <span class="badge rounded-pill bg-main-dark">Escola</span>
              <span class="badge rounded-pill bg-main-dark">Farmácia</span>
              <span class="badge rounded-circle bg-main-dark">+</span>
            </div>                  
          </div>
        </div>
      </div>
      <div class="px-3">
        <div class="card imovel-card">
          
          <div class="imovel-card-img-group">
            <div class="imovel-card-slider slider-reloader">
              <div class="imovel-img">
                <img src="{{ asset('assets/img/house1.png') }}" class="card-img-top" alt="...">
              </div>
              <div class="imovel-img">
                <img src="{{ asset('assets/img/house1-inner.jfif') }}" class="card-img-top" alt="...">
              </div>
            </div>
            <a href="#" target="_blank" rel="noopener noreferrer">
              <span class="badge rounded-pill virtual-tour-tag">
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.06299 7.06787H8.84159V8.84647" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M2.43848 8.4907H4.21708V6.7121" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M8.84176 7.21011C8.59276 7.49469 8.34375 7.77926 8.05918 8.06384C5.56913 10.5539 2.61665 11.6922 1.47834 10.5539C0.340039 9.41558 1.44277 6.4631 3.96839 3.97305C6.49401 1.48301 9.41091 0.344704 10.5492 1.48301C11.0472 1.98102 11.1184 2.7636 10.8338 3.72405" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.21716 8.31348C4.11045 8.24233 4.0393 8.13562 3.93259 8.0289C1.44254 5.53886 0.304238 2.58638 1.44254 1.44807C2.58085 0.309766 5.53333 1.4125 8.02337 3.93812C10.5134 6.46373 11.6517 9.38064 10.5134 10.5189C9.90869 11.1237 8.80596 11.0881 7.52537 10.5545" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Visita virtual
              </span>
            </a>
            <a data-bs-toggle="modal" href="#propertyDeleteModal" role="button">
              <span class="badge rounded-circle trash-tag">
                <svg width="14" height="14" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 3.5H1.91667H11.25" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.66699 3.50002V2.33335C3.66699 2.02393 3.78991 1.72719 4.0087 1.5084C4.22749 1.2896 4.52424 1.16669 4.83366 1.16669H7.16699C7.47641 1.16669 7.77316 1.2896 7.99195 1.5084C8.21074 1.72719 8.33366 2.02393 8.33366 2.33335V3.50002M10.0837 3.50002V11.6667C10.0837 11.9761 9.96074 12.2729 9.74195 12.4916C9.52316 12.7104 9.22641 12.8334 8.91699 12.8334H3.08366C2.77424 12.8334 2.47749 12.7104 2.2587 12.4916C2.03991 12.2729 1.91699 11.9761 1.91699 11.6667V3.50002H10.0837Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.83301 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.16699 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </span>
            </a>
            <a href="#">
              <span class="badge rounded-circle favorite-tag">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="feather feather-heart"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
              </span>
            </a>              
          </div>
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
              <h6 class="imovel-type">Apartamento</h6>
              <span class="badge rounded-pill tag-cod-imovel">Cód.: 001001</span>
            </div>

            <h6 class="imovel-card-price">R$ 1.950.000,00</h6>
            <p class="imovel-card-location">São Paulo, Serra da Cantareira</p>

            <ul class="imovel-info list-inline">
              <li class="d-inline-flex align-items-center gap-1">
                <svg width="17" height="17" viewBox="0 0 18 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1 4.42297V14.2691" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M11.4614 0.730713V4.42302" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.61523 2.5769H13.3075" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1 9.34607H15.7692C16.4492 9.34607 17 9.89684 17 10.5768V14.2691" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1 11.8076H17" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1 6.88452V9.34606H5.30769C5.30769 7.98668 4.20554 6.88452 2.84615 6.88452H1Z" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                5
              </li>
              <li class="d-inline-flex align-items-center gap-1">
                <svg width="16" height="16" viewBox="0 0 12 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.3333 8.43332H1.93333C1.42 8.43332 1 8.01332 1 7.49998C1 6.98665 1.42 6.56665 1.93333 6.56665H10.3333C10.8467 6.56665 11.2667 6.98665 11.2667 7.49998C11.2667 8.01332 10.8467 8.43332 10.3333 8.43332Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M10.3331 8.43335C10.3331 10.7667 8.46644 12.6333 6.13311 12.6333C3.79977 12.6333 1.93311 10.7667 1.93311 8.43335" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M8.79337 11.7L9.40003 14.5H2.8667L3.47337 11.7" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.86657 6.56667H2.3999V2.36667C2.3999 1.34 3.2399 0.5 4.26657 0.5H7.9999C9.02657 0.5 9.86657 1.34 9.86657 2.36667V6.56667Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.2666 2.3667H5.19993" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                8
              </li>
              <li class="d-inline-flex align-items-center gap-1">
                <svg width="18" height="18" viewBox="0 0 18 19" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M14.6104 13.6562H2.92285C2.33848 13.6562 1.86035 13.1219 1.86035 12.4688V10.0938C1.86035 8.7875 2.8166 7.71875 3.98535 7.71875H13.5479C14.7166 7.71875 15.6729 8.7875 15.6729 10.0938V12.4688C15.6729 13.1219 15.1947 13.6562 14.6104 13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M14.0791 7.71875H3.4541L4.5166 4.9875C4.83535 4.15625 5.5791 3.5625 6.4291 3.5625H11.051C11.901 3.5625 12.6447 4.15625 13.0166 4.9875L14.0791 7.71875Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M5.5791 13.6562H2.3916V14.8438C2.3916 15.4969 2.86973 16.0312 3.4541 16.0312H4.5166C5.10098 16.0312 5.5791 15.4969 5.5791 14.8438V13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M15.1416 13.6562H11.9541V14.8438C11.9541 15.4969 12.4322 16.0312 13.0166 16.0312H14.0791C14.6635 16.0312 15.1416 15.4969 15.1416 14.8438V13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1.86035 7.125H3.6666" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M14.0791 7.125H15.6729" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M11.4229 13.6562H6.11035L6.8541 11.9344C7.01348 11.5188 7.38535 11.2812 7.81035 11.2812H9.66973C10.0947 11.2812 10.4666 11.5188 10.626 11.9344L11.4229 13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.4541 10.6875H5.04785" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M12.4854 10.6875H14.0791" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                5
              </li>
              <li class="d-inline-flex align-items-center gap-1">
                <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><mask id="path-1-inside-1" fill="white"><rect x="3.7085" y="0.395874" width="9.76666" height="9.76666" rx="1"/></mask><rect x="3.7085" y="0.395874" width="9.76666" height="9.76666" rx="1" stroke="#5F5C6B" stroke-width="2.4" mask="url(#path-1-inside-1)"/><path d="M1.2666 2.83752V11.6042C1.2666 12.1565 1.71432 12.6042 2.2666 12.6042H11.0333" stroke="#5F5C6B" stroke-width="1.2"/></svg>
                600m²
              </li>
            </ul>

            <div class="proximities d-flex gap-1">
              <span class="badge rounded-pill bg-main-dark">Mercado</span>
              <span class="badge rounded-pill bg-main-dark">Escola</span>
              <span class="badge rounded-pill bg-main-dark">Farmácia</span>
              <span class="badge rounded-circle bg-main-dark">+</span>
            </div>                  
          </div>
        </div>
      </div>
      <div class="px-3">
        <div class="card imovel-card">
          
          <div class="imovel-card-img-group">
            <div class="imovel-card-slider slider-reloader">
              <div class="imovel-img">
                <img src="{{ asset('assets/img/house1.png') }}" class="card-img-top" alt="...">
              </div>
              <div class="imovel-img">
                <img src="{{ asset('assets/img/house1-inner.jfif') }}" class="card-img-top" alt="...">
              </div>
            </div>
            <a href="#" target="_blank" rel="noopener noreferrer">
              <span class="badge rounded-pill virtual-tour-tag">
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.06299 7.06787H8.84159V8.84647" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M2.43848 8.4907H4.21708V6.7121" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M8.84176 7.21011C8.59276 7.49469 8.34375 7.77926 8.05918 8.06384C5.56913 10.5539 2.61665 11.6922 1.47834 10.5539C0.340039 9.41558 1.44277 6.4631 3.96839 3.97305C6.49401 1.48301 9.41091 0.344704 10.5492 1.48301C11.0472 1.98102 11.1184 2.7636 10.8338 3.72405" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.21716 8.31348C4.11045 8.24233 4.0393 8.13562 3.93259 8.0289C1.44254 5.53886 0.304238 2.58638 1.44254 1.44807C2.58085 0.309766 5.53333 1.4125 8.02337 3.93812C10.5134 6.46373 11.6517 9.38064 10.5134 10.5189C9.90869 11.1237 8.80596 11.0881 7.52537 10.5545" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Visita virtual
              </span>
            </a>
            <a data-bs-toggle="modal" href="#propertyDeleteModal" role="button">
              <span class="badge rounded-circle trash-tag">
                <svg width="14" height="14" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 3.5H1.91667H11.25" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.66699 3.50002V2.33335C3.66699 2.02393 3.78991 1.72719 4.0087 1.5084C4.22749 1.2896 4.52424 1.16669 4.83366 1.16669H7.16699C7.47641 1.16669 7.77316 1.2896 7.99195 1.5084C8.21074 1.72719 8.33366 2.02393 8.33366 2.33335V3.50002M10.0837 3.50002V11.6667C10.0837 11.9761 9.96074 12.2729 9.74195 12.4916C9.52316 12.7104 9.22641 12.8334 8.91699 12.8334H3.08366C2.77424 12.8334 2.47749 12.7104 2.2587 12.4916C2.03991 12.2729 1.91699 11.9761 1.91699 11.6667V3.50002H10.0837Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.83301 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.16699 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </span>
            </a>
            <a href="#">
              <span class="badge rounded-circle favorite-tag">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="feather feather-heart"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
              </span>
            </a>              
          </div>
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
              <h6 class="imovel-type">Apartamento</h6>
              <span class="badge rounded-pill tag-cod-imovel">Cód.: 001001</span>
            </div>

            <h6 class="imovel-card-price">R$ 1.950.000,00</h6>
            <p class="imovel-card-location">São Paulo, Serra da Cantareira</p>

            <ul class="imovel-info list-inline">
              <li class="d-inline-flex align-items-center gap-1">
                <svg width="17" height="17" viewBox="0 0 18 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1 4.42297V14.2691" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M11.4614 0.730713V4.42302" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.61523 2.5769H13.3075" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1 9.34607H15.7692C16.4492 9.34607 17 9.89684 17 10.5768V14.2691" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1 11.8076H17" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1 6.88452V9.34606H5.30769C5.30769 7.98668 4.20554 6.88452 2.84615 6.88452H1Z" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                5
              </li>
              <li class="d-inline-flex align-items-center gap-1">
                <svg width="16" height="16" viewBox="0 0 12 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.3333 8.43332H1.93333C1.42 8.43332 1 8.01332 1 7.49998C1 6.98665 1.42 6.56665 1.93333 6.56665H10.3333C10.8467 6.56665 11.2667 6.98665 11.2667 7.49998C11.2667 8.01332 10.8467 8.43332 10.3333 8.43332Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M10.3331 8.43335C10.3331 10.7667 8.46644 12.6333 6.13311 12.6333C3.79977 12.6333 1.93311 10.7667 1.93311 8.43335" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M8.79337 11.7L9.40003 14.5H2.8667L3.47337 11.7" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.86657 6.56667H2.3999V2.36667C2.3999 1.34 3.2399 0.5 4.26657 0.5H7.9999C9.02657 0.5 9.86657 1.34 9.86657 2.36667V6.56667Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.2666 2.3667H5.19993" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                8
              </li>
              <li class="d-inline-flex align-items-center gap-1">
                <svg width="18" height="18" viewBox="0 0 18 19" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M14.6104 13.6562H2.92285C2.33848 13.6562 1.86035 13.1219 1.86035 12.4688V10.0938C1.86035 8.7875 2.8166 7.71875 3.98535 7.71875H13.5479C14.7166 7.71875 15.6729 8.7875 15.6729 10.0938V12.4688C15.6729 13.1219 15.1947 13.6562 14.6104 13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M14.0791 7.71875H3.4541L4.5166 4.9875C4.83535 4.15625 5.5791 3.5625 6.4291 3.5625H11.051C11.901 3.5625 12.6447 4.15625 13.0166 4.9875L14.0791 7.71875Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M5.5791 13.6562H2.3916V14.8438C2.3916 15.4969 2.86973 16.0312 3.4541 16.0312H4.5166C5.10098 16.0312 5.5791 15.4969 5.5791 14.8438V13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M15.1416 13.6562H11.9541V14.8438C11.9541 15.4969 12.4322 16.0312 13.0166 16.0312H14.0791C14.6635 16.0312 15.1416 15.4969 15.1416 14.8438V13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1.86035 7.125H3.6666" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M14.0791 7.125H15.6729" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M11.4229 13.6562H6.11035L6.8541 11.9344C7.01348 11.5188 7.38535 11.2812 7.81035 11.2812H9.66973C10.0947 11.2812 10.4666 11.5188 10.626 11.9344L11.4229 13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.4541 10.6875H5.04785" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M12.4854 10.6875H14.0791" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                5
              </li>
              <li class="d-inline-flex align-items-center gap-1">
                <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><mask id="path-1-inside-1" fill="white"><rect x="3.7085" y="0.395874" width="9.76666" height="9.76666" rx="1"/></mask><rect x="3.7085" y="0.395874" width="9.76666" height="9.76666" rx="1" stroke="#5F5C6B" stroke-width="2.4" mask="url(#path-1-inside-1)"/><path d="M1.2666 2.83752V11.6042C1.2666 12.1565 1.71432 12.6042 2.2666 12.6042H11.0333" stroke="#5F5C6B" stroke-width="1.2"/></svg>
                600m²
              </li>
            </ul>

            <div class="proximities d-flex gap-1">
              <span class="badge rounded-pill bg-main-dark">Mercado</span>
              <span class="badge rounded-pill bg-main-dark">Escola</span>
              <span class="badge rounded-pill bg-main-dark">Farmácia</span>
              <span class="badge rounded-circle bg-main-dark">+</span>
            </div>                  
          </div>
        </div>
      </div>
    </div>
    
    <div class="d-lg-flex d-none justify-content-between align-items-center mt-3 main-carousel-style">
      <div id="contact-sent-listGrid-dots" class="main-dots-style d-flex align-items-center list-grid-dots slider-reloader"></div>
      <div id="contact-sent-listGrid-arrows" class="list-grid-arrows slider-reloader"></div>
    </div>

    <div id="contact-sent-list" class="list-container d-lg-none">
      <div class="list row"></div>

      <div class="pagination-content justify-content-center mt-4">
        <a class="pagination-prev pagination-arrows disabled" href="#">
          <svg width="14" height="14" viewBox="0 0 8 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.608293 6.35835L6.10829 0.858352C6.29163 0.675018 6.47496 0.583352 6.74996 0.583352C7.02496 0.583352 7.20829 0.675018 7.39163 0.858352C7.75829 1.22502 7.75829 1.77502 7.39163 2.14169L2.53329 7.00002L7.39163 11.8584C7.75829 12.225 7.75829 12.775 7.39163 13.1417C7.02496 13.5084 6.47496 13.5084 6.10829 13.1417L0.608293 7.64169C0.241626 7.27502 0.241626 6.72502 0.608293 6.35835Z" fill="currentColor"/></svg>
        </a>
        <ul class="pagination"></ul>
        <a class="pagination-next pagination-arrows" href="#">
          <svg width="14" height="14" transform="rotate(180)" viewBox="0 0 8 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.608293 6.35835L6.10829 0.858352C6.29163 0.675018 6.47496 0.583352 6.74996 0.583352C7.02496 0.583352 7.20829 0.675018 7.39163 0.858352C7.75829 1.22502 7.75829 1.77502 7.39163 2.14169L2.53329 7.00002L7.39163 11.8584C7.75829 12.225 7.75829 12.775 7.39163 13.1417C7.02496 13.5084 6.47496 13.5084 6.10829 13.1417L0.608293 7.64169C0.241626 7.27502 0.241626 6.72502 0.608293 6.35835Z" fill="currentColor"/></svg>
        </a>
      </div>
    </div>

  </section>

  <section class="cms-users-folders-item">

    <h2 class="du-title-2 mb-4">Nome da pasta</h2>

    <div class="grid-slider slider-reloader d-lg-block d-none" id="du-favorites-gridSlider">
      <div class="px-3">
        <div class="card imovel-card">
          
          <div class="imovel-card-img-group">
            <div class="imovel-card-slider slider-reloader">
              <div class="imovel-img">
                <img src="{{ asset('assets/img/house1.png') }}" class="card-img-top" alt="...">
              </div>
              <div class="imovel-img">
                <img src="{{ asset('assets/img/house1-inner.jfif') }}" class="card-img-top" alt="...">
              </div>
            </div>
            <a href="#" target="_blank" rel="noopener noreferrer">
              <span class="badge rounded-pill virtual-tour-tag">
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.06299 7.06787H8.84159V8.84647" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M2.43848 8.4907H4.21708V6.7121" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M8.84176 7.21011C8.59276 7.49469 8.34375 7.77926 8.05918 8.06384C5.56913 10.5539 2.61665 11.6922 1.47834 10.5539C0.340039 9.41558 1.44277 6.4631 3.96839 3.97305C6.49401 1.48301 9.41091 0.344704 10.5492 1.48301C11.0472 1.98102 11.1184 2.7636 10.8338 3.72405" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.21716 8.31348C4.11045 8.24233 4.0393 8.13562 3.93259 8.0289C1.44254 5.53886 0.304238 2.58638 1.44254 1.44807C2.58085 0.309766 5.53333 1.4125 8.02337 3.93812C10.5134 6.46373 11.6517 9.38064 10.5134 10.5189C9.90869 11.1237 8.80596 11.0881 7.52537 10.5545" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Visita virtual
              </span>
            </a>
            <a data-bs-toggle="modal" href="#propertyDeleteModal" role="button">
              <span class="badge rounded-circle trash-tag">
                <svg width="14" height="14" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 3.5H1.91667H11.25" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.66699 3.50002V2.33335C3.66699 2.02393 3.78991 1.72719 4.0087 1.5084C4.22749 1.2896 4.52424 1.16669 4.83366 1.16669H7.16699C7.47641 1.16669 7.77316 1.2896 7.99195 1.5084C8.21074 1.72719 8.33366 2.02393 8.33366 2.33335V3.50002M10.0837 3.50002V11.6667C10.0837 11.9761 9.96074 12.2729 9.74195 12.4916C9.52316 12.7104 9.22641 12.8334 8.91699 12.8334H3.08366C2.77424 12.8334 2.47749 12.7104 2.2587 12.4916C2.03991 12.2729 1.91699 11.9761 1.91699 11.6667V3.50002H10.0837Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.83301 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.16699 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </span>
            </a>
            <a href="#" class="favorites-delete-button" data-property-code="037812">
              <span class="badge rounded-circle favorite-tag favorited">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="feather feather-heart"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
              </span>
            </a>              
          </div>
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
              <h6 class="imovel-type">Apartamento</h6>
              <span class="badge rounded-pill tag-cod-imovel">Cód.: 001001</span>
            </div>

            <h6 class="imovel-card-price">R$ 1.950.000,00</h6>
            <p class="imovel-card-location">São Paulo, Serra da Cantareira</p>

            <ul class="imovel-info list-inline">
              <li class="d-inline-flex align-items-center gap-1">
                <svg width="17" height="17" viewBox="0 0 18 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1 4.42297V14.2691" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M11.4614 0.730713V4.42302" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.61523 2.5769H13.3075" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1 9.34607H15.7692C16.4492 9.34607 17 9.89684 17 10.5768V14.2691" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1 11.8076H17" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1 6.88452V9.34606H5.30769C5.30769 7.98668 4.20554 6.88452 2.84615 6.88452H1Z" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                5
              </li>
              <li class="d-inline-flex align-items-center gap-1">
                <svg width="16" height="16" viewBox="0 0 12 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.3333 8.43332H1.93333C1.42 8.43332 1 8.01332 1 7.49998C1 6.98665 1.42 6.56665 1.93333 6.56665H10.3333C10.8467 6.56665 11.2667 6.98665 11.2667 7.49998C11.2667 8.01332 10.8467 8.43332 10.3333 8.43332Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M10.3331 8.43335C10.3331 10.7667 8.46644 12.6333 6.13311 12.6333C3.79977 12.6333 1.93311 10.7667 1.93311 8.43335" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M8.79337 11.7L9.40003 14.5H2.8667L3.47337 11.7" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.86657 6.56667H2.3999V2.36667C2.3999 1.34 3.2399 0.5 4.26657 0.5H7.9999C9.02657 0.5 9.86657 1.34 9.86657 2.36667V6.56667Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.2666 2.3667H5.19993" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                8
              </li>
              <li class="d-inline-flex align-items-center gap-1">
                <svg width="18" height="18" viewBox="0 0 18 19" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M14.6104 13.6562H2.92285C2.33848 13.6562 1.86035 13.1219 1.86035 12.4688V10.0938C1.86035 8.7875 2.8166 7.71875 3.98535 7.71875H13.5479C14.7166 7.71875 15.6729 8.7875 15.6729 10.0938V12.4688C15.6729 13.1219 15.1947 13.6562 14.6104 13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M14.0791 7.71875H3.4541L4.5166 4.9875C4.83535 4.15625 5.5791 3.5625 6.4291 3.5625H11.051C11.901 3.5625 12.6447 4.15625 13.0166 4.9875L14.0791 7.71875Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M5.5791 13.6562H2.3916V14.8438C2.3916 15.4969 2.86973 16.0312 3.4541 16.0312H4.5166C5.10098 16.0312 5.5791 15.4969 5.5791 14.8438V13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M15.1416 13.6562H11.9541V14.8438C11.9541 15.4969 12.4322 16.0312 13.0166 16.0312H14.0791C14.6635 16.0312 15.1416 15.4969 15.1416 14.8438V13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1.86035 7.125H3.6666" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M14.0791 7.125H15.6729" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M11.4229 13.6562H6.11035L6.8541 11.9344C7.01348 11.5188 7.38535 11.2812 7.81035 11.2812H9.66973C10.0947 11.2812 10.4666 11.5188 10.626 11.9344L11.4229 13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.4541 10.6875H5.04785" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M12.4854 10.6875H14.0791" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                5
              </li>
              <li class="d-inline-flex align-items-center gap-1">
                <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><mask id="path-1-inside-1" fill="white"><rect x="3.7085" y="0.395874" width="9.76666" height="9.76666" rx="1"/></mask><rect x="3.7085" y="0.395874" width="9.76666" height="9.76666" rx="1" stroke="#5F5C6B" stroke-width="2.4" mask="url(#path-1-inside-1)"/><path d="M1.2666 2.83752V11.6042C1.2666 12.1565 1.71432 12.6042 2.2666 12.6042H11.0333" stroke="#5F5C6B" stroke-width="1.2"/></svg>
                600m²
              </li>
            </ul>

            <div class="proximities d-flex gap-1">
              <span class="badge rounded-pill bg-main-dark">Mercado</span>
              <span class="badge rounded-pill bg-main-dark">Escola</span>
              <span class="badge rounded-pill bg-main-dark">Farmácia</span>
              <span class="badge rounded-circle bg-main-dark">+</span>
            </div>                  
          </div>
        </div>
      </div>
      <div class="px-3">
        <div class="card imovel-card">
          
          <div class="imovel-card-img-group">
            <div class="imovel-card-slider slider-reloader">
              <div class="imovel-img">
                <img src="{{ asset('assets/img/house1.png') }}" class="card-img-top" alt="...">
              </div>
              <div class="imovel-img">
                <img src="{{ asset('assets/img/house1-inner.jfif') }}" class="card-img-top" alt="...">
              </div>
            </div>
            <a href="#" target="_blank" rel="noopener noreferrer">
              <span class="badge rounded-pill virtual-tour-tag">
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.06299 7.06787H8.84159V8.84647" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M2.43848 8.4907H4.21708V6.7121" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M8.84176 7.21011C8.59276 7.49469 8.34375 7.77926 8.05918 8.06384C5.56913 10.5539 2.61665 11.6922 1.47834 10.5539C0.340039 9.41558 1.44277 6.4631 3.96839 3.97305C6.49401 1.48301 9.41091 0.344704 10.5492 1.48301C11.0472 1.98102 11.1184 2.7636 10.8338 3.72405" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.21716 8.31348C4.11045 8.24233 4.0393 8.13562 3.93259 8.0289C1.44254 5.53886 0.304238 2.58638 1.44254 1.44807C2.58085 0.309766 5.53333 1.4125 8.02337 3.93812C10.5134 6.46373 11.6517 9.38064 10.5134 10.5189C9.90869 11.1237 8.80596 11.0881 7.52537 10.5545" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Visita virtual
              </span>
            </a>
            <a data-bs-toggle="modal" href="#propertyDeleteModal" role="button">
              <span class="badge rounded-circle trash-tag">
                <svg width="14" height="14" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 3.5H1.91667H11.25" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.66699 3.50002V2.33335C3.66699 2.02393 3.78991 1.72719 4.0087 1.5084C4.22749 1.2896 4.52424 1.16669 4.83366 1.16669H7.16699C7.47641 1.16669 7.77316 1.2896 7.99195 1.5084C8.21074 1.72719 8.33366 2.02393 8.33366 2.33335V3.50002M10.0837 3.50002V11.6667C10.0837 11.9761 9.96074 12.2729 9.74195 12.4916C9.52316 12.7104 9.22641 12.8334 8.91699 12.8334H3.08366C2.77424 12.8334 2.47749 12.7104 2.2587 12.4916C2.03991 12.2729 1.91699 11.9761 1.91699 11.6667V3.50002H10.0837Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.83301 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.16699 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </span>
            </a>
            <a href="#" class="favorites-delete-button" data-property-code="037812">
              <span class="badge rounded-circle favorite-tag favorited">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="feather feather-heart"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
              </span>
            </a>              
          </div>
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
              <h6 class="imovel-type">Apartamento</h6>
              <span class="badge rounded-pill tag-cod-imovel">Cód.: 001001</span>
            </div>

            <h6 class="imovel-card-price">R$ 1.950.000,00</h6>
            <p class="imovel-card-location">São Paulo, Serra da Cantareira</p>

            <ul class="imovel-info list-inline">
              <li class="d-inline-flex align-items-center gap-1">
                <svg width="17" height="17" viewBox="0 0 18 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1 4.42297V14.2691" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M11.4614 0.730713V4.42302" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.61523 2.5769H13.3075" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1 9.34607H15.7692C16.4492 9.34607 17 9.89684 17 10.5768V14.2691" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1 11.8076H17" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1 6.88452V9.34606H5.30769C5.30769 7.98668 4.20554 6.88452 2.84615 6.88452H1Z" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                5
              </li>
              <li class="d-inline-flex align-items-center gap-1">
                <svg width="16" height="16" viewBox="0 0 12 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.3333 8.43332H1.93333C1.42 8.43332 1 8.01332 1 7.49998C1 6.98665 1.42 6.56665 1.93333 6.56665H10.3333C10.8467 6.56665 11.2667 6.98665 11.2667 7.49998C11.2667 8.01332 10.8467 8.43332 10.3333 8.43332Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M10.3331 8.43335C10.3331 10.7667 8.46644 12.6333 6.13311 12.6333C3.79977 12.6333 1.93311 10.7667 1.93311 8.43335" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M8.79337 11.7L9.40003 14.5H2.8667L3.47337 11.7" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.86657 6.56667H2.3999V2.36667C2.3999 1.34 3.2399 0.5 4.26657 0.5H7.9999C9.02657 0.5 9.86657 1.34 9.86657 2.36667V6.56667Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.2666 2.3667H5.19993" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                8
              </li>
              <li class="d-inline-flex align-items-center gap-1">
                <svg width="18" height="18" viewBox="0 0 18 19" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M14.6104 13.6562H2.92285C2.33848 13.6562 1.86035 13.1219 1.86035 12.4688V10.0938C1.86035 8.7875 2.8166 7.71875 3.98535 7.71875H13.5479C14.7166 7.71875 15.6729 8.7875 15.6729 10.0938V12.4688C15.6729 13.1219 15.1947 13.6562 14.6104 13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M14.0791 7.71875H3.4541L4.5166 4.9875C4.83535 4.15625 5.5791 3.5625 6.4291 3.5625H11.051C11.901 3.5625 12.6447 4.15625 13.0166 4.9875L14.0791 7.71875Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M5.5791 13.6562H2.3916V14.8438C2.3916 15.4969 2.86973 16.0312 3.4541 16.0312H4.5166C5.10098 16.0312 5.5791 15.4969 5.5791 14.8438V13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M15.1416 13.6562H11.9541V14.8438C11.9541 15.4969 12.4322 16.0312 13.0166 16.0312H14.0791C14.6635 16.0312 15.1416 15.4969 15.1416 14.8438V13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1.86035 7.125H3.6666" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M14.0791 7.125H15.6729" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M11.4229 13.6562H6.11035L6.8541 11.9344C7.01348 11.5188 7.38535 11.2812 7.81035 11.2812H9.66973C10.0947 11.2812 10.4666 11.5188 10.626 11.9344L11.4229 13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.4541 10.6875H5.04785" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M12.4854 10.6875H14.0791" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                5
              </li>
              <li class="d-inline-flex align-items-center gap-1">
                <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><mask id="path-1-inside-1" fill="white"><rect x="3.7085" y="0.395874" width="9.76666" height="9.76666" rx="1"/></mask><rect x="3.7085" y="0.395874" width="9.76666" height="9.76666" rx="1" stroke="#5F5C6B" stroke-width="2.4" mask="url(#path-1-inside-1)"/><path d="M1.2666 2.83752V11.6042C1.2666 12.1565 1.71432 12.6042 2.2666 12.6042H11.0333" stroke="#5F5C6B" stroke-width="1.2"/></svg>
                600m²
              </li>
            </ul>

            <div class="proximities d-flex gap-1">
              <span class="badge rounded-pill bg-main-dark">Mercado</span>
              <span class="badge rounded-pill bg-main-dark">Escola</span>
              <span class="badge rounded-pill bg-main-dark">Farmácia</span>
              <span class="badge rounded-circle bg-main-dark">+</span>
            </div>                  
          </div>
        </div>
      </div>
      <div class="px-3">
        <div class="card imovel-card">
          
          <div class="imovel-card-img-group">
            <div class="imovel-card-slider slider-reloader">
              <div class="imovel-img">
                <img src="{{ asset('assets/img/house1.png') }}" class="card-img-top" alt="...">
              </div>
              <div class="imovel-img">
                <img src="{{ asset('assets/img/house1-inner.jfif') }}" class="card-img-top" alt="...">
              </div>
            </div>
            <a href="#" target="_blank" rel="noopener noreferrer">
              <span class="badge rounded-pill virtual-tour-tag">
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.06299 7.06787H8.84159V8.84647" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M2.43848 8.4907H4.21708V6.7121" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M8.84176 7.21011C8.59276 7.49469 8.34375 7.77926 8.05918 8.06384C5.56913 10.5539 2.61665 11.6922 1.47834 10.5539C0.340039 9.41558 1.44277 6.4631 3.96839 3.97305C6.49401 1.48301 9.41091 0.344704 10.5492 1.48301C11.0472 1.98102 11.1184 2.7636 10.8338 3.72405" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.21716 8.31348C4.11045 8.24233 4.0393 8.13562 3.93259 8.0289C1.44254 5.53886 0.304238 2.58638 1.44254 1.44807C2.58085 0.309766 5.53333 1.4125 8.02337 3.93812C10.5134 6.46373 11.6517 9.38064 10.5134 10.5189C9.90869 11.1237 8.80596 11.0881 7.52537 10.5545" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Visita virtual
              </span>
            </a>
            <a data-bs-toggle="modal" href="#propertyDeleteModal" role="button">
              <span class="badge rounded-circle trash-tag">
                <svg width="14" height="14" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 3.5H1.91667H11.25" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.66699 3.50002V2.33335C3.66699 2.02393 3.78991 1.72719 4.0087 1.5084C4.22749 1.2896 4.52424 1.16669 4.83366 1.16669H7.16699C7.47641 1.16669 7.77316 1.2896 7.99195 1.5084C8.21074 1.72719 8.33366 2.02393 8.33366 2.33335V3.50002M10.0837 3.50002V11.6667C10.0837 11.9761 9.96074 12.2729 9.74195 12.4916C9.52316 12.7104 9.22641 12.8334 8.91699 12.8334H3.08366C2.77424 12.8334 2.47749 12.7104 2.2587 12.4916C2.03991 12.2729 1.91699 11.9761 1.91699 11.6667V3.50002H10.0837Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.83301 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.16699 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </span>
            </a>
            <a href="#" class="favorites-delete-button" data-property-code="037812">
              <span class="badge rounded-circle favorite-tag favorited">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="feather feather-heart"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
              </span>
            </a>              
          </div>
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
              <h6 class="imovel-type">Apartamento</h6>
              <span class="badge rounded-pill tag-cod-imovel">Cód.: 001001</span>
            </div>

            <h6 class="imovel-card-price">R$ 1.950.000,00</h6>
            <p class="imovel-card-location">São Paulo, Serra da Cantareira</p>

            <ul class="imovel-info list-inline">
              <li class="d-inline-flex align-items-center gap-1">
                <svg width="17" height="17" viewBox="0 0 18 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1 4.42297V14.2691" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M11.4614 0.730713V4.42302" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.61523 2.5769H13.3075" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1 9.34607H15.7692C16.4492 9.34607 17 9.89684 17 10.5768V14.2691" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1 11.8076H17" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1 6.88452V9.34606H5.30769C5.30769 7.98668 4.20554 6.88452 2.84615 6.88452H1Z" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                5
              </li>
              <li class="d-inline-flex align-items-center gap-1">
                <svg width="16" height="16" viewBox="0 0 12 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.3333 8.43332H1.93333C1.42 8.43332 1 8.01332 1 7.49998C1 6.98665 1.42 6.56665 1.93333 6.56665H10.3333C10.8467 6.56665 11.2667 6.98665 11.2667 7.49998C11.2667 8.01332 10.8467 8.43332 10.3333 8.43332Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M10.3331 8.43335C10.3331 10.7667 8.46644 12.6333 6.13311 12.6333C3.79977 12.6333 1.93311 10.7667 1.93311 8.43335" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M8.79337 11.7L9.40003 14.5H2.8667L3.47337 11.7" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.86657 6.56667H2.3999V2.36667C2.3999 1.34 3.2399 0.5 4.26657 0.5H7.9999C9.02657 0.5 9.86657 1.34 9.86657 2.36667V6.56667Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.2666 2.3667H5.19993" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                8
              </li>
              <li class="d-inline-flex align-items-center gap-1">
                <svg width="18" height="18" viewBox="0 0 18 19" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M14.6104 13.6562H2.92285C2.33848 13.6562 1.86035 13.1219 1.86035 12.4688V10.0938C1.86035 8.7875 2.8166 7.71875 3.98535 7.71875H13.5479C14.7166 7.71875 15.6729 8.7875 15.6729 10.0938V12.4688C15.6729 13.1219 15.1947 13.6562 14.6104 13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M14.0791 7.71875H3.4541L4.5166 4.9875C4.83535 4.15625 5.5791 3.5625 6.4291 3.5625H11.051C11.901 3.5625 12.6447 4.15625 13.0166 4.9875L14.0791 7.71875Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M5.5791 13.6562H2.3916V14.8438C2.3916 15.4969 2.86973 16.0312 3.4541 16.0312H4.5166C5.10098 16.0312 5.5791 15.4969 5.5791 14.8438V13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M15.1416 13.6562H11.9541V14.8438C11.9541 15.4969 12.4322 16.0312 13.0166 16.0312H14.0791C14.6635 16.0312 15.1416 15.4969 15.1416 14.8438V13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1.86035 7.125H3.6666" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M14.0791 7.125H15.6729" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M11.4229 13.6562H6.11035L6.8541 11.9344C7.01348 11.5188 7.38535 11.2812 7.81035 11.2812H9.66973C10.0947 11.2812 10.4666 11.5188 10.626 11.9344L11.4229 13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.4541 10.6875H5.04785" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M12.4854 10.6875H14.0791" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                5
              </li>
              <li class="d-inline-flex align-items-center gap-1">
                <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><mask id="path-1-inside-1" fill="white"><rect x="3.7085" y="0.395874" width="9.76666" height="9.76666" rx="1"/></mask><rect x="3.7085" y="0.395874" width="9.76666" height="9.76666" rx="1" stroke="#5F5C6B" stroke-width="2.4" mask="url(#path-1-inside-1)"/><path d="M1.2666 2.83752V11.6042C1.2666 12.1565 1.71432 12.6042 2.2666 12.6042H11.0333" stroke="#5F5C6B" stroke-width="1.2"/></svg>
                600m²
              </li>
            </ul>

            <div class="proximities d-flex gap-1">
              <span class="badge rounded-pill bg-main-dark">Mercado</span>
              <span class="badge rounded-pill bg-main-dark">Escola</span>
              <span class="badge rounded-pill bg-main-dark">Farmácia</span>
              <span class="badge rounded-circle bg-main-dark">+</span>
            </div>                  
          </div>
        </div>
      </div>
      <div class="px-3">
        <div class="card imovel-card">
          
          <div class="imovel-card-img-group">
            <div class="imovel-card-slider slider-reloader">
              <div class="imovel-img">
                <img src="{{ asset('assets/img/house1.png') }}" class="card-img-top" alt="...">
              </div>
              <div class="imovel-img">
                <img src="{{ asset('assets/img/house1-inner.jfif') }}" class="card-img-top" alt="...">
              </div>
            </div>
            <a href="#" target="_blank" rel="noopener noreferrer">
              <span class="badge rounded-pill virtual-tour-tag">
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.06299 7.06787H8.84159V8.84647" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M2.43848 8.4907H4.21708V6.7121" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M8.84176 7.21011C8.59276 7.49469 8.34375 7.77926 8.05918 8.06384C5.56913 10.5539 2.61665 11.6922 1.47834 10.5539C0.340039 9.41558 1.44277 6.4631 3.96839 3.97305C6.49401 1.48301 9.41091 0.344704 10.5492 1.48301C11.0472 1.98102 11.1184 2.7636 10.8338 3.72405" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.21716 8.31348C4.11045 8.24233 4.0393 8.13562 3.93259 8.0289C1.44254 5.53886 0.304238 2.58638 1.44254 1.44807C2.58085 0.309766 5.53333 1.4125 8.02337 3.93812C10.5134 6.46373 11.6517 9.38064 10.5134 10.5189C9.90869 11.1237 8.80596 11.0881 7.52537 10.5545" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Visita virtual
              </span>
            </a>
            <a data-bs-toggle="modal" href="#propertyDeleteModal" role="button">
              <span class="badge rounded-circle trash-tag">
                <svg width="14" height="14" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 3.5H1.91667H11.25" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.66699 3.50002V2.33335C3.66699 2.02393 3.78991 1.72719 4.0087 1.5084C4.22749 1.2896 4.52424 1.16669 4.83366 1.16669H7.16699C7.47641 1.16669 7.77316 1.2896 7.99195 1.5084C8.21074 1.72719 8.33366 2.02393 8.33366 2.33335V3.50002M10.0837 3.50002V11.6667C10.0837 11.9761 9.96074 12.2729 9.74195 12.4916C9.52316 12.7104 9.22641 12.8334 8.91699 12.8334H3.08366C2.77424 12.8334 2.47749 12.7104 2.2587 12.4916C2.03991 12.2729 1.91699 11.9761 1.91699 11.6667V3.50002H10.0837Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.83301 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.16699 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </span>
            </a>
            <a href="#" class="favorites-delete-button" data-property-code="037812">
              <span class="badge rounded-circle favorite-tag favorited">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="feather feather-heart"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
              </span>
            </a>              
          </div>
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
              <h6 class="imovel-type">Apartamento</h6>
              <span class="badge rounded-pill tag-cod-imovel">Cód.: 001001</span>
            </div>

            <h6 class="imovel-card-price">R$ 1.950.000,00</h6>
            <p class="imovel-card-location">São Paulo, Serra da Cantareira</p>

            <ul class="imovel-info list-inline">
              <li class="d-inline-flex align-items-center gap-1">
                <svg width="17" height="17" viewBox="0 0 18 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1 4.42297V14.2691" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M11.4614 0.730713V4.42302" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.61523 2.5769H13.3075" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1 9.34607H15.7692C16.4492 9.34607 17 9.89684 17 10.5768V14.2691" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1 11.8076H17" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1 6.88452V9.34606H5.30769C5.30769 7.98668 4.20554 6.88452 2.84615 6.88452H1Z" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                5
              </li>
              <li class="d-inline-flex align-items-center gap-1">
                <svg width="16" height="16" viewBox="0 0 12 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.3333 8.43332H1.93333C1.42 8.43332 1 8.01332 1 7.49998C1 6.98665 1.42 6.56665 1.93333 6.56665H10.3333C10.8467 6.56665 11.2667 6.98665 11.2667 7.49998C11.2667 8.01332 10.8467 8.43332 10.3333 8.43332Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M10.3331 8.43335C10.3331 10.7667 8.46644 12.6333 6.13311 12.6333C3.79977 12.6333 1.93311 10.7667 1.93311 8.43335" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M8.79337 11.7L9.40003 14.5H2.8667L3.47337 11.7" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.86657 6.56667H2.3999V2.36667C2.3999 1.34 3.2399 0.5 4.26657 0.5H7.9999C9.02657 0.5 9.86657 1.34 9.86657 2.36667V6.56667Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.2666 2.3667H5.19993" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                8
              </li>
              <li class="d-inline-flex align-items-center gap-1">
                <svg width="18" height="18" viewBox="0 0 18 19" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M14.6104 13.6562H2.92285C2.33848 13.6562 1.86035 13.1219 1.86035 12.4688V10.0938C1.86035 8.7875 2.8166 7.71875 3.98535 7.71875H13.5479C14.7166 7.71875 15.6729 8.7875 15.6729 10.0938V12.4688C15.6729 13.1219 15.1947 13.6562 14.6104 13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M14.0791 7.71875H3.4541L4.5166 4.9875C4.83535 4.15625 5.5791 3.5625 6.4291 3.5625H11.051C11.901 3.5625 12.6447 4.15625 13.0166 4.9875L14.0791 7.71875Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M5.5791 13.6562H2.3916V14.8438C2.3916 15.4969 2.86973 16.0312 3.4541 16.0312H4.5166C5.10098 16.0312 5.5791 15.4969 5.5791 14.8438V13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M15.1416 13.6562H11.9541V14.8438C11.9541 15.4969 12.4322 16.0312 13.0166 16.0312H14.0791C14.6635 16.0312 15.1416 15.4969 15.1416 14.8438V13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1.86035 7.125H3.6666" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M14.0791 7.125H15.6729" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M11.4229 13.6562H6.11035L6.8541 11.9344C7.01348 11.5188 7.38535 11.2812 7.81035 11.2812H9.66973C10.0947 11.2812 10.4666 11.5188 10.626 11.9344L11.4229 13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.4541 10.6875H5.04785" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M12.4854 10.6875H14.0791" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                5
              </li>
              <li class="d-inline-flex align-items-center gap-1">
                <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><mask id="path-1-inside-1" fill="white"><rect x="3.7085" y="0.395874" width="9.76666" height="9.76666" rx="1"/></mask><rect x="3.7085" y="0.395874" width="9.76666" height="9.76666" rx="1" stroke="#5F5C6B" stroke-width="2.4" mask="url(#path-1-inside-1)"/><path d="M1.2666 2.83752V11.6042C1.2666 12.1565 1.71432 12.6042 2.2666 12.6042H11.0333" stroke="#5F5C6B" stroke-width="1.2"/></svg>
                600m²
              </li>
            </ul>

            <div class="proximities d-flex gap-1">
              <span class="badge rounded-pill bg-main-dark">Mercado</span>
              <span class="badge rounded-pill bg-main-dark">Escola</span>
              <span class="badge rounded-pill bg-main-dark">Farmácia</span>
              <span class="badge rounded-circle bg-main-dark">+</span>
            </div>                  
          </div>
        </div>
      </div>
      <div class="px-3">
        <div class="card imovel-card">
          
          <div class="imovel-card-img-group">
            <div class="imovel-card-slider slider-reloader">
              <div class="imovel-img">
                <img src="{{ asset('assets/img/house1.png') }}" class="card-img-top" alt="...">
              </div>
              <div class="imovel-img">
                <img src="{{ asset('assets/img/house1-inner.jfif') }}" class="card-img-top" alt="...">
              </div>
            </div>
            <a href="#" target="_blank" rel="noopener noreferrer">
              <span class="badge rounded-pill virtual-tour-tag">
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.06299 7.06787H8.84159V8.84647" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M2.43848 8.4907H4.21708V6.7121" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M8.84176 7.21011C8.59276 7.49469 8.34375 7.77926 8.05918 8.06384C5.56913 10.5539 2.61665 11.6922 1.47834 10.5539C0.340039 9.41558 1.44277 6.4631 3.96839 3.97305C6.49401 1.48301 9.41091 0.344704 10.5492 1.48301C11.0472 1.98102 11.1184 2.7636 10.8338 3.72405" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.21716 8.31348C4.11045 8.24233 4.0393 8.13562 3.93259 8.0289C1.44254 5.53886 0.304238 2.58638 1.44254 1.44807C2.58085 0.309766 5.53333 1.4125 8.02337 3.93812C10.5134 6.46373 11.6517 9.38064 10.5134 10.5189C9.90869 11.1237 8.80596 11.0881 7.52537 10.5545" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Visita virtual
              </span>
            </a>
            <a data-bs-toggle="modal" href="#propertyDeleteModal" role="button">
              <span class="badge rounded-circle trash-tag">
                <svg width="14" height="14" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 3.5H1.91667H11.25" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.66699 3.50002V2.33335C3.66699 2.02393 3.78991 1.72719 4.0087 1.5084C4.22749 1.2896 4.52424 1.16669 4.83366 1.16669H7.16699C7.47641 1.16669 7.77316 1.2896 7.99195 1.5084C8.21074 1.72719 8.33366 2.02393 8.33366 2.33335V3.50002M10.0837 3.50002V11.6667C10.0837 11.9761 9.96074 12.2729 9.74195 12.4916C9.52316 12.7104 9.22641 12.8334 8.91699 12.8334H3.08366C2.77424 12.8334 2.47749 12.7104 2.2587 12.4916C2.03991 12.2729 1.91699 11.9761 1.91699 11.6667V3.50002H10.0837Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.83301 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.16699 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </span>
            </a>
            <a href="#" class="favorites-delete-button" data-property-code="037812">
              <span class="badge rounded-circle favorite-tag favorited">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="feather feather-heart"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
              </span>
            </a>              
          </div>
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
              <h6 class="imovel-type">Apartamento</h6>
              <span class="badge rounded-pill tag-cod-imovel">Cód.: 001001</span>
            </div>

            <h6 class="imovel-card-price">R$ 1.950.000,00</h6>
            <p class="imovel-card-location">São Paulo, Serra da Cantareira</p>

            <ul class="imovel-info list-inline">
              <li class="d-inline-flex align-items-center gap-1">
                <svg width="17" height="17" viewBox="0 0 18 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1 4.42297V14.2691" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M11.4614 0.730713V4.42302" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.61523 2.5769H13.3075" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1 9.34607H15.7692C16.4492 9.34607 17 9.89684 17 10.5768V14.2691" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1 11.8076H17" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1 6.88452V9.34606H5.30769C5.30769 7.98668 4.20554 6.88452 2.84615 6.88452H1Z" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                5
              </li>
              <li class="d-inline-flex align-items-center gap-1">
                <svg width="16" height="16" viewBox="0 0 12 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.3333 8.43332H1.93333C1.42 8.43332 1 8.01332 1 7.49998C1 6.98665 1.42 6.56665 1.93333 6.56665H10.3333C10.8467 6.56665 11.2667 6.98665 11.2667 7.49998C11.2667 8.01332 10.8467 8.43332 10.3333 8.43332Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M10.3331 8.43335C10.3331 10.7667 8.46644 12.6333 6.13311 12.6333C3.79977 12.6333 1.93311 10.7667 1.93311 8.43335" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M8.79337 11.7L9.40003 14.5H2.8667L3.47337 11.7" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.86657 6.56667H2.3999V2.36667C2.3999 1.34 3.2399 0.5 4.26657 0.5H7.9999C9.02657 0.5 9.86657 1.34 9.86657 2.36667V6.56667Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.2666 2.3667H5.19993" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                8
              </li>
              <li class="d-inline-flex align-items-center gap-1">
                <svg width="18" height="18" viewBox="0 0 18 19" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M14.6104 13.6562H2.92285C2.33848 13.6562 1.86035 13.1219 1.86035 12.4688V10.0938C1.86035 8.7875 2.8166 7.71875 3.98535 7.71875H13.5479C14.7166 7.71875 15.6729 8.7875 15.6729 10.0938V12.4688C15.6729 13.1219 15.1947 13.6562 14.6104 13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M14.0791 7.71875H3.4541L4.5166 4.9875C4.83535 4.15625 5.5791 3.5625 6.4291 3.5625H11.051C11.901 3.5625 12.6447 4.15625 13.0166 4.9875L14.0791 7.71875Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M5.5791 13.6562H2.3916V14.8438C2.3916 15.4969 2.86973 16.0312 3.4541 16.0312H4.5166C5.10098 16.0312 5.5791 15.4969 5.5791 14.8438V13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M15.1416 13.6562H11.9541V14.8438C11.9541 15.4969 12.4322 16.0312 13.0166 16.0312H14.0791C14.6635 16.0312 15.1416 15.4969 15.1416 14.8438V13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1.86035 7.125H3.6666" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M14.0791 7.125H15.6729" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M11.4229 13.6562H6.11035L6.8541 11.9344C7.01348 11.5188 7.38535 11.2812 7.81035 11.2812H9.66973C10.0947 11.2812 10.4666 11.5188 10.626 11.9344L11.4229 13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.4541 10.6875H5.04785" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M12.4854 10.6875H14.0791" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                5
              </li>
              <li class="d-inline-flex align-items-center gap-1">
                <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><mask id="path-1-inside-1" fill="white"><rect x="3.7085" y="0.395874" width="9.76666" height="9.76666" rx="1"/></mask><rect x="3.7085" y="0.395874" width="9.76666" height="9.76666" rx="1" stroke="#5F5C6B" stroke-width="2.4" mask="url(#path-1-inside-1)"/><path d="M1.2666 2.83752V11.6042C1.2666 12.1565 1.71432 12.6042 2.2666 12.6042H11.0333" stroke="#5F5C6B" stroke-width="1.2"/></svg>
                600m²
              </li>
            </ul>

            <div class="proximities d-flex gap-1">
              <span class="badge rounded-pill bg-main-dark">Mercado</span>
              <span class="badge rounded-pill bg-main-dark">Escola</span>
              <span class="badge rounded-pill bg-main-dark">Farmácia</span>
              <span class="badge rounded-circle bg-main-dark">+</span>
            </div>                  
          </div>
        </div>
      </div>
      <div class="px-3">
        <div class="card imovel-card">
          
          <div class="imovel-card-img-group">
            <div class="imovel-card-slider slider-reloader">
              <div class="imovel-img">
                <img src="{{ asset('assets/img/house1.png') }}" class="card-img-top" alt="...">
              </div>
              <div class="imovel-img">
                <img src="{{ asset('assets/img/house1-inner.jfif') }}" class="card-img-top" alt="...">
              </div>
            </div>
            <a href="#" target="_blank" rel="noopener noreferrer">
              <span class="badge rounded-pill virtual-tour-tag">
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.06299 7.06787H8.84159V8.84647" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M2.43848 8.4907H4.21708V6.7121" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M8.84176 7.21011C8.59276 7.49469 8.34375 7.77926 8.05918 8.06384C5.56913 10.5539 2.61665 11.6922 1.47834 10.5539C0.340039 9.41558 1.44277 6.4631 3.96839 3.97305C6.49401 1.48301 9.41091 0.344704 10.5492 1.48301C11.0472 1.98102 11.1184 2.7636 10.8338 3.72405" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.21716 8.31348C4.11045 8.24233 4.0393 8.13562 3.93259 8.0289C1.44254 5.53886 0.304238 2.58638 1.44254 1.44807C2.58085 0.309766 5.53333 1.4125 8.02337 3.93812C10.5134 6.46373 11.6517 9.38064 10.5134 10.5189C9.90869 11.1237 8.80596 11.0881 7.52537 10.5545" stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Visita virtual
              </span>
            </a>
            <a data-bs-toggle="modal" href="#propertyDeleteModal" role="button">
              <span class="badge rounded-circle trash-tag">
                <svg width="14" height="14" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 3.5H1.91667H11.25" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.66699 3.50002V2.33335C3.66699 2.02393 3.78991 1.72719 4.0087 1.5084C4.22749 1.2896 4.52424 1.16669 4.83366 1.16669H7.16699C7.47641 1.16669 7.77316 1.2896 7.99195 1.5084C8.21074 1.72719 8.33366 2.02393 8.33366 2.33335V3.50002M10.0837 3.50002V11.6667C10.0837 11.9761 9.96074 12.2729 9.74195 12.4916C9.52316 12.7104 9.22641 12.8334 8.91699 12.8334H3.08366C2.77424 12.8334 2.47749 12.7104 2.2587 12.4916C2.03991 12.2729 1.91699 11.9761 1.91699 11.6667V3.50002H10.0837Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.83301 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.16699 6.41669V9.91669" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </span>
            </a>
            <a href="#" class="favorites-delete-button" data-property-code="037812">
              <span class="badge rounded-circle favorite-tag favorited">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="feather feather-heart"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
              </span>
            </a>              
          </div>
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
              <h6 class="imovel-type">Apartamento</h6>
              <span class="badge rounded-pill tag-cod-imovel">Cód.: 001001</span>
            </div>

            <h6 class="imovel-card-price">R$ 1.950.000,00</h6>
            <p class="imovel-card-location">São Paulo, Serra da Cantareira</p>

            <ul class="imovel-info list-inline">
              <li class="d-inline-flex align-items-center gap-1">
                <svg width="17" height="17" viewBox="0 0 18 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1 4.42297V14.2691" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M11.4614 0.730713V4.42302" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.61523 2.5769H13.3075" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1 9.34607H15.7692C16.4492 9.34607 17 9.89684 17 10.5768V14.2691" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1 11.8076H17" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1 6.88452V9.34606H5.30769C5.30769 7.98668 4.20554 6.88452 2.84615 6.88452H1Z" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                5
              </li>
              <li class="d-inline-flex align-items-center gap-1">
                <svg width="16" height="16" viewBox="0 0 12 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.3333 8.43332H1.93333C1.42 8.43332 1 8.01332 1 7.49998C1 6.98665 1.42 6.56665 1.93333 6.56665H10.3333C10.8467 6.56665 11.2667 6.98665 11.2667 7.49998C11.2667 8.01332 10.8467 8.43332 10.3333 8.43332Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M10.3331 8.43335C10.3331 10.7667 8.46644 12.6333 6.13311 12.6333C3.79977 12.6333 1.93311 10.7667 1.93311 8.43335" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M8.79337 11.7L9.40003 14.5H2.8667L3.47337 11.7" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.86657 6.56667H2.3999V2.36667C2.3999 1.34 3.2399 0.5 4.26657 0.5H7.9999C9.02657 0.5 9.86657 1.34 9.86657 2.36667V6.56667Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.2666 2.3667H5.19993" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                8
              </li>
              <li class="d-inline-flex align-items-center gap-1">
                <svg width="18" height="18" viewBox="0 0 18 19" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M14.6104 13.6562H2.92285C2.33848 13.6562 1.86035 13.1219 1.86035 12.4688V10.0938C1.86035 8.7875 2.8166 7.71875 3.98535 7.71875H13.5479C14.7166 7.71875 15.6729 8.7875 15.6729 10.0938V12.4688C15.6729 13.1219 15.1947 13.6562 14.6104 13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M14.0791 7.71875H3.4541L4.5166 4.9875C4.83535 4.15625 5.5791 3.5625 6.4291 3.5625H11.051C11.901 3.5625 12.6447 4.15625 13.0166 4.9875L14.0791 7.71875Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M5.5791 13.6562H2.3916V14.8438C2.3916 15.4969 2.86973 16.0312 3.4541 16.0312H4.5166C5.10098 16.0312 5.5791 15.4969 5.5791 14.8438V13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M15.1416 13.6562H11.9541V14.8438C11.9541 15.4969 12.4322 16.0312 13.0166 16.0312H14.0791C14.6635 16.0312 15.1416 15.4969 15.1416 14.8438V13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1.86035 7.125H3.6666" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M14.0791 7.125H15.6729" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M11.4229 13.6562H6.11035L6.8541 11.9344C7.01348 11.5188 7.38535 11.2812 7.81035 11.2812H9.66973C10.0947 11.2812 10.4666 11.5188 10.626 11.9344L11.4229 13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.4541 10.6875H5.04785" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M12.4854 10.6875H14.0791" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
                5
              </li>
              <li class="d-inline-flex align-items-center gap-1">
                <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><mask id="path-1-inside-1" fill="white"><rect x="3.7085" y="0.395874" width="9.76666" height="9.76666" rx="1"/></mask><rect x="3.7085" y="0.395874" width="9.76666" height="9.76666" rx="1" stroke="#5F5C6B" stroke-width="2.4" mask="url(#path-1-inside-1)"/><path d="M1.2666 2.83752V11.6042C1.2666 12.1565 1.71432 12.6042 2.2666 12.6042H11.0333" stroke="#5F5C6B" stroke-width="1.2"/></svg>
                600m²
              </li>
            </ul>

            <div class="proximities d-flex gap-1">
              <span class="badge rounded-pill bg-main-dark">Mercado</span>
              <span class="badge rounded-pill bg-main-dark">Escola</span>
              <span class="badge rounded-pill bg-main-dark">Farmácia</span>
              <span class="badge rounded-circle bg-main-dark">+</span>
            </div>                  
          </div>
        </div>
      </div>
    </div>
    
    <div class="d-lg-flex d-none justify-content-between align-items-center mt-3 main-carousel-style">
      <div id="du-favorites-listGrid-dots" class="main-dots-style d-flex align-items-center list-grid-dots"></div>
      <div id="du-favorites-listGrid-arrows" class="list-grid-arrows"></div>
    </div>

    <div id="du-favorites-dashboard-list" class="list-container d-lg-none">
      <div class="list row"></div>

      <div class="pagination-content justify-content-center mt-4">
        <a class="pagination-prev pagination-arrows disabled" href="#">
          <svg width="14" height="14" viewBox="0 0 8 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.608293 6.35835L6.10829 0.858352C6.29163 0.675018 6.47496 0.583352 6.74996 0.583352C7.02496 0.583352 7.20829 0.675018 7.39163 0.858352C7.75829 1.22502 7.75829 1.77502 7.39163 2.14169L2.53329 7.00002L7.39163 11.8584C7.75829 12.225 7.75829 12.775 7.39163 13.1417C7.02496 13.5084 6.47496 13.5084 6.10829 13.1417L0.608293 7.64169C0.241626 7.27502 0.241626 6.72502 0.608293 6.35835Z" fill="currentColor"/></svg>
        </a>
        <ul class="pagination"></ul>
        <a class="pagination-next pagination-arrows" href="#">
          <svg width="14" height="14" transform="rotate(180)" viewBox="0 0 8 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.608293 6.35835L6.10829 0.858352C6.29163 0.675018 6.47496 0.583352 6.74996 0.583352C7.02496 0.583352 7.20829 0.675018 7.39163 0.858352C7.75829 1.22502 7.75829 1.77502 7.39163 2.14169L2.53329 7.00002L7.39163 11.8584C7.75829 12.225 7.75829 12.775 7.39163 13.1417C7.02496 13.5084 6.47496 13.5084 6.10829 13.1417L0.608293 7.64169C0.241626 7.27502 0.241626 6.72502 0.608293 6.35835Z" fill="currentColor"/></svg>
        </a>
      </div>
    </div>

  </section>
</div>

@endsection