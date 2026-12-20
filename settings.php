<?php
require 'config.php'; require 'functions.php'; $page='settings'; $message='';
if($_SERVER['REQUEST_METHOD']==='POST') {
  $pond=trim($_POST['pond_name']??'Kolam Ikan');$device=trim($_POST['device_name']??'Smart Fish Feeder');$threshold=(float)($_POST['low_stock_threshold']??1);
  $pdo->prepare("INSERT INTO app_settings(setting_key,setting_value) VALUES('pond_name',?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)")->execute([$pond]);
  $pdo->prepare("INSERT INTO app_settings(setting_key,setting_value) VALUES('device_name',?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)")->execute([$device]);
  $pdo->prepare("INSERT INTO app_settings(setting_key,setting_value) VALUES('low_stock_threshold',?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)")->execute([$threshold]);
  $message='Pengaturan berhasil disimpan.';
}
$settings=$pdo->query("SELECT setting_key,setting_value FROM app_settings")->fetchAll(PDO::FETCH_KEY_PAIR);require 'header.php';
?>
<section class="card"><h3>Informasi Perangkat</h3><?php if($message): ?><div class="alert success"><?=e($message)?></div><?php endif; ?>
<form method="post" class="form-grid"><label>Nama kolam<input name="pond_name" value="<?=e($settings['pond_name']??'Kolam Ikan')?>"></label><label>Nama perangkat<input name="device_name" value="<?=e($settings['device_name']??'Smart Fish Feeder')?>"></label><label>Batas notifikasi stok rendah (kg)<input type="number" step="0.01" min="0" name="low_stock_threshold" value="<?=e($settings['low_stock_threshold']??1)?>"></label><button class="btn" type="submit">Simpan Pengaturan</button></form></section>
<section class="card note"><strong>Status koneksi perangkat</strong><p>Belum ada status koneksi ESP32 yang dibaca oleh website. Status online/offline baru dapat ditampilkan setelah protokol komunikasi ESP32 ditentukan dan dihubungkan.</p></section>
<?php require 'footer.php'; ?>
