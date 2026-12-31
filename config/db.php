<?php
// Veritabanı Tasarımı (PDO): bağlantı PDO ile kurulur, sorgular prepared statement kullanır.
// Kendi ortamınıza göre kullanıcı adı / şifreyi düzenleyin.
$dsn  = 'mysql:host=localhost;dbname=tarif_sitesi;charset=utf8mb4';
$user = 'root';
$pass = '';
try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    exit('Veritabanına bağlanılamadı.');
}
