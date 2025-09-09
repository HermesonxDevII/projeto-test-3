$(document).ready(function(){
  $('#sliderHome').slick({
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
    appendDots: '#slider-home-dots',
    responsive: [
      {
        breakpoint: 991,
        settings: {
          swipe: true,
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

  $('.home-carroussel-card-group').slick({
    infinite: true,
    dots: false,
    arrows: true,
    slidesToShow: 3,
    slidesToScroll: 3,
    appendArrows: $('.carousel-arrows'),
    responsive:[      
      {
        breakpoint: 1199,
        settings: {
          slidesToShow: 3,
          slidesToScroll: 3
        }
      },
      {
        breakpoint: 991,
        settings: {
          arrows: false,
          dots: true,
          slidesToShow: 2,
          slidesToScroll: 2
        }
      },      
      {
        breakpoint: 767,
        settings: {
          arrows: false,
          dots: true,
          slidesToShow: 1,
          slidesToScroll: 1
        }
      },
    ]
  });
  
  $('.adm-card-group').slick({
    infinite: true,
    dots: false,
    arrows: true,
    slidesToShow: 3,
    slidesToScroll: 3,
    responsive:[      
      {
        breakpoint: 1199,
        settings: {
          slidesToShow: 3,
          slidesToScroll: 3
        }
      },
      {
        breakpoint: 991,
        settings: {
          arrows: false,
          dots: true,
          slidesToShow: 2,
          slidesToScroll: 2
        }
      },      
      {
        breakpoint: 767,
        settings: {
          arrows: false,
          dots: true,
          slidesToShow: 1,
          slidesToScroll: 1
        }
      },
    ]
  });

  $('.abroad-slider').slick({
    infinite: false,
    appendArrows: '.abroad-slider-arrows.d-lg-flex',
    variableWidth: true,
    responsive:[
      {
        breakpoint: 991,
        settings: {
          appendArrows: '.abroad-slider-arrows.d-lg-none',
        }
      },
    ]
  });
  
  function multiSlideAdaptiveHeight(slider, aditionalHeight = 0) {
    let activeSlides = [];
    let tallestSlide = 0;

    setTimeout(function() {

      $('.slick-track .slick-active', slider).each(function(item) {
        activeSlides[item] = $(this).outerHeight();
      });

      activeSlides.forEach(function(item) {
        if (item > tallestSlide) {
          tallestSlide = item;
        }
      });

      $('.slick-track .slick-active', slider).each(function(item) {
        $(this).height(tallestSlide);
      });

      $('.slick-list', slider).height(tallestSlide + aditionalHeight);

    }, 10);
  }

  const testimonialSlider = $('.testimonial-group').on('init', function(slick) {

    multiSlideAdaptiveHeight(this, 20);

  }).on('beforeChange', function(slick, currentSlide, nextSlide) {

    multiSlideAdaptiveHeight(this, 20);

  }).slick({
    infinite: false,
    dots: true,
    arrows: true,
    slidesToShow: 3,
    slidesToScroll: 3,
    responsive:[
      {
        breakpoint: 991,
        settings: {
          arrows: false,
          slidesToShow: 2,
          slidesToScroll: 2
        }
      },      
      {
        breakpoint: 767,
        settings: {
          arrows: false,
          slidesToShow: 1,
          slidesToScroll: 1
        }
      },
    ]
  });

  $(window).on('resize', function() {
    multiSlideAdaptiveHeight(testimonialSlider, 20);
  });

  // $('.testimonial-group').slick({
  //   infinite: false,
  //   dots: true,
  //   arrows: true,
  //   slidesToShow: 3,
  //   slidesToScroll: 3,
  //   adaptiveHeight: true,
  //   responsive:[
  //     {
  //       breakpoint: 991,
  //       settings: {
  //         arrows: false,
  //         slidesToShow: 2,
  //         slidesToScroll: 2
  //       }
  //     },      
  //     {
  //       breakpoint: 767,
  //       settings: {
  //         arrows: false,
  //         slidesToShow: 1,
  //         slidesToScroll: 1
  //       }
  //     },
  //   ]
  // });

});