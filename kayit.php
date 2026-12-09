<?php
require __DIR__ . '/includes/functions.php';
$hata = []; $ad = ''; $email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_kontrol();
    $ad = trim($_POST['kullanici_adi'] ?? ''); $email = trim($_POST['email'] ?? '');
    $sifre = $_POST['sifre'] ?? ''; $sifre2 = $_POST['sifre2'] ?? '';
    if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $ad)) $hata[] = 'Kullanıcı adı 3-30 karakter olmalı (harf, rakam, alt çizgi).';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 120) $hata[] = 'Geçerli bir e-posta girin.';
    if (strlen($sifre) < 6) $hata[] = 'Şifre en az 6 karakter olmalı.';
    if ($sifre !== $sifre2) $hata[] = 'Şifreler eşleşmiyor.';
    if (!$hata) {
        $s = $pdo->prepare('SELECT 1 FROM kullanicilar WHERE kullanici_adi = ? OR email = ?');
        $s->execute([$ad, $email]);
        if ($s->fetch()) $hata[] = 'Bu kullanıcı adı veya e-posta zaten kayıtlı.';
    }
    if (!$hata) {
        $pdo->prepare('INSERT INTO kullanicilar (kullanici_adi, email, sifre, rol) VALUES (?, ?, ?, "kullanici")')
            ->execute([$ad, $email, password_hash($sifre, PASSWORD_DEFAULT)]);
        flash('Kayıt tamamlandı. Giriş yapabilirsiniz.');
        yonlendir('giris.php');
    }
}
$baslik = 'Kayıt ol'; include __DIR__ . '/includes/header.php';
?>
<h1>Kayıt ol</h1>
<?php if ($hata): ?><div class="hata"><?php foreach ($hata as $h): ?><p><?= e($h) ?></p><?php endforeach; ?></div><?php endif; ?>
<form method="post" class="kutu"><?= csrf_alan() ?>
  <label>Kullanıcı adı</label><input type="text" name="kullanici_adi" value="<?= e($ad) ?>" required>
  <label>E-posta</label><input type="email" name="email" value="<?= e($email) ?>" required>
  <label>Şifre</label><input type="password" name="sifre" required>
  <label>Şifre (tekrar)</label><input type="password" name="sifre2" required>
  <p><button>Kayıt ol</button></p>
</form>
<?php include __DIR__ . '/includes/footer.php';
