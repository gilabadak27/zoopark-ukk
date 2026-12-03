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

// [READ] Ambil daftar tarif, difilter jika ada keyword pencarian
$sql = "SELECT id_tarif, jenis_kendaraan, tarif_per_jam FROM tb_tarif";
$params = [];
if ($cari !== '') {
    $sql .= ' WHERE jenis_kendaraan LIKE ?';
    $params = ['%' . $cari . '%'];
}
$sql .= " ORDER BY FIELD(jenis_kendaraan, 'motor', 'mobil', 'lainnya'), id_tarif";
$tarif = ambil_semua($sql, $params);

$title = 'Tarif Parkir';
$active = 'tarif';
include __DIR__ . '/../../layouts/header.php';
?>

<div class="card">
    <div class="card-head">
        <h2>Daftar Tarif Parkir</h2>
        <!-- [CREATE] Buka form tambah tarif -->
        <a class="btn" href="<?= base_url('admin/tarif/form.php') ?>">Tambah Tarif</a>
    </div>
    <!-- [CARI] Form GET: cek min 2 karakter + konfirmasi via app.js -->
    <form class="filter-form" method="get" action="<?= base_url('admin/tarif/index.php') ?>" data-min-cari="2" data-confirm="Cari data tarif dengan kata kunci ini?">
        <div class="form-grup">
            <label for="cari">Cari Jenis Kendaraan</label>
            <input type="text" id="cari" name="cari" minlength="2" maxlength="100" value="<?= e($cari) ?>" placeholder="Minimal 2 karakter">
        </div>
        <div class="form-grup"><button type="submit" class="btn">Cari</button></div>
        <div class="form-grup"><a class="btn btn-simple" href="<?= base_url('admin/tarif/index.php') ?>">Reset</a></div>
    </form>
    <div class="tabel-wrap">
        <table>
            <thead>
            <tr><th>ID</th><th>Jenis Kendaraan</th><th class="kanan">Tarif per Jam</th><th class="tengah">Aksi</th></tr>
            </thead>
            <tbody>
            <?php if (!$tarif): ?>
                <tr><td colspan="4" class="tabel-kosong">Belum ada tarif.</td></tr>
            <?php else: ?>
                <?php foreach ($tarif as $row): ?>
                    <tr>
                        <td><?= (int) $row['id_tarif'] ?></td>
                        <td><?= e($row['jenis_kendaraan']) ?></td>
                        <td class="kanan"><?= e(rupiah($row['tarif_per_jam'])) ?></td>
                        <td class="tengah">
                            <!-- [EDIT] Buka form edit dengan membawa ID tarif -->
                            <a class="btn btn-simple btn-sm" href="<?= base_url('admin/tarif/form.php?id=' . (int) $row['id_tarif']) ?>" data-confirm="Ubah data tarif ini?">Edit</a>
                            <!-- [DELETE] POST action=hapus (konfirmasi + CSRF diproses di proses.php) -->
                            <form method="post" action="<?= base_url('admin/tarif/proses.php') ?>" style="display:inline">
                                <?php csrf_input(); ?>
                                <input type="hidden" name="action" value="hapus">
                                <input type="hidden" name="id" value="<?= (int) $row['id_tarif'] ?>">
                                <button type="submit" class="btn btn-merah btn-sm" data-confirm="Hapus tarif ini?">Hapus</button>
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
