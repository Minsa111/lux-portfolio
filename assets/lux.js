/* Lux Portfolio — effects for every <section class="lux"> on the page. */
(function () {
  'use strict';
  var T = window.luxportI18n || { more: 'Show %d more', less: 'Show less', openMenu: 'Open menu', closeMenu: 'Close menu' };
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function init() {
    document.documentElement.classList.add('lux-ready');
    var roots = document.querySelectorAll('.lux');

    roots.forEach(function (root) {
      if (root.dataset.luxReady) return;
      root.dataset.luxReady = '1';

      // sparkles
      var bg = root.querySelector('.lux-bg');
      if (bg && !reduce) {
        var n = Math.min(40, Math.max(12, Math.round(root.offsetHeight / 60)));
        for (var i = 0; i < n; i++) {
          var s = document.createElement('span');
          s.className = 'lux-spark';
          s.style.left = Math.random() * 100 + '%';
          s.style.top = Math.random() * 100 + '%';
          s.style.animationDelay = Math.random() * 4 + 's';
          s.style.animationDuration = 3 + Math.random() * 4 + 's';
          bg.appendChild(s);
        }
      }

      // cursor glow
      var c = root.querySelector('.lux-cursor');
      if (c && !reduce) {
        root.addEventListener('mousemove', function (e) {
          var r = root.getBoundingClientRect();
          c.style.left = e.clientX - r.left + 'px';
          c.style.top = e.clientY - r.top + 'px';
          c.style.opacity = 1;
        });
        root.addEventListener('mouseleave', function () { c.style.opacity = 0; });
      }

      // long experience lists: show 5 bullets, then "Show more"
      root.querySelectorAll('.lux-tl-body ul').forEach(function (ul) {
        var items = ul.querySelectorAll('li');
        if (items.length <= 6) return;
        for (var k = 5; k < items.length; k++) items[k].classList.add('lux-hide');
        var btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'lux-more';
        btn.textContent = T.more.replace('%d', items.length - 5);
        btn.addEventListener('click', function () {
          var open = btn.dataset.open === '1';
          for (var k = 5; k < items.length; k++) items[k].classList.toggle('lux-hide', open);
          btn.dataset.open = open ? '0' : '1';
          btn.textContent = open ? T.more.replace('%d', items.length - 5) : T.less;
        });
        ul.parentNode.appendChild(btn);
      });
    });

    // reveal on scroll
    var els = document.querySelectorAll('.lux .lux-r:not(.on)');
    if ('IntersectionObserver' in window && !reduce) {
      var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (x) {
          if (x.isIntersecting) { x.target.classList.add('on'); io.unobserve(x.target); }
        });
      }, { threshold: 0.12, rootMargin: '0px 0px 80px 0px' });
      els.forEach(function (el) { io.observe(el); });
    } else {
      els.forEach(function (el) { el.classList.add('on'); });
    }

    // smooth scroll for in-page links
    document.querySelectorAll('.lux a[href^="#lux-"], .lux-header a[href*="#lux-"]').forEach(function (a) {
      if (a.hash && a.href.split('#')[0] !== location.origin + location.pathname) return;
      if (a.dataset.luxBound) return;
      a.dataset.luxBound = '1';
      a.addEventListener('click', function (e) {
        var target = document.getElementById(a.hash.slice(1));
        if (!target) return;
        e.preventDefault();
        target.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'start' });
        if (history.replaceState) history.replaceState(null, '', a.hash);
      });
    });

    // quote form: mark real browsers (bots that skip JavaScript leave this empty)
    document.querySelectorAll('.lux-form input[name="luxport_js"]').forEach(function (f) { f.value = '1'; });

    // "Request this service" → pre-select it in the quote form
    document.querySelectorAll('.lux-svc-btn[data-lux-service]').forEach(function (btn) {
      if (btn.dataset.luxBound) return;
      btn.dataset.luxBound = '1';
      btn.addEventListener('click', function () {
        var form = document.querySelector('.lux-form');
        if (!form) return;
        var select = form.querySelector('select[name="luxport_service"]');
        if (select) {
          for (var i = 0; i < select.options.length; i++) {
            if (select.options[i].value === btn.dataset.luxService) { select.selectedIndex = i; break; }
          }
        }
        form.classList.remove('is-flash');
        void form.offsetWidth;
        form.classList.add('is-flash');
        setTimeout(function () {
          var name = form.querySelector('input[name="luxport_name"]');
          if (name) name.focus({ preventScroll: true });
        }, 700);
      });
    });

    // after sending, scroll to the message
    if (/[?&]luxport_sent=/.test(location.search)) {
      var alert = document.querySelector('.lux-alert');
      if (alert) alert.scrollIntoView({ block: 'center' });
    }
  }

  // Site header [luxport_header]: mobile menu, scrolled state, active link.
  function initHeader() {
    document.querySelectorAll('[data-lux-header]').forEach(function (hd) {
      if (hd.dataset.luxReady) return;
      hd.dataset.luxReady = '1';
      var btn = hd.querySelector('.lux-burger');
      function close() { hd.classList.remove('is-open'); if (btn) { btn.setAttribute('aria-expanded', 'false'); btn.setAttribute('aria-label', T.openMenu); } }
      if (btn) {
        btn.addEventListener('click', function () {
          var open = !hd.classList.contains('is-open');
          hd.classList.toggle('is-open', open);
          btn.setAttribute('aria-expanded', open ? 'true' : 'false');
          btn.setAttribute('aria-label', open ? T.closeMenu : T.openMenu);
        });
      }
      hd.querySelectorAll('.lux-menu a').forEach(function (a) { a.addEventListener('click', close); });
      document.addEventListener('keydown', function (e) { if (e.key === 'Escape') close(); });
      var onScroll = function () { hd.classList.toggle('is-scrolled', window.scrollY > 10); };
      window.addEventListener('scroll', onScroll, { passive: true });
      onScroll();
      // highlight the current page (or the section in view on the home page)
      var here = location.origin + location.pathname;
      var links = [].slice.call(hd.querySelectorAll('.lux-menu > ul > li > a'));
      links.forEach(function (a) { if (a.href.split('#')[0] === here && a.href.indexOf('#') === -1) a.classList.add('is-active'); });
      var hashLinks = links.filter(function (a) { return a.href.indexOf('#') > -1 && a.href.split('#')[0] === here; });
      if (hashLinks.length && 'IntersectionObserver' in window) {
        var io = new IntersectionObserver(function (entries) {
          entries.forEach(function (en) {
            if (!en.isIntersecting) return;
            hashLinks.forEach(function (a) { a.classList.toggle('is-active', a.hash === '#' + en.target.id); });
          });
        }, { rootMargin: '-45% 0px -50% 0px' });
        hashLinks.forEach(function (a) { var t = document.getElementById(a.hash.slice(1)); if (t) io.observe(t); });
      }
    });
  }

  // footer "Back to top"
  document.addEventListener('click', function (e) {
    var a = e.target.closest && e.target.closest('[data-lux-totop]');
    if (!a) return;
    e.preventDefault();
    window.scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' });
  });

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', function () { init(); initHeader(); });
  else { init(); initHeader(); }

  // Elementor editor / live preview: re-run when a Shortcode widget is (re)rendered.
  window.addEventListener('elementor/frontend/init', function () {
    if (window.elementorFrontend && elementorFrontend.hooks) {
      elementorFrontend.hooks.addAction('frontend/element_ready/shortcode.default', init);
      elementorFrontend.hooks.addAction('frontend/element_ready/global', function () { setTimeout(init, 50); });
    }
  });
})();
