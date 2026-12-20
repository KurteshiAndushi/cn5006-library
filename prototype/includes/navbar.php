<?php
// Koino navbar gia oles tis prostateumenes selides.
// To menou allazei analoga me to role_id tou session (menu_for_role sto app/roles.php).
// $base_path einai '' h '../', analoga me th selida.
// $active_page (proairetiko) einai to url ths trexousas selidas, gia na fainetai epilegmeno.
$role_id = (int) $_SESSION['role_id'];
$active_page = $active_page ?? '';
?>
<nav class="navbar is-link" aria-label="Κύρια πλοήγηση" data-base="<?= $base_path ?>" data-csrf="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
  <div class="navbar-brand">
    <a class="navbar-item has-text-weight-bold" href="<?= $base_path ?>dashboard.php">
      <img src="<?= $base_path ?>pictures/logo.svg" alt="" width="28" height="28">
      <span class="ml-2">Δημοτική Βιβλιοθήκη</span>
    </a>
    <button type="button" class="navbar-burger" aria-label="Μενού" aria-expanded="false" aria-controls="main-menu">
      <span></span><span></span><span></span><span></span>
    </button>
  </div>
  <div id="main-menu" class="navbar-menu">
    <div class="navbar-start">
      <a class="navbar-item <?= $active_page === 'dashboard.php' ? 'is-active' : '' ?>" href="<?= $base_path ?>dashboard.php">Dashboard</a>
      <?php foreach (menu_for_role($role_id) as $item): ?>
        <a class="navbar-item <?= $active_page === $item['url'] ? 'is-active' : '' ?>" href="<?= $base_path . $item['url'] ?>">
          <?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') ?>
        </a>
      <?php endforeach; ?>
    </div>
    <div class="navbar-end">
      <div class="navbar-item">
        <span class="mr-2"><?= htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') ?></span>
        <span class="tag <?= $role_id === ROLE_LIBRARIAN ? 'is-warning' : 'is-info is-light' ?>"><?= role_label($role_id) ?></span>
      </div>
      <div class="navbar-item"><button id="logout" class="button is-light">Αποσύνδεση</button></div>
    </div>
  </div>
</nav>
<script src="<?= $base_path ?>assets/js/navbar.js" defer></script>
