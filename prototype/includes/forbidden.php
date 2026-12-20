<?php
// Periexomeno ths selidas "Forbidden Action" (HTTP 403).
// To emfanizei h require_role() otan enas sundedemenos xrhsths anoigei selida allou rolou.
?>
<main class="section">
  <div class="container">
    <div class="box has-text-centered forbidden-box">
      <p class="title is-2 has-text-danger">Forbidden Action</p>
      <p>Δεν έχετε δικαίωμα πρόσβασης σε αυτή τη σελίδα με τον ρόλο
        <strong><?= role_label((int) $_SESSION['role_id']) ?></strong>.</p>
      <p class="has-text-grey mt-2">HTTP 403</p>
      <a class="button is-link mt-4" href="<?= $base_path ?>dashboard.php">Επιστροφή στο dashboard</a>
    </div>
  </div>
</main>
