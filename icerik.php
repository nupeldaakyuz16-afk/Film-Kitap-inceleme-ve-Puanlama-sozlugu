<?php require 'config.php';
$id = (int)($_GET['id'] ?? 0);
$i = q('SELECT * FROM icerikler WHERE id=?', [$id])->fetch();
if (!$i) { http_response_code(404); exit('Başlık bulunamadı.'); }
$hata = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    girisGerekli();
    $is = post('islem'); $uid = $_SESSION['uid'];
    if ($is === 'kaydet') {
        $puan = (int)post('puan'); $yorum = post('yorum');
        if ($puan < 1 || $puan > 5 || mb_strlen($yorum) < 3 || mb_strlen($yorum) > 5000) $hata = 'Puan 1-5, yorum 3-5000 karakter olmalı.';
        else q('INSERT INTO incelemeler (kullanici_id,icerik_id,puan,yorum) VALUES (?,?,?,?)
                ON DUPLICATE KEY UPDATE puan=?, yorum=?', [$uid,$id,$puan,$yorum,$puan,$yorum]);
    } elseif ($is === 'sil') {
        // Kullanıcı yalnızca kendi incelemesini, admin hepsini silebilir
        q('DELETE FROM incelemeler WHERE id=? AND icerik_id=? AND (kullanici_id=? OR ?=1)', [(int)post('rid'),$id,$uid,(int)admin()]);
    } elseif ($is === 'liste') {
        q('INSERT IGNORE INTO liste (kullanici_id,icerik_id) VALUES (?,?)', [$uid,$id]);
    }
    if (!$hata) git("icerik.php?id=$id");
}
$uid = $_SESSION['uid'] ?? 0;
$benim = q('SELECT * FROM incelemeler WHERE icerik_id=? AND kullanici_id=?', [$id,$uid])->fetch();
ust($i['baslik']); ?>
<small><?= e($i['tur']) ?>, <?= e($i['yapimci']) ?>, <?= e($i['yil']) ?></small>
<p class="hata"><?= e($hata) ?></p>
<?php if ($uid): ?>
<form method="post"><?= csrf() ?><button name="islem" value="liste">İzleme / okuma listeme ekle</button></form>
<form method="post"><?= csrf() ?>
<select name="puan" required><option value="">Puan</option>
<?php for ($p=5;$p>=1;$p--): ?><option value="<?= $p ?>" <?= ($benim['puan']??0)==$p?'selected':'' ?>><?= str_repeat('★',$p) ?></option><?php endfor ?>
</select>
<textarea name="yorum" required placeholder="Yorumun. Gizlemek için: [spoiler]metin[/spoiler]"><?= e($benim['yorum'] ?? '') ?></textarea>
<button name="islem" value="kaydet"><?= $benim ? 'İncelememi güncelle' : 'İncelememi kaydet' ?></button></form>
<?php else: ?><p><a href="login.php">İnceleme yazmak için giriş yapın.</a></p><?php endif;
foreach (q('SELECT r.*, k.kullanici_adi FROM incelemeler r JOIN kullanicilar k ON k.id=r.kullanici_id WHERE icerik_id=? ORDER BY tarih DESC', [$id]) as $r): ?>
<article><b><?= e($r['kullanici_adi']) ?></b> <span class="yildiz"><?= str_repeat('★',$r['puan']).str_repeat('☆',5-$r['puan']) ?></span>
<div><?= spoiler($r['yorum']) ?></div>
<?php if ($r['kullanici_id']==$uid || admin()): ?>
<form method="post" onsubmit="return confirm('Silinsin mi?')"><?= csrf() ?><input type="hidden" name="rid" value="<?= (int)$r['id'] ?>"><button name="islem" value="sil">Sil</button></form>
<?php endif ?></article>
<?php endforeach; alt();
