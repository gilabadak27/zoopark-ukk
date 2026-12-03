<?php
require_once __DIR__ . '/fungsi.php';
require_once __DIR__ . '/zip.php';

function daftar_tabel_backup(): array
{
    $diizinkan = ['tb_user', 'tb_area', 'tb_tarif', 'tb_pelanggan', 'tb_transaksi', 'tb_pembayaran', 'tb_pengaturan', 'tb_log_aktivitas'];
    $tersedia = [];
    $baris = ambil_semua('SELECT TABLE_NAME AS nama FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE()');
    foreach ($baris as $item) {
        $tersedia[] = $item['nama'];
    }
    return array_values(array_intersect($diizinkan, $tersedia));
}

function data_tabel(string $tabel): array
{
    if (!in_array($tabel, daftar_tabel_backup(), true) || !kolom_tabel($tabel)) {
        return [];
    }
    return ambil_semua('SELECT * FROM `' . $tabel . '` LIMIT 50000');
}

function csv_string(string $tabel): string
{
    $kolom = kolom_tabel($tabel);
    $baris = data_tabel($tabel);

    $handle = fopen('php://temp', 'w+');
    fwrite($handle, "\xEF\xBB\xBF");
    fputcsv($handle, $kolom, ';', '"');
    foreach ($baris as $item) {
        $nilai = [];
        foreach ($kolom as $namaKolom) {
            $nilai[] = $item[$namaKolom] ?? '';
        }
        fputcsv($handle, $nilai, ';', '"');
    }
    rewind($handle);
    $isi = stream_get_contents($handle);
    fclose($handle);
    return $isi;
}

function xml_aman($nilai): string
{
    return htmlspecialchars((string) $nilai, ENT_XML1 | ENT_QUOTES, 'UTF-8');
}

function kolom_excel(int $index): string
{
    $huruf = '';
    while ($index > 0) {
        $index--;
        $huruf = chr(65 + ($index % 26)) . $huruf;
        $index = intdiv($index, 26);
    }
    return $huruf;
}

function index_kolom_excel(string $huruf): int
{
    $nilai = 0;
    $huruf = strtoupper($huruf);
    for ($i = 0; $i < strlen($huruf); $i++) {
        $nilai = $nilai * 26 + (ord($huruf[$i]) - 64);
    }
    return $nilai;
}

function xlsx_sheet_xml(array $headers, array $rows): string
{
    $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetData>';

    $semuaBaris = array_merge([$headers], $rows);
    foreach ($semuaBaris as $nomor => $baris) {
        $xml .= '<row r="' . ($nomor + 1) . '">';
        $kolom = 1;
        foreach ($baris as $nilai) {
            $ref = kolom_excel($kolom) . ($nomor + 1);
            if ($nilai !== '' && is_numeric($nilai)) {
                $xml .= '<c r="' . $ref . '"><v>' . $nilai . '</v></c>';
            } else {
                $xml .= '<c r="' . $ref . '" t="inlineStr"><is><t xml:space="preserve">' . xml_aman($nilai) . '</t></is></c>';
            }
            $kolom++;
        }
        $xml .= '</row>';
    }

    return $xml . '</sheetData></worksheet>';
}

function xlsx_string(array $lembar): string
{
    $berkas = [];
    $jenis = 'application/vnd.openxmlformats-officedocument.spreadsheetml.';
    $isiTipe = '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
        . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
        . '<Default Extension="xml" ContentType="application/xml"/>'
        . '<Override PartName="/xl/workbook.xml" ContentType="' . $jenis . 'sheet.main+xml"/>'
        . '<Override PartName="/xl/styles.xml" ContentType="' . $jenis . 'styles+xml"/>';

    $daftarSheet = '';
    $relasi = '';
    $nomor = 1;
    foreach ($lembar as $nama => $isi) {
        $namaSheet = substr(preg_replace('/[\\\\\/\?\*\[\]:]/', '_', (string) $nama), 0, 31);
        $daftarSheet .= '<sheet name="' . xml_aman($namaSheet) . '" sheetId="' . $nomor . '" r:id="rId' . $nomor . '"/>';
        $relasi .= '<Relationship Id="rId' . $nomor . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet' . $nomor . '.xml"/>';
        $berkas['xl/worksheets/sheet' . $nomor . '.xml'] = xlsx_sheet_xml($isi['headers'], $isi['rows']);
        $isiTipe .= '<Override PartName="/xl/worksheets/sheet' . $nomor . '.xml" ContentType="' . $jenis . 'worksheet+xml"/>';
        $nomor++;
    }
    $isiTipe .= '</Types>';
    $relasi .= '<Relationship Id="rId' . $nomor . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>';

    $berkas['[Content_Types].xml'] = $isiTipe;
    $berkas['_rels/.rels'] = '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
        . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
        . '</Relationships>';
    $berkas['xl/workbook.xml'] = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
        . '<sheets>' . $daftarSheet . '</sheets></workbook>';
    $berkas['xl/_rels/workbook.xml.rels'] = '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
        . $relasi . '</Relationships>';
    $berkas['xl/styles.xml'] = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
        . '<fonts count="1"><font><sz val="11"/><name val="Calibri"/></font></fonts>'
        . '<fills count="1"><fill><patternFill patternType="none"/></fill></fills>'
        . '<borders count="1"><border/></borders>'
        . '<cellStyleXfs count="1"><xf/></cellStyleXfs>'
        . '<cellXfs count="1"><xf xfId="0"/></cellXfs>'
        . '</styleSheet>';

    return zip_tulis($berkas);
}

function baca_csv(string $path): array
{
    $handle = fopen($path, 'r');
    if (!$handle) {
        throw new RuntimeException('Berkas CSV tidak dapat dibaca.');
    }

    $barisPertama = fgets($handle);
    $pemisah = substr_count((string) $barisPertama, ';') >= substr_count((string) $barisPertama, ',') ? ';' : ',';
    rewind($handle);

    $headers = fgetcsv($handle, 0, $pemisah);
    if (!$headers) {
        fclose($handle);
        throw new RuntimeException('Baris judul CSV tidak ditemukan.');
    }
    $headers[0] = preg_replace('/^\xEF\xBB\xBF/', '', $headers[0]);

    $barisData = [];
    while (($baris = fgetcsv($handle, 0, $pemisah)) !== false) {
        if (count($baris) === 1 && trim((string) $baris[0]) === '') {
            continue;
        }
        $barisData[] = $baris;
    }
    fclose($handle);

    return ['nama' => pathinfo($path, PATHINFO_FILENAME), 'headers' => $headers, 'rows' => $barisData];
}

function baca_xlsx(string $path): array
{
    $berkas = zip_baca((string) file_get_contents($path));
    if (!isset($berkas['xl/worksheets/sheet1.xml'])) {
        throw new RuntimeException('Sheet pertama XLSX tidak ditemukan.');
    }

    $ruangNama = 'http://schemas.openxmlformats.org/spreadsheetml/2006/main';
    $bersama = [];
    if (isset($berkas['xl/sharedStrings.xml'])) {
        $xmlString = simplexml_load_string($berkas['xl/sharedStrings.xml']);
        if ($xmlString !== false) {
            $xmlString->registerXPathNamespace('m', $ruangNama);
            foreach ($xmlString->xpath('//m:si') as $item) {
                $item->registerXPathNamespace('m', $ruangNama);
                $teks = '';
                foreach ($item->xpath('.//m:t') as $node) {
                    $teks .= (string) $node;
                }
                $bersama[] = $teks;
            }
        }
    }

    $namaSheet = 'sheet1';
    if (isset($berkas['xl/workbook.xml'])) {
        $workbook = simplexml_load_string($berkas['xl/workbook.xml']);
        if ($workbook !== false) {
            $workbook->registerXPathNamespace('m', $ruangNama);
            $sheet = $workbook->xpath('//m:sheet');
            if ($sheet) {
                $namaSheet = (string) $sheet[0]['name'];
            }
        }
    }

    $xml = simplexml_load_string($berkas['xl/worksheets/sheet1.xml']);
    if ($xml === false) {
        throw new RuntimeException('Isi sheet XLSX tidak valid.');
    }
    $xml->registerXPathNamespace('m', $ruangNama);

    $barisData = [];
    foreach ($xml->xpath('//m:sheetData/m:row') as $baris) {
        $baris->registerXPathNamespace('m', $ruangNama);
        $nilaiBaris = [];
        $kolom = 0;
        foreach ($baris->xpath('m:c') as $sel) {
            $sel->registerXPathNamespace('m', $ruangNama);
            $ref = (string) $sel['r'];
            if (preg_match('/^([A-Z]+)/', $ref, $cocok)) {
                $kolom = index_kolom_excel($cocok[1]) - 1;
            }
            $jenis = (string) $sel['t'];
            if ($jenis === 'inlineStr') {
                $nilai = '';
                foreach ($sel->xpath('.//m:t') as $node) {
                    $nilai .= (string) $node;
                }
            } else {
                $nilaiMentah = $sel->xpath('m:v');
                $nilaiMentah = $nilaiMentah ? (string) $nilaiMentah[0] : '';
                $nilai = $jenis === 's' ? ($bersama[(int) $nilaiMentah] ?? '') : $nilaiMentah;
            }
            $nilaiBaris[$kolom] = $nilai;
            $kolom++;
        }
        $barisData[] = $nilaiBaris;
    }

    if (!$barisData) {
        return ['nama' => $namaSheet, 'headers' => [], 'rows' => []];
    }

    $headers = array_map('strval', array_shift($barisData));
    return ['nama' => $namaSheet, 'headers' => $headers, 'rows' => $barisData];
}

function proses_restore(string $tabel, string $mode, array $headers, array $rows): array
{
    global $pdo;

    if (!in_array($tabel, daftar_tabel_backup(), true)) {
        throw new RuntimeException('Tabel tujuan tidak dikenal.');
    }

    $kolomTabel = kolom_tabel($tabel);
    $kolom = [];
    foreach ($headers as $header) {
        $header = trim((string) $header);
        if (in_array($header, $kolomTabel, true)) {
            $kolom[] = $header;
        }
    }
    if (!$kolom) {
        throw new RuntimeException('Tidak ada nama kolom yang cocok dengan tabel ' . $tabel . '.');
    }

    if ($mode === 'timpa') {
        $pdo->exec('DELETE FROM `' . $tabel . '`');
    }

    $sql = 'INSERT IGNORE INTO `' . $tabel . '` (`' . implode('`, `', $kolom) . '`) VALUES ('
        . implode(', ', array_fill(0, count($kolom), '?')) . ')';
    $statement = $pdo->prepare($sql);

    $masuk = 0;
    $lewat = 0;
    foreach ($rows as $baris) {
        $nilai = [];
        foreach ($kolom as $index => $namaKolom) {
            $nilai[] = array_key_exists($index, $baris) ? (string) $baris[$index] : '';
        }
        try {
            $statement->execute($nilai);
            $masuk += $statement->rowCount();
        } catch (PDOException $exception) {
            $lewat++;
        }
    }

    return ['masuk' => $masuk, 'lewat' => $lewat, 'kolom' => $kolom];
}
