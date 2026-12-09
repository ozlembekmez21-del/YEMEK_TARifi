<?php
require __DIR__ . '/includes/functions.php';
$id = (int)($_GET['id'] ?? 0);
$s = $pdo->prepare('SELECT t.*, k.kullanici_adi FROM tarifler t JOIN kullanicilar k ON k.id = t.kullanici_id WHERE t.id = ?');
$s->execute([$id]); $t = $s->fetch();
if (!$t) { http_response_code(404); exit('Tarif bulunamadı.'); }
$s = $pdo->prepare('SELECT m.ad, m.kalori_100g, tm.gram FROM tarif_malzemeler tm JOIN malzemeler m ON m.id = tm.malzeme_id WHERE tm.tarif_id = ? ORDER BY tm.gram DESC');
$s->execute([$id]); $mal = $s->fetchAll();
$toplam = 0; foreach ($mal as $m) $toplam += $m['gram'] * $m['kalori_100g'] / 100;
$favori = false;
if (giris_yapti()) {
    $s = $pdo->prepare('SELECT 1 FROM favoriler WHERE kullanici_id = ? AND tarif_id = ?');
    $s->execute([$_SESSION['uid'], $id]); $favori = (bool)$s->fetch();
}
$yetkili = giris_yapti() && ($t['kullanici_id'] == $_SESSION['uid'] || admin_mi());
$baslik = $t['baslik']; include __DIR__ . '/includes/header.php';
?>
<h1><?= e($t['baslik']) ?></h1>
<p><?= e($t['aciklama']) ?> <small>– <?= e($t['kullanici_adi']) ?></small></p>
<p><span class="etiket"><?= round($toplam / $t['porsiyon']) ?> kcal / porsiyon</span>
<span class="etiket">Toplam <?= round($toplam) ?> kcal</span>
<span class="etiket"><?= (int)$t['sure'] ?> dk</span><span class="etiket"><?= (int)$t['porsiyon'] ?> kişilik</span></p>
<div class="satir">
<?php if (giris_yapti()): ?>
  <form method="post" action="favori.php" class="satir"><?= csrf_alan() ?><input type="hidden" name="tarif_id" value="<?= $id ?>">
    <button class="<?= $favori ? 'ikincil' : '' ?>"><?= $favori ? 'Favorilerden çıkar' : 'Favorilere ekle' ?></button></form>
<?php endif; ?>
<?php if ($yetkili): ?>
  <a class="dugme ikincil" href="tarif_form.php?id=<?= $id ?>">Düzenle</a>
  <form method="post" action="tarif_sil.php" onsubmit="return confirm('Bu tarif silinsin mi?')"><?= csrf_alan() ?>
    <input type="hidden" name="id" value="<?= $id ?>"><button class="tehlike">Sil</button></form>
<?php endif; ?>
</div>
<div class="kutu"><h2>Malzemeler</h2>
<table><tr><th>Malzeme</th><th>Miktar</th><th>Kalori</th></tr>
<?php foreach ($mal as $m): ?>
<tr><td><?= e($m['ad']) ?></td><td><?= e(rtrim(rtrim(number_format($m['gram'], 1, '.', ''), '0'), '.')) ?> g</td><td><?= round($m['gram'] * $m['kalori_100g'] / 100) ?> kcal</td></tr>
<?php endforeach; ?></table></div>
<div class="kutu"><h2>Yapılışı</h2><p><?= nl2br(e($t['yapilis'])) ?></p></div>
<?php include __DIR__ . '/includes/footer.php';
