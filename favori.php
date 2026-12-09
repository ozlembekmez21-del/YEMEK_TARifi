<?php
require __DIR__ . '/includes/functions.php';
giris_zorunlu();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') yonlendir('index.php');
csrf_kontrol();
$id = (int)($_POST['tarif_id'] ?? 0);
$s = $pdo->prepare('SELECT 1 FROM tarifler WHERE id = ?'); $s->execute([$id]);
if (!$s->fetch()) { http_response_code(404); exit('Tarif bulunamadı.'); }
$s = $pdo->prepare('SELECT 1 FROM favoriler WHERE kullanici_id = ? AND tarif_id = ?');
$s->execute([$_SESSION['uid'], $id]);
if ($s->fetch()) {
    $pdo->prepare('DELETE FROM favoriler WHERE kullanici_id = ? AND tarif_id = ?')->execute([$_SESSION['uid'], $id]);
    flash('Favorilerden çıkarıldı.');
} else {
    $pdo->prepare('INSERT INTO favoriler (kullanici_id, tarif_id) VALUES (?, ?)')->execute([$_SESSION['uid'], $id]);
    flash('Favorilere eklendi.');
}
yonlendir('tarif.php?id=' . $id);
