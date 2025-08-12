<?php
require 'auth_check.php';
require 'db_connect.php';

$error = '';
$personel = null;

if (!isset($_GET['id'])) {
    header('Location: personel_liste.php');
    exit;
}

$id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT * FROM Personel WHERE Id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$personel = $result->fetch_assoc();
$stmt->close();

if (!$personel) {
    header('Location: personel_liste.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $adSoyad = trim($_POST['AdSoyad'] ?? '');
    $pozisyon = trim($_POST['Pozisyon'] ?? '');
    $departman = trim($_POST['Departman'] ?? '');
    $email = trim($_POST['Email'] ?? '');
    $telefon = trim($_POST['Telefon'] ?? '');

    if ($adSoyad === '') {
        $error = "Ad Soyad boş olamaz.";
    } else {
        $stmt = $conn->prepare("UPDATE Personel SET AdSoyad=?, Pozisyon=?, Departman=?, Email=?, Telefon=? WHERE Id=?");
        $stmt->bind_param("sssssi", $adSoyad, $pozisyon, $departman, $email, $telefon, $id);

        if ($stmt->execute()) {
            $stmt->close();
            header('Location: personel_liste.php?update=success');
            exit;
        } else {
            $error = "Güncelleme sırasında hata oluştu: " . htmlspecialchars($stmt->error);
        }
    }
}

// Arayüz HTML kısmı aynen burada olacak
?>


<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personel Düzenle | Personel İzin Takip Sistemi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
        
        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-bottom: none;
            font-weight: 600;
            padding: 15px 20px;
            border-radius: 10px 10px 0 0 !important;
        }
        
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.25);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="main-content">
        <div class="container mt-4">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="mb-0"><i class="bi bi-person-lines-fill"></i> Personel Düzenle</h4>
                        </div>
                        <div class="card-body">
                            <?php if ($error !== ''): ?>
                                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                            <?php endif; ?>

                            <form method="post" action="">
                                <div class="mb-3">
                                    <label for="AdSoyad" class="form-label">Ad Soyad</label>
                                    <input type="text" class="form-control" id="AdSoyad" name="AdSoyad" 
                                           value="<?= htmlspecialchars($personel['AdSoyad']) ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label for="Pozisyon" class="form-label">Pozisyon</label>
                                    <input type="text" class="form-control" id="Pozisyon" name="Pozisyon"
                                           value="<?= htmlspecialchars($personel['Pozisyon']) ?>">
                                </div>

                                <div class="mb-3">
                                    <label for="Departman" class="form-label">Departman</label>
                                    <input type="text" class="form-control" id="Departman" name="Departman"
                                           value="<?= htmlspecialchars($personel['Departman']) ?>">
                                </div>

                                <div class="mb-3">
                                    <label for="Email" class="form-label">E-posta</label>
                                    <input type="email" class="form-control" id="Email" name="Email"
                                           value="<?= htmlspecialchars($personel['Email']) ?>">
                                </div>

                                <div class="mb-3">
                                    <label for="Telefon" class="form-label">Telefon</label>
                                    <input type="tel" class="form-control" id="Telefon" name="Telefon"
                                           value="<?= htmlspecialchars($personel['Telefon']) ?>">
                                </div>

                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <a href="personel_liste.php" class="btn btn-secondary me-md-2">
                                        <i class="bi bi-arrow-left"></i> İptal
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-save"></i> Güncelle
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>