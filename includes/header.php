<?php $baslik = $baslik ?? 'Tarif Sitesi'; ?>
<!DOCTYPE html>
<html lang="tr"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($baslik) ?> – Tarif Sitesi</title>
<link rel="stylesheet" href="assets/style.css">
</head><body>
<header class="ust"><div class="kap">
  <a class="logo" href="index.php">Tarif Sitesi</a>
  <nav>
    <a href="index.php">Tarifler</a>
    <?php if (giris_yapti()): ?>
      <a href="tarif_form.php">Tarif ekle</a>
      <a href="tariflerim.php">Tariflerim</a>
      <a href="favoriler.php">Favorilerim</a>
      <?php if (admin_mi()): ?><a href="admin.php">Kullanıcılar</a><a href="malzemeler.php">Malzemeler</a><?php endif; ?>
      <a href="cikis.php">Çıkış (<?= e($_SESSION['ad']) ?>)</a>
    <?php else: ?>
      <a href="giris.php">Giriş</a><a href="kayit.php">Kayıt ol</a>
    <?php endif; ?>
  </nav>
</div></header>
<main class="kap">
<?php if ($m = flash()): ?><p class="bilgi"><?= e($m) ?></p><?php endif; ?>
