//monta o HTML dos imóveis para carousel
function generateRelatedPostsCarouselContent(data) {
  let content = '';

  $.each(data, function(i, item) {
    content +=`
      <div class="px-3">
        <div class="card post-card">
          <a href="${item.url}" class="stretched-link"></a>
          
          <img class="post-card-img" src="${item.thumbnail}" class="card-img-top" alt="..." loading="lazy">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
              <span class="badge rounded-pill blog-tag">${item.main_category}</span>
              <p class="post-card-date">${item.date}</p>
            </div>
            <h4 class="post-card-title">${ stringLimiter(item.title, 44) }</h4>                                       
            <a href="#" class="post-card-link">
              Ver mais
              <svg width="18" height="8" viewBox="0 0 24 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M23.5303 6.53033C23.8232 6.23744 23.8232 5.76257 23.5303 5.46967L18.7574 0.696701C18.4645 0.403807 17.9896 0.403807 17.6967 0.696701C17.4038 0.989594 17.4038 1.46447 17.6967 1.75736L21.9393 6L17.6967 10.2426C17.4038 10.5355 17.4038 11.0104 17.6967 11.3033C17.9896 11.5962 18.4645 11.5962 18.7574 11.3033L23.5303 6.53033ZM-6.55671e-08 6.75L23 6.75L23 5.25L6.55671e-08 5.25L-6.55671e-08 6.75Z" fill="currentColor"/></svg>
            </a>
          </div>
        </div>
      </div>`;
  });

  return content;
}

function getRelatedPosts() {
  const relatedPostsContainer = $('#related-posts-container');

  relatedPostsContainer.html(
      `<div class="d-flex justify-content-center align-items-center gap-2 spinner-content">
          <div class="spinner-border" role="status" aria-hidden="true">
          <span class="visually-hidden">Carregando...</span>
          </div>
      </div>`
  )

  $.ajax({
      url: relatedPostsContainer.data('route'),
      method: 'GET',
      dataType: 'json',
      success: function(data) {
          let content = generateRelatedPostsCarouselContent(data);

          relatedPostsContainer.html(content);
          
          // relatedPostsContainer.slick('refresh');

          relatedPostsContainer.slick({
            arrows: true,
            dots: false,
            infinite: false,
            slidesToShow: 4,
            slidesToScroll: 1,
            responsive:[
              {
                breakpoint: 1199,
                settings: {
                  slidesToShow: 3,
                }
              },
              {
                breakpoint: 991,
                settings: {
                  slidesToShow: 2,
                  arrows: false,
                  dots: true,
                }
              },
              
              {
                breakpoint: 575,
                settings: {
                  slidesToShow: 1,
                  arrows: false,
                  dots: true,
                }
              },
            ]
          });
      },
      error: function(error) {
          if (error.status === 404) {
              relatedPostsContainer.html(
                  `<div class="d-flex justify-content-center align-items-center gap-2">
                      Nenhum post encontrado.
                  </div>`
              )
          }
      }
  });
}

function stringLimiter(string, limit) {
  let aboveLimit = string.length > limit;
  let dotsOrEmpty = aboveLimit ? '...' : '';
  
  return string.substring(0, limit) + dotsOrEmpty;
}

$(function() {
  getRelatedPosts();
});