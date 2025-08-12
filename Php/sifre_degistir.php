<?php
require 'auth_check.php';
require 'db_connect.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $eskiSifre = $_POST['eskiSifre'];
    $yeniSifre = $_POST['yeniSifre'];
    $yeniSifreTekrar = $_POST['yeniSifreTekrar'];
    $adminId = $_SESSION['admin_id'];

    // Eski şifreyi kontrol et
    $stmt = $conn->prepare("SELECT Sifre FROM Admin WHERE Id = ?");
    $stmt->bind_param("i", $adminId);
    $stmt->execute();
    $stmt->bind_result($dbSifre);
    $stmt->fetch();
    $stmt->close();

    if ($eskiSifre !== $dbSifre) {
        $error = "Eski şifre hatalı!";
    } elseif ($yeniSifre !== $yeniSifreTekrar) {
        $error = "Yeni şifreler uyuşmuyor!";
    } elseif (strlen($yeniSifre) < 5) {
        $error = "Yeni şifre en az 5 karakter olmalıdır!";
    } else {
        $stmt = $conn->prepare("UPDATE Admin SET Sifre = ? WHERE Id = ?");
        $stmt->bind_param("si", $yeniSifre, $adminId);
        if ($stmt->execute()) {
            $success = "Şifre başarıyla değiştirildi!";
        } else {
            $error = "Şifre değiştirilirken bir hata oluştu!";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Şifre Değiştir | Personel İzin Takip Sistemi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
        
        .card-header {
            background-color: white;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            font-weight: 600;
            padding: 15px 20px;
            border-radius: 10px 10px 0 0 !important;
        }
        
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.25);
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h4 class="mb-0"><i class="bi bi-shield-lock"></i> Şifre Değiştir</h4>
                    </div>
                    <div class="card-body">
                        <?php if ($error !== ''): ?>
                            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                        <?php endif; ?>
                        
                        <?php if ($success !== ''): ?>
                            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
                        <?php endif; ?>

                        <form method="post" action="">
                            <div class="mb-3">
                                <label for="eskiSifre" class="form-label">Eski Şifre</label>
                                <input type="password" class="form-control" id="eskiSifre" name="eskiSifre" required>
                            </div>

                            <div class="mb-3">
                                <label for="yeniSifre" class="form-label">Yeni Şifre</label>
                                <input type="password" class="form-control" id="yeniSifre" name="yeniSifre" required>
                            </div>

                            <div class="mb-3">
                                <label for="yeniSifreTekrar" class="form-label">Yeni Şifre (Tekrar)</label>
                                <input type="password" class="form-control" id="yeniSifreTekrar" name="yeniSifreTekrar" required>
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="admin_panel.php" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left"></i> Panele Dön
                                </a>
                                <button type="submit" class="btn btn-info text-white">
                                    <i class="bi bi-check-circle"></i> Şifreyi Değiştir
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>