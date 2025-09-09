@extends('layouts.cms')

@section('content')

<div class="page-top d-flex flex-sm-row gap-sm-0 gap-3 flex-column justify-content-between">
  <div class="cms-white-card success-card">
    <div class="card-body">
      <svg width="86" height="86" viewBox="0 0 86 86" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M79.75 40.1649V43.4999C79.7456 51.317 77.2143 58.9231 72.5338 65.184C67.8534 71.445 61.2744 76.0252 53.7782 78.2416C46.2819 80.458 38.2701 80.1918 30.9375 77.4828C23.6048 74.7738 17.3444 69.767 13.0897 63.2093C8.83509 56.6516 6.81424 48.8942 7.32858 41.0941C7.84291 33.294 10.8649 25.8691 15.9438 19.9268C21.0227 13.9845 27.8863 9.8432 35.5112 8.12046C43.136 6.39773 51.1135 7.18591 58.2538 10.3674" stroke="#2DAF41" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/><path d="M79.75 14.5L43.5 50.7863L32.625 39.9113" stroke="#2DAF41" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/></svg>
      <h1 class="success-card-title">
        A página <span class="text-main">Nome da Página</span><br>
        foi alterada com sucesso!
      </h1>      
    </div>
    <div class="card-footer">
      <a class="btn bt-white rounded-pill du-white-btn" href="#">Acessar a página</a>
      <a class="btn bg-main-dark rounded-pill du-main-btn text-white" href="#">Alterar outras</a>
    </div>
  </div>
</div>

@endsection