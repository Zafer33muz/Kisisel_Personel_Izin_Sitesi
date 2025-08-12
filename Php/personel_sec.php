<?php
require 'auth_check.php';
require 'db_connect.php';

if (!isset($_GET['id'])) {
    header('Location: personel_liste.php');
    exit;
}

$id = (int)$_GET['id'];

$stmt = $conn->prepare("SELECT Id, AdSoyad FROM Personel WHERE Id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$p = $res->fetch_assoc();
$stmt->close();

if (!$p) {
    header('Location: personel_liste.php?sec=notfound');
    exit;
}

$_SESSION['secili_personel_id'] = $p['Id'];
$_SESSION['secili_personel_ad'] = $p['AdSoyad'];

$redirect = isset($_GET['r']) ? $_GET['r'] : 'personel_liste.php';
header('Location: ' . $redirect);
exit;
