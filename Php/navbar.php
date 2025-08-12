<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start(); // güvenlik için; zaten açıksa tekrar başlatmaz
}
$current_page = basename($_SERVER['PHP_SELF']);
$seciliAd = $_SESSION['secili_personel_ad'] ?? null;
?>
<nav class="navbar navbar-expand-lg navbar-dark" style="background: linear-gradient(90deg, #667eea, #764ba2);">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold text-white" href="admin_panel.php">
            <i class="bi bi-grid-fill"></i> Yönetim Paneli
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='admin_panel.php'?'active':'' ?>" href="admin_panel.php">
                        <i class="bi bi-speedometer2"></i> Anasayfa
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='izin_listesi.php'?'active':'' ?>" href="izin_listesi.php">
    <i class="bi bi-calendar-event"></i> İzinler
</a>

                </li>
                <li class="nav-item">
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='izin_rapor.php'?'active':'' ?>" href="izin_rapor.php">
                        <i class="bi bi-file-earmark-bar-graph"></i> Raporlar
                    </a>
                </li>
                <li class="nav-item">
                    <span class="nav-link text-white">
                        <i class="bi bi-person-circle"></i> <?= htmlspecialchars($_SESSION['admin_kullanici']) ?>
                    </span>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-danger" href="logout.php"><i class="bi bi-box-arrow-right"></i> Çıkış</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
