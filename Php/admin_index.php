<?php
require 'auth_check.php';
require 'db_connect.php';

// Personel sayısı
$personel_sorgu = $conn->query("SELECT COUNT(*) as toplam FROM Personel");
$personel_sayi = $personel_sorgu ? $personel_sorgu->fetch_assoc()['toplam'] : 0;

// İzin sayısı
$izin_sorgu = $conn->query("SELECT COUNT(*) as toplam FROM Izinler");
$izin_sayi = $izin_sorgu ? $izin_sorgu->fetch_assoc()['toplam'] : 0;
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Admin Paneli | Personel İzin Takip Sistemi</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" />
<style>
    body {
        background: #f8f9fa;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .sidebar {
        width: 250px;
        height: 100vh;
        position: fixed;
        background: #667eea;
        color: white;
        padding-top: 20px;
        border-radius: 0 15px 15px 0;
    }
    .sidebar a {
        color: white;
        text-decoration: none;
        padding: 12px 20px;
        display: block;
        font-weight: 600;
        font-size: 16px;
        border-radius: 5px;
        margin: 5px 10px;
    }
    .sidebar a:hover, .sidebar a.active {
        background: #5563d6;
        color: #fff;
    }
    .main-content {
        margin-left: 270px;
        padding: 30px;
    }
    .card {
        border-radius: 15px;
        box-shadow: 0 4px 15px rgb(102 126 234 / 0.25);
        border: none;
        padding: 20px;
        background: white;
        transition: 0.3s ease;
    }
    .card:hover {
        box-shadow: 0 6px 20px rgb(102 126 234 / 0.4);
    }
    .header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
    }
    .header h2 {
        color: #333;
        font-weight: 700;
    }
    .user-profile {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .user-profile img {
        border-radius: 50%;
        width: 45px;
        height: 45px;
        object-fit: cover;
    }
    .user-profile div {
        line-height: 1;
    }
    .user-profile .fw-bold {
        font-weight: 700;
        color: #333;
    }
    .user-profile small {
        color: #666;
    }
</style>
</head>
<body>

<div class="sidebar">
    <h4 class="text-center mb-4">Admin Paneli</h4>
    <a href="admin_index.php" class="active"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="personel_liste.php"><i class="bi bi-people"></i> Personel Listesi</a>
    <a href="izin_liste.php"><i class="bi bi-calendar-event"></i> İzin Listesi</a>
    <a href="raporlar.php"><i class="bi bi-file-earmark-spreadsheet"></i> Raporlar</a>
    <a href="personel_ekle.php"><i class="bi bi-person-plus"></i> Yeni Personel Ekle</a>
    <a href="izin_ekle.php"><i class="bi bi-calendar-plus"></i> Yeni İzin Ekle</a>
    <a href="logout.php"><i class="bi bi-box-arrow-right"></i> Çıkış Yap</a>
</div>

<div class="main-content">
    <div class="header">
        <h2>Hoşgeldiniz, <?= htmlspecialchars($_SESSION['admin_kullanici']) ?></h2>
        <div class="user-profile">
            <img src="https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['admin_kullanici']) ?>&background=667eea&color=fff" alt="User" />
            <div>
                <div class="fw-bold"><?= htmlspecialchars($_SESSION['admin_kullanici']) ?></div>
                <small>Admin</small>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-6 col-lg-4">
            <div class="card text-center">
                <i class="bi bi-people" style="font-size: 3rem; color:#667eea;"></i>
                <h4 class="mt-3"><?= $personel_sayi ?></h4>
                <p>Toplam Personel</p>
                <a href="personel_liste.php" class="btn btn-primary btn-sm mt-2">Detayları Gör</a>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="card text-center">
                <i class="bi bi-calendar-event" style="font-size: 3rem; color:#667eea;"></i>
                <h4 class="mt-3"><?= $izin_sayi ?></h4>
                <p>Toplam İzin</p>
                <a href="izin_liste.php" class="btn btn-primary btn-sm mt-2">Detayları Gör</a>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="card text-center">
                <i class="bi bi-file-earmark-spreadsheet" style="font-size: 3rem; color:#667eea;"></i>
                <h4 class="mt-3">Raporlar</h4>
                <p>Excel ve Word raporlarını yönet</p>
                <a href="raporlar.php" class="btn btn-primary btn-sm mt-2">Raporları Gör</a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
