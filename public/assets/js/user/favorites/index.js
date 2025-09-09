function generateFoldersContent(data) {
    let content = '';

    $.each(data, function(i, item) {
        content += 
            `<div class="col-lg-4 du-folder-col">
                <div class="du-folder du-folder-item-${item.id}">
                    <div>
                        <h3 class="du-folder-title">${item.nome}</h3>
                        <p class="du-folder-qtd">${item.imovel_favoritos_count} imóveis</p>
                    </div>
                    <a class="stretched-link" href="${item.show_url}"></a>
                    <div class="dropdown folder-options-dropdown">
                        <button class="dropdown-toggle folder-options-btn no-icon" type="button" id="duFolderDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <svg width="4" height="18" viewBox="0 0 4 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2 10C2.55228 10 3 9.55228 3 9C3 8.44772 2.55228 8 2 8C1.44772 8 1 8.44772 1 9C1 9.55228 1.44772 10 2 10Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M2 3C2.55228 3 3 2.55228 3 2C3 1.44772 2.55228 1 2 1C1.44772 1 1 1.44772 1 2C1 2.55228 1.44772 3 2 3Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M2 17C2.55228 17 3 16.5523 3 16C3 15.4477 2.55228 15 2 15C1.44772 15 1 15.4477 1 16C1 16.5523 1.44772 17 2 17Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </button>
                        <ul id="navbar-dropdown-menu" class="dropdown-menu mt-1 dropdown-menu-end" aria-labelledby="duFolderDropdown">
                        <li>
                            <a
                                class="dropdown-item open-edit-folder-modal-button"
                                role="button"
                                data-folder-name="${item.nome}"
                                data-update-route="${item.update_url}"
                            >
                                Editar pasta
                            </a>
                        </li>
                        <li>
                            <a
                                class="dropdown-item delete-folder-button"
                                role="button"
                                data-route-destroy="${item.destroy_url}"
                            >
                            Excluir
                            </a>
                        </li>
                        </ul>
                    </div>
                </div>
            </div>`
    });

    return content;
}

function getFolders(showLoading = false) {
    if (showLoading) {
        $('.du-folders-group').html(
            `<div class="w-100 text-center">
                <div class="spinner-border" role="status">
                    <span class="visually-hidden">Carregando...</span>
                </div>
            </div>`
        );
    }

    $.ajax({
        url: $('.du-folders-group').data('route'),
        method: 'GET',
        dataType: 'json',
        success: function(data) {
            $('.du-folders-group').html(generateFoldersContent(data));
            populateFoldersSelect(data);

            if ($('.du-folder').length === 0) {
                $('.open-folder-modal').addClass('d-none');
            } else {
                $('.open-folder-modal').removeClass('d-none');
            }
        }
    });
}

var trashedPropertiesPage = 1;

function getTrashedProperties() {
    $('.btn-load-more-trashed-properties')
        .html(
            `<div class="spinner-border text-light" role="status">
                <span class="visually-hidden">Carregando...</span>
            </div>`
        )
        .attr('disabled', true);

    $.ajax({
        url: $('.trashed-properties-area').data('route'),
        method: 'GET',
        dataType: 'json',
        data: {
            page: trashedPropertiesPage
        },
        success: function(data) {
            $('.btn-load-more-trashed-properties').html('Carregar mais').attr('disabled', false);
            $('.trashed-properties-area').append(generatePropertiesContent(
                $('.trashed-properties-area'),
                data,
                ['trash']
            ));
            $('.trashed-properties-area').find('.slider-reloader').each(async function() {
                await $(this).slick({
                    dots: true,
                    arrows: true
                });
            });

            if (trashedPropertiesPage === data.last_page) {
                $('.btn-load-more-trashed-properties').addClass('d-none');
                return;
            }

            trashedPropertiesPage++;
        }
    });
}

function createFolder() {
    const form = $('.create-folder-form');

    form.find('button[type="submit"]').prop('disabled', true);

    cleanErrorsInFormFields(form);

    $.ajax({
        url: form.attr('action'),
        method: 'POST',
        data: form.serialize(),
        dataType: 'json',
        success: function(data) {
            $('#createFolderModal').modal('hide');

            Toast.fire({
                icon: 'success',
                title: data.message
            });

            getFolders();
        },
        error: function(error) {
            form.find('button[type="submit"]').attr('disabled', false);
            showErrorsInFormFields(form, error)
        }
    });
}

function updateFolder() {
    const form = $('.edit-folder-form');

    form.find('button[type="submit"]').prop('disabled', true);

    cleanErrorsInFormFields(form);

    $.ajax({
        url: form.attr('action'),
        method: 'POST',
        data: form.serialize(),
        dataType: 'json',
        success: function(data) {
            $('#editFolderModal').modal('hide');

            Toast.fire({
                icon: 'success',
                title: data.message
            });

            getFolders();
        },
        error: function(error) {
            form.find('button[type="submit"]').attr('disabled', false);
            showErrorsInFormFields(form, error)
        }
    });
}

function openEditFolderModal(folderName, updateRoute) {
    const modal = $('#editFolderModal');

    modal.find('.folder_name_input').val(folderName);
    modal.find('form').attr('action', updateRoute);

    modal.modal('show');
}

function deleteFolder(url) {
    $.ajax({
        url: url,
        method: 'DELETE',
        dataType: 'json',
        success: function(data) {
            $('#deleteFolderModal').modal('hide');

            Toast.fire({
                icon: 'success',
                title: data.message
            });

            $('.favorite-properties-area').html('');

            if (favoritePropertiesPage > 1) {
                favoritePropertiesPage--;
            }

            getFavoriteProperties();
            getFolders();
        }
    });
}
  
//remove o imóvel dos descartados e exclui o item da área de conteúdo
function removePropertyItemFromTrashedContentArea(url, button, contentArea) {
    $.ajax({
        url: url,
        method: 'DELETE',
        dataType: 'json',
        success: function(data) {
            contentArea.find('.property-item-' + data.imovel_id).remove();
            if (trashedPropertiesPage > 1) {
                trashedPropertiesPage--;
            }
            getTrashedProperties();

            Toast.fire({
                icon: 'success',
                title: data.message
            });
        },
        error: function(error) {
            if (error.responseJSON.message) {
            Toast.fire({
                icon: 'warning',
                title: error.responseJSON.message
            });
            }

            $(button).removeClass('processing');
        }
    });
}

function addPropertyToFolder() {
    const form = $('.insert-into-folder-form');

    form.find('button[type="submit"]').prop('disabled', true);

    cleanErrorsInFormFields(form);

    $.ajax({
        url: form.attr('action'),
        method: 'POST',
        data: form.serialize(),
        dataType: 'json',
        success: function(data) {
            $('#insertIntoFolderModal').modal('hide');

            Toast.fire({
                icon: 'success',
                title: data.message
            });

            getFolders();
        },
        error: function(error) {
            form.find('button[type="submit"]').attr('disabled', false);
            showErrorsInFormFields(form, error)
        }
    });
}

$(document).on('click', '.open-folder-modal', function() {
    const route = $(this).data('route-store');
    const folderId = $(this).data('folder-id');
    openFolderModal(route, folderId);
});

$(document).on('submit', '.insert-into-folder-form', function(event) {
    event.preventDefault();
    addPropertyToFolder();
});

$(document).on('hidden.bs.modal', '#createFolderModal, #editFolderModal, #insertIntoFolderModal', function() {
    $(this).find('input[type="text"]').val('');
    $(this).find('button[type="submit"]').attr('disabled', false);
});

$(document).on('submit', '.create-folder-form', function(event) {
    event.preventDefault();
    createFolder();
});

$(document).on('click', '.open-edit-folder-modal-button', function() {
    const folderName = $(this).data('folder-name');
    const updateRoute = $(this).data('update-route');
    openEditFolderModal(folderName, updateRoute);
});

$(document).on('submit', '.edit-folder-form', function(event) {
    event.preventDefault();
    updateFolder();
});

$(document).on('click', '.delete-folder-button', function() {
    const button = $(this);

    deleteFolderConfirmModal(function(confirmation) {
        if (confirmation) {
          const url = $(button).data('route-destroy');
          deleteFolder(url);
        }
    });
});

$(document).on('click', '.favorites-delete-button-from-content-area:not(.processing)', function() {
    $(this).addClass('processing');
  
    const button = this;
  
    confirmModal('Deseja remover o imóvel da sua lista de favoritos?', function(confirmation) {
        if (confirmation) {
            const url = $(button).data('route-destroy');
            const contentAreaId = $(button).data('content-area-id');
            removePropertyItemFromFavoritesContentArea(url, button, $('#' + contentAreaId));
            return;
        }
        $(button).removeClass('processing');
    });
});
  
$(document).on('click', '.trashed-delete-button-from-content-area:not(.processing)', function() {
    $(this).addClass('processing');
  
    const button = this;
  
    confirmModal('Você tem certeza que gostaria de incluir novamente esse imóvel nas suas futuras buscas?', function(confirmation) {
        if (confirmation) {
            const url = $(button).data('route-destroy');
            const contentAreaId = $(button).data('content-area-id');
            removePropertyItemFromTrashedContentArea(url, button, $('#' + contentAreaId));
            return;
        }
        $(button).removeClass('processing');
    });
});

$(document).on('click', '.btn-load-more-favorite-properties', function() {
    getFavoriteProperties();
});

$(document).on('click', '.btn-load-more-trashed-properties', function() {
    getTrashedProperties();
});

$(function() {
    getFolders(true);
    getFavoriteProperties();
    getTrashedProperties();
});