/**
 * Mobile menu sheet. The Ultimate Addons menu button opens a dropdown. This adds
 * what a full-height sheet needs: Escape closes it, Tab stays inside it, the page
 * behind does not scroll, and focus returns to the button.
 */
(function () {
  'use strict';

  var root = document.documentElement;
  var text = window.icisbChildHeader || {};

  // Names for landmarks and the search box, which the add-on leaves unnamed.
  document.querySelectorAll('nav[class*="hfe-nav-menu__layout"]').forEach(function (nav) {
    if (!nav.hasAttribute('aria-label')) {
      nav.setAttribute('aria-label', nav.closest('.icisb-footer') ? text.footerMenu : text.mainMenu);
    }
  });

  document.querySelectorAll('.hfe-search-button-wrapper').forEach(function (form) {
    var input = form.querySelector('input[type="search"]');

    form.setAttribute('aria-label', text.siteSearch);

    if (input) {
      input.setAttribute('aria-label', text.search);
    }
  });

  // The add-on wraps a link in a button, which is invalid. The button is the one
  // control, so the parent text stops being a link. The first sub-menu link goes
  // to the parent page.
  function plainText(link) {
    link.removeAttribute('href');
    link.setAttribute('role', 'presentation');
    link.removeAttribute('aria-haspopup');
    link.removeAttribute('aria-expanded');
  }

  // The add-on adds ARIA to this text each time the sub-menu opens. The button holds the state.
  var plainObserver = new MutationObserver(function (records) {
    records.forEach(function (record) {
      plainText(record.target);
    });
  });

  document.querySelectorAll('.hfe-has-submenu-container > a').forEach(function (link) {
    plainText(link);
    plainObserver.observe(link, { attributes: true, attributeFilter: ['href', 'aria-haspopup', 'aria-expanded'] });
  });

  var toggle = document.querySelector('.icisb-mainbar .hfe-nav-menu__toggle');
  var header = document.getElementById('masthead');

  if (!toggle || !header) {
    return;
  }

  var focusable = 'a[href], button, [role="button"][tabindex="0"], input, [tabindex="0"]';

  function isOpen() {
    return toggle.classList.contains('hfe-active-menu');
  }

  function items() {
    var panel = toggle.nextElementSibling;
    var list = [toggle];

    if (panel) {
      panel.querySelectorAll(focusable).forEach(function (el) {
        if (el.offsetParent !== null) {
          list.push(el);
        }
      });
    }

    return list;
  }

  function sync() {
    var open = isOpen() && window.matchMedia('(max-width: 1024px)').matches;

    root.classList.toggle('icisb-menu-open', open);

    if (open) {
      root.style.setProperty('--icisb-sheet-top', Math.round(header.getBoundingClientRect().bottom) + 'px');
    }
  }

  new MutationObserver(sync).observe(toggle, { attributes: true, attributeFilter: ['class'] });
  window.addEventListener('resize', sync);

  document.addEventListener('keydown', function (event) {
    if (!root.classList.contains('icisb-menu-open')) {
      return;
    }

    if (event.key === 'Escape') {
      event.preventDefault();
      toggle.click();
      toggle.focus();
      return;
    }

    if (event.key === 'Tab') {
      var list = items();
      var first = list[0];
      var last = list[list.length - 1];

      if (event.shiftKey && document.activeElement === first) {
        event.preventDefault();
        last.focus();
      } else if (!event.shiftKey && document.activeElement === last) {
        event.preventDefault();
        first.focus();
      }
    }
  });
})();
