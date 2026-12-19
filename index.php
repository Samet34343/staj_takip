<?php
session_start();
require '../config/db.php';

if (!isset($_SESSION['kullanici_id']) || $_SESSION['rol'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'], $_POST['durum'])) {
    $durum = $_POST['durum'];
    if (in_array($durum, ['Onaylandi', 'Reddedildi', 'Beklemede'], true)) {
        $stmt = $pdo->prepare("UPDATE staj_basvurulari SET durum = :durum WHERE id = :id");
        $stmt->execute([':durum' => $durum, ':id' => (int)$_POST['id']]);
    }
    header('Location: index.php');
    exit;
}

$sql = "SELECT b.*, k.ad_soyad, k.ogrenci_no
        FROM staj_basvurulari b
        JOIN kullanicilar k ON k.id = b.kullanici_id
        ORDER BY b.id DESC";
$kayitlar = $pdo->query($sql)->fetchAll();
?>
<!DOCTYPE html>
<html lang="tr">
<head><meta charset="UTF-8"><title>Admin Paneli</title></head>
<body>
<h2>Danışman / Admin Paneli</h2>
<a href="../logout.php">Çıkış Yap</a>

<table border="1" cellpadding="6">
    <tr><th>Öğrenci</th><th>No</th><th>Firma</th><th>Durum</th><th>İşlem</th></tr>
    <?php foreach ($kayitlar as $k): ?>
    <tr>
        <td><?= htmlspecialchars($k['ad_soyad'], ENT_QUOTES, 'UTF-8') ?></td>
        <td><?= htmlspecialchars($k['ogrenci_no'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
        <td><?= htmlspecialchars($k['firma_adi'], ENT_QUOTES, 'UTF-8') ?></td>
        <td><?= htmlspecialchars($k['durum'], ENT_QUOTES, 'UTF-8') ?></td>
        <td>
            <form method="POST" style="display:inline">
                <input type="hidden" name="id" value="<?= (int)$k['id'] ?>">
                <select name="durum">
                    <option value="Beklemede">Beklemede</option>
                    <option value="Onaylandi">Onaylandi</option>
                    <option value="Reddedildi">Reddedildi</option>
                </select>
                <button type="submit">Kaydet</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
</body>
</html>