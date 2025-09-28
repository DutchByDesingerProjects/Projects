<?php
declare(strict_types=1);
session_start();

// Alle sessie-gegevens wissen
$_SESSION = [];

// Cookie vernietigen (indien aanwezig)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Sessie zelf vernietigen
session_destroy();

// Terug naar homepage
header('Location: /index.php');
exit;
