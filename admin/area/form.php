<?php
require_once __DIR__ . '/../../config/fungsi.php';
require_level('Admin');

// [CREATE / EDIT] ID kosong = tambah, ID ada = edit
$id = trim($_GET['id'] ?? '');
$area = $id !== '' ? ambil_satu('SELECT * FROM tb_area_parkir WHERE id_area = ?', [$id]) : null;

if ($id !== '' && !$area) {
    set_flash('danger', 'Area tidak ditemukan.');
    redirect('admin/area/index.php');
}

$terakhir = ambil_satu('SELECT id_area FROM tb_area_parkir ORDER BY id_area DESC LIMIT 1');
$idSaran = 'A0001';
if ($terakhir && preg_match('/^([A-Za-z]+)(\d+)$/', $terakhir['id_area'], $cocok)) {
    $idSaran = $cocok[1] . str_pad((int) $cocok[2] + 1, strlen($cocok[2]), '0', STR_PAD_LEFT);
}

$title = $area ? 'Edit Area' : 'Tambah Area';
$active = 'area';
include __DIR__ . '/../../layouts/header.php';
?>

<div class="card">
    <div class="card-head"><h2><?= e($title) ?></h2></div>
    <!-- [SIMPAN] Form POST ke proses.php, dikonfirmasi dulu oleh app.js -->
    <form method="post" action="<?= base_url('admin/area/proses.php') ?>" data-confirm="<?= e($area ? 'Simpan perubahan area ini?' : 'Tambah area baru dengan data ini?') ?>">
        <?php csrf_input(); ?>
        <input type="hidden" name="action" value="simpan">
        <!-- [EDIT] Simpan ID lama sebagai kunci UPDATE -->
        <input type="hidden" name="id_lama" value="<?= e($area['id_area'] ?? '') ?>">
        <div class="form-grid">
            <div class="form-grup">
                <label for="id_area">ID Area</label>
                <input type="text" id="id_area" name="id_area" maxlength="5" pattern="[A-Za-z0-9]{1,5}" title="ID area hanya huruf dan angka, maksimal 5 karakter" required
                       value="<?= e($area['id_area'] ?? $idSaran) ?>" <?= $area ? 'readonly' : '' ?>>
                <div class="petunjuk">Maksimal 5 karakter, misalnya A0001.</div>
            </div>
            <div class="form-grup">
                <label for="nama_area">Nama Area</label>
                <input type="text" id="nama_area" name="nama_area" maxlength="50" required
                       value="<?= e($area['nama_area'] ?? '') ?>" placeholder="Contoh: Area Depan">
            </div>
        </div>
        <div class="form-grup">
            <label for="kapasitas">Kapasitas</label>
            <input type="number" id="kapasitas" name="kapasitas" min="0" required
                   value="<?= e($area['kapasitas'] ?? '') ?>" placeholder="Jumlah kendaraan">
        </div>
        <div class="form-grup">
            <label for="keterangan">Keterangan</label>
            <input type="text" id="keterangan" name="keterangan" maxlength="255"
                   value="<?= e($area['keterangan'] ?? '') ?>" placeholder="Keterangan area (opsional)">
        </div>
        <div class="form-bawah">
            <!-- [SIMPAN] Submit memicu validasi client lalu proses.php -->
            <button type="submit" class="btn">Simpan</button>
            <a class="btn btn-simple" href="<?= base_url('admin/area/index.php') ?>">Batal</a>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>
