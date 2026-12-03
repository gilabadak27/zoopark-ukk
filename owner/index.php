<?php
require_once __DIR__ . '/../config/fungsi.php';
require_level('Owner');

$pendapatanHariIni = ambil_satu("SELECT COALESCE(SUM(biaya_total), 0) AS jumlah FROM tb_transaksi WHERE status = 'keluar' AND DATE(waktu_keluar) = CURDATE()")['jumlah'];
$pendapatanBulanIni = ambil_satu("SELECT COALESCE(SUM(biaya_total), 0) AS jumlah FROM tb_transaksi WHERE status = 'keluar' AND DATE_FORMAT(waktu_keluar, '%Y-%m') = DATE_FORMAT(CURDATE(), '%Y-%m')")['jumlah'];
$totalTransaksi = ambil_satu('SELECT COUNT(*) AS jumlah FROM tb_transaksi')['jumlah'];
$transaksiSelesai = ambil_satu("SELECT COUNT(*) AS jumlah FROM tb_transaksi WHERE status = 'keluar'")['jumlah'];

$terbaru = ambil_semua(
    "SELECT t.id_parkir AS id_transaksi, t.waktu_masuk,
            p.plat_nomor AS no_polisi, p.pemilik AS nama_pelanggan, a.nama_area,
            CASE WHEN t.status = 'keluar' THEN 'Selesai' ELSE 'Aktif' END AS status,
            CASE WHEN t.status = 'keluar' THEN t.biaya_total ELSE NULL END AS total
     FROM tb_transaksi t
     JOIN tb_kendaraan p ON p.id_kendaraan = t.id_kendaraan
     JOIN tb_area_parkir a ON a.id_area = t.id_area
     ORDER BY t.waktu_masuk DESC LIMIT 8"
);

$title = 'Dashboard Owner';
$active = 'dashboard';
include __DIR__ . '/../layouts/header.php';
?>

<div class="stats-grid">
    <div class="stat-card"><small>Pendapatan Hari Ini</small><strong class="warna-hijau"><?= e(rupiah($pendapatanHariIni)) ?></strong></div>
    <div class="stat-card"><small>Pendapatan Bulan Ini</small><strong class="warna-biru"><?= e(rupiah($pendapatanBulanIni)) ?></strong></div>
    <div class="stat-card"><small>Total Transaksi</small><strong><?= (int) $totalTransaksi ?></strong></div>
    <div class="stat-card"><small>Transaksi Selesai</small><strong><?= (int) $transaksiSelesai ?></strong></div>
</div>

<div class="card">
    <div class="card-head">
        <h2>Transaksi Terbaru</h2>
        <a class="btn btn-sm" href="<?= base_url('owner/rekap/index.php') ?>">Lihat Rekap</a>
    </div>
    <div class="tabel-wrap">
        <table>
            <thead><tr><th>ID</th><th>No. Polisi</th><th>Pelanggan</th><th>Area</th><th>Masuk</th><th>Total</th><th>Status</th></tr></thead>
            <tbody>
            <?php if (!$terbaru): ?>
                <tr><td colspan="7" class="tabel-kosong">Belum ada transaksi.</td></tr>
            <?php else: ?>
                <?php foreach ($terbaru as $row): ?>
                    <tr>
                        <td>#<?= (int) $row['id_transaksi'] ?></td>
                        <td><?= e($row['no_polisi']) ?></td>
                        <td><?= e($row['nama_pelanggan']) ?></td>
                        <td><?= e($row['nama_area']) ?></td>
                        <td><?= e(format_waktu($row['waktu_masuk'])) ?></td>
                        <td><?= $row['total'] !== null ? e(rupiah($row['total'])) : '-' ?></td>
                        <td><span class="badge <?= $row['status'] === 'Selesai' ? 'badge-hijau' : 'badge-kuning' ?>"><?= e($row['status']) ?></span></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
