/**
 * Mokshitha Associates – Main JS (GSAP animations + UI)
 */
(function () {
  'use strict';

  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const MOBILE_NAV = 980;

  function showContent() {
    document.querySelectorAll('.reveal, .hero__eyebrow, .hero h1, .hero__lead, .hero__actions, .hero__meta-bar').forEach((el) => {
      el.classList.remove('is-pending');
      el.classList.add('is-visible');
      el.style.opacity = '1';
      el.style.transform = 'none';
      el.style.visibility = 'visible';
    });
  }

  /* ---------- Hero video ---------- */
  function initHeroVideo() {
    const video = document.querySelector('.hero__video');
    if (!video) return;

    if (reduceMotion) {
      video.pause();
      video.removeAttribute('autoplay');
      return;
    }

    video.muted = true;
    video.setAttribute('playsinline', '');
    video.setAttribute('webkit-playsinline', '');

    const tryPlay = () => {
      const playPromise = video.play();
      if (playPromise && typeof playPromise.catch === 'function') {
        playPromise.catch(() => {});
      }
    };

    if (video.readyState >= 2) tryPlay();
    else video.addEventListener('loadeddata', tryPlay, { once: true });

    document.addEventListener('visibilitychange', () => {
      if (document.hidden) video.pause();
      else tryPlay();
    });
  }

  /* ---------- Header scroll ---------- */
  function initHeader() {
    const header = document.getElementById('site-header');
    if (!header) return;
    const onScroll = () => {
      header.classList.toggle('is-scrolled', window.scrollY > 24);
    };
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
  }

  /* ---------- Mobile nav ---------- */
  function initMobileNav() {
    const toggle = document.getElementById('nav-toggle');
    const nav = document.getElementById('main-nav');
    const header = document.getElementById('site-header');
    if (!toggle || !nav) return;

    // Keep original parent so desktop layout can restore
    const navHome = nav.parentElement;
    let movedToBody = false;

    let backdrop = document.querySelector('.nav-backdrop');
    if (!backdrop) {
      backdrop = document.createElement('div');
      backdrop.className = 'nav-backdrop';
      document.body.appendChild(backdrop);
    }

    const isMobile = () => window.innerWidth <= MOBILE_NAV;

    const placeNav = () => {
      if (isMobile()) {
        // Fixed menu breaks inside header (backdrop-filter / sticky containing block)
        if (nav.parentElement !== document.body) {
          document.body.appendChild(nav);
          movedToBody = true;
        }
      } else if (movedToBody && navHome) {
        // Put nav back into header for desktop
        const actions = header ? header.querySelector('.hdr-actions') : null;
        if (actions && navHome.contains(actions)) {
          navHome.insertBefore(nav, actions);
        } else {
          navHome.appendChild(nav);
        }
        movedToBody = false;
        nav.classList.remove('is-open');
      }
    };

    const close = () => {
      toggle.setAttribute('aria-expanded', 'false');
      toggle.setAttribute('aria-label', 'Open menu');
      nav.classList.remove('is-open');
      backdrop.classList.remove('is-visible');
      document.body.classList.remove('nav-open');
    };

    const open = () => {
      placeNav();
      toggle.setAttribute('aria-expanded', 'true');
      toggle.setAttribute('aria-label', 'Close menu');
      nav.classList.add('is-open');
      backdrop.classList.add('is-visible');
      document.body.classList.add('nav-open');
      nav.scrollTop = 0;
    };

    placeNav();

    toggle.addEventListener('click', (e) => {
      e.preventDefault();
      e.stopPropagation();
      if (!isMobile()) return;
      const expanded = toggle.getAttribute('aria-expanded') === 'true';
      expanded ? close() : open();
    });

    backdrop.addEventListener('click', (e) => {
      e.preventDefault();
      close();
    });

    nav.querySelectorAll('.has-dropdown > a').forEach((link) => {
      link.addEventListener('click', (e) => {
        if (!isMobile()) return;
        e.preventDefault();
        e.stopPropagation();
        link.parentElement.classList.toggle('is-open');
      });
    });

    nav.querySelectorAll('a:not(.has-dropdown > a)').forEach((a) => {
      a.addEventListener('click', () => {
        if (isMobile()) close();
      });
    });

    window.addEventListener('resize', () => {
      placeNav();
      if (!isMobile()) close();
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') close();
    });
  }

  /* ---------- GSAP animations (light – no scroll flood) ---------- */
  function initAnimations() {
    showContent();

    if (reduceMotion || typeof gsap === 'undefined') {
      return;
    }

    const isMobile = window.matchMedia('(max-width: 980px)').matches;
    gsap.registerPlugin(ScrollTrigger);

    // Soft hero entrance only (once on load)
    const hero = document.querySelector('.hero');
    if (hero && !isMobile) {
      const tl = gsap.timeline({ defaults: { ease: 'power2.out' } });
      tl.from('.hero__eyebrow', { y: 12, opacity: 0, duration: 0.4 })
        .from('.hero__title-line', { y: 16, opacity: 0, duration: 0.45, stagger: 0.06 }, '-=0.2')
        .from('.hero__lead', { y: 10, opacity: 0, duration: 0.35 }, '-=0.2')
        .from('.hero__actions .btn', { y: 8, opacity: 0, duration: 0.3, stagger: 0.05 }, '-=0.15');
    }

    const pageHero = document.querySelector('.page-hero');
    if (pageHero && !isMobile) {
      gsap.from(pageHero.querySelectorAll('h1, p'), {
        y: 14,
        opacity: 0,
        duration: 0.45,
        stagger: 0.06,
        ease: 'power2.out',
        clearProps: 'opacity,transform',
      });
    }

    // Scroll: only a few section blocks, very subtle — skip on mobile
    if (!isMobile) {
      const blocks = document.querySelectorAll(
        '.about-preview__content, .services-showcase__head, .struct-x__copy, .arch-band__content, .build-flow__head, .industries-x__head, .cta-banner .container'
      );
      blocks.forEach((el) => {
        gsap.from(el, {
          y: 18,
          opacity: 0.35,
          duration: 0.5,
          ease: 'power2.out',
          clearProps: 'opacity,transform',
          scrollTrigger: {
            trigger: el,
            start: 'top 88%',
            once: true,
          },
        });
      });
    }

    window.addEventListener('load', () => {
      if (typeof ScrollTrigger !== 'undefined') ScrollTrigger.refresh();
      showContent();
    });
  }

  /* ---------- Smooth anchor scroll offset ---------- */
  function initAnchors() {
    document.querySelectorAll('a[href^="#"]').forEach((a) => {
      a.addEventListener('click', (e) => {
        const id = a.getAttribute('href');
        if (!id || id === '#') return;
        const target = document.querySelector(id);
        if (!target) return;
        e.preventDefault();
        const header = document.getElementById('site-header');
        const offset = header ? header.offsetHeight + 12 : 80;
        const top = target.getBoundingClientRect().top + window.scrollY - offset;
        window.scrollTo({ top, behavior: reduceMotion ? 'auto' : 'smooth' });
      });
    });
  }

  /* ---------- Init ---------- */
  function init() {
    initHeroVideo();
    initHeader();
    initMobileNav();
    initAnchors();

    const bootAnim = () => initAnimations();
    if (typeof gsap !== 'undefined') {
      bootAnim();
    } else {
      window.addEventListener('load', () => {
        if (typeof gsap !== 'undefined') bootAnim();
        else showContent();
      });
      setTimeout(() => {
        if (typeof gsap === 'undefined') showContent();
      }, 1500);
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
