<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['kullanici_id']) || ($_SESSION['rol'] ?? '') !== 'ogrenci') {
    header('Location: ../login.php');
    exit;
}

$uid = $_SESSION['kullanici_id'];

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
}
