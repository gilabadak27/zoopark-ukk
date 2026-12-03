<?php
require_once __DIR__ . '/../../config/fungsi.php';
require_level('Petugas');
csrf_guard();

// [CREATE] Simpan transaksi masuk: validasi input → cek FK → cek transaksi aktif → INSERT
$idKendaraan = $_POST['id_kendaraan'] ?? 0;
$idArea = $_POST['id_area'] ?? 0;
$idTarif = $_POST['id_tarif'] ?? 0;
$waktuMasuk = trim($_POST['waktu_masuk'] ?? '');

// [VALIDASI] Field wajib + waktu masuk tidak boleh di masa depan
$pesan = [
    validasi_id($idKendaraan, 'Kendaraan'),
    validasi_id($idArea, 'Area parkir'),
    validasi_id($idTarif, 'Tarif'),
    validasi_waktu($waktuMasuk, 'Waktu masuk'),
];
if (validasi_waktu($waktuMasuk, 'Waktu masuk') === null && strtotime(str_replace('T', ' ', $waktuMasuk)) > strtotime('+1 minute')) {
    $pesan[] = 'Waktu masuk tidak boleh di masa depan.';
}
validasi_gagal($pesan, 'petugas/transaksi/tambah.php');

$idKendaraan = (int) $idKendaraan;
$idArea = (int) $idArea;
$idTarif = (int) $idTarif;
$waktuMasuk = str_replace('T', ' ', $waktuMasuk);

$kendaraan = ambil_satu('SELECT id_kendaraan, plat_nomor, jenis_kendaraan FROM tb_kendaraan WHERE id_kendaraan = ?', [$idKendaraan]);
$area = ambil_satu('SELECT id_area FROM tb_area_parkir WHERE id_area = ?', [$idArea]);
$tarif = ambil_satu('SELECT id_tarif, jenis_kendaraan FROM tb_tarif WHERE id_tarif = ?', [$idTarif]);

if (!$kendaraan || !$area || !$tarif) {
    set_flash('danger', 'Data kendaraan, area, atau tarif tidak ditemukan.');
    redirect('petugas/transaksi/tambah.php');
}

if (strtolower($kendaraan['jenis_kendaraan']) !== strtolower($tarif['jenis_kendaraan'])) {
    set_flash('danger', 'Jenis tarif harus sesuai dengan jenis kendaraan.');
    redirect('petugas/transaksi/tambah.php');
}

$sudahAktif = ambil_satu("SELECT COUNT(*) AS jumlah FROM tb_transaksi WHERE id_kendaraan = ? AND status = 'masuk'", [$idKendaraan])['jumlah'];
if ($sudahAktif > 0) {
    set_flash('warning', 'Kendaraan ini masih memiliki transaksi aktif. Silakan lakukan pembayaran terlebih dahulu.');
    redirect('petugas/transaksi/index.php');
}

// [CREATE] INSERT ke tb_transaksi dengan status 'masuk'
jalankan(
    "INSERT INTO tb_transaksi (id_kendaraan, id_area, id_tarif, id_user, waktu_masuk, status)
     VALUES (?, ?, ?, ?, ?, 'masuk')",
    [$idKendaraan, $idArea, $idTarif, (int) $_SESSION['user']['id_user'], date('Y-m-d H:i:s', strtotime($waktuMasuk))]
);

$idTransaksi = $pdo->lastInsertId();
log_aktivitas('Tambah Transaksi', 'No. polisi ' . $kendaraan['plat_nomor']);
set_flash('success', 'Transaksi masuk berhasil disimpan.');
redirect('petugas/transaksi/index.php');
