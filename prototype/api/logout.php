<?php
/**
 * Summary of logout.php
 * Aposundesh: katastrefei plhrws to session.
 * Dexetai mono POST me egkuro CSRF token, wste mia ksenh selida na mhn mporei na aposundesei ton xrhsth.
 * Meta thn apanthsh, h JavaScript (navbar.js) epistrefei ton xrhsth sth dhmosia selida.
 */
require_once __DIR__ . '/../app/auth.php';
require_once __DIR__ . '/../app/response.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_json(405, ['ok' => false, 'message' => 'Χρειάζεται POST.']);
}
require_login();
require_csrf();

// 1. Adeiazoume ta dedomena tou session ston server.
$_SESSION = [];
// 2. Zhtame apo ton browser na svhsei to session cookie (lhksh sto parelthon, idio path).
$params = session_get_cookie_params();
setcookie(session_name(), '', time() - 3600, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
// 3. Katastrefoume to session ston server.
session_destroy();

send_json(200, ['ok' => true, 'message' => 'Αποσυνδεθήκατε.', 'data' => ['redirect' => 'index.html']]);
