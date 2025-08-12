<?php
require 'auth_check.php';
require 'db_connect.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $izinTuru = trim($_POST['IzinTuru'] ?? '');

    if ($izinTuru === '') {
        $error = "İzin türü boş olamaz!";
    } else {
        // Aynı izin türü var mı kontrol
        $stmt = $conn->prepare("SELECT Id FROM IzinTurleri WHERE IzinTuru = ?");
        $stmt->bind_param("s", $izinTuru);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "Bu izin türü zaten kayıtlı!";
        } else {
            $stmt->close();
            $stmt = $conn->prepare("INSERT INTO IzinTurleri (IzinTuru) VALUES (?)");
            $stmt->bind_param("s", $izinTuru);
            if ($stmt->execute()) {
                $success = "İzin türü başarıyla eklendi!";
            } else {
                $error = "İzin türü eklenirken hata oluştu: " . htmlspecialchars($stmt->error);
            }
        }
        $stmt->close();
    }
}
// HTML form kısmı aynı kalacak
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>İzin Türü Ekle | Personel İzin Takip Sistemi</title>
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
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="bi bi-tag"></i> Yeni İzin Türü Ekle</h4>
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
                                <label for="IzinTuru" class="form-label">İzin Türü</label>
                                <input type="text" class="form-control" id="IzinTuru" name="IzinTuru" required>
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="izin_liste.php" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left"></i> Listeye Dön
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-check-circle"></i> Kaydet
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