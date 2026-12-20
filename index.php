<?php
require 'config.php'; require 'functions.php';
$page = 'dashboard';
$totalStock = (float)$pdo->query("SELECT COALESCE(SUM(quantity_kg),0) FROM feed_stock")->fetchColumn();
$todayCount = (int)$pdo->query("SELECT COUNT(*) FROM feeding_history WHERE DATE(fed_at)=CURDATE() AND status='Berhasil'")->fetchColumn();
$next = $pdo->query("SELECT feeding_time, label FROM feeding_schedules WHERE is_active=1 AND feeding_time >= CURTIME() ORDER BY feeding_time LIMIT 1")->fetch();
$recent = $pdo->query("SELECT fed_at, amount_gram, status FROM feeding_history ORDER BY fed_at DESC LIMIT 5")->fetchAll();
$stockPercent = min(100, max(0, (int)round(($totalStock / 10) * 100)));
require 'header.php';
?>
<section class="welcome">
  <div><span class="pill light">● Sistem siap dipantau</span><h2>Selamat Datang!</h2><p>Kelola pemberian pakan ikan melalui satu aplikasi Smart Fish Feeder.</p></div>
  <div class="fish-art">🐟</div>
</section>
<section class="grid three">
  <article class="card metric"><div class="card-label">Persediaan Pakan</div><div class="metric-value"><?= number_format($totalStock,2) ?> <small>kg</small></div><div class="muted">Total stok yang tercatat</div><div class="progress"><span style="width:<?= $stockPercent ?>%"></span></div></article>
  <article class="card metric"><div class="card-label">Pemberian Hari Ini</div><div class="metric-value"><?= $todayCount ?> <small>kali</small></div><div class="muted">Catatan berstatus berhasil</div></article>
  <article class="card metric"><div class="card-label">Jadwal Berikutnya</div><div class="metric-value"><?= $next ? e(substr($next['feeding_time'],0,5)) : '--:--' ?></div><div class="muted"><?= $next ? e($next['label']) : 'Tidak ada jadwal aktif berikutnya' ?></div></article>
</section>
<section class="grid two">
  <article class="card">
    <div class="section-heading"><div><h3>Jadwal Pakan Otomatis</h3><p class="muted">Jadwal aktif yang tersimpan</p></div><a class="text-link" href="schedule.php">Kelola jadwal →</a></div>
    <?php $schedules=$pdo->query("SELECT * FROM feeding_schedules ORDER BY feeding_time")->fetchAll(); ?>
    <?php if (!$schedules): ?><p class="empty">Belum ada jadwal pakan.</p><?php else: foreach($schedules as $s): ?>
      <div class="list-row"><div><strong><?= e(substr($s['feeding_time'],0,5)) ?></strong><span><?= e($s['label']) ?></span></div><span class="pill <?= $s['is_active']?'green':'gray' ?>"><?= $s['is_active']?'Aktif':'Nonaktif' ?></span></div>
    <?php endforeach; endif; ?>
  </article>
  <article class="card">
    <div class="section-heading"><div><h3>Riwayat Terbaru</h3><p class="muted">Lima catatan terakhir</p></div><a class="text-link" href="history.php">Lihat semua →</a></div>
    <?php if (!$recent): ?><p class="empty">Belum ada riwayat pemberian pakan.</p><?php else: foreach($recent as $r): ?>
      <div class="list-row"><div><strong><?= e(date('d/m/Y H:i',strtotime($r['fed_at']))) ?></strong><span><?= e($r['amount_gram']) ?> gram</span></div><span class="pill <?= $r['status']==='Berhasil'?'green':'red' ?>"><?= e($r['status']) ?></span></div>
    <?php endforeach; endif; ?>
  </article>
</section>
<section class="card note"><strong>Catatan integrasi perangkat</strong><p>Website lokal ini sudah menyiapkan halaman dan database. Tombol/otomatisasi pemberian pakan belum menggerakkan ESP32. Integrasi perangkat perlu disesuaikan dengan program ESP32 dan metode komunikasi yang digunakan kelompok.</p></section>
<?php require 'footer.php'; ?>
