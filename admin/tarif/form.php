<?php
require_once __DIR__ . '/../../config/fungsi.php';
require_level('Admin');

// [CREATE / EDIT] ID kosong = tambah, ID ada = edit
$id = (int) ($_GET['id'] ?? 0);
$tarif = $id > 0 ? ambil_satu('SELECT * FROM tb_tarif WHERE id_tarif = ?', [$id]) : null;

if ($id > 0 && !$tarif) {
    set_flash('danger', 'Tarif tidak ditemukan.');
    redirect('admin/tarif/index.php');
}

$title = $tarif ? 'Edit Tarif' : 'Tambah Tarif';
$active = 'tarif';
include __DIR__ . '/../../layouts/header.php';
?>

<div class="card">
    <div class="card-head"><h2><?= e($title) ?></h2></div>
    <!-- [SIMPAN] Form POST ke proses.php, dikonfirmasi dulu oleh app.js -->
    <form method="post" action="<?= base_url('admin/tarif/proses.php') ?>" data-confirm="<?= e($tarif ? 'Simpan perubahan tarif ini?' : 'Tambah tarif baru dengan data ini?') ?>">
        <?php csrf_input(); ?>
        <input type="hidden" name="action" value="simpan">
        <!-- [CREATE / EDIT] id=0 berarti INSERT, id>0 berarti UPDATE -->
        <input type="hidden" name="id" value="<?= $tarif ? (int) $tarif['id_tarif'] : 0 ?>">
        <div class="form-grid">
            <div class="form-grup">
                <label for="jenis_kendaraan">Jenis Kendaraan</label>
                <select id="jenis_kendaraan" name="jenis_kendaraan" required>
                    <?php foreach (['motor', 'mobil', 'lainnya'] as $jenis): ?>
                        <option value="<?= e($jenis) ?>" <?= ($tarif['jenis_kendaraan'] ?? '') === $jenis ? 'selected' : '' ?>><?= e(ucfirst($jenis)) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="form-grup">
            <label for="tarif_per_jam">Tarif per Jam</label>
            <input type="number" id="tarif_per_jam" name="tarif_per_jam" min="0" step="1000" required
                   value="<?= e($tarif['tarif_per_jam'] ?? '') ?>" placeholder="Contoh: 3000">
        </div>
        <div class="form-bawah">
            <!-- [SIMPAN] Submit memicu validasi client lalu proses.php -->
            <button type="submit" class="btn">Simpan</button>
            <a class="btn btn-simple" href="<?= base_url('admin/tarif/index.php') ?>">Batal</a>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>
