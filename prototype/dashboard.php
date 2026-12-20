<?php
/* Koino dashboard gia olous tous sundedemenous xrhstes.
   Xwris energo session, h require_login(false) anakateuthunei sth selida sundeshs.
   To menou (navbar kai kartes) allazei analoga me ton rolo. */
require_once __DIR__ . '/app/auth.php';
require_login(false);
header('Cache-Control: no-store');

$page_title = 'Dashboard';
$base_path = '';
$active_page = 'dashboard.php';
$js_path = 'assets/js/dashboard.js';
$role_id = (int) $_SESSION['role_id'];
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>
<main class="section">
  <div class="container">
    <div class="box">
      <h1 class="title">Γεια σας, <?= htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') ?></h1>
      <p>Είστε συνδεδεμένος/η ως <strong><?= role_label($role_id) ?></strong>. Επιλέξτε μια λειτουργία από το μενού.</p>
      <!-- Ta stoixeia tou session pou zhta h ekfwnhsh -->
      <div class="tags mt-4">
        <span class="tag is-medium">user_id: <?= (int) $_SESSION['user_id'] ?></span>
        <span class="tag is-medium">username: <?= htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') ?></span>
        <span class="tag is-medium">role_id: <?= $role_id ?></span>
      </div>
    </div>

    <!-- Ta noumera ta sumplhrwnei to dashboard.js me fetch sto api/dashboard_stats.php -->
    <div class="columns is-mobile">
      <div class="column">
        <div class="box has-text-centered">
          <p class="title" id="stat-total">-</p>
          <p class="subtitle is-6">Αντίτυπα στον κατάλογο</p>
        </div>
      </div>
      <div class="column">
        <div class="box has-text-centered">
          <p class="title" id="stat-available">-</p>
          <p class="subtitle is-6">Διαθέσιμα για κράτηση</p>
        </div>
      </div>
    </div>
    <p class="notification is-danger is-light is-hidden" id="stats-error" role="alert"></p>

    <h2 class="title is-4">Οι λειτουργίες σας (<?= role_label($role_id) ?>)</h2>
    <div class="fixed-grid has-1-cols-mobile has-2-cols-tablet has-3-cols-desktop">
      <div class="grid">
        <?php foreach (menu_for_role($role_id) as $item): ?>
          <a class="cell box menu-card" href="<?= $item['url'] ?>">
            <p class="title is-5"><?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') ?></p>
            <p><?= htmlspecialchars($item['description'], ENT_QUOTES, 'UTF-8') ?></p>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
