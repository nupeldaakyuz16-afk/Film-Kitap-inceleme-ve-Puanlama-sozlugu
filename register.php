<?php require 'config.php';
$hata = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ad = post('ad'); $sifre = $_POST['sifre'] ?? '';
    if (!preg_match('/^[\p{L}0-9_]{3,30}$/u', $ad)) $hata = 'Kullanıcı adı 3-30 karakter olmalı (harf, rakam, _).';
    elseif (!is_string($sifre) || strlen($sifre) < 8 || strlen($sifre) > 72) $hata = 'Şifre 8-72 karakter olmalı.';
    elseif (q('SELECT 1 FROM kullanicilar WHERE kullanici_adi=?', [$ad])->fetch()) $hata = 'Bu kullanıcı adı alınmış.';
    else {
        q('INSERT INTO kullanicilar (kullanici_adi,sifre) VALUES (?,?)', [$ad, password_hash($sifre, PASSWORD_DEFAULT)]);
        git('login.php');
    }
}
ust('Kayıt ol'); ?>
<p class="hata"><?= e($hata) ?></p>
<form method="post"><?= csrf() ?>
<input name="ad" placeholder="Kullanıcı adı" required maxlength="30">
<input type="password" name="sifre" placeholder="Şifre (en az 8)" required minlength="8">
<button>Kayıt ol</button></form>
<?php alt();
