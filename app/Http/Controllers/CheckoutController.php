<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    /**
     * Menyusun ulang isi keranjang dari database (harga dan ketersediaan selalu dibaca ulang).
     */
    private function siapkan()
    {
        $keranjang = KeranjangController::isi();
        $tenant = Tenant::find($keranjang['tenant_id']);
        $slot = $tenant ? $tenant->slotJamAmbil() : [];

        $items = [];
        $total = 0;
        $masalah = [];
        $menus = Menu::where('tenant_id', $keranjang['tenant_id'])
            ->whereIn('id', array_keys($keranjang['item']))
            ->get()->keyBy('id');

        foreach ($keranjang['item'] as $menu_id => $item) {
            $menu = $menus[$menu_id] ?? null;
            if (!$menu || !$menu->tersedia) {
                $masalah[] = ($menu->nama_menu ?? 'Salah satu menu') . ' sedang tidak tersedia, hapus dari keranjang dulu.';
                continue;
            }
            $subtotal = $menu->harga * $item['jumlah'];
            $items[] = ['menu' => $menu, 'jumlah' => $item['jumlah'], 'catatan' => $item['catatan'], 'subtotal' => $subtotal];
            $total += $subtotal;
        }

        if (!$tenant || !$tenant->buka()) {
            $masalah[] = 'Tenant sedang tutup, pesanan belum bisa dibuat.';
        } elseif (!$slot) {
            $masalah[] = 'Jam pengambilan hari ini sudah habis untuk tenant ini.';
        }

        return compact('tenant', 'slot', 'items', 'total', 'masalah');
    }

    /**
     * Halaman checkout: pilih jam ambil dan metode bayar.
     */
    public function index()
    {
        if (!KeranjangController::isi()['item']) {
            return redirect()->route('keranjang.index');
        }

        return view('checkout.index', $this->siapkan());
    }

    /**
     * Menyimpan pesanan beserta itemnya.
     */
    public function store(Request $request)
    {
        if (!KeranjangController::isi()['item']) {
            return redirect()->route('keranjang.index');
        }
        $data = $this->siapkan();

        $request->validate([
            'jam_ambil'    => ['required', 'in:' . implode(',', $data['slot'])],
            'metode_bayar' => 'required|in:tunai,qris',
        ], [
            'jam_ambil.required'    => 'Pilih jam pengambilan yang tersedia.',
            'jam_ambil.in'          => 'Pilih jam pengambilan yang tersedia.',
            'metode_bayar.required' => 'Pilih metode bayar yang tersedia.',
            'metode_bayar.in'       => 'Pilih metode bayar yang tersedia.',
        ]);

        if ($data['masalah']) {
            return back()->withInput()->withErrors($data['masalah']);
        }

        // Pesanan dan itemnya disimpan dalam satu transaksi
        $order = DB::transaction(function () use ($request, $data) {
            $order = Order::create([
                'user_id'      => Auth::id(),
                'tenant_id'    => $data['tenant']->id,
                'jam_ambil'    => $request->jam_ambil,
                'metode_bayar' => $request->metode_bayar,
                'total'        => $data['total'],
                'status'       => 'menunggu',
            ]);
            foreach ($data['items'] as $item) {
                $order->items()->create([
                    'menu_id'  => $item['menu']->id,
                    'jumlah'   => $item['jumlah'],
                    'subtotal' => $item['subtotal'],
                    'catatan'  => $item['catatan'],
                ]);
            }
            return $order;
        });

        session()->forget('keranjang');
        $this->pesan('success', 'Pesanan terkirim. Tunggu konfirmasi dari penjual ya.');

        return redirect()->route('pesanan.show', $order);
    }
}
