<?php
/**
 * includes/icons.php  (Server A - rs_client)
 * ---------------------------------------------------------------
 * Kumpulan ikon SVG inline agar tampilan tetap rapi tanpa bergantung
 * pada koneksi internet / library ikon eksternal.
 *
 * Pemakaian: echo ikon('dashboard');
 */

function ikon($nama, $ukuran = 20)
{
    // Semua ikon memakai garis (stroke) dan mengikuti warna teks (currentColor)
    $path = [
        'dashboard'  => '<rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/>',
        'poliklinik' => '<path d="M4 21V8l8-5 8 5v13"/><path d="M9 21v-6h6v6"/><path d="M12 3v4"/>',
        'dokter'     => '<path d="M6 3v6a6 6 0 0 0 12 0V3"/><path d="M6 3h3M15 3h3"/><path d="M18 9v3a5 5 0 0 1-5 5h-2a5 5 0 0 1-5-5v-1"/><circle cx="8" cy="18" r="2.5"/>',
        'pasien'     => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0"/><path d="M17 11h5M19.5 8.5v5"/>',
        'pengguna'   => '<circle cx="12" cy="8" r="3.5"/><path d="M5 20a7 7 0 0 1 14 0"/><circle cx="18" cy="6" r="2"/>',
        'asuransi'   => '<path d="M12 3l7 3v6c0 4.5-3 8-7 9-4-1-7-4.5-7-9V6l7-3z"/><path d="M9 12l2 2 4-4"/>',
        'kunjungan'  => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/><path d="M9 15l2 2 4-4"/>',
        'laporan'    => '<path d="M4 20V4"/><path d="M4 20h16"/><rect x="8" y="12" width="3" height="5"/><rect x="13" y="8" width="3" height="9"/><rect x="18" y="5" width="3" height="12"/>',
        'logout'     => '<path d="M15 4h3a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-3"/><path d="M10 17l-5-5 5-5"/><path d="M5 12h11"/>',
        'plus'       => '<path d="M12 5v14M5 12h14"/>',
        'edit'       => '<path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z"/>',
        'hapus'      => '<path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M6 6l1 14h10l1-14"/><path d="M10 11v6M14 11v6"/>',
        'cari'       => '<circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/>',
        'menu'       => '<path d="M4 6h16M4 12h16M4 18h16"/>',
        'cetak'      => '<path d="M6 9V3h12v6"/><rect x="4" y="9" width="16" height="7" rx="2"/><path d="M6 16h12v5H6z"/>',
        'tutup'      => '<path d="M6 6l12 12M18 6L6 18"/>',
        'kembali'    => '<path d="M15 6l-6 6 6 6"/>',
        'cek'        => '<circle cx="12" cy="12" r="9"/><path d="M8.5 12.5l2.5 2.5 4.5-5"/>',
        'peringatan' => '<path d="M12 3l9 16H3l9-16z"/><path d="M12 10v4M12 17h.01"/>',
        'info'       => '<circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8h.01"/>',
        'jam'        => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'jantung'    => '<path d="M12 20s-7-4.5-9-9a4.5 4.5 0 0 1 9-2 4.5 4.5 0 0 1 9 2c-2 4.5-9 9-9 9z"/><path d="M7 12h2l1.5-2.5L12 15l1.5-3H17"/>',
        'aktivitas'  => '<path d="M3 12h4l2.5-6 4 12L16 12h5"/>',
        'tambah-user'=> '<circle cx="10" cy="8" r="3.5"/><path d="M4 20a6 6 0 0 1 12 0"/><path d="M19 8v6M16 11h6"/>',
    ];

    $isi = $path[$nama] ?? $path['info'];

    return '<svg xmlns="http://www.w3.org/2000/svg" width="' . $ukuran . '" height="' . $ukuran . '" '
         . 'viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" '
         . 'stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $isi . '</svg>';
}
