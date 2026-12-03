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

// [READ] Ambil daftar area, difilter jika ada keyword pencarian
$sql = 'SELECT id_area, nama_area, kapasitas, keterangan FROM tb_area_parkir';
$params = [];
if ($cari !== '') {
    $sql .= ' WHERE id_area LIKE ? OR nama_area LIKE ? OR keterangan LIKE ?';
    $params = ['%' . $cari . '%', '%' . $cari . '%', '%' . $cari . '%'];
}
$sql .= ' ORDER BY id_area ASC';
$area = ambil_semua($sql, $params);

$title = 'Area Parkir';
$active = 'area';
include __DIR__ . '/../../layouts/header.php';
?>

<div class="card">
    <div class="card-head">
        <h2>Daftar Area Parkir</h2>
        <!-- [CREATE] Buka form tambah area -->
        <a class="btn" href="<?= base_url('admin/area/form.php') ?>">Tambah Area</a>
    </div>
    <!-- [CARI] Form GET: cek min 2 karakter + konfirmasi via app.js -->
    <form class="filter-form" method="get" action="<?= base_url('admin/area/index.php') ?>" data-min-cari="2" data-confirm="Cari data area dengan kata kunci ini?">
        <div class="form-grup">
            <label for="cari">Cari ID / Nama Area</label>
            <input type="text" id="cari" name="cari" minlength="2" maxlength="100" value="<?= e($cari) ?>" placeholder="Minimal 2 karakter">
        </div>
        <div class="form-grup"><button type="submit" class="btn">Cari</button></div>
        <div class="form-grup"><a class="btn btn-simple" href="<?= base_url('admin/area/index.php') ?>">Reset</a></div>
    </form>
    <div class="tabel-wrap">
        <table>
            <thead>
            <tr><th>ID Area</th><th>Nama Area</th><th class="kanan">Kapasitas</th><th>Keterangan</th><th class="tengah">Aksi</th></tr>
            </thead>
            <tbody>
            <?php if (!$area): ?>
                <tr><td colspan="5" class="tabel-kosong">Belum ada area parkir.</td></tr>
            <?php else: ?>
                <?php foreach ($area as $row): ?>
                    <tr>
                        <td><strong><?= e($row['id_area']) ?></strong></td>
                        <td><?= e($row['nama_area']) ?></td>
                        <td class="kanan"><?= (int) $row['kapasitas'] ?> kendaraan</td>
                        <td><?= $row['keterangan'] !== null && $row['keterangan'] !== '' ? e($row['keterangan']) : '-' ?></td>
                        <td class="tengah">
                            <!-- [EDIT] Buka form edit dengan membawa ID area -->
                            <a class="btn btn-simple btn-sm" href="<?= base_url('admin/area/form.php?id=' . urlencode($row['id_area'])) ?>" data-confirm="Ubah data area <?= e($row['nama_area']) ?>?">Edit</a>
                            <!-- [DELETE] POST action=hapus (konfirmasi + CSRF diproses di proses.php) -->
                            <form method="post" action="<?= base_url('admin/area/proses.php') ?>" style="display:inline">
                                <?php csrf_input(); ?>
                                <input type="hidden" name="action" value="hapus">
                                <input type="hidden" name="id" value="<?= e($row['id_area']) ?>">
                                <button type="submit" class="btn btn-merah btn-sm" data-confirm="Hapus area <?= e($row['nama_area']) ?>?">Hapus</button>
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
