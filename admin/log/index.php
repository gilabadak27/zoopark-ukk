<?php
require_once __DIR__ . '/../../config/fungsi.php';
require_level('Admin');

$users = ambil_semua('SELECT id_user, username, role AS level FROM tb_user ORDER BY username ASC');
// [CARI/FILTER] Validasi user + rentang tanggal sebelum query log
$kolomLog = kolom_tabel('tb_log_aktivitas');
$kolomWaktuLog = in_array('waktu', $kolomLog, true) ? 'waktu' : 'waktu_aktivitas';
$idUser = filter_var($_GET['id_user'] ?? 0, FILTER_VALIDATE_INT) ?: 0;
$dari = trim($_GET['dari'] ?? '');
$sampai = trim($_GET['sampai'] ?? '');

if (($dari === '') !== ($sampai === '')) {
    set_flash('danger', 'Isi kedua tanggal atau kosongkan keduanya.');
    $dari = '';
    $sampai = '';
} elseif ($dari !== '') {
    $pesanRentang = validasi_rentang_tanggal($dari, $sampai);
    if ($pesanRentang !== null) {
        set_flash('danger', $pesanRentang);
        $dari = '';
        $sampai = '';
    }
}

$where = [];
$params = [];

if ($idUser > 0) {
    $where[] = 'l.id_user = ?';
    $params[] = $idUser;
}
if ($dari !== '') {
    $where[] = 'DATE(l.' . $kolomWaktuLog . ') >= ?';
    $params[] = $dari;
}
if ($sampai !== '') {
    $where[] = 'DATE(l.' . $kolomWaktuLog . ') <= ?';
    $params[] = $sampai;
}

// [READ] Ambil log aktivitas (dari fungsi ambil_log)
$log = ambil_log(implode(' AND ', $where), $params, 300);

$title = 'Log Aktivitas';
$active = 'log';
include __DIR__ . '/../../layouts/header.php';
?>

<div class="card">
    <div class="card-head">
        <h2>Log Aktivitas</h2>
        <!-- [PRINT] Cetak log aktivitas -->
        <button type="button" class="btn btn-simple btn-sm" data-print data-confirm="Cetak log aktivitas ini?">Cetak</button>
    </div>
    <!-- [CARI/FILTER] Form GET: cek rentang tanggal + konfirmasi -->
    <form class="filter-form" method="get" action="<?= base_url('admin/log/index.php') ?>" data-rentang data-confirm="Filter log aktivitas dengan kriteria ini?">
        <div class="form-grup">
            <label for="id_user">User</label>
            <select id="id_user" name="id_user">
                <option value="0">Semua user</option>
                <?php foreach ($users as $user): ?>
                    <option value="<?= (int) $user['id_user'] ?>" <?= $idUser === (int) $user['id_user'] ? 'selected' : '' ?>>
                        <?= e($user['username']) ?> (<?= e(ucfirst(strtolower($user['level']))) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-grup">
            <label for="dari">Dari Tanggal</label>
            <input type="date" id="dari" name="dari" value="<?= e($dari) ?>">
        </div>
        <div class="form-grup">
            <label for="sampai">Sampai Tanggal</label>
            <input type="date" id="sampai" name="sampai" value="<?= e($sampai) ?>">
        </div>
        <div class="form-grup">
            <button type="submit" class="btn">Filter</button>
        </div>
        <div class="form-grup">
            <a class="btn btn-simple" href="<?= base_url('admin/log/index.php') ?>">Reset</a>
        </div>
    </form>
</div>

<div class="card">
    <div class="tabel-wrap">
        <table>
            <thead><tr><th>No</th><th>Waktu</th><th>User</th><th>Level</th><th>Aktivitas</th><th>Detail</th></tr></thead>
            <tbody>
            <?php if (!$log): ?>
                <tr><td colspan="6" class="tabel-kosong">Tidak ada log yang sesuai filter.</td></tr>
            <?php else: ?>
                <?php foreach ($log as $no => $row): ?>
                    <tr>
                        <td><?= $no + 1 ?></td>
                        <td><?= e(format_waktu($row['waktu'])) ?></td>
                        <td><?= e($row['username'] ?? '-') ?></td>
                        <td><?= e(isset($row['level']) ? ucfirst(strtolower($row['level'])) : '-') ?></td>
                        <td><?= e($row['aktivitas']) ?></td>
                        <td><?= e($row['detail'] ?: '-') ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>
