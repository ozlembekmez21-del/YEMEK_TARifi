<?php
require __DIR__ . '/includes/functions.php';
admin_zorunlu();
$hata = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_kontrol();
    $islem = $_POST['islem'] ?? ''; $mid = (int)($_POST['mid'] ?? 0);
    $ad = trim($_POST['ad'] ?? ''); $kc = $_POST['kcal'] ?? '';
    try {
        if ($islem === 'sil') {
            $pdo->prepare('DELETE FROM malzemeler WHERE id = ?')->execute([$mid]); flash('Malzeme silindi.');
        } else {
            if ($ad === '' || mb_strlen($ad) > 60 || !is_numeric($kc) || $kc < 0 || $kc > 900) throw new InvalidArgumentException('Ad (en çok 60 karakter) ve kalori (0-900) geçerli olmalı.');
            if ($islem === 'guncelle') $pdo->prepare('UPDATE malzemeler SET ad = ?, kalori_100g = ? WHERE id = ?')->execute([$ad, $kc, $mid]);
            else $pdo->prepare('INSERT INTO malzemeler (ad, kalori_100g) VALUES (?, ?)')->execute([$ad, $kc]);
            flash('Malzeme kaydedildi.');
        }
        yonlendir('malzemeler.php');
    } catch (InvalidArgumentException $ex) { $hata[] = $ex->getMessage();
    } catch (PDOException $ex) { $hata[] = 'İşlem yapılamadı: aynı adlı malzeme var veya malzeme bir tarifte kullanılıyor.'; }
}
$liste = $pdo->query('SELECT m.*, (SELECT COUNT(*) FROM tarif_malzemeler WHERE malzeme_id = m.id) AS kullanim FROM malzemeler m ORDER BY ad')->fetchAll();
$baslik = 'Malzemeler'; include __DIR__ . '/includes/header.php';
?>
<h1>Malzeme yönetimi</h1>
<?php if ($hata): ?><div class="hata"><?php foreach ($hata as $h): ?><p><?= e($h) ?></p><?php endforeach; ?></div><?php endif; ?>
<form method="post" class="kutu satir"><?= csrf_alan() ?><input type="hidden" name="islem" value="ekle">
  <input type="text" name="ad" placeholder="Malzeme adı" required style="flex:2"><input type="number" step="0.1" name="kcal" placeholder="kcal / 100 g" required style="width:140px"><button>Ekle</button></form>
<table><tr><th>Malzeme</th><th>kcal / 100 g</th><th>Kullanım</th><th></th></tr>
<?php foreach ($liste as $m): $f = 'f' . (int)$m['id']; ?>
<tr>
<td><form method="post" id="<?= $f ?>"><?= csrf_alan() ?><input type="hidden" name="mid" value="<?= (int)$m['id'] ?>"></form>
<input type="text" name="ad" form="<?= $f ?>" value="<?= e($m['ad']) ?>"></td>
<td><input type="number" step="0.1" name="kcal" form="<?= $f ?>" value="<?= e($m['kalori_100g']) ?>" style="width:110px"></td>
<td><?= (int)$m['kullanim'] ?> tarif</td>
<td class="satir"><button form="<?= $f ?>" name="islem" value="guncelle" class="ikincil">Güncelle</button>
<button form="<?= $f ?>" name="islem" value="sil" class="tehlike" onclick="return confirm('Silinsin mi?')">Sil</button></td></tr>
<?php endforeach; ?></table>
<?php include __DIR__ . '/includes/footer.php';
