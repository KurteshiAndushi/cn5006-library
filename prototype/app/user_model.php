<?php
// Model: apokleistika prosvash sta dedomena xrhstwn (pinakas users). Den periexei HTML oute JSON.
require_once __DIR__ . '/database.php';

/**
 * Anazhta enan xrhsth me vash th dieuthunsh email tou.
 *
 * @param string $email H dieuthunsh email tou xrhsth.
 * @return array<string, mixed>|false Susxetistikos pinakas me ta pedia
 *     id, username, email, password_hash kai role_id, h false an den vrethei xrhsths.
 */
function find_user_by_email(string $email) {
    $pdo = get_db_connection();
    $stmt = $pdo->prepare('SELECT id, username, email, password_hash, role_id FROM users WHERE email = :email LIMIT 1');
    $stmt->execute(['email' => $email]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/**
 * Kataxwrizei enan neo xrhsth sth vash dedomenwn.
 *
 * @param string $username To username tou xrhsth.
 * @param string $email H dieuthunsh email tou xrhsth.
 * @param string $password_hash To hash tou kwdikou (POTE o idios o kwdikos).
 * @param int $role_id O rolos (1 = Melos, 2 = Vivliothhkonomos).
 * @return int To ID tou neou xrhsth.
 * @throws PDOException Me kwdiko 23000 an to username h to email uparxei hdh (UNIQUE).
 */
function insert_user(string $username, string $email, string $password_hash, int $role_id): int {
    $pdo = get_db_connection();
    // Prepared statement: oi times dinontai ksexwrista apo to SQL (prostasia apo SQL injection).
    $sql = 'INSERT INTO users (username, email, password_hash, role_id)
            VALUES (:username, :email, :password_hash, :role_id)';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'username' => $username,
        'email' => $email,
        'password_hash' => $password_hash,
        'role_id' => $role_id
    ]);
    return (int) $pdo->lastInsertId();
}
