<?php

// Fungsi bantu yang bisa dipakai di controller dan view

if (!function_exists('rupiah')) {
    function rupiah($angka)
    {
        return 'Rp' . number_format((float) $angka, 0, ',', '.');
    }
}
