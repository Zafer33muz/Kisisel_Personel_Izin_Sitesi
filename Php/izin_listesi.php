<?php
require 'auth_check.php';
require 'db_connect.php'; // Veritabanı bağlantın buradan geliyor

// İzin kayıtlarını çek
$sql = "SELECT i.Id, p.AdSoyad, it.IzinTuru, i.BaslangicTarihi, i.BitisTarihi, i.GunSayisi
        FROM Izinler i
        JOIN Personel p ON i.PersonelAdSoyad = p.AdSoyad
        JOIN IzinTurleri it ON i.IzinTurId = it.Id
        ORDER BY i.BaslangicTarihi DESC";
$result = $conn->query($sql);
?>


<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>İzin Listesi | Personel İzin Takip Sistemi</title>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- DataTables CSS -->
<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<!-- Buttons CSS -->
<link href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css" rel="stylesheet">

<!-- Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">

<style>
body { background: #f8f9fa; }
h4 { margin-bottom: 20px; }
</style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container mt-4">
    <h4><i class="bi bi-calendar-event"></i> İzin Listesi</h4>

    <div class="table-responsive">
        <table id="izinTable" class="table table-striped table-bordered nowrap" style="width:100%">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Personel</th>
                    <th>İzin Türü</th>
                    <th>Başlangıç</th>
                    <th>Bitiş</th>
                    <th>Gün</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['Id'] ?></td>
                            <td><?= htmlspecialchars($row['AdSoyad']) ?></td>
                            <td><?= htmlspecialchars($row['IzinTuru']) ?></td>
                            <td><?= date('d.m.Y', strtotime($row['BaslangicTarihi'])) ?></td>
                            <td><?= date('d.m.Y', strtotime($row['BitisTarihi'])) ?></td>
                            <td><?= $row['GunSayisi'] ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="6" class="text-center">Kayıt bulunamadı.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- JS -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>

<script>
$(document).ready(function() {
    $('#izinTable').DataTable({
        responsive: true,
        dom: 'Bfrtip',
        buttons: [
            { extend: 'excelHtml5', text: '<i class="bi bi-file-earmark-excel"></i> Excel', className: 'btn btn-success btn-sm' },
            { extend: 'pdfHtml5', text: '<i class="bi bi-file-earmark-pdf"></i> PDF', className: 'btn btn-danger btn-sm', orientation: 'landscape', pageSize: 'A4' },
            { extend: 'print', text: '<i class="bi bi-printer"></i> Yazdır', className: 'btn btn-info btn-sm' }
        ],
        language: { url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/tr.json' }
    });
});
</script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
