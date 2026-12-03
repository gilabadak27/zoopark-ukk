<?php
require_once __DIR__ . '/../../config/fungsi.php';
require_level('Petugas');

// [READ] Ambil kendaraan yang belum punya transaksi aktif
$kendaraan = ambil_semua(
    "SELECT k.id_kendaraan, k.pemilik, k.plat_nomor, k.jenis_kendaraan
     FROM tb_kendaraan k
     WHERE NOT EXISTS (
         SELECT 1 FROM tb_transaksi t WHERE t.id_kendaraan = k.id_kendaraan AND t.status = 'masuk'
     )
     ORDER BY k.pemilik ASC"
);
$area = ambil_semua('SELECT id_area, nama_area, kapasitas FROM tb_area_parkir ORDER BY nama_area ASC');
$tarif = ambil_semua(
    "SELECT id_tarif, jenis_kendaraan, tarif_per_jam FROM tb_tarif
     ORDER BY FIELD(jenis_kendaraan, 'motor', 'mobil', 'lainnya')"
);

$title = 'Transaksi Baru';
$active = 'transaksi';
include __DIR__ . '/../../layouts/header.php';
?>

<div class="card">
    <div class="card-head"><h2>Form Transaksi Masuk</h2></div>
    <?php if (!$kendaraan || !$area || !$tarif): ?>
        <div class="alert alert-warning">
            Data kendaraan, area, atau tarif belum lengkap. Silakan hubungi Admin untuk melengkapi data master.
        </div>
    <?php endif; ?>
    <!-- [CREATE] Form transaksi masuk → POST ke transaksi/proses.php -->
    <form method="post" action="<?= base_url('petugas/transaksi/proses.php') ?>" data-confirm="Simpan transaksi masuk ini?">
        <?php csrf_input(); ?>
        <div class="form-grid">
            <div class="form-grup">
                <label for="id_kendaraan">Kendaraan</label>
                <select id="id_kendaraan" name="id_kendaraan" required>
                    <option value="">-- Pilih kendaraan --</option>
                    <?php foreach ($kendaraan as $row): ?>
                        <option value="<?= (int) $row['id_kendaraan'] ?>" data-jenis="<?= e($row['jenis_kendaraan']) ?>">
                            <?= e($row['plat_nomor']) ?> - <?= e($row['pemilik']) ?> (<?= e(ucfirst(strtolower($row['jenis_kendaraan']))) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-grup">
                <label for="id_area">Area Parkir</label>
                <select id="id_area" name="id_area" required>
                    <option value="">-- Pilih area --</option>
                    <?php foreach ($area as $row): ?>
                        <option value="<?= e($row['id_area']) ?>"><?= e($row['nama_area']) ?> (<?= (int) $row['kapasitas'] ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="form-grid">
            <div class="form-grup">
                <label for="id_tarif">Tarif</label>
                <select id="id_tarif" name="id_tarif" required>
                    <option value="">-- Pilih tarif --</option>
                    <?php foreach ($tarif as $row): ?>
                        <option value="<?= (int) $row['id_tarif'] ?>" data-jenis="<?= e($row['jenis_kendaraan']) ?>">
                            <?= e(ucfirst(strtolower($row['jenis_kendaraan']))) ?> (<?= e(rupiah($row['tarif_per_jam'])) ?>/jam)
                        </option>
                    <?php endforeach; ?>
                </select>
                <div class="petunjuk">Tarif akan menyesuaikan jenis kendaraan yang dipilih.</div>
            </div>
            <div class="form-grup">
                <label for="waktu_masuk">Waktu Masuk</label>
                <input type="datetime-local" id="waktu_masuk" name="waktu_masuk" value="<?= date('Y-m-d\TH:i') ?>" max="<?= date('Y-m-d\TH:i', strtotime('+1 minute')) ?>" required>
            </div>
        </div>
        <div class="form-bawah">
            <!-- [SIMPAN] Submit memicu konfirmasi lalu validasi server -->
            <button type="submit" class="btn" <?= (!$kendaraan || !$area || !$tarif) ? 'disabled' : '' ?>>Simpan Transaksi</button>
            <a class="btn btn-simple" href="<?= base_url('petugas/transaksi/index.php') ?>">Batal</a>
        </div>
    </form>
</div>

<script>
(function () {
    var kendaraan = document.getElementById('id_kendaraan');
    var tarif = document.getElementById('id_tarif');

    function sesuaikanTarif() {
        var jenis = kendaraan.selectedOptions.length ? kendaraan.selectedOptions[0].dataset.jenis : '';
        Array.prototype.forEach.call(tarif.options, function (opsi) {
            if (opsi.value) {
                opsi.hidden = opsi.dataset.jenis !== jenis;
            }
        });
        if (tarif.selectedOptions.length && tarif.selectedOptions[0].hidden) {
            tarif.value = '';
        }
    }

    kendaraan.addEventListener('change', sesuaikanTarif);
    sesuaikanTarif();
})();
</script>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>
