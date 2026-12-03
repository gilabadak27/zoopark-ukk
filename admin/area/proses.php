<?php
require_once __DIR__ . '/../../config/fungsi.php';
require_level('Admin');
csrf_guard();

$action = $_POST['action'] ?? '';

// [DELETE] Hapus area berdasarkan ID area
if ($action === 'hapus') {
    $id = strtoupper(trim($_POST['id'] ?? ''));
    if ($id === '' || !preg_match('/^[A-Z0-9]{1,5}$/', $id)) {
        set_flash('danger', 'ID area tidak valid.');
        redirect('admin/area/index.php');
    }

    jalankan('DELETE FROM tb_area_parkir WHERE id_area = ?', [$id]);
    log_aktivitas('Hapus Area', 'ID area: ' . $id);
    set_flash('success', 'Area berhasil dihapus.');
    redirect('admin/area/index.php');
}

// [CREATE / UPDATE] Simpan area: validasi ID/nama/kapasitas + cek duplikat ID
if ($action === 'simpan') {
    $id = strtoupper(trim($_POST['id_area'] ?? ''));
    $nama = trim($_POST['nama_area'] ?? '');
    $kapasitas = $_POST['kapasitas'] ?? '';
    $keterangan = trim($_POST['keterangan'] ?? '');
    $idLama = strtoupper(trim($_POST['id_lama'] ?? $id));
    $tujuanForm = 'admin/area/form.php' . ($idLama !== '' ? '?id=' . urlencode($idLama) : '');

    $pesan = [
        validasi_teks($id, 'ID area', 1, 5),
        validasi_teks($nama, 'Nama area', 2, 50),
        validasi_angka($kapasitas, 'Kapasitas', 0, 100000),
        validasi_teks($keterangan, 'Keterangan', 0, 255),
    ];
    if ($id !== '' && !preg_match('/^[A-Z0-9]{1,5}$/', $id)) {
        $pesan[] = 'ID area hanya boleh berisi huruf dan angka.';
    }
    validasi_gagal($pesan, $tujuanForm);

    $ada = ambil_satu('SELECT COUNT(*) AS jumlah FROM tb_area_parkir WHERE id_area = ? AND id_area <> ?', [$id, $idLama])['jumlah'];
    if ($ada > 0) {
        set_flash('danger', 'ID area sudah digunakan.');
        redirect($tujuanForm);
    }

    // [UPDATE] ID lama ditemukan → perbarui area (termasuk ganti ID)
    $areaLama = ambil_satu('SELECT id_area FROM tb_area_parkir WHERE id_area = ?', [$idLama]);
    if ($areaLama) {
        jalankan(
            'UPDATE tb_area_parkir SET id_area = ?, nama_area = ?, kapasitas = ?, keterangan = ? WHERE id_area = ?',
            [$id, $nama, (int) $kapasitas, $keterangan !== '' ? $keterangan : null, $idLama]
        );
        log_aktivitas('Edit Area', $nama);
        set_flash('success', 'Area berhasil diperbarui.');
    // [CREATE] ID lama tidak ada → tambah area baru
    } else {
        jalankan(
            'INSERT INTO tb_area_parkir (id_area, nama_area, kapasitas, keterangan) VALUES (?, ?, ?, ?)',
            [$id, $nama, (int) $kapasitas, $keterangan !== '' ? $keterangan : null]
        );
        log_aktivitas('Tambah Area', $nama);
        set_flash('success', 'Area berhasil ditambahkan.');
    }

    redirect('admin/area/index.php');
}

redirect('admin/area/index.php');
