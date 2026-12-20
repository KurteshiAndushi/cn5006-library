'use strict';
// dashboard.js: fortwnei ta statistika tou katalogou apo to API (fetch -> JSON -> DOM).

/**
 * Zhta apo to api/dashboard_stats.php posa antitupa uparxoun kai posa einai diathesima
 * kai ta grafei sta antistoixa stoixeia ths selidas me textContent.
 * Se sfalma emfanizei mhnuma sto notification "stats-error".
 * @returns {Promise<void>}
 */
async function loadStats() {
  const errorBox = document.getElementById('stats-error');
  try {
    const response = await fetch('api/dashboard_stats.php', { cache: 'no-store' });
    const result = await response.json();
    if (!response.ok || !result.ok) {
      throw new Error(result.message);
    }
    document.getElementById('stat-total').textContent = result.data.total;
    document.getElementById('stat-available').textContent = result.data.available;
  } catch (error) {
    errorBox.textContent = 'Δεν ήταν δυνατή η φόρτωση των στατιστικών: ' + error.message;
    errorBox.classList.remove('is-hidden');
  }
}

loadStats();
