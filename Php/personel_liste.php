<?php
require 'auth_check.php';
require 'db_connect.php';

$result = $conn->query("SELECT * FROM Personel ORDER BY Id DESC");
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Personel Listesi | Personel İzin Takip Sistemi</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" />

    <style>
        .action-buttons .btn {
            padding: 4px 8px;
            font-size: 13px;
            margin: 2px 3px 2px 0;
        }
    </style>
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="container mt-4">
    <h3><i class="bi bi-people"></i> Personel Listesi</h3>
    <a href="personel_ekle.php" class="btn btn-primary mb-3">
        <i class="bi bi-person-plus"></i> Yeni Personel Ekle
    </a>
    <div class="table-responsive">
        <table id="personelTable" class="table table-hover table-striped" style="width:100%">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Ad Soyad</th>
                    <th>Pozisyon</th>
                    <th>Departman</th>
                    <th>E-posta</th>
                    <th>Telefon</th>
                    <th>İşlemler</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['Id']) ?></td>
                        <td><?= htmlspecialchars($row['AdSoyad']) ?></td>
                        <td><?= htmlspecialchars($row['Pozisyon']) ?></td>
                        <td><?= htmlspecialchars($row['Departman']) ?></td>
                        <td><?= htmlspecialchars($row['Email']) ?></td>
                        <td><?= htmlspecialchars($row['Telefon']) ?></td>
                        <td class="action-buttons">
                            <a href="personel_duzenle.php?id=<?= $row['Id'] ?>" class="btn btn-warning btn-sm" title="Düzenle">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="personel_sil.php?id=<?= $row['Id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Bu personeli silmek istediğinizden emin misiniz?')" title="Sil">
                                <i class="bi bi-trash"></i>
                            </a>
                            <a href="izin_rapor.php?PersonelId=<?= $row['Id'] ?>" class="btn btn-primary btn-sm" title="İzinler">
                                <i class="bi bi-calendar-event"></i>
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="7" class="text-center">Kayıt bulunamadı.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(document).ready(function() {
        $('#personelTable').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/tr.json'
            },
            pageLength: 10,
            lengthChange: true,
            responsive: true,
            order: [[0, "desc"]]
        });
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
