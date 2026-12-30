<?php require 'config.php';
$hata = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = q('SELECT * FROM kullanicilar WHERE kullanici_adi=?', [post('ad')])->fetch();
    $sifre = is_string($_POST['sifre'] ?? null) ? $_POST['sifre'] : '';
    if ($u && password_verify($sifre, $u['sifre'])) {
        session_regenerate_id(true);
        $_SESSION['uid'] = $u['id']; $_SESSION['ad'] = $u['kullanici_adi']; $_SESSION['rol'] = $u['rol'];
        git('index.php');
    }
    $hata = 'Kullanıcı adı veya şifre hatalı.';
}
ust('Giriş'); ?>
<p class="hata"><?= e($hata) ?></p>
<form method="post"><?= csrf() ?>
<input name="ad" placeholder="Kullanıcı adı" required>
<input type="password" name="sifre" placeholder="Şifre" required>
<button>Giriş yap</button></form>
<?php alt();
