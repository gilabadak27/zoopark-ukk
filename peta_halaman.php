<?php
require_once __DIR__ . '/config/fungsi.php';

$halaman = [
    [
        'judul' => 'Login',
        'file' => 'index.php',
        'peran' => 'Publik',
        'item' => [
            ['tombol' => 'Masuk', 'baris' => 'index.php:44', 'aksi' => 'POST', 'tujuan' => 'auth/proses_login.php', 'link' => '', 'diproses' => 'csrf_guard() → ambil_satu() → cek_password() → session_regenerate_id() → dashboard_url()'],
            ['tombol' => 'Sudah login', 'baris' => 'index.php:4–5', 'aksi' => 'AUTO', 'tujuan' => 'dashboard_url()', 'link' => '', 'diproses' => 'user_login() benar → redirect ke dashboard sesuai level'],
        ],
    ],
    [
        'judul' => 'Menu sidebar (semua halaman internal)',
        'file' => 'layouts/header.php:7–29, 58',
        'peran' => 'Global',
        'item' => [
            ['tombol' => 'Admin → Dashboard/User/Tarif/Area/Pelanggan/Log/Backup', 'baris' => 'header.php:8–16', 'aksi' => 'LINK', 'tujuan' => 'admin/index.php, admin/user/index.php, admin/tarif/index.php, admin/area/index.php, admin/pelanggan/index.php, admin/log/index.php, admin/backup/index.php', 'link' => 'admin/index.php', 'diproses' => 'base_url() → halaman tujuan → require_level("Admin")'],
            ['tombol' => 'Petugas → Dashboard/Transaksi/Pembayaran/Struk/Pengaturan', 'baris' => 'header.php:17–23', 'aksi' => 'LINK', 'tujuan' => 'petugas/index.php, petugas/transaksi/index.php, petugas/pembayaran/index.php, petugas/struk/index.php, petugas/pengaturan/index.php', 'link' => 'petugas/index.php', 'diproses' => 'base_url() → halaman tujuan → require_level("Petugas")'],
            ['tombol' => 'Owner → Dashboard/Rekap', 'baris' => 'header.php:24–27', 'aksi' => 'LINK', 'tujuan' => 'owner/index.php, owner/rekap/index.php', 'link' => 'owner/index.php', 'diproses' => 'base_url() → halaman tujuan → require_level("Owner")'],
            ['tombol' => 'Keluar / Logout', 'baris' => 'header.php:58', 'aksi' => 'LINK', 'tujuan' => 'auth/logout.php', 'link' => 'auth/logout.php', 'diproses' => 'log_aktivitas("Logout") → session_destroy() → redirect index.php'],
        ],
    ],
    [
        'judul' => 'Dashboard Admin',
        'file' => 'admin/index.php',
        'peran' => 'Admin',
        'item' => [
            ['tombol' => 'Kelola User / Tarif / Area / Pelanggan', 'baris' => 'admin/index.php:31–34', 'aksi' => 'LINK', 'tujuan' => 'admin/user/index.php, admin/tarif/index.php, admin/area/index.php, admin/pelanggan/index.php', 'link' => 'admin/user/index.php', 'diproses' => 'pindah ke halaman master data'],
            ['tombol' => 'Log Aktivitas', 'baris' => 'admin/index.php:35', 'aksi' => 'LINK', 'tujuan' => 'admin/log/index.php', 'link' => 'admin/log/index.php', 'diproses' => 'ambil_log() ditampilkan di tabel log'],
            ['tombol' => 'Backup & Restore', 'baris' => 'admin/index.php:36', 'aksi' => 'LINK', 'tujuan' => 'admin/backup/index.php', 'link' => 'admin/backup/index.php', 'diproses' => 'daftar_tabel_backup() ditampilkan'],
            ['tombol' => 'Lihat semua', 'baris' => 'admin/index.php:43', 'aksi' => 'LINK', 'tujuan' => 'admin/log/index.php', 'link' => 'admin/log/index.php', 'diproses' => 'buka seluruh log aktivitas'],
        ],
    ],
    [
        'judul' => 'Dashboard Petugas',
        'file' => 'petugas/index.php',
        'peran' => 'Petugas',
        'item' => [
            ['tombol' => 'Transaksi Baru', 'baris' => 'petugas/index.php:35', 'aksi' => 'LINK', 'tujuan' => 'petugas/transaksi/tambah.php', 'link' => 'petugas/transaksi/tambah.php', 'diproses' => 'ambil_semua() master pelanggan/area/tarif'],
            ['tombol' => 'Bayar', 'baris' => 'petugas/index.php:51', 'aksi' => 'LINK', 'tujuan' => 'petugas/pembayaran/bayar.php?id=...', 'link' => 'petugas/pembayaran/index.php', 'diproses' => 'validasi_id() → ambil_satu() detail transaksi'],
        ],
    ],
    [
        'judul' => 'Dashboard Owner',
        'file' => 'owner/index.php',
        'peran' => 'Owner',
        'item' => [
            ['tombol' => 'Lihat Rekap', 'baris' => 'owner/index.php:35', 'aksi' => 'LINK', 'tujuan' => 'owner/rekap/index.php', 'link' => 'owner/rekap/index.php', 'diproses' => 'buka filter periode + ringkasan pendapatan'],
        ],
    ],
    [
        'judul' => 'Data User',
        'file' => 'admin/user/index.php + form.php + proses.php',
        'peran' => 'Admin',
        'item' => [
            ['tombol' => 'Tambah User', 'baris' => 'admin/user/index.php:32', 'aksi' => 'LINK', 'tujuan' => 'admin/user/form.php', 'link' => 'admin/user/form.php', 'diproses' => 'form mode CREATE, csrf_input()'],
            ['tombol' => 'Cari', 'baris' => 'admin/user/index.php:35, 40', 'aksi' => 'GET', 'tujuan' => 'admin/user/index.php?cari=...', 'link' => 'admin/user/index.php', 'diproses' => 'validasi_kata_kunci() → query LIKE → tampil hasil'],
            ['tombol' => 'Reset', 'baris' => 'admin/user/index.php:41', 'aksi' => 'LINK', 'tujuan' => 'admin/user/index.php', 'link' => 'admin/user/index.php', 'diproses' => 'hapus filter pencarian'],
            ['tombol' => 'Edit', 'baris' => 'admin/user/index.php:59', 'aksi' => 'LINK', 'tujuan' => 'admin/user/form.php?id=...', 'link' => 'admin/user/form.php', 'diproses' => 'data-confirm → ambil_satu() data lama'],
            ['tombol' => 'Hapus', 'baris' => 'admin/user/index.php:62', 'aksi' => 'POST', 'tujuan' => 'admin/user/proses.php (action=hapus)', 'link' => '', 'diproses' => 'hanya Petugas/Owner → csrf_guard() → larangan hapus akun sendiri → DELETE → log'],
            ['tombol' => 'Simpan', 'baris' => 'admin/user/form.php:22, 49', 'aksi' => 'POST', 'tujuan' => 'admin/user/proses.php (action=simpan)', 'link' => '', 'diproses' => 'validasi_teks/pilihan → cek duplikat → INSERT/UPDATE → log → redirect index'],
            ['tombol' => 'Batal', 'baris' => 'admin/user/form.php:50', 'aksi' => 'LINK', 'tujuan' => 'admin/user/index.php', 'link' => 'admin/user/index.php', 'diproses' => 'kembali ke daftar'],
        ],
    ],
    [
        'judul' => 'Tarif Parkir',
        'file' => 'admin/tarif/index.php + form.php + proses.php',
        'peran' => 'Admin',
        'item' => [
            ['tombol' => 'Tambah Tarif', 'baris' => 'admin/tarif/index.php:32', 'aksi' => 'LINK', 'tujuan' => 'admin/tarif/form.php', 'link' => 'admin/tarif/form.php', 'diproses' => 'form mode CREATE'],
            ['tombol' => 'Cari', 'baris' => 'admin/tarif/index.php:35, 40', 'aksi' => 'GET', 'tujuan' => 'admin/tarif/index.php?cari=...', 'link' => 'admin/tarif/index.php', 'diproses' => 'validasi_kata_kunci() → LIKE pada jenis_kendaraan/jenis_tarif'],
            ['tombol' => 'Reset', 'baris' => 'admin/tarif/index.php:41', 'aksi' => 'LINK', 'tujuan' => 'admin/tarif/index.php', 'link' => 'admin/tarif/index.php', 'diproses' => 'hapus filter'],
            ['tombol' => 'Edit', 'baris' => 'admin/tarif/index.php:60', 'aksi' => 'LINK', 'tujuan' => 'admin/tarif/form.php?id=...', 'link' => 'admin/tarif/form.php', 'diproses' => 'data-confirm → ambil_satu()'],
            ['tombol' => 'Hapus', 'baris' => 'admin/tarif/index.php:66', 'aksi' => 'POST', 'tujuan' => 'admin/tarif/proses.php (action=hapus)', 'link' => '', 'diproses' => 'validasi_id() → DELETE → log'],
            ['tombol' => 'Simpan', 'baris' => 'admin/tarif/form.php:22, 53', 'aksi' => 'POST', 'tujuan' => 'admin/tarif/proses.php (action=simpan)', 'link' => '', 'diproses' => 'validasi_pilihan() + validasi_angka() → cek kombinasi duplikat → INSERT/UPDATE'],
            ['tombol' => 'Batal', 'baris' => 'admin/tarif/form.php:54', 'aksi' => 'LINK', 'tujuan' => 'admin/tarif/index.php', 'link' => 'admin/tarif/index.php', 'diproses' => 'kembali ke daftar'],
        ],
    ],
    [
        'judul' => 'Area Parkir',
        'file' => 'admin/area/index.php + form.php + proses.php',
        'peran' => 'Admin',
        'item' => [
            ['tombol' => 'Tambah Area', 'baris' => 'admin/area/index.php:32', 'aksi' => 'LINK', 'tujuan' => 'admin/area/form.php', 'link' => 'admin/area/form.php', 'diproses' => 'id saran dari MAX(id_area)'],
            ['tombol' => 'Cari', 'baris' => 'admin/area/index.php:35, 40', 'aksi' => 'GET', 'tujuan' => 'admin/area/index.php?cari=...', 'link' => 'admin/area/index.php', 'diproses' => 'LIKE pada id_area/nama_area'],
            ['tombol' => 'Reset', 'baris' => 'admin/area/index.php:41', 'aksi' => 'LINK', 'tujuan' => 'admin/area/index.php', 'link' => 'admin/area/index.php', 'diproses' => 'hapus filter'],
            ['tombol' => 'Edit', 'baris' => 'admin/area/index.php:59', 'aksi' => 'LINK', 'tujuan' => 'admin/area/form.php?id=...', 'link' => 'admin/area/form.php', 'diproses' => 'data-confirm → ambil_satu(), id_lama disimpan'],
            ['tombol' => 'Hapus', 'baris' => 'admin/area/index.php:65', 'aksi' => 'POST', 'tujuan' => 'admin/area/proses.php (action=hapus)', 'link' => '', 'diproses' => 'validasi ID alfanumerik → DELETE → log'],
            ['tombol' => 'Simpan', 'baris' => 'admin/area/form.php:28, 53', 'aksi' => 'POST', 'tujuan' => 'admin/area/proses.php (action=simpan)', 'link' => '', 'diproses' => 'validasi ID/nama/kapasitas → cek duplikat → INSERT/UPDATE'],
            ['tombol' => 'Batal', 'baris' => 'admin/area/form.php:54', 'aksi' => 'LINK', 'tujuan' => 'admin/area/index.php', 'link' => 'admin/area/index.php', 'diproses' => 'kembali ke daftar'],
        ],
    ],
    [
        'judul' => 'Pelanggan / Kendaraan',
        'file' => 'admin/pelanggan/index.php + form.php + proses.php',
        'peran' => 'Admin',
        'item' => [
            ['tombol' => 'Tambah Pelanggan', 'baris' => 'admin/pelanggan/index.php:32', 'aksi' => 'LINK', 'tujuan' => 'admin/pelanggan/form.php', 'link' => 'admin/pelanggan/form.php', 'diproses' => 'form mode CREATE, id_manual opsional'],
            ['tombol' => 'Cari', 'baris' => 'admin/pelanggan/index.php:35, 40', 'aksi' => 'GET', 'tujuan' => 'admin/pelanggan/index.php?cari=...', 'link' => 'admin/pelanggan/index.php', 'diproses' => 'LIKE pada nama_pelanggan/no_polisi'],
            ['tombol' => 'Reset', 'baris' => 'admin/pelanggan/index.php:41', 'aksi' => 'LINK', 'tujuan' => 'admin/pelanggan/index.php', 'link' => 'admin/pelanggan/index.php', 'diproses' => 'hapus filter'],
            ['tombol' => 'Edit', 'baris' => 'admin/pelanggan/index.php:60', 'aksi' => 'LINK', 'tujuan' => 'admin/pelanggan/form.php?id=...', 'link' => 'admin/pelanggan/form.php', 'diproses' => 'data-confirm → ambil_satu()'],
            ['tombol' => 'Hapus', 'baris' => 'admin/pelanggan/index.php:66', 'aksi' => 'POST', 'tujuan' => 'admin/pelanggan/proses.php (action=hapus)', 'link' => '', 'diproses' => 'cek tb_transaksi → tolak hapus jika punya transaksi'],
            ['tombol' => 'Simpan', 'baris' => 'admin/pelanggan/form.php:22, 58', 'aksi' => 'POST', 'tujuan' => 'admin/pelanggan/proses.php (action=simpan)', 'link' => '', 'diproses' => 'validasi_plat()+pilihan → cek duplikat plat → INSERT/UPDATE'],
            ['tombol' => 'Batal', 'baris' => 'admin/pelanggan/form.php:59', 'aksi' => 'LINK', 'tujuan' => 'admin/pelanggan/index.php', 'link' => 'admin/pelanggan/index.php', 'diproses' => 'kembali ke daftar'],
        ],
    ],
    [
        'judul' => 'Log Aktivitas',
        'file' => 'admin/log/index.php',
        'peran' => 'Admin',
        'item' => [
            ['tombol' => 'Cetak', 'baris' => 'admin/log/index.php:52', 'aksi' => 'PRINT', 'tujuan' => 'window.print() via app.js', 'link' => '', 'diproses' => 'data-confirm → data-print → window.print()'],
            ['tombol' => 'Filter', 'baris' => 'admin/log/index.php:55, 76', 'aksi' => 'GET', 'tujuan' => 'admin/log/index.php?dari=&sampai=&id_user=', 'link' => 'admin/log/index.php', 'diproses' => 'validasi_rentang_tanggal() → ambil_log()'],
            ['tombol' => 'Reset', 'baris' => 'admin/log/index.php:79', 'aksi' => 'LINK', 'tujuan' => 'admin/log/index.php', 'link' => 'admin/log/index.php', 'diproses' => 'hapus filter'],
        ],
    ],
    [
        'judul' => 'Backup & Restore',
        'file' => 'admin/backup/index.php + export.php + restore.php',
        'peran' => 'Admin',
        'item' => [
            ['tombol' => 'Unduh Semua CSV (.zip)', 'baris' => 'admin/backup/index.php:21', 'aksi' => 'LINK', 'tujuan' => 'admin/backup/export.php?format=csvzip', 'link' => 'admin/backup/export.php?format=csvzip', 'diproses' => 'csv_string() + zip_tulis() → download'],
            ['tombol' => 'Unduh Semua XLSX', 'baris' => 'admin/backup/index.php:22', 'aksi' => 'LINK', 'tujuan' => 'admin/backup/export.php?format=xlsx', 'link' => 'admin/backup/export.php?format=xlsx', 'diproses' => 'xlsx_string() → download'],
            ['tombol' => 'CSV / XLSX per tabel', 'baris' => 'admin/backup/index.php:38–39', 'aksi' => 'LINK', 'tujuan' => 'admin/backup/export.php?format=csv|xlsx&tabel=...', 'link' => 'admin/backup/export.php?format=csv', 'diproses' => 'validasi tabel → download satu tabel'],
            ['tombol' => 'Periksa Berkas', 'baris' => 'admin/backup/index.php:50, 77', 'aksi' => 'POST', 'tujuan' => 'admin/backup/restore.php (action=upload)', 'link' => '', 'diproses' => 'csrf_guard() → baca_csv()/baca_xlsx() → simpan preview session'],
            ['tombol' => 'Batal', 'baris' => 'admin/backup/restore.php:130', 'aksi' => 'LINK', 'tujuan' => 'admin/backup/restore.php?batal=1 → index.php', 'link' => 'admin/backup/restore.php?batal=1', 'diproses' => 'unset($_SESSION["restore_preview"])'],
            ['tombol' => 'Jalankan Restore', 'baris' => 'admin/backup/restore.php:163, 184', 'aksi' => 'POST', 'tujuan' => 'admin/backup/restore.php (action=proses)', 'link' => '', 'diproses' => 'data-confirm → proses_restore() → log → index.php'],
        ],
    ],
    [
        'judul' => 'Transaksi (Daftar)',
        'file' => 'petugas/transaksi/index.php',
        'peran' => 'Petugas',
        'item' => [
            ['tombol' => 'Transaksi Baru', 'baris' => 'petugas/transaksi/index.php:55', 'aksi' => 'LINK', 'tujuan' => 'petugas/transaksi/tambah.php', 'link' => 'petugas/transaksi/tambah.php', 'diproses' => 'buka form transaksi masuk'],
            ['tombol' => 'Filter', 'baris' => 'petugas/transaksi/index.php:58, 71', 'aksi' => 'GET', 'tujuan' => 'petugas/transaksi/index.php?status=&cari=', 'link' => 'petugas/transaksi/index.php', 'diproses' => 'validasi_kata_kunci() → query LIKE + status'],
            ['tombol' => 'Reset', 'baris' => 'petugas/transaksi/index.php:72', 'aksi' => 'LINK', 'tujuan' => 'petugas/transaksi/index.php', 'link' => 'petugas/transaksi/index.php', 'diproses' => 'hapus filter'],
            ['tombol' => 'Nota', 'baris' => 'petugas/transaksi/index.php:98', 'aksi' => 'LINK', 'tujuan' => 'petugas/transaksi/nota.php?id=...', 'link' => 'petugas/transaksi/nota.php', 'diproses' => '[PRINT] ambil_satu() detail nota'],
            ['tombol' => 'Bayar', 'baris' => 'petugas/transaksi/index.php:101', 'aksi' => 'LINK', 'tujuan' => 'petugas/pembayaran/bayar.php?id=...', 'link' => 'petugas/pembayaran/index.php', 'diproses' => 'data-confirm → buat pembayaran'],
            ['tombol' => 'Struk', 'baris' => 'petugas/transaksi/index.php:104', 'aksi' => 'LINK', 'tujuan' => 'petugas/struk/index.php?id_pembayaran=...', 'link' => 'petugas/struk/index.php', 'diproses' => '[PRINT] buka struk pembayaran'],
        ],
    ],
    [
        'judul' => 'Transaksi (Form, Proses, Nota)',
        'file' => 'petugas/transaksi/tambah.php + proses.php + nota.php',
        'peran' => 'Petugas',
        'item' => [
            ['tombol' => 'Simpan Transaksi', 'baris' => 'petugas/transaksi/tambah.php:33, 77', 'aksi' => 'POST', 'tujuan' => 'petugas/transaksi/proses.php', 'link' => '', 'diproses' => 'validasi input → cek FK/jenis/transaksi aktif → INSERT → nota.php'],
            ['tombol' => 'Batal', 'baris' => 'petugas/transaksi/tambah.php:78', 'aksi' => 'LINK', 'tujuan' => 'petugas/transaksi/index.php', 'link' => 'petugas/transaksi/index.php', 'diproses' => 'kembali ke daftar transaksi'],
            ['tombol' => 'Proses sukses', 'baris' => 'petugas/transaksi/proses.php:61', 'aksi' => 'AUTO', 'tujuan' => 'petugas/transaksi/nota.php?id=...', 'link' => 'petugas/transaksi/nota.php', 'diproses' => 'log_aktivitas() → redirect nota'],
            ['tombol' => 'Cetak Nota', 'baris' => 'petugas/transaksi/nota.php:52', 'aksi' => 'PRINT', 'tujuan' => 'window.print() via app.js', 'link' => '', 'diproses' => 'data-confirm → data-print → window.print()'],
            ['tombol' => 'Kembali', 'baris' => 'petugas/transaksi/nota.php:53', 'aksi' => 'LINK', 'tujuan' => 'petugas/transaksi/index.php', 'link' => 'petugas/transaksi/index.php', 'diproses' => 'kembali ke daftar transaksi'],
        ],
    ],
    [
        'judul' => 'Pembayaran',
        'file' => 'petugas/pembayaran/index.php + bayar.php',
        'peran' => 'Petugas',
        'item' => [
            ['tombol' => 'Lihat Struk', 'baris' => 'petugas/pembayaran/index.php:27', 'aksi' => 'LINK', 'tujuan' => 'petugas/struk/index.php', 'link' => 'petugas/struk/index.php', 'diproses' => 'tampil riwayat struk'],
            ['tombol' => 'Proses Bayar', 'baris' => 'petugas/pembayaran/index.php:50', 'aksi' => 'LINK', 'tujuan' => 'petugas/pembayaran/bayar.php?id=...', 'link' => 'petugas/pembayaran/bayar.php', 'diproses' => 'validasi_id() → ambil_satu()'],
            ['tombol' => 'Konfirmasi Pembayaran', 'baris' => 'petugas/pembayaran/bayar.php:78, 82', 'aksi' => 'POST', 'tujuan' => 'petugas/pembayaran/bayar.php?id=...', 'link' => '', 'diproses' => 'csrf_guard() → cek status → hitung_pembayaran() → INSERT + UPDATE → struk'],
            ['tombol' => 'Batal', 'baris' => 'petugas/pembayaran/bayar.php:83', 'aksi' => 'LINK', 'tujuan' => 'petugas/pembayaran/index.php', 'link' => 'petugas/pembayaran/index.php', 'diproses' => 'kembali ke daftar pembayaran'],
        ],
    ],
    [
        'judul' => 'Cetak Struk',
        'file' => 'petugas/struk/index.php',
        'peran' => 'Petugas',
        'item' => [
            ['tombol' => 'Cetak Struk', 'baris' => 'petugas/struk/index.php:73', 'aksi' => 'PRINT', 'tujuan' => 'window.print() via app.js', 'link' => '', 'diproses' => 'data-confirm → data-print → window.print()'],
            ['tombol' => 'Kembali', 'baris' => 'petugas/struk/index.php:74', 'aksi' => 'LINK', 'tujuan' => 'petugas/struk/index.php', 'link' => 'petugas/struk/index.php', 'diproses' => 'kembali ke riwayat struk'],
            ['tombol' => 'Lihat / Cetak', 'baris' => 'petugas/struk/index.php:96', 'aksi' => 'LINK', 'tujuan' => 'petugas/struk/index.php?id_pembayaran=...', 'link' => 'petugas/struk/index.php', 'diproses' => 'ambil_satu() struk berdasarkan id_pembayaran'],
        ],
    ],
    [
        'judul' => 'Pengaturan Waktu',
        'file' => 'petugas/pengaturan/index.php',
        'peran' => 'Petugas',
        'item' => [
            ['tombol' => 'Simpan Pengaturan', 'baris' => 'petugas/pengaturan/index.php:40, 51', 'aksi' => 'POST', 'tujuan' => 'petugas/pengaturan/index.php', 'link' => '', 'diproses' => 'csrf_guard() → validasi_angka(0–240) + bilangan bulat → simpan_pengaturan() → redirect ulang'],
        ],
    ],
    [
        'judul' => 'Rekap Transaksi',
        'file' => 'owner/rekap/index.php',
        'peran' => 'Owner',
        'item' => [
            ['tombol' => 'Cetak Rekap', 'baris' => 'owner/rekap/index.php:67', 'aksi' => 'PRINT', 'tujuan' => 'window.print() via app.js', 'link' => '', 'diproses' => 'data-confirm → data-print → window.print()'],
            ['tombol' => 'Tampilkan', 'baris' => 'owner/rekap/index.php:70, 98', 'aksi' => 'GET', 'tujuan' => 'owner/rekap/index.php?dari=&sampai=&status=&id_petugas=', 'link' => 'owner/rekap/index.php', 'diproses' => 'validasi_rentang_tanggal() → query BETWEEN → ringkasan'],
            ['tombol' => 'Reset', 'baris' => 'owner/rekap/index.php:99', 'aksi' => 'LINK', 'tujuan' => 'owner/rekap/index.php', 'link' => 'owner/rekap/index.php', 'diproses' => 'kembali ke periode default'],
        ],
    ],
    [
        'judul' => 'Event JavaScript global',
        'file' => 'assets/js/app.js',
        'peran' => 'Global',
        'item' => [
            ['tombol' => 'data-confirm', 'baris' => 'app.js:3–6', 'aksi' => 'JS', 'tujuan' => 'window.confirm()', 'link' => '', 'diproses' => 'batal → event.preventDefault(), lanjut → pindah/submit'],
            ['tombol' => 'data-print', 'baris' => 'app.js:8–12', 'aksi' => 'PRINT', 'tujuan' => 'window.print()', 'link' => '', 'diproses' => 'cetak halaman tanpa pindah URL'],
            ['tombol' => 'data-min-cari', 'baris' => 'app.js:20–28', 'aksi' => 'JS', 'tujuan' => 'alert()', 'link' => '', 'diproses' => 'keyword < 2 karakter → submit dibatalkan'],
            ['tombol' => 'data-rentang', 'baris' => 'app.js:30–38', 'aksi' => 'JS', 'tujuan' => 'alert()', 'link' => '', 'diproses' => 'tanggal akhir < tanggal mulai → submit dibatalkan'],
            ['tombol' => 'data-confirm pada form', 'baris' => 'app.js:40–43', 'aksi' => 'JS', 'tujuan' => 'window.confirm()', 'link' => '', 'diproses' => 'konfirmasi sebelum form dikirim'],
            ['tombol' => '.alert auto-hide', 'baris' => 'app.js:46–51', 'aksi' => 'JS', 'tujuan' => 'opacity = 0', 'link' => '', 'diproses' => 'flash memudar setelah 6 detik'],
        ],
    ],
];

$warnaAksi = [
    'POST' => 'merah',
    'GET' => 'hijau',
    'LINK' => 'hijau',
    'PRINT' => 'kuning',
    'JS' => 'ungu',
    'AUTO' => 'abu',
];
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Peta Halaman Interaktif - Parkir Gembiraloka</title>
<style>
:root {
    --biru: #607a4d;
    --hijau: #718b5b;
    --merah: #dc2626;
    --kuning: #d97706;
    --ungu: #7c3aed;
    --abu: #64748b;
    --garis: #e2e8f0;
    --latar: #f1f5f9;
}
* { box-sizing: border-box; }
body { margin: 0; font-family: "Segoe UI", Arial, sans-serif; background: var(--latar); color: #1e293b; }
.wrap { max-width: 1180px; margin: 0 auto; padding: 28px 18px 60px; }
h1 { margin: 0 0 4px; font-size: 26px; color: #405637; }
.sub { margin: 0 0 20px; color: #64748b; font-size: 14px; }
.toolbar { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; background: #fff; border: 1px solid var(--garis); border-radius: 12px; padding: 14px; margin-bottom: 16px; }
.toolbar input, .toolbar select { padding: 9px 11px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; }
.toolbar input { flex: 1 1 280px; }
.toolbar button { padding: 9px 13px; border: 0; border-radius: 8px; background: var(--biru); color: #fff; cursor: pointer; font-size: 14px; }
.toolbar button.simple { background: #e2e8f0; color: #334155; }
.info { margin-left: auto; font-size: 13px; color: #64748b; }
.halaman { background: #fff; border: 1px solid var(--garis); border-radius: 12px; margin-bottom: 12px; overflow: hidden; }
.card-head { width: 100%; display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 14px 16px; background: #f8fafc; border: 0; cursor: pointer; text-align: left; font-size: 15px; }
.card-head strong { color: #405637; }
.card-head small { display: block; margin-top: 2px; color: #64748b; font-family: Consolas, monospace; font-size: 12px; }
.panah { transition: transform .2s; color: #64748b; }
.card-head[aria-expanded="false"] .panah { transform: rotate(-90deg); }
.peran { padding: 3px 9px; border-radius: 999px; background: #ede9fe; color: #5b21b6; font-size: 11px; font-weight: 700; }
.isi { padding: 0 16px 14px; overflow-x: auto; }
table { width: 100%; border-collapse: collapse; font-size: 13px; }
th, td { padding: 9px 10px; border-bottom: 1px solid var(--garis); text-align: left; vertical-align: top; }
th { color: #475569; font-size: 12px; }
tr.baris:last-child td { border-bottom: 0; }
code { font-family: Consolas, monospace; font-size: 12px; color: #0f172a; background: #f1f5f9; padding: 2px 5px; border-radius: 5px; }
a { color: var(--biru); text-decoration: none; }
a:hover { text-decoration: underline; }
.badge { display: inline-block; padding: 3px 8px; border-radius: 6px; color: #fff; font-size: 11px; font-weight: 700; }
.merah { background: var(--merah); }
.biru { background: var(--biru); }
.hijau { background: var(--hijau); }
.kuning { background: var(--kuning); }
.ungu { background: var(--ungu); }
.abu { background: var(--abu); }
.kosong { padding: 30px; text-align: center; color: #64748b; background: #fff; border: 1px dashed #cbd5e1; border-radius: 12px; }
[hidden] { display: none !important; }
@media (max-width: 720px) {
    .info { margin-left: 0; width: 100%; }
    .card-head { align-items: flex-start; }
}
</style>
</head>
<body>
<div class="wrap">
    <h1>Peta Halaman Interaktif</h1>
    <p class="sub">Klik tombol/menu pada aplikasi → lihat file tujuan dan fungsi yang dipanggil. Gunakan filter peran, pencarian, dan buka/tutup kartu.</p>

    <div class="toolbar">
        <input id="cari" type="search" placeholder="Cari tombol, file, tujuan, atau fungsi...">
        <select id="peran">
            <option value="Semua">Semua peran</option>
            <option value="Admin">Admin</option>
            <option value="Petugas">Petugas</option>
            <option value="Owner">Owner</option>
            <option value="Publik">Publik</option>
            <option value="Global">Global</option>
        </select>
        <button id="bukaSemua" type="button">Buka semua</button>
        <button id="tutupSemua" type="button" class="simple">Tutup semua</button>
        <span id="info" class="info"></span>
    </div>

    <div id="daftar">
        <?php foreach ($halaman as $page): ?>
            <?php
            $teksPage = $page['judul'] . ' ' . $page['file'];
            foreach ($page['item'] as $item) {
                $teksPage .= ' ' . $item['tombol'] . ' ' . $item['baris'] . ' ' . $item['aksi'] . ' ' . $item['tujuan'] . ' ' . $item['diproses'];
            }
            ?>
            <section class="halaman" data-peran="<?= e($page['peran']) ?>">
                <button class="card-head" type="button" aria-expanded="true">
                    <span>
                        <strong><?= e($page['judul']) ?></strong>
                        <small><?= e($page['file']) ?></small>
                    </span>
                    <span style="display:flex;align-items:center;gap:10px">
                        <span class="peran"><?= e($page['peran']) ?></span>
                        <span class="panah">▾</span>
                    </span>
                </button>
                <div class="isi">
                    <table>
                        <thead>
                        <tr><th>Tombol / Menu</th><th>Baris</th><th>Jenis</th><th>Menuju</th><th>Diproses oleh</th></tr>
                        </thead>
                        <tbody>
                        <?php foreach ($page['item'] as $item): ?>
                            <?php $warna = $warnaAksi[$item['aksi']] ?? 'abu'; ?>
                            <tr class="baris" data-teks="<?= e(strtolower($teksPage)) ?>">
                                <td><strong><?= e($item['tombol']) ?></strong></td>
                                <td><code><?= e($item['baris']) ?></code></td>
                                <td><span class="badge <?= e($warna) ?>"><?= e($item['aksi']) ?></span></td>
                                <td>
                                    <?php if ($item['link'] !== ''): ?>
                                        <a href="<?= base_url($item['link']) ?>"><?= e($item['tujuan']) ?></a>
                                    <?php else: ?>
                                        <code><?= e($item['tujuan']) ?></code>
                                    <?php endif; ?>
                                </td>
                                <td><?= e($item['diproses']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        <?php endforeach; ?>
    </div>
    <div id="kosong" class="kosong" hidden>Tidak ada data yang cocok dengan filter.</div>
</div>

<script>
(function () {
    const cari = document.getElementById('cari');
    const peran = document.getElementById('peran');
    const info = document.getElementById('info');
    const kosong = document.getElementById('kosong');
    const kartu = Array.prototype.slice.call(document.querySelectorAll('.halaman'));

    function terapkanFilter() {
        const kata = cari.value.toLowerCase().trim().split(/\s+/).filter(Boolean);
        const role = peran.value;
        let halamanTampil = 0;
        let barisTampil = 0;

        kartu.forEach(function (item) {
            const cocokPeran = role === 'Semua' || item.dataset.peran === role || item.dataset.peran === 'Global';
            let adaBaris = false;

            item.querySelectorAll('.baris').forEach(function (baris) {
                const isi = baris.dataset.teks;
                const cocokKata = kata.every(function (k) {
                    return isi.indexOf(k) !== -1;
                });
                const tampil = cocokPeran && cocokKata;
                baris.hidden = !tampil;
                if (tampil) {
                    adaBaris = true;
                    barisTampil++;
                }
            });

            item.hidden = !adaBaris;
            if (adaBaris) {
                halamanTampil++;
            }
        });

        kosong.hidden = halamanTampil > 0;
        info.textContent = 'Menampilkan ' + halamanTampil + ' halaman / ' + barisTampil + ' entri.';
    }

    cari.addEventListener('input', terapkanFilter);
    peran.addEventListener('change', terapkanFilter);

    document.querySelectorAll('.card-head').forEach(function (head) {
        head.addEventListener('click', function () {
            const isi = head.nextElementSibling;
            const buka = isi.hidden;
            isi.hidden = !buka;
            head.setAttribute('aria-expanded', String(buka));
        });
    });

    document.getElementById('bukaSemua').addEventListener('click', function () {
        kartu.forEach(function (item) {
            if (item.hidden) {
                return;
            }
            item.querySelector('.isi').hidden = false;
            item.querySelector('.card-head').setAttribute('aria-expanded', 'true');
        });
    });

    document.getElementById('tutupSemua').addEventListener('click', function () {
        kartu.forEach(function (item) {
            item.querySelector('.isi').hidden = true;
            item.querySelector('.card-head').setAttribute('aria-expanded', 'false');
        });
    });

    terapkanFilter();
})();
</script>
</body>
</html>
