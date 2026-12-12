<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Tenant;
use App\Models\User;

class AdminController extends Controller
{
    /**
     * Ringkasan: jumlah pengguna, tenant, pesanan hari ini, dan pesanan terbaru.
     */
    public function index()
    {
        $hitung = [
            'mahasiswa'        => User::where('role', 'mahasiswa')->count(),
            'penjual'          => User::where('role', 'penjual')->count(),
            'tenant'           => Tenant::count(),
            'pesanan_hari_ini' => Order::whereDate('created_at', today())->count(),
        ];

        $terbaru = Order::with('user', 'tenant')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(8)
            ->get();

        return view('admin.index', compact('hitung', 'terbaru'));
    }
}
