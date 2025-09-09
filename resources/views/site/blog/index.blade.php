@extends('layouts.site')

@section('title', 'Blog')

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

@if (isset($mostRecentPosts[0]))
  <div class="blog-slider mt-4">
    <div class="container">
      <div class="row px-sm-0 px-3 align-items-lg-center">
        <div class="col-12">
          <h1 class="d-lg-none d-block">Blog Mirantte</h1>
        </div>
        <div class="col-lg-6 d-flex justify-content-lg-start justify-content-center">
          <a href="{{ route('site.blog.show', $mostRecentPosts[0]['slug']) }}">
            <img
              class="blog-slider-img img-fluid"
              src="{{ $mostRecentPosts[0]['thumbnail'] }}"
              alt=""
            >
          </a>
        </div>
        <div class="col-xxl-5 col-lg-6 ps-xxl-4 ps-lg-5">
          <h1 class="d-lg-block d-none">Blog Mirantte</h1>
          <a class="text-decoration-none" href="{{ route('site.blog.show', $mostRecentPosts[0]['slug']) }}">
            <span class="badge rounded-pill blog-tag">{{ $mostRecentPosts[0]['main_category'] }}</span>
            <h2 class="blog-slider-title">{{ $mostRecentPosts[0]['title'] }}</h2>
            <p class="blog-slider-description">
              @if(strlen(strip_tags($mostRecentPosts[0]['content'])) < 114)
                {{ strip_tags($mostRecentPosts[0]['content']) }}
              @else
                {{ mb_strimwidth(strip_tags($mostRecentPosts[0]['content']), 0, 112, "...") }}
              @endif
              <svg width="24" height="11" viewBox="0 0 24 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M23.5303 6.53033C23.8232 6.23744 23.8232 5.76257 23.5303 5.46967L18.7574 0.696701C18.4645 0.403807 17.9896 0.403807 17.6967 0.696701C17.4038 0.989594 17.4038 1.46447 17.6967 1.75736L21.9393 6L17.6967 10.2426C17.4038 10.5355 17.4038 11.0104 17.6967 11.3033C17.9896 11.5962 18.4645 11.5962 18.7574 11.3033L23.5303 6.53033ZM-6.55671e-08 6.75L23 6.75L23 5.25L6.55671e-08 5.25L-6.55671e-08 6.75Z" fill="currentColor"/></svg>
            </p>
          </a>
        </div>
      </div>
      <div class="row px-sm-0 px-3 align-items-lg-center">
        <div class="col-12">
          <nav class="breadcrumb-infos breadcrumb-white" aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
              <li class="breadcrumb-item">
                <a href="{{ route('site.home.index') }}">
                  Mirantte Imóveis
                </a>
              </li>          
              <li class="breadcrumb-item active" aria-current="page">Blog</li>
            </ol>
          </nav>
        </div>      
      </div>
    </div>
  </div>
@endif


<main>
  <div class="container">
    <div class="row px-sm-0 px-3">
      <div class="col-12">
        <section class="latest-posts">
          <h3 class="blog-posts-title">Publicações mais recentes</h3>

          <div class="row">
            @forelse ($mostRecentPosts as $index => $mostRecentPost)
              @if ($index > 0)
                <div class="col-lg-4">
                  <div class="card post-card">
                    <a href="{{ route('site.blog.show', $mostRecentPost['slug']) }}" class="stretched-link"></a>

                    <div class="post-card-horizontal d-flex flex-lg-row flex-column h-100">
                      <img
                        class="post-card-img"
                        src="{{ $mostRecentPost['thumbnail'] }}"
                        alt="..."
                        loading="lazy"
                      >
                      <div class="card-body"> 
                        <h4 class="post-card-title">{{ $mostRecentPost['title'] }}</h4>
                        <p class="post-card-link">
                          Ver mais
                          <svg width="18" height="8" viewBox="0 0 24 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M23.5303 6.53033C23.8232 6.23744 23.8232 5.76257 23.5303 5.46967L18.7574 0.696701C18.4645 0.403807 17.9896 0.403807 17.6967 0.696701C17.4038 0.989594 17.4038 1.46447 17.6967 1.75736L21.9393 6L17.6967 10.2426C17.4038 10.5355 17.4038 11.0104 17.6967 11.3033C17.9896 11.5962 18.4645 11.5962 18.7574 11.3033L23.5303 6.53033ZM-6.55671e-08 6.75L23 6.75L23 5.25L6.55671e-08 5.25L-6.55671e-08 6.75Z" fill="currentColor"/></svg>
                        </p>
                      </div>
                    </div>
                  </div>
                </div>
              @endif
            @empty
              <p class="text-center">Nenhuma publicação recente</p>
            @endforelse
            <!-- <div class="col-lg-4">
              <div class="card post-card">
                <a href="post" class="stretched-link"></a>

                <div class="post-card-horizontal d-flex flex-lg-row flex-column">
                  <img class="post-card-img" src="./assets/img/latest-posts-img-2.png" class="card-img-top" alt="...">
                  <div class="card-body"> 
                    <h4 class="post-card-title">Phasellus iaculis iaculis ex id venenatis lorem ipsum dolor sit amet consectetur</h4>                                       
                    <p class="post-card-link">
                      Ver mais
                      <svg width="18" height="8" viewBox="0 0 24 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M23.5303 6.53033C23.8232 6.23744 23.8232 5.76257 23.5303 5.46967L18.7574 0.696701C18.4645 0.403807 17.9896 0.403807 17.6967 0.696701C17.4038 0.989594 17.4038 1.46447 17.6967 1.75736L21.9393 6L17.6967 10.2426C17.4038 10.5355 17.4038 11.0104 17.6967 11.3033C17.9896 11.5962 18.4645 11.5962 18.7574 11.3033L23.5303 6.53033ZM-6.55671e-08 6.75L23 6.75L23 5.25L6.55671e-08 5.25L-6.55671e-08 6.75Z" fill="currentColor"/></svg>
                    </p>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="card post-card">
                <a href="post" class="stretched-link"></a>

                <div class="post-card-horizontal d-flex flex-lg-row flex-column">
                  <img class="post-card-img" src="./assets/img/latest-posts-img-3.png" class="card-img-top" alt="...">
                  <div class="card-body"> 
                    <h4 class="post-card-title">Phasellus iaculis iaculis ex id venenatis lorem ipsum dolor sit amet consectetur</h4>                                       
                    <p class="post-card-link">
                      Ver mais
                      <svg width="18" height="8" viewBox="0 0 24 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M23.5303 6.53033C23.8232 6.23744 23.8232 5.76257 23.5303 5.46967L18.7574 0.696701C18.4645 0.403807 17.9896 0.403807 17.6967 0.696701C17.4038 0.989594 17.4038 1.46447 17.6967 1.75736L21.9393 6L17.6967 10.2426C17.4038 10.5355 17.4038 11.0104 17.6967 11.3033C17.9896 11.5962 18.4645 11.5962 18.7574 11.3033L23.5303 6.53033ZM-6.55671e-08 6.75L23 6.75L23 5.25L6.55671e-08 5.25L-6.55671e-08 6.75Z" fill="currentColor"/></svg>
                    </p>
                  </div>
                </div>
              </div>
            </div> -->
          </div>
          

        </section>

        <section class="all-posts">
          <div class="d-flex flex-lg-row flex-column justify-content-lg-between align-items-lg-center">
            <h3 class="blog-posts-title">Todas publicações</h3>
            <div class="d-flex flex-lg-row flex-column align-items-lg-center gap-lg-4">
              <form class="form-ajax" id="search-posts-form">
                <div class="input-group posts-search-input-group">
                  <input
                    type="text"
                    class="form-control"
                    id="search-posts-input"
                    placeholder="Faça uma busca"
                    aria-label="Faça uma busca"
                  >
                  <span class="input-group-text">
                    <button class="border-0 bg-transparent text-reset" type="submit">
                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                    </button>
                  </span>
                </div>
              </form>

              <!-- <span class="vertical-line d-lg-block d-none"></span>
              <div class="d-lg-flex d-none align-items-center">
                <label class="all-posts-category-label me-lg-2">Categorias:</label>
                <select
                  id="posts_category"
                  class="selectpicker posts_category posts-category-select"
                  data-width="fit"
                  data-dropdownAlignRight=true
                >
                  <option value="all">Todas</option>
                  @foreach ($categories as $category)
                    <option value="{{ $category->slug }}">{{ $category->name }}</option>
                  @endforeach
                </select>
              </div>
              <select
                id="posts_category_mobile"
                class="d-lg-none d-block selectpicker posts_category_mobile posts-category-select"
                data-width="fit"
              >
                <option value="all">Todas</option>
                @foreach ($categories as $category)
                  <option value="{{ $category->slug }}">{{ $category->name }}</option>
                @endforeach
              </select> -->
            </div>
          </div>

          <!-- <div class="row">
            <div class="col-xl-3 col-lg-4 col-sm-6">
              <div class="card post-card">
                <a href="post" class="stretched-link"></a>
                
                <img class="post-card-img" src="./assets/img/latest-posts-img-1.png" class="card-img-top" alt="...">
                <div class="card-body">
                  <div class="d-flex justify-content-between align-items-center">
                    <span class="badge rounded-pill blog-tag">Dicas</span>
                    <p class="post-card-date">10 Jun 2021</p>
                  </div>
                  <h4 class="post-card-title">Phasellus iaculis iaculis ex id venenatis lorem ipsum dolor sit amet consectetur</h4>                                       
                  <a href="post-inside.php" class="post-card-link">
                    Ver mais
                    <svg width="18" height="8" viewBox="0 0 24 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M23.5303 6.53033C23.8232 6.23744 23.8232 5.76257 23.5303 5.46967L18.7574 0.696701C18.4645 0.403807 17.9896 0.403807 17.6967 0.696701C17.4038 0.989594 17.4038 1.46447 17.6967 1.75736L21.9393 6L17.6967 10.2426C17.4038 10.5355 17.4038 11.0104 17.6967 11.3033C17.9896 11.5962 18.4645 11.5962 18.7574 11.3033L23.5303 6.53033ZM-6.55671e-08 6.75L23 6.75L23 5.25L6.55671e-08 5.25L-6.55671e-08 6.75Z" fill="currentColor"/></svg>
                  </a>
                </div>
              </div>
            </div>
            <div class="col-xl-3 col-lg-4 col-sm-6">
              <div class="card post-card">
                <a href="post" class="stretched-link"></a>
                
                <img class="post-card-img" src="./assets/img/latest-posts-img-1.png" class="card-img-top" alt="...">
                <div class="card-body">
                  <div class="d-flex justify-content-between align-items-center">
                    <span class="badge rounded-pill blog-tag">Dicas</span>
                    <p class="post-card-date">10 Jun 2021</p>
                  </div>
                  <h4 class="post-card-title">Phasellus iaculis iaculis ex id venenatis lorem ipsum dolor sit amet consectetur</h4>                                       
                  <a href="post-inside.php" class="post-card-link">
                    Ver mais
                    <svg width="18" height="8" viewBox="0 0 24 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M23.5303 6.53033C23.8232 6.23744 23.8232 5.76257 23.5303 5.46967L18.7574 0.696701C18.4645 0.403807 17.9896 0.403807 17.6967 0.696701C17.4038 0.989594 17.4038 1.46447 17.6967 1.75736L21.9393 6L17.6967 10.2426C17.4038 10.5355 17.4038 11.0104 17.6967 11.3033C17.9896 11.5962 18.4645 11.5962 18.7574 11.3033L23.5303 6.53033ZM-6.55671e-08 6.75L23 6.75L23 5.25L6.55671e-08 5.25L-6.55671e-08 6.75Z" fill="currentColor"/></svg>
                  </a>
                </div>
              </div>
            </div>
            <div class="col-xl-3 col-lg-4 col-sm-6">
              <div class="card post-card">
                <a href="post" class="stretched-link"></a>
                
                <img class="post-card-img" src="./assets/img/latest-posts-img-1.png" class="card-img-top" alt="...">
                <div class="card-body">
                  <div class="d-flex justify-content-between align-items-center">
                    <span class="badge rounded-pill blog-tag">Dicas</span>
                    <p class="post-card-date">10 Jun 2021</p>
                  </div>
                  <h4 class="post-card-title">Phasellus iaculis iaculis ex id venenatis lorem ipsum dolor sit amet consectetur</h4>                                       
                  <a href="post-inside.php" class="post-card-link">
                    Ver mais
                    <svg width="18" height="8" viewBox="0 0 24 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M23.5303 6.53033C23.8232 6.23744 23.8232 5.76257 23.5303 5.46967L18.7574 0.696701C18.4645 0.403807 17.9896 0.403807 17.6967 0.696701C17.4038 0.989594 17.4038 1.46447 17.6967 1.75736L21.9393 6L17.6967 10.2426C17.4038 10.5355 17.4038 11.0104 17.6967 11.3033C17.9896 11.5962 18.4645 11.5962 18.7574 11.3033L23.5303 6.53033ZM-6.55671e-08 6.75L23 6.75L23 5.25L6.55671e-08 5.25L-6.55671e-08 6.75Z" fill="currentColor"/></svg>
                  </a>
                </div>
              </div>
            </div>
            <div class="col-xl-3 col-lg-4 col-sm-6">
              <div class="card post-card">
                <a href="post" class="stretched-link"></a>
                
                <img class="post-card-img" src="./assets/img/latest-posts-img-1.png" class="card-img-top" alt="...">
                <div class="card-body">
                  <div class="d-flex justify-content-between align-items-center">
                    <span class="badge rounded-pill blog-tag">Dicas</span>
                    <p class="post-card-date">10 Jun 2021</p>
                  </div>
                  <h4 class="post-card-title">Phasellus iaculis iaculis ex id venenatis lorem ipsum dolor sit amet consectetur</h4>                                       
                  <a href="post-inside.php" class="post-card-link">
                    Ver mais
                    <svg width="18" height="8" viewBox="0 0 24 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M23.5303 6.53033C23.8232 6.23744 23.8232 5.76257 23.5303 5.46967L18.7574 0.696701C18.4645 0.403807 17.9896 0.403807 17.6967 0.696701C17.4038 0.989594 17.4038 1.46447 17.6967 1.75736L21.9393 6L17.6967 10.2426C17.4038 10.5355 17.4038 11.0104 17.6967 11.3033C17.9896 11.5962 18.4645 11.5962 18.7574 11.3033L23.5303 6.53033ZM-6.55671e-08 6.75L23 6.75L23 5.25L6.55671e-08 5.25L-6.55671e-08 6.75Z" fill="currentColor"/></svg>
                  </a>
                </div>
              </div>
            </div>
            <div class="col-xl-3 col-lg-4 col-sm-6">
              <div class="card post-card">
                <a href="post" class="stretched-link"></a>
                
                <img class="post-card-img" src="./assets/img/latest-posts-img-1.png" class="card-img-top" alt="...">
                <div class="card-body">
                  <div class="d-flex justify-content-between align-items-center">
                    <span class="badge rounded-pill blog-tag">Dicas</span>
                    <p class="post-card-date">10 Jun 2021</p>
                  </div>
                  <h4 class="post-card-title">Phasellus iaculis iaculis ex id venenatis lorem ipsum dolor sit amet consectetur</h4>                                       
                  <a href="post-inside.php" class="post-card-link">
                    Ver mais
                    <svg width="18" height="8" viewBox="0 0 24 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M23.5303 6.53033C23.8232 6.23744 23.8232 5.76257 23.5303 5.46967L18.7574 0.696701C18.4645 0.403807 17.9896 0.403807 17.6967 0.696701C17.4038 0.989594 17.4038 1.46447 17.6967 1.75736L21.9393 6L17.6967 10.2426C17.4038 10.5355 17.4038 11.0104 17.6967 11.3033C17.9896 11.5962 18.4645 11.5962 18.7574 11.3033L23.5303 6.53033ZM-6.55671e-08 6.75L23 6.75L23 5.25L6.55671e-08 5.25L-6.55671e-08 6.75Z" fill="currentColor"/></svg>
                  </a>
                </div>
              </div>
            </div>
            <div class="col-xl-3 col-lg-4 col-sm-6">
              <div class="card post-card">
                <a href="post" class="stretched-link"></a>
                
                <img class="post-card-img" src="./assets/img/latest-posts-img-1.png" class="card-img-top" alt="...">
                <div class="card-body">
                  <div class="d-flex justify-content-between align-items-center">
                    <span class="badge rounded-pill blog-tag">Dicas</span>
                    <p class="post-card-date">10 Jun 2021</p>
                  </div>
                  <h4 class="post-card-title">Phasellus iaculis iaculis ex id venenatis lorem ipsum dolor sit amet consectetur</h4>                                       
                  <a href="post-inside.php" class="post-card-link">
                    Ver mais
                    <svg width="18" height="8" viewBox="0 0 24 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M23.5303 6.53033C23.8232 6.23744 23.8232 5.76257 23.5303 5.46967L18.7574 0.696701C18.4645 0.403807 17.9896 0.403807 17.6967 0.696701C17.4038 0.989594 17.4038 1.46447 17.6967 1.75736L21.9393 6L17.6967 10.2426C17.4038 10.5355 17.4038 11.0104 17.6967 11.3033C17.9896 11.5962 18.4645 11.5962 18.7574 11.3033L23.5303 6.53033ZM-6.55671e-08 6.75L23 6.75L23 5.25L6.55671e-08 5.25L-6.55671e-08 6.75Z" fill="currentColor"/></svg>
                  </a>
                </div>
              </div>
            </div>
            <div class="col-xl-3 col-lg-4 col-sm-6">
              <div class="card post-card">
                <a href="post" class="stretched-link"></a>
                
                <img class="post-card-img" src="./assets/img/latest-posts-img-1.png" class="card-img-top" alt="...">
                <div class="card-body">
                  <div class="d-flex justify-content-between align-items-center">
                    <span class="badge rounded-pill blog-tag">Dicas</span>
                    <p class="post-card-date">10 Jun 2021</p>
                  </div>
                  <h4 class="post-card-title">Phasellus iaculis iaculis ex id venenatis lorem ipsum dolor sit amet consectetur</h4>                                       
                  <a href="post-inside.php" class="post-card-link">
                    Ver mais
                    <svg width="18" height="8" viewBox="0 0 24 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M23.5303 6.53033C23.8232 6.23744 23.8232 5.76257 23.5303 5.46967L18.7574 0.696701C18.4645 0.403807 17.9896 0.403807 17.6967 0.696701C17.4038 0.989594 17.4038 1.46447 17.6967 1.75736L21.9393 6L17.6967 10.2426C17.4038 10.5355 17.4038 11.0104 17.6967 11.3033C17.9896 11.5962 18.4645 11.5962 18.7574 11.3033L23.5303 6.53033ZM-6.55671e-08 6.75L23 6.75L23 5.25L6.55671e-08 5.25L-6.55671e-08 6.75Z" fill="currentColor"/></svg>
                  </a>
                </div>
              </div>
            </div>
            <div class="col-xl-3 col-lg-4 col-sm-6">
              <div class="card post-card">
                <a href="post" class="stretched-link"></a>
                
                <img class="post-card-img" src="./assets/img/latest-posts-img-1.png" class="card-img-top" alt="...">
                <div class="card-body">
                  <div class="d-flex justify-content-between align-items-center">
                    <span class="badge rounded-pill blog-tag">Dicas</span>
                    <p class="post-card-date">10 Jun 2021</p>
                  </div>
                  <h4 class="post-card-title">Phasellus iaculis iaculis ex id venenatis lorem ipsum dolor sit amet consectetur</h4>                                       
                  <a href="post-inside.php" class="post-card-link">
                    Ver mais
                    <svg width="18" height="8" viewBox="0 0 24 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M23.5303 6.53033C23.8232 6.23744 23.8232 5.76257 23.5303 5.46967L18.7574 0.696701C18.4645 0.403807 17.9896 0.403807 17.6967 0.696701C17.4038 0.989594 17.4038 1.46447 17.6967 1.75736L21.9393 6L17.6967 10.2426C17.4038 10.5355 17.4038 11.0104 17.6967 11.3033C17.9896 11.5962 18.4645 11.5962 18.7574 11.3033L23.5303 6.53033ZM-6.55671e-08 6.75L23 6.75L23 5.25L6.55671e-08 5.25L-6.55671e-08 6.75Z" fill="currentColor"/></svg>
                  </a>
                </div>
              </div>
            </div>
          </div> -->

          <div class="row blog-posts-area" data-route="{{ route('site.post-data.index') }}"></div>

          <a class="btn btn-main rounded-pill btn-load-more-posts">Carregar mais</a>

        </section>
      </div>
    </div>
  </div>
</main>

@endsection

@section('js')
  <script src="{{ mix('/js/site/blog/index.min.js') }}"></script>
@endsection