<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $fillable = [
        'tenant_id',
        'nama_menu',
        'kategori',
        'harga',
        'foto',
        'tersedia',
    ];

    protected function casts(): array
    {
        return [
            'harga'    => 'integer',
            'tersedia' => 'boolean',
        ];
    }

    // Relasi: menu dimiliki oleh satu tenant
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Alamat foto menu. Foto bawaan berupa file, foto unggahan penjual disimpan di database.
    public function fotoUrl()
    {
        return self::alamatFoto($this->foto);
    }

    public static function alamatFoto($foto)
    {
        if (!$foto) {
            return asset('assets/img/tanpa-foto.svg');
        }
        if (is_file(public_path('uploads/menu/' . $foto))) {
            return asset('uploads/menu/' . $foto);
        }
        return route('foto', $foto);
    }
}
