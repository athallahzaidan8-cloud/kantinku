<?php

namespace App\Http\Controllers;

use App\Models\FotoUpload;

class FotoController extends Controller
{
    /**
     * Menampilkan foto menu yang diunggah penjual (disimpan di database).
     */
    public function show($nama)
    {
        $foto = FotoUpload::findOrFail(basename($nama));

        return response($foto->data)
            ->header('Content-Type', $foto->tipe)
            ->header('Cache-Control', 'public, max-age=86400');
    }
}
