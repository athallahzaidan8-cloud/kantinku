<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class PesananController extends Controller
{
    /**
     * Pesanan hanya boleh dibuka oleh mahasiswa yang membuatnya.
     */
    private function milikSaya(Order $order)
    {
        if ((int) $order->user_id !== (int) Auth::id()) {
            abort(404);
        }
    }

    /**
     * Daftar pesanan: yang sedang berjalan dan riwayat.
     */
    public function index()
    {
        $semua = Order::with('tenant')
            ->withSum('items as jumlah_item', 'jumlah')
            ->where('user_id', Auth::id())
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        $berjalan = $semua->whereNotIn('status', ['selesai', 'dibatalkan']);
        $riwayat = $semua->whereIn('status', ['selesai', 'dibatalkan']);

        return view('pesanan.index', compact('semua', 'berjalan', 'riwayat'));
    }

    /**
     * Detail satu pesanan beserta status dan pembayarannya.
     */
    public function show(Order $order)
    {
        $this->milikSaya($order);
        $order->load('tenant', 'items.menu');

        return view('pesanan.show', compact('order'));
    }

    /**
     * Pembeli menandai sudah membayar lewat QRIS, lalu penjual yang mengecek uangnya.
     */
    public function bayar(Order $order)
    {
        $this->milikSaya($order);

        $diubah = Order::where('id', $order->id)
            ->where('metode_bayar', 'qris')
            ->where('status_bayar', 'belum')
            ->whereIn('status', ['diproses', 'siap'])
            ->update(['status_bayar' => 'menunggu']);

        if ($diubah) {
            $this->pesan('success', 'Terima kasih. Penjual akan mengecek pembayaranmu.');
        }
        return redirect()->route('pesanan.show', $order);
    }

    /**
     * Dipanggil berkala (AJAX) oleh halaman detail pesanan untuk memantau status.
     */
    public function status(Order $order)
    {
        $this->milikSaya($order);

        return response()->json(['status' => $order->status, 'bayar' => $order->status_bayar]);
    }
}
