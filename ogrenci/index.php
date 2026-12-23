<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['kullanici_id']) || ($_SESSION['rol'] ?? '') !== 'ogrenci') {
    header('Location: ../login.php');
    exit;
}

$uid = $_SESSION['kullanici_id'];
$mesaj = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['firma_adi'])) {
    $stmt = $pdo->prepare(
        'INSERT INTO staj_basvurulari (kullanici_id, firma_adi, departman, baslangic_tarihi, bitis_tarihi)
         VALUES (:uid, :firma, :dept, :bas, :bit)'
    );
    $stmt->execute([
        ':uid'   => $uid,
        ':firma' => trim($_POST['firma_adi']),
        ':dept'  => trim($_POST['departman'] ?? ''),
        ':bas'   => $_POST['baslangic_tarihi'],
        ':bit'   => $_POST['bitis_tarihi'],
    ]);
    $mesaj = 'Başvuru kaydedildi.';
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Öğrenci Paneli - Staj Başvurusu</title>
  <style>
    body { font-family: Arial, sans-serif; max-width: 640px; margin: 32px auto; padding: 0 16px; }
    form { display: flex; flex-direction: column; gap: 12px; }
    input, button { padding: 10px; font-size: 15px; }
    .mesaj { padding: 10px; background: #e8f5e9; border: 1px solid #81c784; margin-bottom: 12px; }
  </style>
</head>
<body>
  <h1>Staj Başvuru Formu</h1>

  <?php if ($mesaj !== ''): ?>
    <div class="mesaj"><?= htmlspecialchars($mesaj, ENT_QUOTES, 'UTF-8') ?></div>
  <?php endif; ?>

  <form method="POST">
    <label>Firma Adı</label>
    <input type="text" name="firma_adi" required>

    <label>Departman</label>
    <input type="text" name="departman">

    <label>Başlangıç Tarihi</label>
    <input type="date" name="baslangic_tarihi" required>

    <label>Bitiş Tarihi</label>
    <input type="date" name="bitis_tarihi" required>

    <button type="submit">Başvuruyu Gönder</button>
  </form>
</body>
</html>
