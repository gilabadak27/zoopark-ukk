<?php
require_once __DIR__ . '/../../config/fungsi.php';
require_level('Petugas');

// [READ] Ambil detail nota transaksi berdasarkan ID
$id = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT) ?: 0;
if (validasi_id($id, 'ID nota') !== null) {
    set_flash('danger', 'ID nota tidak valid.');
    redirect('petugas/transaksi/index.php');
}

$nota = $id > 0 ? ambil_satu(
    "SELECT t.id_transaksi, t.waktu_masuk, t.status,
            p.nama_pelanggan, p.no_polisi, p.jenis_kendaraan,
            a.nama_area, k.jenis_tarif, k.tarif, u.username AS petugas
     FROM tb_transaksi t
     JOIN tb_pelanggan p ON p.id_pelanggan = t.id_pelanggan
     JOIN tb_area_parkir a ON a.id_area = t.id_area
     JOIN tb_tarif k ON k.id_tarif = t.id_tarif
     JOIN tb_user u ON u.id_user = t.id_user
     WHERE t.id_transaksi = ?",
    [$id]
) : null;

$title = 'Nota Transaksi';
$active = 'transaksi';
include __DIR__ . '/../../layouts/header.php';
?>

<?php if (!$nota): ?>
    <div class="alert alert-warning">Nota transaksi tidak ditemukan.</div>
<?php else: ?>
    <div class="struk">
        <div class="struk-header">
            <h2>NOTA MASUK PARKIR</h2>
            <p>Parkir Gembiraloka - Bukti Kendaraan Masuk</p>
        </div>
        <div class="struk-baris"><span>No. Nota</span><strong>#<?= (int) $nota['id_transaksi'] ?></strong></div>
        <div class="struk-baris"><span>Waktu Masuk</span><strong><?= e(format_waktu($nota['waktu_masuk'])) ?></strong></div>
        <div class="struk-baris"><span>No. Polisi</span><strong><?= e($nota['no_polisi']) ?></strong></div>
        <div class="struk-baris"><span>Nama Pelanggan</span><strong><?= e($nota['nama_pelanggan']) ?></strong></div>
        <div class="struk-baris"><span>Jenis Kendaraan</span><strong><?= e($nota['jenis_kendaraan']) ?></strong></div>
        <div class="struk-baris"><span>Area Parkir</span><strong><?= e($nota['nama_area']) ?></strong></div>
        <div class="struk-baris"><span>Jenis Tarif</span><strong><?= e($nota['jenis_tarif']) ?></strong></div>
        <div class="struk-baris"><span>Tarif Dasar</span><strong><?= e(rupiah($nota['tarif'])) ?></strong></div>
        <div class="struk-baris"><span>Status</span><strong><?= e($nota['status']) ?></strong></div>
        <div class="struk-baris"><span>Petugas</span><strong><?= e($nota['petugas']) ?></strong></div>
        <div class="struk-footer">Simpan nota ini sebagai bukti kendaraan masuk.<br>Pembayaran dilakukan saat kendaraan keluar.</div>
    </div>
    <div class="struk-aksi">
        <!-- [PRINT] data-print diproses app.js → window.print() -->
        <button type="button" class="btn" data-print data-confirm="Cetak nota #<?= (int) $nota['id_transaksi'] ?>?">Cetak Nota</button>
        <a class="btn btn-simple" href="<?= base_url('petugas/transaksi/index.php') ?>">Kembali</a>
    </div>
<?php endif; ?>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>
