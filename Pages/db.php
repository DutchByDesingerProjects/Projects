<?php
// /Pages/db.php — PDO + CSRF + helpers
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* ===== DB-instellingen (pas aan) ===== */
const DB_HOST = 'localhost';
const DB_NAME = 'dbdbase';
const DB_USER = 'dbdadmin';
const DB_PASS = 'oo1@z]s*3qXYTHl_'; // <— vul in

function db(): PDO {
    static $pdo = null;
    if ($pdo instanceof PDO) return $pdo;

    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    return $pdo;
}

/* ===== CSRF ===== */
function ensure_csrf(): void {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
}
function check_csrf(string $tokenFromPost): bool {
    return isset($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $tokenFromPost);
}

/* ===== IP helper ===== */
function client_ip(): string {
    foreach (['HTTP_CLIENT_IP','HTTP_X_FORWARDED_FOR','HTTP_CF_CONNECTING_IP','REMOTE_ADDR'] as $h) {
        if (!empty($_SERVER[$h])) {
            $ip = explode(',', $_SERVER[$h])[0];
            return substr($ip, 0, 45);
        }
    }
    return '0.0.0.0';
}
