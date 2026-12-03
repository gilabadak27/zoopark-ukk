<?php
if (!defined('LEWATI_LISENSI') && function_exists('cek_lisensi')) {
    cek_lisensi();
}

$active = $active ?? '';
$daftarMenu = [
    'Admin' => [
        ['kunci' => 'dashboard', 'label' => 'Dashboard', 'url' => 'admin/index.php'],
        ['kunci' => 'user', 'label' => 'User', 'url' => 'admin/user/index.php'],
        ['kunci' => 'tarif', 'label' => 'Tarif Kendaraan', 'url' => 'admin/tarif/index.php'],
        ['kunci' => 'area', 'label' => 'Area Parkir', 'url' => 'admin/area/index.php'],
        ['kunci' => 'pelanggan', 'label' => 'Kendaraan', 'url' => 'admin/pelanggan/index.php'],
        ['kunci' => 'log', 'label' => 'Log Aktivitas', 'url' => 'admin/log/index.php'],
        ['kunci' => 'backup', 'label' => 'Backup & Restore', 'url' => 'admin/backup/index.php'],
    ],
    'Petugas' => [
        ['kunci' => 'dashboard', 'label' => 'Dashboard', 'url' => 'petugas/index.php'],
        ['kunci' => 'transaksi', 'label' => 'Transaksi', 'url' => 'petugas/transaksi/index.php'],
        ['kunci' => 'pembayaran', 'label' => 'Pembayaran Transaksi', 'url' => 'petugas/pembayaran/index.php'],
        ['kunci' => 'struk', 'label' => 'Struk Transaksi', 'url' => 'petugas/struk/index.php'],
        ['kunci' => 'pengaturan', 'label' => 'Pengaturan Waktu', 'url' => 'petugas/pengaturan/index.php'],
    ],
    'Owner' => [
        ['kunci' => 'dashboard', 'label' => 'Dashboard', 'url' => 'owner/index.php'],
        ['kunci' => 'rekap', 'label' => 'Rekap Transaksi', 'url' => 'owner/rekap/index.php'],
    ],
];
$menu = $daftarMenu[level_login()] ?? [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Dashboard') ?> | Parkir Gembiraloka</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>
<div class="app">
    <aside class="sidebar">
        <div class="brand">
            <span class="brand-mark">PG</span>
            <span class="brand-teks">
                <strong>Parkir Gembiraloka</strong>
                <small>Sistem Manajemen Parkir</small>
            </span>
        </div>
        <p class="menu-judul">MENU UTAMA</p>
        <nav class="menu">
            <?php foreach ($menu as $item): ?>
                <a class="menu-item <?= $active === $item['kunci'] ? 'aktif' : '' ?>" href="<?= base_url($item['url']) ?>">
                    <?= e($item['label']) ?>
                </a>
            <?php endforeach; ?>
        </nav>
        <div class="sidebar-bawah">
            <a class="menu-item keluar" href="<?= base_url('auth/logout.php') ?>" data-confirm="Yakin ingin keluar dari sistem?">Keluar / Logout</a>
        </div>
    </aside>

    <div class="main">
        <header class="topbar">
            <div class="topbar-judul">
                <h1><?= e($title ?? 'Dashboard') ?></h1>
                <span><?= e(level_login() ?? '') ?></span>
            </div>
            <div class="topbar-user">
                <span class="avatar"><?= e(strtoupper(substr($_SESSION['user']['username'] ?? 'U', 0, 1))) ?></span>
                <span>
                    <strong><?= e($_SESSION['user']['username'] ?? '') ?></strong>
                    <small><?= e(level_login() ?? '') ?></small>
                </span>
            </div>
        </header>

        <main class="content">
            <?php tampil_flash(); ?>
