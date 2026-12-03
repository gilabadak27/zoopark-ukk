<?php
require_once __DIR__ . '/../../config/fungsi.php';
require_level('Petugas');

// [READ] Daftar kendaraan dengan transaksi yang masih berstatus 'masuk'
$sekarang = date('Y-m-d H:i:s');
$aktif = ambil_semua(
    "SELECT t.id_parkir AS id_transaksi, t.waktu_masuk, p.pemilik AS nama_pelanggan,
            p.plat_nomor AS no_polisi, p.jenis_kendaraan, a.nama_area,
            k.tarif_per_jam AS tarif
     FROM tb_transaksi t
     JOIN tb_kendaraan p ON p.id_kendaraan = t.id_kendaraan
     JOIN tb_area_parkir a ON a.id_area = t.id_area
     JOIN tb_tarif k ON k.id_tarif = t.id_tarif
     WHERE t.status = 'masuk'
     ORDER BY t.waktu_masuk ASC"
);

$title = 'Pembayaran';
$active = 'pembayaran';
include __DIR__ . '/../../layouts/header.php';
?>

<div class="card">
    <div class="card-head">
        <h2>Kendaraan Menunggu Pembayaran</h2>
        <!-- [READ/PRINT] Buka riwayat struk -->
        <a class="btn btn-simple btn-sm" href="<?= base_url('petugas/struk/index.php') ?>">Lihat Struk</a>
    </div>
    <div class="tabel-wrap">
        <table>
            <thead>
            <tr><th>No. Polisi</th><th>Pelanggan</th><th>Area</th><th>Jenis Tarif</th><th>Masuk</th><th class="kanan">Estimasi Durasi</th><th class="kanan">Estimasi Total</th><th class="tengah">Aksi</th></tr>
            </thead>
            <tbody>
            <?php if (!$aktif): ?>
                <tr><td colspan="8" class="tabel-kosong">Tidak ada pembayaran yang menunggu.</td></tr>
            <?php else: ?>
                <?php foreach ($aktif as $row): ?>
                    <?php $hitung = hitung_pembayaran($row['waktu_masuk'], $sekarang, $row['tarif'], 'Reguler'); ?>
                    <tr>
                        <td><strong><?= e($row['no_polisi']) ?></strong></td>
                        <td><?= e($row['nama_pelanggan']) ?></td>
                        <td><?= e($row['nama_area']) ?></td>
                        <td><?= e(ucfirst(strtolower($row['jenis_kendaraan']))) ?> - <?= e(rupiah($row['tarif'])) ?>/jam</td>
                        <td><?= e(format_waktu($row['waktu_masuk'])) ?></td>
                        <td class="kanan"><?= (int) $hitung['durasi'] ?> <?= e($hitung['satuan']) ?></td>
                        <td class="kanan"><?= e(rupiah($hitung['total'])) ?></td>
                        <td class="tengah">
                            <!-- [UPDATE] Proses pembayaran dan tutup transaksi -->
                            <a class="btn btn-hijau btn-sm" href="<?= base_url('petugas/pembayaran/bayar.php?id=' . (int) $row['id_transaksi']) ?>">Proses Bayar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>
