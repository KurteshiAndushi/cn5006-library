<?php
/* Diaxeirish vivliwn (placeholder, h leitourgia ulopoieitai sto Meros V΄).
   Mono gia Vivliothhkonomous: allos rolos vlepei "Forbidden Action" (HTTP 403),
   xwris sundesh ginetai anakateuthunsh sth selida sundeshs. */
require_once __DIR__ . '/../app/auth.php';
require_role(ROLE_LIBRARIAN, false, '../');
header('Cache-Control: no-store');

$page_title = 'Διαχείριση βιβλίων';
$page_description = 'Προσθήκη, επεξεργασία και διαγραφή αντιτύπων του καταλόγου.';
$base_path = '../';
$active_page = 'librarian/books.php';
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/navbar.php';
require __DIR__ . '/../includes/placeholder.php';
require __DIR__ . '/../includes/footer.php';
