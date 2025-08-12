<?php
session_start();
require 'db_connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kullaniciAdi = isset($_POST['KullaniciAdi']) ? trim($_POST['KullaniciAdi']) : '';
    $sifre        = isset($_POST['Sifre']) ? trim($_POST['Sifre']) : '';

    if ($kullaniciAdi === '' || $sifre === '') {
        $error = "Kullanıcı adı ve şifre gerekli!";
    } elseif ($kullaniciAdi === 'admin' && $sifre === '12345') {
        // Test kullanıcısı
        $_SESSION['admin_id']        = 1;
        $_SESSION['admin_kullanici'] = 'admin';
        header('Location: admin_panel.php');
        exit;
    } else {
        // Veritabanı kontrolü
        $stmt = $conn->prepare("SELECT Id, KullaniciAdi FROM Admin WHERE KullaniciAdi = ? AND Sifre = ?");
        if ($stmt) {
            $stmt->bind_param("ss", $kullaniciAdi, $sifre);
            $stmt->execute();
            $stmt->store_result();
            if ($stmt->num_rows > 0) {
                $stmt->bind_result($adminId, $adminKullanici);
                $stmt->fetch();
                $_SESSION['admin_id']        = $adminId;
                $_SESSION['admin_kullanici'] = $adminKullanici;
                $stmt->close();
                header('Location: admin_panel.php');
                exit;
            } else {
                $error = "Geçersiz kullanıcı adı veya şifre!";
            }
            $stmt->close();
        } else {
            $error = "Sorgu hazırlanırken hata oluştu: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Girişi | Personel İzin Takip Sistemi</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
<style>
/* --- stilin aynen bırakıldı --- */
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);min-height:100vh;color:#333;}
.login-container{display:flex;justify-content:center;align-items:center;min-height:100vh;padding:20px;}
.login-box{background:rgba(255,255,255,0.95);backdrop-filter:blur(10px);border-radius:20px;padding:40px;width:100%;max-width:400px;box-shadow:0 20px 60px rgba(0,0,0,0.3);text-align:center;}
.login-box h1{color:#4a5568;font-size:2.5rem;margin-bottom:10px;font-weight:700;}
.login-box p{color:#666;margin-bottom:30px;font-size:1.1rem;}
.login-form{text-align:left;}
.login-form .form-group{margin-bottom:20px;}
.login-form label{display:block;margin-bottom:8px;font-weight:600;color:#4a5568;}
.login-form input{width:100%;padding:15px;border:2px solid #e2e8f0;border-radius:10px;font-size:1rem;transition:all 0.3s ease;background:white;}
.login-form input:focus{outline:none;border-color:#667eea;box-shadow:0 0 0 3px rgba(102,126,234,0.1);}
.login-btn{width:100%;padding:15px;background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);color:white;border:none;border-radius:10px;font-size:1.1rem;font-weight:600;cursor:pointer;transition:all 0.3s ease;margin-top:10px;}
.login-btn:hover{transform:translateY(-2px);box-shadow:0 10px 25px rgba(102,126,234,0.4);}
.error-message{color:#e53e3e;background:#fed7d7;padding:12px;border-radius:8px;margin-bottom:20px;font-size:0.9rem;}
.admin-info{background:#e6fffa;color:#234e52;padding:15px;border-radius:10px;margin-bottom:20px;font-size:0.9rem;}
</style>
</head>
<body>
<div class="login-container">
<div class="login-box">
    <h1><i class="bi bi-shield-lock"></i> Admin Girişi</h1>
    <p>Personel İzin Takip Sistemi</p>
    <div class="admin-info">
        <strong>Test Bilgileri:</strong><br>
        Kullanıcı Adı: admin<br>
        Şifre: 12345
    </div>
    <?php if ($error !== ''): ?>
        <div class="error-message"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="post" action="" class="login-form">
        <div class="form-group">
            <label for="KullaniciAdi"><i class="bi bi-person-fill"></i> Kullanıcı Adı</label>
            <input type="text" class="form-control" id="KullaniciAdi" name="KullaniciAdi" required placeholder="Kullanıcı adınızı giriniz" value="<?= isset($_POST['KullaniciAdi']) ? htmlspecialchars($_POST['KullaniciAdi']) : '' ?>">
        </div>
        <div class="form-group">
            <label for="Sifre"><i class="bi bi-key-fill"></i> Şifre</label>
            <input type="password" class="form-control" id="Sifre" name="Sifre" required placeholder="Şifrenizi giriniz">
        </div>
        <button type="submit" class="login-btn">
            <i class="bi bi-box-arrow-in-right"></i> Giriş Yap
        </button>
    </form>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
        