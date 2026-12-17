# KantinKu (Laravel)

Website pre-order makanan kantin Telkom University. Tugas Besar Pemrograman Web Kelompok 8.
Dibangun dengan **Laravel 12** (MVC), **MySQL**, **Bootstrap 5**, **jQuery** (AJAX + JSON), dan plugin jQuery **DataTables**.

Versi PHP native sebelumnya ada di folder `../kantinku` (tidak dipakai lagi, disimpan sebagai cadangan).

## Cara menjalankan di laptop

**Paling mudah:** dobel-klik `JALANKAN KANTINKU.bat`. Database XAMPP dan `php artisan serve` menyala sendiri, lalu browser terbuka di `http://127.0.0.1:8000/`. Kalau database `kantinku_laravel` belum ada, launcher membuatnya lalu menjalankan migration + seeder.

**Manual (seperti tugas Laravel biasa):**

```
php artisan migrate:fresh --seed
php artisan serve
```

Pengaturan database ada di `.env` (`DB_PORT=3307` karena port 3306 di laptop ini dipakai MySQL lain).

## Akun contoh (data seeder)

Semua kata sandi: `kantinku123`

| Peran | Email |
|---|---|
| Mahasiswa | mahasiswa@kantinku.id |
| Penjual (Warung Nasi Bu Sri) | penjual1@kantinku.id |
| Penjual (Ayam Geprek Mas Dimas) | penjual2@kantinku.id |
| Penjual (Mie & Bakso Pak Kumis) | penjual3@kantinku.id |
| Penjual (Kedai Camilan Laras) | penjual4@kantinku.id |
| Admin | admin@kantinku.id |

## Struktur MVC

| Bagian | Lokasi | Isi |
|---|---|---|
| Route | `routes/web.php` | Semua alamat halaman, dikelompokkan per peran (tamu, mahasiswa, penjual, admin) |
| Middleware | `app/Http/Middleware/CekPeran.php` | Membatasi halaman sesuai peran, dipakai sebagai `peran:penjual` |
| Model | `app/Models` | `User`, `Tenant`, `Menu`, `Order`, `OrderItem`, `Notifikasi`, `FotoUpload` beserta relasinya |
| Controller | `app/Http/Controllers` | Lihat tabel di bawah |
| Form Request | `app/Http/Requests/MenuRequest.php` | Aturan validasi form menu, dipakai saat tambah dan ubah |
| View | `resources/views` | Blade, layout utama di `layouts/app.blade.php` |
| Blade Component | `resources/views/components/kepala-halaman.blade.php` | Header halaman penjual dan admin, dipanggil dengan `<x-kepala-halaman>` |
| Migration | `database/migrations` | Tabel users, tenants, menus, orders, order_items, notifikasi, foto_upload |
| Seeder | `database/seeders/DatabaseSeeder.php` | Data contoh di atas |
| Aset | `public/assets` | CSS, JavaScript (jQuery), gambar, Bootstrap, DataTables |

| Controller | Fitur |
|---|---|
| `AuthController` | Login, daftar akun mahasiswa, keluar |
| `BerandaController`, `TenantController` | Beranda (daftar tenant, cari, menu favorit) dan menu per tenant |
| `KeranjangController` | Keranjang di session, diubah lewat AJAX |
| `CheckoutController` | Pilih jam ambil dan metode bayar, simpan pesanan |
| `PesananController` | Riwayat, detail, status pesanan, konfirmasi bayar QRIS |
| `NotifikasiController` | Notifikasi pembeli (JSON) |
| `PenjualController` | Pesanan masuk, ubah status pesanan, cek pembayaran QRIS, buka/tutup tenant |
| `MenuController` | CRUD menu (resource, dengan halaman Tambah dan Ubah sendiri) + upload foto |
| `LaporanController` | Laporan penjualan per hari dan menu terlaris |
| `AdminController` | Ringkasan |
| `KelolaTenantController` | CRUD tenant (resource) |
| `PenggunaController` | CRUD pengguna (resource) + data JSON untuk DataTables |
| `FotoController` | Menampilkan foto menu dari database |

## jQuery, AJAX, JSON, dan plugin jQuery

Semua script ada di `public/assets/js/app.js`.

- **AJAX + JSON:** tambah ke keranjang, ubah jumlah/catatan, hapus item (`POST /keranjang`), pantau status pesanan (`GET /pesanan/{id}/status`), notifikasi (`GET /notifikasi`), cek pesanan baru di dashboard penjual (`GET /penjual/cek-pesanan`).
- **Plugin jQuery DataTables:** tabel Kelola Menu, Laporan Penjualan, Data Tenant, dan Data Pengguna (cari, urutkan, halaman).
- **DataTables dengan data JSON:** tabel Data Pengguna mengambil datanya dari `GET /admin/pengguna/data` dalam bentuk JSON.

## Alur pembayaran QRIS

QRIS statis tidak memberi tahu website kalau uang sudah masuk, jadi pembayaran dikonfirmasi oleh penjual:

1. Setelah penjual menerima pesanan, kode QRIS muncul di halaman detail pesanan.
2. Pembeli membayar lalu menekan **Saya Sudah Bayar**.
3. Penjual mengecek QRIS-nya, lalu menekan **Pembayaran Diterima** atau **Belum Masuk**.

Pesanan QRIS baru bisa diselesaikan setelah lunas. Gambar QRIS ada di `public/assets/img/qris.jpg`.

## Mode demo

`MODE_DEMO=true` di `.env`: jam ambil tetap dibatasi jam buka tenant, tetapi tidak dibandingkan dengan jam sekarang, supaya pemesanan bisa dicoba kapan saja. Ubah ke `false` untuk pemakaian sungguhan.

## Hosting (Vercel + Aiven MySQL)

- `vercel.json` dan `api/index.php`: Laravel dijalankan dengan runtime PHP komunitas `vercel-php`, semua permintaan diteruskan ke `public/index.php`, sedangkan `public/assets` dan `public/uploads` dilayani langsung sebagai file statis.
- Server Vercel tidak menyimpan file, jadi session, cache, dan foto unggahan disimpan di database.
- Rahasia (APP_KEY, DB_HOST, DB_PASSWORD, dll.) diisi di Environment Variables Vercel, tidak ditulis di file.
- Deploy ulang: `npx vercel@latest deploy --prod --yes` dari folder ini.
