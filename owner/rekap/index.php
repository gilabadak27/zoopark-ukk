<?php
require_once __DIR__ . '/../../config/fungsi.php';
require_level('Owner');

// [CARI/FILTER] Validasi rentang tanggal, status, dan petugas
$dari = trim($_GET['dari'] ?? date('Y-m-01'));
$sampai = trim($_GET['sampai'] ?? date('Y-m-d'));
$pesanRentang = validasi_rentang_tanggal($dari, $sampai);
if ($pesanRentang !== null) {
    set_flash('danger', $pesanRentang);
    $dari = date('Y-m-01');
    $sampai = date('Y-m-d');
}
$status = $_GET['status'] ?? '';
$idPetugas = filter_var($_GET['id_petugas'] ?? 0, FILTER_VALIDATE_INT) ?: 0;
if (!in_array($status, ['Aktif', 'Selesai'], true)) {
    $status = '';
}

$petugas = ambil_semua("SELECT id_user, username FROM tb_user WHERE role = 'petugas' ORDER BY username ASC");

// [READ] Query rekap dengan BETWEEN + filter status/petugas
$sql = "SELECT t.id_parkir AS id_transaksi, t.waktu_masuk,
               CASE WHEN t.status = 'keluar' THEN 'Selesai' ELSE 'Aktif' END AS status,
               p.plat_nomor AS no_polisi, p.pemilik AS nama_pelanggan, p.jenis_kendaraan,
               a.nama_area, 'Per Jam' AS jenis_tarif, t.waktu_keluar AS tgl_bayar,
               t.durasi_jam AS durasi,
               CASE WHEN t.status = 'keluar' THEN t.biaya_total ELSE NULL END AS total,
               u.username AS petugas
        FROM tb_transaksi t
        JOIN tb_kendaraan p ON p.id_kendaraan = t.id_kendaraan
        JOIN tb_area_parkir a ON a.id_area = t.id_area
        LEFT JOIN tb_user u ON u.id_user = t.id_user
        WHERE (DATE(t.waktu_masuk) BETWEEN ? AND ? OR DATE(t.waktu_keluar) BETWEEN ? AND ?)";
$params = [$dari, $sampai, $dari, $sampai];

if (in_array($status, ['Aktif', 'Selesai'], true)) {
    $sql .= ' AND t.status = ?';
    $params[] = $status === 'Aktif' ? 'masuk' : 'keluar';
}
if ($idPetugas > 0) {
    $sql .= ' AND t.id_user = ?';
    $params[] = $idPetugas;
}
$sql .= ' ORDER BY t.waktu_masuk DESC';

$rekap = ambil_semua($sql, $params);

$totalTransaksi = count($rekap);
$totalSelesai = 0;
$totalPendapatan = 0;
foreach ($rekap as $row) {
    if ($row['status'] === 'Selesai') {
        $totalSelesai++;
    }
    $totalPendapatan += (float) ($row['total'] ?? 0);
}

$title = 'Rekap Transaksi';
$active = 'rekap';
include __DIR__ . '/../../layouts/header.php';
?>

<div class="card">
    <div class="card-head">
        <h2>Filter Periode</h2>
        <!-- [PRINT] Cetak rekap hasil filter -->
        <button type="button" class="btn btn-simple btn-sm" data-print data-confirm="Cetak rekap periode ini?">Cetak Rekap</button>
    </div>
    <!-- [CARI/FILTER] Form GET: cek rentang tanggal + konfirmasi -->
    <form class="filter-form" method="get" action="<?= base_url('owner/rekap/index.php') ?>" data-rentang data-confirm="Tampilkan rekap dengan filter ini?">
        <div class="form-grup">
            <label for="dari">Dari Tanggal</label>
            <input type="date" id="dari" name="dari" value="<?= e($dari) ?>" required>
        </div>
        <div class="form-grup">
            <label for="sampai">Sampai Tanggal</label>
            <input type="date" id="sampai" name="sampai" value="<?= e($sampai) ?>" required>
        </div>
        <div class="form-grup">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="">Semua status</option>
                <option value="Selesai" <?= $status === 'Selesai' ? 'selected' : '' ?>>Selesai</option>
                <option value="Aktif" <?= $status === 'Aktif' ? 'selected' : '' ?>>Aktif</option>
            </select>
        </div>
        <div class="form-grup">
            <label for="id_petugas">Petugas</label>
            <select id="id_petugas" name="id_petugas">
                <option value="0">Semua petugas</option>
                <?php foreach ($petugas as $row): ?>
                    <option value="<?= (int) $row['id_user'] ?>" <?= $idPetugas === (int) $row['id_user'] ? 'selected' : '' ?>>
                        <?= e($row['username']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-grup"><button type="submit" class="btn">Tampilkan</button></div>
        <div class="form-grup"><a class="btn btn-simple" href="<?= base_url('owner/rekap/index.php') ?>">Reset</a></div>
    </form>
</div>

<div class="card">
    <div class="card-head"><h2>Rekap Transaksi <?= e($dari) ?> s/d <?= e($sampai) ?></h2></div>
    <div class="tabel-wrap">
        <table>
            <thead>
            <tr><th>ID</th><th>Waktu Masuk</th><th>No. Polisi</th><th>Pelanggan</th><th>Area</th><th>Jenis</th><th>Lunas</th><th class="kanan">Total</th><th>Petugas</th><th>Status</th></tr>
            </thead>
            <tbody>
            <?php if (!$rekap): ?>
                <tr><td colspan="10" class="tabel-kosong">Tidak ada transaksi pada periode ini.</td></tr>
            <?php else: ?>
                <?php foreach ($rekap as $row): ?>
                    <tr>
                        <td>#<?= (int) $row['id_transaksi'] ?></td>
                        <td><?= e(format_waktu($row['waktu_masuk'])) ?></td>
                        <td><?= e($row['no_polisi']) ?></td>
                        <td><?= e($row['nama_pelanggan']) ?></td>
                        <td><?= e($row['nama_area']) ?></td>
                        <td><?= e(ucfirst(strtolower($row['jenis_kendaraan']))) ?> - <?= e($row['jenis_tarif']) ?></td>
                        <td><?= $row['tgl_bayar'] ? e(format_waktu($row['tgl_bayar'])) : '-' ?></td>
                        <td class="kanan"><?= $row['total'] !== null ? e(rupiah($row['total'])) : '-' ?></td>
                        <td><?= e($row['petugas'] ?? '-') ?></td>
                        <td><span class="badge <?= $row['status'] === 'Selesai' ? 'badge-hijau' : 'badge-kuning' ?>"><?= e($row['status']) ?></span></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="ringkasan">
        <div><span>Total Transaksi</span><strong><?= (int) $totalTransaksi ?></strong></div>
        <div><span>Transaksi Selesai</span><strong><?= (int) $totalSelesai ?></strong></div>
        <div><span>Total Pendapatan</span><strong class="warna-hijau"><?= e(rupiah($totalPendapatan)) ?></strong></div>
    </div>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>
