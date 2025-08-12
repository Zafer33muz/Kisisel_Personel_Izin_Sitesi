<?php
require 'auth_check.php';
require 'db_connect.php';

if (!isset($_GET['id'])) {
    header('Location: izin_liste.php');
    exit;
}

$id = intval($_GET['id']);

// Silme işleminden önce kayıt var mı kontrol et
$stmt = $conn->prepare("SELECT Id FROM Izinler WHERE Id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $stmt->close();
    header('Location: izin_liste.php?error=notfound');
    exit;
}

$stmt->close();

$stmt = $conn->prepare("DELETE FROM Izinler WHERE Id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    $stmt->close();
    header('Location: izin_liste.php?silme=basarili');
    exit;
} else {
    $stmt->close();
    header('Location: izin_liste.php?silme=hata');
    exit;
}
?>
