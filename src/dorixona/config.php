<?php

define('DB_HOST', 'localhost');
define('DB_NAME', 'dorixona');
define('DB_USER', 'root');
define('DB_PASS', '');

define('SITE_NAME', 'Dorixona Boshqaruv Tizimi');
define('SITE_URL', 'http://localhost/dorixona');

define('CSRF_TOKEN_LIFETIME', 3600);
define('LOW_STOCK_THRESHOLD', 10);
define('EXPIRY_WARNING_DAYS', 30);

ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'domain' => '',
    'secure' => isset($_SERVER['HTTPS']),
    'httponly' => true,
    'samesite' => 'Strict'
]);
session_start();

function sanitize($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

function validate_csrf($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function format_money($amount) {
    return number_format($amount, 0, '.', ' ') . " so'm";
}

function generate_unique_code($pdo) {
    $stmt = $pdo->query("SELECT COUNT(*) FROM medicines");
    $count = $stmt->fetchColumn() + 1;
    return "RX-" . date('y') . "-" . str_pad($count, 4, '0', STR_PAD_LEFT);
}
?>