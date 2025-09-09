lists.forEach(list => {
  list.on('updated', () => updatedList(list));
});

$('.pagination-prev').on('click', () => handlerPage(event, 'prev'));
$('.pagination-next').not('.disabled').on('click', () => handlerPage(event, 'next'));

/**
 * Função para atualizar a lista quando página é trocada
 * List list: objeto da lista
 *  **/
function updatedList(list) {
  let perPage = parseInt(list.page);
  let listContainer = $(list.listContainer);
  let paginationPrev = listContainer.find('.pagination-prev');
  let paginationNext = listContainer.find('.pagination-next');

  if (list.i === 1) {

    paginationPrev.addClass('disabled');
    paginationNext.removeClass('disabled');

  } else {
    
    paginationPrev.removeClass('disabled');

    if (list.i + perPage > list.matchingItems.length) {
      paginationNext.addClass('disabled')
    } else {
      paginationNext.removeClass('disabled');
    }
  }

  listContainer.find('.list').fadeOut();
  listContainer.find('.list').fadeIn();
  
  listContainer.find('.imovel-card-slider:not(.slick-initialized)').slick({
    dots: true,
    arrows: true
  });

  listContainer.find('.imovel-card-slider.slick-initialized').slick('refresh');
}

/**
 * Função para pegar o container da lista
 * String elementContainerId: id do container da lista
 *  **/
function getList(elementContainerId) {
  let listContainer = lists.find(list => {
    if (list.listContainer !== null) {
      return list.listContainer.id === elementContainerId;
    }
  });
  
  return listContainer;
}

/**
 * Função para mudar para página próxima ou anterior
 * Event event: Evento do clique;
 * String direction: Direção da mudança.
 *    => 'prev': página anterior;
 *    => 'next' ou sem declaração: próxima página.
 *  **/
async function handlerPage(event, direction) {
  event.preventDefault();

  let paginationClass = direction === 'prev' ? '.pagination-prev' : '.pagination-next';

  let target = $(event.target);
  let paginationArrow = target.closest('.pagination-content').find(paginationClass);
  let listContainerId = target.closest('.list-container').attr('id');
  let thisList = getList(listContainerId);
  let perPage = parseInt(thisList.page);

  if (paginationArrow.hasClass('disabled')) {
    return;
  }

  let i = thisList.i;

  if (direction === 'prev') {
    i-=perPage;
  } else {
    i+=perPage;
  }

  await thisList.show(i, perPage);
  
  $([document.documentElement, document.body]).animate({
    scrollTop: $(`#${listContainerId}`).offset().top - 100
  }, 200);
};
