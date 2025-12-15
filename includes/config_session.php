<?php
ini_set('session.use_only_cookies', 1);
ini_set('session.use_strict_mode', 1);

$isLocal = in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1']);
$secure = !$isLocal;

session_set_cookie_params([
    'lifetime' => 86400 * 7,
    'path' => '/',
    'domain' => '',
    'secure' => $secure,
    'httponly' => true
]);

session_start();

$daily_interval = 86400;

if (!isset($_SESSION['last_regeneration']) || (time() - $_SESSION['last_regeneration']) >= $daily_interval) {
    if (isset($_SESSION['userId'])) {
        regenerateSessionIdLoggedIn();
    } else {
        regenerateSessionId();
    }
}

function regenerateSessionIdLoggedIn(): void {
    session_regenerate_id(true);
    $newSessionId = session_create_id();
    $userId = $_SESSION['userId'];
    $sessionId = $newSessionId . '-' . $userId;
    session_id($sessionId);
    $_SESSION['last_regeneration'] = time();
}

function regenerateSessionId(): void {
    session_regenerate_id(true);
    $_SESSION['last_regeneration'] = time();
}