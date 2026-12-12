<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\TenantController;
use App\Http\Controllers\FotoController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\PenjualController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\KelolaTenantController;
use App\Http\Controllers\PenggunaController;

// ---------- Halaman umum (tanpa login) ----------
Route::get('/', [BerandaController::class, 'index'])->name('beranda');
Route::get('/tenant/{tenant}', [TenantController::class, 'show'])->name('tenant.show');
Route::get('/foto/{nama}', [FotoController::class, 'show'])->name('foto');

// ---------- Login, daftar, keluar ----------
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'formLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'formRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ---------- Mahasiswa (pembeli) ----------
// block(): permintaan dari session yang sama diproses bergantian, supaya isi keranjang
// tidak tertimpa oleh permintaan AJAX lain (misalnya cek notifikasi) yang berjalan bersamaan.
Route::middleware('peran:mahasiswa')->group(function () {
    // Keranjang disimpan di session, diubah lewat AJAX (jQuery)
    Route::get('/keranjang', [KeranjangController::class, 'index'])->name('keranjang.index')->block(10, 10);
    Route::post('/keranjang', [KeranjangController::class, 'ubah'])->name('keranjang.ubah')->block(10, 10);

    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index')->block(10, 10);
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store')->block(10, 10);

    Route::get('/pesanan', [PesananController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/{order}', [PesananController::class, 'show'])->name('pesanan.show');
    Route::post('/pesanan/{order}/bayar', [PesananController::class, 'bayar'])->name('pesanan.bayar');
    Route::get('/pesanan/{order}/status', [PesananController::class, 'status'])->name('pesanan.status')->block(10, 10);

    Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index')->block(10, 10);
    Route::post('/notifikasi/dibaca', [NotifikasiController::class, 'dibaca'])->name('notifikasi.dibaca')->block(10, 10);
});

// ---------- Penjual ----------
Route::middleware('peran:penjual')->prefix('penjual')->name('penjual.')->group(function () {
    Route::get('/', [PenjualController::class, 'index'])->name('index');
    Route::get('/cek-pesanan', [PenjualController::class, 'cekPesanan'])->name('cek');
    Route::post('/status-tenant', [PenjualController::class, 'statusTenant'])->name('status-tenant');
    Route::post('/pesanan/{order}/status', [PenjualController::class, 'statusPesanan'])->name('pesanan.status');
    Route::post('/pesanan/{order}/pembayaran', [PenjualController::class, 'pembayaran'])->name('pesanan.pembayaran');

    // CRUD menu memakai Resource Route (index, store, update, destroy)
    Route::resource('menu', MenuController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::patch('/menu/{menu}/ketersediaan', [MenuController::class, 'ketersediaan'])->name('menu.ketersediaan');

    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');
});

// ---------- Admin ----------
Route::middleware('peran:admin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');

    Route::resource('tenant', KelolaTenantController::class)->only(['index', 'store', 'update', 'destroy']);

    // Data pengguna dimuat dalam bentuk JSON lalu ditampilkan dengan DataTables (jQuery)
    Route::get('/pengguna/data', [PenggunaController::class, 'data'])->name('pengguna.data');
    Route::resource('pengguna', PenggunaController::class)->only(['index', 'store', 'update', 'destroy'])
        ->parameters(['pengguna' => 'pengguna']);
});
