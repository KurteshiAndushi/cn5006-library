'use strict';
// navbar.js: koino navbar twn prostateumenwn selidwn (menou kinhtou kai Aposundesh).
const nav = document.querySelector('nav[data-csrf]');
const burger = nav.querySelector('.navbar-burger');

// Menou kinhtou: to burger anoigei/kleinei to navbar-menu.
burger.addEventListener('click', () => {
  const active = burger.classList.toggle('is-active');
  document.getElementById('main-menu').classList.toggle('is-active', active);
  burger.setAttribute('aria-expanded', String(active));
});

// Aposundesh: POST sto api/logout.php me to CSRF token sthn kefalida X-CSRF-Token.
// Meta epistrefoume sth dhmosia selida (index.html).
document.getElementById('logout').addEventListener('click', async () => {
  try {
    const response = await fetch(nav.dataset.base + 'api/logout.php', {
      method: 'POST',
      headers: { 'X-CSRF-Token': nav.dataset.csrf }
    });
    // To 401 shmainei oti to session eixe hdh lhksei: pali epistrefoume sth dhmosia selida.
    if (!response.ok && response.status !== 401) {
      throw new Error('Η αποσύνδεση απέτυχε.');
    }
    location.href = nav.dataset.base + 'index.html';
  } catch (error) {
    alert(error.message);
  }
});
