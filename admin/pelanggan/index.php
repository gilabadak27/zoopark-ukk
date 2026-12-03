<?php
require_once __DIR__ . '/../../config/fungsi.php';
require_level('Admin');

// [CARI] Validasi keyword sebelum dipakai query LIKE
$cari = trim($_GET['cari'] ?? '');
$pesanCari = validasi_kata_kunci($cari, 'Kata kunci pencarian');
if ($pesanCari !== null) {
    set_flash('danger', $pesanCari);
    $cari = '';
}

// [READ] Ambil daftar pelanggan, difilter jika ada keyword pencarian
$sql = "SELECT id_kendaraan AS id_pelanggan, pemilik AS nama_pelanggan,
               plat_nomor AS no_polisi, jenis_kendaraan
        FROM tb_kendaraan";
$params = [];
if ($cari !== '') {
    $sql .= ' WHERE pemilik LIKE ? OR plat_nomor LIKE ?';
    $params = ['%' . $cari . '%', '%' . $cari . '%'];
}
$sql .= " ORDER BY FIELD(jenis_kendaraan, 'motor', 'mobil', 'lainnya'), pemilik ASC";
$pelanggan = ambil_semua($sql, $params);

$title = 'Pelanggan / Kendaraan';
$active = 'pelanggan';
include __DIR__ . '/../../layouts/header.php';
?>

<div class="card">
    <div class="card-head">
        <h2>Daftar Pelanggan & Kendaraan</h2>
        <!-- [CREATE] Buka form tambah pelanggan -->
        <a class="btn" href="<?= base_url('admin/pelanggan/form.php') ?>">Tambah Pelanggan</a>
    </div>
    <!-- [CARI] Form GET: cek min 2 karakter + konfirmasi via app.js -->
    <form class="filter-form" method="get" action="<?= base_url('admin/pelanggan/index.php') ?>" data-min-cari="2" data-confirm="Cari data pelanggan dengan kata kunci ini?">
        <div class="form-grup">
            <label for="cari">Cari Nama / No. Polisi</label>
            <input type="text" id="cari" name="cari" minlength="2" maxlength="100" value="<?= e($cari) ?>" placeholder="Minimal 2 karakter">
        </div>
        <div class="form-grup"><button type="submit" class="btn">Cari</button></div>
        <div class="form-grup"><a class="btn btn-simple" href="<?= base_url('admin/pelanggan/index.php') ?>">Reset</a></div>
    </form>
    <div class="tabel-wrap">
        <table>
            <thead>
            <tr><th>ID</th><th>Nama Pelanggan</th><th>No. Polisi</th><th>Jenis Kendaraan</th><th class="tengah">Aksi</th></tr>
            </thead>
            <tbody>
            <?php if (!$pelanggan): ?>
                <tr><td colspan="5" class="tabel-kosong">Belum ada pelanggan.</td></tr>
            <?php else: ?>
                <?php foreach ($pelanggan as $row): ?>
                    <tr>
                        <td><?= (int) $row['id_pelanggan'] ?></td>
                        <td><strong><?= e($row['nama_pelanggan']) ?></strong></td>
                        <td><?= e($row['no_polisi']) ?></td>
                        <td><span class="badge badge-abu"><?= e(ucfirst(strtolower($row['jenis_kendaraan']))) ?></span></td>
                        <td class="tengah">
                            <!-- [EDIT] Buka form edit dengan membawa ID pelanggan -->
                            <a class="btn btn-simple btn-sm" href="<?= base_url('admin/pelanggan/form.php?id=' . (int) $row['id_pelanggan']) ?>" data-confirm="Ubah data pelanggan <?= e($row['nama_pelanggan']) ?>?">Edit</a>
                            <!-- [DELETE] POST action=hapus (konfirmasi + CSRF diproses di proses.php) -->
                            <form method="post" action="<?= base_url('admin/pelanggan/proses.php') ?>" style="display:inline">
                                <?php csrf_input(); ?>
                                <input type="hidden" name="action" value="hapus">
                                <input type="hidden" name="id" value="<?= (int) $row['id_pelanggan'] ?>">
                                <button type="submit" class="btn btn-merah btn-sm" data-confirm="Hapus pelanggan <?= e($row['nama_pelanggan']) ?>?">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>
