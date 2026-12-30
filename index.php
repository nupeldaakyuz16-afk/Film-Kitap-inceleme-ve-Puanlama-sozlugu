<?php require 'config.php';
$ara = is_string($_GET['ara'] ?? null) ? $_GET['ara'] : '';
$tur = in_array($_GET['tur'] ?? '', ['film','kitap'], true) ? $_GET['tur'] : '';
$rows = q("SELECT i.*, ROUND(AVG(r.puan),1) ort, COUNT(r.id) adet FROM icerikler i
  LEFT JOIN incelemeler r ON r.icerik_id=i.id
  WHERE i.baslik LIKE ? AND (?='' OR i.tur=?) GROUP BY i.id ORDER BY i.baslik", ["%$ara%", $tur, $tur])->fetchAll();
ust('Başlıklar'); ?>
<form><input name="ara" value="<?= e($ara) ?>" placeholder="Başlık ara">
<select name="tur"><option value="">Tümü</option>
<?php foreach (['film','kitap'] as $t): ?><option <?= $t===$tur?'selected':'' ?>><?= $t ?></option><?php endforeach ?>
</select><button>Filtrele</button></form>
<?php foreach ($rows as $i): ?>
<article><h2><a href="icerik.php?id=<?= (int)$i['id'] ?>"><?= e($i['baslik']) ?></a></h2>
<small><?= e($i['tur']) ?>, <?= e($i['yapimci']) ?>, <?= e($i['yil']) ?> |
<?= $i['adet'] ? '★ '.e($i['ort']).' / 5 ('.(int)$i['adet'].' inceleme)' : 'henüz puan yok' ?></small></article>
<?php endforeach; if (!$rows) echo '<p>Sonuç bulunamadı.</p>'; alt();
