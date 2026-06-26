<?php
// Dorixona Boshqaruv Tizimi - Tahrirlashni saqlash (process)
require_once __DIR__ . '/includes/functions.php';

// Faqat POST so'rovni qabul qilish
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// CSRF tekshirish
if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
    setMessage('Xavfsizlik xatosi. Qaytadan urinib ko\'ring.', 'error');
    header('Location: index.php');
    exit;
}

// ID tekshirish
$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
if ($id <= 0) {
    setMessage('Noto\'g\'ri ID', 'error');
    header('Location: index.php');
    exit;
}

try {
    // Validatsiya
    validateRequired($_POST['name'] ?? '', 'Preparat nomi');
    validateRequired($_POST['price'] ?? '', 'Narxi');
    validateRequired($_POST['quantity'] ?? '', 'Miqdori');
    validateRequired($_POST['expiry_date'] ?? '', 'Yaroqlilik muddati');
    
    validateNumber($_POST['price'] ?? '', 'Narxi');
    validateNumber($_POST['quantity'] ?? '', 'Miqdori');
    validateDate($_POST['expiry_date'] ?? '', 'Yaroqlilik muddati');
    
    // Ma'lumotlarni tayyorlash
    $name = trim($_POST['name']);
    $category_id = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
    $supplier_id = !empty($_POST['supplier_id']) ? (int)$_POST['supplier_id'] : null;
    $price = (float)$_POST['price'];
    $quantity = (int)$_POST['quantity'];
    $unit = !empty($_POST['unit']) ? trim($_POST['unit']) : 'dona';
    $expiry_date = $_POST['expiry_date'];
    $description = !empty($_POST['description']) ? trim($_POST['description']) : null;
    
    // Bazaga yangilash
    $pdo = getDB();
    $stmt = $pdo->prepare("
        UPDATE medicines 
        SET name = :name, 
            category_id = :category_id, 
            supplier_id = :supplier_id, 
            price = :price, 
            quantity = :quantity, 
            unit = :unit, 
            expiry_date = :expiry_date, 
            description = :description
        WHERE id = :id
    ");
    
    $stmt->execute([
        ':name' => $name,
        ':category_id' => $category_id,
        ':supplier_id' => $supplier_id,
        ':price' => $price,
        ':quantity' => $quantity,
        ':unit' => $unit,
        ':expiry_date' => $expiry_date,
        ':description' => $description,
        ':id' => $id
    ]);
    
    setMessage('Preparat muvaffaqiyatli yangilandi!', 'success');
    header('Location: index.php');
    exit;
    
} catch (Exception $e) {
    setMessage('Xatolik: ' . $e->getMessage(), 'error');
    header('Location: edit.php?id=' . $id);
    exit;
}