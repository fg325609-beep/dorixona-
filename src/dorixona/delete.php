<?php
// Dorixona Boshqaruv Tizimi - O'chirish (faqat POST)
require_once __DIR__ . '/includes/functions.php';

// Faqat POST so'rovni qabul qilish
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    setMessage('Noto\'g\'ri so\'rov turi', 'error');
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
    // Preparatni olish (ogohlantirish uchun)
    $pdo = getDB();
    $stmt = $pdo->prepare("SELECT name FROM medicines WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $medicine = $stmt->fetch();
    
    if (!$medicine) {
        setMessage('Preparat topilmadi', 'error');
        header('Location: index.php');
        exit;
    }
    
    // O'chirish
    $stmt = $pdo->prepare("DELETE FROM medicines WHERE id = :id");
    $stmt->execute([':id' => $id]);
    
    setMessage('"' . $medicine['name'] . '" muvaffaqiyatli o\'chirildi!', 'success');
    header('Location: index.php');
    exit;
    
} catch (Exception $e) {
    setMessage('Xatolik: ' . $e->getMessage(), 'error');
    header('Location: index.php');
    exit;
}
?>