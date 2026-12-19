<?php
session_start();
require 'config/db.php';
$hata = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $sifre = $_POST['sifre'] ?? '';

    $stmt = $pdo->prepare("SELECT id, ad_soyad, sifre, rol FROM kullanicilar WHERE email = :email");
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch();

    if ($user && password_verify($sifre, $user['sifre'])) {
        session_regenerate_id(true);
        $_SESSION['kullanici_id'] = $user['id'];
        $_SESSION['ad_soyad']     = $user['ad_soyad'];
        $_SESSION['rol']          = $user['rol'];

        header('Location: ' . ($user['rol'] === 'admin' ? 'admin/index.php' : 'ogrenci/index.php'));
        exit;
    }
    $hata = "E-posta veya şifre hatalı.";
}
?>
<!DOCTYPE html>
<html lang="tr">
<head><meta charset="UTF-8"><title>Giriş</title></head>
<body>
<h2>Giriş Yap</h2>
<?php if ($hata): ?><p><?= htmlspecialchars($hata, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
<form method="POST">
    <input type="email" name="email" placeholder="E-posta" required><br><br>
    <input type="password" name="sifre" placeholder="Şifre" required><br><br>
    <button type="submit">Giriş</button>
</form>
<a href="register.php">Kayıt Ol</a>
</body>
</html>