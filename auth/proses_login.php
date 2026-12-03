<?php
require_once __DIR__ . '/../config/fungsi.php';

csrf_guard();

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$level = $_POST['level'] ?? '';

if ($username === '' || $password === '' || !in_array($level, ['Admin', 'Petugas', 'Owner'], true)) {
    set_flash('danger', 'Lengkapi username, password, dan level dengan benar.');
    redirect('index.php');
}

$role = strtolower($level);
$user = ambil_satu('SELECT * FROM tb_user WHERE username = ? AND role = ? LIMIT 1', [$username, $role]);

if (!$user || !cek_password($password, $user['password'])) {
    set_flash('danger', 'Username, password, atau level yang Anda masukkan tidak sesuai.');
    redirect('index.php');
}

session_regenerate_id(true);
$_SESSION['user'] = [
    'id_user' => (int) $user['id_user'],
    'username' => $user['username'],
    'level' => ucfirst(strtolower($user['role'])),
];

log_aktivitas('Login', 'Level ' . ucfirst(strtolower($user['role'])));
redirect(dashboard_url());
