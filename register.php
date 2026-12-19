<?php
require 'config/db.php';
$mesaj = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ad_soyad = trim($_POST['ad_soyad'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $no       = trim($_POST['ogrenci_no'] ?? '');
    $sifre    = $_POST['sifre'] ?? '';

    if ($ad_soyad !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) && strlen($sifre) >= 6) {
        $hash = password_hash($sifre, PASSWORD_DEFAULT);
        try {
            $stmt = $pdo->prepare("
                INSERT INTO kullanicilar (ad_soyad, email, sifre, rol, ogrenci_no)
                VALUES (:ad, :email, :sifre, 'ogrenci', :no)
            ");
            $stmt->execute([':ad' => $ad_soyad, ':email' => $email, ':sifre' => $hash, ':no' => $no]);
            $mesaj = "Kayıt başarılı.";
        } catch (PDOException $e) {
            $mesaj = "Bu e-posta zaten kayıtlı.";
        }
    } else {
        $mesaj = "Bilgileri kontrol et (şifre en az 6 karakter).";
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head><meta charset="UTF-8"><title>Kayıt Ol</title></head>
<body>
<h2>Öğrenci Kayıt</h2>
<?php if ($mesaj): ?><p><?= htmlspecialchars($mesaj, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
<form method="POST">
    <input type="text" name="ad_soyad" placeholder="Ad Soyad" required><br><br>
    <input type="text" name="ogrenci_no" placeholder="Öğrenci No"><br><br>
    <input type="email" name="email" placeholder="E-posta" required><br><br>
    <input type="password" name="sifre" placeholder="Şifre" required><br><br>
    <button type="submit">Kayıt Ol</button>
</form>
<a href="login.php">Giriş Yap</a>
</body>
</html>