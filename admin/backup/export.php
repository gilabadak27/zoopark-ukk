<?php
require_once __DIR__ . '/../../config/backup.php';
require_level('Admin');

$format = $_GET['format'] ?? '';
$tabelDiminta = $_GET['tabel'] ?? '';
$tabelSemua = daftar_tabel_backup();
$tanggal = date('Y-m-d_His');

if ($tabelDiminta !== '' && !in_array($tabelDiminta, $tabelSemua, true)) {
    set_flash('danger', 'Tabel tidak dikenal.');
    redirect('admin/backup/index.php');
}

if ($format === 'csv' && $tabelDiminta !== '') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $tabelDiminta . '_' . $tanggal . '.csv"');
    echo csv_string($tabelDiminta);
    exit;
}

if ($format === 'csvzip') {
    $berkas = [];
    foreach ($tabelSemua as $nama) {
        $berkas[$nama . '.csv'] = csv_string($nama);
    }
    header('Content-Type: application/zip');
    header('Content-Disposition: attachment; filename="backup_csv_' . $tanggal . '.zip"');
    echo zip_tulis($berkas);
    exit;
}

if ($format === 'xlsx') {
    $lembar = [];
    $daftar = $tabelDiminta !== '' ? [$tabelDiminta] : $tabelSemua;
    foreach ($daftar as $nama) {
        $lembar[$nama] = ['headers' => kolom_tabel($nama), 'rows' => data_tabel($nama)];
    }
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="backup_' . ($tabelDiminta !== '' ? $tabelDiminta . '_' : '') . $tanggal . '.xlsx"');
    echo xlsx_string($lembar);
    exit;
}

set_flash('danger', 'Format backup tidak dikenal.');
redirect('admin/backup/index.php');
