<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Nama peran yang ditampilkan di halaman
    const PERAN = [
        'mahasiswa' => 'Mahasiswa',
        'penjual'   => 'Penjual',
        'admin'     => 'Admin',
    ];

    protected $fillable = [
        'nama',
        'email',
        'password',
        'no_hp',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    // Relasi: akun penjual memiliki satu tenant
    public function tenant()
    {
        return $this->hasOne(Tenant::class);
    }

    // Relasi: akun mahasiswa memiliki banyak pesanan
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function notifikasi()
    {
        return $this->hasMany(Notifikasi::class);
    }

    // Halaman pertama setelah login sesuai peran
    public function halamanAwal()
    {
        return match ($this->role) {
            'penjual' => route('penjual.index'),
            'admin'   => route('admin.index'),
            default   => route('beranda'),
        };
    }
}
