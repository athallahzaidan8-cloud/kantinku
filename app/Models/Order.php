<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    const STATUS = [
        'menunggu'   => ['label' => 'Menunggu Konfirmasi', 'warna' => 'secondary', 'progress' => 25],
        'diproses'   => ['label' => 'Diproses',            'warna' => 'primary',   'progress' => 50],
        'siap'       => ['label' => 'Siap Diambil',        'warna' => 'warning',   'progress' => 75],
        'selesai'    => ['label' => 'Selesai',             'warna' => 'success',   'progress' => 100],
        'dibatalkan' => ['label' => 'Dibatalkan',          'warna' => 'danger',    'progress' => 100],
    ];

    const STATUS_BAYAR = [
        'belum'    => ['label' => 'Belum Dibayar',        'warna' => 'secondary'],
        'menunggu' => ['label' => 'Menunggu Cek Penjual', 'warna' => 'warning'],
        'lunas'    => ['label' => 'Lunas',                'warna' => 'success'],
    ];

    // Perubahan status yang diperbolehkan untuk penjual
    const ALUR_STATUS = [
        'menunggu' => ['diproses', 'dibatalkan'],
        'diproses' => ['siap'],
        'siap'     => ['selesai'],
    ];

    protected $fillable = [
        'user_id',
        'tenant_id',
        'jam_ambil',
        'metode_bayar',
        'status_bayar',
        'total',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'total' => 'integer',
        ];
    }

    // Relasi: pesanan dibuat oleh satu mahasiswa
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: pesanan ditujukan ke satu tenant
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    // Relasi: pesanan berisi banyak item menu
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function infoStatus()
    {
        return self::STATUS[$this->status];
    }

    public function infoBayar()
    {
        return self::STATUS_BAYAR[$this->status_bayar];
    }

    public function qris()
    {
        return $this->metode_bayar === 'qris';
    }

    public function jamAmbil()
    {
        return substr($this->jam_ambil, 0, 5);
    }
}
