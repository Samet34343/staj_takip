<?php
session_start();
require '../config/db.php';

if (!isset($_SESSION['kullanici_id']) || $_SESSION['rol'] !== 'ogrenci') {
    header('Location: ../login.php');
    exit;
}

$uid = $_SESSION['kullanici_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['firma_adi'])) {
    $stmt = $pdo->prepare("
        INSERT INTO staj_basvurulari (kullanici_id, firma_adi, departman, baslangic_tarihi, bitis_tarihi)
        VALUES (:uid, :firma, :dept, :bas, :bit)
    ");
    $stmt->execute([
        ':uid'   => $uid,
        ':firma' => trim($_POST['firma_adi']),
        ':dept'  => trim($_POST['departman'] ?? ''),
        ':bas'   => $_POST['baslangic_tarihi'],
        ':bit'   => $_POST['bitis_tarihi'],
    ]);
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM staj_basvurulari WHERE kullanici_id = :uid ORDER BY id DESC");
$stmt->execute([':uid' => $uid]);
$basvurular = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="tr">
<head><meta charset="UTF-8"><title>Öğrenci Paneli</title></head>
<body>
<h2>Hoş geldin, <?= htmlspecialchars($_SESSION['ad_soyad'], ENT_QUOTES, 'UTF-8') ?></h2>
<a href="../logout.php">Çıkış Yap</a>

<h3>Yeni Staj Başvurusu</h3>
<form method="POST">
    <input type="text" name="firma_adi" placeholder="Firma Adı" required>
    <input type="text" name="departman" placeholder="Departman">
    <input type="date" name="baslangic_tarihi" required>
    <input type="date" name="bitis_tarihi" required>
    <button type="submit">Başvur</button>
</form>

<h3>Başvurularım</h3>
<table border="1" cellpadding="6">
    <tr><th>Firma</th><th>Tarih</th><th>Durum</th></tr>
    <?php foreach ($basvurular as $b): ?>
    <tr>
        <td><?= htmlspecialchars($b['firma_adi'], ENT_QUOTES, 'UTF-8') ?></td>
        <td><?= htmlspecialchars($b['baslangic_tarihi'] . ' - ' . $b['bitis_tarihi'], ENT_QUOTES, 'UTF-8') ?></td>
        <td><?= htmlspecialchars($b['durum'], ENT_QUOTES, 'UTF-8') ?></td>
    </tr>
    <?php endforeach; ?>
</table>
</body>
</html>
