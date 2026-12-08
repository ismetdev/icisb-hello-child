/**
 * Fade and rise sections as they scroll into view.
 *
 * Only blocks below the first screen are hidden, and only by this script, so
 * nothing is lost without it. Opacity and transform do not shift the layout.
 */
(function () {
  'use strict';

  if (!('IntersectionObserver' in window) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    return;
  }

  var observer = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      // Also show blocks the page jumped past, for example by an anchor link.
      if (entry.isIntersecting || entry.boundingClientRect.top < 0) {
        entry.target.classList.add('is-in');
        observer.unobserve(entry.target);
      }
    });
  }, { rootMargin: '0px 0px -8% 0px' });

  document.querySelectorAll('.icisb-section > .icisb-wrap').forEach(function (block) {
    if (block.getBoundingClientRect().top > window.innerHeight) {
      block.classList.add('icisb-reveal');
      observer.observe(block);
    }
  });
})();
