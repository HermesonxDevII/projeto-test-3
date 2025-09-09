$(document).ready(function(){
  $('.slider-single').slick({
    slidesToShow: 1,
    slidesToScroll: 1,
    arrows: true,
    fade: false,
    infinite: false,
    variableHeight: false,
    responsive:[
      {
        breakpoint: 991,
        settings: {
          arrows: false,
          variableHeight: false,
        }
      },
    ]
  });

  $('.slider-nav')
    .on('init', function(event, slick) {
      $('.slider-nav .slick-slide.slick-current').addClass('is-active');
    })
    .slick({
      slidesToShow: 7,
      slidesToScroll: 1,
      dots: false,
      arrows: false,
      centerMode: true,
      focusOnSelect: false,
      infinite: false,
      variableHeight: true,
      variableWidth: true,
      responsive:[
        {
          breakpoint: 991,
          settings: {
            slidesToShow: 2,
            variableHeight: false,
            variableWidth: true,
          }
        },
      ]
    });

  $('.slider-single').on('afterChange', function(event, slick, currentSlide) {
    $('.slider-nav').slick('slickGoTo', currentSlide);
    var currrentNavSlideElem = '.slider-nav .slick-slide[data-slick-index="' + currentSlide + '"]';
    $('.slider-nav .slick-slide.is-active').removeClass('is-active');
    $(currrentNavSlideElem).addClass('is-active');
  });
  
  $('.slider-nav').on('click', '.slick-slide', function(event) {
    event.preventDefault();
    var goToSingleSlide = $(this).data('slick-index');

    $('.slider-single').slick('slickGoTo', goToSingleSlide);
  });

  $('.property-selected-galery-slider').slick({
    dots: true,
    arrows: false,
    infinite: false,
  });

  $('.property-features-slider').slick({
    infinite: false,
    dots: false,
    arrows: true,
    slidesToShow: 5,
    slidesToScroll: 5,
    responsive:[
      {
        breakpoint: 1399,
        settings: {
          slidesToShow: 4,
          slidesToScroll: 4,
          arrows: false,
          dots: true,
        }
      },
      {
        breakpoint: 1199,
        settings: {
          slidesToShow: 3,
          slidesToScroll: 3,
          arrows: false,
          dots: true,
        }
      },
      {
        breakpoint: 991,
        settings: {
          slidesToShow: 2,
          slidesToScroll: 2,
          arrows: false,
          dots: true,
        }
      },
    ]
  });
  
  $('.imovel-card-group').slick({
    infinite: false,
    dots: false,
    slidesToShow: 4,
    arrows: true,
    dots: true,
    responsive: [
      {
        breakpoint: 1399,
        settings: {
          slidesToShow: 3
        }
      },
      {
        breakpoint: 991,
        settings: {
          slidesToShow: 2,
          arrows: false
        }
      },
      {
        breakpoint: 767,
        settings: {
          slidesToShow: 1,
          arrows: false
        }
      },
    ]
  });
});
