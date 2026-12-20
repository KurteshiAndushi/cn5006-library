<?php
// Koino <head> gia tis prostateumenes selides (dashboard, menou melous/vivliothhkonomou).
// Prin to require, h selida orizei:
//   $page_title  : titlos ths kartelas tou browser
//   $base_path   : '' h '../' analoga me ton fakelo ths selidas
//   $js_path     : (proairetiko) JavaScript arxeio ths selidas
$base_path = $base_path ?? '';
$css_path = $base_path . 'assets/css/app.css';
?>
<!doctype html>
<html lang="el">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php
  // Diavazei to $page_title, metatrepei tous HTML xarakthres se entities
  // kai ektupwnei to asfales apotelesma sth selida.
  ?>
  <title><?= htmlspecialchars($page_title, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?> | Δημοτική Βιβλιοθήκη</title>
  <link rel="icon" href="<?= $base_path ?>pictures/logo.svg" type="image/svg+xml">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.4/css/bulma.min.css">
  <link rel="stylesheet" href="<?= htmlspecialchars($css_path, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
  <?php
  if (!empty($js_path)) {
    echo '<script src="' . htmlspecialchars($js_path, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '" defer></script>';
  }
  ?>
</head>

<body>
