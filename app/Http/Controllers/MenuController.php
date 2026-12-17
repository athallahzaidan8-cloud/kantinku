<?php

namespace App\Http\Controllers;

use App\Http\Requests\MenuRequest;
use App\Models\FotoUpload;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MenuController extends Controller
{
    private function tenantSaya()
    {
        $tenant = Auth::user()->tenant;
        if (!$tenant) {
            abort(redirect()->route('penjual.index'));
        }
        return $tenant;
    }

    // Menu yang diubah harus milik tenant penjual ini
    private function menuSaya(Menu $menu)
    {
        if ((int) $menu->tenant_id !== (int) $this->tenantSaya()->id) {
            abort(404);
        }
    }

    // Foto disimpan di database supaya tidak hilang saat server hosting dimulai ulang
    private function simpanFoto(Request $request)
    {
        if (!$request->hasFile('foto')) {
            return null;
        }
        $file = $request->file('foto');
        $nama = bin2hex(random_bytes(8)) . '.' . $file->extension();
        FotoUpload::create([
            'nama' => $nama,
            'tipe' => $file->getMimeType(),
            'data' => file_get_contents($file->getRealPath()),
        ]);
        return $nama;
    }

    private function hapusFoto($nama)
    {
        if ($nama) {
            FotoUpload::where('nama', $nama)->delete();
        }
    }

    /**
     * Menampilkan daftar menu milik tenant.
     */
    public function index()
    {
        $tenant = $this->tenantSaya();
        $menus = $tenant->menus()->orderBy('kategori')->orderBy('nama_menu')->get();

        return view('penjual.menu.index', compact('tenant', 'menus'));
    }

    /**
     * Menampilkan halaman tambah menu.
     */
    public function create()
    {
        $tenant = $this->tenantSaya();
        $menu = new Menu(['tersedia' => true]);
        $kategori = config('kantinku.kategori_menu');

        return view('penjual.menu.create', compact('tenant', 'menu', 'kategori'));
    }

    /**
     * Menyimpan menu baru.
     */
    public function store(MenuRequest $request)
    {
        $data = $request->validated();
        $data['foto'] = $this->simpanFoto($request);
        $data['tersedia'] = $request->boolean('tersedia');

        $this->tenantSaya()->menus()->create($data);

        $this->pesan('success', 'Menu berhasil ditambahkan.');
        return redirect()->route('penjual.menu.index');
    }

    /**
     * Menampilkan halaman ubah menu.
     */
    public function edit(Menu $menu)
    {
        $this->menuSaya($menu);
        $kategori = config('kantinku.kategori_menu');

        return view('penjual.menu.edit', compact('menu', 'kategori'));
    }

    /**
     * Mengubah data menu.
     */
    public function update(MenuRequest $request, Menu $menu)
    {
        $this->menuSaya($menu);
        $data = $request->validated();
        $data['tersedia'] = $request->boolean('tersedia');

        $foto = $this->simpanFoto($request);
        if ($foto) {
            $this->hapusFoto($menu->foto);
            $data['foto'] = $foto;
        } else {
            unset($data['foto']);
        }
        $menu->update($data);

        $this->pesan('success', 'Menu berhasil diubah.');
        return redirect()->route('penjual.menu.index');
    }

    /**
     * Menandai menu habis atau tersedia lagi.
     */
    public function ketersediaan(Menu $menu)
    {
        $this->menuSaya($menu);
        $menu->update(['tersedia' => !$menu->tersedia]);

        $this->pesan('success', $menu->tersedia ? "{$menu->nama_menu} tersedia lagi." : "{$menu->nama_menu} ditandai habis.");
        return redirect()->route('penjual.menu.index');
    }

    /**
     * Menghapus menu. Menu yang sudah pernah dipesan tidak bisa dihapus.
     */
    public function destroy(Menu $menu)
    {
        $this->menuSaya($menu);

        if ($menu->orderItems()->exists()) {
            $this->pesan('warning', 'Menu ini sudah pernah dipesan sehingga tidak bisa dihapus. Tandai saja sebagai habis.');
            return redirect()->route('penjual.menu.index');
        }

        $menu->delete();
        $this->hapusFoto($menu->foto);

        $this->pesan('success', 'Menu berhasil dihapus.');
        return redirect()->route('penjual.menu.index');
    }
}
