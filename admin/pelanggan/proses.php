<?php
require_once __DIR__ . '/../../config/fungsi.php';
require_level('Admin');
csrf_guard();

$action = $_POST['action'] ?? '';
$id = filter_var($_POST['id'] ?? 0, FILTER_VALIDATE_INT) ?: 0;
$tujuanForm = 'admin/pelanggan/form.php' . ($id > 0 ? '?id=' . $id : '');

// [DELETE] Hapus pelanggan: validasi ID + cek transaksi terkait
if ($action === 'hapus') {
    validasi_gagal([validasi_id($id, 'ID pelanggan')], 'admin/pelanggan/index.php');

    $terpakai = ambil_satu('SELECT COUNT(*) AS jumlah FROM tb_transaksi WHERE id_kendaraan = ?', [$id])['jumlah'];
    if ($terpakai > 0) {
        set_flash('warning', 'Pelanggan tidak dapat dihapus karena sudah memiliki transaksi.');
    } else {
        jalankan('DELETE FROM tb_kendaraan WHERE id_kendaraan = ?', [$id]);
        log_aktivitas('Hapus Pelanggan', 'ID pelanggan: ' . $id);
        set_flash('success', 'Pelanggan berhasil dihapus.');
    }
    redirect('admin/pelanggan/index.php');
}

// [CREATE / UPDATE] Simpan pelanggan: validasi nama/plat/jenis + cek duplikat plat
if ($action === 'simpan') {
    $nama = trim($_POST['nama_pelanggan'] ?? '');
    $noPolisi = strtoupper(trim($_POST['no_polisi'] ?? ''));
    $jenis = strtolower($_POST['jenis_kendaraan'] ?? '');

    validasi_gagal([
        validasi_teks($nama, 'Nama pelanggan', 2, 100),
        validasi_plat($noPolisi, 'Nomor polisi'),
        validasi_pilihan($jenis, ['motor', 'mobil', 'lainnya'], 'Jenis kendaraan'),
    ], $tujuanForm);

    $ada = ambil_satu(
        'SELECT COUNT(*) AS jumlah FROM tb_kendaraan WHERE plat_nomor = ? AND id_kendaraan <> ?',
        [$noPolisi, $id]
    )['jumlah'];

    if ($ada > 0) {
        set_flash('danger', 'Nomor polisi sudah terdaftar.');
        redirect($tujuanForm);
    }

    // [UPDATE] ID ada → perbarui data pelanggan
    if ($id > 0) {
        $pelangganLama = ambil_satu('SELECT id_kendaraan FROM tb_kendaraan WHERE id_kendaraan = ?', [$id]);
        if (!$pelangganLama) {
            set_flash('danger', 'Pelanggan tidak ditemukan.');
            redirect('admin/pelanggan/index.php');
        }
        jalankan(
            'UPDATE tb_kendaraan SET pemilik = ?, plat_nomor = ?, jenis_kendaraan = ? WHERE id_kendaraan = ?',
            [$nama, $noPolisi, $jenis, $id]
        );
        log_aktivitas('Edit Pelanggan', $nama . ' (' . $noPolisi . ')');
        set_flash('success', 'Pelanggan berhasil diperbarui.');
        redirect('admin/pelanggan/index.php');
    }

    // [CREATE] ID manual opsional; kosong → auto increment / MAX+1
    $idManual = $_POST['id_manual'] ?? '';
    if (trim((string) $idManual) !== '') {
        validasi_gagal([validasi_id($idManual, 'ID pelanggan')], 'admin/pelanggan/form.php');
        $idManual = (int) $idManual;
    } else {
        $idManual = 0;
    }

    if ($idManual > 0) {
        $adaId = ambil_satu('SELECT COUNT(*) AS jumlah FROM tb_kendaraan WHERE id_kendaraan = ?', [$idManual])['jumlah'];
        if ($adaId > 0) {
            set_flash('danger', 'ID pelanggan sudah digunakan.');
            redirect('admin/pelanggan/form.php');
        }
        jalankan(
            'INSERT INTO tb_kendaraan (id_kendaraan, pemilik, plat_nomor, jenis_kendaraan) VALUES (?, ?, ?, ?)',
            [$idManual, $nama, $noPolisi, $jenis]
        );
    } else {
        $kolom = ambil_satu(
            "SELECT EXTRA FROM information_schema.COLUMNS
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'tb_kendaraan' AND COLUMN_NAME = 'id_kendaraan'"
        );
        if ($kolom && stripos($kolom['EXTRA'], 'auto_increment') !== false) {
            jalankan(
                'INSERT INTO tb_kendaraan (pemilik, plat_nomor, jenis_kendaraan) VALUES (?, ?, ?)',
                [$nama, $noPolisi, $jenis]
            );
        } else {
            $idBaru = ambil_satu('SELECT COALESCE(MAX(id_kendaraan), 0) + 1 AS id_baru FROM tb_kendaraan')['id_baru'];
            jalankan(
                'INSERT INTO tb_kendaraan (id_kendaraan, pemilik, plat_nomor, jenis_kendaraan) VALUES (?, ?, ?, ?)',
                [$idBaru, $nama, $noPolisi, $jenis]
            );
        }
    }

    log_aktivitas('Tambah Pelanggan', $nama . ' (' . $noPolisi . ')');
    set_flash('success', 'Pelanggan berhasil ditambahkan.');
    redirect('admin/pelanggan/index.php');
}

redirect('admin/pelanggan/index.php');
