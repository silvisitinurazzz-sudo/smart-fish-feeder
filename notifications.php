<?php
require 'config.php'; require 'functions.php'; $page='notifications';
if(isset($_GET['read'])) {$q=$pdo->prepare("UPDATE notifications SET is_read=1 WHERE id=?");$q->execute([(int)$_GET['read']]);redirect('notifications.php');}
if(isset($_GET['readall'])) {$pdo->exec("UPDATE notifications SET is_read=1");redirect('notifications.php');}
$rows=$pdo->query("SELECT * FROM notifications ORDER BY created_at DESC LIMIT 100")->fetchAll();require 'header.php';
?>
<section class="card"><div class="section-heading"><div><h3>Informasi dan Pemberitahuan</h3><p class="muted">Informasi seputar sistem Smart Fish Feeder.</p></div><a class="btn small" href="?readall=1">Tandai semua dibaca</a></div>
<?php foreach($rows as $r): ?><div class="notification <?= $r['is_read']?'read':'' ?>"><div class="notif-icon">♧</div><div class="notif-content"><strong><?=e($r['title'])?></strong><p><?=e($r['message'])?></p><small><?=e(date('d/m/Y H:i',strtotime($r['created_at'])))?></small></div><?php if(!$r['is_read']): ?><a class="action" href="?read=<?=$r['id']?>">Tandai dibaca</a><?php endif; ?></div><?php endforeach; ?>
<?php if(!$rows): ?><p class="empty">Belum ada notifikasi.</p><?php endif; ?></section>
<?php require 'footer.php'; ?>
