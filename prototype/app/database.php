<?php
// Reusable function: kathe API kalei get_db_connection() anti na grafei ksana new PDO(...).

/**
 * Summary of get_db_connection
 * @return PDO
 * Dhmiourgei kai epistrefei mia sundesh PDO pros th vash library_db,
 * xrhsimopoiwntas tis ruthmiseis tou app/config.php.
 * H sundesh xrhsimopoiei utf8mb4 (gia na apothhkeuontai swsta ta ellhnika),
 * emfanizei ta sfalmata ws exceptions kai apenergopoiei thn prosomoiwsh
 * prepared statements, wste na xrhsimopoiountai ta pragmatika prepared statements ths MySQL.
 * @throws PDOException An apotuxei h sundesh. To exception to pianei to API pou kalese th sunarthsh.
 */
function get_db_connection(): PDO {
    // Fortwnei tis ruthmiseis ths vashs apo to config.php (topikh metavlhth, oxi global)
    $config = require __DIR__ . '/config.php';

    $dsn = 'mysql:host=' . $config['host'];
    $dsn .= ';dbname=' . $config['name'];
    $dsn .= ';charset=utf8mb4';

    $pdo = new PDO($dsn, $config['user'], $config['password']);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
    return $pdo;
}
