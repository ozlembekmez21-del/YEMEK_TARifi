<?php
require __DIR__ . '/includes/functions.php';
$hata = ''; $email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_kontrol();
    $email = trim($_POST['email'] ?? '');
    $s = $pdo->prepare('SELECT id, kullanici_adi, sifre, rol FROM kullanicilar WHERE email = ?');
    $s->execute([$email]);
    $k = $s->fetch();
    if ($k && password_verify($_POST['sifre'] ?? '', $k['sifre'])) {
        session_regenerate_id(true);
        $_SESSION['uid'] = (int)$k['id']; $_SESSION['ad'] = $k['kullanici_adi']; $_SESSION['rol'] = $k['rol'];
        flash('Hoş geldiniz, ' . $k['kullanici_adi'] . '.');
        yonlendir('index.php');
    }
    $hata = 'E-posta veya şifre hatalı.';
}
$baslik = 'Giriş'; include __DIR__ . '/includes/header.php';
?>
<h1>Giriş yap</h1>
<?php if ($hata): ?><div class="hata"><p><?= e($hata) ?></p></div><?php endif; ?>
<form method="post" class="kutu"><?= csrf_alan() ?>
  <label>E-posta</label><input type="email" name="email" value="<?= e($email) ?>" required>
  <label>Şifre</label><input type="password" name="sifre" required>
  <p><button>Giriş yap</button></p>
</form>
<p class="kutu"><small>Deneme hesapları — yönetici: <code>admin@tarif.local</code> / <code>Admin123!</code> · kullanıcı: <code>kullanici@tarif.local</code> / <code>Kullanici123!</code></small></p>
<?php include __DIR__ . '/includes/footer.php';
