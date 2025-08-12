<?php
require 'auth_check.php';
require 'db_connect.php';

// Toplam personel sayısı
$pCount = 0;
if ($res = $conn->query("SELECT COUNT(*) AS sayi FROM Personel")) {
    $pCount = (int)$res->fetch_assoc()['sayi'];
}

// Toplam izin sayısı
$iCount = 0;
if ($res = $conn->query("SELECT COUNT(*) AS sayi FROM Izinler")) {
    $iCount = (int)$res->fetch_assoc()['sayi'];
}

// Seçili personel adı session'dan (varsa)
$seciliPersonelAd = $_SESSION['secili_personel_ad'] ?? null;

// Son 5 izin kaydı
// Son 5 izin kaydı
$sonIzinler = $conn->query("
    SELECT i.Id, p.AdSoyad, it.IzinTuru, i.BaslangicTarihi, i.BitisTarihi, i.GunSayisi
    FROM Izinler i
    JOIN Personel p ON i.PersonelAdSoyad = p.AdSoyad
    JOIN IzinTurleri it ON i.IzinTurId = it.Id
    ORDER BY i.BaslangicTarihi DESC
    LIMIT 5
");


// Son 5 personel kaydı
$sonPersoneller = $conn->query("
    SELECT Id, AdSoyad, Departman, Pozisyon
    FROM Personel
    ORDER BY Id DESC
    LIMIT 5
");
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Yönetim Paneli | Personel İzin Takip Sistemi</title>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet" />

<style>
    body {
        background: #f4f6f9;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .navbar {
        background: linear-gradient(90deg, #4e54c8, #8f94fb);
    }
    .navbar-brand, .nav-link {
        color: #fff !important;
        font-weight: 500;
    }
    .nav-link.active {
        background: rgba(255,255,255,0.2);
        border-radius: 6px;
    }
    .dashboard-header {
        background: linear-gradient(90deg, #667eea, #764ba2);
        color: white;
        padding: 20px;
        border-radius: 12px;
        margin-bottom: 25px;
    }
    .card-custom {
        border-radius: 10px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        background: white;
    }
    .stat-card {
        border: none;
        border-radius: 12px;
        padding: 20px;
        text-align: center;
        color: #fff;
        font-weight: bold;
        transition: 0.3s;
    }
    .stat-card:hover {
        transform: scale(1.05);
    }
    .bg-gradient-blue {
        background: linear-gradient(45deg, #36d1dc, #5b86e5);
    }
    .bg-gradient-green {
        background: linear-gradient(45deg, #56ab2f, #a8e063);
    }
    .bg-gradient-orange {
        background: linear-gradient(45deg, #f7971e, #ffd200);
    }
    .quick-btn {
        width: 100%;
        font-weight: 500;
        padding: 10px;
    }
    .table thead {
        background: #f1f1f1;
    }
</style>

</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
        <a class="navbar-brand" href="admin_panel.php">
            <i class="bi bi-speedometer2"></i> Yönetim Paneli
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='admin_panel.php'?'active':'' ?>" href="admin_panel.php">
                        <i class="bi bi-house"></i> Anasayfa
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='personel_liste.php'?'active':'' ?>" href="personel_liste.php">
                        <i class="bi bi-people"></i> Personeller
                    </a>
                </li>
            <a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='izin_rapor.php'?'active':'' ?>" href="izin_rapor.php">
    <i class="bi bi-calendar-event"></i> İzinler
</a>
    

                <li class="nav-item">
                    <a class="nav-link text-danger" href="logout.php">
                        <i class="bi bi-box-arrow-right"></i> Çıkış
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- DASHBOARD HEADER -->
<div class="container mt-4">
    <div class="dashboard-header">
        <h3><i class="bi bi-speedometer2"></i> Hoşgeldiniz, <?= htmlspecialchars($_SESSION['admin_kullanici']) ?></h3>
        <p>Personel ve izin yönetimini buradan yapabilirsiniz.</p>
    </div>

    <!-- STAT CARDS -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="stat-card bg-gradient-blue">
                <h4><?= $pCount ?></h4>
                <p>Toplam Personel</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card bg-gradient-green">
                <h4><?= $iCount ?></h4>
                <p>Toplam İzin</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card bg-gradient-orange">
                <h4><?= $seciliPersonelAd ?: 'Seçili Yok' ?></h4>
                <p>Seçili Personel</p>
            </div>
        </div>
    </div>

    <!-- QUICK LINKS -->
    <div class="card-custom mb-4">
        <div class="card-header fw-bold">
            <i class="bi bi-lightning-charge"></i> Hızlı Erişim
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <a href="personel_liste.php" class="btn btn-outline-primary quick-btn">
                        <i class="bi bi-person-lines-fill"></i> Personel Listesi
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="izin_liste.php" class="btn btn-outline-success quick-btn">
                        <i class="bi bi-calendar-event"></i> İzin Listesi
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="izin_rapor.php" class="btn btn-outline-warning quick-btn">
                        <i class="bi bi-file-earmark-bar-graph"></i> Raporlar
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- SON İZİNLER VE PERSONELLER -->
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card-custom">
                <div class="card-header">
                    <i class="bi bi-clock-history"></i> Son İzinler
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Personel</th>
                                <th>Tür</th>
                                <th>Başlangıç</th>
                                <th>Gün</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($sonIzinler->num_rows): while($row=$sonIzinler->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['AdSoyad']) ?></td>
                                <td><?= htmlspecialchars($row['IzinTuru']) ?></td>
                                <td><?= date('d.m.Y', strtotime($row['BaslangicTarihi'])) ?></td>
                                <td><?= $row['GunSayisi'] ?></td>
                            </tr>
                            <?php endwhile; else: ?>
                            <tr><td colspan="4" class="text-center text-muted">Kayıt Yok</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card-custom">
                <div class="card-header">
                    <i class="bi bi-person-badge"></i> Son Eklenen Personeller
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Ad Soyad</th>
                                <th>Departman</th>
                                <th>Pozisyon</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($sonPersoneller->num_rows): while($per=$sonPersoneller->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($per['AdSoyad']) ?></td>
                                <td><?= htmlspecialchars($per['Departman'] ?: '-') ?></td>
                                <td><?= htmlspecialchars($per['Pozisyon'] ?: '-') ?></td>
                            </tr>
                            <?php endwhile; else: ?>
                            <tr><td colspan="3" class="text-center text-muted">Kayıt Yok</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
