var propertiesGroupBox = $('#properties-group-box');
var switchMap = $('#switchMap');
var switchMapMobile = $('#switchMapMobile');
var activeTabPane = $('.tab-pane.active')[0];

switchMap.on('change', function() {
  if($(this).val()) {
    propertiesGroupBox.toggleClass('delimited');
  }
});

switchMapMobile.on('change', function() {
  if($(this).val()) {
    $('.tab-pane.active').first().toggleClass('map-expanded');

    
    $('.imovel-card-map-group').slick({
      dots: false,
      arrows: false,
      variableWidth: true,
      infinite: false,
      centerMode: true,
      centerPadding: '0px',
    });

    $('.imovel-card-map-slider').slick({
      dots: true,
      arrows: true,
      swipe: false
    });
  }
});