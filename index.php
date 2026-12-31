<?php
require __DIR__ . '/includes/functions.php';
$q    = trim($_GET['q'] ?? '');
$maks = max(0, (int)($_GET['maks'] ?? 0));
$sec  = array_values(array_unique(array_filter(array_map('intval', (array)($_GET['mal'] ?? [])))));
$tam  = ($_GET['mod'] ?? '') === 'tam';

$params = [];
$eslesenSql = '0';
if ($sec) {
    $ph = implode(',', array_fill(0, count($sec), '?'));
    $eslesenSql = "COALESCE(SUM(tm.malzeme_id IN ($ph)), 0)";
    $params = $sec;
}
$sql = "SELECT t.id, t.kullanici_id, t.baslik, t.aciklama, t.sure, t.porsiyon, k.kullanici_adi,
               COUNT(tm.malzeme_id) AS toplam, $eslesenSql AS eslesen,
               COALESCE(SUM(tm.gram * m.kalori_100g / 100), 0) / t.porsiyon AS kalori
        FROM tarifler t
        JOIN kullanicilar k ON k.id = t.kullanici_id
        LEFT JOIN tarif_malzemeler tm ON tm.tarif_id = t.id
        LEFT JOIN malzemeler m ON m.id = tm.malzeme_id
        WHERE 1=1";
if ($q !== '') { $sql .= ' AND t.baslik LIKE ?'; $params[] = '%' . $q . '%'; }
$sql .= ' GROUP BY t.id, t.kullanici_id, k.kullanici_adi';
// Takma adlar (toplam, eslesen, kalori) dış sorguda sütun gibi kullanılır
$sql = 'SELECT * FROM (' . $sql . ') x';
$kosul = [];
if ($maks > 0) { $kosul[] = 'kalori <= ?'; $params[] = $maks; }
if ($sec) $kosul[] = $tam ? 'toplam > 0 AND eslesen = toplam' : 'eslesen > 0';
if ($kosul) $sql .= ' WHERE ' . implode(' AND ', $kosul);
$sql .= ' ORDER BY (eslesen / GREATEST(toplam, 1)) DESC, id DESC';
$st = $pdo->prepare($sql); $st->execute($params);
$tarifler = $st->fetchAll();
$malzemeler = $pdo->query('SELECT id, ad FROM malzemeler ORDER BY ad')->fetchAll();

$baslik = 'Tarifler'; include __DIR__ . '/includes/header.php';
?>
<h1>Tarifler</h1>
<form method="get" class="kutu">
  <div class="satir">
    <input type="text" name="q" value="<?= e($q) ?>" placeholder="Tarif adı ara" style="flex:2;min-width:180px">
    <input type="number" name="maks" min="0" value="<?= $maks ?: '' ?>" placeholder="Maks. kalori / porsiyon" style="flex:1;min-width:160px;width:auto">
  </div>
  <label>Elimdeki malzemeler</label>
  <div class="malzeme-sec">
    <?php foreach ($malzemeler as $m): ?>
      <label><input type="checkbox" name="mal[]" value="<?= (int)$m['id'] ?>" <?= in_array((int)$m['id'], $sec, true) ? 'checked' : '' ?>> <?= e($m['ad']) ?></label>
    <?php endforeach; ?>
  </div>
  <p class="satir">
    <label style="margin:0;font-weight:400"><input type="radio" name="mod" value="" <?= !$tam ? 'checked' : '' ?>> En az biri uyanlar (en uygun üstte)</label>
    <label style="margin:0;font-weight:400"><input type="radio" name="mod" value="tam" <?= $tam ? 'checked' : '' ?>> Yalnızca elimdekilerle yapılabilenler</label>
  </p>
  <button>Filtrele</button> <a class="dugme ikincil" href="index.php">Temizle</a>
</form>

<?php if (!$tarifler): ?>
  <p>Bu kriterlere uyan tarif bulunamadı. Filtreleri gevşetmeyi veya <a href="tarif_form.php">yeni bir tarif eklemeyi</a> deneyin.</p>
<?php else: ?>
<div class="izgara">
<?php foreach ($tarifler as $t): ?>
  <div class="kart">
    <h3><a href="tarif.php?id=<?= (int)$t['id'] ?>"><?= e($t['baslik']) ?></a></h3>
    <p><?= e($t['aciklama']) ?></p>
    <span class="etiket"><?= round($t['kalori']) ?> kcal / porsiyon</span>
    <span class="etiket"><?= (int)$t['sure'] ?> dk</span>
    <span class="etiket"><?= (int)$t['porsiyon'] ?> kişilik</span>
    <?php if ($sec): ?><span class="etiket"><?= (int)$t['eslesen'] ?>/<?= (int)$t['toplam'] ?> malzeme elinizde</span><?php endif; ?>
    <p><small>Paylaşan: <?= e($t['kullanici_adi']) ?></small></p>
    <?php if (giris_yapti() && ((int)$t['kullanici_id'] === (int)$_SESSION['uid'] || admin_mi())): ?>
      <p class="satir">
        <a class="dugme ikincil" href="tarif_form.php?id=<?= (int)$t['id'] ?>">Düzenle</a>
        <form method="post" action="tarif_sil.php" onsubmit="return confirm('Bu tarif silinsin mi?')"><?= csrf_alan() ?>
          <input type="hidden" name="id" value="<?= (int)$t['id'] ?>">
          <button class="tehlike">Sil</button>
        </form>
      </p>
    <?php endif; ?>
  </div>
<?php endforeach; ?>
</div>
<?php endif; ?>
<?php include __DIR__ . '/includes/footer.php';
