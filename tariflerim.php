<?php
// Tam CRUD – Read: giriş yapan kullanıcının kendi tarifleri
require __DIR__ . '/includes/functions.php';
giris_zorunlu();
$s = $pdo->prepare('SELECT t.id, t.baslik, t.aciklama, t.sure, t.porsiyon,
        COALESCE(SUM(tm.gram * m.kalori_100g / 100), 0) / t.porsiyon AS kalori
    FROM tarifler t
    LEFT JOIN tarif_malzemeler tm ON tm.tarif_id = t.id
    LEFT JOIN malzemeler m ON m.id = tm.malzeme_id
    WHERE t.kullanici_id = ?
    GROUP BY t.id
    ORDER BY t.id DESC');
$s->execute([$_SESSION['uid']]);
$liste = $s->fetchAll();
$baslik = 'Tariflerim'; include __DIR__ . '/includes/header.php';
?>
<h1>Tariflerim</h1>
<p><a class="dugme" href="tarif_form.php">Yeni tarif ekle</a></p>
<?php if (!$liste): ?>
  <p>Henüz tarifiniz yok. <a href="tarif_form.php">İlk tarifinizi ekleyin.</a></p>
<?php else: ?>
<table>
  <tr><th>Tarif</th><th>Süre</th><th>Kalori</th><th>İşlem</th></tr>
  <?php foreach ($liste as $t): ?>
  <tr>
    <td><a href="tarif.php?id=<?= (int)$t['id'] ?>"><?= e($t['baslik']) ?></a><br><small><?= e($t['aciklama']) ?></small></td>
    <td><?= (int)$t['sure'] ?> dk</td>
    <td><?= round($t['kalori']) ?> kcal / porsiyon</td>
    <td class="satir">
      <a class="dugme ikincil" href="tarif_form.php?id=<?= (int)$t['id'] ?>">Düzenle</a>
      <form method="post" action="tarif_sil.php" onsubmit="return confirm('Bu tarif silinsin mi?')"><?= csrf_alan() ?>
        <input type="hidden" name="id" value="<?= (int)$t['id'] ?>">
        <button class="tehlike">Sil</button>
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
</table>
<?php endif; ?>
<?php include __DIR__ . '/includes/footer.php';
