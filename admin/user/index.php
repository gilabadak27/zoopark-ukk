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

// [READ] Ambil daftar user, difilter jika ada keyword pencarian
$sql = 'SELECT id_user, username, role AS level FROM tb_user';
$params = [];
if ($cari !== '') {
    $sql .= ' WHERE username LIKE ? OR role LIKE ?';
    $params = ['%' . $cari . '%', '%' . $cari . '%'];
}
$sql .= ' ORDER BY id_user ASC';
$users = ambil_semua($sql, $params);

$title = 'Data User';
$active = 'user';
include __DIR__ . '/../../layouts/header.php';
?>

<div class="card">
    <div class="card-head">
        <h2>Daftar User</h2>
        <!-- [CREATE] Buka form tambah user -->
        <a class="btn" href="<?= base_url('admin/user/form.php') ?>">Tambah User</a>
    </div>
    <!-- [CARI] Form GET: cek min 2 karakter + konfirmasi via app.js -->
    <form class="filter-form" method="get" action="<?= base_url('admin/user/index.php') ?>" data-min-cari="2" data-confirm="Cari data user dengan kata kunci ini?">
        <div class="form-grup">
            <label for="cari">Cari Username / Level</label>
            <input type="text" id="cari" name="cari" minlength="2" maxlength="100" value="<?= e($cari) ?>" placeholder="Minimal 2 karakter">
        </div>
        <div class="form-grup"><button type="submit" class="btn">Cari</button></div>
        <div class="form-grup"><a class="btn btn-simple" href="<?= base_url('admin/user/index.php') ?>">Reset</a></div>
    </form>
    <div class="tabel-wrap">
        <table>
            <thead>
            <tr><th>ID</th><th>Username</th><th>Level</th><th class="tengah">Aksi</th></tr>
            </thead>
            <tbody>
            <?php if (!$users): ?>
                <tr><td colspan="4" class="tabel-kosong">Belum ada user.</td></tr>
            <?php else: ?>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?= (int) $user['id_user'] ?></td>
                        <td><strong><?= e($user['username']) ?></strong></td>
                        <td><span class="badge badge-biru"><?= e(ucfirst(strtolower($user['level']))) ?></span></td>
                        <td class="tengah">
                            <!-- [EDIT] Buka form edit dengan membawa ID user -->
                            <a class="btn btn-simple btn-sm" href="<?= base_url('admin/user/form.php?id=' . (int) $user['id_user']) ?>" data-confirm="Ubah data user <?= e($user['username']) ?>?">Edit</a>
                            <?php if (in_array(strtolower($user['level']), ['petugas', 'owner'], true)): ?>
                                <form method="post" action="<?= base_url('admin/user/proses.php') ?>" style="display:inline">
                                    <?php csrf_input(); ?>
                                    <input type="hidden" name="action" value="hapus">
                                    <input type="hidden" name="id" value="<?= (int) $user['id_user'] ?>">
                                    <button type="submit" class="btn btn-merah btn-sm" data-confirm="Hapus user <?= e($user['username']) ?>?">Hapus</button>
                                </form>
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
