<?php
// Aktif sayfa belirleme - MVC URL yapısından
$currentUrl = isset($_GET['url']) ? $_GET['url'] : '';
$urlParts = explode('/', $currentUrl);
$currentController = isset($urlParts[0]) ? $urlParts[0] : 'home';
$currentAction = isset($urlParts[1]) ? $urlParts[1] : 'index';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo APP_NAME; ?> - Yapılacaklar Uygulaması</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/public/css/style.css">
</head>
<body>

<!-- Ana Kutu -->
<div class="container py-4">
<div class="main-box">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light border-bottom">
    <div class="container-fluid">
        <a class="navbar-brand d-flex align-items-center" href="<?php echo BASE_URL; ?>">
            <i class="bi bi-check2-square text-primary fs-3 me-2"></i>
            <span class="fw-bold text-primary fs-4"><?php echo APP_NAME; ?></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link <?php echo ($currentController == 'home' || $currentController == '') ? 'active btn btn-primary text-white rounded-pill px-3 mx-1' : 'mx-1'; ?>" href="<?php echo BASE_URL; ?>">
                        <i class="bi bi-house-door"></i> Anasayfa
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($currentAction == 'ekle') ? 'active btn btn-primary text-white rounded-pill px-3 mx-1' : 'mx-1'; ?>" href="<?php echo BASE_URL; ?>/?url=task/ekle">
                        <i class="bi bi-plus-circle"></i> Ekle
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($currentAction == 'yapilacaklar') ? 'active btn btn-primary text-white rounded-pill px-3 mx-1' : 'mx-1'; ?>" href="<?php echo BASE_URL; ?>/?url=task/yapilacaklar">
                        <i class="bi bi-list-task"></i> Yapılacaklar
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($currentAction == 'yapilmislar') ? 'active btn btn-primary text-white rounded-pill px-3 mx-1' : 'mx-1'; ?>" href="<?php echo BASE_URL; ?>/?url=task/yapilmislar">
                        <i class="bi bi-check2"></i> Yapılmışlar
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($currentAction == 'ertelenenler') ? 'active btn btn-primary text-white rounded-pill px-3 mx-1' : 'mx-1'; ?>" href="<?php echo BASE_URL; ?>/?url=task/ertelenenler">
                        <i class="bi bi-clock-history"></i> Ertelenenler
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($currentAction == 'taslaklar') ? 'active btn btn-primary text-white rounded-pill px-3 mx-1' : 'mx-1'; ?>" href="<?php echo BASE_URL; ?>/?url=task/taslaklar">
                        <i class="bi bi-file-earmark"></i> Taslaklar
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Sayfa İçeriği -->
<div class="main-content p-4">
