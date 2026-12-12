<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use Illuminate\Support\Facades\Auth;

class TenantController extends Controller
{
    /**
     * Halaman menu satu tenant.
     */
    public function show(Tenant $tenant)
    {
        $menus = $tenant->menus()
            ->orderByDesc('tersedia')
            ->orderBy('kategori')
            ->orderBy('nama_menu')
            ->get();

        $kategori = $menus->pluck('kategori')->unique();

        // Tombol "Tambah" hanya untuk tamu dan mahasiswa
        $bisa_pesan = !Auth::check() || Auth::user()->role === 'mahasiswa';

        return view('tenant.show', compact('tenant', 'menus', 'kategori', 'bisa_pesan'));
    }
}
