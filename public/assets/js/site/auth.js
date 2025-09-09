function siteRegister() {
    const form = $('#form-cadastro-usuario');

    form.find('button[type="submit"]').prop('disabled', true);

    cleanErrorsInFormFields(form);

    $.ajax({
        url: form.attr('action'),
        method: 'POST',
        data: form.serialize(),
        dataType: 'json',
        success: function(data) {
            window.location.href = data.redirect_url;
        },
        error: function(error) {
            form.find('button[type="submit"]').attr('disabled', false);
            showErrorsInFormFields(form, error)
        }
    });
}

function siteLogin() {
    const form = $('#login-form');

    form.find('button[type="submit"]').prop('disabled', true);

    cleanErrorsInFormFields(form);

    $.ajax({
        url: form.attr('action'),
        method: 'POST',
        data: form.serialize(),
        dataType: 'json',
        success: function(data) {
            window.location.href = data.redirect_url;
        },
        error: function(error) {
            form.find('button[type="submit"]').attr('disabled', false);
            showErrorsInFormFields(form, error)
        }
    });
}

function siteSendResetPasswordEmail() {
    const form = $('#reset-password-link-form');

    form.find('button[type="submit"]').prop('disabled', true);

    $('#forgotPasswordModal .alert').hide();
    $('#forgotPasswordModal .alert .message').text('');

    cleanErrorsInFormFields(form);

    $.ajax({
        url: form.attr('action'),
        method: 'POST',
        data: form.serialize(),
        dataType: 'json',
        success: function(data) {
            form.find('button[type="submit"]').attr('disabled', false);

            $('#forgotPasswordModal .alert .message').text(data.message);
            $('#forgotPasswordModal .alert').fadeIn();
        },
        error: function(error) {
            form.find('button[type="submit"]').attr('disabled', false);
            showErrorsInFormFields(form, error)
        }
    });
}

$(document).on('submit', '#form-cadastro-usuario', function(event) {
    event.preventDefault();
    siteRegister();
});

$(document).on('submit', '#login-form', function(event) {
    event.preventDefault();
    siteLogin();
});

$(document).on('submit', '#reset-password-link-form', function(event) {
    event.preventDefault();
    siteSendResetPasswordEmail();
});
