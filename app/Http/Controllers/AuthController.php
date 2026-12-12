<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Menampilkan form login.
     */
    public function formLogin()
    {
        return view('auth.login');
    }

    /**
     * Memeriksa email dan kata sandi, lalu menyimpan data login di session.
     */
    public function login(Request $request)
    {
        $data = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Isi dengan alamat email yang benar.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        if (Auth::attempt($data)) {
            $request->session()->regenerate();
            return redirect(Auth::user()->halamanAwal());
        }

        return back()->withInput($request->only('email'))
            ->withErrors(['login' => 'Email atau kata sandi salah.']);
    }

    /**
     * Menampilkan form daftar akun mahasiswa.
     */
    public function formRegister()
    {
        return view('auth.register');
    }

    /**
     * Menyimpan akun mahasiswa baru.
     */
    public function register(Request $request)
    {
        $data = $request->validate([
            'nama'     => 'required|string|max:100',
            'email'    => 'required|email|max:100|unique:users,email',
            'no_hp'    => ['required', 'regex:/^[0-9+]{9,15}$/'],
            'password' => 'required|min:6|confirmed',
        ], [
            'nama.required'      => 'Nama wajib diisi.',
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Isi dengan alamat email yang benar.',
            'email.unique'       => 'Email ini sudah terdaftar.',
            'no_hp.required'     => 'Nomor HP wajib diisi.',
            'no_hp.regex'        => 'Nomor HP harus 9 sampai 15 angka.',
            'password.required'  => 'Kata sandi wajib diisi.',
            'password.min'       => 'Kata sandi minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak sama.',
        ]);

        // Akun yang mendaftar sendiri selalu berperan mahasiswa
        User::create($data + ['role' => 'mahasiswa']);

        $this->pesan('success', 'Akun berhasil dibuat. Silakan masuk.');
        return redirect()->route('login');
    }

    /**
     * Keluar dan menghapus session.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('beranda');
    }
}
