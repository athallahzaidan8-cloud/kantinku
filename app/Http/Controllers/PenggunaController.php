<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class PenggunaController extends Controller
{
    private $pesan_validasi = [
        'nama.required'     => 'Nama wajib diisi.',
        'email.required'    => 'Email wajib diisi.',
        'email.email'       => 'Isi dengan alamat email yang benar.',
        'email.unique'      => 'Email tersebut sudah dipakai akun lain.',
        'no_hp.required'    => 'Nomor HP wajib diisi.',
        'no_hp.regex'       => 'Nomor HP harus 9 sampai 15 angka.',
        'role.in'           => 'Peran tidak dikenal.',
        'password.required' => 'Kata sandi wajib diisi untuk pengguna baru.',
        'password.min'      => 'Kata sandi minimal 6 karakter.',
    ];

    private function validasi(Request $request, $pengguna = null)
    {
        return $request->validate([
            'nama'     => 'required|string|max:100',
            'email'    => ['required', 'email', 'max:100', Rule::unique('users', 'email')->ignore($pengguna)],
            'no_hp'    => ['required', 'regex:/^[0-9+]{9,15}$/'],
            'role'     => 'required|in:' . implode(',', array_keys(User::PERAN)),
            // Saat mengubah data, kata sandi boleh dikosongkan kalau tidak diganti
            'password' => [$pengguna ? 'nullable' : 'required', 'min:6'],
        ], $this->pesan_validasi);
    }

    /**
     * Halaman data pengguna. Isi tabelnya dimuat lewat AJAX dari method data().
     */
    public function index()
    {
        return view('admin.pengguna', ['peran' => User::PERAN]);
    }

    /**
     * Data semua pengguna dalam format JSON untuk DataTables.
     */
    public function data()
    {
        $pengguna = User::orderBy('nama')->get(['id', 'nama', 'email', 'no_hp', 'role']);

        return response()->json([
            'data' => $pengguna->map(fn ($p) => [
                'id'        => $p->id,
                'nama'      => $p->nama,
                'email'     => $p->email,
                'no_hp'     => $p->no_hp,
                'role'      => $p->role,
                'peran'     => User::PERAN[$p->role],
                'saya'      => (int) $p->id === (int) Auth::id(),
                'url_ubah'  => route('admin.pengguna.update', $p),
                'url_hapus' => route('admin.pengguna.destroy', $p),
            ]),
        ]);
    }

    /**
     * Menyimpan pengguna baru.
     */
    public function store(Request $request)
    {
        User::create($this->validasi($request));

        $this->pesan('success', 'Pengguna berhasil ditambahkan.');
        return redirect()->route('admin.pengguna.index');
    }

    /**
     * Mengubah data pengguna.
     */
    public function update(Request $request, User $pengguna)
    {
        $data = $this->validasi($request, $pengguna);

        if ((int) $pengguna->id === (int) Auth::id() && $data['role'] !== 'admin') {
            $this->pesan('danger', 'Kamu tidak bisa mengubah peran akunmu sendiri.');
            return redirect()->route('admin.pengguna.index');
        }
        if ($data['role'] !== 'penjual' && $pengguna->tenant()->exists()) {
            $this->pesan('danger', 'Akun ini masih memiliki tenant, jadi perannya harus tetap penjual.');
            return redirect()->route('admin.pengguna.index');
        }
        if (empty($data['password'])) {
            unset($data['password']);
        }
        $pengguna->update($data);

        $this->pesan('success', 'Data pengguna berhasil diubah.');
        return redirect()->route('admin.pengguna.index');
    }

    /**
     * Menghapus pengguna. Pengguna yang punya tenant atau riwayat pesanan tidak bisa dihapus.
     */
    public function destroy(User $pengguna)
    {
        if ((int) $pengguna->id === (int) Auth::id()) {
            $this->pesan('danger', 'Kamu tidak bisa menghapus akunmu sendiri.');
        } elseif ($pengguna->tenant()->exists() || $pengguna->orders()->exists()) {
            $this->pesan('warning', 'Pengguna ini masih punya tenant atau riwayat pesanan sehingga tidak bisa dihapus.');
        } else {
            $pengguna->delete();
            $this->pesan('success', 'Pengguna berhasil dihapus.');
        }
        return redirect()->route('admin.pengguna.index');
    }
}
