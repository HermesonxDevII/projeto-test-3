$(document).ready(function(){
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

  function multiSlideAdaptiveHeight(slider) {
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

      $('.slick-list', slider).height(tallestSlide + 20);

    }, 10);
  }

  const testimonialSlider = $('.testimonial-group').on('init', function(slick) {

    multiSlideAdaptiveHeight(this);

  }).on('beforeChange', function(slick, currentSlide, nextSlide) {

    multiSlideAdaptiveHeight(this);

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
    multiSlideAdaptiveHeight(testimonialSlider);
  });
});