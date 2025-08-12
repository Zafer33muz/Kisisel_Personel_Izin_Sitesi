<?php
require 'auth_check.php';
require 'db_connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $adSoyad = trim($_POST['AdSoyad']);
    $pozisyon = trim($_POST['Pozisyon'] ?? '');
    $departman = trim($_POST['Departman'] ?? '');
    $email = trim($_POST['Email'] ?? '');
    $telefon = trim($_POST['Telefon'] ?? '');

    if ($adSoyad === '') {
        $error = "Ad Soyad boş olamaz.";
    } else {
        $stmt = $conn->prepare("INSERT INTO Personel (AdSoyad, Pozisyon, Departman, Email, Telefon) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $adSoyad, $pozisyon, $departman, $email, $telefon);

        if ($stmt->execute()) {
            $stmt->close();
            header('Location: personel_liste.php');
            exit;
        } else {
            $error = "Kayıt sırasında hata oluştu: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Personel Ekle | Personel İzin Takip Sistemi</title>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" />

<style>
    body {
        background-color: #f8f9fa;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .main-content {
        padding: 30px;
        max-width: 900px;
        margin: 0 auto;
    }

    .card {
        border-radius: 10px;
        box-shadow: 0 3px 10px rgb(0 0 0 / 0.1);
        border: none;
    }

    .card-header {
        background-color: #fff;
        border-bottom: 1px solid #e3e6f0;
        font-weight: 700;
        font-size: 1.25rem;
        color: #4e73df;
        padding: 1rem 1.5rem;
        border-radius: 10px 10px 0 0;
    }

    .form-label {
        font-weight: 600;
    }

    .btn-primary {
        background-color: #4e73df;
        border: none;
        box-shadow: none;
    }

    .btn-primary:hover {
        background-color: #2e59d9;
    }
</style>
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="main-content">
    <div class="card">
        <div class="card-header">
            <i class="bi bi-person-plus"></i> Yeni Personel Ekle
        </div>
        <div class="card-body">
            <?php if ($error): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form method="post" action="">
                <div class="mb-3">
                    <label for="AdSoyad" class="form-label">Ad Soyad <span class="text-danger">*</span></label>
                    <input type="text" name="AdSoyad" id="AdSoyad" class="form-control" required value="<?= isset($_POST['AdSoyad']) ? htmlspecialchars($_POST['AdSoyad']) : '' ?>">
                </div>
                <div class="mb-3">
                    <label for="Pozisyon" class="form-label">Pozisyon</label>
                    <input type="text" name="Pozisyon" id="Pozisyon" class="form-control" value="<?= isset($_POST['Pozisyon']) ? htmlspecialchars($_POST['Pozisyon']) : '' ?>">
                </div>
                <div class="mb-3">
                    <label for="Departman" class="form-label">Departman</label>
                    <input type="text" name="Departman" id="Departman" class="form-control" value="<?= isset($_POST['Departman']) ? htmlspecialchars($_POST['Departman']) : '' ?>">
                </div>
                <div class="mb-3">
                    <label for="Email" class="form-label">E-posta</label>
                    <input type="email" name="Email" id="Email" class="form-control" value="<?= isset($_POST['Email']) ? htmlspecialchars($_POST['Email']) : '' ?>">
                </div>
                <div class="mb-3">
                    <label for="Telefon" class="form-label">Telefon</label>
                    <input type="text" name="Telefon" id="Telefon" class="form-control" value="<?= isset($_POST['Telefon']) ? htmlspecialchars($_POST['Telefon']) : '' ?>">
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Kaydet
                </button>
                <a href="personel_liste.php" class="btn btn-secondary ms-2">
                    <i class="bi bi-arrow-left"></i> İptal
                </a>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
