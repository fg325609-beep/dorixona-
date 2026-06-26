<?php

require_once __DIR__ . '/../config.php';

function getDB() {
    static $pdo = null;
    
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]);
        } catch (PDOException $e) {
            die("Ma'lumotlar bazasi xatosi: " . $e->getMessage());
        }
    }
    
    return $pdo;
}

function generateCSRFToken() {
    if (empty($_SESSION['csrf_token']) || 
        time() - $_SESSION['csrf_token_time'] > CSRF_TOKEN_LIFETIME) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        $_SESSION['csrf_token_time'] = time();
    }
    return $_SESSION['csrf_token'];
}

function verifyCSRFToken($token) {
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    
    if (time() - $_SESSION['csrf_token_time'] > CSRF_TOKEN_LIFETIME) {
        unset($_SESSION['csrf_token']);
        unset($_SESSION['csrf_token_time']);
        return false;
    }
    
    return hash_equals($_SESSION['csrf_token'], $token);
}

function e($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

function formatPrice($price) {
    return number_format($price, 0, '.', ' ') . ' so\'m';
}

function formatDate($date) {
    return date('d.m.Y', strtotime($date));
}

function isExpiringSoon($expiry_date, $days = EXPIRY_WARNING_DAYS) {
    $expiry = new DateTime($expiry_date);
    $now = new DateTime();
    $interval = $now->diff($expiry);
    return $interval->days <= $days && $interval->invert === 0;
}

function isExpired($expiry_date) {
    return strtotime($expiry_date) < time();
}

function isLowStock($quantity) {
    return $quantity < LOW_STOCK_THRESHOLD;
}

function setMessage($message, $type = 'info') {
    $_SESSION['message'] = $message;
    $_SESSION['message_type'] = $type;
}

function getMessage() {
    if (isset($_SESSION['message'])) {
        $message = [
            'text' => $_SESSION['message'],
            'type' => $_SESSION['message_type']
        ];
        unset($_SESSION['message']);
        unset($_SESSION['message_type']);
        return $message;
    }
    return null;
}

function validateRequired($value, $field_name) {
    if (empty(trim($value))) {
        throw new Exception("'$field_name' maydoni to'ldirilishi shart");
    }
}

function validateNumber($value, $field_name) {
    if (!is_numeric($value) || $value < 0) {
        throw new Exception("'$field_name' maydoni to'g'ri raqam bo'lishi kerak");
    }
}

function validateDate($value, $field_name) {
    $date = DateTime::createFromFormat('Y-m-d', $value);
    if (!$date || $date->format('Y-m-d') !== $value) {
        throw new Exception("'$field_name' maydoni to'g'ri sana bo'lishi kerak (YYYY-MM-DD)");
    }
}

function paginate($base_query, $page = 1, $per_page = 20, $params = []) {
    $page = max(1, (int)$page);
    $offset = ($page - 1) * $per_page;
    
    $count_query = "SELECT COUNT(*) as total FROM ($base_query) as subquery";
    $pdo = getDB();
    $stmt = $pdo->prepare($count_query);
    $stmt->execute($params);
    $total = $stmt->fetch()['total'];
    
    $total_pages = ceil($total / $per_page);
    
    $query = $base_query . " LIMIT $per_page OFFSET $offset";
    
    return [
        'query' => $query,
        'total' => $total,
        'total_pages' => $total_pages,
        'current_page' => $page,
        'per_page' => $per_page
    ];
}

function getCategories() {
    $pdo = getDB();
    $stmt = $pdo->query("SELECT * FROM categories ORDER BY name");
    return $stmt->fetchAll();
}

function getSuppliers() {
    $pdo = getDB();
    $stmt = $pdo->query("SELECT * FROM suppliers ORDER BY name");
    return $stmt->fetchAll();
}

function getStatistics() {
    $pdo = getDB();
    
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM medicines");
    $total_medicines = $stmt->fetch()['count'];
    
    $stmt = $pdo->query("SELECT SUM(price * quantity) as total FROM medicines");
    $total_value = $stmt->fetch()['total'] ?? 0;
    
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM medicines WHERE quantity < " . LOW_STOCK_THRESHOLD);
    $low_stock = $stmt->fetch()['count'];
    
    $expiry_date = date('Y-m-d', strtotime('+' . EXPIRY_WARNING_DAYS . ' days'));
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM medicines WHERE expiry_date <= ?");
    $stmt->execute([$expiry_date]);
    $expiring_soon = $stmt->fetch()['count'];
    
    return [
        'total_medicines' => $total_medicines,
        'total_value' => $total_value,
        'low_stock' => $low_stock,
        'expiring_soon' => $expiring_soon
    ];
}