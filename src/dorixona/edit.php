<?php
// Dorixona Boshqaruv Tizimi - Tahrirlash sahifasi
require_once __DIR__ . '/includes/functions.php';

// ID tekshirish
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    setMessage('Noto\'g\'ri ID', 'error');
    header('Location: index.php');
    exit;
}

// Preparatni olish
$pdo = getDB();
$stmt = $pdo->prepare("SELECT * FROM medicines WHERE id = :id");
$stmt->execute([':id' => $id]);
$medicine = $stmt->fetch();

if (!$medicine) {
    setMessage('Preparat topilmadi', 'error');
    header('Location: index.php');
    exit;
}

$categories = getCategories();
$suppliers = getSuppliers();
?>

<?php include __DIR__ . '/includes/header.php'; ?>

<section class="form-section">
    <div class="form-container">
        <h2>Preparatni tahrirlash</h2>
        
        <form method="POST" action="edit_save.php" class="medicine-form">
            <input type="hidden" name="csrf_token" value="<?php echo e($csrf_token); ?>">
            <input type="hidden" name="id" value="<?php echo e($medicine['id']); ?>">
            
            <div class="form-row">
                <div class="form-group">
                    <label for="name">Preparat nomi *</label>
                    <input type="text" 
                           id="name" 
                           name="name" 
                           required 
                           class="form-control"
                           value="<?php echo e($medicine['name']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="category_id">Kategoriya</label>
                    <select id="category_id" name="category_id" class="form-control">
                        <option value="">Kategoriyani tanlang</option>
                        <?php foreach ($categories as $category): ?>
                        <option value="<?php echo e($category['id']); ?>" 
                                <?php echo $medicine['category_id'] == $category['id'] ? 'selected' : ''; ?>>
                            <?php echo e($category['name']); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="supplier_id">Ta'minotchi</label>
                    <select id="supplier_id" name="supplier_id" class="form-control">
                        <option value="">Ta'minotchini tanlang</option>
                        <?php foreach ($suppliers as $supplier): ?>
                        <option value="<?php echo e($supplier['id']); ?>" 
                                <?php echo $medicine['supplier_id'] == $supplier['id'] ? 'selected' : ''; ?>>
                            <?php echo e($supplier['name']); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="price">Narxi (so'm) *</label>
                    <input type="number" 
                           id="price" 
                           name="price" 
                           required 
                           min="0" 
                           step="1"
                           class="form-control"
                           value="<?php echo e($medicine['price']); ?>">
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="quantity">Miqdori *</label>
                    <input type="number" 
                           id="quantity" 
                           name="quantity" 
                           required 
                           min="0" 
                           step="1"
                           class="form-control"
                           value="<?php echo e($medicine['quantity']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="unit">O'lchov birligi</label>
                    <input type="text" 
                           id="unit" 
                           name="unit" 
                           class="form-control"
                           value="<?php echo e($medicine['unit']); ?>">
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="expiry_date">Yaroqlilik muddati *</label>
                    <input type="date" 
                           id="expiry_date" 
                           name="expiry_date" 
                           required 
                           class="form-control"
                           value="<?php echo e($medicine['expiry_date']); ?>">
                </div>
            </div>
            
            <div class="form-group">
                <label for="description">Tavsif</label>
                <textarea id="description" 
                          name="description" 
                          rows="4" 
                          class="form-control"><?php echo e($medicine['description']); ?></textarea>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Saqlash</button>
                <a href="index.php" class="btn btn-secondary">Bekor qilish</a>
            </div>
        </form>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>