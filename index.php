<?php
require_once __DIR__ . '/config/fungsi.php';

if (user_login()) {
    redirect(dashboard_url());
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Parkir Gembiraloka</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>
<div class="login-page">
    <div class="login-box">
        <h1>Parkir Gembiraloka</h1>
        <p>Masuk untuk mengelola sistem parkir</p>

        <?php tampil_flash(); ?>

        <form method="post" action="<?= base_url('auth/proses_login.php') ?>">
            <?php csrf_input(); ?>
            <div class="form-grup">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="Masukkan username" required autofocus>
            </div>
            <div class="form-grup">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Masukkan password" required>
            </div>
            <div class="form-grup">
                <label for="level">Hak Akses / Level</label>
                <select id="level" name="level" required>
                    <option value="">-- Pilih level --</option>
                    <option value="Admin">Admin</option>
                    <option value="Petugas">Petugas</option>
                    <option value="Owner">Owner</option>
                </select>
            </div>
            <button type="submit" class="btn">Masuk</button>
        </form>

        <div class="login-kaki">
        Silakan masuk sesuai hak akses Anda (Admin / Petugas / Owner).
        </div>
    </div>
</div>
</body>
</html>
