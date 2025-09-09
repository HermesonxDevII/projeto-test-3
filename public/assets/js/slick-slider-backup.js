$(document).ready(function(){

  $('.favorites-imovel-card-group').slick({
    infinite: false,
    dots: false,
    slidesToShow: 4,
    arrows: false,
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
          slidesToShow: 2
        }
      },
      {
        breakpoint: 767,
        settings: {
          slidesToShow: 1
        }
      },
    ]
  });

  $('.imovel-card-slider').slick({
    dots: true,
    arrows: true
  });

  $('.related-posts-slider').slick({
    arrows: true,
    dots: false,
    infinite: false,
    variableHeight: true,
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

  $('#contact-sent-listSlider').slick({
    arrows: true,
    dots: true,
    infinite: false,
    slidesToShow: 2,
    slidesToScroll: 1,
    variableHeight: true,
    appendArrows: "#contact-sent-listGrid-arrows",
    appendDots: "#contact-sent-listGrid-dots",
    responsive:[
      {
        breakpoint: 1199,
        settings: {
          slidesToShow: 1,
        }
      },
    ]
  });

  $('#contact-sent-gridSlider').slick({
    arrows: true,
    dots: true,
    infinite: false,
    slidesToShow: 3,
    slidesToScroll: 1,
    variableHeight: true,
    appendArrows: "#contact-sent-listGrid-arrows",
    appendDots: "#contact-sent-listGrid-dots",
    responsive:[
      {
        breakpoint: 1399,
        settings: {
          slidesToShow: 2,
        }
      },
    ]
  });

  $('#du-favorites-listSlider').slick({
    arrows: true,
    dots: true,
    infinite: false,
    slidesToShow: 2,
    slidesToScroll: 1,
    variableHeight: true,
    appendArrows: "#du-favorites-listGrid-arrows",
    appendDots: "#du-favorites-listGrid-dots",
    responsive:[
      {
        breakpoint: 1199,
        settings: {
          slidesToShow: 1,
        }
      },
    ]
  });

  $('#du-favorites-gridSlider').slick({
    infinite: false,
    dots: false,
    slidesToShow: 3,
    arrows: true,
    dots: true,
    responsive: [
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

  $('#du-favorites-tab-gridSlider').slick({
    arrows: true,
    dots: true,
    infinite: false,
    slidesToShow: 3,
    slidesToScroll: 1,
    variableHeight: true,
    appendDots: "#du-favorites-tab-listGrid-dots",
    appendArrows: "#du-favorites-tab-listGrid-arrows",
    responsive:[
      {
        breakpoint: 1399,
        settings: {
          slidesToShow: 2,
        }
      },
    ]
  });

  $('#du-discards-tab-gridSlider').slick({
    arrows: true,
    dots: true,
    infinite: false,
    slidesToShow: 3,
    slidesToScroll: 1,
    variableHeight: true,
    appendDots: "#du-discards-tab-listGrid-dots",
    appendArrows: "#du-discards-tab-listGrid-arrows",
    responsive:[
      {
        breakpoint: 1399,
        settings: {
          slidesToShow: 2,
        }
      },
    ]
  });
});
