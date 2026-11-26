/* =====================================================================
   app.js - Perilaku UI sederhana untuk SIMRS (rs_client)
   ===================================================================== */
(function () {
    'use strict';

    // 1) Buka/tutup sidebar pada layar kecil
    var tombol = document.querySelector('.btn-toggle');
    var sidebar = document.querySelector('.sidebar');
    var overlay = document.querySelector('.overlay');

    function tutupSidebar() {
        if (sidebar) sidebar.classList.remove('tampil');
        if (overlay) overlay.classList.remove('tampil');
    }

    if (tombol && sidebar) {
        tombol.addEventListener('click', function () {
            sidebar.classList.toggle('tampil');
            if (overlay) overlay.classList.toggle('tampil');
        });
    }
    if (overlay) overlay.addEventListener('click', tutupSidebar);

    // 2) Tombol tutup pada alert
    document.querySelectorAll('.alert-rs .tutup').forEach(function (b) {
        b.addEventListener('click', function () {
            var a = b.closest('.alert-rs');
            if (a) a.style.display = 'none';
        });
    });

    // 3) Sembunyikan alert sukses otomatis setelah 5 detik
    var alertSukses = document.querySelector('.alert-rs.sukses');
    if (alertSukses) {
        setTimeout(function () {
            alertSukses.style.transition = 'opacity .4s ease';
            alertSukses.style.opacity = '0';
            setTimeout(function () { alertSukses.style.display = 'none'; }, 400);
        }, 5000);
    }

    // 4) Konfirmasi hapus untuk tautan dengan atribut data-konfirmasi
    document.querySelectorAll('[data-konfirmasi]').forEach(function (el) {
        el.addEventListener('click', function (ev) {
            var pesan = el.getAttribute('data-konfirmasi') || 'Yakin ingin menghapus data ini?';
            if (!window.confirm(pesan)) {
                ev.preventDefault();
            }
        });
    });

    // 5) Pencarian sisi klien pada tabel (input dengan data-filter)
    document.querySelectorAll('[data-filter]').forEach(function (input) {
        var target = document.querySelector(input.getAttribute('data-filter'));
        if (!target) return;
        input.addEventListener('input', function () {
            var kata = input.value.toLowerCase();
            target.querySelectorAll('tbody tr').forEach(function (tr) {
                tr.style.display = tr.textContent.toLowerCase().indexOf(kata) > -1 ? '' : 'none';
            });
        });
    });
})();
