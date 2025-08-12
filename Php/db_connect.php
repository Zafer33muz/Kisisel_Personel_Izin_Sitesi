<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "personel_izin_proje";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Bağlantı başarısız: " . $conn->connect_error);
} 
// echo "Bağlantı başarılı!"; // Bu satırı kaldırın
?>
