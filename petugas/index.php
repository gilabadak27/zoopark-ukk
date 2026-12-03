<?php
require_once __DIR__ . '/../config/fungsi.php';
require_level('Petugas');

$jumlahAktif = ambil_satu("SELECT COUNT(*) AS jumlah FROM tb_transaksi WHERE status = 'masuk'")['jumlah'];
$masukHariIni = ambil_satu('SELECT COUNT(*) AS jumlah FROM tb_transaksi WHERE DATE(waktu_masuk) = CURDATE()')['jumlah'];
$selesaiHariIni = ambil_satu("SELECT COUNT(*) AS jumlah FROM tb_transaksi WHERE status = 'keluar' AND DATE(waktu_keluar) = CURDATE()")['jumlah'];
$pendapatanHariIni = ambil_satu("SELECT COALESCE(SUM(biaya_total), 0) AS jumlah FROM tb_transaksi WHERE status = 'keluar' AND DATE(waktu_keluar) = CURDATE()")['jumlah'];

$aktif = ambil_semua(
    "SELECT t.id_parkir AS id_transaksi, t.waktu_masuk, k.plat_nomor AS no_polisi,
            k.pemilik AS nama_pelanggan, a.nama_area, k.jenis_kendaraan
     FROM tb_transaksi t
     JOIN tb_kendaraan k ON k.id_kendaraan = t.id_kendaraan
     JOIN tb_area_parkir a ON a.id_area = t.id_area
     WHERE t.status = 'masuk'
     ORDER BY t.waktu_masuk ASC LIMIT 8"
);

$title = 'Dashboard Petugas';
$active = 'dashboard';
include __DIR__ . '/../layouts/header.php';
?>

<div class="stats-grid">
    <div class="stat-card"><small>Kendaraan Parkir Sekarang</small><strong class="warna-kuning"><?= (int) $jumlahAktif ?></strong></div>
    <div class="stat-card"><small>Transaksi Masuk Hari Ini</small><strong class="warna-biru"><?= (int) $masukHariIni ?></strong></div>
    <div class="stat-card"><small>Pembayaran Hari Ini</small><strong><?= (int) $selesaiHariIni ?></strong></div>
    <div class="stat-card"><small>Pendapatan Hari Ini</small><strong class="warna-hijau"><?= e(rupiah($pendapatanHariIni)) ?></strong></div>
</div>

<div class="card">
    <div class="card-head">
        <h2>Kendaraan Masih Parkir</h2>
        <a class="btn btn-sm" href="<?= base_url('petugas/transaksi/tambah.php') ?>">Transaksi Baru</a>
    </div>
    <div class="tabel-wrap">
        <table>
            <thead><tr><th>No. Polisi</th><th>Pelanggan</th><th>Jenis</th><th>Area</th><th>Waktu Masuk</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php if (!$aktif): ?>
                <tr><td colspan="6" class="tabel-kosong">Tidak ada kendaraan yang masih parkir.</td></tr>
            <?php else: ?>
                <?php foreach ($aktif as $row): ?>
                    <tr>
                        <td><strong><?= e($row['no_polisi']) ?></strong></td>
                        <td><?= e($row['nama_pelanggan']) ?></td>
                        <td><?= e($row['jenis_kendaraan']) ?></td>
                        <td><?= e($row['nama_area']) ?></td>
                        <td><?= e(format_waktu($row['waktu_masuk'])) ?></td>
                        <td><a class="btn btn-hijau btn-sm" href="<?= base_url('petugas/pembayaran/bayar.php?id=' . (int) $row['id_transaksi']) ?>">Bayar</a></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
