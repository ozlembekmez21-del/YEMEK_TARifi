<?php
require __DIR__ . '/includes/functions.php';
admin_zorunlu();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_kontrol();
    $uid = (int)($_POST['uid'] ?? 0);
    if ($uid === (int)$_SESSION['uid']) { flash('Kendi hesabınız üzerinde işlem yapamazsınız.'); yonlendir('admin.php'); }
    if (($_POST['islem'] ?? '') === 'rol') {
        $rol = ($_POST['rol'] ?? '') === 'admin' ? 'admin' : 'kullanici';
        $pdo->prepare('UPDATE kullanicilar SET rol = ? WHERE id = ?')->execute([$rol, $uid]);
        flash('Rol güncellendi.');
    } elseif (($_POST['islem'] ?? '') === 'sil') {
        $pdo->prepare('DELETE FROM kullanicilar WHERE id = ?')->execute([$uid]);
        flash('Kullanıcı ve tarifleri silindi.');
    }
    yonlendir('admin.php');
}
$liste = $pdo->query('SELECT k.id, k.kullanici_adi, k.email, k.rol, COUNT(t.id) AS tarif_sayisi
    FROM kullanicilar k LEFT JOIN tarifler t ON t.kullanici_id = k.id GROUP BY k.id ORDER BY k.id')->fetchAll();
$baslik = 'Kullanıcılar'; include __DIR__ . '/includes/header.php';
?>
<h1>Kullanıcı yönetimi</h1>
<table><tr><th>Kullanıcı</th><th>E-posta</th><th>Tarif</th><th>Rol</th><th></th></tr>
<?php foreach ($liste as $k): ?>
<tr><td><?= e($k['kullanici_adi']) ?></td><td><?= e($k['email']) ?></td><td><?= (int)$k['tarif_sayisi'] ?></td>
<td><?php if ($k['id'] != $_SESSION['uid']): ?>
  <form method="post" class="satir"><?= csrf_alan() ?><input type="hidden" name="islem" value="rol"><input type="hidden" name="uid" value="<?= (int)$k['id'] ?>">
    <select name="rol" style="width:auto"><option value="kullanici" <?= $k['rol'] === 'kullanici' ? 'selected' : '' ?>>Kullanıcı</option><option value="admin" <?= $k['rol'] === 'admin' ? 'selected' : '' ?>>Admin</option></select>
    <button class="ikincil">Kaydet</button></form>
  <?php else: ?><?= e($k['rol']) ?> (siz)<?php endif; ?></td>
<td><?php if ($k['id'] != $_SESSION['uid']): ?>
  <form method="post" onsubmit="return confirm('Kullanıcı ve tüm tarifleri silinsin mi?')"><?= csrf_alan() ?><input type="hidden" name="islem" value="sil"><input type="hidden" name="uid" value="<?= (int)$k['id'] ?>"><button class="tehlike">Sil</button></form>
<?php endif; ?></td></tr>
<?php endforeach; ?></table>
<?php include __DIR__ . '/includes/footer.php';
