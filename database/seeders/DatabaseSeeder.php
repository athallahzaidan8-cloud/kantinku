<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\Order;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Data contoh KantinKu. Semua akun contoh memakai kata sandi: kantinku123
     * Jalankan: php artisan migrate:fresh --seed
     */
    public function run(): void
    {
        $akun = [
            ['Admin KantinKu', 'admin@kantinku.id', '081200000001', 'admin'],
            ['Sri Wahyuni', 'penjual1@kantinku.id', '081200000002', 'penjual'],
            ['Dimas Pratama', 'penjual2@kantinku.id', '081200000003', 'penjual'],
            ['Kusnadi', 'penjual3@kantinku.id', '081200000004', 'penjual'],
            ['Laras Ayu', 'penjual4@kantinku.id', '081200000005', 'penjual'],
            ['Budi Santoso', 'mahasiswa@kantinku.id', '081300000001', 'mahasiswa'],
            ['Rina Aulia', 'rina@kantinku.id', '081300000002', 'mahasiswa'],
        ];
        foreach ($akun as [$nama, $email, $no_hp, $role]) {
            User::create([
                'nama' => $nama,
                'email' => $email,
                'password' => 'kantinku123',
                'no_hp' => $no_hp,
                'role' => $role,
            ]);
        }

        $tenant = [
            [2, 'Warung Nasi Bu Sri', 'Kantin TULT Lantai 1', '07:00', '20:00'],
            [3, 'Ayam Geprek Mas Dimas', 'Kantin TULT Lantai 1', '09:00', '21:00'],
            [4, 'Mie & Bakso Pak Kumis', 'Kantin Asrama', '08:00', '20:00'],
            [5, 'Kedai Camilan Laras', 'Kantin Gedung Kuliah', '07:30', '18:00'],
        ];
        foreach ($tenant as [$user_id, $nama, $lokasi, $buka, $tutup]) {
            Tenant::create([
                'user_id' => $user_id,
                'nama_tenant' => $nama,
                'lokasi' => $lokasi,
                'jam_buka' => $buka,
                'jam_tutup' => $tutup,
            ]);
        }

        $menu = [
            [1, 'Nasi Goreng Spesial', 'Makanan', 18000, 'nasi_goreng.jpg'],
            [1, 'Nasi Ayam Bakar', 'Makanan', 20000, 'ayam_bakar.jpg'],
            [1, 'Nasi Rendang', 'Makanan', 22000, 'rendang.jpg'],
            [1, 'Nasi Uduk Komplit', 'Makanan', 15000, 'nasi_uduk.jpg'],
            [1, 'Es Teh Manis', 'Minuman', 5000, 'es_teh.jpg'],
            [2, 'Ayam Geprek Original', 'Makanan', 17000, 'ayam_geprek.jpg'],
            [2, 'Ayam Penyet Sambal Ijo', 'Makanan', 19000, 'ayam_penyet.jpg'],
            [2, 'Chicken Katsu Rice', 'Makanan', 21000, 'ayam_katsu.jpg'],
            [2, 'Tempe Goreng', 'Camilan', 6000, 'tahu_tempe.jpg'],
            [2, 'Es Jeruk', 'Minuman', 7000, 'es_jeruk.jpg'],
            [3, 'Bakso Urat', 'Makanan', 16000, 'bakso.jpg'],
            [3, 'Mie Ayam', 'Makanan', 15000, 'mie_ayam.jpg'],
            [3, 'Mie Goreng Jawa', 'Makanan', 14000, 'mie_goreng.jpg'],
            [3, 'Soto Ayam', 'Makanan', 16000, 'soto_ayam.jpg'],
            [3, 'Siomay Bandung', 'Camilan', 12000, 'siomay.jpg'],
            [4, 'Kopi Susu Gula Aren', 'Minuman', 15000, 'kopi_susu.jpg'],
            [4, 'Es Cokelat', 'Minuman', 13000, 'es_cokelat.jpg'],
            [4, 'Pisang Goreng', 'Camilan', 8000, 'pisang_goreng.jpg'],
            [4, 'Roti Bakar Cokelat Keju', 'Camilan', 14000, 'roti_bakar.jpg'],
            [4, 'Risoles Mayo', 'Camilan', 7000, 'risoles.jpg'],
        ];
        foreach ($menu as [$tenant_id, $nama, $kategori, $harga, $foto]) {
            Menu::create([
                'tenant_id' => $tenant_id,
                'nama_menu' => $nama,
                'kategori' => $kategori,
                'harga' => $harga,
                'foto' => $foto,
            ]);
        }

        // [pembeli, tenant, jam ambil, bayar, status bayar, status, berapa hari lalu, [[menu, jumlah], ...]]
        $pesanan = [
            [6, 1, '12:00', 'tunai', 'lunas', 'selesai', 6, [[1, 1], [5, 1]]],
            [7, 1, '12:15', 'qris', 'lunas', 'selesai', 6, [[2, 1], [5, 2]]],
            [6, 1, '12:30', 'tunai', 'lunas', 'selesai', 5, [[3, 1]]],
            [7, 1, '11:45', 'tunai', 'lunas', 'selesai', 4, [[1, 2]]],
            [6, 1, '12:00', 'qris', 'lunas', 'selesai', 3, [[4, 1], [5, 1]]],
            [7, 1, '13:00', 'tunai', 'belum', 'dibatalkan', 2, [[2, 1]]],
            [6, 1, '12:15', 'tunai', 'lunas', 'selesai', 1, [[1, 1], [2, 1]]],
            [6, 2, '12:30', 'qris', 'lunas', 'selesai', 4, [[6, 2], [10, 2]]],
            [7, 2, '12:00', 'tunai', 'lunas', 'selesai', 2, [[7, 1], [9, 1]]],
            [6, 3, '13:00', 'tunai', 'lunas', 'selesai', 3, [[11, 1], [12, 1]]],
            [7, 4, '15:30', 'qris', 'lunas', 'selesai', 1, [[16, 1], [18, 1]]],
            [7, 1, '12:30', 'tunai', 'belum', 'menunggu', 0, [[1, 1], [5, 1]]],
        ];
        $harga = Menu::pluck('harga', 'id');
        foreach ($pesanan as [$user_id, $tenant_id, $jam, $bayar, $status_bayar, $status, $hari, $isi]) {
            $waktu = now()->subDays($hari)->setTime(10, 30);
            $total = collect($isi)->sum(fn ($i) => $harga[$i[0]] * $i[1]);

            $order = new Order([
                'user_id' => $user_id,
                'tenant_id' => $tenant_id,
                'jam_ambil' => $jam,
                'metode_bayar' => $bayar,
                'status_bayar' => $status_bayar,
                'total' => $total,
                'status' => $status,
            ]);
            $order->created_at = $waktu;
            $order->updated_at = $waktu;
            $order->save();

            foreach ($isi as [$menu_id, $jumlah]) {
                $order->items()->create([
                    'menu_id' => $menu_id,
                    'jumlah' => $jumlah,
                    'subtotal' => $harga[$menu_id] * $jumlah,
                ]);
            }
        }
    }
}
