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

// Word dosyası için header
header("Content-Type: application/msword; charset=utf-8");
header('Content-Disposition: attachment; filename="izin_raporu_'.date('Y-m-d').'.doc"');

echo '<html><head><meta charset="utf-8"></head><body>';
echo '<h2>İzin Raporu</h2>';

// Tablo başlıklarına Açıklama sütunu eklendi
echo '<table border="1" cellspacing="0" cellpadding="5">';
echo '<tr>
        <th>Personel</th>
        <th>İzin Türü</th>
        <th>Başlangıç</th>
        <th>Bitiş</th>
        <th>Gün</th>
        <th>Açıklama</th>
      </tr>';

while ($row = $result->fetch_assoc()) {
    echo '<tr>';
    echo '<td>'.htmlspecialchars($row['AdSoyad']).'</td>';
    echo '<td>'.htmlspecialchars($row['IzinTuru']).'</td>';
    echo '<td>'.date('d.m.Y', strtotime($row['BaslangicTarihi'])).'</td>';
    echo '<td>'.($row['BitisTarihi'] ? date('d.m.Y', strtotime($row['BitisTarihi'])) : '').'</td>';
    echo '<td>'.(int)$row['GunSayisi'].'</td>';
    echo '<td>'.htmlspecialchars($row['Aciklama']).'</td>'; // Açıklama eklendi
    echo '</tr>';
}

echo '</table>';
echo '</body></html>';

exit;
