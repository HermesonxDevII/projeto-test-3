@extends('layouts.site')

@section('title', $post['title'])

@section('head')
  <meta name="description" content="{{ substr(strip_tags($post['content']), 0, 255).'...' }}">
  <link rel="canonical" href="{{ $post['url'] }}" />
  <link rel="image_src" href="{{ $post['thumbnail'] }}">

  <meta property="og:url" content="{{ $post['url'] }}"/>
  <meta property="og:type" content="article"/>
  <meta property="og:title" content="{{ $post['title'] }}"/>
  <meta property="og:description" content="{{ substr(strip_tags($post['content']), 0, 255).'...' }}"/>
  <meta property="og:image" content="{{ $post['thumbnail'] }}"/>
@endsection

@section('navbar')
  @php
    $darkMenu = false;
  @endphp
@endsection

@section('css')
<style>
  header { 
    position: relative; 
  }
  header .navbar {
    background-color: #FFF;
  }
  header .navbar .navbar-nav .nav-link {
    color: #000;
  }
</style>
@endsection

@section('content')
<div class="post-inside-slider mt-4">
  <img
    class="post-inside-slider-img"
    src="{{ $post['thumbnail'] }}"
    alt=""
    loading="lazy"
  >
</div>

<main>
  <div class="container">
    <div class="row px-sm-0 px-3 justify-content-lg-center">
      <div class="col-lg-10 px-lg-5">
        <section class="post-inside-content">
          <nav class="breadcrumb-infos" aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
              <li class="breadcrumb-item">
                <a href="{{ route('site.home.index') }}">
                  Mirantte Imóveis
                </a>
              </li>
              <li class="breadcrumb-item">
                <a href="{{ route('site.blog.index') }}">
                  Blog
                </a>
              </li>
              <li class="breadcrumb-item active" aria-current="page">{{ $post['title'] }}</li>
            </ol>
          </nav>

          <h1 class="post-inside-title">{{ $post['title'] }}</h1>

          <div class="post-inside-info d-flex flex-lg-row flex-column align-items-lg-center">
            
            <div class="d-flex align-items-center">
              <span class="badge rounded-pill blog-tag">{{ $post['main_category'] }}</span>
              <p class="post-card-date ms-3">{{ $post['date'] }}</p>
            </div>

            <span class="dot mx-4 d-lg-block d-none"></span>

            <div class="share-property-group d-flex align-items-center justify-content-lg-start justify-content-between">
              <p class="post-share-title">Compartilhe!</p>
              <div class="d-flex gap-2 ms-3 mb-0">
                
                <a href="https://api.whatsapp.com/send?text={{ $post['title'] }} | Mirantte Negócios Imobiliários - {{ $post['url'] }}" target="_blank" rel="noopener noreferrer">
                  <svg width="31" height="31" viewBox="0 0 63 63" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="31.5" cy="31.5" r="31.5" fill="#40C351"></circle><path d="M17.75 44.4772L19.7705 37.101C18.524 34.9425 17.8685 32.493 17.8692 29.9842C17.873 22.1355 24.26 15.75 32.1095 15.75C35.9188 15.7515 39.4932 17.2342 42.182 19.9245C44.87 22.6155 46.3505 26.1915 46.349 29.9955C46.346 37.8442 39.9575 44.2305 32.1095 44.2305C32.1088 44.2305 32.1095 44.2305 32.1095 44.2305H32.1035C29.7208 44.2297 27.3785 43.632 25.2987 42.4972L17.75 44.4772Z" fill="white"></path><path d="M17.7506 44.8523C17.6516 44.8523 17.5556 44.8133 17.4844 44.7413C17.3906 44.646 17.3539 44.5073 17.3891 44.379L19.3684 37.152C18.1414 34.9725 17.4941 32.4975 17.4956 29.985C17.4986 21.9285 24.0544 15.375 32.1102 15.375C36.0177 15.3765 39.6889 16.8983 42.4482 19.6598C45.2074 22.422 46.7262 26.0925 46.7246 29.9955C46.7216 38.0513 40.1651 44.6055 32.1102 44.6055C29.7184 44.6048 27.3521 44.0145 25.2521 42.8978L17.8459 44.8395C17.8144 44.8485 17.7829 44.8523 17.7506 44.8523Z" fill="white"></path><path d="M40.4814 21.624C38.2464 19.3875 35.2757 18.1553 32.1137 18.1545C25.5857 18.1545 20.2764 23.4615 20.2734 29.985C20.2727 32.2208 20.8982 34.3973 22.0832 36.282L22.3652 36.7298L21.1689 41.0955L25.6487 39.921L26.0814 40.1775C27.8979 41.256 29.9814 41.826 32.1054 41.8268H32.1099C38.6334 41.8268 43.9427 36.519 43.9449 29.9948C43.9457 26.8335 42.7164 23.8605 40.4814 21.624Z" fill="#40C351"></path><path fill-rule="evenodd" clip-rule="evenodd" d="M28.5503 24.0338C28.284 23.4413 28.0035 23.4293 27.7493 23.4188C27.5415 23.4098 27.3045 23.4105 27.0675 23.4105C26.8305 23.4105 26.445 23.4998 26.1188 23.856C25.7925 24.2123 24.873 25.0725 24.873 26.823C24.873 28.5735 26.148 30.2655 26.3258 30.5025C26.5035 30.7395 28.7873 34.4468 32.4038 35.8733C35.409 37.0583 36.021 36.8228 36.6735 36.7635C37.326 36.7043 38.7788 35.9033 39.075 35.0723C39.3713 34.2413 39.3713 33.5295 39.2828 33.381C39.1935 33.2325 38.9565 33.144 38.601 32.9655C38.2455 32.787 36.4958 31.9268 36.1695 31.8083C35.8433 31.6898 35.6063 31.6305 35.3685 31.9868C35.1315 32.3423 34.4498 33.144 34.242 33.381C34.0343 33.6188 33.8265 33.6488 33.471 33.4703C33.1155 33.2918 31.9695 32.9168 30.6098 31.7048C29.5523 30.762 28.8383 29.5973 28.6305 29.241C28.4228 28.8855 28.608 28.6928 28.7865 28.515C28.9463 28.3553 29.142 28.0995 29.3205 27.8918C29.4983 27.684 29.5575 27.5355 29.676 27.2985C29.7945 27.0608 29.7353 26.853 29.646 26.6753C29.5583 26.4968 28.8668 24.7373 28.5503 24.0338Z" fill="white"></path></svg>
                </a>
              
                <a href="http://www.facebook.com/share.php?u={{ $post['url'] }}" target="_blank" rel="noopener noreferrer">
                  <svg width="31" height="31" viewBox="0 0 31 31" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M15.5 31C24.0604 31 31 24.0604 31 15.5C31 6.93959 24.0604 0 15.5 0C6.93959 0 0 6.93959 0 15.5C0 24.0604 6.93959 31 15.5 31Z" fill="#3975EA"/><path fill-rule="evenodd" clip-rule="evenodd" d="M13.1555 24.4457V15.4995H11.3373V12.534H13.1555V10.7407C13.1555 8.32176 13.8787 6.57748 16.5272 6.57748H19.6779V9.53686H17.4593C16.3483 9.53686 16.0951 10.2751 16.0951 11.0483V12.534H19.5142L19.0475 15.4995H16.0951V24.4457H13.1555Z" fill="white"/></svg>
                </a>                  
              
                <a href="https://twitter.com/intent/tweet?text={{ $post['title'] }}&url={{ $post['url'] }}" target="_blank" rel="noopener noreferrer">
                  <svg width="31" height="31" viewBox="0 0 30 31" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M15 31C23.2843 31 30 24.0604 30 15.5C30 6.93959 23.2843 0 15 0C6.71573 0 0 6.93959 0 15.5C0 24.0604 6.71573 31 15 31Z" fill="#1CB7EB"/><path d="M23 9.94583C22.4375 10.2687 21.75 10.4625 21.125 10.5271C21.8125 10.075 22.3125 9.36458 22.5625 8.525C21.9375 8.9125 21.25 9.23541 20.4375 9.42916C19.8125 8.71875 19 8.26666 18.0625 8.26666C16.25 8.26666 14.75 9.88125 14.75 11.9479C14.75 12.2062 14.75 12.5292 14.8125 12.7875C12.0625 12.6583 9.625 11.1729 8 8.97708C7.6875 9.49375 7.5625 10.1396 7.5625 10.85C7.5625 12.1417 8.125 13.2396 9 13.8854C8.4375 13.8854 7.9375 13.6917 7.5 13.4333V13.4979C7.5 15.2417 8.625 16.7271 10.125 17.1146C9.875 17.1792 9.5625 17.2437 9.25 17.2437C9.0625 17.2437 8.8125 17.2437 8.625 17.1792C9.0625 18.6646 10.25 19.6979 11.6875 19.6979C10.5625 20.6667 9.125 21.2479 7.625 21.2479C7.375 21.2479 7.125 21.2479 6.8125 21.1833C8.25 22.2167 10 22.8625 11.875 22.8625C17.9375 22.8625 21.25 17.3083 21.25 12.4646C21.25 12.3354 21.25 12.1417 21.25 12.0125C22 11.3667 22.5625 10.7208 23 9.94583Z" fill="white"/></svg>
                </a>
                
              </div>
            </div>

          </div>

          <div class="post-text">
            {!! $post['content'] !!}
          </div>

        </section>
      </div>

      <div class="col-12 post-divisor-line mx-auto"></div>
    </div>
  </div>
</main>

<section class="related-posts">
  <div class="container">
    <div class="row px-sm-0 px-3">
      <div class="col-12">
        <h3 class="related-posts-title">Publicações relacionadas</h3>
        <div 
          class="related-posts-slider main-carousel-style"
          id="related-posts-container"
          data-route="{{ route('site.related-post-data.index', $post['id']) }}"
        ></div>
      </div>
    </div>
  </div>
</section>

@endsection

@section('js')
<script src="{{ mix('/js/site/blog/show.min.js') }}"></script>
<!-- <script src="{{ mix('/js/site/blog/slider-show.min.js') }}"></script> -->
@endsection