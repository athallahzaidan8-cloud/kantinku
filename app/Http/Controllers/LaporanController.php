<?php

namespace App\Http\Controllers;

use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LaporanController extends Controller
{
    /**
     * Laporan penjualan per hari dan menu terlaris dalam rentang tanggal.
     * Hanya pesanan berstatus selesai yang dihitung sebagai penjualan.
     */
    public function index(Request $request)
    {
        $tenant = Auth::user()->tenant;
        if (!$tenant) {
            return redirect()->route('penjual.index');
        }

        $valid = $request->validate([
            'dari'   => 'nullable|date_format:Y-m-d',
            'sampai' => 'nullable|date_format:Y-m-d',
        ]);
        $dari = $valid['dari'] ?? date('Y-m-01');
        $sampai = $valid['sampai'] ?? date('Y-m-d');

        $harian = $tenant->orders()
            ->selectRaw('DATE(created_at) AS tanggal, COUNT(*) AS jumlah, SUM(total) AS pendapatan')
            ->where('status', 'selesai')
            ->whereDate('created_at', '>=', $dari)
            ->whereDate('created_at', '<=', $sampai)
            ->groupByRaw('DATE(created_at)')
            ->orderByDesc('tanggal')
            ->get();

        $terlaris = OrderItem::query()
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('menus', 'menus.id', '=', 'order_items.menu_id')
            ->selectRaw('menus.nama_menu, SUM(order_items.jumlah) AS terjual, SUM(order_items.subtotal) AS pendapatan')
            ->where('orders.tenant_id', $tenant->id)
            ->where('orders.status', 'selesai')
            ->whereDate('orders.created_at', '>=', $dari)
            ->whereDate('orders.created_at', '<=', $sampai)
            ->groupBy('menus.id', 'menus.nama_menu')
            ->orderByDesc('terjual')
            ->limit(5)
            ->get();

        $total_pesanan = $harian->sum('jumlah');
        $total_pendapatan = $harian->sum('pendapatan');

        return view('penjual.laporan', compact('dari', 'sampai', 'harian', 'terlaris', 'total_pesanan', 'total_pendapatan'));
    }
}
