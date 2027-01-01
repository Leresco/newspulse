(function () {
  'use strict';

  var toggle = document.querySelector('.np-menu-toggle');
  var nav = document.getElementById('np-primary-nav');
  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      var expanded = toggle.getAttribute('aria-expanded') === 'true';
      toggle.setAttribute('aria-expanded', String(!expanded));
      nav.classList.toggle('is-open', !expanded);
    });
    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && nav.classList.contains('is-open')) {
        nav.classList.remove('is-open');
        toggle.setAttribute('aria-expanded', 'false');
        toggle.focus();
      }
    });
  }

  document.querySelectorAll('[data-np-slider]').forEach(function (slider) {
    var slides = Array.prototype.slice.call(slider.querySelectorAll('.np-slide'));
    var dotsWrap = slider.querySelector('.np-slider-dots');
    var previous = slider.querySelector('.np-slider-prev');
    var next = slider.querySelector('.np-slider-next');
    if (slides.length < 2 || !dotsWrap || !previous || !next) return;

    var current = 0;
    var timer = null;
    var reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function showSlide(index) {
      current = (index + slides.length) % slides.length;
      slides.forEach(function (slide, i) {
        var active = i === current;
        slide.classList.toggle('is-active', active);
        slide.setAttribute('aria-hidden', active ? 'false' : 'true');
      });
      Array.prototype.forEach.call(dotsWrap.children, function (dot, i) {
        dot.classList.toggle('is-active', i === current);
        dot.setAttribute('aria-current', i === current ? 'true' : 'false');
      });
    }

    slides.forEach(function (_, i) {
      var dot = document.createElement('button');
      dot.type = 'button';
      dot.className = 'np-slider-dot' + (i === 0 ? ' is-active' : '');
      dot.setAttribute('aria-label', 'Show story ' + (i + 1));
      dot.addEventListener('click', function () { showSlide(i); restart(); });
      dotsWrap.appendChild(dot);
    });

    function stop() { if (timer) window.clearInterval(timer); timer = null; }
    function start() {
      if (reducedMotion || document.hidden) return;
      stop();
      timer = window.setInterval(function () { showSlide(current + 1); }, 5000);
    }
    function restart() { stop(); start(); }

    previous.addEventListener('click', function () { showSlide(current - 1); restart(); });
    next.addEventListener('click', function () { showSlide(current + 1); restart(); });
    slider.addEventListener('mouseenter', stop);
    slider.addEventListener('mouseleave', start);
    slider.addEventListener('focusin', stop);
    slider.addEventListener('focusout', start);
    document.addEventListener('visibilitychange', function () { document.hidden ? stop() : start(); });
    showSlide(0);
    start();
  });
  document.querySelectorAll('[data-np-tabs]').forEach(function (tabs) {
    var buttons = tabs.querySelectorAll('[data-tab]');
    var panels = tabs.querySelectorAll('[data-panel]');
    buttons.forEach(function (button) {
      button.addEventListener('click', function () {
        var target = button.getAttribute('data-tab');
        buttons.forEach(function (item) { item.classList.toggle('is-active', item === button); });
        panels.forEach(function (panel) { panel.classList.toggle('is-active', panel.getAttribute('data-panel') === target); });
      });
    });
  });
}());