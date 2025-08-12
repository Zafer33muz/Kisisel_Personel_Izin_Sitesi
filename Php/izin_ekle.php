<?php
require 'auth_check.php';
require 'db_connect.php';

$error = '';

// İzin türlerini al
$izinTurleri = [];
$result = $conn->query("SELECT Id, IzinTuru FROM IzinTurleri ORDER BY IzinTuru");
while ($row = $result->fetch_assoc()) {
    $izinTurleri[] = $row;
}

// Personelleri al
$personeller = [];
$result = $conn->query("SELECT Id, AdSoyad FROM Personel ORDER BY AdSoyad");
while ($row = $result->fetch_assoc()) {
    $personeller[] = $row;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $personelId      = (int)($_POST['PersonelId'] ?? 0);
    $personelAdSoyad = '';
    foreach ($personeller as $p) {
        if ($p['Id'] == $personelId) {
            $personelAdSoyad = $p['AdSoyad'];
            break;
        }
    }

    $izinTuruId      = (int)($_POST['IzinTuruId'] ?? 0);
    $baslangicTarihi = $_POST['BaslangicTarihi'] ?? '';
    $bitisTarihi     = $_POST['BitisTarihi'] ?? '';
    $baslangicSaati  = $_POST['BaslangicSaati'] ?? '';
    $bitisSaati      = $_POST['BitisSaati'] ?? '';
    $aciklama        = $_POST['Aciklama'] ?? ''; // ✅ EKLENDİ

    // Saatlik izin ID'sini bul
    $saatlikIzinId = null;
    foreach ($izinTurleri as $i) {
        if ($i['IzinTuru'] === 'Saatlik İzin') {
            $saatlikIzinId = (int)$i['Id'];
            break;
        }
    }

    if ($izinTuruId === $saatlikIzinId) {
        if (empty($baslangicSaati) || empty($bitisSaati)) {
            $error = "Saatlik izin için başlangıç ve bitiş saati giriniz.";
        } else {
            $format = 'H:i';
            $startTime = DateTime::createFromFormat($format, $baslangicSaati);
            $endTime   = DateTime::createFromFormat($format, $bitisSaati);

            if (!$startTime || !$endTime) {
                $error = "Geçersiz saat formatı.";
            } elseif ($startTime >= $endTime) {
                $error = "Başlangıç saati, bitiş saatinden küçük olmalıdır.";
            }
        }
        if (empty($bitisTarihi)) {
            $bitisTarihi = $baslangicTarihi;
        }
        $gunSayisi = 1;
    } else {
        $baslangicSaati = '';
        $bitisSaati = '';
        $gunSayisi = (int)($_POST['GunSayisi'] ?? 1);
        if ($gunSayisi < 1) $gunSayisi = 1;
    }

    if (!$personelAdSoyad || !$izinTuruId || !$baslangicTarihi || !$gunSayisi) {
        $error = $error ?: "Lütfen gerekli tüm alanları doldurun.";
    }

    if (!$error) {
        $stmt = $conn->prepare("
            INSERT INTO Izinler
                (PersonelAdSoyad, IzinTurId, BaslangicTarihi, BitisTarihi, GunSayisi, BaslangicSaati, BitisSaati, Aciklama)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param("sissdsss",
            $personelAdSoyad,
            $izinTuruId,
            $baslangicTarihi,
            $bitisTarihi,
            $gunSayisi,
            $baslangicSaati,
            $bitisSaati,
            $aciklama // ✅ EKLENDİ
        );

        if ($stmt->execute()) {
            header('Location: izin_liste.php');
            exit;
        } else {
            $error = "Kayıt sırasında hata oluştu: " . $stmt->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>İzin Ekle | Personel İzin Takip Sistemi</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="container mt-4" style="max-width: 700px;">
    <div class="card shadow-sm rounded">
        <div class="card-header bg-primary text-white">
            <h5><i class="bi bi-calendar-plus"></i> Yeni İzin Ekle</h5>
        </div>
        <div class="card-body">
            <?php if ($error): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form method="post" id="izinForm" novalidate>
                <div class="mb-3">
                    <label for="PersonelId" class="form-label">Personel</label>
                    <select name="PersonelId" id="PersonelId" class="form-select" required>
                        <option value="">Seçiniz...</option>
                        <?php foreach ($personeller as $p): ?>
                            <option value="<?= $p['Id'] ?>" <?= (isset($_POST['PersonelId']) && $_POST['PersonelId'] == $p['Id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($p['AdSoyad']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="IzinTuruId" class="form-label">İzin Türü</label>
                    <select name="IzinTuruId" id="IzinTuruId" class="form-select" required>
                        <option value="">Seçiniz...</option>
                        <?php foreach ($izinTurleri as $i): ?>
                            <option value="<?= $i['Id'] ?>" <?= (isset($_POST['IzinTuruId']) && $_POST['IzinTuruId'] == $i['Id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($i['IzinTuru']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="BaslangicTarihi" class="form-label">Başlangıç Tarihi</label>
                    <input type="date" name="BaslangicTarihi" id="BaslangicTarihi" class="form-control" required value="<?= htmlspecialchars($_POST['BaslangicTarihi'] ?? '') ?>" />
                </div>

                <div class="mb-3">
                    <label for="BitisTarihi" class="form-label">Bitiş Tarihi (Opsiyonel)</label>
                    <input type="date" name="BitisTarihi" id="BitisTarihi" class="form-control" value="<?= htmlspecialchars($_POST['BitisTarihi'] ?? '') ?>" />
                </div>

                <div class="mb-3" id="gunSayisiGroup">
                    <label for="GunSayisi" class="form-label">Gün Sayısı</label>
                    <input type="number" step="1" min="1" name="GunSayisi" id="GunSayisi" class="form-control" value="<?= htmlspecialchars($_POST['GunSayisi'] ?? 1) ?>" />
                </div>

                <div id="saatlikIzinFields" style="display:none;">
                    <div class="mb-3">
                        <label for="BaslangicSaati" class="form-label">Başlangıç Saati</label>
                        <input type="time" name="BaslangicSaati" id="BaslangicSaati" class="form-control" value="<?= htmlspecialchars($_POST['BaslangicSaati'] ?? '') ?>" />
                    </div>
                    <div class="mb-3">
                        <label for="BitisSaati" class="form-label">Bitiş Saati</label>
                        <input type="time" name="BitisSaati" id="BitisSaati" class="form-control" value="<?= htmlspecialchars($_POST['BitisSaati'] ?? '') ?>" />
                    </div>
                </div>

                <!-- ✅ EKLENEN AÇIKLAMA ALANI -->
                <div class="mb-3">
                    <label for="Aciklama" class="form-label">Açıklama</label>
                    <textarea name="Aciklama" id="Aciklama" class="form-control" rows="3" placeholder="İzin ile ilgili açıklama yazınız..."><?= htmlspecialchars($_POST['Aciklama'] ?? '') ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary">Kaydet</button>
                <a href="izin_liste.php" class="btn btn-secondary ms-2">İptal</a>
            </form>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    const saatlikIzinId = <?= json_encode(array_reduce($izinTurleri, function($carry, $item) {
        return $item['IzinTuru'] === 'Saatlik İzin' ? $item['Id'] : $carry;
    }, null)) ?>;

    function saatlikModAc() {
        $('#saatlikIzinFields').show();
        $('#BaslangicSaati').attr('required', true);
        $('#BitisSaati').attr('required', true);
        $('#gunSayisiGroup').hide();
        $('#GunSayisi').val(1);

        const basTarihi = $('#BaslangicTarihi').val();
        if (basTarihi && !$('#BitisTarihi').val()) {
            $('#BitisTarihi').val(basTarihi);
        }
    }

    function saatlikModKapat() {
        $('#saatlikIzinFields').hide();
        $('#BaslangicSaati').removeAttr('required');
        $('#BitisSaati').removeAttr('required');
        $('#gunSayisiGroup').show();
        hesaplaGunSayisi();
    }

    function toggleSaatlikIzin() {
        const secilenId = $('#IzinTuruId').val();
        if (secilenId == saatlikIzinId) {
            saatlikModAc();
        } else {
            saatlikModKapat();
        }
    }

    function hesaplaGunSayisi() {
        const baslangic = $('#BaslangicTarihi').val();
        const bitis = $('#BitisTarihi').val();
        if (baslangic && bitis) {
            const startDate = new Date(baslangic);
            const endDate = new Date(bitis);
            if (startDate <= endDate) {
                const diffTime = endDate.getTime() - startDate.getTime();
                const diffDays = Math.floor(diffTime / (1000*60*60*24)) + 1;
                $('#GunSayisi').val(diffDays);
            }
        } else if (baslangic && !bitis) {
            $('#GunSayisi').val(1);
        }
    }

    $('#IzinTuruId').on('change', toggleSaatlikIzin);
    $('#BaslangicTarihi, #BitisTarihi').on('change', function(){
        if ($('#IzinTuruId').val() != saatlikIzinId) {
            hesaplaGunSayisi();
        }
    });

    toggleSaatlikIzin();
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
