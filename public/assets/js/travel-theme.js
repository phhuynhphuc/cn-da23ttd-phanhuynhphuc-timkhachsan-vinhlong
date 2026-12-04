'use strict';
document.addEventListener('DOMContentLoaded', function () {
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  const navbar = document.querySelector('.navbar');
  const topButton = document.createElement('button');
  topButton.className = 'travel-back-top';
  topButton.type = 'button';
  topButton.setAttribute('aria-label', 'Về đầu trang');
  topButton.innerHTML = '<i class="bi bi-arrow-up" aria-hidden="true"></i>';
  document.body.appendChild(topButton);
  topButton.addEventListener('click', function () {
    window.scrollTo({top: 0, behavior: reducedMotion.matches ? 'instant' : 'smooth'});
  });
  function updateScrollState() {
    if (navbar) navbar.classList.toggle('is-scrolled', window.scrollY > 30);
    topButton.classList.toggle('is-visible', window.scrollY > 650);
    topButton.tabIndex = window.scrollY > 650 ? 0 : -1;
  }
  window.addEventListener('scroll', updateScrollState, {passive: true});
  updateScrollState();
  document.querySelectorAll('.navbar .nav-link').forEach(function (link) {
    const destination = new URL(link.href);
    const current = new URL(location.href);
    if ((destination.searchParams.get('page') || 'home') === (current.searchParams.get('page') || 'home')) link.setAttribute('aria-current', 'page');
  });
  const targets = document.querySelectorAll('.home-listings__section-title,.hotel-card,.home-story,.section-heading,.category-card,.destination-tile,.hotel-detail-row .bg-white,.journey-hero__copy,.province-intro,.province-section-heading,.place-card,.province-callout');
  if (!reducedMotion.matches && 'IntersectionObserver' in window) {
    const observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        entry.target.classList.remove('is-pending');
        entry.target.classList.add('is-visible');
        observer.unobserve(entry.target);
      });
    }, {threshold: 0.08});
    targets.forEach(function (target, index) {
      target.classList.add('travel-reveal');
      if (target.getBoundingClientRect().top > window.innerHeight) {
        target.classList.add('is-pending');
        target.style.setProperty('--reveal-delay', (index % 3) * 65 + 'ms');
      }
      observer.observe(target);
    });
    // Keep keyboard navigation and a changed motion preference fully usable.
    document.addEventListener('focusin', function (event) {
      const target = event.target.closest('.is-pending');
      if (target) target.classList.remove('is-pending');
    });
    reducedMotion.addEventListener('change', function () {
      if (!reducedMotion.matches) return;
      observer.disconnect();
      targets.forEach(function (target) { target.classList.remove('is-pending'); });
    });
  }
});
