<?php
/**
 * Summary of create_account.php
 * Eggrafh neou xrhsth (Melos h Vivliothhkonomos).
 * Lamvanei dedomena apo POST request se morfh JSON, ta elegxei (server-side validation),
 * elegxei ton eidiko kwdiko eggrafhs tou rolou kai apothhkeuei ton xrhsth me password hash.
 * Epistrefei JSON apanthsh me status code kai mhnuma epituxias h sfalmatos.
 */

require_once __DIR__ . '/../app/user_model.php';
require_once __DIR__ . '/../app/response.php';
require_once __DIR__ . '/../app/roles.php';

// Epitrepoume mono POST requests.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_json(405, ['ok' => false, 'message' => 'Χρειάζεται POST request.']);
}

// To file_get_contents('php://input') diavazei to swma tou HTTP request.
// H json_decode(..., true) metatrepei to JSON ths JavaScript se PHP array.
$data = json_decode(file_get_contents('php://input'), true);
if (!is_array($data)) {
    send_json(400, ['ok' => false, 'message' => 'Μη έγκυρο JSON.']);
}

// Pairnoume ta pedia ths formas. H isset() elegxei oti uparxei to kleidi
// kai h is_string() oti h timh einai keimeno. H trim() afairei kena apo arxh kai telos.
$username = '';
if (isset($data['username']) && is_string($data['username'])) {
    $username = trim($data['username']);
}
// To email ginetai peza, wste na mhn uparxoun diples eggrafes me diaforetika kefalaia.
$email = '';
if (isset($data['email']) && is_string($data['email'])) {
    $email = strtolower(trim($data['email']));
}
$password = '';
if (isset($data['password']) && is_string($data['password'])) {
    $password = $data['password'];
}
$password_confirm = '';
if (isset($data['password_confirm']) && is_string($data['password_confirm'])) {
    $password_confirm = $data['password_confirm'];
}
$role_id = 0;
if (isset($data['role_id']) && is_numeric($data['role_id'])) {
    $role_id = (int) $data['role_id'];
}
$registration_code = '';
if (isset($data['registration_code']) && is_string($data['registration_code'])) {
    $registration_code = trim($data['registration_code']);
}

// Server-side validation: idioi kanones me th JavaScript (account.js),
// giati o elegxos tou browser mporei na parakamfthei (DevTools, curl, Postman).
$errors = [];
// Username: 3-50 xarakthres, mono latinika grammata, arithmoi, _ kai .
if (!preg_match('/^[A-Za-z0-9_.]{3,50}$/', $username)) {
    $errors[] = 'Το username πρέπει να έχει 3-50 χαρακτήρες (λατινικά γράμματα, αριθμούς, _ ή .).';
}
// Email: h filter_var() me FILTER_VALIDATE_EMAIL elegxei th morfh tou email.
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) {
    $errors[] = 'Μη έγκυρο email.';
}
// Password: 12-72 bytes (orio tou bcrypt), opws sto Helpdesk.
if (strlen($password) < 12 || strlen($password) > 72) {
    $errors[] = 'Το password πρέπει να έχει 12-72 χαρακτήρες.';
}
if ($password !== $password_confirm) {
    $errors[] = 'Τα δύο passwords δεν ταιριάζουν.';
}
// Rolos: dektoi mono oi duo roloi ths efarmoghs.
if ($role_id !== ROLE_MEMBER && $role_id !== ROLE_LIBRARIAN) {
    $errors[] = 'Επιλέξτε ρόλο (Μέλος ή Βιβλιοθηκονόμος).';
}
if (count($errors) > 0) {
    send_json(422, ['ok' => false, 'message' => implode(' ', $errors)]);
}

// Eidikos kwdikos eggrafhs: prepei na tairiazei me ton kwdiko tou rolou pou epilexthhke.
// H hash_equals() sugkrinei se stathero xrono (opws o elegxos tou CSRF token).
if (!hash_equals(registration_code_for_role($role_id), $registration_code)) {
    send_json(403, ['ok' => false, 'message' => 'Λάθος κωδικός εγγραφής για τον ρόλο ' . role_label($role_id) . '. Η εγγραφή απορρίφθηκε.']);
}

// Apothhkeuoume mono hash. Den apothhkeuoume pote to arxiko password.
$password_hash = password_hash($password, PASSWORD_DEFAULT);

try {
    $id = insert_user($username, $email, $password_hash, $role_id);
    // Epituxia: HTTP 201 Created. To password / password_hash DEN epistrefontai.
    send_json(201, [
        'ok' => true,
        'message' => 'Ο λογαριασμός δημιουργήθηκε ως ' . role_label($role_id) . '. Μπορείτε να συνδεθείτε.',
        'data' => ['id' => $id, 'username' => $username, 'role_id' => $role_id]
    ]);
} catch (PDOException $e) {
    error_log($e->getMessage()); // H texnikh leptomereia paei sto PHP error log, oxi ston xrhsth.
    // 23000 = paraviash UNIQUE: to username h to email uparxei hdh.
    if ($e->getCode() === '23000') {
        send_json(409, ['ok' => false, 'message' => 'Το username ή το email χρησιμοποιείται ήδη.']);
    }
    send_json(500, ['ok' => false, 'message' => 'Πρόβλημα επικοινωνίας με τη βάση δεδομένων.']);
}
