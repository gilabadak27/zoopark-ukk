<?php
require_once __DIR__ . '/../../config/fungsi.php';
require_level('Petugas');

// [READ] Ambil struk berdasarkan transaksi selesai + daftar riwayat
$idPembayaran = 0;
if (isset($_GET['id_pembayaran'])) {
    $idPembayaran = filter_var($_GET['id_pembayaran'], FILTER_VALIDATE_INT);
    if ($idPembayaran === false || validasi_id($idPembayaran, 'ID struk') !== null) {
        set_flash('danger', 'ID struk tidak valid.');
        redirect('petugas/struk/index.php');
    }
}

$struk = null;

if ($idPembayaran > 0) {
    $struk = ambil_satu(
        "SELECT t.id_parkir AS id_pembayaran, t.waktu_keluar AS tgl_bayar,
                t.waktu_keluar, t.durasi_jam AS durasi, t.biaya_total AS total,
                t.id_parkir AS id_transaksi, t.waktu_masuk,
                p.plat_nomor AS no_polisi, p.pemilik AS nama_pelanggan, p.jenis_kendaraan,
                a.nama_area, 'Reguler' AS jenis_tarif, k.tarif_per_jam AS tarif,
                COALESCE(NULLIF(u.username, ''), '-') AS petugas
         FROM tb_transaksi t
         LEFT JOIN tb_kendaraan p ON p.id_kendaraan = t.id_kendaraan
         LEFT JOIN tb_area_parkir a ON a.id_area = t.id_area
         LEFT JOIN tb_tarif k ON k.id_tarif = t.id_tarif
         LEFT JOIN tb_user u ON u.id_user = t.id_user
         WHERE t.id_parkir = ? AND t.status = 'keluar'",
        [$idPembayaran]
    );
}

$riwayat = ambil_semua(
    "SELECT t.id_parkir AS id_pembayaran, t.waktu_keluar AS tgl_bayar,
            t.biaya_total AS total, p.plat_nomor AS no_polisi,
            COALESCE(NULLIF(u.username, ''), '-') AS petugas
     FROM tb_transaksi t
     LEFT JOIN tb_kendaraan p ON p.id_kendaraan = t.id_kendaraan
     LEFT JOIN tb_user u ON u.id_user = t.id_user
     WHERE t.status = 'keluar'
     ORDER BY t.waktu_keluar DESC LIMIT 20"
);

$title = 'Cetak Struk';
$active = 'struk';
include __DIR__ . '/../../layouts/header.php';
?>

<?php if ($struk): ?>
    <div class="struk">
        <div class="struk-header">
            <h2>PARKIR GEMBIRALOKA</h2>
            <p>Struk Pembayaran Parkir</p>
        </div>
        <div class="struk-baris"><span>No. Struk</span><strong>#<?= (int) $struk['id_pembayaran'] ?></strong></div>
        <div class="struk-baris"><span>No. Transaksi</span><strong>#<?= (int) $struk['id_transaksi'] ?></strong></div>
        <div class="struk-baris"><span>Tanggal Bayar</span><strong><?= e(format_waktu($struk['tgl_bayar'])) ?></strong></div>
        <div class="struk-baris"><span>No. Polisi</span><strong><?= e($struk['no_polisi']) ?></strong></div>
        <div class="struk-baris"><span>Nama Pelanggan</span><strong><?= e($struk['nama_pelanggan']) ?></strong></div>
        <div class="struk-baris"><span>Jenis Kendaraan</span><strong><?= e($struk['jenis_kendaraan']) ?></strong></div>
        <div class="struk-baris"><span>Area Parkir</span><strong><?= e($struk['nama_area']) ?></strong></div>
        <div class="struk-baris"><span>Jenis Tarif</span><strong><?= e($struk['jenis_tarif']) ?></strong></div>
        <div class="struk-baris"><span>Waktu Masuk</span><strong><?= e(format_waktu($struk['waktu_masuk'])) ?></strong></div>
        <div class="struk-baris"><span>Waktu Keluar</span><strong><?= $struk['waktu_keluar'] ? e(format_waktu($struk['waktu_keluar'])) : '-' ?></strong></div>
        <div class="struk-baris"><span>Durasi</span><strong><?= (int) $struk['durasi'] ?> <?= $struk['jenis_tarif'] === 'Inap' ? 'hari' : 'jam' ?></strong></div>
        <div class="struk-baris"><span>Tarif</span><strong><?= e(rupiah($struk['tarif'])) ?></strong></div>
        <div class="struk-total"><span>TOTAL DIBAYAR</span><span><?= e(rupiah($struk['total'])) ?></span></div>
        <div class="struk-baris" style="margin-top:14px"><span>Petugas</span><strong><?= e($struk['petugas']) ?></strong></div>
        <div class="struk-footer">Terima kasih telah menggunakan layanan Parkir Gembiraloka.<br>Simpan struk ini sebagai bukti pembayaran.</div>
    </div>
    <div class="struk-aksi">
        <!-- [PRINT] data-print diproses app.js → window.print() -->
        <button type="button" class="btn" data-print data-confirm="Cetak struk #<?= (int) $struk['id_pembayaran'] ?>?">Cetak Struk</button>
        <a class="btn btn-simple" href="<?= base_url('petugas/struk/index.php') ?>">Kembali</a>
    </div>
<?php else: ?>
    <?php if ($idPembayaran > 0): ?>
        <div class="alert alert-warning">Struk tidak ditemukan.</div>
    <?php endif; ?>
    <div class="card">
        <div class="card-head"><h2>Riwayat Struk Pembayaran</h2></div>
        <div class="tabel-wrap">
            <table>
                <thead><tr><th>No. Struk</th><th>No. Polisi</th><th>Waktu Bayar</th><th class="kanan">Total</th><th>Petugas</th><th class="tengah">Aksi</th></tr></thead>
                <tbody>
                <?php if (!$riwayat): ?>
                    <tr><td colspan="6" class="tabel-kosong">Belum ada struk pembayaran.</td></tr>
                <?php else: ?>
                    <?php foreach ($riwayat as $row): ?>
                        <tr>
                            <td>#<?= (int) $row['id_pembayaran'] ?></td>
                            <td><?= e($row['no_polisi']) ?></td>
                            <td><?= e(format_waktu($row['tgl_bayar'])) ?></td>
                            <td class="kanan"><?= e(rupiah($row['total'])) ?></td>
                            <td><?= e($row['petugas']) ?></td>
                            <td class="tengah"><a class="btn btn-simple btn-sm" href="<?= base_url('petugas/struk/index.php?id_pembayaran=' . (int) $row['id_pembayaran']) ?>">Lihat / Cetak</a></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>
