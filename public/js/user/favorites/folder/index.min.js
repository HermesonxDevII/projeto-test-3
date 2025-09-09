function deleteFolder(url) {
    $('#deleteFolderModal .ok').prop('disabled', true);

    $.ajax({
        url: url,
        method: 'DELETE',
        dataType: 'json',
        success: function(data) {
            Toast.fire({
                icon: 'success',
                title: data.message
            });

            window.location.href = data.redirect_url;
        },
        error: function(error) {
            $('#deleteFolderModal .ok').prop('disabled', false);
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

            $('#favorite-properties-area').find('.property-item-' + data.imovel_id).remove();

            if (favoritePropertiesPage > 1) {
                favoritePropertiesPage--;
            }

            getFavoriteProperties();

            Toast.fire({
                icon: 'success',
                title: data.message
            });
        },
        error: function(error) {
            form.find('button[type="submit"]').attr('disabled', false);
            showErrorsInFormFields(form, error)
        }
    });
}

function getFoldersOptions() {
    $.ajax({
        url: $('#insertIntoFolderModal select').data('route'),
        method: 'GET',
        dataType: 'json',
        success: function(data) {
            populateFoldersSelect(data);
        }
    });
}

$(document).on('click', '.delete-folder-button', function() {
    const button = $(this);

    deleteFolderConfirmModal(function(confirmation) {
        if (confirmation) {
          const url = $(button).data('route-destroy');
          deleteFolder(url);
        }
    });
});

$(document).on('click', '.btn-load-more-favorite-properties', function() {
    getFavoriteProperties();
});

$(document).on('click', '.btn-load-more-trashed-properties', function() {
    getTrashedProperties();
});


$(document).on('click', '.open-folder-modal', function() {
    const route = $(this).data('route-store');
    const folderId = $(this).data('folder-id');
    openFolderModal(route, folderId);
});

$(document).on('submit', '.insert-into-folder-form', function(event) {
    event.preventDefault();
    addPropertyToFolder();
});

$(document).on('hidden.bs.modal', '#insertIntoFolderModal', function() {
    $(this).find('input[type="text"]').val('');
    $(this).find('button[type="submit"]').attr('disabled', false);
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

$(function() {
    getFoldersOptions();
    getFavoriteProperties();
});