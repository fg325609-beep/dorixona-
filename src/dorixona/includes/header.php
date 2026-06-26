<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dorixona - Ombor Boshqaruv Tizimi</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="main-header">
        <div class="header-container">
            <div class="logo-area" aria-label="Dorixona logotipi">
                <div class="logo-box" aria-hidden="true">Rx</div>
                <div class="logo-text">
                    <h1>Dorixona</h1>
                    <p>OMBOR BOSHQARUV TIZIMI</p>
                </div>
            </div>
            <nav class="main-nav" aria-label="Asosiy navigatsiya">
                <a href="index.php" class="nav-btn <?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'active' : ''; ?>">Ro'yxat</a>
                <a href="add_form.php" class="nav-btn <?php echo (basename($_SERVER['PHP_SELF']) == 'add_form.php') ? 'active' : ''; ?>">Yangi preparat</a>
            </nav>
        </div>
    </header>
    <main class="content-wrapper">