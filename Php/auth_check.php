<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (
    !isset($_SESSION['admin_id']) ||
    !isset($_SESSION['admin_kullanici'])
) {
    header('Location: admin_giris.php');
    exit;
}
?>
