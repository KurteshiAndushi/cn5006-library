<?php
/**
 * Summary of dashboard_stats.php
 * GET: epistrefei se JSON posa antitupa exei o katalogos kai posa einai diathesima.
 * Prosvasimo apo kathe sundedemeno xrhsth (kai tous duo rolous).
 */
require_once __DIR__ . '/../app/auth.php';
require_once __DIR__ . '/../app/response.php';
require_once __DIR__ . '/../app/book_model.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    send_json(405, ['ok' => false, 'message' => 'Χρειάζεται GET request.']);
}
// To API prostateuetai ksexwrista apo th selida: xwris session epistrefei 401.
require_login();

try {
    send_json(200, ['ok' => true, 'data' => count_books()]);
} catch (PDOException $e) {
    error_log($e->getMessage());
    send_json(500, ['ok' => false, 'message' => 'Πρόβλημα επικοινωνίας με τη βάση δεδομένων.']);
}
