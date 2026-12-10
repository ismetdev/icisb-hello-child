/**
 * Hero slider. Plain JavaScript, no library.
 */
(function () {
  'use strict';

  var text = window.icisbChildHero || {};
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)');

  document.querySelectorAll('.icisb-hero').forEach(function (root) {
    var slides = Array.prototype.slice.call(root.querySelectorAll('.icisb-hero__slide'));
    var dots = Array.prototype.slice.call(root.querySelectorAll('.icisb-hero__dot'));
    var pause = root.querySelector('.icisb-hero__pause');
    var seconds = parseInt(root.getAttribute('data-seconds'), 10) || 7;
    var index = 0;
    var timer = 0;
    var userPaused = false;
    var hold = false;

    root.style.setProperty('--icisb-hero-time', seconds + 's');

    if (slides.length < 2) {
      return;
    }

    function show(next) {
      slides[index].classList.remove('is-active');
      slides[index].setAttribute('inert', '');
      dots[index].removeAttribute('aria-current');
      index = (next + slides.length) % slides.length;
      slides[index].classList.add('is-active');
      slides[index].removeAttribute('inert');
      dots[index].setAttribute('aria-current', 'true');
      schedule();
    }

    function running() {
      return root.getAttribute('data-autoplay') === '1' && !userPaused && !hold && !reduce.matches && !document.hidden;
    }

    // Restart the countdown and the progress bar for the current slide.
    function schedule() {
      window.clearTimeout(timer);
      root.classList.remove('is-running');

      if (!running()) {
        return;
      }

      void root.offsetWidth;
      root.classList.add('is-running');
      timer = window.setTimeout(function () {
        show(index + 1);
      }, seconds * 1000);
    }

    function setLive() {
      root.querySelector('.icisb-hero__track').setAttribute('aria-live', running() ? 'off' : 'polite');
    }

    dots.forEach(function (dot, i) {
      dot.addEventListener('click', function () {
        show(i);
      });
    });

    if (pause) {
      if (root.getAttribute('data-autoplay') !== '1' || reduce.matches) {
        pause.classList.add('is-paused');
        pause.setAttribute('aria-label', text.play);
      }

      pause.addEventListener('click', function () {
        // After a pause the visitor asks for play, even if autoplay was off.
        if (root.getAttribute('data-autoplay') !== '1') {
          root.setAttribute('data-autoplay', '1');
          userPaused = false;
        } else {
          userPaused = !userPaused;
        }

        var paused = !running();
        pause.classList.toggle('is-paused', paused);
        pause.setAttribute('aria-label', paused ? text.play : text.pause);
        schedule();
        setLive();
      });
    }

    function holdOn() {
      hold = true;
      schedule();
      setLive();
    }

    function holdOff() {
      hold = false;
      schedule();
      setLive();
    }

    root.addEventListener('mouseenter', holdOn);
    root.addEventListener('mouseleave', holdOff);
    root.addEventListener('focusin', holdOn);
    root.addEventListener('focusout', holdOff);
    document.addEventListener('visibilitychange', schedule);

    root.addEventListener('keydown', function (event) {
      if (event.key === 'ArrowRight') {
        show(index + 1);
      } else if (event.key === 'ArrowLeft') {
        show(index - 1);
      }
    });

    var startX = 0;

    root.addEventListener('touchstart', function (event) {
      startX = event.changedTouches[0].clientX;
    }, { passive: true });

    root.addEventListener('touchend', function (event) {
      var dx = event.changedTouches[0].clientX - startX;

      if (Math.abs(dx) > 40) {
        show(index + (dx < 0 ? 1 : -1));
      }
    }, { passive: true });

    schedule();
    setLive();
  });
})();
