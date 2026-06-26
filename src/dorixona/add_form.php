<?php
// Dorixona Boshqaruv Tizimi - Yangi preparat qo'shish sahifasi
require_once __DIR__ . '/includes/functions.php';

$categories = getCategories();
$suppliers = getSuppliers();

require_once __DIR__ . '/includes/header.php';
?>

<div class="form-page-header">
    <h2 class="form-title">Preparat qo'shish</h2>
    <p class="form-subtitle">Ombordagi yangi dorini ro'yxatga kiriting. Majburiy maydonlar <span class="required-star">*</span> bilan belgilangan.</p>
    <a href="index.php" class="back-link">&larr; Ro'yxatga qaytish</a>
</div>

<div class="form-container-card">
    <h3 class="container-inner-title">Preparat ma'lumotlari</h3>
    
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert-box error-alert"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <form action="add.php" method="POST" class="med-crud-form">
        <input type="hidden" name="csrf_token" value="<?php echo e($csrf_token); ?>">
        
        <div class="form-row single-col">
            <div class="form-group">
                <label for="name">PREPARAT NOMI <span class="required-star">*</span></label>
                <input type="text" id="name" name="name" placeholder="Masalan: Amoksitsillin 500mg" required autocomplete="off">
            </div>
        </div>

        <div class="form-row two-cols">
            <div class="form-group">
                <label for="category_id">KATEGORIYA</label>
                <select id="category_id" name="category_id">
                    <option value="">— Tanlanmagan —</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>"><?php echo sanitize($cat['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="supplier_id">TA'MINOTCHI</label>
                <select id="supplier_id" name="supplier_id">
                    <option value="">— Tanlanmagan —</option>
                    <?php foreach ($suppliers as $sup): ?>
                        <option value="<?php echo $sup['id']; ?>"><?php echo sanitize($sup['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-row two-cols">
            <div class="form-group">
                <label for="price">NARXI (SO'M) <span class="required-star">*</span></label>
                <input type="number" id="price" name="price" step="0.01" min="0" placeholder="0.00" required>
            </div>
            <div class="form-group">
                <label for="quantity">MIQDORI <span class="required-star">*</span></label>
                <input type="number" id="quantity" name="quantity" min="0" placeholder="0" required>
            </div>
        </div>

        <div class="form-row two-cols">
            <div class="form-group">
                <label for="unit">O'LCHOV BIRLIGI</label>
                <input type="text" id="unit" name="unit" value="dona" placeholder="Masalan: quti, dona, flakon, blister">
                <p class="field-help-text">Masalan: quti, dona, flakon, blister.</p>
            </div>
            <div class="form-group">
                <label for="expiry_date">YAROQLILIK MUDDATI <span class="required-star">*</span></label>
                <input type="date" id="expiry_date" name="expiry_date" required>
            </div>
        </div>

        <div class="form-actions-row">
            <button type="submit" class="submit-form-btn">Qo'shish</button>
            <a href="index.php" class="cancel-form-btn">Bekor qilish</a>
        </div>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>