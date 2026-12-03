<?php
require_once __DIR__ . '/../../config/backup.php';
require_level('Admin');

unset($_SESSION['restore_preview']);

$tabel = daftar_tabel_backup();
$jumlahBaris = [];
foreach ($tabel as $nama) {
    $jumlahBaris[$nama] = ambil_satu('SELECT COUNT(*) AS jumlah FROM `' . $nama . '`')['jumlah'];
}

$title = 'Backup & Restore';
$active = 'backup';
include __DIR__ . '/../../layouts/header.php';
?>

<div class="card">
    <div class="card-head"><h2>Unduh Backup Lengkap</h2></div>
    <div class="form-bawah">
        <a class="btn" href="<?= base_url('admin/backup/export.php?format=csvzip') ?>">Unduh Semua CSV (.zip)</a>
        <a class="btn btn-hijau" href="<?= base_url('admin/backup/export.php?format=xlsx') ?>">Unduh Semua XLSX (.xlsx)</a>
    </div>
    <p class="petunjuk">Setiap tabel disimpan sebagai berkas CSV terpisah di dalam ZIP, atau sebagai sheet terpisah di dalam satu berkas XLSX.</p>
</div>

<div class="card">
    <div class="card-head"><h2>Backup Per Tabel</h2></div>
    <div class="tabel-wrap">
        <table>
            <thead><tr><th>Tabel</th><th class="kanan">Jumlah Baris</th><th class="tengah">Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($tabel as $nama): ?>
                <tr>
                    <td><strong><?= e($nama) ?></strong></td>
                    <td class="kanan"><?= number_format((int) $jumlahBaris[$nama], 0, ',', '.') ?></td>
                    <td class="tengah">
                        <a class="btn btn-simple btn-sm" href="<?= base_url('admin/backup/export.php?format=csv&tabel=' . urlencode($nama)) ?>">CSV</a>
                        <a class="btn btn-simple btn-sm" href="<?= base_url('admin/backup/export.php?format=xlsx&tabel=' . urlencode($nama)) ?>">XLSX</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-head"><h2>Restore Data</h2></div>
    <form method="post" action="<?= base_url('admin/backup/restore.php') ?>" enctype="multipart/form-data">
        <?php csrf_input(); ?>
        <input type="hidden" name="action" value="upload">
        <div class="form-grid">
            <div class="form-grup">
                <label for="berkas">Berkas CSV / XLSX</label>
                <input type="file" id="berkas" name="berkas" accept=".csv,.xlsx" required>
                <div class="petunjuk">Ukuran maksimal 10 MB dan maksimal 5.000 baris per restore.</div>
            </div>
            <div class="form-grup">
                <label for="tabel">Tabel Tujuan</label>
                <select id="tabel" name="tabel" required>
                    <option value="">-- Pilih tabel --</option>
                    <?php foreach ($tabel as $nama): ?>
                        <option value="<?= e($nama) ?>" <?= strtolower($_GET['tabel'] ?? '') === $nama ? 'selected' : '' ?>><?= e($nama) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="form-grup" style="max-width:360px">
            <label for="mode">Cara Restore</label>
            <select id="mode" name="mode">
                <option value="tambah">Tambah data (baris ganda dilewati)</option>
                <option value="timpa">Timpa tabel (hapus data lama dulu)</option>
            </select>
        </div>
        <div class="form-bawah">
            <button type="submit" class="btn">Periksa Berkas</button>
        </div>
    </form>
    <p class="petunjuk">Catatan: untuk memulihkan tabel <strong>tb_user</strong> dengan password terenkripsi, jalankan dulu <code>database/parkirstama_update.sql</code>.</p>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>
