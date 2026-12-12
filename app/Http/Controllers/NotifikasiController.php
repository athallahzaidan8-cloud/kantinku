<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use Illuminate\Support\Facades\Auth;

class NotifikasiController extends Controller
{
    /**
     * Daftar 8 notifikasi terbaru milik pembeli (JSON).
     */
    public function index()
    {
        return response()->json($this->data());
    }

    /**
     * Menandai semua notifikasi sudah dibaca.
     */
    public function dibaca()
    {
        Notifikasi::where('user_id', Auth::id())->update(['dibaca' => true]);

        return response()->json($this->data());
    }

    private function data()
    {
        $item = Notifikasi::where('user_id', Auth::id())
            ->orderByDesc('id')
            ->limit(8)
            ->get(['id', 'order_id', 'pesan', 'dibaca', 'created_at']);

        $belum = Notifikasi::where('user_id', Auth::id())->where('dibaca', false)->count();

        return [
            'belum' => $belum,
            'item' => $item->map(fn ($n) => [
                'id' => $n->id,
                'pesan' => $n->pesan,
                'dibaca' => $n->dibaca,
                'url' => route('pesanan.show', $n->order_id),
            ]),
        ];
    }
}
