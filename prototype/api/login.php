<?php
/**
 * Summary of login.php
 * Sundesh xrhsth me email kai password.
 * Se epituxia dhmiourgei session me user_id, username kai role_id
 * kai epistrefei sth JavaScript th selida sthn opoia tha metavei (dashboard.php).
 */

require_once __DIR__ . '/../app/user_model.php';
require_once __DIR__ . '/../app/response.php';
require_once __DIR__ . '/../app/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_json(405, ['ok' => false, 'message' => 'Χρειάζεται POST.']);
}

// Diavazoume to swma tou HTTP request (JSON) kai to metatrepoume se PHP array.
$data = json_decode(file_get_contents('php://input'), true);
$email = '';
$password = '';
if (is_array($data)) {
    if (isset($data['email']) && is_string($data['email'])) {
        $email = strtolower(trim($data['email']));
    }
    if (isset($data['password']) && is_string($data['password'])) {
        $password = $data['password'];
    }
}

// Elegxos egkurothtas: egkuro email kai mh keno password, alliws 422.
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
    send_json(422, ['ok' => false, 'message' => 'Συμπληρώστε έγκυρο email και password.']);
}

try {
    $user = find_user_by_email($email);
    /* H password_verify() elegxei an to password tairiazei me to hash ths vashs.
    Idio geniko mhnuma eite den uparxei to email eite einai lathos to password,
    wste na mhn apokaluptoume poia email uparxoun. */
    if (!$user || !password_verify($password, $user['password_hash'])) {
        send_json(401, ['ok' => false, 'message' => 'Λανθασμένο email ή password.']);
    }

    start_app_session();
    /* Neo session ID meta to login (to true diagrafei to palio): prostasia apo session fixation.
    Meta apothhkeuoume sto session akrivws osa zhta h ekfwnhsh: user_id, username, role_id.
    O rolos erxetai apo th VASH, oxi apo ton browser. */
    session_regenerate_id(true);
    $_SESSION = [];
    $_SESSION['user_id'] = (int) $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role_id'] = (int) $user['role_id'];

    // Koino dashboard gia olous tous rolous. H PHP den kanei h idia thn anakateuthunsh:
    // epistrefei th dieuthunsh kai thn anakateuthunsh thn kanei h JavaScript.
    send_json(200, [
        'ok' => true,
        'message' => 'Επιτυχής σύνδεση.',
        'data' => [
            'username' => $user['username'],
            'role_id' => (int) $user['role_id'],
            'redirect' => 'dashboard.php'
        ]
    ]);
} catch (PDOException $e) {
    error_log($e->getMessage());
    send_json(500, ['ok' => false, 'message' => 'Πρόβλημα επικοινωνίας με τη βάση δεδομένων.']);
}
