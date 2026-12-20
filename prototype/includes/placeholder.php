<?php
// Koino periexomeno gia tis selides tou menou (placeholders).
// Oi leitourgies tous ulopoiountai sto Meros V΄.
// Prin to require, h selida orizei $page_title kai $page_description.
?>
<main class="section">
  <div class="container">
    <h1 class="title"><?= htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8') ?></h1>
    <p class="subtitle is-6"><?= htmlspecialchars($page_description, ENT_QUOTES, 'UTF-8') ?></p>
    <div class="notification is-warning is-light">
      Η σελίδα υπάρχει ως placeholder. Η λειτουργία θα υλοποιηθεί στο Μέρος Β΄ της εργασίας.
    </div>
    <a class="button is-link is-light" href="<?= $base_path ?>dashboard.php">Πίσω στο dashboard</a>
  </div>
</main>
