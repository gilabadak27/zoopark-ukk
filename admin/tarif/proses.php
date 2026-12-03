<?php
require_once __DIR__ . '/../../config/fungsi.php';
require_level('Admin');
csrf_guard();

$action = $_POST['action'] ?? '';
$id = filter_var($_POST['id'] ?? 0, FILTER_VALIDATE_INT) ?: 0;
$tujuanForm = 'admin/tarif/form.php' . ($id > 0 ? '?id=' . $id : '');

// [DELETE] Hapus tarif setelah ID tervalidasi
if ($action === 'hapus') {
    validasi_gagal([validasi_id($id, 'ID tarif')], 'admin/tarif/index.php');

    jalankan('DELETE FROM tb_tarif WHERE id_tarif = ?', [$id]);
    log_aktivitas('Hapus Tarif', 'ID tarif: ' . $id);
    set_flash('success', 'Tarif berhasil dihapus.');
    redirect('admin/tarif/index.php');
}

// [CREATE / UPDATE] Simpan tarif: validasi jenis kendaraan + angka + cek duplikat
if ($action === 'simpan') {
    $jenisKendaraan = $_POST['jenis_kendaraan'] ?? '';
    $tarifPerJam = $_POST['tarif_per_jam'] ?? '';

    validasi_gagal([
        validasi_pilihan($jenisKendaraan, ['motor', 'mobil', 'lainnya'], 'Jenis kendaraan'),
        validasi_angka($tarifPerJam, 'Tarif per jam', 0, 100000000),
    ], $tujuanForm);

    $ada = ambil_satu(
        'SELECT COUNT(*) AS jumlah FROM tb_tarif WHERE jenis_kendaraan = ? AND id_tarif <> ?',
        [$jenisKendaraan, $id]
    )['jumlah'];

    if ($ada > 0) {
        set_flash('danger', 'Tarif untuk jenis kendaraan tersebut sudah ada.');
        redirect($tujuanForm);
    }

    // [UPDATE] ID ada → perbarui tarif lama
    if ($id > 0) {
        $tarifLama = ambil_satu('SELECT id_tarif FROM tb_tarif WHERE id_tarif = ?', [$id]);
        if (!$tarifLama) {
            set_flash('danger', 'Tarif tidak ditemukan.');
            redirect('admin/tarif/index.php');
        }
        jalankan(
            'UPDATE tb_tarif SET jenis_kendaraan = ?, tarif_per_jam = ? WHERE id_tarif = ?',
            [$jenisKendaraan, (float) $tarifPerJam, $id]
        );
        log_aktivitas('Edit Tarif', $jenisKendaraan);
        set_flash('success', 'Tarif berhasil diperbarui.');
    // [CREATE] ID kosong → tambah tarif baru
    } else {
        jalankan(
            'INSERT INTO tb_tarif (jenis_kendaraan, tarif_per_jam) VALUES (?, ?)',
            [$jenisKendaraan, (float) $tarifPerJam]
        );
        log_aktivitas('Tambah Tarif', $jenisKendaraan);
        set_flash('success', 'Tarif berhasil ditambahkan.');
    }

    redirect('admin/tarif/index.php');
}

redirect('admin/tarif/index.php');
