<?php
require_once __DIR__ . '/../../config/fungsi.php';
require_level('Petugas');

$status = $_GET['status'] ?? '';
// [CARI] Validasi keyword pencarian transaksi
$cari = trim($_GET['cari'] ?? '');
$pesanCari = validasi_kata_kunci($cari, 'Kata kunci pencarian');
if ($pesanCari !== null) {
    set_flash('danger', $pesanCari);
    $cari = '';
}
if (!in_array($status, ['Aktif', 'Selesai'], true)) {
    $status = '';
}

// [READ] Daftar transaksi + filter status & keyword
$sql = "SELECT t.id_parkir AS id_transaksi, t.waktu_masuk,
               CASE WHEN t.status = 'masuk' THEN 'Aktif' ELSE 'Selesai' END AS status,
               p.pemilik AS nama_pelanggan, p.plat_nomor AS no_polisi, p.jenis_kendaraan,
               a.nama_area, k.tarif_per_jam AS tarif, t.biaya_total AS total
        FROM tb_transaksi t
        JOIN tb_kendaraan p ON p.id_kendaraan = t.id_kendaraan
        JOIN tb_area_parkir a ON a.id_area = t.id_area
        JOIN tb_tarif k ON k.id_tarif = t.id_tarif";

$where = [];
$params = [];
if (in_array($status, ['Aktif', 'Selesai'], true)) {
    $where[] = 't.status = ?';
    $params[] = $status === 'Aktif' ? 'masuk' : 'keluar';
}
if ($cari !== '') {
    $where[] = '(p.plat_nomor LIKE ? OR p.pemilik LIKE ?)';
    $params[] = '%' . $cari . '%';
    $params[] = '%' . $cari . '%';
}
if ($where) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}
$sql .= ' ORDER BY t.waktu_masuk DESC LIMIT 200';

$transaksi = ambil_semua($sql, $params);

$title = 'Transaksi';
$active = 'transaksi';
include __DIR__ . '/../../layouts/header.php';
?>

<div class="card">
    <div class="card-head">
        <h2>Data Transaksi</h2>
        <!-- [CREATE] Buka form transaksi baru -->
        <a class="btn" href="<?= base_url('petugas/transaksi/tambah.php') ?>">Transaksi Baru</a>
    </div>
    <!-- [CARI] Filter transaksi: min 2 karakter + konfirmasi -->
    <form class="filter-form" method="get" action="<?= base_url('petugas/transaksi/index.php') ?>" data-min-cari="2" data-confirm="Cari transaksi dengan filter ini?">
        <div class="form-grup">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="">Semua status</option>
                <option value="Aktif" <?= $status === 'Aktif' ? 'selected' : '' ?>>Aktif</option>
                <option value="Selesai" <?= $status === 'Selesai' ? 'selected' : '' ?>>Selesai</option>
            </select>
        </div>
        <div class="form-grup">
            <label for="cari">Cari No. Polisi / Nama</label>
            <input type="text" id="cari" name="cari" minlength="2" maxlength="100" value="<?= e($cari) ?>" placeholder="Minimal 2 karakter">
        </div>
        <div class="form-grup"><button type="submit" class="btn">Filter</button></div>
        <div class="form-grup"><a class="btn btn-simple" href="<?= base_url('petugas/transaksi/index.php') ?>">Reset</a></div>
    </form>
</div>

<div class="card">
    <div class="tabel-wrap">
        <table>
            <thead>
            <tr><th>ID</th><th>No. Polisi</th><th>Pelanggan</th><th>Area</th><th>Jenis Tarif</th><th>Masuk</th><th>Total</th><th>Status</th><th class="tengah">Aksi</th></tr>
            </thead>
            <tbody>
            <?php if (!$transaksi): ?>
                <tr><td colspan="9" class="tabel-kosong">Tidak ada transaksi.</td></tr>
            <?php else: ?>
                <?php foreach ($transaksi as $row): ?>
                    <tr>
                        <td>#<?= (int) $row['id_transaksi'] ?></td>
                        <td><strong><?= e($row['no_polisi']) ?></strong></td>
                        <td><?= e($row['nama_pelanggan']) ?></td>
                        <td><?= e($row['nama_area']) ?></td>
                        <td><?= e($row['jenis_kendaraan']) ?> - <?= e(rupiah($row['tarif'])) ?>/jam</td>
                        <td><?= e(format_waktu($row['waktu_masuk'])) ?></td>
                        <td><?= $row['total'] !== null ? e(rupiah($row['total'])) : '-' ?></td>
                        <td><span class="badge <?= $row['status'] === 'Selesai' ? 'badge-hijau' : 'badge-kuning' ?>"><?= e($row['status']) ?></span></td>
                        <td class="tengah">
                            <!-- [PRINT] Lihat/cetak nota transaksi -->
                            <a class="btn btn-simple btn-sm" href="<?= base_url('petugas/transaksi/nota.php?id=' . (int) $row['id_transaksi']) ?>">Nota</a>
                            <?php if ($row['status'] === 'Aktif'): ?>
                                <!-- [UPDATE] Proses bayar → ubah status transaksi jadi Selesai -->
                                <a class="btn btn-hijau btn-sm" href="<?= base_url('petugas/pembayaran/bayar.php?id=' . (int) $row['id_transaksi']) ?>" data-confirm="Proses pembayaran kendaraan <?= e($row['no_polisi']) ?>?">Bayar</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>
