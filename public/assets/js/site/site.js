var grecaptchaKeyMeta = $("meta[name='grecaptcha-key']");
var grecaptchaKey = grecaptchaKeyMeta.attr("content");

function addGoogleRecaptchaInput(form, callback) {
  grecaptcha.ready(function() {
    let grecaptchaAction = $(form).data('grecaptcha-action');

    $(form).find('input[name="grecaptcha"]').remove();

    grecaptcha.execute(grecaptchaKey, {action: grecaptchaAction})
      .then(async (token) => {
        input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'grecaptcha';
        input.value = token;

        await form.append(input);

        callback();
      });
  });
}