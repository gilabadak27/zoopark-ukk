<?php
require_once __DIR__ . '/../../config/fungsi.php';
require_level('Petugas');

// [READ] Ambil detail transaksi yang akan dibayar
$id = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT) ?: 0;
if (validasi_id($id, 'ID transaksi') !== null) {
    set_flash('danger', 'ID transaksi tidak valid.');
    redirect('petugas/pembayaran/index.php');
}

$transaksi = $id > 0 ? ambil_satu(
    "SELECT t.id_parkir AS id_transaksi, t.waktu_masuk, t.status,
            p.pemilik AS nama_pelanggan, p.plat_nomor AS no_polisi, p.jenis_kendaraan,
            a.nama_area, k.tarif_per_jam AS tarif
     FROM tb_transaksi t
     JOIN tb_kendaraan p ON p.id_kendaraan = t.id_kendaraan
     JOIN tb_area_parkir a ON a.id_area = t.id_area
     JOIN tb_tarif k ON k.id_tarif = t.id_tarif
     WHERE t.id_parkir = ?",
    [$id]
) : null;

if (!$transaksi) {
    set_flash('danger', 'Transaksi tidak ditemukan.');
    redirect('petugas/pembayaran/index.php');
}

// [UPDATE] Catat waktu keluar, durasi, biaya, lalu tandai transaksi selesai
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_guard();

    $terkini = ambil_satu('SELECT status FROM tb_transaksi WHERE id_parkir = ?', [$id]);
    if (!$terkini || $terkini['status'] !== 'masuk') {
        set_flash('warning', 'Transaksi ini sudah dibayar.');
        redirect('petugas/pembayaran/index.php');
    }

    $waktuBayar = date('Y-m-d H:i:s');
    $hitungBayar = hitung_pembayaran($transaksi['waktu_masuk'], $waktuBayar, $transaksi['tarif'], 'Reguler');
    $diperbarui = jalankan(
        "UPDATE tb_transaksi
         SET waktu_keluar = ?, durasi_jam = ?, biaya_total = ?, status = 'keluar'
         WHERE id_parkir = ? AND status = 'masuk'",
        [$waktuBayar, $hitungBayar['durasi'], $hitungBayar['total'], $id]
    );
    if ($diperbarui === 0) {
        set_flash('warning', 'Transaksi ini sudah dibayar.');
        redirect('petugas/pembayaran/index.php');
    }

    log_aktivitas('Pembayaran', $transaksi['no_polisi'] . ' - ' . rupiah($hitungBayar['total']));
    set_flash('success', 'Pembayaran berhasil. Struk siap dicetak.');
    redirect('petugas/struk/index.php?id_pembayaran=' . (int) $id);
}

$hitung = hitung_pembayaran($transaksi['waktu_masuk'], date('Y-m-d H:i:s'), $transaksi['tarif'], 'Reguler');

$title = 'Proses Pembayaran';
$active = 'pembayaran';
include __DIR__ . '/../../layouts/header.php';
?>

<div class="card">
    <div class="card-head"><h2>Detail Transaksi #<?= (int) $transaksi['id_transaksi'] ?></h2></div>
    <div class="form-grid">
        <div class="form-grup"><label>No. Polisi</label><input value="<?= e($transaksi['no_polisi']) ?>" readonly></div>
        <div class="form-grup"><label>Nama Pelanggan</label><input value="<?= e($transaksi['nama_pelanggan']) ?>" readonly></div>
        <div class="form-grup"><label>Area Parkir</label><input value="<?= e($transaksi['nama_area']) ?>" readonly></div>
        <div class="form-grup"><label>Jenis Kendaraan</label><input value="<?= e(ucfirst(strtolower($transaksi['jenis_kendaraan']))) ?>" readonly></div>
        <div class="form-grup"><label>Waktu Masuk</label><input value="<?= e(format_waktu($transaksi['waktu_masuk'])) ?>" readonly></div>
        <div class="form-grup"><label>Tarif</label><input value="<?= e(rupiah($transaksi['tarif']) . ' / ' . $hitung['satuan']) ?>" readonly></div>
    </div>

    <div class="ringkasan">
        <div><span>Batas Tidak Dihitung</span><strong><?= (int) $hitung['grace'] ?> menit</strong></div>
        <div><span>Estimasi Durasi</span><strong><?= (int) $hitung['durasi'] ?> <?= e($hitung['satuan']) ?></strong></div>
        <div><span>Total Pembayaran</span><strong class="warna-hijau"><?= e(rupiah($hitung['total'])) ?></strong></div>
    </div>

    <form method="post" action="<?= base_url('petugas/pembayaran/bayar.php?id=' . (int) $id) ?>" style="margin-top:18px">
        <?php csrf_input(); ?>
        <div class="form-bawah">
            <!-- [SIMPAN] Submit payment → csrf_guard + hitung_pembayaran + INSERT/UPDATE -->
            <button type="submit" class="btn btn-hijau" data-confirm="Konfirmasi pembayaran <?= e($transaksi['no_polisi']) ?>?">Konfirmasi Pembayaran</button>
            <a class="btn btn-simple" href="<?= base_url('petugas/pembayaran/index.php') ?>">Batal</a>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>
