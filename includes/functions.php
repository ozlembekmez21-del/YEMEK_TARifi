<?php
// Oturum: giriş yapan kullanıcının kimliği ve rolü $_SESSION içinde tutulur
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}
require_once __DIR__ . '/../config/db.php';

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function giris_yapti() { return isset($_SESSION['uid']); }
function admin_mi() { return ($_SESSION['rol'] ?? '') === 'admin'; }
function giris_zorunlu() { if (!giris_yapti()) { header('Location: giris.php'); exit; } }
function admin_zorunlu() { giris_zorunlu(); if (!admin_mi()) { http_response_code(403); exit('Bu sayfaya yalnızca yöneticiler erişebilir.'); } }
function csrf() { if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16)); return $_SESSION['csrf']; }
function csrf_alan() { return '<input type="hidden" name="csrf" value="' . csrf() . '">'; }
function csrf_kontrol() { if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) { http_response_code(400); exit('Geçersiz istek.'); } }
function flash($m = null) {
    if ($m !== null) { $_SESSION['flash'] = $m; return null; }
    $f = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $f;
}
function yonlendir($url) { header('Location: ' . $url); exit; }
