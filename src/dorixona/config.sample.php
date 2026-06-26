<?php
// Dorixona Boshqaruv Tizimi - Konfiguratsiya namunasi
// Bu faylni config.php nomi bilan nusxa ko'chiring va ma'lumotlarni to'ldiring

// Ma'lumotlar bazasi sozlamalari
define('DB_HOST', 'localhost');
define('DB_NAME', 'dorixona');
define('DB_USER', 'root');
define('DB_PASS', '');

// Sayt sozlamalari
define('SITE_NAME', 'Dorixona Boshqaruv Tizimi');
define('SITE_URL', 'http://localhost/dorixona');

// Xavfsizlik sozlamalari
define('CSRF_TOKEN_LIFETIME', 3600); // 1 soat
define('LOW_STOCK_THRESHOLD', 10); // Kam qolgan zaxira chegarasi
define('EXPIRY_WARNING_DAYS', 30); // Muddati yaqinlashgan ogohlantirish (kun)

// Sessiya sozlamalari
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