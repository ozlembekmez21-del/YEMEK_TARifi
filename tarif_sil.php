<?php
require __DIR__ . '/includes/functions.php';
giris_zorunlu();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') yonlendir('index.php');
csrf_kontrol();
$id = (int)($_POST['id'] ?? 0);
$s = $pdo->prepare('SELECT kullanici_id FROM tarifler WHERE id = ?'); $s->execute([$id]);
$t = $s->fetch();
if (!$t) { http_response_code(404); exit('Tarif bulunamadı.'); }
if ($t['kullanici_id'] != $_SESSION['uid'] && !admin_mi()) { http_response_code(403); exit('Bu tarifi silme yetkiniz yok.'); }
$pdo->prepare('DELETE FROM tarifler WHERE id = ?')->execute([$id]);
flash('Tarif silindi.');
yonlendir('index.php');
