<?php
require 'config.php'; require 'functions.php'; $page='history';
$rows=$pdo->query("SELECT * FROM feeding_history ORDER BY fed_at DESC LIMIT 200")->fetchAll();require 'header.php';
?>
<section class="card"><div class="section-heading"><div><h3>Riwayat Pemberian Pakan</h3><p class="muted">Catatan pemberian pakan yang tersimpan pada database.</p></div></div><div class="table-wrap"><table><thead><tr><th>Tanggal & Waktu</th><th>Jumlah</th><th>Sumber</th><th>Status</th></tr></thead><tbody>
<?php foreach($rows as $r): ?><tr><td><?=e(date('d/m/Y H:i:s',strtotime($r['fed_at'])))?></td><td><?=e($r['amount_gram'])?> gram</td><td><?=e($r['source'])?></td><td><span class="pill <?=$r['status']==='Berhasil'?'green':'red'?>"><?=e($r['status'])?></span></td></tr><?php endforeach; ?>
<?php if(!$rows): ?><tr><td colspan="4" class="empty">Belum ada riwayat pemberian pakan. Riwayat akan terisi setelah data dimasukkan oleh perangkat atau proses aplikasi.</td></tr><?php endif; ?>
</tbody></table></div></section>
<?php require 'footer.php'; ?>
