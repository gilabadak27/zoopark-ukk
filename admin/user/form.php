<?php
require_once __DIR__ . '/../../config/fungsi.php';
require_level('Admin');

// [CREATE / EDIT] ID kosong = tambah, ID ada = edit
$id = (int) ($_GET['id'] ?? 0);
$user = $id > 0 ? ambil_satu('SELECT id_user, username, role AS level FROM tb_user WHERE id_user = ?', [$id]) : null;

if ($id > 0 && !$user) {
    set_flash('danger', 'User tidak ditemukan.');
    redirect('admin/user/index.php');
}

$title = $user ? 'Edit User' : 'Tambah User';
$active = 'user';
include __DIR__ . '/../../layouts/header.php';
?>

<div class="card">
    <div class="card-head"><h2><?= e($title) ?></h2></div>
    <!-- [SIMPAN] Form POST ke proses.php, dikonfirmasi dulu oleh app.js -->
    <form method="post" action="<?= base_url('admin/user/proses.php') ?>" data-confirm="<?= e($user ? 'Simpan perubahan user ini?' : 'Tambah user baru dengan data ini?') ?>">
        <?php csrf_input(); ?>
        <input type="hidden" name="action" value="simpan">
        <!-- [CREATE / EDIT] id=0 berarti INSERT, id>0 berarti UPDATE -->
        <input type="hidden" name="id" value="<?= $user ? (int) $user['id_user'] : 0 ?>">
        <div class="form-grid">
            <div class="form-grup">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" minlength="2" maxlength="50" pattern="[A-Za-z0-9_.-]{2,50}" title="Gunakan huruf, angka, titik, strip, atau garis bawah (2-50 karakter)" required
                       value="<?= e($user['username'] ?? '') ?>" placeholder="Nama pengguna">
            </div>
            <div class="form-grup">
                <label for="level">Level / Hak Akses</label>
                <select id="level" name="level" required>
                    <?php foreach (['Admin', 'Petugas', 'Owner'] as $level): ?>
                        <option value="<?= e($level) ?>" <?= strtolower($user['level'] ?? '') === strtolower($level) ? 'selected' : '' ?>><?= e($level) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="form-grup">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" minlength="6" <?= $user ? '' : 'required' ?>>
            <div class="petunjuk"><?= $user ? 'Kosongkan password jika tidak ingin mengubahnya.' : 'Minimal 6 karakter.' ?></div>
        </div>
        <div class="form-bawah">
            <!-- [SIMPAN] Submit memicu validasi client lalu proses.php -->
            <button type="submit" class="btn">Simpan</button>
            <a class="btn btn-simple" href="<?= base_url('admin/user/index.php') ?>">Batal</a>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>
