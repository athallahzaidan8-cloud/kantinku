<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CekPeran
{
    /**
     * Membatasi halaman sesuai peran pengguna (mahasiswa, penjual, admin).
     * Contoh pemakaian di route: ->middleware('peran:penjual')
     */
    public function handle(Request $request, Closure $next, string $peran)
    {
        if (!Auth::check()) {
            if ($request->expectsJson()) {
                session()->flash('pesan', ['tipe' => 'warning', 'isi' => 'Login dulu untuk mulai memesan.']);
                return response()->json(['ok' => false, 'perlu_login' => true]);
            }
            return redirect()->route('login')
                ->with('pesan', ['tipe' => 'warning', 'isi' => 'Silakan login terlebih dahulu.']);
        }

        if (Auth::user()->role !== $peran) {
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'pesan' => 'Kamu tidak punya akses untuk aksi ini.'], 403);
            }
            return redirect(Auth::user()->halamanAwal())
                ->with('pesan', ['tipe' => 'danger', 'isi' => 'Kamu tidak punya akses ke halaman tersebut.']);
        }

        return $next($request);
    }
}
