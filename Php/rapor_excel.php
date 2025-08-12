<?php
require 'auth_check.php';
require 'db_connect.php';

// GET parametreleri filtre sayfadaki gibi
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

// CSV çıktısı (Excel uyumlu)
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="izin_raporu_' . date('Y-m-d') . '.csv"');

// UTF-8 BOM ekle (Excel için)
echo "\xEF\xBB\xBF";

$out = fopen('php://output', 'w');
fputcsv($out, ['Personel', 'Departman', 'İzin Türü', 'Başlangıç', 'Bitiş', 'Gün'], ';');

while ($row = $res->fetch_assoc()) {
    fputcsv($out, [
        $row['AdSoyad'],
        $row['Departman'],
        $row['IzinTuru'],
        date('d.m.Y', strtotime($row['BaslangicTarihi'])),
        $row['BitisTarihi'] ? date('d.m.Y', strtotime($row['BitisTarihi'])) : '',
        $row['GunSayisi']
    ], ';');
}
fclose($out);
exit;
