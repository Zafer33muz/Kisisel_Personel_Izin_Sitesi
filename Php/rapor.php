<?php
require 'auth_check.php';
require 'db_connect.php';

// Seçili personel zorunlu
$seciliPersonelId  = $_SESSION['secili_personel_id'] ?? null;
$seciliPersonelAd  = $_SESSION['secili_personel_ad'] ?? null;

// Filtre parametreleri (GET tercih – export için linkte gözüksün)
$personelId = isset($_GET['personelId']) && $_GET['personelId'] !== '' ? (int)$_GET['personelId'] : $seciliPersonelId;
$izinTuruId = isset($_GET['izinTuruId']) && $_GET['izinTuruId'] !== '' ? (int)$_GET['izinTuruId'] : null;
$yil        = isset($_GET['yil']) && $_GET['yil'] !== '' ? (int)$_GET['yil'] : null;

// Sorgu
$sql = "SELECT i.Id,
               p.AdSoyad,
               p.Departman,
               it.IzinTuru,
               i.BaslangicTarihi,
               i.BitisTarihi,
               i.GunSayisi,
               '' AS Aciklama
        FROM Izinler i
        JOIN Personel p ON i.PersonelId = p.Id
        JOIN IzinTurleri it ON i.IzinTuruId = it.Id
        WHERE 1=1";

$params = [];
$types  = '';

if ($personelId) {
    $sql .= " AND i.PersonelId = ?";
    $types .= 'i';
    $params[] = $personelId;
}
if ($izinTuruId) {
    $sql .= " AND i.IzinTuruId = ?";
    $types .= 'i';
    $params[] = $izinTuruId;
}
if ($yil) {
    $sql .= " AND YEAR(i.BaslangicTarihi) = ?";
    $types .= 'i';
    $params[] = $yil;
}
$sql .= " ORDER BY i.BaslangicTarihi DESC";

if ($types) {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $raporResult = $stmt->get_result();
} else {
    // Teorik olarak types boşsa tüm kayıtlar (seçili personel yoksa) – güvenlik için limite gidebilirsin
    $raporResult = $conn->query($sql);
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Raporlar | Personel İzin Takip Sistemi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css">
    <style>
        .filter-card{background-color:white;border-radius:10px;padding:20px;margin-bottom:20px;box-shadow:0 2px 10px rgba(0,0,0,0.05);}
        .export-buttons .btn{margin-right:10px;margin-bottom:10px;}
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <div class="main-content">
        <div class="header">
            <h5 class="mb-0"><i class="bi bi-graph-up"></i> İzin Raporları</h5>
            <div class="user-profile">
                <img src="https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['admin_kullanici']) ?>&background=667eea&color=fff" alt="User">
                <div>
                    <div class="fw-bold"><?= htmlspecialchars($_SESSION['admin_kullanici']) ?></div>
                    <small class="text-muted">Admin</small>
                </div>
            </div>
        </div>
        
        <div class="filter-card">
            <h6><i class="bi bi-funnel"></i> Filtreler</h6>
            <form id="filterForm" method="get">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Personel</label>
                        <select class="form-select" id="personelFilter" name="personelId">
                            <option value="">Tüm Personel</option>
                            <?php 
                            $personelQuery = $conn->query("SELECT Id, AdSoyad FROM Personel ORDER BY AdSoyad");
                            while ($personel = $personelQuery->fetch_assoc()):
                                $sel = ($personelId && $personelId == $personel['Id']) ? 'selected' : '';
                            ?>
                                <option value="<?= $personel['Id'] ?>" <?= $sel ?>><?= htmlspecialchars($personel['AdSoyad']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">İzin Türü</label>
                        <select class="form-select" id="izinTuruFilter" name="izinTuruId">
                            <option value="">Tüm İzin Türleri</option>
                            <?php 
                            $izinTurleriQuery = $conn->query("SELECT Id, IzinTuru FROM IzinTurleri ORDER BY IzinTuru");
                            while ($izinTuru = $izinTurleriQuery->fetch_assoc()):
                                $sel = ($izinTuruId && $izinTuruId == $izinTuru['Id']) ? 'selected' : '';
                            ?>
                                <option value="<?= $izinTuru['Id'] ?>" <?= $sel ?>><?= htmlspecialchars($izinTuru['IzinTuru']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Yıl</label>
                        <select class="form-select" id="yilFilter" name="yil">
                            <option value="">Tüm Yıllar</option>
                            <?php 
                            $currentYear = date('Y');
                            for ($year = $currentYear; $year >= $currentYear - 5; $year--):
                                $sel = ($yil && $yil == $year) ? 'selected' : '';
                            ?>
                                <option value="<?= $year ?>" <?= $sel ?>><?= $year ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-filter"></i> Filtrele
                </button>
                <a href="rapor.php" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-counterclockwise"></i> Sıfırla
                </a>
            </form>
        </div>
        
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>İzin Raporları</span>
                <div class="export-buttons">
                    <a class="btn btn-success" href="rapor_excel.php?personelId=<?= (int)$personelId ?>&izinTuruId=<?= (int)$izinTuruId ?>&yil=<?= (int)$yil ?>">
                        <i class="bi bi-file-earmark-spreadsheet"></i> Excel İndir
                    </a>
                    <a class="btn btn-primary" href="rapor_word.php?personelId=<?= (int)$personelId ?>&izinTuruId=<?= (int)$izinTuruId ?>&yil=<?= (int)$yil ?>">
                        <i class="bi bi-file-earmark-word"></i> Word İndir
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="raporTable" class="table table-hover" style="width:100%">
                        <thead>
                            <tr>
                                <th>Personel</th>
                                <th>Departman</th>
                                <th>İzin Türü</th>
                                <th>Başlangıç</th>
                                <th>Bitiş</th>
                                <th>Süre</th>
                                <th>Açıklama</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($raporResult && $raporResult->num_rows > 0): ?>
                                <?php while ($row = $raporResult->fetch_assoc()): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($row['AdSoyad']) ?></td>
                                        <td><?= htmlspecialchars($row['Departman']) ?></td>
                                        <td><?= htmlspecialchars($row['IzinTuru']) ?></td>
                                        <td><?= date('d.m.Y', strtotime($row['BaslangicTarihi'])) ?></td>
                                        <td><?= $row['BitisTarihi'] ? date('d.m.Y', strtotime($row['BitisTarihi'])) : '-' ?></td>
                                        <td><?= (int)$row['GunSayisi'] ?> gün</td>
                                        <td><?= htmlspecialchars($row['Aciklama']) ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="7" class="text-center">Rapor verisi bulunamadı</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div><!-- /.table-responsive -->
            </div><!-- /.card-body -->
        </div><!-- /.card -->
    </div><!-- /.main-content -->
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(function() {
            $('#raporTable').DataTable({
                language:{url:'//cdn.datatables.net/plug-ins/1.13.6/i18n/tr.json'},
                order:[[3,'desc']]
            });
        });
    </script>
</body>
</html>
