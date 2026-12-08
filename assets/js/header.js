/**
 * Header: mobile sheet, dropdowns, search bar and scroll state.
 */
(function () {
  'use strict';

  var header = document.querySelector('.icisb-header');

  if (!header) {
    return;
  }

  var menuButton = header.querySelector('.icisb-header__menu-toggle');
  var panel = header.querySelector('.icisb-header__panel');
  var searchButton = header.querySelector('.icisb-header__search-toggle');
  var searchBar = header.querySelector('.icisb-header__searchbar');
  var wide = window.matchMedia('(min-width: 1320px)');

  function isOpen(button) {
    return button.getAttribute('aria-expanded') === 'true';
  }

  /* Everything outside the header is unreachable while the sheet is open. */
  function setBackground(inert) {
    var others = Array.prototype.filter.call(document.body.children, function (el) {
      return el !== header && el.id !== 'wpadminbar' && el.tagName !== 'SCRIPT';
    });

    others.concat(header.querySelector('.icisb-brand')).forEach(function (el) {
      el.inert = inert;
    });
  }

  function setMenu(open) {
    menuButton.setAttribute('aria-expanded', String(open));
    panel.classList.toggle('is-open', open);
    document.documentElement.classList.toggle('icisb-menu-open', open);
    setBackground(open);
  }

  function setSearch(open) {
    searchButton.setAttribute('aria-expanded', String(open));
    searchBar.classList.toggle('is-open', open);

    if (open) {
      searchBar.querySelector('input').focus();
    }
  }

  function setSubmenu(button, open) {
    button.setAttribute('aria-expanded', String(open));
    button.parentElement.classList.toggle('is-open', open);
  }

  function closeSubmenus(except) {
    header.querySelectorAll('.icisb-menu__toggle[aria-expanded="true"]').forEach(function (button) {
      if (button !== except) {
        setSubmenu(button, false);
      }
    });
  }

  /* Keep Tab inside the close button and the sheet. */
  function trapFocus(event) {
    var items = [menuButton].concat(
      Array.prototype.filter.call(panel.querySelectorAll('a[href], button, input'), function (el) {
        return el.getClientRects().length > 0;
      })
    );
    var first = items[0];
    var last = items[items.length - 1];

    if (event.shiftKey && document.activeElement === first) {
      event.preventDefault();
      last.focus();
    } else if (!event.shiftKey && document.activeElement === last) {
      event.preventDefault();
      first.focus();
    }
  }

  menuButton.addEventListener('click', function () {
    setMenu(!isOpen(menuButton));
  });

  searchButton.addEventListener('click', function () {
    closeSubmenus();
    setSearch(!isOpen(searchButton));
  });

  header.addEventListener('click', function (event) {
    var toggle = event.target.closest('.icisb-menu__toggle');

    if (toggle) {
      closeSubmenus(toggle);
      setSubmenu(toggle, !isOpen(toggle));
    } else if (isOpen(menuButton) && event.target.closest('a[href]')) {
      setMenu(false);
    }
  });

  document.addEventListener('click', function (event) {
    if (!header.contains(event.target)) {
      closeSubmenus();
    }
  });

  header.addEventListener('focusout', function (event) {
    var item = event.target.closest('.icisb-menu li.is-open');

    if (item && !item.contains(event.relatedTarget)) {
      setSubmenu(item.querySelector('.icisb-menu__toggle'), false);
    }
  });

  document.addEventListener('keydown', function (event) {
    if (event.key === 'Tab' && isOpen(menuButton)) {
      trapFocus(event);
      return;
    }

    if (event.key !== 'Escape') {
      return;
    }

    var submenu = header.querySelector('.icisb-menu__toggle[aria-expanded="true"]');

    if (isOpen(menuButton)) {
      setMenu(false);
      menuButton.focus();
    } else if (submenu) {
      setSubmenu(submenu, false);
      submenu.focus();
    } else if (isOpen(searchButton)) {
      setSearch(false);
      searchButton.focus();
    }
  });

  wide.addEventListener('change', function () {
    setMenu(false);
    setSearch(false);
    closeSubmenus();
  });

  function onScroll() {
    header.classList.toggle('is-scrolled', window.scrollY > 8);
  }

  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
})();
