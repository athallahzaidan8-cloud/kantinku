<?php

// Pengaturan khusus aplikasi KantinKu
return [

    // Mode demo: jam ambil tetap dibatasi jam buka tenant, tetapi tidak dibandingkan
    // dengan jam sekarang, supaya pemesanan bisa dicoba kapan saja (mis. malam hari).
    'mode_demo' => (bool) env('MODE_DEMO', true),

    'kategori_menu' => ['Makanan', 'Minuman', 'Camilan'],

];
