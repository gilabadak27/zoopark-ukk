<?php
require_once __DIR__ . '/../../config/fungsi.php';
require_level('Admin');

// [CREATE / EDIT] ID kosong = tambah, ID ada = edit
$id = (int) ($_GET['id'] ?? 0);
$pelanggan = $id > 0
    ? ambil_satu('SELECT id_kendaraan AS id_pelanggan, pemilik AS nama_pelanggan, plat_nomor AS no_polisi, jenis_kendaraan FROM tb_kendaraan WHERE id_kendaraan = ?', [$id])
    : null;

if ($id > 0 && !$pelanggan) {
    set_flash('danger', 'Pelanggan tidak ditemukan.');
    redirect('admin/pelanggan/index.php');
}

$title = $pelanggan ? 'Edit Pelanggan' : 'Tambah Pelanggan';
$active = 'pelanggan';
include __DIR__ . '/../../layouts/header.php';
?>

<div class="card">
    <div class="card-head"><h2><?= e($title) ?></h2></div>
    <!-- [SIMPAN] Form POST ke proses.php, dikonfirmasi dulu oleh app.js -->
    <form method="post" action="<?= base_url('admin/pelanggan/proses.php') ?>" data-confirm="<?= e($pelanggan ? 'Simpan perubahan pelanggan ini?' : 'Tambah pelanggan baru dengan data ini?') ?>">
        <?php csrf_input(); ?>
        <input type="hidden" name="action" value="simpan">
        <!-- [CREATE / EDIT] id=0 berarti INSERT, id>0 berarti UPDATE -->
        <input type="hidden" name="id" value="<?= $pelanggan ? (int) $pelanggan['id_pelanggan'] : 0 ?>">
        <div class="form-grid">
            <div class="form-grup">
                <label for="nama_pelanggan">Nama Pelanggan</label>
                <input type="text" id="nama_pelanggan" name="nama_pelanggan" maxlength="100" required
                       value="<?= e($pelanggan['nama_pelanggan'] ?? '') ?>" placeholder="Nama lengkap">
            </div>
            <div class="form-grup">
                <label for="no_polisi">No. Polisi</label>
                <input type="text" id="no_polisi" name="no_polisi" maxlength="15" pattern="(?=.*[A-Za-z])(?=.*\d)[A-Za-z0-9\s.]{3,15}" title="Nomor polisi harus berisi huruf dan angka" required
                       value="<?= e($pelanggan['no_polisi'] ?? '') ?>" placeholder="Contoh: B 1234 ABC">
            </div>
        </div>
        <div class="form-grid">
            <div class="form-grup">
                <label for="jenis_kendaraan">Jenis Kendaraan</label>
                <select id="jenis_kendaraan" name="jenis_kendaraan" required>
                    <?php foreach (['motor', 'mobil', 'lainnya'] as $jenis): ?>
                        <option value="<?= e($jenis) ?>" <?= strtolower($pelanggan['jenis_kendaraan'] ?? '') === $jenis ? 'selected' : '' ?>><?= e(ucfirst($jenis)) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php if (!$pelanggan): ?>
                <div class="form-grup">
                    <label for="id_manual">ID Pelanggan (opsional)</label>
                    <input type="number" id="id_manual" name="id_manual" min="1" placeholder="Kosongkan untuk otomatis">
                    <div class="petunjuk">Boleh dikosongkan agar nomor dibuat otomatis.</div>
                </div>
            <?php endif; ?>
        </div>
        <div class="form-bawah">
            <!-- [SIMPAN] Submit memicu validasi client lalu proses.php -->
            <button type="submit" class="btn">Simpan</button>
            <a class="btn btn-simple" href="<?= base_url('admin/pelanggan/index.php') ?>">Batal</a>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>
