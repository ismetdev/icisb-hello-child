/**
 * Motion and header state.
 *
 * 1. Adds .icisb-scrolled to the page after it scrolls, so the header can blur.
 * 2. Fades and raises elements with .icisb-reveal as they scroll into view,
 *    about 30ms apart (60ms at most) when several appear together.
 *
 * Only opacity and transform move, so nothing shifts the layout. Nothing is
 * hidden without this script, and reduced motion skips the reveal entirely.
 */
(function () {
  'use strict';

  var root = document.documentElement;
  var ticking = false;

  function markScroll() {
    root.classList.toggle('icisb-scrolled', window.scrollY > 8);
    ticking = false;
  }

  window.addEventListener('scroll', function () {
    if (!ticking) {
      ticking = true;
      window.requestAnimationFrame(markScroll);
    }
  }, { passive: true });
  markScroll();

  if (!('IntersectionObserver' in window) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    return;
  }

  function finish(event) {
    var item = event.currentTarget;

    if (event.propertyName !== 'opacity') {
      return;
    }

    // Give the element back to its own styles, for example a card hover.
    item.removeEventListener('transitionend', finish);
    item.classList.remove('icisb-reveal', 'is-in');
    item.style.transitionDelay = '';
  }

  var observer = new IntersectionObserver(function (entries) {
    var step = 0;

    entries.forEach(function (entry) {
      // Also show blocks the page jumped past, for example by an anchor link.
      if (!entry.isIntersecting && entry.boundingClientRect.top >= 0) {
        return;
      }

      var item = entry.target;

      item.style.transitionDelay = Math.min(step * 30, 60) + 'ms';
      item.addEventListener('transitionend', finish);
      item.classList.add('is-in');
      observer.unobserve(item);
      step += 1;
    });
  }, { rootMargin: '0px 0px -5% 0px' });

  // Older section blocks get the class here when they start below the first screen.
  document.querySelectorAll('.icisb-section > .icisb-wrap').forEach(function (block) {
    if (block.getBoundingClientRect().top > window.innerHeight) {
      block.classList.add('icisb-reveal');
    }
  });

  root.classList.add('icisb-motion');
  document.querySelectorAll('.icisb-reveal').forEach(function (item) {
    observer.observe(item);
  });
})();
