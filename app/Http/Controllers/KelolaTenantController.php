<?php

namespace App\Http\Controllers;

use App\Models\FotoUpload;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KelolaTenantController extends Controller
{
    private $pesan_validasi = [
        'nama_tenant.required' => 'Nama tenant wajib diisi.',
        'user_id.required'     => 'Akun penjual wajib dipilih.',
        'user_id.exists'       => 'Akun penjual tidak ditemukan.',
        'user_id.unique'       => 'Akun penjual tersebut sudah memiliki tenant.',
        'lokasi.required'      => 'Lokasi wajib diisi.',
        'jam_buka.required'    => 'Jam buka wajib diisi.',
        'jam_tutup.required'   => 'Jam tutup wajib diisi.',
        'jam_tutup.after'      => 'Jam tutup harus setelah jam buka.',
    ];

    private function validasi(Request $request, $tenant = null)
    {
        return $request->validate([
            'nama_tenant' => 'required|string|max:100',
            // Satu akun penjual hanya boleh punya satu tenant
            'user_id'     => [
                'required',
                Rule::exists('users', 'id')->where('role', 'penjual'),
                Rule::unique('tenants', 'user_id')->ignore($tenant),
            ],
            'lokasi'      => 'required|string|max:100',
            'jam_buka'    => 'required|date_format:H:i',
            'jam_tutup'   => 'required|date_format:H:i|after:jam_buka',
            'status'      => 'required|in:buka,tutup',
        ], $this->pesan_validasi);
    }

    /**
     * Menampilkan daftar tenant.
     */
    public function index()
    {
        $tenants = Tenant::with('user')->withCount('menus')->orderBy('nama_tenant')->get();
        $penjual = User::where('role', 'penjual')->orderBy('nama')->get(['id', 'nama']);

        return view('admin.tenant', compact('tenants', 'penjual'));
    }

    /**
     * Menyimpan tenant baru.
     */
    public function store(Request $request)
    {
        Tenant::create($this->validasi($request));

        $this->pesan('success', 'Tenant berhasil ditambahkan.');
        return redirect()->route('admin.tenant.index');
    }

    /**
     * Mengubah data tenant.
     */
    public function update(Request $request, Tenant $tenant)
    {
        $tenant->update($this->validasi($request, $tenant));

        $this->pesan('success', 'Data tenant berhasil diubah.');
        return redirect()->route('admin.tenant.index');
    }

    /**
     * Menghapus tenant beserta menunya. Tenant yang sudah punya pesanan tidak bisa dihapus.
     */
    public function destroy(Tenant $tenant)
    {
        if ($tenant->orders()->exists()) {
            $this->pesan('warning', 'Tenant ini sudah punya data pesanan sehingga tidak bisa dihapus. Ubah statusnya menjadi tutup.');
            return redirect()->route('admin.tenant.index');
        }

        $foto = $tenant->menus()->whereNotNull('foto')->pluck('foto');
        $tenant->delete();
        FotoUpload::whereIn('nama', $foto)->delete();

        $this->pesan('success', 'Tenant berhasil dihapus.');
        return redirect()->route('admin.tenant.index');
    }
}
