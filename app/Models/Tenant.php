<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tenant extends Model
{
    protected $fillable = [
        'user_id',
        'nama_tenant',
        'lokasi',
        'jam_buka',
        'jam_tutup',
        'status',
    ];

    // Relasi: tenant dimiliki oleh satu akun penjual
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: tenant memiliki banyak menu
    public function menus()
    {
        return $this->hasMany(Menu::class);
    }

    // Relasi: tenant menerima banyak pesanan
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function buka()
    {
        return $this->status === 'buka';
    }

    // Jam operasional dalam format 07:00–20:00
    public function jamOperasional()
    {
        return substr($this->jam_buka, 0, 5) . '–' . substr($this->jam_tutup, 0, 5);
    }

    // Daftar pilihan jam ambil tiap 15 menit sesuai jam buka tenant
    public function slotJamAmbil()
    {
        $mulai = strtotime(date('Y-m-d ') . $this->jam_buka);
        $akhir = strtotime(date('Y-m-d ') . $this->jam_tutup);

        if (!config('kantinku.mode_demo')) {
            // pesanan butuh waktu disiapkan, jadi minimal 15 menit dari sekarang
            $paling_cepat = (int) (ceil((time() + 15 * 60) / 900) * 900);
            $mulai = max($mulai, $paling_cepat);
        }

        $slot = [];
        for ($t = $mulai; $t <= $akhir; $t += 900) {
            $slot[] = date('H:i', $t);
        }
        return $slot;
    }
}
