<?php
require 'auth_check.php';
require 'db_connect.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: izin_liste.php');
    exit;
}

$error = '';

// Personel ve izin türlerini çek (seçim için)
$personeller = [];
$izinTurleri = [];

$result = $conn->query("SELECT Id, AdSoyad FROM Personel ORDER BY AdSoyad");
if ($result) $personeller = $result->fetch_all(MYSQLI_ASSOC);

$result = $conn->query("SELECT Id, IzinTuru FROM IzinTurleri ORDER BY IzinTuru");
if ($result) $izinTurleri = $result->fetch_all(MYSQLI_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $personelAdSoyad = $_POST['PersonelAdSoyad'] ?? '';
    $izinTurId = $_POST['IzinTurId'] ?? '';
    $baslangicTarihi = $_POST['BaslangicTarihi'] ?? '';
    $bitisTarihi = $_POST['BitisTarihi'] ?? '';
    $gunSayisi = $_POST['GunSayisi'] ?? '';
    $baslangicSaati = $_POST['BaslangicSaati'] ?? '';
    $bitisSaati = $_POST['BitisSaati'] ?? '';
    $aciklama = $_POST['Aciklama'] ?? '';

    if ($personelAdSoyad && $izinTurId && $baslangicTarihi && $bitisTarihi && $gunSayisi && $baslangicSaati && $bitisSaati) {
        $stmt = $conn->prepare("UPDATE izinler SET PersonelAdSoyad=?, IzinTurId=?, BaslangicTarihi=?, BitisTarihi=?, GunSayisi=?, BaslangicSaati=?, BitisSaati=?, Aciklama=? WHERE Id=?");
        $stmt->bind_param("sissdsssi", $personelAdSoyad, $izinTurId, $baslangicTarihi, $bitisTarihi, $gunSayisi, $baslangicSaati, $bitisSaati, $aciklama, $id);
        $stmt->execute();
        $stmt->close();

        header('Location: izin_liste.php');
        exit;
    } else {
        $error = "Lütfen tüm alanları eksiksiz doldurun.";
    }
}

// Kayıt bilgilerini çek
$stmt = $conn->prepare("SELECT PersonelAdSoyad, IzinTurId, BaslangicTarihi, BitisTarihi, GunSayisi, BaslangicSaati, BitisSaati, Aciklama FROM izinler WHERE Id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($personelAdSoyad, $izinTurId, $baslangicTarihi, $bitisTarihi, $gunSayisi, $baslangicSaati, $bitisSaati, $aciklama);
$stmt->fetch();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>İzin Düzenle | Personel İzin Takip Sistemi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" />
    <style>
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
        
        .card-header {
            background-color: white;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            font-weight: 600;
            padding: 15px 20px;
            border-radius: 10px 10px 0 0 !important;
        }
        
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.25);
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-warning text-white">
                        <h4 class="mb-0"><i class="bi bi-pencil-square"></i> İzin Düzenle</h4>
                    </div>
                    <div class="card-body">
                        <?php if ($error !== ''): ?>
                            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                        <?php endif; ?>

                        <form method="post" action="">
                            <div class="mb-3">
                                <label for="PersonelAdSoyad" class="form-label">Personel</label>
                                <select class="form-select" id="PersonelAdSoyad" name="PersonelAdSoyad" required>
                                    <option value="">Seçiniz</option>
                                    <?php foreach ($personeller as $p): ?>
                                        <option value="<?= htmlspecialchars($p['AdSoyad']) ?>" <?= ($p['AdSoyad'] == $personelAdSoyad) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($p['AdSoyad']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="IzinTurId" class="form-label">İzin Türü</label>
                                <select class="form-select" id="IzinTurId" name="IzinTurId" required>
                                    <option value="">Seçiniz</option>
                                    <?php foreach ($izinTurleri as $iz): ?>
                                        <option value="<?= (int)$iz['Id'] ?>" <?= ($iz['Id'] == $izinTurId) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($iz['IzinTuru']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="BaslangicTarihi" class="form-label">Başlangıç Tarihi</label>
                                    <input type="date" class="form-control" id="BaslangicTarihi" name="BaslangicTarihi" 
                                        value="<?= htmlspecialchars($baslangicTarihi) ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="BitisTarihi" class="form-label">Bitiş Tarihi</label>
                                    <input type="date" class="form-control" id="BitisTarihi" name="BitisTarihi" 
                                        value="<?= htmlspecialchars($bitisTarihi) ?>" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="GunSayisi" class="form-label">Gün Sayısı</label>
                                <input type="number" class="form-control" id="GunSayisi" name="GunSayisi" min="1" 
                                    value="<?= htmlspecialchars($gunSayisi) ?>" required>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="BaslangicSaati" class="form-label">Başlangıç Saati</label>
                                    <input type="time" class="form-control" id="BaslangicSaati" name="BaslangicSaati" 
                                        value="<?= htmlspecialchars($baslangicSaati) ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="BitisSaati" class="form-label">Bitiş Saati</label>
                                    <input type="time" class="form-control" id="BitisSaati" name="BitisSaati" 
                                        value="<?= htmlspecialchars($bitisSaati) ?>" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="Aciklama" class="form-label">Açıklama</label>
                                <textarea class="form-control" id="Aciklama" name="Aciklama" rows="3"><?= htmlspecialchars($aciklama) ?></textarea>
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="izin_liste.php" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left"></i> Listeye Dön
                                </a>
                                <button type="submit" class="btn btn-warning">
                                    <i class="bi bi-check-circle"></i> Güncelle
                                </button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
