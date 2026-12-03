<?php
// [BOOTSTRAP] Koneksi database + session dipakai seluruh halaman
require_once __DIR__ . '/koneksi.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$appRoot = str_replace('\\', '/', realpath(__DIR__ . '/..'));
$docRoot = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'] ?? ''));
define('BASE_PATH', ($docRoot !== '' && str_starts_with($appRoot, $docRoot)) ? substr($appRoot, strlen($docRoot)) . '/' : '/');

function base_url(string $path = ''): string
{
    return BASE_PATH . ltrim($path, '/');
}

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): void
{
    header('Location: ' . base_url($path));
    exit;
}

function set_flash(string $jenis, string $pesan): void
{
    if (!isset($_SESSION['flash']) || !is_array($_SESSION['flash']) || isset($_SESSION['flash']['jenis'])) {
        $_SESSION['flash'] = [];
    }
    $_SESSION['flash'][] = ['jenis' => $jenis, 'pesan' => $pesan];
}

function tampil_flash(): void
{
    if (empty($_SESSION['flash']) || !is_array($_SESSION['flash'])) {
        unset($_SESSION['flash']);
        return;
    }

    $daftarFlash = isset($_SESSION['flash']['jenis']) ? [$_SESSION['flash']] : $_SESSION['flash'];
    unset($_SESSION['flash']);

    foreach ($daftarFlash as $flash) {
        if (!is_array($flash)) {
            continue;
        }
        $jenis = $flash['jenis'] ?? 'info';
        $pesan = $flash['pesan'] ?? '';
        echo '<div class="alert alert-' . e($jenis) . '">' . e($pesan) . '</div>';
    }
}

// [VALIDASI] Helper validasi input untuk operasi TAMBAH / EDIT / CARI / FILTER
function validasi_teks($nilai, string $label, int $min = 1, int $max = 255): ?string
{
    $nilai = is_scalar($nilai) ? trim((string) $nilai) : '';
    $panjang = function_exists('mb_strlen') ? mb_strlen($nilai, 'UTF-8') : strlen($nilai);

    if ($min > 0 && $panjang === 0) {
        return $label . ' wajib diisi.';
    }
    if ($min > 0 && $panjang < $min) {
        return $label . ' minimal ' . $min . ' karakter.';
    }
    if ($panjang > $max) {
        return $label . ' maksimal ' . $max . ' karakter.';
    }
    return null;
}

function validasi_angka($nilai, string $label, $min = null, $max = null): ?string
{
    if (!is_numeric($nilai)) {
        return $label . ' harus berupa angka.';
    }
    if ($min !== null && (float) $nilai < (float) $min) {
        return $label . ' minimal ' . $min . '.';
    }
    if ($max !== null && (float) $nilai > (float) $max) {
        return $label . ' maksimal ' . $max . '.';
    }
    return null;
}

function validasi_pilihan($nilai, array $pilihan, string $label): ?string
{
    if (!is_string($nilai) || !in_array($nilai, $pilihan, true)) {
        return $label . ' tidak valid.';
    }
    return null;
}

function validasi_id($nilai, string $label): ?string
{
    $id = filter_var($nilai, FILTER_VALIDATE_INT);
    if ($id === false || $id <= 0) {
        return $label . ' tidak valid.';
    }
    return null;
}

function validasi_tanggal($nilai, string $label): ?string
{
    $tanggal = is_string($nilai) ? trim($nilai) : '';
    $parsed = DateTime::createFromFormat('!Y-m-d', $tanggal);
    if (!$parsed || $parsed->format('Y-m-d') !== $tanggal) {
        return $label . ' tidak valid (format YYYY-MM-DD).';
    }
    return null;
}

function validasi_waktu($nilai, string $label): ?string
{
    $waktu = is_string($nilai) ? trim($nilai) : '';
    if ($waktu === '') {
        return $label . ' wajib diisi.';
    }
    $parsed = DateTime::createFromFormat('Y-m-d H:i:s', str_replace('T', ' ', $waktu))
        ?: DateTime::createFromFormat('Y-m-d H:i', str_replace('T', ' ', $waktu));
    $errors = DateTime::getLastErrors();
    if (!$parsed || ($errors && ($errors['warning_count'] > 0 || $errors['error_count'] > 0))) {
        return $label . ' tidak valid.';
    }
    return null;
}

function validasi_plat($nilai, string $label): ?string
{
    $plat = is_string($nilai) ? trim($nilai) : '';
    if (!preg_match('/^(?=.*[A-Za-z])(?=.*\d)[A-Za-z0-9\s.]{3,15}$/', $plat)) {
        return $label . ' harus berisi huruf dan angka (maksimal 15 karakter).';
    }
    return null;
}

function validasi_kata_kunci($nilai, string $label = 'Kata kunci', int $min = 2, int $max = 100): ?string
{
    $kata = is_string($nilai) ? trim($nilai) : '';
    if ($kata === '') {
        return null;
    }
    return validasi_teks($kata, $label, $min, $max);
}

function validasi_rentang_tanggal($dari, $sampai): ?string
{
    $pesanDari = validasi_tanggal($dari, 'Tanggal mulai');
    if ($pesanDari) {
        return $pesanDari;
    }
    $pesanSampai = validasi_tanggal($sampai, 'Tanggal akhir');
    if ($pesanSampai) {
        return $pesanSampai;
    }
    if (strtotime($sampai) < strtotime($dari)) {
        return 'Tanggal akhir tidak boleh sebelum tanggal mulai.';
    }
    return null;
}

// [VALIDASI] Jika ada error: simpan flash danger lalu redirect kembali ke form/halaman asal
function validasi_gagal(array $pesan, string $tujuan): void
{
    $ada = false;
    foreach ($pesan as $item) {
        if ($item !== null && $item !== '') {
            set_flash('danger', $item);
            $ada = true;
        }
    }
    if ($ada) {
        redirect($tujuan);
    }
}

// [KEAMANAN] Token CSRF untuk semua form SIMPAN / HAPUS / BAYAR / RESTORE
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_input(): void
{
    echo '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function csrf_guard(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        http_response_code(400);
        die('Permintaan tidak valid (token CSRF tidak cocok). <a href="javascript:history.back()">Kembali</a>');
    }
}

// [AUTENTIKASI] Cek login + level user sebelum mengakses modul
function user_login(): bool
{
    return isset($_SESSION['user']['id_user'], $_SESSION['user']['username'], $_SESSION['user']['level']);
}

function level_login(): ?string
{
    return $_SESSION['user']['level'] ?? null;
}

function dashboard_url(): string
{
    return match (level_login()) {
        'Admin' => 'admin/index.php',
        'Petugas' => 'petugas/index.php',
        'Owner' => 'owner/index.php',
        default => 'index.php',
    };
}

function require_level(string $level): void
{
    if (!user_login()) {
        redirect('index.php');
    }
    if (level_login() !== $level) {
        redirect(dashboard_url());
    }
}

// [READ] SELECT banyak baris (daftar tabel, hasil pencarian, rekap)
function ambil_semua(string $sql, array $params = []): array
{
    global $pdo;
    $statement = $pdo->prepare($sql);
    $statement->execute($params);
    return $statement->fetchAll();
}

// [READ] SELECT satu baris (detail edit, nota, struk, cek duplikat)
function ambil_satu(string $sql, array $params = [])
{
    global $pdo;
    $statement = $pdo->prepare($sql);
    $statement->execute($params);
    return $statement->fetch();
}

// [CREATE / UPDATE / DELETE] Eksekusi INSERT, UPDATE, DELETE via prepared statement
function jalankan(string $sql, array $params = []): int
{
    global $pdo;
    $statement = $pdo->prepare($sql);
    $statement->execute($params);
    return $statement->rowCount();
}

function kolom_tabel(string $tabel): array
{
    static $cache = [];
    if (!isset($cache[$tabel])) {
        $baris = ambil_semua(
            'SELECT COLUMN_NAME FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?',
            [$tabel]
        );
        $cache[$tabel] = array_column($baris, 'COLUMN_NAME');
    }
    return $cache[$tabel];
}

// [LOG] Catat aktivitas CRUD / bayar / login ke tb_log_aktivitas
function log_aktivitas(string $aktivitas, string $detail = ''): void
{
    if (!user_login()) {
        return;
    }

    $kolom = kolom_tabel('tb_log_aktivitas');
    $kolomWaktu = in_array('waktu', $kolom, true)
        ? 'waktu'
        : (in_array('waktu_aktivitas', $kolom, true) ? 'waktu_aktivitas' : null);
    $kolomAktivitas = in_array('aktivitas', $kolom, true)
        ? 'aktivitas'
        : (in_array('aksi', $kolom, true) ? 'aksi' : null);

    if ($kolomWaktu === null || $kolomAktivitas === null) {
        throw new RuntimeException('Struktur tabel tb_log_aktivitas tidak mendukung pencatatan aktivitas.');
    }

    $kolomInsert = [];
    $nilaiInsert = [];
    $params = [];

    if (in_array('id_user', $kolom, true)) {
        $kolomInsert[] = 'id_user';
        $nilaiInsert[] = '?';
        $params[] = $_SESSION['user']['id_user'];
    }
    if ($kolomAktivitas === 'aksi' && in_array('username', $kolom, true)) {
        $kolomInsert[] = 'username';
        $nilaiInsert[] = '?';
        $params[] = $_SESSION['user']['username'];
    }
    $kolomInsert[] = $kolomAktivitas;
    $nilaiInsert[] = '?';
    $params[] = $aktivitas;

    $kolomDetail = in_array('detail', $kolom, true)
        ? 'detail'
        : (in_array('keterangan', $kolom, true) ? 'keterangan' : null);
    if ($kolomDetail !== null) {
        $kolomInsert[] = $kolomDetail;
        $nilaiInsert[] = '?';
        $params[] = $detail;
    }
    if (in_array('modul', $kolom, true)) {
        $kolomInsert[] = 'modul';
        $nilaiInsert[] = '?';
        $params[] = 'Parkir Gembiraloka';
    }

    $kolomInsert[] = $kolomWaktu;
    $nilaiInsert[] = 'NOW()';

    jalankan(
        'INSERT INTO tb_log_aktivitas (' . implode(', ', $kolomInsert) . ')
         VALUES (' . implode(', ', $nilaiInsert) . ')',
        $params
    );
}

function ambil_log(string $filter = '', array $params = [], int $batas = 300): array
{
    $kolom = kolom_tabel('tb_log_aktivitas');
    $kolomWaktu = in_array('waktu', $kolom, true)
        ? 'waktu'
        : (in_array('waktu_aktivitas', $kolom, true) ? 'waktu_aktivitas' : null);
    $kolomAktivitas = in_array('aktivitas', $kolom, true)
        ? 'aktivitas'
        : (in_array('aksi', $kolom, true) ? 'aksi' : null);

    if ($kolomWaktu === null || $kolomAktivitas === null) {
        throw new RuntimeException('Struktur tabel tb_log_aktivitas tidak mendukung pembacaan aktivitas.');
    }

    $sql = 'SELECT l.' . $kolomWaktu . ' AS waktu, ';
    if (in_array('id_user', $kolom, true)) {
        $sql .= (in_array('username', $kolom, true) ? 'COALESCE(l.username, u.username)' : 'u.username');
        $sql .= ' AS username, u.role AS level, ';
    } else {
        $sql .= (in_array('username', $kolom, true) ? 'l.username' : 'NULL') . ' AS username, NULL AS level, ';
    }
    $kolomDetail = in_array('detail', $kolom, true)
        ? 'detail'
        : (in_array('keterangan', $kolom, true) ? 'keterangan' : null);
    $sql .= 'l.' . $kolomAktivitas . ' AS aktivitas, ';
    $sql .= $kolomDetail !== null ? 'l.' . $kolomDetail : "''";
    $sql .= ' AS detail FROM tb_log_aktivitas l';
    if (in_array('id_user', $kolom, true)) {
        $sql .= ' LEFT JOIN tb_user u ON u.id_user = l.id_user';
    }

    if ($filter !== '') {
        $sql .= ' WHERE ' . $filter;
    }
    $sql .= ' ORDER BY l.' . $kolomWaktu . ' DESC LIMIT ' . max(1, $batas);

    return ambil_semua($sql, $params);
}

function hash_password(string $password): string
{
    $kolom = ambil_satu(
        "SELECT CHARACTER_MAXIMUM_LENGTH AS panjang FROM information_schema.COLUMNS
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'tb_user' AND COLUMN_NAME = 'password'"
    );
    if ($kolom && (int) $kolom['panjang'] < 60) {
        return $password;
    }
    return password_hash($password, PASSWORD_DEFAULT);
}

function cek_password(string $password, string $tersimpan): bool
{
    if (str_starts_with($tersimpan, '$2y$') || str_starts_with($tersimpan, '$argon')) {
        return password_verify($password, $tersimpan);
    }
    return hash_equals($tersimpan, $password);
}

function rupiah($nilai): string
{
    return 'Rp ' . number_format((float) $nilai, 0, ',', '.');
}

function format_waktu($waktu): string
{
    if (!$waktu) {
        return '-';
    }
    return date('d/m/Y H:i', strtotime($waktu));
}

function pastikan_pengaturan(): void
{
    global $pdo;
    static $siap = false;
    if ($siap) {
        return;
    }
    try {
        $pdo->exec(
            'CREATE TABLE IF NOT EXISTS tb_pengaturan (
                nama varchar(50) NOT NULL,
                nilai varchar(100) DEFAULT NULL,
                PRIMARY KEY (nama)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4'
        );
        $pdo->exec("INSERT IGNORE INTO tb_pengaturan (nama, nilai) VALUES ('grace_menit', '10')");
        $siap = true;
    } catch (PDOException $exception) {
    }
}

function pengaturan(string $nama, $default = null)
{
    pastikan_pengaturan();
    if (!isset($GLOBALS['parkir_pengaturan'])) {
        $GLOBALS['parkir_pengaturan'] = [];
    }
    if (!array_key_exists($nama, $GLOBALS['parkir_pengaturan'])) {
        try {
            $baris = ambil_satu('SELECT nilai FROM tb_pengaturan WHERE nama = ?', [$nama]);
            $GLOBALS['parkir_pengaturan'][$nama] = $baris ? $baris['nilai'] : $default;
        } catch (PDOException $exception) {
            $GLOBALS['parkir_pengaturan'][$nama] = $default;
        }
    }
    return $GLOBALS['parkir_pengaturan'][$nama];
}

function simpan_pengaturan(string $nama, $nilai): void
{
    pastikan_pengaturan();
    jalankan(
        'INSERT INTO tb_pengaturan (nama, nilai) VALUES (?, ?) ON DUPLICATE KEY UPDATE nilai = VALUES(nilai)',
        [$nama, (string) $nilai]
    );
    unset($GLOBALS['parkir_pengaturan'][$nama]);
}

// [PROSES BAYAR] Hitung durasi & total dari tarif + grace_menit
function hitung_pembayaran(string $waktuMasuk, string $waktuKeluar, $tarif, string $jenisTarif): array
{
    $grace = max(0, (int) pengaturan('grace_menit', 10));
    $menit = max(0, ((strtotime($waktuKeluar) - strtotime($waktuMasuk)) / 60) - $grace);

    if ($jenisTarif === 'Inap') {
        $satuan = 'hari';
        $durasi = $menit > 0 ? max(1, (int) ceil($menit / 1440)) : 0;
    } else {
        $satuan = 'jam';
        $durasi = $menit > 0 ? max(1, (int) ceil($menit / 60)) : 0;
    }

    return [
        'durasi' => $durasi,
        'satuan' => $satuan,
        'total' => $durasi * (float) $tarif,
        'grace' => $grace,
    ];
}

function serial_disk(): string
{
    $perintah = "powershell.exe -NoProfile -Command \"(Get-CimInstance Win32_DiskDrive | Select-Object -First 1 -ExpandProperty SerialNumber).Trim()\"";
    $keluaran = '';

    if (function_exists('shell_exec')) {
        $keluaran = (string) @shell_exec($perintah);
    }
    if (trim($keluaran) === '' && function_exists('exec')) {
        $baris = [];
        $kodeKeluar = 0;
        @exec($perintah, $baris, $kodeKeluar);
        $keluaran = implode("\n", $baris);
    }
    if (trim($keluaran) === '') {
        $keluaran = gethostname() ?: 'perangkat-tanpa-serial';
    }

    return trim(preg_replace('/\s+/', ' ', $keluaran));
}

function sidik_lisensi(): string
{
    return hash('sha256', serial_disk());
}

// [KEAMANAN] Cek lisensi perangkat sebelum halaman dirender
function cek_lisensi(): void
{
    $tersimpan = (string) pengaturan('hwid', '');
    $saatIni = sidik_lisensi();

    if ($tersimpan === '') {
        simpan_pengaturan('hwid', $saatIni);
        return;
    }

    if (!hash_equals($tersimpan, $saatIni)) {
        http_response_code(403);
        die(
            '<!doctype html><html lang="id"><head><meta charset="utf-8"><title>Lisensi Tidak Cocok</title>' .
            '<style>body{font-family:Arial,sans-serif;background:#f4f6f8;color:#222;padding:40px}' .
            '.box{max-width:640px;margin:auto;background:#fff;padding:28px;border-radius:8px;border:1px solid #ddd}' .
            '.btn{display:inline-block;margin-top:16px;padding:10px 16px;background:#607a4d;color:#fff;text-decoration:none;border-radius:6px}</style>' .
            '</head><body><div class="box"><h2>Aplikasi tidak dapat dijalankan</h2>' .
            '<p>Lisensi aplikasi ini terikat pada perangkat lain. Salinan folder tidak akan berjalan pada komputer ini.</p>' .
            '<p>Masuk sebagai Admin untuk mengikat ulang lisensi ke perangkat ini.</p>' .
            '<a class="btn" href="' . e(base_url('reset_lisensi.php')) . '">Buka Reset Lisensi</a>' .
            '</div></body></html>'
        );
    }
}
