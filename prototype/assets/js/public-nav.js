'use strict';
// public-nav.js: anoigma/kleisimo tou menou ths dhmosias selidas sta kinhta (Bulma navbar-burger).
const publicBurger = document.querySelector('.navbar-burger');
const publicMenu = document.getElementById('public-menu');

publicBurger.addEventListener('click', () => {
  const active = publicBurger.classList.toggle('is-active');
  publicMenu.classList.toggle('is-active', active);
  publicBurger.setAttribute('aria-expanded', String(active)); // Gia tous screen readers.
});

// Sto kinhto, otan paththei ena link tou menou, kleinoume to menou.
publicMenu.querySelectorAll('a').forEach((link) => {
  link.addEventListener('click', () => {
    publicBurger.classList.remove('is-active');
    publicMenu.classList.remove('is-active');
    publicBurger.setAttribute('aria-expanded', 'false');
  });
});
