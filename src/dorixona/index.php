<?php
// Dorixona Boshqaruv Tizimi - Bosh sahifa
require_once __DIR__ . '/includes/functions.php';

// Qidiruv va filtr parametrlari
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category_filter = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';

// Asosiy so'rov
$sql = "SELECT m.*, c.name as category_name, s.name as supplier_name 
        FROM medicines m 
        LEFT JOIN categories c ON m.category_id = c.id 
        LEFT JOIN suppliers s ON m.supplier_id = s.id 
        WHERE 1=1";
$params = [];

// Qidiruv
if (!empty($search)) {
    $sql .= " AND (m.name LIKE :search OR m.description LIKE :search)";
    $params[':search'] = "%$search%";
}

// Kategoriya filtri
if ($category_filter > 0) {
    $sql .= " AND m.category_id = :category";
    $params[':category'] = $category_filter;
}

// Holat filtri
if ($status_filter === 'low_stock') {
    $sql .= " AND m.quantity < " . LOW_STOCK_THRESHOLD;
} elseif ($status_filter === 'expiring') {
    $expiry_date = date('Y-m-d', strtotime('+' . EXPIRY_WARNING_DAYS . ' days'));
    $sql .= " AND m.expiry_date <= :expiry";
    $params[':expiry'] = $expiry_date;
} elseif ($status_filter === 'expired') {
    $sql .= " AND m.expiry_date < CURDATE()";
}

$sql .= " ORDER BY m.name ASC";

// Sahifalash
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = 20;
$pagination = paginate($sql, $page, $per_page);

// Ma'lumotlarni olish
$pdo = getDB();
$stmt = $pdo->prepare($pagination['query']);
$stmt->execute($params);
$medicines = $stmt->fetchAll();

$categories = getCategories();
$statistics = getStatistics();

// Hisoblash
$total_types = $statistics['total_medicines'];
$total_value = $statistics['total_value'];
$low_stock_count = $statistics['low_stock'];
$expiring_count = $statistics['expiring_soon'];
$current_date = new DateTime();

require_once __DIR__ . '/includes/header.php';
?>

<div class="page-title-section">
    <div class="title-left">
        <p class="section-badge" id="ombor-holati-label">OMBOR HOLATI</p>
        <h2 class="main-page-title" aria-describedby="ombor-holati-label">Preparatlar ro'yxati</h2>
        <p class="section-desc">Joriy zaxiradagi barcha dorilar, narxlari va yaroqlilik muddatlari.</p>
    </div>
    <a href="add_form.php" class="add-new-btn"><span aria-hidden="true">+</span> Yangi preparat</a>
</div>

<div class="stats-grid" role="region" aria-label="Ombor statistikasi">
    <div class="stat-card">
        <p class="stat-label">JAMI NOMLANISH</p>
        <p class="stat-value"><?php echo $total_types; ?></p>
    </div>
    <div class="stat-card">
        <p class="stat-label">OMBOR QIYMATI</p>
        <p class="stat-value"><?php echo format_money($total_value); ?></p>
    </div>
    <div class="stat-card warning">
        <p class="stat-label">KAM QOLGAN</p>
        <p class="stat-value"><?php echo $low_stock_count; ?></p>
    </div>
    <div class="stat-card danger">
        <p class="stat-label">MUDDATI YAQIN/O'TGAN</p>
        <p class="stat-value"><?php echo $expiring_count; ?></p>
    </div>
</div>

<div class="filter-section" role="search" aria-label="Qidiruv va filtrlar paneli">
    <h3 class="filter-title">Qidiruv va filtr</h3>
    <div class="filter-inputs-row">
        <div class="input-wrap search-wrap">
            <input type="text" id="searchInput" placeholder="Preparat nomi bo'yicha qidirish..." aria-label="Preparat nomi bo'yicha qidirish">
        </div>
        <div class="input-wrap select-wrap">
            <select id="categoryFilter" aria-label="Kategoriya bo'yicha filtrlash">
                <option value="all">Barcha kategoriyalar</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo e($cat['id']); ?>"><?php echo e($cat['name']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="input-wrap select-wrap">
            <select id="statusFilter" aria-label="Holat bo'yicha filtrlash">
                <option value="all">Barcha holatlar</option>
                <option value="tugagan">Muddati o'tgan / tugagan</option>
                <option value="diqqat">Diqqat talab qiladi</option>
                <option value="yaxshi">Yaxshi holatda</option>
            </select>
        </div>
    </div>
</div>

<div class="medicines-grid" id="medicinesGrid" role="region" aria-label="Preparatlar kartotekasi">
    <?php if (empty($medicines)): ?>
        <p class="no-data">Omborda hozircha hech qanday preparat mavjud emas.</p>
    <?php else: ?>
        <?php foreach ($medicines as $med): 
            // Логика вычисления статусов для визуальных бейджей
            $alert_status = 'yaxshi';
            $alert_text = '';
            
            $expiry = new DateTime($med['expiry_date']);
            $interval = $current_date->diff($expiry);
            $days_left = $interval->days;
            
            if ($med['quantity'] == 0) {
                $alert_status = 'tugagan';
                $alert_text = 'TUGAGAN';
            } elseif ($expiry < $current_date) {
                $alert_status = 'tugagan';
                $alert_text = 'MUDDATI O\'TGAN';
            } elseif ($days_left <= 30 && $interval->invert == 0) {
                $alert_status = 'diqqat';
                $alert_text = $days_left . " KUN QOLDI";
            } elseif ($med['quantity'] < 10) {
                $alert_status = 'diqqat';
                $alert_text = 'KAM QOLDI';
            }
        ?>
            <div class="medicine-card border-<?php echo $alert_status; ?>" 
                 data-name="<?php echo strtolower(sanitize($med['name'])); ?>"
                 data-category="<?php echo sanitize($med['category_name']); ?>"
                 data-status="<?php echo $alert_status; ?>">
                
                <?php if (!empty($alert_text)): ?>
                    <span class="badge badge-<?php echo $alert_status; ?>"><?php echo $alert_text; ?></span>
                <?php endif; ?>
                
                <p class="med-code">#<?php echo e($med['id']); ?></p>
                <h4 class="med-name"><?php echo sanitize($med['name']); ?></h4>
                
                <div class="med-tags">
                    <span class="tag-cat"><?php echo sanitize($med['category_name'] ?? 'Kategoriyasiz'); ?></span>
                    <span class="tag-sup"><?php echo sanitize($med['supplier_name'] ?? 'Ta\'minotchisiz'); ?></span>
                </div>
                
                <div class="med-meta-grid">
                    <div class="meta-item">
                        <span class="meta-lbl">NARXI</span>
                        <span class="meta-val val-bold"><?php echo format_money($med['price']); ?></span>
                    </div>
                    <div class="meta-item">
                        <span class="meta-lbl">MIQDORI</span>
                        <span class="meta-val <?php echo ($med['quantity'] == 0) ? 'text-zero' : ''; ?>">
                            <?php echo $med['quantity'] . ' ' . sanitize($med['unit']); ?>
                        </span>
                    </div>
                    <div class="meta-item">
                        <span class="meta-lbl">YAROQLILIK</span>
                        <span class="meta-val"><?php echo date('d.m.Y', strtotime($med['expiry_date'])); ?></span>
                    </div>
                    <div class="meta-item">
                        <span class="meta-lbl">QO'SHILGAN</span>
                        <span class="meta-val"><?php echo date('d.m.Y', strtotime($med['created_at'])); ?></span>
                    </div>
                </div>
                
                <div class="card-actions">
                    <button type="button" class="action-btn edit-btn" onclick="location.href='edit.php?id=<?php echo $med['id']; ?>'">Tahrirlash</button>
                    <form action="delete.php" method="POST" class="delete-form" onsubmit="return confirmDelete('<?php echo sanitize($med['name']); ?>');">
                        <input type="hidden" name="id" value="<?php echo $med['id']; ?>">
                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                        <button type="submit" class="action-btn delete-btn">O'chirish</button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>