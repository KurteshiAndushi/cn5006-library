<?php
/**
 * Summary of send_json
 * @param int $status
 * @param array $response
 * @return void
 * Stelnei mia apanthsh se morfh JSON me ton kathorismeno HTTP status code kai periexomeno.
 * Orizei tous katallhlous HTTP headers gia JSON, apotrepei thn apothhkeush sthn cache
 * kai prosthetei to header X-Content-Type-Options gia na meiwsei ton kinduno MIME type sniffing.
 * Telos, termatizei thn ektelesh tou script me exit.
 */
function send_json(int $status, array $response): void {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    header('X-Content-Type-Options: nosniff');
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    exit;
}
