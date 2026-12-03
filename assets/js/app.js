// [HAPUS / EDIT / SIMPAN / CARI / PRINT] Konfirmasi browser sebelum aksi berjalan
document.addEventListener('click', function (event) {
    const konfirmasi = event.target.closest('[data-confirm]:not(form)');
    if (konfirmasi && !window.confirm(konfirmasi.dataset.confirm)) {
        event.preventDefault();
        return;
    }

    // [PRINT] Tombol Cetak nota/struk/rekap/log -> window.print()
    const cetak = event.target.closest('[data-print]');
    if (cetak) {
        event.preventDefault();
        window.print();
    }
});

// [FORM] Validasi tambahan sebelum form dikirim
document.addEventListener('submit', function (event) {
    const form = event.target;
    if (!(form instanceof HTMLFormElement)) {
        return;
    }

    // [CARI] Kata kunci minimal 2 karakter
    const minimal = parseInt(form.dataset.minCari || '0', 10);
    if (minimal > 0) {
        const kolomCari = form.querySelector('[name="cari"]');
        const kata = kolomCari ? kolomCari.value.trim() : '';
        if (kata !== '' && kata.length < minimal) {
            window.alert('Kata kunci pencarian minimal ' + minimal + ' karakter.');
            event.preventDefault();
            return;
        }
    }

    // [FILTER] Tanggal akhir tidak boleh sebelum tanggal mulai
    if (form.hasAttribute('data-rentang')) {
        const dari = form.querySelector('[name="dari"]');
        const sampai = form.querySelector('[name="sampai"]');
        if (dari && sampai && dari.value && sampai.value && sampai.value < dari.value) {
            window.alert('Tanggal akhir tidak boleh sebelum tanggal mulai.');
            event.preventDefault();
            return;
        }
    }

    // [SIMPAN / CARI / FILTER] Konfirmasi untuk form dengan data-confirm
    if (form.dataset.confirm && !window.confirm(form.dataset.confirm)) {
        event.preventDefault();
    }
});

// [UI] Notifikasi flash otomatis memudar setelah 6 detik
document.querySelectorAll('.alert').forEach(function (alert) {
    window.setTimeout(function () {
        alert.style.transition = 'opacity .4s';
        alert.style.opacity = '0';
    }, 6000);
});
