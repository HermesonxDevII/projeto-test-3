

function generatePostsContent(contentArea, data) {
  let content = '';

  if (data.data.length === 0) {
    content = '<h5 class="text-center pt-lg-1 pt-4 no-post-founded">Nenhum post encontrado...</h5>';
  }

  $.each(data.data, function(i, item) {
      if (contentArea.find('.post-item-' + item.id).length) {
          return;
      }

      content +=
          `<div class="col-xl-3 col-lg-4 col-sm-6 post-item-${item.id}">
            <div class="card post-card">
              <a href="${item.url}" class="stretched-link"></a>
              
              <img class="post-card-img" src="${item.thumbnail}" class="card-img-top" alt="...">
              <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                  <span class="badge rounded-pill blog-tag">${item.main_category}</span>
                  <p class="post-card-date">${item.date}</p>
                </div>
                <h4 class="post-card-title">${ stringLimiter(item.title, 48) }</h4>                                       
                <a href="post-inside.php" class="post-card-link">
                  Ver mais
                  <svg width="18" height="8" viewBox="0 0 24 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M23.5303 6.53033C23.8232 6.23744 23.8232 5.76257 23.5303 5.46967L18.7574 0.696701C18.4645 0.403807 17.9896 0.403807 17.6967 0.696701C17.4038 0.989594 17.4038 1.46447 17.6967 1.75736L21.9393 6L17.6967 10.2426C17.4038 10.5355 17.4038 11.0104 17.6967 11.3033C17.9896 11.5962 18.4645 11.5962 18.7574 11.3033L23.5303 6.53033ZM-6.55671e-08 6.75L23 6.75L23 5.25L6.55671e-08 5.25L-6.55671e-08 6.75Z" fill="currentColor"/></svg>
                </a>
              </div>
            </div>
          </div>`;

  });

  return content;
}

var postsPage = 1;

function getPosts(hasFilter = false) {
    $('.no-post-founded').remove();

    $('.btn-load-more-posts')
        .html(
            `<div class="spinner-border text-light" role="status">
                <span class="visually-hidden">Carregando...</span>
            </div>`
        )
        .attr('disabled', true);

    let blogPostsRoute = $('.blog-posts-area').data('route');

    if (hasFilter) {
      $('.blog-posts-area').find('div').remove();
      $('.btn-load-more-posts').removeClass('d-none');

      postsPage = 1;
    }

    $.ajax({
        url: blogPostsRoute,
        method: 'GET',
        dataType: 'json',
        data: {
          page: postsPage,
          searchPost: $('#search-posts-input').val(),
          categoryPost: window.screen.width >= 992 
            ? $('#posts_category').val()
            : $('#posts_category_mobile').val()
        },
        success: function(data) {
          $('.btn-load-more-posts').html('Carregar mais').attr('disabled', false);
            $('.blog-posts-area').append(generatePostsContent(
                $('.blog-posts-area'),
                data
              )
            );

            if (data.current_page === data.last_page) {
                $('.btn-load-more-posts').addClass('d-none');
                return;
            }

            postsPage++;
        }
    });
}

const postCardTitles = document.querySelectorAll('.post-card-title');
const blogSliderTitle = document.querySelector('.blog-slider-title');

blogSliderTitle.innerText = stringLimiter(blogSliderTitle.innerText, 50);

for (let postCardTitle of postCardTitles) {
  postCardTitle.innerText = stringLimiter(postCardTitle.innerText, 50);
}

function stringLimiter(string, limit) {
  let aboveLimit = string.length > limit;
  let dotsOrEmpty = aboveLimit ? '...' : '';
  
  return string.substring(0, limit) + dotsOrEmpty;
}

$(document).on('submit', '#search-posts-form', function(event) {
  event.preventDefault();
  getPosts(true);
});

$(document).on('click', '.btn-load-more-posts', function() {
  getPosts();
});

if (window.screen.width >= 992) {
  $(document).on('change', '#posts_category', function() {
    $('#posts_category_mobile').selectpicker('val', $('#posts_category').val());
    
    getPosts(true);
  });
} else {
  $(document).on('change', '#posts_category_mobile', function() {
    $('#posts_category').selectpicker('val', $('#posts_category_mobile').val());
    
    getPosts(true);
  });
}
  
$(function() {
  getPosts();
});