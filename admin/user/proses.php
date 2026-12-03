<?php
require_once __DIR__ . '/../../config/fungsi.php';
require_level('Admin');
csrf_guard();

$action = $_POST['action'] ?? '';
$id = filter_var($_POST['id'] ?? 0, FILTER_VALIDATE_INT) ?: 0;
$tujuanForm = 'admin/user/form.php' . ($id > 0 ? '?id=' . $id : '');

if ($action === 'hapus') {
    validasi_gagal([validasi_id($id, 'ID user')], 'admin/user/index.php');

    $userHapus = ambil_satu('SELECT id_user, username, role FROM tb_user WHERE id_user = ?', [$id]);
    if (!$userHapus) {
        set_flash('danger', 'User tidak ditemukan.');
    } elseif (!in_array(strtolower($userHapus['role']), ['petugas', 'owner'], true)) {
        set_flash('danger', 'Akun Admin tidak dapat dihapus.');
    } elseif ($id === (int) $_SESSION['user']['id_user']) {
        set_flash('danger', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
    } else {
        jalankan('DELETE FROM tb_user WHERE id_user = ?', [$id]);
        log_aktivitas('Hapus User', 'ID user: ' . $id);
        set_flash('success', 'User berhasil dihapus.');
    }
    redirect('admin/user/index.php');
}

// [CREATE / UPDATE] Simpan user: validasi field → cek duplikat → INSERT/UPDATE
if ($action === 'simpan') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $level = $_POST['level'] ?? '';
    $role = strtolower($level);

    $pesan = [
        validasi_teks($username, 'Username', 2, 50),
        validasi_pilihan($level, ['Admin', 'Petugas', 'Owner'], 'Level'),
    ];

    if ($id > 0) {
        $userLama = ambil_satu('SELECT id_user FROM tb_user WHERE id_user = ?', [$id]);
        if (!$userLama) {
            set_flash('danger', 'User tidak ditemukan.');
            redirect('admin/user/index.php');
        }
        if ($password !== '') {
            $pesan[] = validasi_teks($password, 'Password', 6, 255);
        }
    } else {
        $pesan[] = $password === '' ? 'Password wajib diisi.' : validasi_teks($password, 'Password', 6, 255);
    }
    validasi_gagal($pesan, $tujuanForm);

    $ada = ambil_satu('SELECT COUNT(*) AS jumlah FROM tb_user WHERE username = ? AND id_user <> ?', [$username, $id])['jumlah'];
    if ($ada > 0) {
        set_flash('danger', 'Username sudah digunakan user lain.');
        redirect($tujuanForm);
    }

    // [UPDATE] ID ada → perbarui user lama
    if ($id > 0) {
        if ($password !== '') {
            jalankan('UPDATE tb_user SET username = ?, password = ?, role = ? WHERE id_user = ?', [$username, hash_password($password), $role, $id]);
        } else {
            jalankan('UPDATE tb_user SET username = ?, role = ? WHERE id_user = ?', [$username, $role, $id]);
        }
        log_aktivitas('Edit User', $username);
        set_flash('success', 'User berhasil diperbarui.');
    // [CREATE] ID kosong → tambah user baru
    } else {
        jalankan('INSERT INTO tb_user (username, password, role) VALUES (?, ?, ?)', [$username, hash_password($password), $role]);
        log_aktivitas('Tambah User', $username . ' (' . $level . ')');
        set_flash('success', 'User berhasil ditambahkan.');
    }

    redirect('admin/user/index.php');
}

redirect('admin/user/index.php');
