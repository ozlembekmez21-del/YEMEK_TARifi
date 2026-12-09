<?php
require __DIR__ . '/includes/functions.php';
giris_zorunlu();
$id = (int)($_GET['id'] ?? 0);
$t = ['baslik' => '', 'aciklama' => '', 'yapilis' => '', 'porsiyon' => 2, 'sure' => 30];
$secili = []; $yeni = ['ad' => '', 'kcal' => '', 'gram' => ''];

if ($id) {
    $s = $pdo->prepare('SELECT * FROM tarifler WHERE id = ?'); $s->execute([$id]);
    $t = $s->fetch();
    if (!$t) { http_response_code(404); exit('Tarif bulunamadı.'); }
    if ($t['kullanici_id'] != $_SESSION['uid'] && !admin_mi()) { http_response_code(403); exit('Bu tarifi düzenleme yetkiniz yok.'); }
    $s = $pdo->prepare('SELECT malzeme_id, gram FROM tarif_malzemeler WHERE tarif_id = ?'); $s->execute([$id]);
    foreach ($s as $r) $secili[(int)$r['malzeme_id']] = (float)$r['gram'];
}

$hata = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_kontrol();
    $t['baslik']   = trim($_POST['baslik'] ?? '');
    $t['aciklama'] = trim($_POST['aciklama'] ?? '');
    $t['yapilis']  = trim($_POST['yapilis'] ?? '');
    $t['porsiyon'] = (int)($_POST['porsiyon'] ?? 0);
    $t['sure']     = (int)($_POST['sure'] ?? 0);
    if (mb_strlen($t['baslik']) < 3 || mb_strlen($t['baslik']) > 120) $hata[] = 'Başlık 3-120 karakter olmalı.';
    if (mb_strlen($t['aciklama']) > 255) $hata[] = 'Açıklama en fazla 255 karakter olabilir.';
    if (mb_strlen($t['yapilis']) < 10) $hata[] = 'Yapılış en az 10 karakter olmalı.';
    if ($t['porsiyon'] < 1 || $t['porsiyon'] > 50) $hata[] = 'Porsiyon 1-50 arasında olmalı.';
    if ($t['sure'] < 1 || $t['sure'] > 1440) $hata[] = 'Süre 1-1440 dakika arasında olmalı.';

    $secili = [];
    foreach ((array)($_POST['mal'] ?? []) as $mid => $_) {
        $g = (float)str_replace(',', '.', $_POST['gram'][$mid] ?? '0');
        if ($g <= 0 || $g > 5000) { $hata[] = 'Seçili malzemelerin miktarı 0-5000 g arasında olmalı.'; break; }
        $secili[(int)$mid] = $g;
    }
    $yeni = ['ad' => trim($_POST['yeni_ad'] ?? ''), 'kcal' => trim($_POST['yeni_kcal'] ?? ''), 'gram' => trim($_POST['yeni_gram'] ?? '')];
    $yeniVar = $yeni['ad'] !== '';
    if ($yeniVar) {
        $kc = (float)str_replace(',', '.', $yeni['kcal']); $gr = (float)str_replace(',', '.', $yeni['gram']);
        if (mb_strlen($yeni['ad']) > 60 || $yeni['kcal'] === '' || $kc < 0 || $kc > 900 || $gr <= 0 || $gr > 5000)
            $hata[] = 'Yeni malzeme için ad (en çok 60 karakter), 100 g kalorisi (0-900) ve miktar (g) girin.';
    }
    if (!$secili && !$yeniVar) $hata[] = 'En az bir malzeme seçin.';

    if (!$hata) {
        $pdo->beginTransaction();
        try {
            if ($id) {
                $pdo->prepare('UPDATE tarifler SET baslik=?, aciklama=?, yapilis=?, porsiyon=?, sure=? WHERE id=?')
                    ->execute([$t['baslik'], $t['aciklama'], $t['yapilis'], $t['porsiyon'], $t['sure'], $id]);
                $pdo->prepare('DELETE FROM tarif_malzemeler WHERE tarif_id = ?')->execute([$id]);
            } else {
                $pdo->prepare('INSERT INTO tarifler (kullanici_id, baslik, aciklama, yapilis, porsiyon, sure) VALUES (?,?,?,?,?,?)')
                    ->execute([$_SESSION['uid'], $t['baslik'], $t['aciklama'], $t['yapilis'], $t['porsiyon'], $t['sure']]);
                $id = (int)$pdo->lastInsertId();
            }
            if ($yeniVar) {
                $pdo->prepare('INSERT INTO malzemeler (ad, kalori_100g) VALUES (?, ?) ON DUPLICATE KEY UPDATE id = LAST_INSERT_ID(id)')
                    ->execute([$yeni['ad'], $kc]);
                $secili[(int)$pdo->lastInsertId()] = $gr;
            }
            $ek = $pdo->prepare('INSERT INTO tarif_malzemeler (tarif_id, malzeme_id, gram) VALUES (?,?,?)');
            foreach ($secili as $mid => $g) $ek->execute([$id, $mid, $g]);
            $pdo->commit();
            flash('Tarif kaydedildi.');
            yonlendir('tarif.php?id=' . $id);
        } catch (PDOException $ex) {
            $pdo->rollBack();
            $hata[] = 'Kayıt sırasında bir hata oluştu. Seçtiğiniz malzemeleri kontrol edip tekrar deneyin.';
        }
    }
}
$malzemeler = $pdo->query('SELECT id, ad, kalori_100g FROM malzemeler ORDER BY ad')->fetchAll();
$baslik = $id ? 'Tarifi düzenle' : 'Tarif ekle'; include __DIR__ . '/includes/header.php';
?>
<h1><?= e($baslik) ?></h1>
<?php if ($hata): ?><div class="hata"><?php foreach ($hata as $h): ?><p><?= e($h) ?></p><?php endforeach; ?></div><?php endif; ?>
<form method="post" class="kutu"><?= csrf_alan() ?>
  <label>Başlık</label><input type="text" name="baslik" value="<?= e($t['baslik']) ?>" maxlength="120" required>
  <label>Kısa açıklama</label><input type="text" name="aciklama" value="<?= e($t['aciklama']) ?>" maxlength="255">
  <div class="satir">
    <div><label>Porsiyon</label><input type="number" name="porsiyon" min="1" max="50" value="<?= (int)$t['porsiyon'] ?>" required></div>
    <div><label>Süre (dk)</label><input type="number" name="sure" min="1" max="1440" value="<?= (int)$t['sure'] ?>" required></div>
  </div>
  <label>Malzemeler (seçin ve gram girin)</label>
  <table>
  <?php foreach ($malzemeler as $m): $mid = (int)$m['id']; ?>
    <tr><td><label style="font-weight:400;margin:0"><input type="checkbox" name="mal[<?= $mid ?>]" value="1" <?= isset($secili[$mid]) ? 'checked' : '' ?>> <?= e($m['ad']) ?> <small>(<?= e($m['kalori_100g']) ?> kcal/100 g)</small></label></td>
        <td><input type="number" step="0.1" min="0" name="gram[<?= $mid ?>]" value="<?= isset($secili[$mid]) ? e($secili[$mid]) : '' ?>" placeholder="g"></td></tr>
  <?php endforeach; ?>
  </table>
  <label>Listede yoksa yeni malzeme ekle</label>
  <div class="satir">
    <input type="text" name="yeni_ad" value="<?= e($yeni['ad']) ?>" placeholder="Malzeme adı" style="flex:2">
    <input type="number" step="0.1" name="yeni_kcal" value="<?= e($yeni['kcal']) ?>" placeholder="kcal / 100 g" style="width:130px">
    <input type="number" step="0.1" name="yeni_gram" value="<?= e($yeni['gram']) ?>" placeholder="Miktar (g)" style="width:130px">
  </div>
  <label>Yapılışı</label><textarea name="yapilis" required><?= e($t['yapilis']) ?></textarea>
  <p><button>Kaydet</button> <a class="dugme ikincil" href="<?= $id ? 'tarif.php?id=' . $id : 'index.php' ?>">Vazgeç</a></p>
</form>
<?php include __DIR__ . '/includes/footer.php';
