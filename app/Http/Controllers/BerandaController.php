<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\OrderItem;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BerandaController extends Controller
{
    /**
     * Halaman beranda: daftar tenant (bisa dicari) dan menu favorit.
     */
    public function index(Request $request)
    {
        // Penjual dan admin langsung diarahkan ke dashboard masing-masing
        if (Auth::check() && Auth::user()->role !== 'mahasiswa') {
            return redirect(Auth::user()->halamanAwal());
        }

        $cari = trim($request->query('cari', ''));

        $tenants = Tenant::query()
            ->withCount(['menus as jumlah_menu' => fn ($q) => $q->where('tersedia', true)])
            ->addSelect(['foto' => Menu::select('foto')
                ->whereColumn('tenant_id', 'tenants.id')
                ->whereNotNull('foto')
                ->orderBy('id')
                ->limit(1)])
            ->when($cari !== '', function ($q) use ($cari) {
                $q->where('nama_tenant', 'like', "%$cari%")
                  ->orWhereHas('menus', fn ($m) => $m->where('nama_menu', 'like', "%$cari%"));
            })
            ->orderByRaw("status = 'buka' DESC")
            ->orderBy('nama_tenant')
            ->get();

        // Menu Favorit: 4 menu yang paling banyak dipesan.
        // Menu yang sudah jadi foto sampul tenant tidak diambil supaya fotonya tidak dobel.
        $sampul = Menu::whereNotNull('foto')->groupBy('tenant_id')->selectRaw('MIN(id)');
        $favorit = Menu::query()
            ->select('menus.*')
            ->selectSub(OrderItem::selectRaw('COALESCE(SUM(jumlah), 0)')->whereColumn('menu_id', 'menus.id'), 'terjual')
            ->whereHas('tenant', fn ($t) => $t->where('status', 'buka'))
            ->where('tersedia', true)
            ->whereNotNull('foto')
            ->whereNotIn('id', $sampul)
            ->orderByDesc('terjual')
            ->orderBy('id')
            ->with('tenant')
            ->limit(4)
            ->get();

        return view('beranda', compact('tenants', 'favorit', 'cari'));
    }
}
