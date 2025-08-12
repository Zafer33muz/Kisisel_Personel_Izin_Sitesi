<?php
require 'auth_check.php';
require 'db_connect.php';

// Personeller çek
$personeller = [];
$res = $conn->query("SELECT Id, AdSoyad FROM Personel ORDER BY AdSoyad");
while ($row = $res->fetch_assoc()) {
    $personeller[] = $row;
}

// Formdan gelen filtreler
$seciliPersonel = $_GET['PersonelId'] ?? '';
$seciliYil = $_GET['Yil'] ?? date('Y');
$seciliAylar = $_GET['Aylar'] ?? [];
if (!is_array($seciliAylar)) $seciliAylar = [$seciliAylar];
$seciliGun = $_GET['Gun'] ?? '';

// WHERE koşulları
$where = [];
$params = [];
$types = '';

if ($seciliPersonel) {
    $where[] = 'i.PersonelAdSoyad = ?';
    $params[] = $seciliPersonel;
    $types .= 's';
}
if ($seciliYil) {
    $where[] = 'YEAR(i.BaslangicTarihi) = ?';
    $params[] = $seciliYil;
    $types .= 'i';
}
if (count($seciliAylar) > 0) {
    $placeholders = implode(',', array_fill(0, count($seciliAylar), '?'));
    $where[] = "MONTH(i.BaslangicTarihi) IN ($placeholders)";
    $params = array_merge($params, $seciliAylar);
    $types .= str_repeat('i', count($seciliAylar));
}
if ($seciliGun !== '') {
    $where[] = 'DAY(i.BaslangicTarihi) = ?';
    $params[] = $seciliGun;
    $types .= 'i';
}

$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$sql = "SELECT i.Id, p.AdSoyad, it.IzinTuru, i.BaslangicTarihi, i.BitisTarihi, i.GunSayisi, i.BaslangicSaati, i.BitisSaati, i.Aciklama
        FROM Izinler i
        JOIN Personel p ON i.PersonelAdSoyad = p.AdSoyad
        JOIN IzinTurleri it ON i.IzinTurId = it.Id
        $whereSql
        ORDER BY i.BaslangicTarihi DESC";

$stmt = $conn->prepare($sql);
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>İzin Raporu | Personel İzin Takip Sistemi</title>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
<!-- DataTables CSS -->
<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet" />
<!-- Buttons CSS for export -->
<link href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css" rel="stylesheet" />
<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet" />
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<!-- DataTables Buttons JS -->
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>

<style>
    body {
        background: #f8f9fa;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    h4 {
        margin-bottom: 1.5rem;
    }
</style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container mt-4 mb-5">
    <h4><i class="bi bi-file-earmark-text"></i> İzin Raporu</h4>

    <form method="get" class="row g-3 align-items-end mb-4">
        <div class="col-md-4">
            <label for="PersonelId" class="form-label">Personel</label>
            <select name="PersonelId" id="PersonelId" class="form-select">
                <option value="">Tümü</option>
                <?php foreach($personeller as $p): ?>
                    <option value="<?= htmlspecialchars($p['AdSoyad']) ?>" <?= ($seciliPersonel == $p['AdSoyad']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($p['AdSoyad']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <label for="Yil" class="form-label">Yıl</label>
            <select name="Yil" id="Yil" class="form-select">
                <?php for($y=date('Y'); $y>=date('Y')-5; $y--): ?>
                    <option value="<?= $y ?>" <?= ($seciliYil == $y) ? 'selected' : '' ?>><?= $y ?></option>
                <?php endfor; ?>
            </select>
        </div>
        <div class="col-md-4">
            <label for="Aylar" class="form-label">Aylar (Ctrl ile çoklu seçiniz)</label>
            <select name="Aylar[]" id="Aylar" class="form-select" multiple size="5">
                <?php
                $aylar = [
                    1=>'Ocak',2=>'Şubat',3=>'Mart',4=>'Nisan',5=>'Mayıs',6=>'Haziran',
                    7=>'Temmuz',8=>'Ağustos',9=>'Eylül',10=>'Ekim',11=>'Kasım',12=>'Aralık'
                ];
                foreach($aylar as $num => $ad): ?>
                    <option value="<?= $num ?>" <?= in_array($num, $seciliAylar) ? 'selected' : '' ?>><?= $ad ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <label for="Gun" class="form-label">Gün</label>
            <input type="number" name="Gun" id="Gun" min="1" max="31" class="form-control" value="<?= htmlspecialchars($seciliGun) ?>" />
        </div>
        <div class="col-md-12 text-end">
            <button type="submit" class="btn btn-primary"><i class="bi bi-funnel"></i> Filtrele</button>
            <a href="izin_rapor.php" class="btn btn-secondary ms-2"><i class="bi bi-x-circle"></i> Temizle</a>
        </div>
    </form>

    <div class="table-responsive">
        <table id="raporTable" class="table table-striped table-bordered nowrap" style="width:100%">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Personel</th>
                    <th>İzin Türü</th>
                    <th>Başlangıç Tarihi</th>
                    <th>Bitiş Tarihi</th>
                    <th>Gün Sayısı</th>
                    <th>Başlangıç Saati</th>
                    <th>Bitiş Saati</th>
                    <th>Açıklama</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['Id'] ?></td>
                        <td><?= htmlspecialchars($row['AdSoyad']) ?></td>
                        <td><?= htmlspecialchars($row['IzinTuru']) ?></td>
                        <td><?= date('d.m.Y', strtotime($row['BaslangicTarihi'])) ?></td>
                        <td><?= $row['BitisTarihi'] ? date('d.m.Y', strtotime($row['BitisTarihi'])) : '-' ?></td>
                        <td><?= $row['GunSayisi'] ?></td>
                        <td><?= $row['BaslangicSaati'] ?: '-' ?></td>
                        <td><?= $row['BitisSaati'] ?: '-' ?></td>
                        <td><?= nl2br(htmlspecialchars($row['Aciklama'])) ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#raporTable').DataTable({
        responsive: true,
        dom: 'Bfrtip',
        buttons: [
            {
                extend: 'excelHtml5',
                text: '<i class="bi bi-file-earmark-excel"></i> Excel',
                className: 'btn btn-success btn-sm',
                titleAttr: 'Excel olarak indir',
                exportOptions: {
                    columns: ':visible'
                }
            },
            {
                extend: 'pdfHtml5',
                text: '<i class="bi bi-file-earmark-pdf"></i> PDF',
                className: 'btn btn-danger btn-sm',
                titleAttr: 'PDF olarak indir',
                orientation: 'landscape',
                pageSize: 'A4',
                exportOptions: {
                    columns: ':visible'
                }
            },
            {
                extend: 'print',
                text: '<i class="bi bi-printer"></i> Yazdır',
                className: 'btn btn-info btn-sm',
                titleAttr: 'Yazdır',
                exportOptions: {
                    columns: ':visible'
                }
            }
        ],
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/tr.json',
            emptyTable: "Hiç kayıt yok."
        }
    });
});
</script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
