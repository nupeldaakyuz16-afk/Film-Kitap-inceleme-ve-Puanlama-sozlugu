<?php
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();
$db = new PDO('mysql:host=localhost;dbname=sozluk;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
]);
function q($sql, $p = []) { global $db; $s = $db->prepare($sql); $s->execute($p); return $s; }
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function git($url) { header("Location: $url"); exit; }
function post($k) { return is_string($_POST[$k] ?? null) ? trim($_POST[$k]) : ''; }
function girisGerekli() { if (empty($_SESSION['uid'])) git('login.php'); }
function admin() { return ($_SESSION['rol'] ?? '') === 'admin'; }
function csrf() {
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['csrf'] ?? '', post('csrf'))) {
    http_response_code(403); exit('Geçersiz istek. Sayfayı yenileyip tekrar deneyin.');
}
function spoiler($metin) {
    // Önce kaçışla, sonra yalnızca spoiler etiketini HTML'e çevir
    return nl2br(preg_replace('~\[spoiler\](.*?)\[/spoiler\]~su',
        '<details><summary>Spoiler, görmek için tıkla</summary>$1</details>', e($metin)));
}
function ust($baslik) { ?>
<!doctype html><html lang="tr"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($baslik) ?></title><link rel="stylesheet" href="style.css"></head><body>
<nav><a href="index.php"><b>Film ve Kitap Sözlüğü</b></a>
<?php if (!empty($_SESSION['uid'])): ?>
  <a href="liste.php">Listem</a>
  <?php if (admin()): ?><a href="admin.php">Yönetim</a><?php endif ?>
  <form method="post" action="logout.php"><?= csrf() ?><button>Çıkış (<?= e($_SESSION['ad']) ?>)</button></form>
<?php else: ?><a href="login.php">Giriş</a> <a href="register.php">Kayıt ol</a><?php endif ?>
</nav><main><h1><?= e($baslik) ?></h1>
<?php }
function alt() { echo '</main></body></html>'; }
