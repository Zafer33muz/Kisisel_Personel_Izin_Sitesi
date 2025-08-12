<?php
require 'auth_check.php';
require 'db_connect.php';

$personel_sorgu = $conn->query("SELECT Id, AdSoyad FROM Personel ORDER BY AdSoyad");
$personeller = $personel_sorgu ? $personel_sorgu->fetch_all(MYSQLI_ASSOC) : [];

$filtre_personel = $_GET['personel'] ?? '';
$filtre_yil = $_GET['yil'] ?? '';
$filtre_ay = $_GET['ay'] ?? '';

$where = [];
$params = [];
$types = '';

if ($filtre_personel) {
    $where[] = 'p.Id = ?';
    $params[] = (int)$filtre_personel;
    $types .= 'i';
}

if ($filtre_yil) {
    $where[] = "YEAR(i.BaslangicTarihi) = ?";
    $params[] = (int)$filtre_yil;
    $types .= 'i';
}

if ($filtre_ay) {
    $where[] = "MONTH(i.BaslangicTarihi) = ?";
    $params[] = (int)$filtre_ay;
    $types .= 'i';
}

$whereSql = $where ? "WHERE " . implode(' AND ', $where) : "";

$sql = "SELECT i.Id, p.AdSoyad, it.IzinTuru, i.BaslangicTarihi, i.BitisTarihi, i.GunSayisi 
        FROM Izinler i
        JOIN Personel p ON i.PersonelAdSoyad = p.AdSoyad
        JOIN IzinTurleri it ON i.IzinTurId = it.Id
        $whereSql
        ORDER BY i.BaslangicTarihi DESC";

$stmt = $conn->prepare($sql);

if ($where) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

// Excel/Word export kısmı değişmedi, aynı şekilde çalışır
if (isset($_GET['export'])) {
    $exportType = $_GET['export'];
    if ($exportType === 'excel') {
        header("Content-Type: application/vnd.ms-excel; charset=utf-8");
        header("Content-Disposition: attachment; filename=izin_raporu_" . date('Ymd_His') . ".xls");
        echo "ID\tPersonel\tİzin Türü\tBaşlangıç\tBitiş\tGün Sayısı\n";
        while ($row = $result->fetch_assoc()) {
            echo $row['Id'] . "\t" . $row['AdSoyad'] . "\t" . $row['IzinTuru'] . "\t" . 
                 date('d.m.Y', strtotime($row['BaslangicTarihi'])) . "\t" .
                 ($row['BitisTarihi'] ? date('d.m.Y', strtotime($row['BitisTarihi'])) : '-') . "\t" .
                 $row['GunSayisi'] . "\n";
        }
        exit;
    } elseif ($exportType === 'word') {
        header("Content-Type: application/msword; charset=utf-8");
        header("Content-Disposition: attachment; filename=izin_raporu_" . date('Ymd_His') . ".doc");
        echo "<html><head><meta charset='utf-8'></head><body>";
        echo "<h3>İzin Raporu</h3>";
        echo "<table border='1' cellpadding='5' cellspacing='0'>";
        echo "<tr><th>ID</th><th>Personel</th><th>İzin Türü</th><th>Başlangıç</th><th>Bitiş</th><th>Gün Sayısı</th></tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['Id']) . "</td>";
            echo "<td>" . htmlspecialchars($row['AdSoyad']) . "</td>";
            echo "<td>" . htmlspecialchars($row['IzinTuru']) . "</td>";
            echo "<td>" . date('d.m.Y', strtotime($row['BaslangicTarihi'])) . "</td>";
            echo "<td>" . ($row['BitisTarihi'] ? date('d.m.Y', strtotime($row['BitisTarihi'])) : '-') . "</td>";
            echo "<td>" . htmlspecialchars($row['GunSayisi']) . "</td>";
            echo "</tr>";
        }
        echo "</table></body></html>";
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Raporlar | Personel İzin Takip Sistemi</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" />
<style>
    .filter-row {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 10px;
        margin-bottom: 20px;
        box-shadow: 0 1px 5px rgba(0,0,0,0.1);
    }
    .btn-export {
        min-width: 110px;
    }
</style>
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="container mt-4">
    <h3><i class="bi bi-file-earmark-spreadsheet"></i> İzin Raporları</h3>

    <form method="get" action="" class="filter-row d-flex align-items-center gap-3 flex-wrap">
        <div class="flex-grow-1">
            <label for="personel" class="form-label mb-1">Personel</label>
            <select name="personel" id="personel" class="form-select">
                <option value="">Tüm Personeller</option>
                <?php foreach ($personeller as $p): ?>
                    <option value="<?= $p['Id'] ?>" <?= ($filtre_personel == $p['Id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($p['AdSoyad']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label for="yil" class="form-label mb-1">Yıl</label>
            <select name="yil" id="yil" class="form-select">
                <option value="">Tüm Yıllar</option>
                <?php 
                    $currentYear = date('Y');
                    for ($y = $currentYear; $y >= $currentYear - 10; $y--): 
                ?>
                    <option value="<?= $y ?>" <?= ($filtre_yil == $y) ? 'selected' : '' ?>><?= $y ?></option>
                <?php endfor; ?>
            </select>
        </div>

        <div>
            <label for="ay" class="form-label mb-1">Ay</label>
            <select name="ay" id="ay" class="form-select">
                <option value="">Tüm Aylar</option>
                <?php 
                    for ($m=1; $m <= 12; $m++):
                        $monthName = date('F', mktime(0,0,0,$m,1));
                ?>
                    <option value="<?= $m ?>" <?= ($filtre_ay == $m) ? 'selected' : '' ?>><?= $monthName ?></option>
                <?php endfor; ?>
            </select>
        </div>

        <div class="d-flex align-items-end gap-2">
            <button type="submit" class="btn btn-primary">Filtrele</button>
            <a href="raporlar.php" class="btn btn-secondary">Sıfırla</a>
        </div>
    </form>

    <div class="mb-3">
        <a href="?<?= http_build_query(array_merge($_GET, ['export' => 'excel'])) ?>" class="btn btn-success btn-export">
            <i class="bi bi-file-earmark-spreadsheet"></i> Excel'e Aktar
        </a>
        <a href="?<?= http_build_query(array_merge($_GET, ['export' => 'word'])) ?>" class="btn btn-info btn-export">
            <i class="bi bi-file-earmark-word"></i> Word'e Aktar
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Personel</th>
                    <th>İzin Türü</th>
                    <th>Başlangıç</th>
                    <th>Bitiş</th>
                    <th>Gün Sayısı</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['Id']) ?></td>
                            <td><?= htmlspecialchars($row['AdSoyad']) ?></td>
                            <td><?= htmlspecialchars($row['IzinTuru']) ?></td>
                            <td><?= date('d.m.Y', strtotime($row['BaslangicTarihi'])) ?></td>
                            <td><?= $row['BitisTarihi'] ? date('d.m.Y', strtotime($row['BitisTarihi'])) : '-' ?></td>
                            <td><?= htmlspecialchars($row['GunSayisi']) ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="6" class="text-center">Kayıt bulunamadı.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
