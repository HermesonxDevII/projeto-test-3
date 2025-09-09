function setPropertyMediaTabs() {
  $('#map-box-tab > .nav-item:first-child > .nav-link').addClass('active');
  $('#map-box-tabContent > .tab-pane:first-child').addClass('show active');

  $('#plant-box-tab > .nav-item:last-child > .nav-link').addClass('');
  $('#plant-box-tabContent > .tab-pane:last-child').addClass('');
  
  $('.box-mobile-nav')
}

$(document).on('click', 'a[href="#property-media"]', function(e) {
  e.preventDefault();

  $('#mapa-box-mobile-nav').selectpicker('val', '#pills-tour-tab');

  let virtualTourEl = document.querySelector('#pills-tour-tab');
  let tab = new bootstrap.Tab(virtualTourEl);

  tab.show();

  let targetId = $(this).attr('href');

  $('html, body').animate({ scrollTop: $(targetId).offset().top }, 200);
});

// Select para trocar de tab no mobile - Início
$('.box-mobile-nav').on('changed.bs.select', function (e, clickedIndex, isSelected, previousValue) {
  let tabId = e.target.value;

  let someTabTriggerEl = document.querySelector(tabId);
  let tab = new bootstrap.Tab(someTabTriggerEl);

  tab.show()
});
  
$('button[role="tab"]').on('shown.bs.tab', function (e) {
  if($(e.target).parent().hasClass('pbt')){
    $('.launch-div-slider-tab').slick('setPosition');
  }
})

$(document).ready(function(){
  setPropertyMediaTabs();

    $('#sliderLaunch').slick({
      slidesToShow: 1,
      dots: true,
      arrows: false,
      infinite: true,
      // swipe: false,
      autoplay: true,
      autoplaySpeed: 5000,
      speed: 500,
      fade: true,
      cssEase: 'linear',
      pauseOnHover: false,
      appendDots: '#slider-launch-dots',
      responsive: [
        {
          breakpoint: 991,
          settings: {
            swipe: true,
          }
        },
      ]
    });

    $('#slider-launch').slick({
      slidesToShow: 1,
      dots: false,
      slidesToScroll: 1,
      arrows: true,
      dots: true,
      fade: false,
      infinite: false,
      variableHeight: false,
      responsive: [
        {
          breakpoint: 991,
          settings: {
            swipe: true,
          }
        },
      ]
    });

    
  $('.launch-div-slider-tab').slick({
    slidesToShow: 1,
    slidesToScroll: 1,
    arrows: true,
    dots: true,
    fade: false,
    infinite: false,
    variableHeight: false,
    responsive: [
      {
        breakpoint: 991,
        settings: {
          swipe: true,
        }
      },
    ]
  });

});

function getSimilarProperties() {
  const similarPropertiesContainer = $('.similar-properties-container');

  $.ajax({
      url: similarPropertiesContainer.data('route'),
      method: 'GET',
      dataType: 'json',
      success: function(data) {
          let content = generatePropertiesCarouselContent(data)

          if (content) {
              similarPropertiesContainer
                  .find('.imovel-card-group')
                  .html(content)
                  .slick('refresh')

              similarPropertiesContainer.find('.imovel-card-slider:not(.slick-initialized)').slick({
                  dots: true,
                  arrows: true
              });
          } else {
              $('.similar-properties-container').find('.spotlight-title').addClass('d-none');
          }
      }
  });
}


$(function() {
  getSimilarProperties();
});