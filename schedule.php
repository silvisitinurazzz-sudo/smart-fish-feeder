<?php
require 'config.php'; require 'functions.php';
$page='schedule'; $error='';
if(isset($_GET['toggle'])) { $id=(int)$_GET['toggle']; $q=$pdo->prepare("UPDATE feeding_schedules SET is_active=1-is_active WHERE id=?");$q->execute([$id]);redirect('schedule.php'); }
if(isset($_GET['delete'])) { $id=(int)$_GET['delete'];$q=$pdo->prepare("DELETE FROM feeding_schedules WHERE id=?");$q->execute([$id]);redirect('schedule.php'); }
if($_SERVER['REQUEST_METHOD']==='POST') {
  $label=trim($_POST['label']??'');$time=$_POST['feeding_time']??'';$amount=(int)($_POST['amount_gram']??0);
  if($label==='' || !$time || $amount<1) $error='Lengkapi nama jadwal, waktu, dan jumlah pakan.';
  else {$q=$pdo->prepare("INSERT INTO feeding_schedules(label,feeding_time,amount_gram,is_active) VALUES(?,?,?,1)");$q->execute([$label,$time,$amount]);redirect('schedule.php');}
}
$rows=$pdo->query("SELECT * FROM feeding_schedules ORDER BY feeding_time")->fetchAll();require 'header.php';
?>
<section class="card"><h3>Tambah Jadwal Pakan</h3><?php if($error): ?><div class="alert error"><?=e($error)?></div><?php endif; ?>
<form method="post" class="form-grid"><label>Nama jadwal<input name="label" required placeholder="Contoh: Pakan pagi"></label><label>Waktu<input type="time" name="feeding_time" required></label><label>Jumlah pakan (gram)<input type="number" min="1" name="amount_gram" value="10" required></label><button class="btn" type="submit">＋ Tambah Jadwal</button></form></section>
<section class="card"><h3>Daftar Jadwal</h3><div class="table-wrap"><table><thead><tr><th>Waktu</th><th>Nama</th><th>Jumlah</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
<?php foreach($rows as $r): ?><tr><td><strong><?=e(substr($r['feeding_time'],0,5))?></strong></td><td><?=e($r['label'])?></td><td><?=e($r['amount_gram'])?> gram</td><td><span class="pill <?=$r['is_active']?'green':'gray'?>"><?=$r['is_active']?'Aktif':'Nonaktif'?></span></td><td><a class="action" href="?toggle=<?=$r['id']?>"><?=$r['is_active']?'Nonaktifkan':'Aktifkan'?></a> <a class="action danger" href="?delete=<?=$r['id']?>" onclick="return confirm('Hapus jadwal ini?')">Hapus</a></td></tr><?php endforeach; ?>
<?php if(!$rows): ?><tr><td colspan="5" class="empty">Belum ada jadwal. Tambahkan jadwal di atas.</td></tr><?php endif; ?>
</tbody></table></div></section>
<?php require 'footer.php'; ?>
