<?php
/* Oi daneismoi mou (placeholder, h leitourgia ulopoieitai sto Meros V΄).
   Mono gia Melh: allos rolos vlepei "Forbidden Action" (HTTP 403),
   xwris sundesh ginetai anakateuthunsh sth selida sundeshs. */
require_once __DIR__ . '/../app/auth.php';
require_role(ROLE_MEMBER, false, '../');
header('Cache-Control: no-store');

$page_title = 'Οι δανεισμοί μου';
$page_description = 'Τα βιβλία που έχετε δανειστεί και οι ημερομηνίες επιστροφής.';
$base_path = '../';
$active_page = 'member/loans.php';
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/navbar.php';
require __DIR__ . '/../includes/placeholder.php';
require __DIR__ . '/../includes/footer.php';
