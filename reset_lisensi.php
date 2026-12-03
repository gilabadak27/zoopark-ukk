<?php
require_once __DIR__ . '/config/fungsi.php';
require_level('Admin');

if (!defined('LEWATI_LISENSI')) {
    define('LEWATI_LISENSI', true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_guard();

    if (($_POST['konfirmasi'] ?? '') !== '1') {
        set_flash('danger', 'Konfirmasi reset lisensi wajib dicentang.');
        redirect('reset_lisensi.php');
    }

    simpan_pengaturan('hwid', sidik_lisensi());
    log_aktivitas('Reset Lisensi Perangkat', 'Perangkat diikat ulang oleh admin ' . $_SESSION['user']['username']);
    set_flash('success', 'Lisensi berhasil diikat ulang ke perangkat ini.');
    redirect('reset_lisensi.php');
}

$title = 'Reset Lisensi Perangkat';
$active = '';
include __DIR__ . '/layouts/header.php';
?>

<div class="card">
    <div class="card-head">
        <h2>Reset Lisensi Perangkat</h2>
    </div>
    <p>Gunakan halaman ini saat memindahkan aplikasi ke perangkat lain. Reset akan mengikat lisensi ke perangkat yang sedang digunakan dan memerlukan akun Admin.</p>
    <form method="post" action="<?= base_url('reset_lisensi.php') ?>">
        <?php csrf_input(); ?>
        <div class="form-grup">
            <label>
                <input type="checkbox" name="konfirmasi" value="1" required>
                Saya mengonfirmasi untuk mengikat lisensi ke perangkat ini.
            </label>
        </div>
        <div class="form-bawah">
            <button type="submit" class="btn" data-confirm="Ikat ulang lisensi ke perangkat ini?">Reset Lisensi</button>
        </div>
    </form>
</div>

<?php include __DIR__ . '/layouts/footer.php'; ?>
