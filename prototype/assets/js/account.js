'use strict';
// account.js: formes Sundeshs kai Eggrafhs ths dhmosias selidas.
// 1. Enallagh twn formwn me tabs (xwris nea selida).
// 2. Elegxos egkurothtas ston browser (HTML5 + setCustomValidity).
// 3. Apostolh twn dedomenwn me fetch() se JSON kai emfanish tou apotelesmatos.

/**
 * Emfanizei mia apo tis duo formes kai kruvei thn allh (Bulma klash is-hidden).
 * Shmeiwnei kai thn energh kartela me thn klash is-active.
 * @param {string} name 'login' h 'register'
 */
function showTab(name) {
  const isLogin = name === 'login';
  document.getElementById('login-panel').classList.toggle('is-hidden', !isLogin);
  document.getElementById('register-panel').classList.toggle('is-hidden', isLogin);
  document.getElementById('tab-login').classList.toggle('is-active', isLogin);
  document.getElementById('tab-register').classList.toggle('is-active', !isLogin);
}

/**
 * Emfanizei to mhnuma apotelesmatos se ena notification tou Bulma.
 * Prasino an success = true, alliws kokkino.
 * @param {string} elementId To id tou stoixeiou
 * @param {string} message To mhnuma
 * @param {boolean} success
 */
function showResult(elementId, message, success) {
  const node = document.getElementById(elementId);
  node.textContent = message; // Oxi innerHTML: apofeugoume XSS.
  node.classList.remove('is-hidden', 'is-success', 'is-danger');
  node.classList.add(success ? 'is-success' : 'is-danger', 'is-light');
}

/**
 * Stelnei dedomena se ena PHP API me POST se morfh JSON kai epistrefei thn apanthsh.
 * An to HTTP status den einai 200-299 h to diko mas pedio ok einai false, petaei Error
 * me to mhnuma tou server.
 * @param {string} path H dieuthunsh tou API, p.x. 'api/login.php'
 * @param {object} data Ta dedomena ths formas
 * @returns {Promise<object>} To JSON ths apanthshs
 */
async function postJson(path, data) {
  const response = await fetch(path, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(data),
    cache: 'no-store',
    credentials: 'same-origin' // O browser stelnei/dexetai to session cookie sto idio origin.
  });
  const payload = await response.json();
  if (!response.ok || !payload.ok) {
    throw new Error(payload.message || `HTTP ${response.status}`);
  }
  return payload;
}

/**
 * Epipleon elegxoi ths formas eggrafhs pou den kaluptei monh ths h HTML5:
 * oi duo kwdikoi prepei na tairiazoun kai o kwdikos eggrafhs einai upoxrewtikos.
 * H setCustomValidity('mhnuma') kanei ena pedio akuro, h setCustomValidity('') to katharizei.
 * @param {HTMLFormElement} form
 */
function checkRegisterForm(form) {
  const password = form.elements.password;
  const confirm = form.elements.password_confirm;
  const code = form.elements.registration_code;

  if (confirm.value !== password.value) {
    confirm.setCustomValidity('Τα δύο passwords δεν ταιριάζουν.');
  } else {
    confirm.setCustomValidity('');
  }

  if (form.elements.role_id.value !== '' && code.value.trim() === '') {
    code.setCustomValidity('Συμπληρώστε τον ειδικό κωδικό εγγραφής.');
  } else {
    code.setCustomValidity('');
  }
}

// ---------- Tabs: kathe link/koumpi me data-show-tab allazei forma ----------
document.querySelectorAll('[data-show-tab]').forEach((link) => {
  link.addEventListener('click', (event) => {
    event.preventDefault(); // Den theloume plohghsh, mono allagh formas.
    showTab(link.dataset.showTab);
    document.getElementById('account').scrollIntoView({ behavior: 'smooth' });
  });
});

// An h selida anoikse ws index.html#register h #login (p.x. meta apo anakateuthunsh
// apo prostateumenh selida), anoigoume thn antistoixh kartela.
if (location.hash === '#register' || location.hash === '#login') {
  showTab(location.hash.substring(1));
  document.getElementById('account').scrollIntoView();
}

// ---------- change event: o kwdikos eggrafhs emfanizetai mono afou epilegei rolos ----------
const roleSelect = document.getElementById('role_id');
roleSelect.addEventListener('change', () => {
  const codeField = document.getElementById('code-field');
  const codeInput = document.getElementById('registration_code');
  if (roleSelect.value === '') {
    codeField.classList.add('is-hidden');
    codeInput.required = false;
    codeInput.value = '';
  } else {
    codeField.classList.remove('is-hidden');
    codeInput.required = true;
    const roleName = roleSelect.value === '1' ? 'Μέλους' : 'Βιβλιοθηκονόμου';
    document.getElementById('code-label').textContent = 'Ειδικός κωδικός εγγραφής ' + roleName;
  }
});

// Otan o xrhsths diorthwnei ena pedio, katharizoume to palio custom mhnuma lathous.
document.getElementById('register-form').addEventListener('input', (event) => {
  checkRegisterForm(event.currentTarget);
});

// ---------- Upovolh eggrafhs ----------
document.getElementById('register-form').addEventListener('submit', async (event) => {
  event.preventDefault(); // H apostolh ginetai me fetch(), oxi me kanoniko submit.
  const form = event.currentTarget;
  checkRegisterForm(form);
  // reportValidity(): elegxei ola ta pedia (required, minlength, pattern, type=email, custom)
  // kai deixnei to mhnuma tou browser sto prwto lathos pedio. An kati einai lathos, stamatame.
  if (!form.reportValidity()) {
    return;
  }
  const button = document.getElementById('register-button');
  const data = Object.fromEntries(new FormData(form));
  button.disabled = true; // Apotrepoume diplh upovolh.
  try {
    const result = await postJson('api/create_account.php', data);
    showResult('register-result', result.message, true);
    form.reset();
    document.getElementById('code-field').classList.add('is-hidden');
    // Meta thn eggrafh gemizoume to email sth forma sundeshs gia eukolia.
    document.getElementById('login-email').value = data.email;
  } catch (error) {
    showResult('register-result', error.message, false);
  } finally {
    button.disabled = false;
  }
});

// ---------- Upovolh sundeshs ----------
document.getElementById('login-form').addEventListener('submit', async (event) => {
  event.preventDefault();
  const form = event.currentTarget;
  if (!form.reportValidity()) {
    return;
  }
  const button = document.getElementById('login-button');
  const data = Object.fromEntries(new FormData(form));
  button.disabled = true;
  try {
    const result = await postJson('api/login.php', data);
    showResult('login-result', result.message, true);
    // H PHP epistrefei th selida proorismou. H JavaScript kanei thn anakateuthunsh.
    window.location.assign(result.data.redirect);
  } catch (error) {
    showResult('login-result', error.message, false);
    button.disabled = false;
  }
});
