<?php
require_once __DIR__ . '/../config/fungsi.php';
require_level('Admin');

$jumlahUser = ambil_satu('SELECT COUNT(*) AS jumlah FROM tb_user')['jumlah'];
$jumlahTarif = ambil_satu('SELECT COUNT(*) AS jumlah FROM tb_tarif')['jumlah'];
$jumlahArea = ambil_satu('SELECT COUNT(*) AS jumlah FROM tb_area_parkir')['jumlah'];
$jumlahPelanggan = ambil_satu('SELECT COUNT(*) AS jumlah FROM tb_kendaraan')['jumlah'];
$jumlahAktif = ambil_satu("SELECT COUNT(*) AS jumlah FROM tb_transaksi WHERE status = 'masuk'")['jumlah'];
$pendapatanHariIni = ambil_satu('SELECT COALESCE(SUM(biaya_total), 0) AS jumlah FROM tb_transaksi WHERE status = ? AND DATE(waktu_keluar) = CURDATE()', ['keluar'])['jumlah'];

$logTerbaru = ambil_log('', [], 6);

$title = 'Dashboard Admin';
$active = 'dashboard';
include __DIR__ . '/../layouts/header.php';
?>

<div class="stats-grid">
    <div class="stat-card"><small>Data User</small><strong class="warna-biru"><?= (int) $jumlahUser ?></strong></div>
    <div class="stat-card"><small>Tarif Parkir</small><strong><?= (int) $jumlahTarif ?></strong></div>
    <div class="stat-card"><small>Area Parkir</small><strong><?= (int) $jumlahArea ?></strong></div>
    <div class="stat-card"><small>Pelanggan / Kendaraan</small><strong><?= (int) $jumlahPelanggan ?></strong></div>
    <div class="stat-card"><small>Transaksi Aktif</small><strong class="warna-kuning"><?= (int) $jumlahAktif ?></strong></div>
    <div class="stat-card"><small>Pendapatan Hari Ini</small><strong class="warna-hijau"><?= e(rupiah($pendapatanHariIni)) ?></strong></div>
</div>

<div class="card">
    <div class="card-head"><h2>Akses Cepat</h2></div>
    <div class="form-bawah">
        <a class="btn" href="<?= base_url('admin/user/index.php') ?>">Kelola User</a>
        <a class="btn btn-simple" href="<?= base_url('admin/tarif/index.php') ?>">Kelola Tarif</a>
        <a class="btn btn-simple" href="<?= base_url('admin/area/index.php') ?>">Kelola Area</a>
        <a class="btn btn-simple" href="<?= base_url('admin/pelanggan/index.php') ?>">Kelola Pelanggan</a>
        <a class="btn btn-simple" href="<?= base_url('admin/log/index.php') ?>">Log Aktivitas</a>
        <a class="btn btn-simple" href="<?= base_url('admin/backup/index.php') ?>">Backup & Restore</a>
    </div>
</div>

<div class="card">
    <div class="card-head">
        <h2>Aktivitas Terbaru</h2>
        <a href="<?= base_url('admin/log/index.php') ?>">Lihat semua</a>
    </div>
    <div class="tabel-wrap">
        <table>
            <thead><tr><th>Waktu</th><th>User</th><th>Level</th><th>Aktivitas</th><th>Detail</th></tr></thead>
            <tbody>
            <?php if (!$logTerbaru): ?>
                <tr><td colspan="5" class="tabel-kosong">Belum ada aktivitas tercatat.</td></tr>
            <?php else: ?>
                <?php foreach ($logTerbaru as $log): ?>
                    <tr>
                        <td><?= e(format_waktu($log['waktu'])) ?></td>
                        <td><?= e($log['username'] ?? '-') ?></td>
                        <td><?= e(isset($log['level']) ? ucfirst(strtolower($log['level'])) : '-') ?></td>
                        <td><?= e($log['aktivitas']) ?></td>
                        <td><?= e($log['detail'] ?: '-') ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
