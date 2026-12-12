<?php

namespace App\Http\Controllers;

abstract class Controller
{
    // Menyimpan pesan singkat (flash) yang tampil sekali di halaman berikutnya
    protected function pesan($tipe, $isi)
    {
        session()->flash('pesan', ['tipe' => $tipe, 'isi' => $isi]);
    }
}
