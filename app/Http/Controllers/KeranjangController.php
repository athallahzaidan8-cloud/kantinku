<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Tenant;
use Illuminate\Http\Request;

class KeranjangController extends Controller
{
    /**
     * Isi keranjang dari session. Bentuknya: ['tenant_id' => 1, 'item' => [menu_id => ['jumlah' => 2, 'catatan' => '']]]
     */
    public static function isi()
    {
        return session('keranjang', ['tenant_id' => null, 'item' => []]);
    }

    public static function jumlahItem()
    {
        return array_sum(array_column(self::isi()['item'], 'jumlah'));
    }

    /**
     * Halaman keranjang.
     */
    public function index()
    {
        $keranjang = self::isi();
        $tenant = $keranjang['item'] ? Tenant::find($keranjang['tenant_id']) : null;
        $menus = Menu::whereIn('id', array_keys($keranjang['item']))->get()->keyBy('id');

        $items = [];
        $total = 0;
        foreach ($keranjang['item'] as $menu_id => $item) {
            $menu = $menus[$menu_id] ?? null;
            if (!$menu) {
                // menu sudah dihapus penjual
                unset($keranjang['item'][$menu_id]);
                continue;
            }
            $items[] = ['menu' => $menu, 'jumlah' => $item['jumlah'], 'catatan' => $item['catatan']];
            $total += $menu->harga * $item['jumlah'];
        }
        session(['keranjang' => $keranjang]);

        return view('keranjang.index', compact('tenant', 'items', 'total'));
    }

    /**
     * Dipanggil lewat AJAX (jQuery) untuk menambah, mengubah jumlah, mengisi catatan,
     * atau menghapus item tanpa memuat ulang halaman. Membalas dalam format JSON.
     */
    public function ubah(Request $request)
    {
        $aksi = $request->input('aksi');
        $menu = Menu::with('tenant')->find((int) $request->input('menu_id'));
        if (!$menu) {
            return response()->json(['ok' => false, 'pesan' => 'Menu tidak ditemukan.']);
        }

        $keranjang = self::isi();
        $menu_id = $menu->id;

        if ($aksi === 'tambah') {
            if (!$menu->tersedia || !$menu->tenant->buka()) {
                return response()->json(['ok' => false, 'pesan' => 'Menu ini sedang tidak tersedia.']);
            }
            // Satu pesanan hanya untuk satu tenant
            if ($keranjang['item'] && (int) $keranjang['tenant_id'] !== (int) $menu->tenant_id) {
                if (!$request->boolean('ganti')) {
                    $lama = Tenant::find($keranjang['tenant_id']);
                    return response()->json([
                        'ok' => false,
                        'tenant_beda' => true,
                        'tenant_lama' => $lama->nama_tenant ?? 'tenant lain',
                    ]);
                }
                $keranjang['item'] = [];
            }
            $keranjang['tenant_id'] = $menu->tenant_id;
            $keranjang['item'][$menu_id] ??= ['jumlah' => 0, 'catatan' => ''];
            $keranjang['item'][$menu_id]['jumlah'] = min(20, $keranjang['item'][$menu_id]['jumlah'] + 1);
            session(['keranjang' => $keranjang]);

            return response()->json([
                'ok' => true,
                'pesan' => $menu->nama_menu . ' masuk keranjang.',
                'jumlah' => self::jumlahItem(),
            ]);
        }

        if (!isset($keranjang['item'][$menu_id])) {
            return response()->json(['ok' => false, 'pesan' => 'Menu tidak ada di keranjang.']);
        }

        if ($aksi === 'hapus') {
            unset($keranjang['item'][$menu_id]);
            session(['keranjang' => $keranjang]);
            return response()->json(['ok' => true, 'jumlah' => self::jumlahItem()]);
        }

        if ($aksi === 'catatan') {
            $keranjang['item'][$menu_id]['catatan'] = mb_substr(trim((string) $request->input('catatan')), 0, 100);
            session(['keranjang' => $keranjang]);
            return response()->json(['ok' => true]);
        }

        if ($aksi === 'ubah') {
            $jumlah = max(1, min(20, (int) $request->input('jumlah', 1)));
            $keranjang['item'][$menu_id]['jumlah'] = $jumlah;
            session(['keranjang' => $keranjang]);

            $harga = Menu::whereIn('id', array_keys($keranjang['item']))->pluck('harga', 'id');
            $total = 0;
            foreach ($keranjang['item'] as $id => $item) {
                $total += ($harga[$id] ?? 0) * $item['jumlah'];
            }

            return response()->json([
                'ok' => true,
                'item_jumlah' => $jumlah,
                'subtotal' => rupiah($menu->harga * $jumlah),
                'total' => rupiah($total),
                'jumlah' => self::jumlahItem(),
            ]);
        }

        return response()->json(['ok' => false, 'pesan' => 'Aksi tidak dikenal.']);
    }
}
