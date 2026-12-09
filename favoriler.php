<?php
require __DIR__ . '/includes/functions.php';
giris_zorunlu();
$s = $pdo->prepare('SELECT t.id, t.baslik, t.aciklama, t.sure,
        COALESCE(SUM(tm.gram * m.kalori_100g / 100), 0) / t.porsiyon AS kalori
    FROM favoriler f JOIN tarifler t ON t.id = f.tarif_id
    LEFT JOIN tarif_malzemeler tm ON tm.tarif_id = t.id
    LEFT JOIN malzemeler m ON m.id = tm.malzeme_id
    WHERE f.kullanici_id = ? GROUP BY t.id ORDER BY MAX(f.eklenme) DESC');
$s->execute([$_SESSION['uid']]); $liste = $s->fetchAll();
$baslik = 'Favorilerim'; include __DIR__ . '/includes/header.php';
?>
<h1>Favorilerim</h1>
<?php if (!$liste): ?><p>Henüz favori tarifiniz yok. <a href="index.php">Tariflere göz atın.</a></p><?php endif; ?>
<div class="izgara">
<?php foreach ($liste as $t): ?>
  <div class="kart"><h3><a href="tarif.php?id=<?= (int)$t['id'] ?>"><?= e($t['baslik']) ?></a></h3>
  <p><?= e($t['aciklama']) ?></p><span class="etiket"><?= round($t['kalori']) ?> kcal / porsiyon</span><span class="etiket"><?= (int)$t['sure'] ?> dk</span></div>
<?php endforeach; ?>
</div>
<?php include __DIR__ . '/includes/footer.php';
