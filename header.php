<?php
$page = $page ?? 'dashboard';
$pageTitles = [
    'dashboard' => 'Dashboard',
    'stock' => 'Persediaan Pakan',
    'schedule' => 'Jadwal Pakan',
    'history' => 'Riwayat Pakan',
    'notifications' => 'Notifikasi',
    'settings' => 'Pengaturan'
];
$title = $pageTitles[$page] ?? 'Smart Fish Feeder';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($title) ?> - Smart Fish Feeder</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<aside class="sidebar">
  <div class="brand"><span class="brand-icon">🐟</span><span>SMART FISH<br>FEEDER</span></div>
  <div class="nav-label">MENU</div>
  <nav>
    <a class="<?= active_menu('dashboard',$page) ?>" href="index.php">▦ <span>Dashboard</span></a>
    <a class="<?= active_menu('stock',$page) ?>" href="stock.php">▣ <span>Persediaan Pakan</span></a>
    <a class="<?= active_menu('schedule',$page) ?>" href="schedule.php">◷ <span>Jadwal Pakan</span></a>
    <a class="<?= active_menu('history',$page) ?>" href="history.php">◴ <span>Riwayat Pakan</span></a>
    <a class="<?= active_menu('notifications',$page) ?>" href="notifications.php">♧ <span>Notifikasi</span></a>
    <a class="<?= active_menu('settings',$page) ?>" href="settings.php">⚙ <span>Pengaturan</span></a>
  </nav>
  <div class="sidebar-foot">Smart Fish Feeder<br><small>Politeknik Manahijul Huda</small></div>
</aside>
<main class="main">
<header class="topbar">
  <div><div class="eyebrow">SISTEM MONITORING DAN KONTROL</div><h1><?= e($title) ?></h1></div>
  <div class="top-status"><span class="dot"></span> Mode lokal</div>
</header>
