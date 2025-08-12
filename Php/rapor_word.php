<?php
require 'auth_check.php';
require 'db_connect.php';

$personelId = isset($_GET['personel']) && $_GET['personel'] !== '' ? (int)$_GET['personel'] : null;
$izinTuruId = isset($_GET['izinTuru']) && $_GET['izinTuru'] !== '' ? (int)$_GET['izinTuru'] : null;
$yil        = isset($_GET['yil']) && $_GET['yil'] !== '' ? (int)$_GET['yil'] : null;
$ay         = isset($_GET['ay']) && $_GET['ay'] !== '' ? (int)$_GET['ay'] : null;

$sql = "SELECT p.AdSoyad, p.Departman, it.IzinTuru, i.BaslangicTarihi, i.BitisTarihi, i.GunSayisi
        FROM Izinler i
        JOIN Personel p ON i.PersonelId = p.Id
        JOIN IzinTurleri it ON i.IzinTuruId = it.Id
        WHERE 1=1";

$params = [];
$types  = '';

if ($personelId) { $sql .= " AND i.PersonelId=?"; $types .= 'i'; $params[] = $personelId; }
if ($izinTuruId) { $sql .= " AND i.IzinTuruId=?"; $types .= 'i'; $params[] = $izinTuruId; }
if ($yil)        { $sql .= " AND YEAR(i.BaslangicTarihi)=?"; $types .= 'i'; $params[] = $yil; }
if ($ay && $ay > 0 && $ay <= 12) {
    $sql .= " AND MONTH(i.BaslangicTarihi)=?";
    $types .= 'i';
    $params[] = $ay;
}

$sql .= " ORDER BY i.BaslangicTarihi DESC";

if ($types) {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $res = $stmt->get_result();
} else {
    $res = $conn->query($sql);
}

header("Content-Type: application/msword; charset=utf-8");
header('Content-Disposition: attachment; filename="izin_raporu_' . date('Y-m-d') . '.doc"');
echo '<html><head><meta charset="utf-8"></head><body>';
echo '<h2>İzin Raporu</h2>';
echo '<table border="1" cellspacing="0" cellpadding="5">';
echo '<tr><th>Personel</th><th>Departman</th><th>İzin Türü</th><th>Başlangıç</th><th>Bitiş</th><th>Gün</th></tr>';

while ($row = $res->fetch_assoc()) {
    echo '<tr>';
    echo '<td>' . htmlspecialchars($row['AdSoyad']) . '</td>';
    echo '<td>' . htmlspecialchars($row['Departman']) . '</td>';
    echo '<td>' . htmlspecialchars($row['IzinTuru']) . '</td>';
    echo '<td>' . date('d.m.Y', strtotime($row['BaslangicTarihi'])) . '</td>';
    echo '<td>' . ($row['BitisTarihi'] ? date('d.m.Y', strtotime($row['BitisTarihi'])) : '') . '</td>';
    echo '<td>' . (int)$row['GunSayisi'] . '</td>';
    echo '</tr>';
}

echo '</table>';
echo '</body></html>';
exit;
