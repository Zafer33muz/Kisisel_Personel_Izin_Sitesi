<?php
require 'auth_check.php';
require 'db_connect.php';

// Personel listesini çek (filtre için)
$personelListesi = [];
$prsResult = $conn->query("SELECT Id, AdSoyad FROM Personel ORDER BY AdSoyad ASC");
if ($prsResult) {
    while ($prs = $prsResult->fetch_assoc()) {
        $personelListesi[] = $prs;
    }
}

// Filtre parametrelerini al
$filtrePersonelId = isset($_GET['personel']) ? (int)$_GET['personel'] : 0;
$filtreYil       = isset($_GET['yil'])      ? (int)$_GET['yil']      : (int)date('Y');
$filtreAy        = isset($_GET['ay'])       ? (int)$_GET['ay']       : 0; // 0 = tüm aylar

// İzin sorgusunu filtreye göre hazırla
$sql = "SELECT i.Id,
               p.AdSoyad,
               it.IzinTuru,
               i.BaslangicTarihi,
               i.BitisTarihi,
               i.GunSayisi,
               i.Aciklama
        FROM Izinler i
        JOIN Personel p   ON i.PersonelAdSoyad = p.AdSoyad
        JOIN IzinTurleri it ON i.IzinTurId = it.Id
        WHERE YEAR(i.BaslangicTarihi) = ?";

$params     = [$filtreYil];
$paramTypes = "i";

if ($filtreAy > 0 && $filtreAy <= 12) {
    $sql       .= " AND MONTH(i.BaslangicTarihi) = ?";
    $params[]   = $filtreAy;
    $paramTypes .= "i";
}

if ($filtrePersonelId > 0) {
    $sql       .= " AND p.Id = ?";
    $params[]   = $filtrePersonelId;
    $paramTypes .= "i";
}

$sql .= " ORDER BY i.BaslangicTarihi DESC";

// Hazırla ve çalıştır
$stmt = $conn->prepare($sql);
$stmt->bind_param($paramTypes, ...$params);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>İzin Listesi | Personel İzin Takip Sistemi</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" />

<style>
    /* Eski admin paneline uyumlu stil */
    .card {
        border-radius: 10px;
        box-shadow: 0 3px 10px rgb(0 0 0 / 0.1);
        border: none;
    }
    .card-header {
        background-color: #fff;
        border-bottom: 1px solid #e3e6f0;
        font-weight: 700;
        font-size: 1.25rem;
        color: #4e73df;
        padding: 1rem 1.5rem;
        border-radius: 10px 10px 0 0;
    }
    .btn-primary {
        background-color: #4e73df;
        border: none;
        box-shadow: none;
    }
    .btn-primary:hover {
        background-color: #2e59d9;
    }
    .filter-row .form-select, .filter-row .btn {
        min-width: 150px;
    }
    .filter-row .btn {
        min-width: 120px;
    }
    .badge-yillik   {background-color:#48bb78;color:#fff;}
    .badge-hastalik {background-color:#4299e1;color:#fff;}
    .badge-mazeret  {background-color:#ed8936;color:#fff;}
    .badge-diger    {background-color:#a0aec0;color:#fff;}
</style>
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="main-content container mt-4">

    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="bi bi-calendar-event"></i> İzin Listesi</span>
            <a href="izin_ekle.php" class="btn btn-primary btn-sm">
                <i class="bi bi-calendar-plus"></i> Yeni İzin Ekle
            </a>
        </div>
        <div class="card-body">

            <form method="get" class="row g-3 align-items-center filter-row mb-3">
                <div class="col-md-3">
                    <label for="personel" class="form-label">Personel</label>
                    <select id="personel" name="personel" class="form-select">
                        <option value="0">Tümü</option>
                        <?php foreach($personelListesi as $prs): ?>
                            <option value="<?= $prs['Id'] ?>" <?= ($filtrePersonelId === (int)$prs['Id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($prs['AdSoyad']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="yil" class="form-label">Yıl</label>
                    <select id="yil" name="yil" class="form-select" required>
                        <?php
                        $currentYear = (int)date('Y');
                        for ($year = $currentYear; $year >= 2020; $year--): ?>
                            <option value="<?= $year ?>" <?= ($filtreYil === $year) ? 'selected' : '' ?>><?= $year ?></option>
                        <?php endfor; ?>
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="ay" class="form-label">Ay</label>
                    <select id="ay" name="ay" class="form-select">
                        <option value="0" <?= ($filtreAy === 0) ? 'selected' : '' ?>>Tümü</option>
                        <?php
                        $aylar = [
                            1 => 'Ocak', 2 => 'Şubat', 3 => 'Mart', 4 => 'Nisan', 5 => 'Mayıs',
                            6 => 'Haziran', 7 => 'Temmuz', 8 => 'Ağustos', 9 => 'Eylül', 10 => 'Ekim',
                            11 => 'Kasım', 12 => 'Aralık'
                        ];
                        foreach($aylar as $num => $ad): ?>
                            <option value="<?= $num ?>" <?= ($filtreAy === $num) ? 'selected' : '' ?>><?= $ad ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-3 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-funnel"></i> Filtrele
                    </button>
                    <a href="izin_liste.php" class="btn btn-secondary">
                        <i class="bi bi-arrow-clockwise"></i> Temizle
                    </a>
                </div>
            </form>

            <div class="mb-3">
                <a href="izin_export_excel.php?personel=<?= $filtrePersonelId ?>&yil=<?= $filtreYil ?>&ay=<?= $filtreAy ?>" class="btn btn-success me-2">
                    <i class="bi bi-file-earmark-spreadsheet"></i> Excel'e Aktar
                </a>
                <a href="izin_export_word.php?personel=<?= $filtrePersonelId ?>&yil=<?= $filtreYil ?>&ay=<?= $filtreAy ?>" class="btn btn-primary">
                    <i class="bi bi-file-earmark-word"></i> Word'e Aktar
                </a>
            </div>

            <div class="table-responsive">
                <table id="izinTable" class="table table-hover" style="width:100%">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Personel</th>
                            <th>İzin Türü</th>
                            <th>Başlangıç</th>
                            <th>Bitiş</th>
                            <th>Gün</th>
                            <th>Açıklama</th>
                            <th>İşlemler</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result && $result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $row['Id'] ?></td>
                                    <td><?= htmlspecialchars($row['AdSoyad']) ?></td>
                                    <td>
                                        <?php
                                        $badgeClass = 'badge-diger';
                                        if ($row['IzinTuru'] === 'Yıllık İzin')      $badgeClass = 'badge-yillik';
                                        elseif ($row['IzinTuru'] === 'Hastalık İzni') $badgeClass = 'badge-hastalik';
                                        elseif ($row['IzinTuru'] === 'Mazeret İzni')  $badgeClass = 'badge-mazeret';
                                        ?>
                                        <span class="badge <?= $badgeClass ?>"><?= htmlspecialchars($row['IzinTuru']) ?></span>
                                    </td>
                                    <td><?= date('d.m.Y', strtotime($row['BaslangicTarihi'])) ?></td>
                                    <td><?= $row['BitisTarihi'] ? date('d.m.Y', strtotime($row['BitisTarihi'])) : '-' ?></td>
                                    <td><?= $row['GunSayisi'] ?></td>
                                    <td><?= htmlspecialchars($row['Aciklama']) ?></td>
                                    <td class="action-buttons">
                                        <a href="izin_duzenle.php?id=<?= $row['Id'] ?>" class="btn btn-warning btn-sm">
                                            <i class="bi bi-pencil"></i> Düzenle
                                        </a>
                                        <a href="izin_sil.php?id=<?= $row['Id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Bu izni silmek istediğinizden emin misiniz?')">
                                            <i class="bi bi-trash"></i> Sil
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="8" class="text-center">Kayıt bulunamadı.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
$(document).ready(function() {
    $('#izinTable').DataTable({
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/tr.json',
            emptyTable: 'Kayıt bulunamadı.'
        },
        order: [[3, 'desc']]
    });
});
</script>
</body>
</html>
