<?php
require_once __DIR__ . '/../../config/fungsi.php';
require_level('Petugas');

// [UPDATE] Simpan pengaturan grace_menit ke tb_pengaturan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_guard();
    $menit = $_POST['grace_menit'] ?? '';
    $pesan = validasi_angka($menit, 'Waktu toleransi', 0, 240);
    if ($pesan === null && filter_var($menit, FILTER_VALIDATE_INT) === false) {
        $pesan = 'Waktu toleransi harus berupa bilangan bulat.';
    }

    if ($pesan !== null) {
        set_flash('danger', $pesan);
    } else {
        $menit = (int) $menit;
        simpan_pengaturan('grace_menit', $menit);
        log_aktivitas('Ubah Pengaturan Waktu', 'Grace period ' . $menit . ' menit');
        set_flash('success', 'Pengaturan waktu perhitungan berhasil disimpan.');
    }
    redirect('petugas/pengaturan/index.php');
}

$grace = (int) pengaturan('grace_menit', 10);

$title = 'Pengaturan Waktu';
$active = 'pengaturan';
include __DIR__ . '/../../layouts/header.php';
?>

<div class="stats-grid">
    <div class="stat-card"><small>Batas Waktu Tidak Dihitung</small><strong class="warna-biru"><?= (int) $grace ?> menit</strong></div>
    <div class="stat-card"><small>Mulai Dihitung Setelah</small><strong class="warna-hijau"><?= (int) $grace ?> menit</strong></div>
</div>

<div class="card">
    <div class="card-head"><h2>Pengaturan Perhitungan Tarif</h2></div>
    <!-- [SIMPAN] Form POST ke halaman sendiri, dikonfirmasi dulu oleh app.js -->
    <form method="post" action="<?= base_url('petugas/pengaturan/index.php') ?>" data-confirm="Simpan pengaturan waktu ini?">
        <?php csrf_input(); ?>
        <div class="form-grup" style="max-width:360px">
            <label for="grace_menit">Waktu toleransi (menit)</label>
            <input type="number" id="grace_menit" name="grace_menit" min="0" max="240" required value="<?= (int) $grace ?>">
            <div class="petunjuk">
                Kendaraan yang parkir sampai <?= (int) $grace ?> menit tidak dikenakan biaya.
                Perhitungan tarif mulai untuk lama parkir lebih dari <?= (int) $grace ?> menit (misalnya 10 menit → mulai dihitung pada menit ke-11).
            </div>
        </div>
        <div class="form-bawah">
            <button type="submit" class="btn">Simpan Pengaturan</button>
        </div>
    </form>
</div>

<div class="card">
    <div class="card-head"><h2>Contoh Perhitungan (Tarif Reguler)</h2></div>
    <div class="tabel-wrap">
        <table>
            <thead><tr><th>Lama Parkir</th><th>Durasi Dihitung</th><th>Keterangan</th></tr></thead>
            <tbody>
            <?php foreach ([5, 10, 11, 60, 75] as $contoh): ?>
                <?php $hitung = hitung_pembayaran(date('Y-m-d H:i:s', strtotime('-' . $contoh . ' minutes')), date('Y-m-d H:i:s'), 2000, 'Reguler'); ?>
                <tr>
                    <td><?= $contoh ?> menit</td>
                    <td><?= (int) $hitung['durasi'] ?> <?= e($hitung['satuan']) ?></td>
                    <td><?= $hitung['total'] > 0 ? 'Dikenakan tarif' : 'Masih dalam batas toleransi' ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>
