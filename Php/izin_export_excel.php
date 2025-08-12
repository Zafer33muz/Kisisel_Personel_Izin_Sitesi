<?php
require 'auth_check.php';
require 'db_connect.php';

// Filtre parametreleri
$filtrePersonelId = isset($_GET['personel']) ? (int)$_GET['personel'] : 0;
$filtreYil       = isset($_GET['yil'])      ? (int)$_GET['yil']      : (int)date('Y');
$filtreAy        = isset($_GET['ay'])       ? (int)$_GET['ay']       : 0;

// Sorgu hazırla (Aciklama eklendi)
$sql = "SELECT p.AdSoyad, it.IzinTuru, i.BaslangicTarihi, i.BitisTarihi, i.GunSayisi, i.Aciklama
        FROM Izinler i
        JOIN Personel p ON i.PersonelAdSoyad = p.AdSoyad
        JOIN IzinTurleri it ON i.IzinTurId = it.Id
        WHERE YEAR(i.BaslangicTarihi) = ?";
$params = [$filtreYil];
$types = "i";

if ($filtreAy > 0 && $filtreAy <= 12) {
    $sql .= " AND MONTH(i.BaslangicTarihi) = ?";
    $params[] = $filtreAy;
    $types .= "i";
}
if ($filtrePersonelId > 0) {
    $sql .= " AND p.Id = ?";
    $params[] = $filtrePersonelId;
    $types .= "i";
}
$sql .= " ORDER BY i.BaslangicTarihi DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();

// Excel için header
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="izin_raporu_'.date('Y-m-d').'.csv"');

// UTF-8 BOM ile Excel uyumu için
echo "\xEF\xBB\xBF";

$out = fopen('php://output', 'w');
// Başlıklara Açıklama sütunu eklendi
fputcsv($out, ['Personel', 'İzin Türü', 'Başlangıç', 'Bitiş', 'Gün', 'Açıklama'], ';');

while ($row = $result->fetch_assoc()) {
    fputcsv($out, [
        $row['AdSoyad'],
        $row['IzinTuru'],
        date('d.m.Y', strtotime($row['BaslangicTarihi'])),
        $row['BitisTarihi'] ? date('d.m.Y', strtotime($row['BitisTarihi'])) : '',
        $row['GunSayisi'],
        $row['Aciklama'] ?? ''
    ], ';');
}

fclose($out);
exit;
