<?php
require_once __DIR__ . '/../../config/backup.php';
require_level('Admin');

if (($_GET['batal'] ?? '') === '1') {
    unset($_SESSION['restore_preview']);
    redirect('admin/backup/index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_guard();
    $action = $_POST['action'] ?? '';

    if ($action === 'upload') {
        $berkas = $_FILES['berkas'] ?? null;
        if (!$berkas || $berkas['error'] !== UPLOAD_ERR_OK) {
            set_flash('danger', 'Berkas belum dipilih atau gagal diunggah.');
            redirect('admin/backup/index.php');
        }
        if ($berkas['size'] > 10 * 1024 * 1024) {
            set_flash('danger', 'Ukuran berkas maksimal 10 MB.');
            redirect('admin/backup/index.php');
        }

        $ekstensi = strtolower(pathinfo($berkas['name'], PATHINFO_EXTENSION));
        if (!in_array($ekstensi, ['csv', 'xlsx'], true)) {
            set_flash('danger', 'Format berkas harus CSV atau XLSX.');
            redirect('admin/backup/index.php');
        }

        $sementara = tempnam(sys_get_temp_dir(), 'parkir_restore_');
        if (!$sementara || !move_uploaded_file($berkas['tmp_name'], $sementara)) {
            set_flash('danger', 'Berkas tidak dapat disimpan sementara.');
            redirect('admin/backup/index.php');
        }

        try {
            $hasil = $ekstensi === 'csv' ? baca_csv($sementara) : baca_xlsx($sementara);
        } catch (Throwable $exception) {
            @unlink($sementara);
            set_flash('danger', 'Berkas tidak dapat dibaca: ' . $exception->getMessage());
            redirect('admin/backup/index.php');
        }
        @unlink($sementara);

        if (!$hasil['headers']) {
            set_flash('danger', 'Baris judul tidak ditemukan pada berkas.');
            redirect('admin/backup/index.php');
        }

        $daftarTabel = daftar_tabel_backup();
        $tabel = trim($_POST['tabel'] ?? '');
        if (!in_array($tabel, $daftarTabel, true)) {
            $coba = in_array($hasil['nama'], $daftarTabel, true) ? $hasil['nama'] : '';
            $tabel = $coba;
        }
        if ($tabel === '') {
            set_flash('danger', 'Pilih tabel tujuan restore.');
            redirect('admin/backup/index.php');
        }

        $total = count($hasil['rows']);
        $_SESSION['restore_preview'] = [
            'nama' => $berkas['name'],
            'tabel' => $tabel,
            'mode' => ($_POST['mode'] ?? 'tambah') === 'timpa' ? 'timpa' : 'tambah',
            'headers' => $hasil['headers'],
            'rows' => array_slice($hasil['rows'], 0, 5000),
            'total' => $total,
        ];

        if ($total > 5000) {
            set_flash('warning', 'Hanya 5.000 baris pertama yang akan dipulihkan.');
        }
        redirect('admin/backup/restore.php');
    }

    if ($action === 'proses') {
        $preview = $_SESSION['restore_preview'] ?? null;
        if (!$preview) {
            redirect('admin/backup/index.php');
        }

        $tabel = $_POST['tabel'] ?? $preview['tabel'];
        if (!in_array($tabel, daftar_tabel_backup(), true)) {
            set_flash('danger', 'Tabel tujuan tidak dikenal.');
            redirect('admin/backup/restore.php');
        }
        $mode = ($_POST['mode'] ?? $preview['mode']) === 'timpa' ? 'timpa' : 'tambah';

        try {
            $hasil = proses_restore($tabel, $mode, $preview['headers'], $preview['rows']);
            log_aktivitas('Restore Data', $tabel . ' - ' . $hasil['masuk'] . ' baris (' . $mode . ')');
            set_flash(
                'success',
                'Restore selesai: ' . $hasil['masuk'] . ' baris masuk ke ' . $tabel
                . ($hasil['lewat'] > 0 ? ', ' . $hasil['lewat'] . ' baris dilewati.' : '.')
            );
        } catch (Throwable $exception) {
            set_flash('danger', 'Restore gagal: ' . $exception->getMessage());
        }

        unset($_SESSION['restore_preview']);
        redirect('admin/backup/index.php');
    }
}

$preview = $_SESSION['restore_preview'] ?? null;
if (!$preview) {
    redirect('admin/backup/index.php');
}

$tabel = daftar_tabel_backup();
$kolomTabel = kolom_tabel($preview['tabel']);
$kolomCocok = [];
foreach ($preview['headers'] as $header) {
    if (in_array(trim((string) $header), $kolomTabel, true)) {
        $kolomCocok[] = trim((string) $header);
    }
}

$title = 'Pratinjau Restore';
$active = 'backup';
include __DIR__ . '/../../layouts/header.php';
?>

<div class="card">
    <div class="card-head">
        <h2>Pratinjau Restore</h2>
        <a class="btn btn-simple btn-sm" href="<?= base_url('admin/backup/restore.php?batal=1') ?>">Batal</a>
    </div>
    <div class="ringkasan" style="border-top:0;margin-top:0;padding-top:0">
        <div><span>Berkas</span><strong><?= e($preview['nama']) ?></strong></div>
        <div><span>Tabel Tujuan</span><strong><?= e($preview['tabel']) ?></strong></div>
        <div><span>Total Baris</span><strong><?= (int) $preview['total'] ?></strong></div>
        <div><span>Kolom Cocok</span><strong><?= count($kolomCocok) ?> / <?= count($preview['headers']) ?></strong></div>
    </div>
    <?php if (!$kolomCocok): ?>
        <div class="alert alert-danger">Tidak ada kolom yang cocok dengan tabel yang dipilih. Pilih tabel lain atau batalkan.</div>
    <?php endif; ?>
</div>

<div class="card">
    <div class="card-head"><h2>Contoh 5 Baris Pertama</h2></div>
    <div class="tabel-wrap">
        <table>
            <thead><tr><?php foreach ($preview['headers'] as $header): ?><th><?= e($header) ?></th><?php endforeach; ?></tr></thead>
            <tbody>
            <?php foreach (array_slice($preview['rows'], 0, 5) as $baris): ?>
                <tr>
                    <?php foreach ($preview['headers'] as $index => $header): ?>
                        <td><?= e($baris[$index] ?? '') ?></td>
                    <?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-head"><h2>Konfirmasi Restore</h2></div>
    <form method="post" action="<?= base_url('admin/backup/restore.php') ?>">
        <?php csrf_input(); ?>
        <input type="hidden" name="action" value="proses">
        <div class="form-grid">
            <div class="form-grup">
                <label for="tabel_konfirmasi">Tabel Tujuan</label>
                <select id="tabel_konfirmasi" name="tabel" required>
                    <?php foreach ($tabel as $nama): ?>
                        <option value="<?= e($nama) ?>" <?= $preview['tabel'] === $nama ? 'selected' : '' ?>><?= e($nama) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-grup">
                <label for="mode_konfirmasi">Cara Restore</label>
                <select id="mode_konfirmasi" name="mode">
                    <option value="tambah" <?= $preview['mode'] === 'tambah' ? 'selected' : '' ?>>Tambah data</option>
                    <option value="timpa" <?= $preview['mode'] === 'timpa' ? 'selected' : '' ?>>Timpa tabel</option>
                </select>
            </div>
        </div>
        <div class="form-bawah">
            <button type="submit" class="btn" data-confirm="Yakin ingin memulihkan data ke tabel <?= e($preview['tabel']) ?>?">Jalankan Restore</button>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>
