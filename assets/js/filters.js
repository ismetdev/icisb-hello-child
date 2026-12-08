/**
 * Programme filters: fetch the same address a plain submit would open and swap
 * only the results. Falls back to a normal page load on any problem.
 */
(function () {
  'use strict';

  document.querySelectorAll('form[data-icisb-filter]').forEach(function (form) {
    var id = form.getAttribute('data-icisb-filter');
    var results = document.getElementById(id);
    var status = form.closest('section, main').querySelector('[data-icisb-status]');
    var request = null;

    if (!results) {
      return;
    }

    function address() {
      var url = new URL(form.getAttribute('action'), window.location.href);

      new FormData(form).forEach(function (value, key) {
        if (value) {
          url.searchParams.set(key, value);
        }
      });

      return url;
    }

    function update() {
      var url = address();

      if (request) {
        request.abort();
      }

      request = new AbortController();
      results.setAttribute('aria-busy', 'true');

      fetch(url, { signal: request.signal, credentials: 'same-origin' })
        .then(function (response) {
          if (!response.ok) {
            throw new Error(response.status);
          }

          return response.text();
        })
        .then(function (html) {
          var fresh = new DOMParser().parseFromString(html, 'text/html').getElementById(id);

          if (!fresh) {
            throw new Error('missing results');
          }

          results.innerHTML = fresh.innerHTML;
          results.removeAttribute('aria-busy');
          status.textContent = fresh.getAttribute('data-status');
          window.history.replaceState(null, '', url);
        })
        .catch(function (error) {
          if (error.name !== 'AbortError') {
            window.location.assign(url);
          }
        });
    }

    form.addEventListener('change', update);

    form.addEventListener('submit', function (event) {
      event.preventDefault();
      update();
    });

    results.addEventListener('click', function (event) {
      if (!event.target.closest('[data-icisb-clear]')) {
        return;
      }

      event.preventDefault();
      form.querySelectorAll('select').forEach(function (select) {
        select.value = '';
      });
      form.querySelector('select').focus();
      update();
    });
  });
})();
