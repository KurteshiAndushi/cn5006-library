<?php
// Model: prosvash sta dedomena vivliwn (pinakas books). Tha epektathei sto Meros V΄.
require_once __DIR__ . '/database.php';

/**
 * Epistrefei posa antitupa uparxoun sunolika kai posa einai diathesima.
 *
 * Diathesimo antitupo = den exei energh krathsh (state_code = 'active')
 * KAI den exei energo daneismo (returned_at IS NULL).
 * Ta LEFT JOIN kratoun ola ta vivlia. An ena vivlio den exei energh krathsh,
 * to r.id einai NULL. An den exei energo daneismo, to l.id einai NULL.
 *
 * @return array<string, int> ['total' => ..., 'available' => ...]
 */
function count_books(): array {
    $pdo = get_db_connection();
    $sql = 'SELECT COUNT(*) AS total,
                   SUM(r.id IS NULL AND l.id IS NULL) AS available
            FROM books b
            LEFT JOIN reservations r ON r.book_id = b.id AND r.state_code = \'active\'
            LEFT JOIN loans l ON l.book_id = b.id AND l.returned_at IS NULL';
    $stmt = $pdo->prepare($sql); // Prepared statement, akomh kai xwris parameters.
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return [
        'total' => (int) $row['total'],
        'available' => (int) $row['available']
    ];
}
