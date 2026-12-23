'use strict';

document.addEventListener('DOMContentLoaded', () => {

    // 1. Flash message hilang otomatis
    const flash = document.querySelector('[data-flash]');
    if (flash) setTimeout(() => { flash.hidden = true; }, 4000);

    // 2. Pencarian langsung (filter baris tabel tanpa reload)
    const cari = document.getElementById('cari');
    const baris = document.querySelectorAll('#tabel-jadwal tbody tr');
    if (cari) {
        cari.addEventListener('input', () => {
            const kata = cari.value.trim().toLowerCase();
            let n = 0;
            baris.forEach(tr => {
                const cocok = tr.dataset.cari.includes(kata);
                tr.hidden = !cocok;
                if (cocok) n++;
            });
            document.getElementById('jumlah').textContent = n;
            document.getElementById('tidak-ada').hidden = n > 0;
        });
    }

    // 3. Modal konfirmasi hapus
    const dialog = document.getElementById('dialog-hapus');
    let formTarget = null;
    document.querySelectorAll('.form-hapus').forEach(f => {
        f.addEventListener('submit', ev => {
            if (!dialog || typeof dialog.showModal !== 'function') {
                if (!confirm('Hapus jadwal "' + f.dataset.nama + '"?')) ev.preventDefault();
                return;
            }
            ev.preventDefault();
            formTarget = f;
            document.getElementById('nama-hapus').textContent = f.dataset.nama;
            dialog.showModal();
        });
    });
    if (dialog) {
        dialog.addEventListener('close', () => {
            if (dialog.returnValue === 'ya' && formTarget) formTarget.submit();
            formTarget = null;
        });
    }

    // 4. Validasi form di sisi klien (aturan sama dengan validasi PHP)
    const form = document.querySelector('form[data-validasi]');
    if (!form) return;

    const aturan = {
        kegiatan(v) {
            return v.length < 4 || v.length > 60 ? 'Kegiatan 4 sampai 60 karakter' : '';
        },
        lab(v) {
            return v === '' ? 'Pilih lab dari daftar' : '';
        },
        hari() {
            return form.querySelector('input[name="hari"]:checked') ? '' : 'Pilih hari dari daftar';
        },
        jam(v) {
            const m = /^(\d{1,2})(?:[.:](\d{2}))?$/.exec(v);
            if (!m) return 'Jam mulai 06.00 s.d. 17.00 WIB (contoh: 08.30)';
            const total = parseInt(m[1], 10) * 60 + parseInt(m[2] || '0', 10);
            return (parseInt(m[2] || '0', 10) > 59 || total < 360 || total > 1020)
                ? 'Jam mulai 06.00 s.d. 17.00 WIB (contoh: 08.30)' : '';
        },
        durasi(v) {
            const d = parseFloat(v.replace(',', '.'));
            if (!/^\d+([.,]\d+)?$/.test(v) || d < 0.5 || d > 4)
                return 'Durasi berupa angka 0.5 s.d. 4 jam (contoh: 1.5)';
            const m = /^(\d{1,2})(?:[.:](\d{2}))?$/.exec(form.jam.value.trim());
            if (m && (parseInt(m[1], 10) * 60 + parseInt(m[2] || '0', 10) + d * 60) > 1080)
                return 'Kegiatan harus selesai paling lambat pukul 18.00';
            return '';
        },
        peserta(v) {
            const n = Number(v);
            return (!/^\d+$/.test(v) || n < 1 || n > 40) ? 'Peserta berupa angka 1 s.d. 40' : '';
        },
    };

    function nilaiField(nama) {
        const el = form.elements[nama];
        return el && el.value !== undefined ? String(el.value).trim() : '';
    }

    function cek(nama) {
        const pesan = aturan[nama](nilaiField(nama));
        const span = form.querySelector('[data-err="' + nama + '"]');
        if (span) span.textContent = pesan;
        const el = form.elements[nama];
        if (el && el.setAttribute && el.tagName) el.setAttribute('aria-invalid', pesan ? 'true' : 'false');
        return pesan === '';
    }

    Object.keys(aturan).forEach(nama => {
        const el = form.elements[nama];
        if (!el) return;
        const target = el.length !== undefined && !el.tagName ? Array.from(el) : [el]; // RadioNodeList
        target.forEach(t => {
            t.addEventListener('blur', () => cek(nama));
            t.addEventListener('change', () => cek(nama));
        });
    });

    form.addEventListener('submit', ev => {
        const hasil = Object.keys(aturan).map(cek);
        if (hasil.includes(false)) {
            ev.preventDefault();
            const salah = form.querySelector('[aria-invalid="true"]');
            if (salah) salah.focus();
        }
    });
});
