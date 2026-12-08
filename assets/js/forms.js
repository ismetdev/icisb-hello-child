/**
 * Send plugin forms without a page reload.
 *
 * A cached page can hold an old token, so a fresh one is fetched first. The JSON
 * route always answers 200; the status field tells the outcome.
 */
(function () {
  'use strict';

  document.querySelectorAll('form[data-icisb-form]').forEach(function (form) {
    var rest = form.getAttribute('data-rest');
    var box = form.querySelector('[data-icisb-result]');
    var button = form.querySelector('[type="submit"]');
    var sending = false;

    function field(name) {
      return form.querySelector('[name="' + name + '"]');
    }

    function clearErrors() {
      form.querySelectorAll('.icisb-field__error').forEach(function (el) {
        el.remove();
      });
      form.querySelectorAll('[aria-invalid]').forEach(function (el) {
        el.removeAttribute('aria-invalid');
        el.removeAttribute('aria-describedby');
      });
    }

    function showError(name, text) {
      var control = field(name);

      if (!control) {
        return;
      }

      var message = document.createElement('span');
      message.className = 'icisb-field__error';
      message.id = control.id + '-error';
      message.textContent = text;
      control.closest('.icisb-field').appendChild(message);
      control.setAttribute('aria-invalid', 'true');
      control.setAttribute('aria-describedby', message.id);
    }

    function show(status, message, errors) {
      var failed = status !== 'sent';

      box.classList.toggle('icisb-result--error', failed);
      box.setAttribute('role', failed ? 'alert' : 'status');
      box.querySelector('p').textContent = message;
      box.hidden = false;

      Object.keys(errors || {}).forEach(function (name) {
        showError(name, errors[name]);
      });

      var first = form.querySelector('[aria-invalid="true"]');
      (first || box).focus();
    }

    function freshToken() {
      return fetch(rest + 'token', { cache: 'no-store', credentials: 'omit' })
        .then(function (response) {
          return response.json();
        })
        .then(function (data) {
          if (data.token) {
            field('icisb_token').value = data.token;
          }
        })
        .catch(function () {
          /* Keep the printed token. The plugin reports it if it has expired. */
        });
    }

    function send() {
      var data = {};

      new FormData(form).forEach(function (value, key) {
        data[key] = value;
      });

      return fetch(rest + form.getAttribute('data-icisb-form'), {
        method: 'POST',
        credentials: 'omit',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(data)
      }).then(function (response) {
        return response.json();
      });
    }

    form.addEventListener('submit', function (event) {
      event.preventDefault();

      if (sending) {
        return;
      }

      sending = true;
      button.setAttribute('aria-disabled', 'true');
      box.hidden = true;
      clearErrors();

      freshToken()
        .then(send)
        .then(function (result) {
          if (!result.status) {
            throw new Error('no status');
          }

          if (result.status === 'sent') {
            form.reset();
          }

          show(result.status, result.message, result.errors);
        })
        .catch(function () {
          show('error', form.getAttribute('data-failed'));
        })
        .finally(function () {
          sending = false;
          button.removeAttribute('aria-disabled');
        });
    });
  });
})();
