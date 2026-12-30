<?php require 'config.php';
girisGerekli();
if (!admin()) { http_response_code(403); exit('Bu sayfa yalnızca yöneticiler içindir.'); }
$hata = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)post('id');
    if (post('islem') === 'sil') { q('DELETE FROM icerikler WHERE id=?', [$id]); git('admin.php'); }
    $v = [post('baslik'), post('tur'), post('yapimci'), (int)post('yil')];
    if ($v[0]==='' || mb_strlen($v[0])>150 || !in_array($v[1],['film','kitap'],true) || $v[2]==='' || mb_strlen($v[2])>100 || $v[3]<1000 || $v[3]>2100)
        $hata = 'Lütfen tüm alanları geçerli biçimde doldurun.';
    else {
        if ($id) q('UPDATE icerikler SET baslik=?,tur=?,yapimci=?,yil=? WHERE id=?', [...$v,$id]);
        else q('INSERT INTO icerikler (baslik,tur,yapimci,yil) VALUES (?,?,?,?)', $v);
        git('admin.php');
    }
}
$d = q('SELECT * FROM icerikler WHERE id=?', [(int)($_GET['duzenle'] ?? 0)])->fetch() ?: [];
ust('Başlık yönetimi'); ?>
<p class="hata"><?= e($hata) ?></p>
<form method="post" action="admin.php"><?= csrf() ?><input type="hidden" name="id" value="<?= (int)($d['id'] ?? 0) ?>">
<input name="baslik" placeholder="Başlık" required maxlength="150" value="<?= e($d['baslik'] ?? '') ?>">
<select name="tur"><option>film</option><option <?= ($d['tur']??'')==='kitap'?'selected':'' ?>>kitap</option></select>
<input name="yapimci" placeholder="Yönetmen / yazar" required maxlength="100" value="<?= e($d['yapimci'] ?? '') ?>">
<input type="number" name="yil" placeholder="Yıl" required min="1000" max="2100" value="<?= e($d['yil'] ?? '') ?>">
<button><?= $d ? 'Güncelle' : 'Ekle' ?></button></form>
<?php foreach (q('SELECT * FROM icerikler ORDER BY baslik') as $i): ?>
<article><?= e($i['baslik']) ?> <a href="?duzenle=<?= (int)$i['id'] ?>">Düzenle</a>
<form method="post" onsubmit="return confirm('Başlık ve incelemeleri silinsin mi?')"><?= csrf() ?><input type="hidden" name="id" value="<?= (int)$i['id'] ?>"><button name="islem" value="sil">Sil</button></form></article>
<?php endforeach; alt();
