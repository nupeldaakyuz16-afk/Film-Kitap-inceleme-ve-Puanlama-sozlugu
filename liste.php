<?php require 'config.php';
girisGerekli();
$uid = $_SESSION['uid'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $iid = (int)post('iid');
    if (post('islem') === 'sil') q('DELETE FROM liste WHERE kullanici_id=? AND icerik_id=?', [$uid,$iid]);
    else q("UPDATE liste SET durum=IF(durum='planlandi','tamamlandi','planlandi') WHERE kullanici_id=? AND icerik_id=?", [$uid,$iid]);
    git('liste.php');
}
ust('İzleme / okuma listem');
foreach (q('SELECT l.*, i.baslik, i.tur FROM liste l JOIN icerikler i ON i.id=l.icerik_id WHERE kullanici_id=? ORDER BY durum, baslik', [$uid]) as $l): ?>
<article><a href="icerik.php?id=<?= (int)$l['icerik_id'] ?>"><?= e($l['baslik']) ?></a>
<small>(<?= e($l['tur']) ?>, <?= $l['durum']==='planlandi' ? 'sırada' : 'tamamlandı' ?>)</small>
<form method="post"><?= csrf() ?><input type="hidden" name="iid" value="<?= (int)$l['icerik_id'] ?>">
<button name="islem" value="durum">Durumu değiştir</button><button name="islem" value="sil">Listeden çıkar</button></form></article>
<?php endforeach; alt();
