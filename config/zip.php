<?php
function zip_tulis(array $berkas): string
{
    $waktu = ((int) date('H') << 11) | ((int) date('i') << 5) | ((int) date('s') >> 1);
    $tanggal = (((int) date('Y') - 1980) << 9) | ((int) date('n') << 5) | (int) date('j');

    $dataLokal = '';
    $dataPusat = '';
    $offset = 0;
    $jumlah = 0;

    foreach ($berkas as $nama => $isi) {
        $panjangNama = strlen($nama);
        $ukuran = strlen($isi);
        $crc = crc32($isi) & 0xffffffff;

        $dataLokal .= pack(
            'VvvvvvVVVvv',
            0x04034b50, 20, 0, 0, $waktu, $tanggal, $crc, $ukuran, $ukuran, $panjangNama, 0
        ) . $nama . $isi;

        $dataPusat .= pack(
            'VvvvvvvVVVvvvvvVV',
            0x02014b50, 20, 20, 0, 0, $waktu, $tanggal, $crc, $ukuran, $ukuran,
            $panjangNama, 0, 0, 0, 0, 0, $offset
        ) . $nama;

        $offset += 30 + $panjangNama + $ukuran;
        $jumlah++;
    }

    $akhir = pack('VvvvvVVv', 0x06054b50, 0, 0, $jumlah, $jumlah, strlen($dataPusat), $offset, 0);

    return $dataLokal . $dataPusat . $akhir;
}

function zip_baca(string $binary): array
{
    $tanda = pack('V', 0x06054b50);
    $posisi = strrpos($binary, $tanda);
    if ($posisi === false || $posisi + 22 > strlen($binary)) {
        throw new RuntimeException('Arsip ZIP tidak valid.');
    }

    $akhir = unpack(
        'Vsignature/vdiskSekarang/vdiskPusat/ventriesDisk/ventriesTotal/VukuranPusat/VoffsetPusat/vpanjangKomentar',
        substr($binary, $posisi, 22)
    );

    $hasil = [];
    $pos = (int) $akhir['offsetPusat'];

    for ($i = 0; $i < (int) $akhir['entriesTotal']; $i++) {
        if ($pos + 46 > strlen($binary)) {
            break;
        }

        $pusat = unpack(
            'Vsignature/vdibuat/vdibutuhkan/vflag/vmetode/vwaktu/vtanggal/Vcrc/VukuranKompres/VukuranAsli/vpanjangNama/vpanjangEkstra/vpanjangKomentar/vdisk/vatributDalam/VatributLuar/VoffsetLokal',
            substr($binary, $pos, 46)
        );

        $nama = substr($binary, $pos + 46, (int) $pusat['panjangNama']);
        $lokal = unpack(
            'Vsignature/vversi/vflag/vmetode/vwaktu/vtanggal/Vcrc/VukuranKompres/VukuranAsli/vpanjangNama/vpanjangEkstra',
            substr($binary, (int) $pusat['offsetLokal'], 30)
        );

        $mulai = (int) $pusat['offsetLokal'] + 30 + (int) $lokal['panjangNama'] + (int) $lokal['panjangEkstra'];
        $isi = substr($binary, $mulai, (int) $pusat['ukuranKompres']);

        if ((int) $pusat['metode'] === 8) {
            $isi = @gzinflate($isi);
            if ($isi === false) {
                throw new RuntimeException('Gagal membaca berkas terkompresi: ' . $nama);
            }
        } elseif ((int) $pusat['metode'] !== 0) {
            throw new RuntimeException('Metode kompresi ZIP tidak didukung: ' . $nama);
        }

        $hasil[$nama] = $isi;
        $pos += 46 + (int) $pusat['panjangNama'] + (int) $pusat['panjangEkstra'] + (int) $pusat['panjangKomentar'];
    }

    return $hasil;
}
